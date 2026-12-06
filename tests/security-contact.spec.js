const { test, expect } = require('@playwright/test');
const { openHome } = require('./helpers/site');

test('[public] security headers, session cookie flags and public pages use private no-store caching', async ({ page, request }) => {
    const response = await page.goto('/');
    const headers = response.headers();

    expect(headers['cache-control']).toContain('no-store');
    expect(headers['content-security-policy']).toContain("default-src 'self'");
    expect(headers['content-security-policy']).toContain("frame-ancestors 'none'");
    expect(headers['x-content-type-options']).toBe('nosniff');
    expect(headers['x-frame-options']).toBe('DENY');
    expect(headers['referrer-policy']).toBe('strict-origin-when-cross-origin');
    const sessionCookie = (await page.context().cookies()).find(({ name }) => name === 'PHPSESSID');
    expect(sessionCookie).toBeTruthy();
    expect(sessionCookie.httpOnly).toBe(true);

    const login = await request.get('/login.php?lang=ja');
    expect(login.status()).toBe(200);
    expect(login.headers()['cache-control']).toContain('no-store');
    const setCookie = login.headers()['set-cookie'];
    expect(setCookie).toMatch(/PHPSESSID=.*HttpOnly;\s*SameSite=Strict/i);
    expect(setCookie).toMatch(/portfolio_language=.*HttpOnly;\s*SameSite=Lax/i);
});

test('[public] direct private page and media requests are denied before content is returned', async ({ request }) => {
    for (const url of ['/private.php?lang=ja', '/private-media.php?id=1&lang=ja']) {
        const response = await request.get(url, { maxRedirects: 0 });
        expect(response.status()).toBe(303);
        expect(response.headers().location).toBe('login.php?lang=ja');
        expect(await response.text()).toBe('');
    }
});

test('[public] CSRF-less authentication is rejected with a localized response before database access', async ({ page, request }) => {
    await page.goto('/login.php?lang=ja');
    const response = await request.post('/login.php?lang=ja', {
        form: { username: 'synthetic-user', password: 'synthetic-invalid-value' },
        maxRedirects: 0,
    });
    expect(response.status()).toBe(400);

    const body = await response.text();
    expect(body).toContain('lang="ja"');
    expect(body).toMatch(/role="alert"/);
    expect(body).not.toContain('synthetic-invalid-value');
});

test('[public] malformed and empty login credentials receive a safe error without authentication', async ({ page }) => {
    await page.goto('/login.php?lang=en');
    const token = await page.locator('input[name="csrf_token"]').inputValue();

    for (const [username, password] of [['invalid username', 'synthetic-password'], ['', '']]) {
        const response = await page.request.post('/login.php?lang=en', {
            form: { csrf_token: token, username, password },
            maxRedirects: 0,
        });
        expect(response.status()).toBe(200);
        const body = await response.text();
        expect(body).toMatch(/role="alert"/);
        expect(body).not.toContain('synthetic-password');
    }

    const denied = await page.request.get('/private.php?lang=en', { maxRedirects: 0 });
    expect(denied.status()).toBe(303);
    expect(await denied.text()).toBe('');
});

