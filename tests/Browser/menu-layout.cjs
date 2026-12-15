// Run only on a disposable, freshly synced CMS demo. The optional role must have Dashboard and Konten access.
const { chromium } = require('playwright');
const assert = require('node:assert/strict');

async function drag(page, source, destination) {
    const start = await source.boundingBox();
    const end = await destination.boundingBox();
    await page.mouse.move(start.x + start.width / 2, start.y + start.height / 2);
    await page.mouse.down();
    await page.mouse.move(end.x + end.width / 2, end.y + end.height * .75, { steps: 25 });
    await page.mouse.up();
}

(async () => {
    const browser = await chromium.launch({ channel: 'chrome' });
    try {
        const base = process.env.STARTER_DEMO_URL;
        const page = await browser.newPage({ viewport: { width: 1366, height: 960 }, ignoreHTTPSErrors: true });
        const errors = [];
        page.on('pageerror', error => errors.push(error.message));
        page.setDefaultTimeout(10000);
        await page.goto(new URL('/auth/login', base).href);
        await page.locator('#username').fill(process.env.STARTER_DEMO_USERNAME);
        await page.locator('#password').fill(process.env.STARTER_DEMO_PASSWORD);
        await page.locator('button[type=submit]:visible').first().click();
        await page.waitForURL(url => url.pathname !== '/auth/login');
        await page.goto(new URL('/settings?section=modules', base).href);
        await page.getByRole('tab', { name: 'Daftar menu' }).click();
        const editor = page.locator('#menu-list');
        const button = name => editor.getByRole('button', { name, exact: true });
        const scope = editor.locator('#menu-role');
        await editor.locator('#menu-app').selectOption({ label: 'CMS' });
        await button('Edit menu Konten').waitFor();
        assert.equal(await button('Reset ke bawaan').count(), 0, 'Use an uncustomized CMS fixture');
        await button('Tambah grup menu').click();
        await editor.locator('#nav-label').fill('Layanan');
        await button('Tambah grup').click();
        await button('Geser Layanan').waitFor();
        const sections = editor.locator('.navigation-section');
        await editor.locator('.navigation-sections').evaluate(el => el.scrollIntoView({ block: 'center', behavior: 'instant' }));
        await drag(page, button('Geser Komentar'), editor.locator('.navigation-drop'));
        await sections.last().getByRole('button', { name: 'Edit menu Komentar' }).waitFor();
        await drag(page, button('Geser Menu Utama'), button('Geser Layanan'));
        await sections.first().getByRole('heading', { name: 'Layanan' }).waitFor();
        await button('Edit menu Konten').click();
        await editor.locator('#nav-label').fill('Artikel');
        await editor.locator('#nav-icon').selectOption('file-text');
        await editor.locator('#nav-group').selectOption({ label: 'Layanan' });
        await button('Terapkan').click();
        await button('Artikel').click();
        await button('Geser Semua Konten').press('ArrowDown');
        await editor.locator('.navigation-children:visible > div').nth(1).getByRole('button', { name: 'Geser Semua Konten' }).waitFor();
        await button('Tampilkan Komentar').click();
        await editor.locator('button[aria-label="Tampilkan Komentar"][aria-pressed=false]').waitFor();
        await button('Simpan menu').click();
        await button('Reset ke bawaan').waitFor();
        const nav = page.locator('[data-starter-navigation]:visible').first();
        await nav.getByText('Layanan', { exact: true }).first().waitFor();
        assert.doesNotMatch(await nav.innerText(), /Komentar/);
        if (await page.locator('body[data-starter-layout=horizontal]').count()) {
            await nav.getByText('Layanan', { exact: true }).first().click();
        }
        await nav.getByText('Artikel', { exact: true }).first().waitFor();
        await page.reload();
        await button('Edit menu Artikel').waitFor();
        await page.setViewportSize({ width: 390, height: 844 });
        await page.waitForFunction(() => document.documentElement.scrollWidth <= innerWidth + 1);
        const role = process.env.STARTER_DEMO_ROLE;
        if (role) {
            await scope.selectOption({ label: role });
            await editor.getByText('Mengikuti susunan semua role').waitFor();
            assert.equal(await button('Edit menu Komentar').count(), 0);
            await button('Ubah grup Layanan').click();
            await editor.locator('#nav-label').fill('Redaksi');
            await button('Terapkan').click();
            await button('Simpan menu').click();
            await editor.getByText('Susunan khusus role ini').waitFor();
            await button('Ubah grup Redaksi').waitFor();
            await button('Reset ke bawaan').click();
            await button('Reset menu').click();
            await editor.getByText('Mengikuti susunan semua role').waitFor();
            await button('Ubah grup Layanan').waitFor();
            await scope.selectOption('0');
        }
        await button('Hapus grup Layanan').click();
        await button('Hapus grup').click();
        await button('Ubah grup Layanan').waitFor({ state: 'detached' });
        await button('Edit menu Artikel').waitFor();
        await button('Batalkan').click();
        await button('Ubah grup Layanan').waitFor();
        await button('Reset ke bawaan').click();
        await button('Reset menu').click();
        await editor.getByText('Mengikuti konfigurasi aplikasi').waitFor();
        await button('Edit menu Konten').waitFor();
        assert.deepEqual(errors, []);
        console.log('Menu grouping and reset passed.');
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
