<?php
if (!defined('ABSPATH')) exit;

/** GA4 direct Google tag. Basic consent mode: no Google request before opt-in. */
function mrseo_ga4_copy() {
    static $copy = null;
    if ($copy === null) {
        $copy = json_decode(<<<'MRSEO_GA4_LABELS'
{
  "uk": [
    "Налаштування аналітики",
    "За вашою згодою Google Analytics використовує аналітичні cookies та дані про відвідування, щоб ми могли покращувати сайт. Рекламне відстеження вимкнено. Ви можете змінити вибір у будь-який час.",
    "Дозволити аналітику",
    "Відхилити"
  ],
  "ru": [
    "Настройки аналитики",
    "С вашего согласия Google Analytics использует аналитические cookies и данные о посещениях, чтобы мы могли улучшать сайт. Рекламное отслеживание выключено. Вы можете изменить выбор в любое время.",
    "Разрешить аналитику",
    "Отклонить"
  ],
  "en": [
    "Analytics settings",
    "With your consent, Google Analytics uses analytics cookies and visit data to help us improve the website. Advertising tracking is disabled. You can change your choice at any time.",
    "Allow analytics",
    "Reject"
  ],
  "pl": [
    "Ustawienia analityki",
    "Za Twoją zgodą Google Analytics wykorzystuje analityczne pliki cookie i dane o wizytach, aby pomóc nam ulepszać stronę. Śledzenie reklamowe jest wyłączone. Możesz zmienić wybór w każdej chwili.",
    "Zezwól na analitykę",
    "Odrzuć"
  ],
  "de": [
    "Analyse-Einstellungen",
    "Mit Ihrer Einwilligung nutzt Google Analytics Analyse-Cookies und Besuchsdaten, damit wir die Website verbessern können. Werbetracking ist deaktiviert. Sie können Ihre Auswahl jederzeit ändern.",
    "Analyse erlauben",
    "Ablehnen"
  ],
  "fr": [
    "Paramètres d’analyse",
    "Avec votre consentement, Google Analytics utilise des cookies d’analyse et des données de visite pour nous aider à améliorer le site. Le suivi publicitaire est désactivé. Vous pouvez modifier votre choix à tout moment.",
    "Autoriser l’analyse",
    "Refuser"
  ],
  "it": [
    "Impostazioni di analisi",
    "Con il tuo consenso, Google Analytics utilizza cookie di analisi e dati sulle visite per aiutarci a migliorare il sito. Il tracciamento pubblicitario è disattivato. Puoi modificare la scelta in qualsiasi momento.",
    "Consenti analisi",
    "Rifiuta"
  ],
  "es": [
    "Ajustes de analítica",
    "Con tu consentimiento, Google Analytics utiliza cookies de análisis y datos de visitas para ayudarnos a mejorar el sitio. El seguimiento publicitario está desactivado. Puedes cambiar tu elección en cualquier momento.",
    "Permitir analítica",
    "Rechazar"
  ],
  "nl": [
    "Analyse-instellingen",
    "Met je toestemming gebruikt Google Analytics analytische cookies en bezoekgegevens om onze website te verbeteren. Advertentietracking is uitgeschakeld. Je kunt je keuze op elk moment wijzigen.",
    "Analyse toestaan",
    "Weigeren"
  ],
  "ro": [
    "Setări de analiză",
    "Cu acordul tău, Google Analytics utilizează cookie-uri de analiză și date despre vizite pentru a ne ajuta să îmbunătățim site-ul. Urmărirea publicitară este dezactivată. Îți poți modifica alegerea oricând.",
    "Permite analiza",
    "Refuză"
  ],
  "cs": [
    "Nastavení analytiky",
    "S vaším souhlasem používá Google Analytics analytické cookies a údaje o návštěvách, které nám pomáhají zlepšovat web. Sledování pro reklamu je vypnuté. Svou volbu můžete kdykoli změnit.",
    "Povolit analytiku",
    "Odmítnout"
  ],
  "pt": [
    "Definições de análise",
    "Com o seu consentimento, o Google Analytics utiliza cookies de análise e dados de visitas para nos ajudar a melhorar o site. O rastreio publicitário está desativado. Pode alterar a sua escolha a qualquer momento.",
    "Permitir análise",
    "Recusar"
  ],
  "sv": [
    "Analysinställningar",
    "Med ditt samtycke använder Google Analytics analyscookies och besöksdata för att hjälpa oss att förbättra webbplatsen. Annonsspårning är avstängd. Du kan ändra ditt val när som helst.",
    "Tillåt analys",
    "Avvisa"
  ],
  "da": [
    "Analyseindstillinger",
    "Med dit samtykke bruger Google Analytics analysecookies og besøgsdata til at hjælpe os med at forbedre hjemmesiden. Annoncesporing er slået fra. Du kan ændre dit valg når som helst.",
    "Tillad analyse",
    "Afvis"
  ],
  "fi": [
    "Analytiikka-asetukset",
    "Suostumuksellasi Google Analytics käyttää analytiikkaevästeitä ja käyntitietoja verkkosivuston parantamiseen. Mainosseuranta on poistettu käytöstä. Voit muuttaa valintaasi milloin tahansa.",
    "Salli analytiikka",
    "Hylkää"
  ],
  "hu": [
    "Analitikai beállítások",
    "Hozzájárulásoddal a Google Analytics analitikai sütiket és látogatási adatokat használ a weboldal fejlesztéséhez. A hirdetési követés ki van kapcsolva. Bármikor módosíthatod a döntésedet.",
    "Analitika engedélyezése",
    "Elutasítás"
  ],
  "sk": [
    "Nastavenia analytiky",
    "S vaším súhlasom používa Google Analytics analytické súbory cookie a údaje o návštevách, aby nám pomohol zlepšovať web. Reklamné sledovanie je vypnuté. Svoj výber môžete kedykoľvek zmeniť.",
    "Povoliť analytiku",
    "Odmietnuť"
  ],
  "el": [
    "Ρυθμίσεις αναλυτικών στοιχείων",
    "Με τη συγκατάθεσή σας, το Google Analytics χρησιμοποιεί cookies ανάλυσης και δεδομένα επισκέψεων για τη βελτίωση του ιστοτόπου. Η διαφημιστική παρακολούθηση είναι απενεργοποιημένη. Μπορείτε να αλλάξετε την επιλογή σας ανά πάσα στιγμή.",
    "Αποδοχή ανάλυσης",
    "Απόρριψη"
  ],
  "bg": [
    "Настройки за анализ",
    "С ваше съгласие Google Analytics използва аналитични бисквитки и данни за посещенията, за да подобряваме сайта. Рекламното проследяване е изключено. Можете да промените избора си по всяко време.",
    "Разрешаване на анализа",
    "Отказ"
  ],
  "hr": [
    "Postavke analitike",
    "Uz vaš pristanak Google Analytics koristi analitičke kolačiće i podatke o posjetima kako bismo poboljšali web-stranicu. Praćenje oglasa je isključeno. Svoj izbor možete promijeniti u bilo kojem trenutku.",
    "Dopusti analitiku",
    "Odbij"
  ],
  "md": [
    "Setări de analiză",
    "Cu acordul tău, Google Analytics utilizează cookie-uri de analiză și date despre vizite pentru a ne ajuta să îmbunătățim site-ul. Urmărirea publicitară este dezactivată. Îți poți modifica alegerea oricând.",
    "Permite analiza",
    "Refuză"
  ],
  "md-ru": [
    "Настройки аналитики",
    "С вашего согласия Google Analytics использует аналитические cookies и данные о посещениях, чтобы мы могли улучшать сайт. Рекламное отслеживание выключено. Вы можете изменить выбор в любое время.",
    "Разрешить аналитику",
    "Отклонить"
  ]
}
MRSEO_GA4_LABELS
        , true);
    }
    return $copy[mrseo_locale()] ?? $copy['en'];
}
function mrseo_ga4_eligible() {
    if (is_admin() || is_user_logged_in() || is_preview() || is_404() || is_feed() || is_search()
        || !in_array($_SERVER['REQUEST_METHOD'] ?? '', array('GET','HEAD'), true)
        || mrseo_private_concept_route() || isset($_GET['receipt']) || isset($_GET['message_status'])) return false;
    return (bool) mrseo_i18n_current_entry();
}
add_action('wp_head', function () {
    if (!mrseo_ga4_eligible()) return;
    ?>
<script id="mrseo-ga4-bootstrap">
(function(){
  'use strict';
  var id='G-BYZP3E7PME', key='mrseo_ga4_consent_v1', ttl=180*86400000, loaded=false;
  var disabled='ga-disable-'+id;
  window.dataLayer=window.dataLayer||[];
  window.gtag=window.gtag||function(){window.dataLayer.push(arguments);};
  var gtag=window.gtag;
  window[disabled]=true;
  var denied={ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied'};
  gtag('consent','default',denied);
  function read(){
    try {
      var value=JSON.parse(localStorage.getItem(key)||'null');
      if(value && value.until>Date.now() && (value.choice==='allow'||value.choice==='reject')) return value.choice;
    } catch(e){}
    return '';
  }
  function clearCookies(){
    document.cookie.split(';').forEach(function(cookie){
      var name=cookie.split('=')[0].trim();
      if(!/^(_ga($|_)|_gid$|_gat($|_))/.test(name)) return;
      ['', '; Domain='+location.hostname, '; Domain=.mrseo.tech'].forEach(function(domain){
        document.cookie=name+'=; Max-Age=0; Path=/; Secure; SameSite=Lax'+domain;
      });
    });
  }
  function start(){
    if(loaded)return;
    loaded=true;
    window[disabled]=false;
    gtag('consent','update',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'granted'});
    gtag('js',new Date());
    var ref='';
    try { if(document.referrer)ref=new URL(document.referrer).origin+'/'; } catch(e){}
    gtag('config',id,{allow_google_signals:false,allow_ad_personalization_signals:false,
      cookie_expires:15552000,cookie_update:false,page_location:location.origin+location.pathname,page_referrer:ref});
    var script=document.createElement('script');
    script.async=true;
    script.src='https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(id);
    document.head.appendChild(script);
  }
  function reject(){
    window[disabled]=true;
    clearCookies();
    if(loaded){gtag('consent','update',denied);location.reload();}
  }
  var choice=read();
  if(choice==='allow')start(); else clearCookies();
  document.addEventListener('DOMContentLoaded',function(){
    var panel=document.getElementById('mrseo-ga4-panel'),open=document.getElementById('mrseo-ga4-settings');
    if(!panel||!open)return;
    function show(visible){panel.hidden=!visible;open.setAttribute('aria-expanded',visible?'true':'false');}
    function save(value){
      choice=value;
      try {localStorage.setItem(key,JSON.stringify({choice:value,until:Date.now()+ttl}));}
      catch(e){if(value==='reject'&&loaded){window[disabled]=true;clearCookies();location.reload();return;}}
      show(false);
      if(value==='allow')start();else reject();
    }
    open.hidden=false;
    show(!choice);
    open.addEventListener('click',function(){show(panel.hidden);});
    panel.querySelector('[data-mrseo-ga4-allow]').addEventListener('click',function(){save('allow');open.focus({preventScroll:true});});
    panel.querySelector('[data-mrseo-ga4-reject]').addEventListener('click',function(){save('reject');open.focus({preventScroll:true});});
    window.addEventListener('storage',function(e){if(e.key===key&&read()!=='allow'&&loaded)reject();});
  });
})();
</script>
<style id="mrseo-ga4-styles">
#mrseo-ga4-panel[hidden],#mrseo-ga4-settings[hidden]{display:none!important}
#mrseo-ga4-panel{position:fixed;z-index:10000;bottom:12px;left:12px;width:min(440px,calc(100% - 24px));box-sizing:border-box;background:#f7f5f0;color:#252725;border:1px solid #c8c4b9;border-radius:10px;padding:16px;box-shadow:0 4px 24px #0002;font:14px/1.5 system-ui,sans-serif;overflow-wrap:anywhere;max-height:calc(100vh - 24px);overflow:auto}
#mrseo-ga4-panel p{margin:8px 0 12px;color:inherit;font:inherit}
#mrseo-ga4-panel a{color:inherit;text-decoration:underline}
#mrseo-ga4-panel .mrseo-ga4-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px}
#mrseo-ga4-panel button{flex:1 1 130px;min-height:44px;background:#fff;color:#252725;border:1px solid #777;border-radius:6px;font:inherit;font-weight:600;padding:8px;cursor:pointer}
#mrseo-ga4-settings{display:block;margin:0 auto;padding:9px 14px;border:0;text-decoration:underline;background:#f7f5f0;color:#252725;font:14px/1.5 system-ui,sans-serif;cursor:pointer}
#mrseo-ga4-panel button:focus-visible,#mrseo-ga4-settings:focus-visible{outline:2px solid #914438;outline-offset:3px}
</style>
    <?php
}, 1);
add_action('wp_footer', function () {
    if (!mrseo_ga4_eligible()) return;
    $copy=mrseo_ga4_copy();
    ?>
<button type="button" id="mrseo-ga4-settings" aria-controls="mrseo-ga4-panel" aria-expanded="false" hidden><?php echo esc_html($copy[0]); ?></button>
<aside id="mrseo-ga4-panel" aria-label="<?php echo esc_attr($copy[0]); ?>" hidden>
<strong><?php echo esc_html($copy[0]); ?></strong>
<p><?php echo esc_html($copy[1]); ?></p>
<a href="<?php echo esc_url(mrseo_url('privacy')); ?>"><?php echo esc_html(mrseo_privacy_copy()['label']); ?></a>
<div class="mrseo-ga4-actions">
<button type="button" data-mrseo-ga4-reject><?php echo esc_html($copy[3]); ?></button>
<button type="button" data-mrseo-ga4-allow><?php echo esc_html($copy[2]); ?></button>
</div>
</aside>
    <?php
}, 100);
