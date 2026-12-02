<?php
// Latihan 3 (Dasar): pilihan tema dalam cookie 30 hari + reset
// setcookie() harus dipanggil sebelum output apa pun.
$sah = ['terang', 'gelap'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset'])) {
        setcookie('tema', '', time() - 3600, '/');
    } else {
        $pilih = $_POST['tema'] ?? 'terang';
        if (in_array($pilih, $sah, true)) {          // whitelist
            setcookie('tema', $pilih, [
                'expires'  => time() + 30 * 24 * 3600,
                'path'     => '/',
                'secure'   => false,                  // true jika HTTPS
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }
    header('Location: tema.php');
    exit();
}

$tema = in_array($_COOKIE['tema'] ?? '', $sah, true) ? $_COOKIE['tema'] : 'terang';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pilih Tema</title>
<style>body{<?= $tema === 'gelap' ? 'background:#222;color:#eee' : 'background:#fff;color:#000' ?>}</style>
</head>
<body>
<h2>Pilih tema</h2>
<form method="post">
    <label><input type="radio" name="tema" value="terang" <?= $tema === 'terang' ? 'checked' : '' ?>> Terang</label>
    <label><input type="radio" name="tema" value="gelap"  <?= $tema === 'gelap'  ? 'checked' : '' ?>> Gelap</label>
    <button>Simpan</button>
    <button name="reset" value="1">Reset</button>
</form>
<p><a href="halaman_lain.php">Buka halaman lain</a></p>
</body>
</html>
