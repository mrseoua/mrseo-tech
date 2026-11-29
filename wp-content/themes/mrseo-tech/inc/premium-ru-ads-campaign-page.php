<?php
if(!defined('ABSPATH'))exit;
/* Plain-language summaries only. The existing SEO copy remains the canonical source. */
$ads_briefs=json_decode(<<<'MRSEO_RU_ADS_BRIEFS'
{"google-search-ads":{"name":"Поисковая реклама Google Ads","goal":"Привлекать людей, которые уже ищут вашу услугу.","check":"Запросы, объявления, страницы и учёт обращений.","output":"Кампании под ваши услуги с согласованным бюджетом и проверкой заявок.","solutions":["Проверяем поисковые фразы, добавляем минус-слова и отсеиваем ненужные показы.","Подбираем отдельные объявления и соответствующие страницы под конкретные услуги.","Проверяем учёт звонков и форм, сопоставляем их с рекламными переходами."]},"performance-max":{"name":"Performance Max","goal":"Контролировать не только продажи, но и экономику товаров.","check":"Товарный фид, учёт покупок, расходы и маржу.","output":"План изменений в кампаниях и контрольные показатели с учётом экономики магазина.","solutions":["Сопоставляем расходы и продажи по группам товаров с доступными данными о марже.","Проверяем отклонения Merchant Center, цены, остатки и атрибуты товарного фида.","Анализируем историю изменений и задержки конверсий, согласуем последовательные тесты."]},"google-shopping":{"name":"Google Shopping","goal":"Понимать, какие товарные объявления приводят заказы.","check":"Цены, наличие, товарные данные, расходы и покупки.","output":"Перечень проблем Merchant Center, структура рекламы и отчёт о расходах и покупках.","solutions":["Находим отклонённые товары и причины ошибок в Merchant Center.","Сопоставляем товарные группы, поисковый спрос, страницы и фактические покупки.","Сравниваем расходы и ценность заказов с учётом ограничений по марже."]},"local-google-ads":{"name":"Локальная реклама Google Ads","goal":"Привлекать клиентов из города или района, где вы работаете.","check":"Географию показов, поисковые запросы, звонки и формы.","output":"Кампании с согласованной зоной показов и проверкой реальных обращений.","solutions":["Уточняем территорию обслуживания и проверяем настройки местоположения.","Исключаем нерелевантные запросы и ведём людей на нужную услугу.","По возможности настраиваем и проверяем фиксацию звонков и заявок."]}}
MRSEO_RU_ADS_BRIEFS
,true,512,JSON_THROW_ON_ERROR);
$ads=$ads_briefs[$psc_slug];
?>
<div class="pti-page puc-page puc-ads-campaign ads-v2" data-puc-route="<?php echo esc_attr($psc_slug);?>" data-ads-layout="problem-solution-v2" id="main-content">
 <section data-ua-stage="hero" class="pti-hero psc-hero ads-opening" aria-labelledby="<?php echo esc_attr($psc_title_id);?>">
  <div class="pti-wrap">
   <nav class="pti-crumb" aria-label="Навигация"><a href="<?php echo esc_url(mrseo_url());?>">Главная</a> / <a href="<?php echo esc_url(mrseo_url('google-ads'));?>">Google Ads</a> / <span><?php echo esc_html($psc['title']);?></span></nav>
   <div class="pti-hero-grid">
    <div class="pti-hero-copy">
     <span class="pti-kicker"><?php echo esc_html($ads['name']);?></span>
     <h1 id="<?php echo esc_attr($psc_title_id);?>"><?php echo esc_html($psc['headline'][0]);?> <em><?php echo esc_html($psc['headline'][1]);?></em></h1>
     <p class="ads-goal"><?php echo esc_html($ads['goal']);?></p>
     <p class="pti-lead"><?php echo esc_html($psc['lead']);?></p>
     <?php mrseo_ru_ads_position_hero($psc_slug);?>
     <div class="pti-actions"><a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html($psc['button']);?> ↗</a><a class="pti-pill pti-secondary" href="#<?php echo esc_attr($psc_problem_id);?>">Как решаем ↓</a></div>
     <p class="pti-footnote"><?php echo esc_html($psc['foot']);?></p>
    </div>
    <div class="psc-hero-scene" data-puc-phase="0">
     <div class="psc-hero-stage"><div class="psc-stage-meta"><span><?php echo esc_html($ads['name']);?></span><span>MRSEO / ADS</span></div><?php mrseo_ru_commercial_art($psc_art['hero']);?></div>
     <div class="pti-scene-controls"><div class="pti-tabs" role="group" aria-label="Этапы процесса"><?php foreach($psc['tabs'] as $i=>$tab):?><button type="button" data-puc-tab="<?php echo esc_attr($i);?>" data-puc-caption="<?php echo esc_attr($tab[1]);?>" aria-pressed="<?php echo $i===0?'true':'false';?>"><?php echo esc_html($tab[0]);?></button><?php endforeach;?></div><button class="pti-pause psc-pause" type="button" aria-pressed="false">Приостановить движение</button></div>
     <p class="pti-scene-caption" aria-live="polite"><b data-puc-index>01 / 03</b><span data-puc-caption-text><?php echo esc_html($psc['tabs'][0][1]);?></span></p>
     <p class="pti-footnote psc-demo-note">Иллюстрация принципа, не данные клиентского проекта.</p>
    </div>
   </div>
   <div class="ads-brief" aria-label="Услуга кратко">
    <div><span>01 / ВАША ЗАДАЧА</span><p><?php echo esc_html($ads['goal']);?></p></div>
    <div><span>02 / ЧТО ПРОВЕРИМ</span><p><?php echo esc_html($ads['check']);?></p></div>
    <div><span>03 / РЕЗУЛЬТАТ РАБОТЫ</span><p><?php echo esc_html($ads['output']);?></p></div>
   </div>
  </div>
 </section>
 
 <section data-ua-stage="problems" class="pti-section psc-problems ads-diagnosis" id="<?php echo esc_attr($psc_problem_id);?>" aria-labelledby="psc-problem-title">
  <div class="pti-wrap">
   <div class="pti-section-head"><div><span class="pti-kicker">02 / ПРОБЛЕМА → РЕШЕНИЕ</span><h2 id="psc-problem-title"><?php echo esc_html($psc['problemHeading']);?></h2></div><p><?php echo esc_html($psc['problemLead']);?></p></div>
   <div class="pti-grid psc-problem-grid ads-problem-rows">
   <?php foreach($psc['pains'] as $i=>$problem):?>
    <article class="pti-card psc-problem-card ads-problem-row">
     <div class="psc-mini-art"><?php mrseo_ru_commercial_art($psc_art['problem'][$i]);?></div>
     <div class="ads-problem-copy"><span class="pti-num"><?php echo esc_html(sprintf('%02d',$i+1));?> / ПРОБЛЕМА</span><h3><?php echo esc_html($problem[0]);?></h3><p><?php echo esc_html($problem[1]);?></p></div>
     <div class="ads-problem-fix"><span>НАШЕ РЕШЕНИЕ</span><p><?php echo esc_html($ads['solutions'][$i]);?></p></div>
    </article>
   <?php endforeach;?>
   </div>
  </div>
 </section>
 <?php mrseo_ru_ads_position_render($psc_slug);?>
 <?php if(!empty($psc['plan'])):$plan=$psc['plan'];?>
 <section class="pti-section pti-alt puc-plan" aria-labelledby="puc-plan-title"><div class="pti-wrap psc-story-grid">
  <div class="psc-story-visual"><?php mrseo_ru_commercial_art($psc_art['plan']);?></div>
  <div><span class="pti-kicker"><?php echo esc_html($plan['eyebrow']);?></span><h2 id="puc-plan-title"><?php echo esc_html($plan['heading'][0]);?> <em><?php echo esc_html($plan['heading'][1]);?></em></h2><p class="pti-lead"><?php echo esc_html($plan['lead']);?></p><div class="pti-steps"><?php foreach($plan['steps'] as $i=>$step):?><div class="pti-step"><b><?php echo esc_html(sprintf('%02d',$i+1));?></b><div><h3><?php echo esc_html($step[0]);?></h3><p><?php echo esc_html($step[1]);?></p></div></div><?php endforeach;?></div><a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html($plan['cta']);?> ↗</a><p class="pti-footnote">Иллюстрация подхода, не клиентский кейс.</p></div>
 </div></section>
 <?php endif;?>
 <section data-ua-stage="work" class="pti-section psc-delivery ads-work" id="uws-solution" aria-labelledby="<?php echo esc_attr($psc_delivery_id);?>">
  <div class="pti-wrap">
   <div class="pti-section-head"><div><span class="pti-kicker">04 / ЧТО ИМЕННО ДЕЛАЕМ</span><h2 id="<?php echo esc_attr($psc_delivery_id);?>"><?php $psc_head($psc['sectionTitle']);?></h2></div><p>Вы понимаете, что проверяем, какие изменения согласуем и как оцениваем их результат.</p></div>
   <div class="ads-work-board">
    <div class="psc-story-visual"><?php mrseo_ru_commercial_art($psc_art['storyId']);?></div>
    <div class="psc-delivery-copy"><div class="pti-steps"><?php foreach($psc['benefits'] as $i=>$item):?><div class="pti-step"><b><?php echo esc_html(sprintf('%02d',$i+1));?></b><div><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[1]);?></p></div></div><?php endforeach;?></div><p class="pti-footnote">Иллюстрация подхода, не данные конкретного проекта.</p><button class="psc-pause psc-lower-pause" type="button" aria-pressed="false">Приостановить движение</button></div>
   </div>
   <div data-ua-stage="result" class="psc-result ads-result"><div><span class="pti-kicker">05 / ЧТО ПОЛУЧАЕТ БИЗНЕС</span><h3><?php echo esc_html($ads['output']);?></h3></div><p><?php echo esc_html($psc['result']);?></p></div>
  </div>
 </section>
 <?php mrseo_ru_commercial_terms('Рекламный бюджет Google и стоимость наших услуг согласуем отдельно.');?>
 <section data-ua-stage="faq" class="pti-section psc-faq-section"><div class="pti-wrap pti-faq">
  <div><span class="pti-kicker">07 / ПЕРЕД НАЧАЛОМ</span><h2 id="<?php echo esc_attr($psc_faq_id);?>"><?php echo esc_html($psc['faqHeading']??'Коротко о важном.');?></h2><?php if(!empty($psc['faqLead'])):?><p><?php echo esc_html($psc['faqLead']);?></p><?php endif;?></div>
  <div><?php foreach($psc['faq'] as $i=>$item):?><details><summary><?php echo esc_html($item[0]);?></summary><p><?php echo esc_html($item[1]);?></p></details><?php endforeach;?></div>
 </div></section>
 <section data-ua-stage="cta" class="pti-final psc-final"><div class="pti-wrap">
  <div class="psc-final-art"><?php mrseo_ru_commercial_art($psc_art['endId']);?></div>
  <div><span class="pti-kicker">08 / ПЕРВЫЙ ШАГ</span><h2 id="<?php echo esc_attr($psc_final_id);?>"><?php $psc_head($psc['ctaTitle']);?></h2><p><?php echo esc_html($psc['ctaLead']);?></p><?php if(!empty($psc['related'])):?><div class="puc-related-inline"><?php foreach($psc['related'] as $link):?><a href="<?php echo esc_url(mrseo_ru_commercial_url($link[0]));?>"><?php echo esc_html($link[1]);?> ↗</a><?php endforeach;?></div><?php endif;?></div>
  <a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html($psc['finalButton']??$psc['button']);?> ↗</a>
 </div></section>
</div>
