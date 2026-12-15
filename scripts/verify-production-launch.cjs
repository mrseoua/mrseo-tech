'use strict';
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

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

(async () => {
  const browser = await chromium.launch({headless: true});
  try {
    const context = await browser.newContext();
    await context.route(url => url.origin !== site.origin, route => route.abort());
    const { request } = context;
    for (const mode of ['', 'wp-alone', 'wrong-key', 'wp-closed']) {
      await checkRobots(request, '/', mode, true);
    }
    for (const route of ['/', '/md/', '/md/seo/']) await checkRobots(request, route, 'approved', false);
    for (const language of languages) {
      const home = language === 'uk' ? '/' : '/' + language + '/';
      await checkRobots(request, home, 'production-approval', false);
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
    assert.equal(urls.length, 981);
    assert.equal(new Set(urls).size, 981);
    assert.ok(!urls.some(url => /premium-tech-preview|orbit-lab|mrseo_enquiry/.test(url)));
    console.log('PASS indexing default, WordPress approval gates, staged locales, protected routes and 981 sitemap URLs');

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
