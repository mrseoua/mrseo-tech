<?php
if (!defined('ABSPATH')) exit;
require_once get_template_directory() . '/inc/site-pages.php';
require_once get_template_directory() . '/inc/i18n-routing.php';
require_once get_template_directory() . '/inc/ua-website-services.php';
require_once get_template_directory() . '/inc/ru-website-services.php';
require_once get_template_directory() . '/inc/en-gb-services.php';
require_once get_template_directory() . '/inc/en-gb-premium-navigation.php';
require_once get_template_directory() . '/inc/en-gb-interior-premium.php';
require_once get_template_directory() . '/inc/ua-virtual-routes.php';
require_once get_template_directory() . '/inc/ua-dev-new-routes.php';
require_once get_template_directory() . '/inc/language-dropdown.php';
require_once get_template_directory() . '/inc/contact-channels.php';
require_once get_template_directory() . '/inc/contact-ui.php';
require_once get_template_directory() . '/inc/contact-inbox.php';
require_once get_template_directory() . '/inc/contact-turnstile.php';
require_once get_template_directory() . '/inc/mega-menu.php';
require_once get_template_directory() . '/inc/new-service-routes.php';
require_once get_template_directory() . '/inc/pl-service-routing.php';
require_once get_template_directory() . '/inc/de-service-routing.php';
require_once get_template_directory() . '/inc/fr-service-routing.php';
require_once get_template_directory() . '/inc/native-market-components.php';
require_once get_template_directory() . '/inc/it-service-routing.php';
require_once get_template_directory() . '/inc/es-service-routing.php';
require_once get_template_directory() . '/inc/nl-service-routing.php';
require_once get_template_directory() . '/inc/ro-service-routing.php';
require_once get_template_directory() . '/inc/cs-service-routing.php';
require_once get_template_directory() . '/inc/pt-service-routing.php';
require_once get_template_directory() . '/inc/sv-service-routing.php';
require_once get_template_directory() . '/inc/da-service-routing.php';
require_once get_template_directory() . '/inc/final-market-services.php';
require_once get_template_directory() . '/inc/el-service-routing.php';
require_once get_template_directory() . '/inc/hu-service-routing.php';
require_once get_template_directory() . '/inc/sk-service-routing.php';
require_once get_template_directory() . '/inc/hr-service-routing.php';
require_once get_template_directory() . '/inc/bg-service-routing.php';
require_once get_template_directory() . '/inc/md-market.php';
require_once get_template_directory() . '/inc/fi-service-routing.php';
require_once get_template_directory() . '/inc/uk-market-routing.php';
require_once get_template_directory() . '/inc/international-seo.php';
require_once get_template_directory() . '/inc/ru-semantic-map.php';
require_once get_template_directory() . '/inc/ru-parity-routes.php';
require_once get_template_directory() . '/inc/horoshop-premium-routes.php';
require_once get_template_directory() . '/inc/category-orbit.php';
require_once get_template_directory() . '/inc/privacy-page.php';
require_once get_template_directory() . '/inc/ga4-direct.php';
require_once get_template_directory() . '/inc/global-navigation.php';
require_once get_template_directory() . '/inc/ua-pricing-route.php';
require_once get_template_directory() . '/inc/eu-routing.php';
require_once get_template_directory() . '/inc/customer-journeys.php';
require_once get_template_directory() . '/inc/motion-scenes.php';
function mrseo_setup() {
 add_theme_support('title-tag');
 add_theme_support('post-thumbnails');
 add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
 register_nav_menus(array('primary'=>__('Primary Navigation','mrseo-tech')));
}
add_action('after_setup_theme','mrseo_setup');
/**
 * Force a fresh theme stylesheet download for the single brand palette rollout.
 * This is scoped to this theme only; external logos/plugins retain their URLs.
 */
function mrseo_brand_palette_css_cache_key($src,$handle){
 $theme_url=get_template_directory_uri().'/';
 if(is_string($src) && strpos($src,$theme_url)===0){
  return add_query_arg('brand_palette','a84432',$src);
 }
 return $src;
}
add_filter('style_loader_src','mrseo_brand_palette_css_cache_key',99,2);

