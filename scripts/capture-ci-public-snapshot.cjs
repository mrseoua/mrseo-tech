'use strict';

const assert = require('node:assert/strict');
const { createHash } = require('node:crypto');
const { writeFileSync } = require('node:fs');

const origin = new URL(process.env.MRSEO_TEST_ORIGIN);
assert.ok(origin.protocol === 'http:' && origin.hostname === '127.0.0.1' && origin.pathname === '/',
  'Public comparison must use a loopback WordPress fixture');
const locales = 'uk ru en pl de fr it es nl ro cs pt sv da fi hu sk el bg hr md'.split(' ');
const homes = locales.map(locale => locale === 'uk' ? '/' : '/' + locale + '/');
const ordinary = [...homes, '/seo/', '/google-ads/', '/service-websites/', '/horoshop/', '/web-development/', '/contact/'];
const sitemap = '/mrseo-locales-sitemap.xml';
const digest = value => createHash('sha256').update(value).digest('hex');

async function capture() {
  const snapshot = {};
  for (const route of [...ordinary, sitemap]) {
    const response = await fetch(new URL(route, origin), {
      redirect: 'manual',
      headers: {'X-Mrseo-Ci-Indexing': 'production-approval'},
      signal: AbortSignal.timeout(10000),
    });
    assert.equal(response.status, 200, route);
    const content = await response.text();
    const robots = response.headers.get('x-robots-tag') || '';
    if (route === sitemap) {
      assert.doesNotMatch(content, /-signature-preview\//i);
      snapshot[route] = digest(content);
      continue;
    }
    const head = content.match(/<head\b[^>]*>[\s\S]*?<\/head>/i)?.[0];
    assert.ok(head, 'Missing document head on ' + route);
    const index = head.match(/<meta\b[^>]*name=["']robots["'][^>]*>/gi) || [];
    assert.doesNotMatch(robots + ' ' + index.join(' '), /\b(?:noindex|nofollow|none)\b/i, route);
    assert.doesNotMatch(content, /data-signature-preview=|signature-(?:pilot|diagrams)\.css|signature-motion\.js/i, route);
    snapshot[route] = {
      robots,
      title: head.match(/<title>[^]*?<\/title>/i)?.[0],
      tags: head.match(/<(?:meta|link)\b[^>]*(?:rel=["'](?:canonical|alternate)["']|name=["'](?:description|robots)["'])[^>]*>/gi) || [],
      // The stable visible page structure is compared against the base theme.
      // Nonce values belong to the fixture runtime and vary independently.
      body: digest(content.slice(content.indexOf('</head>')).replace(/(name=["'][^"']*nonce[^"']*["']\s+value=["'])[^"']+(["'])/gi, '$1$2')),
    };
  }
  writeFileSync(process.argv[2], JSON.stringify(snapshot, null, 2));
}

capture().catch(error => { console.error(error); process.exitCode = 1; });
