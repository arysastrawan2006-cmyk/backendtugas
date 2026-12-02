<?php
$sah  = ['terang', 'gelap'];
$tema = in_array($_COOKIE['tema'] ?? '', $sah, true) ? $_COOKIE['tema'] : 'terang';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Halaman Lain</title>
<style>body{<?= $tema === 'gelap' ? 'background:#222;color:#eee' : 'background:#fff;color:#000' ?>}</style>
</head>
<body>
<h2>Halaman lain</h2>
<p>Tema aktif: <b><?= htmlspecialchars($tema) ?></b> (dibaca dari cookie).</p>
<a href="tema.php">Kembali</a>
</body>
</html>
