<?php
// Handles cart actions: add / remove / empty. Then redirects back (POST-Redirect-GET).
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $id  = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));

        // make sure the product really exists in the database
        $stmt = $pdo->prepare('SELECT id FROM product WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->fetch()) {
            // already in cart -> increase quantity, otherwise add it
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
        }
    } elseif ($action === 'remove') {
        $id = (int)($_POST['product_id'] ?? 0);
        unset($_SESSION['cart'][$id]);
    } elseif ($action === 'empty') {
        $_SESSION['cart'] = [];
    }
}

header('Location: index.php#cart');
exit;
