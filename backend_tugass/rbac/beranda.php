<?php
require_once __DIR__ . '/auth.php';
Auth::wajibRole(['admin', 'editor', 'viewer']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Beranda</title></head>
<body>
<h2>Beranda</h2>
<p>Selamat datang, <b><?= e($_SESSION['user']) ?></b> (role: <?= e($_SESSION['role']) ?>)</p>
<ul>
    <li><a href="beranda.php">Beranda</a></li>
    <?php if (in_array($_SESSION['role'], ['admin', 'editor'], true)): ?>
        <li><a href="editor.php">Editor</a></li>
    <?php endif; ?>
    <?php if ($_SESSION['role'] === 'admin'): ?>
        <li><a href="admin.php">Admin</a></li>
    <?php endif; ?>
    <li><a href="logout.php">Logout</a></li>
</ul>
<p><small>Menu hanya tampilan. Hak akses sebenarnya dicek di server pada setiap halaman.</small></p>
</body>
</html>
