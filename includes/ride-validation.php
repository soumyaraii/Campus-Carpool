<?php
/**
 * Shared validation for creating AND editing a ride.
 * Returns [cleanData, null] on success or [null, "error message"] on failure.
 * (includes/ is protected by .htaccess, so browsers cannot open this file directly.)
 */
require_once __DIR__ . '/preferences.php';

/** Character count that still works if the optional mbstring extension is off. */
function text_length(string $value): int {
    return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
}

function parse_ride_input(array $in): array {
    $source      = trim((string)($in['source'] ?? ''));
    $destination = trim((string)($in['destination'] ?? ''));
    $vehicle     = trim((string)($in['vehicle'] ?? 'Car'));
    $description = trim((string)($in['description'] ?? ''));
    $seats       = (int)($in['total_seats'] ?? 0);
    $fareRaw     = $in['fare'] ?? '';
    $dt          = strtotime((string)($in['departure_time'] ?? ''));

    if ($source === '' || $destination === '' || text_length($source) > 150 || text_length($destination) > 150) {
        return [null, 'Pickup and destination are required (max 150 characters each).'];
    }
    if (!$dt || $dt <= time()) {
        return [null, 'Departure time must be a valid time in the future.'];
    }
    if ($seats < 1 || $seats > 8) {
        return [null, 'Total seats must be between 1 and 8.'];
    }
    if (!is_numeric($fareRaw) || (float)$fareRaw < 0 || (float)$fareRaw > 99999999) {
        return [null, 'Fare must be a number that is 0 or more.'];
    }
    if (!in_array($vehicle, ['Car', 'Bike', 'Auto', 'Cab', 'Other'], true)) {
        return [null, 'Please choose a valid vehicle type.'];
    }
    if (text_length($description) > 500) {
        return [null, 'Description can be at most 500 characters.'];
    }

    // Car details (shown to a passenger only after the driver accepts them)
    $carName   = trim(preg_replace('/\s+/u', ' ', (string)($in['car_name'] ?? '')));
    $carNumber = strtoupper(trim(preg_replace('/\s+/u', ' ', (string)($in['car_number'] ?? ''))));
    if ($carName === '' || text_length($carName) > 60) {
        return [null, 'Please enter your car name/model (max 60 characters), e.g. Maruti Swift.'];
    }
    if (!preg_match('/^[A-Z0-9][A-Z0-9 \-]{3,18}[A-Z0-9]$/', $carNumber)) {
        return [null, 'Please enter a valid car number, e.g. DL 01 AB 1234.'];
    }

    [$prefs, $prefError] = parse_preference_list($in['preferences'] ?? null);
    if ($prefError) {
        return [null, $prefError];
    }

    return [[
        'source'         => $source,
        'destination'    => $destination,
        'departure_time' => date('Y-m-d H:i:s', $dt),
        'total_seats'    => $seats,
        'fare'           => round((float)$fareRaw, 2),
        'vehicle'        => $vehicle,
        'description'    => $description !== '' ? $description : null,
        'preferences'    => $prefs ? implode("\n", $prefs) : null,   // one per line
        'car_name'       => $carName,
        'car_number'     => $carNumber,
        'women_only'     => (($in['women_only'] ?? '') === '1' || ($in['women_only'] ?? '') === 'on') ? 1 : 0,
    ], null];
}