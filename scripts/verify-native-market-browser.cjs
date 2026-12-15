'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { chromium } = require('playwright');

const market = process.env.MRSEO_NATIVE_MARKET;
assert(['de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'].includes(market));
const moldova = ['md', 'md-ru'].includes(market);
const prefix = '/'+market+'/';
const href = (slug) => prefix+(slug ? slug+'/' : '');
const shotPrefix = market+'-';
const language = ({ sv: 'sv-SE', da: 'da-DK', cs: 'cs-CZ', el: 'el-GR', md: 'ro-MD', 'md-ru': 'ru-MD' })[market] ?? market+'-'+market.toUpperCase();

const origin = (process.env.MRSEO_TEST_ORIGIN || 'http://127.0.0.1:8080').replace(/\/$/, '');
const shard = Number(process.env.MRSEO_LOCALE_SHARD ?? 0);
const shots = path.resolve(process.env.MRSEO_NATIVE_SHOT_DIR || process.env.MRSEO_DE_SHOT_DIR || 'shots');
const referenceMap = fs.readFileSync(path.join(__dirname, '../docs/market-design', (moldova?'md':market)+'.md'), 'utf8');
const routes = [...referenceMap.matchAll(new RegExp('^\\| ('+prefix+'[^ ]*) \\| (/[^ ]*) \\|','gm'))].map((row) => row.slice(1));
const commercial = routes.slice(0, -5).map(([route]) => route);
const menuExample = moldova ? 'website-design' : ['sk','hr','bg'].includes(market) ? 'custom-software' : 'client-portals';
const hubs = new Set(['seo','google-ads','website-design','online-shop-development','web-development'].map(href));
const widths = [360, 390, 1440];
assert.equal(routes.length, {de:53,fr:54,it:56,es:59,nl:55,sv:49,da:50,fi:50,cs:50,pt:50,ro:50,el:50,hu:50,sk:37,hr:35,bg:36,md:9,'md-ru':8}[market]);
assert.equal(new Set(routes.map(([route]) => route)).size, routes.length);
assert.equal(commercial.length, routes.length-5);
assert([0,1,2,3].includes(shard));

