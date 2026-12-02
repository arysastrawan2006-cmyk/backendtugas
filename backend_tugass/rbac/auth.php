<?php
// auth.php - versi OOP dari wajibLogin() dan wajibRole() (tantangan pembahasan)
// Kebijakan: admin boleh membuka editor.php (lihat wajibRole(['editor','admin']) di editor.php)
require_once __DIR__ . '/config.php';

class Auth
{
    const IDLE_TIMEOUT     = 900;    // 15 menit tanpa aktivitas
    const ABSOLUTE_TIMEOUT = 28800;  // 8 jam sejak login

    public static function wajibLogin(): void
    {
        if (empty($_SESSION['login'])) {
            header('Location: login.php');
            exit();
        }

        $now = time();
        $idle = isset($_SESSION['last']) && ($now - $_SESSION['last'] > self::IDLE_TIMEOUT);
        $abs  = isset($_SESSION['start']) && ($now - $_SESSION['start'] > self::ABSOLUTE_TIMEOUT);
        if ($idle || $abs) {
            self::keluar();
            header('Location: login.php?expired=1');
            exit();
        }
        $_SESSION['last'] = $now;
    }

    public static function wajibRole(array $boleh): void
    {
        self::wajibLogin();
        if (!in_array($_SESSION['role'] ?? '', $boleh, true)) {
            http_response_code(403);
            exit('403 - Akses ditolak');
        }
    }

    /** Logout lengkap: kosongkan, hapus cookie, destroy. */
    public static function keluar(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
