<?php
if(!defined('ABSPATH'))exit;

/** Locale adapters for markets sharing the native Ukrainian commercial templates. */
function mrseo_native_market(){
 return in_array(mrseo_locale(),array('de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true);
}

function mrseo_native_local($german,$french,$italian,$spanish,$dutch,$swedish,$danish,$finnish){
 if (in_array(mrseo_locale(), ['md', 'md-ru'], true)) return mrseo_md_interface($german);
 return match(mrseo_locale()){'fr'=>$french,'it'=>$italian,'es'=>$spanish,'nl'=>$dutch,'sv'=>$swedish,'da'=>$danish,'fi'=>$finnish,'cs'=>mrseo_cs_native_interface($german),'pt'=>mrseo_pt_native_interface($german),'ro'=>mrseo_ro_native_interface($german),'el'=>mrseo_el_native_interface($german),'hu'=>mrseo_hu_native_interface($german),'sk'=>mrseo_sk_native_interface($german),'hr'=>mrseo_hr_native_interface($german),'bg'=>mrseo_bg_native_interface($german),default=>$german};
}

function mrseo_native_service_route(){
 return mrseo_de_service_route()||mrseo_fr_service_route()||mrseo_it_service_route()||mrseo_es_service_route()||mrseo_nl_service_route()||mrseo_sv_service_route()||mrseo_da_service_route()||mrseo_fi_service_route()||mrseo_cs_service_route()||mrseo_pt_service_route()||mrseo_ro_service_route()||mrseo_el_service_route()||mrseo_hu_service_route()||mrseo_sk_service_route()||mrseo_hr_service_route()||mrseo_bg_service_route()||(function_exists('mrseo_md_service_route')&&mrseo_md_service_route());
}

function mrseo_native_service_page($slug=null){
 if (in_array(mrseo_locale(), ['md', 'md-ru'], true)) return mrseo_md_service_page($slug);
 return match(mrseo_locale()){'fr'=>mrseo_fr_service_page($slug),'it'=>mrseo_it_service_page($slug),'es'=>mrseo_es_service_page($slug),'nl'=>mrseo_nl_service_page($slug),'sv'=>mrseo_sv_service_page($slug),'da'=>mrseo_da_service_page($slug),'fi'=>mrseo_fi_service_page($slug),'cs'=>mrseo_cs_service_page($slug),'pt'=>mrseo_pt_service_page($slug),'ro'=>mrseo_ro_service_page($slug),'el'=>mrseo_el_service_page($slug),'hu'=>mrseo_hu_service_page($slug),'sk'=>mrseo_sk_service_page($slug),'hr'=>mrseo_hr_service_page($slug),'bg'=>mrseo_bg_service_page($slug),default=>mrseo_de_service_page($slug)};
}

function mrseo_native_groups(){
 if (in_array(mrseo_locale(), ['md', 'md-ru'], true)) return mrseo_md_groups();
 return match(mrseo_locale()){'fr'=>mrseo_fr_native_groups(),'it'=>mrseo_it_native_groups(),'es'=>mrseo_es_native_groups(),'nl'=>mrseo_nl_native_groups(),'sv'=>mrseo_sv_native_groups(),'da'=>mrseo_da_native_groups(),'fi'=>mrseo_fi_native_groups(),'cs'=>mrseo_cs_native_groups(),'pt'=>mrseo_pt_native_groups(),'ro'=>mrseo_ro_native_groups(),'el'=>mrseo_el_native_groups(),'hu'=>mrseo_hu_native_groups(),'sk'=>mrseo_sk_native_groups(),'hr'=>mrseo_hr_native_groups(),'bg'=>mrseo_bg_native_groups(),default=>mrseo_de_native_groups()};
}

function mrseo_native_labels(){
 if (in_array(mrseo_locale(), ['md', 'md-ru'], true)) return mrseo_md_labels();
 return match(mrseo_locale()){'fr'=>mrseo_fr_native_labels(),'it'=>mrseo_it_native_labels(),'es'=>mrseo_es_native_labels(),'nl'=>mrseo_nl_native_labels(),'sv'=>mrseo_sv_native_labels(),'da'=>mrseo_da_native_labels(),'fi'=>mrseo_fi_native_labels(),'cs'=>mrseo_cs_native_labels(),'pt'=>mrseo_pt_native_labels(),'ro'=>mrseo_ro_native_labels(),'el'=>mrseo_el_native_labels(),'hu'=>mrseo_hu_native_labels(),'sk'=>mrseo_sk_native_labels(),'hr'=>mrseo_hr_native_labels(),'bg'=>mrseo_bg_native_labels(),default=>mrseo_de_labels()};
}

function mrseo_native_text($source){
 $labels=mrseo_native_labels();
 if(isset($labels[$source]))return $labels[$source];
 if(mrseo_locale()==='de'||!isset($labels[trim($source)]))return $source;
 return str_replace(trim($source),$labels[trim($source)],$source);
}

function mrseo_native_art_labels($slug){
 if (in_array(mrseo_locale(), ['md', 'md-ru'], true)) return [];
 return match(mrseo_locale()){'fr'=>mrseo_fr_art_labels($slug),'it'=>mrseo_it_art_labels($slug),'es'=>mrseo_es_art_labels($slug),'nl'=>mrseo_nl_art_labels($slug),'sv'=>mrseo_sv_art_labels($slug),'da'=>mrseo_da_art_labels($slug),'fi'=>mrseo_fi_art_labels($slug),'cs'=>mrseo_cs_art_labels($slug),'pt'=>mrseo_pt_art_labels($slug),'ro'=>mrseo_ro_art_labels($slug),'el'=>mrseo_el_art_labels($slug),'hu'=>mrseo_hu_art_labels($slug),'sk'=>mrseo_sk_art_labels($slug),'hr'=>mrseo_hr_art_labels($slug),'bg'=>mrseo_bg_art_labels($slug),default=>mrseo_de_art_labels($slug)};
}

function mrseo_native_service_label($slug){
 $page=mrseo_native_service_page($slug);
 if($page&&mrseo_locale()==='sk')return mrseo_sk_service_labels()[$slug];
 if($page&&mrseo_locale()==='hr')return mrseo_hr_service_labels()[$slug];
 if($page&&mrseo_locale()==='bg')return mrseo_bg_service_labels()[$slug];
 return $page?explode(' | ',$page['title'])[0]:mrseo_native_local('Kontakt','Contact','Contatti','Contacto','Contact','Kontakt','Kontakt','Yhteystiedot');
}

function mrseo_native_header_groups(){
 $groups=array();
 foreach(mrseo_native_groups() as $key=>[$parent,$label,$sections]){
  $group=array('key'=>$key,'parent'=>$parent,'summary'=>mrseo_native_service_page($parent)['description'],'sections'=>array());
  foreach($sections as $title=>$slugs){
   $group['sections'][]=array('title'=>$title,'items'=>array_map(static fn($slug)=>array(
    'slug'=>$slug,'label'=>mrseo_native_service_label($slug),'url'=>mrseo_i18n_exact_url(mrseo_locale(),$slug)
   ),$slugs));
  }
  $groups[]=$group;
 }
 return $groups;
}

function mrseo_native_category_data($slug){
 $config=match($slug){
  'seo'=>array('seo','seo',mrseo_locale().'-seo-services','SEO',mrseo_native_local('SEO-Leistungen','Prestations SEO','Servizi SEO','Servicios SEO','SEO-diensten','SEO-tjänster','SEO-ydelser','SEO-palvelut')),
  'google-ads'=>array('ads','ads',mrseo_locale().'-ads-services','Google Ads',mrseo_native_local('Kampagnen und Werbedaten','Campagnes et données publicitaires','Campagne e dati pubblicitari','Campañas y datos publicitarios','Campagnes en advertentiegegevens','Kampanjer och annonsdata','Kampagner og annoncedata','Kampanjat ja mainonnan tiedot')),
  'online-store-development'=>array('horoshop','shop',mrseo_locale().'-shop-services',mrseo_native_local('Onlineshops','Boutiques en ligne','Negozi online','Tiendas online','Webshops','E-handel','Webshops','Verkkokaupat'),mrseo_native_local('Leistungen für Onlineshops','Services pour les boutiques en ligne','Servizi per e-commerce','Servicios para comercio electrónico','Diensten voor webshops','Tjänster för e-handel','Ydelser til webshops','Verkkokaupan palvelut')),
  'service-websites'=>array('sites','sites',mrseo_locale().'-site-services',mrseo_native_local('Websites','Sites internet','Siti web','Diseño web','Websites','Webbplatser','Hjemmesider','Verkkosivut'),mrseo_native_local('Leistungen für Ihre Website','Services pour votre site internet','Servizi per il tuo sito web','Servicios para tu web','Diensten voor je website','Tjänster för webbplatser','Ydelser til hjemmesider','Verkkosivupalvelut')),
  'web-development'=>array('dev','dev',mrseo_locale().'-dev-services',mrseo_native_local('Webentwicklung','Développement web','Sviluppo web','Desarrollo web','Webdevelopment','Webbutveckling','Webudvikling','Verkkokehitys'),mrseo_native_local('Anwendungen, Automatisierung und Analyse','Applications, automatisation et analyse','Applicazioni, automazione e analisi','Aplicaciones, automatización y analítica','Applicaties, automatisering en analyse','Webbappar, automatisering och analys','Webapps, automatisering og analyse','Verkkosovellukset, automaatio ja analytiikka')),
  default=>null,
 };
 if(!$config)return null;
 [$group,$planet,$id,$label,$heading]=$config;
 $page=mrseo_native_service_page(mrseo_native_groups()[$group][0]);
 return array($page['kicker'],...$page['hero'],$page['lead'],$page['cta'],$label,$heading,$id,$planet,$group);
}

function mrseo_native_category_items($key){
 $groups=mrseo_native_groups();
 $slugs=$key==='data'?array('ga4-conversions','business-dashboards'):array_merge(...array_values($groups[$key==='commerce'?'horoshop':$key][2]));
 if($key==='data'&&in_array(mrseo_locale(),array('sk','hr','bg'),true))$slugs=array('store-conversion','google-ads-audit');
 if (in_array(mrseo_locale(), ['md', 'md-ru'], true)) $slugs = array_column(mrseo_md_service_page()['related'] ?? [], 0);
 $items=array();
 foreach($slugs as $slug)$items[$slug]=array(mrseo_native_service_label($slug),mrseo_i18n_exact_url(mrseo_locale(),$slug),mrseo_native_service_page($slug)['description']);
 return $items;
}

function mrseo_native_master_references(){
 return array(
  'online-shop-development'=>'online-store-development',
  'woocommerce-shopify-stores'=>'online-store-development','shopify-development'=>'online-store-development','woocommerce-development'=>'catalog-automation',
  'website-design'=>'service-websites','service-websites'=>'local-business-websites',
  'websites-for-trades'=>'local-business-websites','websites-for-zzp'=>'local-business-websites','websites-for-doctors'=>'local-business-websites',
  'websites-for-dentists'=>'corporate-websites','websites-for-tax-advisers'=>'corporate-websites',
  'websites-for-lawyers'=>'local-business-websites','websites-for-restaurants'=>'local-business-websites',
  'websites-for-accountants'=>'corporate-websites','websites-for-real-estate'=>'local-business-websites',
  'wordpress-care'=>'website-maintenance','merchant-center-help'=>'merchant-center',
  'seo-relaunch'=>'website-redesign',
  'websites-for-hotels'=>'local-business-websites','custom-software'=>'web-applications',
 );
}

function mrseo_native_seo_scene($slug){
 return match($slug){
  'seo-consulting','technical-seo'=>'seo-audit','shopify-seo','wordpress-seo'=>'ecommerce-seo',
  'seo-for-doctors','seo-for-trades','white-label-seo','seo-for-lawyers','seo-for-dentists','seo-for-real-estate','seo-for-hotels'=>'service-business-seo',
  'seo-for-restaurants'=>'local-seo',
  'seo-audit','local-seo','ecommerce-seo','service-business-seo','international-seo'=>$slug,
  default=>null,
 };
}

function mrseo_native_master_copy($slug,$art){
 $p=mrseo_native_service_page($slug);
 $parent='web-development';
 foreach(mrseo_native_groups() as [$root,$label,$sections]){
  if($slug===$root){$parent=null;break;}
  if(in_array($slug,array_merge(...array_values($sections)),true)){$parent=$root;break;}
 }
 if(in_array($slug,array('ga4-conversions','business-dashboards'),true))$parent='analytics';
 $work=array_slice($p['process'],0,3);
 $related=array_map(static fn($item)=>array($item[0],$item[1]?:mrseo_native_service_label($item[0])),$p['related']);
 $legacyNeedsAnchor=match(mrseo_locale()){
  'es'=>isset(mrseo_es_legacy_service_data()[$slug]),
  'nl'=>isset(mrseo_nl_legacy_service_data()[$slug]),
  'sv'=>isset(mrseo_sv_legacy_service_data()[$slug]),
  'da'=>isset(mrseo_da_legacy_service_data()[$slug]),
  'fi'=>isset(mrseo_fi_legacy_service_data()[$slug]),
  'cs'=>isset(mrseo_cs_legacy_service_data()[$slug]),
  'pt'=>isset(mrseo_pt_legacy_service_data()[$slug]),
  'ro'=>isset(mrseo_ro_legacy_service_data()[$slug]),
  'el'=>isset(mrseo_el_legacy_service_data()[$slug]),
  'hu'=>isset(mrseo_hu_legacy_service_data()[$slug]),
  'sk'=>isset(mrseo_sk_legacy_service_data()[$slug]),
  'hr'=>isset(mrseo_hr_legacy_service_data()[$slug]),
  'bg'=>isset(mrseo_bg_legacy_service_data()[$slug]),
  default=>false,
 };
 return array(
  'title'=>mrseo_native_service_label($slug),'group'=>$parent?mrseo_native_service_label($parent):$p['kicker'],'parent'=>$parent,
  'kicker'=>$p['kicker'],'headline'=>$p['hero'],'lead'=>$p['lead'],'button'=>$p['cta'],'foot'=>$p['risk'],
  'label'=>mrseo_native_text($art['label']),
  'tabs'=>array_map(static fn($tab,$step)=>array(mrseo_native_text($tab),$step[1]),$art['phases'],$work),
  'pains'=>$p['problems'],'problemHeading'=>$p['intro'],'problemLead'=>$p['introText'],'benefits'=>$work,
  'sectionTitle'=>mrseo_native_local('So gehen wir <em>vor.</em>','Notre façon de <em>travailler.</em>','Come <em>lavoriamo.</em>','Cómo <em>trabajamos.</em>','Zo <em>werken we.</em>','Så <em>arbetar vi.</em>','Sådan <em>arbejder vi.</em>','Näin <em>työskentelemme.</em>'),'resultTitle'=>$p['outcomes'][0][0],'result'=>$p['outcomes'][0][1],
  'faq'=>$p['faq'],'faqHeading'=>mrseo_native_local('Häufige Fragen','Questions fréquentes','Domande frequenti','Preguntas frecuentes','Veelgestelde vragen','Vanliga frågor','Ofte stillede spørgsmål','Usein kysyttyä'),'ctaTitle'=>$p['cta'],'ctaLead'=>$p['example'][2],
  'related'=>$related,'approach'=>mrseo_native_approach($slug),'plan'=>null,
 )+($legacyNeedsAnchor?array('problemId'=>'pl-needs'):array());
}

function mrseo_native_approach($slug){
 $p=mrseo_native_service_page($slug);
 return array('heading'=>array($p['intro'],mrseo_native_local('Unser Ansatz','Notre approche','Il nostro approccio','Cómo trabajamos','Onze aanpak','Så arbetar vi','Sådan arbejder vi','Näin työskentelemme')), 'body'=>$p['process'][0][1]);
}

function mrseo_native_seo_reference($slug){
 $p=mrseo_native_service_page($slug);
 return array('kicker'=>$p['kicker'],'button'=>$p['cta'],'foot'=>$p['risk'],
  'problemTitle'=>esc_html($p['intro']),'problemLead'=>$p['introText'],'problems'=>$p['problems'],
  'workTitle'=>mrseo_native_local('So gehen wir vor','Les étapes de notre intervention','Le fasi del lavoro','Fases del trabajo','Stappen in het traject','Arbetssteg','Sådan foregår arbejdet','Työvaiheet'),'workLead'=>$p['lead'],'work'=>array_slice($p['process'],0,3),
  'resultTitle'=>$p['outcomes'][0][0],'result'=>$p['outcomes'][0][1],
  'metrics'=>array_column($p['outcomes'],1),'note'=>$p['example'][2],
  'terms'=>array(array(mrseo_native_local('Abstimmung','Périmètre','Ambito','Alcance','Afspraken','Överenskommelse','Aftalegrundlag','Työstä sopiminen'),$p['risk'])),'termsNote'=>$p['risk'],'faq'=>$p['faq'],
  'links'=>array_map(static fn($link)=>array($link[0],$link[1]?:mrseo_native_service_label($link[0])),$p['related'])
 );
}

function mrseo_native_ads_brief($slug){
 $p=mrseo_native_service_page($slug);
 return array('name'=>mrseo_native_service_label($slug),'goal'=>$p['lead'],'check'=>$p['process'][0][1],
  'output'=>$p['outcomes'][0][1],'solutions'=>array_column($p['problems'],2));
}

function mrseo_native_enqueue_script($handle,$file,$labels=array()){
 wp_register_script($handle,false,array(),null,true);
 wp_enqueue_script($handle);
 $source=file_get_contents(get_template_directory().'/assets/'.$file);
 wp_add_inline_script($handle,strtr($source,$labels+mrseo_native_labels()));
}

function mrseo_native_styles($handle,$mobile){
 $html_lang=mrseo_native_local('de','fr-FR','it-IT','es-ES','nl-NL','sv-SE','da-DK','fi-FI');
 foreach($mobile?array('ua-unified-style.css','ua-mobile-compact.css'):array('ua-unified-style.css') as $file){
  $css=file_get_contents(get_template_directory().'/assets/'.$file);
  wp_add_inline_style($handle,str_replace('html[lang="uk-UA"]','html[lang="'.$html_lang.'"]',$css));
 }
 if($mobile)mrseo_native_enqueue_script('mrseo-ua-mobile-compact','ua-mobile-compact.js',array('uk-UA'=>$html_lang,"'uk'"=>"'".mrseo_locale()."'"));
}

function mrseo_native_home_subgroups($key){
 foreach(mrseo_native_header_groups() as $group){
  if($group['key']===$key){
   return array_merge(array(array('title'=>mrseo_native_service_label($group['parent']),'items'=>array(array(
    'url'=>mrseo_i18n_exact_url(mrseo_locale(),$group['parent']),'label'=>mrseo_native_service_label($group['parent'])
   )))),$group['sections']);
  }
 }
 return array();
}

function mrseo_native_tile_art($slug){
 if($slug==='client-portals'){
  require_once __DIR__.'/ua-dev-master-hero.php';
  echo '<img src="'.esc_url(mrseo_udv_art_url('portal')).'" width="1280" height="960" loading="lazy" alt="">';
  return;
 }
 ob_start();
 $scene = mrseo_native_seo_scene($slug);
 if (mrseo_md_market() && $slug === 'seo') $scene = 'seo-audit';
 if($scene){
  require_once __DIR__.'/premium-seo-cluster-art.php';
  mrseo_pl_render_art('mrseo_psc_art',mrseo_psc_scene_ids($scene)['hero'],mrseo_native_art_labels($slug));
 }else{
  require_once __DIR__.'/premium-ua-commercial-routes.php';
  require_once __DIR__.'/premium-ua-commercial-art.php';
  $ref=mrseo_native_master_references()[$slug]??$slug;
  if (mrseo_md_market() && $slug === 'google-ads') $ref = 'google-ads-audit';
  $art=mrseo_puc_route($ref);
  if($art)mrseo_pl_render_art('mrseo_puc_art',$art['hero'],mrseo_native_art_labels($slug));
 }
 $svg=ob_get_clean();
 // Several services share a source drawing on the same catalogue.
 // Scope fragment IDs to the tile so its gradients and masks stay independent.
 preg_match_all('~\bid="([^"]+)"~',$svg,$ids);
 $fragments=array();
 foreach($ids[1] as $id){
  $scoped=mrseo_locale().'-tile-'.$slug.'-'.$id;
  $fragments['id="'.$id.'"']='id="'.$scoped.'"';
  $fragments['#'.$id]='#'.$scoped;
 }
 $svg=strtr($svg,$fragments);
 echo '<div class="ct-premium-scene">'.preg_replace('~<(?:animate|animateMotion|animateTransform|set)\b[^>]*?/>~i','',$svg).'</div>';
}

function mrseo_native_ads_position($slug){
 if(!in_array($slug,array('google-ads','google-shopping','local-google-ads','google-ads-audit','merchant-center','performance-max'),true))return null;
 $p=mrseo_native_service_page($slug==='merchant-center'?'merchant-center-help':$slug);
 return array('hero'=>mrseo_native_local('Wir gleichen Kampagnensignale mit dem tatsächlichen Geschäftsergebnis ab.','Nous vérifions que les chiffres des campagnes correspondent aux actions qui comptent pour votre entreprise.','Confrontiamo i dati delle campagne con le richieste e gli acquisti effettivi.','Contrastamos las cifras de las campañas con las consultas y compras reales.','We vergelijken campagnecijfers met echte aanvragen en aankopen.','Vi stämmer av kampanjdata mot förfrågningar och köp.','Vi afstemmer kampagnedata med henvendelser og køb.','Vertaamme kampanjatietoja toteutuneisiin ostoihin ja yhteydenottoihin.'),
  'headline'=>array(mrseo_native_local('Ziele vor Einstellungen.','Partir de vos objectifs.','Partiamo dai tuoi obiettivi.','Partimos de tus objetivos.','We beginnen bij je doelen.','Vi utgår från era mål.','Vi tager udgangspunkt i jeres mål.','Lähdemme liikkeelle tavoitteistasi.'),mrseo_native_local('Ergebnisse nachvollziehbar machen.','Savoir ce que les campagnes apportent.','Verifichiamo cosa portano le campagne.','Comprobamos qué aportan las campañas.','We controleren wat je campagnes opleveren.','Vi följer upp vad kampanjerna ger.','Vi følger op på, hvad kampagnerne giver.','Seuraamme, mihin kampanjat johtavat.')),
  'items'=>array_slice($p['process'],0,3),'close'=>mrseo_native_local('Werbebudget und Betreuung werden getrennt vereinbart.','Le budget publicitaire et les honoraires de gestion sont définis séparément.','Budget pubblicitario e compenso di gestione sono concordati separatamente.','Acordamos por separado el presupuesto publicitario y los honorarios de gestión.','We spreken het advertentiebudget en de beheervergoeding apart af.','Vi avtalar separat om annonsbudget och arvode.','Vi aftaler annoncebudget og honorar hver for sig.','Mainosbudjetista ja työmme hinnasta sovitaan erikseen.'));
}

/** Service-specific vocabulary on the corresponding original Ukrainian scene. */
/** Prefer an actual equivalent, then a real category in the destination language. */
function mrseo_native_language_destination($slug,$lang){
 $match=mrseo_i18n_matching_slug(mrseo_locale(),$slug,$lang);
 if($match!==null)return mrseo_i18n_exact_url($lang,$match);
 if (in_array($lang, ['md', 'md-ru'], true)) return mrseo_i18n_exact_url($lang, '');
 foreach(mrseo_native_groups() as $key=>[$parent,$label,$sections]){
  if($slug!==$parent&&!in_array($slug,array_merge(...array_values($sections)),true))continue;
  $translated_parent=mrseo_i18n_matching_slug(mrseo_locale(),$parent,$lang);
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

/**
 * Point the published legacy EU fragments at their equivalent native sections.
 * The aliases carry no styles and preserve the original Ukrainian markup.
 */
function mrseo_native_preserve_legacy_fragments(string $html): string {
 $targets=match(mrseo_slug()){
  'seo','ecommerce-seo','seo-audit','google-ads','analytics','web-development','website-design','online-shop-development'=>array(
   'eu-checks'=>'<section\b[^>]*data-ua-stage="problems"[^>]*>',
   'eu-diagnostic'=>'<section\b[^>]*data-ua-stage="work"[^>]*>',
  ),
  'about'=>array('eu-checks'=>'<section\b[^>]*class="about-method"[^>]*>','eu-diagnostic'=>'<section\b[^>]*class="about-fit"[^>]*>'),
  'portfolio'=>array('eu-checks'=>'<section\b[^>]*class="mx-wrap mx-policy"[^>]*>','eu-diagnostic'=>'<section\b[^>]*class="mx-wrap mx-skills"[^>]*>'),
  'contact'=>array('eu-contact-form'=>'<form\b[^>]*id="contact-form"[^>]*>'),
  default=>array(),
 };
 foreach($targets as $id=>$target){
  $html=preg_replace('~'.$target.'~','$0<span id="'.$id.'" aria-hidden="true"></span>',$html,1);
 }
 return $html;
}
