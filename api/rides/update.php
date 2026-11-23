<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/ride-validation.php';
require_once __DIR__ . '/../../includes/women-only.php';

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

    $stmt = $pdo->prepare('SELECT * FROM rides WHERE ride_id = ? FOR UPDATE');
    $stmt->execute([$rideId]);
    $ride = $stmt->fetch();

    if (!$ride) {
        $fail(404, 'Ride not found.');
    }
    // AUTHORIZATION
    if ((int)$ride['driver_id'] !== $userId) {
        $fail(403, 'Only the driver can edit this ride.');
    }
    // STATE
    if ($ride['status'] !== 'active') {
        $fail(409, 'Only active rides can be edited.');
    }
    if (strtotime($ride['departure_time']) <= time()) {
        $fail(409, 'This ride has already departed and can no longer be edited.');
    }

    // INPUT (validated only after we know the person is allowed to edit)
    [$d, $error] = parse_ride_input($_POST);
    if ($error) {
        $fail(422, $error);
    }

    // WOMEN-ONLY: only female drivers can set it. A non-female driver's form has no tick box,
    // so keep whatever the ride already had instead of silently switching it off.
    if (!user_is_female($pdo, $userId)) {
        if ($d['women_only']) {
            $fail(403, 'Only female drivers can offer a women-only ride.');
        }
        $d['women_only'] = (int)$ride['women_only'];
    }
    // Switching it ON while a non-female passenger has a live request would break their booking.
    if ($d['women_only'] && !(int)$ride['women_only']) {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM bookings b JOIN users u ON u.user_id = b.passenger_id
             WHERE b.ride_id = ? AND b.status IN ('pending','accepted') AND (u.gender IS NULL OR u.gender <> 'female')"
        );
        $stmt->execute([$rideId]);
        if ((int)$stmt->fetchColumn() > 0) {
            $fail(409, 'Some passengers with pending or accepted requests are not female, so this ride cannot be made women-only. Cancel those requests first or post a new ride.');
        }
    }

    // How many people are relying on this ride right now?
    $stmt = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN status = 'accepted' THEN seats_requested END), 0) AS accepted_seats,
            COALESCE(SUM(status IN ('pending', 'accepted')), 0)                      AS live_requests
         FROM bookings WHERE ride_id = ?"
    );
    $stmt->execute([$rideId]);
    $counts = $stmt->fetch();
    $acceptedSeats = (int)$counts['accepted_seats'];
    $liveRequests  = (int)$counts['live_requests'];

    // RULE 1: once someone has asked for or been promised a seat, the promise
    // (route, time, price) must not silently change underneath them.
    if ($liveRequests > 0) {
        $changesPromise =
            $d['source'] !== $ride['source'] ||
            $d['destination'] !== $ride['destination'] ||
            $d['departure_time'] !== $ride['departure_time'] ||
            abs($d['fare'] - (float)$ride['fare']) > 0.001;

        if ($changesPromise) {
            $fail(409, 'Route, time and fare cannot be changed while passengers have pending or accepted requests. Cancel the ride and post a new one instead.');
        }
    }

    // RULE 2: you cannot shrink the car below the seats you already promised.
    if ($d['total_seats'] < $acceptedSeats) {
        $fail(422, "You have already accepted {$acceptedSeats} seat(s), so total seats cannot be lower than that.");
    }

    // available_seats is DERIVED: capacity minus accepted seats.
    $newAvailable = $d['total_seats'] - $acceptedSeats;

    $pdo->prepare(
        'UPDATE rides
         SET source = ?, destination = ?, departure_time = ?, total_seats = ?,
             available_seats = ?, fare = ?, vehicle = ?, description = ?, preferences = ?, women_only = ?, car_name = ?, car_number = ?
         WHERE ride_id = ?'
    )->execute([
        $d['source'], $d['destination'], $d['departure_time'], $d['total_seats'],
        $newAvailable, $d['fare'], $d['vehicle'], $d['description'], $d['preferences'], $d['women_only'], $d['car_name'], $d['car_number'], $rideId,
    ]);

    $pdo->commit();

    json_response([
        'success'  => true,
        'message'  => 'Ride updated.',
        'redirect' => BASE_URL . '/my-rides.php',
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('rides/update.php: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Could not update the ride. Please try again.'], 500);
}