'use strict';
const assert = require('node:assert/strict');
const fs = require('node:fs');
const {chromium} = require('playwright');

const inventory = JSON.parse(fs.readFileSync('md-production-inventory.json', 'utf8'));
const origin = 'https://mrseo.tech';
const markets = {
  md: {lang: 'ro-MD', commercial: ['seo','google-ads','online-shop-development','website-design']},
  'md-ru': {lang: 'ru-MD', commercial: ['seo','online-shop-development','website-design']},
};
const widths = [360, 390, 1440];
const diagnostics = [];
const errors = [];

function robots(value) {
  return (value || '').toLowerCase().split(/[^a-z]+/);
}
function verifyRobots(value, description) {
  const directives = robots(value);
  assert(directives.includes('noindex') && directives.includes('nofollow'), description + ': ' + value);
}
async function checkContact(page, market) {
  const form = page.locator('main form#contact-form');
  assert.equal(await form.locator('input[name="mrseo_lang"]').getAttribute('value'), market);
  assert.ok(await form.locator('input[name="mrseo_nonce"]').getAttribute('value'), 'form nonce');
  assert.equal(await form.locator('input[name="action"]').getAttribute('value'), 'mrseo_contact');
  assert.equal(await form.evaluate(el => el.method), 'post');
  assert.equal(await form.evaluate(el => el.checkValidity()), false, 'empty form must fail validation');
  await form.locator('input[name="contact_name"]').fill('Local validation example');
  await form.locator('input[name="contact_email"]').fill('invalid-email');
  await form.locator('textarea[name="contact_message"]').fill('Browser validation sample. No submission.');
  assert.equal(await form.evaluate(el => el.checkValidity()), false, 'invalid email must fail validation');
  await form.locator('input[name="contact_email"]').fill('preview@example.invalid');
  assert.equal(await form.evaluate(el => el.checkValidity()), true, 'valid input must pass validation');
  assert.ok(await form.locator('a[href$="/'+market+'/privacy/"]').count(), 'privacy notice');
  await page.setViewportSize({width: 390,height:900});
  const mobile = page.locator('.mrseo-mobile-contact-bar');
  assert.equal(await mobile.locator('.mrseo-mobile-call').isVisible(), false);
  const action = mobile.locator('.mrseo-mobile-write > summary');
  await action.press('Enter');
  const panel = mobile.locator('.mrseo-contact-ui-panel');
  const box = await panel.boundingBox();
  assert(box && box.x >= -1 && box.x + box.width <= 391 && box.y >= 0);
  assert.deepEqual(await panel.locator('a span:first-child').allTextContents(), ['WhatsApp','Telegram','Viber']);
}
async function checkMenu(page, market) {
  for (const width of [390,1440]) {
    await page.setViewportSize({width,height:900});
    if (width === 390) await page.locator('header .menu-toggle').click();
    await page.locator('header .services-menu-toggle').click();
    const menu = page.locator('[data-ua-mega]');
    const box = await menu.boundingBox();
    assert(box && box.width > 200 && box.x >= -3 && box.x + box.width <= width + 3);
    assert(await menu.locator('a[href$="/'+market+'/website-design/"]').isVisible());
    await page.locator('header .services-menu-toggle').click();
    if (width === 390) await page.locator('header .menu-toggle').click();
  }
}

