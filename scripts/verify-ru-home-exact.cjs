'use strict';
const assert=require('node:assert/strict');
const fs=require('node:fs/promises');
const path=require('node:path');
const {chromium}=require('playwright');
const origin=(process.env.MRSEO_TEST_ORIGIN||'http://127.0.0.1:8080').replace(/\/$/,'');
const out='shots/ru-parity/home-comparison';
const theme=path.resolve(__dirname,'../wp-content/themes/mrseo-tech');
(async()=>{
 await fs.mkdir(out,{recursive:true});
 const ukCode=await fs.readFile(path.join(theme,'assets/home-uk-premium.js'),'utf8');
 const ruCode=await fs.readFile(path.join(theme,'assets/home-ru-premium.js'),'utf8');
 assert.equal(ruCode.replaceAll('Включить движение','Увімкнути рух').replaceAll('Приостановить движение','Призупинити рух'),ukCode,'Earth engine and shader must be identical apart from labels');
 const browser=await chromium.launch({headless:true});
 const report=[];
 try {
 for(const width of [1440,1920,390,360]){
  const versions={};
  for(const lang of ['uk','ru']){
   const context=await browser.newContext({viewport:{width,height:900},reducedMotion:'reduce'});
   const page=await context.newPage();
   const errors=[];page.on('pageerror',e=>errors.push(e.message));
   try{
    const res=await page.goto(origin+(lang==='uk'?'/':'/ru/'),{waitUntil:'domcontentloaded',timeout:25000});
    assert.equal(res.status(),200);
    await page.evaluate(()=>document.fonts.ready);
    await page.waitForFunction(()=>document.querySelectorAll('.pt-ua-home .pt-orbit-lines path').length===5);
    const result=await page.evaluate(()=>{
     const one=s=>document.querySelector(s),all=s=>[...document.querySelectorAll(s)];
     const root=one('.pt-ua-home:not(.category-home)'),orbit=root.querySelector('.pt-orbit'),globe=root.querySelector('.pt-globe'),image=globe.querySelector('img');
     const rect=e=>{const r=e.getBoundingClientRect();return {w:r.width,h:r.height,x:r.x,y:r.y}};
     const clean=a=>new URL(a.href).pathname.replace(/^\/ru\//,'/');
     const hero=root.querySelector('.pt-home'),style=getComputedStyle(hero);
     return {lang:document.documentElement.lang,title:root.querySelector('h1').textContent,earthSrc:globe.dataset.earthSrc,texture:globe.dataset.map,fallback:image.getAttribute('src'),imageWidth:image.naturalWidth,canvas:!!globe.querySelector('canvas'),orb:rect(orbit),globe:rect(globe),hero:rect(hero),style:[style.gridTemplateColumns,style.backgroundImage,style.fontFamily],nodes:all('.pt-ua-home .pt-node').map(a=>({url:clean(a),icon:a.querySelector('.pt-node-icon').innerHTML,rect:rect(a)})),lines:all('.pt-ua-home .pt-orbit-lines path').length,services:all('.pt-ua-home .hsix-card').map(a=>a.className),subLinks:all('.pt-ua-home .hsix-subgroup a[href]').map(clean),header:all('.mrseo-catalog-link[href],a.mgn-canonical[href]').map(clean),rawLinks:all('.pt-ua-home a[href],header .mrseo-catalog-link[href]').map(a=>a.getAttribute('href')),controls:all('.pt-ua-home .pt-rotate').length,scroll:document.documentElement.scrollWidth,visibleText:root.innerText,robots:one('meta[name=robots]')?.content};
    });
    assert.equal(result.lang,lang==='uk'?'uk-UA':'ru');
    assert.ok(result.imageWidth>0&&result.canvas&&result.lines===5&&result.nodes.length===5);
    assert.equal(result.services.length,5);assert.equal(result.subLinks.length,31);assert.equal(result.header.length,lang==='uk'?32:33);assert.equal(result.controls,1);
    for(const route of ['/opencart-seo/','/wordpress-seo/'])assert.ok(result.header.includes(route),'Missing canonical CMS service '+route);
    assert.ok(result.scroll<=width+2);assert.ok(result.robots.includes('noindex'));assert.deepEqual(errors,[]);
    if(lang==='ru'){assert.ok(result.title.includes('А клиенты?'));assert.ok(!/[іїєґ]/i.test(result.visibleText),'Ukrainian text leaked into Russian homepage');assert.ok(result.rawLinks.filter(x=>x&&!x.startsWith('#')).every(x=>new URL(x,origin).pathname.startsWith('/ru/')),'RU links must stay on RU routes');}
    await page.screenshot({path:path.join(out,lang+'-'+width+'.png'),fullPage:true});
    versions[lang]=result;
   }finally{await context.close()}
  }
  const {uk,ru}=versions;
  for(const key of ['earthSrc','texture','fallback','style','services','subLinks'])assert.deepEqual(ru[key],uk[key],'Home parity mismatch: '+key+' at '+width);
  assert.ok(new Set(uk.header).size===32&&new Set(ru.header).size===33,'Each locale retains its approved distinct canonical service navigation');
  assert.deepEqual(ru.nodes.map(n=>[n.url,n.icon]),uk.nodes.map(n=>[n.url,n.icon]));
  for(const key of ['w','h'])assert.ok(Math.abs(ru.globe[key]-uk.globe[key])<=3,'Globe geometry differs '+width+' '+key+' '+ru.globe[key]+' vs '+uk.globe[key]);
  assert.ok(Math.abs(ru.orb.w-uk.orb.w)<=3,'Orbit width differs '+width);
  assert.equal(ru.hero.w,uk.hero.w);
  report.push({width,ukGlobe:uk.globe,ruGlobe:ru.globe,ukOrbit:uk.orb,ruOrbit:ru.orb,nodes:5,links:31});
 }
 }finally{await browser.close();await fs.writeFile(path.join(out,'report.json'),JSON.stringify(report,null,2));}
 console.log('PASS: exact shared Earth engine, textures, five icon geometries, preserved service destinations and matching responsive globe size',JSON.stringify(report));
})().catch(e=>{console.error(e);process.exitCode=1});
