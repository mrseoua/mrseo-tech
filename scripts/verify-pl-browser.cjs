#!/usr/bin/env node
// The Polish release uses the Ukrainian PHP layouts, including active
// family references for Polish services whose former UA URLs redirect.
const { chromium } = require('playwright');
const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');

const origin = (process.env.MRSEO_TEST_ORIGIN || 'http://127.0.0.1:8080').replace(/\/$/, '');
const shard = Number(process.env.MRSEO_LOCALE_SHARD || 0);
const shots = path.resolve(process.env.MRSEO_PL_SHOT_DIR || 'shots');
const viewports = [360, 390, 1440];

// Third column is the active UA reference. The last column identifies the
// shared Ukrainian commercial art when its original route is archived.
const routes = [
  ['local-seo', 'seo', 'local-seo'],
  ['ecommerce-seo', 'seo', 'ecommerce-seo'],
  ['service-business-seo', 'seo', 'service-business-seo'],
  ['international-seo', 'seo', 'international-seo'],
  ['seo-audit', 'seo', 'seo-audit'],
  ['google-ads', 'hub', 'google-ads'],
  ['google-shopping', 'campaign', 'google-shopping', 'google-shopping'],
  ['local-google-ads', 'campaign', 'local-google-ads', 'local-google-ads'],
  ['audyt-google-ads', 'specialist', 'seo-audit', 'google-ads-audit'],
  ['problemy-merchant-center', 'specialist', 'google-shopping', 'merchant-center'],
  ['tworzenie-sklepow-internetowych', 'hub', 'horoshop'],
  ['sklepy-woocommerce-shopify', 'specialist', 'landing-pages', 'online-store-development'],
  ['store-conversion', 'specialist', 'landing-pages', 'store-conversion'],
  ['catalog-automation', 'specialist', 'business-automation', 'catalog-automation'],
  ['store-migration', 'specialist', 'landing-pages', 'store-migration'],
  ['tworzenie-stron-internetowych', 'hub', 'service-websites'],
  ['service-websites', 'specialist', 'local-business-websites', 'local-business-websites'],
  ['landing-pages', 'specialist', 'landing-pages', 'landing-pages'],
  ['corporate-websites', 'specialist', 'corporate-websites', 'corporate-websites'],
  ['website-redesign', 'specialist', 'corporate-websites', 'website-redesign'],
  ['opieka-wordpress', 'specialist', 'corporate-websites', 'website-maintenance'],
  ['api-integrations', 'specialist', 'api-integrations', 'api-integrations'],
  ['website-speed-security', 'specialist', 'corporate-websites', 'website-speed-security'],
  ['web-development', 'hub', 'web-development'],
  ['web-applications', 'specialist', 'web-applications', 'web-applications'],
  ['crm-development', 'specialist', 'crm-development', 'crm-development'],
  ['ga4-conversions', 'specialist', 'business-dashboards', 'ga4-conversions'],
  ['analytics', 'specialist', 'business-dashboards', 'analytics'],
  ['seo', 'hub', 'seo'],
  ['business-automation', 'specialist', 'business-automation', 'business-automation'],
  ['ai-agents', 'specialist', 'ai-agents', 'ai-agents'],
  ['chatbot-development', 'specialist', 'chatbot-development', 'chatbot-development'],
  ['business-dashboards', 'specialist', 'business-dashboards', 'business-dashboards'],
  ['client-portals', 'portal', 'client-portals'],
  ['', 'home', ''],
  ['about', 'about', 'about'],
  ['contact', 'contact', 'contact'],
  ['portfolio', 'portfolio', 'portfolio'],
  ['privacy', 'privacy', 'privacy'],
];

const menuSlugs = routes.slice(0, routes.findIndex(([slug]) => slug === '')).map(([slug]) => slug);
const commercialStages = ['hero', 'problems', 'approach', 'work', 'result', 'terms', 'faq', 'cta'];
const hubStages = [...commercialStages.slice(0, 3), 'catalog', ...commercialStages.slice(3)];
const roots = {
  home: '.pt-ua-home',
  hub: '.pti-page',
  seo: '.psc-page',
  specialist: '.puc-page',
  campaign: '.puc-page',
  portal: '.udv-page',
  about: '.about-page',
  contact: 'main',
  portfolio: '.mx-experience',
  privacy: '.mrseo-privacy-page',
  commerceRef: '.ukseo--horoshop',
};

function url(locale, slug) {
  return origin + (locale === 'pl' ? '/pl/' : '/') + (slug ? slug + '/' : '');
}

