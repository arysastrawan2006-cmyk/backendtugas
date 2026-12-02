<?php
// Latihan 4 (Menengah): form login demo (admin / 123)
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['username'] ?? '') === 'admin' && ($_POST['password'] ?? '') === '123') {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user']  = 'admin';
        $_SESSION['last']  = time();
        header('Location: dashboard.php');
        exit();
    }
    $gagal = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>
<?php if (isset($_GET['expired'])): ?>
    <p style="color:orange">Sesi Anda berakhir</p>
<?php endif; ?>
<?php if (!empty($gagal)): ?>
    <p style="color:red">Login gagal</p>
<?php endif; ?>
<form method="post">
    <input name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button>Login</button>
</form>
</body>
</html>
