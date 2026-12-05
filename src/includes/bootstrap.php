<?php
declare(strict_types=1);

require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/db.php';

$requestedLocale = $_GET['lang'] ?? null;
$savedLocale = $_COOKIE['portfolio_language'] ?? null;
$locale = resolve_locale($requestedLocale, $savedLocale);

if (is_supported_locale($requestedLocale)) {
    setcookie('portfolio_language', $requestedLocale, [
        'expires' => time() + (365 * 24 * 60 * 60),
        'path' => '/',
        'secure' => request_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

$translations = load_translations($locale);
$currentRoute = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$knownRoutes = ['index.php', 'login.php', 'private.php', '404.php'];

if (!in_array($currentRoute, $knownRoutes, true)) {
    $currentRoute = '404.php';
}

$returnTo = safe_return_route($_GET['return_to'] ?? null);
$isHomePage = $currentRoute === 'index.php';
$backendAvailable = backend_configured();

send_security_headers();
start_portfolio_session();
