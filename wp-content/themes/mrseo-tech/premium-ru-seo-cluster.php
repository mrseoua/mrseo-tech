<?php
/** Native Ukrainian SEO cluster; five unique visual stories, shared accessible controls. */
if(!defined('ABSPATH'))exit;
$psc_slug=mrseo_slug();
if(mrseo_locale()!=='ru'||!in_array($psc_slug,array('local-seo','ecommerce-seo','service-business-seo','international-seo','seo-audit'),true)){status_header(404);include get_404_template();return;}
require_once get_template_directory().'/inc/ru-seo-reference-content.php';
require_once get_template_directory().'/inc/premium-seo-cluster-art.php';
$psc=mrseo_ru_psc_copy($psc_slug);
$psc_art=mrseo_psc_scene_ids($psc_slug);
if(!$psc||!$psc_art){status_header(404);include get_404_template();return;}
$psc_audit=$psc_slug==='seo-audit';
$psc_shop=$psc_slug==='ecommerce-seo';

$psc_ref_copy=mrseo_ru_reference_copy($psc_slug);
$psc_reference=$psc_slug==='local-seo'||$psc_ref_copy!==null;
if($psc_slug==='local-seo'){$psc['kicker']='ЛОКАЛЬНОЕ SEO · GOOGLE MAPS';$psc['button']='Обсудить продвижение';$psc['foot']='Для бизнеса, который работает в конкретном городе или районе.';}
elseif($psc_ref_copy){foreach(array('kicker','button','foot') as $field)$psc[$field]=$psc_ref_copy[$field];}
$psc_problem_id=$psc['problemId']??'uws-pains';
$psc_delivery_id=$psc['deliveryId']??'uws-solution-title';
$psc_title_id=$psc['titleId']??'uws-title';
$psc_final_id=$psc['finalId']??'uws-final-title';
$psc_faq_id=$psc['faqId']??'uws-faq-title';
$psc_head=static function($value){echo wp_kses($value,array('em'=>array()));};

add_action('wp_enqueue_scripts',static function(){
 wp_enqueue_style('mrseo-psc-base',get_template_directory_uri().'/assets/premium-ua-interiors.css',array('mrseo-style'),'1.1.1');
 wp_enqueue_style('mrseo-psc',get_template_directory_uri().'/assets/premium-seo-cluster.css',array('mrseo-psc-base'),'3.0.0');
 wp_enqueue_style('mrseo-seo-home-system',get_template_directory_uri().'/assets/seo-home-system.css',array('mrseo-psc'),'1.0.0');
 if(in_array(mrseo_slug(),array('local-seo','ecommerce-seo','service-business-seo','international-seo','seo-audit'),true))wp_enqueue_style('mrseo-local-seo-reference',get_template_directory_uri().'/assets/local-seo-reference.css',array('mrseo-seo-home-system'),'1.0.4');
 wp_enqueue_script('mrseo-psc',get_template_directory_uri().'/assets/premium-ru-seo-cluster.js',array(),'1.0.1',true);
},100);
get_header();
?>
<div class="pti-page psc-page" data-psc-route="<?php echo esc_attr($psc_slug);?>" id="main-content"<?php if($psc_reference)echo ' data-service-reference="v1"';?>>
 <section data-ua-stage="hero" class="pti-hero psc-hero" aria-labelledby="<?php echo esc_attr($psc_title_id);?>">
  <div class="pti-wrap pti-hero-grid">
   <div class="pti-hero-copy">
    <nav class="pti-crumb" aria-label="Навигация"><a href="<?php echo esc_url(mrseo_url());?>">Главная</a> / <a href="<?php echo esc_url(mrseo_url('seo'));?>">SEO</a> / <span><?php echo esc_html($psc['title']);?></span></nav>
    <span class="pti-kicker"><?php echo esc_html($psc['kicker']);?></span>
    <h1 id="<?php echo esc_attr($psc_title_id);?>"><?php echo esc_html($psc['headline'][0]);?> <em><?php echo esc_html($psc['headline'][1]);?></em></h1>
    <p class="pti-lead"><?php echo esc_html($psc['lead']);?></p>
    <?php if($psc_slug==='local-seo'):?><a class="local-ref-hero-promise" href="#local-seo-approach">Без раздутых счетов. Без пустых обещаний. <strong>Вы платите за работу.</strong> <span aria-hidden="true">↓</span></a><?php endif;?>
    <div class="pti-actions"><a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html($psc['button']);?> ↗</a><a class="pti-pill pti-secondary" href="#<?php echo esc_attr($psc_problem_id);?>">С чего начнём ↓</a></div>
    <p class="pti-footnote"><?php echo esc_html($psc['foot']);?></p>
   </div>
   <div class="psc-hero-scene" data-psc-phase="0">
    <div class="psc-hero-stage">
     <div class="psc-stage-meta"><span><?php echo esc_html($psc['label']);?></span><span>MRSEO / 01</span></div>
     <?php mrseo_ru_psc_art($psc_art['hero']);?>
    </div>
    <div class="pti-scene-controls">
     <div class="pti-tabs" role="group" aria-label="Этапы процесса"><?php foreach($psc['tabs'] as $i=>$tab):?>
      <button type="button" data-psc-tab="<?php echo esc_attr($i);?>" data-psc-caption="<?php echo esc_attr($tab[1]);?>" aria-pressed="<?php echo $i===0?'true':'false';?>"><?php echo esc_html($tab[0]);?></button>
     <?php endforeach;?></div>
     <button class="pti-pause psc-pause" type="button" aria-pressed="false">Приостановить движение</button>
    </div>
    <p class="pti-scene-caption" aria-live="polite"><b data-psc-index>01 / 03</b><span data-psc-caption-text><?php echo esc_html($psc['tabs'][0][1]);?></span></p>
    <p class="pti-footnote psc-demo-note">Иллюстрация принципа, не данные клиентского проекта.</p>
   </div>
  </div>
 </section>
 <?php if($psc_reference){require get_template_directory().($psc_slug==='local-seo'?'/inc/ru-local-seo-reference.php':'/inc/ru-seo-reference-sibling.php');echo '</div>';get_footer();return;}?>
</div><?php get_footer(); ?>
