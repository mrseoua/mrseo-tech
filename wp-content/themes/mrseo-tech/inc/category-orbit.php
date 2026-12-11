<?php
/** Ukrainian category orbit navigation; existing landing content and metadata remain intact. */
if (!defined('ABSPATH')) exit;
function mrseo_category_home_data(){return json_decode('{"seo":["SEO-ПРОСУВАННЯ САЙТІВ","SEO-просування сайтів.","Допоможемо клієнтам знайти вас.","SEO-просування сайтів починаємо з пошукового попиту, технічної перевірки та структури. Знаходимо, що заважає клієнтам бачити ваші сторінки в Google, і погоджуємо пріоритети роботи.","Знайти причину низької видимості","SEO / ПОШУК","ukseo-cases","ukseo-services","seo","seo"],"google-ads":["КОНТЕКСТНА РЕКЛАМА GOOGLE ADS","Контекстна реклама Google Ads.","Заявки під контролем.","Налаштовуємо та ведемо контекстну рекламу Google Ads із фокусом на заявки, покупки й витрати. Перевіряємо конверсії та економіку кампаній. Не роздуваємо бюджети й не продаємо красиві звіти.","Перевірити ефективність реклами","ADS / КАМПАНІЇ","ukads-problems","ukads-services","ads","ads"],"horoshop":["СТВОРЕННЯ ТА РОЗВИТОК МАГАЗИНІВ","Послуги для магазинів на Хорошоп.","Допоможемо розвивати продажі.","Допомагаємо запустити магазин на Хорошоп або поліпшити наявний: каталог, SEO, Google Ads, товарні фіди та аналітика. Враховуємо можливості платформи й тарифу.","Знайти точки росту магазину","HOROSHOP / МАГАЗИН","ukhoroshop-start","hs-services","shop","horoshop"],"service-websites":["СТВОРЕННЯ САЙТІВ ДЛЯ БІЗНЕСУ","Розробка сайтів для бізнесу.","Створюємо шлях до замовлення.","Розробка сайтів під ключ — від структури й дизайну до адаптивності та запуску. Проєктуємо сторінки, де клієнт швидко розуміє пропозицію, знаходить потрібну послугу та може звернутися.","Обговорити майбутній сайт","WEB / ДИЗАЙН","uws-pains","category-services","sites","sites"],"web-development":["ВЕБРОЗРОБКА ДЛЯ БІЗНЕСУ","Веброзробка для бізнесу.","Рішення під ваші процеси.","Розробка програмного забезпечення для бізнесу: CRM, вебзастосунки, інтеграції й автоматизація під реальні процеси компанії. Прибираємо ручні операції там, де це виправдано, та погоджуємо критерії приймання.","Розібрати бізнес-процес","DEV / СИСТЕМИ","problems","dev-services","dev","dev"]}',true);}
function mrseo_category_service_desc(){return json_decode('{"local-seo":"Залучайте клієнтів із вашого міста й регіону.","ecommerce-seo":"Категорії, фільтри та товари під попит покупців.","service-business-seo":"Сторінки послуг, які відповідають запитам клієнтів.","international-seo":"Пошукова стратегія для різних країн і мов.","seo-audit":"Діагностика перешкод і пріоритетний план виправлень.","google-search-ads":"Оголошення за релевантними комерційними запитами.","google-shopping":"Товарні кампанії з контролем якості каталогу.","performance-max":"Кампанії з перевіркою конверсій та економіки продажів.","merchant-center":"Перевірка товарних даних і причин відхилень.","google-ads-audit":"Знаходимо непродуктивні витрати та помилки обліку.","local-google-ads":"Реклама в реальній зоні обслуговування.","google-remarketing":"Повернення зацікавленої аудиторії з урахуванням згоди.","setup":"Каталог, оплата, доставка та перевірка замовлення.","seo":"Категорії та фільтри під пошуковий попит.","audit":"Індексація, canonical і технічні обмеження платформи.","ads":"Кампанії для товарів і контроль покупок.","search-ads":"Пошукові оголошення під асортимент магазину.","shopping":"Товарна реклама на основі коректного фіда.","pmax":"Performance Max із перевіреними сигналами продажів.","feeds":"Точність цін, наявності й атрибутів товарів.","ga4":"Вимірювання покупок і шляху до замовлення.","wordpress-development":"Керований сайт із редактором контенту.","landing-pages":"Окрема пропозиція для цільової рекламної кампанії.","local-business-websites":"Зрозумілі послуги, контакти та зручний запис.","corporate-websites":"Структура для напрямів, команди й клієнтів компанії.","website-redesign":"Оновлення інтерфейсу зі збереженням важливих URL.","website-maintenance":"Оновлення, резервні копії та контроль роботи.","website-speed-security":"Перевірка швидкості й технічних ризиків.","business-automation":"Менше ручних операцій у щоденних процесах.","crm-development":"Заявки, статуси та робота менеджерів в одній системі.","web-applications":"Онлайн-сервіси з бізнес-логікою та ролями.","business-dashboards":"Показники компанії в зрозумілому інтерфейсі.","client-portals":"Доступ клієнтів до статусів, документів і заявок.","api-integrations":"Обмін даними між потрібними сервісами.","custom-functionality":"Функції, яких бракує готовим рішенням.","data-parsing":"Збір та синхронізація потрібних даних.","payment-integration":"Оплата, підтвердження та статуси транзакцій.","ai-agents":"Асистенти для погоджених задач і процесів.","chatbot-development":"Діалоги, відповіді та передача звернень команді.","mobile-app-development":"Мобільний продукт для iOS та Android.","ecommerce-mobile-apps":"Мобільний шлях від каталогу до покупки.","corporate-mobile-apps":"Робочі інструменти для мобільної команди.","pwa-development":"Вебзастосунок із можливостями встановлення."}',true);}
function mrseo_category_is_root(){
 $slug=mrseo_slug();
 if(mrseo_native_market())return in_array($slug,array('seo','google-ads','web-development','website-design','online-shop-development'),true)&&mrseo_native_service_route();
 if(mrseo_locale()==='pl')return mrseo_pl_service_route()&&in_array($slug,array('seo','google-ads','web-development','tworzenie-stron-internetowych','tworzenie-sklepow-internetowych'),true);
 if(mrseo_locale()!=='uk'||!isset(mrseo_category_home_data()[$slug]))return false;
 $path=wp_parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);
 return untrailingslashit($path)===untrailingslashit(wp_parse_url(home_url('/'.$slug.'/'),PHP_URL_PATH));
}
add_action('wp_enqueue_scripts',function(){
 if(!mrseo_category_is_root())return;
 wp_enqueue_style('mrseo-category-home-engine',get_template_directory_uri().'/assets/home-uk-premium.css',array('mrseo-style'),'1.0.1');
 wp_enqueue_style('mrseo-category-home-layout',get_template_directory_uri().'/assets/category-home.css',array('mrseo-category-home-engine'),'2.4.3');
 wp_enqueue_style('mrseo-category-tiles',get_template_directory_uri().'/assets/category-tiles.css',array('mrseo-category-home-layout'),'2.0.2');
 if(in_array(mrseo_locale(),array('pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'),true)){
  $tiles=file_get_contents(get_template_directory().'/assets/category-tiles.css');
  wp_add_inline_style('mrseo-category-tiles',str_replace('html[lang="uk-UA"]','html[lang="'.(mrseo_native_market()?mrseo_native_local('de','fr-FR','it-IT','es-ES','nl-NL','sv-SE','da-DK','fi-FI'):mrseo_locale()).'"]',$tiles));
 }
 wp_enqueue_script('mrseo-category-home-engine',get_template_directory_uri().'/assets/category-orbit-engine.js',array(),'1.2.0',true);
},150);
function mrseo_category_items($slug){
 if(mrseo_native_market()){
  $d=mrseo_native_category_data($slug);
  return $d?mrseo_native_category_items($d[9]):array();
 }
 if(mrseo_locale()==='pl'){
  $d=mrseo_pl_category_data($slug);
  return $d?mrseo_pl_category_items($d[9]):array();
 }
 $d=mrseo_category_home_data()[$slug]??null;$out=array();if(!$d)return $out;
 require_once get_template_directory().'/inc/ua-header-six.php';
 foreach(mrseo_ua_visible_menu_sections($d[9]) as $group)foreach($group['items'] as $item){
  $path=trim(wp_parse_url($item['url'],PHP_URL_PATH),'/');$key=basename($path);
  $out[$path]=array($item['label'],$item['url'],mrseo_category_service_desc()[$key]??'Перевіряємо потреби проєкту й погоджуємо конкретні роботи.');
 }
 return $out;
}
function mrseo_category_orbit($slug){
 $pl=mrseo_locale()==='pl';
 $native=mrseo_native_market();
 $d=$native?mrseo_native_category_data($slug):($pl?mrseo_pl_category_data($slug):(mrseo_category_home_data()[$slug]??null));
 if((mrseo_locale()!=='uk'&&!$pl&&!$native)||!$d)return;
 $nodes=mrseo_category_items($slug);$assets=get_template_directory_uri().'/assets/';
 $map=$assets.'category-map-'.$d[8].'.svg';$preview=$assets.'category-planet-'.$d[8].'.svg';
 $first=reset($nodes);
 ?>
 <div class="pt-ua-home category-home" data-category-home="<?php echo esc_attr($d[8]);?>">
 <section data-ua-stage="hero" class="pt-home" aria-labelledby="category-title">
 <div class="pt-home-copy"><div class="pt-home-kicker"><?php echo esc_html($d[0]);?></div>
 <h1 class="pt-home-title" id="category-title"><?php echo esc_html($d[1]);?><br><em><?php echo esc_html($d[2]);?></em></h1>
 <p class="pt-home-lead"><?php echo esc_html($d[3]);?></p>
 <?php if($slug==='horoshop'):?><div class="category-partner"><img src="<?php echo esc_url($assets.'horoshop-wordmark.svg');?>" alt="Хорошоп" width="150" height="28"><img src="<?php echo esc_url($assets.'horoshop-partner-active.svg');?>" alt="Офіційний партнер Хорошоп — Partner ACTIVE" width="70" height="52"></div><?php endif;?>
 <?php if($slug==='google-ads')mrseo_ads_position_hero('google-ads');?>
 <div class="pt-home-actions"><a class="pt-home-cta" href="<?php echo esc_url(mrseo_url('contact',$native?mrseo_locale():($pl?'pl':'uk')));?>"><?php echo esc_html($d[4]);?> ↗</a><a class="pt-home-secondary" href="#<?php echo esc_attr($d[7]);?>"><?php echo ($native?mrseo_native_text('Переглянути послуги'):($pl?'Zobacz usługi':'Переглянути послуги'));?> ↓</a></div>
 <p class="pt-home-caption"><i aria-hidden="true"></i><?php echo ($native?mrseo_native_text('Оберіть супутник або перегляньте каталог нижче.'):($pl?'Wybierz satelitę lub przejdź do katalogu poniżej.':'Оберіть супутник або перегляньте каталог нижче.'));?></p></div>
 <div class="pt-orbit-shell"><div class="pt-orbit<?php if(count($nodes)>6)echo ' category-dense-orbit';?>" aria-label="<?php echo ($native?mrseo_native_text('Підкатегорії послуг'):($pl?'Powiązane usługi':'Підкатегорії послуг'));?>"><div class="pt-orbit-ring" aria-hidden="true"></div><div class="pt-orbit-ring r2" aria-hidden="true"></div><div class="pt-orbit-ring r3" aria-hidden="true"></div><svg class="pt-orbit-lines" aria-hidden="true"></svg>
 <div class="pt-globe" data-earth-src="<?php echo esc_url($map);?>" data-map="<?php echo esc_url($map);?>"><img src="<?php echo esc_url($preview);?>" alt="" width="420" height="420" decoding="async"><canvas aria-hidden="true"></canvas><span class="category-planet-name" aria-hidden="true"><?php echo esc_html($native?$d[5]:($pl?$d[5]:array('seo'=>'SEO','ads'=>'Google Ads','shop'=>'Хорошоп','sites'=>'WEB','dev'=>'DEV')[$d[8]]));?></span></div>
 <div class="pt-globe-tag"><?php echo esc_html($d[5]);?></div>
 <?php $i=0;foreach($nodes as $path=>$item):$label=$item[0];$url=$item[1];?>
 <a class="pt-node n<?php echo esc_attr($i);?>" href="<?php echo esc_url($url);?>" data-title="<?php echo esc_attr($label);?>" data-detail="<?php echo esc_attr($item[2]);?>"><span class="pt-node-icon" aria-hidden="true"><?php mrseo_category_icon($i);?></span><span class="pt-node-label"><?php echo esc_html($label);?></span><span class="pt-node-arrow" aria-hidden="true">↗</span></a><?php $i++;endforeach;?>
 </div><div class="pt-orbit-bottom"><div class="pt-orbit-detail" aria-live="polite"><strong>01 / <?php echo esc_html($first[0]??'');?></strong><span><?php echo esc_html($first[2]??'');?></span></div></div></div>
 </section></div><?php
}
function mrseo_category_icon($i){
 $icons=array('<circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/>','<path d="M3 5h3l3 12h11l2-9H7M10 21h.1M19 21h.1"/>','<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M4 9h16M8 14h8"/>','<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-5 5-5 13 0 18 5-5 5-13 0-18"/>','<path d="M5 20V5h14v15zM8 9h8M8 13h8M8 17h5"/>','<path d="m4 9 8-5 8 5-8 5zM4 13l8 5 8-5M4 17l8 5 8-5"/>');
 echo '<svg viewBox="0 0 24 24" fill="none" stroke="#a84432" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.$icons[$i%count($icons)].'</svg>';
}
function mrseo_category_catalog($slug){
 $pl=mrseo_locale()==='pl';
 $native=mrseo_native_market();
 $d=$native?mrseo_native_category_data($slug):($pl?mrseo_pl_category_data($slug):mrseo_category_home_data()[$slug]);
 $items=mrseo_category_items($slug);
 if(!$pl&&!$native&&$slug==='web-development'){
  $approved=array('client-portals'=>'Клієнт бачить свої замовлення, документи або статус заявки без дзвінка менеджеру.','crm-development'=>'Єдине місце, де команда веде заявки, замовлення й завдання замість розрізнених таблиць.','api-integrations'=>'Передаємо замовлення, платежі й залишки між сайтом, CRM та іншими системами.','business-automation'=>'Нова заявка автоматично потрапляє менеджеру, а зміна залишку — у магазин.','custom-functionality'=>'Виправляємо наявні помилки, додаємо потрібні функції та підтримуємо систему після запуску.');
  foreach($approved as $key=>$copy)if(isset($items[$key]))$items[$key][2]=$copy;
 }
 ?>
 <section data-ua-stage="catalog" class="category-catalog" id="<?php echo esc_attr($d[7]);?>"><div class="category-shell"><span class="category-kicker"><?php echo ($native?mrseo_native_text('НАПРЯМИ РОБОТИ'):($pl?'ZAKRES USŁUG':'НАПРЯМИ РОБОТИ'));?></span><h2><?php echo esc_html(($pl||$native)?$d[6]:array('seo'=>'Пошукові рішення для вашого сайту','google-ads'=>'Кампанії під вашу економіку','horoshop'=>'Інструменти розвитку магазину','service-websites'=>'Оберіть формат вашого сайту','web-development'=>'Розробка для бізнес-процесу, а не заради коду.')[$slug]);?></h2><div class="category-tiles">
 <?php $i=0;foreach($items as $path=>$item):?><article class="category-tile"<?php if($slug==='horoshop')echo ' id="hs-'.esc_attr(basename($path)).'"';?>><span class="category-kicker"><?php echo esc_html(sprintf('%02d / %02d',++$i,count($items)));?></span><div class="category-tile-art" aria-hidden="true"><?php if($native)mrseo_native_tile_art($path);elseif($pl)mrseo_pl_category_tile_art($path);else mrseo_category_tile_art($path,$i);?></div><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[2]);?></p><a href="<?php echo esc_url($item[1]);?>"><?php echo ($native?mrseo_native_text('Дізнатися більше'):($pl?'Zobacz usługę':'Дізнатися більше'));?> <span aria-hidden="true">↗</span></a></article><?php endforeach;?>
 </div></div></section><?php
}
require_once __DIR__.'/category-tile-scenes.php';
