<?php
// Latihan 2 (Dasar): counter kunjungan berbasis session + tombol reset
session_start();

if (isset($_POST['reset'])) {
    $_SESSION['hitung'] = 0;
    header('Location: counter.php');   // PRG: hindari reset ulang saat refresh
    exit();
}

$_SESSION['hitung'] = ($_SESSION['hitung'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Counter</title></head>
<body>
<p>Anda mengunjungi halaman ini <b><?= (int)$_SESSION['hitung'] ?></b> kali.</p>
<form method="post"><button name="reset" value="1">Reset</button></form>
</body>
</html>
