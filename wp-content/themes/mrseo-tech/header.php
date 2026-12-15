<?php if(!defined('ABSPATH'))exit;$current=mrseo_locale();$pl=$current==='pl';$native=mrseo_native_market();$slug=mrseo_slug();$is_eu_market=function_exists('mrseo_eu_markets')&&isset(mrseo_eu_markets()[$current]);if($current==='uk'||$pl||$native)require_once get_template_directory().'/inc/ua-header-six.php';?><!doctype html><html lang="<?php echo esc_attr(mrseo_md_market($current)?mrseo_md_markets()[$current]:($is_eu_market?mrseo_eu_markets()[$current]:($current==='en'?'en-GB':($current==='uk'?'uk-UA':$current))));?>"><head><meta charset="<?php bloginfo('charset');?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head();?></head><body <?php if($is_eu_market){body_class(array('mrseo-eu','mrseo-eu-'.$current));}elseif(function_exists("mrseo_virtual_page") && mrseo_virtual_page()){echo 'class="mrseo-page mrseo-page-'.esc_attr(mrseo_slug()).(in_array($current,array('pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg'),true)?' mrseo-international mrseo-locale-'.esc_attr($current):'').'"';}else{body_class();} ?> ><?php wp_body_open();?><?php if($current==='uk'||$pl||$native):?>
<header class="site-header mrseo-ua-mega-header">
 <div class="container nav mrseo-catalog-nav">
  <a class="logo" href="<?php echo esc_url(mrseo_url());?>">MrSeo<b>.</b>tech</a>
  <button class="menu-toggle" aria-label="<?php echo $current==='md'?'Deschide meniul':($native?mrseo_native_local('Menü öffnen','Ouvrir le menu','Apri il menu','Abrir menú','Menu openen','Öppna menyn','Åbn menuen','Avaa valikko'):($pl?'Otwórz menu':'Відкрити меню'));?>" aria-expanded="false" aria-controls="main-navigation">☰</button>
  <nav class="nav-links" id="main-navigation" aria-label="<?php echo $native?mrseo_native_local('Hauptnavigation','Navigation principale','Navigazione principale','Navegación principal','Hoofdnavigatie','Huvudmeny','Hovedmenu','Päävalikko'):($pl?'Nawigacja główna':'Основна навігація');?>">
   <div class="nav-dropdown mrseo-catalog-dropdown"><button class="services-menu-toggle" type="button" aria-expanded="false" aria-controls="mrseo-services-menu"><?php echo $current==='md'?'Servicii':($native?mrseo_native_local('Leistungen','Services','Servizi','Servicios','Diensten','Tjänster','Ydelser','Palvelut'):($pl?'Usługi':'Послуги'));?> <span class="services-menu-chevron" aria-hidden="true">⌄</span></button><div class="nav-submenu" id="mrseo-services-menu"><?php mrseo_ua_header_catalog();?></div></div>
<?php if(!$pl&&!$native):?>
   <a href="<?php echo esc_url(mrseo_url('pricing','uk'));?>"<?php if($slug==='pricing')echo ' aria-current="page"';?>>Вартість</a>
   <a href="<?php echo esc_url(mrseo_url('portfolio','uk'));?>"<?php if($slug==='portfolio')echo ' aria-current="page"';?>>Наш досвід</a>
<?php else:?>
   <a href="<?php echo esc_url(mrseo_url('portfolio',$current));?>"<?php if($slug==='portfolio')echo ' aria-current="page"';?>><?php echo $native?mrseo_native_local('Erfahrung','Notre expérience','Esperienza','Experiencia','Ervaring','Erfarenhet','Erfaring','Kokemus'):'Doświadczenie';?></a>
<?php endif;?>
   <a href="<?php echo esc_url(mrseo_url('about',$current));?>"><?php echo $native?mrseo_native_local('Über uns','À propos','Chi siamo','Quiénes somos','Over ons','Om oss','Om os','Tietoa meistä'):($pl?'O nas':'Про нас');?></a>
   <a href="<?php echo esc_url(mrseo_url('contact',$current));?>"><?php echo $native?mrseo_native_local('Kontakt','Contact','Contatti','Contacto','Contact','Kontakt','Kontakt','Yhteystiedot'):($pl?'Kontakt':'Контакти');?></a>
  </nav>
  <?php mrseo_render_header_contact();?>
  <?php mrseo_render_language_dropdown($slug,$current);?>
  <a class="btn nav-cta" href="<?php echo esc_url(mrseo_url('contact',$current));?>"><?php echo $native?mrseo_native_local('Projekt besprechen','Parlons de votre projet','Parliamo del progetto','Hablemos de tu proyecto','Bespreek je project','Berätta om ert projekt','Fortæl om jeres projekt','Kerro projektistasi'):($pl?'Omów projekt':'Обговорити проєкт');?> ↗</a>
 </div>
