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
 <?php if($gb_hub){mrseo_gb_category_orbit($pl_slug);}else{?>
 <section data-ua-stage="hero" class="pl-svc-hero" aria-labelledby="pl-title">
  <div class="intl-wrap pl-svc-hero-grid">
   <div class="pl-svc-hero-copy">
    <nav class="pl-svc-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url(mrseo_url('','en'));?>">Home</a><span aria-hidden="true">/</span><span><?php echo esc_html($pl_page['kicker']);?></span></nav>
    <div class="intl-kicker"><?php echo esc_html($pl_page['kicker']);?></div>
    <h1 id="pl-title"><?php echo esc_html($pl_page['hero'][0]);?> <em><?php echo esc_html($pl_page['hero'][1]);?></em></h1>
    <p><?php echo esc_html($pl_page['lead']);?></p>
    <div class="pl-svc-hero-actions"><a class="intl-button" href="<?php echo esc_url(mrseo_url('contact','en'));?>"><?php echo esc_html($pl_page['cta']);?> <span aria-hidden="true">↗</span></a><a class="pl-svc-text-link" href="#pl-needs">See how we help <span aria-hidden="true">↓</span></a></div>
    <div class="pl-svc-hero-note">Clear priorities, practical work and transparent results.</div>
   </div>
   <div class="pl-svc-art">
    <div class="pl-svc-scene pl-svc-scene--<?php echo esc_attr($pl_slug); ?>" role="img" aria-label="<?php echo esc_attr(implode(' – ',$pl_page['visual']));?>">
     <div class="pl-svc-scene-head"><span class="pl-svc-light"></span><span>MRSEO.TECH / <?php echo esc_html($pl_page['kicker']);?></span><span aria-hidden="true">✳</span></div>
     <?php if(!mrseo_gb_service_art($pl_slug)){?><div class="pl-svc-scene-mark" aria-hidden="true">
      <?php if($pl_group==='web'):?><div class="pl-svc-browser"><div><i></i><i></i><i></i></div><b></b><p></p><p></p><a></a></div>
      <?php elseif($pl_group==='commerce'):?><div class="pl-svc-shop"><i></i><i></i><i></i></div>
      <?php elseif($pl_group==='merchant'):?><div class="pl-svc-merchant"><span>!</span><span>✓</span><span>✓</span></div>
      <?php elseif($pl_group==='support'):?><div class="pl-svc-support"><i></i><i></i><i></i><i></i><i></i></div>
      <?php else:?><div class="pl-svc-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div><?php endif;?>
     </div>
     <?php }?>
     <div class="pl-svc-scene-steps">
      <?php foreach($pl_page['visual'] as $i=>$name):?>
       <div class="pl-svc-scene-step"><small><?php echo esc_html(sprintf('%02d',$i+1));?></small><strong><?php echo esc_html($name);?></strong></div>
       <?php if($i<2):?><span class="pl-svc-step-arrow" aria-hidden="true">→</span><?php endif;?>
      <?php endforeach;?>
     </div>
     <div class="pl-svc-scene-end"><span>ILLUSTRATIVE WORKFLOW · NOT CLIENT DATA</span><span class="pl-svc-scene-beat" aria-hidden="true"><i></i><i></i><i></i></span></div>
    </div>
   </div>
  </div>
 </section>
 <?php }?>
 <section data-ua-stage="problems" class="pl-svc-needs gb-native-problems" id="pl-needs" aria-labelledby="pl-needs-h">
  <div class="intl-wrap">
   <div class="pl-svc-section-head"><div><div class="intl-kicker">BUSINESS CHALLENGES</div><h2 id="pl-needs-h"><?php echo esc_html($pl_page['intro']);?></h2></div><p><?php echo esc_html($pl_page['introText']);?></p></div>
   <div class="pl-svc-need-grid ua-paired-rows">
    <?php mrseo_gb_paired_rows($pl_slug,$pl_page['problems'],array_column($pl_page['problems'],2),true);?>
   </div>
  </div>
 </section>
 <?php mrseo_gb_native_approach($pl_slug);if($gb_hub)mrseo_gb_category_catalog($pl_slug);?>
 <section data-ua-stage="work" class="pl-svc-outcomes gb-native-work" aria-labelledby="pl-outcomes-title"><div class="intl-wrap gb-native-work-grid">
  <?php if(!$gb_hub){ob_start();$has=mrseo_gb_lower_art($pl_slug,3);$scene=ob_get_clean();if($has)echo '<div class="gb-work-art">'.$scene.'</div>';}?>
  <div><div class="intl-kicker">04 / THE WORK WE DO</div><h2 id="pl-outcomes-title">What you get <em>from our work.</em></h2>
  <div class="pl-svc-outcome-list"><?php foreach($pl_page['outcomes'] as $i=>$item):?><div><span>0<?php echo esc_html($i+1);?></span><div><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[1]);?></p></div></div><?php endforeach;?></div>
  <div class="gb-native-result" data-ua-stage="result"><span class="gb-stage-label">05 / WHAT YOUR BUSINESS RECEIVES</span><p><?php echo esc_html(mrseo_gb_native_data()['results'][$pl_slug]);?></p></div></div>
 </div>
 <?php if(!empty($pl_page['related'])):?>
 <nav class="intl-wrap gb-service-crosslinks" aria-label="Related services"><span>Related services</span><?php foreach($pl_page['related'] as $link):?><a href="<?php echo esc_url(mrseo_url($link[0],'en'));?>"><?php echo esc_html($link[1]);?> <b aria-hidden="true">↗</b></a><?php endforeach;?></nav>
 <?php endif;?>
 <?php if($pl_slug==='analytics'):?>
 <p class="intl-wrap pl-svc-technical-link">Need to fix conversion events rather than interpret reports?
  <a href="<?php echo esc_url(mrseo_url('ga4-conversions','en'));?>">Explore GA4 conversion tracking <span aria-hidden="true">↗</span></a>
 </p>
 <?php endif;?>
 </section>
 <?php mrseo_gb_native_terms($pl_page['risk']);?>
 <section data-ua-stage="faq" class="pl-svc-faq" aria-labelledby="pl-faq-title"><div class="intl-wrap pl-svc-faq-grid">
  <div><div class="intl-kicker">COMMON QUESTIONS</div><h2 id="pl-faq-title">Before we work together.</h2></div>
  <div class="pl-svc-faq-items"><?php foreach($pl_page['faq'] as $row):?><details><summary><?php echo esc_html($row[0]);?> <span aria-hidden="true">+</span></summary><p><?php echo esc_html($row[1]);?></p></details><?php endforeach;?></div>
 </div></section>
 <section class="intl-final pl-svc-final" data-ua-stage="cta"><div class="intl-wrap intl-final-grid">
  <?php if(!$gb_hub){ob_start();$has=mrseo_gb_lower_art($pl_slug,4);$scene=ob_get_clean();if($has)echo '<div class="gb-native-final-art">'.$scene.'</div>';}?>
  <div><div class="intl-kicker">MRSEO.TECH / NEXT STEP</div><h2>Tell us what you'd like to build or improve.</h2><p>A brief description and your current website (if any) are enough. We'll discuss scope, constraints and useful next steps before making a proposal.</p></div>
  <a class="intl-final-link" href="<?php echo esc_url(mrseo_url('contact','en'));?>"><?php echo esc_html($pl_page['cta']);?> ↗</a>
 </div></section>
</div>
<?php get_footer();?>