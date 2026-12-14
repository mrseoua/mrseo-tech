<?php
if (!defined('ABSPATH')) exit;

/** GA4 direct Google tag. Direct tag without a consent banner; storage denied. */
function mrseo_ga4_copy() {
    static $copy = null;
    if ($copy === null) {
        $copy = json_decode(<<<'MRSEO_GA4_LABELS'
{
  "uk": [
    "Аналітика сайту",
    "Google Analytics отримує технічні сигнали про відвідування без використання аналітичних cookies. Рекламне відстеження вимкнено."
  ],
  "ru": [
    "Аналитика сайта",
    "Google Analytics получает технические сигналы о посещениях без использования аналитических cookies. Рекламное отслеживание отключено."
  ],
  "en": [
    "Website analytics",
    "Google Analytics receives technical visit signals without using analytics cookies. Advertising tracking is disabled."
  ],
  "pl": [
    "Analityka witryny",
    "Google Analytics otrzymuje techniczne sygnały dotyczące wizyt bez używania analitycznych plików cookie. Śledzenie reklamowe jest wyłączone."
  ],
  "de": [
    "Website-Analyse",
    "Google Analytics erhält technische Besuchssignale ohne Analyse-Cookies. Werbetracking ist deaktiviert."
  ],
  "fr": [
    "Analyse du site",
    "Google Analytics reçoit des signaux techniques de visite sans utiliser de cookies d’analyse. Le suivi publicitaire est désactivé."
  ],
  "it": [
    "Analisi del sito",
    "Google Analytics riceve segnali tecnici sulle visite senza utilizzare cookie di analisi. Il tracciamento pubblicitario è disattivato."
  ],
  "es": [
    "Analítica web",
    "Google Analytics recibe señales técnicas de visitas sin utilizar cookies de análisis. El seguimiento publicitario está desactivado."
  ],
  "nl": [
    "Websiteanalyse",
    "Google Analytics ontvangt technische bezoeksignalen zonder analytische cookies te gebruiken. Advertentietracking is uitgeschakeld."
  ],
  "ro": [
    "Analiza site-ului",
    "Google Analytics primește semnale tehnice despre vizite fără a utiliza cookie-uri de analiză. Urmărirea publicitară este dezactivată."
  ],
  "cs": [
    "Analytika webu",
    "Google Analytics přijímá technické signály o návštěvách bez použití analytických cookies. Reklamní sledování je vypnuté."
  ],
  "pt": [
    "Análise do site",
    "O Google Analytics recebe sinais técnicos de visitas sem utilizar cookies de análise. O rastreio publicitário está desativado."
  ],
  "sv": [
    "Webbplatsanalys",
    "Google Analytics tar emot tekniska besökssignaler utan analyscookies. Annonsspårning är avstängd."
  ],
  "da": [
    "Webstedsanalyse",
    "Google Analytics modtager tekniske besøgssignaler uden at bruge analysecookies. Annoncesporing er slået fra."
  ],
  "fi": [
    "Sivustoanalytiikka",
    "Google Analytics vastaanottaa teknisiä käyntisignaaleja ilman analytiikkaevästeitä. Mainosseuranta on poistettu käytöstä."
  ],
  "hu": [
    "Weboldal-analitika",
    "A Google Analytics analitikai sütik használata nélkül kap technikai látogatási jeleket. A hirdetési követés ki van kapcsolva."
  ],
  "sk": [
    "Analytika webu",
    "Google Analytics prijíma technické signály o návštevách bez analytických súborov cookie. Reklamné sledovanie je vypnuté."
  ],
  "el": [
    "Ανάλυση ιστοτόπου",
    "Το Google Analytics λαμβάνει τεχνικά σήματα επισκέψεων χωρίς cookies ανάλυσης. Η διαφημιστική παρακολούθηση είναι απενεργοποιημένη."
  ],
  "bg": [
    "Анализ на сайта",
    "Google Analytics получава технически сигнали за посещения без аналитични бисквитки. Рекламното проследяване е изключено."
  ],
  "hr": [
    "Analitika web-stranice",
    "Google Analytics prima tehničke signale o posjetima bez analitičkih kolačića. Praćenje oglasa je isključeno."
  ],
  "md": [
    "Analiza site-ului",
    "Google Analytics primește semnale tehnice despre vizite fără a utiliza cookie-uri de analiză. Urmărirea publicitară este dezactivată."
  ],
  "md-ru": [
    "Аналитика сайта",
    "Google Analytics получает технические сигналы о посещениях без использования аналитических cookies. Рекламное отслеживание отключено."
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
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('consent','default',{analytics_storage:'denied',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
gtag('set','ads_data_redaction',true);
gtag('js',new Date());
gtag('config','G-BYZP3E7PME',{
  allow_google_signals:false,
  allow_ad_personalization_signals:false,
  page_location:location.origin+location.pathname,
  page_referrer:(function(){try{return document.referrer?new URL(document.referrer).origin+'/':'';}catch(e){return '';}})()
});
</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-BYZP3E7PME"></script>
    <?php
}, 1);
