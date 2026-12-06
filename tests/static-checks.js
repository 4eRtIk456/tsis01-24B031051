const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '..');
let passed = 0;

function check(name, run) {
    run();
    passed += 1;
    console.log(`PASS: ${name}`);
}

function read(relativePath) {
    return fs.readFileSync(path.join(root, relativePath));
}

function parseCsv(text) {
    const rows = [];
    let row = [];
    let field = '';
    let quoted = false;

    for (let index = 0; index < text.length; index += 1) {
        const character = text[index];
        if (quoted) {
            if (character === '"' && text[index + 1] === '"') {
                field += '"';
                index += 1;
            } else if (character === '"') {
                quoted = false;
            } else {
                field += character;
            }
        } else if (character === '"') {
            quoted = true;
        } else if (character === ',') {
            row.push(field);
            field = '';
        } else if (character === '\n') {
            row.push(field.replace(/\r$/, ''));
            if (row.some((cell) => cell !== '')) {
                rows.push(row);
            }
            row = [];
            field = '';
        } else {
            field += character;
        }
    }

    if (field !== '' || row.length > 0) {
        row.push(field.replace(/\r$/, ''));
        rows.push(row);
    }
    return rows;
}

function verifyUtf8(relativePath) {
    const bytes = read(relativePath);
    assert.notEqual(bytes[0] === 0xef && bytes[1] === 0xbb && bytes[2] === 0xbf, true, `${relativePath} has a BOM`);
    new TextDecoder('utf-8', { fatal: true }).decode(bytes);
}

check('five locale dictionaries parse as UTF-8 JSON with identical non-empty keys', () => {
    const locales = ['kk', 'ru', 'en', 'ja', 'ko'];
    const dictionaries = locales.map((locale) => {
        const file = `src/locales/${locale}.json`;
        verifyUtf8(file);
        return JSON.parse(read(file).toString('utf8'));
    });
    const expectedKeys = Object.keys(dictionaries[0]).sort();

    for (const dictionary of dictionaries) {
        assert.deepEqual(Object.keys(dictionary).sort(), expectedKeys);
        assert(Object.values(dictionary).every((value) => typeof value === 'string' && value.trim().length > 0));
    }
    assert(expectedKeys.length > 100);
});

check('Kazakh-specific glyphs are present in locale content and local font subsets', () => {
    const kazakh = JSON.parse(read('src/locales/kk.json').toString('utf8'));
    const contents = Object.values(kazakh).join('');
    assert(contents.includes('Ә') && contents.includes('қ') && contents.includes('ө'));
    const css = read('src/css/style.css').toString('utf8');
    assert(css.includes('unicode-range: U+0460-052F'));
    assert(css.includes('unicode-range: U+0301, U+0400-045F'));
    for (const font of [
        'manrope-cyrillic-ext.woff2',
        'golos-text-cyrillic-ext.woff2',
    ]) {
        assert(fs.existsSync(path.join(root, 'src/assets/fonts', font)), `Missing font subset ${font}`);
    }
});

check('canonical requirement totals and AC identifiers are preserved', () => {
    const csv = parseCsv(read('docs/requirements.csv').toString('utf8'));
    const data = csv.slice(1);
    const count = (type) => data.filter((row) => row[1] === type).length;
    assert.equal(count('FR'), 18);
    assert.equal(count('NFR'), 11);
    assert.equal(count('US'), 18);
    assert.equal(count('AC'), 25);
    assert.deepEqual(
        data.filter((row) => row[1] === 'AC').map((row) => row[0]),
        Array.from({ length: 25 }, (_, index) => `AC-${String(index + 1).padStart(2, '0')}`)
    );
});

check('home sections, language controls and menu marker exist exactly as required', () => {
    const index = read('src/index.php').toString('utf8');
    const header = read('src/includes/header.php').toString('utf8');
    const localeSource = read('src/includes/i18n.php').toString('utf8');
    const markers = ['intro', 'education', 'subjects', 'activities', 'projects', 'plans', 'contact', 'privacy'];
    const actual = [...index.matchAll(/data-section="([^"]+)"/g)].map((match) => match[1]);
    assert.deepEqual(actual.sort(), [...markers].sort());
    assert.equal(new Set(actual).size, markers.length);
    assert(header.includes('data-testid="menu"'));
    assert(header.includes('data-testid="lang-<?= e($languageCode) ?>"'));
    for (const locale of ['kk', 'ru', 'en', 'ja', 'ko']) {
        assert(localeSource.includes(`'${locale}'`));
    }
});

check('five approved images are tracked under the exact lowercase Git asset path and unchanged', () => {
    const names = ['portrait.webp', 'lwbf-menu.webp', 'lwbf-gameplay.webp', 'lwbf-dialogue.webp', 'lwbf-forest.webp'];
    const tracked = execFileSync('git', ['ls-tree', '-r', '--name-only', 'HEAD', 'src/assets/images'], {
        cwd: root,
        encoding: 'utf8',
    }).trim().split(/\r?\n/).sort();
    assert.deepEqual(tracked, names.map((name) => `src/assets/images/${name}`).sort());

    for (const name of names) {
        const current = read(`src/assets/images/${name}`);
        const committed = execFileSync('git', ['show', `HEAD:src/assets/images/${name}`], {
            cwd: root,
            encoding: null,
        });
        assert.deepEqual(current, committed, `${name} differs from HEAD`);
    }
});

check('all local font assets exist and the CSS does not request remote fonts', () => {
    const css = read('src/css/style.css').toString('utf8');
    const licenses = read('LICENSES.md').toString('utf8').toLowerCase();
    const router = read('tools/dev-router.php').toString('utf8');
    const fonts = [
        'manrope-cyrillic-ext.woff2',
        'manrope-cyrillic.woff2',
        'manrope-latin.woff2',
        'golos-text-cyrillic-ext.woff2',
        'golos-text-cyrillic.woff2',
        'golos-text-latin.woff2',
    ];
    for (const font of fonts) {
        assert(fs.existsSync(path.join(root, 'src/assets/fonts', font)), `Missing ${font}`);
    }
    assert(!/https?:\/\/(?:fonts\.googleapis|fonts\.gstatic)\./i.test(css));
    assert(router.includes("'woff2'"));
    assert(licenses.includes('manrope') && licenses.includes('golos'));
});

check('test-results preserve the canonical ten-column CSV schema', () => {
    const rows = parseCsv(read('docs/tests.csv').toString('utf8'));
    assert.deepEqual(rows[0], ['test_id', 'ac_id', 'category', 'steps', 'expected', 'actual', 'result', 'date', 'evidence', 'fix']);
    assert(rows.slice(1).every((row) => row.length === 10));
});

check('MySQL integration helper is restricted to portfolio_test and verifies cleanup', () => {
    const helper = read('tests/test-database.php').toString('utf8');
    assert.match(helper, /strcasecmp\(\$databaseName,\s*'portfolio_test'\)\s*!==\s*0/);
    assert(helper.includes("if ($mode === 'verify-cleanup')"));
    assert(helper.includes("if ($mode === 'prepare-login-rate')"));
    assert(helper.includes('PORTFOLIO_TEST_USERNAME'));
});

console.log(`Completed ${passed} static QA checks.`);
