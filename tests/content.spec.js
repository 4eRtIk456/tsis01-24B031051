const { test, expect } = require('@playwright/test');
const { SECTIONS, openHome } = require('./helpers/site');

test('[public] home metadata, section markers and language controls are present', async ({ page }) => {
    const response = await openHome(page);

    expect(response.status()).toBe(200);
    await expect(page).toHaveTitle(/\S+/);
    await expect(page.locator('meta[charset="utf-8" i]')).toHaveCount(1);
    await expect(page.locator('meta[name="viewport"]')).toHaveAttribute(
        'content',
        'width=device-width, initial-scale=1'
    );
    await expect(page.locator('h1')).toHaveCount(1);

    const sections = await page.locator('[data-section]').evaluateAll((nodes) =>
        nodes.map((node) => ({ marker: node.dataset.section, id: node.id }))
    );
    expect(sections.map(({ marker }) => marker).sort()).toEqual([...SECTIONS].sort());
    expect(new Set(sections.map(({ marker }) => marker)).size).toBe(SECTIONS.length);
    expect(sections.every(({ marker, id }) => marker === id)).toBe(true);

    for (const locale of ['kk', 'ru', 'en', 'ja', 'ko']) {
        await expect(page.getByTestId(`lang-${locale}`)).toHaveCount(1);
    }
    await expect(page.getByTestId('menu')).toHaveAttribute('aria-controls', 'primary-navigation');
});

test('[public] approved portrait and four LWBF screenshots load with meaningful alternatives', async ({ page }) => {
    await openHome(page);
    const images = page.locator('main img');
    await expect(images).toHaveCount(5);

    const imagePaths = await images.evaluateAll((nodes) => nodes.map((image) => {
        const url = new URL(image.currentSrc || image.src, window.location.href);
        return url.pathname.toLowerCase();
    }));
    expect(imagePaths).toEqual(expect.arrayContaining([
        '/assets/images/portrait.webp',
        '/assets/images/lwbf-menu.webp',
        '/assets/images/lwbf-gameplay.webp',
        '/assets/images/lwbf-dialogue.webp',
        '/assets/images/lwbf-forest.webp',
    ]));

    for (const image of await images.all()) {
        const alt = await image.getAttribute('alt');
        expect(alt && alt.trim().length).toBeGreaterThan(8);
        await image.scrollIntoViewIfNeeded();
        await expect.poll(() => image.evaluate((element) => element.complete && element.naturalWidth > 0)).toBe(true);
    }
});

test('[public] education, subjects and technical skills match the approved content', async ({ page }) => {
    await openHome(page);

    const education = await page.locator('#education').innerText();
    expect(education).toContain('KBTU');
    expect(education).toContain('111');

    const subjects = await page.locator('#subjects').innerText();
    expect(subjects).toMatch(/Python/i);
    expect(subjects).toMatch(/JavaScript/i);
    expect(subjects).toMatch(/TypeScript/i);
    expect(subjects).toMatch(/Blender/i);
    expect(subjects).toMatch(/Unity/i);
    expect(subjects).toMatch(/Canva/i);
    expect(subjects).not.toMatch(/\b\d{1,3}\s?%/);
    const skillChips = await page.locator('#subjects .skill-tags li').allTextContents();
    expect(skillChips).toHaveLength(15);
    expect(new Set(skillChips).size).toBe(11);
    for (const skill of ['Python', 'Java', 'JavaScript', 'TypeScript', 'C++', 'C#', 'HTML', 'CSS', 'Blender', 'Unity', 'Canva']) {
        expect(skillChips).toContain(skill);
    }
});

test('[public] activities, plans, LWBF story and all nine individual contributions are visible', async ({ page }) => {
    await openHome(page);

    const activities = await page.locator('#activities').innerText();
    for (const interest of ['Mathematics', 'Basketball', 'Music', 'guitar', 'Video games']) {
        expect(activities.toLowerCase()).toContain(interest.toLowerCase());
    }
    await expect(page.locator('#activities .activity-item')).toHaveCount(4);
    await expect(page.locator('#plans')).toContainText(/\S+/);

    const project = await page.locator('#projects').innerText();
    expect(project).toContain('Little Witch in Big Forest');
    expect(project).toContain('Phoebe');
    expect(project).toContain('Ivy');
    expect(project).toMatch(/grief/i);
    expect(project).toMatch(/memory/i);
    expect(project).toMatch(/team/i);
    await expect(page.locator('#projects .contributions-list li')).toHaveCount(9);
    await expect(page.locator('#projects .dialog-team-credit')).toContainText(/\S+/);
});

test('[public] approved profile and team-project links use HTTPS without private contact links', async ({ page }) => {
    await openHome(page);
    const links = await page.locator('#contact .contact-links a').evaluateAll((nodes) =>
        nodes.map((node) => node.href)
    );
    expect(links).toEqual([
        'https://github.com/4eRtIk456',
        'https://gitlab.com/4eRtIk456',
        'https://steamcommunity.com/id/4ertik666/',
        'https://github.com/4eRtIk456/LWBF',
    ]);
    await expect(page.locator('#contact a[href^="mailto:"]')).toHaveCount(0);
    await expect(page.locator('#contact a[href^="tel:"]')).toHaveCount(0);
    await expect(page.locator('#privacy')).toContainText(/\S+/);
});
