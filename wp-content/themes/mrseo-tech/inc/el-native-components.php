<?php
if(!defined('ABSPATH'))exit;

function mrseo_el_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Συμβουλευτική και τεχνικό SEO'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Τοπική αναζήτηση και πλατφόρμες'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Για εταιρείες marketing'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Καμπάνιες'=>array('google-shopping','local-google-ads','performance-max'),
   'Λογαριασμός και προϊόντα'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Ηλεκτρονικά καταστήματα',array(
   'Κατασκευή e-shop'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Μεταφορά και πωλήσεις'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Κατασκευή ιστοσελίδων',array(
   'Επαγγελματικές ιστοσελίδες'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Κατασκευές και ανακαινίσεις'=>array('websites-for-trades'),
   'Ανασχεδιασμός και συντήρηση'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Ανάπτυξη εφαρμογών',array(
   'Συστήματα και εφαρμογές'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Αυτοματισμοί και AI'=>array('api-integrations','business-automation','ai-agents'),
   'Ανάλυση και αναφορές'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_el_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Έλεγχος URL','Діагностика'=>'Τεχνικά σφάλματα'),
  'seo-consulting'=>array('Діагностика'=>'Συμβουλευτική SEO','Пріоритет'=>'Προτεραιότητες'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO στη μεταφορά','Оновлення без втрат'=>'Ανακατευθύνσεις'),
  'shopify-seo'=>array('Каталог'=>'Κατάλογος Shopify','Категорії'=>'Συλλογές','Модель'=>'Παραλλαγή'),
  'wordpress-seo'=>array('Каталог'=>'Ιστοσελίδα WordPress','Категорії'=>'Κατηγορίες','Модель'=>'Άρθρο'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO για agencies','Сторінка послуги'=>'Στοιχεία πελάτη','Послуга'=>'Εταιρεία','Лід'=>'Παράδοση'),
  'shopify-development'=>array('Магазин'=>'Κατάστημα Shopify','Каталог товарів'=>'Συλλογές','Готовий магазин'=>'Έναρξη'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'Κατάλογος WooCommerce','Оновлення'=>'Ενημέρωση αποθέματος'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Τεχνική εταιρεία','Запис клієнта'=>'Αίτημα προσφοράς','Адреса'=>'Περιοχή','Послуги'=>'Έργα'),
  'custom-software'=>array('Вебзастосунок'=>'Εσωτερικό σύστημα','Ролі'=>'Δικαιώματα','Статуси'=>'Κατάσταση'),
  default=>array(),
 };
}
