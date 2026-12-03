<?php
/**
 * Stateless Signed-Cookie Auth Helper - Cashoes
 * Menggunakan signed HttpOnly cookie (HMAC-SHA256) agar login tetap stabil
 * baik di localhost maupun di environment serverless seperti Vercel.
 */

define('CASHOES_AUTH_COOKIE', 'cashoes_auth');
define('CASHOES_AUTH_TTL', 60 * 60 * 24 * 7); // 7 hari

function getAuthSecret(): string
{
    $secret = getenv('AUTH_SECRET');
    return ($secret !== false && $secret !== '') ? $secret : 'cashoes-local-secret-key-2026';
}

function base64UrlEncode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode(string $data): string|false
{
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $data .= str_repeat('=', 4 - $remainder);
    }
    return base64_decode(strtr($data, '-_', '+/'), true);
}

function isHttpsRequest(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function setAuthCookie(string $username, string $name): void
{
    $payload = json_encode([
        'user' => $username,
        'name' => $name,
        'exp'  => time() + CASHOES_AUTH_TTL,
    ], JSON_UNESCAPED_UNICODE);

    $payloadB64 = base64UrlEncode($payload);
    $sig = base64UrlEncode(hash_hmac('sha256', $payloadB64, getAuthSecret(), true));
    $token = $payloadB64 . '.' . $sig;

    setcookie(CASHOES_AUTH_COOKIE, $token, [
        'expires'  => time() + CASHOES_AUTH_TTL,
        'path'     => '/',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function getAuthUser(): ?array
{
    $token = $_COOKIE[CASHOES_AUTH_COOKIE] ?? '';
    if ($token === '' || !str_contains($token, '.')) {
        return null;
    }

    [$payloadB64, $sigB64] = explode('.', $token, 2);
    $expectedSig = base64UrlEncode(hash_hmac('sha256', $payloadB64, getAuthSecret(), true));

    if (!hash_equals($expectedSig, $sigB64)) {
        return null;
    }

    $json = base64UrlDecode($payloadB64);
    if ($json === false) {
        return null;
    }

    $data = json_decode($json, true);
    if (!is_array($data) || empty($data['user']) || empty($data['exp'])) {
        return null;
    }

    if ((int)$data['exp'] < time()) {
        return null;
    }

    return [
        'user' => (string)$data['user'],
        'name' => (string)($data['name'] ?? $data['user']),
    ];
}

function clearAuthCookie(): void
{
    setcookie(CASHOES_AUTH_COOKIE, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
