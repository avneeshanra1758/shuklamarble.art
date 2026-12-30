<?php
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/');
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    flash('error', 'Invalid request. Please try again.');
    redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/');
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$city = trim($_POST['city'] ?? '');
$message = trim($_POST['message'] ?? '');
$productId = (int) ($_POST['product_id'] ?? 0);
$source = trim($_POST['source'] ?? 'product');

if ($name === '' || $phone === '') {
    flash('error', 'Name and phone are required.');
    redirect($_SERVER['HTTP_REFERER'] ?? url_contact());
}

$productName = null;
$productPrice = null;
if ($productId > 0) {
    $stmt = db()->prepare('SELECT id, name, price, sale_price FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if ($product) {
        $productName = $product['name'];
        $productPrice = $product['sale_price'] ?: $product['price'];
    }
}

$insert = db()->prepare(
    'INSERT INTO enquiries (product_id, name, phone, email, city, message, product_name, product_price, source)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$insert->execute([
    $productId ?: null,
    $name,
    $phone,
    $email ?: null,
    $city ?: null,
    $message ?: null,
    $productName,
    $productPrice,
    $source,
]);

$waMessage = enquiry_whatsapp_message([
    'name' => $name,
    'phone' => $phone,
    'email' => $email,
    'city' => $city,
    'message' => $message,
    'product_name' => $productName ?: 'General Enquiry',
    'product_price' => $productPrice,
]);

redirect(whatsapp_link($waMessage));
