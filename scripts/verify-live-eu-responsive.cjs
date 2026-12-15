/* Browser QA for fifteen staged EU market locales after deployment. No form submits, no indexing changes. */
'use strict';
const fs=require('node:fs/promises');
const {chromium}=require('playwright');
// Exact metadata from the approved UA registry, not a retired duplicate.
const readSource=require('node:fs').readFileSync;
const sourcePath=require('node:path').resolve(__dirname,'../wp-content/themes/mrseo-tech/inc/ua-semantic-map.php');
const uaSemanticSource=JSON.parse(readSource(sourcePath,'utf8').split("<<<'MRSEO_UA_SEMANTIC_MAP'\n")[1].split('\nMRSEO_UA_SEMANTIC_MAP')[0]);
const expansionSource=JSON.parse(readSource(require('node:path').join(require('node:path').dirname(sourcePath),'ua-commercial-expansion.php'),'utf8').split("<<<'MRSEO_UA_EXPANSION'\n")[1].split('\nMRSEO_UA_EXPANSION')[0]);
const HOST=(process.env.MRSEO_TEST_ORIGIN||'https://mrseo.tech').replace(/\/$/,'');
const expectOpen=process.env.MRSEO_EXPECT_INDEXING==='open';
const robotsMatchRelease=value=>expectOpen?!/\b(?:noindex|nofollow|none)\b/i.test(value):/\bnoindex\b/i.test(value);
const allLocales=['fr','it','es','nl','ro','cs','pt','sv','da','fi','hu','sk','el','bg','hr'];
const headerLanguages=['uk','ru','en','pl','de',...allLocales,'ro-MD'].sort();
const shard=process.env.MRSEO_LOCALE_SHARD===undefined?-1:Number(process.env.MRSEO_LOCALE_SHARD);
const coreShard=shard===3;
const locales=coreShard?['uk','ru','en','pl','de']:allLocales.filter((_,index)=>shard<0||index%3===shard);
if(!Number.isInteger(shard)||shard>3)throw Error('Invalid locale shard');
const quick=process.env.MRSEO_AUDIT_QUICK==='1';
// A full live crawl is 435+ browser views; isolated PR preview checks the critical
// homepage/service/contact/privacy paths in all 15 markets before publication.
const slugs=coreShard?['','seo','google-ads','web-development','privacy']:(quick?['','seo','contact','privacy']:['','seo','seo-audit','ecommerce-seo','google-ads','analytics','web-development','website-design','online-shop-development','about','portfolio','contact','privacy']);
const premiumCommercialFamilies={"performance-max":["performance-max-hero","performance-max-problem-1","performance-max-problem-2","performance-max-problem-3","performance-max-plan","performance-max-solution","performance-max-next"],"local-google-ads":["local-google-ads-hero","local-google-ads-problem-1","local-google-ads-problem-2","local-google-ads-problem-3","local-google-ads-solution","local-google-ads-next"],"google-ads-audit":["google-ads-audit-hero","google-ads-audit-problem-1","google-ads-audit-problem-2","google-ads-audit-problem-3","google-ads-audit-solution","google-ads-audit-next"],"merchant-center":["merchant-center-hero","merchant-center-problem-1","merchant-center-problem-2","merchant-center-problem-3","merchant-center-solution","merchant-center-next"],"google-shopping":["google-shopping-hero","google-shopping-problem-1","google-shopping-problem-2","google-shopping-problem-3","google-shopping-solution","google-shopping-next"],"analytics":["analytics-hero","analytics-problem-1","analytics-problem-2","analytics-problem-3","analytics-plan","analytics-solution","analytics-next"],"ga4-conversions":["ga4-conversions-hero","ga4-conversions-problem-1","ga4-conversions-problem-2","ga4-conversions-problem-3","ga4-conversions-solution","ga4-conversions-next"],"business-dashboards":["business-dashboards-hero","business-dashboards-problem-1","business-dashboards-problem-2","business-dashboards-problem-3","business-dashboards-solution","business-dashboards-next"],"reporting-automation":["reporting-automation-hero","reporting-automation-problem-1","reporting-automation-problem-2","reporting-automation-problem-3","reporting-automation-solution","reporting-automation-next"],"online-store-development":["online-store-development-hero","online-store-development-problem-1","online-store-development-problem-2","online-store-development-problem-3","online-store-development-solution","online-store-development-next"],"catalog-automation":["catalog-automation-hero","catalog-automation-problem-1","catalog-automation-problem-2","catalog-automation-problem-3","catalog-automation-solution","catalog-automation-next"],"store-conversion":["store-conversion-hero","store-conversion-problem-1","store-conversion-problem-2","store-conversion-problem-3","store-conversion-solution","store-conversion-next"],"store-migration":["store-migration-hero","store-migration-problem-1","store-migration-problem-2","store-migration-problem-3","store-migration-solution","store-migration-next"],"local-business-websites":["local-business-websites-hero","local-business-websites-problem-1","local-business-websites-problem-2","local-business-websites-problem-3","local-business-websites-solution","local-business-websites-next"],"service-websites":["service-websites-hero","service-websites-problem-1","service-websites-problem-2","service-websites-problem-3","service-websites-plan","service-websites-solution","service-websites-next"],"landing-pages":["landing-pages-hero","landing-pages-problem-1","landing-pages-problem-2","landing-pages-problem-3","landing-pages-solution","landing-pages-next"],"corporate-websites":["corporate-websites-hero","corporate-websites-problem-1","corporate-websites-problem-2","corporate-websites-problem-3","corporate-websites-solution","corporate-websites-next"],"website-redesign":["website-redesign-hero","website-redesign-problem-1","website-redesign-problem-2","website-redesign-problem-3","website-redesign-solution","website-redesign-next"],"website-maintenance":["website-maintenance-hero","website-maintenance-problem-1","website-maintenance-problem-2","website-maintenance-problem-3","website-maintenance-solution","website-maintenance-next"],"website-speed-security":["website-speed-security-hero","website-speed-security-problem-1","website-speed-security-problem-2","website-speed-security-problem-3","website-speed-security-solution","website-speed-security-next"],"api-integrations":["api-integrations-hero","api-integrations-problem-1","api-integrations-problem-2","api-integrations-problem-3","api-integrations-solution","api-integrations-next"],"web-applications":["web-applications-hero","web-applications-problem-1","web-applications-problem-2","web-applications-problem-3","web-applications-solution","web-applications-next"],"custom-functionality":["custom-functionality-hero","custom-functionality-problem-1","custom-functionality-problem-2","custom-functionality-problem-3","custom-functionality-solution","custom-functionality-next"],"website-audit":["website-audit-hero","website-audit-problem-1","website-audit-problem-2","website-audit-problem-3","website-audit-solution","website-audit-next"],"traffic-recovery":["traffic-recovery-hero","traffic-recovery-problem-1","traffic-recovery-problem-2","traffic-recovery-problem-3","traffic-recovery-solution","traffic-recovery-next"]};
Object.assign(premiumCommercialFamilies,{"semantic-core":["semantic-core-hero","semantic-core-problem-1","semantic-core-problem-2","semantic-core-problem-3","semantic-core-solution","semantic-core-next"],"seo-content":["seo-content-hero","seo-content-problem-1","seo-content-problem-2","seo-content-problem-3","seo-content-solution","seo-content-next"],"google-search-ads":["google-search-ads-hero","google-search-ads-problem-1","google-search-ads-problem-2","google-search-ads-problem-3","google-search-ads-solution","google-search-ads-next"],"google-remarketing":["google-remarketing-hero","google-remarketing-problem-1","google-remarketing-problem-2","google-remarketing-problem-3","google-remarketing-solution","google-remarketing-next"],"consent-mode":["consent-mode-hero","consent-mode-problem-1","consent-mode-problem-2","consent-mode-problem-3","consent-mode-solution","consent-mode-next"],"competitor-price-monitoring":["competitor-price-monitoring-hero","competitor-price-monitoring-problem-1","competitor-price-monitoring-problem-2","competitor-price-monitoring-problem-3","competitor-price-monitoring-solution","competitor-price-monitoring-next"],"wordpress-development":["wordpress-development-hero","wordpress-development-problem-1","wordpress-development-problem-2","wordpress-development-problem-3","wordpress-development-solution","wordpress-development-next"],"business-automation":["business-automation-hero","business-automation-problem-1","business-automation-problem-2","business-automation-problem-3","business-automation-solution","business-automation-next"],"crm-development":["crm-development-hero","crm-development-problem-1","crm-development-problem-2","crm-development-problem-3","crm-development-solution","crm-development-next"],"ai-agents":["ai-agents-hero","ai-agents-problem-1","ai-agents-problem-2","ai-agents-problem-3","ai-agents-solution","ai-agents-next"],"chatbot-development":["chatbot-development-hero","chatbot-development-problem-1","chatbot-development-problem-2","chatbot-development-problem-3","chatbot-development-solution","chatbot-development-next"],"indexing-fixes":["indexing-fixes-hero","indexing-fixes-problem-1","indexing-fixes-problem-2","indexing-fixes-problem-3","indexing-fixes-solution","indexing-fixes-next"],"metadata-optimization":["metadata-optimization-hero","metadata-optimization-problem-1","metadata-optimization-problem-2","metadata-optimization-problem-3","metadata-optimization-solution","metadata-optimization-next"],"internal-linking":["internal-linking-hero","internal-linking-problem-1","internal-linking-problem-2","internal-linking-problem-3","internal-linking-solution","internal-linking-next"],"competitor-seo-analysis":["competitor-seo-analysis-hero","competitor-seo-analysis-problem-1","competitor-seo-analysis-problem-2","competitor-seo-analysis-problem-3","competitor-seo-analysis-solution","competitor-seo-analysis-next"],"search-console-setup":["search-console-setup-hero","search-console-setup-problem-1","search-console-setup-problem-2","search-console-setup-problem-3","search-console-setup-solution","search-console-setup-next"],"crawl-configuration":["crawl-configuration-hero","crawl-configuration-problem-1","crawl-configuration-problem-2","crawl-configuration-problem-3","crawl-configuration-solution","crawl-configuration-next"],"seo-redirects":["seo-redirects-hero","seo-redirects-problem-1","seo-redirects-problem-2","seo-redirects-problem-3","seo-redirects-solution","seo-redirects-next"],"structured-data":["structured-data-hero","structured-data-problem-1","structured-data-problem-2","structured-data-problem-3","structured-data-solution","structured-data-next"],"ai-search-optimization":["ai-search-optimization-hero","ai-search-optimization-problem-1","ai-search-optimization-problem-2","ai-search-optimization-problem-3","ai-search-optimization-solution","ai-search-optimization-next"]});
const premiumCommercialSlugs=Object.keys(premiumCommercialFamilies);
const uaExpansionSlugs=["semantic-core","seo-content","google-search-ads","google-remarketing","consent-mode","competitor-price-monitoring","wordpress-development","business-automation","crm-development","ai-agents","chatbot-development","indexing-fixes","metadata-optimization","internal-linking","competitor-seo-analysis","search-console-setup","crawl-configuration","seo-redirects","structured-data","ai-search-optimization"];
const commercialTwoFaq=["merchant-center","google-shopping","ga4-conversions","business-dashboards","reporting-automation","online-store-development","catalog-automation","api-integrations","web-applications","custom-functionality","website-audit","traffic-recovery"];
const premiumEditorialFamilies={"horoshop":["hs-categories","hs-filters","hs-feed","hs-store-process","hs-next"],"about":["about-experience","about-listen","about-investigate","about-solve","about-network","about-fit-store","about-fit-service","about-fit-ads","about-next"],"portfolio":["portfolio-count","portfolio-seo","portfolio-ads","portfolio-data","portfolio-web","portfolio-sectors","portfolio-lock","portfolio-next"],"contact":["contact-describe","contact-address","contact-next"],"privacy":[]};
const premiumEditorialSlugs=Object.keys(premiumEditorialFamilies);
const categoryHubs={'seo':['seo',5],'google-ads':['ads',4],'horoshop':['horoshop',4],'service-websites':['sites',4],'web-development':['dev',14]};
const gbCategoryHubs={'seo':['seo',9],'google-ads':['ads',7],'online-shop-development':['commerce',5],'website-design':['sites',7],'web-development':['dev',11]};
 const translatedRuExpansion=new Set(['google-search-ads','wordpress-development','business-automation','crm-development','ai-agents','chatbot-development']);
 // All six now have genuine British counterparts; exact alternates remain mandatory.
 const translatedGbExpansion=new Set(['google-search-ads','wordpress-development','business-automation','crm-development','ai-agents','chatbot-development']);
