// Run against a disposable demo database with at least two modules in STARTER_DEMO_APP.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const rowSelector = '#module-list tr:has([data-module-handle])';
const appName = process.env.STARTER_DEMO_APP || 'CMS';

async function expectOrder(page, ids) {
    await page.waitForFunction(({ selector, ids }) => {
        const rows = [...document.querySelectorAll(selector)];
        return rows.length === ids.length && rows.every((row, i) => row.dataset.pgRowId === ids[i]);
    }, { selector: rowSelector, ids });
}

async function drag(page, source, destination, touch, downward, hold = true) {
    await source.evaluate(node => node.scrollIntoView({ block: 'center', inline: 'center', behavior: 'instant' }));
    const point = (node, ratio) => {
        const box = node.getBoundingClientRect();
        const x = box.left + Math.min(box.width / 2, 16);
        const y = box.top + box.height * ratio;
        if (!node.contains(document.elementFromPoint(x, y))) throw new Error('Drag target is obscured');
        return { x, y };
    };
    const start = await source.evaluate(point, .5);
    const end = await destination.evaluate(point, downward ? .8 : .2);
    if (touch) {
        const session = await page.context().newCDPSession(page);
        const send = (type, points) => session.send('Input.dispatchTouchEvent', { type, touchPoints: points });
        try {
            await send('touchStart', [start]);
            if (hold) await page.waitForTimeout(650);
            for (let step = 1; step <= 12; step++) {
                await send('touchMove', [{ x: start.x + (end.x - start.x) * step / 12, y: start.y + (end.y - start.y) * step / 12 }]);
            }
            await send('touchEnd', []);
        } finally {
            await session.detach();
        }
    } else {
        await page.mouse.move(start.x, start.y);
        await page.mouse.down();
        await page.mouse.move(end.x, end.y, { steps: 16 });
        await page.mouse.up();
    }
}

async function check(browser, touch) {
    const page = await browser.newPage({
        viewport: { width: touch ? 390 : 1280, height: touch ? 844 : 768 },
        hasTouch: touch, isMobile: touch, ignoreHTTPSErrors: true,
    });
    page.setDefaultTimeout(10000);
    try {
        const url = new URL('/settings?section=modules', process.env.STARTER_DEMO_URL);
        await page.goto(url.href);
        await page.locator('#username').fill(process.env.STARTER_DEMO_USERNAME);
        await page.locator('#password').fill(process.env.STARTER_DEMO_PASSWORD);
        await page.locator('button[type=submit]:visible').first().click();
        await page.waitForURL(location => location.pathname !== '/auth/login');
        await page.goto(url.href);
        const table = page.locator('#module-list');
        const rows = page.locator(rowSelector);
        const filter = table.locator('select').filter({ has: page.getByText(appName, { exact: true }) });
        const recordCount = table.locator('.starter-pg-record-count').first();
        const unfilteredCount = await recordCount.innerText();
        await filter.selectOption({ label: appName });
        await rows.nth(1).waitFor();
        await table.getByText('Filter aktif', { exact: true }).waitFor();
        assert.equal(await table.locator('[data-cy="enabled-filters-clear-all"]').getAttribute('title'), 'Hapus semua');
        const summary = table.locator('[data-cy="enabled-filters"]');
        const label = await summary.getByText('Filter aktif', { exact: true }).boundingBox();
        const pill = await summary.locator('[data-cy^="enabled-filters-clear-"]:not(button)').boundingBox();
        assert.ok(Math.abs(label.y + label.height / 2 - pill.y - pill.height / 2) <= 1, 'Filter label and chip must align');
        const original = await rows.evaluateAll(nodes => nodes.map(node => node.dataset.pgRowId));
        const swapped = [original[1], original[0], ...original.slice(2)];
        let saves = 0;
        page.on('request', request => {
            if (request.method() === 'POST' && request.postData()?.includes('"method":"moveModule"')) saves++;
        });

        const name = index => rows.nth(index).locator('.starter-module-name');
        const grip = index => rows.nth(index).locator('[data-module-handle]');
        await drag(page, name(0), name(1), touch, true);
        await expectOrder(page, swapped);
        await page.reload();
        await expectOrder(page, swapped);
        if (!touch) {
            await table.getByRole('columnheader', { name: 'Nama modul' }).click();
            await rows.first().waitFor({ state: 'detached' });
            await table.getByRole('button', { name: 'Gunakan urutan modul' }).click();
            await expectOrder(page, swapped);
        }

        const action = rows.first().getByRole('button', { name: 'Aksi', exact: true });
        if (touch) await action.tap();
        else await action.click();
        await page.getByRole('menuitem', { name: 'Edit', exact: true }).waitFor();
        await page.keyboard.press('Escape');
        assert.equal(saves, 1, 'Opening the action menu must not reorder');

        await drag(page, grip(1), grip(0), touch, false);
        await expectOrder(page, original);
        if (touch) {
            await drag(page, name(0), name(1), true, true, false);
        } else {
            await grip(0).press('ArrowDown');
            await expectOrder(page, swapped);
            await grip(1).press('ArrowUp');
            await expectOrder(page, original);
        }
        await page.reload();
        await expectOrder(page, original);
        assert.equal(saves, touch ? 2 : 4, 'Each intentional move must save exactly once');

        const settings = page.locator('[data-starter-region="section-navigation"]');
        await settings.getByRole('link', { name: 'Profil Perusahaan', exact: true }).click();
        await page.waitForURL(location => location.searchParams.get('section') === 'company');
        await settings.getByRole('link', { name: 'Notifikasi', exact: true }).click();
        await page.waitForURL(location => location.searchParams.get('section') === 'notifications');
        await settings.getByRole('link', { name: 'Modul', exact: true }).click();
        await filter.waitFor();
        assert.equal(await filter.inputValue(), '');
        assert.equal(await recordCount.innerText(), unfilteredCount);
        assert.equal(await table.locator('[data-module-handle]').count(), 0);
        assert.equal(await table.getByText('Filter aktif', { exact: true }).count(), 0);
    } finally {
        await page.close();
    }
}

(async () => {
    const browser = await chromium.launch({ channel: 'chrome' });
    try {
        for (const touch of [false, true]) {
            await check(browser, touch);
            console.log(touch ? 'Touch row reorder verified.' : 'Mouse and keyboard row reorder verified.');
        }
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
