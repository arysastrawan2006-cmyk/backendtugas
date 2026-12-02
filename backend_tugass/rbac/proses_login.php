<?php
require_once __DIR__ . '/config.php';

$user = trim($_POST['username'] ?? '');
$pass = $_POST['password'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
$stmt->execute([$user]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if ($u && password_verify($pass, $u['password'])) {
    session_regenerate_id(true);               // cegah session fixation
    $_SESSION['login'] = true;
    $_SESSION['user']  = $u['username'];
    $_SESSION['role']  = $u['role'];
    $_SESSION['start'] = time();
    $_SESSION['last']  = time();

    // counter login per user di database (tantangan latihan counter)
    $pdo->prepare('UPDATE users SET login_count = login_count + 1 WHERE id = ?')
        ->execute([$u['id']]);

    header('Location: beranda.php');
    exit();
}

$_SESSION['flash'] = 'Login gagal: username atau password salah.';
header('Location: login.php');
exit();