const categoryCopySource=JSON.parse(readSource(require('node:path').join(require('node:path').dirname(sourcePath),'category-orbit.php'),'utf8').match(/function mrseo_category_home_data\(\)\{return json_decode\('([^']+)',true\);\}/)[1]);
const premiumSeoSlugs=['local-seo','ecommerce-seo','service-business-seo','international-seo','seo-audit'];
const retiredUA=JSON.parse(readSource(require('node:path').join(require('node:path').dirname(sourcePath),'ua-retired-services.json'),'utf8'));
const allUaPremiumSlugs=['','seo','google-ads','web-development',...premiumSeoSlugs,...premiumCommercialSlugs,...premiumEditorialSlugs].filter(k=>!Object.hasOwn(retiredUA,k));
// The actual WordPress SEO inventory, not menu labels, defines completion.
async function assertUaInventory(){
 const response=await fetch(HOST+'/mrseo-locales-sitemap.xml');
 if(!response.ok)throw Error('UA inventory sitemap HTTP '+response.status);
 const xml=await response.text();
 const published=[...xml.matchAll(/<loc>([^<]+)<\/loc>/g)].map(m=>new URL(m[1].replace(/&amp;/g,'&')).pathname.replace(/^\/+|\/+$/g,''));
 const foreign=new Set(['ru','en','pl','de','md','md-ru',...allLocales]);
 const ua=published.filter(path=>!foreign.has(path.split('/')[0]));
 const expected=new Set([...allUaPremiumSlugs,'pricing','horoshop/seo','horoshop/audit','horoshop/ads','horoshop/feeds','client-portals','data-parsing','payment-integration','mobile-app-development','ecommerce-mobile-apps','corporate-mobile-apps','pwa-development']),actual=new Set(ua);
 const missing=[...actual].filter(path=>!expected.has(path)),extra=[...expected].filter(path=>!actual.has(path));
 if(expected.size!==42||ua.length!==actual.size||missing.length||extra.length)throw Error('UA Premium inventory mismatch '+JSON.stringify({expected:expected.size,actual:actual.size,missing,extra,duplicates:ua.length-actual.size}));
 console.log('UA Premium route coverage: '+actual.size+' canonical routes');
}
async function auditUaScenePlayback(page,selector,item){
 const scenes=page.locator(selector);
 for(let i=0;i<await scenes.count();i++){
  const scene=scenes.nth(i);
  await scene.scrollIntoViewIfNeeded();
  const state=await scene.evaluate(s=>({id:s.getAttribute('data-puc-scene')||s.getAttribute('data-pue-scene')||s.id||String(s.className.baseVal),animated:!!s.querySelector('animate,animateMotion,animateTransform')}));
  try{await scene.evaluate(s=>new Promise((resolve,reject)=>{const start=performance.now();let previous=null;function sample(){const t=s.getCurrentTime();if(!s.animationsPaused()){if(previous===null)previous=t;if(t>previous+.035){resolve();return;}}else previous=null;if(performance.now()-start>3000){reject(Error('no timeline progress'));return;}requestAnimationFrame(sample);}sample();}));}catch(e){item.errors.push('UA scene not moving: '+state.id+' '+e.message);}
  if(!state.animated)item.errors.push('UA static scene: '+state.id);
 }
}
const uaFourSlugs=['ecommerce-seo','analytics','service-websites','horoshop'];
const uaFinalSlugs=['seo-audit','performance-max','about','portfolio','contact'];
const uaNewSlugs=['local-business-websites','landing-pages','corporate-websites','website-redesign','local-seo','service-business-seo','international-seo','local-google-ads','google-ads-audit','store-conversion','store-migration','website-maintenance','website-speed-security'];
// All existing compact RU services: core 8 plus 12 genuinely routed specialist pages.
const ruCoreSlugs=['seo','seo-audit','ecommerce-seo','google-ads','performance-max','analytics','service-websites','horoshop'];
const ruSpecialistSlugs=['website-audit','traffic-recovery','google-shopping','merchant-center','online-store-development','catalog-automation','web-applications','api-integrations','custom-functionality','ga4-conversions','business-dashboards','reporting-automation'];
const ruPilotSlugs=[...ruCoreSlugs,...ruSpecialistSlugs];
const ruNewSlugs=uaNewSlugs;
const enGbNewSlugs=['local-business-websites','landing-pages','corporate-websites','website-redesign',
 'local-seo','service-business-seo','international-seo','local-google-ads',
 'store-conversion','store-migration','website-speed-security','woocommerce-shopify-stores',
 'catalog-automation','api-integrations','web-applications','ga4-conversions','wordpress-development','business-automation','crm-development','business-dashboards','client-portals','mobile-app-development','technical-seo','shopify-seo','ai-search-optimization','white-label-seo','google-search-ads','ai-agents','chatbot-development','payment-integration'];
const enGbExisting=['seo','seo-audit','ecommerce-seo','google-ads','performance-max','analytics',
 'service-websites','website-design','online-shop-development','google-ads-audit',
 'merchant-center-help','google-shopping','wordpress-care'];
const sceneSlugs=['seo','seo-audit','ecommerce-seo','google-ads','analytics','web-development','website-design','online-shop-development'];
const sizes=[{name:'desktop',width:1440,height:900},{name:'wide',width:1920,height:1080},{name:'mobile',width:390,height:844},{name:'narrow',width:360,height:780}];
const results=[];
const urlOf=(l,s)=>HOST+'/'+(l==='uk'?'':l+'/')+(s?s+'/':'');
async function audit(browser,viewport,lang,slug){
 const url=urlOf(lang,slug);
 const mobile=viewport.width<=390;
 const browserUA=mobile
  ? 'Mozilla/5.0 (Linux; Android 15; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36'
  : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36';
 const context=await browser.newContext({
  viewport:{width:viewport.width,height:viewport.height},
  deviceScaleFactor:mobile?2:1,
  isMobile:mobile,hasTouch:mobile,
  userAgent:browserUA,locale:({uk:'uk-UA',ru:'ru-RU',en:'en-GB',pl:'pl-PL',de:'de-DE',fr:'fr-FR',it:'it-IT',es:'es-ES',nl:'nl-NL',ro:'ro-RO',cs:'cs-CZ',pt:'pt-PT',sv:'sv-SE',da:'da-DK',fi:'fi-FI',hu:'hu-HU',sk:'sk-SK',el:'el-GR',bg:'bg-BG',hr:'hr-HR'})[lang],
  ignoreHTTPSErrors:false
 });
 const page=await context.newPage();
 const item={lang,slug:slug||'home',viewport:viewport.name,url,errors:[],warnings:[],stage:'navigate'};
 page.on('pageerror',e=>item.errors.push('JS: '+String(e.message).slice(0,175)));
 let response;
 try{
  response=await page.goto(url,{waitUntil:'domcontentloaded',timeout:30000});
  item.status=response?.status()||null;
  if(item.status!==200){
   item.errors.push('HTTP '+item.status);
   item.errors.push('Content type '+(response?.headers()['content-type']||'unknown'));
   await page.screenshot({path:'shots/eu-'+lang+'-'+(slug||'home')+'-'+viewport.name+'-error.jpg',type:'jpeg',quality:68,fullPage:false}).catch(()=>{});
   results.push(item);
   console.log('FAIL '+viewport.name+' '+lang+'/'+slug+' HTTP '+item.status);
   return;
  }
  // page.goto(waitUntil: 'domcontentloaded') has already established the body;
  // an extra body visibility wait can stall behind software-WebGL rendering.
  try{await page.evaluate(()=>document.fonts.ready)}catch(_){}
  await page.waitForTimeout(slug===''?1400:250);
  item.check=await page.evaluate(({lang,slug,width,coreShard})=>{
   const canonical=[...document.querySelectorAll('link[rel=canonical]')].map(x=>x.href);
   const body=document.body;
   const uaContactForm=document.querySelector('form#contact-form');
   // A named input 'action' shadows HTMLFormElement.action; inspect the actual attribute instead.
   const uaContactTarget=uaContactForm?new URL(uaContactForm.getAttribute('action')||location.href,location.href):null;
   const uaContactValid=!!uaContactForm&&uaContactForm.getAttribute('method')?.toLowerCase()==='post'&&uaContactTarget?.origin===location.origin&&uaContactTarget.pathname===(['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)?'/wp-admin/admin-post.php':lang==='uk'?'/contact/':'/'+lang+'/contact/')&&
    !!uaContactForm.querySelector('input[name="action"][value="mrseo_contact"]')&&uaContactForm.querySelector('input[name="mrseo_lang"]')?.value===lang&&
    !!uaContactForm.querySelector('input[name="mrseo_nonce"]')&&!!uaContactForm.querySelector('textarea[name="contact_message"]')&&!!uaContactForm.querySelector('.mrseo-privacy-notice');
   const uaHome=['uk','ru','en','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&slug==='';
   const node=slug===''?document.querySelector(uaHome?'.pt-ua-home .pt-orbit':'.orbit-lab .lab-visual'):document.querySelector('.eu-orbit-scene');
   const earth=slug===''?node?.querySelector(uaHome?'.pt-globe':'.lab-core'):node?.querySelector('.eu-earth-core');
   const links=[...document.querySelectorAll('header.site-header .mrseo-language-options a')].map(a=>({href:a.href,lang:a.lang}));
   return {
    title:document.title,
    htmlLang:document.documentElement.lang,
    h1:document.querySelectorAll('h1').length,
    robots:document.querySelector('meta[name=robots]')?.getAttribute('content')||'',
    canonical,
    internalWidth:document.documentElement.scrollWidth,
    clientWidth:document.documentElement.clientWidth,
    viewport:innerWidth,
    hero:!!document.querySelector(slug===''?(uaHome?'.pt-ua-home .pt-home':'.orbit-lab .lab-shell'):(coreShard||['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang))?'.pti-page .pti-hero,.ukseo-hero,.special-hero,.about-hero,.portfolio-hero,.mx-hero,.category-home .pt-home,.seo-hero,.intl-hero,.dev-hero,.pl-svc-hero,.inner-hero,.sp-hero':'.eu-hero'),
    sharedHeader:!!document.querySelector('header.site-header .nav-dropdown .services-menu-toggle'),
    sharedFooter:!!document.querySelector('footer.mrseo-footer'),
    footerLabels:[...document.querySelectorAll('footer.mrseo-footer .mrseo-footer-col a')].map(a=>a.textContent.trim()),
    enGbStyles:!!document.querySelector('link[href*="en-gb-interiors.css"]'),
    enGbScenesCss:!!document.querySelector('link[href*="en-gb-scenes.css"]'),
    enGbPages:(()=>{
      const old=document.querySelector('.pl-svc--en-gb-compact');
      const newer=document.querySelector('.uws-page');
      const scene=newer?.querySelector('.gb-native-hero-shell .psc-hero-stage');
      const rect=scene?.getBoundingClientRect();
      const native=document.querySelector('.gb-native-sequence');
      const work=native?.querySelector('[data-ua-stage="work"] .pti-wrap');
      const step=work?.querySelector('.pti-step');
      const box=work?.getBoundingClientRect();
      const copy=[...native?.querySelectorAll('.gb-native-delivery .pti-step p')||[]].map(x=>x.textContent.trim());
      return {
        existing:!!old,newPage:!!newer,
        native:!!native,workStyled:!!box&&box.left>=15&&box.right<=innerWidth-15&&!!step&&parseFloat(getComputedStyle(step).borderTopWidth)>=1&&parseFloat(getComputedStyle(step.querySelector('h3')).fontSize)>=22&&copy.length>=3&&copy.length===new Set(copy).size,
        nativeStyles:!!document.querySelector('#mrseo-gb-native-ua-base-css')&&!!document.querySelector('#mrseo-gb-native-ua-commercial-css'),
        stages:[...native?.querySelectorAll('[data-ua-stage]')||[]].map(e=>e.dataset.uaStage),
        oldScene:!!old?.querySelector('.gb-native-hero-shell .psc-hero-stage,.category-home .pt-globe'),
        pains:native?.querySelectorAll('[data-gb-problem-pair]').length||0,
        outcomes:native?.querySelectorAll('[data-ua-stage="work"] .pti-step').length||0,
        faq:native?.querySelectorAll('[data-ua-stage="faq"] details').length||0,
        unnecessary:old?.querySelectorAll('.pl-svc-process,.pl-svc-example,.pl-svc-limits,.pl-svc-related').length||0,
        actualUK:!!newer&&!(/[А-Яа-яІіЇїЄєҐґ]/.test(scene?.textContent||'')),
        heroGeometry:!!newer?!!rect&&rect.width>240&&rect.left>=-2&&rect.right<=innerWidth+2:true,
        contact:!!document.querySelector('a[href$="/en/contact/"]')
      };
    })(),
    ruNewStyles:!!document.querySelector('link[href*="ru-website-scenes.css"]'),
    ruMotionStyles:!!document.querySelector('link[href*="ru-premium-motion.css"]'),
    ruAnalyticsPanel:document.querySelector('.ms-scene-analytics .ms-data-head')?.textContent.trim()||'',
    ruAnalyticsCheck:document.querySelector('.ms-scene-analytics .ms-data-check')?.textContent.trim()||'',
    ruNewCall:!!document.querySelector('.uws-page a[href$="/ru/contact/"]'),
    ruSceneRussian:!!document.querySelector('.uws-page .uws-demo-foot')&&
      /Иллюстрация принципа/.test(document.querySelector('.uws-page .uws-demo-foot')?.textContent||''),
    ruCompact:(()=>{
      const root=document.querySelector('.ru-premium,.ns-page--compact');
      const core=!!root?.classList.contains('ru-premium');
      return {
        core, micro:!!root&&!core,
        css:!!document.querySelector('link[href*="ru-services-compact.css"]'),
        problems:root?.querySelectorAll('.ukseo-cases .ukseo-problem-card').length||0,
        outcomes:root?.querySelectorAll('.ukseo-delivery-list>div').length||0,
        faq:root?.querySelectorAll('.ukseo-faq-items details').length||0,
        scenes:root?.querySelectorAll(core?'.ms-scene':'.ns-scene').length||0,
        redundant:root?.querySelectorAll('.ukseo-decision,.ukseo-work,.ukseo-proof,.ns-related').length||0,
        contact:!!root?.querySelector('a[href$="/ru/contact/"]')
      };
    })(),
    orbitMaster:!!document.querySelector(uaHome?'.pt-ua-home .pt-orbit':'.orbit-lab .lab-shell .lab-visual'),
    uaPremiumHome:!!document.querySelector('.pt-ua-home:not(.category-home)'),
    premiumCommercial:(()=>{
      const root=document.querySelector('.puc-page:not(.gb-native-hero-shell):not(.gb-native-problem-shell):not(.gb-native-delivery):not(.gb-native-close)'),hero=root?.querySelector('.psc-hero-stage'),scenes=[...root?.querySelectorAll('svg.puc-motion')||[]];
      return {route:root?.dataset.pucRoute||'',css:!!document.querySelector('link[href*="premium-ua-commercial.css"]:not(#mrseo-gb-native-ua-commercial-css)'),hero:!!hero,
        heroWidth:hero?.getBoundingClientRect().width||0,heroParts:hero?.querySelectorAll('[data-puc-part]').length||0,
        geometry:scenes.every(el=>{const r=el.getBoundingClientRect();return r.width>0&&r.height>0&&r.left>=-2&&r.right<=innerWidth+2}),
        families:scenes.map(el=>el.dataset.pucScene),animations:scenes.every(el=>!!el.querySelector('animate,animateMotion,animateTransform')),
        tabs:root?.querySelectorAll('[data-puc-tab]').length||0,pause:root?.querySelectorAll('.psc-pause').length||0,
        problems:root?.querySelectorAll('.psc-problem-card').length||0,delivery:root?.querySelectorAll('.psc-delivery .pti-step').length||0,
        faq:root?.querySelectorAll('.psc-faq-section details').length||0,plan:root?.querySelectorAll('.puc-plan .pti-step').length||0,
        result:!!root?.querySelector('.psc-result p'),final:!!root?.querySelector('.psc-final a[href$="/contact/"]'),
        oldRelated:root?.querySelectorAll('.ns-related,.uws-related').length||0};
    })(),
    premiumEditorial:(()=>{
      const marker=document.querySelector('.pue-marker'),scenes=[...document.querySelectorAll('svg.pue-motion')];
      return {route:marker?.dataset.pueRoute||'',css:!!document.querySelector('link[href*="premium-ua-editorial.css"]'),
        families:scenes.map(el=>el.dataset.pueScene),geometry:scenes.every(el=>{const r=el.getBoundingClientRect();return r.width>0&&r.height>0&&r.left>=-2&&r.right<=innerWidth+2}),
        animations:scenes.every(el=>!!el.querySelector('animate,animateMotion,animateTransform')),pause:document.querySelectorAll('.pue-pause').length,
        privacy:!!document.querySelector('.mrseo-privacy-page'),contactForm:['uk','ru','en','pl'].includes(lang)?uaContactValid:!!document.querySelector('form[action*="admin-post.php"] input[name="mrseo_nonce"]')&&!!document.querySelector('form textarea[name="contact_message"]')&&!!document.querySelector('form .mrseo-privacy-notice'),
        partner:document.querySelectorAll('.hs-authentic-logo img,.hs-official-badge').length,
        portfolioCards:document.querySelectorAll('.client-directory-card').length,
        experience:document.querySelector('.about-experience-number')?.textContent.trim()||''};
    })(),
    premiumSeoCluster:(()=>{
      const root=document.querySelector('.psc-page'),hero=root?.querySelector('.psc-hero-stage'),scenes=[...root?.querySelectorAll('svg.psc-motion')||[]];
      return {route:root?.dataset.pscRoute||'',css:!!document.querySelector('link[href*="premium-seo-cluster.css"]'),hero:!!hero,geometry:scenes.every(el=>{const r=el.getBoundingClientRect();return r.width>0&&r.height>0&&r.left>=-2&&r.right<=innerWidth+2}),
       families:scenes.map(el=>el.dataset.pscScene),animations:scenes.every(el=>!!el.querySelector('animate,animateMotion,animateTransform')),
       heroWidth:hero?.getBoundingClientRect().width||0,tabs:root?.querySelectorAll('[data-psc-tab]').length||0,pause:root?.querySelectorAll('.psc-pause').length||0,
       problems:root?.querySelectorAll('.psc-problem-card').length||0,delivery:root?.querySelectorAll('.psc-delivery .pti-step').length||0,
       faq:root?.querySelectorAll('.psc-faq-section details').length||0,lab:root?.querySelectorAll('[data-psc-lab-tab]').length||0,
       audit:root?.querySelectorAll('.psc-audit-plan .pti-step').length||0,proof:!!root?.querySelector('.psc-proof a[href$="/portfolio/"]'),
       final:!!root?.querySelector('.psc-final a[href$="/contact/"]'),result:!!root?.querySelector('.psc-result p')};
    })(),
    premiumInterior:(()=>{
      const root=document.querySelector('.pti-page:not(.gb-native-hero-shell):not(.gb-native-problem-shell):not(.gb-native-delivery):not(.gb-native-close)'),stage=root?.querySelector('.pti-stage'),scene=root?.querySelector('.pti-scene');
      const rect=stage?.getBoundingClientRect(),story=root?.querySelector('[data-pti-story]');
      const imgs=[...root?.querySelectorAll('img')||[]];
      return {seoHub:!!root?.querySelector('.seo-hub'),route:root?.dataset.ptiService||'',style:!!document.querySelector('link[href*="premium-ua-interiors.css"]:not(#mrseo-gb-native-ua-base-css)'),
        geometry:!!rect&&rect.width>240&&rect.left>=-2&&rect.right<=innerWidth+2,
        scene:!!scene,sceneSvg:!!stage?.querySelector('svg.pti-scene-svg'),sceneMotion:stage?.querySelectorAll('animate,animateMotion,animateTransform').length||0,
        images:imgs.length,realImages:imgs.every(x=>x.getAttribute('src')?.startsWith('data:image/webp;base64,')),
        heroImage:!!stage?.querySelector('img')?.naturalWidth,story:story?.dataset.ptiStory||'',
        problems:root?.querySelectorAll('section[id$="problems"] article.pti-card, #ukseo-cases article.pti-card,#ukseo-cases .seo-problem').length||0,
        steps:story?.querySelectorAll('.pti-step,.seo-plan-step').length||0,faq:root?.querySelectorAll('.pti-faq details,.seo-faq details').length||0,
        caps:root?.querySelectorAll('#dev-capabilities .pti-card-art svg').length||0,
        capMotion:root?.querySelectorAll('#dev-capabilities .pti-card-art animate,#dev-capabilities .pti-card-art animateMotion,#dev-capabilities .pti-card-art animateTransform').length||0,
        solutions:root?.querySelectorAll('.pti-solution').length||0,
        lowerFamilies:[...root?.querySelectorAll('svg.pti-lower-motion')||[]].map(s=>s.dataset.ptiMotion),
        lowerStory:story?.querySelector('.pti-story-art svg.pti-lower-motion')?.dataset.ptiMotion||'',
        lowerGeometry:[...root?.querySelectorAll('svg.pti-lower-motion')||[]].every(s=>{const r=s.getBoundingClientRect();return r.width>0&&r.height>0&&r.left>=-2&&r.right<=innerWidth+2}),
        lowerPause:!!root?.querySelector('.pti-lower-pause'),
        lowerAnimations:[...root?.querySelectorAll('svg.pti-lower-motion')||[]].every(s=>!!s.querySelector('animate,animateMotion,animateTransform')),
        tabs:root?.querySelectorAll('[data-phase]').length||0,pause:!!root?.querySelector('.pti-pause'),
        final:!!root?.querySelector('.pti-final a[href$="/contact/"],.seo-final a[href$="/contact/"]')};
    })(),
    uaPremiumStyles:!!document.querySelector('link[href*="home-uk-premium.css"]'),
    uaCinematic:document.querySelectorAll('.pt-ua-home .hsix-card').length===5&&document.querySelectorAll('.pt-ua-home .hsix-card h3').length===5,
    uaCinematicLinks:document.querySelectorAll('.pt-ua-home .hsix-card-footer a[href]').length,
    uaCinematicVisuals:document.querySelectorAll('.pt-ua-home .hsix-browser').length,
    uaCinematicScripts:!!document.querySelector('link[href*="home-six-services.css"]')&&!!document.querySelector('script[src*="home-five-motion.js"]')&&!document.querySelector('script[src*="home-cinematic-showcase.js"]'),
    uaCinematicButtons:document.querySelectorAll('.pt-ua-home .hsix-subservices').length===5&&document.querySelectorAll('.pt-ua-home .hsix-subservices>summary').length===5&&document.querySelectorAll('.pt-ua-home .hsix-card-footer>a[href]').length===0&&[...document.querySelectorAll('.pt-ua-home .hsix-subgroup a[href]')].every(a=>{const u=new URL(a.href);return u.origin===location.origin&&u.pathname.startsWith('/')&&!!a.textContent.trim()}),
    uaCinematicReference:['hsix-search','hsix-chart','hsix-shop-screen','hsix-site-screen','hsix-code'].every(c=>!!document.querySelector('.pt-ua-home .'+c)),

    uaPremiumMenuGroups:document.querySelectorAll('header.site-header :is([data-ua-mega],[data-ru-mega],[data-en-gb-mega]) [data-catalog-group]').length,
    uaPremiumMenuParents:document.querySelectorAll('header.site-header :is([data-ua-mega],[data-ru-mega],[data-en-gb-mega]) a.mrseo-catalog-parent[href]').length,
    uaPremiumHeaderPhone:!!document.querySelector('header.site-header a[href^="tel:"]'),
    uaPremiumMenuFont:parseFloat(getComputedStyle(document.querySelector('header.site-header .services-menu-toggle')||document.body).fontSize),
    uaPremiumControls:!!document.querySelector('.pt-ua-home .pt-rotate')&&document.querySelectorAll('.pt-ua-home .hsix-subservices').length===5,
    uaPremiumResolution:document.querySelectorAll('.pt-ua-home .hsix-cta').length===1&&!!document.querySelector('.pt-ua-home .hsix-cta a[href$="/contact/"]')&&!document.querySelector('.pt-ua-home .ph-resolution'),
    heroEdge:(()=>{
      const el=document.querySelector(uaHome?'#main > .pt-ua-home > .pt-home':'#main > .orbit-lab');
      if(!el)return null;
      const rect=el.getBoundingClientRect();
      return {left:Math.round(rect.left),right:Math.round(rect.right),width:Math.round(rect.width)};
    })(),
    heroPanel:(()=>{
      const el=document.querySelector(uaHome?'#main > .pt-ua-home > .pt-home':'#main > .orbit-lab > .lab-shell');
      if(!el)return null;
      const computed=getComputedStyle(el);
      return {background:computed.backgroundColor,radius:computed.borderTopLeftRadius,
        overflow:computed.overflowX,shadow:computed.boxShadow};
    })(),
    orbitStylesheet:!!document.querySelector(uaHome?'link[href*="home-uk-premium.css"]':'link[href*="orbit-scene.css"]'),
    legacyEuStylesheet:!!document.querySelector('link[href*="eu-expansion.css"]'),
    sharedHomepageVisual:uaHome?!!document.querySelector('.pt-ua-home .pt-globe')&&document.querySelectorAll('.pt-ua-home .pt-orbit-lines path').length===5:!!document.querySelector('.orbit-lab .lab-shell .lab-visual .lab-core')&&!!document.querySelector('.orbit-lab .lab-connectors #lab-spokes'),
    orbitCanvas:!!document.querySelector(uaHome?'.pt-globe.pt-globe-ready canvas':'.orbit-lab canvas.lab-webgl-canvas'),
    orbitStaticTexture:uaHome?!!earth?.querySelector('img[src^="data:image/"]')&&earth.querySelector('img').naturalWidth>0:earth?getComputedStyle(earth,'::before').backgroundImage.includes('earth-day.jpg'):false,
    clientBand:!!document.querySelector('.client-band-home'),
    marketOffers:document.querySelectorAll('.eu-offer-card').length,
    uaContactValid,
    form:document.querySelector('form[action*="admin-post.php"]')?.querySelector('input[name=mrseo_lang]')?.value||null,
    contactHeroForm:!!document.querySelector('.eu-hero-contact form[action*="admin-post.php"]'),
    contactPrivacyNotice:!!document.querySelector('.eu-hero-contact .mrseo-privacy-notice'),
    contactDecorativeScene:!!document.querySelector('.eu-service-scene-contact'),
    bespokeHeroArt:!!document.querySelector('.eu-service-scene .eu-viz--'+slug),
    bespokeHeroStyles:!!document.querySelector('link[href*="eu-service-scenes.css"]'),
    uaFinalScenes:(()=>{
      const target=lang==='uk'&&['seo-audit','performance-max','about','portfolio','contact'].includes(slug);
      const services=['seo-audit','performance-max'].includes(slug);
      const compactAudit=lang==='uk'&&['seo-audit','performance-max'].includes(slug);
      const sections=services?[...document.querySelectorAll('.ua4-section')]:
        [...document.querySelectorAll('.uaf-story,.uaf-contact-guide')];
      const stylesheet=!!document.querySelector('link[href*="ua-final-interiors.css"]');
      const serviceStyles=!!document.querySelector('link[href*="ua-four-service-visuals.css"]');
      const boxRects=sections.map(el=>{const r=el.getBoundingClientRect();return {w:r.width,left:r.left,right:r.right}});
      return {target,stylesheet,serviceStyles,count:sections.length,
        headings:sections.map(el=>el.querySelector('h2[id]')?.textContent.trim()||''),
        cards:services&&!compactAudit?sections[0]?.querySelectorAll('.ua4-journey-card').length||0:0,
        planSteps:services?(compactAudit?sections[0]:sections[1])?.querySelectorAll('.ua4-plan-step').length||0:0,
        ordered:sections.length===1||(sections.length===2&&!!(sections[0].compareDocumentPosition(sections[1])&Node.DOCUMENT_POSITION_FOLLOWING)),
        geometry:boxRects.length>0&&boxRects.every(r=>r.w>250&&r.left>=-2&&r.right<=innerWidth+2),
        formIntact:slug==='contact'?(['uk','ru','en','pl'].includes(lang)?uaContactValid:!!document.querySelector('form[action*="admin-post.php"] input[name="mrseo_nonce"]')&&
            !!document.querySelector('form[action*="admin-post.php"] textarea[name="contact_message"]')):true,
        noLeak:!target&&!stylesheet&&sections.length===0};
    })(),
    uaFourScenes:(()=>{
      const target=lang==='uk'&&['analytics','service-websites'].includes(slug);
      const sections=[...document.querySelectorAll('.ua4-section')];
      const style=!!document.querySelector('link[href*="ua-four-service-visuals.css"]');
      const rects=sections.map(el=>{const r=el.getBoundingClientRect();
        return {left:Math.round(r.left),right:Math.round(r.right),width:Math.round(r.width)}});
      const headings=sections.map(el=>el.querySelector('h2')?.textContent.trim()||'');
      const journeys=sections[0]?.querySelectorAll('.ua4-journey>li').length||0;
      const planSteps=sections[0]?.querySelectorAll('.ua4-plan-step').length||0;
      return {style,count:sections.length,headings,journeys,planSteps,
        correctOrder:sections.length===1,
        geometry:rects.every(r=>r.left>=-2&&r.right<=innerWidth+2&&r.width>250),
        leak:!target&&(sections.length>0||style)};
    })(),
    uaCommercialVisuals:(()=>{
      const target=lang==='uk'&&['google-ads','web-development'].includes(slug);
      const sections=target?[...document.querySelectorAll('.pti-page [data-pti-story],.ua-sv')]:[];
      // The UK deliberately shares native component CSS under separate handles.
      // Detect actual UA-only markup/assets, not the approved UK reuse.
      const uaRoot=document.querySelector('.pti-page:not(.gb-native-hero-shell):not(.gb-native-problem-shell):not(.gb-native-delivery):not(.gb-native-close)');
      const uaVisualCss=!!document.querySelector('link[href*="ua-commercial-visuals.css"]');
      const uaInteriorCss=!!document.querySelector('link[href*="premium-ua-interiors.css"]:not(#mrseo-gb-native-ua-base-css)');
      const style=(uaVisualCss||!!uaRoot)&&(uaInteriorCss||uaVisualCss);
      const expected=lang==='uk'?1:2;
      const roots=sections.map(e=>({id:e.querySelector('h2')?.id||'',width:Math.round(e.getBoundingClientRect().width),
        left:Math.round(e.getBoundingClientRect().left),right:Math.round(e.getBoundingClientRect().right)}));
      return {style,sections:sections.length,roots,headings:[...document.querySelectorAll('.pti-page [data-pti-story] h2,.ua-sv h2')].map(x=>x.textContent.trim()),
        properOrder:sections.length===expected&&(expected===1||!!(sections[0].compareDocumentPosition(sections[1])&Node.DOCUMENT_POSITION_FOLLOWING)),
        hiddenOnForeign:lang!=='uk'&&!document.querySelector('.ua-sv'),
        goodGeometry:roots.length===expected&&roots.every(r=>r.left>=-2&&r.right<=innerWidth+2&&r.width>250)};
    })(),
    uaAdsPricing:(()=>{
      const target=lang==='uk'&&slug==='google-ads';
      const root=document.querySelector('#ukads-pricing');
      const cards=[...document.querySelectorAll('.ukads-price-card,.pti-price-card')];
      const css=!!document.querySelector('link[href*="ua-google-ads-pricing.css"]')||(target&&!!document.querySelector('link[href*="premium-ua-interiors.css"]'));
      const flow=document.querySelector('.ukads-flow-plate');
      const stages=flow?.querySelectorAll('.ukads-flow-node').length||0;
      const boxes=[root,flow,...cards].filter(Boolean).map(el=>{
        const a=el.getBoundingClientRect();
        return {left:Math.round(a.left),right:Math.round(a.right),width:Math.round(a.width)};
      });
      const text=cards.map(el=>el.textContent.replace(/\s+/g,' ').trim());
      const heading=root?.querySelector('h2')?.textContent.trim()||'';
      const hero=document.querySelector('.ukseo--ads .ukseo-hero-copy h1,.pti-page[data-pti-service="google-ads"] .pti-hero h1');
      const letterSpace=hero?parseFloat(getComputedStyle(hero).letterSpacing):NaN;
      const heroTrackingOK=!target||(Number.isFinite(letterSpace)&&letterSpace>-5&&letterSpace<=0);
      return {target,css,count:cards.length,stages,heading,
        heroTrackingOK,pricesCorrect:text.length===2&&text.every(s=>!/(?:5 000|5 900|10 000|9 500|₴\/міс\.)/.test(s)),
        geometry:boxes.length===3&&boxes.every(b=>b.width>250&&b.left>=-2&&b.right<=innerWidth+2),
        noLeak:!target&&!css&&!root&&cards.length===0&&!flow};
    })(),
    uaSeoVisuals:(()=>{
      if(lang!=='uk'||slug!=='seo')return null;
      const journey=document.querySelector('.seo-journey');
      const priorities=document.querySelector('#ukseo-priorities-title');
      const stages=document.querySelectorAll('.seo-flow > li');
      const board=document.querySelector('.ukseo-visual-priority-board,.pti-page [data-pti-story="seo"]');
      const css=!!document.querySelector('link[href*="ua-seo-visuals.css"],link[href*="premium-ua-interiors.css"]');
      const rects=[priorities,board].filter(Boolean).map(el=>el.getBoundingClientRect());
      return {css,stageCount:stages.length,journey:!!journey,priorities:!!priorities,board:!!board,
        boundariesOK:rects.length===2&&rects.every(r=>r.width>0&&r.left>=-2&&r.right<=innerWidth+2),
        properOrder:!!journey&&!!priorities&&journey.compareDocumentPosition(priorities)&Node.DOCUMENT_POSITION_FOLLOWING};
    })(),
    nonce:!!document.querySelector('input[name=mrseo_nonce]'),
    menuLanguages:links.map(link=>link.lang).sort(),
    retiredMenuLink:links.some(link=>/^\/md-ru(?:\/|$)/.test(new URL(link.href).pathname)),
    serviceMenuItems:document.querySelectorAll('.mrseo-mega .mrseo-mega-item[href]').length,
    uaNewPages:(()=>{
      const root=document.querySelector('.uws-page');
      const scene=root?.querySelector('.uws-demo');
      const rect=scene?.getBoundingClientRect();
      return {page:!!root,scene:!!scene,css:!!document.querySelector('link[href*="ua-websites.css"]'),
        pains:root?.querySelectorAll('.uws-pains .ukseo-problem-card').length||0,
        faq:root?.querySelectorAll('.uws-faq details').length||0,
        unwantedRelated:root?.querySelectorAll('.uws-related,.ns-related').length||0,
        geometry:!!rect&&rect.width>240&&rect.left>=-2&&rect.right<=innerWidth+2};
    })(),
    portfolioCards:document.querySelectorAll('.eu-project-card,.client-directory-card').length,
    core:!!earth,
    coreDimensions:earth?{w:Math.round(earth.getBoundingClientRect().width),h:Math.round(earth.getBoundingClientRect().height)}:null,
    satellites:node?.querySelectorAll(slug===''?(uaHome?'.pt-node':'.lab-node'):'.eu-satellite').length||0,
    portfolio:!!document.querySelector('a[href$="/'+(lang==='uk'?'':lang+'/')+'portfolio/"]'),
    privacyLink:!!document.querySelector('a[href$="/'+(lang==='uk'?'':lang+'/')+'privacy/"]'),
    contactBarText:document.querySelector('.mrseo-mobile-contact-bar')?.textContent||'',
    bodyClass:body.className
   };
  },{lang,slug,width:viewport.width,coreShard});
  const c=item.check;
  // Compare computed colors, not merely CSS presence. Covers all 38 UA
  // interiors at each existing tested viewport; no asset leak to home/RU.
  const accent=await page.evaluate(()=>{
   const loaded=!!document.querySelector('link[href*="ua-brand-accents.css"]');
   const headings=[...document.querySelectorAll('.pti-page :is(h1,h2,h3) em,body:has([data-pue-route="horoshop"]) :is(.special-hero-horoshop,.ukseo--horoshop) :is(h1,h2,h3) em,body:has(.pue-marker) :is(.uaf-heading,.uaf-contact-guide-top,.uaf-capability-copy) :is(h1,h2,h3) em')];
   const labels=[...document.querySelectorAll('.pti-page .pti-kicker,.seo-hub .seo-kicker,body:has([data-pue-route="horoshop"]) :is(.special-hero-horoshop .eyebrow,.ukseo--horoshop .ukseo-kicker,.hs-demo-kicker),body:has([data-pue-route="about"]) .about-page .eyebrow,body:has([data-pue-route="portfolio"]) :is(.portfolio-hero,.portfolio-heading,.inner-final-cta) .eyebrow,body:has([data-pue-route="contact"]) :is(.contact-cinematic-hero .eyebrow,.contact-brief-kicker),body:has([data-pue-route="privacy"]) .mrseo-privacy-kicker,body:has(.pue-marker) .uaf-eyebrow')];
   const dark=[...document.querySelectorAll('body:has([data-pue-route="portfolio"]) .client-confidential .eyebrow')];
    const darkClosing=n=>!!n.closest('.seo-final,.local-ref-final-card,.psc-final,.pti-final')&&!n.closest('.udv-section--close');
   const verify=(nodes,color)=>nodes.filter(n=>getComputedStyle(n).color!==color||Number(getComputedStyle(n).opacity)<.99).map(n=>({text:n.textContent.trim().slice(0,100),color:getComputedStyle(n).color,opacity:getComputedStyle(n).opacity}));
   return {loaded,headings:headings.length,labels:labels.length,dark:dark.length,wrong:[...verify([...headings,...labels].filter(n=>!darkClosing(n)),'rgb(168, 68, 50)'),...verify([...headings,...labels].filter(darkClosing),'rgb(242, 163, 140)'),...verify(dark,'rgb(242, 163, 140)')]};
  });
  if(lang==='uk'&&slug==='portfolio'){
   const experience=await page.evaluate(()=>({root:!!document.querySelector('[data-experience="uk"]'),labels:[...document.querySelectorAll('.mx-kicker')].map(n=>({text:n.textContent.trim(),color:getComputedStyle(n).color})),values:document.querySelectorAll('.mx-value').length,art:!!document.querySelector('.mx-art'),cta:!!document.querySelector('.mx-cta a[href$="/contact/"]')}));
   if(!experience.root||experience.labels.length<3||experience.labels.some(l=>!l.text)||experience.values!==4||!experience.art||!experience.cta||c.portfolioCards!==0)item.errors.push('UA confidential experience page '+JSON.stringify(experience));
  }else if(lang==='uk'&&slug!==''){
   const needsHeading=slug!=='privacy';
   if(!accent.loaded||accent.labels<1||(needsHeading&&accent.headings<1)||(slug==='horoshop'&&accent.headings<5)||(slug==='portfolio'&&accent.dark!==1)||accent.wrong.length)item.errors.push('UA brand accent regression '+JSON.stringify(accent));
   item.brandAccent=accent;
   // Verify that editorial labels are not merely the correct computed
   // color: each must be truly visible in its own scrolled viewport.
   if(['about','portfolio'].includes(slug)){
    const labels=page.locator(slug==='about'?'.about-page .eyebrow, .uaf-eyebrow':'.portfolio-hero .eyebrow,.portfolio-heading .eyebrow,.inner-final-cta .eyebrow,.client-confidential .eyebrow,.uaf-eyebrow');
    for(let i=0;i<await labels.count();i++){
     const label=labels.nth(i);await label.scrollIntoViewIfNeeded();
     try{await label.evaluate(el=>new Promise((resolve,reject)=>{const start=performance.now();function sample(){let opacity=1,visible=true;for(let n=el;n;n=n.parentElement){const c=getComputedStyle(n);opacity*=Number(c.opacity);if(c.display==='none'||c.visibility==='hidden')visible=false;}const r=el.getBoundingClientRect();if(visible&&opacity>=.99&&r.width>0&&r.height>0&&r.bottom>0&&r.top<innerHeight){resolve();return;}if(performance.now()-start>4000){reject(Error('not visible: '+el.textContent.trim()+' opacity='+opacity));return;}requestAnimationFrame(sample);}sample();}));}catch(e){item.errors.push('UA editorial accent not readable after scroll: '+e.message);}
    }
    await page.evaluate(()=>window.scrollTo({top:0,behavior:'instant'}));
   }
  }else if(lang==='pl'&&slug!==''){
   if(!accent.loaded||accent.wrong.length)item.errors.push('Polish interior brand accent regression '+JSON.stringify(accent));
  }else if(accent.loaded){
   const approvedRu=lang==='ru'&&slug!==''&&await page.locator('head link[rel="alternate"][hreflang="uk-UA"]').count()===1;
   if(!approvedRu)item.errors.push('UA brand accent stylesheet leaked to '+lang+'/'+slug);
  }
  // Copy quality: the 30 structured UA service pages must have actual
  // service-specific introductory text, not old generic template fallbacks.
  if(lang==='uk'&&!Object.hasOwn(categoryHubs,slug)&&await page.locator('.puc-page,.psc-page').count()){
   const intro=await page.evaluate(()=>{const root=document.querySelector('.puc-page,.psc-page');if(!root)return null;return {foot:root.querySelector('.pti-hero-copy .pti-footnote')?.textContent.trim()||'',heading:root.querySelector('.psc-problems #psc-problem-title')?.textContent.trim()||'',lead:root.querySelector('.psc-problems .pti-section-head>p')?.textContent.trim()||''};});
   const forbidden=["Спочатку підтверджуємо причину. Потім пропонуємо рішення.","Спочатку перевіряємо причину, потім погоджуємо зміни.","Що заважає отримувати результат?","Перевіряємо конкретні ситуації вашого бізнесу."];
   if(!intro||Object.values(intro).some(v=>!v||forbidden.includes(v)))item.errors.push('UA service introduction missing or generic: '+JSON.stringify(intro));
  }
  const exactPath=url;
  if(lang==='uk'){
   const expected=uaSemanticSource[slug];
   const actualMeta=await page.evaluate(()=>({title:document.title,descs:[...document.querySelectorAll('meta[name="description"]')].map(x=>x.content),keywords:document.querySelectorAll('meta[name="keywords"]').length,lead:document.querySelector('.pti-hero-copy .pti-lead,.seo-hero-copy .pti-lead,.category-home .pt-home-lead')?.textContent.trim()||''}));
   if(!expected||actualMeta.title!==expected.title||JSON.stringify(actualMeta.descs)!==JSON.stringify([expected.description])||actualMeta.keywords!==0)item.errors.push('UA semantic metadata mismatch '+JSON.stringify({actual:actualMeta,expected:expected&&{title:expected.title,description:expected.description}}));
   const expectedVisibleLead=categoryCopySource[slug]?.[3]||expected?.lead||expansionSource[slug]?.lead;
   if(expectedVisibleLead&&actualMeta.lead&&actualMeta.lead!==expectedVisibleLead)item.errors.push('UA semantic visible lead mismatch '+slug);
   if(expectedVisibleLead&&(['seo','google-ads','web-development',...premiumSeoSlugs,...premiumCommercialSlugs].includes(slug))&&!actualMeta.lead)item.errors.push('UA semantic hero lead absent '+slug);
  }
  const commercialTarget=(lang==='uk'&&premiumCommercialSlugs.includes(slug))||(lang==='ru'&&['service-websites','local-business-websites','landing-pages','corporate-websites','web-applications','api-integrations','business-dashboards','performance-max','google-shopping','local-google-ads','google-search-ads'].includes(slug));
  const editorialTarget=(lang==='uk'&&premiumEditorialSlugs.includes(slug))||(lang==='ru'&&['about','contact','horoshop'].includes(slug));
  const gbEditorialTarget=lang==='en'&&['about','contact'].includes(slug);
  const nativeEditorialTarget=['de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&['about','contact','privacy'].includes(slug);
  const nativeHub=['de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&['seo','google-ads','web-development','website-design','online-shop-development'].includes(slug);
  const plEditorialTarget=lang==='pl'&&['about','contact','privacy'].includes(slug);
  const plHub=lang==='pl'&&['seo','google-ads','web-development','tworzenie-stron-internetowych','tworzenie-sklepow-internetowych'].includes(slug);
  const commercial=c.premiumCommercial,ed=c.premiumEditorial;
  const localizedNativeService=['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&!!(commercial.route||await page.locator('.psc-page, .udv-page').count());
  const plMasterRef=lang==='pl'?({"tworzenie-stron-internetowych":"service-websites","tworzenie-sklepow-internetowych":"online-store-development","catalog-automation":"catalog-automation","store-conversion":"store-conversion","store-migration":"store-migration","landing-pages":"landing-pages","corporate-websites":"corporate-websites","website-redesign":"website-redesign","opieka-wordpress":"website-maintenance","website-speed-security":"website-speed-security","api-integrations":"api-integrations","web-applications":"web-applications","audyt-google-ads":"google-ads-audit","problemy-merchant-center":"merchant-center"})[slug]:null;
  if(plHub||nativeHub){
    if(!c.uaPremiumStyles||!await page.locator('.category-home .pt-globe canvas').count()||!await page.locator('.category-catalog .category-tile').count())
      item.errors.push('Native category planet or catalogue missing');
  }
  if(plMasterRef&&!plHub){
    if(commercial.route!==plMasterRef||!commercial.css||!commercial.hero||!commercial.geometry||!commercial.animations||JSON.stringify(commercial.families)!==JSON.stringify(premiumCommercialFamilies[plMasterRef])||commercial.tabs!==3||commercial.pause!==2||commercial.problems!==3||commercial.delivery!==3||commercial.faq<3||!commercial.result||!commercial.final) item.errors.push('Polish native UA commercial regression: '+JSON.stringify(commercial));
  }
  if(commercialTarget&&slug!=='service-websites'){
    if(lang==='uk'&&uaExpansionSlugs.includes(slug)){
     const meta=await page.evaluate(()=>({desc:[...document.querySelectorAll('meta[name="description"]')].map(x=>x.content),canonical:document.querySelector('link[rel="canonical"]')?.href,alternates:[...document.querySelectorAll('link[rel="alternate"][hreflang]')].map(x=>x.hreflang),h1:document.querySelectorAll('h1').length}));
     if(meta.desc.length!==1||!meta.desc[0]||meta.h1!==1||meta.canonical!==HOST+'/'+slug+'/'||JSON.stringify(meta.alternates)!==JSON.stringify(['uk-UA',...(translatedRuExpansion.has(slug)?['ru']:[]),...(translatedGbExpansion.has(slug)?['en-GB']:[]),...(['crm-development','business-automation','ai-agents','chatbot-development'].includes(slug)?['pl-PL']:[]),...(['wordpress-development','crm-development','business-automation','ai-agents','chatbot-development'].includes(slug)?['de-DE','fr-FR','it-IT','es-ES','nl-NL']:[]),...(['wordpress-development','business-automation','ai-agents'].includes(slug)?['sv-SE']:[]),...(['wordpress-development','business-automation','crm-development','ai-agents'].includes(slug)?['da-DK']:[]),...(['wordpress-development','business-automation','crm-development','ai-agents'].includes(slug)?['fi-FI']:[]),...(['wordpress-development','business-automation','crm-development','ai-agents'].includes(slug)?['cs-CZ']:[]),...(['wordpress-development','business-automation','crm-development','ai-agents'].includes(slug)?['pt-PT','ro-RO','el-GR','hu-HU',...(slug==='wordpress-development'?['sk-SK']:[]),...(slug==='business-automation'?['hr-HR']:[]),...(['wordpress-development','business-automation'].includes(slug)?['bg-BG']:[])]:[])]))item.errors.push('UA expansion SEO metadata regression '+JSON.stringify(meta));
    }
    const hasPlan=['performance-max','analytics','service-websites'].includes(slug);
    if(commercial.route!==slug||!commercial.css||!commercial.hero||commercial.heroWidth<240||commercial.heroParts!==3||!commercial.geometry||
       !commercial.animations||JSON.stringify(commercial.families)!==JSON.stringify(premiumCommercialFamilies[slug])||commercial.tabs!==3||commercial.pause!==2||
       commercial.problems!==3||commercial.delivery!==3||commercial.faq!==(commercialTwoFaq.includes(slug)?2:3)||commercial.plan!==(hasPlan?3:0)||!commercial.result||!commercial.final||commercial.oldRelated!==0)
      item.errors.push('UA commercial premium content or visual regression: '+JSON.stringify(commercial));
    if(c.serviceMenuItems!==31||c.uaPremiumMenuGroups!==5||c.uaPremiumMenuParents!==5||!c.uaPremiumHeaderPhone)
      item.errors.push('UA commercial full navigation/contacts missing');
    if(['google-search-ads','performance-max','google-shopping','local-google-ads','google-remarketing'].includes(slug)){
      const adDesign=await page.evaluate(()=>{const p=document.querySelector('.puc-ads-campaign');const art=[...p?.querySelectorAll('svg.puc-motion')||[]];return {layout:p?.dataset.adsLayout,brief:p?.querySelectorAll('.ads-brief>div').length||0,fixes:p?.querySelectorAll('.ads-problem-fix p').length||0,work:!!p?.querySelector('.ads-work-board'),result:!!p?.querySelector('.ads-result'),root:!!p,css:!!document.querySelector('link[href*="premium-ads-campaign.css"]'),count:art.length,allNew:art.every(s=>s.dataset.mrseoAdsArt==='premium-v1'),overflow:document.documentElement.scrollWidth>innerWidth+4}});
      if(adDesign.layout!=='problem-solution-v2'||adDesign.brief!==3||adDesign.fixes!==3||!adDesign.work||!adDesign.result||!adDesign.root||!adDesign.css||!adDesign.allNew||adDesign.count!==(hasPlan?7:6)||adDesign.overflow)item.errors.push('UA paid campaign design '+JSON.stringify(adDesign));
      await page.locator('.puc-ads-campaign .pti-hero').screenshot({path:'shots/ua-'+slug+'-premium-hero-'+viewport.name+'.jpg',type:'jpeg',quality:82,animations:'disabled',timeout:45000}).catch(e=>item.errors.push('Ads hero screenshot: '+e.message));
      await page.locator('.puc-ads-campaign .psc-problems').screenshot({path:'shots/ua-'+slug+'-premium-problems-'+viewport.name+'.jpg',type:'jpeg',quality:82,animations:'disabled',timeout:45000}).catch(e=>item.errors.push('Ads problems screenshot: '+e.message));
    }
    if(commercial.hero&&commercial.tabs===3&&commercial.pause===2){
      const scene=page.locator('.puc-page .psc-hero-scene'),tabs=scene.locator('[data-puc-tab]'),button=scene.locator('.psc-pause');
      await tabs.nth(2).click();
      if(await scene.getAttribute('data-puc-phase')!=='2'||await tabs.nth(2).getAttribute('aria-pressed')!=='true'||(await scene.locator('[data-puc-index]').textContent()).trim()!=='03 / 03'||(await scene.locator('[data-puc-caption-text]').textContent()).trim()!==(await tabs.nth(2).getAttribute('data-puc-caption')))item.errors.push('UA commercial phase control failed');
      const lower=page.locator('.puc-page .psc-delivery svg.puc-motion'),lowerButton=page.locator('.puc-page .psc-lower-pause');
      await lower.scrollIntoViewIfNeeded();
      try{await page.waitForFunction(()=>{const s=document.querySelector('.puc-page .psc-delivery svg.puc-motion');return s&&!s.animationsPaused()},{},{timeout:5000})}catch(_){item.errors.push('UA commercial lower scene not playing')}
      if(viewport.name==='mobile'){
        const integrated=await lower.evaluate(s=>{const wrapper=s.closest('.psc-story-visual'),a=getComputedStyle(wrapper),b=getComputedStyle(s);return [a,b].every(x=>x.backgroundImage==='none'&&(x.backgroundColor==='rgba(0, 0, 0, 0)'||x.backgroundColor==='transparent'));});
        if(!integrated)item.errors.push('UA lower illustration has a separate background');
        await lower.screenshot({path:'shots/ua-'+slug+'-solution-mobile.jpg',type:'jpeg',quality:76});
        await auditUaScenePlayback(page,'.puc-page svg.puc-motion',item);
        await lower.scrollIntoViewIfNeeded();
      }
      const t=await lower.evaluate(s=>s.getCurrentTime());await page.waitForTimeout(180);
      if(await lower.evaluate(s=>s.getCurrentTime())<=t)item.errors.push('UA commercial lower timeline stationary');
      await lowerButton.evaluate(el=>el.click());
      if(await lowerButton.getAttribute('aria-pressed')!=='true'||await button.getAttribute('aria-pressed')!=='true'||!(await lower.evaluate(s=>s.animationsPaused())))item.errors.push('UA commercial page pause failed');
      await lowerButton.evaluate(el=>el.click());await page.emulateMedia({reducedMotion:'reduce'});
      try{await page.waitForFunction(()=>{const p=document.querySelector('.puc-page');return matchMedia('(prefers-reduced-motion: reduce)').matches&&[...p.querySelectorAll('svg.puc-motion')].every(s=>s.animationsPaused())&&[...p.querySelectorAll('.psc-pause')].every(b=>b.disabled)},{},{timeout:5000})}catch(_){item.errors.push('UA commercial reduced motion failed')}
      await page.emulateMedia({reducedMotion:'no-preference'});
      await page.evaluate(()=>window.scrollTo(0,0));
    }
  }else if(!commercialTarget&&!plMasterRef&&!localizedNativeService&&(commercial.route||commercial.css))item.errors.push('UA commercial redesign leaked to '+lang+'/'+slug);
  if(editorialTarget&&!['portfolio','horoshop'].includes(slug)){
    if(ed.route!==slug||!ed.css||JSON.stringify(ed.families)!==JSON.stringify(premiumEditorialFamilies[slug])||!ed.geometry||!ed.animations||ed.pause!==(slug==='privacy'?0:1)||(slug==='privacy'&&!ed.privacy)||(slug==='contact'&&!ed.contactForm)||(slug==='horoshop'&&ed.partner!==2)||(slug==='about'&&ed.experience!=='10')||(slug==='portfolio'&&ed.portfolioCards<5))
      item.errors.push('UA editorial native content or motion missing: '+JSON.stringify(ed));
    if(c.serviceMenuItems!==31||!c.uaPremiumHeaderPhone)item.errors.push('UA editorial menu/contacts missing');
    if(slug!=='privacy'&&ed.pause===1&&ed.families.length){
      const svg=page.locator('svg.pue-motion').last(),pause=page.locator('.pue-pause');
      await svg.scrollIntoViewIfNeeded();
      try{await page.waitForFunction(()=>{const s=[...document.querySelectorAll('svg.pue-motion')].at(-1);return s&&!s.animationsPaused()},{},{timeout:5000})}catch(_){item.errors.push('UA editorial lower motion not playing')}
      if(viewport.name==='mobile'){
        await svg.screenshot({path:'shots/'+lang+'-'+slug+'-lower-mobile.jpg',type:'jpeg',quality:76});
        await auditUaScenePlayback(page,'svg.pue-motion',item);
        await svg.scrollIntoViewIfNeeded();
      }
      const t=await svg.evaluate(s=>s.getCurrentTime());await page.waitForTimeout(180);
      if(await svg.evaluate(s=>s.getCurrentTime())<=t)item.errors.push('UA editorial timeline stationary');
      await pause.evaluate(el=>el.click());
      if(await pause.getAttribute('aria-pressed')!=='true'||!(await page.locator('svg.pue-motion').evaluateAll(ss=>ss.every(s=>s.animationsPaused()))))item.errors.push('UA editorial global pause failed');
      await pause.evaluate(el=>el.click());await page.emulateMedia({reducedMotion:'reduce'});
      try{await page.waitForFunction(()=>matchMedia('(prefers-reduced-motion: reduce)').matches&&[...document.querySelectorAll('svg.pue-motion')].every(s=>s.animationsPaused())&&document.querySelector('.pue-pause')?.disabled,{},{timeout:5000})}catch(_){item.errors.push('UA editorial reduced motion failed')}
      await page.emulateMedia({reducedMotion:'no-preference'});await page.evaluate(()=>window.scrollTo(0,0));
    }
  }else if(gbEditorialTarget){
    if(!ed.css||JSON.stringify(ed.families)!==JSON.stringify(premiumEditorialFamilies[slug])||!ed.geometry||!ed.animations||ed.pause!==1||(slug==='contact'&&!ed.contactForm)||c.serviceMenuItems!==39||!c.uaPremiumHeaderPhone)item.errors.push('UK editorial artwork, navigation or contact regression '+JSON.stringify(ed));
  }else if(plEditorialTarget||nativeEditorialTarget){
    if(ed.route!==slug||!ed.css||(slug==='privacy'?!ed.privacy:!ed.geometry||!ed.animations||ed.pause!==1||
       JSON.stringify(ed.families)!==JSON.stringify(premiumEditorialFamilies[slug]))||(slug==='contact'&&!ed.contactForm))
      item.errors.push('Native editorial regression '+JSON.stringify(ed));
  }else if(!editorialTarget&&(ed.route||ed.css||ed.families.length))item.errors.push('UA editorial redesign leaked to '+lang+'/'+slug);
  const clusterTarget=['uk','ru'].includes(lang)&&premiumSeoSlugs.includes(slug);
  const cluster=c.premiumSeoCluster;
  if(clusterTarget){
    const families={
     'local-seo':['local-map'],
     'ecommerce-seo':['commerce-shelves'],
     'service-business-seo':['service-intent'],
     'international-seo':['intl-market-network'],
     'seo-audit':['audit-crawler']
    }[slug];
    if(cluster.route!==slug||!cluster.css||!cluster.hero||cluster.heroWidth<240||!cluster.geometry||
       !cluster.animations||JSON.stringify(cluster.families)!==JSON.stringify(families)||cluster.tabs!==3||cluster.pause!==1||
       cluster.problems!==3||cluster.delivery!==3||cluster.faq!==5||!cluster.result||!cluster.final||cluster.lab!==0||cluster.audit!==0||cluster.proof)
       item.errors.push('UA premium SEO cluster missing content or scene: '+JSON.stringify(cluster));
    if(c.serviceMenuItems!==31||c.uaPremiumMenuGroups!==5||c.uaPremiumMenuParents!==5||!c.uaPremiumHeaderPhone)
       item.errors.push('SEO cluster native menu/contacts incomplete');
    {
      const ref=await page.evaluate(()=>{const root=document.querySelector('.psc-page[data-service-reference="v1"]');if(!root)return null;return {h1:root.querySelectorAll('h1').length,answers:root.querySelectorAll('.local-ref-answer').length,staticArt:root.querySelectorAll('.local-ref-mini svg.local-reference-static').length,staticMotion:root.querySelectorAll('.local-ref-mini animate,.local-ref-mini animateMotion,.local-ref-mini animateTransform').length,work:root.querySelectorAll('.local-ref-work-card').length,terms:!!root.querySelector('.local-ref-terms'),cta:!!root.querySelector('.local-ref-final-action a[href$="/contact/"]'),font:parseFloat(getComputedStyle(root.querySelector('.local-ref-answer p')).fontSize),overflow:document.documentElement.scrollWidth>innerWidth+4}});
      if(!ref||ref.h1!==1||ref.answers!==3||ref.staticArt!==3||ref.staticMotion!==0||ref.work!==3||!ref.terms||!ref.cta||ref.font<17||ref.overflow)item.errors.push('SEO marketing reference '+JSON.stringify(ref));
      const hero=page.locator('.psc-hero-scene'),art=hero.locator('svg.psc-motion');
      if(cluster.hero&&cluster.tabs===3&&cluster.pause===1){
       await art.scrollIntoViewIfNeeded();await hero.locator('[data-psc-tab="2"]').click();
       if(await hero.getAttribute('data-psc-phase')!=='2')item.errors.push('SEO reference hero phase failed');
       await page.emulateMedia({reducedMotion:'reduce'});
       try{await page.waitForFunction(()=>document.querySelector('.psc-hero-stage svg.psc-motion').animationsPaused(),{},{timeout:5000})}catch(_){item.errors.push('SEO reference reduced motion failed')}
       await page.emulateMedia({reducedMotion:'no-preference'});
       await page.evaluate(()=>window.scrollTo(0,0));
      }
    }
  }else if(!['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&(cluster.route||cluster.css))item.errors.push('UA premium SEO cluster leaked to '+lang+'/'+slug);
  const premiumTarget=lang==='uk'&&['seo','google-ads','web-development'].includes(slug);
  const pi=c.premiumInterior;
  const ruHub=lang==='ru'&&Object.hasOwn(categoryHubs,slug);
   if(!premiumTarget&&!clusterTarget&&!commercialTarget&&!ruHub&&!plMasterRef&&!plHub&&!nativeHub&&!localizedNativeService&&(pi.route||pi.style))item.errors.push('Premium UA interior leaked onto '+lang+'/'+slug);
  // Current approved five category hubs use orbit navigation, not retired stage illustrations.
  if((lang==='uk'||lang==='ru')&&Object.hasOwn(categoryHubs,slug)){
   const [group,count]=categoryHubs[slug];
   const hub=await page.evaluate(({group,count})=>{
    const hero=document.querySelector('.category-home .pt-home'),catalog=document.querySelector('.category-catalog');
    const shown=e=>{if(!e)return false;const r=e.getBoundingClientRect();return r.width>0&&r.height>0&&r.left>=-3&&r.right<=innerWidth+3&&getComputedStyle(e).visibility!=='hidden';};
    const links=(root,selector)=>[...root?.querySelectorAll(selector)||[]].map(a=>({path:new URL(a.href).pathname,label:(a.querySelector('.pt-node-label')||a.closest('.category-tile')?.querySelector('h3')||a).textContent.trim()}));
    const menu=links(document.querySelector('[data-catalog-group="'+group+'"]'),'.mrseo-catalog-link');
    const satellites=links(hero,'.pt-node[href]'),cards=links(catalog,'.category-tile a[href]');
    const globe=hero?.querySelector('.pt-globe');
    const image=globe?.querySelector('img');
    const stages=[...document.querySelectorAll('[data-ua-stage]')].map(e=>e.dataset.uaStage);
    const answers=[...document.querySelectorAll('[data-ua-stage="problems"] :is(.seo-problem-answer,.service-problem-answer,.ua-paired-answer,.ua-api-row>.pti-solution)>p')];
    return {hero:shown(hero),planet:shown(globe),texture:!!image?.getAttribute('src'),canvas:!!globe?.querySelector('canvas'),planetName:globe?.querySelector('.category-planet-name')?.textContent.trim(),pause:!!hero?.querySelector('.pt-rotate'),engine:!!document.querySelector('script[src*="category-orbit-engine.js"]'),css:!!document.querySelector('link[href*="category-home.css"]'),menu,satellites,cards,fit:[...hero?.querySelectorAll('.pt-node')||[],...catalog?.querySelectorAll('.category-tile')||[]].every(shown),stages,answers:answers.length,visibleAnswers:answers.filter(e=>shown(e)&&e.textContent.trim().length>20&&parseFloat(getComputedStyle(e).fontSize)>=17.9).length,cta:!!document.querySelector('[data-ua-stage="cta"] a[href$="/contact/"]'),partner:hero?.querySelectorAll('.category-partner img').length||0};
   },{group,count});
   const order=['hero','problems','approach','catalog','work','result','terms','faq','cta'];
   if(!hub.hero||!hub.planet||!hub.texture||!hub.canvas||!hub.planetName||hub.pause||!hub.engine||!hub.css||!hub.fit||hub.menu.length!==count||JSON.stringify(hub.menu)!==JSON.stringify(hub.satellites)||JSON.stringify(hub.menu)!==JSON.stringify(hub.cards)||JSON.stringify(hub.stages)!==JSON.stringify(order)||hub.answers!==3||hub.visibleAnswers!==3||!hub.cta||(slug==='horoshop'&&hub.partner!==2))item.errors.push('Approved category orbit regression '+JSON.stringify(hub));
   await page.emulateMedia({reducedMotion:'reduce'});
   await page.waitForFunction(()=>document.querySelector('.category-home .pt-orbit')?.dataset.orbitMotion==='reduced',undefined,{timeout:4000}).catch(()=>item.errors.push('Category orbit reduced motion failed'));
   await page.emulateMedia({reducedMotion:'no-preference'});
  }
  if(!c.title||c.title.length<(coreShard?8:12))item.errors.push('Missing document title');
  if(c.htmlLang.toLowerCase().split('-')[0]!==lang)item.errors.push('Wrong html lang '+c.htmlLang);
  if(c.h1!==1)item.errors.push('H1 count '+c.h1);
  if(c.canonical.length!==1||c.canonical[0]!==exactPath)item.errors.push('Canonical '+JSON.stringify(c.canonical));
  if(!robotsMatchRelease(c.robots+' '+(response.headers()['x-robots-tag']||'')))item.errors.push('Robots directives do not match release');
  if(c.internalWidth>c.clientWidth+4)item.errors.push('Horizontal overflow '+c.internalWidth+' > '+c.clientWidth);
  if(c.retiredMenuLink||JSON.stringify(c.menuLanguages)!==JSON.stringify(headerLanguages))item.errors.push('Header language options '+c.menuLanguages.join(', '));
  if(lang!=='uk'&&/Написати|Зателефонувати/.test(c.contactBarText))item.errors.push('Ukrainian contact controls leaked into '+lang+' locale');
  if(c.serviceMenuItems<(lang==='uk'?31:(['ru','en'].includes(lang)?25:4)))
    item.errors.push('Shared mega menu has too few real working links: '+c.serviceMenuItems);
  if(lang==='uk'&&uaNewSlugs.includes(slug)&&!clusterTarget&&!commercialTarget){
    const u=c.uaNewPages;
    if(!u.page||!u.scene||!u.css||u.pains!==3||u.faq!==3||u.unwantedRelated!==0||!u.geometry)
      item.errors.push('Ukrainian new service route/geometry missing: '+JSON.stringify(u));
  }
  if(lang==='ru'&&ruNewSlugs.includes(slug)&&!clusterTarget&&!commercialTarget){
    const u=c.uaNewPages;
    if(!u.page||!u.scene||!u.css||!c.ruNewStyles||!c.ruSceneRussian||!c.ruNewCall||
       u.pains!==3||u.faq!==3||u.unwantedRelated!==0||!u.geometry)
      item.errors.push('Russian scene/copy/geometry failed '+slug+': '+JSON.stringify(u));
  }
  if(!['uk','ru','en'].includes(lang)&&(c.uaNewPages.page||c.uaNewPages.css))
    item.errors.push('UA/RU/UK-only new service page leaked to '+lang);
  if(lang==='en'&&slug!==''&&slug!=='privacy'&&!c.enGbStyles)
    item.errors.push('UK premium interior stylesheet missing');
  if(lang!=='en'&&(c.enGbStyles||c.enGbScenesCss||c.enGbPages.native||c.enGbPages.nativeStyles))
    item.errors.push('UK-only interior stylesheet leaked to '+lang);
  if(lang==='en'&&enGbNewSlugs.includes(slug)){
    const u=c.enGbPages;
    if(!u.newPage||!u.actualUK||!u.heroGeometry||!u.contact||!c.enGbScenesCss||!u.native||!u.nativeStyles||!u.workStyled||
       u.pains!==3||u.outcomes!==3||u.faq!==3)
      item.errors.push('UK service/scene/copy failed '+slug+': '+JSON.stringify(u));
  }
  if(lang==='en'&&enGbExisting.includes(slug)){
    const u=c.enGbPages;
    if(!u.existing||!u.oldScene||!u.contact||u.unnecessary!==0||!u.native||!u.nativeStyles||!u.workStyled||
       u.pains!==3||u.outcomes!==(['seo','google-ads','online-shop-development','website-design'].includes(slug)?4:3)||u.faq!==3)
      item.errors.push('UK compact commercial page failed '+slug+': '+JSON.stringify(u));
  }
  if(lang!=='ru'&&c.ruNewStyles)
    item.errors.push('Russian scene stylesheet leaked to '+lang);
  if(lang==='ru' && slug!=='' && slug!=='privacy' && !c.ruMotionStyles)
    item.errors.push('RU premium motion stylesheet absent on interior: '+slug);
  if(lang!=='ru' && c.ruMotionStyles)
    item.errors.push('RU premium motion stylesheet leaked to '+lang);
  if(lang==='ru' && slug==='analytics' &&
    (!c.ruAnalyticsPanel.includes('РАСХОДЫ')||!c.ruAnalyticsCheck.includes('Заказы')||
      c.ruAnalyticsPanel.includes('GA4')))
    item.errors.push('RU marketing analytics illustration still shows technical-only GA4 flow');
  if(lang==='uk'&&['merchant-center'].includes(slug)&&!commercialTarget){
    const unrelated=await page.locator('.ns-related').count();
    if(unrelated!==0)item.errors.push('Redundant Ukrainian related-services panel still visible');

    const compact=await page.locator('.ns-page--compact').count();
    const issues=await page.locator('.ns-page--compact .ukseo-problem-card').count();
    const outcomes=await page.locator('.ns-page--compact .ukseo-delivery-list>div').count();
    const repeated=await page.locator('.ns-page--compact .ukseo-decision,.ns-page--compact .ukseo-work,.ns-page--compact .ukseo-proof').count();
    const compactStyle=await page.locator('link[href*="ua-services-compact.css"]').count();
    if(compact!==1||issues!==3||outcomes!==3||repeated!==0||compactStyle!==1)
      item.errors.push('UA compact existing service regression: '+JSON.stringify({compact,issues,outcomes,repeated,compactStyle}));
  }
  if(!c.sharedHeader||!c.sharedFooter)item.errors.push('Global header or footer missing');
  if(lang==='ru'&&!ruHub&&!commercialTarget&&!clusterTarget&&ruPilotSlugs.includes(slug)){
    const q=c.ruCompact;
    if(!q||!q.css||q.core!==ruCoreSlugs.includes(slug)||q.micro!==ruSpecialistSlugs.includes(slug)||
       q.problems!==3||q.outcomes!==3||q.faq<2||q.scenes!==1||q.redundant!==0||!q.contact)
      item.errors.push('RU compact service regression '+slug+': '+JSON.stringify(q));
    if(!c.footerLabels.includes('Аналитика')||!c.footerLabels.includes('SEO-аудит')||
       c.footerLabels.includes('Analytics')||c.footerLabels.includes('Technical SEO'))
      item.errors.push('RU footer navigation has untranslated service labels');
  }
  if(lang!=='ru'&&c.ruCompact.css)
    item.errors.push('RU compact CSS leaked to '+lang);
  if(!c.privacyLink)item.errors.push('Privacy link missing');
  if(slug!=='privacy'&&!c.hero)item.errors.push('Hero missing');
  if(slug===''&&(!c.orbitMaster||!c.core||(['uk','ru','en','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)?c.satellites!==5:coreShard?(c.satellites<6||c.satellites>8):(c.satellites!==7))||!c.coreDimensions?.w))item.errors.push('Shared orbit master/satellites missing');
  if(slug===''&&!c.orbitCanvas&&!c.orbitStaticTexture)item.errors.push('No real 3D globe or Earth texture fallback');
  if(slug===''){
    // Regression guard: all 20 locale homepages must physically reach both
    // viewport edges, not merely use the same template within a narrow wrapper.
    const edge=c.heroEdge;
    if(!edge||Math.abs(edge.left)>2||edge.right<c.viewport-2||edge.width<c.viewport-3)
      item.errors.push('Homepage has visible side gutters: '+JSON.stringify(edge)+' viewport='+c.viewport);
    const panel=c.heroPanel;
    if(!panel||!['transparent','rgba(0, 0, 0, 0)'].includes(panel.background)||
       panel.radius!=='0px'||panel.shadow!=='none'||(!['uk','ru','en','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&panel.overflow!=='visible'))
      item.errors.push('Homepage has inherited dark rounded 1700px panel: '+JSON.stringify(panel));
  }
  if(slug===''&&(!c.orbitStylesheet||!c.sharedHomepageVisual))item.errors.push('Not using the exact approved shared 3D homepage visual');
  if(slug===''&&!coreShard&&c.legacyEuStylesheet)item.errors.push('EU landing stylesheet leaked onto unified homepage');
  if(slug!==''&&!coreShard&&!['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&slug!=='privacy'&&!c.legacyEuStylesheet)item.errors.push('EU interior page styling missing');
  if(slug===''&&!['uk','ru','en','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&!c.clientBand)item.errors.push('Homepage public client band missing');
  if(['uk','ru','en'].includes(lang)&&slug===''){
    if(c.clientBand||!c.uaPremiumHome||!c.uaPremiumStyles||!c.uaCinematic||c.uaCinematicLinks!==(lang==='en'?39:31)||c.uaCinematicVisuals!==5||!c.uaCinematicScripts||!c.uaCinematicButtons||!c.uaCinematicReference||c.uaPremiumMenuGroups!==5||c.uaPremiumMenuParents!==5||c.serviceMenuItems!==(lang==='en'?39:31)||!c.uaPremiumHeaderPhone||c.uaPremiumMenuFont<15||!c.orbitStaticTexture||!c.sharedHomepageVisual||!c.uaPremiumControls||!c.uaPremiumResolution)
      item.errors.push('Approved UA Premium home regression: '+JSON.stringify(c));
  }else if(['pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&slug===''){
    if(c.clientBand||!c.uaPremiumHome||!c.uaPremiumStyles||!c.uaCinematic||c.uaCinematicVisuals!==5||!c.uaCinematicScripts||c.serviceMenuItems!==(({de:43,fr:44,it:46,es:49,nl:45,sv:39,da:40,fi:40,cs:40,pt:40,ro:40,el:40,hu:40,sk:27,hr:25,bg:26,pl:29}[lang]))||
       c.uaPremiumMenuGroups!==5||c.uaPremiumMenuParents!==5||!c.uaPremiumHeaderPhone||!c.orbitStaticTexture||!c.uaPremiumControls||!c.uaPremiumResolution)
      item.errors.push('Localized premium homepage, service catalogue or Earth regression');
  }else if(c.uaPremiumHome||(!nativeHub&&c.uaPremiumStyles&&!((['uk','ru'].includes(lang)&&Object.hasOwn(categoryHubs,slug))||(lang==='en'&&Object.hasOwn(gbCategoryHubs,slug))||(lang==='pl'&&['seo','google-ads','web-development','tworzenie-stron-internetowych','tworzenie-sklepow-internetowych'].includes(slug)))))item.errors.push('UA premium homepage leaked into '+lang+'/'+slug);
  if(lang==='en'&&Object.hasOwn(gbCategoryHubs,slug)){
    const [group,count]=gbCategoryHubs[slug];
    const hub=await page.evaluate(group=>{const root=document.querySelector('.category-home'),catalog=document.querySelector('.category-catalog'),menu=document.querySelector('[data-en-gb-mega] [data-catalog-group="'+group+'"]');const links=(el,sel)=>[...el?.querySelectorAll(sel)||[]].map(a=>new URL(a.href).pathname).sort();return {planet:!!root?.querySelector('.pt-globe img'),canvas:!!root?.querySelector('.pt-globe canvas'),engine:!!document.querySelector('script[src*="category-orbit-engine.js"]'),css:!!document.querySelector('link[href*="ru-category-home.css"]'),nodes:links(root,'.pt-node[href]'),tiles:links(catalog,'.category-tile a[href]'),menu:links(menu,'.mrseo-catalog-link[href]'),partner:!!root?.querySelector('.category-partner')};},group);
    if(!c.uaPremiumStyles||!hub.planet||!hub.canvas||!hub.engine||!hub.css||hub.partner||hub.nodes.length!==count||new Set(hub.nodes).size!==count||!hub.nodes.every(p=>p.startsWith('/en/'))||JSON.stringify(hub.nodes)!==JSON.stringify(hub.tiles)||JSON.stringify(hub.nodes)!==JSON.stringify(hub.menu))item.errors.push('UK category orbit/menu parity '+JSON.stringify(hub));
  }
  if(!coreShard&&!['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&['seo','google-ads','web-development'].includes(slug)&&c.marketOffers!==3)item.errors.push('Market offer cards '+c.marketOffers);
  if(!coreShard&&sceneSlugs.includes(slug)){
    const hasScene=['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)?(nativeHub||localizedNativeService)&&!!await page.locator('main .psc-hero-stage svg, main .pt-globe canvas, main .udv-premium-hero-image').count():c.bespokeHeroArt&&c.bespokeHeroStyles;
    if(!hasScene)item.errors.push('Service-specific illustration or stylesheet missing: '+slug);
  }
  if(slug==='portfolio'&&(['uk','ru','en','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)?c.portfolioCards!==0:c.portfolioCards<5))item.errors.push('Portfolio disclosure regression '+c.portfolioCards);
  if(lang==='uk'&&uaFinalSlugs.includes(slug)&&slug!=='portfolio'&&!clusterTarget&&!commercialTarget){
    const v=c.uaFinalScenes;
    const services=['seo-audit','performance-max'].includes(slug);
    if(!v||!v.stylesheet||v.count!==1||v.headings.some(h=>!h)||
        !v.geometry||!v.formIntact||(services&&(!v.serviceStyles||v.cards!==0||v.planSteps!==3||!v.ordered)))
      item.errors.push('UA final interiors missing/inaccessible/out of viewport: '+JSON.stringify(v));
  }
  if(gbEditorialTarget&&(!c.uaFinalScenes.stylesheet||!c.uaFinalScenes.formIntact))item.errors.push('UK final interior stylesheet or form regression');
  if(lang!=='uk'&&!gbEditorialTarget&&!plEditorialTarget&&!nativeEditorialTarget&&!(['pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&slug==='portfolio')&&!(lang==='ru'&&['about','contact','seo-audit','performance-max'].includes(slug))&&!c.uaFinalScenes.noLeak)
    item.errors.push('UA final interior assets or content leaked into '+lang);
  if(lang==='uk'&&['analytics','service-websites'].includes(slug)&&!commercialTarget){
    const v=c.uaFourScenes;
    if(!v||!v.style||v.count!==1||v.journeys!==0||v.planSteps!==3||
        !v.correctOrder||!v.geometry||v.headings.some(h=>!h))
      item.errors.push('UA four-service illustrated section missing/overflows: '+JSON.stringify(v));
  }
  if(lang!=='uk'&&!(lang==='ru'&&['seo-audit','performance-max','service-websites'].includes(slug))&&c.uaFourScenes.leak)
    item.errors.push('UA-only four-service scenes leaked into '+lang);
  if(lang==='uk'&&['google-ads','web-development'].includes(slug)){
    const v=c.uaCommercialVisuals;
    if(!v||!v.style||v.sections!==1||!v.properOrder||!v.goodGeometry||v.headings.length!==1)
      item.errors.push('UA commercial story missing or out of viewport: '+JSON.stringify(v));
  }
  if(lang!=='uk'&&!ruHub&&!plHub&&!nativeHub&&['google-ads','web-development'].includes(slug)&&
     (!c.uaCommercialVisuals.hiddenOnForeign||c.uaCommercialVisuals.style))
    item.errors.push('UA-only illustrations leaked onto foreign market page');
  if(['uk','ru'].includes(lang)&&slug==='google-ads'){
   const pricing=await page.evaluate(()=>({section:!!document.querySelector('#ukads-pricing'),text:document.querySelector('#ukads-pricing')?.textContent.trim(),answers:document.querySelectorAll('.service-problem-answer p').length,result:!!document.querySelector('.service-deliverable'),css:!!document.querySelector('link[href*="service-standard.css"]')}));
   if(!pricing.section||!pricing.text||pricing.answers!==3||!pricing.result||!pricing.css)item.errors.push('Google Ads approved pricing/work structure '+JSON.stringify(pricing));
  }
  if(lang==='pl'&&slug==='google-ads'&&(!c.uaAdsPricing.heading||!c.uaAdsPricing.pricesCorrect))item.errors.push('Polish Ads scope or pricing');
  if(!(['uk','ru','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&slug==='google-ads')&&!c.uaAdsPricing.noLeak)
    item.errors.push('Ukrainian Google Ads pricing leaked onto other pages');
  if(lang==='uk'&&slug==='ecommerce-seo'){
    const lab=await page.locator('#ukcommerce-lab .local-ref-work-card').count();
    if(lab!==3||c.uaFourScenes.count!==0||c.uaFourScenes.style)
      item.errors.push('Compact ecommerce work groups or redundant scenes failed: groups='+lab);
  }
  if(!coreShard&&slug==='contact'&&(['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)?!c.uaContactValid:(c.form!==lang||!c.nonce)))item.errors.push('Contact form language or nonce missing');
  if(!coreShard&&!['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)&&slug==='contact'&&(!c.contactHeroForm||!c.contactPrivacyNotice||c.contactDecorativeScene))
    item.errors.push('Shared first-screen contact form/privacy notice or absent decorative scene regression');
  if(slug!=='privacy'&&!c.portfolio)item.errors.push('Proof/portfolio link missing');
  if((lang==='uk'&&['seo','google-ads','web-development',...premiumSeoSlugs,...premiumCommercialSlugs,...premiumEditorialSlugs,...uaFourSlugs,...uaFinalSlugs,'local-seo','landing-pages','store-conversion','website-speed-security'].includes(slug)) || (lang==='ru'&&ruNewSlugs.includes(slug)) || (lang==='en'&&enGbNewSlugs.includes(slug)) || (viewport.name==='wide'&&slug==='') || viewport.name==='mobile' || (viewport.name==='narrow'&&['','contact'].includes(slug))){
   await page.screenshot({path:'shots/eu-'+lang+'-'+(slug||'home')+'-'+viewport.name+'.jpg',type:'jpeg',quality:75,fullPage:lang==='uk'&&['seo','google-ads','web-development',...premiumSeoSlugs,...premiumCommercialSlugs,...premiumEditorialSlugs,...uaFourSlugs,'seo-audit','performance-max','about','contact','local-seo','landing-pages','store-conversion','website-speed-security'].includes(slug)});
  }
  // Screenshot the actual six-card section, not just the Earth first viewport.
  if(['uk','ru'].includes(lang)&&slug===''&&['desktop','mobile','narrow'].includes(viewport.name)){
   const gallery=page.locator('.pt-ua-home .hsix');
   await gallery.screenshot({path:'shots/eu-'+lang+'-six-services-'+viewport.name+'.jpg',type:'jpeg',quality:80,timeout:20000})
    .catch(e=>item.errors.push('UA five-card visual capture failed: '+e.message));
   // Explicitly prove five UI animations run: static screenshots alone cannot.
   try{
    await page.emulateMedia({reducedMotion:'no-preference'});
    await page.locator('.pt-ua-home .hsix-card--ads .hsix-chart').scrollIntoViewIfNeeded();
    await page.waitForFunction(()=>!document.querySelector('.pt-ua-home .hsix')?.classList.contains('hsix-motion-off'),null,{timeout:6000});
    const motion=await page.evaluate(()=>{
     const selectors={
      seo:'.hsix-card--seo .hsix-serp--second .hsix-line--pale',
      ads:'.hsix-card--ads .hsix-chart path:nth-child(2)',
      horoshop:'.hsix-card--horoshop .hsix-shop-list>div',
      sites:'.hsix-card--sites .hsix-device--phone',
      dev:'.hsix-card--dev .hsix-code span:nth-child(3)'
     };
     return Object.fromEntries(Object.entries(selectors).map(([name,selector])=>{
      const node=document.querySelector('.pt-ua-home '+selector);
      return [name,node?.getAnimations().some(a=>a.playState==='running')||false];
     }));
    });
    if(Object.values(motion).some(active=>!active))item.errors.push('UA service scene animation is not running: '+JSON.stringify(motion));
    await page.emulateMedia({reducedMotion:'reduce'});
    await page.waitForFunction(()=>document.querySelector('.pt-ua-home .hsix')?.classList.contains('hsix-motion-off'),null,{timeout:6000});
    const reduced=await page.evaluate(()=>getComputedStyle(document.querySelector('.pt-ua-home .hsix-card--ads .hsix-chart path:nth-child(2)')).animationName);
    if(reduced!=='none')item.errors.push('UA reduced-motion should disable all scene animations');
    await page.emulateMedia({reducedMotion:'no-preference'});
   }catch(e){item.errors.push('UA service scene animation QA: '+e.message)}
   // Verify actual click-to-reveal behavior, keyboard accessibility and mobile layout.
   const accordions=page.locator('.pt-ua-home .hsix-subservices');
   try{
    const first=accordions.first();
    await first.locator('summary').click({timeout:10000});
    if(!(await first.evaluate(node=>node.open)))item.errors.push('UA subservice accordion failed to open');
    const firstLinks=first.locator('.hsix-subgroup a[href]');
    if(await firstLinks.count()!==5)item.errors.push('UA SEO submenu should expose exactly 5 links');
    if(!(await firstLinks.first().isVisible()))item.errors.push('UA subservice links not visible when expanded');
    const second=accordions.nth(1);
    await second.locator('summary').click({timeout:10000});
    if(!(await second.evaluate(node=>node.open)))item.errors.push('UA second accordion failed to open');
    if(await first.evaluate(node=>node.open))item.errors.push('UA other accordion did not close');
    if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth+4))item.errors.push('UA accordion horizontal overflow');
    await gallery.screenshot({path:'shots/eu-'+lang+'-subservices-'+viewport.name+'.jpg',type:'jpeg',quality:80,timeout:20000});
    await second.locator('summary').click({timeout:10000});
   }catch(e){item.errors.push('UA accordion interaction: '+e.message)}

  }
  // Independent screenshots of middle and footer; Chromium fullPage can repeat
  // the top on long pages. Cover five distinct RU service scene families.
  if(lang==='ru'&&ruNewSlugs.includes(slug)&&viewport.name==='mobile'&&
     ['landing-pages','local-seo','google-ads-audit','store-conversion','website-maintenance'].includes(slug)){
    const h=await page.evaluate(()=>Math.max(document.body.scrollHeight,document.documentElement.scrollHeight));
    const maxY=Math.max(0,h-viewport.height);
    const positions=[Math.round(maxY*.56),maxY];
    let prior=-1;
    for(let i=0;i<positions.length;i++){
      const y=positions[i];
      if(y===prior)continue;
      prior=y;
      await page.evaluate(pos=>window.scrollTo(0,pos),y);
      await page.waitForTimeout(130);
      await page.screenshot({path:'shots/ru-'+slug+'-mobile-section-'+(i+1)+'.jpg',type:'jpeg',quality:76,fullPage:false});
    }
    await page.evaluate(()=>window.scrollTo(0,0));
  }
  if(lang==='uk'&&slug==='portfolio'){
    await page.locator('.mx-art').screenshot({path:'shots/ua-portfolio-visual-'+viewport.name+'.jpg',type:'jpeg',quality:76}).catch(e=>item.errors.push('Portfolio illustration screenshot failed: '+e.message));
  }
  if(lang==='uk'){
   // Validate the approved catalogue; exact inventory and interaction checks also follow below.
   const nav=await page.evaluate(()=>{const root=document.querySelector('.mrseo-ua-mega-header');const menu=root?.querySelector('[data-ua-mega]');const links=[...menu?.querySelectorAll('a.mrseo-catalog-parent[href],a.mrseo-catalog-link[href]')||[]];return {root:!!root,menu:!!menu,links:links.length,badLinks:links.filter(a=>new URL(a.href).origin!==location.origin||!a.textContent.trim()).length,oldMenu:!!document.querySelector('.mrseo-simple-nav--direct')};});
   if(!nav.root||!nav.menu||nav.links!==36||nav.badLinks||nav.oldMenu)item.errors.push('UA catalogue internal navigation '+JSON.stringify(nav));
  }
  if(lang==='uk'){
   const cat=await page.evaluate(()=>{const h=document.querySelector('.mrseo-ua-mega-header'),m=h?.querySelector('[data-ua-mega]');return {groups:[...m?.querySelectorAll('[data-catalog-group]')||[]].map(x=>x.dataset.catalogGroup),parents:m?.querySelectorAll('a.mrseo-catalog-parent[href]').length,links:m?.querySelectorAll('a.mrseo-catalog-link[href]').length,excluded:[...m?.querySelectorAll('a.mrseo-catalog-link[href]')||[]].map(a=>new URL(a.href).pathname).filter(p=>['/google-remarketing/','/horoshop/ga4/','/website-redesign/'].includes(p)),seo:[...m?.querySelectorAll('[data-catalog-group="seo"] .mrseo-catalog-link')||[]].map(a=>new URL(a.href).pathname),horoshop:[...m?.querySelectorAll('[data-catalog-group="horoshop"] .mrseo-catalog-link')||[]].map(a=>new URL(a.href).pathname),dev:m?.querySelectorAll('[data-catalog-group="dev"] .mrseo-catalog-link').length,mobile:[...m?.querySelectorAll('[data-catalog-group="dev"] .mrseo-catalog-link')||[]].map(a=>new URL(a.href).pathname).filter(p=>['/mobile-app-development/','/ecommerce-mobile-apps/','/corporate-mobile-apps/','/pwa-development/'].includes(p)),top:[...h?.querySelectorAll('.nav-links>a')||[]].map(a=>a.textContent.trim()),trigger:h?.querySelectorAll('.services-menu-toggle').length,phone:!!h?.querySelector('a[href^="tel:"]'),languages:h?.querySelectorAll('.mrseo-language-options a').length};});
   if(JSON.stringify(cat.groups)!==JSON.stringify(['seo','ads','horoshop','sites','dev'])||cat.parents!==5||cat.links!==31||cat.excluded.length!==0||cat.dev!==14||JSON.stringify(cat.mobile)!==JSON.stringify(['/mobile-app-development/','/ecommerce-mobile-apps/','/corporate-mobile-apps/','/pwa-development/'])||JSON.stringify(cat.seo)!==JSON.stringify(['/local-seo/','/ecommerce-seo/','/service-business-seo/','/international-seo/','/seo-audit/'])||JSON.stringify(cat.horoshop)!==JSON.stringify(['/horoshop/seo/','/horoshop/audit/','/horoshop/ads/','/horoshop/feeds/'])||JSON.stringify(cat.top)!==JSON.stringify(['Вартість','Наш досвід','Про нас','Контакти'])||cat.trigger!==1||!cat.phone||cat.languages!==headerLanguages.length)item.errors.push('UA catalogue inventory '+JSON.stringify(cat));
  }
  if(lang==='uk'&&slug===''&&viewport.name==='wide'){
   const trigger=page.locator('.mrseo-ua-mega-header .services-menu-toggle');
   await trigger.hover();
   const panel=page.locator('.mrseo-ua-mega-header .nav-submenu');
   if(!await panel.isVisible()||await trigger.getAttribute('aria-expanded')!=='true')item.errors.push('UA hover menu failed');
   const geo=await panel.evaluate(el=>{const r=el.getBoundingClientRect();const a=el.querySelector('.mrseo-catalog-link');return {left:r.left,right:r.right,width:r.width,vw:innerWidth,top:r.top,height:r.height,font:parseFloat(getComputedStyle(a).fontSize)}});
   if(geo.left<-2||geo.right>geo.vw+2||geo.width<geo.vw-4||geo.font<17.9||geo.height<=0)item.errors.push('UA catalogue geometry '+JSON.stringify(geo));
   const styleQA=await panel.evaluate(el=>{const cards=[...el.querySelectorAll('.mrseo-catalog-group')],headers=cards.map(c=>c.querySelector('.mrseo-catalog-parent')),cta=el.querySelector('.mrseo-catalog-footer>a');return {cards:cards.every(c=>parseFloat(getComputedStyle(c).borderTopWidth)>=1&&parseFloat(getComputedStyle(c).borderTopLeftRadius)>=10),left:headers.every(h=>{const t=h.querySelector('.mrseo-catalog-title').getBoundingClientRect(),i=h.querySelector('.mrseo-catalog-icon').getBoundingClientRect();return t.left>=i.right&&t.left-i.right<20}),icons:el.querySelectorAll('.mrseo-catalog-icon').length,dev:el.querySelectorAll('.mrseo-catalog-group--dev .mrseo-catalog-subgroup').length,cta:cta.getBoundingClientRect().width<260}});if(!styleQA.cards||!styleQA.left||styleQA.icons!==5||styleQA.dev!==4||!styleQA.cta)item.errors.push('Approved menu card design '+JSON.stringify(styleQA));
   await page.screenshot({path:'shots/ua-catalog-menu-wide.jpg',type:'jpeg',quality:82,fullPage:false});
   await page.keyboard.press('Escape');
   if(await panel.isVisible())item.errors.push('UA catalogue Escape failed');
  }
  if(slug===''&&viewport.name==='narrow'){
   // Shared UA/RU mobile menu must be usable in every new language.
   const menu=page.locator('header.site-header .menu-toggle');
   item.stage='open main menu';
   await menu.click({timeout:4000});
   if(await menu.getAttribute('aria-expanded')!=='true')
      item.errors.push('Global mobile menu cannot open');
   if(['uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)){
    const services=page.locator('.mrseo-ua-mega-header .services-menu-toggle');await services.click({timeout:4000});
    const panel=page.locator('.mrseo-ua-mega-header .nav-submenu');
    if(!await panel.isVisible()||await services.getAttribute('aria-expanded')!=='true')item.errors.push('Native mobile catalogue cannot open');
    const box=await panel.evaluate(el=>{const r=el.getBoundingClientRect();return {left:r.left,right:r.right,width:r.width,vw:innerWidth,links:el.querySelectorAll('a.mrseo-catalog-link').length}});
    if(box.left<-3||box.right>box.vw+3||box.width<200||box.links!==(({de:43,fr:44,it:46,es:49,nl:45,sv:39,da:40,fi:40,cs:40,pt:40,ro:40,el:40,hu:40,sk:27,hr:25,bg:26,pl:29,uk:31}[lang])))item.errors.push('Native mobile catalogue geometry '+JSON.stringify(box));
   }else{
    const services=page.locator('header.site-header .services-menu-toggle');
    item.stage='open service menu';await services.click({timeout:4000});
    if(await services.getAttribute('aria-expanded')!=='true')item.errors.push('Shared service dropdown cannot open');
    const good=await page.locator('.mrseo-mega-grid').evaluate(el=>{const r=el.getBoundingClientRect();return r.width>200&&r.left>=-6&&r.right<=innerWidth+6;});
    if(!good)item.errors.push('Premium services menu overflows 360px viewport');
   }
   await page.screenshot({path:'shots/eu-'+lang+'-shared-mobile-menu.jpg',type:'jpeg',quality:75,fullPage:false});
   item.stage='close service/menu';
   await page.keyboard.press('Escape');
   await menu.click({timeout:4000});
   item.stage='language dropdown';
   const sel=page.locator('header.site-header .mrseo-language-trigger');
   await sel.focus();
   await page.keyboard.press('Enter');
   await page.waitForTimeout(150);
   const visible=await page.locator('header.site-header .mrseo-language-options').evaluate(x=>{
    const r=x.getBoundingClientRect();return r.width>180&&r.left>=-2&&r.right<=innerWidth+2&&r.top<innerHeight;
   });
   if(!visible)item.errors.push('Language selector not visible in 360px');
   await page.screenshot({path:'shots/eu-'+lang+'-language-menu.jpg',type:'jpeg',quality:75,fullPage:false});
  }
 }catch(e){
   item.errors.push('Browser stage='+item.stage+' '+String(e).slice(0,1100));
   if(slug===''&&viewport.name==='narrow')await page.screenshot({path:'shots/eu-'+lang+'-failed-mobile-nav.jpg',type:'jpeg',quality:70,fullPage:false}).catch(()=>{});
 }
 finally{await context.close()}
 results.push(item);
 console.log((item.errors.length?'FAIL':'PASS')+' '+viewport.name+' '+lang+'/'+(slug||'')+' '+(item.errors.join(' | ')||''));
}
(async()=>{
 await fs.mkdir('shots',{recursive:true});
 if(coreShard){
  await assertUaInventory();
  // Retired pages are verified as deliberate HTTP 301 redirects, not treated as live landings.
  for(const [slug,target] of Object.entries(retiredUA)){
   const url=HOST+'/'+slug+'/',item={url,viewport:'http',stage:'UA retired redirect',errors:[]};
   try{
    const response=await fetch(url,{redirect:'manual'});
    if(response.status!==301||new URL(response.headers.get('location')||'/',url).pathname!=='/'+target+'/')item.errors.push('Expected exact 301 to /'+target+'/; got '+response.status+' '+response.headers.get('location'));
   }catch(e){item.errors.push(String(e));}
   results.push(item);
  }
 }
 const launchOptions={headless:true,args:['--disable-dev-shm-usage','--enable-webgl','--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader']};
 // Reset Chromium (including its software WebGL state) between locales/viewport
 // profiles. A single long-lived browser can accumulate GPU load over 165 views
 // and produce sporadic interaction timeouts unrelated to the actual page.
 for(const viewport of sizes){
  for(const lang of locales){
   const browser=await chromium.launch(launchOptions);
   try{
    const selectedSlugs=coreShard&&lang==='uk'?allUaPremiumSlugs:(coreShard&&lang==='ru'?[...new Set([...slugs,...ruPilotSlugs,...ruNewSlugs])]:(coreShard&&lang==='en'?[...new Set([...slugs,...enGbExisting,...enGbNewSlugs,'about','portfolio','contact'])]:(coreShard&&lang==='pl'?[...slugs,'tworzenie-stron-internetowych']:(quick&&!coreShard&&['fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'].includes(lang)?['','seo',...sceneSlugs.filter(x=>x!=='seo'),'contact','privacy']:slugs))));
    for(const slug of selectedSlugs){
     if(lang==='uk'&&Object.hasOwn(retiredUA,slug))continue;
     if(viewport.name==='wide'&&slug!==''&&!(lang==='uk'&&['seo','google-ads','web-development',...premiumSeoSlugs,...premiumCommercialSlugs,...premiumEditorialSlugs,...uaFourSlugs,...uaFinalSlugs,'local-seo','landing-pages','store-conversion','website-speed-security'].includes(slug))&&!(lang==='ru'&&['seo','google-ads','analytics','service-websites','horoshop','landing-pages','google-ads-audit','website-maintenance'].includes(slug))&&!(lang==='en'&&['seo','analytics','service-websites','website-design','landing-pages','store-conversion','api-integrations'].includes(slug)))continue;
     if(viewport.name==='narrow'&&!['','seo','contact'].includes(slug)&&!(lang==='uk'&&['google-ads','web-development','merchant-center',...premiumCommercialSlugs,...premiumEditorialSlugs,...uaFourSlugs,...uaFinalSlugs,...uaNewSlugs].includes(slug))&&!(lang==='ru'&&[...ruPilotSlugs,...ruNewSlugs].includes(slug))&&!(lang==='en'&&[...enGbExisting,...enGbNewSlugs].includes(slug)))continue;
     await audit(browser,viewport,lang,slug);
    }
   }finally{await browser.close()}
  }
 }
 // Standalone Horoshop services are intentionally not duplicated in the international inventory.
 // Smoke-test each real Ukrainian URL on desktop and mobile in isolated WordPress.
 if(coreShard){
  for(const viewport of [{name:'wide',width:1440,height:900},{name:'mobile',width:390,height:844}]){
   const browser=await chromium.launch(launchOptions);
   try{
    const context=await browser.newContext({viewport:{width:viewport.width,height:viewport.height}});
    const page=await context.newPage();
    for(const key of ['seo','audit','ads','feeds']){
     const url=HOST+'/horoshop/'+key+'/';
     const item={url,viewport:viewport.name,errors:[],stage:'Horoshop premium individual page'};
     try{
      const response=await page.goto(url,{waitUntil:'domcontentloaded',timeout:25000});
      if(!response||response.status()!==200)item.errors.push('Horoshop route HTTP '+(response?.status()||'null'));
      const state=await page.evaluate(()=>{
       const body=document.querySelector('.hs-premium');
       return {hero:!!document.querySelector('.hs-premium-hero h1'),
         title:document.title,desc:document.querySelectorAll('meta[name="description"]').length,
         canon:document.querySelector('link[rel="canonical"]')?.href,
         robots:document.querySelector('meta[name="robots"]')?.content||'',
         buttons:document.querySelectorAll('.hs-premium-button[href]').length,
         steps:document.querySelectorAll('.hs-premium-step').length,
         faq:document.querySelectorAll('.hs-premium-faq details').length,
         asset:!!document.querySelector('link[href*="horoshop-premium-pages.css"]'),
         page:!!body,svg:!!document.querySelector('.hs-premium-visual svg'),
         badge:!!document.querySelector('.hs-premium-partner img[alt*="ACTIVE"]'),
         trust:!!document.querySelector('.hs-trust'),
         dedicatedScene:!!document.querySelector('.hs-ads-journey'),
         dedicatedSceneCss:!!document.querySelector('link[href*="horoshop-ads-scenes.css"]'),
         trustProof:!!document.querySelector('.hs-trust-proof[href*="horoshop.ua/ua/offers/"]'),
         trustExperience:document.querySelector('.hs-trust-copy h2')?.textContent.includes('10 років'),
         trustCss:!!document.querySelector('link[href*="horoshop-partner-trust.css"]'),
         workbench:!!document.querySelector('.hs-story-workbench'),
         machineNodes:document.querySelectorAll('.hs-story-machine-node').length,
         proofRows:document.querySelectorAll('.hs-story-proof-row').length,
         stepVisuals:document.querySelectorAll('.hs-story-step-visual').length,
         finalOrbit:!!document.querySelector('.hs-story-final-orbit'),
         overflow:document.documentElement.scrollWidth>innerWidth+4};
      });
      if(!state.page||!state.hero||!state.svg||!state.badge||!state.asset||state.desc!==1||state.steps!==3||state.faq!==3||state.buttons<2||!state.workbench||state.machineNodes!==3||state.proofRows!==3||state.stepVisuals!==3||!state.finalOrbit||!state.trust||!state.trustProof||!state.trustExperience||!state.trustCss||state.overflow)item.errors.push('Horoshop premium markup/geometry '+JSON.stringify(state));
      const stages=page.locator('.hs-premium-stage-button');
      if(await stages.count()!==3)item.errors.push('Horoshop premium stage controls missing');
      else{
       await page.waitForLoadState('load');
       await stages.nth(1).click();
       const selected=await page.locator('.hs-premium-visual').getAttribute('data-hs-active-stage');
       const pressed=await stages.nth(1).getAttribute('aria-pressed');
       const message=await page.locator('[data-hs-stage-description]').textContent();
       if(selected!=='1'||pressed!=='true'||!message?.trim())item.errors.push('Horoshop interactive stages did not switch');
      }
      if(!await page.locator('script[src*="horoshop-premium-motion.js"]').count())item.errors.push('Horoshop premium motion asset missing');
      const lower=await page.evaluate(()=>{
       const elements=[...document.querySelectorAll('.hs-story-workbench,.hs-story-machine,.hs-story-proof,.hs-story-step-visual,.hs-story-final-orbit')];
       return {count:elements.length,geometry:elements.every(e=>{const r=e.getBoundingClientRect();return r.width>20&&r.right<=innerWidth+4&&r.left>=-4;})};
      });
      if(lower.count!==7||!lower.geometry)item.errors.push('Horoshop below-fold visual geometry '+JSON.stringify(lower));
      if(state.canon!==url)item.errors.push('Horoshop self-canonical '+state.canon);
      if(!robotsMatchRelease(state.robots))item.errors.push('Horoshop robots directives do not match release');
      const ruAlt=await page.locator('link[rel="alternate"][hreflang="ru"]').getAttribute('href').catch(()=>null);
       if(!ruAlt||new URL(ruAlt).pathname!=='/ru/horoshop/'+key+'/')item.errors.push('Missing exact RU Horoshop counterpart '+key);
       if(/ru\/horoshop\/(setup|ga4|search-ads|shopping|pmax)\//.test(await page.content()))item.errors.push('Invented RU Horoshop subservice URL');
      await page.screenshot({path:'shots/horoshop-'+key+'-'+viewport.name+'.jpg',type:'jpeg',quality:76,fullPage:false});
     }catch(error){item.errors.push('Horoshop page stage '+String(error).slice(0,500));}
     results.push(item);
     console.log((item.errors.length?'FAIL':'PASS')+' Horoshop '+viewport.name+' '+key+' '+item.errors.join(' | '));
    }
    await context.close();
   }finally{await browser.close()}
  }
 }
 // Seven new Ukrainian-only WebDev service routes: real WordPress URL, canonical,
 // structured original copy, unique art, responsive viewport and global noindex.
 if(coreShard){
  const newDevSlugs=['client-portals','data-parsing','payment-integration','mobile-app-development','ecommerce-mobile-apps','corporate-mobile-apps','pwa-development'];
  for(const vp of [{name:'desktop',width:1440,height:900},{name:'mobile',width:390,height:844},{name:'narrow',width:360,height:780}]){
   const browser=await chromium.launch(launchOptions);
   try{
    const context=await browser.newContext({viewport:{width:vp.width,height:vp.height}});
    const page=await context.newPage();
    for(const slug of newDevSlugs){
     const url=HOST+'/'+slug+'/';
     const item={url,viewport:vp.name,stage:'UA WebDev seven new landings',errors:[]};
     try{
      const response=await page.goto(url,{waitUntil:'domcontentloaded',timeout:25000});
      if(!response||response.status()!==200)item.errors.push('HTTP '+(response?.status()??'null'));
      const state=await page.evaluate(()=>{
       const root=document.querySelector('.udv-page');
       return {page:!!root,h1:root?.querySelectorAll('h1').length,
        h1text:root?.querySelector('h1')?.textContent?.trim()||'',
        meta:document.querySelectorAll('meta[name="description"]').length,
        canonical:document.querySelector('link[rel="canonical"]')?.href,
        robots:document.querySelector('meta[name="robots"]')?.content||'',
        scenes:root?.querySelectorAll('.udv-visual .udv-premium-scene img.udv-premium-hero-image').length,
        nodeCards:root?.querySelectorAll('.udv-visual .udv-premium-point[data-udv-part]').length,
        lowerScenes:root?.querySelectorAll('.udv-lower-graphic img.udv-premium-detail-image').length,
        lowerProblem:root?.querySelectorAll('.udv-section--problems [data-udv-lower="problem"]').length,
        lowerSolution:root?.querySelectorAll('.udv-section--solution [data-udv-lower="solution"]').length,
        lowerAnimated:root?.querySelectorAll('.udv-lower-graphic .udv-premium-detail-tracer').length,
        heroArtVariant:root?.querySelector('.udv-premium-scene')?.dataset.udvPremiumScene,
        heroImgUrl:root?.querySelector('.udv-premium-hero-image')?.getAttribute('src'),
        premiumAssetStyle:!!document.querySelector('link[href*="ua-dev-premium-images.css"]'),

        premiumShell:!!root?.matches('.pti-page.puc-page')&&!!root?.querySelector('.pti-hero.psc-hero .psc-hero-stage'),
        premiumCSS:!!document.querySelector('link[href*="premium-ua-commercial.css"]'),
        storySteps:root?.querySelectorAll('.udv-storyboard [data-udv-stage]').length,
        storyActive:root?.querySelectorAll('.udv-story-step.is-current').length,
        motionButton:!!root?.querySelector('.udv-motion-toggle[aria-pressed="false"]'),
        motionScript:!!document.querySelector('script[src*="ua-dev-premium-images.js"]'),
        sceneName:root?.querySelector('.udv-visual-wrap')?.dataset.udvScene,
        problems:root?.querySelectorAll('.udv-cards .udv-card').length,
        actions:root?.querySelectorAll('.udv-steps .udv-step').length,
        faq:root?.querySelectorAll('.udv-faq-list details').length,
        contactLinks:root?.querySelectorAll('a[href*="/contact/"]').length,
        newCss:!!document.querySelector('link[href*="ua-dev-new-landings.css"]'),
        external:[...root?.querySelectorAll('a[href]')||[]].filter(a=>{try{const u=new URL(a.href,location.href);return /^https?:$/.test(u.protocol)&&u.origin!==location.origin;}catch{return false;}}).length,
        overflow:document.documentElement.scrollWidth>innerWidth+4};
      });
      if(!state.page||state.h1!==1||!state.h1text||state.meta!==1||state.canonical!==url||!robotsMatchRelease(state.robots)||state.scenes!==1||state.nodeCards!==3||state.lowerScenes!==2||state.lowerProblem!==1||state.lowerSolution!==1||state.lowerAnimated!==2||state.heroArtVariant!==state.sceneName||!state.heroImgUrl?.includes('ua-dev-premium-')||!state.premiumAssetStyle||!state.premiumShell||!state.premiumCSS||state.storySteps!==3||state.storyActive!==1||!state.motionButton||!state.motionScript||!state.sceneName||state.problems!==3||state.actions!==3||state.faq!==3||state.contactLinks<2||!state.newCss||state.external!==0||state.overflow)item.errors.push('Landing markup/SEO/mobile '+JSON.stringify(state));
      const imageLoaded=await page.locator('.udv-premium-hero-image').evaluate(async img=>{
       if(!img.complete)try{await img.decode();}catch(_){}
       return img.complete&&img.naturalWidth>=1000&&img.naturalHeight>=700;
      });
      if(!imageLoaded)item.errors.push('Premium hero image failed to decode or was too small');
      const lowerImageFiles=await page.locator('.udv-lower-graphic img.udv-premium-detail-image').evaluateAll(images=>
       images.every(img=>img.getAttribute('loading')==='lazy'&&img.getAttribute('src')?.includes('ua-dev-premium-')));
      if(!lowerImageFiles)item.errors.push('Missing lazy-loaded lower WebP images');
      if(slug==='client-portals'){
       const visual=page.locator('.udv-visual-wrap[data-udv-scene]');
       await visual.scrollIntoViewIfNeeded();
       await page.waitForTimeout(4650);
       const step=await visual.getAttribute('data-udv-step');
       if(step==='0')item.errors.push('Kinetic scene did not advance to a new business-process stage');
       const toggle=page.locator('.udv-motion-toggle');
       await toggle.focus();
        await toggle.press('Enter');
       const paused=await toggle.getAttribute('aria-pressed');
       const pausedStep=await visual.getAttribute('data-udv-step');
       await page.waitForTimeout(400);
       if(paused!=='true'||await visual.getAttribute('data-udv-step')!==pausedStep)item.errors.push('Accessible motion pause did not persist');
       await toggle.focus();
        await toggle.press('Enter');
       if(await toggle.getAttribute('aria-pressed')!=='false')item.errors.push('Accessible motion resume failed');
       await page.locator('.udv-story-step[data-udv-stage="2"]').click();
       const clicked=await visual.getAttribute('data-udv-step');
       const caption=await page.locator('[data-udv-index]').textContent();
       if(clicked!=='2'||!caption?.includes('03 / 03'))item.errors.push('Premium stage tab did not select requested business phase');
      }
      if(slug==='payment-integration'&&vp.name==='desktop'){
       await page.locator('.udv-problem-illustration').scrollIntoViewIfNeeded();
       await page.screenshot({path:'shots/webdev-below-problems-desktop.jpg',type:'jpeg',quality:78,fullPage:false});
       await page.locator('.udv-solution-illustration').scrollIntoViewIfNeeded();
       await page.screenshot({path:'shots/webdev-below-solution-desktop.jpg',type:'jpeg',quality:78,fullPage:false});
      }
      await page.screenshot({path:'shots/webdev-'+slug+'-'+vp.name+'.jpg',type:'jpeg',quality:77,fullPage:false});
     }catch(error){item.errors.push('UA WebDev landing '+String(error).slice(0,500));}
     results.push(item);
     console.log((item.errors.length?'FAIL':'PASS')+' UA WebDev '+vp.name+' '+slug+' '+item.errors.join(' | '));
    }
    const hub=await page.goto(HOST+'/web-development/',{waitUntil:'domcontentloaded',timeout:25000});
    const anchors=await page.locator('.category-catalog .category-tile a[href]').evaluateAll(links=>links.map(a=>new URL(a.href).pathname));
    const item={url:HOST+'/web-development/',viewport:vp.name,stage:'UA WebDev hub seven links',errors:[]};
    if(!hub||hub.status()!==200||anchors.length!==14||!newDevSlugs.every(slug=>anchors.includes('/'+slug+'/')))item.errors.push('WebDev hub links '+JSON.stringify({status:hub?.status(),anchors}));
    results.push(item);
    await context.close();
   }finally{await browser.close()}
  }
 }
 const errors=results.filter(x=>x.errors.length);
 const summary={checked:results.length,failed:errors.length,success:results.length-errors.length,errors:errors.map(x=>({url:x.url,viewport:x.viewport,errors:x.errors})),results};
 await fs.writeFile('shots/eu-diagnostics.json',JSON.stringify(summary,null,2));
 console.log('EU AUDIT TOTAL shard '+shard+': '+summary.checked+' views; failures='+summary.failed);
 if(errors.length)process.exitCode=1;
})().catch(e=>{console.error(e);process.exitCode=1});
