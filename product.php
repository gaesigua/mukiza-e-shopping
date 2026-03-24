<?php
require_once __DIR__ . '/includes/auth.php';

$productId = (int)($_GET['id'] ?? 0);
if ($productId <= 0) {
    redirect('/mukiza-e-shopping/index.php');
}

$productStmt = $pdo->prepare("SELECT p.*, u.full_name AS seller_name, u.location AS seller_location
    FROM products p
    INNER JOIN users u ON p.seller_id = u.id
    WHERE p.id = ?");
$productStmt->execute([$productId]);
$product = $productStmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect('/mukiza-e-shopping/index.php');
}

$fileStmt = $pdo->prepare('SELECT * FROM product_files WHERE product_id = ? ORDER BY id ASC');
$fileStmt->execute([$productId]);
$files = $fileStmt->fetchAll();

$reviewStmt = $pdo->prepare("SELECT r.*, u.full_name
    FROM reviews r
    INNER JOIN users u ON r.customer_id = u.id
    WHERE r.product_id = ?
    ORDER BY r.created_at DESC");
$reviewStmt->execute([$productId]);
$reviews = $reviewStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h1 class="h3"><?= e($product['name']) ?></h1>
                <p class="text-muted mb-2">Seller: <?= e($product['seller_name']) ?> (<?= e($product['seller_location']) ?>)</p>
                <p><?= nl2br(e($product['description'])) ?></p>
                <h2 class="h4">$<?= number_format((float)$product['price'], 2) ?></h2>
                <?php if (isLoggedIn() && currentUser()['role'] === 'customer'): ?>
                    <a class="btn btn-dark" href="/mukiza-e-shopping/checkout.php?product_id=<?= (int)$product['id'] ?>">Order now</a>
                <?php else: ?>
                    <a class="btn btn-outline-dark" href="/mukiza-e-shopping/auth/login.php">Login as customer to order</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <h2 class="h5">Reviews</h2>
                <div id="reviewsList">
                    <?php if (!$reviews): ?>
                        <p class="text-muted small mb-0">No reviews yet.</p>
                    <?php endif; ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="border-top py-3">
                            <p class="mb-1"><strong><?= e($review['full_name']) ?></strong> - <?= str_repeat('★', (int)$review['rating']) ?></p>
                            <p class="mb-0"><?= e($review['comment']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (isLoggedIn() && currentUser()['role'] === 'customer'): ?>
                    <form id="reviewForm" class="mt-3" data-product-id="<?= (int)$product['id'] ?>">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <select class="form-select" name="rating" required>
                                    <option value="">Rating</option>
                                    <option value="5">5</option>
                                    <option value="4">4</option>
                                    <option value="3">3</option>
                                    <option value="2">2</option>
                                    <option value="1">1</option>
                                </select>
                            </div>
                            <div class="col-md-9">
                                <input class="form-control" name="comment" placeholder="Write your review" required>
                            </div>
                        </div>
                        <button class="btn btn-dark btn-sm mt-2" type="submit">Submit review</button>
                        <p class="small mt-2 mb-0" id="reviewMessage"></p>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5">Files</h2>
                <?php if (!$files): ?>
                    <p class="small text-muted mb-0">No files uploaded.</p>
                <?php endif; ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($files as $file): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span><?= e($file['original_name']) ?> (<?= e($file['file_type']) ?>)</span>
                            <a class="btn btn-outline-dark btn-sm" href="/mukiza-e-shopping/download.php?file_id=<?= (int)$file['id'] ?>">Download</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
