<?php
declare(strict_types=1);


function runtime_config_path(): ?string
{
    $configuredPath = getenv('PORTFOLIO_CONFIG');
    $publicRoot = realpath(__DIR__ . '/..');

    if ($publicRoot === false) {
        return null;
    }

    // InfinityFree hosting fallback.
    if (!is_string($configuredPath)
        || trim($configuredPath) === '') {

        if (in_array(PHP_SAPI, ['cli', 'cli-server', 'phpdbg'], true)
            || basename($publicRoot) !== 'htdocs') {
            return null;
        }

        $privateDir = $publicRoot . '/_private';
        $candidate = $privateDir . '/private_config.php';

        $protection = @file_get_contents(
            $privateDir . '/.htaccess'
        );

        if ($protection === false
            || trim($protection) !== 'Require all denied'
            || @realpath($candidate) !== $candidate
            || !is_file($candidate)
            || !is_readable($candidate)) {
            return null;
        }

        return $candidate;
    }

    // Original local configuration mechanism.
    $path = realpath($configuredPath);

    if ($path === false || !is_file($path)) {
        return null;
    }

    $publicPrefix = rtrim(
        $publicRoot,
        DIRECTORY_SEPARATOR
    ) . DIRECTORY_SEPARATOR;

    if (str_starts_with(
        strtolower($path),
        strtolower($publicPrefix)
    )) {
        return null;
    }

    return $path;
}


function backend_configured(): bool
{
    if (runtime_config_path() === null) {
        return false;
    }

    try {
        load_runtime_config();
        return true;
    } catch (RuntimeException $error) {
        error_log('Portfolio backend configuration is invalid (' . $error->getCode() . ').');
        return false;
    }
}

function load_runtime_config(): array
{
    $path = runtime_config_path();

    if ($path === null) {
        throw new RuntimeException('Private database configuration is unavailable.');
    }

    if (!defined('PORTFOLIO_CONFIG_LOADER')) {
        define('PORTFOLIO_CONFIG_LOADER', true);
    }

    $config = require $path;

    if (!is_array($config)
        || !isset($config['database'])
        || !is_array($config['database'])
        || !isset($config['database']['dsn'])
        || !is_string($config['database']['dsn'])
        || !str_starts_with($config['database']['dsn'], 'mysql:')
        || !isset($config['database']['username'])
        || !is_string($config['database']['username'])
        || trim($config['database']['username']) === ''
        || !isset($config['database']['password'])
        || !is_string($config['database']['password'])
        || !isset($config['rate_limit_key'])
        || !is_string($config['rate_limit_key'])
        || strlen($config['rate_limit_key']) < 32
        || str_starts_with($config['database']['username'], 'REPLACE_WITH_')
        || str_starts_with($config['rate_limit_key'], 'REPLACE_WITH_')
    ) {
        throw new RuntimeException('Private database configuration is invalid.');
    }

    return $config;
}

function database_connection(): PDO
{
    static $connection;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $config = load_runtime_config();
    $connection = new PDO(
        $config['database']['dsn'],
        $config['database']['username'],
        $config['database']['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]
    );

    return $connection;
}

function rate_limit_allows(PDO $pdo, string $action, string $identity, int $maximum, int $windowSeconds): bool
{
    $config = load_runtime_config();

    if (!in_array($action, ['login-ip', 'login-user', 'contact-ip'], true)
        || $maximum < 1
        || $maximum > 100
        || $windowSeconds < 30
        || $windowSeconds > 86400
    ) {
        throw new InvalidArgumentException('Invalid rate limit parameters.');
    }

    $subjectHash = hash_hmac('sha256', $action . ':' . $identity, $config['rate_limit_key']);
    $expiredBeforeWindow = $windowSeconds;
    $maximumStored = $maximum + 1;
    $statement = $pdo->prepare(
        'INSERT INTO rate_limits (action, subject_hash, window_started_at, attempts)
         VALUES (:action, :subject_hash, UTC_TIMESTAMP(), 1)
         ON DUPLICATE KEY UPDATE
            attempts = IF(
                window_started_at <= DATE_SUB(UTC_TIMESTAMP(), INTERVAL ' . $expiredBeforeWindow . ' SECOND),
                1,
                LEAST(attempts + 1, ' . $maximumStored . ')
            ),
            window_started_at = IF(
                window_started_at <= DATE_SUB(UTC_TIMESTAMP(), INTERVAL ' . $expiredBeforeWindow . ' SECOND),
                UTC_TIMESTAMP(),
                window_started_at
            )'
    );
    $statement->execute([
        'action' => $action,
        'subject_hash' => $subjectHash,
    ]);

    $lookup = $pdo->prepare(
        'SELECT attempts FROM rate_limits WHERE action = :action AND subject_hash = :subject_hash'
    );
    $lookup->execute([
        'action' => $action,
        'subject_hash' => $subjectHash,
    ]);
    $attempts = $lookup->fetchColumn();

    if ($attempts === false) {
        throw new RuntimeException('Rate limit state could not be read.');
    }

    return (int) $attempts <= $maximum;
}

function client_address_identity(): string
{
    $address = $_SERVER['REMOTE_ADDR'] ?? '';

    return is_string($address) && $address !== '' ? $address : 'unknown-client';
}

function unicode_character_count(string $value): ?int
{
    if (preg_match_all('/./us', $value, $matches) === false) {
        return null;
    }

    return count($matches[0]);
}