function mrseo_assets(){
 wp_enqueue_style('mrseo-style',get_stylesheet_uri(),array(),'3.7.8');
 if(function_exists('mrseo_uk_market_route') && mrseo_uk_market_route()){
  wp_enqueue_style('mrseo-uk-market-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-uk-market',get_template_directory_uri().'/assets/uk-market.css',array('mrseo-uk-market-base'),'1.1.0');
 }
 if(function_exists('mrseo_final_market_route') && mrseo_final_market_route()){
  wp_enqueue_style('mrseo-final-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-final-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-final-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-final-services',get_template_directory_uri().'/assets/final-market-services.css',array('mrseo-final-art-base'),'1.0.0');
  wp_enqueue_script('mrseo-final-hero-contact',get_template_directory_uri().'/assets/final-market-contact.js',array(),'1.0.0',true);
 }
 if((function_exists('mrseo_ua_website_route') && mrseo_ua_website_route())
    || (function_exists('mrseo_ru_website_route') && mrseo_ru_website_route())
    || (function_exists('mrseo_en_gb_route') && mrseo_en_gb_route())){
  wp_enqueue_style('mrseo-ua-websites-base',get_template_directory_uri().'/assets/seo-uk-pilot.css',
   array('mrseo-style'),'1.0.2');
  wp_enqueue_style('mrseo-ua-websites',get_template_directory_uri().'/assets/ua-websites.css',
   array('mrseo-ua-websites-base'),'1.0.0');
  wp_enqueue_style('mrseo-ua-additional-scenes',get_template_directory_uri().'/assets/ua-additional-scenes.css',
   array('mrseo-ua-websites'),'1.0.0');
  if(function_exists('mrseo_en_gb_route') && mrseo_en_gb_route())
   wp_enqueue_style('mrseo-en-gb-website-scenes',
     get_template_directory_uri().'/assets/en-gb-scenes.css',
     array('mrseo-ua-additional-scenes'),'1.0.0');
  if(function_exists('mrseo_ru_website_route') && mrseo_ru_website_route())
   wp_enqueue_style('mrseo-ru-website-scenes',
     get_template_directory_uri().'/assets/ru-website-scenes.css',
     array('mrseo-ua-additional-scenes'),'1.0.0');
 }
 if(function_exists('mrseo_new_service_route') && mrseo_new_service_route()){
  wp_enqueue_style('mrseo-ukseo-new-base',get_template_directory_uri().'/assets/seo-uk-pilot.css',array('mrseo-style'),'1.0.2');
  wp_enqueue_style('mrseo-new-services',get_template_directory_uri().'/assets/new-services.css',array('mrseo-ukseo-new-base'),'1.1.0');
 }
 $motion_slugs=array('seo','seo-audit','ecommerce-seo','google-ads','analytics','web-development','service-websites','performance-max','about','portfolio','contact');
 if(mrseo_locale()==='ru')$motion_slugs[]='horoshop';
 if(in_array(mrseo_slug(),$motion_slugs,true)){
  wp_enqueue_style('mrseo-motion-scenes',get_template_directory_uri().'/assets/motion-scenes.css',array('mrseo-style'),'1.0.1');
  wp_enqueue_script('mrseo-motion-scenes',get_template_directory_uri().'/assets/motion-scenes.js',array(),'1.0.0',true);
 }
 // Ukrainian premium service visual system. Horoshop uses its own interactive hero.
 if(in_array(mrseo_locale(),array('uk','ru'),true) && in_array(mrseo_slug(),array('seo','seo-audit','ecommerce-seo','google-ads','performance-max','analytics','service-websites','horoshop'),true)){
  $ua_base_deps=mrseo_slug()==='horoshop'?array('mrseo-style'):array('mrseo-motion-scenes');
  wp_enqueue_style('mrseo-ukseo-pilot',get_template_directory_uri().'/assets/seo-uk-pilot.css',$ua_base_deps,'1.0.2');
 }
 // Ukrainian SEO visual story pilot. Keep every other locale and homepage unchanged.
 if(mrseo_locale()==='uk' && mrseo_slug()==='seo'){
  wp_enqueue_style('mrseo-ua-seo-visuals',get_template_directory_uri().'/assets/ua-seo-visuals.css',
   array('mrseo-ukseo-pilot'),'1.1.0');
 }
 // Clear service illustrations are limited to the two Ukrainian pages.
 if(mrseo_locale()==='uk' && in_array(mrseo_slug(),array('google-ads','web-development'),true)){
  $ua_visual_base=mrseo_slug()==='google-ads'?'mrseo-ukseo-pilot':'mrseo-development';
  wp_enqueue_style('mrseo-ua-commercial-visuals',get_template_directory_uri().'/assets/ua-commercial-visuals.css',
   array($ua_visual_base),'1.0.0');
 }
 if(in_array(mrseo_locale(),array('uk','ru'),true) && mrseo_slug()==='seo-audit'){
  wp_enqueue_style('mrseo-ukaudit',get_template_directory_uri().'/assets/seo-audit-uk.css',array('mrseo-ukseo-pilot'),'1.0.0');
 }
 if(in_array(mrseo_locale(),array('uk','ru'),true) && mrseo_slug()==='ecommerce-seo'){
  wp_enqueue_style('mrseo-ukcommerce',get_template_directory_uri().'/assets/ecommerce-uk.css',array('mrseo-ukseo-pilot'),'1.0.0');
 }
 if(in_array(mrseo_locale(),array('uk','ru'),true) && mrseo_slug()==='google-ads'){
  wp_enqueue_style('mrseo-ukads',get_template_directory_uri().'/assets/google-ads-uk.css',array('mrseo-ukseo-pilot'),'1.0.1');
 }
 // Ukrainian Google Ads concise landing page: keep only one post-hero visual.
 // Former depth-scene CSS is no longer needed or sent to the browser.
 if(mrseo_locale()==='uk' && mrseo_slug()==='google-ads'){
  wp_enqueue_style('mrseo-ua-ads-pricing',get_template_directory_uri().'/assets/ua-google-ads-pricing.css',
   array('mrseo-ua-commercial-visuals'),'1.0.2');
 }
 if(in_array(mrseo_locale(),array('pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true)
    || (function_exists('mrseo_fr_service_route') && mrseo_fr_service_route())
    || (function_exists('mrseo_it_service_route') && mrseo_it_service_route())
    || (function_exists('mrseo_es_service_route') && mrseo_es_service_route())
     || (function_exists('mrseo_nl_service_route') && mrseo_nl_service_route())
     || (function_exists('mrseo_sv_service_route') && mrseo_sv_service_route())
     || (function_exists('mrseo_da_service_route') && mrseo_da_service_route())
     || (function_exists('mrseo_final_market_route') && mrseo_final_market_route())
    || mrseo_slug()==='web-development'
    || (function_exists('mrseo_uk_market_route') && mrseo_uk_market_route())){
  wp_enqueue_style('mrseo-international',get_template_directory_uri().'/assets/international.css',array('mrseo-style'),'1.3.0');
 }
 if(mrseo_slug()==='web-development'){
  wp_enqueue_style('mrseo-development',get_template_directory_uri().'/assets/development.css',array('mrseo-international'),'1.0.1');
 }
 if(in_array(mrseo_slug(),array('seo','seo-audit','google-ads','performance-max','analytics','ecommerce-seo','horoshop','service-websites'),true)){
  wp_enqueue_style('mrseo-customer-journeys',get_template_directory_uri().'/assets/customer-journeys.css',array('mrseo-style'),'1.0.2');
 }
 if(mrseo_slug()==='horoshop' && in_array(mrseo_locale(),array('uk','ru'),true)){
  wp_enqueue_style('mrseo-horoshop-hero',get_template_directory_uri().'/assets/horoshop-hero.css',array('mrseo-style'),'3.1.0');
  wp_enqueue_style('mrseo-horoshop-partner-trust',get_template_directory_uri().'/assets/horoshop-partner-trust.css',array('mrseo-horoshop-hero'),'1.0.0');
  if(mrseo_locale()==='uk')wp_enqueue_style('mrseo-horoshop-ads-scenes',get_template_directory_uri().'/assets/horoshop-ads-scenes.css',array('mrseo-horoshop-hero'),'1.0.0');
  wp_enqueue_script('mrseo-horoshop-interactive',get_template_directory_uri().'/assets/horoshop-interactive.js',array(),'3.0.1',true);
  if(mrseo_locale()==='uk')wp_enqueue_style('mrseo-horoshop-services',get_template_directory_uri().'/assets/horoshop-services-ua.css',array('mrseo-horoshop-hero'),'1.0.0');
 }
 if(mrseo_slug()==='about')wp_enqueue_style('mrseo-about',get_template_directory_uri().'/assets/about-page.css',array('mrseo-style'),'1.0.0');
 // Remaining Ukrainian service pages and existing About/Portfolio/Contact/Development refinements.
 if(in_array(mrseo_locale(),array('uk','ru'),true) && in_array(mrseo_slug(),array('performance-max','analytics','service-websites','horoshop'),true)){
  $ua_extra_deps=mrseo_slug()==='horoshop'?array('mrseo-ukseo-pilot','mrseo-horoshop-hero'):array('mrseo-ukseo-pilot');
  wp_enqueue_style('mrseo-uk-rest',get_template_directory_uri().'/assets/uk-service-rest.css',$ua_extra_deps,'1.0.0');
 }
 // Illustrated services retain their own existing graphics.
 // Ecommerce SEO now uses its interactive catalog laboratory instead of both extra scenes.
 if(mrseo_locale()==='uk' && in_array(mrseo_slug(),array('analytics','service-websites'),true)){
  wp_enqueue_style('mrseo-ua-four-service-visuals',
   get_template_directory_uri().'/assets/ua-four-service-visuals.css',array('mrseo-uk-rest'),'1.0.0');
 }
 if((in_array(mrseo_locale(),array('uk','ru','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true) && in_array(mrseo_slug(),array('about','portfolio','contact'),true))
    ||(in_array(mrseo_locale(),array('uk','ru','pl'),true) && mrseo_slug()==='web-development')){
  $ua_polish_deps=mrseo_slug()==='about'?array('mrseo-about'):(mrseo_slug()==='web-development'?array('mrseo-development'):array('mrseo-style'));
  wp_enqueue_style('mrseo-uk-polish',get_template_directory_uri().'/assets/uk-interior-polish.css',$ua_polish_deps,'1.0.0');
 }
 // Apply the native editorial layout to markets using the same templates.
 if(mrseo_locale()==='uk' && in_array(mrseo_slug(),array('seo-audit','performance-max'),true)){
  $ua_final_base=mrseo_slug()==='seo-audit'?'mrseo-ukaudit':'mrseo-uk-rest';
  wp_enqueue_style('mrseo-ua-four-service-visuals',
   get_template_directory_uri().'/assets/ua-four-service-visuals.css',array($ua_final_base),'1.0.0');
 }
 if((mrseo_locale()==='uk' && in_array(mrseo_slug(),array('seo-audit','performance-max','about','portfolio','contact'),true))||(in_array(mrseo_locale(),array('pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true) && in_array(mrseo_slug(),array('about','portfolio','contact'),true))){
  $ua_final_dep=in_array(mrseo_slug(),array('seo-audit','performance-max'),true)?
   'mrseo-ua-four-service-visuals':'mrseo-uk-polish';
  wp_enqueue_style('mrseo-ua-final-interiors',
   get_template_directory_uri().'/assets/ua-final-interiors.css',array($ua_final_dep),'1.0.0');
 }
 if(mrseo_locale()==='ru' && in_array(mrseo_slug(),array('seo','seo-audit','ecommerce-seo','google-ads','performance-max','analytics','service-websites','horoshop'),true)){
  wp_enqueue_style('mrseo-ru-premium',get_template_directory_uri().'/assets/ru-premium.css',array('mrseo-ukseo-pilot'),'1.0.1');
 }
 // Compact, conversion-first Ukrainian SEO pages: use existing themed motion, less clutter.
 if(mrseo_locale()==='uk' && in_array(mrseo_slug(),array('seo','seo-audit','ecommerce-seo'),true)){
  $ua_seo_compact_deps=array(
   'seo'=>'mrseo-ua-seo-visuals',
   'seo-audit'=>'mrseo-ua-final-interiors',
   'ecommerce-seo'=>'mrseo-ukcommerce'
  );
  wp_enqueue_style('mrseo-ua-seo-compact',get_template_directory_uri().'/assets/ua-seo-compact.css',
   array($ua_seo_compact_deps[mrseo_slug()]),'1.0.0');
 }
 // Existing UA service pages have reduced narrative repetition and page-scoped typography.
 if(mrseo_locale()==='uk'){
  $ua_compact_slug=mrseo_slug();
  $ua_compact_dep=null;
  if(in_array($ua_compact_slug,array('performance-max','analytics','service-websites'),true))
   $ua_compact_dep='mrseo-uk-rest';
  elseif($ua_compact_slug==='horoshop')$ua_compact_dep='mrseo-horoshop-hero';
  elseif($ua_compact_slug==='web-development')$ua_compact_dep='mrseo-development';
  elseif(function_exists('mrseo_new_service_route') && mrseo_new_service_route())
   $ua_compact_dep='mrseo-new-services';
  if($ua_compact_dep){
   wp_enqueue_style('mrseo-ua-services-compact',get_template_directory_uri().'/assets/ua-services-compact.css',
    array($ua_compact_dep),'1.0.0');
  }
 }
 // Approved compact service rhythm — RU interior services only. Keep the Earth intact.
 $ru_core_slugs=array('seo','seo-audit','ecommerce-seo','google-ads','performance-max','analytics','service-websites','horoshop');
 if(mrseo_locale()==='ru' && (in_array(mrseo_slug(),$ru_core_slugs,true)
   || (function_exists('mrseo_new_service_route') && mrseo_new_service_route()))){
  $ru_compact_base=in_array(mrseo_slug(),$ru_core_slugs,true)?'mrseo-ru-premium':'mrseo-new-services';
  wp_enqueue_style('mrseo-ru-services-compact',get_template_directory_uri().'/assets/ru-services-compact.css',
   array($ru_compact_base),'1.0.0');
 }
 // The approved UA premium motion direction also applies to RU interiors,
 // but never to the homepage Earth or another language. Pure CSS, no WebGL.
 if(mrseo_locale()==='ru' && mrseo_slug()!=='' && mrseo_slug()!=='privacy'){
  wp_enqueue_style('mrseo-ru-premium-motion',
   get_template_directory_uri().'/assets/ru-premium-motion.css',
   array('mrseo-style'),'1.0.0');
 }
 // British interior polish only; approved homepage Earth and all other locales untouched.
 if(mrseo_locale()==='en' && mrseo_slug()!=='' && mrseo_slug()!=='privacy'){
  wp_enqueue_style('mrseo-en-gb-interior',
   get_template_directory_uri().'/assets/en-gb-interiors.css',array('mrseo-style'),'1.3.1');
  wp_enqueue_script('mrseo-en-gb-service-motion',get_template_directory_uri().'/assets/en-gb-service-motion.js',array(),'1.3.0',true);
 }
 // Shared compact language dropdown, loaded after both header variants' styles.
 wp_enqueue_style('mrseo-language-dropdown',get_template_directory_uri().'/assets/language-dropdown.css',array('mrseo-style'),'1.0.2');
 wp_enqueue_style('mrseo-services-menu-toggle',get_template_directory_uri().'/assets/services-menu-toggle.css',array('mrseo-style'),'2.6.0');
 if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true)){
  wp_enqueue_style('mrseo-ua-simple-menu',get_template_directory_uri().'/assets/ua-simple-menu.css',array('mrseo-services-menu-toggle'),'1.1.0');
  wp_enqueue_style('mrseo-ua-catalog-header',get_template_directory_uri().'/assets/ua-catalog-header.css',array('mrseo-ua-simple-menu'),'4.0.1');
 }
 if(mrseo_global_nav_preview_enabled()){
  wp_enqueue_style('mrseo-global-navigation',get_template_directory_uri().'/assets/global-navigation.css',array('mrseo-ua-catalog-header'),'1.0.0');
  wp_enqueue_script('mrseo-global-navigation',get_template_directory_uri().'/assets/global-navigation.js',array('mrseo-ui'),'1.0.0',true);
 }
 wp_enqueue_style('mrseo-footer-contact-channels',get_template_directory_uri().'/assets/footer-contact-channels.css',array('mrseo-style'),'1.0.0');
 // After theme/intl footer styles: fix the old .footer .container flex layout and normalize full-width footer.
 wp_enqueue_style('mrseo-footer-layout-premium',get_template_directory_uri().'/assets/footer-layout-premium.css',array('mrseo-footer-contact-channels'),'1.0.0');
 wp_enqueue_script('mrseo-ui',get_template_directory_uri().'/assets/site.js',array(),'3.7.5',true);
 $contact_ui_versions=array('md'=>'1.0.23','md-ru'=>'1.0.23','bg'=>'1.0.22','hr'=>'1.0.21','sk'=>'1.0.20','hu'=>'1.0.19','el'=>'1.0.18','ro'=>'1.0.17','pt'=>'1.0.16','cs'=>'1.0.15','fi'=>'1.0.14','da'=>'1.0.13','sv'=>'1.0.12','nl'=>'1.0.11','es'=>'1.0.10','it'=>'1.0.9','fr'=>'1.0.8','de'=>'1.0.7','pl'=>'1.0.6');
 wp_enqueue_style('mrseo-contact-ui',get_template_directory_uri().'/assets/contact-ui.css',array('mrseo-footer-layout-premium'),$contact_ui_versions[mrseo_locale()]??'1.0.5');
 wp_enqueue_script('mrseo-contact-ui',get_template_directory_uri().'/assets/contact-ui.js',array(),'1.0.0',true);
}
add_action('wp_enqueue_scripts','mrseo_assets');
/* Owner-approved UA interior accent correction. Leave homepage/other locales untouched. */
add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='uk'||mrseo_slug()==='')return;
 if(!mrseo_i18n_current_entry())return;
 wp_enqueue_style('mrseo-ua-brand-accents',get_template_directory_uri().'/assets/ua-brand-accents.css',array('mrseo-style'),'1.0.2');
},120);
/* UA-only interior finish; does not load on the Earth homepage, development or portfolio. */
add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='uk')return;
 $slug=mrseo_slug();
 if($slug===''||in_array($slug,array(
  'web-development','crm-development','web-applications','api-integrations',
  'business-automation','ai-agents','custom-functionality','portfolio'
 ),true))return;
 wp_enqueue_style('mrseo-ua-nondev-premium-finish',
  get_template_directory_uri().'/assets/ua-nondev-premium-finish.css',
  array('mrseo-style'),'1.0.0');
},130);

