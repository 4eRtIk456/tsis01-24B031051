<?php
$navigationItems = [
    'education' => t('nav.education'),
    'subjects' => t('nav.subjects'),
    'projects' => t('nav.projects'),
    'activities' => t('nav.activities'),
    'plans' => t('nav.plans'),
    'contact' => t('nav.contact'),
    'privacy' => t('nav.privacy'),
];
?>
<!doctype html>
<html lang="<?= e($locale) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(t('meta.description')) ?>">
    <meta name="theme-color" content="#121116">
    <title><?= e(t('meta.title')) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/main.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content"><?= e(t('skip')) ?></a>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="#intro" aria-label="<?= e(t('nav.home')) ?>">
                <span class="brand-name">4ertik<span aria-hidden="true">.</span></span>
                <span class="brand-caption"><?= e(t('brand.caption')) ?></span>
            </a>
            <button
                class="menu-toggle"
                id="menu-toggle"
                type="button"
                data-testid="menu"
                aria-expanded="false"
                aria-controls="primary-navigation"
                aria-label="<?= e(t('menu.open')) ?>"
                data-close-label="<?= e(t('menu.close')) ?>"
                hidden
            >
                <span class="menu-glyph" aria-hidden="true"></span>
                <span class="menu-label"><?= e(t('menu.label')) ?></span>
            </button>
            <nav class="primary-nav" id="primary-navigation" aria-label="<?= e(t('nav.label')) ?>">
                <ul class="nav-links">
                    <?php foreach ($navigationItems as $sectionId => $label): ?>
                        <li><a href="#<?= e($sectionId) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <form class="language-switch" action="index.php" method="get" aria-label="<?= e(t('language.label')) ?>">
                    <button
                        type="submit"
                        name="lang"
                        value="kk"
                        data-testid="lang-kk"
                        aria-pressed="<?= $locale === 'kk' ? 'true' : 'false' ?>"
                        aria-label="<?= e(t('language.kk')) ?>"
                    >KK</button>
                    <button
                        type="submit"
                        name="lang"
                        value="ru"
                        data-testid="lang-ru"
                        aria-pressed="<?= $locale === 'ru' ? 'true' : 'false' ?>"
                        aria-label="<?= e(t('language.ru')) ?>"
                    >RU</button>
                    <button
                        type="submit"
                        name="lang"
                        value="en"
                        data-testid="lang-en"
                        aria-pressed="<?= $locale === 'en' ? 'true' : 'false' ?>"
                        aria-label="<?= e(t('language.en')) ?>"
                    >EN</button>
                </form>
            </nav>
        </div>
    </header>
