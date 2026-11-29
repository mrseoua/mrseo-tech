<?php
if(!defined('ABSPATH'))exit;
/** Reference marketing page; existing UA local SEO route and semantic H1/lead are rendered by premium-seo-cluster.php. */
// The lower illustrations are intentionally still: retain the original art, remove SMIL only for this page.
$local_static_art=static function($id){
 ob_start();mrseo_ru_psc_art($id);$svg=ob_get_clean();
 $svg=preg_replace('~<(?:animate|animateMotion|animateTransform|set)\\b[^>]*?/>~i','',$svg);
 $svg=preg_replace('~<(animate|animateMotion|animateTransform|set)\\b[^>]*>.*?</\\1>~is','',$svg);
 echo str_replace('class="psc-motion"','class="local-reference-static"',$svg);
};
$local_problems=array(
 array('Конкуренты заметнее в Google Maps','Клиенты ищут ваши услуги поблизости, но видят другие компании.','Выясняем, по каким местным запросам вас не видно, сравниваем профили конкурентов и определяем приоритеты продвижения.'),
 array('Профиль компании не убеждает клиентов','Неактуальные часы работы, мало информации об услугах или непонятные контакты.','Уточняем категории, услуги, описание, адрес, фотографии и другие доступные данные профиля.'),
 array('Люди находят вас, но не обращаются','На сайте неудобно записаться, позвонить или проложить маршрут.','Проверяем мобильные страницы услуг, кнопки связи и путь к обращению. Согласуем нужные изменения.')
);
$local_work=array(
 array('01','Поисковый спрос','Анализируем локальные запросы, конкурентов и видимость в Google и на Картах. Определяем услуги и районы с реальным спросом.'),
 array('02','Google Business Profile','Оптимизируем доступные поля профиля компании, проверяем соответствие информации на сайте и даём рекомендации по работе с отзывами.'),
 array('03','Сайт и местные страницы','Улучшаем SEO существующих страниц услуг, заголовки, локальные посадочные страницы и контакты. Новые страницы — по подтверждённому спросу и согласованному объёму.')
);
?>

<section data-ua-stage="problems" class="pti-section psc-problems local-ref-problems" id="<?php echo esc_attr($psc_problem_id);?>" aria-labelledby="psc-problem-title">
 <div class="pti-wrap">
  <div class="pti-section-head"><div><span class="pti-kicker">02 / УЗНАЁТЕ СВОЮ СИТУАЦИЮ?</span><h2 id="psc-problem-title">Почему местные клиенты <em>выбирают других?</em></h2></div><p>Видимость в поиске — только начало. Важно, чтобы люди могли найти нужную информацию и легко обратиться.</p></div>
  <div class="local-ref-problem-list">
   <?php foreach($local_problems as $i=>$row):?>
    <article class="psc-problem-card local-ref-row">
     <div class="local-ref-mini"><?php $local_static_art($psc_art['problem'][$i]);?></div>
     <div class="local-ref-pain"><span class="local-ref-label">ПРОБЛЕМА <?php echo esc_html(sprintf('%02d',$i+1));?></span><h3><?php echo esc_html($row[0]);?></h3><p><?php echo esc_html($row[1]);?></p></div>
     <div class="local-ref-answer"><span class="local-ref-label">НАШЕ РЕШЕНИЕ</span><p><?php echo esc_html($row[2]);?></p></div>
    </article>
   <?php endforeach;?>
  </div>
 </div>
</section>
<section data-ua-stage="approach" class="local-ref-position-section" id="local-seo-approach" aria-labelledby="local-ref-position-title">
 <div class="pti-wrap">
  <article class="local-ref-position">
   <div class="local-ref-position-intro">
    <span class="pti-kicker">03 / МЫ НЕ ТИПИЧНОЕ SEO-АГЕНТСТВО</span>
   <h2 id="local-ref-position-title">Вы нанимаете специалистов,<br><em>а не продавцов обещаний.</em></h2>
    <p class="local-ref-position-motto">Без пафоса. Без переплат. <em>По сути.</em></p>
   </div>
   <div class="local-ref-position-grid">
    <div class="local-ref-position-item"><h3>Не выставляем счета на тысячи долларов только потому, что можем.</h3><p>Стоимость определяет реальный объём работы, а не амбиции агентства.</p></div>
    <div class="local-ref-position-item"><h3>Дорогие отчёты ещё не сделали ни один бизнес успешным.</h3><p>Не подменяем работу красивыми графиками и показателями, которые не имеют ценности для вашего бизнеса.</p></div>
    <div class="local-ref-position-item"><h3>Не зарабатываем на вашем незнании.</h3><p>Не навязываем лишних услуг и не прикрываемся сложными терминами, чтобы оправдать высокую стоимость.</p></div>
   </div>
   <div class="local-ref-position-close"><p>Мы заинтересованы не в том, чтобы вы больше платили, а в том, чтобы <strong>вы больше зарабатывали.</strong></p></div>
  </article>
 </div>
