<?php
declare(strict_types=1);

const SESSION_IDLE_LIMIT = 1800;

function current_user_id(): ?int
{
    if (!isset($_SESSION['user_id'], $_SESSION['last_activity'])
        || !is_int($_SESSION['user_id'])
        || !is_int($_SESSION['last_activity'])
    ) {
        return null;
    }

    if (time() - $_SESSION['last_activity'] > SESSION_IDLE_LIMIT) {
        destroy_portfolio_session();
        start_portfolio_session();
        return null;
    }

    $_SESSION['last_activity'] = time();

    return $_SESSION['user_id'];
}

function require_authenticated_user(): int
{
    header('Cache-Control: no-store, private');
    header('Pragma: no-cache');
    $userId = current_user_id();

    if ($userId === null) {
        $locale = is_supported_locale($_GET['lang'] ?? null)
            ? $_GET['lang']
            : (is_supported_locale($_COOKIE['portfolio_language'] ?? null) ? $_COOKIE['portfolio_language'] : 'en');
        redirect_local('login.php?lang=' . rawurlencode($locale));
    }

    return $userId;
}
