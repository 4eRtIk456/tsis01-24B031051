const { expect } = require('@playwright/test');

const LOCALES = ['kk', 'ru', 'en', 'ja', 'ko'];
const SECTIONS = [
    'intro',
    'education',
    'subjects',
    'activities',
    'projects',
    'plans',
    'contact',
    'privacy',
];

async function openHome(page, locale = 'en') {
    return page.goto(`/?lang=${encodeURIComponent(locale)}`);
}

async function openMobileMenu(page) {
    const menu = page.getByTestId('menu');

    if (await menu.isVisible()) {
        await menu.click();
        await expect(menu).toHaveAttribute('aria-expanded', 'true');
    }

    return menu;
}

async function readSessionCookie(context, baseURL) {
    const cookies = await context.cookies(baseURL);
    const cookie = cookies.find(({ name }) => name === 'PHPSESSID');
    return cookie ? cookie.value : null;
}

module.exports = {
    LOCALES,
    SECTIONS,
    openHome,
    openMobileMenu,
    readSessionCookie,
};
