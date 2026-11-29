'use strict';
const fs=require('node:fs');
const fsp=require('node:fs/promises');
const path=require('node:path');
const {chromium}=require('playwright');
const root=path.resolve(__dirname,'../wp-content/themes/mrseo-tech');
const read=(name,marker)=>JSON.parse(fs.readFileSync(path.join(root,name),'utf8').split("<<<'"+marker+"'\n")[1].split('\n'+marker,1)[0]);
const semantic=read('inc/ua-semantic-map.php','MRSEO_UA_SEMANTIC_MAP');
const hs=read('inc/horoshop-premium-routes.php','MRSEO_HS_PAGES');
const dev=read('inc/ua-dev-new-pages.php','MRSEO_UA_DEV_CONTENT');
const retired=JSON.parse(fs.readFileSync(path.join(root,'inc/ua-retired-services.json'),'utf8'));
const routes=[...new Set([...Object.keys(semantic),...Object.keys(hs).map(k=>'horoshop/'+k),...Object.keys(dev)])].filter(k=>!Object.hasOwn(retired,k));
if(routes.length!==42)throw Error('Expected 42 active UA baseline routes, got '+routes.length);
const origin=(process.env.MRSEO_TEST_ORIGIN||'http://127.0.0.1:8080').replace(/\/$/,'');
const out='shots/ru-parity';

