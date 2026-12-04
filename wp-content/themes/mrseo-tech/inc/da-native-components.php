<?php
if(!defined('ABSPATH'))exit;

function mrseo_da_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Rådgivning og teknik'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Lokal synlighed og platforme'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Til bureauer'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Kampagner'=>array('google-shopping','local-google-ads','performance-max'),
   'Konto og produktdata'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Webshops',array(
   'Byg en webshop'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Migrering og forbedring'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Hjemmesider',array(
   'Byg en hjemmeside'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Til håndværksvirksomheder'=>array('websites-for-trades'),
   'Redesign og vedligeholdelse'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Webudvikling',array(
   'Systemer og webapps'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automatisering og AI'=>array('api-integrations','business-automation','ai-agents'),
   'Analyse og rapportering'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_da_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Kontrol af webadresse','Діагностика'=>'Tekniske fejl'),
  'seo-consulting'=>array('Діагностика'=>'SEO-rådgivning','Пріоритет'=>'Handlingsplan'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO ved flytning','Оновлення без втрат'=>'Omdirigeringer'),
  'shopify-seo'=>array('Каталог'=>'Shopify-katalog','Категорії'=>'Kollektioner','Модель'=>'Variant'),
  'wordpress-seo'=>array('Каталог'=>'WordPress-side','Категорії'=>'Kategorier','Модель'=>'Indlæg'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO til bureauer','Сторінка послуги'=>'Materiale til kunden','Послуга'=>'Bureau','Лід'=>'Leverance'),
  'shopify-development'=>array('Магазин'=>'Shopify-webshop','Каталог товарів'=>'Kollektioner','Готовий магазин'=>'Lancering'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'WooCommerce-katalog','Оновлення'=>'Opdatér lager'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Håndværksfirma','Запис клієнта'=>'Bed om et tilbud','Адреса'=>'Arbejdsområde','Послуги'=>'Byggeprojekter'),
  'custom-software'=>array('Вебзастосунок'=>'Internt system','Ролі'=>'Rettigheder','Статуси'=>'Sagsstatus'),
  default=>array(),
 };
}
