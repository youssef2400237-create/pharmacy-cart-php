<?php
// Database connection + session start. Included by every page.
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'pharmacy_cart_eav';
$DB_USER = 'root';   // XAMPP default
$DB_PASS = '';       // XAMPP default (empty)

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];   // [product_id => quantity]
}

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
