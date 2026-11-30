<?php
/** Original UK commercial service template. */
if(!defined('ABSPATH'))exit;
$pl_slug=mrseo_slug();
$pl_page=mrseo_uk_market_page($pl_slug);
if($pl_slug==='web-development'&&mrseo_locale()==='en'){
 $d=mrseo_dev_page('en');
 $pl_page=array('kicker'=>'BESPOKE SOFTWARE DEVELOPMENT · UK','hero'=>array('Bespoke web development.','Build around your business.'),'lead'=>$d['lead'],'cta'=>'Discuss your project','intro'=>'Where do your systems slow you down?','introText'=>'We find the tasks that cost your team time and build the simplest suitable solution.','problems'=>array(),'outcomes'=>array(),'faq'=>array_slice($d['faq'],0,3),'risk'=>'We agree what the software needs to do, what it will cost and how we will test it before work begins.','visual'=>array('WORKFLOW','INTEGRATION','VERIFICATION'));
 foreach(array_slice($d['problems'],0,3) as $i=>$p)$pl_page['problems'][]=array($p[0],$p[1],$d['solutions'][$i][1]);
 foreach(array_slice($d['outcomes'],0,3) as $out)$pl_page['outcomes'][]=array(is_array($out)?$out[0]:$out,is_array($out)?($out[1]??''): 'Tested against the requirements agreed for your project.');
}
$gb_hub=mrseo_gb_hub_route();
require_once get_template_directory().'/inc/en-gb-service-art.php';
if(mrseo_locale()!=='en'||!$pl_page){status_header(404);include get_404_template();return;}
require_once get_template_directory().'/inc/en-gb-native-sequence.php';
add_action('wp_enqueue_scripts','mrseo_gb_native_assets',155);
get_header();
$pl_group=in_array($pl_slug,array('ecommerce-seo','online-shop-development','google-shopping'),true)?'commerce':(
 in_array($pl_slug,array('google-ads','google-ads-audit','performance-max'),true)?'ads':(
 in_array($pl_slug,array('seo','seo-audit'),true)?'seo':(
 $pl_slug==='analytics'?'data':(
 $pl_slug==='merchant-center-help'?'merchant':(
 $pl_slug==='wordpress-care'?'support':'web')))));
?>
<div class="gb-native-sequence pl-svc pl-svc--en-gb-compact pl-svc--<?php echo esc_attr($pl_group);?> pl-svc-<?php echo esc_attr($pl_slug);?>" id="main-content">
 <?php if($gb_hub){mrseo_gb_category_orbit($pl_slug);}else{mrseo_gb_native_hero($pl_slug,$pl_page['kicker'],$pl_page['hero'],$pl_page['lead'],$pl_page['cta'],'pl-needs',$pl_page['focus']??$pl_page['introText'],$pl_page['kicker'],$pl_page['outcomes']);}?>
 <?php mrseo_gb_native_problems($pl_slug,$pl_page['problems'],array_column($pl_page['problems'],2),$pl_page['intro'],$pl_page['introText'],'pl-needs');?>
 <?php mrseo_gb_native_approach($pl_slug);if($gb_hub)mrseo_gb_category_catalog($pl_slug);?>
 <?php mrseo_gb_native_work($pl_slug,$gb_hub?($pl_page['process']??$pl_page['outcomes']):$pl_page['outcomes'],mrseo_gb_native_data()['results'][$pl_slug],array('What we do','for your business.'),$gb_hub);?>
 <?php if(!empty($pl_page['related'])):?>
 <nav class="intl-wrap gb-service-crosslinks" aria-label="Related services"><span>Related services</span><?php foreach($pl_page['related'] as $link):?><a href="<?php echo esc_url(mrseo_url($link[0],'en'));?>"><?php echo esc_html($link[1]);?> <b aria-hidden="true">↗</b></a><?php endforeach;?></nav>
 <?php endif;?>
 <?php if($pl_slug==='analytics'):?>
 <p class="intl-wrap pl-svc-technical-link">Need to fix conversion events rather than interpret reports?
  <a href="<?php echo esc_url(mrseo_url('ga4-conversions','en'));?>">Explore GA4 conversion tracking <span aria-hidden="true">↗</span></a>
 </p>
 <?php endif;?>
 <?php mrseo_gb_native_terms($pl_page['risk']);?>
 <?php $gbFinal=array('seo'=>array('Need more customers from Google?','Send your website address. We will identify a useful starting point.'),'google-ads'=>array('Is advertising spending without clear results?','We will review your campaigns and identify priorities.'),'web-development'=>array('Need bespoke development?','Tell us what you need to build. We will propose a suitable solution.'),'ecommerce-seo'=>array('Need more relevant shop traffic?','Tell us about your catalogue and commercial priorities.'),'website-design'=>array('Need a new website?','Tell us about your business. We will discuss a suitable website format.'),'online-shop-development'=>array('Planning an online shop?','Tell us about your catalogue and fulfilment requirements.'),'service-websites'=>array('Need a better business website?','Tell us about your services and the enquiries you want to attract.'))[$pl_slug]??array('Tell us what you want to improve.','A brief description and your website address are enough to start.');mrseo_gb_native_close($pl_slug,$pl_page['faq'],$gbFinal[0],$gbFinal[1],$pl_page['cta'],$gb_hub);?>
</div>
<?php get_footer();?>