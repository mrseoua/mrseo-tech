<?php
if(!defined('ABSPATH'))exit;

function mrseo_bg_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Консултации и одит'=>array('seo-consulting','seo-audit'),
   'Видимост в търсачките'=>array('local-seo','service-business-seo','ecommerce-seo','international-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Кампании'=>array('google-shopping','local-google-ads'),
   'Акаунт и продуктови данни'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Онлайн магазини',array(
   'Избор на платформа'=>array('woocommerce-shopify-stores'),
   'Продажби и управление'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Изработка на сайтове',array(
   'Фирмени и целеви страници'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Обновяване и поддръжка'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Уеб разработка',array(
   'Приложения и интеграции'=>array('web-applications','custom-software','api-integrations','business-automation'),
   'Данни и измерване'=>array('analytics'),
  )),
 );
}
function mrseo_bg_art_labels($slug){
 return match($slug){
  'seo-consulting'=>array('Діагностика'=>'SEO консултация','Пріоритет'=>'Приоритети'),
  'custom-software'=>array('Вебзастосунок'=>'Вътрешна система','Ролі'=>'Права','Статуси'=>'Статуси'),
  'business-automation'=>array('Подія'=>'Заявка','Черга'=>'Задачи','Контроль'=>'Контрол'),
  default=>array(),
 };
}
function mrseo_bg_service_labels(){
 return array(
  'local-seo'=>'Локално SEO за бизнеси',
  'service-business-seo'=>'SEO за фирми за услуги',
  'international-seo'=>'Международно SEO',
  'google-shopping'=>'Google Shopping',
  'local-google-ads'=>'Google Ads за локални бизнеси',
  'google-ads-audit'=>'Независим одит на Google Ads',
  'merchant-center-help'=>'Помощ за Google Merchant Center',
  'woocommerce-shopify-stores'=>'Избор на платформа',
  'store-conversion'=>'Оптимизация на конверсиите в магазина',
  'catalog-automation'=>'Автоматизация на продуктов каталог',
  'store-migration'=>'Миграция на онлайн магазин',
  'service-websites'=>'Сайтове за фирми за услуги',
  'landing-pages'=>'Целеви страници за реклама',
  'corporate-websites'=>'Корпоративни и представителни сайтове',
  'website-redesign'=>'Редизайн и модернизация на сайт',
  'wordpress-care'=>'Поддръжка и обслужване на WordPress',
  'api-integrations'=>'API интеграции',
  'website-speed-security'=>'Скорост и сигурност',
  'web-applications'=>'Уеб приложения',
  'seo'=>'SEO',
  'seo-audit'=>'Технически SEO одит',
  'ecommerce-seo'=>'SEO за онлайн магазини',
  'google-ads'=>'Google Ads',
  'analytics'=>'Уеб анализ',
  'web-development'=>'Уеб разработка',
  'website-design'=>'Изработка на сайтове',
  'online-shop-development'=>'Онлайн магазини',
  'seo-consulting'=>'SEO консултации',
  'wordpress-development'=>'WordPress сайтове',
  'custom-software'=>'Софтуер по поръчка',
  'business-automation'=>'Автоматизация',
 );
}
