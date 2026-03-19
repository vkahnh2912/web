<?php
$DB_HOST = 'localhost';
$DB_NAME = 'shop';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('DB error: ' . $e->getMessage());
}

// Only start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>