function mrseo_meta_description(){
 if(mrseo_pl_service_route()||mrseo_native_service_route())return;
 // Real RU counterparts own their page-specific metadata; suppress generic fallback.
 if(mrseo_locale()==='ru'&&(mrseo_ru_dev_route()||mrseo_ru_price_route()||mrseo_ru_expansion_route()||mrseo_ru_hs_key()))return;
 $ruSemantic=mrseo_ru_semantic_current();
 if($ruSemantic){echo '<meta name="description" content="'.esc_attr($ruSemantic['description']).'">'."\n";return;}
 if(function_exists('mrseo_ua_semantic_current')&&mrseo_ua_semantic_current())return;
 // UK original service routes render their own single page-specific meta description.
 if(mrseo_locale()==='en' &&
   ((function_exists('mrseo_uk_market_route') && mrseo_uk_market_route())
    || (function_exists('mrseo_en_gb_route') && mrseo_en_gb_route())))return;
 if(mrseo_locale()==='en' && mrseo_slug()===''){
  echo '<meta name="description" content="'.esc_attr('Digital marketing agency for UK businesses: SEO, Google Ads and PPC, ecommerce website design and bespoke web development. Find the right solution with MrSeo.tech.').'">'."\n";
  return;
 }
 if(!mrseo_valid_route())return;
 // RU service pages have distinct business intents; avoid cross-service SEO overlap.
 if(mrseo_locale()==='ru'){
  $ruDescriptions=array(
   'service-websites'=>'Создание сайтов услуг для бизнеса: понятные страницы, адаптивный дизайн и проверенные формы заявок. SEO-продвижение готового сайта согласуем отдельно.',
   'google-ads'=>'Настройка и регулярное ведение Google Ads: поисковая и товарная реклама, контроль запросов, бюджета и реальных заявок. Разовый аудит — отдельная работа.',
   'analytics'=>'Маркетинговая аналитика: связываем рекламные расходы, обращения и заказы в понятный отчёт по каналам. Исправление событий GA4 — отдельная услуга.'
  );
  $ruSlug=mrseo_slug();
  if(isset($ruDescriptions[$ruSlug])){
   echo '<meta name="description" content="'.esc_attr($ruDescriptions[$ruSlug]).'">'."\n";
   return;
  }
 }
 // Ukrainian commercial intents must not reuse generic cross-service descriptions.
 if(mrseo_locale()==='uk'){
  $uaIntentDescriptions=array(
   'service-websites'=>'Створюємо сайти послуг для бізнесу: структура, адаптивний дизайн, контакти та робочі форми заявок. SEO-просування готового сайту — окремо.',
   'google-ads'=>'Налаштування та ведення Google Ads: запускаємо пошукові й товарні кампанії, контролюємо запити, витрати та заявки. Разовий аудит — окрема послуга.',
   'analytics'=>'Маркетингова аналітика: зводимо рекламні витрати, заявки й замовлення у звіт за каналами. Налаштування подій GA4 — окремо.'
  );
  $uaSlug=mrseo_slug();
  if(isset($uaIntentDescriptions[$uaSlug])){
   echo '<meta name="description" content="'.esc_attr($uaIntentDescriptions[$uaSlug]).'">'."\n";
   return;
  }
 }
 if(mrseo_slug()==='web-development'){
  $dev=mrseo_dev_page();
  if($dev)echo '<meta name="description" content="'.esc_attr($dev['description']).'">'."\n";
  return;
 }
 if(in_array(mrseo_locale(),array('pl','de'),true)){
  $international=mrseo_int_page();
  if($international&&!empty($international['description']))
   echo '<meta name="description" content="'.esc_attr($international['description']).'">'."\n";
  return;
 }
 $slug=mrseo_slug();
 if(!in_array($slug,array('','seo','seo-audit','ecommerce-seo','service-websites','horoshop','google-ads','performance-max','analytics','about','contact','portfolio'),true))return;
 if($slug==='seo'){$desc=mrseo_t('SEO-просування сайтів у Google: усуваємо проблеми індексації, структури й пошукової видимості. Аудит, семантика, комерційні сторінки та аналітика.','SEO-продвижение сайтов в Google: исправляем проблемы индексации, структуры и видимости. Аудит, семантика, посадочные страницы и аналитика.','SEO services to improve technical accessibility, search intent coverage, website visibility and meaningful conversions.');}elseif($slug==='horoshop'){$desc=mrseo_t('SEO для Хорошоп: знаходимо причини слабкої видимості магазину, виправляємо проблеми категорій, фільтрів, індексації та товарного фіда.','SEO для Хорошоп: находим причины слабой видимости магазина, решаем проблемы категорий, фильтров, индексации и товарного фида.','Horoshop SEO: catalog architecture, indexing, product data and Google Ads.');}elseif($slug==='service-websites'){$desc=mrseo_t('Створення і SEO-просування сайтів послуг для отримання заявок: структура, комерційні сторінки, локальний пошук та аналітика.','Создание и SEO-продвижение сайтов услуг для заявок: структура, коммерческие страницы, локальный поиск и аналитика.','Service website development and SEO for lead generation, service landing pages and local search.');}elseif($slug==='about'){ $desc=mrseo_t('MrSeo.tech — невелика команда професіоналів із 10-річним досвідом у SEO, Google Ads, аналітиці та розробці сайтів. Допомагаємо бізнесу вирішувати конкретні задачі.','MrSeo.tech — небольшая команда профессионалов с 10-летним опытом в SEO, Google Ads, аналитике и разработке сайтов. Решаем задачи бизнеса без лишней сложности.','MrSeo.tech — a small team with 10 years of experience in SEO, Google Ads, analytics and website development. Clear solutions to real business challenges.'); }elseif($slug==='portfolio'){ $desc=mrseo_t('Досвід команди MrSeo.tech у SEO, Google Ads, створенні сайтів та веброзробці. Конфіденційність клієнтів і нерозголошення комерційних даних.','Опыт команды MrSeo.tech в SEO, Google Ads, создании сайтов и веб-разработке. Конфиденциальность клиентов и защита коммерческих данных.','MrSeo.tech experience in SEO, PPC, ecommerce and website development, with client confidentiality and commercial data protection.'); }elseif($slug===''){
  $desc=mrseo_t('MrSeo.tech — SEO, реклама Google та аналітика для розвитку бізнесу. Зрозумілі рішення й прозорий підхід.','MrSeo.tech — SEO, реклама Google и аналитика для развития бизнеса. Понятные решения и прозрачный подход.','MrSeo.tech — SEO, Google Ads and actionable marketing analytics for growing businesses.');
 }else{
  $d=mrseo_translation($slug);$desc=$d[2];
  if(in_array($slug,array('seo','seo-audit','ecommerce-seo','google-ads','performance-max','analytics','about'),true)){
   require_once get_template_directory().'/inc/service-editorial.php';
   $editorial=mrseo_service_editorial();
   $lang=mrseo_locale();
   if(isset($editorial[$slug][$lang][1]))$desc=wp_trim_words($editorial[$slug][$lang][1],27,'…');
  }
 }
 echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
}
add_action('wp_head','mrseo_meta_description',1);

