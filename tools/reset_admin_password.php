<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script can only be run from the command line.\n");
}

require_once __DIR__ . '/../config/database.php';

$adminEmail = 'admin@mukiza.com';
$defaultPassword = 'Admin@123';
$newPassword = $argv[1] ?? $defaultPassword;

if (strlen($newPassword) < 8) {
    exit("Password must be at least 8 characters.\n");
}

$passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

$select = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$select->execute([$adminEmail]);
$admin = $select->fetch();

if ($admin) {
    $update = $pdo->prepare('UPDATE users SET password_hash = ?, role = ? WHERE id = ?');
    $update->execute([$passwordHash, 'admin', (int)$admin['id']]);
    echo "Admin password reset for {$adminEmail}.\n";
} else {
    $insert = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role, location) VALUES (?, ?, ?, ?, ?)');
    $insert->execute(['System Admin', $adminEmail, $passwordHash, 'admin', 'Kigali']);
    echo "Admin account created and password set for {$adminEmail}.\n";
}

echo "Done. You can now log in at /mukiza-e-shopping/auth/login.php\n";
