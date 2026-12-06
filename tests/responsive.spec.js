const { test, expect } = require('@playwright/test');
const { openHome } = require('./helpers/site');

test('[public] no horizontal overflow at 375, 768, 1440 and 1920 CSS pixels', async ({ page }) => {
    await openHome(page);

    for (const width of [375, 768, 1440, 1920]) {
        await page.setViewportSize({ width, height: 900 });
        const dimensions = await page.evaluate(() => ({
            viewport: document.documentElement.clientWidth,
            document: document.documentElement.scrollWidth,
        }));
        expect(dimensions.document, `overflow at ${width}px`).toBeLessThanOrEqual(dimensions.viewport);
    }
});

test('[public] mobile menu supports keyboard operation and section navigation without reflow', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 812 });
    await openHome(page);
    const menu = page.getByTestId('menu');
    await expect(menu).toBeVisible();
    await expect(menu).toHaveAttribute('aria-expanded', 'false');

    const headerHeight = await page.locator('.site-header').evaluate((element) => element.getBoundingClientRect().height);
    const scrollPosition = await page.evaluate(() => window.scrollY);
    await menu.focus();
    await page.keyboard.press('Enter');
    await expect(menu).toHaveAttribute('aria-expanded', 'true');
    await expect(page.locator('#primary-navigation')).toBeVisible();
    expect(await page.evaluate(() => window.scrollY)).toBe(scrollPosition);
    expect(await page.locator('.site-header').evaluate((element) => element.getBoundingClientRect().height)).toBe(headerHeight);

    await page.keyboard.press('Escape');
    await expect(menu).toHaveAttribute('aria-expanded', 'false');
    await expect(menu).toBeFocused();

    await menu.click();
    await page.locator('.nav-links a[href="#subjects"]').click();
    await expect(menu).toHaveAttribute('aria-expanded', 'false');
    await expect(page).toHaveURL(/#subjects$/);
    await expect(page.locator('#subjects-title')).toBeVisible();
    await expect.poll(() => page.locator('#subjects').evaluate((element) => element.getBoundingClientRect().top))
        .toBeLessThan(180);
    const sectionTop = await page.locator('#subjects').evaluate((element) => element.getBoundingClientRect().top);
    expect(sectionTop).toBeGreaterThanOrEqual(0);
    expect(sectionTop).toBeLessThan(180);
});

test('[public] desktop navigation reaches the selected section', async ({ page }) => {
    await page.setViewportSize({ width: 1440, height: 900 });
    await openHome(page);
    await page.locator('.nav-links a[href="#education"]').click();
    await expect(page).toHaveURL(/#education$/);
    await expect(page.locator('#education-title')).toBeVisible();
    await expect.poll(() => page.locator('#education').evaluate((element) => element.getBoundingClientRect().top))
        .toBeLessThan(180);
    const sectionTop = await page.locator('#education').evaluate((element) => element.getBoundingClientRect().top);
    expect(sectionTop).toBeGreaterThanOrEqual(0);
    expect(sectionTop).toBeLessThan(180);
});

test('[public] skill tags and contribution cards remain visible and wrap within mobile width', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 812 });
    await openHome(page);
    const bounds = await page.evaluate(() => {
        const nodes = [...document.querySelectorAll('.skill-tags li, #projects .contributions-list li')];
        return nodes.map((node) => {
            const rect = node.getBoundingClientRect();
            return { left: rect.left, right: rect.right, width: rect.width };
        });
    });
    expect(bounds.length).toBeGreaterThanOrEqual(20);
    expect(bounds.every(({ left, right, width }) => left >= 0 && right <= 375 && width > 0)).toBe(true);
});
