<?php
if(!defined('ABSPATH'))exit;

function mrseo_it_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Strategia e interventi tecnici'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Visibilità locale e siti specializzati'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Campagne'=>array('google-shopping','local-google-ads','performance-max'),
   'Verifica e dati prodotto'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Negozi online',array(
   'Creazione'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Gestione e miglioramento'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Siti web',array(
   'Realizzazione'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Per settore'=>array('websites-for-hotels','websites-for-lawyers','websites-for-doctors','websites-for-dentists','websites-for-restaurants','websites-for-real-estate','websites-for-accountants'),
   'Rifacimento e assistenza'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Sviluppo web',array(
   'Software e applicazioni'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automazione e IA'=>array('api-integrations','business-automation','ai-agents','chatbot-development'),
   'Misurazione e reportistica'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_it_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Verifica tecnica','Діагностика'=>'Correzioni'),
  'seo-consulting'=>array('Діагностика'=>'Consulenza SEO','Пріоритет'=>'Piano di lavoro'),
  'seo-relaunch'=>array('Редизайн сайту'=>'Migrazione SEO','Оновлення без втрат'=>'Reindirizzamenti'),
  'shopify-seo'=>array('Каталог'=>'Catalogo Shopify','Категорії'=>'Collezioni','Модель'=>'Variante'),
  'wordpress-seo'=>array('Каталог'=>'Sito WordPress','Категорії'=>'Categorie','Модель'=>'Articolo'),
  'shopify-development'=>array('Магазин'=>'Negozio Shopify','Каталог товарів'=>'Collezioni','Готовий магазин'=>'Lancio'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'Catalogo WooCommerce','Оновлення'=>'Aggiorna scorte'),
  'websites-for-hotels'=>array('Місцевий бізнес'=>'Hotel','Запис клієнта'=>'Prenota un soggiorno','Адреса'=>'Camere e posizione'),
  'websites-for-lawyers'=>array('Місцевий бізнес'=>'Studio legale','Запис клієнта'=>'Primo colloquio','Адреса'=>'Aree di attività'),
  'websites-for-doctors'=>array('Місцевий бізнес'=>'Studio medico','Запис клієнта'=>'Prenota una visita','Адреса'=>'Orari e accesso'),
  'websites-for-dentists'=>array('Компанія'=>'Studio dentistico','Напрями'=>'Prestazioni','Проєкти'=>'Prima visita'),
  'websites-for-restaurants'=>array('Місцевий бізнес'=>'Ristorante','Запис клієнта'=>'Prenota un tavolo','Адреса'=>'Menu e orari'),
  'websites-for-real-estate'=>array('Місцевий бізнес'=>'Agenzia immobiliare','Запис клієнта'=>'Richiedi una visita','Адреса'=>'Immobili e zone'),
  'websites-for-accountants'=>array('Компанія'=>'Studio contabile','Напрями'=>'Servizi','Проєкти'=>'Tipi di clienti'),
  'custom-software'=>array('Вебзастосунок'=>'Gestionale interno','Ролі'=>'Ruoli operativi','Статуси'=>'Stato delle pratiche'),
  default=>array(),
 };
}
