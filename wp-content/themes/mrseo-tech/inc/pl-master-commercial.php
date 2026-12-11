<?php
if(!defined('ABSPATH'))exit;
/** Polish data adapter for the actual Ukrainian commercial renderer.
 * Opt in only to mapped specialist routes; do not reuse a market-specific UK template. */
function mrseo_pl_master_references(){return json_decode(<<<'MRSEO_PL_JSON'
{
  "catalog-automation": "catalog-automation",
  "store-conversion": "store-conversion",
  "store-migration": "store-migration",
  "landing-pages": "landing-pages",
  "corporate-websites": "corporate-websites",
  "website-redesign": "website-redesign",
  "opieka-wordpress": "website-maintenance",
  "website-speed-security": "website-speed-security",
  "api-integrations": "api-integrations",
  "web-applications": "web-applications",
  "audyt-google-ads": "google-ads-audit",
  "problemy-merchant-center": "merchant-center",
  "local-google-ads": "local-google-ads",
  "google-shopping": "google-shopping",
  "tworzenie-sklepow-internetowych": "online-store-development",
  "sklepy-woocommerce-shopify": "online-store-development",
  "tworzenie-stron-internetowych": "service-websites",
  "service-websites": "local-business-websites",
  "analytics": "analytics",
  "ga4-conversions": "ga4-conversions",
  "crm-development": "crm-development",
  "business-automation": "business-automation",
  "ai-agents": "ai-agents",
  "chatbot-development": "chatbot-development",
  "business-dashboards": "business-dashboards"
}
MRSEO_PL_JSON
,true,512,JSON_THROW_ON_ERROR);}
function mrseo_pl_master_route(){return mrseo_locale()==='pl'&&mrseo_pl_service_route()&&isset(mrseo_pl_master_references()[mrseo_slug()]);}
function mrseo_pl_master_labels(){static $map=null;return $map??($map=json_decode(<<<'MRSEO_PL_JSON'
{
  "Постачальник": "Dostawca",
  "Обробка": "Przetwarzanie",
  "Зіставлення": "Dopasowanie",
  "Каталог": "Katalog",
  "ІМПОРТ · НОРМАЛІЗАЦІЯ · ОНОВЛЕННЯ": "IMPORT · PORZĄDKOWANIE · AKTUALIZACJA",
  "Ручний імпорт": "Ręczny import",
  "Дублікати": "Duplikaty",
  "Залишки": "Stany",
  "Дані": "Dane",
  "Синхронізація товарів": "Synchronizacja produktów",
  "Актуальний SKU": "Aktualny SKU",
  "Вибір товару": "Wybór produktu",
  "Каталог і картка": "Katalog i karta",
  "Кошик": "Koszyk",
  "Доставка · Умови": "Dostawa · Warunki",
  "Замовлення": "Zamówienie",
  "УСУВАЄМО ПЕРЕШКОДИ ДО КУПІВЛІ": "USUWAMY BARIERY ZAKUPU",
  "Картка товару": "Karta produktu",
  "Фільтри": "Filtry",
  "Оплата": "Płatność",
  "Перевірка шляху": "Kontrola ścieżki",
  "Вибір": "Wybór",
  "Оформлення": "Finalizacja",
  "Старий магазин": "Stary sklep",
  "Новий магазин": "Nowy sklep",
  "Карта URL": "Mapa URL",
  "ДАНІ · АДРЕСИ · ПЕРЕВІРКА": "DANE · ADRESY · KONTROLA",
  "Платформа": "Platforma",
  "Карта міграції": "Mapa migracji",
  "Експорт": "Eksport",
  "Перенесення": "Migracja",
  "Перевірка": "Test",
  "Оголошення": "Reklama",
  "Посадкова сторінка": "Landing page",
  "Одна пропозиція": "Jedna oferta",
  "Умови · Довіра": "Warunki · Zaufanie",
  "Залишити заявку": "Wyślij zapytanie",
  "ОГОЛОШЕННЯ → ПРОПОЗИЦІЯ → ЗАЯВКА": "REKLAMA → OFERTA → ZAPYTANIE",
  "Зайві блоки": "Zbędne sekcje",
  "Пропозиція": "Oferta",
  "Форма": "Formularz",
  "Сценарій лендінгу": "Scenariusz strony",
  "Заявка": "Zapytanie",
  "Підтвердження заявки": "Potwierdzenie",
  "Компанія": "Firma",
  "Послуги": "Usługi",
  "Проєкти": "Projekty",
  "Контакти": "Kontakt",
  "Керування": "Zarządzanie",
  "Напрями": "Obszary",
  "Докази": "Dowody",
  "Архітектура сайту": "Struktura strony",
  "Контент": "Treść",
  "Зручне керування": "Łatwa edycja",
  "До": "Przed",
  "Після": "Po",
  "Звернутися": "Kontakt",
  "URL збережено": "URL zachowane",
  "Старий вигляд": "Stary wygląd",
  "Мобільний": "Telefon",
  "Оновлення без втрат": "Zmiana bez strat",
  "Погоджений дизайн": "Uzgodniony projekt",
  "Копія": "Kopia",
  "Оновлення": "Aktualizacja",
  "Реліз": "Wdrożenie",
  "КОПІЯ · ОНОВЛЕННЯ · КОНТРОЛЬ": "KOPIA · AKTUALIZACJA · TEST",
  "Помилки": "Błędy",
  "Контроль": "Kontrola",
  "Зміни": "Zmiany",
  "Безпечний реліз": "Bezpieczne wdrożenie",
  "Стабільний сайт": "Stabilna strona",
  "Завантаження ресурсів": "Ładowanie zasobów",
  "ШВИДКІСТЬ · БЕЗПЕКА · ДОСТУПНІСТЬ": "SZYBKOŚĆ · BEZPIECZEŃSTWO · DOSTĘPNOŚĆ",
  "Завантаження": "Ładowanie",
  "Захист": "Ochrona",
  "Доступність": "Dostępność",
  "Перевірка ресурсів": "Kontrola zasobów",
  "Швидкість": "Szybkość",
  "Безпека": "Bezpieczeństwo",
  "Перевірений сайт": "Sprawdzona strona",
  "Сайт": "Strona",
  "Запит": "Żądanie",
  "ЗАПИТ ↔ ВІДПОВІДЬ · КОНТРОЛЬ ПОМИЛОК": "ŻĄDANIE ↔ ODPOWIEDŹ · KONTROLA BŁĘDÓW",
  "Ручний обмін": "Ręczna wymiana",
  "Статуси": "Statusy",
  "Контракт обміну": "Zasady wymiany",
  "Передача": "Przesyłanie",
  "Відповідь": "Odpowiedź",
  "Синхронізовані дані": "Zgodne dane",
  "Вебзастосунок": "Aplikacja webowa",
  "Профіль": "Profil",
  "Задачі": "Zadania",
  "Нові": "Nowe",
  "В роботі": "W toku",
  "Готові": "Gotowe",
  "РОЛІ · СЦЕНАРІЇ · РОБОЧИЙ ПРОЦЕС": "ROLE · SCENARIUSZE · PROCES",
  "Ручні процеси": "Ręczne procesy",
  "Ролі": "Role",
  "Масштаб": "Skala",
  "Прототип": "Prototyp",
  "Робочий сценарій": "Proces pracy",
  "Готовий модуль": "Gotowy moduł",
  "Автоматизація каталогу": "Automatyzacja katalogu",
  "Шлях покупця": "Ścieżka klienta",
  "Перенесення магазину": "Migracja sklepu",
  "Лендінг для реклами": "Landing page",
  "Корпоративна структура": "Struktura firmy",
  "Редизайн сайту": "Redesign strony",
  "Підтримка сайту": "Opieka nad stroną",
  "Швидкість і захист": "Szybkość i ochrona",
  "Обмін між системами": "Wymiana danych",
  "Аудит Google Ads": "Audyt Google Ads",
  "Кампанії": "Kampanie",
  "Пріоритет": "Priorytet",
  "Звіт": "Raport",
  "ВИТРАТИ · КОНВЕРСІЇ · РІШЕННЯ": "KOSZTY · KONWERSJE · DECYZJE",
  "Витрати": "Koszty",
  "Ризик змін": "Ryzyko zmian",
  "Конверсії": "Konwersje",
  "План": "Plan",
  "План аудиту реклами": "Plan audytu reklam",
  "Звіт і пріоритет": "Raport i priorytet",
  "ФІД": "FEED",
  "Ціна": "Cena",
  "Наявність": "Dostępność",
  "Назва": "Nazwa",
  "ПЕРЕВІРКА ЯКОСТІ ТОВАРНИХ ДАНИХ": "KONTROLA DANYCH PRODUKTÓW",
  "Атрибути": "Atrybuty",
  "Усунення відхилень": "Korekta odrzuceń",
  "Фід": "Feed",
  "Товари": "Produkty",
  "Перевірений фід": "Sprawdzony feed",
  "Перевірка акаунта": "Kontrola konta",
  "Діагностика Merchant": "Diagnostyka Merchant"
}
MRSEO_PL_JSON
,true,512,JSON_THROW_ON_ERROR));}
function mrseo_pl_master_art($id){
 mrseo_pl_render_art('mrseo_puc_art',$id);
}
function mrseo_pl_render_art($renderer,$id,$overrides=array()){
 ob_start();
 $renderer($id);
 $svg=ob_get_clean();
 $labels=$overrides+(mrseo_native_market()?mrseo_native_labels():mrseo_pl_master_labels()+mrseo_pl_additional_art_labels());
 $svg=preg_replace_callback('~<text\b([^>]*)>(.*?)</text>~su',static function($match)use($labels){
  return '<text'.$match[1].'>'.esc_html($labels[$match[2]]??html_entity_decode($match[2],ENT_QUOTES,'UTF-8')).'</text>';
 },$svg);
 // Bulgarian uses Cyrillic; reject foreign Ukrainian/Russian letters instead.
 $foreign_pattern=match(mrseo_locale()){
  'bg'=>'~[іїєґІЇЄҐыэёЫЭЁ]~u',
  'md-ru'=>'~[іїєґІЇЄҐ]~u',
  default=>'~\p{Cyrillic}~u',
 };
 if(!$svg||preg_match($foreign_pattern,$svg)){error_log('PL native art translation incomplete: '.$id);return;}
 echo $svg;
}
function mrseo_pl_master_copy($slug,$art){
 $p=mrseo_pl_service_page($slug);if(!$p)return null;
 $approach=json_decode(<<<'MRSEO_PL_JSON'
{
  "catalog-automation": [
    "Najpierw reguły danych.",
    "Potem synchronizacja.",
    "Ustalamy źródło cen, stanów i identyfikatorów produktów, aby nie nadpisywać poprawnych danych."
  ],
  "store-conversion": [
    "Najpierw przeszkoda.",
    "Potem zmiana.",
    "Wybieramy miejsca, w których klienci rezygnują z zakupu. Nie przebudowujemy całego sklepu bez uzasadnienia."
  ],
  "store-migration": [
    "Zachowaj to, co działa.",
    "Przenieś potrzebne dane.",
    "Przed migracją ustalamy zakres danych i mapę adresów oraz sposób weryfikacji zamówień po przełączeniu."
  ],
  "landing-pages": [
    "Jedna oferta.",
    "Jeden następny krok.",
    "Dopasowujemy stronę do zapytania i reklamy, z których przychodzi klient."
  ],
  "corporate-websites": [
    "Pokaż kompetencje.",
    "Ułatw wybór usług.",
    "Porządkujemy strukturę firmy tak, aby odbiorca mógł znaleźć właściwy dział i skontaktować się z nim."
  ],
  "website-redesign": [
    "Zmieniamy to, co przeszkadza.",
    "Zachowujemy wartościowe adresy.",
    "Przed zmianą wyglądu identyfikujemy strony, które przynoszą ruch i zapytania."
  ],
  "opieka-wordpress": [
    "Najpierw kopia.",
    "Potem kontrolowane zmiany.",
    "Zakres opieki wynika ze stanu konkretnej instalacji, a nie z obietnicy bezawaryjności."
  ],
  "website-speed-security": [
    "Mierzymy przyczynę.",
    "Nie zgadujemy.",
    "Rozdzielamy problemy hostingu, skryptów i konfiguracji oraz sprawdzamy efekt uzgodnionych zmian."
  ],
  "api-integrations": [
    "Ustalamy zasady wymiany.",
    "Obsługujemy błędy.",
    "Opisujemy format danych, uprawnienia i reakcję systemu na brak odpowiedzi przed wdrożeniem."
  ],
  "web-applications": [
    "Najpierw zadanie.",
    "Potem aplikacja.",
    "Projektujemy role i scenariusze pracy pod rzeczywiste potrzeby użytkowników."
  ],
  "audyt-google-ads": [
    "Najpierw fakty.",
    "Potem decyzja.",
    "Oddzielamy błędy pomiaru od problemów kampanii i wskazujemy kolejność działań."
  ],
  "problemy-merchant-center": [
    "Najpierw przyczyna.",
    "Potem poprawki.",
    "Weryfikujemy komunikaty Google i faktyczną zgodność sklepu z wymaganiami."
  ]
}
MRSEO_PL_JSON
,true,512,JSON_THROW_ON_ERROR)[$slug]??mrseo_pl_service_approach($slug);
 $parent=match($slug){
  'audyt-google-ads','problemy-merchant-center','local-google-ads','google-shopping'=>'google-ads',
  'catalog-automation','store-conversion','store-migration','sklepy-woocommerce-shopify'=>'tworzenie-sklepow-internetowych',
  'service-websites','landing-pages','corporate-websites','website-redesign','opieka-wordpress','website-speed-security'=>'tworzenie-stron-internetowych',
  'ga4-conversions','business-dashboards'=>'analytics',
  'tworzenie-sklepow-internetowych','tworzenie-stron-internetowych','analytics'=>null,
  default=>'web-development',
 };
 $group=match($parent){
  'google-ads'=>'Google Ads',
  'tworzenie-sklepow-internetowych'=>'Sklepy internetowe',
  'tworzenie-stron-internetowych'=>'Strony internetowe',
  'analytics'=>'Analityka internetowa',
  null=>$p['kicker'],
  default=>'Aplikacje i integracje',
 };
 $labels=mrseo_pl_master_labels()+mrseo_pl_additional_art_labels();
 $work=$p['process'];if(count($work)===4){$work[2][1].=' '.$work[3][0].': '.$work[3][1];array_pop($work);}
 $result=$p['outcomes'][0][1];
 return array('title'=>explode(' | ',$p['title'])[0],'group'=>$group,'parent'=>$parent,'kicker'=>$p['kicker'],'headline'=>$p['hero'],'lead'=>$p['lead'],'button'=>$p['cta'],'foot'=>$p['risk'],'label'=>$labels[$art['label']]??$p['kicker'],'tabs'=>array_map(static function($v,$i)use($p,$labels){return array($labels[$v]??$v,$p['process'][$i][1]);},$art['phases'],array_keys($art['phases'])),'pains'=>$p['problems'],'problemHeading'=>$p['intro'],'problemLead'=>$p['introText'],'benefits'=>$work,'sectionTitle'=>'Co dokładnie <em>zrobimy?</em>','resultTitle'=>'Co otrzymuje Twoja firma','result'=>$result,'faq'=>$p['faq'],'faqHeading'=>'Najważniejsze pytania.','ctaTitle'=>$p['cta'].'.','ctaLead'=>$p['example'][1].' '.$p['example'][2],'related'=>$p['related'],'approach'=>array('heading'=>array_slice($approach,0,2),'body'=>$approach[2]),'plan'=>mrseo_pl_commercial_plan($slug));
}
