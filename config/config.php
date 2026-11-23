<?php
declare(strict_types=1);

// PHP and MySQL must agree on "now". XAMPP's php.ini often ships with a
// different default timezone (e.g. Europe/Berlin) than your Windows clock.
date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    // httponly: JavaScript cannot read the session cookie (limits XSS damage).
    // samesite=Lax: the browser will not send the cookie on cross-site POSTs
    // (basic CSRF protection for all of our POST-based API endpoints).
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('APP_NAME', 'CampusCarpool');
define('BASE_URL', '/CampusCarpool');

function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}