/** Treat array input and oversized data as untrusted before calling scalar WP APIs. */
function mrseo_contact_input($source, $key, $max) {
    $value = $source[$key] ?? '';
    return is_string($value) ? mb_strcut(wp_unslash($value), 0, $max, 'UTF-8') : '';
}

function mrseo_contact_status_url($redirect, $locale, $status) {
    $expires = time() + 300;
    $signature = hash_hmac('sha256', "$locale:$status:$expires", wp_salt('nonce'));
    return add_query_arg(array('message_status' => $status, 'receipt' => "$expires.$signature"), $redirect);
}

function mrseo_contact_form_status($locale) {
    $status = mrseo_contact_input($_GET, 'message_status', 16);
    $receipt = explode('.', mrseo_contact_input($_GET, 'receipt', 80), 2);
    if (!in_array($status, array('received', 'invalid', 'error', 'challenge'), true)
        || count($receipt) !== 2 || !ctype_digit($receipt[0]) || (int) $receipt[0] < time()) return '';
    $expected = hash_hmac('sha256', "$locale:$status:$receipt[0]", wp_salt('nonce'));
    return hash_equals($expected, $receipt[1]) ? $status : '';
}

function mrseo_contact_utm($source) {
    $utm = array();
    foreach (array('utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'utm_id') as $key) {
        $value = sanitize_text_field(mrseo_contact_input($source, $key, 200));
        if ($value !== '') $utm[$key] = $value;
    }
    return $utm;
}

function mrseo_contact_context_fields() {
    $entry = mrseo_i18n_current_entry();
    if ($entry) {
        echo '<input type="hidden" name="contact_source" value="' . esc_attr(wp_parse_url($entry['canonical'], PHP_URL_PATH)) . '">';
    }
    foreach (mrseo_contact_utm($_GET) as $key => $value) {
        echo '<input type="hidden" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '">';
    }
}

function mrseo_handle_contact($direct_ua = false) {
    $post_lang = sanitize_key(mrseo_contact_input($_POST, 'mrseo_lang', 16));
    $locales = mrseo_i18n_locale_codes();
    if (!isset($locales[$post_lang])) $post_lang = 'uk';
    if ($direct_ua) $post_lang = mrseo_locale();
    $redirect = mrseo_url('contact', $post_lang);
    $finish = static function ($status) use ($redirect, $post_lang, $direct_ua) {
        nocache_headers();
        header('X-Robots-Tag: noindex, nofollow', true);
        if ($direct_ua) {
            $GLOBALS['mrseo_ua_contact_result'] = $status;
            return;
        }
        $url = mrseo_contact_status_url($redirect, $post_lang, $status);
        wp_safe_redirect($url . ($post_lang === 'uk' ? '#contact-status' : ''), 303);
        exit;
    };
    $origin = get_http_origin();
    $home = wp_parse_url(home_url());
    $home_origin = $home['scheme'] . '://' . $home['host'];
    if (isset($home['port']) && $home['port'] !== ($home['scheme'] === 'https' ? 443 : 80)) {
        $home_origin .= ':' . $home['port'];
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        || ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site'
        || ($origin && strcasecmp($origin, $home_origin) !== 0)
        || !wp_verify_nonce(mrseo_contact_input($_POST, 'mrseo_nonce', 64), 'mrseo_contact_submit')
        || !empty($_POST['contact_company_extra'])) return $finish('invalid');

    $name = mb_substr(sanitize_text_field(mrseo_contact_input($_POST, 'contact_name', 360)), 0, 90);
    $email = sanitize_email(mrseo_contact_input($_POST, 'contact_email', 254));
    $site = esc_url_raw(mrseo_contact_input($_POST, 'contact_site', 300), array('http', 'https'));
    $message = mb_substr(sanitize_textarea_field(mrseo_contact_input($_POST, 'contact_message', 12000)), 0, 3000);
    if (!$name || !is_email($email) || mb_strlen($message) < 10) return $finish('invalid');

    $source = $redirect;
    $source_path = mrseo_contact_input($_POST, 'contact_source', 320);
    if ($source_path !== '') {
        foreach (mrseo_i18n_inventory() as $entry) {
            if ($entry['language'] === $post_lang && wp_parse_url($entry['canonical'], PHP_URL_PATH) === $source_path) {
                $source = $entry['canonical'];
                break;
            }
        }
    }
    $details = array('Locale' => $post_lang, 'Hreflang' => $locales[$post_lang],
        'Source' => $source, 'UTM' => mrseo_contact_utm($_POST));
    $fingerprint = hash_hmac('sha256', wp_json_encode(array($post_lang, $name, strtolower($email), $site, $message)), wp_salt('nonce'));
    $ip = filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP) ?: 'unknown';
    $rate_key = 'mrseo_form_' . hash_hmac('sha256', $ip, wp_salt('nonce'));
    $mail_locale = strtoupper($post_lang);
    $body = "Язык заявки: $mail_locale\nСтраница: $source\nИмя: $name\nEmail: $email\nСайт: $site\n\n$message";

    $result = mrseo_with_enquiry_lock('submission', $fingerprint, static function () use ($fingerprint, $rate_key, $post_lang, $body, $details) {
        if (mrseo_recent_enquiry($fingerprint)) return 'received';
        return mrseo_with_enquiry_lock('rate', $rate_key, static function () use ($rate_key, $post_lang, $body, $details, $fingerprint) {
            if (get_transient($rate_key)) return 'error';
            if (!mrseo_turnstile_verify($post_lang)) return 'challenge';
            $id = mrseo_store_enquiry($body, $details, $fingerprint);
            if (!$id || is_wp_error($id)) return 'error';
            set_transient($rate_key, 1, 90);
            return (int) $id;
        });
    });
    if (is_int($result)) {
        mrseo_send_enquiry($result, $post_lang, $email, $body);
        $result = 'received';
    }
    return $finish($result ?: 'error');
}
add_action('admin_post_nopriv_mrseo_contact','mrseo_handle_contact');
add_action('admin_post_mrseo_contact','mrseo_handle_contact');
// Direct frontend submission avoids hosting/security redirects of wp-admin/admin-post.php.
add_action('template_redirect',static function(){
 if(!in_array(mrseo_locale(),array('uk','ru','en','pl'),true)||mrseo_slug()!=='contact'||($_SERVER['REQUEST_METHOD']??'')!=='POST')return;
 if(sanitize_key(mrseo_contact_input($_POST, 'action', 40))!=='mrseo_contact')return;
 if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
 nocache_headers();
 mrseo_handle_contact(true);
},-100);
add_filter('redirect_canonical',static function($url){return isset($GLOBALS['mrseo_ua_contact_result'])?false:$url;},130);

