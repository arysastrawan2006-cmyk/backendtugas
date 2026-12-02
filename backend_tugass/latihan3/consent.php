<?php
// Latihan 3 (Tantangan): banner persetujuan cookie (consent), berlaku 1 tahun
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setuju'])) {
    setcookie('consent', 'ya', [
        'expires'  => time() + 365 * 24 * 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: consent.php');
    exit();
}
$sudahSetuju = isset($_COOKIE['consent']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Consent</title></head>
<body>
<h2>Halaman dengan banner cookie</h2>
<p>Isi halaman...</p>

<?php if (!$sudahSetuju): ?>
    <div style="position:fixed;bottom:0;left:0;right:0;background:#1f3a6e;color:#fff;padding:12px">
        Situs ini memakai cookie untuk meningkatkan pengalaman Anda.
        <form method="post" style="display:inline">
            <button name="setuju" value="1">Setuju</button>
        </form>
    </div>
<?php endif; ?>
</body>
</html>
