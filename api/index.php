<?php
/**
 * Vercel Serverless Front Controller - Cashoes
 * Mengarahkan request dari Vercel ke file PHP di root project.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

switch ($path) {
    case '/':
    case '/index.php':
        require __DIR__ . '/../index.php';
        break;

    case '/login':
    case '/login.php':
        require __DIR__ . '/../login.php';
        break;

    case '/order':
    case '/order.php':
        require __DIR__ . '/../order.php';
        break;

    case '/logout':
    case '/logout.php':
        require __DIR__ . '/../logout.php';
        break;

    default:
        http_response_code(404);
        echo '404 - Halaman tidak ditemukan';
        break;
}
