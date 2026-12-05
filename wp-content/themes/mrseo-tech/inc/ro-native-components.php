<?php
if(!defined('ABSPATH'))exit;

function mrseo_ro_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Consultanță și SEO tehnic'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Căutare locală și platforme'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Pentru agenții'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Campanii'=>array('google-shopping','local-google-ads','performance-max'),
   'Cont și date de produs'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Magazine online',array(
   'Creare magazine'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Migrare și vânzări'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Creare site-uri',array(
   'Creare site-uri'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Construcții și renovări'=>array('websites-for-trades'),
   'Redesign și mentenanță'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Dezvoltare web',array(
   'Sisteme și aplicații'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automatizare și AI'=>array('api-integrations','business-automation','ai-agents'),
   'Analiză și raportare'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_ro_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Verificare URL','Діагностика'=>'Erori tehnice'),
  'seo-consulting'=>array('Діагностика'=>'Consultanță SEO','Пріоритет'=>'Priorități'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO la migrare','Оновлення без втрат'=>'Redirecționări'),
  'shopify-seo'=>array('Каталог'=>'Catalog Shopify','Категорії'=>'Colecții','Модель'=>'Variantă'),
  'wordpress-seo'=>array('Каталог'=>'Site WordPress','Категорії'=>'Categorii','Модель'=>'Articol'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO pentru agenții','Сторінка послуги'=>'Datele clientului','Послуга'=>'Agenție','Лід'=>'Predare'),
  'shopify-development'=>array('Магазин'=>'Magazin Shopify','Каталог товарів'=>'Colecții','Готовий магазин'=>'Lansare'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'Catalog WooCommerce','Оновлення'=>'Actualizare stoc'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Firmă de construcții','Запис клієнта'=>'Cerere de ofertă','Адреса'=>'Zonă deservită','Послуги'=>'Lucrări realizate'),
  'custom-software'=>array('Вебзастосунок'=>'Sistem intern','Ролі'=>'Permisiuni','Статуси'=>'Starea lucrărilor'),
  default=>array(),
 };
}
