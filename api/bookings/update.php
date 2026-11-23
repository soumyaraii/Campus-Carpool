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
$id     = (int)($_POST['booking_id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!in_array($action, ['accept', 'reject', 'cancel'], true)) {
    json_response(['success' => false, 'message' => 'Invalid action.'], 422);
}

/**
 * Roll back the open transaction and send a JSON error.
 * Having ONE place that does this means we can never forget the rollBack().
 */
$fail = function (int $status, string $message) use ($pdo): never {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'message' => $message], $status);
};

try {
    $pdo->beginTransaction();

    // STEP 1 - find which ride this booking belongs to (no lock needed yet).
    $stmt = $pdo->prepare('SELECT ride_id FROM bookings WHERE booking_id = ?');
    $stmt->execute([$id]);
    $rideId = $stmt->fetchColumn();
    if ($rideId === false) {
        $fail(404, 'Booking not found.');
    }

    // STEP 2 - lock the RIDE row first. Every endpoint that touches seats
    // (bookings/create, bookings/update, rides/update, rides/cancel) locks
    // the ride first, so two requests can never wait on each other (deadlock).
    $stmt = $pdo->prepare(
        'SELECT ride_id, driver_id, total_seats, available_seats, status, departure_time, women_only
         FROM rides WHERE ride_id = ? FOR UPDATE'
    );
    $stmt->execute([$rideId]);
    $ride = $stmt->fetch();
    if (!$ride) {
        $fail(404, 'Ride not found.');
    }

    // STEP 3 - lock the booking row and re-read it. Its status may have
    // changed between step 1 and now, so we only trust THIS read.
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $b = $stmt->fetch();
    if (!$b) {
        $fail(404, 'Booking not found.');
    }

    $isPassenger = (int)$b['passenger_id'] === $userId;
    $isDriver    = (int)$ride['driver_id'] === $userId;
    $departed    = strtotime($ride['departure_time']) <= time();

    if ($action === 'cancel') {

        // AUTHORIZATION: only the passenger who made the booking may cancel it.
        if (!$isPassenger) {
            $fail(403, 'Only the passenger who made this booking can cancel it.');
        }

        // STATE: only live bookings can be cancelled.
        if (!in_array($b['status'], ['pending', 'accepted'], true)) {
            $fail(409, 'This booking is already ' . $b['status'] . ' and cannot be cancelled.');
        }

        if ($b['status'] === 'accepted') {
            if ($departed) {
                $fail(409, 'This ride has already departed, so an accepted booking can no longer be cancelled.');
            }

            // LEAST() is a safety net: seats can never exceed the car's capacity.
            $pdo->prepare(
                'UPDATE rides
                 SET available_seats = LEAST(total_seats, available_seats + ?)
                 WHERE ride_id = ?'
            )->execute([$b['seats_requested'], $ride['ride_id']]);
        }

        $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ?")
            ->execute([$id]);

    } else { // accept or reject

        // AUTHORIZATION: only the driver who owns the ride may accept/reject.
        if (!$isDriver) {
            $fail(403, 'Only the driver of this ride can accept or reject requests.');
        }

        // STATE: only pending requests can be accepted/rejected.
        if ($b['status'] !== 'pending') {
            $fail(409, 'This request is already ' . $b['status'] . '.');
        }

        if ($action === 'accept') {

            if ($ride['status'] !== 'active' || $departed) {
                $fail(409, 'This ride is no longer active, so requests cannot be accepted.');
            }

            if ((int)$ride['women_only'] === 1 && !user_is_female($pdo, (int)$b['passenger_id'])) {
                $fail(409, 'This is a women-only ride and this passenger is not listed as female, so the request cannot be accepted.');
            }

            if ((int)$ride['available_seats'] < (int)$b['seats_requested']) {
                $fail(409, 'Not enough seats remain to accept this request.');
            }

            $pdo->prepare(
                'UPDATE rides SET available_seats = available_seats - ? WHERE ride_id = ?'
            )->execute([$b['seats_requested'], $ride['ride_id']]);

            $pdo->prepare("UPDATE bookings SET status = 'accepted' WHERE booking_id = ?")
                ->execute([$id]);

        } else {
            $pdo->prepare("UPDATE bookings SET status = 'rejected' WHERE booking_id = ?")
                ->execute([$id]);
        }
    }

    $pdo->commit();

    json_response([
        'success'  => true,
        'message'  => 'Booking updated.',
        'redirect' => BASE_URL . ($action === 'cancel' ? '/my-bookings.php' : '/my-rides.php'),
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('bookings/update.php: ' . $e->getMessage());
    json_response(['success' => false, 'message' => 'Could not update the booking. Please try again.'], 500);
}
