<?php
if(!defined('ABSPATH'))exit;

function mrseo_es_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Consultoría y SEO técnico'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Visibilidad local y plataformas'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'SEO por sectores'=>array('seo-for-lawyers','seo-for-dentists','seo-for-restaurants','seo-for-real-estate','seo-for-hotels'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Campañas'=>array('google-shopping','local-google-ads','performance-max'),
   'Auditoría y catálogo'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Tiendas online',array(
   'Creación de tiendas'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Migración y mejora'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Diseño web',array(
   'Creación de sitios'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Diseño por sectores'=>array('websites-for-lawyers','websites-for-dentists','websites-for-real-estate','websites-for-restaurants','websites-for-hotels'),
   'Rediseño y mantenimiento'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Desarrollo web',array(
   'Software y aplicaciones'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automatización e IA'=>array('api-integrations','business-automation','ai-agents','chatbot-development'),
   'Analítica e informes'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_es_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Revisión técnica','Діагностика'=>'Correcciones'),
  'seo-consulting'=>array('Діагностика'=>'Consultoría SEO','Пріоритет'=>'Plan de trabajo'),
  'seo-relaunch'=>array('Редизайн сайту'=>'Migración SEO','Оновлення без втрат'=>'Redirecciones'),
  'shopify-seo'=>array('Каталог'=>'Catálogo Shopify','Категорії'=>'Colecciones','Модель'=>'Variante'),
  'wordpress-seo'=>array('Каталог'=>'Web WordPress','Категорії'=>'Categorías','Модель'=>'Entrada'),
  'seo-for-lawyers'=>array('Ремонт кондиціонера'=>'Abogado laboral','Сторінка послуги'=>'Área jurídica','Послуга'=>'Despacho','Лід'=>'Consulta'),
  'seo-for-dentists'=>array('Ремонт кондиціонера'=>'Clínica dental','Сторінка послуги'=>'Tratamiento dental','Послуга'=>'Tratamiento','Лід'=>'Consulta'),
  'seo-for-restaurants'=>array('Локальний пошук'=>'Búsqueda de mesa','Картка бізнесу'=>'Ficha del restaurante','Дія клієнта'=>'Reserva','Ваша компанія'=>'Restaurante','Адреса · години'=>'Carta · Horarios','Маршрут ↗'=>'Reservar ↗'),
  'seo-for-real-estate'=>array('Ремонт кондиціонера'=>'Pisos en alquiler','Сторінка послуги'=>'Pisos por zona','Послуга'=>'Inmuebles','Лід'=>'Consulta'),
  'seo-for-hotels'=>array('Ремонт кондиціонера'=>'Hotel con desayuno','Сторінка послуги'=>'Habitaciones','Послуга'=>'Alojamiento','Лід'=>'Consulta'),
  'shopify-development'=>array('Магазин'=>'Tienda Shopify','Каталог товарів'=>'Colecciones','Готовий магазин'=>'Lanzamiento'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'Catálogo WooCommerce','Оновлення'=>'Actualizar stock'),
  'websites-for-hotels'=>array('Місцевий бізнес'=>'Hotel','Запис клієнта'=>'Reservar estancia','Адреса'=>'Habitaciones y acceso'),
  'websites-for-lawyers'=>array('Місцевий бізнес'=>'Despacho de abogados','Запис клієнта'=>'Primera consulta','Адреса'=>'Áreas jurídicas'),
  'websites-for-dentists'=>array('Компанія'=>'Clínica dental','Напрями'=>'Tratamientos','Проєкти'=>'Primera visita'),
  'websites-for-restaurants'=>array('Місцевий бізнес'=>'Restaurante','Запис клієнта'=>'Reservar mesa','Адреса'=>'Carta y horarios'),
  'websites-for-real-estate'=>array('Місцевий бізнес'=>'Inmobiliaria','Запис клієнта'=>'Solicitar visita','Адреса'=>'Inmuebles y zonas'),
  'custom-software'=>array('Вебзастосунок'=>'Software interno','Ролі'=>'Permisos','Статуси'=>'Estado de expedientes'),
  default=>array(),
 };
}
