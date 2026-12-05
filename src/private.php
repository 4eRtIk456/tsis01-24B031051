<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';

$userId = require_authenticated_user();
$items = [];
$privateDataUnavailable = false;

try {
    $statement = database_connection()->prepare(
        'SELECT id, title, body FROM demo_items ORDER BY created_at DESC, id DESC LIMIT 50'
    );
    $statement->execute();
    $items = $statement->fetchAll();
} catch (RuntimeException $error) {
    error_log('Private demonstration content unavailable (' . $error->getCode() . ').');
    $privateDataUnavailable = true;
}

require __DIR__ . '/includes/header.php';
?>
    <main class="route-main section-wrap" id="main-content" tabindex="-1">
        <section class="route-panel" aria-labelledby="private-title">
            <p class="eyebrow"><?= e(t('private.eyebrow')) ?></p>
            <h1 id="private-title"><?= e(t('private.title')) ?></h1>
            <p class="route-intro"><?= e(t('private.intro')) ?></p>
            <p class="notice" role="status"><?= e(t('private.safe_notice')) ?></p>
            <?php if ($privateDataUnavailable): ?>
                <p class="notice notice-warning" role="alert"><?= e(t('private.unavailable')) ?></p>
            <?php elseif ($items === []): ?>
                <p class="empty-state"><?= e(t('private.empty')) ?></p>
            <?php else: ?>
                <div class="private-items">
                    <?php foreach ($items as $item): ?>
                        <article class="private-item">
                            <h2><?= e((string) $item['title']) ?></h2>
                            <p><?= nl2br(e((string) $item['body'])) ?></p>
                            <?php if (is_int($item['id']) || ctype_digit((string) $item['id'])): ?>
                                <img
                                    src="private-media.php?id=<?= e((string) $item['id']) ?>&amp;lang=<?= e($locale) ?>"
                                    alt="<?= e(t('private.media_alt')) ?>"
                                    loading="lazy"
                                >
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="lang" value="<?= e($locale) ?>">
                <button class="button button-secondary" type="submit"><?= e(t('private.logout')) ?></button>
            </form>
            <a class="text-link" href="<?= e(route_url('index.php', $locale)) ?>"><?= e(t('private.home')) ?></a>
        </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
