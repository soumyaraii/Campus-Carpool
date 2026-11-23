<?php
/**
 * Shared validation for the contact details collected at sign-up AND on the profile page.
 * Returns [cleanValue, null] on success or [null, "error message"] on failure.
 * (includes/ is protected by .htaccess, so browsers cannot open this file directly.)
 */
function parse_gender(?string $raw): array {
    $g = strtolower(trim((string)$raw));
    if (!in_array($g, ['male', 'female', 'other'], true)) {
        return [null, 'Please select your gender.'];
    }
    return [$g, null];
}

function parse_phone(?string $raw): array {
    // Allow people to type spaces, dashes, dots and brackets, then store digits only
    // (with an optional leading +).  "+91 98765-43210"  ->  "+919876543210"
    $p = preg_replace('/[\s\-().]/', '', (string)$raw);
    if (!preg_match('/^\+?[0-9]{10,15}$/', $p)) {
        return [null, 'Please enter a valid mobile number (10 to 15 digits).'];
    }
    return [$p, null];
}