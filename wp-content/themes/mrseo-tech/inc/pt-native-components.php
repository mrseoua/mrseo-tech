<?php
if(!defined('ABSPATH'))exit;

function mrseo_pt_native_groups(){
 return array(
  'seo'=>array('seo','SEO',array(
   'Consultoria e SEO técnico'=>array('seo-consulting','seo-audit','technical-seo','seo-relaunch','international-seo'),
   'Pesquisa local e plataformas'=>array('local-seo','service-business-seo','ecommerce-seo','shopify-seo','wordpress-seo'),
   'Para agências'=>array('white-label-seo'),
  )),
  'ads'=>array('google-ads','Google Ads',array(
   'Campanhas'=>array('google-shopping','local-google-ads','performance-max'),
   'Conta e dados de produtos'=>array('google-ads-audit','merchant-center-help'),
  )),
  'horoshop'=>array('online-shop-development','Lojas online',array(
   'Criação de lojas'=>array('woocommerce-shopify-stores','shopify-development','woocommerce-development'),
   'Migração e vendas'=>array('store-conversion','catalog-automation','store-migration'),
  )),
  'sites'=>array('website-design','Criação de sites',array(
   'Criação de sites'=>array('service-websites','landing-pages','corporate-websites','wordpress-development'),
   'Construção e remodelação'=>array('websites-for-trades'),
   'Redesign e manutenção'=>array('website-redesign','wordpress-care','website-speed-security'),
  )),
  'dev'=>array('web-development','Desenvolvimento web',array(
   'Sistemas e aplicações'=>array('custom-software','web-applications','crm-development','client-portals'),
   'Automatização e IA'=>array('api-integrations','business-automation','ai-agents'),
   'Análise e relatórios'=>array('analytics','ga4-conversions','business-dashboards'),
  )),
 );
}

function mrseo_pt_art_labels($slug){
 return match($slug){
  'technical-seo'=>array('Перевірка URL'=>'Verificação do URL','Діагностика'=>'Erros técnicos'),
  'seo-consulting'=>array('Діагностика'=>'Consultoria SEO','Пріоритет'=>'Prioridades'),
  'seo-relaunch'=>array('Редизайн сайту'=>'SEO na migração','Оновлення без втрат'=>'Redirecionamentos'),
  'shopify-seo'=>array('Каталог'=>'Catálogo Shopify','Категорії'=>'Coleções','Модель'=>'Variante'),
  'wordpress-seo'=>array('Каталог'=>'Site WordPress','Категорії'=>'Categorias','Модель'=>'Artigo'),
  'white-label-seo'=>array('Ремонт кондиціонера'=>'SEO para agências','Сторінка послуги'=>'Dados do cliente','Послуга'=>'Agência','Лід'=>'Entrega'),
  'shopify-development'=>array('Магазин'=>'Loja Shopify','Каталог товарів'=>'Coleções','Готовий магазин'=>'Lançamento'),
  'woocommerce-development'=>array('Автоматизація каталогу'=>'Catálogo WooCommerce','Оновлення'=>'Atualizar stock'),
  'websites-for-trades'=>array('Місцевий бізнес'=>'Empresa de obras','Запис клієнта'=>'Pedir orçamento','Адреса'=>'Zona de atuação','Послуги'=>'Obras realizadas'),
  'custom-software'=>array('Вебзастосунок'=>'Sistema interno','Ролі'=>'Permissões','Статуси'=>'Estado do processo'),
  default=>array(),
 };
}
