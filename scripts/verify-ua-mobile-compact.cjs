/* Local preview: measure mobile before/after and verify no desktop drift.
 * Existing UA unified browser audit separately tests 42 routes at 1440/390/360.
 */
'use strict';
const fs=require('node:fs');
const path=require('node:path');
const assert=require('node:assert/strict');
const {chromium}=require('playwright');
const origin=process.env.MRSEO_TEST_ORIGIN;
assert.equal(origin,'http://127.0.0.1:8080');
const root=path.resolve(__dirname,'../wp-content/themes/mrseo-tech/inc');
const read=(name,marker)=>JSON.parse(fs.readFileSync(path.join(root,name),'utf8').split("<<<'"+marker+"'\n")[1].split('\n'+marker)[0]);
const retired=JSON.parse(fs.readFileSync(path.join(root,'ua-retired-services.json'),'utf8'));
const routes=[...new Set([...Object.keys(read('ua-semantic-map.php','MRSEO_UA_SEMANTIC_MAP')),...Object.keys(read('horoshop-premium-routes.php','MRSEO_HS_PAGES')).map(k=>'horoshop/'+k),...Object.keys(read('ua-dev-new-pages.php','MRSEO_UA_DEV_CONTENT'))])].filter(s=>!Object.hasOwn(retired,s));
assert.equal(routes.length,42);
const shotDir='shots/ua-mobile-compact';
const measure=page=>page.evaluate(()=>{
 const visible=e=>!!e.getClientRects().length&&getComputedStyle(e).visibility!=='hidden';
 const metadata=[document.title,...Array.from(document.querySelectorAll('head meta[name="description"],head meta[name="robots"],head link[rel="canonical"],head link[rel="alternate"][hreflang]')).map(e=>e.outerHTML)];
 const planet=document.querySelector('.pt-ua-home:not(.category-home) .pt-home');
 const box=e=>{const r=e.getBoundingClientRect();return [Math.round(r.width),Math.round(r.height)];};
 return {height:document.documentElement.scrollHeight,width:innerWidth,scrollWidth:document.documentElement.scrollWidth,metadata,h1:[...document.querySelectorAll('h1')].map(e=>e.textContent),links:[...document.querySelectorAll('a[href]')].map(e=>e.getAttribute('href')).sort(),answers:[...document.querySelectorAll('[data-ua-stage="problems"] :is(.ua-paired-answer,.local-ref-answer,.ads-problem-fix,.seo-problem-answer,.service-problem-answer) p')].map(e=>({text:e.textContent,visible:visible(e)})),planet:planet?box(planet):null,satellites:[...document.querySelectorAll('.pt-orbit>.pt-node')].map(e=>({href:e.getAttribute('href'),visible:visible(e)})),controls:[...document.querySelectorAll('form :is(input,textarea,select,button)')].map(e=>[e.tagName,e.getAttribute('name'),e.getAttribute('type')]),prices:[...document.querySelectorAll('.mp-rate')].map(e=>e.textContent),toggleCount:document.querySelectorAll('.ua-mobile-detail-toggle').length,asset:!!document.querySelector('link[href*="/ua-mobile-compact.css"]'),bodyText:document.body.textContent.replace(/\s+/g,' ').trim()};
});
(async()=>{
 fs.mkdirSync(shotDir,{recursive:true});
 const browser=await chromium.launch({headless:true});
 const before=await browser.newContext({viewport:{width:390,height:844},reducedMotion:'reduce'});
 const after=await browser.newContext({viewport:{width:390,height:844},reducedMotion:'reduce'});
 await before.route(/\/ua-mobile-compact\.(css|js)(\?|$)/,r=>r.fulfill({status:200,contentType:r.request().url().includes('.css')?'text/css':'application/javascript',body:''}));
 const a=await before.newPage(),b=await after.newPage();const results=[];
 try{
  for(const slug of routes){
   const item={slug,errors:[]};results.push(item);
   try{
    const url=origin+'/'+(slug?slug+'/':'');
    const load=async(page,width)=>{
     await page.setViewportSize({width,height:844});
     const resp=await page.goto(url,{waitUntil:'load',timeout:25000});
     assert.equal(resp.status(),200);
     await page.evaluate(()=>document.fonts.ready);
     return measure(page);
    };
    const old=await load(a,390),now=await load(b,390);
    item.before=old.height;item.after=now.height;item.reduction=Math.round((1-now.height/old.height)*1000)/10;item.toggles=now.toggleCount;
    assert.equal(now.asset,slug!=='seo','Missing phone stylesheet or modified approved SEO pilot');
    assert.deepEqual(now.metadata,old.metadata,'Metadata drift');
    assert.deepEqual(now.h1,old.h1,'H1 drift');
    assert.deepEqual(now.links,old.links,'Link inventory drift');
    assert.deepEqual(now.answers,old.answers,'Visible problem solutions changed');
    assert.deepEqual(now.satellites,old.satellites,'Satellite links or visibility changed');
    assert.deepEqual(now.planet,old.planet,'Protected homepage hero dimensions changed');
    assert.deepEqual(now.prices,old.prices,'Price drift');
    assert.deepEqual(now.controls,old.controls,'Form controls changed');
    assert.ok(now.scrollWidth<=now.width+3,'Mobile overflow');
    assert.ok(now.height<=old.height+40,'Mobile page grew unexpectedly');
    for(const toggle of await b.locator('.ua-mobile-detail-toggle').all()){
     const id=await toggle.getAttribute('aria-controls');const p=b.locator('#'+id);
     const full=await p.textContent();assert.ok(full.trim());assert.equal(await p.isVisible(),false);
     await toggle.click();assert.equal(await toggle.getAttribute('aria-expanded'),'true');assert.ok(await p.isVisible());
     await toggle.click();assert.equal(await p.isVisible(),false);
    }
    // Verify the single message action and its menu on narrow phones.
    for(const width of [390,360,320]){
     await b.setViewportSize({width,height:844});
     const bar=b.locator('.mrseo-mobile-contact-bar');
     const summary=bar.locator('summary');
     assert.equal(await bar.locator('.mrseo-mobile-call').isVisible(),false);
     const button=await summary.boundingBox();
     assert.ok(button&&button.x>=8&&button.x+button.width<=width-8&&button.height>=44&&button.width<=160,'Message button out of bounds');
     await summary.click();
     const panel=bar.locator('.mrseo-contact-ui-panel');
     assert.ok(await panel.isVisible(),'Contact messenger menu hidden');
     const rect=await panel.boundingBox();
     assert.ok(rect.x>=-1&&rect.x+rect.width<=width+1&&rect.y>=0&&rect.y+rect.height<=844,'Messenger menu off-screen: '+JSON.stringify(rect));
     assert.equal(await panel.locator('a:visible').count(),3);
     assert.deepEqual(await panel.locator('a span:first-child').allTextContents(),['Telegram','Viber','WhatsApp']);
     await summary.click();
     assert.equal(await panel.isVisible(),false);
    }
    await b.setViewportSize({width:390,height:844});
    const name=slug.replaceAll('/','-')||'home';
    await b.evaluate(()=>scrollTo(0,0));
    await b.screenshot({path:path.join(shotDir,name+'-390.jpg'),type:'jpeg',quality:78,animations:'disabled'});
    const desktopOld=await load(a,1440),desktopNow=await load(b,1440);
    assert.equal(desktopNow.toggleCount,0,'Disclosure leaked into desktop');
    assert.equal(desktopNow.height,desktopOld.height,'Desktop height changed');
    assert.deepEqual(desktopNow.metadata,desktopOld.metadata);
    assert.deepEqual(desktopNow.h1,desktopOld.h1);
    assert.deepEqual(desktopNow.links,desktopOld.links);
    assert.equal(desktopNow.bodyText,desktopOld.bodyText,'Desktop text changed');
   }catch(err){item.errors.push(String(err));}
   console.log(JSON.stringify(item));
  }
  await b.goto(origin+'/en/',{waitUntil:'load'});
  assert.equal(await b.locator('link[href*="ua-mobile-compact.css"]').count(),0);
  await b.setViewportSize({width:390,height:844});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'UK compact mobile contact should match UA/RU');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'UK messenger action missing');
  await b.goto(origin+'/de/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'German mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'German messenger action missing');
  await b.goto(origin+'/fr/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'French mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'French messenger action missing');
  await b.goto(origin+'/it/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Italian mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Italian messenger action missing');
  await b.goto(origin+'/es/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Spanish mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Spanish messenger action missing');
  await b.goto(origin+'/nl/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Dutch mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Dutch messenger action missing');
  await b.goto(origin+'/sv/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Swedish mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Swedish messenger action missing');
  await b.goto(origin+'/da/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Danish mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Danish messenger action missing');
  await b.goto(origin+'/fi/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Finnish mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Finnish messenger action missing');
  await b.goto(origin+'/cs/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Czech mobile contact should use the native compact bar');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Czech messenger action missing');
  await b.goto(origin+'/pt/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Portuguese compact mobile call action');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Portuguese mobile messenger action missing');
  await b.goto(origin+'/ro/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Romanian compact mobile call action');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Romanian mobile messenger action missing');
  await b.goto(origin+'/el/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Greek compact mobile call action');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Greek mobile messenger action missing');
  await b.goto(origin+'/hu/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Hungarian compact mobile call action');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Hungarian mobile messenger action missing');
  await b.goto(origin+'/sk/',{waitUntil:'load'});
  assert.equal(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-call').isVisible(),false,'Slovak compact mobile call action');
  assert.ok(await b.locator('.mrseo-mobile-contact-bar .mrseo-mobile-write').isVisible(),'Slovak mobile messenger action missing');
  // Croatia uses the native compact contact UI.
  for(const width of [390,360,320]){
   await b.setViewportSize({width,height:844});
   const response=await b.goto(origin+'/hr/',{waitUntil:'load'});
   assert.equal(response.status(),200);
   assert.equal(await b.locator('html').getAttribute('lang'),'hr-HR');
   const bar=b.locator('.mrseo-mobile-contact-bar');
   assert.equal(await bar.locator('.mrseo-mobile-call').isVisible(),false,'Croatian compact mobile call action');
   const write=bar.locator('.mrseo-mobile-write');
   assert.ok(await write.isVisible(),'Croatian mobile messenger action missing');
   const button=await write.boundingBox();
   assert.ok(button&&button.x>=8&&button.x+button.width<=width-8&&button.height>=44&&button.width<=160,'Croatian message button out of bounds');
   await write.click();
   const panel=bar.locator('.mrseo-contact-ui-panel');
   assert.ok(await panel.isVisible(),'Croatian messenger menu hidden');
   const rect=await panel.boundingBox();
   assert.ok(rect&&rect.x>=-1&&rect.x+rect.width<=width+1&&rect.y>=0&&rect.y+rect.height<=844,'Croatian messenger menu off-screen');
   assert.equal(await panel.locator('a:visible').count(),3);
   // International locales intentionally prioritize WhatsApp; UA/RU prioritize Telegram.
   assert.deepEqual(await panel.locator('a span:first-child').allTextContents(),['WhatsApp','Telegram','Viber']);
   await write.click();
   assert.equal(await panel.isVisible(),false);
   assert.ok(await b.locator('footer a[href^="tel:"]:visible').count()>0,'Croatian footer phone action missing');
  }
  await b.setViewportSize({width:1440,height:844});
  assert.ok(await b.locator('.mrseo-header-phone').isVisible(),'Croatian desktop phone action missing');
  await b.setViewportSize({width:390,height:844});
  const contactResponse=await b.goto(origin+'/hr/contact/',{waitUntil:'load'});
  assert.equal(contactResponse.status(),200);
  assert.ok(await b.locator('main a[href^="tel:"]:visible, .contact-layout a[href^="tel:"]:visible').count()>0,'Croatian contact page phone action missing');
  // Bulgaria is the final native compact contact UI locale.
  for(const width of [390,360,320]){
   await b.setViewportSize({width,height:844});
   const response=await b.goto(origin+'/bg/',{waitUntil:'load'});
   assert.equal(response.status(),200);
   assert.equal(await b.locator('html').getAttribute('lang'),'bg-BG');
   const bar=b.locator('.mrseo-mobile-contact-bar');
   assert.equal(await bar.locator('.mrseo-mobile-call').isVisible(),false,'Bulgarian compact mobile call action');
   const write=bar.locator('.mrseo-mobile-write');
   assert.ok(await write.isVisible(),'Bulgarian mobile messenger action missing');
   const button=await write.boundingBox();
   assert.ok(button&&button.x>=8&&button.x+button.width<=width-8&&button.height>=44&&button.width<=160,'Bulgarian message button out of bounds');
   await write.click();
   const panel=bar.locator('.mrseo-contact-ui-panel');
   assert.ok(await panel.isVisible(),'Bulgarian messenger menu hidden');
   const rect=await panel.boundingBox();
   assert.ok(rect&&rect.x>=-1&&rect.x+rect.width<=width+1&&rect.y>=0&&rect.y+rect.height<=844,'Bulgarian messenger menu off-screen');
   assert.equal(await panel.locator('a:visible').count(),3);
   // International locales intentionally prioritize WhatsApp; UA/RU prioritize Telegram.
   assert.deepEqual(await panel.locator('a span:first-child').allTextContents(),['WhatsApp','Telegram','Viber']);
   await write.click();
   assert.equal(await panel.isVisible(),false);
   assert.ok(await b.locator('footer a[href^="tel:"]:visible').count()>0,'Bulgarian footer phone action missing');
  }
  await b.setViewportSize({width:1440,height:844});
  assert.ok(await b.locator('.mrseo-header-phone').isVisible(),'Bulgarian desktop phone action missing');
  await b.setViewportSize({width:390,height:844});
  const bgContactResponse=await b.goto(origin+'/bg/contact/',{waitUntil:'load'});
  assert.equal(bgContactResponse.status(),200);
  assert.ok(await b.locator('main a[href^="tel:"]:visible, .contact-layout a[href^="tel:"]:visible').count()>0,'Bulgarian contact page phone action missing');

  for (const [market, language] of [['md', 'ro-MD'], ['md-ru', 'ru-MD']]) {
   for (const width of [320, 360, 390]) {
    await b.setViewportSize({width,height:844});
    const page = await b.goto(origin+'/'+market+'/contact/', {waitUntil:'load'});
    assert.equal(page.status(), 200, market);
    assert.equal(await b.locator('html').getAttribute('lang'), language);
    const bar = b.locator('.mrseo-mobile-contact-bar');
    assert.equal(await bar.locator('.mrseo-mobile-call').isVisible(), false, market);
    const write = bar.locator('.mrseo-mobile-write > summary');
    const button = await write.boundingBox();
    assert.ok(button && button.x>=8 && button.x+button.width<=width-8 && button.height>=44 && button.width<=160, market+' contact button');
    await write.press('Enter');
    const panel = bar.locator('.mrseo-contact-ui-panel');
    const rect = await panel.boundingBox();
    assert.ok(rect && rect.x>=-1 && rect.x+rect.width<=width+1 && rect.y>=0 && rect.y+rect.height<=844, market+' messenger panel');
    assert.equal(await panel.locator('a:visible').count(),3);
    assert.deepEqual(await panel.locator('a span:first-child').allTextContents(),['WhatsApp','Telegram','Viber']);
    await write.press('Enter');
    assert.equal(await panel.isVisible(),false);
    assert.ok(await b.locator('main a[href^="tel:"]:visible').count()>0,market+' contact phone');
    assert.ok(await b.locator('footer a[href^="tel:"]:visible').count()>0,market+' footer phone');
    assert.equal(await b.locator('main input[name="mrseo_lang"]').getAttribute('value'),market);
   }
   await b.setViewportSize({width:1440,height:844});
   assert.ok(await b.locator('.mrseo-header-phone').isVisible(),market+' desktop phone');
  }

 }finally{await browser.close();}
 const failed=results.filter(r=>r.errors.length);
 fs.writeFileSync(path.join(shotDir,'report.json'),JSON.stringify({routes:results.length,failed:failed.length,results},null,2));
 console.log('UA mobile comparison: '+results.length+' pages; '+failed.length+' failed; '+results.filter(r=>r.reduction>0).length+' shorter pages.');
 if(failed.length)process.exitCode=1;
})().catch(e=>{console.error(e);process.exitCode=1;});
