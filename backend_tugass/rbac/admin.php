<?php
require_once __DIR__ . '/auth.php';
Auth::wajibRole(['admin']);

$rows = $pdo->query('SELECT username, role, login_count FROM users ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Admin</title></head>
<body>
<h2>Halaman Admin</h2>
<table border="1" cellpadding="6">
    <tr><th>Username</th><th>Role</th><th>Jumlah login</th></tr>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['username']) ?></td>
            <td><?= e($r['role']) ?></td>
            <td><?= (int)$r['login_count'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<a href="beranda.php">Kembali</a> | <a href="logout.php">Logout</a>
</body>
</html>
