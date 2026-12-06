<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/includes/db.php';

function fail_safely(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(2);
}

function fixture_token($value): string
{
    if (!is_string($value) || preg_match('/\A[a-f0-9-]{36}\z/i', $value) !== 1) {
        fail_safely('A valid generated fixture token is required.');
    }

    return $value;
}

function assert_disposable_test_database(PDO $pdo): void
{
    $runtimePath = runtime_config_path();
    $repositoryRoot = realpath(__DIR__ . '/..');

    if ($runtimePath === null || $repositoryRoot === false) {
        fail_safely('External test configuration is unavailable.');
    }

    $repositoryPrefix = rtrim(strtolower($repositoryRoot), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if (str_starts_with(strtolower($runtimePath), $repositoryPrefix)) {
        fail_safely('Test configuration must be outside the repository.');
    }

    $config = load_runtime_config();
    if (strcasecmp($config['database']['username'], 'root') === 0) {
        fail_safely('The MySQL root account is not permitted for tests.');
    }

    $databaseName = $pdo->query('SELECT DATABASE()')->fetchColumn();
    if (!is_string($databaseName) || strcasecmp($databaseName, 'portfolio_test') !== 0) {
        fail_safely('The selected database is not the isolated portfolio_test database.');
    }

    $tables = $pdo->query(
        'SELECT COUNT(*) FROM information_schema.tables
         WHERE table_schema = DATABASE()
           AND table_name IN ("users", "demo_items", "contact_messages", "rate_limits")'
    )->fetchColumn();
    if ((int) $tables !== 4) {
        fail_safely('The disposable test database does not have the expected schema.');
    }
}

function fixture_png(): string
{
    $chunk = static function (string $type, string $data): string {
        return pack('N', strlen($data))
            . $type
            . $data
            . pack('N', crc32($type . $data));
    };

    return "\x89PNG\r\n\x1A\n"
        . $chunk('IHDR', pack('NNCCCCC', 1, 1, 8, 2, 0, 0, 0))
        . $chunk('IDAT', gzcompress("\x00\xFF\x00\x00"))
        . $chunk('IEND', '');
}

function required_test_username(): string
{
    $username = getenv('PORTFOLIO_TEST_USERNAME');
    if (!is_string($username) || preg_match('/\A[A-Za-z0-9._-]{1,80}\z/D', $username) !== 1) {
        fail_safely('A valid test-only account identity is required.');
    }

    return strtolower($username);
}

function test_rate_limit_identities(string $token, string $testUsername): array
{
    return [
        ['login-ip', '127.0.0.1'],
        ['login-user', $testUsername],
        ['login-user', strtolower('t6-rate-' . $token)],
        ['contact-ip', '127.0.0.1'],
    ];
}

function remove_rate_limit_rows(PDO $pdo, array $identities): int
{
    $config = load_runtime_config();
    $delete = $pdo->prepare(
        'DELETE FROM rate_limits WHERE action = :action AND subject_hash = :subject_hash'
    );
    $removed = 0;
    foreach ($identities as [$action, $identity]) {
        $delete->execute([
            'action' => $action,
            'subject_hash' => hash_hmac('sha256', $action . ':' . $identity, $config['rate_limit_key']),
        ]);
        $removed += $delete->rowCount();
    }

    return $removed;
}

try {
    $mode = $argv[1] ?? '';
    $pdo = database_connection();
    assert_disposable_test_database($pdo);

    if ($mode === 'verify') {
        $rateLimitCount = $pdo->query('SELECT COUNT(*) FROM rate_limits')->fetchColumn();
        if ((int) $rateLimitCount !== 0) {
            fail_safely('The disposable test database has pre-existing rate-limit state; no test data was changed.');
        }
        fwrite(STDOUT, "Verified isolated disposable test database and expected schema." . PHP_EOL);
        exit(0);
    }

    $token = fixture_token($argv[2] ?? null);
    if ($mode === 'prepare-login-rate') {
        $testUsername = required_test_username();
        $identities = [
            ['login-ip', '127.0.0.1'],
            ['login-user', $testUsername],
            ['login-user', strtolower('t6-rate-' . $token)],
        ];
        $removed = remove_rate_limit_rows($pdo, $identities);
        fwrite(STDOUT, "Prepared the login-throttling scenario; removed {$removed} prior test-owned counter row(s)." . PHP_EOL);
        exit(0);
    }

    if ($mode === 'prepare-contact') {
        $contactMessage = 'T6 contact fixture ' . $token . " -- ' OR '1'='1";
        $existing = $pdo->prepare('SELECT COUNT(*) FROM contact_messages WHERE message = :message');
        $existing->execute(['message' => $contactMessage]);
        if ((int) $existing->fetchColumn() !== 0) {
            fail_safely('The generated contact fixture already exists; no test data was changed.');
        }

        $removed = remove_rate_limit_rows($pdo, [['contact-ip', '127.0.0.1']]);
        fwrite(STDOUT, "Prepared the contact scenario; removed {$removed} prior test-owned counter row(s)." . PHP_EOL);
        exit(0);
    }

    if ($mode === 'verify-cleanup') {
        $verifyContact = ($argv[3] ?? null) === '--contact';
        if (isset($argv[3]) && !$verifyContact) {
            fail_safely('Unsupported cleanup verification option.');
        }

        $items = $pdo->prepare(
            'SELECT COUNT(*) FROM demo_items WHERE title IN (:text_title, :image_title)'
        );
        $items->execute([
            'text_title' => 'T6 fixture text ' . $token,
            'image_title' => 'T6 fixture image ' . $token,
        ]);
        $contactCount = 0;
        if ($verifyContact) {
            $contacts = $pdo->prepare('SELECT COUNT(*) FROM contact_messages WHERE message = :message');
            $contacts->execute(['message' => 'T6 contact fixture ' . $token . " -- ' OR '1'='1"]);
            $contactCount = (int) $contacts->fetchColumn();
        }
        $rateLimits = $pdo->query('SELECT COUNT(*) FROM rate_limits')->fetchColumn();
        if ((int) $items->fetchColumn() !== 0
            || $contactCount !== 0
            || (int) $rateLimits !== 0
        ) {
            fail_safely('Test-owned fixtures or rate-limit state remain after cleanup.');
        }
        fwrite(STDOUT, 'Verified that synthetic fixtures and test-owned rate-limit state were removed.' . PHP_EOL);
        exit(0);
    }

    if ($mode === 'seed') {
        $existing = $pdo->prepare(
            'SELECT COUNT(*) FROM demo_items WHERE title IN (:text_title, :image_title)'
        );
        $existing->execute([
            'text_title' => 'T6 fixture text ' . $token,
            'image_title' => 'T6 fixture image ' . $token,
        ]);
        if ((int) $existing->fetchColumn() !== 0) {
            fail_safely('Generated fixture collision; no existing rows were changed.');
        }

        $pdo->beginTransaction();
        try {
            $insert = $pdo->prepare(
                'INSERT INTO demo_items (title, body, image_mime, image_data, created_at)
                 VALUES (:title, :body, :mime, :image, UTC_TIMESTAMP())'
            );
            $insert->execute([
                'title' => 'T6 fixture text ' . $token,
                'body' => 'Synthetic text-only content for isolated local regression testing.',
                'mime' => null,
                'image' => null,
            ]);
            $insert->execute([
                'title' => 'T6 fixture image ' . $token,
                'body' => 'Synthetic one-pixel image fixture for protected media testing.',
                'mime' => 'image/png',
                'image' => fixture_png(),
            ]);
            $pdo->commit();
        } catch (Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
        fwrite(STDOUT, "Synthetic demo fixtures created in the verified test database." . PHP_EOL);
        exit(0);
    }

    if ($mode === 'count-contact') {
        $statement = $pdo->prepare(
            'SELECT COUNT(*) FROM contact_messages WHERE message = :message'
        );
        $statement->execute(['message' => 'T6 contact fixture ' . $token . " -- ' OR '1'='1"]);
        fwrite(STDOUT, (string) $statement->fetchColumn() . PHP_EOL);
        exit(0);
    }

    if ($mode === 'cleanup-contact') {
        $statement = $pdo->prepare(
            'DELETE FROM contact_messages WHERE message = :message'
        );
        $statement->execute(['message' => 'T6 contact fixture ' . $token . " -- ' OR '1'='1"]);
        $rateLimits = remove_rate_limit_rows($pdo, [['contact-ip', '127.0.0.1']]);
        fwrite(STDOUT, 'Removed ' . $statement->rowCount() . " test-owned contact fixture row(s) and {$rateLimits} contact counter row(s)." . PHP_EOL);
        exit(0);
    }

    if ($mode === 'cleanup-login-rate') {
        $removed = remove_rate_limit_rows($pdo, test_rate_limit_identities($token, required_test_username()));
        fwrite(STDOUT, "Removed {$removed} test-owned login/contact throttling row(s)." . PHP_EOL);
        exit(0);
    }

    if ($mode === 'cleanup') {
        $cleanupContact = ($argv[3] ?? null) === '--contact';
        if (isset($argv[3]) && !$cleanupContact) {
            fail_safely('Unsupported cleanup option.');
        }

        $contactRows = 0;
        if ($cleanupContact) {
            $contacts = $pdo->prepare('DELETE FROM contact_messages WHERE message = :message');
            $contacts->execute(['message' => 'T6 contact fixture ' . $token . " -- ' OR '1'='1"]);
            $contactRows = $contacts->rowCount();
        }

        $items = $pdo->prepare(
            'DELETE FROM demo_items WHERE title IN (:text_title, :image_title)'
        );
        $items->execute([
            'text_title' => 'T6 fixture text ' . $token,
            'image_title' => 'T6 fixture image ' . $token,
        ]);
        $removedRateLimits = remove_rate_limit_rows($pdo, test_rate_limit_identities($token, required_test_username()));
        fwrite(STDOUT, 'Removed ' . $contactRows . ' contact fixture row(s), '
            . $items->rowCount() . ' demo fixture row(s), and '
            . $removedRateLimits . " test-owned rate-limit row(s)." . PHP_EOL);
        exit(0);
    }

    fail_safely('Unsupported test-fixture operation.');
} catch (Throwable $error) {
    fail_safely('Test database operation failed; details and configuration values were suppressed.');
}
