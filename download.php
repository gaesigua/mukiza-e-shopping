<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$fileId = (int)($_GET['file_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM product_files WHERE id = ? LIMIT 1');
$stmt->execute([$fileId]);
$file = $stmt->fetch();

if (!$file) {
    http_response_code(404);
    exit('File not found');
}

$baseDir = realpath(__DIR__);
$fullPath = realpath(__DIR__ . '/' . ltrim($file['file_path'], '/'));

if (!$fullPath || !str_starts_with($fullPath, $baseDir) || !is_file($fullPath)) {
    http_response_code(404);
    exit('Invalid file path');
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file['original_name']) . '"');
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);
exit;
