const { test, expect } = require('@playwright/test');
const { LOCALES, openHome, openMobileMenu } = require('./helpers/site');

async function clickAtCurrentPosition(page, locator) {
    const bounds = await locator.boundingBox();
    if (!bounds) {
        throw new Error('Language control is not visible at the current reading position.');
    }
    await page.mouse.click(bounds.x + bounds.width / 2, bounds.y + bounds.height / 2);
}

test('[public] all five locales render the selected language across metadata and essential controls', async ({ page }) => {
    const titles = new Set();
    const descriptions = new Set();

    for (const locale of LOCALES) {
        await page.goto(`/?lang=${locale}`);
        await expect(page.locator('html')).toHaveAttribute('lang', locale);
        await expect(page.locator('h1')).toBeVisible();
        await expect(page.locator('#education-title')).toBeVisible();
        await expect(page.locator('#contact-title')).toBeVisible();
        await expect(page.locator('#contact-email')).toBeVisible();
        await expect(page.locator('#contact-message')).toBeVisible();
        await expect(page.getByTestId(`lang-${locale}`)).toHaveAttribute('aria-pressed', 'true');
        const inactiveStates = await page.locator(
            `.language-switch button:not([data-testid="lang-${locale}"])`
        ).evaluateAll((buttons) => buttons.map((button) => button.getAttribute('aria-pressed')));
        expect(inactiveStates).toEqual(['false', 'false', 'false', 'false']);
        await expect(page.locator('main img[alt]')).toHaveCount(5);

        titles.add(await page.title());
        descriptions.add(await page.locator('meta[name="description"]').getAttribute('content'));
    }

    expect(titles.size).toBe(LOCALES.length);
    expect(descriptions.size).toBe(LOCALES.length);
});

test('[public] an invalid locale safely falls back to English and a valid preference persists', async ({ page, request }) => {
    await page.goto('/?lang=not-a-locale');
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');

    const preferenceResponse = await request.get('/?lang=ja');
    expect(preferenceResponse.status()).toBe(200);
    expect(preferenceResponse.headers()['set-cookie']).toMatch(/portfolio_language=.*SameSite=Lax/i);
    await page.goto('/?lang=ja');
    await expect(page.locator('html')).toHaveAttribute('lang', 'ja');
    await page.reload();
    await expect(page.locator('html')).toHaveAttribute('lang', 'ja');

    const languageCookie = (await page.context().cookies()).find(({ name }) => name === 'portfolio_language');
    expect(languageCookie).toBeTruthy();
    expect(languageCookie.httpOnly).toBe(true);
});

test('[public] language switching keeps the current route and visible section on desktop and mobile', async ({ page }) => {
    await page.goto('/login.php?lang=en');
    if (await page.getByTestId('menu').isVisible()) {
        await openMobileMenu(page);
    }
    await page.getByTestId('lang-ko').click();
    await expect(page.locator('html')).toHaveAttribute('lang', 'ko');
    await expect(page).toHaveURL(/\/login\.php\?lang=ko/);

    await page.goto('/?lang=en');
    await page.evaluate(() => document.fonts.ready);
    await page.evaluate(() => {
        const section = document.getElementById('subjects');
        const root = document.documentElement;
        const previousBehavior = root.style.scrollBehavior;
        root.style.scrollBehavior = 'auto';
        window.scrollTo(0, section.getBoundingClientRect().top + window.scrollY + 180);
        root.style.scrollBehavior = previousBehavior;
    });
    await page.waitForFunction(() => Math.abs(document.getElementById('subjects').getBoundingClientRect().top + 180) < 3);

    const before = await page.locator('#subjects').evaluate((element) => element.getBoundingClientRect().top);
    const menu = page.getByTestId('menu');
    if (await menu.isVisible()) {
        const sectionBeforeMenu = await page.locator('#subjects').evaluate((element) => element.getBoundingClientRect().top);
        await clickAtCurrentPosition(page, menu);
        await expect(menu).toHaveAttribute('aria-expanded', 'true');
        const sectionAfterMenu = await page.locator('#subjects').evaluate((element) => element.getBoundingClientRect().top);
        expect(Math.abs(sectionAfterMenu - sectionBeforeMenu)).toBeLessThan(3);
    }

    await clickAtCurrentPosition(page, page.getByTestId('lang-ru'));
    await expect(page.locator('html')).toHaveAttribute('lang', 'ru');
    await page.waitForFunction(() => !new URLSearchParams(window.location.search).has('scroll_restore'));
    await page.evaluate(() => document.fonts.ready);
    const after = await page.locator('#subjects').evaluate((element) => element.getBoundingClientRect().top);
    expect(Math.abs(after - before), `reading offset changed from ${before} to ${after}`).toBeLessThan(12);
});

test('[public] language switching from the localized not-found route preserves that route', async ({ page }) => {
    await page.goto('/not-a-real-route?lang=ja');
    await expect(page).toHaveTitle(/\S+/);
    await expect(page.locator('html')).toHaveAttribute('lang', 'ja');
    if (await page.getByTestId('menu').isVisible()) {
        await openMobileMenu(page);
    }
    await page.getByTestId('lang-ko').click();
    await expect(page.locator('html')).toHaveAttribute('lang', 'ko');
    await expect(page).toHaveURL(/\/not-a-real-route\?lang=ko/);
});
