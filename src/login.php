<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';

$loginError = null;
$statusCode = 200;
$returnTo = safe_return_route($_POST['return_to'] ?? $_GET['return_to'] ?? null);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        $loginError = 'login.csrf';
        $statusCode = 400;
    } else {
        $username = $_POST['username'] ?? null;
        $password = $_POST['password'] ?? null;
        $username = is_string($username) ? trim($username) : '';
        $password = is_string($password) ? $password : '';

        if (preg_match('/\A[A-Za-z0-9._-]{1,80}\z/D', $username) !== 1
            || strlen($password) < 1
            || strlen($password) > 1024
        ) {
            $loginError = 'login.invalid';
        } else {
            try {
                $pdo = database_connection();
                $clientAllowed = rate_limit_allows($pdo, 'login-ip', client_address_identity(), 5, 900);
                $accountAllowed = rate_limit_allows($pdo, 'login-user', strtolower($username), 5, 900);

                if (!$clientAllowed || !$accountAllowed) {
                    $loginError = 'login.rate_limited';
                    $statusCode = 429;
                } else {
                    $statement = $pdo->prepare(
                        'SELECT id, password_hash FROM users WHERE username = :username AND active = 1 LIMIT 1'
                    );
                    $statement->execute(['username' => $username]);
                    $user = $statement->fetch();

                    if (is_array($user) && password_verify($password, (string) $user['password_hash'])) {
                        if (!session_regenerate_id(true)) {
                            throw new RuntimeException('Unable to rotate the session identifier.');
                        }

                        $_SESSION = [
                            'user_id' => (int) $user['id'],
                            'last_activity' => time(),
                            'csrf_token' => bin2hex(random_bytes(32)),
                        ];

                        $destination = $returnTo . '?lang=' . rawurlencode($locale);
                        redirect_local($destination);
                    }

                    $loginError = 'login.invalid';
                }
            } catch (RuntimeException $error) {
                error_log('Portfolio authentication unavailable (' . $error->getCode() . ').');
                $loginError = 'login.unavailable';
                $statusCode = 503;
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    $loginError = 'login.method_not_allowed';
}

http_response_code($statusCode);
require __DIR__ . '/includes/header.php';
?>
    <main class="route-main section-wrap" id="main-content" tabindex="-1">
        <section class="route-panel" aria-labelledby="login-title">
            <p class="eyebrow"><?= e(t('login.eyebrow')) ?></p>
            <h1 id="login-title"><?= e(t('login.title')) ?></h1>
            <p class="route-intro"><?= e(t('login.intro')) ?></p>
            <?php if (!$backendAvailable): ?>
                <p class="notice notice-warning" role="status"><?= e(t('login.backend_unavailable')) ?></p>
            <?php endif; ?>
            <?php if ($loginError !== null): ?>
                <p class="notice notice-warning" role="alert"><?= e(t($loginError)) ?></p>
            <?php endif; ?>
            <form class="stacked-form" method="post" action="<?= e(route_url('login.php', $locale)) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
                <label for="username"><?= e(t('login.username')) ?></label>
                <input id="username" name="username" type="text" maxlength="80" autocomplete="username" required>
                <label for="password"><?= e(t('login.password')) ?></label>
                <input id="password" name="password" type="password" maxlength="1024" autocomplete="current-password" required>
                <button class="button button-primary" type="submit"><?= e(t('login.submit')) ?></button>
            </form>
            <a class="text-link" href="<?= e(route_url('index.php', $locale)) ?>"><?= e(t('login.home')) ?></a>
        </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
