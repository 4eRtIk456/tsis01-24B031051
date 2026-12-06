<?php
declare(strict_types=1);

function request_is_https(): bool
{
    $httpsValue = $_SERVER['HTTPS'] ?? '';

    return is_string($httpsValue)
        && in_array(strtolower($httpsValue), ['on', '1'], true);
}

function send_security_headers(): void
{
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: DENY');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self' 'unsafe-inline'; script-src 'self'; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
}

function start_portfolio_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => request_is_https(),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    if (!session_start()) {
        throw new RuntimeException('Unable to start a secure session.');
    }
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_token_is_valid($submittedToken): bool
{
    return is_string($submittedToken)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submittedToken);
}

function destroy_portfolio_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return;
    }

    $_SESSION = [];
    $cookie = session_get_cookie_params();

    if (ini_get('session.use_cookies')) {
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookie['path'] ?: '/',
            'domain' => $cookie['domain'] ?? '',
            'secure' => request_is_https(),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }

    session_destroy();
}

function flash_set(string $key, string $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

function flash_take(string $key): ?string
{
    if (!isset($_SESSION['_flash'][$key]) || !is_string($_SESSION['_flash'][$key])) {
        return null;
    }

    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);

    if ($_SESSION['_flash'] === []) {
        unset($_SESSION['_flash']);
    }

    return $value;
}

function redirect_local(string $location): void
{
    $allowed = [
        'index.php',
        'index.php?lang=kk#contact',
        'index.php?lang=ru#contact',
        'index.php?lang=en#contact',
        'index.php?lang=ja#contact',
        'index.php?lang=ko#contact',
    ];

    if (!in_array($location, $allowed, true)
        && preg_match('/^(?:private|login)\.php\?lang=(?:kk|ru|en|ja|ko)$/', $location) !== 1
        && preg_match('/^index\.php\?lang=(?:kk|ru|en|ja|ko)$/', $location) !== 1
    ) {
        throw new InvalidArgumentException('Invalid local redirect.');
    }

    header('Location: ' . $location, true, 303);
    exit;
}

function set_flash_redirect(string $key, string $value, string $locale): void
{
    flash_set($key, $value);
    redirect_local('index.php?lang=' . rawurlencode($locale) . '#contact');
}