/** Permanent exclusion of previews, including query aliases. */
function mrseo_private_concept_route() {
    return in_array(mrseo_slug(), array('orbit-lab', 'orbit-light'), true)
        || (function_exists('mrseo_premium_tech_preview_request') && mrseo_premium_tech_preview_request())
        || mrseo_signature_preview_request()
        || (bool) get_query_var('mrseo_design_preview');
}

/** A separate WordPress approval must match the release and its exact locale set. */
function mrseo_indexing_release_key() {
    if (!defined('MRSEO_INDEXING_RELEASE') || !is_string(MRSEO_INDEXING_RELEASE)
        || !preg_match('/^[a-zA-Z0-9_-]{8,80}$/D', MRSEO_INDEXING_RELEASE)
        || !defined('MRSEO_INDEXING_LOCALES') || !is_array(MRSEO_INDEXING_LOCALES)
        || !MRSEO_INDEXING_LOCALES) {
        return '';
    }
    foreach (MRSEO_INDEXING_LOCALES as $locale) {
        if (!is_string($locale)) return '';
        // Keep the approved 2026-12-13 release hash valid after retiring only ru-MD.
        // This does not grant indexing: the retired locale has no inventory entry.
        if (!isset(mrseo_i18n_locale_codes()[$locale])
            && !($locale === 'md-ru' && MRSEO_INDEXING_RELEASE === 'indexing-release-1-0')) return '';
    }
    $locales = array_values(array_unique(MRSEO_INDEXING_LOCALES));
    sort($locales, SORT_STRING);
    return hash('sha256', MRSEO_INDEXING_RELEASE . ':' . implode(',', $locales));
}

