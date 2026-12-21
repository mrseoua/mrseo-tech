'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs/promises');
const path = require('node:path');

const variants = {
  seo: '/seo-signature-preview/',
  ads: '/google-ads-signature-preview/',
  shop: '/online-store-signature-preview/',
  sites: '/website-design-signature-preview/',
  development: '/web-development-signature-preview/',
  opencart: '/opencart-seo-signature-preview/',
  wordpress: '/wordpress-seo-signature-preview/',
  'opencart-ru': '/ru/opencart-seo-signature-preview/',
  'wordpress-ru': '/ru/wordpress-seo-signature-preview/',
};

function observeSeoVitals() {
  window.signatureVitals = {lcp: 0, cls: 0};
  new PerformanceObserver(list => {
    const entries = list.getEntries();
    window.signatureVitals.lcp = entries.at(-1).startTime;
  }).observe({type: 'largest-contentful-paint', buffered: true});
  new PerformanceObserver(list => {
    for (const entry of list.getEntries()) {
      if (!entry.hadRecentInput) window.signatureVitals.cls += entry.value;
    }
  }).observe({type: 'layout-shift', buffered: true});
}

async function verifySeoReference(page, width) {
  assert.equal(await page.locator('[data-signature-reference]').count(), 1);
  assert.equal(await page.locator('link[href*="/signature-seo/reference.css"]').count(), 1);
  assert.equal(await page.locator('.signature-seo-approach article').count(), 4);
  assert.equal(await page.locator('.signature-seo-steps li').count(), 4);
  assert.equal(await page.locator('.signature-seo-detail-grid article').count(), 8);
  assert.equal(await page.locator('.signature-seo-principles li').count(), 3);
  assert.match(await page.locator('#signature-seo-principles').innerText(), /Без гучних обіцянок\.\s*Без зайвих витрат\./);
  for (const term of ['GEO', 'AEO', 'API']) assert.ok((await page.locator('.signature-seo-detail-grid').innerText()).includes(term));
  const services = page.locator('.signature-seo-hero a[href="#signature-seo-services"]');
  assert.equal(await services.count(), 1);
  assert.equal(await page.locator('#signature-seo-services').count(), 1);
  assert.equal(await page.locator('.signature-seo-faq details').count(), 5);
  assert.equal(await page.locator('.signature-seo-cta[href$="/contact/"]').count(), 2);
  await page.evaluate(() => document.fonts.ready);
  const figure = page.locator('.signature-seo-figure');
  assert.match(await figure.locator('figcaption').innerText(), /Ілюстративні дані/);
  assert.deepEqual(await figure.locator('.signature-seo-value').allTextContents(), ['72', '128', '64', '53']);
  const photo = figure.locator('.signature-seo-stage > img');
  await photo.evaluate(img => img.decode());
  assert.equal(await photo.getAttribute('fetchpriority'), 'high');
  await page.waitForFunction(() => window.signatureVitals.lcp > 0);
  const initial = await page.evaluate(() => {
    const figure = document.querySelector('.signature-seo-figure').getBoundingClientRect();
    const dashboard = document.querySelector('.signature-seo-dashboard').getBoundingClientRect();
    const image = document.querySelector('.signature-seo-stage > img');
    const photo = image.getBoundingClientRect();
    const projection = document.querySelector('.signature-seo-projection');
    const overlay = projection.getBoundingClientRect();
    const matrix = projection.getScreenCTM();
    // Screen corners measured in the unscaled photograph.
    const corners = [[633, 173], [1444, 105], [1344, 756], [513, 751]]
      .map(([x, y]) => new DOMPoint(x, y).matrixTransform(matrix));
    const screenError = Math.max(
      Math.abs(dashboard.left - Math.min(...corners.map(point => point.x))),
      Math.abs(dashboard.top - Math.min(...corners.map(point => point.y))),
      Math.abs(dashboard.right - Math.max(...corners.map(point => point.x))),
      Math.abs(dashboard.bottom - Math.max(...corners.map(point => point.y))),
    );
    const cards = [...document.querySelectorAll('.signature-seo-approach .signature-seo-card')];
    const steps = [...document.querySelectorAll('.signature-seo-steps li')];
    const resource = performance.getEntriesByName(image.currentSrc).at(-1);
    return {
      ...window.signatureVitals,
      overflow: Math.max(document.documentElement.scrollWidth, document.body.scrollWidth) - innerWidth,
      dashboardInside: dashboard.width > 120 && dashboard.height > 100 &&
        dashboard.top >= figure.top && dashboard.left >= figure.left &&
        dashboard.right <= figure.right && dashboard.bottom <= figure.bottom,
      photoRatioError: Math.abs(photo.width - photo.height * 1.5),
      overlayError: Math.max(...['left', 'top', 'right', 'bottom'].map(edge => Math.abs(photo[edge] - overlay[edge]))),
      scaleError: Math.abs(matrix.a - matrix.d),
      screenError,
      columnError: Math.max(...cards.map((card, index) =>
        Math.abs(card.getBoundingClientRect().left - steps[index].getBoundingClientRect().left))),
      readableDesktopCopy: [...cards, ...steps].every(element => {
        const style = getComputedStyle(element.querySelector('p'));
        const size = parseFloat(style.fontSize);
        const spacing = parseFloat(style.lineHeight) / size;
        return size >= 16 && size <= 17 && spacing >= 1.45 && spacing <= 1.55;
      }),
      heroBytes: resource?.encodedBodySize ?? 0,
    };
  });
  assert.ok(initial.overflow <= 2 && initial.dashboardInside, JSON.stringify({width, ...initial}));
  assert.ok(initial.cls <= .1 && initial.heroBytes > 0 && initial.heroBytes <= 120000, JSON.stringify({width, ...initial}));
  assert.ok(initial.photoRatioError <= 1 && initial.overlayError <= 1 && initial.scaleError < 0.001 &&
    initial.screenError <= 2, JSON.stringify({width, ...initial}));
  if (width > 950) assert.ok(initial.columnError <= 1 && initial.readableDesktopCopy, JSON.stringify({width, ...initial}));
  console.log('Signature SEO browser metrics ' + width + 'px ' + JSON.stringify(initial));

  if (width === 1440) {
    const transparentIcons = await page.locator('.signature-seo-card img').evaluateAll(async icons =>
      Promise.all(icons.map(async image => {
        image.loading = 'eager';
        await image.decode();
        const canvas = document.createElement('canvas');
        canvas.width = image.naturalWidth;
        canvas.height = image.naturalHeight;
        const context = canvas.getContext('2d');
        context.drawImage(image, 0, 0);
        const pixels = context.getImageData(0, 0, canvas.width, canvas.height).data;
        const alpha = [0, 0, 0];
        for (let index = 3; index < pixels.length; index += 4) {
          alpha[pixels[index] === 0 ? 0 : pixels[index] === 255 ? 2 : 1]++;
        }
        return pixels[3] === 0 && alpha.every(total => total > 0);
      })));
    assert.deepEqual(transparentIcons, Array(7).fill(true));
  }

  const line = figure.locator('.signature-seo-chart-line');
  assert.equal(await line.evaluate(node => getComputedStyle(node).animationName), 'none');
  await page.emulateMedia({reducedMotion: 'no-preference'});
  const card = page.locator('.signature-seo-card').first();
  const icon = card.locator('img');
  await icon.evaluate(img => img.decode());
  assert.equal(await icon.evaluate(img => getComputedStyle(img).transitionDuration), '0.65s');
  if (width === 1440) {
    await card.hover();
    await page.waitForFunction(() => getComputedStyle(document.querySelector('.signature-seo-card img')).transform !== 'none');
    await page.mouse.move(0, 0);
  }
  await page.emulateMedia({reducedMotion: 'reduce'});
  assert.equal(await line.evaluate(node => getComputedStyle(node).animationName), 'none');
  assert.equal(await icon.evaluate(node => getComputedStyle(node).transitionDuration), '0s');
}

