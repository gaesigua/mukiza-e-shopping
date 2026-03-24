<?php
require_once __DIR__ . '/../includes/auth.php';

if (isLoggedIn()) {
    redirect('/mukiza-e-shopping/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        setFlash('error', 'Invalid credentials.');
    } else {
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'location' => $user['location'],
        ];

        if ($user['role'] === 'admin') {
            redirect('/mukiza-e-shopping/admin/dashboard.php');
        }
        if ($user['role'] === 'seller') {
            redirect('/mukiza-e-shopping/seller/dashboard.php');
        }
        redirect('/mukiza-e-shopping/index.php');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="row justify-content-center">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Login</h2>
                <form method="POST" id="loginForm" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button class="btn btn-dark w-100" type="submit">Login</button>
                </form>
                <p class="small text-muted mt-3 mb-0">Admin demo: admin@mukiza.com / Admin@123</p>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
