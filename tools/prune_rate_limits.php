<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$configPath = getenv('PORTFOLIO_PROVISION_CONFIG');
$realConfigPath = is_string($configPath) ? realpath($configPath) : false;
$repositoryRoot = realpath(__DIR__ . '/..');

if ($realConfigPath === false
    || $repositoryRoot === false
    || !is_file($realConfigPath)
    || str_starts_with(
        strtolower($realConfigPath),
        strtolower(rtrim($repositoryRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)
    )
) {
    fwrite(STDERR, "Provisioning configuration must exist outside the repository.\n");
    exit(2);
}

$config = require $realConfigPath;

if (!is_array($config)
    || !isset($config['database'])
    || !is_array($config['database'])
    || !isset($config['database']['dsn'], $config['database']['username'], $config['database']['password'])
    || !is_string($config['database']['dsn'])
    || !str_starts_with($config['database']['dsn'], 'mysql:')
    || !is_string($config['database']['username'])
    || $config['database']['username'] === ''
    || !is_string($config['database']['password'])
) {
    fwrite(STDERR, "Provisioning configuration is invalid.\n");
    exit(2);
}

try {
    $pdo = new PDO(
        $config['database']['dsn'],
        $config['database']['username'],
        $config['database']['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $deleted = $pdo->exec(
        'DELETE FROM rate_limits WHERE window_started_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 DAY)'
    );
} catch (RuntimeException $error) {
    fwrite(STDERR, 'Rate-limit cleanup failed (' . $error->getCode() . ").\n");
    exit(1);
}

fwrite(STDOUT, 'Expired rate-limit rows removed: ' . (int) $deleted . "\n");
