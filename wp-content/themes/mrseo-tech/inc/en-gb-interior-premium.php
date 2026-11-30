<?php
if(!defined('ABSPATH'))exit;
function mrseo_gb_category_home_data(){
 return array(
 'seo'=>array('SEO SERVICES · UK','SEO for UK businesses.','Turn searches into enquiries.','We find why customers cannot find you, improve priority pages and fix technical SEO issues. The goal is relevant traffic and more opportunities to win business.','Discuss your SEO','SEO / SEARCH','pl-needs','gb-services','seo','seo'),
 'google-ads'=>array('GOOGLE ADS MANAGEMENT · UK','Google Ads management.','Make your budget work harder.','We reduce avoidable wasted spend, improve conversion tracking and optimise campaigns around genuine enquiries, sales and your commercial goals.','Review your campaigns','ADS / CAMPAIGNS','pl-needs','gb-services','ads','ads'),
 'online-shop-development'=>array('ECOMMERCE WEBSITE DEVELOPMENT · UK','Ecommerce development.','Build for more sales.','We build and improve online shops around your customers, products and operations. Make buying easier, manage your catalogue and remove barriers to checkout.','Discuss your online shop','SHOP / CATALOGUE','pl-needs','gb-services','shop','commerce'),
 'website-design'=>array('WEBSITE DESIGN · UK','Web design for businesses.','Turn visitors into customers.','We create websites that explain your offer, build trust and make it easy to enquire. Clear mobile layouts and tested contact forms support your marketing.','Discuss your website','WEB / DESIGN','pl-needs','gb-services','sites','sites'),
 'web-development'=>array('BESPOKE WEB DEVELOPMENT · UK','Bespoke web development.','Less manual work. More time.','We build applications, integrations and automation that help your team spend less time on repetitive work and manage business processes more effectively.','Discuss your project','DEV / SYSTEMS','pl-needs','gb-services','dev','dev')
 );
}
function mrseo_gb_category_items($slug){
 $d=mrseo_gb_category_home_data()[$slug]??null;if(!$d)return array();$out=array();
 foreach(mrseo_en_gb_premium_sections($d[9]) as $section)foreach($section['items'] as $item){
  $key=$item['slug'];$p=mrseo_en_gb_data($key);$q=mrseo_uk_market_page($key);
  $out[$key]=array($item['label'],$item['url'],$p['description']??$q['desc']??'Discuss the requirements and agree a practical scope.');
 }return $out;
}
function mrseo_gb_category_orbit($slug){
 $d=mrseo_gb_category_home_data()[$slug]??null;if(mrseo_locale()!=='en'||!$d)return;
 $nodes=mrseo_gb_category_items($slug);$assets=get_template_directory_uri().'/assets/';
 $map=$assets.'category-map-'.$d[8].'.svg';$preview=$assets.'category-planet-'.$d[8].'.svg';
 $first=reset($nodes);
 ?>
 <div class="pt-ua-home category-home" data-category-home="<?php echo esc_attr($d[8]);?>">
 <section data-ua-stage="hero" class="pt-home" aria-labelledby="category-title">
 <div class="pt-home-copy"><div class="pt-home-kicker"><?php echo esc_html($d[0]);?></div>
 <h1 class="pt-home-title" id="category-title"><?php echo esc_html($d[1]);?><br><em><?php echo esc_html($d[2]);?></em></h1>
 <p class="pt-home-lead"><?php echo esc_html($d[3]);?></p>
 <div class="pt-home-actions"><a class="pt-home-cta" href="<?php echo esc_url(mrseo_url('contact','en'));?>"><?php echo esc_html($d[4]);?> ↗</a><a class="pt-home-secondary" href="#<?php echo esc_attr($d[7]);?>">Explore services ↓</a></div>
 <p class="pt-home-caption"><i aria-hidden="true"></i>Choose a satellite or browse the service directory below.</p></div>
 <div class="pt-orbit-shell"><div class="pt-orbit<?php if(count($nodes)>6)echo ' category-dense-orbit';?>" aria-label="Service categories"><div class="pt-orbit-ring" aria-hidden="true"></div><div class="pt-orbit-ring r2" aria-hidden="true"></div><div class="pt-orbit-ring r3" aria-hidden="true"></div><svg class="pt-orbit-lines" aria-hidden="true"></svg>
 <div class="pt-globe" data-earth-src="<?php echo esc_url($map);?>" data-map="<?php echo esc_url($map);?>"><img src="<?php echo esc_url($preview);?>" alt="" width="420" height="420" decoding="async"><canvas aria-hidden="true"></canvas><span class="category-planet-name" aria-hidden="true"><?php echo esc_html(array('seo'=>'SEO','ads'=>'Google Ads','shop'=>'SHOP','sites'=>'WEB','dev'=>'DEV')[$d[8]]);?></span></div>
 <div class="pt-globe-tag"><?php echo esc_html($d[5]);?></div>
 <?php $i=0;foreach($nodes as $path=>$item):$label=$item[0];$url=$item[1];?>
 <a class="pt-node n<?php echo esc_attr($i);?>" href="<?php echo esc_url($url);?>" data-title="<?php echo esc_attr($label);?>" data-detail="<?php echo esc_attr($item[2]);?>"><span class="pt-node-icon" aria-hidden="true"><?php mrseo_category_icon($i);?></span><span class="pt-node-label"><?php echo esc_html($label);?></span><span class="pt-node-arrow" aria-hidden="true">↗</span></a><?php $i++;endforeach;?>
 </div><div class="pt-orbit-bottom"><div class="pt-orbit-detail" aria-live="polite"><strong>01 / <?php echo esc_html($first[0]??'');?></strong><span><?php echo esc_html($first[2]??'');?></span></div></div></div>
 </section></div><?php
}

