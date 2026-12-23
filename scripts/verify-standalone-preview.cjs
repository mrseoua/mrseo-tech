'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {chromium} = require('playwright');
const {isStandalonePreview} = require('./ci-scope.cjs');

async function main() {
  const origin = process.env.MRSEO_TEST_ORIGIN;
  assert.equal(origin, 'http://127.0.0.1:8080', 'Isolated WordPress only');
  const files = JSON.parse(process.env.MRSEO_PREVIEW_FILES || '[]');
  assert.ok(Array.isArray(files) && files.length && new Set(files).size === files.length);
  const sitemap = await fetch(origin + '/mrseo-locales-sitemap.xml');
  assert.equal(sitemap.status, 200);
  const xml = await sitemap.text();
  assert.match(xml, /<urlset[\s>]/);
  const browser = await chromium.launch(process.env.MRSEO_CHROMIUM ? {
    executablePath: process.env.MRSEO_CHROMIUM, args: ['--no-sandbox'],
  } : {});
  fs.mkdirSync('shots', {recursive: true});
  try {
    for (const file of files) {
      assert.ok(isStandalonePreview(file), file);
      assert.ok(fs.lstatSync(file).isFile(), 'Regular HTML file only');
      assert.ok(!xml.includes('/' + file), 'Preview must not enter sitemap');
      const url = origin + '/' + file;
      const response = await fetch(url, {redirect: 'error'});
      assert.equal(response.status, 200);
      assert.match(response.headers.get('content-type'), /text\/html/i);
      assert.deepEqual(Buffer.from(await response.arrayBuffer()), fs.readFileSync(file));
      const context = await browser.newContext({serviceWorkers: 'block'});
      try {
        const blocked = [], errors = [];
        await context.route('**/*', route => {
          const requested = route.request();
          if (requested.url() === url && requested.isNavigationRequest() &&
              requested.method() === 'GET') return route.continue();
          blocked.push(requested.url());
          return route.abort();
        });
        const page = await context.newPage();
        page.on('pageerror', e => errors.push(e.message));
        for (const width of [360, 390, 768, 1440, 1920]) {
          await page.setViewportSize({width, height: 1000});
          await page.emulateMedia({reducedMotion: 'no-preference'});
          assert.equal((await page.goto(url)).status(), 200);
          assert.equal(await page.locator('h1').count(), 1);
          assert.equal(await page.locator('meta[name="robots" i]').count(), 1);
          const robots = (await page.locator('meta[name="robots" i]').getAttribute('content')).toLowerCase().split(',').map(s => s.trim()).sort();
          assert.deepEqual(robots, ['nofollow', 'noindex']);
          assert.equal(await page.locator('link[rel="canonical" i], link[hreflang], form, iframe, object, embed').count(), 0);
          assert.ok(await page.evaluate(async () => {
            await document.fonts.ready;
            await Promise.all([...document.images].map(img => img.decode()));
            return document.documentElement.scrollWidth <= innerWidth + 1 &&
              [...document.images].every(img => img.naturalWidth > 0);
          }), 'Overflow or broken images at ' + width);
          await page.screenshot({path: 'shots/standalone-' + file.replaceAll('/', '-') + '-' + width + '.jpg', fullPage: true});
          if (file.endsWith('/complex-seo-preview.html')) {
            await page.locator('#menuBtn').click();
            assert.ok(await page.locator('#menu').isVisible());
            await page.keyboard.press('Escape');
            assert.ok(!(await page.locator('#menu').isVisible()));
            for (const i of [1, 2, 0]) {
              const choice = page.locator('.choices button').nth(i);
              await choice.click();
              assert.equal(await choice.getAttribute('aria-pressed'), 'true');
            }
            await page.locator('summary').first().press('Enter');
            assert.equal(await page.locator('details[open]').count(), 1);
            await page.emulateMedia({reducedMotion: 'reduce'});
            await page.waitForFunction(() => document.querySelector('.signature-seo-figure').dataset.motion === 'paused');
          }
          assert.deepEqual(blocked, [], 'External or shared runtime dependencies are forbidden');
          assert.deepEqual(errors, []);
          console.log(file, width, 'PASS');
        }
      } finally { await context.close(); }
    }
  } finally { await browser.close(); }
}

main().catch(error => { console.error(error); process.exitCode = 1; });
