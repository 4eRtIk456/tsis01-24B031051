const { chromium, firefox, webkit } = require('@playwright/test');

async function main() {
    let failed = false;
    for (const [name, engine] of Object.entries({ chromium, firefox, webkit })) {
        let browser;
        try {
            browser = await engine.launch({ headless: true });
            console.log(`${name}: ${browser.version()}`);
        } catch (error) {
            failed = true;
            console.error(`${name}: unavailable (${error.message.split('\n')[0]})`);
        } finally {
            if (browser) {
                await browser.close();
            }
        }
    }
    if (failed) {
        process.exitCode = 1;
    }
}

main().catch(() => {
    console.error('Browser version inspection failed.');
    process.exitCode = 1;
});