function mrseo_indexing_allowed() {
    if (is_admin() || is_404() || is_preview() || is_feed() || is_search()
        || mrseo_private_concept_route()
        || !in_array($_SERVER['REQUEST_METHOD'] ?? '', array('GET', 'HEAD'), true)) {
        return false;
    }
    $release = mrseo_indexing_release_key();
    if ($release === '' || (string) get_option('blog_public') !== '1'
        || !hash_equals($release, (string) get_option('mrseo_indexing_approval', ''))) {
        return false;
    }
    $entry = mrseo_i18n_current_entry();
    return $entry && in_array($entry['language'], MRSEO_INDEXING_LOCALES, true)
        && ($_SERVER['REQUEST_URI'] ?? '') === wp_parse_url($entry['canonical'], PHP_URL_PATH);
}

add_filter('wp_robots', static function ($robots) {
    if (!mrseo_indexing_allowed()) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
        unset($robots['index'], $robots['follow']);
    }
    return $robots;
}, PHP_INT_MAX);

add_action('send_headers', static function () {
    if (!mrseo_indexing_allowed()) {
        header('X-Robots-Tag: noindex, nofollow', true);
        if (!empty($_SERVER['QUERY_STRING'])) nocache_headers();
    }
}, PHP_INT_MAX);

function mrseo_indexing_cache_changed($option) {
    if (!in_array($option, array('mrseo_indexing_approval', 'blog_public'), true)) return;
    wp_cache_flush();
    do_action('mrseo_indexing_cache_purge');
}
add_action('added_option', 'mrseo_indexing_cache_changed');
add_action('updated_option', 'mrseo_indexing_cache_changed');
add_action('deleted_option', 'mrseo_indexing_cache_changed');

