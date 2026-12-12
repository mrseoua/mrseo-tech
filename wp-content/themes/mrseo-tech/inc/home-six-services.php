<?php
/**
 * Premium five-service homepage directory for Ukrainian and Polish pages.
 * Earth hero, global header/footer and non-home locales are intentionally unchanged.
 * Illustrations are HTML/CSS interface studies, not screenshots or real campaign statistics.
 */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/home-service-sublinks.php';
$pl=mrseo_locale()==='pl';$native=mrseo_native_market();
$services = [
 ['key'=>'seo','number'=>'01','kicker'=>'SEARCH','name'=>'SEO','slug'=>'seo',
  'copy'=>mrseo_pl_editorial_text('Сайт є, але Google показує конкурентів? Перевіримо структуру, індексацію та сторінки послуг, щоб прибрати перешкоди для органічного пошуку.'),
  'link'=>mrseo_pl_editorial_text('Про SEO')],
 ['key'=>'ads','number'=>'02','kicker'=>'GOOGLE ADS','name'=>'Google Ads','slug'=>'google-ads',
  'copy'=>mrseo_pl_editorial_text('Реклама витрачає бюджет, а результат незрозумілий? Зіставимо кампанії, товарні фіди й конверсії, щоб рішення спиралися на дані.'),
  'link'=>mrseo_pl_editorial_text('Про Google Ads')],
 ['key'=>'horoshop','number'=>'03','kicker'=>'HOROSHOP','name'=>'Хорошоп','slug'=>'horoshop',
  'copy'=>mrseo_pl_editorial_text('Магазин на Хорошоп потребує розвитку? Перевіримо фільтри, категорії, індексацію, фіди та налаштування реклами.'),
  'link'=>mrseo_pl_editorial_text('Про Хорошоп')],
 ['key'=>'sites','number'=>'04','kicker'=>'WEBSITES','name'=>'Сайти','slug'=>'service-websites',
  'copy'=>mrseo_pl_editorial_text('Потрібен сайт, на якому легко обрати послугу й залишити заявку? Створюємо лендінги, корпоративні сайти та зрозумілі сторінки бізнесу.'),
  'link'=>mrseo_pl_editorial_text('Про сайти')],
 ['key'=>'dev','number'=>'05','kicker'=>'DEVELOPMENT','name'=>'Веброзробка','slug'=>'web-development',
  'copy'=>mrseo_pl_editorial_text('Роботу гальмують ручні дії й розрізнені системи? Розробляємо особисті кабінети, API-інтеграції, парсинг і бізнес-автоматизацію.'),
  'link'=>mrseo_pl_editorial_text('Про веброзробку')]
];
if($native){
 $groups=mrseo_native_groups();
 if (mrseo_md_market()) {
  $services = array_values(array_filter($services, static fn($service) => isset($groups[$service['key']])));
 }
 foreach($services as &$service){
  [$service['slug'],$service['name']]=$groups[$service['key']];
  $service['kicker']=$service['name'];
  if (mrseo_md_market()) $service['copy'] = mrseo_md_service_page($service['slug'])['description'];
 }
 unset($service);
}
if($pl){
 $polish_hubs=array('horoshop'=>'tworzenie-sklepow-internetowych','sites'=>'tworzenie-stron-internetowych');
 foreach($services as &$service){
  $service['name']=mrseo_pl_editorial_text($service['name']);
  $service['slug']=$polish_hubs[$service['key']]??$service['slug'];
  if($service['key']==='horoshop')$service['kicker']='SKLEPY';
 }
 unset($service);
}
?>
<section class="hsix" id="pt-development" aria-labelledby="hsix-heading">
 <div class="hsix-shell">
  <div class="hsix-heading">
   <div><span class="hsix-heading-rule" aria-hidden="true"></span><h2 id="hsix-heading"><?php echo esc_html(mrseo_pl_editorial_text('Послуги MrSeo.tech'));?></h2></div>
   <p><?php echo esc_html(mrseo_pl_editorial_text('П’ять напрямів. Рішення під задачі вашого бізнесу.'));?></p>
  </div>
  <div class="hsix-grid">
   <?php foreach ($services as $service):
    $key=$service['key'];
   ?>
   <article class="hsix-card hsix-card--<?php echo esc_attr($key);?>">
    <div class="hsix-card-header">
     <span class="hsix-kicker"><?php echo esc_html($service['number'].' / '.$service['kicker']);?></span>
     <h3><?php echo esc_html($service['name']);?></h3>
    </div>
    <div class="hsix-browser" role="img" aria-label="<?php echo esc_attr(mrseo_pl_editorial_text('Демонстраційний інтерфейс напрямку ').$service['name'].mrseo_pl_editorial_text(', без даних клієнтів'));?>">
     <div class="hsix-browser-top"><span class="hsix-dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="hsix-browser-label"><?php echo esc_html([
      'seo'=>mrseo_pl_editorial_text('ПОШУК / ВИДИМІСТЬ'),'ads'=>mrseo_pl_editorial_text('РЕКЛАМНІ КАМПАНІЇ'),'commerce'=>mrseo_pl_editorial_text('МАГАЗИН / КАТАЛОГ'),
      'horoshop'=>mrseo_pl_editorial_text('HOROSHOP / КАТАЛОГ'),'dev'=>mrseo_pl_editorial_text('РОЗРОБКА / ІНТЕГРАЦІЇ'),'sites'=>mrseo_pl_editorial_text('САЙТ / АДАПТИВНІСТЬ')
     ][$key]);?></span></div>
     <div class="hsix-browser-screen" aria-hidden="true">
      <?php if($key==='seo'):?>
       <div class="hsix-search"><span>⌕</span> <?php echo esc_html(mrseo_pl_editorial_text('ваш бізнес'));?> <b>↗</b></div>
       <div class="hsix-serp"><small>example.com / services</small><i class="hsix-line hsix-line--blue"></i><i class="hsix-line hsix-line--mint"></i><i class="hsix-line hsix-line--gray"></i></div>
       <div class="hsix-serp hsix-serp--second"><small>example.com / solutions</small><i class="hsix-line hsix-line--pale"></i><i class="hsix-line hsix-line--gray"></i></div>
      <?php elseif($key==='ads'):?>
       <div class="hsix-ads-label"><span class="hsix-gads-symbol"><i></i><i></i><i></i></span><strong><?php echo esc_html(mrseo_pl_editorial_text('Кампанії'));?></strong><span class="hsix-live-dot"></span></div>
       <svg class="hsix-chart" viewBox="0 0 300 100" preserveAspectRatio="none" focusable="false" aria-hidden="true"><path d="M0 99V77 C35 70 50 69 65 54 S110 51 133 47 S170 16 192 24 S235 35 256 14 S285 12 300 3 V99Z" fill="#e0efed"/><path d="M0 77 C35 70 50 69 65 54 S110 51 133 47 S170 16 192 24 S235 35 256 14 S285 12 300 3" fill="none" stroke="#158eb2" stroke-width="3" stroke-linecap="round"/><circle cx="192" cy="24" r="5" fill="#fff" stroke="#158eb2" stroke-width="2"/></svg>
       <div class="hsix-metrics"><span><?php echo esc_html(mrseo_pl_editorial_text('Кліки'));?></span><span><?php echo esc_html(mrseo_pl_editorial_text('Заявки'));?></span><span><?php echo esc_html(mrseo_pl_editorial_text('Вартість'));?></span><span>ROAS</span></div>
      <?php elseif($key==='commerce'):?>
       <div class="hsix-commerce-bar"><span></span><span></span></div>
       <div class="hsix-products"><div><span class="hsix-product-shoe">◕</span><i></i><small></small></div><div><span class="hsix-product-headphones">◉</span><i></i><small></small></div><div><span class="hsix-product-bag">▣</span><i></i><small></small></div></div>
       <div class="hsix-sales"><span><?php echo esc_html(mrseo_pl_editorial_text('Замовлення'));?></span><div class="hsix-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div></div>
      <?php elseif($key==='horoshop'):?>
       <div class="hsix-shop-screen"><div class="hsix-shop-sidebar"><?php if($pl||$native):?><span class="hsix-shop-logo"><?php mrseo_category_icon(1);?></span><?php else:?><img class="hsix-shop-logo" src="<?php echo esc_url(get_template_directory_uri().'/assets/horoshop-wordmark.svg');?>" alt="" width="86" height="22" decoding="async"><?php endif;?><i></i><i></i><i></i><i></i></div><div class="hsix-shop-list"><strong><?php echo esc_html(mrseo_pl_editorial_text('Каталог магазину'));?></strong><div><i class="hsix-folder"></i><span><?php echo esc_html(mrseo_pl_editorial_text('Категорії'));?></span><b>✓</b></div><div><i class="hsix-folder"></i><span><?php echo esc_html(mrseo_pl_editorial_text('Товари'));?></span><b>✓</b></div><div><i class="hsix-folder"></i><span><?php echo esc_html(mrseo_pl_editorial_text('Фільтри'));?></span><b>✓</b></div><div><i class="hsix-gear">✦</i><span><?php echo esc_html(mrseo_pl_editorial_text('SEO-налаштування'));?></span><b>✓</b></div></div></div>
      <?php elseif($key==='dev'):?>
       <div class="hsix-dev-screen"><div class="hsix-code"><span>01&nbsp; <b>const</b> project = {</span><span>02&nbsp; &nbsp; crm: <em>true</em>,</span><span>03&nbsp; &nbsp; api: <em>'connected'</em>,</span><span>04&nbsp; &nbsp; payment: <em>true</em>,</span><span>05&nbsp; &nbsp; workflows: [</span><span>06&nbsp; &nbsp; &nbsp; <em>'automation'</em></span><span>07&nbsp; &nbsp; ]</span><span>08&nbsp; }</span></div><div class="hsix-dev-panel"><i></i><div><span><?php echo esc_html(mrseo_pl_editorial_text('Кабінет'));?></span><b></b></div><div><span>CRM / API</span><b></b></div><div><span><?php echo esc_html(mrseo_pl_editorial_text('Платежі'));?></span><b></b></div></div></div>
      <?php else:?>
       <div class="hsix-site-screen"><div class="hsix-site-window"><div class="hsix-site-menu"><i></i><i></i><i></i></div><div class="hsix-site-main"><div><strong></strong><span></span><span></span><b></b></div><i class="hsix-landscape"></i></div></div><div class="hsix-device hsix-device--tablet"><i></i><span></span><b></b></div><div class="hsix-device hsix-device--phone"><i></i><span></span><b></b></div></div>
      <?php endif;?>
     </div>
    </div>
    <div class="hsix-card-footer">
     <p><?php echo esc_html($service['copy']);?></p>
     <?php $subgroups=$native?mrseo_native_home_subgroups($key):($pl?mrseo_pl_home_subservice_groups($service):mrseo_home_subservice_groups($key)); ?>
     <details class="hsix-subservices" name="hsix-subservices">
      <summary aria-label="<?php echo esc_attr(mrseo_pl_editorial_text('Показати підпослуги: ').$service['name']);?>"><span><?php echo esc_html(mrseo_pl_editorial_text('Переглянути послуги'));?></span><span class="hsix-sub-chevron" aria-hidden="true">⌄</span></summary>
      <div class="hsix-subpanel">
       <?php foreach($subgroups as $subgroup):?>
       <div class="hsix-subgroup">
        <strong><?php echo esc_html($subgroup['title']);?></strong>
        <ul>
         <?php foreach($subgroup['items'] as $sub):?>
         <li><a href="<?php echo esc_url($sub['url']);?>"><?php echo esc_html($sub['label']);?><span aria-hidden="true">↗</span></a></li>
         <?php endforeach;?>
        </ul>
       </div>
       <?php endforeach;?>
      </div>
     </details>
    </div>
   </article>
   <?php endforeach;?>
   <aside class="hsix-cta" aria-labelledby="hsix-cta-title">
    <div class="hsix-cta-orbit hsix-cta-orbit--one" aria-hidden="true"></div>
    <div class="hsix-cta-orbit hsix-cta-orbit--two" aria-hidden="true"></div>
    <div class="hsix-cta-content">
     <span class="hsix-cta-kicker"><span aria-hidden="true">↗</span> <?php echo esc_html(mrseo_pl_editorial_text('НЕ НАБІР ПОСЛУГ. РІШЕННЯ ВАШОЇ ЗАДАЧІ.'));?></span>
     <h3 id="hsix-cta-title"><?php echo esc_html(mrseo_pl_editorial_text('Є проблема?'));?><br><em><?php echo esc_html(mrseo_pl_editorial_text('Знайдемо рішення.'));?></em></h3>
     <p><?php echo esc_html(mrseo_pl_editorial_text('Мало заявок, реклама не працює, сайт не видно в Google чи потрібен новий продукт? Починаємо з причини, а не з продажу послуги.'));?></p>
     <a href="<?php echo esc_url($native?mrseo_url('contact',mrseo_locale()):($pl?mrseo_url('contact','pl'):mrseo_url('contact','uk')));?>"><?php echo esc_html(mrseo_pl_editorial_text('Розповісти про задачу'));?> <span aria-hidden="true">↗</span></a>
    </div>
   </aside>
  </div>
 </div>
</section>
