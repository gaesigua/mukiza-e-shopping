<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['seller']);

$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_product') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $location = trim($_POST['location'] ?? $user['location']);

        if ($name === '' || $description === '' || $price <= 0 || $location === '') {
            setFlash('error', 'Please fill all product fields correctly.');
            redirect('/mukiza-e-shopping/seller/dashboard.php');
        }

        $stmt = $pdo->prepare('INSERT INTO products (seller_id, name, description, price, location) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$user['id'], $name, $description, $price, $location]);
        $productId = (int)$pdo->lastInsertId();

        if (!empty($_FILES['image']['name'])) {
            $img = $_FILES['image'];
            if ($img['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($img['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $newName = uniqid('img_', true) . '.' . $ext;
                    $target = __DIR__ . '/../uploads/products/' . $newName;
                    if (move_uploaded_file($img['tmp_name'], $target)) {
                        $path = 'uploads/products/' . $newName;
                        $insertFile = $pdo->prepare('INSERT INTO product_files (product_id, file_type, original_name, file_path) VALUES (?, ?, ?, ?)');
                        $insertFile->execute([$productId, 'image', $img['name'], $path]);
                    }
                }
            }
        }

        if (!empty($_FILES['document']['name'])) {
            $doc = $_FILES['document'];
            if ($doc['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($doc['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['pdf', 'doc', 'docx', 'txt'], true)) {
                    $newName = uniqid('doc_', true) . '.' . $ext;
                    $target = __DIR__ . '/../uploads/docs/' . $newName;
                    if (move_uploaded_file($doc['tmp_name'], $target)) {
                        $path = 'uploads/docs/' . $newName;
                        $insertFile = $pdo->prepare('INSERT INTO product_files (product_id, file_type, original_name, file_path) VALUES (?, ?, ?, ?)');
                        $insertFile->execute([$productId, 'document', $doc['name'], $path]);
                    }
                }
            }
        }

        setFlash('success', 'Product created successfully.');
        redirect('/mukiza-e-shopping/seller/dashboard.php');
    }

    if ($action === 'delete_product') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ? AND seller_id = ?');
        $stmt->execute([$productId, $user['id']]);
        setFlash('success', 'Product deleted.');
        redirect('/mukiza-e-shopping/seller/dashboard.php');
    }

    if ($action === 'update_product') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $location = trim($_POST['location'] ?? '');

        $stmt = $pdo->prepare('UPDATE products SET name = ?, description = ?, price = ?, location = ? WHERE id = ? AND seller_id = ?');
        $stmt->execute([$name, $description, $price, $location, $productId, $user['id']]);
        setFlash('success', 'Product updated.');
        redirect('/mukiza-e-shopping/seller/dashboard.php');
    }
}

$productsStmt = $pdo->prepare('SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC');
$productsStmt->execute([$user['id']]);
$products = $productsStmt->fetchAll();

$editId = (int)($_GET['edit'] ?? 0);
$editing = null;
if ($editId > 0) {
    $editStmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND seller_id = ? LIMIT 1');
    $editStmt->execute([$editId, $user['id']]);
    $editing = $editStmt->fetch();
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h1 class="h5 mb-3"><?= $editing ? 'Edit Product' : 'Add Product' ?></h1>
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="action" value="<?= $editing ? 'update_product' : 'create_product' ?>">
                    <?php if ($editing): ?>
                        <input type="hidden" name="product_id" value="<?= (int)$editing['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-2">
                        <label class="form-label">Name</label>
                        <input class="form-control" type="text" name="name" value="<?= e($editing['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" required><?= e($editing['description'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Price</label>
                        <input class="form-control" type="number" step="0.01" min="0.01" name="price" value="<?= e((string)($editing['price'] ?? '')) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Location</label>
                        <input class="form-control" type="text" name="location" value="<?= e($editing['location'] ?? $user['location']) ?>" required>
                    </div>
                    <?php if (!$editing): ?>
                        <div class="mb-2">
                            <label class="form-label">Product Image</label>
                            <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Optional Document</label>
                            <input class="form-control" type="file" name="document" accept=".pdf,.doc,.docx,.txt">
                        </div>
                    <?php endif; ?>
                    <button class="btn btn-dark w-100" type="submit"><?= $editing ? 'Update Product' : 'Publish Product' ?></button>
                </form>
                <?php if ($editing): ?>
                    <a class="btn btn-link px-0 mt-2" href="/mukiza-e-shopping/seller/dashboard.php">Cancel edit</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">My Products</h2>
                <?php if (!$products): ?>
                    <p class="text-muted small mb-0">You have not listed any products yet.</p>
                <?php endif; ?>
                <?php foreach ($products as $product): ?>
                    <div class="border rounded-3 p-3 mb-3">
                        <h3 class="h6 mb-1"><?= e($product['name']) ?></h3>
                        <p class="small text-muted mb-1">$<?= number_format((float)$product['price'], 2) ?> | <?= e($product['location']) ?></p>
                        <p class="mb-2"><?= e($product['description']) ?></p>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-dark btn-sm" href="/mukiza-e-shopping/seller/dashboard.php?edit=<?= (int)$product['id'] ?>">Edit</a>
                            <form method="POST" onsubmit="return confirm('Delete this product?');">
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                            </form>
                            <a class="btn btn-dark btn-sm" href="/mukiza-e-shopping/product.php?id=<?= (int)$product['id'] ?>">View</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