async function capture(page, route, name) {
  const response = await page.goto(origin + route, { waitUntil: 'domcontentloaded' });
  assert.equal(response?.status(), 200, route);
  assert.equal(page.url(), origin + route, 'Unexpected redirect for ' + route);
  await page.evaluate(() => document.fonts.ready);
  const report = await page.evaluate(() => {
    const main = document.querySelector('main');
    const selectors = '.pt-ua-home, .pti-page, .about-page, .mx-experience, .mrseo-privacy-page, .contact-guide, .contact-brief';
    const links = (selector) => [...document.querySelectorAll(selector)].map(a => a.pathname);
    const values = [...main.querySelectorAll('svg text,[aria-label],[alt],[data-detail],[data-puc-caption]')].flatMap(el =>
      [el.matches('text') ? el.textContent : '', ...['aria-label','alt','data-detail','data-puc-caption'].map(k => el.getAttribute(k) || '')]);
    const localizedText = main.innerText + ' ' + values.join(' ');
    const foreignText = document.documentElement.lang==='bg-BG'
      ? localizedText.match(/[іїєґІЇЄҐыэёЫЭЁ]/gu)
      : document.documentElement.lang==='ru-MD'
        ? localizedText.match(/\p{L}*[іїєґІЇЄҐ]\p{L}*/gu)
        : localizedText.match(/\p{Script=Cyrillic}+/gu);
    const untranslatedNativeText = ['hu-HU','sk-SK','hr-HR','bg-BG','ro-MD','ru-MD'].includes(document.documentElement.lang)
      && localizedText.match(/Planen Sie einen Onlineshop|Beschreiben Sie Ihr Sortiment|Kundenportal mit Dokumenten|Unser Ansatz|Beschreiben Sie kurz|Ein anderes Anliegen|Projekt besprechen|Onlineshop besprechen/);
    const heading = main.querySelector('h1');
    const splitHeadingWords = [];
    if (['hu-HU','sk-SK','hr-HR','bg-BG','ro-MD','ru-MD'].includes(document.documentElement.lang) && heading) {
      const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
      const range = document.createRange();
      for (let node = walker.nextNode(); node; node = walker.nextNode()) {
        for (const word of node.data.matchAll(/\p{L}{4,}/gu)) {
          range.setStart(node, word.index);
          range.setEnd(node, word.index + word[0].length);
          const lines = new Set(Array.from(range.getClientRects(), rect => rect.top));
          if (lines.size > 1) splitHeadingWords.push(word[0]);
        }
      }
    }
    return {
      lang: document.documentElement.lang, h1: document.querySelectorAll('h1').length,
      title: document.title, heading: heading?.innerText, splitHeadingWords,
      descriptions: [...document.querySelectorAll('meta[name="description"]')].map(el => el.content),
      canonical: [...document.querySelectorAll('link[rel=canonical]')].map(el => el.href),
      robots: document.querySelector('meta[name=robots]')?.content,
      alternates: [...document.querySelectorAll('link[rel=alternate][hreflang]')].map(el => [el.hreflang, el.href]),
      overflow: Math.max(document.body.scrollWidth, document.documentElement.scrollWidth) - innerWidth,
      native: !!main.querySelector(selectors) || !!main.querySelector('form'),
      foreignText: foreignText ?? (untranslatedNativeText || null),
      satellites: links('.pt-node[href]'), catalog: links('.category-tile a[href]'),
      menu: links('[data-ua-mega] .mrseo-catalog-parent,[data-ua-mega] .mrseo-catalog-link'),
      texture: main.querySelector('.pt-globe')?.dataset.earthSrc,
      mainArt: main.querySelectorAll('.psc-hero-stage svg, .udv-premium-hero-image, .pt-globe canvas').length,
      emptyTiles: [...main.querySelectorAll('.category-tile-art')].filter(el => !el.querySelector('svg,img')).length,
      cta: main.querySelector('[data-ua-stage="cta"] a[href$="/contact/"]')?.pathname,
      stages: [...main.querySelectorAll('[data-ua-stage]')].map(e => e.dataset.uaStage),
    };
  });
  await page.screenshot({path:path.join(shots,name+'.jpg'),fullPage:true,type:'jpeg',quality:70,animations:'disabled',timeout:45000});
  return {...report, robotsHeader:response.headers()['x-robots-tag']};
}

async function checkContrast(page) {
  const actions = page.locator('main :is(.pti-actions,.pt-home-actions) a:visible, main [data-ua-stage="cta"] a[href$="'+href('contact')+'"]:visible');
  const states = [];
  for (const action of await actions.all()) {
    await action.scrollIntoViewIfNeeded();
    const sample = () => action.evaluate(el => {
      const rgb = input => (input.match(/[0-9.]+/g) || []).map(Number);
      const blend = (fg,bg) => fg.slice(0,3).map((value,i) => value * (fg[3] ?? 1) + bg[i] * (1-(fg[3] ?? 1)));
      const level = ([r,g,b]) => [r,g,b].map(x=>x/255).map(x=>x<=.04045?x/12.92:((x+.055)/1.055)**2.4)
        .reduce((sum,x,i)=>sum+x*[.2126,.7152,.0722][i],0);
      const tree = [];
      for (let n=el;n;n=n.parentElement) tree.push(rgb(getComputedStyle(n).backgroundColor));
      const bg = tree.reverse().reduce((bottom,layer)=>blend(layer,bottom),[255,255,255]);
      const fg = blend(rgb(getComputedStyle(el).color),bg);
      const a=level(fg), b=level(bg);
      return {label:el.innerText.trim(),ratio:(Math.max(a,b)+.05)/(Math.min(a,b)+.05)};
    });
    await page.mouse.move(0,0);
    const normal=await sample();
    await action.hover();
    await page.waitForTimeout(300);
    const hover=await sample();
    for(const state of [normal,hover]) assert(state.label&&state.ratio>=4.5, 'CTA contrast '+JSON.stringify(state));
    states.push({label:normal.label,normal:normal.ratio,hover:hover.ratio});
  }
  return states;
}

