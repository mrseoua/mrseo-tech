<?php
if(!defined('ABSPATH'))exit;

function mrseo_fr_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Stratégie et technique'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'SEO local, sites et boutiques'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Campagnes'=>array('google-shopping','local-google-ads','performance-max'),
   'Analyse et flux produits'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Boutiques en ligne',array(
   'Création'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Gestion et optimisation'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Sites internet',array(
   'Création'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Par métier'=>array('websites-for-trades','websites-for-lawyers','websites-for-dentists','websites-for-accountants','websites-for-restaurants','websites-for-real-estate'),
   'Refonte et maintenance'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Développement web',array(
   'Applications et outils métier'=>array('web-applications','crm-development','client-portals'),
   'Automatisation et IA'=>array('api-integrations','business-automation','ai-agents','chatbot-development'),
   'Mesure et reporting'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_fr_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Contrôle technique','Діагностика'=>'Correctifs'),
  'seo-consulting'=>array('Діагностика'=>'Conseil SEO','Пріоритет'=>'Plan d’action'),
  'seo-relaunch'=>array('Редизайн сайту'=>'Migration SEO','Оновлення без втрат'=>'Redirections'),
  'shopify-seo'=>array('Каталог'=>'Catalogue Shopify','Категорії'=>'Collections','Модель'=>'Variante'),
  'wordpress-seo'=>array('Каталог'=>'Site WordPress','Категорії'=>'Catégories','Модель'=>'Article'),
  'shopify-development'=>array('Магазин'=>'Boutique Shopify','Каталог товарів'=>'Collections','Готовий магазин'=>'Mise en ligne'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'Catalogue WooCommerce','Оновлення'=>'Mise à jour du stock'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Artisan','Запис клієнта'=>'Demande de devis','Адреса'=>'Zone d’intervention'),
  'websites-for-lawyers'=>array('Місцевий бізнес'=>'Cabinet d’avocats','Запис клієнта'=>'Rendez-vous','Адреса'=>'Domaines du droit'),
  'websites-for-dentists'=>array('Компанія'=>'Cabinet dentaire','Напрями'=>'Soins proposés','Проєкти'=>'Première visite'),
  'websites-for-accountants'=>array('Компанія'=>'Cabinet comptable','Напрями'=>'Missions','Проєкти'=>'Types de clients'),
  'websites-for-restaurants'=>array('Місцевий бізнес'=>'Restaurant','Запис клієнта'=>'Réserver une table','Адреса'=>'Carte et horaires'),
  'websites-for-real-estate'=>array('Місцевий бізнес'=>'Agence immobilière','Запис клієнта'=>'Demande de visite','Адреса'=>'Biens et secteurs'),
  default=>array(),
 };
}
