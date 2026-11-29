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
require_once get_template_directory() . '/inc/it-service-routing.php';
require_once get_template_directory() . '/inc/es-service-routing.php';
require_once get_template_directory() . '/inc/nl-service-routing.php';
require_once get_template_directory() . '/inc/ro-service-routing.php';
require_once get_template_directory() . '/inc/cs-service-routing.php';
require_once get_template_directory() . '/inc/pt-service-routing.php';
require_once get_template_directory() . '/inc/sv-service-routing.php';
require_once get_template_directory() . '/inc/da-service-routing.php';
require_once get_template_directory() . '/inc/final-market-services.php';
require_once get_template_directory() . '/inc/uk-market-routing.php';
require_once get_template_directory() . '/inc/international-seo.php';
require_once get_template_directory() . '/inc/ru-semantic-map.php';
require_once get_template_directory() . '/inc/ru-parity-routes.php';
require_once get_template_directory() . '/inc/horoshop-premium-routes.php';
require_once get_template_directory() . '/inc/category-orbit.php';
require_once get_template_directory() . '/inc/privacy-page.php';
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
 if(function_exists('mrseo_pl_service_route') && mrseo_pl_service_route()){
  wp_enqueue_style('mrseo-pl-services',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-pl-unique-scenes',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-pl-services'),'1.0.0');
 }
 if(function_exists('mrseo_de_service_route') && mrseo_de_service_route()){
  wp_enqueue_style('mrseo-de-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-de-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-de-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-de-services',get_template_directory_uri().'/assets/de-services.css',array('mrseo-de-art-base'),'1.0.0');
 }
 if(function_exists('mrseo_fr_service_route') && mrseo_fr_service_route()){
  wp_enqueue_style('mrseo-fr-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-fr-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-fr-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-fr-services',get_template_directory_uri().'/assets/fr-services.css',array('mrseo-fr-art-base'),'1.0.0');
 }
 if(function_exists('mrseo_it_service_route') && mrseo_it_service_route()){
  wp_enqueue_style('mrseo-it-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-it-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-it-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-it-services',get_template_directory_uri().'/assets/it-services.css',array('mrseo-it-art-base'),'1.0.0');
 }
 if(function_exists('mrseo_es_service_route') && mrseo_es_service_route()){
  wp_enqueue_style('mrseo-es-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-es-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-es-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-es-services',get_template_directory_uri().'/assets/es-services.css',array('mrseo-es-art-base'),'1.0.1');
  wp_enqueue_script('mrseo-es-hero-contact',get_template_directory_uri().'/assets/es-service-hero-contact.js',array(),'1.0.0',true);
 }
 if(function_exists('mrseo_nl_service_route') && mrseo_nl_service_route()){
  wp_enqueue_style('mrseo-nl-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-nl-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-nl-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-nl-services',get_template_directory_uri().'/assets/nl-services.css',array('mrseo-nl-art-base'),'1.0.0');
  wp_enqueue_script('mrseo-nl-hero-contact',get_template_directory_uri().'/assets/nl-service-hero-contact.js',array(),'1.0.0',true);
 }
 if(function_exists('mrseo_ro_service_route') && mrseo_ro_service_route()){
  wp_enqueue_style('mrseo-ro-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-ro-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-ro-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-ro-services',get_template_directory_uri().'/assets/ro-services.css',array('mrseo-ro-art-base'),'1.0.0');
  wp_enqueue_script('mrseo-ro-hero-contact',get_template_directory_uri().'/assets/ro-service-hero-contact.js',array(),'1.0.0',true);
 }
 if(function_exists('mrseo_cs_service_route') && mrseo_cs_service_route()){
  wp_enqueue_style('mrseo-cs-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-cs-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-cs-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-cs-services',get_template_directory_uri().'/assets/cs-services.css',array('mrseo-cs-art-base'),'1.0.0');
  wp_enqueue_script('mrseo-cs-hero-contact',get_template_directory_uri().'/assets/cs-service-hero-contact.js',array(),'1.0.0',true);
 }
 if(function_exists('mrseo_pt_service_route') && mrseo_pt_service_route()){
  wp_enqueue_style('mrseo-pt-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-pt-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-pt-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-pt-services',get_template_directory_uri().'/assets/pt-services.css',array('mrseo-pt-art-base'),'1.0.0');
  wp_enqueue_script('mrseo-pt-hero-contact',get_template_directory_uri().'/assets/pt-service-hero-contact.js',array(),'1.0.0',true);
 }
 if(function_exists('mrseo_sv_service_route') && mrseo_sv_service_route()){
  wp_enqueue_style('mrseo-sv-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-sv-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-sv-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-sv-services',get_template_directory_uri().'/assets/sv-services.css',array('mrseo-sv-art-base'),'1.0.0');
  wp_enqueue_script('mrseo-sv-hero-contact',get_template_directory_uri().'/assets/sv-service-hero-contact.js',array(),'1.0.0',true);
 }
 if(function_exists('mrseo_da_service_route') && mrseo_da_service_route()){
  wp_enqueue_style('mrseo-da-services-base',get_template_directory_uri().'/assets/pl-services.css',array('mrseo-international'),'1.0.0');
  wp_enqueue_style('mrseo-da-art-base',get_template_directory_uri().'/assets/pl-unique-scenes.css',array('mrseo-da-services-base'),'1.0.0');
  wp_enqueue_style('mrseo-da-services',get_template_directory_uri().'/assets/da-services.css',array('mrseo-da-art-base'),'1.0.0');
  wp_enqueue_script('mrseo-da-hero-contact',get_template_directory_uri().'/assets/da-service-hero-contact.js',array(),'1.0.0',true);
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
 if(in_array(mrseo_locale(),array('pl','de'),true)
    || (function_exists('mrseo_fr_service_route') && mrseo_fr_service_route())
    || (function_exists('mrseo_it_service_route') && mrseo_it_service_route())
    || (function_exists('mrseo_es_service_route') && mrseo_es_service_route())
     || (function_exists('mrseo_nl_service_route') && mrseo_nl_service_route())
     || (function_exists('mrseo_ro_service_route') && mrseo_ro_service_route())
     || (function_exists('mrseo_cs_service_route') && mrseo_cs_service_route())
     || (function_exists('mrseo_pt_service_route') && mrseo_pt_service_route())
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
 if(in_array(mrseo_locale(),array('uk','ru'),true) && in_array(mrseo_slug(),array('about','portfolio','contact','web-development'),true)){
  $ua_polish_deps=mrseo_slug()==='about'?array('mrseo-about'):(mrseo_slug()==='web-development'?array('mrseo-development'):array('mrseo-style'));
  wp_enqueue_style('mrseo-uk-polish',get_template_directory_uri().'/assets/uk-interior-polish.css',$ua_polish_deps,'1.0.0');
 }
 // Final five Ukrainian interior pages: reuse the proven service infographic CSS
 // on audit/PMax only; editorial layout CSS remains isolated to UA.
 if(mrseo_locale()==='uk' && in_array(mrseo_slug(),array('seo-audit','performance-max'),true)){
  $ua_final_base=mrseo_slug()==='seo-audit'?'mrseo-ukaudit':'mrseo-uk-rest';
  wp_enqueue_style('mrseo-ua-four-service-visuals',
   get_template_directory_uri().'/assets/ua-four-service-visuals.css',array($ua_final_base),'1.0.0');
 }
 if(mrseo_locale()==='uk' && in_array(mrseo_slug(),array('seo-audit','performance-max','about','portfolio','contact'),true)){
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
   get_template_directory_uri().'/assets/en-gb-interiors.css',array('mrseo-style'),'1.1.0');
  wp_enqueue_script('mrseo-en-gb-service-motion',get_template_directory_uri().'/assets/en-gb-service-motion.js',array(),'1.0.0',true);
 }
 // Shared compact language dropdown, loaded after both header variants' styles.
 wp_enqueue_style('mrseo-language-dropdown',get_template_directory_uri().'/assets/language-dropdown.css',array('mrseo-style'),'1.0.2');
 wp_enqueue_style('mrseo-services-menu-toggle',get_template_directory_uri().'/assets/services-menu-toggle.css',array('mrseo-style'),'2.6.0');
 if(mrseo_locale()==='uk'){
  wp_enqueue_style('mrseo-ua-simple-menu',get_template_directory_uri().'/assets/ua-simple-menu.css',array('mrseo-services-menu-toggle'),'1.1.0');
  wp_enqueue_style('mrseo-ua-catalog-header',get_template_directory_uri().'/assets/ua-catalog-header.css',array('mrseo-ua-simple-menu'),'4.0.1');
 }
 wp_enqueue_style('mrseo-footer-contact-channels',get_template_directory_uri().'/assets/footer-contact-channels.css',array('mrseo-style'),'1.0.0');
 // After theme/intl footer styles: fix the old .footer .container flex layout and normalize full-width footer.
 wp_enqueue_style('mrseo-footer-layout-premium',get_template_directory_uri().'/assets/footer-layout-premium.css',array('mrseo-footer-contact-channels'),'1.0.0');
 wp_enqueue_script('mrseo-ui',get_template_directory_uri().'/assets/site.js',array(),'3.7.5',true);
 wp_enqueue_style('mrseo-contact-ui',get_template_directory_uri().'/assets/contact-ui.css',array('mrseo-footer-layout-premium'),'1.0.5');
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

/** Simple contact form handler; mail delivery depends on server configuration. */
function mrseo_handle_contact($direct_ua=false) {
 $post_lang=sanitize_key(wp_unslash($_POST['mrseo_lang']??'uk'));
 $post_lang=in_array($post_lang,array('uk','ru','en','pl','de','fr','it','es','nl','ro','cs','pt','sv','da','fi','hu','sk','el','bg','hr'),true)?$post_lang:'uk';
 if($direct_ua)$post_lang=mrseo_locale();
 $redirect=mrseo_url('contact',$post_lang);
 $finish=static function($status)use($redirect,$post_lang,$direct_ua){
  if($direct_ua){
   // Return the result in this POST response; no redirect/query-string dependency.
   $GLOBALS['mrseo_ua_contact_result']=$status;
   nocache_headers();
   return;
  }
  $url=add_query_arg('message_status',$status,$redirect);
  if($post_lang==='uk')$url.='#contact-status';
  wp_safe_redirect($url,303);exit;
 };
 if ($_SERVER['REQUEST_METHOD']!=='POST' || !isset($_POST['mrseo_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mrseo_nonce'])),'mrseo_contact_submit')) {return $finish('invalid');}
 if(!empty($_POST['contact_company_extra'])) {
  if(in_array($post_lang,array('uk','ru','en'),true))return $finish('invalid');
  wp_safe_redirect($redirect);exit;
 }
 $name=mb_substr(sanitize_text_field(wp_unslash($_POST['contact_name']??'')),0,90);
 $email=sanitize_email(wp_unslash($_POST['contact_email']??''));
 $site=esc_url_raw(wp_unslash($_POST['contact_site']??''));
 $message=mb_substr(sanitize_textarea_field(wp_unslash($_POST['contact_message']??'')),0,3000);
 if(!$name || !is_email($email) || mb_strlen($message)<10){return $finish('invalid');}
 $ip=isset($_SERVER['REMOTE_ADDR'])?sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])):'';
 $rate_key='mrseo_form_'.md5($ip);
 if(get_transient($rate_key)){return $finish('error');}
 if(!mrseo_turnstile_verify($post_lang))return $finish('challenge');
 set_transient($rate_key,1,90);
 $mail_locale=in_array($post_lang,array('uk','ru','en','pl','de','fr','it','es','nl','ro','cs','pt','sv','da','fi','hu','sk','el','bg','hr'),true)?strtoupper($post_lang):'UK';
 $body="Язык заявки: $mail_locale\nСтраница: $redirect\nИмя: $name\nEmail: $email\nСайт: $site\n\n$message";
 $subject='Заявка MrSeo.tech ['.$mail_locale.']';
 // Save first for UA, RU and UK. A mail transport failure must not lose a real enquiry.
 $enquiry_id=in_array($post_lang,array('uk','ru','en'),true)?mrseo_store_ua_enquiry($body):0;
 if(in_array($post_lang,array('uk','ru','en'),true)&&!$enquiry_id){delete_transient($rate_key);return $finish('error');}
 if($enquiry_id)$subject.=' '.get_the_title($enquiry_id);
 $recipient=in_array($post_lang,array('uk','ru','en'),true)?array('mrseo.com.ua@gmail.com','chessnok@ukr.net'):'hello@mrseo.tech';
 try{$ok=wp_mail($recipient,$subject,$body,array('From: MrSeo.tech <hello@mrseo.tech>','Reply-To: '.$email));}
 catch(Throwable $e){$ok=false;}
 if($enquiry_id){
  update_post_meta($enquiry_id,'_mrseo_mail_state',$ok?'accepted':'failed');
  return $finish('received');
 }
 return $finish($ok?'sent':'error');
}
add_action('admin_post_nopriv_mrseo_contact','mrseo_handle_contact');
add_action('admin_post_mrseo_contact','mrseo_handle_contact');
// Direct frontend submission avoids hosting/security redirects of wp-admin/admin-post.php.
add_action('template_redirect',static function(){
 if(!in_array(mrseo_locale(),array('uk','ru','en'),true)||mrseo_slug()!=='contact'||($_SERVER['REQUEST_METHOD']??'')!=='POST')return;
 if(sanitize_key(wp_unslash($_POST['action']??''))!=='mrseo_contact')return;
 if(!defined('DONOTCACHEPAGE'))define('DONOTCACHEPAGE',true);
 nocache_headers();
 mrseo_handle_contact(true);
},-100);
add_filter('redirect_canonical',static function($url){return isset($GLOBALS['mrseo_ua_contact_result'])?false:$url;},130);

