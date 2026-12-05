<?php
declare(strict_types=1);

const SUPPORTED_LOCALES = ['kk', 'ru', 'en', 'ja', 'ko'];
const ALLOWED_RETURN_ROUTES = ['private.php', 'index.php'];

function is_supported_locale($value): bool
{
    return is_string($value) && in_array($value, SUPPORTED_LOCALES, true);
}

function resolve_locale($queryLocale, $cookieLocale): string
{
    if (is_supported_locale($queryLocale)) {
        return $queryLocale;
    }

    if (is_supported_locale($cookieLocale)) {
        return $cookieLocale;
    }

    return 'en';
}

function load_translations(string $locale): array
{
    if (!is_supported_locale($locale)) {
        throw new InvalidArgumentException('Unsupported locale.');
    }

    $path = __DIR__ . '/../locales/' . $locale . '.json';
    $contents = file_get_contents($path);

    if ($contents === false) {
        throw new RuntimeException('Unable to read the selected locale dictionary.');
    }

    $translations = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($translations)) {
        throw new RuntimeException('The selected locale dictionary must be a JSON object.');
    }

    foreach ($translations as $key => $value) {
        if (!is_string($key) || !is_string($value) || trim($value) === '') {
            throw new RuntimeException('Locale dictionary entries must be non-empty strings.');
        }
    }

    return $translations;
}

function t(string $key): string
{
    global $translations;

    if (!array_key_exists($key, $translations)) {
        throw new LogicException('Missing locale key: ' . $key);
    }

    return $translations[$key];
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function safe_return_route($route, string $fallback = 'private.php'): string
{
    if (!in_array($fallback, ALLOWED_RETURN_ROUTES, true)) {
        throw new InvalidArgumentException('Invalid return route fallback.');
    }

    return is_string($route) && in_array($route, ALLOWED_RETURN_ROUTES, true)
        ? $route
        : $fallback;
}

function route_url(string $route, string $locale, string $fragment = ''): string
{
    if (!in_array($route, ['index.php', 'login.php', 'private.php', 'contact.php', '404.php'], true)) {
        throw new InvalidArgumentException('Invalid local route.');
    }

    $url = '/' . $route . '?lang=' . rawurlencode(is_supported_locale($locale) ? $locale : 'en');

    if ($fragment !== '' && preg_match('/^[a-z][a-z0-9-]*$/', $fragment) === 1) {
        $url .= '#' . $fragment;
    }

    return $url;
}