async function capture(page, target, file, family) {
  const response = await page.goto(target, { waitUntil: 'domcontentloaded', timeout: 30000 });
  assert.equal(response.status(), 200, target);
  assert.equal(page.url(), target, 'Unexpected redirect');
  await page.evaluate(() => document.fonts.ready);
  const report = await page.locator(roots[family]).evaluate((root) => {
    const measure = (element) => {
      if (!element) return null;
      const r = element.getBoundingClientRect();
      const style = getComputedStyle(element);
      return { left: r.left, right: r.right, height: r.height, width: r.width,
        font: parseFloat(style.fontSize), background: style.backgroundColor };
    };
    const stages = [...root.querySelectorAll('[data-ua-stage]')].map((e) => e.dataset.uaStage);
    const work = root.querySelector('[data-ua-stage="work"] .pti-wrap, [data-ua-stage="work"] .seo-shell');
    const step = work?.querySelector('.pti-step, .seo-plan-step');
    const svg = [...root.querySelectorAll('svg.puc-motion, svg.psc-motion, svg.local-reference-static, svg.pue-motion')];
    const links = (selector) => [...root.querySelectorAll(selector)].map((a) => a.pathname);
    return {
      lang: document.documentElement.lang, title: document.title,
      descriptions: [...document.querySelectorAll('meta[name=description]')].map((x) => x.content),
      robots: document.querySelector('meta[name=robots]')?.content || '',
      canonical: [...document.querySelectorAll('link[rel=canonical]')].map((x) => x.href),
      alternates: [...document.querySelectorAll('link[rel=alternate][hreflang]')].map((x) => [x.hreflang, x.href]),
      h1: root.querySelector('h1')?.innerText, h1Count: document.querySelectorAll('h1').length,
      viewport: innerWidth, scrollWidth: Math.max(document.documentElement.scrollWidth, document.body.scrollWidth),
      heading: measure(root.querySelector('h1')), work: measure(work), step: measure(step?.querySelector('p')),
      mobileContact: measure(document.querySelector('.mrseo-mobile-contact-bar summary')),
      mobileCall: measure(document.querySelector('.mrseo-mobile-call')),
      border: step ? parseFloat(getComputedStyle(step).borderTopWidth) : null,
      heroArt: measure(root.querySelector('.psc-hero-stage, .pt-globe, .about-experience, .mx-art')),
      artwork: svg.map((e) => [e.dataset.pucScene || e.dataset.pscScene || e.dataset.pueScene,
        e.getBoundingClientRect().width, !!e.querySelector('animate,animateMotion,animateTransform')]),
      stages, ref: root.dataset.pucRoute || root.dataset.pscRoute,
      pairs: root.querySelectorAll('.ua-paired-answer,.ads-problem-fix,.local-ref-answer,.seo-problem-answer,.service-problem-answer').length,
      steps: work?.querySelectorAll('.pti-step,.seo-plan-step').length || 0,
      faq: root.querySelectorAll('[data-ua-stage="faq"] details').length,
      ctaPanel: measure(root.querySelector('[data-ua-stage="cta"] .category-cta-inner,[data-ua-stage="cta"] .pti-wrap')),
      contact: root.querySelector('[data-ua-stage="cta"] a[href$="/contact/"]')?.pathname,
      cyrillic: (root.innerText + ' ' + [...root.querySelectorAll('svg text,[data-detail]')].map((e) => e.textContent + ' ' + (e.dataset.detail || '')).join(' ')).match(/\p{Script=Cyrillic}+/gu),
      satellites: links('.pt-node[href]'), catalogue: links('.category-tile a[href]'),
      nativeGlobe: !!root.querySelector('.pt-globe canvas') && !!root.querySelector('.pt-globe img'),
      texture: root.querySelector('.pt-globe')?.dataset.earthSrc,
      paths: root.querySelectorAll('.pt-orbit-lines path').length,
      tileArt: [...root.querySelectorAll('.category-tile-art')].map((e) => !!e.querySelector('svg, img')),
      portalAsset: root.querySelector('.udv-premium-hero-image')?.getAttribute('src'),
      portalDetails: root.querySelectorAll('[data-udv-lower] img.udv-premium-detail-image').length,
      form: root.querySelector('form#contact-form')?.getAttribute('action'),
    };
  });
  await page.screenshot({ path: path.join(shots, file), fullPage: true,
    type: 'jpeg', quality: 75, animations: 'disabled', timeout: 45000 });
  return { ...report, robotsHeader: response.headers()['x-robots-tag'] };
}

