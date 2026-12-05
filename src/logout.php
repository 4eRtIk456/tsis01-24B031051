<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';

header('Cache-Control: no-store, private');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
} elseif (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
} else {
    $locale = is_supported_locale($_POST['lang'] ?? null) ? $_POST['lang'] : $locale;
    destroy_portfolio_session();
    redirect_local('index.php?lang=' . rawurlencode($locale));
}

require __DIR__ . '/includes/header.php';
?>
    <main class="route-main section-wrap" id="main-content" tabindex="-1">
        <section class="route-panel" aria-labelledby="logout-title">
            <p class="eyebrow"><?= e(t('logout.eyebrow')) ?></p>
            <h1 id="logout-title"><?= e(t('logout.title')) ?></h1>
            <p class="notice notice-warning" role="alert"><?= e($_SERVER['REQUEST_METHOD'] === 'POST' ? t('logout.csrf') : t('logout.method_not_allowed')) ?></p>
            <a class="button button-primary" href="<?= e(route_url('index.php', $locale)) ?>"><?= e(t('logout.home')) ?></a>
        </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
