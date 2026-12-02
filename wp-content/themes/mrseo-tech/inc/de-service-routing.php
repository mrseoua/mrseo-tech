<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/de-service-content.php';
require_once __DIR__.'/de-native-components.php';
require_once __DIR__.'/de-native-labels.php';
/** Exact original German service URLs; shared core routes remain handled by WP. */
function mrseo_de_service_route(){
 if(mrseo_locale()!=='de')return false;
 $slug=mrseo_slug();
 if(!in_array($slug,mrseo_de_service_slugs(),true))return false;
 $path=trim(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/','/');
 return $path==='de/'.$slug;
}
add_action('init',function(){
 $part=implode('|',array_map('preg_quote',mrseo_de_service_slugs()));
 add_rewrite_rule('^de/('.$part.')/?$','index.php?mrseo_lang=de&mrseo_service=$matches[1]','top');
},11);
add_filter('pre_handle_404',function($pre){return mrseo_de_service_route()?true:$pre;},95);
add_filter('template_include',function($template){
 if(mrseo_locale()!=='de')return $template;
 $slug=mrseo_slug();
 if(!mrseo_de_service_route()){
  if(!mrseo_valid_route())return $template;
  $editorial=array(''=>'home-uk-premium.php','about'=>'about-localized.php','contact'=>'contact-localized.php','portfolio'=>'experience-uk.php');
  return isset($editorial[$slug])?get_template_directory().'/'.$editorial[$slug]:$template;
 }
 $file=match(true){
  in_array($slug,array('seo','google-ads','web-development'),true)=>'premium-ua-interior.php',
  $slug==='client-portals'=>'ua-dev-new-landing.php',
  mrseo_native_seo_scene($slug)!==null=>'premium-seo-cluster.php',
  default=>'premium-ua-commercial.php',
 };
 return get_template_directory().'/'.$file;
},110);
add_filter('pre_get_document_title',function($title){
 $page=mrseo_de_service_route()?mrseo_de_service_page():null;
 return $page?$page['title']:$title;
},110);
add_action('wp_head',function(){
 if(!mrseo_de_service_route())return;
 $page=mrseo_de_service_page();
 echo '<meta name="description" content="'.esc_attr($page['description']).'">'."\n";
 // Canonical/hreflang are registered by international-seo.php only.
},3);
add_action('init',function(){
 if(get_option('mrseo_de_service_rules_v2')!=='ready'){
  flush_rewrite_rules(false);
  update_option('mrseo_de_service_rules_v2','ready',false);
 }
},35);

add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='de')return;
 $uri=get_template_directory_uri().'/assets/';
 if(in_array(mrseo_slug(),array('about','contact','portfolio','privacy'),true)){
  mrseo_native_styles('mrseo-style',false);
 }
 if(in_array(mrseo_slug(),array('about','contact'),true)){
  wp_enqueue_style('mrseo-de-editorial-finish',$uri.'ua-nondev-premium-finish.css',array('mrseo-pue'),'1.0.0');
 }
 if(mrseo_de_service_route()){
  $contrast=file_get_contents(get_template_directory().'/assets/pl-final-cta-contrast.css');
  wp_add_inline_style('mrseo-style',str_replace('html[lang="pl"]','html[lang="de"]',$contrast));
 }
},999);