test('[public] invalid contact fields and missing or invalid CSRF are rejected server-side without success claims', async ({ page }) => {
    await openHome(page, 'ru');
    const token = await page.locator('input[name="csrf_token"]').last().inputValue();
    const invalidResponse = await page.request.post('/contact.php?lang=ru', {
        form: {
            csrf_token: token,
            name: '',
            email: 'not-an-email',
            message: '',
            website: '',
        },
        maxRedirects: 0,
    });
    expect(invalidResponse.status()).toBe(303);
    expect(invalidResponse.headers().location).toContain('lang=ru#contact');

    const longNameResponse = await page.request.post('/contact.php?lang=ru', {
        form: {
            csrf_token: token,
            name: 'n'.repeat(81),
            email: 'test@example.com',
            message: 'Synthetic overlength-name check.',
        },
        maxRedirects: 0,
    });
    expect(longNameResponse.status()).toBe(303);

    const longMessageResponse = await page.request.post('/contact.php?lang=ru', {
        form: {
            csrf_token: token,
            name: '',
            email: 'test@example.com',
            message: 'm'.repeat(2001),
        },
        maxRedirects: 0,
    });
    expect(longMessageResponse.status()).toBe(303);

    await page.goto(invalidResponse.headers().location);
    await expect(page.locator('.contact-form-panel [role="alert"]')).toBeVisible();
    await expect(page.locator('.contact-form-panel [role="status"].notice-success')).toHaveCount(0);

    await openHome(page, 'en');
    const missingCsrf = await page.request.post('/contact.php?lang=en', {
        form: { email: 'test@example.com', message: 'Synthetic invalid request' },
        maxRedirects: 0,
    });
    expect(missingCsrf.status()).toBe(303);
    expect(missingCsrf.headers().location).toContain('lang=en#contact');

    const invalidCsrf = await page.request.post('/contact.php?lang=en', {
        form: { csrf_token: 'invalid-synthetic-token', email: 'test@example.com', message: 'Synthetic invalid request' },
        maxRedirects: 0,
    });
    expect(invalidCsrf.status()).toBe(303);
    expect(invalidCsrf.headers().location).toContain('lang=en#contact');
});

test('[public] unavailable storage reports failure instead of false contact success', async ({ page }) => {
    await openHome(page, 'en');
    const token = await page.locator('input[name="csrf_token"]').last().inputValue();
    const response = await page.request.post('/contact.php?lang=en', {
        form: {
            csrf_token: token,
            name: 'Local QA',
            email: 'test@example.com',
            message: 'Synthetic local test; backend must remain unavailable.',
            website: '',
        },
        maxRedirects: 0,
    });
    expect(response.status()).toBe(303);

    await page.goto(response.headers().location);
    const status = page.locator('.contact-form-panel [role="alert"]');
    await expect(status).toBeVisible();
    await expect(status).toContainText(/\S+/);
    await expect(page.locator('.notice-success')).toHaveCount(0);
});

test('[public] unsupported methods and private repository files return safe errors', async ({ request }) => {
    const getContact = await request.get('/contact.php?lang=en');
    expect(getContact.status()).toBe(405);
    expect(getContact.headers().allow).toBe('POST');
    const getLogout = await request.get('/logout.php?lang=en');
    expect(getLogout.status()).toBe(405);
    expect(getLogout.headers().allow).toBe('POST');

    const routes = [
        '/not-a-real-route?lang=ko',
        '/includes/auth.php',
        '/locales/en.json',
        '/messages.php',
    ];
    for (const route of routes) {
        const response = await request.get(route, { maxRedirects: 0 });
        expect(response.status()).toBe(404);
    }

    const favicon = await request.get('/assets/icons/favicon.svg');
    expect(favicon.status()).toBe(200);
    expect(favicon.headers()['content-type']).toContain('image/svg+xml');

    for (const font of ['manrope-latin.woff2', 'golos-text-latin.woff2']) {
        const response = await request.get(`/assets/fonts/${font}`);
        expect(response.status()).toBe(200);
        expect((await response.body()).length).toBeGreaterThan(1000);
    }
});

test('[public] localized not-found response has a working return-home link', async ({ page }) => {
    const response = await page.goto('/not-a-real-route?lang=ko');
    expect(response.status()).toBe(404);
    await expect(page.locator('html')).toHaveAttribute('lang', 'ko');
    await expect(page.locator('#not-found-title')).toBeVisible();

    const homeLink = page.locator('.not-found-panel a');
    await expect(homeLink).toHaveAccessibleName(/\S+/);
    await expect(homeLink).toHaveAttribute('href', /index\.php\?lang=ko/);
    await homeLink.click();
    await expect(page).toHaveURL(/\/index\.php\?lang=ko/);
    await expect(page.locator('h1')).toBeVisible();
});

test('[public] login return routes reject external URLs and expose graceful backend-unavailable status', async ({ page }) => {
    await page.goto('/login.php?lang=ko&return_to=https%3A%2F%2Fexample.invalid%2F');
    await expect(page.locator('input[name="return_to"]')).toHaveValue('private.php');
    await expect(page.locator('[role="status"]')).toBeVisible();

    await openHome(page, 'ko');
    await expect(page.locator('.contact-form-panel [role="status"]')).toBeVisible();
});
