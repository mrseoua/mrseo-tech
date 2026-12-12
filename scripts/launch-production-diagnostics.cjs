'use strict';

const { chromium, devices } = require('playwright');
const dns = require('node:dns').promises;
const assert = require('node:assert/strict');
const host = 'mrseo.tech';
const origin = 'https://' + host;
const wait = ms => new Promise(resolve => setTimeout(resolve, ms));
const safeName = name => /^[a-zA-Z0-9_.-]{1,36}$/.test(name) && !/[a-f0-9]{12,}/i.test(name) ? name : '[redacted]';
const domain = value => /^[a-z0-9.-]+$/i.test(value) ? value : '[redacted]';
const tech = name => /(?:googletagmanager\.com|google-analytics\.com|googleadservices\.com|doubleclick\.net|analytics\.google\.com|connect\.facebook\.net|clarity\.ms|plausible\.io|matomo|cookiebot|onetrust|consentmanager|didomi|complianz|cloudflare\.com)/i.test(name);
const print = (name, contents) => console.log(name, JSON.stringify(contents));

function retryDelay(header) {
  if (!header) return 6000;
  const value = /^\d+$/.test(header) ? Number(header) * 1000 : Date.parse(header) - Date.now();
  return Number.isNaN(value) ? 6000 : Math.max(1500, value);
}

async function request(url, init, run = fetch) {
  for (let attempt = 0; attempt < 2; attempt++) {
    const response = await run(url, init);
    const status = typeof response.status === 'function' ? response.status() : response.status;
    if (status !== 429) return response;
    const header = typeof response.headers === 'function' ? response.headers()['retry-after'] : response.headers.get('retry-after');
    const delay = retryDelay(header);
    print('THROTTLE', { path: new URL(url).pathname, delay, attempt });
    if (attempt || delay > 45000) break;
    await wait(delay);
  }
  throw Error('HTTP 429 continued or retry budget exceeded');
}

function boundaryHeaders(h) {
  const keys = ['strict-transport-security', 'content-security-policy', 'content-security-policy-report-only',
    'x-frame-options', 'x-content-type-options', 'referrer-policy', 'permissions-policy',
    'cross-origin-opener-policy', 'cross-origin-resource-policy'];
  const status = Object.fromEntries(keys.map(key => [key, !!h[key]]));
  status.frameAncestors = /(?:^|;)\s*frame-ancestors\b/i.test(h['content-security-policy'] || '');
  status.hstsMaxAge = Number(h['strict-transport-security']?.match(/max-age=(\d+)/i)?.[1]) || 0;
  return status;
}

async function mailDns() {
  const lookups = [
    ['SPF', dns.resolveTxt(host), records => records.map(parts => parts.join('')).filter(x => /^v=spf1\b/i.test(x)).map(x => ({
      redirect: x.match(/\bredirect=([a-z0-9.-]+)/i)?.[1] || null,
      include: [...x.matchAll(/\binclude:([a-z0-9.-]+)/gi)].map(m => m[1]),
      ip4: (x.match(/\bip4:/gi) || []).length, ip6: (x.match(/\bip6:/gi) || []).length,
      all: x.match(/(?:^|\s)([~?+-]?all)(?:\s|$)/i)?.[1] || null,
    }))],
    ['DMARC', dns.resolveTxt('_dmarc.'+host), records => records.map(parts => parts.join('')).filter(x => /^v=DMARC1\b/i.test(x)).map(x => ({
      policy: x.match(/(?:^|;)\s*p=(none|quarantine|reject)/i)?.[1] || null,
      subdomains: x.match(/(?:^|;)\s*sp=(none|quarantine|reject)/i)?.[1] || null,
      pct: Number(x.match(/(?:^|;)\s*pct=(\d+)/i)?.[1] ?? 100),
    }))],
    ['MX', dns.resolveMx(host), records => records.map(x => [x.priority, domain(x.exchange)])],
  ];
  await Promise.all(lookups.map(async ([type, pending, render]) => {
    try { print('DNS', {type, records: render(await pending)}); }
    catch (error) { print('DNS', {type, error: error.code || 'lookup_failed'}); }
  }));
}

