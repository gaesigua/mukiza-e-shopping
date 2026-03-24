<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['customer']);

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$productId = (int)($input['product_id'] ?? 0);
$quantity = (int)($input['quantity'] ?? 0);
$shippingAddress = trim($input['shipping_address'] ?? '');

if ($productId <= 0 || $quantity <= 0 || $shippingAddress === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid order input.']);
    exit;
}

$productStmt = $pdo->prepare('SELECT id, price FROM products WHERE id = ?');
$productStmt->execute([$productId]);
$product = $productStmt->fetch();

if (!$product) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit;
}

$totalPrice = (float)$product['price'] * $quantity;
$user = currentUser();

$insert = $pdo->prepare('INSERT INTO orders (product_id, customer_id, quantity, total_price, shipping_address) VALUES (?, ?, ?, ?, ?)');
$insert->execute([$productId, $user['id'], $quantity, $totalPrice, $shippingAddress]);

echo json_encode(['success' => true, 'message' => 'Order placed successfully.']);
