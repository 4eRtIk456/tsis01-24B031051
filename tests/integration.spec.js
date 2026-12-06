const { execFileSync } = require('node:child_process');
const { randomUUID } = require('node:crypto');
const path = require('node:path');
const { test, expect } = require('@playwright/test');
const { readSessionCookie } = require('./helpers/site');

const php = process.env.PHP_BINARY || 'php';
const fixtureScript = path.join(__dirname, 'test-database.php');
const configured = process.env.PLAYWRIGHT_INTEGRATION === '1'
    && Boolean(process.env.PORTFOLIO_TEST_CONFIG)
    && Boolean(process.env.PORTFOLIO_TEST_USERNAME)
    && Boolean(process.env.PORTFOLIO_TEST_PASSWORD);
test.describe('[integration] isolated MySQL flows', () => {
    test.skip(!configured, 'Requires explicit disposable test DB config and test-only credentials.');

    let fixtureToken;
    let fixturesSeeded = false;
    let contactScenarioPrepared = false;
    let contactCleanupRequired = false;

    test.beforeAll(() => {
        fixtureToken = randomUUID();
        execFileSync(php, [fixtureScript, 'seed', fixtureToken], {
            env: process.env,
            stdio: 'pipe',
        });
        fixturesSeeded = true;
    });

    test.afterAll(() => {
        if (fixtureToken && fixturesSeeded) {
            const cleanupArgs = [fixtureScript, 'cleanup', fixtureToken];
            if (contactCleanupRequired) {
                cleanupArgs.push('--contact');
            }
            execFileSync(php, cleanupArgs, {
                env: process.env,
                stdio: 'pipe',
            });
            const verificationArgs = [fixtureScript, 'verify-cleanup', fixtureToken];
            if (contactScenarioPrepared) {
                verificationArgs.push('--contact');
            }
            const cleanupVerification = execFileSync(php, verificationArgs, {
                env: process.env,
                encoding: 'utf8',
                stdio: ['ignore', 'pipe', 'pipe'],
            }).trim();
            console.log(cleanupVerification);
        }
    });

    test('valid authentication rotates the session, renders private text and image, then logout denies access @integration', async ({ page, baseURL }) => {
        test.skip(test.info().project.name !== 'chromium-desktop', 'Database state tests run once in Chromium desktop.');
        execFileSync(php, [fixtureScript, 'prepare-login-rate', fixtureToken], {
            env: process.env,
            stdio: 'pipe',
        });
        await page.goto('/login.php?lang=en');
        const oldSession = await readSessionCookie(page.context(), baseURL);
        expect(oldSession).toBeTruthy();

        await page.locator('#username').fill(process.env.PORTFOLIO_TEST_USERNAME);
        await page.locator('#password').fill(process.env.PORTFOLIO_TEST_PASSWORD);
        await page.locator('.stacked-form button[type="submit"]').click();
        await expect(page).toHaveURL(/\/private\.php\?lang=en/);
        await expect(page.locator('.private-panel h1')).toBeVisible();

        const newSession = await readSessionCookie(page.context(), baseURL);
        expect(newSession).toBeTruthy();
        expect(newSession).not.toBe(oldSession);

        const textItem = page.locator('.private-item').filter({ hasText: `T6 fixture text ${fixtureToken}` });
        const imageItem = page.locator('.private-item').filter({ hasText: `T6 fixture image ${fixtureToken}` });
        await expect(textItem).toBeVisible();
        await expect(textItem.locator('img')).toHaveCount(0);
        await expect(imageItem).toBeVisible();
        const privateImage = imageItem.locator('img');
        await privateImage.scrollIntoViewIfNeeded();
        await expect.poll(() => privateImage.evaluate((image) => image.complete && image.naturalWidth === 1)).toBe(true);
        await expect(privateImage).toHaveAttribute('alt', /\S+/);

        await page.locator('form[action="logout.php"] button[type="submit"]').click();
        await expect(page).toHaveURL(/\/index\.php\?lang=en/);
        await page.goto('/private.php?lang=en');
        await expect(page).toHaveURL(/\/login\.php\?lang=en/);
        await expect(page.locator('.private-item')).toHaveCount(0);
        await expect(page.locator('h1')).not.toContainText('Secret Area');
    });

    test('synthetic contact message is persisted once and only its own fixture is removed @integration', async ({ page }) => {
        test.skip(test.info().project.name !== 'chromium-desktop', 'Database state tests run once in Chromium desktop.');
        const token = fixtureToken;
        const message = `T6 contact fixture ${token}`;
        const email = `t6+${token}@example.com`;

        try {
            execFileSync(php, [fixtureScript, 'prepare-contact', fixtureToken], {
                env: process.env,
                stdio: 'pipe',
            });
            contactScenarioPrepared = true;
            contactCleanupRequired = true;
            await page.goto('/?lang=en#contact');
            await page.locator('#contact-name').fill('T6 QA');
            await page.locator('#contact-email').fill(email);
            await page.locator('#contact-message').fill(`${message} -- ' OR '1'='1`);
            await page.locator('[data-contact-form] button[type="submit"]').click();
            await expect(page.locator('.contact-form-panel .notice-success')).toBeVisible();

            const count = execFileSync(php, [fixtureScript, 'count-contact', token], {
                env: process.env,
                encoding: 'utf8',
                stdio: ['ignore', 'pipe', 'pipe'],
            }).trim();
            expect(count).toBe('1');
        } finally {
            if (contactCleanupRequired) {
                execFileSync(php, [fixtureScript, 'cleanup-contact', token], {
                    env: process.env,
                    stdio: 'pipe',
                });
                contactCleanupRequired = false;
            }
        }
    });

    test('login throttling is bounded for a test-owned identity and leaves no rate-limit fixture @integration', async ({ page }) => {
        test.skip(test.info().project.name !== 'chromium-desktop', 'Database state tests run once in Chromium desktop.');
        const username = `t6-rate-${fixtureToken}`;

        try {
            execFileSync(php, [fixtureScript, 'prepare-login-rate', fixtureToken], {
                env: process.env,
                stdio: 'pipe',
            });
            await page.goto('/login.php?lang=en');
            const csrf = await page.locator('input[name="csrf_token"]').inputValue();
            for (let attempt = 1; attempt <= 6; attempt += 1) {
                const response = await page.request.post('/login.php?lang=en', {
                    form: {
                        csrf_token: csrf,
                        username,
                        password: `synthetic-invalid-${attempt}`,
                    },
                    maxRedirects: 0,
                });
                const expectedStatus = attempt <= 5 ? 200 : 429;
                const receivedStatus = response.status();
                const diagnostic = `Rate-limit attempt ${attempt}: expected HTTP ${expectedStatus}, received HTTP ${receivedStatus}.`;
                console.log(diagnostic);
                expect(receivedStatus, diagnostic).toBe(expectedStatus);
                expect(await response.text(), diagnostic).toMatch(/role="alert"/);
            }
        } finally {
            execFileSync(php, [fixtureScript, 'cleanup-login-rate', fixtureToken], {
                env: process.env,
                stdio: 'pipe',
            });
        }
    });
});