(async () => {
  // Use the same desktop profile and software WebGL configuration as the existing EU production audit.
  const browser = await chromium.launch({headless:true,args:['--disable-dev-shm-usage','--enable-webgl','--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader']});
  const page = await browser.newPage({
    viewport:{width:360,height:900},
    reducedMotion:'reduce',
    locale:'ro-MD',
    userAgent:'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',
  });
  let rateLimited = 0;
  try {
    for (const [url, expected] of Object.entries(inventory)) {
      try {
        const [, market, slug = ''] = new URL(url).pathname.split('/');
        const {lang, commercial} = markets[market];
        const services = commercial.map(service => origin + '/' + market + '/' + service + '/').sort();
        await page.setViewportSize({width:360,height:900});
        let response = await page.goto(url,{waitUntil:'domcontentloaded',timeout:34000});
        if (response?.status() === 429) {
          const raw = response.headers()['retry-after'];
          const seconds = raw ? (/^\d+$/.test(raw) ? Number(raw) : Math.ceil((Date.parse(raw)-Date.now())/1000)) : 10;
          if (seconds <= 60 && Number.isFinite(seconds)) {
            await new Promise(resolve => setTimeout(resolve, 1000*Math.max(seconds, 5)));
            response = await page.goto(url,{waitUntil:'domcontentloaded',timeout:34000});
          }
        }
        if (response?.status() === 429) rateLimited++;
        assert.equal(response?.status(), 200, 'production HTTP '+response?.status());
        assert.equal(response.request().redirectedFrom(), null, 'unexpected redirect');
        assert.equal(page.url(), url);
        verifyRobots(response.headers()['x-robots-tag'], 'HTTP robots');
        const meta = await page.evaluate(() => ({
          lang: document.documentElement.lang,
          canonical: [...document.querySelectorAll('link[rel=canonical]')].map(el=>el.href),
          alternates: [...document.querySelectorAll('link[rel=alternate][hreflang]')].map(el=>[el.hreflang,el.href]),
          robots: [...document.querySelectorAll('meta[name=robots]')].map(el=>el.content),
          menu: [...document.querySelectorAll('[data-ua-mega] .mrseo-catalog-parent,[data-ua-mega] .mrseo-catalog-link')].map(el=>el.href).sort(),
          languages: document.querySelectorAll('header .mrseo-language-options a').length,
          h1: document.querySelectorAll('main h1').length,
          title: document.title,
          descriptions: [...document.querySelectorAll('head meta[name="description"]')].map(el=>el.content),
          schemas: [...document.querySelectorAll('script[type="application/ld+json"]')].map(el=>JSON.parse(el.textContent)),
          faqs: [...document.querySelectorAll('main details')].map(el=>({
            question: el.querySelector('summary')?.textContent?.trim(),
            answer: el.querySelector('p')?.textContent?.trim(),
          })).filter(item=>item.question && item.answer),

        }));
        assert.equal(meta.lang,lang);
        assert.equal(meta.h1,1);
        assert.deepEqual(meta.canonical,[url]);
        assert.equal(meta.alternates.length,Object.keys(expected).length);
        assert.deepEqual(Object.fromEntries(meta.alternates),expected);
        assert.equal(meta.robots.length,1);
        verifyRobots(meta.robots[0], 'HTML robots');
        assert.deepEqual(meta.menu,services);
        assert.equal(meta.languages,22);
        assert(meta.title && meta.descriptions.length === 1 && meta.descriptions[0]);
        const schema = meta.schemas.find(record => record.url === url && record.inLanguage === lang);
        assert(schema && schema.name === meta.title && schema.description === meta.descriptions[0], 'localized page JSON-LD');
        if(commercial.includes(slug)) {
          assert.equal(schema.mainEntity?.['@type'], 'Service');
          assert.equal(schema.mainEntity?.areaServed?.identifier, 'MD');
          assert.equal(meta.faqs.length, 3, 'three service FAQs');
        }
        const viewports = [];
        await page.evaluate(() => document.fonts.ready);
        for (const width of widths) {
          await page.setViewportSize({width,height:900});
          const overflow=await page.evaluate(() => Math.max(document.documentElement.scrollWidth,document.body.scrollWidth)-innerWidth);
          assert(overflow<=3, width+'px overflow '+overflow);
          viewports.push({width,overflow});
        }
        if (!slug) await checkMenu(page,market);
        if (slug === 'contact') await checkContact(page,market);
        if (commercial.includes(slug)) {
          const faq = page.locator('main details').filter({has:page.locator('p')}).first();
          await faq.locator('summary').press('Enter');
          assert(await faq.locator('p').isVisible(),'FAQ expands from keyboard');
        }
        diagnostics.push({url,status:200,viewports});
        console.log('PASS '+url+' HTTP 200, canonical, reciprocal hreflang, both robots directives, menu and 3 widths');
      } catch (e) {
        errors.push({url,error:e.message});
        console.error('FAIL '+url+' '+e.message);
        if (rateLimited >= 3) break;
      }
    }
  } finally {
    await browser.close();
    fs.writeFileSync('bg-production-browser.json',JSON.stringify({diagnostics,errors},null,2));
  }
  assert.equal(errors.length,0);
  assert.equal(diagnostics.length,17);
  console.log('Moldova production PASS: 17 URLs, 51 viewport observations, menus, 2 forms, 7 service FAQs, 17 JSON-LD records and both robots directives.');
})().catch(e=>{console.error(e);process.exitCode=1;});
