<?php
declare(strict_types=1);

require_once __DIR__ . '/i18n.php';

$requestedLocale = $_GET['lang'] ?? null;
$savedLocale = $_COOKIE['portfolio_language'] ?? null;
$locale = resolve_locale($requestedLocale, $savedLocale);

if (is_supported_locale($requestedLocale)) {
    $isSecureRequest = isset($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== ''
        && strtolower((string) $_SERVER['HTTPS']) !== 'off';

    setcookie('portfolio_language', $requestedLocale, [
        'expires' => time() + (365 * 24 * 60 * 60),
        'path' => '/',
        'secure' => $isSecureRequest,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

$translations = load_translations($locale);
