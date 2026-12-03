<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/es-service-content.php';
require_once __DIR__.'/es-native-components.php';
require_once __DIR__.'/es-native-labels.php';
/** Exact Spanish service paths. */
function mrseo_es_service_route(){
 if(mrseo_locale()!=='es')return false;
 $slug=mrseo_slug();
 if(!in_array($slug,mrseo_es_service_slugs(),true))return false;
 $path=trim(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/','/');
 return $path==='es/'.$slug;
}
add_action('init',function(){
 $part=implode('|',array_map('preg_quote',mrseo_es_service_slugs()));
 add_rewrite_rule('^es/('.$part.')/?$','index.php?mrseo_lang=es&mrseo_service=$matches[1]','top');
},11);
add_filter('pre_handle_404',function($pre){return mrseo_es_service_route()?true:$pre;},135);
add_filter('redirect_canonical',function($canonical){return mrseo_es_service_route()?false:$canonical;},135);
add_filter('template_include',function($template){
 if(mrseo_locale()!=='es')return $template;
 $slug=mrseo_slug();
 if(!mrseo_es_service_route()){
  if(!mrseo_eu_route())return $template;
  $editorial=array(''=>'home-uk-premium.php','about'=>'about-localized.php','contact'=>'contact-localized.php','portfolio'=>'experience-uk.php','privacy'=>'privacy-localized.php');
  return isset($editorial[$slug])?get_template_directory().'/'.$editorial[$slug]:$template;
 }
 $file=match(true){
  in_array($slug,array('seo','google-ads','web-development'),true)=>'premium-ua-interior.php',
  $slug==='client-portals'=>'ua-dev-new-landing.php',
  mrseo_native_seo_scene($slug)!==null=>'premium-seo-cluster.php',
  default=>'premium-ua-commercial.php',
 };
 return get_template_directory().'/'.$file;
},200);
add_filter('pre_get_document_title',function($title){
 $page=mrseo_es_service_route()?mrseo_es_service_page():null;
 return $page?$page['title']:$title;
},200);
add_action('wp_head',function(){
 if(!mrseo_es_service_route())return;
 $page=mrseo_es_service_page();
 echo '<meta name="description" content="'.esc_attr($page['description']).'">'."\n";
},3);
add_action('init',function(){
 if(get_option('mrseo_es_service_rules_v2')!=='ready'){
  flush_rewrite_rules(false);
  update_option('mrseo_es_service_rules_v2','ready',false);
 }
},35);

add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='es')return;
 if(in_array(mrseo_slug(),array('about','contact','portfolio','privacy'),true)){
  mrseo_native_styles('mrseo-style',false);
 }
 if(in_array(mrseo_slug(),array('about','contact'),true)){
  wp_enqueue_style('mrseo-es-editorial-finish',get_template_directory_uri().'/assets/ua-nondev-premium-finish.css',array('mrseo-pue'),'1.0.0');
 }
 if(mrseo_es_service_route()){
  $contrast=file_get_contents(get_template_directory().'/assets/pl-final-cta-contrast.css');
  wp_add_inline_style('mrseo-style',str_replace('html[lang="pl"]','html[lang="es-ES"]',$contrast));
 }
},999);
