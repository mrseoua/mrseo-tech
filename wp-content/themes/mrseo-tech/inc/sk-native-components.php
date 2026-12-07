<?php
if(!defined('ABSPATH'))exit;

function mrseo_sk_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Analýza a opravy'=>array('seo-consulting','seo-audit','technical-seo'),
   'Viditeľnosť vo vyhľadávaní'=>array('local-seo','service-business-seo','ecommerce-seo','international-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Kampane'=>array('google-shopping','local-google-ads'),
   'Účet a produktové údaje'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','E-shopy',array(
   'Tvorba a voľba platformy'=>array('woocommerce-shopify-stores','shopify-development'),
   'Predaj a prevádzka'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Tvorba webov',array(
   'Firemné webstránky'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Obnova a údržba'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Webový vývoj',array(
   'Softvér a aplikácie'=>array('custom-software','web-applications','api-integrations'),
   'Údaje a meranie'=>array('analytics'),
  )),
 );
}

function mrseo_sk_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Kontrola URL','Діагностика'=>'Technické chyby'),
  'seo-consulting'=>array('Діагностика'=>'SEO konzultácia','Пріоритет'=>'Priority'),
  'shopify-development'=>array('Магазин'=>'Shopify e-shop','Каталог товарів'=>'Kolekcie','Готовий магазин'=>'Spustenie'),
  'custom-software'=>array('Вебзастосунок'=>'Firemný systém','Ролі'=>'Prístupy','Статуси'=>'Stavy'),
  default=>array(),
 };
}

/** Short labels for menu entries, linked tiles and orbital navigation. */
function mrseo_sk_service_labels(){
 return array(
  'seo'=>'SEO',
  'local-seo'=>'Lokálne SEO',
  'ecommerce-seo'=>'SEO pre e-shopy',
  'service-business-seo'=>'SEO pre služby',
  'international-seo'=>'Medzinárodné SEO',
  'seo-audit'=>'SEO audit',
  'seo-consulting'=>'SEO konzultácie',
  'technical-seo'=>'Technické SEO',
  'google-ads'=>'Google Ads',
  'google-shopping'=>'Google Shopping',
  'local-google-ads'=>'Miestne kampane',
  'google-ads-audit'=>'Audit Google Ads',
  'merchant-center-help'=>'Merchant Center',
  'online-shop-development'=>'Tvorba e-shopu',
  'woocommerce-shopify-stores'=>'Výber platformy',
  'shopify-development'=>'Shopify e-shop',
  'store-conversion'=>'Úpravy nákupu',
  'catalog-automation'=>'Automatizácia katalógu',
  'store-migration'=>'Presun e-shopu',
  'website-design'=>'Tvorba webov',
  'service-websites'=>'Weby pre služby',
  'landing-pages'=>'Landing page',
  'corporate-websites'=>'Firemné weby',
  'website-redesign'=>'Redizajn webu',
  'wordpress-care'=>'Údržba WordPressu',
  'website-speed-security'=>'Rýchlosť a ochrana',
  'wordpress-development'=>'WordPress weby',
  'web-development'=>'Webový vývoj',
  'custom-software'=>'Softvér na mieru',
  'web-applications'=>'Webové aplikácie',
  'api-integrations'=>'API prepojenia',
  'analytics'=>'Webová analytika',
 );
}
