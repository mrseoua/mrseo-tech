<?php
/** Premium Ukrainian development landing, original page-specific technology scene. */
if(!defined('ABSPATH'))exit;
$native=mrseo_native_service_route()&&mrseo_slug()==='client-portals';
$pl=mrseo_locale()==='pl'&&mrseo_slug()==='client-portals'&&mrseo_pl_service_route();
$lang=$native?mrseo_locale():($pl?'pl':'uk');
$contact=$native?mrseo_url('contact',mrseo_locale()):($pl?mrseo_url('contact','pl'):mrseo_url('contact','uk'));
$ui=static fn($uk,$polish)=>esc_html($native?mrseo_native_text($uk):($pl?$polish:$uk));
if($pl||$native){
 $copy=$native?mrseo_native_service_page():mrseo_pl_service_page();
 $p=array(
  'title'=>rtrim($copy['hero'][0],'.'),'highlight'=>$copy['hero'][1],'h1'=>$copy['intro'],
  'intro'=>$copy['lead'],'tag'=>$copy['kicker'],'scene'=>'portal','problems'=>$copy['problems'],
  'actions'=>$copy['process'],'result'=>$copy['outcomes'][0][1],'cta'=>$copy['example'][2],
  'faq'=>$copy['faq'],'related'=>$copy['related'],
 );
 add_action('wp_enqueue_scripts',static function(){
  $assets=get_template_directory_uri().'/assets/';
  wp_enqueue_style('mrseo-pl-portal-base',$assets.'premium-ua-interiors.css',array('mrseo-style'),'1.1.1');
  wp_enqueue_style('mrseo-pl-portal-commercial',$assets.'premium-ua-commercial.css',array('mrseo-pl-portal-base'),'1.0.0');
  wp_enqueue_style('mrseo-pl-portal-layout',$assets.'ua-dev-new-landings.css',array('mrseo-pl-portal-commercial'),'2.2.0');
  wp_enqueue_style('mrseo-pl-portal-art',$assets.'ua-dev-premium-images.css',array('mrseo-pl-portal-layout'),'1.1.0');
  if(mrseo_native_market()){mrseo_native_styles('mrseo-pl-portal-art',true);mrseo_native_enqueue_script('mrseo-'.mrseo_locale().'-portal-motion','ua-dev-premium-images.js');return;}
  mrseo_pl_attach_native_styles('mrseo-pl-portal-art');
  mrseo_pl_enqueue_native_script('mrseo-pl-portal-motion','ua-dev-premium-images.js',array('Рух вимкнено'=>'Animacja wyłączona'));
 },145);
}elseif(!mrseo_ua_dev_new_route()||!($p=mrseo_ua_dev_new_page())){
 status_header(404);include get_404_template();return;
}
require_once get_template_directory().'/inc/ua-dev-master-hero.php';
require_once get_template_directory().'/inc/ua-problem-answers.php';
$ua_dev_answers=($pl||$native)?array_column($p['problems'],2):mrseo_ua_dev_problem_answers(mrseo_slug());
$scene=$p['scene'];
$hero_accent=($pl||$native)?$p['highlight']:(mrseo_udv_master_hero_accents()[$scene]??$p['highlight']);
// Storyboard describes a real workflow, not fabricated client results.
$motion_stages=array(
 'portal'=>$native?mrseo_native_local(array('Anmeldung','Kundendaten','Status aktualisieren'),array('Connexion','Données client','Mise à jour du dossier'),array('Accesso','Dati cliente','Aggiorna lo stato'),array('Acceso','Datos del cliente','Actualizar estado'),array('Inloggen','Klantgegevens','Status bijwerken'),array('Logga in','Kunduppgifter','Uppdatera status'),array('Log ind','Kundeoplysninger','Opdatér status'),array('Kirjaudu sisään','Asiakastiedot','Päivitä tila')):($pl?array('Logowanie','Dane klienta','Aktualizacja statusu'):array('Авторизація','Дані клієнта','Оновлення статусу')),
 'parsing'=>array('Джерело даних','Зіставлення полів','Оновлення каталогу'),
 'payment'=>array('Створення платежу','Підтвердження банку','Статус замовлення'),
 'mobile'=>array('Відкрити сервіс','Виконати дію','Отримати сповіщення'),
 'shop'=>array('Вибір товару','Кошик і оплата','Статус замовлення'),
 'team'=>array('Нове завдання','Робота команди','Звіт і синхронізація'),
 'pwa'=>array('Відкрити браузер','Встановити PWA','Доступ до даних')
);
get_header();
?>
<main class="pti-page puc-page udv-page udv-page--<?php echo esc_attr($scene);?>" data-udv-route="<?php echo esc_attr(mrseo_slug());?>" id="main-content">
 <section data-ua-stage="hero" class="pti-hero psc-hero udv-hero" aria-labelledby="udv-h1">
  <div class="pti-wrap pti-hero-grid udv-hero-grid">
   <div class="pti-hero-copy udv-hero-copy">
    <nav class="pti-crumb udv-crumbs" aria-label="<?php echo $ui('Навігація','Nawigacja');?>"><a href="<?php echo esc_url(mrseo_url('',$lang));?>"><?php echo $ui('Головна','Strona główna');?></a> / <a href="<?php echo esc_url(mrseo_url('web-development',$lang));?>"><?php echo $ui('Веброзробка','Aplikacje i systemy');?></a> / <span><?php echo esc_html($p['title']);?></span></nav>
    <span class="pti-kicker udv-eyebrow"><?php echo esc_html($p['tag']);?></span>
    <h1 id="udv-h1"><?php echo esc_html($p['title']);?><em><?php echo esc_html($hero_accent);?></em></h1>
    <p class="pti-lead udv-lead"><?php echo esc_html($p['intro']);?></p>
    <div class="pti-actions udv-actions">
     <a class="pti-pill udv-cta" href="<?php echo esc_url($contact);?>"><?php echo $ui('Обговорити розробку ↗','Omów portal klienta ↗');?></a>
     <a class="pti-pill pti-secondary udv-text-cta" href="#udv-problems"><?php echo $ui('З чого почнемо ↓','Od czego zaczynamy ↓');?></a>
    </div>
    <p class="pti-footnote udv-disclaimer"><?php echo $ui('Склад робіт і технології визначаємо після аналізу задачі.','Zakres integracji i uprawnień uzgadniamy przed projektem.');?></p>
   </div>
   <div class="psc-hero-scene udv-visual-wrap" data-udv-scene="<?php echo esc_attr($scene);?>" data-udv-step="0">
    <div class="psc-hero-stage udv-visual">
     <div class="psc-stage-meta"><span><?php echo esc_html(implode(' · ',array_slice($motion_stages[$scene],0,3)));?></span><span>MRSEO / 01</span></div>
     <?php if($native)mrseo_udv_master_scene($scene,mrseo_native_local('Kundenportal mit Dokumenten und Bestellstatus.','Portail client avec documents et état des commandes.','Portale clienti con documenti e stato degli ordini.','Portal de clientes con documentos y estado de los pedidos.','Klantenportaal met documenten en bestelstatus.','Kundportal med dokument och orderstatus.','Kundeportal med dokumenter og ordrestatus.','Asiakasportaali asiakirjoille ja tilausten seurantaan.'));elseif($pl)mrseo_udv_master_scene($scene,'Panel klienta z dostępem do dokumentów i statusu zamówienia.');else mrseo_udv_master_scene($scene);?>
    </div>
    <div class="pti-scene-controls udv-scene-controls">
     <div class="pti-tabs udv-storyboard" role="group" aria-label="<?php echo $ui('Етапи процесу','Etapy procesu');?>">
      <?php foreach($motion_stages[$scene] as $step=>$title):?>
       <button type="button" class="udv-story-step<?php echo $step===0?' is-current':'';?>" data-udv-stage="<?php echo (int)$step;?>" data-udv-caption="<?php echo esc_attr($p['actions'][$step][1]);?>" aria-pressed="<?php echo $step===0?'true':'false';?>"><?php echo esc_html($title);?></button>
      <?php endforeach;?>
     </div>
     <button type="button" class="pti-pause udv-motion-toggle" aria-pressed="false"><?php echo $ui('Призупинити рух','Wstrzymaj animację');?></button>
    </div>
    <p class="pti-scene-caption udv-scene-caption" aria-live="polite"><b data-udv-index>01 / 03</b><span data-udv-caption-text><?php echo esc_html($p['actions'][0][1]);?></span></p>
    <p class="pti-footnote psc-demo-note udv-demo-note"><?php echo $ui('Ілюстрація принципу, не дані клієнтського проєкту.','Ilustracja procesu na przykładowych danych.');?></p>
   </div>
  </div>
 </section>
 <section data-ua-stage="problems" class="pti-section udv-section udv-section--problems" id="udv-problems" aria-labelledby="udv-problems-h">
  <div class="container"><div class="udv-heading"><span class="pti-kicker udv-eyebrow"><?php echo $ui('02 / ПРОБЛЕМА → РІШЕННЯ','02 / PROBLEM → ROZWIĄZANIE');?></span><h2 id="udv-problems-h"><?php echo esc_html($p['h1']);?></h2><p><?php echo $ui('Визначаємо, де саме бізнес втрачає час, дані або контроль над процесом.','Wybieramy najczęstsze sprawy i sprawdzamy, które informacje można udostępnić w portalu.');?></p></div>
   <div class="udv-illustrated-grid"><div class="udv-problem-illustration"><?php if($pl||$native)mrseo_udv_lower_art($scene,'problem',$p['problems'],true);else mrseo_udv_lower_art($scene,'problem',$p['problems']);?></div><div class="pti-grid udv-cards"><?php foreach($p['problems'] as $i=>$item):?><article class="pti-card udv-card ua-paired-row ua-paired-row--compact" data-ua-problem-pair><div class="ua-paired-problem"><span class="udv-count"><?php echo esc_html(sprintf('%02d',$i+1));?><?php echo $ui(' / ПРОБЛЕМА',' / PROBLEM');?></span><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[1]);?></p></div><div class="ua-paired-answer"><span><?php echo $ui('НАШЕ РІШЕННЯ','NASZE ROZWIĄZANIE');?></span><p><?php echo esc_html($ua_dev_answers[$i]);?></p></div></article><?php endforeach;?></div></div>
  </div>
 </section>
 <?php mrseo_ua_v2_approach(mrseo_slug());?>
 <section data-ua-stage="work" class="pti-section udv-section udv-section--solution" aria-labelledby="udv-solutions-h">
  <div class="container"><div class="udv-heading"><span class="pti-kicker udv-eyebrow"><?php echo $ui('04 / ЩО РОБИМО','04 / ZAKRES PRAC');?></span><h2 id="udv-solutions-h"><?php echo $ui('Що зробимо для вашого бізнесу','Jak zbudujemy portal');?></h2><p><?php echo $ui('Працюємо з конкретними сценаріями, доступами й перевіркою результату.','Sprawdzamy widoki klienta i pracownika na tych samych scenariuszach.');?></p></div>
   <div class="udv-illustrated-grid udv-illustrated-grid--solution"><div class="udv-steps"><?php foreach($p['actions'] as $i=>$item):?><article class="udv-step"><span class="udv-count"><?php echo esc_html(sprintf('%02d',$i+1));?></span><div><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[1]);?></p></div></article><?php endforeach;?></div><div class="udv-solution-illustration"><?php if($pl||$native)mrseo_udv_lower_art($scene,'solution',$p['actions'],true);else mrseo_udv_lower_art($scene,'solution',$p['actions']);?></div></div>
   <div data-ua-stage="result" class="udv-result"><span class="udv-eyebrow"><?php echo $ui('05 / КОНКРЕТНИЙ РЕЗУЛЬТАТ','05 / WYNIK');?></span><p><?php echo esc_html($p['result']);?></p></div>
  </div>
 </section>
 <?php mrseo_ua_v2_terms($native?mrseo_native_local('Rollen, Schnittstellen und Prüfszenarien vereinbaren wir vor der Umsetzung.','Nous convenons des rôles, des interfaces et des tests avant le développement.','Concordiamo ruoli, integrazioni e test prima dello sviluppo.','Acordamos los roles, las integraciones y las pruebas antes del desarrollo.','We spreken rollen, koppelingen en tests af voordat we gaan bouwen.','Vi kommer överens om roller, kopplingar och tester innan vi börjar bygga.','Vi aftaler roller, integrationer og tests, før vi bygger.','Sovimme rooleista, integraatioista ja testeistä ennen toteutusta.'):($pl?'Przed wdrożeniem ustalamy role, integracje i scenariusze odbioru.':'До розробки погоджуємо функції, інтеграції та критерії приймання.'));?>
 <section data-ua-stage="faq" class="pti-section udv-section udv-section--faq" aria-labelledby="udv-faq-h">
  <div class="container udv-faq-grid"><div class="udv-heading"><span class="pti-kicker udv-eyebrow"><?php echo $ui('07 / ПЕРЕД ПОЧАТКОМ','07 / PRZED WDROŻENIEM');?></span><h2 id="udv-faq-h"><?php echo $ui('Що варто знати','Najważniejsze pytania');?></h2><p><?php echo $ui('Без універсальних цін і обіцянок: обсяг залежить від ваших систем та вимог.','Zakres i wycenę ustalamy na podstawie ról, funkcji i integracji.');?></p></div><div class="udv-faq-list"><?php foreach($p['faq'] as $item):?><details><summary><?php echo esc_html($item[0]);?><span aria-hidden="true">+</span></summary><p><?php echo esc_html($item[1]);?></p></details><?php endforeach;?></div></div>
 </section>
 <section data-ua-stage="cta" class="pti-final udv-section udv-section--close" aria-labelledby="udv-close-h"><div class="container udv-close-grid"><div><span class="pti-kicker udv-eyebrow"><?php echo $ui('08 / ПЕРШИЙ КРОК','08 / PIERWSZY KROK');?></span><h2 id="udv-close-h"><?php echo $ui('Рішення має працювати. ','Co klient ma załatwić sam? ');?><em><?php echo $ui('А не просто виглядати технологічно.','Zacznijmy od najczęstszej sprawy.');?></em></h2><p><?php echo esc_html($p['cta']);?></p><a href="<?php echo esc_url($contact);?>" class="udv-cta udv-cta--light"><?php echo $ui('Обговорити проєкт ','Omów portal klienta ');?><span aria-hidden="true">↗</span></a></div><div class="udv-related"><strong><?php echo $ui('Пов’язані послуги','Powiązane usługi');?></strong><?php foreach($p['related'] as $item):?><a href="<?php echo esc_url(mrseo_url($item[0],$lang));?>"><?php echo esc_html($item[1]?:mrseo_native_service_label($item[0]));?><span aria-hidden="true">↗</span></a><?php endforeach;?><a href="<?php echo esc_url(mrseo_url('web-development',$lang));?>"><?php echo $ui('Усі напрями веброзробки ','Wszystkie usługi web developmentu ');?><span aria-hidden="true">↗</span></a></div></div></section>
</main>
<?php get_footer(); ?>