async function main() {
  await mailDns();
  const unsecured = await request('http://' + host + '/', {method:'HEAD', redirect:'manual', signal:AbortSignal.timeout(15000)});
  const target = new URL(unsecured.headers.get('location') || '/', 'http://' + host);
  print('REDIRECT', {status: unsecured.status, scheme: target.protocol, hostname: domain(target.hostname)});
  await wait(1500);
  const robots = await request(origin + '/robots.txt', { signal:AbortSignal.timeout(15000) });
  const robotsBody = await robots.text();
  print('ROBOTS', {status:robots.status, disallowAll:/^disallow:\s*\/\s*$/im.test(robotsBody), sitemap:/^sitemap:/im.test(robotsBody)});
  const browser = await chromium.launch({headless: true, args:['--enable-webgl', '--use-gl=angle', '--use-angle=swiftshader', '--enable-unsafe-swiftshader']});
  async function sample(path, motion, sampleNumber, repeat) {
    const ctx = await browser.newContext({...devices['Pixel 5'],viewport:{width:390,height:844},reducedMotion:motion,serviceWorkers:'block'});
    const external = new Set(), potentialTags = new Set(), mixed = new Set(), protocols = new Set();
    let blockedNonRead = 0;
    try {
      const page = await ctx.newPage();
      await ctx.route('**/*', async route => {
        const req = route.request();
        const url = new URL(req.url());
        if (url.protocol === 'http:') mixed.add(domain(url.hostname));
        if (/^https?:$/.test(url.protocol) && url.hostname !== host) external.add(domain(url.hostname));
        if (tech(url.hostname)) potentialTags.add(domain(url.hostname));
        if (!['GET','HEAD'].includes(req.method())) {
          blockedNonRead++;
          return route.abort();
        }
        if (tech(url.hostname) && /\/(?:collect|pagead|pixel|tr|conversion)(?:[/.]|$)/i.test(url.pathname)) return route.abort();
        return route.continue();
      });
      // Routing disables HTTP cache. Disable interception only for a same-origin,
      // read-only cache-revalidation comparison configured via CDP below.
      // Keep interception for every live navigation, so warm here means a
      // repeat against the public edge, not a browser disk-cache measurement.
      page.on('console', message => {
        if (message.text().startsWith('Mixed Content:')) protocols.add('mixed-content-warning');
      });
      const cdp = await ctx.newCDPSession(page);
      await cdp.send('Emulation.setCPUThrottlingRate', {rate:4});
      await cdp.send('Network.enable');
      cdp.on('Network.responseReceived', event => {
        if (event.type === 'Document') protocols.add(event.response.protocol);
      });
      await page.addInitScript(() => {
        const m = window.auditMetrics = {lcp:null, cls:0, tbt:0, longFrames:[], lcpElement:null};
        function observe(type, pass) {
          if (!PerformanceObserver.supportedEntryTypes.includes(type)) return;
          new PerformanceObserver(list => list.getEntries().forEach(pass)).observe({type,buffered:true});
        }
        observe('largest-contentful-paint', e => {m.lcp = e.startTime; m.lcpElement=e.element?.tagName || null;});
        let start = 0, last = 0, score = 0;
        observe('layout-shift', e => {
          if (e.hadRecentInput) return;
          if (e.startTime - last > 1000 || e.startTime - start > 5000) {start = e.startTime; score = 0;}
          last = e.startTime;
          score += e.value;
          m.cls = Math.max(m.cls, score);
        });
        observe('longtask', e => {m.tbt += Math.max(0,e.duration - 50);});
        observe('long-animation-frame', e => {
          if (m.longFrames.length >= 100) return;
          m.longFrames.push({ms:e.duration, blocked:e.blockingDuration,
            scripts:e.scripts.map(s=>({ms:s.duration,src:s.sourceURL,caller:s.invokerType}))});
        });
      });
      for (const cache of repeat ? ['cold', 'repeat'] : ['cold']) {
        const response = await request(origin + path, undefined, url => page.goto(url, {waitUntil:'load',timeout:30000}));
        const status = response.status(), headers = await response.allHeaders();
        const cookieNames = (await ctx.cookies()).map(c => safeName(c.name)).sort();
        await page.waitForTimeout(1800);
        const m = await page.evaluate(() => {
          const nav = performance.getEntriesByType('navigation')[0];
          const data = window.auditMetrics;
          const scripts = Array.from(document.scripts).filter(s => s.src).map(s => new URL(s.src).hostname);
          const images = performance.getEntriesByType('resource').filter(r=>r.initiatorType==='img'||r.initiatorType==='css').map(r=>new URL(r.name).protocol);
          const cmp = ['__tcfapi','__gpp','Cookiebot','OneTrust','CookieConsent','Didomi','Complianz'].filter(key=>typeof window[key]!=='undefined');
          const matches = Array.from(document.querySelectorAll('button,[role="button"]')).filter(e=>e.getClientRects().length &&
            /(?:accept all cookies|reject all|cookie settings|alle cookies|tout accepter|cookies consent|відхилити cookies|принять все cookie)/i.test(e.textContent));
          const webgl = Array.from(document.querySelectorAll('canvas')).some(canvas=>canvas.width>0&&canvas.height>0);
          const robots = Array.from(document.querySelectorAll('meta[name="robots"]')).map(e=>e.content);
          return {...data,ttfb:nav.responseStart,protocol:nav.nextHopProtocol,scripts,images,cmp,
            consentButtons:matches.length,dataLayer:Array.isArray(window.dataLayer),
            gtag:typeof window.gtag==='function',webgl,robots};
        });
        const contributors = {};
        for (const frame of m.longFrames) {
          for (const script of frame.scripts) {
            let key = 'inline/other';
            if (script.src) {
              try {
                const u = new URL(script.src);
                key = u.hostname === host && u.pathname.includes('/wp-content/themes/mrseo-tech/')
                  ? safeName(u.pathname.split('/').at(-1)) : domain(u.hostname);
              } catch {}
            }
            contributors[key] = Math.round((contributors[key] || 0) + script.ms);
          }
        }
        const robotsMeta = m.robots.join(' '), robotsHeader = headers['x-robots-tag'] || '';
        const closed = [robotsMeta,robotsHeader].every(x=>/\bnoindex\b/i.test(x)&&/\bnofollow\b/i.test(x));
        print('PAGE',{path,motion,sample:sampleNumber,cache,status,closed,lcp:Math.round(m.lcp || 0),cls:m.cls,
          ttfb:Math.round(m.ttfb),tbt:Math.round(m.tbt),lcpElement:m.lcpElement,
          longFrames:m.longFrames.length,contributors,canvas:m.webgl,security:boundaryHeaders(headers),
          cacheControl:headers['cache-control']?.replace(/[^a-zA-Z0-9\s=,_-]/g,'') || null,
          age:Number(headers.age || 0),cacheStatus:[headers['cf-cache-status'],headers['x-cache'],headers['x-litespeed-cache']]
            .map(x=>x?.match(/\b(hit|miss|bypass|dynamic|expired|revalidated|stale|uncacheable)\b/i)?.[1] || null),
          encoding:headers['content-encoding']||null, varyEncoding:/accept-encoding/i.test(headers.vary || ''),
          protocols:[...protocols],external:[...external],tags:[...potentialTags],cmp:m.cmp,
          possibleConsentButtons:m.consentButtons,dataLayer:m.dataLayer,gtag:m.gtag,cookies:cookieNames,
          setCookie:await response.headerValue('set-cookie') !== null,
          mixed:[...mixed],insecureImageOrCSS:m.images.includes('http:'),blockedNonRead});
        assert.equal(status,200);
        assert.equal(closed,true,'Public URL must remain noindex/nofollow');
        await wait(2500);
      }
    } finally { await ctx.close(); }
  }

  try {
    for (const [i, path] of ['/','/seo/','/google-ads/','/web-development/','/fr/seo/','/md/seo/','/contact/','/pl/contact/','/md-ru/contact/'].entries()) {
      await sample(path,'no-preference',i+1,i<4);
    }
    for (let run = 2; run <= 3; run++) {
      for (const motion of run % 2 ? ['no-preference','reduce'] : ['reduce','no-preference']) await sample('/',motion,run,true);
    }
    const encoding = [];
    for (const accept of ['br','gzip','identity']) {
      const result = await request(origin + '/', {redirect:'error', headers:{'accept-encoding':accept},signal:AbortSignal.timeout(15000)});
      encoding.push([accept,result.status,result.headers.get('content-encoding')||null,Number(result.headers.get('content-length')||0)]);
      await result.arrayBuffer();
      await wait(1500);
    }
    print('ENCODING',encoding);
  } finally { await browser.close(); }
}
main().catch(error => {
  console.error('Public probe stopped:', error.message.split('\n')[0].replace(/https?:\/\/[^\s)]+/g, '[URL]'));
  process.exitCode=1;
});
