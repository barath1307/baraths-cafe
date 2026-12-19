<?php
require_once 'includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('menu.php');
}

$itemId = (int) ($_POST['menu_item_id'] ?? 0);

$stmt = db()->prepare(
    "SELECT id, name, price, image_url
     FROM menu_items
     WHERE id = ? AND is_available = 1"
);

$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    flash('error', 'This menu item is unavailable.');
    redirect('menu.php');
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$itemId])) {
    $_SESSION['cart'][$itemId]['quantity']++;
} else {
    $_SESSION['cart'][$itemId] = [
        'id' => (int) $item['id'],
        'name' => $item['name'],
        'price' => (float) $item['price'],
        'image_url' => $item['image_url'],
        'quantity' => 1
    ];
}

flash('success', $item['name'] . ' added to your cart.');

redirect('cart.php');