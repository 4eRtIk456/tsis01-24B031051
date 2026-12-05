<?php
$navigationItems = [
    'education' => t('nav.education'),
    'subjects' => t('nav.subjects'),
    'activities' => t('nav.activities'),
    'projects' => t('nav.projects'),
    'plans' => t('nav.plans'),
    'contact' => t('nav.contact'),
    'privacy' => t('nav.privacy'),
];
$homePrefix = $isHomePage ? '' : route_url('index.php', $locale);
?>
<!doctype html>
<html lang="<?= e($locale) ?>" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(t('meta.description')) ?>">
    <meta name="theme-color" content="#121116" data-theme-color>
    <title><?= e(t('meta.title')) ?></title>
    <link rel="icon" href="/assets/icons/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/main.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content"><?= e(t('skip')) ?></a>
    <div
        class="scroll-progress"
        data-scroll-progress
        role="progressbar"
        aria-valuemin="0"
        aria-valuemax="100"
        aria-valuenow="0"
        aria-label="<?= e(t('scroll.progress')) ?>"
        hidden
    ></div>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="<?= e(route_url('index.php', $locale, 'intro')) ?>" aria-label="<?= e(t('nav.home')) ?>">
                <span class="brand-name">4ertik<span aria-hidden="true">.</span></span>
                <span class="brand-caption"><?= e(t('brand.caption')) ?></span>
            </a>
            <div class="header-controls">
                <button
                    class="theme-toggle"
                    type="button"
                    data-theme-toggle
                    data-light-label="<?= e(t('theme.switch_light')) ?>"
                    data-dark-label="<?= e(t('theme.switch_dark')) ?>"
                    data-light-text="<?= e(t('theme.light')) ?>"
                    data-dark-text="<?= e(t('theme.dark')) ?>"
                    aria-label="<?= e(t('theme.switch_light')) ?>"
                    hidden
                >
                    <span class="theme-icon" aria-hidden="true">◐</span>
                    <span data-theme-label><?= e(t('theme.light')) ?></span>
                </button>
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
            </div>
            <nav class="primary-nav" id="primary-navigation" aria-label="<?= e(t('nav.label')) ?>">
                <ul class="nav-links">
                    <?php foreach ($navigationItems as $sectionId => $label): ?>
                        <li><a href="<?= e($homePrefix . '#' . $sectionId) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= e(route_url('login.php', $locale)) ?>"><?= e(t('nav.secret')) ?></a></li>
                </ul>
                <form class="language-switch" action="/<?= e($currentRoute) ?>" method="get" aria-label="<?= e(t('language.label')) ?>">
                    <?php foreach (SUPPORTED_LOCALES as $languageCode): ?>
                        <button
                            type="submit"
                            name="lang"
                            value="<?= e($languageCode) ?>"
                            data-testid="lang-<?= e($languageCode) ?>"
                            aria-pressed="<?= $locale === $languageCode ? 'true' : 'false' ?>"
                            aria-label="<?= e(t('language.' . $languageCode)) ?>"
                        ><?= e(strtoupper($languageCode)) ?></button>
                    <?php endforeach; ?>
                </form>
            </nav>
        </div>
    </header>