async function testControls(page, route, width) {
  if(hubs.has(route)){
    await page.waitForFunction(() => document.querySelector('.category-home .pt-orbit')?.dataset.orbitMotion==='reduced',null,{timeout:7000});
  }
  const toggle = page.locator('.pt-rotate, .psc-hero-scene .psc-pause, .pue-pause, .udv-motion-toggle').first();
  if(await toggle.count()){
    await page.waitForFunction(() => document.querySelector('.pt-rotate, .psc-hero-scene .psc-pause, .pue-pause, .udv-motion-toggle')?.disabled, null,{timeout:7000});
    if(width===390){
      await page.emulateMedia({reducedMotion:'no-preference'});
      await page.waitForFunction(() => document.querySelector('.pt-rotate, .psc-hero-scene .psc-pause, .pue-pause, .udv-motion-toggle')?.disabled===false, null,{timeout:7000});
      await page.keyboard.press('Tab');
      await toggle.focus();
      const motion = page.locator('.psc-hero-stage svg.puc-motion, .psc-hero-stage svg.psc-motion').first();
      if(await motion.count()){
        await motion.evaluate(el => el.scrollIntoView({block:'center',behavior:'instant'}));
        const time=await motion.evaluate(el=>el.getCurrentTime());
        await page.waitForFunction(start => {
          const svg=document.querySelector('.psc-hero-stage svg.puc-motion, .psc-hero-stage svg.psc-motion');
          return !svg.animationsPaused()&&svg.getCurrentTime()>start+.04;
        },time,{timeout:7000});
      }
      const initial=await toggle.getAttribute('aria-pressed');
      await toggle.press('Space');
      assert.notEqual(await toggle.getAttribute('aria-pressed'),initial,'Animation toggle did not change state');
      if(await motion.count())assert(await motion.evaluate(el=>el.animationsPaused()));
      await toggle.press('Space');
      assert.equal(await toggle.getAttribute('aria-pressed'),initial,'Animation toggle did not restore state');
    }
  }
  const tabs=page.locator('main :is([data-puc-tab],[data-psc-tab],[data-udv-stage])');
  if(await tabs.count()){
    await tabs.nth(2).press('Enter');
    assert.equal(await tabs.nth(2).getAttribute('aria-pressed'),'true');
  }
  if(moldova && route===href('contact') && width===390){
    const form=page.locator('main form#contact-form');
    assert.equal(await form.locator('input[name="mrseo_lang"]').getAttribute('value'),market);
    assert.ok(await form.locator('input[name="mrseo_nonce"]').getAttribute('value'));
    const messages=[];
    for(const state of ['received','invalid','error']){
      await page.goto(origin+'/wp-admin/admin-post.php?action=mrseo_ci_receipt&locale='+market+'&state='+state,{waitUntil:'domcontentloaded'});
      const receipt=page.locator('main .contact-status-'+state);
      assert.equal(await receipt.getAttribute('role'),state==='received'?'status':'alert');
      const text=(await receipt.innerText()).trim();
      assert.ok(text,market+' '+state+' receipt text');
      if(market==='md') assert.doesNotMatch(text,/\p{Script=Cyrillic}/u);
      else assert.match(text,/[а-яА-ЯёЁ]/);
      messages.push(text);
    }
    assert.equal(new Set(messages).size,3);
  }
  if(market==='md' && route===prefix && width===360){
    await page.locator('header .menu-toggle').click();
    await page.locator('header .services-menu-toggle').click();
    for(const service of ['seo','google-ads','website-design','online-shop-development']){
      assert.ok(await page.locator('[data-ua-mega] a[href$="'+href(service)+'"]').isVisible(), 'Missing visible Moldova service '+service);
    }
    await page.locator('[data-ua-mega] a[href$="'+href(menuExample)+'"]').click();
    await page.waitForURL(origin+href(menuExample));
  }
  if(route===prefix&&width!==360){
    if(width===390)await page.locator('header .menu-toggle').click();
    await page.locator('header .services-menu-toggle').click();
    await page.locator('[data-ua-mega] a[href$="'+href(menuExample)+'"]').click();
    await page.waitForURL(origin+href(menuExample));
  }
}

