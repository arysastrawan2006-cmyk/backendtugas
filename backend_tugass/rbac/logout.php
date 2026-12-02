<?php
require_once __DIR__ . '/auth.php';
Auth::keluar();
header('Location: login.php');
exit();
