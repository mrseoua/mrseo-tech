'use strict';

const assert = require('node:assert/strict');
const { chromium } = require('playwright');
const origin = 'https://mrseo.tech';
const locales = 'uk ru en pl de fr it es nl ro cs pt sv da fi hu sk el bg hr md md-ru'.split(' ');
const pause = ms => new Promise(resolve => setTimeout(resolve, ms));
const directives = value => ['noindex', 'nofollow'].every(word => (value || '').split(/[\s,]+/i).some(token => token.toLowerCase() === word));

async function visit(page, path) {
    let response = await page.goto(origin + path, {waitUntil: 'domcontentloaded', timeout: 25000});
    if (response?.status() === 429) {
        const retry = response.headers()['retry-after'];
        const delay = retry && /^\d+$/.test(retry)
            ? 1000 * Number(retry) : retry ? Date.parse(retry) - Date.now() : 8000;
        if (Number.isFinite(delay) && delay <= 45000) {
            await pause(Math.max(delay, 4000));
            response = await page.goto(origin + path, {waitUntil: 'domcontentloaded', timeout: 25000});
        }
    }
    assert.equal(response?.status(), 200, path);
    assert.equal(page.url(), origin + path, path);
    assert.ok(directives(response.headers()['x-robots-tag']), path + ': missing HTTP robots restriction');
    assert.ok(directives(await page.locator('meta[name="robots"]').getAttribute('content')), path + ': missing HTML robots restriction');
    assert.equal(await page.locator('link[rel="canonical"]').getAttribute('href'), origin + path);
}

(async () => {
    const browser = await chromium.launch({headless:true, args:['--enable-webgl','--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader']});
    try {
        const context = await browser.newContext({
            viewport: {width: 390, height: 850}, reducedMotion: 'reduce', serviceWorkers: 'block',
            userAgent:'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',
        });
        const blockedWrites = [];
        await context.route('**/*', route => {
            const request = route.request();
            if (!['GET', 'HEAD'].includes(request.method())) {
                blockedWrites.push(request.method());
                return route.abort();
            }
            return new URL(request.url()).origin === origin ? route.continue() : route.abort();
        });
        const page = await context.newPage();
        for (const path of ['/', '/ru/', '/seo/', '/web-development/', '/md/']) {
            await visit(page, path);
            assert.ok(await page.locator('main h1').first().isVisible(), path);
            await pause(750);
        }
        for (const locale of locales) {
            const prefix = locale === 'uk' ? '' : '/' + locale;
            await visit(page, prefix + '/privacy/');
            const text = await page.locator('.mrseo-privacy-page').innerText();
            assert.match(text, /Антон Володченко|Anton Volodchenko/, locale);
            assert.match(text, /mrseo\.com\.ua@gmail\.com/, locale);
            assert.match(text, /\b90\b/, locale);
            await pause(650);
            await visit(page, prefix + '/contact/');
            const form = page.locator('form:has([name="action"][value="mrseo_contact"])');
            assert.equal(await form.count(), 1, locale);
            assert.equal(await form.locator('[name="mrseo_lang"]').inputValue(), locale);
            assert.ok(await form.locator('[name="mrseo_nonce"]').inputValue(), locale);
            const method = await form.getAttribute('method');
            const action = new URL(await form.getAttribute('action'), origin);
            assert.equal(method.toLowerCase(), 'post', locale);
            assert.equal(action.origin, origin, locale);
            assert.ok([prefix + '/contact/', '/wp-admin/admin-post.php'].includes(action.pathname), locale);
            assert.equal(await form.evaluate(el => el.checkValidity()), false, locale);
            await form.locator('[name="contact_name"]').fill('Audit preview');
            await form.locator('[name="contact_email"]').fill('preview@example.invalid');
            await form.locator('[name="contact_message"]').fill('Local browser validation only. Never submit.');
            assert.equal(await form.evaluate(el => el.checkValidity()), true, locale);
            await pause(750);
        }
        assert.equal(blockedWrites.length, 0, 'Browser attempted an unexpected write');
        const rest = await context.request.get(origin + '/wp-json/wp/v2/mrseo_enquiry', {maxRedirects:0});
        assert.ok([401,403,404].includes(rest.status()), 'journal route must remain unavailable through REST');
        const anon = await context.request.get(origin + '/wp-admin/edit.php?post_type=mrseo_enquiry', {maxRedirects:0});
        assert.ok([302,303,401,403].includes(anon.status()), 'journal must require administration');
        console.log('PASS: 5 production smoke pages, all 22 privacy notices and all 22 localized contact forms; HTTP 200, canonical and both robots directives; form validation; no POST or mail; anonymous journal and REST protected.');
    } finally {
        await browser.close();
    }
})().catch(error => {console.error(error.message);process.exitCode = 1;});