function checkPair(ours, reference, slug, family, scene, target) {
  assert.match(ours.lang, /^pl(?:-|$)/i);
  assert.equal(ours.h1Count, 1);
  assert(ours.h1.length >= 10 && ours.title.length >= 12);
  assert.deepEqual(ours.canonical, [target]);
  assert.equal(ours.descriptions.length, 1);
  assert(ours.descriptions[0].length > 30);
  for (const token of ['noindex', 'nofollow']) {
    assert.match(ours.robots, new RegExp(token));
    assert.match(ours.robotsHeader, new RegExp(token));
  }
  assert.deepEqual(ours.alternates.filter(([lang]) => lang === 'pl-PL'), [['pl-PL', target]]);
  assert(ours.scrollWidth <= ours.viewport + 4, 'Horizontal overflow ' + ours.scrollWidth);
  if (ours.viewport < 700) {
    assert.equal(ours.mobileCall.width, 0, 'Use the Ukrainian single-action mobile contact');
    assert.deepEqual(ours.mobileContact, reference.mobileContact, 'Native mobile contact geometry');
  }
  assert.equal(ours.cyrillic, null, 'Untranslated text: ' + ours.cyrillic?.join(' '));
  // Ads audit and Merchant Center use the archived specialist layout.
  // The active UA parallels are from the SEO-audit and paid-campaign families.
  const archivedAudit = ['audyt-google-ads', 'problemy-merchant-center'].includes(slug);
  const headingFont = archivedAudit && ours.viewport < 680 ? Math.max(36, 0.094 * ours.viewport) : reference.heading.font;
  assert(Math.abs(ours.heading.font - headingFont) < 0.1, 'Ukrainian headline typography ' + ours.heading.font + ' / ' + headingFont);
  if (ours.work && reference.work) {
    assert(Math.abs(ours.work.width - reference.work.width) <= 2, 'Work container parity');
  }
  if (family === 'hub') {
    assert.deepEqual(ours.stages, hubStages);
    assert(ours.nativeGlobe && ours.satellites.length >= 3);
    assert.deepEqual(ours.satellites, ours.catalogue, 'Catalogue links match the satellites');
    if (slug === 'web-development') {
      const expected = ['web-applications','crm-development','client-portals','business-automation','api-integrations',
        'ai-agents','chatbot-development','analytics','ga4-conversions','business-dashboards'].map((key) => '/pl/' + key + '/');
      assert.deepEqual(ours.satellites, expected, 'Development satellites');
    }
    assert(ours.tileArt.every(Boolean), 'Each catalogue card has artwork');
    assert.equal(ours.pairs, 3);
    assert.equal(ours.ctaPanel.background, reference.ctaPanel.background, 'Native category CTA colour');
    assert(Math.abs(ours.ctaPanel.width - reference.ctaPanel.width) <= 2, 'Native category CTA inset');
  }
  if (['seo', 'specialist', 'campaign'].includes(family)) {
    const expected = slug === 'analytics' || slug === 'sklepy-woocommerce-shopify' ? hubStages : commercialStages;
    assert.deepEqual(ours.stages, expected);
    assert.equal(ours.pairs, 3);
    assert.equal(ours.steps, 3);
    assert(ours.faq >= 3);
    assert(ours.heroArt.width >= 240);
    assert(ours.work.left >= 15 && ours.work.right <= ours.viewport - 15);
    assert(ours.step.font >= 16);
    if (scene) {
      assert.equal(ours.ref, scene);
      const count = slug === 'analytics' ? 7 : 6;
      assert.equal(ours.artwork.length, count);
      assert(ours.artwork.every(([id, width, motion]) => id.startsWith(scene + '-') && width > 40 && motion));
    }
  }
  if (family === 'portal') {
    assert.deepEqual(ours.stages, commercialStages);
    assert.equal(ours.pairs, 3);
    assert.equal(ours.faq, 3);
    assert.equal(ours.portalAsset, reference.portalAsset);
    assert.equal(ours.portalDetails, 2);
  }
  if (['hub', 'seo', 'specialist', 'campaign', 'portal'].includes(family)) {
    assert.equal(ours.contact, '/pl/contact/');
  }
  if (family === 'home') {
    assert(ours.nativeGlobe);
    assert.equal(ours.texture, reference.texture);
    assert.equal(ours.paths, 5);
    assert(ours.heading.height <= reference.heading.height + 1, 'Homepage headline wraps differently');
    assert.equal(ours.satellites.length, 5);
    assert(ours.satellites.every((target) => target.startsWith('/pl/')));
  }
  if (family === 'contact') assert.equal(ours.form, url('pl', 'contact'));
}

