<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/el-service-content.php';
require_once __DIR__.'/el-native-components.php';
require_once __DIR__.'/el-native-labels.php';
/** Exact Greek service paths. */
function mrseo_el_service_route(){
 if(mrseo_locale()!=='el')return false;
 $slug=mrseo_slug();
 if(!in_array($slug,mrseo_el_service_slugs(),true))return false;
 $path=trim(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/','/');
 return $path==='el/'.$slug;
}
add_action('init',function(){
 $part=implode('|',array_map('preg_quote',mrseo_el_service_slugs()));
 add_rewrite_rule('^el/('.$part.')/?$','index.php?mrseo_lang=el&mrseo_service=$matches[1]','top');
},11);
add_filter('pre_handle_404',function($pre){return mrseo_el_service_route()?true:$pre;},135);
add_filter('redirect_canonical',function($canonical){return mrseo_el_service_route()?false:$canonical;},135);
/**
 * Point the published generic Greek fragments at their equivalent native sections.
 * The aliases carry no styles and preserve the original Ukrainian markup.
 */
function mrseo_el_preserve_legacy_fragments(string $html): string {
 $targets=match(mrseo_slug()){
  'seo','ecommerce-seo','seo-audit','google-ads','analytics','web-development','website-design','online-shop-development'=>array(
   'eu-checks'=>'<section\b[^>]*data-ua-stage="problems"[^>]*>',
   'eu-diagnostic'=>'<section\b[^>]*data-ua-stage="work"[^>]*>',
  ),
  'about'=>array('eu-checks'=>'<section\b[^>]*class="about-method"[^>]*>','eu-diagnostic'=>'<section\b[^>]*class="about-fit"[^>]*>'),
  'portfolio'=>array('eu-checks'=>'<section\b[^>]*class="mx-wrap mx-policy"[^>]*>','eu-diagnostic'=>'<section\b[^>]*class="mx-wrap mx-skills"[^>]*>'),
  'contact'=>array('eu-contact-form'=>'<form\b[^>]*id="contact-form"[^>]*>'),
  default=>array(),
 };
 foreach($targets as $id=>$target){
  $html=preg_replace('~'.$target.'~','$0<span id="'.$id.'" aria-hidden="true"></span>',$html,1);
 }
 return $html;
}

add_filter('template_include',function($template){
 if(mrseo_locale()!=='el')return $template;
 $slug=mrseo_slug();
 if(in_array($slug,array('seo','ecommerce-seo','seo-audit','google-ads','analytics','web-development','website-design','online-shop-development','about','contact','portfolio'),true)){
  ob_start('mrseo_el_preserve_legacy_fragments');
 }
 if(!mrseo_el_service_route()){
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
 $page=mrseo_el_service_route()?mrseo_el_service_page():null;
 return $page?$page['title']:$title;
},200);
add_action('wp_head',function(){
 if(!mrseo_el_service_route())return;
 $page=mrseo_el_service_page();
 echo '<meta name="description" content="'.esc_attr($page['description']).'">'."\n";
},3);
// Use the exact Greek canonical and the same copy as the page metadata.
add_action('wp_head',function(){
 if(mrseo_locale()!=='el')return;
 $entry=mrseo_i18n_current_entry();
 if(!$entry)return;
 $slug=$entry['slug'];
 $service=mrseo_el_service_page($slug);
 $data=array(
  '@context'=>'https://schema.org',
  '@type'=>match($slug){'about'=>'AboutPage','contact'=>'ContactPage',default=>'WebPage'},
  'url'=>$entry['canonical'],
  'name'=>wp_get_document_title(),
  'inLanguage'=>'el-GR',
 );
 if($service)$data['mainEntity']=array(
  '@type'=>'Service',
  'name'=>explode(' | ',$service['title'])[0],
  'description'=>$service['description'],
  'url'=>$entry['canonical'],
  'provider'=>array('@type'=>'Organization','name'=>'MrSeo.tech','url'=>home_url('/')),
  'areaServed'=>array('@type'=>'Country','name'=>'Greece'),
 );
 echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE).'</script>'."\n";
},6);
add_action('init',function(){
 if(get_option('mrseo_el_service_rules_v1')!=='ready'){
  flush_rewrite_rules(false);
  update_option('mrseo_el_service_rules_v1','ready',false);
 }
},35);

add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='el')return;
 if(in_array(mrseo_slug(),array('about','contact','portfolio','privacy'),true)){
  mrseo_native_styles('mrseo-style',false);
 }
 if(in_array(mrseo_slug(),array('about','contact'),true)){
  wp_enqueue_style('mrseo-el-editorial-finish',get_template_directory_uri().'/assets/ua-nondev-premium-finish.css',array('mrseo-pue'),'1.0.0');
 }
 if(mrseo_el_service_route()){
  $contrast=file_get_contents(get_template_directory().'/assets/pl-final-cta-contrast.css');
  wp_add_inline_style('mrseo-style',str_replace('html[lang="pl"]','html[lang="el-GR"]',$contrast));
 }
},999);
