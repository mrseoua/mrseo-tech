<?php
if(!defined('ABSPATH'))exit;

function mrseo_sv_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Rådgivning och teknik'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Lokal synlighet och plattformar'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'För byråer'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Kampanjer'=>array('google-shopping','local-google-ads','performance-max'),
   'Konto och produktdata'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','E-handel',array(
   'Bygga webbutik'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Flytt och förbättring'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Webbplatser',array(
   'Bygga webbplats'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'För bygg och hantverk'=>array('websites-for-trades'),
   'Förnya och underhålla'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Webbutveckling',array(
   'System och webbappar'=>array('custom-software','web-applications','client-portals'),
   'Automatisering och AI'=>array('api-integrations','business-automation','ai-agents'),
   'Analys och rapportering'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_sv_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Kontroll av URL','Діагностика'=>'Tekniska fel'),
  'seo-consulting'=>array('Діагностика'=>'SEO-råd','Пріоритет'=>'Åtgärdsplan'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO vid flytt','Оновлення без втрат'=>'Omdirigeringar'),
  'shopify-seo'=>array('Каталог'=>'Shopify-katalog','Категорії'=>'Kollektioner','Модель'=>'Variant'),
  'wordpress-seo'=>array('Каталог'=>'WordPress-sajt','Категорії'=>'Kategorier','Модель'=>'Inlägg'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO för byråer','Сторінка послуги'=>'Underlag till kunden','Послуга'=>'Byrå','Лід'=>'Leverans'),
  'shopify-development'=>array('Магазин'=>'Shopify-butik','Каталог товарів'=>'Kollektioner','Готовий магазин'=>'Lansering'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'WooCommerce-katalog','Оновлення'=>'Uppdatera lager'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Byggföretag','Запис клієнта'=>'Be om offert','Адреса'=>'Arbetsområde','Послуги'=>'Byggprojekt'),
  'custom-software'=>array('Вебзастосунок'=>'Internt system','Ролі'=>'Behörigheter','Статуси'=>'Ärendestatus'),
  default=>array(),
 };
}
