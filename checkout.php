<?php
require_once __DIR__ . '/includes/auth.php';
requireRole(['customer']);

$productId = (int)($_GET['product_id'] ?? 0);
$productStmt = $pdo->prepare('SELECT id, name, price FROM products WHERE id = ?');
$productStmt->execute([$productId]);
$product = $productStmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    redirect('/mukiza-e-shopping/index.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Checkout</h1>
                <p class="mb-1"><strong>Product:</strong> <?= e($product['name']) ?></p>
                <p class="mb-3"><strong>Unit Price:</strong> $<?= number_format((float)$product['price'], 2) ?></p>

                <form id="orderForm" data-product-id="<?= (int)$product['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" min="1" value="1" class="form-control" name="quantity" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shipping Address</label>
                        <textarea class="form-control" name="shipping_address" rows="3" required></textarea>
                    </div>
                    <button class="btn btn-dark w-100" type="submit">Place Order</button>
                    <p class="small mt-2 mb-0" id="orderMessage"></p>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
