<?php
if(!defined('ABSPATH'))exit;
/** Reference marketing page; existing UA local SEO route and semantic H1/lead are rendered by premium-seo-cluster.php. */
// The lower illustrations are intentionally still: retain the original art, remove SMIL only for this page.
$local_static_art=static function($id)use($psc_draw){
 ob_start();$psc_draw($id);$svg=ob_get_clean();
 $svg=preg_replace('~<(?:animate|animateMotion|animateTransform|set)\\b[^>]*?/>~i','',$svg);
 $svg=preg_replace('~<(animate|animateMotion|animateTransform|set)\\b[^>]*>.*?</\\1>~is','',$svg);
 echo str_replace('class="psc-motion"','class="local-reference-static"',$svg);
};
$local_restaurant=$psc_native&&$psc_actual_slug==='seo-for-restaurants';
$local_problems=$local_restaurant?$psc_ref_copy['problems']:array(
 array(mrseo_pl_services_text('Конкуренти помітніші в Google Maps'),mrseo_pl_services_text('Клієнти шукають ваші послуги поблизу, але бачать інші компанії.'),mrseo_pl_services_text('З’ясовуємо, за якими місцевими запитами вас не видно, порівнюємо профілі конкурентів і визначаємо пріоритети просування.')),
 array(mrseo_pl_services_text('Профіль компанії не переконує клієнтів'),mrseo_pl_services_text('Неактуальні години роботи, мало інформації про послуги або незрозумілі контакти.'),mrseo_pl_services_text('Уточнюємо категорії, послуги, опис, адресу, фотографії та інші доступні дані профілю.')),
 array(mrseo_pl_services_text('Люди знаходять вас, але не звертаються'),mrseo_pl_services_text('На сайті незручно записатися, зателефонувати чи прокласти маршрут.'),mrseo_pl_services_text('Перевіряємо мобільні сторінки послуг, кнопки зв’язку та шлях до звернення. Погоджуємо потрібні зміни.'))
);
$local_work=$local_restaurant?array_map(
 static fn($item,$i)=>array(sprintf('%02d',$i+1),$item[0],$item[1]),
 $psc_ref_copy['work'],array_keys($psc_ref_copy['work'])
):array(
 array('01',mrseo_pl_services_text('Пошуковий попит'),mrseo_pl_services_text('Аналізуємо локальні запити, конкурентів і видимість у Google та на Картах. Визначаємо послуги й райони, де є реальний попит.')),
 array('02','Google Business Profile',mrseo_pl_services_text('Оптимізуємо доступні поля профілю компанії, перевіряємо відповідність інформації на сайті та даємо рекомендації щодо роботи з відгуками.')),
 array('03',mrseo_pl_services_text('Сайт і місцеві сторінки'),mrseo_pl_services_text('Покращуємо SEO наявних сторінок послуг, заголовки, локальні посадкові сторінки та контакти. Нові сторінки — за підтвердженим попитом і погодженим обсягом.'))
);
?>

