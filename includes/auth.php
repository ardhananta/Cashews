<?php
/**
 * Auth Guard - Cashoes
 * Include file ini di awal setiap halaman yang membutuhkan login.
 * Jika user belum login, akan di-redirect ke login.php.
 */

require_once __DIR__ . '/session.php';

$authUser = getAuthUser();

if ($authUser === null) {
    header('Location: login.php');
    exit;
}

$loggedInUser = $authUser['user'];
$loggedInName = $authUser['name'];
