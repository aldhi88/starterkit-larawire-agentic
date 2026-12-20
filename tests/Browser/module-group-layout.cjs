// Run against a local demo with a Settings manager and at least one synced module.
// STARTER_DEMO_URL, STARTER_DEMO_USERNAME and STARTER_DEMO_PASSWORD are required.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function checkModuleTable(panel, width) {
    const table = panel.locator('.pg-table');
    await table.locator('td.starter-role-description').first().waitFor();
    const layout = await table.evaluate(async grid => {
        await document.fonts.ready;
        const frame = grid.closest('.pg-table-responsive');
        const code = grid.querySelector('[data-pg-inline-filters] [data-column="starter_app_mods.code"] input');
        const description = grid.querySelector('td.starter-role-description > span');
        const tabs = document.querySelector('.access-module-rail');
        return {
            code: code.offsetWidth,
            description: description.offsetWidth,
            height: frame.clientHeight,
            cap: parseFloat(getComputedStyle(frame).maxHeight),
            rem: parseFloat(getComputedStyle(document.documentElement).fontSize),
            rows: grid.querySelectorAll('tr[data-pg-row-id]').length,
            pageSizes: [...grid.closest('.pg-container').querySelectorAll('select[wire\\:model\\.live="setUp.footer.perPage"]')].map(select => select.value),
            content: grid.offsetHeight,
            frame: frame.clientWidth,
            panel: tabs.clientWidth,
            page: document.documentElement.scrollWidth,
        };
    });
    assert.ok(layout.page <= width + 1, 'Only the table may scroll horizontally');
    assert.ok(layout.frame >= layout.panel - 64, 'Module tabs must leave the full panel width for the grid');
    assert.deepEqual(layout.pageSizes, ['20', '20'], 'Both page-size selectors must start at 20');
    assert.ok(layout.cap >= layout.rem * 80, 'Reserve space for 20 standard rows with controls');
    assert.ok(layout.height >= Math.min(layout.content, layout.cap) - 18, 'The frame must fit its content up to the shared limit');
    if (layout.rows === 20) assert.ok(layout.height >= layout.cap - 18, 'A full page uses the shared height');
    assert.ok(layout.description >= Math.min(330, width * .72), 'Long descriptions need readable lines');
    assert.ok(layout.description > layout.code, 'The code filter must not take the space needed by descriptions');
}

async function checkLayout(page, width) {
    await page.setViewportSize({ width, height: width < 768 ? 844 : 768 });
    await page.goto(new URL('/settings?section=modules', process.env.STARTER_DEMO_URL).href);
    const section = page.locator('[data-starter-region="section-content"]');
    const search = section.getByRole('searchbox', { name: 'Cari grup modul' });
    const add = section.getByRole('button', { name: /tambah grup/i });
    const groupTab = page.getByRole('tab', { name: 'Grup modul' });
    const listTab = page.getByRole('tab', { name: 'Daftar modul' });
    await page.getByRole('tabpanel', { name: 'Daftar modul' }).waitFor();
    const moduleTable = page.locator('#module-list .starter-module-table');
    await checkModuleTable(moduleTable, width);
    const tableFrame = await moduleTable.boundingBox();
    const moduleSearch = await moduleTable.getByRole('searchbox', { name: 'Cari modul', exact: true }).boundingBox();
    const searchInset = tableFrame.x + tableFrame.width - moduleSearch.x - moduleSearch.width;
    assert.ok(searchInset >= 15 && searchInset <= 19, 'Module search must sit inside the table gutter');
    assert.equal(await search.isVisible(), false);
    await groupTab.click();
    await search.waitFor();
    assert.equal(await page.locator('#module-list').isVisible(), false);
    await page.reload();
    await search.waitFor();
    const nav = page.locator('[data-starter-region="section-navigation"]');
    assert.equal(await nav.getByRole('link', { name: 'Modul', exact: true }).count(), 1);
    assert.equal(await nav.getByRole('link', { name: 'Grup Modul', exact: true }).count(), 0);
    assert.equal(await page.locator('#module-list .starter-module-table').count(), 1);
    const panel = await page.locator('#module-groups').boundingBox();
    const input = await search.boundingBox();
    const action = await add.boundingBox();
    assert.ok(input.x - panel.x >= 15, 'Search needs an inset from the panel edge');
    assert.ok(panel.x + panel.width - action.x - action.width >= 15, 'Action needs an inset from the panel edge');
    if (action.y >= input.y + input.height - 1) {
        assert.ok(action.y - input.y - input.height >= 8, 'Stacked toolbar controls need a vertical gap');
    } else {
        assert.ok(action.x - input.x - input.width >= 8, 'Adjacent controls need a horizontal gap');
        assert.ok(Math.abs(action.y + action.height / 2 - input.y - input.height / 2) <= 2, 'Toolbar controls should align');
    }

    await add.click();
    const name = page.locator('#group-name');
    await name.waitFor();
    await name.fill('Draft');
    await listTab.click();
    await page.locator('#module-list').waitFor();
    await listTab.press('End');
    await page.getByRole('tabpanel', { name: 'Daftar menu' }).waitFor();
    await page.getByRole('tab', { name: 'Daftar menu' }).press('ArrowLeft');
    await name.waitFor();
    assert.equal(await name.inputValue(), 'Draft');
    const nameBox = await name.boundingBox();
    const description = await page.locator('label[for="group-description"]').boundingBox();
    assert.ok(description.y - nameBox.y - nameBox.height >= 12, 'The next label must clear the previous field');

    const choice = page.locator('fieldset .access-option').first();
    const choices = page.locator('#module-groups .access-choices-scroll');
    assert.ok(await choices.evaluate(el => el.clientHeight >= Math.min(el.scrollHeight, innerHeight * .6)),
        'The module picker should use the available height for long lists');
    const hitBox = await choice.boundingBox();
    assert.ok(hitBox.height >= 44, 'The entire option must be a usable click target');
    await choice.click();
    await page.getByText('1 dipilih', { exact: true }).waitFor();
    await page.getByRole('button', { name: 'Terpilih saja' }).click();
    await page.waitForFunction(() => [...document.querySelectorAll('fieldset .access-option')]
        .filter(option => option.getBoundingClientRect().width).length === 1);
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), 'Editor must fit the viewport');
    await page.getByRole('button', { name: /kembali/i }).last().click();
    await search.waitFor();
}

