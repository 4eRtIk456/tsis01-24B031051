<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

http_response_code(404);
require __DIR__ . '/includes/header.php';
?>
    <main class="route-main section-wrap" id="main-content" tabindex="-1">
        <section class="route-panel not-found-panel" aria-labelledby="not-found-title">
            <p class="eyebrow"><?= e(t('not_found.code')) ?></p>
            <h1 id="not-found-title"><?= e(t('not_found.title')) ?></h1>
            <p class="route-intro"><?= e(t('not_found.body')) ?></p>
            <a class="button button-primary" href="<?= e(route_url('index.php', $locale)) ?>"><?= e(t('not_found.home')) ?></a>
        </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
