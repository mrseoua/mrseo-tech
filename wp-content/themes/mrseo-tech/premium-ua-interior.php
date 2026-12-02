<?php
if(!defined('ABSPATH'))exit;
$pti_slug=mrseo_slug();
if((mrseo_locale()!=='uk'&&!mrseo_pl_service_route()&&!mrseo_native_service_route())||!in_array($pti_slug,array('seo','google-ads','web-development'),true)){status_header(404);include get_404_template();return;}
if($pti_slug==='google-ads')require_once get_template_directory().'/inc/ua-ads-position.php';
add_action('wp_enqueue_scripts',static function(){
 wp_enqueue_style('mrseo-premium-ua-interiors',get_template_directory_uri().'/assets/premium-ua-interiors.css',array('mrseo-style'),'1.1.1');
 wp_enqueue_script('mrseo-premium-ua-interiors',get_template_directory_uri().'/assets/premium-ua-interiors.js',array(),'1.1.2',true);
 if(mrseo_slug()==='google-ads')wp_enqueue_style('mrseo-service-standard',get_template_directory_uri().'/assets/service-standard.css',array('mrseo-premium-ua-interiors'),'1.0.0');
 if(mrseo_slug()==='google-ads')wp_enqueue_style('mrseo-ua-ads-position',get_template_directory_uri().'/assets/ua-ads-position.css',array('mrseo-service-standard'),'1.0.0');
 if(mrseo_slug()==='seo'){
  wp_enqueue_style('mrseo-seo-hub',get_template_directory_uri().'/assets/seo-hub.css',array('mrseo-premium-ua-interiors'),'1.3.0');
  wp_enqueue_script('mrseo-seo-cinematic',get_template_directory_uri().'/assets/seo-cinematic.js',array(),'2.3.0',true);
 }
},100);
// Mobile-only SEO hub pilot; leave desktop and all other routes untouched.
if($pti_slug==='seo'){
 add_action('wp_enqueue_scripts',static function(){
  wp_enqueue_style('mrseo-seo-mobile-pilot',get_template_directory_uri().'/assets/seo-mobile-pilot.css',array('mrseo-seo-hub'),'1.0.0','(max-width: 680px)');
  if(mrseo_locale()==='pl'){
   $css=file_get_contents(get_template_directory().'/assets/seo-mobile-pilot.css');
   wp_add_inline_style('mrseo-seo-mobile-pilot',str_replace('html[lang="uk-UA"]','html[lang="pl"]',$css));
   mrseo_pl_enqueue_native_script('mrseo-seo-mobile-pilot','seo-mobile-pilot.js',array(
    'uk-UA'=>'pl',
    'Допоможемо клієнтам знаходити ваш сайт у Google. Почнемо з перевірки сайту та пошукового попиту.'=>'Sprawdzamy, jak klienci szukają Twoich usług i które strony znajdują w Google.',
    'Докладніше про SEO'=>'Więcej o pozycjonowaniu',
    'Докладніше про етапи роботи +'=>'Zobacz etapy pracy +',
    'Згорнути деталі −'=>'Zwiń etapy −',
   ));
  }else{
   wp_enqueue_script('mrseo-seo-mobile-pilot',get_template_directory_uri().'/assets/seo-mobile-pilot.js',array(),'1.0.0',true);
  }
 },210);
}
if(mrseo_native_market())add_action('wp_enqueue_scripts',static function(){mrseo_native_styles('mrseo-premium-ua-interiors',true);},999);
if(mrseo_locale()==='pl')add_action('wp_enqueue_scripts',static function(){
 mrseo_pl_attach_native_styles('mrseo-premium-ua-interiors',mrseo_slug()!=='seo');
},999);
get_header();
?>
<div class="pti-page" data-pti-service="<?php echo esc_attr($pti_slug);?>"<?php if($pti_slug==='google-ads')echo ' data-service-standard="v1"';?>>
<?php require get_template_directory().'/inc/premium-ua-interiors/'.$pti_slug.'.php';?>

</div>
<?php get_footer();?>
