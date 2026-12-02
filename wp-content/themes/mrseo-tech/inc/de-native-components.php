<?php
if(!defined('ABSPATH'))exit;

function mrseo_de_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array('Strategie und Technik'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),'Für Branchen und Shops'=>array('local-seo','service-business-seo','seo-for-doctors','seo-for-trades','ecommerce-seo','shopify-seo'))),
  'ads'=>array('google-ads','Google Ads',array('Kampagnen'=>array('google-shopping','local-google-ads','performance-max'),'Analyse und Produktdaten'=>array('google-ads-audit','merchant-center-help'))),
  'horoshop'=>array('online-shop-development','Onlineshops',array('Aufbau'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),'Betrieb und Optimierung'=>array('store-conversion','catalog-automation','store-migration'))),
  'sites'=>array('website-design','Websites',array('Erstellung'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),'Branchen'=>array('websites-for-trades','websites-for-doctors','websites-for-dentists','websites-for-tax-advisers'),'Betrieb und Relaunch'=>array('website-redesign','wordpress-care','website-speed-security'))),
  'dev'=>array('web-development','Webentwicklung',array('Anwendungen und Systeme'=>array('web-applications','crm-development','client-portals'),'Automatisierung und KI'=>array('api-integrations','business-automation','ai-agents','chatbot-development'),'Messung und Auswertung'=>array('analytics','ga4-conversions','business-dashboards'))),
 );
}

function mrseo_de_art_labels($slug){
 return match($slug){
  'seo-for-doctors'=>array('Ремонт кондиціонера'=>'Hausarztpraxis','Запит клієнта'=>'Terminsuche','Сторінка послуги'=>'Praxisleistung','Заявка'=>'Terminanfrage'),
  'seo-for-trades'=>array('Ремонт кондиціонера'=>'Heizung warten','Запит клієнта'=>'Suche nach einem Gewerk','Сторінка послуги'=>'Leistung und Einsatzgebiet','Заявка'=>'Angebotsanfrage'),
  'shopify-seo'=>array('Каталог'=>'Shopify-Katalog','Категорії'=>'Kollektionen','Модель'=>'Variante'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Handwerksbetrieb','Запис клієнта'=>'Angebotsanfrage','Адреса'=>'Einsatzgebiet'),
  'websites-for-doctors'=>array('Місцевий бізнес'=>'Arztpraxis','Запис клієнта'=>'Terminvereinbarung','Адреса'=>'Praxisadresse'),
  'websites-for-dentists'=>array('Компанія'=>'Zahnarztpraxis','Напрями'=>'Behandlungen','Проєкти'=>'Erstbesuch'),
  'websites-for-tax-advisers'=>array('Компанія'=>'Steuerkanzlei','Напрями'=>'Beratungsfelder','Проєкти'=>'Mandate'),
  'shopify-development'=>array('Магазин'=>'Shopify-Shop','Каталог товарів'=>'Shopify-Kollektionen','Готовий магазин'=>'Go-live'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'WooCommerce-Katalog','Оновлення'=>'Bestände abgleichen'),
  'technical-seo'=>array('Перевірка URL'=>'Technische Kontrolle','Діагностика'=>'Fehler beheben'),
  'seo-consulting'=>array('Діагностика'=>'Beratung','Пріоритет'=>'Roadmap'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO-Relaunch','Оновлення без втрат'=>'Weiterleitungen prüfen'),
  default=>array(),
 };
}