</header>
<?php elseif($current==='ru'):?>
<header class="site-header mrseo-ua-mega-header">
 <div class="container nav mrseo-catalog-nav">
  <a class="logo" href="<?php echo esc_url(mrseo_url());?>">MrSeo<b>.</b>tech</a>
  <button class="menu-toggle" aria-label="<?php echo esc_attr(mrseo_t('Відкрити меню','Открыть меню','Open menu'));?>" aria-expanded="false" aria-controls="main-navigation">☰</button>
  <nav class="nav-links" id="main-navigation" aria-label="<?php echo esc_attr(mrseo_t('Основна навігація','Основная навигация','Main navigation'));?>">
   <div class="nav-dropdown mrseo-catalog-dropdown"><button class="services-menu-toggle" type="button" aria-expanded="false" aria-controls="mrseo-services-menu"><?php echo esc_html(mrseo_t('Послуги','Услуги','Services'));?> <span class="services-menu-chevron" aria-hidden="true">⌄</span></button><div class="nav-submenu" id="mrseo-services-menu"><?php mrseo_ru_header_catalog();?></div></div>
   <a href="<?php echo esc_url(mrseo_url('pricing',$current));?>"<?php if($slug==='pricing')echo ' aria-current="page"';?>><?php echo esc_html(mrseo_t('Вартість','Стоимость','Pricing'));?></a>
   <a href="<?php echo esc_url(mrseo_url('portfolio',$current));?>"<?php if($slug==='portfolio')echo ' aria-current="page"';?>><?php echo esc_html(mrseo_t('Наш досвід','Наш опыт','Experience'));?></a>
   <a href="<?php echo esc_url(mrseo_url('about',$current));?>"><?php echo esc_html(mrseo_t('Про нас','О нас','About'));?></a>
   <a href="<?php echo esc_url(mrseo_url('contact',$current));?>"><?php echo esc_html(mrseo_t('Контакти','Контакты','Contact'));?></a>
  </nav>
  <?php mrseo_render_header_contact();?>
  <?php mrseo_render_language_dropdown($slug,$current);?>
  <a class="btn nav-cta" href="<?php echo esc_url(mrseo_url('contact',$current));?>"><?php echo esc_html(mrseo_t('Обговорити проєкт ↗','Обсудить проект ↗','Discuss project ↗'));?></a>
 </div>
</header>
<?php elseif($current==='en'):?>
<header class="site-header mrseo-ua-mega-header">
 <div class="container nav mrseo-catalog-nav">
  <a class="logo" href="<?php echo esc_url(mrseo_url());?>">MrSeo<b>.</b>tech</a>
  <button class="menu-toggle" aria-label="<?php echo esc_attr(mrseo_t('Відкрити меню','Открыть меню','Open menu'));?>" aria-expanded="false" aria-controls="main-navigation">☰</button>
  <nav class="nav-links" id="main-navigation" aria-label="<?php echo esc_attr(mrseo_t('Основна навігація','Основная навигация','Main navigation'));?>">
   <div class="nav-dropdown mrseo-catalog-dropdown"><button class="services-menu-toggle" type="button" aria-expanded="false" aria-controls="mrseo-services-menu"><?php echo esc_html(mrseo_t('Послуги','Услуги','Services'));?> <span class="services-menu-chevron" aria-hidden="true">⌄</span></button><div class="nav-submenu" id="mrseo-services-menu"><?php mrseo_en_gb_premium_catalog();?></div></div>
   <a href="<?php echo esc_url(mrseo_url('pricing','en'));?>"<?php if($slug==='pricing')echo ' aria-current="page"';?>>Pricing</a>
   <a href="<?php echo esc_url(mrseo_url('portfolio',$current));?>"<?php if($slug==='portfolio')echo ' aria-current="page"';?>>Our Experience</a>
   <a href="<?php echo esc_url(mrseo_url('about',$current));?>"><?php echo esc_html(mrseo_t('Про нас','О нас','About'));?></a>
   <a href="<?php echo esc_url(mrseo_url('contact',$current));?>"><?php echo esc_html(mrseo_t('Контакти','Контакты','Contact'));?></a>
  </nav>
  <?php mrseo_render_header_contact();?>
  <?php mrseo_render_language_dropdown($slug,$current);?>
  <a class="btn nav-cta" href="<?php echo esc_url(mrseo_url('contact',$current));?>"><?php echo esc_html(mrseo_t('Обговорити проєкт ↗','Обсудить проект ↗','Discuss project ↗'));?></a>
 </div>
</header>
<?php else:?><header class="site-header"><div class="container nav"><a class="logo" href="<?php echo esc_url(mrseo_url());?>">MrSeo<b>.</b>tech</a><button class="menu-toggle" aria-label="<?php echo esc_attr(mrseo_t('Відкрити меню','Открыть меню','Open menu'));?>" aria-expanded="false" aria-controls="main-navigation">☰</button><nav class="nav-links" id="main-navigation" aria-label="<?php echo esc_attr(mrseo_t('Основна навігація','Основная навигация','Main navigation'));?>"><?php if($current==='uk')mrseo_ua_header_six(true);?><div class="nav-dropdown"><button class="services-menu-toggle" type="button" aria-expanded="false" aria-controls="mrseo-services-menu"><?php echo esc_html(mrseo_t('Послуги','Услуги','Services'));?> <span class="services-menu-chevron" aria-hidden="true">⌄</span></button><div class="nav-submenu" id="mrseo-services-menu"><?php mrseo_render_mega_menu();?></div></div><?php if($current!=='uk'):?><a href="<?php echo esc_url(mrseo_url('portfolio'));?>"><?php echo esc_html(mrseo_t('Портфоліо','Портфолио','Portfolio'));?></a><?php endif;?><a href="<?php echo esc_url(mrseo_url('about'));?>"><?php echo esc_html(mrseo_t('Про нас','О нас','About'));?></a><a href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html(mrseo_t('Контакти','Контакты','Contact'));?></a></nav><?php mrseo_render_header_contact();?><?php mrseo_render_language_dropdown($slug,$current);?><a class="btn nav-cta" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html(mrseo_t('Обговорити проєкт ↗','Обсудить проект ↗','Discuss project ↗'));?></a></div><?php if($current==='uk')mrseo_ua_header_six(false);?></header><?php endif;?><main id="main">