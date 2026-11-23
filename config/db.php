<?php
require_once __DIR__ . '/config.php';

$host = 'localhost';
$dbname = 'campuscarpool';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    // Make MySQL's NOW() use the same clock as PHP's date_default_timezone_set().
    $pdo->exec("SET time_zone = '+05:30'");
} catch (PDOException $e) {
    if (str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
        json_response(['success' => false, 'message' => 'Database connection failed. Import database/campuscarpool.sql and check config/db.php.'], 500);
    }
    die('Database connection failed. Import database/campuscarpool.sql and check config/db.php.');
}