async function checkInteractions(page, target, family, slug, width) {
  if (!['home', 'hub', 'seo', 'specialist', 'campaign', 'portal', 'about', 'contact'].includes(family)) return;
  await page.goto(target, { waitUntil: 'domcontentloaded' });
  if (['hub','seo','specialist','campaign','portal'].includes(family)) {
    const cta = page.locator('[data-ua-stage="cta"] a[href$="/pl/contact/"]').first();
    await cta.scrollIntoViewIfNeeded();
    const measureContrast = () => cta.evaluate((el) => {
      const style = getComputedStyle(el);
      const rgb = (value) => value.match(/[0-9.]+/g)?.map(Number) || [];
      const luminance = (c) => c.slice(0,3).map(x=>x/255).map(x=>x<=0.04045?x/12.92:((x+0.055)/1.055)**2.4).reduce((sum,x,i)=>sum+x*[0.2126,0.7152,0.0722][i],0);
      const fg=rgb(style.color), bg=rgb(style.backgroundColor);
      const a=luminance(fg), b=luminance(bg);
      return { label:el.innerText.trim(), fg:style.color, bg:style.backgroundColor,
        opaque:bg.length===3||bg[3]===1, ratio:(Math.max(a,b)+0.05)/(Math.min(a,b)+0.05) };
    });
    const check = (state) => { assert(state.label && state.opaque && state.ratio>=4.5, 'PL final CTA contrast: '+JSON.stringify(state)); };
    check(await measureContrast());
    await cta.hover();
    await page.waitForTimeout(350);
    check(await measureContrast());
    await page.mouse.move(0,0);
  }
  if (family === 'portal') {
    const pause = page.locator('.udv-motion-toggle');
    await page.waitForFunction(() => document.querySelector('.udv-motion-toggle')?.disabled === true);
    await page.locator('.udv-story-step').nth(2).press('Enter');
    assert.equal(await page.locator('[data-udv-index]').innerText(), '03 / 03');
    await page.emulateMedia({ reducedMotion: 'no-preference' });
    await page.waitForFunction(() => document.querySelector('.udv-motion-toggle')?.disabled === false);
    await pause.press('Space');
    assert.equal(await pause.getAttribute('aria-pressed'), 'false');
    await pause.press('Space');
    assert.equal(await pause.getAttribute('aria-pressed'), 'true');
  }
  const tabs = page.locator('.psc-hero-scene [data-puc-tab], .psc-hero-scene [data-psc-tab]');
  if (await tabs.count()) {
    assert.equal(await tabs.count(), 3);
    await tabs.nth(2).press('Enter');
    assert.equal(await tabs.nth(2).getAttribute('aria-pressed'), 'true', 'Third scene phase is active');
    assert.equal(await page.locator('[data-puc-index], [data-psc-index]').first().innerText(), '03 / 03');
  }
  const pauseSelector = '.pt-rotate,.psc-hero-scene .psc-pause,.pue-pause';
  const pause = page.locator(pauseSelector).first();
  if (await pause.count()) {
    await page.waitForFunction((selector) => document.querySelector(selector)?.disabled, pauseSelector);
    assert.match(await pause.innerText(), /Wznów/);
    if (width === 390) {
      await page.emulateMedia({ reducedMotion: 'no-preference' });
      // The media query event updates the disabled button asynchronously.
      await page.waitForFunction((selector) => document.querySelector(selector)?.disabled === false, pauseSelector);
      await page.keyboard.press('Tab');
      await pause.focus();
      await page.waitForFunction(() => {
        const focused = document.activeElement;
        return focused.matches(':focus-visible') && focused.getBoundingClientRect().width >= 24;
      });
      const hero = page.locator('.psc-hero-stage svg.puc-motion,.psc-hero-stage svg.psc-motion').first();
      if (await hero.count()) {
        await hero.evaluate((svg) => svg.scrollIntoView({ block: 'center', behavior: 'instant' }));
        const start = await hero.evaluate((svg) => svg.getCurrentTime());
        await page.waitForFunction((time) => {
          const svg = document.querySelector('.psc-hero-stage svg.puc-motion,.psc-hero-stage svg.psc-motion');
          return !svg.animationsPaused() && svg.getCurrentTime() > time + 0.04;
        }, start, { timeout: 6000 });
      }
      await pause.press('Space');
      assert.equal(await pause.getAttribute('aria-pressed'), 'true', 'Motion pause is active');
      if (await hero.count()) assert(await hero.evaluate((svg) => svg.animationsPaused()));
      await pause.press('Space');
      assert.equal(await pause.getAttribute('aria-pressed'), 'false', 'Motion resumed');
      await page.emulateMedia({ reducedMotion: 'reduce' });
    }
  }
  if (family === 'hub') {
    await page.waitForFunction(() => document.querySelector('.category-home .pt-orbit')?.dataset.orbitMotion === 'reduced');
  }
  if (slug === 'local-seo' && width !== 360) {
    const menu = page.locator('[data-ua-mega]');
    assert.equal(await menu.locator('.mrseo-mega-item--planned').count(), 0);
    const list = await menu.locator('.mrseo-catalog-parent,.mrseo-catalog-link').evaluateAll((links) => links.map((a) => a.pathname).sort());
    assert.deepEqual(list, menuSlugs.map((s) => '/pl/' + s + '/').sort());
    if (width === 390) await page.locator('.menu-toggle').click();
    await page.locator('.services-menu-toggle').first().click();
    const link = menu.locator('a[href$="/pl/international-seo/"]');
    await link.click();
    await page.waitForURL(url('pl', 'international-seo'));
  }
  if (family === 'contact' && width === 390) {
    const mobile = page.locator('.mrseo-mobile-contact-bar');
    await mobile.locator('summary').click();
    assert.equal(await mobile.locator('.mrseo-contact-ui-panel a:visible').count(), 3);
    await mobile.locator('summary').click();
    assert.equal(await page.locator('.mrseo-contact-page-phone').getAttribute('href'), 'tel:+380976394848');
    const form = page.locator('#contact-form');
    const formData = await form.evaluate((el) => ({
      nonce: el.querySelector('[name=mrseo_nonce]').value,
      language: el.querySelector('[name=mrseo_lang]').value,
      action: el.querySelector('[name=action]').value,
      trap: !!el.querySelector('[name=contact_company_extra]'),
      privacy: el.querySelector('.mrseo-privacy-notice a').pathname,
    }));
    assert(formData.nonce && formData.trap);
    assert.deepEqual([formData.language, formData.action, formData.privacy], ['pl', 'mrseo_contact', '/pl/privacy/']);
    await page.locator('.contact-brief-choice').first().click();
    assert.match(await form.locator('textarea').inputValue(), /Na stronę/);
    const rejected = await page.request.post(target, { form: {
      action: 'mrseo_contact', mrseo_lang: 'pl', mrseo_nonce: 'invalid',
    } });
    assert.equal(rejected.status(), 200);
    assert.match(await rejected.text(), /Sprawdź dane formularza/);
  }
}

