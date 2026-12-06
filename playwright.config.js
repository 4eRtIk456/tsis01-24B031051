const path = require('node:path');
const { defineConfig, devices } = require('@playwright/test');

const integrationMode = process.env.PLAYWRIGHT_INTEGRATION === '1';
const testConfig = integrationMode ? process.env.PORTFOLIO_TEST_CONFIG || '' : '';
const baseURL = process.env.PLAYWRIGHT_BASE_URL || 'http://127.0.0.1:8173';
const port = new URL(baseURL).port || '80';
const desktopProjects = [
    { name: 'chromium-desktop', use: { ...devices['Desktop Chrome'], browserName: 'chromium' } },
    { name: 'firefox-desktop', use: { ...devices['Desktop Firefox'], browserName: 'firefox' } },
    { name: 'webkit-desktop', use: { ...devices['Desktop Safari'], browserName: 'webkit' } },
];
const projects = integrationMode
    ? [desktopProjects[0]]
    : [
        ...desktopProjects,
        {
            name: 'chromium-mobile',
            use: {
                ...devices['Desktop Chrome'],
                browserName: 'chromium',
                viewport: { width: 375, height: 812 },
                isMobile: true,
                hasTouch: true,
            },
        },
    ];

module.exports = defineConfig({
    testDir: path.join(__dirname, 'tests'),
    testMatch: '**/*.spec.js',
    fullyParallel: false,
    forbidOnly: Boolean(process.env.CI),
    retries: 0,
    workers: 1,
    timeout: 30000,
    expect: { timeout: 6000 },
    outputDir: path.join(__dirname, 'test-results', 'playwright'),
    reporter: [
        ['list'],
        ['json', { outputFile: path.join(__dirname, 'test-results', 'playwright-results.json') }],
    ],
    use: {
        baseURL,
        trace: 'off',
        screenshot: 'off',
        video: 'off',
        actionTimeout: 10000,
    },
    projects,
    webServer: {
        command: `php -S 127.0.0.1:${port} -t src tools/dev-router.php`,
        cwd: __dirname,
        url: baseURL,
        timeout: 20000,
        reuseExistingServer: false,
        env: {
            PORTFOLIO_CONFIG: testConfig,
            PORTFOLIO_PROVISION_CONFIG: '',
        },
    },
});
