<?php
if (!defined('ABSPATH')) exit;

/** GA4 direct Google tag. Direct standard GA4 measurement; advertising storage and signals disabled. */
function mrseo_ga4_copy() {
    static $copy = null;
    if ($copy === null) {
        $copy = json_decode(<<<'MRSEO_GA4_LABELS'
{
  "uk": [
    "Аналітика сайту",
    "Google Analytics використовує аналітичні cookies та дані про відвідування для вимірювання аудиторії й покращення сайту. Рекламне відстеження вимкнено."
  ],
  "ru": [
    "Аналитика сайта",
    "Google Analytics использует аналитические cookies и данные о посещениях для измерения аудитории и улучшения сайта. Рекламное отслеживание отключено."
  ],
  "en": [
    "Website analytics",
    "Google Analytics uses analytics cookies and visit data to measure website audiences and improve the site. Advertising tracking is disabled."
  ],
  "pl": [
    "Analityka witryny",
    "Google Analytics wykorzystuje analityczne pliki cookie i dane o wizytach do pomiaru odbiorców i ulepszania witryny. Śledzenie reklamowe jest wyłączone."
  ],
  "de": [
    "Website-Analyse",
    "Google Analytics verwendet Analyse-Cookies und Besuchsdaten zur Reichweitenmessung und Verbesserung der Website. Werbetracking ist deaktiviert."
  ],
  "fr": [
    "Analyse du site",
    "Google Analytics utilise des cookies d’analyse et des données de visite pour mesurer l’audience et améliorer le site. Le suivi publicitaire est désactivé."
  ],
  "it": [
    "Analisi del sito",
    "Google Analytics utilizza cookie di analisi e dati sulle visite per misurare il pubblico e migliorare il sito. Il tracciamento pubblicitario è disattivato."
  ],
  "es": [
    "Analítica web",
    "Google Analytics utiliza cookies de análisis y datos de visitas para medir la audiencia y mejorar el sitio. El seguimiento publicitario está desactivado."
  ],
  "nl": [
    "Websiteanalyse",
    "Google Analytics gebruikt analytische cookies en bezoekgegevens om het bereik te meten en de website te verbeteren. Advertentietracking is uitgeschakeld."
  ],
  "ro": [
    "Analiza site-ului",
    "Google Analytics utilizează cookie-uri de analiză și date despre vizite pentru a măsura audiența și a îmbunătăți site-ul. Urmărirea publicitară este dezactivată."
  ],
  "cs": [
    "Analytika webu",
    "Google Analytics používá analytické cookies a údaje o návštěvách k měření návštěvnosti a zlepšování webu. Sledování pro reklamu je vypnuté."
  ],
  "pt": [
    "Análise do site",
    "O Google Analytics utiliza cookies de análise e dados de visitas para medir a audiência e melhorar o site. O rastreio publicitário está desativado."
  ],
  "sv": [
    "Webbplatsanalys",
    "Google Analytics använder analyscookies och besöksdata för att mäta publiken och förbättra webbplatsen. Annonsspårning är avstängd."
  ],
  "da": [
    "Webstedsanalyse",
    "Google Analytics bruger analysecookies og besøgsdata til at måle publikum og forbedre hjemmesiden. Annoncesporing er slået fra."
  ],
  "fi": [
    "Sivustoanalytiikka",
    "Google Analytics käyttää analytiikkaevästeitä ja käyntitietoja yleisön mittaamiseen ja sivuston parantamiseen. Mainosseuranta on poistettu käytöstä."
  ],
  "hu": [
    "Weboldal-analitika",
    "A Google Analytics analitikai sütiket és látogatási adatokat használ a közönség mérésére és a weboldal fejlesztésére. A hirdetési követés ki van kapcsolva."
  ],
  "sk": [
    "Analytika webu",
    "Google Analytics používa analytické súbory cookie a údaje o návštevách na meranie návštevnosti a zlepšovanie webu. Reklamné sledovanie je vypnuté."
  ],
  "el": [
    "Ανάλυση ιστοτόπου",
    "Το Google Analytics χρησιμοποιεί cookies ανάλυσης και δεδομένα επισκέψεων για τη μέτρηση του κοινού και τη βελτίωση του ιστοτόπου. Η διαφημιστική παρακολούθηση είναι απενεργοποιημένη."
  ],
  "bg": [
    "Анализ на сайта",
    "Google Analytics използва аналитични бисквитки и данни за посещенията за измерване на аудиторията и подобряване на сайта. Рекламното проследяване е изключено."
  ],
  "hr": [
    "Analitika web-stranice",
    "Google Analytics koristi analitičke kolačiće i podatke o posjetima za mjerenje publike i poboljšanje web-stranice. Praćenje oglasa je isključeno."
  ],
  "md": [
    "Analiza site-ului",
    "Google Analytics utilizează cookie-uri de analiză și date despre vizite pentru a măsura audiența și a îmbunătăți site-ul. Urmărirea publicitară este dezactivată."
  ],
  "md-ru": [
    "Аналитика сайта",
    "Google Analytics использует аналитические cookies и данные о посещениях для измерения аудитории и улучшения сайта. Рекламное отслеживание отключено."
  ]
}
MRSEO_GA4_LABELS
        , true);
    }
    return $copy[mrseo_locale()] ?? $copy['en'];
}
function mrseo_ga4_eligible() {
    // Never send staging, CI, hosting aliases or our automated browser visits to GA4.
    if (strtolower($_SERVER['HTTP_HOST'] ?? '') !== 'mrseo.tech'
        || strtolower((string) wp_parse_url(home_url('/'), PHP_URL_HOST)) !== 'mrseo.tech'
        || wp_get_environment_type() !== 'production'
        || preg_match('/HeadlessChrome|Playwright|Puppeteer|MRSEO[-_ ](?:QA|CI|Test)/i', $_SERVER['HTTP_USER_AGENT'] ?? '')) return false;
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
if (location.origin !== 'https://mrseo.tech' || navigator.webdriver === true) return;
window.dataLayer = window.dataLayer || [];
window.gtag = window.gtag || function(){window.dataLayer.push(arguments);};
var gtag=window.gtag;
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
gtag('set','ads_data_redaction',true);
gtag('js',new Date());
gtag('config','G-BYZP3E7PME',{
  allow_google_signals:false,
  allow_ad_personalization_signals:false,
  page_location:location.origin+location.pathname,
  page_referrer:(function(){try{return document.referrer?new URL(document.referrer).origin+'/':'';}catch(e){return '';}})()
});
var loader=document.createElement('script');
loader.async=true;
loader.src='https://www.googletagmanager.com/gtag/js?id=G-BYZP3E7PME';
document.head.appendChild(loader);
})();
</script>
    <?php
}, 1);
