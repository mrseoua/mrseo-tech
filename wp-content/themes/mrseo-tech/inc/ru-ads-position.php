<?php
if(!defined('ABSPATH'))exit;
/** Ukrainian Ads positioning: one renderer, seven service-specific messages. */
function mrseo_ru_ads_position_copy($slug){
 static $copy=null;
 if($copy===null)$copy=json_decode(<<<'MRSEO_RU_ADS_POSITION'
{"google-ads":{"hero":"Не раздуваем бюджеты. Не продаём красивые отчёты.","headline":["Ваш бюджет должен работать.","Не на агентство — на ваш бизнес."],"items":[["Не выставляем счета на тысячи долларов только потому, что можем.","Стоимость ведения определяет объём работ. Рекламные расходы Google и оплату наших услуг обсуждаем отдельно."],["Клики и графики — ещё не прибыль.","Оцениваем заявки, покупки и расходы. Если данных недостаточно, прямо об этом говорим."],["Не продаём рекламу, которая вам не нужна.","Предлагаем кампании под ваши задачи, а изменения бюджета согласуем с вами."]],"close":"Мы заинтересованы не в том, чтобы вы больше тратили, а в том, чтобы реклама помогала вам больше зарабатывать."},"google-search-ads":{"hero":"Не продаём клики ради кликов.","headline":["Вам нужны клиенты.","А не счётчик переходов."],"items":[["Не раздуваем бюджет ради большего количества кликов.","Проверяем поисковые фразы, лишние расходы и стоимость целевых обращений."],["Не прикрываемся высоким CTR.","Показываем, какие запросы и объявления приводят заявки, если их учёт настроен."]],"close":"Стоимость работ согласуем до старта."},"performance-max":{"hero":"Не маскируем убытки красивым ROAS.","headline":["Оборот — ещё не прибыль.","Реклама имеет смысл, когда сходится экономика."],"items":[["Не увеличиваем бюджет только потому, что Google это рекомендует.","Учитываем маржу, стоимость заказа и достоверность учёта покупок, если эти данные доступны."],["Не продаём иллюзию успешной автоматизации.","Проверяем фид, конверсии и изменения кампаний, чтобы отличать обоснованные решения от случайных колебаний."]],"close":"Согласуем расходы и критерии оценки до изменений."},"google-shopping":{"hero":"Не заставляем платить за показы любой ценой.","headline":["Больше показов — не цель.","Важно, какие товары продаются."],"items":[["Не рекламируем весь каталог без разбора.","Учитываем спрос, расходы, наличие и доступные данные о марже товаров."],["Не оправдываем лишние расходы красивыми отчётами.","Показываем, где реклама расходует деньги и какие товары приносят заказы по доступным данным."]],"close":"Работы и рекламный бюджет согласуем отдельно."},"local-google-ads":{"hero":"Не расходуем ваш бюджет на ненужную географию.","headline":["Ваши деньги — на ваших клиентов.","Не на показы за пределами зоны работы."],"items":[["Не навязываем масштабные кампании местному бизнесу.","Подбираем географию под реальную зону обслуживания и согласуем бюджет."],["Не выдаём каждый клик за клиента.","Проверяем поисковые запросы, звонки и заявки, если их можно корректно отслеживать."]],"close":"Платите за согласованные работы, а не за масштаб ради масштаба."}}
MRSEO_RU_ADS_POSITION
,true,512,JSON_THROW_ON_ERROR);
 return $copy[$slug]??null;
}
function mrseo_ru_ads_position_hero($slug){
 $copy=mrseo_ru_ads_position_copy($slug);
 if(!$copy)return;
 ?>
 <a class="mrseo-ads-position-link" href="#mrseo-ads-approach"><?php echo esc_html($copy['hero']);?> <span aria-hidden="true">↓</span></a>
 <?php
}
function mrseo_ru_ads_position_render($slug){
 $copy=mrseo_ru_ads_position_copy($slug);
 if(!$copy)return;
 $hub=$slug==='google-ads';
 ?>
 <section data-ua-stage="approach" class="mrseo-ads-position<?php echo $hub?' mrseo-ads-position-hub':'';?>" id="mrseo-ads-approach" aria-labelledby="mrseo-ads-position-title">
  <div class="pti-wrap mrseo-ads-position-wrap">
   <div class="mrseo-ads-position-intro">
    <span class="mrseo-ads-position-kicker">03 / МЫ РАБОТАЕМ ИНАЧЕ</span>
    <h2 id="mrseo-ads-position-title"><?php echo esc_html($copy['headline'][0]);?> <em><?php echo esc_html($copy['headline'][1]);?></em></h2>
   </div>
   <div class="mrseo-ads-position-items">
    <?php foreach($copy['items'] as $item):?>
    <div class="mrseo-ads-position-item"><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[1]);?></p></div>
    <?php endforeach;?>
   </div>
   <p class="mrseo-ads-position-close"><?php echo esc_html($copy['close']);?></p>
  </div>
 </section>
 <?php
}
