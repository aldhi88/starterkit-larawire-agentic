// Run against a local Herd demo with STARTER_DEMO_URL. Optional credentials
// also exercise the authenticated Livewire user list and editor.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

(async () => {
    const base = new URL(process.env.STARTER_DEMO_URL);
    const browser = await chromium.launch({ channel: 'chrome' });
    try {
        const context = await browser.newContext({ ignoreHTTPSErrors: true });
        const page = await context.newPage();
        const back = page.getByRole('link', { name: 'Kembali', exact: true });
        const landing = new URL('/?page=2', base).href;
        await page.goto(landing);
        await page.locator('a[href$="/auth/login"]:visible').first().click();
        await back.click();
        await page.waitForURL(landing);

        const direct = await context.newPage();
        await direct.goto(new URL('/auth/login', base).href);
        await direct.getByRole('link', { name: 'Kembali', exact: true }).click();
        await direct.waitForURL(new URL('/', base).href, { timeout: 10000 });
        await direct.close();

        if (process.env.STARTER_DEMO_USERNAME && process.env.STARTER_DEMO_PASSWORD) {
            await page.goto(new URL('/auth/login', base).href);
            await page.locator('#username').fill(process.env.STARTER_DEMO_USERNAME);
            await page.locator('#password').fill(process.env.STARTER_DEMO_PASSWORD);
            await page.locator('button[type=submit]:visible').first().click();
            await page.waitForURL(url => url.pathname !== '/auth/login');
            const users = new URL('/settings?section=users&page=2', base).href;
            await page.goto(users);
            await page.getByRole('link', { name: 'Tambah User', exact: true }).click();
            await back.waitFor();
            assert.equal(new URL(page.url()).pathname, '/user-management/users/create');
            await back.click();
            await page.waitForURL(users);
            await page.getByRole('link', { name: 'Tambah User', exact: true }).waitFor();
        }
        console.log('Back navigation passed for ' + base.host);
    } finally {
        await browser.close();
    }
})().catch(error => {
    console.error(error);
    process.exitCode = 1;
});
