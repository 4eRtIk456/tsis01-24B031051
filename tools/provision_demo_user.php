<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/includes/db.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$username = $argv[1] ?? '';
$password = rtrim(stream_get_contents(STDIN), "\r\n");
$passwordLength = strlen($password);

if (preg_match('/\A[A-Za-z0-9._-]{1,80}\z/D', $username) !== 1
    || $passwordLength < 14
    || $passwordLength > 1024
) {
    fwrite(STDERR, "Invalid username or password length.\n");
    exit(2);
}

$configPath = getenv('PORTFOLIO_PROVISION_CONFIG');
$realConfigPath = is_string($configPath) ? realpath($configPath) : false;
$repositoryRoot = realpath(__DIR__ . '/..');
$publicRoot = realpath(__DIR__ . '/../src');

if ($realConfigPath === false
    || $repositoryRoot === false
    || $publicRoot === false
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

$database = $config['database'];

try {
    $pdo = new PDO($database['dsn'], $database['username'], $database['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $statement = $pdo->prepare(
        'INSERT INTO users (username, password_hash, active) VALUES (:username, :password_hash, 1)'
    );
    $statement->execute([
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
} catch (RuntimeException $error) {
    fwrite(STDERR, 'Provisioning failed (' . $error->getCode() . "). No account was confirmed.\n");
    exit(1);
}

$password = '';
fwrite(STDOUT, "Demo account provisioned.\n");
