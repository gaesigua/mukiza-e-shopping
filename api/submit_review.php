<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['customer']);

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$productId = (int)($input['product_id'] ?? 0);
$rating = (int)($input['rating'] ?? 0);
$comment = trim($input['comment'] ?? '');

if ($productId <= 0 || $rating < 1 || $rating > 5 || $comment === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid review input.']);
    exit;
}

$productStmt = $pdo->prepare('SELECT id FROM products WHERE id = ?');
$productStmt->execute([$productId]);
if (!$productStmt->fetch()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit;
}

$user = currentUser();
$insert = $pdo->prepare('INSERT INTO reviews (product_id, customer_id, rating, comment) VALUES (?, ?, ?, ?)');
$insert->execute([$productId, $user['id'], $rating, $comment]);

echo json_encode([
    'success' => true,
    'message' => 'Review submitted.',
    'review' => [
        'name' => $user['full_name'],
        'rating' => $rating,
        'comment' => $comment,
    ],
]);
