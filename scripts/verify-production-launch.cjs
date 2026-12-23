'use strict';
const assert = require('node:assert/strict');
const { chromium } = require('playwright');
const { verifySignaturePreview, variants } = require('./verify-signature-preview.cjs');

const origin = process.env.MRSEO_TEST_ORIGIN;
const site = new URL(origin);
assert.equal(site.hostname, '127.0.0.1', 'Use an isolated loopback WordPress');
const contactAdmin = '/wp-admin/admin-post.php';
const languages = 'uk ru en pl de fr it es nl ro cs pt sv da fi hu sk el bg hr md'.split(' ');

async function checkRobots(request, route, mode, closed, checkMeta = true) {
  const response = await request.get(origin + route, {
    headers: {'X-Mrseo-Ci-Indexing': mode}, maxRedirects: 0,
  });
  const header = response.headers()['x-robots-tag'] || '';
  const meta = (await response.text()).match(/<meta\b[^>]*name=["']robots["'][^>]*>/gi)?.join(' ') || '';
  for (const directives of checkMeta ? [header, meta] : [header]) {
    for (const directive of ['noindex', 'nofollow']) {
      assert.equal(new RegExp('\\b' + directive + '\\b').test(directives), closed, route + ' ' + mode + ': ' + directives);
    }
  }
  if (!closed) assert.equal(response.status(), 200);
}

async function verifyMenuPreview(context) {
  const target = origin + '/menu-preview/';
  for (const mode of ['', 'production-approval']) {
    await checkRobots(context.request, '/menu-preview/', mode, true);
    const response = await context.request.get(target, {headers: {'X-Mrseo-Ci-Indexing': mode}, maxRedirects: 0});
    assert.equal(response.status(), 200);
    assert.doesNotMatch(await response.text(), /<link[^>]+(?:rel=["']canonical["']|hreflang=)/i);
  }
  const sitemap = await context.request.get(origin + '/mrseo-locales-sitemap.xml');
  assert.equal(sitemap.status(), 200);
  assert.ok(!(await sitemap.text()).includes('/menu-preview/'));
  require('node:fs').mkdirSync('shots', {recursive: true});
  const page = await context.newPage();
  const errors = [];
  page.on('pageerror', error => errors.push(error.message));
  try {
    for (const width of [360, 390, 768, 1440, 1920]) {
      await page.setViewportSize({width, height: 1000});
      await page.emulateMedia({reducedMotion: 'reduce'});
      const response = await page.goto(target, {waitUntil: 'domcontentloaded'});
      assert.equal(response.status(), 200);
      assert.equal(page.url(), target);
      assert.equal(await page.locator('[data-mrseo-menu-preview]').count(), 1);
      const art = page.locator('.photo img');
      await art.evaluate(img => img.decode());
      assert.equal(await art.evaluate(img => img.naturalWidth), 1200);
      assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), 'Homepage overflow at ' + width);
      await page.screenshot({path:'shots/ua-menu-concept-home-'+width+'.jpg',type:'jpeg',quality:85,fullPage:true});
      await page.locator('#menuBtn').click();
      const tabs = page.getByRole('tab');
      assert.equal(await tabs.count(), 5);
      const expected = [15, 11, 17, 18, 23];
      for (let i = 0; i < expected.length; i++) {
        await tabs.nth(i).click();
        assert.equal(await tabs.nth(i).getAttribute('aria-selected'), 'true');
        assert.equal(await page.locator('.service').count(), expected[i]);
        assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), 'Preview overflow at ' + width + ', group ' + i);
        await page.locator('.service').first().click();
        assert.match(await page.locator('#notice').innerText(), /Обрано:/);
      }
      if (width === 1440) await page.screenshot({path:'shots/ua-menu-preview-development-1440.jpg',type:'jpeg',quality:85,fullPage:true});
      await tabs.last().press('Home');
      assert.equal(await tabs.first().getAttribute('aria-selected'), 'true');
      await page.keyboard.press('Escape');
      assert.ok(!await page.locator('#menu').isVisible());
      await page.locator('#menuBtn').press('Enter');
      assert.ok(await page.locator('#menu').isVisible());
      await page.evaluate(() => { document.querySelector('.rail').scrollLeft = 0; window.scrollTo(0, 0); document.activeElement.blur(); });
      await page.screenshot({path:'shots/ua-menu-preview-'+width+'.jpg',type:'jpeg',quality:85,fullPage:true});
      console.log('PASS isolated menu preview ' + width + 'px');
    }
    assert.deepEqual(errors, []);
    const original = await page.goto(origin + '/seo-signature-preview/', {waitUntil:'domcontentloaded'});
    assert.equal(original.status(), 200);
    assert.equal(await page.locator('[data-mrseo-menu-preview]').count(), 0);
    assert.equal(await page.locator('[data-signature-reference]').count(), 1);
  } finally {
    await page.close();
  }
}

(async () => {
  const browser = await chromium.launch({headless: true});
  try {
    const context = await browser.newContext();
    await context.route(url => url.origin !== site.origin, route => route.abort());
    const { request } = context;
    await verifyMenuPreview(context);
    for (const mode of ['', 'wp-alone', 'wrong-key', 'wp-closed']) {
      await checkRobots(request, '/', mode, true);
    }
    for (const route of ['/', '/md/', '/md/seo/']) await checkRobots(request, route, 'approved', false);
    for (const language of languages) {
      const home = language === 'uk' ? '/' : '/' + language + '/';
      await checkRobots(request, home, 'production-approval', false);
    }
    for (const route of ['/opencart-seo/', '/wordpress-seo/', '/ru/opencart-seo/', '/ru/wordpress-seo/']) {
      await checkRobots(request, route, '', true);
      await checkRobots(request, route, 'production-approval', false);
      await checkRobots(request, route + '?utm_source=qa', 'production-approval', true);
    }
    await checkRobots(request, '/md/?utm_source=qa', 'production-approval', true);
    for (const route of ['/fr/', '/?mrseo_design_preview=1', '/md/?utm_source=qa', '/?s=qa']) {
      await checkRobots(request, route, 'approved', true);
    }
    for (const route of ['/premium-tech-preview/', '/orbit-lab/', '/no-such-launch-page/']) {
      await checkRobots(request, route, 'approved', true, false);
    }
    for (const slug of ['', 'about', 'contact', 'portfolio', 'privacy', 'seo', 'website-design', 'online-shop-development']) {
      const suffix = slug ? slug + '/' : '';
      const retired = await request.get(origin + '/md-ru/' + suffix, {maxRedirects: 0,
        headers: {'X-Mrseo-Ci-Indexing': 'production-approval'},
      });
      assert.equal(retired.status(), 301, 'Retired ru-MD ' + suffix);
      assert.equal(new URL(retired.headers().location, origin).pathname, '/md/' + suffix);
    }
    assert.equal((await request.get(origin + '/md-ru/nonexistent/', {maxRedirects: 0})).status(), 410);
    const robots = await request.get(origin + '/robots.txt');
    assert.equal(robots.status(), 200);
    assert.match(await robots.text(), /Allow: \/\n/);
    assert.ok((await robots.text()).includes('Sitemap: ' + origin + '/mrseo-locales-sitemap.xml'));
    const sitemap = await request.get(origin + '/mrseo-locales-sitemap.xml');
    assert.equal(sitemap.status(), 200);
    const urls = [...(await sitemap.text()).matchAll(/<loc>(.*?)<\/loc>/g)].map(match => match[1]);
    assert.equal(urls.length, 985);
    assert.equal(new Set(urls).size, 985);
    assert.ok(!urls.some(url => /premium-tech-preview|orbit-lab|mrseo_enquiry/.test(url)));
    console.log('PASS indexing default, WordPress approval gates, staged locales, protected routes and 985 sitemap URLs');

    const inspect = async (reset = false) => {
      const response = await request.post(origin + contactAdmin, {form: {action: 'mrseo_ci_enquiry_inspect', ...(reset ? {reset_rate: '1'} : {})}});
      assert.equal(response.status(), 200);
      return response.json();
    };
    const page = await context.newPage();
    const prior = (await inspect()).length;
    for (const language of languages) {
      const route = (language === 'uk' ? '' : '/' + language) + '/contact/';
      await inspect(true);
      const get = await page.goto(origin + route + '?utm_source=launch_qa', {waitUntil: 'domcontentloaded'});
      assert.equal(get.status(), 200);
      assert.match(get.headers()['cache-control'] || '', /no-cache|no-store/);
      const form = page.locator('form:has([name="action"][value="mrseo_contact"])');
      assert.equal(await form.count(), 1, 'Form for ' + language);
      const input = {
        action: 'mrseo_contact', mrseo_lang: language,
        mrseo_nonce: await form.locator('[name="mrseo_nonce"]').inputValue(),
        contact_source: await form.locator('[name="contact_source"]').inputValue(),
        utm_source: await form.locator('[name="utm_source"]').inputValue(),
        contact_name: 'Launch QA', contact_email: 'launch-qa@example.invalid',
        contact_message: 'CI simulate mail failure, synthetic ' + language + ' / ' + prior,
      };
      if (language === 'md') {
        const post = await request.post(origin + contactAdmin, {form: input, headers: {'X-Mrseo-Ci-Turnstile': 'mock-all'}, maxRedirects: 0});
        assert.equal(new URL(post.headers().location).searchParams.get('message_status'), 'challenge');
      }
      const endpoint = new URL(await form.getAttribute('action'), origin);
      assert.equal(endpoint.origin, origin);
      if (language === 'md') {
        const foreign = await request.post(origin + contactAdmin, {
          form: input, headers: {Origin: 'https://example.invalid', 'Sec-Fetch-Site': 'cross-site'},
          maxRedirects: 0,
        });
        assert.equal(foreign.status(), 303, 'Cross-site submission must be rejected');
        assert.equal(new URL(foreign.headers().location, origin).searchParams.get('message_status'), 'invalid');
      }
      const browserHeaders = {Origin: origin, 'Sec-Fetch-Site': 'same-origin'};
      if (language === 'md') browserHeaders['X-Mrseo-Ci-Turnstile'] = 'mock-all';
      const sent = await request.post(endpoint.href, {
        form: {...input, ...(language === 'md' ? {'cf-turnstile-response': 'ci-valid'} : {})},
        headers: browserHeaders, maxRedirects: 0,
      });
      let receipt = sent;
      if (sent.status() === 303) {
        const url = new URL(sent.headers().location);
        assert.equal(url.searchParams.get('message_status'), 'received');
        assert.ok(url.searchParams.get('receipt'));
        receipt = await request.get(url.href);
      }
      assert.equal(receipt.status(), 200);
      assert.match(receipt.headers()['cache-control'] || '', /no-cache|no-store/);
      assert.match(await receipt.text(), /contact-receipt-success|contact-status-received|eu-message-status/);
      const duplicate = await request.post(endpoint.href, {form: input, maxRedirects: 0});
      assert.ok([200, 303].includes(duplicate.status()));
      const records = await inspect();
      const matches = records.filter(record => record.body.includes(input.contact_message));
      assert.equal(matches.length, 1, 'One private record for ' + language);
      assert.equal(matches[0].mail, 'failed');
      assert.equal(matches[0].status, 'private');
      assert.equal(matches[0].attempts.length, 1);
      assert.equal(matches[0].details.Locale, language);
      assert.equal(matches[0].details.UTM.utm_source, 'launch_qa');
      assert.equal(matches[0].details.Source, origin + route);
    }
    const saved = (await inspect()).slice(prior);
    assert.equal(saved.length, 21);
    const deliveries = await request.post(origin + contactAdmin, {form: {action: 'mrseo_ci_enquiry_inspect', routes_only: '1'}});
    const routes = (await deliveries.json()).slice(-21);
    for (const [position, language] of languages.entries()) {
      assert.ok(routes[position].subject.includes('[' + language.toUpperCase() + ']'));
      assert.deepEqual([].concat(routes[position].to), ['uk','ru','en'].includes(language)
        ? ['mrseo.com.ua@gmail.com','chessnok@ukr.net'] : ['hello@mrseo.tech']);
    }
    const first = saved[0];
    for (const route of ['/wp-json/wp/v2/mrseo_enquiry', '/?post_type=mrseo_enquiry&p=' + first.id, '/?s=synthetic']) {
      assert.ok(!(await (await request.get(origin + route)).text()).includes(first.body));
    }
    const anon = await request.post(origin + contactAdmin + '?action=mrseo_retry_enquiry&enquiry=' + first.id, {maxRedirects: 0});
    assert.ok(anon.status() >= 400);
    const adminPassword = process.env.MRSEO_QA_ADMIN_PASSWORD;
    assert.ok(adminPassword, 'An isolated administrator password is required');
    const editor = await browser.newContext();
    await editor.route(url => url.origin !== site.origin, route => route.abort());
    await editor.request.get(origin + '/wp-login.php');
    const login = await editor.request.post(origin + '/wp-login.php', {
      form: {log: 'preview', pwd: adminPassword, testcookie: '1', redirect_to: origin + '/wp-admin/'},
      maxRedirects: 0,
    });
    assert.equal(login.status(), 302, 'Isolated administrator login');
    for (const variant of Object.keys(variants)) await verifySignaturePreview(browser, origin, 'shots', variant);
    for (const variant of ['opencart','wordpress','opencart-ru','wordpress-ru']) await verifySignaturePreview(browser, origin, 'shots', variant, true);
    // Verify the published Ukrainian layout in an anonymous local browser.
    const previewPath='/';
    const publicPreview=await request.get(origin+previewPath);
    assert.ok((await publicPreview.text()).includes('data-global-navigation'));
    const navPage=await context.newPage();
    for(const width of [1440,390,360]){
      await navPage.setViewportSize({width,height:900});
      await navPage.goto(origin+previewPath,{waitUntil:'domcontentloaded'});
      const root=navPage.locator('[data-global-navigation]');
      assert.equal(await root.count(),1,'Public Ukrainian navigation');
      assert.match(await navPage.locator('meta[name=robots]').getAttribute('content'),/noindex/i);
      if(width<951)await navPage.locator('header .menu-toggle').click();
      await navPage.locator('header .services-menu-toggle').click();
      const tabs=root.getByRole('tab');
      assert.equal(await tabs.count(),5);
      await tabs.first().waitFor({state:'visible'});
      assert.equal(await tabs.first().getAttribute('aria-selected'),'true');
      for(let i=0;i<5;i++){
        await tabs.nth(i).click();
        assert.equal(await tabs.nth(i).getAttribute('aria-selected'),'true');
        assert.equal(await root.locator('[data-mgn-panel]:visible').count(),1);
        const panel=root.locator('[data-mgn-panel]:visible');
        assert.ok(await panel.locator('.mgn-card').count()>=4);
        assert.ok(await root.evaluate(el=>el.scrollWidth<=el.clientWidth+2),'Navigation overflow '+width);
      }
      await tabs.last().press('Home');
      assert.equal(await tabs.first().getAttribute('aria-selected'),'true');
      await tabs.first().press('End');
      assert.equal(await tabs.last().getAttribute('aria-selected'),'true');
      assert.equal(await root.locator('[data-mgn-panel="dev"] [data-planned-service="mobile-app-development"]').count(),0);
      assert.equal(await root.locator('a[href$="/mobile-app-development/"]').count(),1);
      assert.equal(await root.locator('a.mgn-canonical').count(),32);
      for (const slug of ['opencart-seo','wordpress-seo']) assert.equal(await root.locator('a.mgn-canonical[href$="/'+slug+'/"]').count(),1);
      assert.equal(await root.locator('a[data-planned-service]').count(),52);
      assert.equal(await root.locator('a.mgn-service').count(),84);
      assert.equal(await root.locator('[data-mgn-panel="commerce"] a[href$="/horoshop/"]').count(),1);
      assert.equal(await root.locator('[data-mgn-panel="seo"] a[href$="/horoshop/seo/"]').count(),1);
      assert.equal(await root.getByText('ЧИННІ ПОСЛУГИ',{exact:true}).count(),0);
      assert.ok(await root.locator('a[data-planned-service]').evaluateAll(links=>links.every(a=>new URL(a.href).pathname==='/contact/')));
      await tabs.first().click();
      await navPage.screenshot({path:'shots/ua-global-navigation-'+width+'.jpg',type:'jpeg',quality:82});
      await navPage.keyboard.press('Escape');
      assert.ok(!await root.isVisible(),'Escape closes global navigation');
    }
    await navPage.close();
    console.log('PASS public global navigation, five tabs, 32 canonical links, keyboard and 360/390/1440 geometry');
    const edit = await editor.newPage();
    await edit.goto(origin + '/wp-admin/post.php?action=edit&post=' + first.id, {waitUntil:'domcontentloaded'});
    const retry = await edit.locator('button[formaction*="mrseo_retry_enquiry"]').getAttribute('formaction');
    const retryUrl = new URL(retry);
    assert.equal(retryUrl.origin, site.origin);
    const denied = new URL(retry);
    denied.searchParams.set('mrseo_retry_nonce', 'bad');
    assert.equal((await editor.request.post(denied.href, {maxRedirects: 0})).status(), 403);
    const retryOptions = {headers: {'X-Mrseo-Ci-Mail': 'accepted'}, maxRedirects: 0};
    assert.equal((await editor.request.post(retryUrl.href, retryOptions)).status(), 303);
    assert.equal((await editor.request.post(retryUrl.href, retryOptions)).status(), 303);
    const recovered = (await inspect()).find(record => record.id === first.id);
    assert.equal(recovered.mail, 'accepted');
    assert.deepEqual(recovered.attempts.map(attempt => attempt.result), ['wp_mail_false', 'accepted']);
    console.log('PASS 21 real local forms with intercepted mail failures, private backup, duplicate suppression and source/UTM');
  } finally {
    await browser.close();
  }
})().catch(error => { console.error(error); process.exitCode = 1; });
