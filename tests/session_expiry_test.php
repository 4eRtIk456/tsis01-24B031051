<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/includes/security.php';
require_once __DIR__ . '/../src/includes/auth.php';

$temporaryDirectory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . '4ertik-session-test-' . bin2hex(random_bytes(12));
$created = false;

try {
    if (!mkdir($temporaryDirectory, 0700)) {
        throw new RuntimeException('Unable to create an isolated temporary session directory.');
    }
    $created = true;

    if (session_save_path($temporaryDirectory) === false
        || session_name('T6Session' . bin2hex(random_bytes(4))) === false
    ) {
        throw new RuntimeException('Unable to configure the isolated session test.');
    }

    start_portfolio_session();
    $initialId = session_id();
    $_SESSION['user_id'] = 7;
    $_SESSION['last_activity'] = time() - SESSION_IDLE_LIMIT - 1;

    if (current_user_id() !== null
        || session_status() !== PHP_SESSION_ACTIVE
        || isset($_SESSION['user_id'])
        || session_id() === $initialId
    ) {
        throw new RuntimeException('Expired authentication state was not cleared and rotated.');
    }

    fwrite(STDOUT, "PASS: expired session is destroyed, restarted unauthenticated, and receives a new identifier." . PHP_EOL);
} catch (Throwable $error) {
    fwrite(STDERR, "FAIL: session-expiry unit check failed." . PHP_EOL);
    $exitCode = 1;
} finally {
    if (session_status() === PHP_SESSION_ACTIVE) {
        destroy_portfolio_session();
    }

    if ($created && is_dir($temporaryDirectory)) {
        $entries = new FilesystemIterator($temporaryDirectory, FilesystemIterator::SKIP_DOTS);
        foreach ($entries as $entry) {
            if ($entry->isFile() && str_starts_with($entry->getFilename(), 'sess_')) {
                unlink($entry->getPathname());
            }
        }
        rmdir($temporaryDirectory);
    }
}

if (isset($exitCode)) {
    exit($exitCode);
}
