<?php
// Latihan 3 (Menengah): sapaan pengunjung dari cookie + htmlspecialchars()
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    if ($nama !== '' && mb_strlen($nama) <= 50) {
        setcookie('nama_pengunjung', $nama, [
            'expires'  => time() + 30 * 24 * 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    header('Location: sapaan.php');
    exit();
}
$nama = $_COOKIE['nama_pengunjung'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Sapaan</title></head>
<body>
<?php if ($nama !== ''): ?>
    <h2>Selamat datang kembali, <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></h2>
<?php else: ?>
    <form method="post">
        <input name="nama" placeholder="Nama Anda" maxlength="50" required>
        <button>Simpan</button>
    </form>
<?php endif; ?>
</body>
</html>
