const { test, expect } = require('@playwright/test');
const { openHome } = require('./helpers/site');

test('[public] All, Games and Web filters update project visibility and the localized empty state', async ({ page }) => {
    await openHome(page);
    const card = page.locator('[data-project-card]');
    const filters = page.locator('[data-project-filter]');

    await expect(card).toBeVisible();
    await page.locator('[data-project-filter="games"]').click();
    await expect(card).toBeVisible();
    await expect(page.locator('[data-project-filter="games"]')).toHaveAttribute('aria-pressed', 'true');

    await page.locator('[data-project-filter="web"]').click();
    await expect(card).toBeHidden();
    await expect(page.locator('[data-project-empty]')).toBeVisible();
    await expect(page.locator('[data-project-empty]')).toContainText(/\S+/);

    await page.locator('[data-project-filter="all"]').click();
    await expect(card).toBeVisible();
    await expect(page.locator('[data-project-empty]')).toBeHidden();
    await expect(filters).toHaveCount(3);
});

test('[public] project details dialog has an accessible name, all contributions, Escape close and focus restoration', async ({ page }) => {
    await openHome(page);
    const originalUrl = page.url();
    const opener = page.locator('[data-project-dialog-open]');
    await expect(opener).toBeVisible();
    await opener.click();

    const dialog = page.locator('[data-project-dialog]');
    await expect(dialog).toBeVisible();
    expect(await dialog.evaluate((element) => element.matches(':modal'))).toBe(true);
    await expect(dialog).toHaveAttribute('aria-labelledby', 'project-dialog-title');
    await expect(dialog.locator('#project-dialog-title')).toContainText('Little Witch in Big Forest');
    await expect(dialog.locator('.contributions-list li')).toHaveCount(9);
    await expect(dialog.locator('.dialog-team-credit')).toContainText(/\S+/);
    expect(await dialog.evaluate((element) => element.contains(document.activeElement))).toBe(true);

    await page.keyboard.press('Escape');
    await expect(dialog).toBeHidden();
    await expect(opener).toBeFocused();
    expect(page.url()).toBe(originalUrl);
});

test('[public] screenshot gallery supports previous/next, arrows, Escape and focus restoration', async ({ page }) => {
    await openHome(page);
    const opener = page.locator('[data-gallery-trigger]').nth(0);
    await opener.click();

    const dialog = page.locator('[data-gallery-dialog]');
    const image = dialog.locator('[data-gallery-image]');
    await expect(dialog).toBeVisible();
    await expect(dialog).toHaveAttribute('aria-labelledby', 'gallery-dialog-title');
    await expect.poll(() => image.evaluate((element) => element.complete && element.naturalWidth > 0)).toBe(true);
    await expect(dialog.locator('[data-gallery-count]')).toHaveText('1 / 4');

    await dialog.locator('[data-gallery-previous]').click();
    await expect(dialog.locator('[data-gallery-count]')).toHaveText('4 / 4');
    await expect(image).toHaveAttribute('alt', /\S+/);
    await dialog.locator('[data-gallery-next]').click();
    await expect(dialog.locator('[data-gallery-count]')).toHaveText('1 / 4');
    await page.keyboard.press('ArrowRight');
    await expect(dialog.locator('[data-gallery-count]')).toHaveText('2 / 4');
    await page.keyboard.press('Escape');
    await expect(dialog).toBeHidden();
    await expect(opener).toBeFocused();
});

test('[public] scroll progress updates and back-to-top returns to the introduction', async ({ page }) => {
    await openHome(page);
    const progress = page.locator('[data-scroll-progress]');
    await page.evaluate(() => {
        const root = document.documentElement;
        const previousBehavior = root.style.scrollBehavior;
        root.style.scrollBehavior = 'auto';
        window.scrollTo(0, 360);
        root.style.scrollBehavior = previousBehavior;
    });
    await expect(progress).toBeVisible();
    await expect.poll(async () => Number(await progress.getAttribute('aria-valuenow'))).toBeGreaterThan(0);

    await page.locator('[data-back-to-top]').click();
    await expect(page).toHaveURL(/#intro$/);
    await expect.poll(() => page.evaluate(() => window.scrollY)).toBeLessThan(80);
});
