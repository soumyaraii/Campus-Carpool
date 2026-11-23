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

    $stmt = $pdo->prepare(
        'SELECT ride_id, driver_id, status, departure_time FROM rides WHERE ride_id = ? FOR UPDATE'
    );
    $stmt->execute([$rideId]);
    $ride = $stmt->fetch();

    if (!$ride) {
        $fail(404, 'Ride not found.');
    }
    // AUTHORIZATION: only the ride's own driver.
    if ((int)$ride['driver_id'] !== $userId) {
        $fail(403, 'Only the driver can cancel this ride.');
    }
    // STATE
    if ($ride['status'] !== 'active') {
        $fail(409, 'This ride is already ' . $ride['status'] . '.');
    }
    if (strtotime($ride['departure_time']) <= time()) {
        $fail(409, 'This ride has already departed and can no longer be cancelled.');
    }

    // 1) Cancel every live booking so passengers see the truth in My bookings.
    $stmt = $pdo->prepare(
        "UPDATE bookings SET status = 'cancelled'
         WHERE ride_id = ? AND status IN ('pending', 'accepted')"
    );
    $stmt->execute([$rideId]);
    $affected = $stmt->rowCount();

    // 2) Mark the ride cancelled (a "soft delete": history is kept, nothing is erased).
    $pdo->prepare(
        "UPDATE rides SET status = 'cancelled', available_seats = total_seats WHERE ride_id = ?"
    )->execute([$rideId]);

    $pdo->commit();

    json_response([
        'success'  => true,
        'message'  => "Ride cancelled. {$affected} passenger request(s) were cancelled too.",
        'redirect' => BASE_URL . '/my-rides.php',
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('rides/cancel.php: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Could not cancel the ride. Please try again.'], 500);
}