async function checkLandingSelect(picker) {
    const trigger = picker.getByRole('button', { expanded: false });
    await trigger.focus();
    await trigger.press('ArrowDown');
    const list = picker.getByRole('listbox');
    const option = list.getByRole('option').first();
    await option.focus();
    const title = await option.locator('strong').innerText();
    const sizes = await option.evaluate(button => ['strong', 'small'].map(tag =>
        parseFloat(getComputedStyle(button.querySelector(tag)).fontSize)));
    assert.ok(sizes[1] < sizes[0], 'Description must be smaller than the module name');
    await option.press('Enter');
    await trigger.waitFor();
    assert.ok((await trigger.innerText()).includes(title));
    await trigger.click();
    await list.locator('[aria-selected="true"]').press('Escape');
    assert.ok(await trigger.evaluate(element => element === document.activeElement));
}

async function checkRolePanel(page, origin, width) {
    await page.setViewportSize({ width, height: width < 768 ? 844 : 768 });
    await page.goto(new URL('/settings/roles/create', origin).href);
    const panel = page.locator('[data-role-access-panel]');
    const identity = page.locator('[data-role-identity-panel]');
    const direct = panel.getByRole('radio', { name: 'Pilih modul langsung', exact: true });
    const groups = panel.getByRole('radio', { name: 'Gunakan grup modul', exact: true });
    await direct.waitFor();
    const header = page.locator('[data-starter-region="page-header"]');
    assert.deepEqual((await header.locator('a,button').allTextContents()).map(text => text.trim()), ['Kembali']);
    const save = page.locator('#role-form button[type="submit"]');
    assert.equal(await save.count(), 1);
    for (const fraction of [0, 0.5, 1]) {
        await page.evaluate(ratio => window.scrollTo({
            top: (document.documentElement.scrollHeight - innerHeight) * ratio,
            behavior: 'instant',
        }), fraction);
        assert.ok(await save.evaluate(button => {
            const box = button.getBoundingClientRect();
            return box.top >= 0 && box.bottom <= innerHeight &&
                button.contains(document.elementFromPoint(box.x + box.width / 2, box.y + box.height / 2));
        }), 'The save button must be visible and clickable while scrolling');
    }
    const heading = await identity.getByRole('heading', { name: 'Akses Sistem Khusus' }).boundingBox();
    const firstSwitch = await identity.locator('[data-role-system-access] label').first().boundingBox();
    const gap = firstSwitch.y - heading.y - heading.height;
    assert.ok(gap >= 15 && gap <= 17, 'Leave one rem between the system access heading and the first switch');
    assert.ok(await direct.isChecked());
    if (width >= 1280) {
        const left = await identity.boundingBox();
        assert.ok((await panel.boundingBox()).x >= left.x + left.width - 1);
    }
    const modules = panel.locator('#role-module-access label[for^=module-]');
    await modules.first().waitFor();
    await groups.check();
    await panel.getByText('Pilih grup modul', { exact: true }).waitFor();
    assert.equal(await modules.count(), 0);
    const choices = panel.locator('.access-role-options label');
    if (await choices.count()) {
        const populated = choices.filter({ hasText: /\b[1-9]\d* modul\b/ });
        const choice = await populated.count() ? populated.first() : choices.first();
        await choice.click();
        await panel.getByRole('region', { name: 'Modul dari grup terpilih' }).waitFor();
        for (const picker of await panel.locator('.access-landing').all()) {
            if (await picker.locator('.landing-trigger').isEnabled()) await checkLandingSelect(picker);
        }
        await choice.click();
        await panel.locator('.role-group-details').waitFor({ state: 'detached' });
    }
    await direct.check();
    await modules.first().waitFor();
    assert.equal(await choices.count(), 0);
}

(async () => {
    const origin = new URL(process.env.STARTER_DEMO_URL);
    const browser = await chromium.launch({ channel: 'chrome', headless: true });
    try {
        const page = await browser.newPage({ ignoreHTTPSErrors: true });
        await page.goto(new URL('/auth/login', origin).href);
        await page.locator('#username').fill(process.env.STARTER_DEMO_USERNAME);
        await page.locator('#password').fill(process.env.STARTER_DEMO_PASSWORD);
        await page.locator('button[type=submit]:visible').first().click();
        await page.waitForURL(url => url.pathname !== '/auth/login');
        await page.goto(new URL('/settings?section=module-groups', origin).href);
        assert.equal(new URL(page.url()).searchParams.get('section'), 'modules', 'Old bookmarks must reach the module settings');
        await page.getByRole('tabpanel', { name: 'Grup modul' }).waitFor();
        for (const width of [390, 660, 1280]) {
            await checkLayout(page, width);
            await checkRolePanel(page, origin, width);
        }
        console.log('Module group layout passed at 390, 660 and 1280 px.');
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
