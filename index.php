<?php
require_once __DIR__ . '/includes/auth.php';

$sql = "SELECT p.*, u.full_name AS seller_name,
        (SELECT file_path FROM product_files WHERE product_id = p.id AND file_type = 'image' ORDER BY id ASC LIMIT 1) AS image_path
        FROM products p
        INNER JOIN users u ON p.seller_id = u.id
        ORDER BY p.created_at DESC";
$products = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero-section p-4 p-md-5 rounded-4 mb-4">
    <h1 class="display-6 mb-2">Mukiza E-Shopping</h1>
    <p class="lead mb-0">Minimal fashion marketplace where sellers list quality pieces and customers shop confidently.</p>
</section>

<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Latest Products</h2>
        <?php if (isLoggedIn() && currentUser()['role'] === 'seller'): ?>
            <a class="btn btn-dark" href="/mukiza-e-shopping/seller/dashboard.php">Manage My Products</a>
        <?php endif; ?>
    </div>
    <div class="row g-4">
        <?php if (!$products): ?>
            <div class="col-12">
                <div class="alert alert-secondary border-0">No products yet. Sellers can start listing from their dashboard.</div>
            </div>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="card product-card border-0 shadow-sm h-100">
                    <img class="card-img-top product-image" src="<?= e($product['image_path'] ?: 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=800&q=80') ?>" alt="<?= e($product['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5"><?= e($product['name']) ?></h3>
                        <p class="small text-muted mb-2">Seller: <?= e($product['seller_name']) ?> | <?= e($product['location']) ?></p>
                        <p class="mb-3 text-truncate-3"><?= e($product['description']) ?></p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <strong>$<?= number_format((float)$product['price'], 2) ?></strong>
                            <a class="btn btn-outline-dark btn-sm" href="/mukiza-e-shopping/product.php?id=<?= (int)$product['id'] ?>">View details</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
