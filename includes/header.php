<?php
require_once __DIR__ . '/auth.php';
$user = currentUser();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mukiza E-Shopping</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/mukiza-e-shopping/assets/css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/mukiza-e-shopping/index.php">MUKIZA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/mukiza-e-shopping/index.php">Home</a></li>
                <?php if ($user && $user['role'] === 'seller'): ?>
                    <li class="nav-item"><a class="nav-link" href="/mukiza-e-shopping/seller/dashboard.php">Seller Dashboard</a></li>
                <?php endif; ?>
                <?php if ($user && $user['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="/mukiza-e-shopping/admin/dashboard.php">Admin Dashboard</a></li>
                <?php endif; ?>
                <?php if ($user && $user['role'] === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link" href="/mukiza-e-shopping/customer/profile.php">My Profile</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if ($user): ?>
                    <li class="nav-item"><span class="nav-link">Hi, <?= e($user['full_name']) ?> (<?= e($user['role']) ?>)</span></li>
                    <li class="nav-item"><a class="nav-link" href="/mukiza-e-shopping/auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/mukiza-e-shopping/auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="/mukiza-e-shopping/auth/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php if ($success = getFlash('success')): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>
<?php if ($error = getFlash('error')): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>