</section>
<section data-ua-stage="work" class="pti-section pti-alt psc-delivery local-ref-work" id="uws-solution" aria-labelledby="<?php echo esc_attr($psc_delivery_id);?>">
 <div class="pti-wrap">
  <div class="pti-section-head"><div><span class="pti-kicker">04 / КОНКРЕТНЫЕ РАБОТЫ</span><h2 id="<?php echo esc_attr($psc_delivery_id);?>">Что входит <em>в локальное SEO?</em></h2></div><p>Не универсальный пакет. Подбираем работы для вашего бизнеса, города и состояния сайта.</p></div>
  <div class="local-ref-work-grid">
   <?php foreach($local_work as $item):?>
    <article class="pti-step local-ref-work-card"><span class="local-ref-label"><?php echo esc_html($item[0]);?> / 03</span><h3><?php echo esc_html($item[1]);?></h3><p><?php echo esc_html($item[2]);?></p></article>
   <?php endforeach;?>
  </div>
 </div>
</section>
<section class="pti-section local-ref-outcome" aria-labelledby="local-reference-outcome">
 <div class="pti-wrap local-ref-outcome-grid">
  <div data-ua-stage="result" class="local-ref-result psc-result"><span class="pti-kicker">05 / РЕЗУЛЬТАТ И КОНТРОЛЬ</span><h2 id="local-reference-outcome">Вы видите, <em>за что платите.</em></h2><p>На старте — список проблем и приоритеты. После согласованных работ — перечень внесённых изменений и отчёт о доступных показателях.</p><ul><li>Видимость по важным локальным запросам.</li><li>Показы, переходы и доступные действия в профиле Google.</li><li>Обращения с сайта, если настроен их учёт.</li></ul><p class="local-ref-small">Сравниваем изменения с исходными данными. Позиции зависят также от расстояния, конкуренции и алгоритмов Google.</p></div>
  <div data-ua-stage="terms" class="local-ref-terms"><span class="pti-kicker">06 / УСЛОВИЯ СОТРУДНИЧЕСТВА</span><h2>Понятный старт.</h2><ol><li><strong>Выясняем, что нужно.</strong> Учитываем город, услуги, состояние сайта и профиля Google.</li><li><strong>Согласуем разумный бюджет.</strong> Объём работ, стоимость и сроки известны до начала.</li><li><strong>Работаем и отчитываемся.</strong> Показываем конкретные изменения и доступные показатели, не обещаем гарантированного ТОПа.</li></ol><p>Можно начать с отдельной проверки, без обязательства заказывать регулярное продвижение.</p></div>
 </div>
</section>
<section data-ua-stage="faq" class="pti-section psc-faq-section local-ref-faq">
 <div class="pti-wrap pti-faq"><div><span class="pti-kicker">07 / ПЕРЕД НАЧАЛОМ</span><h2 id="<?php echo esc_attr($psc_faq_id);?>">Коротко о <em>важном.</em></h2></div>
 <div><?php foreach($psc['faq'] as $item):?><details><summary><?php echo esc_html($item[0]);?></summary><p><?php echo esc_html($item[1]);?></p></details><?php endforeach;?>
 <details><summary>Сколько стоит локальное SEO?</summary><p>Зависит от состояния профиля, сайта, количества локаций и конкуренции. Согласуем конкретный объём и стоимость перед стартом.</p></details>
 <details><summary>Когда можно ожидать изменений?</summary><p>Срок зависит от состояния сайта и профиля, конкуренции и переобработки данных Google. Сначала фиксируем исходные показатели, затем оцениваем динамику после работ.</p></details></div>
 </div>
</section>
<section data-ua-stage="cta" class="pti-final psc-final local-ref-final" aria-labelledby="<?php echo esc_attr($psc_final_id);?>">
 <div class="pti-wrap"><div class="local-ref-final-card">
  <div><span class="pti-kicker">08 / ПЕРВЫЙ ШАГ</span><h2 id="<?php echo esc_attr($psc_final_id);?>">Вас должны находить <em>в вашем городе.</em></h2><p>Отправьте название бизнеса, город и ссылку на сайт или профиль Google. Обсудим, что мешает получать больше местных обращений.</p></div>
  <div class="local-ref-final-action"><a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>">Обсудить продвижение ↗</a><p>Условия согласуем до начала работ.</p></div>
 </div>
 <nav class="psc-seo-related" aria-label="Связанные SEO-услуги"><a href="<?php echo esc_url(mrseo_url('seo','ru'));?>">Все направления SEO ↗</a><a href="<?php echo esc_url(mrseo_url('service-business-seo','ru'));?>">SEO сайтов услуг ↗</a></nav>
 </div>
</section>