async function verifySeoMotion(context, url) {
  const page = await context.newPage();
  try {
    await page.setViewportSize({width: 1440, height: 900});
    const start = new Date('2026-01-01T00:00:00Z');
    await page.clock.install({time: start});
    await page.clock.pauseAt(new Date(start.getTime() + 60_000));
    await page.emulateMedia({reducedMotion: 'no-preference'});
    await page.goto(url, {waitUntil: 'load'});
    const figure = page.locator('.signature-seo-figure');
    const bars = figure.locator('.signature-seo-subcharts rect').first();
    const control = figure.locator('button');
    const values = () => figure.locator('.signature-seo-value').allTextContents();
    const initial = ['72', '128', '64', '53'];
    assert.deepEqual(await values(), initial);
    assert.equal(await figure.getAttribute('data-motion'), 'playing');
    assert.equal(await bars.evaluate(bar => getComputedStyle(bar).animationIterationCount), 'infinite');
    assert.equal(await bars.evaluate(bar => getComputedStyle(bar).animationPlayState), 'running');

    await page.clock.runFor(1000);
    const first = await values();
    assert.notDeepEqual(first, initial);
    await page.clock.runFor(9000);
    assert.notDeepEqual(await values(), first);

    await control.focus();
    await control.press('Enter');
    assert.equal(await figure.getAttribute('data-motion'), 'paused');
    assert.equal(await bars.evaluate(bar => getComputedStyle(bar).animationPlayState), 'paused');
    const paused = await values();
    await page.clock.runFor(2000);
    assert.deepEqual(await values(), paused);
    await control.press('Enter');
    await page.clock.runFor(1500);
    assert.notDeepEqual(await values(), paused);

    await page.emulateMedia({reducedMotion: 'reduce'});
    await page.clock.resume();
    await control.waitFor({state: 'hidden'});
    await page.waitForFunction(() => document.querySelector('.signature-seo-figure').dataset.motion === 'paused');
    assert.deepEqual(await values(), initial);
    assert.equal(await bars.evaluate(bar => getComputedStyle(bar).animationName), 'none');
    console.log('PASS Signature SEO continuous motion, keyboard pause and reduced motion');
  } finally {
    await page.close();
  }
}

