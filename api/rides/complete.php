<?php
require_once __DIR__ . '/../../config/db.php';

if (empty($_SESSION['user_id'])) {
    json_response(['success' => false, 'message' => 'Please log in.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$userId = (int)$_SESSION['user_id'];
$rideId = (int)($_POST['ride_id'] ?? 0);

$fail = function (int $status, string $message) use ($pdo): never {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'message' => $message], $status);
};

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('SELECT ride_id, driver_id, status, departure_time FROM rides WHERE ride_id = ? FOR UPDATE');
    $stmt->execute([$rideId]);
    $ride = $stmt->fetch();

    if (!$ride) {
        $fail(404, 'Ride not found.');
    }
    // AUTHORIZATION
    if ((int)$ride['driver_id'] !== $userId) {
        $fail(403, 'Only the driver can mark this ride as completed.');
    }
    // STATE
    if ($ride['status'] !== 'active') {
        $fail(409, 'This ride is already ' . $ride['status'] . '.');
    }
    if (strtotime($ride['departure_time']) > time()) {
        $fail(409, 'This ride has not departed yet, so it cannot be marked as completed.');
    }
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE ride_id = ? AND status = 'accepted'");
    $stmt->execute([$rideId]);
    if ((int)$stmt->fetchColumn() < 1) {
        $fail(409, 'Nobody was accepted on this ride, so there is nothing to complete.');
    }

    $pdo->prepare("UPDATE rides SET status = 'completed' WHERE ride_id = ?")->execute([$rideId]);
    $pdo->commit();

    json_response([
        'success'  => true,
        'message'  => 'Ride marked as completed. Passengers can now rate you.',
        'redirect' => BASE_URL . '/my-rides.php',
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('rides/complete.php: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Could not update the ride. Please try again.'], 500);
}