/** Crawlers must be able to fetch pages to observe both robots directives. */
add_filter('robots_txt', static function () {
    return "User-agent: *\nAllow: /\nSitemap: " . home_url('/mrseo-locales-sitemap.xml') . "\n";
}, 99);

/**
 * Unlisted design-only preview. Do not add to service registries, menus,
 * sitemap, canonical/hreflang or the main WordPress page inventory.
 * Existing routes remain untouched; this explicitly scoped hook only matches
 * the exact Ukrainian /premium-tech-preview/ path.
 */
function mrseo_premium_tech_preview_request() {
 return trim((string)parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH),'/')==='premium-tech-preview';
}
add_action('init', static function () {
 add_rewrite_rule('^premium-tech-preview/?$', 'index.php?mrseo_design_preview=1', 'top');
 if (get_option('mrseo_premium_preview_rewrite_v1') !== 'ready') {
  flush_rewrite_rules(false);
  update_option('mrseo_premium_preview_rewrite_v1','ready',false);
 }
}, 12);
add_filter('query_vars',static function($vars){$vars[]='mrseo_design_preview';return $vars;},20);
// Independent review URL: no reliance on query-string cache handling.
function mrseo_signature_preview_request(){
 return trim((string)parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH),'/')==='seo-signature-preview';
}
add_action('init',static function(){
 add_rewrite_rule('^seo-signature-preview/?
add_filter('pre_handle_404',static function($pre){return mrseo_premium_tech_preview_request()?true:$pre;},120);
add_filter('redirect_canonical',static function($url){return mrseo_premium_tech_preview_request()?false:$url;},120);
add_filter('template_include',static function($template){
 return mrseo_premium_tech_preview_request()
  ?get_template_directory().'/premium-tech-preview.php':$template;
},120);
add_filter('pre_get_document_title',static function($title){
 return mrseo_premium_tech_preview_request()
  ?'Premium Tech — SEO Design Preview | MrSeo.tech':$title;
},120);

// Late, UA-only consistency layer. Never load on the homepage or private concept routes.
function mrseo_ua_unified_style_enabled(){
 return mrseo_locale()==='uk' && !in_array(mrseo_slug(),array('','orbit-lab','orbit-light'),true) && !is_404();
}
add_action('wp_enqueue_scripts',static function(){
 if(!mrseo_ua_unified_style_enabled())return;
 wp_enqueue_style('mrseo-ua-unified-style',get_template_directory_uri().'/assets/ua-unified-style.css',array('mrseo-style'),'2.1.0');
},999);

require_once get_template_directory().'/inc/ua-service-sequence-v2.php';

/** UA phone-only readability layer. The approved /seo/ pilot remains its own stylesheet. */
add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='uk'||is_404())return;
 $entry=mrseo_i18n_current_entry();
 $slug=$entry['slug']??null;
 if($slug===null||$slug==='seo'||isset(mrseo_ua_retired_services()[$slug]))return;
 $hs_key=function_exists('mrseo_hs_key')?mrseo_hs_key():null;
 $dev=function_exists('mrseo_ua_dev_new_page')?mrseo_ua_dev_new_page($slug):null;
 if(!isset(mrseo_ua_semantic_map()[$slug])&&!$hs_key&&!$dev)return;
 wp_enqueue_style('mrseo-ua-mobile-compact',get_template_directory_uri().'/assets/ua-mobile-compact.css',array('mrseo-style'),'1.0.4','(max-width: 680px)');
 wp_enqueue_script('mrseo-ua-mobile-compact',get_template_directory_uri().'/assets/ua-mobile-compact.js',array(),'1.0.0',true);
},1200);
,'index.php?mrseo_design_preview=signature','top');
},13);
add_action('init',static function(){
 if(get_option('mrseo_signature_preview_rewrite_v1')!=='ready'){
  flush_rewrite_rules(false);
  update_option('mrseo_signature_preview_rewrite_v1','ready',false);
 }
},99);
add_filter('pre_handle_404',static function($pre){
 if(!mrseo_signature_preview_request())return $pre;
 global $wp_query;
 if($wp_query)$wp_query->is_404=false;
 status_header(200);
 return true;
},PHP_INT_MAX);
add_filter('redirect_canonical',static function($url){
 return mrseo_signature_preview_request()?false:$url;
},PHP_INT_MAX);
add_action('template_redirect',static function(){
 if(!mrseo_signature_preview_request())return;
 if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
 nocache_headers();
 status_header(200);
 header('X-Robots-Tag: noindex, nofollow',true);
},-1000);
add_filter('template_include',static function($template){
 return mrseo_signature_preview_request()?get_template_directory().'/inc/signature-seo-preview.php':$template;
},PHP_INT_MAX);
add_filter('pre_get_document_title',static function($title){
 return mrseo_signature_preview_request()?'Комплексне SEO — Signature Preview | MrSeo.tech':$title;
},PHP_INT_MAX);
add_filter('pre_handle_404',static function($pre){return mrseo_premium_tech_preview_request()?true:$pre;},120);
add_filter('redirect_canonical',static function($url){return mrseo_premium_tech_preview_request()?false:$url;},120);
add_filter('template_include',static function($template){
 return mrseo_premium_tech_preview_request()
  ?get_template_directory().'/premium-tech-preview.php':$template;
},120);
add_filter('pre_get_document_title',static function($title){
 return mrseo_premium_tech_preview_request()
  ?'Premium Tech — SEO Design Preview | MrSeo.tech':$title;
},120);

