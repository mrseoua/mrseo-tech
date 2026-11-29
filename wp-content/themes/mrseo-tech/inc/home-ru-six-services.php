<?php
/**
 * Premium five-service homepage directory, RU translation; preserve the approved UA directory layout.
 * Earth hero, global header/footer and non-home locales are intentionally unchanged.
 * Illustrations are HTML/CSS interface studies, not screenshots or real campaign statistics.
 */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/home-service-sublinks.php';
$services = [
 ['key'=>'seo','number'=>'01','kicker'=>'SEARCH','name'=>'SEO','slug'=>'seo',
  'copy'=>'Сайт есть, но Google показывает конкурентов? Проверим структуру, индексацию и страницы услуг, чтобы убрать препятствия для органического поиска.',
  'link'=>'О SEO'],
 ['key'=>'ads','number'=>'02','kicker'=>'GOOGLE ADS','name'=>'Google Ads','slug'=>'google-ads',
  'copy'=>'Реклама расходует бюджет, а результат непонятен? Сопоставим кампании, товарные фиды и конверсии, чтобы решения опирались на данные.',
  'link'=>'О Google Ads'],
 ['key'=>'horoshop','number'=>'03','kicker'=>'HOROSHOP','name'=>'Хорошоп','slug'=>'horoshop',
  'copy'=>'Магазин на Хорошоп нуждается в развитии? Проверим фильтры, категории, индексацию, фиды и настройки рекламы.',
  'link'=>'О Хорошоп'],
 ['key'=>'sites','number'=>'04','kicker'=>'WEBSITES','name'=>'Сайты','slug'=>'service-websites',
  'copy'=>'Нужен сайт, на котором легко выбрать услугу и оставить заявку? Создаём лендинги, корпоративные сайты и понятные страницы бизнеса.',
  'link'=>'О сайтах'],
 ['key'=>'dev','number'=>'05','kicker'=>'DEVELOPMENT','name'=>'Веб-разработка','slug'=>'web-development',
  'copy'=>'Работу тормозят ручные действия и разрозненные системы? Разрабатываем личные кабинеты, API-интеграции, парсинг и автоматизацию бизнеса.',
  'link'=>'О веб-разработке']
];
?>
<section class="hsix" id="pt-development" aria-labelledby="hsix-heading">
 <div class="hsix-shell">
  <div class="hsix-heading">
   <div><span class="hsix-heading-rule" aria-hidden="true"></span><h2 id="hsix-heading">Услуги MrSeo.tech</h2></div>
   <p>Пять направлений. Решения под задачи вашего бизнеса.</p>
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
    <div class="hsix-browser" role="img" aria-label="<?php echo esc_attr('Демонстрационный интерфейс направления '.$service['name'].', без данных клиентов');?>">
     <div class="hsix-browser-top"><span class="hsix-dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="hsix-browser-label"><?php echo esc_html([
      'seo'=>'ПОИСК / ВИДИМОСТЬ','ads'=>'РЕКЛАМНЫЕ КАМПАНИИ','commerce'=>'МАГАЗИН / КАТАЛОГ',
      'horoshop'=>'HOROSHOP / КАТАЛОГ','dev'=>'РАЗРАБОТКА / ИНТЕГРАЦИИ','sites'=>'САЙТ / АДАПТИВНОСТЬ'
     ][$key]);?></span></div>
     <div class="hsix-browser-screen" aria-hidden="true">
      <?php if($key==='seo'):?>
       <div class="hsix-search"><span>⌕</span> ваш бізнес <b>↗</b></div>
       <div class="hsix-serp"><small>example.com / services</small><i class="hsix-line hsix-line--blue"></i><i class="hsix-line hsix-line--mint"></i><i class="hsix-line hsix-line--gray"></i></div>
       <div class="hsix-serp hsix-serp--second"><small>example.com / solutions</small><i class="hsix-line hsix-line--pale"></i><i class="hsix-line hsix-line--gray"></i></div>
      <?php elseif($key==='ads'):?>
       <div class="hsix-ads-label"><span class="hsix-gads-symbol"><i></i><i></i><i></i></span><strong>Кампании</strong><span class="hsix-live-dot"></span></div>
       <svg class="hsix-chart" viewBox="0 0 300 100" preserveAspectRatio="none" focusable="false" aria-hidden="true"><path d="M0 99V77 C35 70 50 69 65 54 S110 51 133 47 S170 16 192 24 S235 35 256 14 S285 12 300 3 V99Z" fill="#e0efed"/><path d="M0 77 C35 70 50 69 65 54 S110 51 133 47 S170 16 192 24 S235 35 256 14 S285 12 300 3" fill="none" stroke="#158eb2" stroke-width="3" stroke-linecap="round"/><circle cx="192" cy="24" r="5" fill="#fff" stroke="#158eb2" stroke-width="2"/></svg>
       <div class="hsix-metrics"><span>Клики</span><span>Заявки</span><span>Стоимость</span><span>ROAS</span></div>
      <?php elseif($key==='commerce'):?>
       <div class="hsix-commerce-bar"><span></span><span></span></div>
       <div class="hsix-products"><div><span class="hsix-product-shoe">◕</span><i></i><small></small></div><div><span class="hsix-product-headphones">◉</span><i></i><small></small></div><div><span class="hsix-product-bag">▣</span><i></i><small></small></div></div>
       <div class="hsix-sales"><span>Заказы</span><div class="hsix-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div></div>
      <?php elseif($key==='horoshop'):?>
       <div class="hsix-shop-screen"><div class="hsix-shop-sidebar"><img class="hsix-shop-logo" src="<?php echo esc_url(get_template_directory_uri().'/assets/horoshop-wordmark.svg');?>" alt="" width="86" height="22" decoding="async"><i></i><i></i><i></i><i></i></div><div class="hsix-shop-list"><strong>Каталог магазина</strong><div><i class="hsix-folder"></i><span>Категории</span><b>✓</b></div><div><i class="hsix-folder"></i><span>Товары</span><b>✓</b></div><div><i class="hsix-folder"></i><span>Фильтры</span><b>✓</b></div><div><i class="hsix-gear">✦</i><span>SEO-настройки</span><b>✓</b></div></div></div>
      <?php elseif($key==='dev'):?>
       <div class="hsix-dev-screen"><div class="hsix-code"><span>01&nbsp; <b>const</b> project = {</span><span>02&nbsp; &nbsp; crm: <em>true</em>,</span><span>03&nbsp; &nbsp; api: <em>'connected'</em>,</span><span>04&nbsp; &nbsp; payment: <em>true</em>,</span><span>05&nbsp; &nbsp; workflows: [</span><span>06&nbsp; &nbsp; &nbsp; <em>'automation'</em></span><span>07&nbsp; &nbsp; ]</span><span>08&nbsp; }</span></div><div class="hsix-dev-panel"><i></i><div><span>Кабинет</span><b></b></div><div><span>CRM / API</span><b></b></div><div><span>Платежи</span><b></b></div></div></div>
      <?php else:?>
       <div class="hsix-site-screen"><div class="hsix-site-window"><div class="hsix-site-menu"><i></i><i></i><i></i></div><div class="hsix-site-main"><div><strong></strong><span></span><span></span><b></b></div><i class="hsix-landscape"></i></div></div><div class="hsix-device hsix-device--tablet"><i></i><span></span><b></b></div><div class="hsix-device hsix-device--phone"><i></i><span></span><b></b></div></div>
      <?php endif;?>
     </div>
    </div>
    <div class="hsix-card-footer">
     <p><?php echo esc_html($service['copy']);?></p>
     <?php $subgroups=mrseo_ru_menu_sections($key); ?>
     <details class="hsix-subservices" name="hsix-subservices">
      <summary aria-label="<?php echo esc_attr('Показать подуслуги: '.$service['name']);?>"><span>Посмотреть услуги</span><span class="hsix-sub-chevron" aria-hidden="true">⌄</span></summary>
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
     <span class="hsix-cta-kicker"><span aria-hidden="true">↗</span> НЕ НАБОР УСЛУГ. РЕШЕНИЕ ВАШЕЙ ЗАДАЧИ.</span>
     <h3 id="hsix-cta-title">Есть проблема?<br><em>Найдём решение.</em></h3>
     <p>Мало заявок, реклама не работает, сайт не виден в Google или нужен новый продукт? Начинаем с причины, а не с продажи услуги.</p>
     <a href="<?php echo esc_url(mrseo_url('contact','ru'));?>">Рассказать о задаче <span aria-hidden="true">↗</span></a>
    </div>
   </aside>
  </div>
 </div>
</section>
