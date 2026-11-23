<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/ratings.php';

if (empty($_SESSION['user_id'])) {
    json_response(['success' => false, 'message' => 'Please log in.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$userId    = (int)$_SESSION['user_id'];
$bookingId = (int)($_POST['booking_id'] ?? 0);

// A whole number from 1 to 5, nothing else ("2.5", "abc", arrays and "6" are all rejected).
$stars = filter_var($_POST['stars'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
if ($stars === false || $stars === null) {
    json_response(['success' => false, 'message' => 'Please choose a rating from 1 to 5 stars.'], 422);
}

$stmt = $pdo->prepare(
    'SELECT b.booking_id, b.status, b.passenger_id, r.ride_id, r.driver_id, r.status AS ride_status, r.departure_time
     FROM bookings b JOIN rides r ON r.ride_id = b.ride_id
     WHERE b.booking_id = ?'
);
$stmt->execute([$bookingId]);
$b = $stmt->fetch();

if (!$b) {
    json_response(['success' => false, 'message' => 'Booking not found.'], 404);
}

// AUTHORIZATION: only the two people who shared this ride.
$isPassenger = (int)$b['passenger_id'] === $userId;
$isDriver    = (int)$b['driver_id'] === $userId;
if (!$isPassenger && !$isDriver) {
    json_response(['success' => false, 'message' => 'Only the passenger or the driver of this ride can rate it.'], 403);
}

// STATE: an accepted booking on a finished ride.
if ($b['status'] !== 'accepted') {
    json_response(['success' => false, 'message' => 'Only accepted bookings can be rated.'], 409);
}
if (!ride_is_finished($b['ride_status'], $b['departure_time'])) {
    json_response(['success' => false, 'message' => 'You can rate once the ride is over: ' . RATING_BUFFER_MINUTES . ' minutes after departure, or as soon as the driver marks it completed.'], 409);
}

// WHO is being rated is decided HERE, from the booking. The browser never gets to choose it.
$rateeId   = $isPassenger ? (int)$b['driver_id'] : (int)$b['passenger_id'];
$rateeRole = $isPassenger ? 'driver' : 'passenger';

try {
    $pdo->prepare('INSERT INTO ratings (booking_id, rater_id, ratee_id, ratee_role, stars) VALUES (?, ?, ?, ?, ?)')
        ->execute([$bookingId, $userId, $rateeId, $rateeRole, $stars]);
} catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1062) {       // duplicate key: UNIQUE(booking_id, rater_id)
        json_response(['success' => false, 'message' => 'You have already rated this ride.'], 409);
    }
    error_log('ratings/create.php: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Could not save your rating. Please try again.'], 500);
}

json_response([
    'success'  => true,
    'message'  => 'Thanks! Your rating has been saved.',
    'redirect' => BASE_URL . '/trip.php?id=' . (int)$b['ride_id'],
]);