<section data-ua-stage="problems" class="pti-section psc-problems local-ref-problems" id="<?php echo esc_attr($psc_problem_id);?>" aria-labelledby="psc-problem-title">
 <div class="pti-wrap">
  <div class="pti-section-head"><div><span class="pti-kicker"><?php echo esc_html(mrseo_pl_services_text('02 / ВПІЗНАЄТЕ СВОЮ СИТУАЦІЮ?'));?></span><h2 id="psc-problem-title"><?php echo esc_html(($local_restaurant?'Por qué las mesas quedan vacías':mrseo_pl_services_text('Чому місцеві клієнти')));?> <em><?php echo esc_html(($local_restaurant?'aunque te encuentren en Google':mrseo_pl_services_text('обирають інших?')));?></em></h2></div><p><?php echo esc_html(mrseo_pl_services_text('Видимість у пошуку — лише початок. Важливо, щоб люди могли знайти потрібну інформацію та легко звернутися.'));?></p></div>
  <div class="local-ref-problem-list">
   <?php foreach($local_problems as $i=>$row):?>
    <article class="psc-problem-card local-ref-row">
     <div class="local-ref-mini"><?php $local_static_art($psc_art['problem'][$i]);?></div>
     <div class="local-ref-pain"><span class="local-ref-label"><?php echo esc_html(mrseo_pl_services_text('ПРОБЛЕМА'));?> <?php echo esc_html(sprintf('%02d',$i+1));?></span><h3><?php echo esc_html($row[0]);?></h3><p><?php echo esc_html($row[1]);?></p></div>
     <div class="local-ref-answer"><span class="local-ref-label"><?php echo esc_html(mrseo_pl_services_text('НАШЕ РІШЕННЯ'));?></span><p><?php echo esc_html($row[2]);?></p></div>
    </article>
   <?php endforeach;?>
  </div>
 </div>
</section>
<section data-ua-stage="approach" class="local-ref-position-section" id="local-seo-approach" aria-labelledby="local-ref-position-title">
 <div class="pti-wrap">
  <article class="local-ref-position">
   <div class="local-ref-position-intro">
    <span class="pti-kicker"><?php echo esc_html(mrseo_pl_services_text('03 / МИ НЕ ТИПОВА SEO-АГЕНЦІЯ'));?></span>
   <h2 id="local-ref-position-title"><?php echo esc_html(mrseo_pl_services_text('Ви наймаєте фахівців,'));?><br><em><?php echo esc_html(mrseo_pl_services_text('а не продавців обіцянок.'));?></em></h2>
    <p class="local-ref-position-motto"><?php echo esc_html(mrseo_pl_services_text('Без пафосу. Без переплат.'));?> <em><?php echo esc_html(mrseo_pl_services_text('По суті.'));?></em></p>
   </div>
   <div class="local-ref-position-grid">
    <div class="local-ref-position-item"><h3><?php echo esc_html(mrseo_pl_services_text('Не виставляємо рахунки на тисячі доларів лише тому, що можемо.'));?></h3><p><?php echo esc_html(mrseo_pl_services_text('Вартість визначає реальний обсяг роботи, а не амбіції агенції.'));?></p></div>
    <div class="local-ref-position-item"><h3><?php echo esc_html(mrseo_pl_services_text('Дорогі звіти ще не зробили жоден бізнес успішним.'));?></h3><p><?php echo esc_html(mrseo_pl_services_text('Не підміняємо роботу красивими графіками та показниками, які не мають цінності для вашого бізнесу.'));?></p></div>
    <div class="local-ref-position-item"><h3><?php echo esc_html(mrseo_pl_services_text('Не заробляємо на вашому незнанні.'));?></h3><p><?php echo esc_html(mrseo_pl_services_text('Не нав’язуємо зайвих послуг і не прикриваємося складними термінами, щоб виправдати високу вартість.'));?></p></div>
   </div>
   <div class="local-ref-position-close"><p><?php echo esc_html(mrseo_pl_services_text('Ми зацікавлені не в тому, щоб ви більше платили, а в тому, щоб'));?> <strong><?php echo esc_html(mrseo_pl_services_text('ви більше заробляли.'));?></strong></p></div>
  </article>
 </div>
