<?php
/** The contact-data notice is deliberately limited to verified form behaviour.
 * Legal identity, providers and retention policy require owner confirmation.
 * Do not claim completed GDPR compliance from this template alone.
 */
if (!defined('ABSPATH')) exit;
function mrseo_privacy_copy($locale=null) {
    if (function_exists('mrseo_md_market') && mrseo_md_market($locale)) return mrseo_md_privacy($locale ?? mrseo_locale());
    if(function_exists('mrseo_eu_privacy_copy')){
        $new_copy=mrseo_eu_privacy_copy($locale??mrseo_locale());
        if($new_copy)return $new_copy;
    }
    static $data=null;
    if($data===null){
        $json=<<<'MRSEO_PRIVACY_TRANSLATIONS'
{
  "uk": {
    "title": "Приватність і обробка звернень",
    "desc": "Як MrSeo.tech обробляє дані, які ви добровільно надсилаєте через контактну форму.",
    "lead": "Пояснюємо, які дані отримуємо через форму та як використовуємо їх для відповіді на запит.",
    "sections": [
      [
        "Які дані надходять",
        "Ім’я, електронна пошта, адреса сайту (за бажанням) та текст повідомлення. Сервер також тимчасово використовує технічну інформацію про запит для обмеження автоматичного спаму. Якщо ввімкнено Cloudflare Turnstile, цей сервіс обробляє технічні сигнали браузера для перевірки на автоматизовані запити; текст звернення та контактні поля не передаються до Siteverify."
      ],
      [
        "Для чого це потрібно",
        "Щоб відповісти на звернення, уточнити потреби та, за запитом, обговорити можливу співпрацю. Для переддоговірного спілкування застосовується відповідна правова підстава; інші ділові звернення опрацьовуються в межах законного інтересу відповісти на них."
      ],
      [
        "Як обробляються повідомлення",
        "Заявки з форми зберігаються в закритому журналі WordPress з доступом для адміністратора. Електронна пошта використовується для сповіщень про заявки та відповідей."
      ],
      [
        "Як довго зберігаються дані",
        "Записи в закритому журналі WordPress видаляються через 90 днів. Для електронного листування та резервних копій діють окремі строки зберігання."
      ],
      [
        "Ваші права",
        "За застосовним законом ви можете вимагати доступу, виправлення, видалення, обмеження обробки або перенесення даних, заперечити проти обробки та подати скаргу до компетентного наглядового органу."
      ],
      [
        "Як зв’язатися",
        "Оператор персональних даних MrSeo.tech — Антон Володченко, фізична особа, Україна. Офіційна адреса для звернень: mrseo.com.ua@gmail.com."
      ]
    ],
    "cta": "Зв’язатися з нами",
    "label": "Приватність",
    "form": "Надсилаючи форму, ви передаєте контактні дані для відповіді. Деталі —"
  },
  "ru": {
    "title": "Конфиденциальность и обработка обращений",
    "desc": "Как MrSeo.tech обрабатывает сведения, добровольно отправленные через контактную форму.",
    "lead": "Объясняем, какие данные поступают через форму и как используются для ответа.",
    "sections": [
      [
        "Какие данные мы получаем",
        "Имя, адрес электронной почты, адрес сайта (необязательно) и текст сообщения. Сервер также временно использует техническую информацию о запросе для ограничения автоматического спама."
      ],
      [
        "Для чего они нужны",
        "Чтобы ответить на обращение, уточнить задачу и по запросу обсудить сотрудничество. Для переговоров перед заключением договора применяется соответствующее правовое основание; остальные деловые обращения рассматриваются на основании законного интереса ответить."
      ],
      [
        "Как обрабатываются сообщения",
        "Заявки из формы сохраняются в закрытом журнале WordPress с доступом для администратора. Электронная почта используется для уведомлений о заявках и ответов."
      ],
      [
        "Срок хранения",
        "Записи в закрытом журнале WordPress удаляются через 90 дней. Для электронной переписки и резервных копий действуют отдельные сроки хранения."
      ],
      [
        "Ваши права",
        "По применимому закону вы можете запросить доступ, исправление, удаление, ограничение обработки или перенос данных, возразить против обработки и подать жалобу в компетентный надзорный орган."
      ],
      [
        "Как связаться",
        "Оператор персональных данных MrSeo.tech — Антон Володченко, физическое лицо, Украина. Официальный адрес для обращений: mrseo.com.ua@gmail.com."
      ]
    ],
    "cta": "Связаться с нами",
    "label": "Конфиденциальность",
    "form": "Отправляя форму, вы передаёте контактные данные для ответа. Подробнее —"
  },
  "en": {
    "title": "Privacy information",
    "desc": "How MrSeo.tech handles the information you choose to send in a business enquiry.",
    "lead": "This notice explains how contact-form details are used to respond to business enquiries.",
    "sections": [
      [
        "Information submitted",
        "Your name, email address, optional website URL and message. The server also temporarily processes technical request information to help limit automated spam."
      ],
      [
        "Why we use it",
        "To reply to your enquiry, clarify the requirements and, where requested, discuss working together. Pre-contractual discussions may be processed as steps towards a contract; other business enquiries may rely on our legitimate interest in replying."
      ],
      [
        "How messages are handled",
        "Enquiries sent through the form are saved in a private WordPress log with administrator access. We use email to notify the operator about enquiries and to reply."
      ],
      [
        "How long information is kept",
        "Entries in the private WordPress log are deleted after 90 days. Email correspondence and backups have separate retention periods."
      ],
      [
        "Your rights",
        "Where applicable, you may request access, correction, erasure, restriction or portability of your data, object to processing and lodge a complaint with the competent supervisory authority."
      ],
      [
        "Contact for privacy questions",
        "The controller for MrSeo.tech is Anton Volodchenko (Антон Володченко), a private individual in Ukraine. The official email for privacy requests is mrseo.com.ua@gmail.com."
      ]
    ],
    "cta": "Get in touch",
    "label": "Privacy information",
    "form": "We use the details you submit to reply to your enquiry. See"
  },
  "pl": {
    "title": "Informacje o prywatności",
    "desc": "Jak MrSeo.tech przetwarza dane przesyłane dobrowolnie za pośrednictwem formularza kontaktowego.",
    "lead": "Wyjaśniamy, jak korzystamy z informacji przesłanych w zapytaniu biznesowym.",
    "sections": [
      [
        "Jakie dane otrzymujemy",
        "Imię, adres e-mail, opcjonalny adres strony internetowej oraz treść wiadomości. Serwer tymczasowo przetwarza także informacje techniczne potrzebne do ograniczania automatycznego spamu."
      ],
      [
        "W jakim celu",
        "Aby odpowiedzieć na zapytanie, ustalić potrzeby i ewentualnie omówić współpracę. Kontakt przed zawarciem umowy może opierać się na działaniach przedumownych, a inne zapytania biznesowe na prawnie uzasadnionym interesie udzielenia odpowiedzi."
      ],
      [
        "Jak przetwarzamy wiadomości",
        "Zgłoszenia z formularza zapisujemy w prywatnym rejestrze WordPress dostępnym dla administratora. Poczta elektroniczna służy do powiadamiania o zgłoszeniach i udzielania odpowiedzi."
      ],
      [
        "Jak długo przechowujemy dane",
        "Wpisy w prywatnym rejestrze WordPress usuwamy po 90 dniach. Korespondencja e-mail i kopie zapasowe mają odrębne okresy przechowywania."
      ],
      [
        "Twoje prawa",
        "Na zasadach określonych w mających zastosowanie przepisach możesz żądać dostępu do danych, ich sprostowania, usunięcia, ograniczenia przetwarzania lub przeniesienia, wnieść sprzeciw i złożyć skargę do właściwego organu nadzorczego."
      ],
      [
        "Kontakt w sprawie danych",
        "Administratorem danych MrSeo.tech jest Anton Volodchenko (Антон Володченко), osoba fizyczna w Ukrainie. Oficjalny adres do spraw ochrony danych to mrseo.com.ua@gmail.com."
      ]
    ],
    "cta": "Skontaktuj się",
    "label": "Prywatność",
    "form": "Dane z formularza wykorzystujemy do odpowiedzi. Szczegóły:"
  },
  "de": {
    "title": "Datenschutz",
    "desc": "Wie MrSeo.tech die Angaben verarbeitet, die Sie über das Kontaktformular senden.",
    "lead": "Hier erfahren Sie, wie wir die Angaben aus geschäftlichen Anfragen zur Beantwortung verwenden.",
    "sections": [
      [
        "Welche Daten eingehen",
        "Name, E-Mail-Adresse, optionaler Website-Link und Nachricht. Zur Begrenzung automatisierter Spam-Anfragen werden technische Anfragedaten kurzzeitig verarbeitet."
      ],
      [
        "Zwecke der Verarbeitung",
        "Wir beantworten Ihre Anfrage, klären Anforderungen und besprechen auf Wunsch eine Zusammenarbeit. Für vorvertragliche Maßnahmen kann die entsprechende Rechtsgrundlage gelten; die Beantwortung sonstiger geschäftlicher Anfragen kann auf einem berechtigten Interesse beruhen."
      ],
      [
        "Verarbeitung der Nachrichten",
        "Anfragen aus dem Formular werden in einem nicht öffentlichen WordPress-Protokoll gespeichert, auf das der Administrator Zugriff hat. E-Mails dienen zur Benachrichtigung über Anfragen und zur Beantwortung."
      ],
      [
        "Speicherdauer",
        "Einträge im nicht öffentlichen WordPress-Protokoll werden nach 90 Tagen gelöscht. Für die E-Mail-Korrespondenz und Sicherungskopien gelten gesonderte Aufbewahrungsfristen."
      ],
      [
        "Ihre Rechte",
        "Nach Maßgabe des geltenden Rechts können Sie Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung oder Datenübertragbarkeit verlangen, Widerspruch einlegen und sich bei der zuständigen Aufsichtsbehörde beschweren."
      ],
      [
        "Kontakt zum Datenschutz",
        "Verantwortlich für die Datenverarbeitung bei MrSeo.tech ist Anton Volodchenko (Антон Володченко), eine Privatperson in der Ukraine. Die offizielle Kontaktadresse für Datenschutzanfragen lautet mrseo.com.ua@gmail.com."
      ]
    ],
    "cta": "Kontakt aufnehmen",
    "label": "Datenschutz",
    "form": "Wir verwenden Ihre Angaben zur Beantwortung Ihrer Anfrage. Details:"
  }
}
MRSEO_PRIVACY_TRANSLATIONS;
        $data=json_decode($json,true,512,JSON_THROW_ON_ERROR);
    }
    return $data[$locale??mrseo_locale()]??$data['en'];
}
function mrseo_privacy_page_route(){
    $path=trim(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/','/');
    $lang=mrseo_locale();
    return $path===($lang==='uk'?'privacy':$lang.'/privacy');
}
function mrseo_privacy_form_notice(){
    $copy=mrseo_privacy_copy();
    echo '<p class="mrseo-privacy-notice">'.esc_html($copy['form']).' ';
    echo '<a href="'.esc_url(mrseo_url('privacy')).'">'.esc_html($copy['label']).'</a>.</p>';
}
function mrseo_privacy_footer_link(){
    $copy=mrseo_privacy_copy();
    echo '<a href="'.esc_url(mrseo_url('privacy')).'">'.esc_html($copy['label']).'</a>';
}
add_action('init',function(){
    add_rewrite_rule('^privacy/?$','index.php?mrseo_service=privacy','top');
    add_rewrite_rule('^(ru|en|pl|de)/privacy/?$','index.php?mrseo_lang=$matches[1]&mrseo_service=privacy','top');
},13);
add_filter('pre_handle_404',function($pre){
    return mrseo_privacy_page_route()?true:$pre;
},94);
add_filter('redirect_canonical',function($url){
    return mrseo_privacy_page_route()?false:$url;
},94);
add_filter('template_include',function($template){
    return mrseo_privacy_page_route()?get_template_directory().'/privacy-localized.php':$template;
},125);
add_filter('pre_get_document_title',function($title){
    return mrseo_privacy_page_route()?mrseo_privacy_copy()['title'].' | MrSeo.tech':$title;
},125);
add_action('wp_head',function(){
 if(function_exists('mrseo_ua_semantic_current')&&mrseo_ua_semantic_current())return;
    if(!mrseo_privacy_page_route())return;
    echo '<meta name="description" content="'.esc_attr(mrseo_privacy_copy()['desc']).'">'."\n";
},3);
add_action('init',function(){
    if(get_option('mrseo_privacy_routes_v1')!=='ready'){
        flush_rewrite_rules(false);
        update_option('mrseo_privacy_routes_v1','ready',false);
    }
},39);
