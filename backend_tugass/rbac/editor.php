<?php
require_once __DIR__ . '/auth.php';
Auth::wajibRole(['editor', 'admin']);   // kebijakan: admin boleh masuk editor
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Editor</title></head>
<body>
<h2>Halaman Editor</h2>
<p>Halo <?= e($_SESSION['user']) ?>, Anda dapat mengelola konten.</p>
<a href="beranda.php">Kembali</a> | <a href="logout.php">Logout</a>
</body>
</html>
