'use strict';
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const origin = process.env.MRSEO_TEST_ORIGIN || 'https://mrseo.tech';
const isolated = new URL(origin).hostname === '127.0.0.1';
const userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36';
const mobileUserAgent = 'Mozilla/5.0 (Linux; Android 15; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36';
const services = ['seo', 'google-ads', 'online-shop-development', 'website-design'];
const retired = ['', 'about', 'contact', 'portfolio', 'privacy', 'seo', 'website-design', 'online-shop-development'];
const paths = [...retired, 'google-ads'];
const suffix = slug => slug ? slug + '/' : '';
const noindex = /\b(noindex|nofollow|none)\b/i;

async function withRateLimit(load) {
  let response = await load();
  if (response.status() !== 429) return response;
  const value = response.headers()['retry-after'];
  const wait = value ? (/^\d+$/.test(value) ? Number(value) * 1000 : Date.parse(value) - Date.now()) : 10000;
  if (!Number.isFinite(wait) || wait > 45000) throw new Error('HTTP 429 exceeds retry budget');
  await new Promise(resolve => setTimeout(resolve, Math.max(1000, wait)));
  response = await load();
  assert.notEqual(response.status(), 429, 'Repeated HTTP 429 after Retry-After');
  return response;
}

async function run() {
  const browser = await chromium.launch({
    headless: true,
    ...(process.env.MRSEO_CHROMIUM ? {executablePath: process.env.MRSEO_CHROMIUM} : {}),
  });
  const destinationLinks = new Set();
  try {
    const context = await browser.newContext({userAgent});
    const get = route => withRateLimit(() => context.request.get(origin + route, {maxRedirects: 0}));
    for (const slug of retired) {
      const response = await get('/md-ru/' + suffix(slug));
      assert.equal(response.status(), 301, slug || 'Old Moldova homepage');
      assert.equal(new URL(response.headers().location, origin).href, origin + '/md/' + suffix(slug));
    }
    const gone = await get('/md-ru/unknown-service/');
    assert.equal(gone.status(), 410);
    assert.match(gone.headers()['x-robots-tag'] || '', /\bnoindex\b/i);
    const sitemap = await get('/mrseo-locales-sitemap.xml');
    assert.equal(sitemap.status(), 200);
    const xml = await sitemap.text();
    assert.doesNotMatch(xml, /ru-MD|\/md-ru\//i);
    const urls = [...xml.matchAll(/<loc>([^<]+)<\/loc>/g)].map(([,url]) => url);
    const canonicals = new Set(urls);
    assert.equal(urls.length, 981);
    assert.equal(canonicals.size, 981);
    const homes = urls.filter(url => /^\/(?:[a-z]{2}\/)?$/.test(new URL(url).pathname));
    assert.equal(homes.length, 21);
    const robots = await get('/robots.txt');
    assert.equal(robots.status(), 200);
    assert.doesNotMatch(await robots.text(), /^\s*Disallow:\s*\/\s*$/im);
    for (const path of ['/', '/ro/', '/ru/', '/pl/']) {
      const response = await get(path);
      assert.equal(response.status(), 200, path);
      assert.doesNotMatch(await response.text(), /hreflang=["']ru-MD|href=["'][^"']*\/md-ru\//i, path);
    }
    for (const width of [360, 390, 1440]) {
      const view = await browser.newContext({userAgent: width < 950 ? mobileUserAgent : userAgent, viewport:{width, height:900},
        hasTouch:width < 950, isMobile:width < 950, reducedMotion:'reduce'});
      // Read-only verification, including a form inspection with zero submissions.
      await view.route('**/*', route => ['GET', 'HEAD'].includes(route.request().method()) ? route.continue() : route.abort());
      const page = await view.newPage();
      const errors = [];
      page.on('pageerror', error => errors.push(error.message));
      for (const slug of paths) {
        // Move away before navigation so consecutive pages each receive a new
        // pointer-enter event, even when the trigger is in exactly the same place.
        if (width >= 950) await page.mouse.move(0, 0);
        const url = origin + '/md/' + suffix(slug);
        const response = await withRateLimit(() => page.goto(url, {waitUntil:'domcontentloaded', timeout:30000}));
        assert.equal(response.status(), 200, url);
        assert.equal(page.url(), url);
        assert.equal(await page.locator('html').getAttribute('lang'), 'ro-MD');
        assert.deepEqual(await page.locator('head link[rel=canonical]').evaluateAll(nodes => nodes.map(node => node.href)), [url]);
        assert.equal(await page.locator('head link[hreflang="ro-MD"]').getAttribute('href'), url);
        assert.equal(await page.locator('head link[hreflang="ro-RO"]').getAttribute('href'), origin + '/ro/' + suffix(slug));
        assert.equal(await page.locator('[hreflang="ru-MD"], a[href*="/md-ru/"]').count(), 0);
        const directives = [response.headers()['x-robots-tag'] || '', await page.locator('meta[name="robots"]').evaluateAll(nodes => nodes.map(node => node.content).join(' '))];
        for (const value of directives) {
          if (isolated) assert.match(value, /\bnoindex\b/i);
          else assert.doesNotMatch(value, noindex, url);
        }
        assert.doesNotMatch(await page.locator('body').innerText(), /(?:Fatal error|Parse error|Warning):.*\.php\b/i);
        const overflow = () => page.evaluate(() => Math.max(document.body.scrollWidth, document.documentElement.scrollWidth) - innerWidth);
        assert.ok(await overflow() <= 3, 'Overflow: ' + url);
        const trigger = page.locator('header .services-menu-toggle');
        const mobile = page.locator('header .menu-toggle');
        if (width < 950) {
          await mobile.click();
          assert.equal(await mobile.getAttribute('aria-expanded'), 'true');
        } else {
          assert.equal(await mobile.isVisible(), false);
        }
        assert.match(await trigger.innerText(), /^Servicii\b/);
        if (width < 950) await trigger.tap();
        else {
          await page.evaluate(() => document.fonts.ready);
          await trigger.hover();
        }
        await page.waitForFunction(() => document.querySelector('header .services-menu-toggle')
          ?.getAttribute('aria-expanded') === 'true', undefined, {timeout: 2500});
        const cards = page.locator('#mrseo-services-menu [data-ua-mega="v4"] .mrseo-catalog-parent');
        assert.deepEqual(await cards.evaluateAll(nodes => nodes.map(node => node.pathname)),
          services.map(service => '/md/' + suffix(service)));
        for (const card of await cards.all()) assert.ok(await card.isVisible());
        assert.ok(await overflow() <= 3, 'Menu overflow: ' + url);
        await trigger.press('ArrowDown');
        assert.ok(await cards.first().evaluate(node => node === document.activeElement));
        await page.keyboard.press('Escape');
        assert.equal(await trigger.getAttribute('aria-expanded'), 'false');
        assert.ok(await trigger.evaluate(node => node === document.activeElement));
        if (slug === 'contact') {
          const form = page.locator('main form#contact-form');
          assert.equal(await form.evaluate(node => new URL(node.getAttribute('action'), document.baseURI).href), origin + '/wp-admin/admin-post.php');
          assert.equal(await form.locator('input[name="mrseo_lang"]').getAttribute('value'), 'md');
          assert.ok(await form.locator('input[name="mrseo_nonce"]').getAttribute('value'));
        }
        if (width === 1440) {
          for (const link of await page.locator('a[href]').evaluateAll(nodes => nodes.map(node => node.href))) {
            const target = new URL(link);
            if (target.origin === origin && !canonicals.has(target.origin + target.pathname)) {
              target.hash = '';
              destinationLinks.add(target.href);
            }
          }
        }
        assert.deepEqual(errors, [], url);
        console.log('PASS', new URL(url).pathname, width + 'px');
      }
      await view.close();
    }
    for (const url of destinationLinks) {
      const response = await withRateLimit(() => context.request.head(url, {maxRedirects: 5}));
      assert.equal(response.status(), 200, url);
    }
    console.log('PASS: nine Moldovan pages at 360/390/1440 px, eight direct permanent redirects, 21 locales, 981 canonicals.');
  } finally {
    await browser.close();
  }
}
run().catch(error => {console.error(error); process.exitCode = 1;});
