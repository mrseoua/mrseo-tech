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

function mrseo_de_service_label($slug){
 $page=mrseo_de_service_page($slug);
 return $page?explode(' | ',$page['title'])[0]:'Kontakt';
}

function mrseo_de_header_groups(){
 $groups=array();
 foreach(mrseo_de_native_groups() as $key=>[$parent,$label,$sections]){
  $group=array('key'=>$key,'parent'=>$parent,'summary'=>mrseo_de_service_page($parent)['description'],'sections'=>array());
  foreach($sections as $title=>$slugs){
   $group['sections'][]=array('title'=>$title,'items'=>array_map(static fn($slug)=>array(
    'slug'=>$slug,'label'=>mrseo_de_service_label($slug),'url'=>mrseo_i18n_exact_url('de',$slug)
   ),$slugs));
  }
  $groups[]=$group;
 }
 return $groups;
}

function mrseo_de_category_data($slug){
 $config=match($slug){
  'seo'=>array('seo','seo','de-seo-services','SEO','SEO-Leistungen'),
  'google-ads'=>array('ads','ads','de-ads-services','Google Ads','Kampagnen und Werbedaten'),
  'online-store-development'=>array('horoshop','shop','de-shop-services','Onlineshops','Leistungen für Onlineshops'),
  'service-websites'=>array('sites','sites','de-site-services','Websites','Leistungen für Ihre Website'),
  'web-development'=>array('dev','dev','de-dev-services','Webentwicklung','Anwendungen, Automatisierung und Analyse'),
  default=>null,
 };
 if(!$config)return null;
 [$group,$planet,$id,$label,$heading]=$config;
 $page=mrseo_de_service_page(mrseo_de_native_groups()[$group][0]);
 return array($page['kicker'],...$page['hero'],$page['lead'],$page['cta'],$label,$heading,$id,$planet,$group);
}

function mrseo_de_category_items($key){
 $groups=mrseo_de_native_groups();
 $slugs=$key==='data'?array('ga4-conversions','business-dashboards'):array_merge(...array_values($groups[$key==='commerce'?'horoshop':$key][2]));
 $items=array();
 foreach($slugs as $slug)$items[$slug]=array(mrseo_de_service_label($slug),mrseo_i18n_exact_url('de',$slug),mrseo_de_service_page($slug)['description']);
 return $items;
}

function mrseo_de_master_references(){
 return array(
  'online-shop-development'=>'online-store-development',
  'woocommerce-shopify-stores'=>'online-store-development','shopify-development'=>'online-store-development','woocommerce-development'=>'catalog-automation',
  'website-design'=>'service-websites','service-websites'=>'local-business-websites',
  'websites-for-trades'=>'local-business-websites','websites-for-doctors'=>'local-business-websites',
  'websites-for-dentists'=>'corporate-websites','websites-for-tax-advisers'=>'corporate-websites',
  'wordpress-care'=>'website-maintenance','merchant-center-help'=>'merchant-center',
  'seo-relaunch'=>'website-redesign',
 );
}

function mrseo_de_seo_scene($slug){
 return match($slug){
  'seo-consulting','technical-seo'=>'seo-audit','shopify-seo'=>'ecommerce-seo',
  'seo-for-doctors','seo-for-trades'=>'service-business-seo',
  'seo-audit','local-seo','ecommerce-seo','service-business-seo','international-seo'=>$slug,
  default=>null,
 };
}

function mrseo_de_master_copy($slug,$art){
 $p=mrseo_de_service_page($slug);
 $parent='web-development';
 foreach(mrseo_de_native_groups() as [$root,$label,$sections]){
  if($slug===$root){$parent=null;break;}
  if(in_array($slug,array_merge(...array_values($sections)),true)){$parent=$root;break;}
 }
 if(in_array($slug,array('ga4-conversions','business-dashboards'),true))$parent='analytics';
 $work=array_slice($p['process'],0,3);
 $related=array_map(static fn($item)=>array($item[0],$item[1]?:mrseo_de_service_label($item[0])),$p['related']);
 return array(
  'title'=>mrseo_de_service_label($slug),'group'=>$parent?mrseo_de_service_label($parent):$p['kicker'],'parent'=>$parent,
  'kicker'=>$p['kicker'],'headline'=>$p['hero'],'lead'=>$p['lead'],'button'=>$p['cta'],'foot'=>$p['risk'],
  'label'=>mrseo_de_text($art['label']),
  'tabs'=>array_map(static fn($tab,$step)=>array(mrseo_de_text($tab),$step[1]),$art['phases'],$work),
  'pains'=>$p['problems'],'problemHeading'=>$p['intro'],'problemLead'=>$p['introText'],'benefits'=>$work,
  'sectionTitle'=>'So gehen wir <em>vor.</em>','resultTitle'=>$p['outcomes'][0][0],'result'=>$p['outcomes'][0][1],
  'faq'=>$p['faq'],'faqHeading'=>'Häufige Fragen','ctaTitle'=>$p['cta'],'ctaLead'=>$p['example'][2],
  'related'=>$related,'approach'=>mrseo_de_approach($slug),'plan'=>null,
 );
}

function mrseo_de_approach($slug){
 $p=mrseo_de_service_page($slug);
 return array('heading'=>array($p['intro'],'Unser Ansatz'), 'body'=>$p['process'][0][1]);
}

