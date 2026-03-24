<?php
require_once __DIR__ . '/../includes/auth.php';

if (isLoggedIn()) {
    redirect('/mukiza-e-shopping/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'customer';
    $location = trim($_POST['location'] ?? '');

    if ($fullName === '' || $email === '' || $password === '' || $location === '') {
        setFlash('error', 'All fields are required.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Enter a valid email address.');
    } elseif (strlen($password) < 8) {
        setFlash('error', 'Password must be at least 8 characters.');
    } elseif (!in_array($role, ['seller', 'customer'], true)) {
        setFlash('error', 'Invalid role selected.');
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            setFlash('error', 'Email already exists.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role, location) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([$fullName, $email, $hash, $role, $location]);
            setFlash('success', 'Registration successful. Please login.');
            redirect('/mukiza-e-shopping/auth/login.php');
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Create account</h2>
                <form method="POST" id="registerForm" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" minlength="8" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="customer">Customer</option>
                            <option value="seller">Seller</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" name="location" required>
                    </div>
                    <button class="btn btn-dark w-100" type="submit">Register</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
