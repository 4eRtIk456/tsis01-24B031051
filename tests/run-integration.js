const { spawnSync } = require('node:child_process');
const path = require('node:path');

const required = [
    'PORTFOLIO_TEST_CONFIG',
    'PORTFOLIO_TEST_USERNAME',
    'PORTFOLIO_TEST_PASSWORD',
];
const missing = required.filter((name) => !process.env[name]);
const runnerOptions = process.argv.slice(2);
const rateLimitOnly = runnerOptions.length === 1 && runnerOptions[0] === '--rate-limit-only';

if (runnerOptions.length > 0 && !rateLimitOnly) {
    console.error('Supported option: --rate-limit-only');
    process.exit(2);
}

if (missing.length > 0) {
    console.log('SKIP: integration tests require an external portfolio_test config and test-only credentials.');
    process.exit(0);
}

const php = process.env.PHP_BINARY || 'php';
const verification = spawnSync(
    php,
    [path.join(__dirname, 'test-database.php'), 'verify'],
    {
        cwd: path.join(__dirname, '..'),
        env: { ...process.env, PORTFOLIO_CONFIG: process.env.PORTFOLIO_TEST_CONFIG },
        encoding: 'utf8',
        stdio: ['ignore', 'pipe', 'pipe'],
    }
);

if (verification.status !== 0) {
    console.error('BLOCKED: disposable database preflight failed. No test fixtures were created.');
    process.exit(1);
}

console.log(verification.stdout.trim());
const playwrightCli = require.resolve('@playwright/test/cli');
const playwrightArgs = [playwrightCli, 'test'];
if (rateLimitOnly) {
    playwrightArgs.push('tests/integration.spec.js', '--grep', 'login throttling');
} else {
    playwrightArgs.push('--grep', '@integration');
}
playwrightArgs.push('--project=chromium-desktop', '--workers=1');

const result = spawnSync(
    process.execPath,
    playwrightArgs,
    {
        cwd: path.join(__dirname, '..'),
        env: {
            ...process.env,
            PLAYWRIGHT_INTEGRATION: '1',
            PORTFOLIO_CONFIG: process.env.PORTFOLIO_TEST_CONFIG,
        },
        stdio: 'inherit',
    }
);

if (result.error) {
    console.error('Integration test runner could not be started.');
    process.exit(1);
}
process.exit(result.status === null ? 1 : result.status);
