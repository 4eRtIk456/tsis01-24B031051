const { test, expect } = require('@playwright/test');
const { openHome } = require('./helpers/site');

function contrastRatio(foreground, background) {
    const luminance = (color) => {
        const components = color.match(/\d+(?:\.\d+)?/g).slice(0, 3).map(Number);
        const linear = components.map((component) => {
            const channel = component / 255;
            return channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
        });
        return 0.2126 * linear[0] + 0.7152 * linear[1] + 0.0722 * linear[2];
    };

    const first = luminance(foreground);
    const second = luminance(background);
    return (Math.max(first, second) + 0.05) / (Math.min(first, second) + 0.05);
}

test('[public] theme toggle persists and representative text pairs meet WCAG contrast targets', async ({ page }) => {
    await openHome(page);
    const themeButton = page.locator('[data-theme-toggle]');
    await expect(themeButton).toBeVisible();

    for (const theme of ['dark', 'light']) {
        await page.evaluate((selectedTheme) => {
            document.documentElement.dataset.theme = selectedTheme;
        }, theme);
        const colors = await page.evaluate(() => {
            const style = getComputedStyle(document.body);
            const primary = getComputedStyle(document.querySelector('.button-primary'));
            return {
                text: style.color,
                background: style.backgroundColor,
                buttonText: primary.color,
                buttonBackground: primary.backgroundColor,
            };
        });
        expect(contrastRatio(colors.text, colors.background)).toBeGreaterThanOrEqual(4.5);
        expect(contrastRatio(colors.buttonText, colors.buttonBackground)).toBeGreaterThanOrEqual(4.5);
    }

    await page.evaluate(() => {
        document.documentElement.dataset.theme = 'dark';
    });
    await themeButton.click();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');
    await page.reload();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');
    expect(await page.evaluate(() => localStorage.getItem('4ertik-theme'))).toBe('light');
});

test('[public] all eight section eyebrows share the same computed typography and the hero has no trailing line', async ({ page }) => {
    await openHome(page);
    const eyebrows = await page.locator('[data-section] .eyebrow').evaluateAll((nodes) =>
        nodes.map((node) => {
            const style = getComputedStyle(node);
            return {
                fontFamily: style.fontFamily,
                fontSize: style.fontSize,
                fontWeight: style.fontWeight,
                lineHeight: style.lineHeight,
                letterSpacing: style.letterSpacing,
                textTransform: style.textTransform,
                color: style.color,
                marginBottom: style.marginBottom,
            };
        })
    );
    expect(eyebrows).toHaveLength(8);
    for (const style of eyebrows) {
        expect(style.fontSize).toBe('12px');
        expect(style.fontWeight).toBe('600');
        expect(style.lineHeight).toBe('18px');
        expect(style.marginBottom).toBe('16px');
        expect(style.color).not.toBe('rgba(0, 0, 0, 0)');
        expect(style).toEqual(eyebrows[0]);
    }

    const heroDecoration = await page.locator('#intro .eyebrow').evaluate((node) => ({
        before: getComputedStyle(node, '::before').content,
        after: getComputedStyle(node, '::after').content,
    }));
    expect(['none', 'normal', '""']).toContain(heroDecoration.after);
    expect(['none', 'normal', '""']).toContain(heroDecoration.before);
});

