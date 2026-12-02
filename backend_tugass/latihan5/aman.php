<?php
// Latihan 5: versi yang sudah diperbaiki
// Prasyarat: tabel users dari ../rbac/db.sql (password disimpan dengan password_hash)

// [Celah 6] Sesi aman sebelum session_start()
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']),   // true di HTTPS
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
session_start();

$pdo = new PDO('mysql:host=localhost;dbname=praktikum_session;charset=utf8mb4',
               'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // [Celah 6] input dicek dengan ?? dan trim, bukan diakses langsung
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';

    // [Celah 1] tidak ada kredensial hard-coded; verifikasi hash dari DB (prepared statement)
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$user]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);           // [Celah 2] anti session fixation
        $_SESSION['login'] = true;
        $_SESSION['user']  = $u['username'];
        $_SESSION['role']  = $u['role'];       // [Celah 3] role di session, bukan cookie
        // [Celah 4] tidak ada cookie role. Jika perlu cookie lain: HttpOnly, Secure, SameSite, umur seperlunya
    }
}

// [Celah 5] XSS: output di-escape
echo 'Halo ' . htmlspecialchars($_GET['nama'] ?? '', ENT_QUOTES, 'UTF-8');
