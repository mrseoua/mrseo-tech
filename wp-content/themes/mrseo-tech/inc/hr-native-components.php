<?php
if(!defined('ABSPATH'))exit;

function mrseo_hr_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'SEO analiza'=>array('seo-audit'),
   'Vidljivost u pretraživanju'=>array('local-seo','service-business-seo','ecommerce-seo','international-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Kampanje'=>array('google-shopping','local-google-ads'),
   'Račun i podaci o proizvodima'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Web trgovine',array(
   'Odabir platforme'=>array('woocommerce-shopify-stores'),
   'Prodaja i rad trgovine'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Izrada web stranica',array(
   'Poslovne i odredišne stranice'=>array('service-websites','websites-for-trades','landing-pages','corporate-websites'),
   'Obnova i održavanje'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Web razvoj',array(
   'Aplikacije i povezivanje sustava'=>array('web-applications','custom-software','api-integrations','business-automation'),
   'Podaci i mjerenje'=>array('analytics'),
  )),
 );
}

function mrseo_hr_art_labels($slug){
 return match($slug){
  'websites-for-trades'=>array('Заявка'=>'Upit za izvid','Послуги'=>'Vrste zahvata','Адреса'=>'Lokacija zahvata'),
  'business-automation'=>array('Подія'=>'Zahtjev','Черга'=>'Zadaci','Контроль'=>'Provjera ishoda'),
  default=>array(),
 };
}

/** Short labels for the catalogue and its orbital navigation. */
function mrseo_hr_service_labels(){
 return array(
  'seo'=>'SEO',
  'local-seo'=>'Lokalni SEO',
  'ecommerce-seo'=>'SEO za web trgovine',
  'service-business-seo'=>'SEO za usluge',
  'international-seo'=>'Međunarodni SEO',
  'seo-audit'=>'SEO audit',
  'google-ads'=>'Google Ads',
  'google-shopping'=>'Google Shopping',
  'local-google-ads'=>'Lokalne kampanje',
  'google-ads-audit'=>'Google Ads audit',
  'merchant-center-help'=>'Merchant Center',
  'online-shop-development'=>'Izrada web trgovina',
  'woocommerce-shopify-stores'=>'Odabir platforme',
  'store-conversion'=>'Optimizacija kupnje',
  'catalog-automation'=>'Automatizacija kataloga',
  'store-migration'=>'Migracija web trgovine',
  'website-design'=>'Izrada web stranica',
  'service-websites'=>'Stranice za usluge',
  'websites-for-trades'=>'Web za obrtnike',
  'landing-pages'=>'Odredišne stranice',
  'corporate-websites'=>'Poslovne web stranice',
  'website-redesign'=>'Redizajn weba',
  'wordpress-care'=>'Održavanje WordPressa',
  'website-speed-security'=>'Brzina i sigurnost',
  'web-development'=>'Web razvoj',
  'web-applications'=>'Web aplikacije',
  'custom-software'=>'Softver po mjeri',
  'api-integrations'=>'API integracije',
  'business-automation'=>'Automatizacija procesa',
  'analytics'=>'Web analitika',
 );
}
