'use strict';
const assert=require('node:assert/strict'),fs=require('node:fs/promises'),path=require('node:path');
const {chromium}=require('playwright');
const origin=process.env.MRSEO_TEST_ORIGIN;
assert.equal(origin,'http://127.0.0.1:8080');
const out='shots/en-gb-premium';
const theme=path.resolve(__dirname,'../wp-content/themes/mrseo-tech');
const parents=["seo","google-ads","online-shop-development","website-design","web-development"],sub=["local-seo","ecommerce-seo","service-business-seo","international-seo","seo-audit","google-ads-audit","performance-max","google-shopping","local-google-ads","ga4-conversions","analytics","woocommerce-shopify-stores","store-conversion","store-migration","catalog-automation","merchant-center-help","local-business-websites","service-websites","landing-pages","corporate-websites","website-redesign","wordpress-care","web-applications","api-integrations","website-speed-security","wordpress-development","business-automation","crm-development","business-dashboards","client-portals","mobile-app-development","technical-seo","shopify-seo","ai-search-optimization","white-label-seo","google-search-ads","ai-agents","chatbot-development","payment-integration"];
(async()=>{
 await fs.mkdir(out,{recursive:true});
 const uaJs=await fs.readFile(path.join(theme,'assets/home-uk-premium.js'),'utf8');
 const enJs=await fs.readFile(path.join(theme,'assets/home-en-gb-premium.js'),'utf8');
 assert.equal(enJs.replaceAll('Resume motion','Увімкнути рух').replaceAll('Pause motion','Призупинити рух'),uaJs);
 const browser=await chromium.launch({headless:true});
 try{
 for(const width of [1440,1920,390,360]){
  const results={};
  for(const lang of ['uk','en']){
   const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce'});
   const errors=[];page.on('pageerror',e=>errors.push(e.message));
   const res=await page.goto(origin+(lang==='uk'?'/':'/en/'),{waitUntil:'load',timeout:30000});
   assert.equal(res.status(),200);
   await page.evaluate(()=>document.fonts.ready);
   await page.waitForFunction(()=>document.querySelectorAll('.pt-orbit-lines path').length===5);
   const m=await page.evaluate(()=>{
    const root=document.querySelector('.pt-ua-home:not(.category-home)'),globe=root.querySelector('.pt-globe'),image=globe.querySelector('img');
    const nodes=[...root.querySelectorAll('.pt-node')],url=a=>new URL(a.href).pathname;
    return {lang:document.documentElement.lang,text:root.innerText,texture:globe.dataset.map,source:globe.dataset.earthSrc,fallback:image.getAttribute('src'),loaded:image.naturalWidth>0,canvas:!!globe.querySelector('canvas'),diameter:globe.getBoundingClientRect().width,icons:nodes.map(n=>n.querySelector('.pt-node-icon').innerHTML),urls:nodes.map(url),sub:[...root.querySelectorAll('.hsix-subgroup a[href]')].map(url),header:[...document.querySelectorAll('.mrseo-catalog-link[href]')].map(url),cards:root.querySelectorAll('.hsix-card').length,visualOrder:[...root.querySelectorAll('.hsix-card,.hsix-cta')].sort((a,b)=>Number(getComputedStyle(a).order)-Number(getComputedStyle(b).order)).map(el=>el.matches('.hsix-cta')?'cta':[...el.classList].find(c=>c.startsWith('hsix-card--')).replace('hsix-card--','').replace('horoshop','commerce')),headlineHeight:root.querySelector('h1').getBoundingClientRect().height,headlineLine:parseFloat(getComputedStyle(root.querySelector('h1')).lineHeight),shopCatalogue:!!root.querySelector('.hsix-shop-screen .hsix-shop-list'),overflow:document.documentElement.scrollWidth-innerWidth,robots:document.querySelector('meta[name=robots]')?.content};
   });
   assert.equal(m.lang,lang==='uk'?'uk-UA':'en-GB');assert.equal(m.cards,5);assert.ok(m.loaded&&m.canvas&&m.overflow<=2&&m.robots.includes('noindex'));assert.deepEqual(errors,[]);
   if(lang==='en'){assert.ok(!/[\p{Script=Cyrillic}]/u.test(m.text));assert.deepEqual(m.urls,parents.map(s=>'/en/'+s+'/'));assert.deepEqual(m.sub.sort(),sub.map(s=>'/en/'+s+'/').sort());assert.deepEqual(m.header.sort(),m.sub);}
   await page.screenshot({path:path.join(out,lang+'-'+width+'.png'),fullPage:true});
   results[lang]=m;await page.close();
  }
  for(const k of ['texture','source','fallback'])assert.equal(results.uk[k],results.en[k],k);
  assert.deepEqual(results.uk.visualOrder,['seo','ads','dev','sites','commerce','cta']);
  assert.deepEqual(results.en.visualOrder,results.uk.visualOrder,'Visible service grid order '+width);
  assert.ok(results.en.shopCatalogue,'British ecommerce uses reference catalogue geometry');
  assert.ok(results.en.headlineHeight<=results.uk.headlineHeight+results.en.headlineLine+2,'British headline grows by more than one line '+width);
  assert.ok(Math.abs(results.uk.diameter-results.en.diameter)<=3,'Earth diameter '+width);
  for(const i of [0,1,3,4])assert.equal(results.uk.icons[i],results.en.icons[i],'Unchanged satellite '+i);
 }
 for(const slug of [...parents,...sub]){
  const page=await browser.newPage();
  const url=origin+'/en/'+slug+'/';const res=await page.goto(url,{waitUntil:'domcontentloaded',timeout:25000});
  assert.equal(res.status(),200,slug);assert.equal(page.url(),url,slug+' redirect');
  assert.equal(await page.locator('html').getAttribute('lang'),'en-GB');assert.equal(await page.locator('h1').count(),1,slug+' H1');assert.equal(await page.locator('head meta[name=description]').count(),1,slug+' description');assert.equal(await page.locator('head link[rel=canonical]').getAttribute('href'),url,slug+' canonical');assert.ok((await page.locator('head meta[name=robots]').getAttribute('content')).includes('noindex'));await page.close();
 }
 for(const slug of [...parents,...sub]){
  for(const width of [1440,390,360]){
   const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce'});
   const errors=[];page.on('pageerror',e=>errors.push(e.message));
   const url=origin+'/en/'+slug+'/';const res=await page.goto(url,{waitUntil:'load',timeout:30000});
   assert.equal(res.status(),200,url);await page.evaluate(()=>document.fonts.ready);
   assert.equal(await page.locator('h1').count(),1,slug+' H1');assert.equal(await page.locator('head link[rel=canonical]').getAttribute('href'),url);
   const m=await page.evaluate(()=>({overflow:document.documentElement.scrollWidth-innerWidth,text:document.querySelector('main')?.innerText||'',planet:document.querySelector('.category-home .pt-globe')!==null,nodes:[...document.querySelectorAll('.category-home .pt-node')].map(a=>a.pathname).sort(),tiles:[...document.querySelectorAll('.category-tile a')].map(a=>a.pathname).sort(),robots:document.querySelector('meta[name=robots]')?.content}));
   assert.ok(m.overflow<=2,slug+' overflow '+width);assert.ok(!/[\p{Script=Cyrillic}]/u.test(m.text),slug+' untranslated text');assert.ok(m.robots.includes('noindex'));assert.deepEqual(errors,[]);
   assert.equal(await page.locator('.gb-native-sequence').count(),1,slug+' native sequence');
   const pairs=await page.locator('[data-gb-problem-pair]').evaluateAll(es=>es.map(e=>({problem:e.querySelector('.ua-paired-problem h3')?.textContent.trim(),solution:e.querySelector('.ua-paired-answer p')?.textContent.trim(),width:e.getBoundingClientRect().width,right:e.getBoundingClientRect().right})));
   assert.equal(pairs.length,3,slug+' paired problems');
   assert.ok(pairs.every(x=>x.problem&&x.solution&&x.width>200&&x.right<=width+2),slug+' pair copy/geometry');
   const stages=await page.locator('.gb-native-sequence [data-ua-stage]').evaluateAll(es=>es.map(e=>e.dataset.uaStage));
   const expected=['hero','problems','approach',...(parents.includes(slug)?['catalog']:[]),'work','result','terms','faq','cta'];
   assert.deepEqual(stages,expected,slug+' native stage order');
   const delivery=await page.locator('.gb-native-delivery').evaluate(e=>{
    const wrap=e.querySelector('[data-ua-stage="work"] .pti-wrap'), step=e.querySelector('.pti-step'), heading=e.querySelector('.pti-step h3'), body=e.querySelector('.pti-step p');
    const rect=wrap.getBoundingClientRect(), style=getComputedStyle(step);
    return {left:rect.left,right:rect.right,width:rect.width,display:style.display,border:parseFloat(style.borderTopWidth),heading:parseFloat(getComputedStyle(heading).fontSize),body:body?parseFloat(getComputedStyle(body).fontSize):0,copy:[...e.querySelectorAll('.pti-step p')].map(x=>x.textContent.trim()),resultCards:e.querySelectorAll('[data-ua-stage="result"] .pti-card').length,resultArt:e.querySelectorAll('[data-ua-stage="result"] .pti-card svg').length};
   });
   assert.ok(delivery.left>=16&&width-delivery.right>=16&&Math.abs(delivery.left-(width-delivery.right))<=3,slug+' UA delivery margins '+width+': '+JSON.stringify(delivery));
   assert.ok(delivery.border>=1&&delivery.heading>=22&&delivery.body>=17,slug+' native work style '+width+': '+JSON.stringify(delivery));
   assert.equal(new Set(delivery.copy).size,delivery.copy.length,slug+' repeated generic work descriptions');
   for(const stage of ['problems','faq','cta']){
    const geometry=await page.locator('.gb-native-sequence [data-ua-stage="'+stage+'"]').evaluate(e=>{
     const wrap=e.querySelector('.pti-wrap,.category-cta-inner');const r=wrap.getBoundingClientRect();return {left:r.left,right:r.right,width:r.width};
    });
    assert.ok(geometry.left>=15&&width-geometry.right>=15,slug+' native '+stage+' margins '+width+' '+JSON.stringify(geometry));
   }

   if(slug==='web-development'){assert.equal(delivery.resultCards,3);assert.equal(delivery.resultArt,3);}
   if(!parents.includes(slug)){
    const hero=page.locator('.gb-native-hero-shell');assert.equal(await hero.count(),1,slug+' UA first screen');
    const tabs=hero.locator('[data-gb-tab]');assert.equal(await tabs.count(),3,slug+' native phase tabs');
    await tabs.nth(2).click();assert.equal(await tabs.nth(2).getAttribute('aria-pressed'),'true');assert.equal(await hero.locator('[data-gb-index]').textContent(),'03 / 03');
    assert.equal(await hero.locator('[data-gb-caption-text]').textContent(),await tabs.nth(2).getAttribute('data-gb-caption'));
    await tabs.nth(0).click();
   }
   const cta=await page.locator('.gb-native-sequence [data-ua-stage="cta"] a').evaluate(e=>{const s=getComputedStyle(e);const rgb=v=>v.match(/[\d.]+/g).slice(0,3).map(Number);const lum=v=>rgb(v).map(x=>x/255).map(x=>x<=.04045?x/12.92:((x+.055)/1.055)**2.4).reduce((a,x,i)=>a+x*[.2126,.7152,.0722][i],0);const l=[lum(s.color),lum(s.backgroundColor)].sort((a,b)=>a-b);return {text:e.innerText.trim(),contrast:(l[1]+.05)/(l[0]+.05)}});
   assert.ok(cta.text&&cta.contrast>=4.5,slug+' visible CTA '+JSON.stringify(cta));
   if(parents.includes(slug)){
    const art=await page.locator('.category-tile-art').evaluateAll(es=>es.map(e=>{const a=e.querySelector('img,svg');return {valid:!!a&&(a.tagName.toLowerCase()!=='img'||(a.complete&&a.naturalWidth>0)),box:a?.getBoundingClientRect().width||0}}));
    assert.ok(art.length>=3&&art.every(x=>x.valid&&x.box>40),slug+' complete catalogue artwork '+JSON.stringify(art));
   }


   assert.ok(!/[\p{Script=Cyrillic}]/u.test(await page.locator('.gb-native-sequence').innerText()),slug+' untranslated interior');
   if(["technical-seo","shopify-seo","ai-search-optimization","white-label-seo","google-search-ads","ai-agents","chatbot-development","payment-integration"].includes(slug)){assert.equal(await page.locator('.gb-premium-art svg,.gb-premium-art img').count(),1,slug+' original illustration');assert.ok(await page.locator('.gb-service-crosslinks a').count()>=2,slug+' genuine related links');}
   if(parents.includes(slug)){assert.ok(m.planet&&m.nodes.length>=3);assert.deepEqual(m.nodes,m.tiles);await page.waitForFunction(()=>document.querySelectorAll('.category-home .pt-orbit-lines path').length===document.querySelectorAll('.category-home .pt-node').length);}
   await page.screenshot({path:path.join(out,'service-'+slug+'-'+width+'.png'),fullPage:true});await page.close();
  }
 }
 for(const slug of ['about','contact']){
  for(const width of [1440,390,360]){
   const metrics={};
   for(const lang of ['uk','en']){
    const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce'});
    const errors=[];page.on('pageerror',e=>errors.push(e.message));
    const url=origin+'/'+(lang==='en'?'en/':'')+slug+'/';
    const res=await page.goto(url,{waitUntil:'load',timeout:30000});
    assert.equal(res.status(),200,url);
    await page.evaluate(()=>document.fonts.ready);
    const m=await page.evaluate(()=>({
     scenes:[...document.querySelectorAll('svg.pue-motion')].map(s=>[s.dataset.pueScene,s.getAttribute('viewBox'),s.querySelectorAll('path').length]),
     pauses:document.querySelectorAll('.pue-pause').length,
     overflow:document.documentElement.scrollWidth-innerWidth,
     artText:[...document.querySelectorAll('svg.pue-motion text')].map(t=>t.textContent).join(' '),
     form:!!document.querySelector('#contact-form'),
     robots:document.querySelector('meta[name=robots]')?.content
    }));
    assert.ok(m.scenes.length>0&&m.pauses>0,slug+' illustrations and controls');assert.ok(m.overflow<=2,slug+' overflow '+width);assert.ok(m.robots.includes('noindex'));assert.deepEqual(errors,[]);
    if(lang==='en'){assert.ok(!/[\p{Script=Cyrillic}]/u.test(m.artText));assert.equal(await page.locator('html').getAttribute('lang'),'en-GB');assert.equal(await page.locator('h1').count(),1);assert.equal(await page.locator('head link[rel=canonical]').getAttribute('href'),url);}
    if(slug==='contact')assert.ok(m.form);
    metrics[lang]=m;await page.screenshot({path:path.join(out,slug+'-'+lang+'-'+width+'.png'),fullPage:true});await page.close();
   }
   assert.deepEqual(metrics.en.scenes,metrics.uk.scenes,slug+' SVG geometry');assert.equal(metrics.en.pauses,metrics.uk.pauses,slug+' motion controls');
  }
 }
 for(const slug of ['portfolio','privacy','pricing'])for(const width of [1440,390,360]){
  const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce'});const url=origin+'/en/'+slug+'/';const res=await page.goto(url,{waitUntil:'load'});assert.equal(res.status(),200,url);assert.equal(await page.locator('h1').count(),1);assert.equal(await page.locator('head link[rel=canonical]').getAttribute('href'),url);assert.ok((await page.locator('head meta[name=robots]').getAttribute('content')).includes('noindex'));assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth-innerWidth<=2));await page.screenshot({path:path.join(out,slug+'-'+width+'.png'),fullPage:true});await page.close();
 }
 console.log('PASS: UK Earth at four widths, all 44 real service destinations, and editorial SVG parity at three widths');
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