/**
 * Permanent noindex for internal design concepts. This remains ACTIVE after
 * global staging noindex is removed during an approved public launch.
 * Never list these concept routes in the international XML sitemap.
 */
function mrseo_private_concept_route() {
    return in_array(mrseo_slug(), array('orbit-lab', 'orbit-light'), true) || (function_exists('mrseo_premium_tech_preview_request') && mrseo_premium_tech_preview_request());
}
add_filter('wp_robots', function($robots) {
    if (mrseo_private_concept_route()) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
        unset($robots['index'], $robots['follow']);
    }
    return $robots;
}, 90);
add_action('send_headers', function() {
    if (!is_admin() && mrseo_private_concept_route()) {
        header('X-Robots-Tag: noindex, nofollow', true);
    }
}, 90);

/**
 * Staging protection. Remove only during an explicitly approved launch.
 * This applies regardless of the WordPress "discourage search engines" setting.
 */
add_filter('wp_robots', function($robots) {
    $robots['noindex'] = true;
    $robots['nofollow'] = true;
    unset($robots['index'], $robots['follow']);
    return $robots;
}, 99);
add_action('send_headers', function() {
    if (!is_admin()) header('X-Robots-Tag: noindex, nofollow', true);
});

/**
 * Let automated readers fetch public pages while indexing stays disabled.
 * WordPress only serves this virtual robots.txt when no physical robots.txt exists.
 * Keep the separate wp_robots and X-Robots-Tag noindex safeguards above.
 */
function mrseo_public_robots_during_development($output, $public) {
    return "User-agent: *\nAllow: /\n";
}
add_filter('robots_txt', 'mrseo_public_robots_during_development', 99, 2);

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
