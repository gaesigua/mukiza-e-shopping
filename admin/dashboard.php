<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete_user') {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
        $stmt->execute([$id]);
        setFlash('success', 'User deleted (if not admin).');
    }

    if ($action === 'delete_product') {
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
        setFlash('success', 'Product deleted.');
    }

    redirect('/mukiza-e-shopping/admin/dashboard.php');
}

$users = $pdo->query('SELECT id, full_name, email, role, location, created_at FROM users ORDER BY created_at DESC')->fetchAll();
$products = $pdo->query("SELECT p.id, p.name, p.price, p.location, p.created_at, u.full_name AS seller_name
    FROM products p
    INNER JOIN users u ON p.seller_id = u.id
    ORDER BY p.created_at DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h1 class="h5">Users</h1>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr><th>Name</th><th>Role</th><th>Email</th><th></th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= e($u['full_name']) ?></td>
                                <td><?= e($u['role']) ?></td>
                                <td><?= e($u['email']) ?></td>
                                <td>
                                    <?php if ($u['role'] !== 'admin'): ?>
                                        <form method="POST" onsubmit="return confirm('Delete user?');">
                                            <input type="hidden" name="action" value="delete_user">
                                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5">Products</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                        <tr><th>Product</th><th>Seller</th><th>Price</th><th></th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><?= e($p['name']) ?></td>
                                <td><?= e($p['seller_name']) ?></td>
                                <td>$<?= number_format((float)$p['price'], 2) ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Delete product?');">
                                        <input type="hidden" name="action" value="delete_product">
                                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                        <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
