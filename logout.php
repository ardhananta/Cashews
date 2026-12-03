<?php
/**
 * Logout - Cashoes
 * Hapus cookie autentikasi dan redirect ke halaman login.
 */

require_once __DIR__ . '/includes/session.php';

clearAuthCookie();
header('Location: login.php');
exit;