// Late, UA-only consistency layer. Never load on the homepage or private concept routes.
function mrseo_ua_unified_style_enabled(){
 return mrseo_locale()==='uk' && !in_array(mrseo_slug(),array('','orbit-lab','orbit-light'),true) && !is_404();
}
add_action('wp_enqueue_scripts',static function(){
 if(!mrseo_ua_unified_style_enabled())return;
 wp_enqueue_style('mrseo-ua-unified-style',get_template_directory_uri().'/assets/ua-unified-style.css',array('mrseo-style'),'2.1.0');
},999);

require_once get_template_directory().'/inc/ua-service-sequence-v2.php';

/** UA phone-only readability layer. The approved /seo/ pilot remains its own stylesheet. */
add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='uk'||is_404())return;
 $entry=mrseo_i18n_current_entry();
 $slug=$entry['slug']??null;
 if($slug===null||$slug==='seo'||isset(mrseo_ua_retired_services()[$slug]))return;
 $hs_key=function_exists('mrseo_hs_key')?mrseo_hs_key():null;
 $dev=function_exists('mrseo_ua_dev_new_page')?mrseo_ua_dev_new_page($slug):null;
 if(!isset(mrseo_ua_semantic_map()[$slug])&&!$hs_key&&!$dev)return;
 wp_enqueue_style('mrseo-ua-mobile-compact',get_template_directory_uri().'/assets/ua-mobile-compact.css',array('mrseo-style'),'1.0.4','(max-width: 680px)');
 wp_enqueue_script('mrseo-ua-mobile-compact',get_template_directory_uri().'/assets/ua-mobile-compact.js',array(),'1.0.0',true);
},1200);