function mrseo_de_seo_reference($slug){
 $p=mrseo_de_service_page($slug);
 return array('kicker'=>$p['kicker'],'button'=>$p['cta'],'foot'=>$p['risk'],
  'problemTitle'=>esc_html($p['intro']),'problemLead'=>$p['introText'],'problems'=>$p['problems'],
  'workTitle'=>'So gehen wir vor','workLead'=>$p['lead'],'work'=>array_slice($p['process'],0,3),
  'resultTitle'=>$p['outcomes'][0][0],'result'=>$p['outcomes'][0][1],
  'metrics'=>array_column($p['outcomes'],1),'note'=>$p['example'][2],
  'terms'=>array(array('Abstimmung',$p['risk'])),'termsNote'=>$p['risk'],'faq'=>$p['faq'],
  'links'=>array_map(static fn($link)=>array($link[0],$link[1]?:mrseo_de_service_label($link[0])),$p['related'])
 );
}

function mrseo_de_ads_brief($slug){
 $p=mrseo_de_service_page($slug);
 return array('name'=>mrseo_de_service_label($slug),'goal'=>$p['lead'],'check'=>$p['process'][0][1],
  'output'=>$p['outcomes'][0][1],'solutions'=>array_column($p['problems'],2));
}

function mrseo_de_enqueue_script($handle,$file,$labels=array()){
 wp_register_script($handle,false,array(),null,true);
 wp_enqueue_script($handle);
 $source=file_get_contents(get_template_directory().'/assets/'.$file);
 wp_add_inline_script($handle,strtr($source,$labels+mrseo_de_labels()));
}

function mrseo_de_native_styles($handle,$mobile){
 foreach($mobile?array('ua-unified-style.css','ua-mobile-compact.css'):array('ua-unified-style.css') as $file){
  $css=file_get_contents(get_template_directory().'/assets/'.$file);
  wp_add_inline_style($handle,str_replace('html[lang="uk-UA"]','html[lang="de"]',$css));
 }
 if($mobile)mrseo_de_enqueue_script('mrseo-ua-mobile-compact','ua-mobile-compact.js',array('uk-UA'=>'de',"'uk'"=>"'de'"));
}

function mrseo_de_home_subgroups($key){
 foreach(mrseo_de_header_groups() as $group){
  if($group['key']===$key){
   return array_merge(array(array('title'=>mrseo_de_service_label($group['parent']),'items'=>array(array(
    'url'=>mrseo_i18n_exact_url('de',$group['parent']),'label'=>mrseo_de_service_label($group['parent'])
   )))),$group['sections']);
  }
 }
 return array();
}

function mrseo_de_tile_art($slug){
 if($slug==='client-portals'){
  require_once __DIR__.'/ua-dev-master-hero.php';
  echo '<img src="'.esc_url(mrseo_udv_art_url('portal')).'" width="1280" height="960" loading="lazy" alt="">';
  return;
 }
 ob_start();
 if($scene=mrseo_de_seo_scene($slug)){
  require_once __DIR__.'/premium-seo-cluster-art.php';
  mrseo_pl_render_art('mrseo_psc_art',mrseo_psc_scene_ids($scene)['hero'],mrseo_de_art_labels($slug));
 }else{
  require_once __DIR__.'/premium-ua-commercial-routes.php';
  require_once __DIR__.'/premium-ua-commercial-art.php';
  $ref=mrseo_de_master_references()[$slug]??$slug;
  $art=mrseo_puc_route($ref);
  if($art)mrseo_pl_render_art('mrseo_puc_art',$art['hero'],mrseo_de_art_labels($slug));
 }
 $svg=ob_get_clean();
 // Several German services share a source drawing on the same catalogue.
 // Scope fragment IDs to the tile so its gradients and masks stay independent.
 preg_match_all('~\bid="([^"]+)"~',$svg,$ids);
 $fragments=array();
 foreach($ids[1] as $id){
  $scoped='de-tile-'.$slug.'-'.$id;
  $fragments['id="'.$id.'"']='id="'.$scoped.'"';
  $fragments['#'.$id]='#'.$scoped;
 }
 $svg=strtr($svg,$fragments);
 echo '<div class="ct-premium-scene">'.preg_replace('~<(?:animate|animateMotion|animateTransform|set)\b[^>]*?/>~i','',$svg).'</div>';
}

function mrseo_de_ads_position($slug){
 if(!in_array($slug,array('google-ads','google-shopping','local-google-ads','google-ads-audit','merchant-center','performance-max'),true))return null;
 $p=mrseo_de_service_page($slug==='merchant-center'?'merchant-center-help':$slug);
 return array('hero'=>'Wir gleichen Kampagnensignale mit dem tatsächlichen Geschäftsergebnis ab.',
  'headline'=>array('Ziele vor Einstellungen.','Ergebnisse nachvollziehbar machen.'),
  'items'=>array_slice($p['process'],0,3),'close'=>'Werbebudget und Betreuung werden getrennt vereinbart.');
}

/** Service-specific vocabulary on the corresponding original Ukrainian scene. */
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

/** Prefer an actual equivalent, then a real category in the destination language. */
function mrseo_de_language_destination($slug,$lang){
 $match=mrseo_i18n_matching_slug('de',$slug,$lang);
 if($match!==null)return mrseo_i18n_exact_url($lang,$match);
 foreach(mrseo_de_native_groups() as $key=>[$parent,$label,$sections]){
  if($slug!==$parent&&!in_array($slug,array_merge(...array_values($sections)),true))continue;
  $translated_parent=mrseo_i18n_matching_slug('de',$parent,$lang);
  if($translated_parent!==null)return mrseo_i18n_exact_url($lang,$translated_parent);
  $fallback=match($key){
   'horoshop'=>'ecommerce-seo',
   'sites'=>'service-websites',
   default=>$parent,
  };
  return mrseo_i18n_exact_url($lang,$fallback);
 }
 return mrseo_i18n_exact_url($lang,'');
}
