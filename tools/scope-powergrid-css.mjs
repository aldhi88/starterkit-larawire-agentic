// Keep PowerGrid and Tom Select utilities local to tables embedded in a vendor dashboard.
import { readFile, writeFile } from 'node:fs/promises';
import postcss from 'postcss';

const path = new URL('../public/assets/starter/css/powergrid.css', import.meta.url);
const stylesheet = postcss.parse(await readFile(path, 'utf8'));
stylesheet.walkRules((rule) => {
    for (let parent = rule.parent; parent; parent = parent.parent) {
        if (parent.type === 'rule' || (parent.type === 'atrule' && parent.name.endsWith('keyframes'))) return;
    }

    rule.selectors = rule.selectors.map((selector) => {
        if (selector === ':root' || selector === ':host') return '.pg-container';
        if (selector.includes('.pg-container')) return selector;
        return ':where(.pg-container) ' + selector;
    });
});
await writeFile(path, stylesheet.toString());