// Structural UA/RU parity gate. Different translated text lengths are allowed;
// missing sections, different artwork, controls or typography are not.
const assert=require('node:assert/strict');
const asset=name=>fs.readFileSync(path.join(root,'assets',name),'utf8');
assert.equal(asset('ru-mobile-compact.js'),asset('ua-mobile-compact.js').replaceAll('uk-UA','ru').replaceAll("'uk'","'ru'").replaceAll('Згорнути','Свернуть').replaceAll('Деталі проблеми','Детали проблемы').replaceAll('Докладніше','Подробнее'),'Both languages must run identical adaptive disclosure logic');
assert.equal(asset('ru-mobile-compact.css'),asset('ua-mobile-compact.css').replaceAll('uk-UA','ru'),'Identical responsive rules');
assert.equal(asset('ru-category-orbit-engine.js'),asset('category-orbit-engine.js'),'Identical category orbit engine');
(async()=>{
 await fsp.mkdir(out,{recursive:true});
 const browser=await chromium.launch({headless:true});
 const reports=[];
 try {
 for(const slug of routes)for(const width of [1440,390,360]){
  const page=await browser.newPage({viewport:{width,height:900},reducedMotion:'reduce'});
  const pair={};
  try {
  for(const lang of ['uk','ru']){
   const url=origin+(lang==='ru'?'/ru/':'/')+(slug?slug+'/':'');
   const response=await page.goto(url,{waitUntil:'domcontentloaded',timeout:25000});
   assert.equal(response.status(),200,url);
   await page.waitForLoadState('load');
   await page.evaluate(()=>document.fonts.ready);
   pair[lang]=await page.evaluate(()=>{
    const main=document.querySelector('main'),q=s=>[...main.querySelectorAll(s)];
    const style=e=>{const s=getComputedStyle(e);return [s.fontFamily,s.fontSize,s.fontWeight,s.color,s.lineHeight]};
    const visible=e=>e.getBoundingClientRect().width>0&&e.getBoundingClientRect().height>0&&getComputedStyle(e).visibility!=='hidden';
    const route=a=>new URL(a.href).pathname.replace(/^\/ru\//,'/');
    return {
      stages:q('[data-ua-stage]').map(e=>e.dataset.uaStage),
      sections:q('section').filter(visible).map(e=>({tag:e.tagName,heading:!!e.querySelector('h1,h2'),layout:getComputedStyle(e).display})),
      headingStyles:q('h1,h2').filter(visible).map(style),
      art:q('svg[viewBox]').filter(e=>!e.closest('button,a')).map(e=>({viewBox:e.classList.contains('pt-orbit-lines')?'responsive-orbit':e.getAttribute('viewBox'),geometry:[...e.querySelectorAll('path,circle,rect,ellipse,polygon,animate,animateMotion,animateTransform')].map(x=>x.tagName),scene:e.dataset.pueScene||e.dataset.pucScene||e.dataset.pscScene||''})),
      canvas:q('canvas').length,images:q('img').map(e=>e.getAttribute('src')).filter(Boolean).map(s=>s.startsWith('data:')?'embedded:'+s.length:new URL(s,location.href).pathname),
      controls:q('button:not([hidden]):not(.ua-mobile-detail-toggle),details>summary').filter(visible).map(e=>e.tagName),
      orbits:q('.pt-orbit').map(e=>({nodes:e.querySelectorAll('.pt-node').length,lines:e.querySelectorAll('.pt-orbit-lines path').length,texture:e.querySelector('.pt-globe')?.dataset.map})),
      adaptiveIssues:q('.ua-mobile-detail-toggle').flatMap(b=>{const target=document.getElementById(b.getAttribute('aria-controls'));if(!target||!target.classList.contains('ua-mobile-optional')||!target.textContent.trim()||!target.hidden||b.getAttribute('aria-expanded')!=='false'||!visible(b))return ['Invalid collapsed text target'];b.click();const opened=!target.hidden&&b.getAttribute('aria-expanded')==='true';b.click();return opened&&target.hidden&&b.getAttribute('aria-expanded')==='false'?[]:['Disclosure does not expand and restore'];}),
      form:q('form input[name],form textarea[name],form select[name]').map(e=>[e.tagName,e.name,e.type]),
      links:q('a[href]').map(route).filter(s=>s!=='/'),
      overflow:document.documentElement.scrollWidth-innerWidth
    };
   });
   if(width!==360)await page.screenshot({path:path.join(out,'pair-'+lang+'-'+(slug||'home').replaceAll('/','-')+'-'+width+'.png'),fullPage:true,timeout:20000});
  }
  const differences=Object.keys(pair.uk).filter(k=>k!=='links'&&k!=='overflow'&&JSON.stringify(pair.uk[k])!==JSON.stringify(pair.ru[k]));
  if(pair.ru.overflow>2)differences.push('overflow');
  if(pair.ru.adaptiveIssues.length||pair.uk.adaptiveIssues.length)differences.push('adaptiveDisclosure');
  if([...pair.ru.orbits,...pair.uk.orbits].some(o=>o.nodes!==o.lines||!o.texture))differences.push('orbitConnections');
  const ruSet=new Set(pair.ru.links);const missingLinks=[...new Set(pair.uk.links)].filter(x=>!ruSet.has(x));
  if(missingLinks.length)differences.push('links');
  reports.push({slug,width,differences,missingLinks,uk:pair.uk,ru:pair.ru});
  console.log((differences.length?'DIFF':'MATCH')+' '+width+' '+(slug||'home')+' '+differences.join(', '));
  if(differences.includes('headingStyles'))console.log('HEADING_DIFF '+slug+' '+width+' '+JSON.stringify(pair.uk.headingStyles.map((v,i)=>({i,uk:v,ru:pair.ru.headingStyles[i]})).filter(x=>JSON.stringify(x.uk)!==JSON.stringify(x.ru))));
  if(differences.includes('controls'))console.log('CONTROL_DIFF '+slug+' '+width+' '+JSON.stringify({uk:pair.uk.controls,ru:pair.ru.controls}));
  }catch(e){reports.push({slug,width,differences:['runtime'],error:e.message})}
  finally{await page.close()}
 }
 }finally{await browser.close();await fsp.writeFile(path.join(out,'ua-ru-structural-report.json'),JSON.stringify(reports,null,2));}
 const mismatched=reports.filter(r=>r.differences.length);
 console.log(JSON.stringify({checks:reports.length,mismatched:mismatched.length,details:mismatched.map(({slug,width,differences,missingLinks,error})=>({slug,width,differences,missingLinks,error}))},null,2));
 if(reports.length!==126||mismatched.length)process.exitCode=1;
})().catch(e=>{console.error(e);process.exitCode=1});
