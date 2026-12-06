<?php
declare(strict_types=1);

$documentRoot = realpath(__DIR__ . '/../src');
$requestedPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($documentRoot === false || !is_string($requestedPath)) {
    http_response_code(400);
    exit;
}

$decodedPath = rawurldecode($requestedPath);

if (preg_match('/(?:^|\/)\.{1,2}(?:\/|$)/', $decodedPath) === 1
    || preg_match('/[\x00-\x1f]/', $decodedPath) === 1
    || preg_match('#^/(?:includes|locales)(?:/|$)#', $decodedPath) === 1
) {
    http_response_code(404);
    require $documentRoot . '/404.php';
    return true;
}

$relativePath = ltrim($decodedPath, '/');

if ($relativePath === '') {
    return false;
}

$target = realpath($documentRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath));

if ($target === false
    || !is_file($target)
    || !str_starts_with($target, rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)
) {
    http_response_code(404);
    require $documentRoot . '/404.php';
    return true;
}

$extension = strtolower(pathinfo($target, PATHINFO_EXTENSION));
$allowedRoutes = ['index.php', 'login.php', 'private.php', 'private-media.php', 'logout.php', 'contact.php', '404.php'];
$routeName = basename($target);

if ($extension === 'php' && in_array($routeName, $allowedRoutes, true)) {
    return false;
}

if (in_array($extension, ['css', 'js', 'svg', 'webp', 'woff2'], true)) {
    return false;
}

http_response_code(404);
require $documentRoot . '/404.php';
return true;