</section>
<section data-ua-stage="work" class="pti-section pti-alt psc-delivery local-ref-work" id="uws-solution" aria-labelledby="<?php echo esc_attr($psc_delivery_id);?>">
 <div class="pti-wrap">
  <div class="pti-section-head"><div><span class="pti-kicker"><?php echo esc_html(mrseo_pl_services_text('04 / КОНКРЕТНІ РОБОТИ'));?></span><h2 id="<?php echo esc_attr($psc_delivery_id);?>"><?php echo esc_html(($local_restaurant?'Qué comprobamos':mrseo_pl_services_text('Що входить')));?> <em><?php echo esc_html(($local_restaurant?'en cada local':mrseo_pl_services_text('у локальне SEO?')));?></em></h2></div><p><?php echo esc_html(($local_restaurant?'Adaptamos el trabajo por local, carta, horarios y sistema de reservas.':mrseo_pl_services_text('Не універсальний пакет. Підбираємо роботи для вашого бізнесу, міста та стану сайту.')));?></p></div>
  <div class="local-ref-work-grid">
   <?php foreach($local_work as $item):?>
    <article class="pti-step local-ref-work-card"><span class="local-ref-label"><?php echo esc_html($item[0]);?> / 03</span><h3><?php echo esc_html($item[1]);?></h3><p><?php echo esc_html($item[2]);?></p></article>
   <?php endforeach;?>
  </div>
 </div>
</section>
<section class="pti-section local-ref-outcome" aria-labelledby="local-reference-outcome">
 <div class="pti-wrap local-ref-outcome-grid">
  <div data-ua-stage="result" class="local-ref-result psc-result"><span class="pti-kicker"><?php echo esc_html(mrseo_pl_services_text('05 / РЕЗУЛЬТАТ І КОНТРОЛЬ'));?></span><h2 id="local-reference-outcome"><?php echo esc_html(($local_restaurant?'Revisión':mrseo_pl_services_text('Ви бачите,')));?> <em><?php echo esc_html(($local_restaurant?'por restaurante.':mrseo_pl_services_text('за що платите.')));?></em></h2><p><?php echo esc_html(($local_restaurant?'Recibes el registro de cambios en la ficha, la carta y los enlaces de reserva.':mrseo_pl_services_text('На старті — список проблем і пріоритети. Після погоджених робіт — перелік внесених змін та звіт про доступні показники.')));?></p><ul><li><?php echo esc_html(($local_restaurant?'Búsquedas locales que llevan a la ficha o a la web.':mrseo_pl_services_text('Видимість за важливими локальними запитами.')));?></li><li><?php echo esc_html(($local_restaurant?'Enlaces de carta, indicaciones y reserva comprobados.':mrseo_pl_services_text('Покази, переходи та доступні дії в профілі Google.')));?></li><li><?php echo esc_html(($local_restaurant?'Solicitudes de reserva cuando su seguimiento está disponible.':mrseo_pl_services_text('Звернення із сайту, якщо налаштовано їх облік.')));?></li></ul><p class="local-ref-small"><?php echo esc_html(mrseo_pl_services_text('Порівнюємо зміни з вихідними даними. Позиції залежать також від відстані, конкуренції та алгоритмів Google.'));?></p></div>
  <div data-ua-stage="terms" class="local-ref-terms"><span class="pti-kicker"><?php echo esc_html(mrseo_pl_services_text('06 / УМОВИ СПІВПРАЦІ'));?></span><h2><?php echo esc_html(mrseo_pl_services_text('Зрозумілий старт.'));?></h2><ol><li><strong><?php echo esc_html(mrseo_pl_services_text('З’ясовуємо, що потрібно.'));?></strong> <?php echo esc_html(mrseo_pl_services_text('Враховуємо місто, послуги, стан сайту й профілю Google.'));?></li><li><strong><?php echo esc_html(mrseo_pl_services_text('Погоджуємо розумний бюджет.'));?></strong> <?php echo esc_html(mrseo_pl_services_text('Обсяг робіт, вартість і строки відомі до початку.'));?></li><li><strong><?php echo esc_html(mrseo_pl_services_text('Працюємо та звітуємо.'));?></strong> <?php echo esc_html(mrseo_pl_services_text('Показуємо конкретні зміни й доступні показники, не обіцяємо гарантованого ТОПу.'));?></li></ol><p><?php echo esc_html(mrseo_pl_services_text('Можна почати з окремої перевірки, без зобов’язання замовляти регулярне просування.'));?></p></div>
 </div>
