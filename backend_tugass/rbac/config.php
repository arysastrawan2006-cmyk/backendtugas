<?php
// config.php - koneksi database + sesi aman (dipakai semua halaman)
$HTTPS = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $HTTPS,      // true otomatis jika memakai HTTPS (localhost = false)
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
session_start();

$pdo = new PDO(
    'mysql:host=localhost;dbname=praktikum_session;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
