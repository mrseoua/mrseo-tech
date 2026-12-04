<?php
if(!defined('ABSPATH'))exit;

function mrseo_fi_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Neuvonta ja tekniikka'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Paikallinen näkyvyys ja alustat'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Toimistoille'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Kampanjat'=>array('google-shopping','local-google-ads','performance-max'),
   'Mainostili ja tuotetiedot'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Verkkokaupat',array(
   'Verkkokaupan rakentaminen'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Siirto ja kehitys'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Verkkosivut',array(
   'Sivuston rakentaminen'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Rakennus- ja remonttialalle'=>array('websites-for-trades'),
   'Uudistus ja ylläpito'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Verkkokehitys',array(
   'Järjestelmät ja verkkosovellukset'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automaatio ja tekoäly'=>array('api-integrations','business-automation','ai-agents'),
   'Analytiikka ja raportointi'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_fi_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'URL-tarkistus','Діагностика'=>'Tekniset virheet'),
  'seo-consulting'=>array('Діагностика'=>'SEO-neuvonta','Пріоритет'=>'Toimenpiteet'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO sivustosiirrossa','Оновлення без втрат'=>'Uudelleenohjaukset'),
  'shopify-seo'=>array('Каталог'=>'Shopify-katalogi','Категорії'=>'Tuotekokoelmat','Модель'=>'Tuoteversio'),
  'wordpress-seo'=>array('Каталог'=>'WordPress-sivusto','Категорії'=>'Kategoriat','Модель'=>'Artikkeli'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO toimistoille','Сторінка послуги'=>'Asiakkaan aineisto','Послуга'=>'Toimisto','Лід'=>'Toimitus'),
  'shopify-development'=>array('Магазин'=>'Shopify-kauppa','Каталог товарів'=>'Tuotekokoelmat','Готовий магазин'=>'Julkaisu'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'WooCommerce-katalogi','Оновлення'=>'Päivitä varasto'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Rakennusliike','Запис клієнта'=>'Pyydä tarjous','Адреса'=>'Toimialue','Послуги'=>'Rakennuskohteet'),
  'custom-software'=>array('Вебзастосунок'=>'Sisäinen järjestelmä','Ролі'=>'Käyttöoikeudet','Статуси'=>'Asian tila'),
  default=>array(),
 };
}
