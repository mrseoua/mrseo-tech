<?php
if(!defined('ABSPATH'))exit;

function mrseo_cs_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Poradenství a technické SEO'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Lokální SEO a platformy'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Pro agentury'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Kampaně'=>array('google-shopping','local-google-ads','performance-max'),
   'Účet a produktová data'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','E-shopy',array(
   'Tvorba e-shopu'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Migrace a zlepšení prodeje'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Webové stránky',array(
   'Tvorba webu'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Pro řemesla a stavebnictví'=>array('websites-for-trades'),
   'Redesign a péče'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Webový vývoj',array(
   'Systémy a aplikace'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automatizace a AI'=>array('api-integrations','business-automation','ai-agents'),
   'Analytika a reporting'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_cs_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Kontrola URL','Діагностика'=>'Technické chyby'),
  'seo-consulting'=>array('Діагностика'=>'SEO konzultace','Пріоритет'=>'Priority'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO při migraci','Оновлення без втрат'=>'Přesměrování'),
  'shopify-seo'=>array('Каталог'=>'Katalog Shopify','Категорії'=>'Kolekce','Модель'=>'Varianta'),
  'wordpress-seo'=>array('Каталог'=>'Web ve WordPressu','Категорії'=>'Rubriky','Модель'=>'Článek'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO pro agentury','Сторінка послуги'=>'Podklady klienta','Послуга'=>'Agentura','Лід'=>'Výstup'),
  'shopify-development'=>array('Магазин'=>'E-shop Shopify','Каталог товарів'=>'Kolekce','Готовий магазин'=>'Spuštění'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'Katalog WooCommerce','Оновлення'=>'Stav skladu'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Stavební firma','Запис клієнта'=>'Poptat realizaci','Адреса'=>'Oblast práce','Послуги'=>'Realizace'),
  'custom-software'=>array('Вебзастосунок'=>'Interní systém','Ролі'=>'Oprávnění','Статуси'=>'Stav případu'),
  default=>array(),
 };
}