test('[public] local fonts load, Kazakh-specific characters are supported and CJK fallbacks are configured', async ({ page }) => {
    const requestedExternalFonts = [];
    page.on('request', (request) => {
        if (/fonts\.googleapis\.com|fonts\.gstatic\.com/i.test(request.url())) {
            requestedExternalFonts.push(request.url());
        }
    });

    await openHome(page, 'kk');
    const kazakhGlyphs = 'ӘәҒғҚқҢңӨөҰұҮүҺһІі';
    const kazakhSupport = await page.evaluate(async (sample) => {
        const [bodyFaces, displayFaces] = await Promise.all([
            document.fonts.load('16px "Golos Text"', sample),
            document.fonts.load('16px "Manrope"', sample),
        ]);
        await document.fonts.ready;
        return {
            bodyFont: getComputedStyle(document.body).fontFamily,
            displayFont: getComputedStyle(document.querySelector('h1')).fontFamily,
            golos: document.fonts.check('16px "Golos Text"', sample),
            manrope: document.fonts.check('16px "Manrope"', sample),
            bodyFaces: bodyFaces.map((face) => face.family),
            displayFaces: displayFaces.map((face) => face.family),
        };
    }, kazakhGlyphs);
    expect(kazakhSupport.bodyFont).toContain('Golos Text');
    expect(kazakhSupport.displayFont).toContain('Manrope');
    expect(kazakhSupport.golos).toBe(true);
    expect(kazakhSupport.manrope).toBe(true);
    expect(kazakhSupport.bodyFaces).toContain('Golos Text');
    expect(kazakhSupport.displayFaces).toContain('Manrope');

    for (const [locale, expectedFallback] of [['ja', 'Noto Sans JP'], ['ko', 'Noto Sans KR']]) {
        await openHome(page, locale);
        const fontStack = await page.locator('body').evaluate((element) => getComputedStyle(element).fontFamily);
        expect(fontStack).toContain(expectedFallback);
        await expect(page.locator('#intro-title')).toContainText(/\S+/);
    }
    expect(requestedExternalFonts).toEqual([]);
});

test('[public] reduced motion keeps content visible and minimizes decorative motion', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await openHome(page);
    await expect(page.locator('#intro-title')).toBeVisible();
    await expect(page.locator('#education-title')).toBeVisible();
    await expect(page.locator('#projects-title')).toBeVisible();
    expect(await page.evaluate(() => matchMedia('(prefers-reduced-motion: reduce)').matches)).toBe(true);

    const revealState = await page.locator('#education-title').evaluate((element) => {
        const style = getComputedStyle(element);
        const petal = getComputedStyle(document.querySelector('.sakura-petal'));
        return {
            opacity: style.opacity,
            visibility: style.visibility,
            animationDuration: petal.animationDuration,
            transitionDuration: style.transitionDuration,
        };
    });
    expect(Number(revealState.opacity)).toBeGreaterThan(0.95);
    expect(revealState.visibility).toBe('visible');
    expect(Number.parseFloat(revealState.animationDuration)).toBeLessThanOrEqual(0.00001);
    expect(Number.parseFloat(revealState.transitionDuration)).toBeLessThanOrEqual(0.00001);
});

test('[public] core portfolio content remains readable without JavaScript', async ({ browser, baseURL }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    try {
        const page = await context.newPage();
        await page.goto(`${baseURL}/?lang=en`);
        await expect(page.locator('#intro-title')).toBeVisible();
        for (const section of ['education', 'subjects', 'projects', 'activities', 'plans', 'contact', 'privacy']) {
            await expect(page.locator(`#${section}`)).toBeVisible();
        }
        await expect(page.locator('#projects .project-feature')).toBeVisible();
        await expect(page.locator('[data-project-filters]')).toBeHidden();
        await expect(page.locator('#contact-email')).toBeVisible();
    } finally {
        await context.close();
    }
});

test('[public] skip link and page landmarks are keyboard accessible', async ({ page }) => {
    await openHome(page);
    await expect(page.getByRole('banner')).toBeVisible();
    await expect(page.getByRole('main')).toBeVisible();
    await expect(page.getByRole('contentinfo')).toBeVisible();

    const skipLink = page.locator('.skip-link');
    if (test.info().project.name !== 'webkit-desktop') {
        await page.keyboard.press('Tab');
        await expect(skipLink).toBeFocused();
    } else {
        await skipLink.focus();
        await expect(skipLink).toBeFocused();
    }
    expect(await skipLink.evaluate((element) => getComputedStyle(element).outlineStyle)).not.toBe('none');
    await page.keyboard.press('Enter');
    await expect(page).toHaveURL(/#main-content$/);
    await expect(page.locator('#main-content')).toBeFocused();
});
