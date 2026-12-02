<?php
require_once __DIR__ . '/config.php';

$flash = $_SESSION['flash'] ?? null;   // flash message: tampil sekali
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($flash): ?>
    <p style="color:red"><?= e($flash) ?></p>
<?php endif; ?>
<?php if (isset($_GET['expired'])): ?>
    <p style="color:orange">Sesi Anda berakhir. Silakan login kembali.</p>
<?php endif; ?>
<form action="proses_login.php" method="post">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
</body>
</html>
