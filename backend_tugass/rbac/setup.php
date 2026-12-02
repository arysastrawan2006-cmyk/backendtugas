<?php
// setup.php - jalankan SEKALI untuk mengisi user contoh, lalu HAPUS file ini.
require_once __DIR__ . '/config.php';

$data = [
    ['admin',  'admin123',  'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer'],
];
$stmt = $pdo->prepare(
    'INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)'
);
foreach ($data as [$u, $p, $r]) {
    $stmt->execute([$u, password_hash($p, PASSWORD_DEFAULT), $r]);
}
echo 'User contoh dibuat. Hapus setup.php sekarang.';
