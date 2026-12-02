<?php
// Latihan akhir: counter jumlah login memakai cookie
// Catatan: setcookie() sebelum echo, cast (int) agar nilai aman.
// Cookie bisa diubah pengguna, jadi jangan untuk data penting.
$n = isset($_COOKIE['login_count'])
    ? (int)$_COOKIE['login_count'] + 1
    : 1;

setcookie('login_count', (string)$n, [
    'expires'  => time() + 30 * 24 * 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

echo "Anda sudah login sebanyak $n kali.";
