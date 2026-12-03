<?php
if(!defined('ABSPATH'))exit;

function mrseo_nl_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Advies en techniek'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Lokale zichtbaarheid en platforms'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Voor bureaus en specialisten'=>array('white-label-seo','seo-for-lawyers'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Campagnes'=>array('google-shopping','local-google-ads','performance-max'),
   'Account en productgegevens'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Webshops',array(
   'Webshops bouwen'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Migratie en optimalisatie'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Websites',array(
   'Websites maken'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Per soort bedrijf'=>array('websites-for-zzp','websites-for-real-estate','websites-for-dentists','websites-for-trades'),
   'Vernieuwing en onderhoud'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Webdevelopment',array(
   'Software en applicaties'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automatisering en AI'=>array('api-integrations','business-automation','ai-agents','chatbot-development'),
   'Analyse en rapportage'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_nl_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'URL-controle','Діагностика'=>'Technische fouten'),
  'seo-consulting'=>array('Діагностика'=>'SEO-advies','Пріоритет'=>'Actieplan'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO-migratie','Оновлення без втрат'=>'Redirects'),
  'shopify-seo'=>array('Каталог'=>'Shopify-catalogus','Категорії'=>'Collecties','Модель'=>'Variant'),
  'wordpress-seo'=>array('Каталог'=>'WordPress-site','Категорії'=>'Categorieën','Модель'=>'Bericht'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO voor bureaus','Сторінка послуги'=>'Advies voor je klant','Послуга'=>'Bureau','Лід'=>'Oplevering'),
  'seo-for-lawyers'=>array('Ремонт кондиціонера'=>'Arbeidsrecht advocaat','Сторінка послуги'=>'Rechtsgebied','Послуга'=>'Advocatenkantoor','Лід'=>'Intake'),
  'shopify-development'=>array('Магазин'=>'Shopify-webshop','Каталог товарів'=>'Collecties','Готовий магазин'=>'Livegang'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'WooCommerce-catalogus','Оновлення'=>'Voorraad bijwerken'),
  'websites-for-zzp'=>array('Місцевий бізнес'=>'Zzp-website','Запис клієнта'=>'Offerte aanvragen','Адреса'=>'Werkgebied'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Bouwbedrijf','Запис клієнта'=>'Offerte aanvragen','Адреса'=>'Werkgebied','Послуги'=>'Bouwprojecten'),
  'websites-for-dentists'=>array('Компанія'=>'Tandartspraktijk','Напрями'=>'Behandelingen','Проєкти'=>'Eerste bezoek'),
  'websites-for-real-estate'=>array('Місцевий бізнес'=>'Makelaarskantoor','Запис клієнта'=>'Bezichtiging plannen','Адреса'=>'Woningen en regio'),
  'custom-software'=>array('Вебзастосунок'=>'Bedrijfssoftware','Ролі'=>'Gebruikersrollen','Статуси'=>'Dossierstatus'),
  default=>array(),
 };
}
