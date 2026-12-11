<?php
/** Shared native Ukrainian commercial interiors; selected PL routes supply localized data only. */
if(!defined('ABSPATH'))exit;
require_once get_template_directory().'/inc/premium-ua-commercial-routes.php';
require_once get_template_directory().'/inc/premium-ua-commercial-copy.php';
require_once get_template_directory().'/inc/premium-ua-commercial-art.php';
require_once get_template_directory().'/inc/premium-ads-campaign-art.php';
$psc_slug=mrseo_slug();
$psc_native=mrseo_native_service_route();
$psc_pl=mrseo_locale()==='pl'&&function_exists('mrseo_pl_master_route')&&mrseo_pl_master_route();
$psc_actual_slug=$psc_slug;
$psc_hu_commerce_hub=mrseo_locale()==='hu'&&$psc_actual_slug==='online-shop-development';
$psc_sk_commerce_hub=mrseo_locale()==='sk'&&$psc_actual_slug==='online-shop-development';
$psc_hr_commerce_hub=mrseo_locale()==='hr'&&$psc_actual_slug==='online-shop-development';
$psc_bg_commerce_hub=mrseo_locale()==='bg'&&$psc_actual_slug==='online-shop-development';
$psc_pl_commerce_hub=($psc_pl&&$psc_actual_slug==='tworzenie-sklepow-internetowych')||($psc_native&&$psc_actual_slug==='online-shop-development');
if($psc_pl)$psc_slug=mrseo_pl_master_references()[$psc_actual_slug];
if($psc_native)$psc_slug=mrseo_native_master_references()[$psc_actual_slug]??$psc_actual_slug;
$psc_art=mrseo_puc_route($psc_slug);
$psc_ui=static function($ua,$pl)use($psc_pl,$psc_native){return $psc_native?mrseo_native_text($ua):($psc_pl?$pl:$ua);};
$psc_draw=static function($id)use($psc_pl,$psc_native,$psc_actual_slug){if($psc_native)mrseo_pl_render_art('mrseo_puc_art',$id,mrseo_native_art_labels($psc_actual_slug));elseif($psc_pl)mrseo_pl_master_art($id);else mrseo_puc_art($id);};
$psc_ads_campaign=in_array($psc_slug,mrseo_puc_ads_campaign_slugs(),true);
$psc=$psc_native?($psc_art?mrseo_native_master_copy($psc_actual_slug,$psc_art):null):($psc_pl?mrseo_pl_master_copy($psc_actual_slug,$psc_art):mrseo_puc_copy($psc_slug));
if((mrseo_locale()!=='uk'&&!$psc_pl&&!$psc_native)||!$psc_art||!$psc){status_header(404);include get_404_template();return;}
$psc_problem_id=$psc['problemId']??'uws-pains';
$psc_delivery_id=$psc['deliveryId']??'uws-solution-title';
$psc_title_id=$psc['titleId']??'uws-title';
$psc_final_id=$psc['finalId']??'uws-final-title';
$psc_faq_id=$psc['faqId']??'uws-faq-title';
$psc_head=static function($value){echo wp_kses($value,array('em'=>array()));};
require_once get_template_directory().'/inc/ua-ads-position.php';
require_once get_template_directory().'/inc/ua-problem-answers.php';
add_action('wp_enqueue_scripts',static function()use($psc_pl,$psc_native,$psc_slug,$psc_ads_campaign){
 if($psc_pl||$psc_native){
  $uri=get_template_directory_uri();
  wp_enqueue_style('mrseo-pl-native-base',$uri.'/assets/premium-ua-interiors.css',array('mrseo-style'),'1.1.1');
  wp_enqueue_style('mrseo-pl-native-commercial',$uri.'/assets/premium-ua-commercial.css',array('mrseo-pl-native-base'),'1.0.0');
  if($psc_ads_campaign)wp_enqueue_style('mrseo-puc-ads-campaign',$uri.'/assets/premium-ads-campaign.css',array('mrseo-pl-native-commercial'),'2.0.0');
  if(mrseo_ads_position_copy($psc_slug))wp_enqueue_style('mrseo-pl-ads-position',$uri.'/assets/ua-ads-position.css',array($psc_ads_campaign?'mrseo-puc-ads-campaign':'mrseo-pl-native-commercial'),'1.0.0');
  if($psc_native)mrseo_native_enqueue_script('mrseo-'.mrseo_locale().'-native-motion','premium-ua-commercial.js',array("lang==='pl'"=>"lang==='".mrseo_locale()."'"));
  else wp_enqueue_script('mrseo-pl-native-motion',$uri.'/assets/premium-ua-commercial.js',array(),'1.1.1',true);
  return;
 }
 wp_enqueue_style('mrseo-puc-base',get_template_directory_uri().'/assets/premium-ua-interiors.css',array('mrseo-style'),'1.1.1');
 wp_enqueue_style('mrseo-puc',get_template_directory_uri().'/assets/premium-ua-commercial.css',array('mrseo-puc-base'),'1.0.0');
 wp_enqueue_script('mrseo-puc',get_template_directory_uri().'/assets/premium-ua-commercial.js',array(),'1.1.0',true);
 if(in_array(mrseo_slug(),mrseo_puc_ads_campaign_slugs(),true))wp_enqueue_style('mrseo-puc-ads-campaign',get_template_directory_uri().'/assets/premium-ads-campaign.css',array('mrseo-puc'),'2.0.0');
 if(mrseo_ads_position_copy(mrseo_slug()))wp_enqueue_style('mrseo-ua-ads-position',get_template_directory_uri().'/assets/ua-ads-position.css',array(in_array(mrseo_slug(),mrseo_puc_ads_campaign_slugs(),true)?'mrseo-puc-ads-campaign':'mrseo-puc'),'1.0.0');
},100);
if($psc_native)add_action('wp_enqueue_scripts',static function(){mrseo_native_styles('mrseo-pl-native-commercial',true);},999);
if($psc_pl)add_action('wp_enqueue_scripts',static function(){
 mrseo_pl_attach_native_styles('mrseo-pl-native-commercial');
},999);
get_header();
if($psc_ads_campaign){require get_template_directory().'/inc/premium-ads-campaign-page.php';get_footer();return;}
?>
<div class="pti-page puc-page<?php if($psc_pl||$psc_native)echo ' pl-native-master';?><?php echo $psc_ads_campaign?' puc-ads-campaign':'';?>" data-puc-route="<?php echo esc_attr($psc_slug);?>" id="main-content">
 <?php if($psc_slug==='service-websites'){mrseo_category_orbit('service-websites');}elseif($psc_pl_commerce_hub){mrseo_category_orbit('online-store-development');}else{?><section data-ua-stage="hero" class="pti-hero psc-hero" aria-labelledby="<?php echo esc_attr($psc_title_id);?>">
  <div class="pti-wrap pti-hero-grid">
   <div class="pti-hero-copy">
    <nav class="pti-crumb" aria-label="<?php echo esc_html($psc_ui('Навігація','Nawigacja'));?>"><a href="<?php echo esc_url(mrseo_url());?>"><?php echo esc_html($psc_ui('Головна','Strona główna'));?></a> / <?php if(!empty($psc['parent'])):?><a href="<?php echo esc_url(mrseo_url($psc['parent']));?>"><?php echo esc_html($psc['group']);?></a><?php else:?><span><?php echo esc_html($psc['group']);?></span><?php endif;?> / <span><?php echo esc_html($psc['title']);?></span></nav>
    <span class="pti-kicker"><?php echo esc_html($psc['kicker']);?></span>
    <h1 id="<?php echo esc_attr($psc_title_id);?>"><?php echo esc_html($psc['headline'][0]);?> <em><?php echo esc_html($psc['headline'][1]);?></em></h1>
    <p class="pti-lead"><?php echo esc_html($psc['lead']);?></p>
    <?php mrseo_ads_position_hero($psc_slug);?>
    <div class="pti-actions"><a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html($psc['button']);?> ↗</a><a class="pti-pill pti-secondary" href="#<?php echo esc_attr($psc_problem_id);?>"><?php echo esc_html($psc_ui('З чого почнемо','Od czego zaczynamy'));?> ↓</a></div>
    <p class="pti-footnote"><?php echo esc_html($psc['foot']);?></p>
   </div>
   <div class="psc-hero-scene" data-puc-phase="0">
    <div class="psc-hero-stage">
     <div class="psc-stage-meta"><span><?php echo esc_html($psc['label']);?></span><span>MRSEO / 01</span></div>
     <?php $psc_draw($psc_art['hero']);?>
    </div>
    <div class="pti-scene-controls">
     <div class="pti-tabs" role="group" aria-label="<?php echo esc_html($psc_ui('Етапи процесу','Etapy procesu'));?>"><?php foreach($psc['tabs'] as $i=>$tab):?>
      <button type="button" data-puc-tab="<?php echo esc_attr($i);?>" data-puc-caption="<?php echo esc_attr($tab[1]);?>" aria-pressed="<?php echo $i===0?'true':'false';?>"><?php echo esc_html($tab[0]);?></button>
     <?php endforeach;?></div>
     <button class="pti-pause psc-pause" type="button" aria-pressed="false"><?php echo esc_html($psc_ui('Призупинити рух','Wstrzymaj animację'));?></button>
    </div>
    <p class="pti-scene-caption" aria-live="polite"><b data-puc-index>01 / 03</b><span data-puc-caption-text><?php echo esc_html($psc['tabs'][0][1]);?></span></p>
    <p class="pti-footnote psc-demo-note"><?php echo esc_html($psc_ui('Ілюстрація принципу, не дані клієнтського проєкту.','Ilustracja procesu, nie dane klienta.'));?></p>
   </div>
  </div>
 </section><?php }?>


 
 <section data-ua-stage="problems" class="pti-section psc-problems" id="<?php echo esc_attr($psc_problem_id);?>" aria-labelledby="psc-problem-title">
  <div class="pti-wrap">
   <div class="pti-section-head"><div><span class="pti-kicker"><?php echo esc_html($psc_ui('02 / ПРОБЛЕМА → РІШЕННЯ','02 / PROBLEM → ROZWIĄZANIE'));?></span><h2 id="psc-problem-title"><?php echo esc_html($psc['problemHeading']);?></h2></div><p><?php echo esc_html($psc['problemLead']);?></p></div>
   <div class="pti-grid psc-problem-grid ua-paired-rows">
   <?php foreach($psc['pains'] as $i=>$problem):$answer=($psc_pl||$psc_native)?($problem[2]??''):mrseo_ua_problem_answer($psc_slug,$i,$problem);?>
    <article class="pti-card psc-problem-card ua-paired-row" data-ua-problem-pair>
     <div class="psc-mini-art"><?php $psc_draw($psc_art['problem'][$i]);?></div>
     <div class="ua-paired-problem"><span class="pti-num"><?php echo esc_html(sprintf('%02d',$i+1));?><?php echo esc_html($psc_ui(' / ПРОБЛЕМА',' / PROBLEM'));?></span><h3><?php echo esc_html($problem[0]);?></h3><p><?php echo esc_html($problem[1]);?></p></div>
     <?php if($answer!==''):?><div class="ua-paired-answer"><span><?php echo esc_html($psc_ui('НАШЕ РІШЕННЯ','NASZE ROZWIĄZANIE'));?></span><p><?php echo esc_html($answer);?></p></div><?php endif;?>
    </article>
   <?php endforeach;?>
   </div>
  </div>
 </section>
 <?php if($psc_pl||$psc_native){if(mrseo_ads_position_copy($psc_slug))mrseo_ads_position_render($psc_slug);else mrseo_ua_v2_approach($psc_slug,$psc['approach']);}else mrseo_ua_v2_approach($psc_slug);?>
 <?php $ua_v2_hubs=array('service-websites'=>'sites','analytics'=>'data','online-store-development'=>'commerce');if($psc_slug==='service-websites')mrseo_category_catalog('service-websites');elseif($psc_pl_commerce_hub)mrseo_category_catalog('online-store-development');elseif(isset($ua_v2_hubs[$psc_slug]))mrseo_ua_v2_catalog($ua_v2_hubs[$psc_slug]);?>
 <?php if(!empty($psc['plan'])):$plan=$psc['plan'];?>
 <section class="pti-section pti-alt puc-plan" aria-labelledby="puc-plan-title"><div class="pti-wrap psc-story-grid<?php if($psc_slug==='service-websites')echo ' category-text-work';?>">
  <?php if($psc_slug!=='service-websites'){?><div class="psc-story-visual"><?php $psc_draw($psc_art['plan']);?></div><?php }?>
  <div><span class="pti-kicker"><?php echo esc_html($plan['eyebrow']);?></span><h2 id="puc-plan-title"><?php echo esc_html($plan['heading'][0]);?> <em><?php echo esc_html($plan['heading'][1]);?></em></h2><p class="pti-lead"><?php echo esc_html($plan['lead']);?></p><div class="pti-steps"><?php foreach($plan['steps'] as $i=>$step):?><div class="pti-step"><b><?php echo esc_html(sprintf('%02d',$i+1));?></b><div><h3><?php echo esc_html($step[0]);?></h3><p><?php echo esc_html($step[1]);?></p></div></div><?php endforeach;?></div><?php if($psc_slug!=='service-websites'){?><a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html($plan['cta']);?> ↗</a><p class="pti-footnote"><?php echo esc_html($psc_ui('Ілюстрація підходу, не клієнтський кейс.','Ilustracja podejścia, nie studium przypadku.'));?></p><?php }?></div>
 </div></section>
 <?php endif;?>
 <section data-ua-stage="work" class="pti-section psc-delivery<?php echo empty($psc['plan'])?' pti-alt':'';?>" id="uws-solution" aria-labelledby="<?php echo esc_attr($psc_delivery_id);?>">
  <div class="pti-wrap psc-story-grid<?php if($psc_slug==='service-websites')echo ' category-text-work';?>">
   <?php if($psc_slug!=='service-websites'){?><div class="psc-story-visual"><?php $psc_draw($psc_art['storyId']);?></div><?php }?>
   <div class="psc-delivery-copy">
    <span class="pti-kicker"><?php echo esc_html($psc_ui('04 / КОНКРЕТНІ РОБОТИ','04 / KONKRETNE PRACE'));?></span>
    <h2 id="<?php echo esc_attr($psc_delivery_id);?>"><?php $psc_head($psc['sectionTitle']);?></h2>
    <div class="pti-steps"><?php foreach($psc['benefits'] as $i=>$item):?><div class="pti-step"><b><?php echo esc_html(sprintf('%02d',$i+1));?></b><div><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[1]);?></p></div></div><?php endforeach;?></div>
    <div data-ua-stage="result" class="psc-result"><span class="pti-kicker">05 / <?php echo esc_html($psc['resultTitle']);?></span><p><?php echo esc_html($psc['result']);?></p></div>
    
    <?php if($psc_slug!=='service-websites'){?><p class="pti-footnote"><?php echo esc_html($psc_ui('Ілюстрація підходу, не дані конкретного проєкту.','Ilustracja podejścia, nie dane projektu.'));?></p>
    <button class="psc-pause psc-lower-pause" type="button" aria-pressed="false"><?php echo esc_html($psc_ui('Призупинити рух','Wstrzymaj animację'));?></button><?php }?>
   </div>
  </div>
 </section>
 <?php if($psc_pl)mrseo_ua_v2_terms('',true);else mrseo_ua_v2_terms();?>
 <section data-ua-stage="faq" class="pti-section psc-faq-section"><div class="pti-wrap pti-faq">
  <div><span class="pti-kicker"><?php echo esc_html($psc_ui('07 / ПЕРЕД ПОЧАТКОМ','07 / PRZED ROZPOCZĘCIEM'));?></span><h2 id="<?php echo esc_attr($psc_faq_id);?>"><?php echo esc_html($psc['faqHeading']??'Коротко про важливе.');?></h2><?php if(!empty($psc['faqLead'])):?><p><?php echo esc_html($psc['faqLead']);?></p><?php endif;?></div>
  <div><?php foreach($psc['faq'] as $i=>$item):?><details><summary><?php echo esc_html($item[0]);?></summary><p><?php echo esc_html($item[1]);?></p></details><?php endforeach;?></div>
 </div></section>
 <?php if($psc_slug==='service-websites'||$psc_pl_commerce_hub){?><?php if(!empty($psc['related'])):?><div class="category-related-links"><?php foreach($psc['related'] as $link):?><a href="<?php echo esc_url(mrseo_url($link[0]));?>"><?php echo esc_html($link[1]);?> ↗</a><?php endforeach;?></div><?php endif;?><section data-ua-stage="cta" class="category-compact-cta category-hub-cta" aria-labelledby="sites-final-title"><div class="category-cta-inner"><div><h2 id="sites-final-title"><?php echo esc_html(mrseo_md_market()?$psc['ctaTitle']:($psc_pl_commerce_hub?($psc_native?($psc_hu_commerce_hub?'Webáruházat tervez?':($psc_sk_commerce_hub?'Plánujete e-shop?':($psc_hr_commerce_hub?'Planirate web trgovinu?':($psc_bg_commerce_hub?'Планирате онлайн магазин?':'Planen Sie einen Onlineshop?')))):'Planujesz sklep internetowy?'):$psc_ui('Потрібен новий сайт?','Potrzebujesz nowej strony?')));?></h2><p><?php echo esc_html(mrseo_md_market()?$psc['ctaLead']:($psc_pl_commerce_hub?($psc_native?($psc_hu_commerce_hub?'Írja le, mit értékesít és hogyan szeretné feldolgozni a rendeléseket. Ezek alapján egyeztetjük a feladatot.':($psc_sk_commerce_hub?'Opíšte sortiment a spôsob, akým chcete vybavovať objednávky. Podľa toho dohodneme rozsah práce.':($psc_hr_commerce_hub?'Opišite asortiman i način obrade narudžbi. Prema tome ćemo dogovoriti opseg izrade.':($psc_bg_commerce_hub?'Опишете асортимента и начина на обработка на поръчките. Ще уточним обхвата на работа.':'Beschreiben Sie Ihr Sortiment und die gewünschte Bestellabwicklung. Gemeinsam klären wir den Umfang.')))):'Opowiedz o katalogu i sposobie obsługi zamówień. Dobierzemy zakres prac.'):$psc_ui('Розкажіть про бізнес. Підберемо формат сайту під ваші задачі.','Opowiedz o firmie. Dobierzemy zakres strony do Twoich potrzeb.')));?></p></div><a class="category-cta-button" href="<?php echo esc_url(mrseo_url('contact',$psc_native?mrseo_locale():($psc_pl?'pl':'uk')));?>"><?php echo esc_html($psc_pl_commerce_hub?($psc_native?mrseo_native_local('Onlineshop besprechen','Parlons de votre boutique','Parliamo del tuo negozio','Hablemos de tu tienda','Bespreek je webshop','Berätta om er webbutik','Fortæl om jeres webshop','Kerro verkkokaupastasi'):'Omów nowy sklep'):$psc_ui('Обговорити сайт','Omów nową stronę'));?> ↗</a></div></section><?php }else{?><section data-ua-stage="cta" class="pti-final psc-final"><div class="pti-wrap">
  <div class="psc-final-art"><?php $psc_draw($psc_art['endId']);?></div>
  <div><span class="pti-kicker"><?php echo esc_html($psc_ui('08 / ПЕРШИЙ КРОК','08 / PIERWSZY KROK'));?></span><h2 id="<?php echo esc_attr($psc_final_id);?>"><?php $psc_head($psc['ctaTitle']);?></h2><p><?php echo esc_html($psc['ctaLead']);?></p><?php if(!empty($psc['related'])):?><div class="puc-related-inline"><?php foreach($psc['related'] as $link):?><a href="<?php echo esc_url(mrseo_url($link[0]));?>"><?php echo esc_html($link[1]);?> ↗</a><?php endforeach;?></div><?php endif;?></div>
  <a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html($psc['finalButton']??$psc['button']);?> ↗</a>
 </div></section><?php }?>
</div>
<?php get_footer();?>