async function run() {
  fs.mkdirSync(shots,{recursive:true});
  const browser=await chromium.launch({headless:true,args:['--no-sandbox'],
    ...(process.env.MRSEO_CHROMIUM?{executablePath:process.env.MRSEO_CHROMIUM}:{})});
  const results=[], errors=[];
  try {
    for(const [route,reference] of routes.filter((_,i)=>i%4===shard)){
      const name=route.slice(prefix.length,-1)||'home';
      for(const width of widths){
        const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce'});
        const runtime=[];
        page.on('pageerror',e=>runtime.push(e.message));
        try {
          const ours=await capture(page,route,shotPrefix+name+'-'+width);
          const ua=await capture(page,reference,shotPrefix+'ua-'+name+'-'+width);
          if(moldova) assert.equal(ours.lang,language);
          else assert.match(ours.lang,new RegExp('^'+market+'(?:-|$)','i'));
          assert(ours.title&&ours.heading&&ours.h1===1&&ours.descriptions.length===1&&ours.descriptions[0]);
          assert.deepEqual(ours.canonical,[origin+route]);
          assert.deepEqual(ours.alternates.filter(([lang])=>lang===language),[[language,origin+route]]);
          for(const text of [ours.robots,ours.robotsHeader]) assert(/noindex/i.test(text)&&/nofollow/i.test(text));
          assert(ours.native&&ours.overflow<=3,'Native page geometry');
          assert.equal(ours.foreignText,null,'Untranslated content: '+ours.foreignText?.join(' '));
          if (moldova || ['hu','sk','hr','bg'].includes(market)) assert.deepEqual(ours.splitHeadingWords,[],language+' heading breaks inside a word');
          assert.deepEqual([...new Set(ours.menu)].sort(),[...commercial].sort(),'Native localized catalogue');
          assert.equal(ours.menu.length,commercial.length);
          if(commercial.includes(route)){
            assert(ours.cta===href('contact')&&ours.mainArt>0,'Contact link or Ukrainian hero art missing');
            assert.equal(ours.emptyTiles,0);
          }
          if(hubs.has(route)) {
            assert(ours.catalog.length>=(moldova ? commercial.length-1 : 4)&&ours.texture===ua.texture);
            assert.deepEqual(ours.satellites,ours.catalog);
          }
          if(moldova)assert(ours.alternates.some(([lang])=>lang==='ro-RO'));
          if(route===prefix)assert(ours.satellites.length===5&&ours.texture===ua.texture);
          await page.goto(origin+route,{waitUntil:'domcontentloaded'});
          const contrast=await checkContrast(page);
          if(commercial.includes(route)) assert(contrast.length>0);
          await testControls(page,route,width);
          assert.deepEqual(runtime,[]);
          results.push({route,reference,width,ours,ua,contrast});
        } catch(error) {
          const message=route+' '+width+'px '+error.message;
          console.error(message);
          errors.push(message);
        } finally { await page.close(); }
      }
    }
  } finally { await browser.close(); }
  fs.writeFileSync(path.join(shots,shotPrefix+'diagnostics-'+shard+'.json'),JSON.stringify({results,errors},null,2));
  assert.deepEqual(errors,[]);
  console.log(market.toUpperCase()+' native preview PASS: '+results.length+' pairs, shard '+shard);
}
run().catch(error=>{console.error(error);process.exitCode=1;});
