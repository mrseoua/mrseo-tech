<?php
if(!defined('ABSPATH'))exit;

function mrseo_hu_native_groups(){
 return array(
  'seo'=>array('seo','Keresőoptimalizálás',array(
   'Tanácsadás és technikai SEO'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Helyi keresés és platformok'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Marketingügynökségeknek'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Kampányok'=>array('google-shopping','local-google-ads','performance-max'),
   'Hirdetési fiók és termékadatok'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Webáruházak',array(
   'Webshop készítés'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Költözés és értékesítés'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Weboldal készítés',array(
   'Üzleti weboldalak'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Építőipar és felújítás'=>array('websites-for-trades'),
   'Megújítás és karbantartás'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Webfejlesztés',array(
   'Rendszerek és alkalmazások'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automatizálás és AI'=>array('api-integrations','business-automation','ai-agents'),
   'Elemzés és riportolás'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_hu_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'URL-ellenőrzés','Діагностика'=>'Technikai hibák'),
  'seo-consulting'=>array('Діагностика'=>'SEO-tanácsadás','Пріоритет'=>'Prioritások'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO-migráció','Оновлення без втрат'=>'Átirányítások'),
  'shopify-seo'=>array('Каталог'=>'Shopify-katalógus','Категорії'=>'Kollekciók','Модель'=>'Termékváltozat'),
  'wordpress-seo'=>array('Каталог'=>'WordPress-oldal','Категорії'=>'Kategóriák','Модель'=>'Bejegyzés'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'Ügynökségi SEO','Сторінка послуги'=>'Ügyféladatok','Послуга'=>'Ügynökség','Лід'=>'Átadás'),
  'shopify-development'=>array('Магазин'=>'Shopify-áruház','Каталог товарів'=>'Kollekciók','Готовий магазин'=>'Indulás'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'WooCommerce-katalógus','Оновлення'=>'Készletfrissítés'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Kivitelező','Запис клієнта'=>'Ajánlatkérés','Адреса'=>'Kiszállási terület','Послуги'=>'Munkák'),
  'custom-software'=>array('Вебзастосунок'=>'Belső rendszer','Ролі'=>'Jogosultságok','Статуси'=>'Állapot'),
  default=>array(),
 };
}