</section>
<section data-ua-stage="faq" class="pti-section psc-faq-section local-ref-faq">
 <div class="pti-wrap pti-faq"><div><span class="pti-kicker"><?php echo esc_html(mrseo_pl_services_text('07 / ПЕРЕД ПОЧАТКОМ'));?></span><h2 id="<?php echo esc_attr($psc_faq_id);?>"><?php echo esc_html(mrseo_pl_services_text('Коротко про'));?> <em><?php echo esc_html(mrseo_pl_services_text('важливе.'));?></em></h2></div>
 <div><?php foreach($psc['faq'] as $item):?><details><summary><?php echo esc_html($item[0]);?></summary><p><?php echo esc_html($item[1]);?></p></details><?php endforeach;?>
 <?php if(!$local_restaurant):?><details><summary><?php echo esc_html(mrseo_pl_services_text('Скільки коштує локальне SEO?'));?></summary><p><?php echo esc_html(mrseo_pl_services_text('Залежить від стану профілю, сайту, кількості локацій та конкуренції. Погоджуємо конкретний обсяг і вартість перед стартом.'));?></p></details>
 <details><summary><?php echo esc_html(mrseo_pl_services_text('Коли можна очікувати зміни?'));?></summary><p><?php echo esc_html(mrseo_pl_services_text('Строк залежить від стану сайту й профілю, конкуренції та переобробки даних Google. Спочатку фіксуємо вихідні показники, потім оцінюємо динаміку після робіт.'));?></p></details><?php endif;?></div>
 </div>
</section>
<section data-ua-stage="cta" class="pti-final psc-final local-ref-final" aria-labelledby="<?php echo esc_attr($psc_final_id);?>">
 <div class="pti-wrap"><div class="local-ref-final-card">
  <div><span class="pti-kicker"><?php echo esc_html(mrseo_pl_services_text('08 / ПЕРШИЙ КРОК'));?></span><h2 id="<?php echo esc_attr($psc_final_id);?>"><?php echo esc_html(($local_restaurant?'Facilita que te encuentren':mrseo_pl_services_text('Вас мають знаходити')));?> <em><?php echo esc_html(($local_restaurant?'y reserven.':mrseo_pl_services_text('у вашому місті.')));?></em></h2><p><?php echo esc_html(($local_restaurant?'Envíanos el nombre del restaurante, su ficha y el enlace de reserva para revisar qué puede dificultar el recorrido.':mrseo_pl_services_text('Надішліть назву бізнесу, місто та посилання на сайт або профіль Google. Обговоримо, що заважає отримувати більше місцевих звернень.')));?></p></div>
  <div class="local-ref-final-action"><a class="pti-pill" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html(mrseo_pl_services_text('Обговорити просування ↗'));?></a><p><?php echo esc_html(mrseo_pl_services_text('Умови погоджуємо до початку робіт.'));?></p></div>
 </div>
 <nav class="psc-seo-related" aria-label="<?php echo esc_attr(mrseo_pl_services_text('Суміжні SEO-послуги'));?>"><?php if($local_restaurant):foreach($psc_ref_copy['links'] as [$slug,$label]):?><a href="<?php echo esc_url(mrseo_url($slug));?>"><?php echo esc_html($label);?></a><?php endforeach;else:?><a href="<?php echo esc_url(mrseo_url('seo',in_array(mrseo_locale(),array('fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'),true)?mrseo_locale():($psc_pl?'pl':'uk')));?>"><?php echo esc_html(mrseo_pl_services_text('Усі напрями SEO ↗'));?></a><a href="<?php echo esc_url(mrseo_url('service-business-seo',in_array(mrseo_locale(),array('fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'),true)?mrseo_locale():($psc_pl?'pl':'uk')));?>"><?php echo esc_html(mrseo_pl_services_text('SEO сайтів послуг ↗'));?></a><?php endif;?></nav>
 </div>
</section>
