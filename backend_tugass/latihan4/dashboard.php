<?php
// Latihan 4 (Menengah): idle timeout 2 menit + (Tantangan) fingerprint User-Agent
session_start();

if (empty($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

$batas = 120;   // 2 menit tidak aktif

// Idle timeout
if (isset($_SESSION['last']) && time() - $_SESSION['last'] > $batas) {
    session_unset();
    session_destroy();
    header('Location: login.php?expired=1');   // pesan: "Sesi Anda berakhir"
    exit();
}
$_SESSION['last'] = time();

// Fingerprint sederhana: hash User-Agent
$fp = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
if (!isset($_SESSION['fp'])) {
    $_SESSION['fp'] = $fp;                     // simpan saat pertama
} elseif (!hash_equals($_SESSION['fp'], $fp)) {
    session_unset();
    session_destroy();                         // beda browser/UA: logout paksa
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Dashboard</title></head>
<body>
<h2>Dashboard</h2>
<p>Halo, <?= htmlspecialchars($_SESSION['user']) ?>. Diamkan 2 menit lalu refresh untuk melihat timeout.</p>
</body>
</html>