/** Keep the approved native category card geometry, with English service artwork.
 * Never use UA-only raster thumbnails with embedded Ukrainian labels.
 * Render the same already-localized SVG/hero asset as the corresponding service;
 * the artwork itself must not depend on a lazy-load or a nested grid wrapper. */
function mrseo_gb_category_tile_art($path){
 require_once __DIR__.'/en-gb-service-art.php';
 ob_start();$has=mrseo_gb_service_art($path);$art=ob_get_clean();
 if(!$has||$art==='')return;
 $art=preg_replace('~^<div class="gb-premium-art">|</div>$~','',$art);
 $art=str_replace('decoding="async"','loading="eager" decoding="sync"',$art);
 $prefix='gb-tile-'.sanitize_key($path).'-';
 $art=preg_replace('~\bid="([^"]+)"~','id="'.$prefix.'$1"',$art);
 $art=preg_replace('~url\(#([^)]+)\)~','url(#'.$prefix.'$1)',$art);
 $art=preg_replace('~(href|xlink:href)="#([^"]+)"~','$1="#'.$prefix.'$2"',$art);
 echo '<div class="ct-premium-scene gb-catalog-native-art gb-premium-art" data-ct-service="'.esc_attr($path).'">'.$art.'</div>';
}

function mrseo_gb_category_catalog($slug){
 $items=mrseo_gb_category_items($slug);$heading=array('seo'=>'Search solutions for your business','google-ads'=>'Campaigns built around your commercial goals','online-shop-development'=>'Tools to build and improve your online shop','website-design'=>'Choose the right website for your business','web-development'=>'Software that works around your business processes')[$slug];
 ?>
 <section data-ua-stage="catalog" class="category-catalog" id="<?php echo esc_attr(mrseo_gb_category_home_data()[$slug][7]);?>"><div class="category-shell"><span class="category-kicker">SERVICES</span><h2><?php echo esc_html($heading);?></h2><div class="category-tiles"><?php $i=0;foreach($items as $path=>$item):?><article class="category-tile"><span class="category-kicker"><?php echo esc_html(sprintf('%02d / %02d',++$i,count($items)));?></span><div class="category-tile-art" aria-hidden="true"><?php mrseo_gb_category_tile_art($path);?></div><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[2]);?></p><a href="<?php echo esc_url($item[1]);?>">Explore service <span aria-hidden="true">↗</span></a></article><?php endforeach;?></div></div></section><?php
}

function mrseo_gb_hub_route(){return mrseo_locale()==='en'&&isset(mrseo_gb_category_home_data()[mrseo_slug()])&&trim(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/','/')==='en/'.mrseo_slug();}
add_action('wp_enqueue_scripts',static function(){
 if(!mrseo_gb_hub_route())return;$uri=get_template_directory_uri();
 wp_enqueue_style('mrseo-gb-category-engine',$uri.'/assets/home-uk-premium.css',array('mrseo-style'),'1.0.1');
 wp_enqueue_style('mrseo-gb-category-layout',$uri.'/assets/ru-category-home.css',array('mrseo-gb-category-engine'),'1.0.0');
 wp_enqueue_style('mrseo-gb-category-tiles',$uri.'/assets/ru-category-tiles.css',array('mrseo-gb-category-layout'),'2.0.2');
 wp_enqueue_script('mrseo-gb-category-engine',$uri.'/assets/ru-category-orbit-engine.js',array(),'1.0.0',true);
},150);
add_filter('template_include',static fn($tpl)=>mrseo_gb_hub_route()?get_template_directory().'/uk-market-landing.php':$tpl,195);

function mrseo_gb_pricing_route(){return mrseo_locale()==='en'&&trim(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/','/')==='en/pricing';}
add_action('init',static function(){add_rewrite_rule('^en/pricing/?$','index.php?mrseo_lang=en&mrseo_service=pricing','top');},13);
add_filter('pre_handle_404',static fn($pre)=>mrseo_gb_pricing_route()?true:$pre,130);
add_filter('redirect_canonical',static fn($url)=>mrseo_gb_pricing_route()?false:$url,130);
add_filter('template_include',static fn($tpl)=>mrseo_gb_pricing_route()?get_template_directory().'/pricing-en-gb.php':$tpl,200);
add_filter('pre_get_document_title',static fn($title)=>mrseo_gb_pricing_route()?'SEO, PPC and Web Development Pricing UK | MrSeo.tech':$title,1000);
add_action('wp_head',static function(){if(mrseo_gb_pricing_route())echo '<meta name="description" content="Clear pricing for UK SEO, Google Ads, ecommerce, web design and development. Request a scoped GBP proposal with separate costs explained.">'."\n";},5);
add_action('wp_enqueue_scripts',static function(){if(mrseo_gb_pricing_route())wp_enqueue_style('mrseo-gb-pricing',get_template_directory_uri().'/assets/ua-pricing.css',array('mrseo-style'),'1.0.0');},150);
