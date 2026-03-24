<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['customer']);

$user = currentUser();

$orderStmt = $pdo->prepare("SELECT o.*, p.name AS product_name
    FROM orders o
    INNER JOIN products p ON o.product_id = p.id
    WHERE o.customer_id = ?
    ORDER BY o.created_at DESC");
$orderStmt->execute([$user['id']]);
$orders = $orderStmt->fetchAll();

$reviewStmt = $pdo->prepare("SELECT r.rating, r.comment, r.created_at, p.name AS product_name
    FROM reviews r
    INNER JOIN products p ON r.product_id = p.id
    WHERE r.customer_id = ?
    ORDER BY r.created_at DESC");
$reviewStmt->execute([$user['id']]);
$reviews = $reviewStmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h1 class="h5 mb-3">My Profile</h1>
                <p class="mb-1"><strong>Name:</strong> <?= e($user['full_name']) ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= e($user['email']) ?></p>
                <p class="mb-0"><strong>Location:</strong> <?= e($user['location']) ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">My Orders</h2>
                <?php if (!$orders): ?>
                    <p class="small text-muted mb-0">No orders yet.</p>
                <?php endif; ?>
                <?php foreach ($orders as $order): ?>
                    <div class="border rounded-3 p-3 mb-2">
                        <p class="mb-1"><strong><?= e($order['product_name']) ?></strong></p>
                        <p class="mb-1">Qty: <?= (int)$order['quantity'] ?> | Total: $<?= number_format((float)$order['total_price'], 2) ?></p>
                        <p class="mb-0 small text-muted">Status: <?= e($order['status']) ?> | <?= e($order['created_at']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">My Reviews</h2>
                <?php if (!$reviews): ?>
                    <p class="small text-muted mb-0">No reviews yet.</p>
                <?php endif; ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="border rounded-3 p-3 mb-2">
                        <p class="mb-1"><strong><?= e($review['product_name']) ?></strong> - <?= str_repeat('★', (int)$review['rating']) ?></p>
                        <p class="mb-0"><?= e($review['comment']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
