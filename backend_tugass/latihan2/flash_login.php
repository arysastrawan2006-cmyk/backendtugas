<?php
// Latihan 2 (Tantangan): flash message saat login gagal
// Satu file: form + proses. Demo: admin / 123
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === 'admin' && $p === '123') {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        echo 'Login berhasil.';
        exit();
    }
    $_SESSION['flash'] = 'Login gagal: username atau password salah.';
    header('Location: flash_login.php');   // redirect, pesan dibaca di request berikutnya
    exit();
}

// Ambil lalu hapus: pesan hanya tampil sekali
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Flash message</title></head>
<body>
<?php if ($flash): ?>
    <p style="color:red"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
<form method="post">
    <input name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button>Login</button>
</form>
<p><small>Coba salah login lalu refresh: pesan hilang.</small></p>
</body>
</html>