async function verifySignaturePreview(browser, origin, output = 'shots', variant = 'seo', canonical = false) {
  const reference = variant === 'seo';
  const cms = /^(?:opencart|wordpress)(?:-ru)?$/.test(variant);
  const russian = variant.endsWith('-ru');
  const contactPath = russian ? '/ru/contact/' : '/contact/';
  const compact = !canonical && variant.startsWith('opencart');
  const previewRoot = reference ? '.signature-seo' : compact ? '.oc-concept' : '.msp';
  const isolated = new URL(origin).hostname === '127.0.0.1';
  const headers = isolated ? {'X-Mrseo-Ci-Indexing': 'production-approval'} : {};
  const context = await browser.newContext({
    extraHTTPHeaders: headers,
    userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',
  });
  const preview = new URL(canonical ? variants[variant].replace('-signature-preview','') : variants[variant], origin);
  const seo = new URL('/seo/', origin);
  const directives = /\bnoindex\b.*\bnofollow\b|\bnofollow\b.*\bnoindex\b/i;
  try {
    await fs.mkdir(output, {recursive: true});
    await context.route('**/*', route => {
      const request = route.request();
      return new URL(request.url()).origin === preview.origin && ['GET', 'HEAD'].includes(request.method())
        ? route.continue() : route.abort();
    });
    const links = new Set();
    for (const width of [360, 390, 768, 1440, 1920]) {
      const page = await context.newPage();
      try {
        const errors = [];
        page.on('pageerror', error => errors.push(error.message));
        const broken = [];
        page.on('response', response => {
          if (response.status() >= 400 && new URL(response.url()).origin === preview.origin) {
            broken.push(response.status() + ' ' + response.url());
          }
        });
        if (reference || compact) await page.addInitScript(observeSeoVitals);
        await page.setViewportSize({width, height: 900});
        await page.emulateMedia({reducedMotion: 'reduce'});
        const response = await page.goto(preview.href, {waitUntil: 'load'});
        assert.equal(response.status(), 200);
        assert.equal(page.url(), preview.href);
        if (canonical) {
          assert.equal(await page.locator('link[rel=canonical]').count(), 1);
          assert.equal(await page.locator('link[rel=canonical]').getAttribute('href'), preview.href);
          const ua = preview.pathname.replace(/^\/ru\//, '/');
          assert.equal(await page.locator('link[hreflang="uk-UA"]').getAttribute('href'), new URL(ua, origin).href);
          assert.equal(await page.locator('link[hreflang="ru"]').getAttribute('href'), new URL('/ru' + ua, origin).href);
          assert.doesNotMatch((response.headers()['x-robots-tag'] || '') + ' ' + (await page.locator('meta[name=robots]').evaluateAll(nodes => nodes.map(n => n.content).join(' '))), directives);
          assert.doesNotMatch(await page.title(), /Signature Preview/);
          assert.equal(await page.locator('header a.' + (russian ? 'mrseo-catalog-link' : 'mgn-canonical') + '[href="' + preview.href + '"]').count(), 1, 'Canonical service appears once in its locale menu');
        } else {
          assert.match(response.headers()['x-robots-tag'] || '', directives);
          assert.match(response.headers()['cache-control'] || '', /\bno-store\b/i);
          assert.match(await page.locator('meta[name=robots]').getAttribute('content'), directives);
          assert.equal(await page.locator('link[rel=canonical], link[hreflang], #mrseo-ga4-bootstrap').count(), 0);
        }
        assert.equal(await page.locator('[data-signature-preview="' + variant + '"]').count(), 1);
        assert.equal(await page.locator('h1').count(), 1);
        if (cms) {
          assert.match(await page.locator('h1').innerText(), variant.startsWith('opencart') ? /OpenCart/ : /WordPress/);
          assert.match(await page.locator('html').getAttribute('lang'), russian ? /^ru(?:-|$)/i : /^uk(?:-|$)/i);
          assert.equal(await page.locator('meta[name=description]').count(), 1);
          assert.ok((await page.locator('meta[name=description]').getAttribute('content')).length > 70);
          assert.match(await page.title(), variant.startsWith('opencart') ? /OpenCart/ : /WordPress/);
        }
        if (reference) {
          await verifySeoReference(page, width);
        } else if (compact) {
          assert.equal(await page.locator('[data-compact-service="opencart"]').count(), 1);
          assert.equal(await page.locator('link[href*="/compact-service.css"]').count(), 1);
          assert.equal(await page.locator('.oc-store-visual').count(), 1);
          assert.match(await page.locator('.oc-store-visual').innerText(), /OpenCart/);
          assert.equal(await page.locator('.oc-store-product').count(), 2);
          assert.equal(await page.locator('.oc-method').count(), 4);
          assert.equal(await page.locator('.oc-audit-list > div').count(), 6);
          assert.equal(await page.locator('.oc-delivery li').count(), 4);
          assert.equal(await page.locator('.oc-process li').count(), 4);
          assert.equal(await page.locator('.oc-principle').count(), 1);
          assert.equal(await page.locator('.oc-faq details').count(), 3);
          assert.equal(await page.locator('.oc-concept a.oc-button[href$="' + contactPath + '"]').count(), 1);
          assert.equal(await page.locator('.oc-final, .msp').count(), 0);
          await page.evaluate(() => document.fonts.ready);
          await page.waitForFunction(() => window.signatureVitals.lcp > 0);
          const layout = await page.locator('.oc-concept').evaluate(root => {
            const rect = node => node.getBoundingClientRect();
            const pairs = [...root.querySelectorAll('.oc-hero, .oc-methods, .oc-audit-list, .oc-process ol')].flatMap(node => {
              const children = [...node.children].map(rect);
              return children.flatMap((a, i) => children.slice(i + 1).map(b => [a, b]));
            });
            return {
              ...window.signatureVitals,
              overflow: Math.max(document.documentElement.scrollWidth, document.body.scrollWidth) - innerWidth,
              panelsInside: [...root.querySelectorAll('.oc-store-visual,.oc-method,.oc-audit-list > div,.oc-principle')].every(node => rect(node).left >= -1 && rect(node).right <= innerWidth + 1),
              overlap: pairs.some(([a,b]) => Math.min(a.right,b.right)-Math.max(a.left,b.left)>1 && Math.min(a.bottom,b.bottom)-Math.max(a.top,b.top)>1),
              readable: [...root.querySelectorAll('p, dd')].every(node => {
                const s = getComputedStyle(node);
                return parseFloat(s.fontSize) >= 18 && parseFloat(s.fontWeight) >= 500;
              }),
            };
          });
          assert.ok(layout.overflow <= 2 && !layout.overlap && layout.panelsInside && layout.readable && layout.cls <= .1, JSON.stringify({width, ...layout}));
          console.log('Compact OpenCart browser metrics ' + width + 'px ' + JSON.stringify(layout));
        } else {
          assert.equal(await page.locator('link[href*="/signature-pilot.css"]').count(), 1);
          assert.equal(await page.locator('.msp-service').count(), 4);
          assert.equal(await page.locator('.msp [data-signature-diagram="hero"]').count(), 1);
          const diagrams = page.locator('.msp-service .msp-diagram');
          assert.equal(await diagrams.count(), 4);
          assert.equal(new Set(await diagrams.evaluateAll(nodes =>
            nodes.map(node => [...node.classList].find(name => name.startsWith('msp-diagram--'))))).size, 4);
          assert.equal(await page.locator('.msp-quality-list article').count(), 4);
          assert.equal(await page.locator('.msp-faq details').count(), cms ? 3 : 5);
          assert.equal(await page.locator('.msp-cta[href$="' + contactPath + '"]').count(), 2);
          await page.evaluate(() => document.fonts.ready);
          const layout = await page.locator('.msp').evaluate(root => {
            const overlap = (a, b) =>
              Math.min(a.right, b.right) - Math.max(a.left, b.left) > 1 &&
              Math.min(a.bottom, b.bottom) - Math.max(a.top, b.top) > 1;
            const panels = [...root.querySelectorAll('.msp-hero, .msp-service, .msp-quality-grid')];
            const pairs = panels.map(panel => [...panel.children].map(item => item.getBoundingClientRect()));
            return {
              overflow: Math.max(document.documentElement.scrollWidth, document.body.scrollWidth) - innerWidth,
              overlap: pairs.some(([a, b]) => overlap(a, b)),
              reverse: pairs.slice(1, 5).map(([copy, art]) => copy.left > art.left + 1),
              left: pairs.every(pair => pair.every(box => box.left >= -1 && box.right <= innerWidth + 1)),
              paragraphSizes: [...root.querySelectorAll('p')].map(p => parseFloat(getComputedStyle(p).fontSize)),
              accent: getComputedStyle(root).getPropertyValue('--red').trim().toLowerCase(),
            };
          });
          assert.ok(layout.overflow <= 2 && !layout.overlap && layout.left, JSON.stringify({width, ...layout}));
          assert.deepEqual(layout.reverse, width > 850 ? [false, true, false, true] : [false, false, false, false]);
          assert.ok(layout.paragraphSizes.every(size => size >= 18 && size <= 20), 'Body copy size at ' + width);
          assert.equal(layout.accent, '#a84432');
          const layers = page.locator('.msp-shield .msp-layer');
          assert.equal(await layers.count(), 3);
          const timelines = () => layers.evaluateAll(elements => elements.map(element => {
            const animation = element.getAnimations().find(item => item.animationName === 'mspLayer');
            return animation && {time: animation.currentTime, delay: animation.effect.getTiming().delay};
          }));
          await page.emulateMedia({reducedMotion: 'no-preference'});
          const shield = page.locator('.msp-shield');
          await shield.scrollIntoViewIfNeeded();
          await page.waitForFunction(() => document.querySelector('.msp-shield')?.dataset.signatureMotion === 'visible');
          const before = await timelines();
          assert.deepEqual(before.map(item => item?.delay), [0, 200, 400]);
          await page.waitForFunction(times => [...document.querySelectorAll('.msp-shield .msp-layer')].every((layer, index) =>
            layer.getAnimations().some(item => item.animationName === 'mspLayer' && item.currentTime > times[index])),
          before.map(item => item.time), {timeout: 2000});
          await page.emulateMedia({reducedMotion: 'reduce'});
          assert.deepEqual(await layers.evaluateAll(elements => elements.map(element => getComputedStyle(element).animationName)), Array(3).fill('none'));
        }
        for (const summary of await page.locator(previewRoot + ' details summary').all()) {
          await summary.press('Enter');
          assert.ok(await summary.locator('..').getAttribute('open') !== null);
          await summary.press('Enter');
          assert.equal(await summary.locator('..').getAttribute('open'), null);
        }
        for (const href of await page.locator(previewRoot + ' a[href]').evaluateAll(nodes => nodes.map(node => node.href))) {
          assert.equal(new URL(href).origin, preview.origin);
          const destination = new URL(href);
          destination.hash = '';
          if (destination.href !== preview.href) links.add(href);
        }
        await page.evaluate(() => { document.activeElement.blur(); window.scrollTo(0, 0); });
        await page.screenshot({path: path.join(output, 'ua-signature-' + (canonical ? 'canonical-' : '') + variant + '-' + width + '.jpg'), type: 'jpeg', quality: 84, fullPage: true});
        if (width === 390) {
          if (reference) {
            await page.locator('.signature-seo-cta--secondary').click();
            await page.waitForURL(preview.href + '#signature-seo-services');
          }
          await page.locator(reference ? '.signature-seo-hero .signature-seo-cta[href$="/contact/"]' : compact ? '.oc-hero .oc-button' : '.msp-hero .msp-cta').click();
          await page.waitForURL(new URL(contactPath, origin).href);
        }
        assert.deepEqual(errors, [], 'JavaScript errors at ' + width);
        assert.deepEqual(broken, [], 'Failed responses at ' + width);
        console.log('PASS Signature ' + variant + ' at ' + width + ' px');
      } finally {
        await page.close();
      }
    }

    if (reference) await verifySeoMotion(context, preview.href);
    assert.ok(links.has(new URL(contactPath, origin).href));
    for (const href of links) {
      const response = await context.request.get(href, {maxRedirects: 0});
      assert.equal(response.status(), 200, 'Signature destination ' + href);
    }
    const original = await context.newPage();
    const response = await original.goto(seo.href, {waitUntil: 'domcontentloaded'});
    assert.equal(response.status(), 200);
    assert.equal(original.url(), seo.href);
    assert.equal(await original.locator('h1').count(), 1);
    assert.equal(await original.locator('link[rel=canonical]').getAttribute('href'), seo.href);
    assert.ok(await original.locator('link[hreflang="uk-UA"]').count());
    assert.doesNotMatch((response.headers()['x-robots-tag'] || '') + ' ' +
      (await original.locator('meta[name=robots]').evaluateAll(nodes => nodes.map(node => node.content).join(' '))),
    /\b(?:noindex|nofollow|none)\b/i);
    assert.equal(await original.locator('[data-signature-preview], link[href*="/signature-pilot.css"], link[href*="/signature-seo/reference.css"], link[href*="/compact-service.css"]').count(), 0);

    const sitemap = await context.request.get(new URL('/mrseo-locales-sitemap.xml', origin).href);
    assert.equal(sitemap.status(), 200);
    assert.equal((await sitemap.text()).includes(preview.pathname), canonical, 'Signature sitemap membership');
    console.log('PASS Signature link destinations, open canonical SEO page, and preview isolation');
  } finally {
    await context.close();
  }
}

module.exports = {verifySignaturePreview, variants};

if (require.main === module) {
  (async () => {
    const {chromium} = require('playwright');
    const browser = await chromium.launch({
      ...(process.env.MRSEO_CHROMIUM ? {executablePath: process.env.MRSEO_CHROMIUM} : {}),
    });
    try {
      const selected = process.argv[2] === '--all' ? Object.keys(variants)
        : process.argv[2] === '--cms' ? Object.keys(variants).filter(key => /^(?:opencart|wordpress)(?:-ru)?$/.test(key)) : ['seo'];
      for (const variant of selected) {
        await verifySignaturePreview(browser, process.env.MRSEO_TEST_ORIGIN || 'https://mrseo.tech', process.env.MRSEO_SIGNATURE_SHOTS, variant);
      }
    } finally {
      await browser.close();
    }
  })().catch(error => { console.error(error); process.exitCode = 1; });
}