async function run() {
  assert([0, 1, 2, 3].includes(shard));
  fs.mkdirSync(shots, { recursive: true });
  const browser = await chromium.launch({
    headless: true, args: ['--no-sandbox'],
    ...(process.env.MRSEO_CHROMIUM ? { executablePath: process.env.MRSEO_CHROMIUM } : {}),
  });
  const reports = [];
  const errors = [];
  try {
    for (const [slug, family, ref, scene] of routes.filter((_, index) => index % 4 === shard)) {
      for (const width of viewports) {
        const page = await browser.newPage({ viewport: { width, height: 900 },
          deviceScaleFactor: 1, reducedMotion: 'reduce' });
        const errorsInPage = [];
        page.on('pageerror', (e) => errorsInPage.push(e.message));
        const target = url('pl', slug);
        const name = slug || 'home';
        try {
          const ours = await capture(page, target, `pl-${name}-${width}.jpg`, family);
          const refFamily = slug === 'audyt-google-ads' ? 'seo' : slug === 'problemy-merchant-center' ? 'campaign' : ref === 'horoshop' ? 'commerceRef' : family;
          const reference = await capture(page, url('uk', ref), `pl-ua-${name}-${width}.jpg`, refFamily);
          reports.push({ slug, ref, family, width, ours, reference });
          checkPair(ours, reference, slug, family, scene, target);
          await checkInteractions(page, target, family, slug, width);
          assert.deepEqual(errorsInPage, []);
        } catch (error) {
          console.error(target, width, error.message);
          errors.push(`${target} ${width}px: ${error.message}`);
        } finally {
          await page.close();
        }
      }
    }
  } finally {
    await browser.close();
  }
  fs.writeFileSync(path.join(shots, `pl-diagnostics-${shard}.json`), JSON.stringify({ reports, errors }, null, 2));
  assert.deepEqual(errors, []);
  console.log(`Polish WordPress browser PASS: shard ${shard}, ${reports.length} pairs at 360/390/1440 px.`);
}
run().catch((error) => { console.error(error); process.exitCode = 1; });
