<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/women-only.php';

if (empty($_SESSION['user_id'])) {
    json_response(['success' => false, 'message' => 'Please log in.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$userId = (int)$_SESSION['user_id'];
$rideId = (int)($_POST['ride_id'] ?? 0);
$seats  = (int)($_POST['seats_requested'] ?? 0);

$fail = function (int $status, string $message) use ($pdo): never {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'message' => $message], $status);
};

try {
    $pdo->beginTransaction();

    // Lock the ride row first (same order as every other seat-touching endpoint).
    $stmt = $pdo->prepare(
        'SELECT driver_id, available_seats, status, departure_time, women_only
         FROM rides WHERE ride_id = ? FOR UPDATE'
    );
    $stmt->execute([$rideId]);
    $ride = $stmt->fetch();

    if (!$ride || $ride['status'] !== 'active' || strtotime($ride['departure_time']) <= time()) {
        $fail(404, 'This ride is not available.');
    }
    if ((int)$ride['driver_id'] === $userId) {
        $fail(422, 'You cannot book your own ride.');
    }
    // Women-only ride: non-female users must not be able to book it (the ride is hidden from them too).
    if ((int)$ride['women_only'] === 1 && !user_is_female($pdo, $userId)) {
        $fail(404, 'This ride is not available.');
    }
    if ($seats < 1 || $seats > (int)$ride['available_seats']) {
        $fail(422, 'Please choose a valid number of available seats.');
    }

    // Is there already a booking row for this (ride, passenger) pair?
    // The table has UNIQUE(ride_id, passenger_id), so there can be at most one.
    $stmt = $pdo->prepare(
        'SELECT booking_id, status FROM bookings
         WHERE ride_id = ? AND passenger_id = ? FOR UPDATE'
    );
    $stmt->execute([$rideId, $userId]);
    $existing = $stmt->fetch();

    if ($existing) {
        if (in_array($existing['status'], ['pending', 'accepted'], true)) {
            $fail(409, 'You already have an active request for this ride.');
        }
        if ($existing['status'] === 'rejected') {
            $fail(409, 'The driver declined your earlier request for this ride.');
        }

        // status === 'cancelled': the passenger changed their mind. Re-open the
        // SAME row instead of INSERTing a second one (which the UNIQUE key forbids).
        $pdo->prepare(
            "UPDATE bookings
             SET status = 'pending', seats_requested = ?, created_at = NOW()
             WHERE booking_id = ?"
        )->execute([$seats, $existing['booking_id']]);
    } else {
        $pdo->prepare(
            "INSERT INTO bookings (ride_id, passenger_id, seats_requested, status)
             VALUES (?, ?, ?, 'pending')"
        )->execute([$rideId, $userId, $seats]);
    }

    $pdo->commit();

    json_response([
        'success'  => true,
        'message'  => 'Request sent. Seats are reserved only after the driver accepts.',
        'redirect' => BASE_URL . '/my-bookings.php',
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('bookings/create.php: ' . $e->getMessage());
    // 23000 = integrity constraint violation (e.g. the UNIQUE key as a last-resort guard)
    if ($e instanceof PDOException && $e->getCode() === '23000') {
        json_response(['success' => false, 'message' => 'You already have a request for this ride.'], 409);
    }
    json_response(['success' => false, 'message' => 'Could not send your request. Please try again.'], 500);
}
