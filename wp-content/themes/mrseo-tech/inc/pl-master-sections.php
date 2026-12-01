<?php
if(!defined('ABSPATH'))exit;

/** Polish copy and assets for the Ukrainian page components. */
function mrseo_pl_service_approach($slug){
 return match($slug){
  'seo'=>array('Zaczynamy od pytań klientów.','Każde ma prowadzić do właściwej oferty.','Pracujemy nad konkretnymi stronami i sprawdzamy po zmianach, czy Google pokazuje je na uzgodnione zapytania.'),
  'ecommerce-seo'=>array('Rozwijamy kategorie,','których szukają kupujący.','Sprawdzamy, gdzie filtr zasługuje na własną stronę i gdzie tylko tworzy dodatkowy adres.'),
  'local-seo'=>array('Zaczynamy w miejscu,','w którym faktycznie działasz.','Łączymy profil firmy, strony usług i pomiar kontaktu, uwzględniając realny obszar obsługi.'),
  'service-business-seo'=>array('Jedna usługa, jeden cel.','Klient musi wiedzieć, jak się zgłosić.','Mapujemy zapytania do oferty i sprawdzamy po zmianach ścieżkę kontaktu w telefonie.'),
  'international-seo'=>array('Każdy rynek ma własne zapytania.','Każdy język ma własne adresy.','Ustalamy, które podstrony są odpowiednikami, i sprawdzamy ich canonical oraz wzajemne odnośniki językowe.'),
  'seo-audit'=>array('Każda uwaga ma dowód.','Każde zalecenie ma priorytet.','Do problemu dołączamy adres, instrukcję sprawdzenia i warunek odbioru poprawki.'),
  'analytics'=>array('Najpierw wspólne definicje.','Potem jeden raport.','Porównujemy konkretne transakcje i ustalamy, co każde narzędzie zlicza i kiedy.'),
  'ga4-conversions'=>array('Testujemy prawdziwe działania.','Sprawdzamy, co zapisało GA4.','Osobno testujemy poprawne wysłanie i błąd, unikalny zakup i przeładowanie potwierdzenia.'),
  'crm-development'=>array('Zaczynamy od jednego procesu.','Sprawdzamy go z zespołem.','Ustalamy role, dane i etapy na przykładzie realnego zgłoszenia, potem uzgadniamy kolejne moduły.'),
  'tworzenie-sklepow-internetowych'=>array('Najpierw ścieżka zamówienia.','Potem dobór platformy.','Ustalamy, jak klient znajdzie towar, zapłaci i wybierze dostawę oraz gdzie zamówienie trafi do obsługi.'),
  'sklepy-woocommerce-shopify'=>array('Wybór platformy wynika z potrzeb.','Koszyk sprawdzamy na zamówieniu.','Porównujemy wymagania katalogu, płatności, dostawy i sposób pracy zespołu z możliwościami WooCommerce oraz Shopify.'),
  'tworzenie-stron-internetowych'=>array('Najpierw cel strony.','Potem układ i technologia.','Projektujemy widoki na podstawie oferty, pytań klientów oraz kontaktu w telefonie.'),
  'service-websites'=>array('Usługi muszą być czytelne.','Kontakt musi działać.','Sprawdzamy typowe pytania klientów, sposób kontaktu i informacje potrzebne przed wysłaniem zapytania.'),
  'web-development'=>array('Zaczynamy od procesu.','Kończymy na teście odbioru.','Spisujemy role, dane i scenariusze błędów, żeby zespół mógł sprawdzić działanie rozwiązania.'),
  'business-automation'=>array('Proces zaczyna się od reguł.','Wyjątki mają właściciela.','Najpierw sprawdzamy powtarzalny obieg i moment, w którym człowiek musi podjąć decyzję.'),
  'ai-agents'=>array('Jedno zadanie na start.','Każde działanie da się sprawdzić.','Uzgadniamy uprawnienia, zatwierdzanie zmian i próbkę spraw potrzebną do oceny jakości.'),
  'chatbot-development'=>array('Rozmowa ma prowadzić do rozwiązania.','W razie potrzeby przejmuje ją pracownik.','Projektujemy odpowiedzi i przekazanie sprawy na podstawie rzeczywistych pytań klientów.'),
  'business-dashboards'=>array('Najpierw definicje.','Potem raport i harmonogram.','Sprawdzamy, czy odświeżenie danych daje te same wyniki co uzgodnione źródło.'),
  'client-portals'=>array('Klient załatwia sprawę sam.','Dostęp zależy od jego roli.','Ustalamy dane i czynności dostępne dla każdego konta, a izolację sprawdzamy na przykładzie dwóch firm.'),
  default=>array('Ustalamy zakres.','Sprawdzamy wynik.','Kolejność prac wynika z oceny dostępnych danych i ustalonych priorytetów.'),
 };
}

function mrseo_pl_approach($slug){
 $copy=mrseo_pl_service_approach($slug);
 return array('heading'=>array_slice($copy,0,2),'body'=>$copy[2]);
}

function mrseo_pl_commercial_plan($slug){
 return match($slug){
  'analytics'=>array(
   'eyebrow'=>'PLAN ANALITYKI','heading'=>array('Od rozbieżności','do raportu dla firmy.'),
   'lead'=>'Ustalamy wspólny punkt odniesienia dla marketingu, sklepu i sprzedaży.',
   'steps'=>array(array('Pytanie','Określamy decyzję i dane potrzebne do jej podjęcia.'),array('Próba','Zestawiamy wybrane zamówienia lub zgłoszenia z zapisami w systemach.'),array('Kontrola','Uzgadniamy reguły raportu i częstotliwość weryfikacji.')),
   'cta'=>'Omów dane i raportowanie',
  ),
  'tworzenie-stron-internetowych'=>array(
   'eyebrow'=>'PLAN NOWEJ STRONY','heading'=>array('Od zakresu','do działającej witryny.'),
   'lead'=>'Przed projektem uzgadniamy najważniejsze widoki, treści oraz sposób przyjmowania zapytań.',
   'steps'=>array(array('Materiały','Zbieramy opisy usług, odpowiedzi na pytania klientów i informacje kontaktowe.'),array('Prototyp','Pokazujemy układ oferty i najważniejsze ścieżki przed rozpoczęciem wdrożenia.'),array('Odbiór','Klient przechodzi ofertę i wysyła próbne zgłoszenie w telefonie.')),
  ),
  default=>null,
 };
}

function mrseo_pl_catalog_slugs($key){
 return match($key){
  'seo'=>array('local-seo','ecommerce-seo','service-business-seo','international-seo','seo-audit'),
  'ads'=>array('google-shopping','local-google-ads','audyt-google-ads','problemy-merchant-center'),
  'sites'=>array('service-websites','landing-pages','corporate-websites','website-redesign','opieka-wordpress','website-speed-security'),
  'dev'=>array_merge(mrseo_pl_catalog_slugs('dev-apps'),mrseo_pl_catalog_slugs('dev-automation'),array('analytics'),mrseo_pl_catalog_slugs('data')),
  'dev-apps'=>array('web-applications','crm-development','client-portals'),
  'dev-automation'=>array('business-automation','api-integrations','ai-agents','chatbot-development'),
  'commerce'=>array('sklepy-woocommerce-shopify','store-conversion','catalog-automation','store-migration'),
  'data'=>array('ga4-conversions','business-dashboards'),
  default=>array(),
 };
}

function mrseo_pl_category_data($slug){
 return match($slug){
  'online-store-development'=>array('TWORZENIE SKLEPÓW INTERNETOWYCH','Sklepy internetowe.','Od produktu do zakupu.','Dobieramy platformę, układ katalogu, płatności i dostawę. Przed uruchomieniem sprawdzamy, czy klient może zamówić produkt i czy zamówienie trafia do obsługi.','Omów nowy sklep','Sklepy','Usługi dla sklepów internetowych','pl-commerce-services','shop','commerce'),
  'seo'=>array('POZYCJONOWANIE STRON','Pozycjonowanie stron.','Klienci muszą Cię znaleźć.','Zaczynamy od tego, jak klienci w Polsce szukają Twoich usług. Sprawdzamy widoczność strony w Google, wybieramy priorytety i prowadzimy uzgodnione prace.','Omów pozycjonowanie','SEO','Pozycjonowanie dopasowane do Twojej oferty','ukseo-services','seo','seo'),
  'google-ads'=>array('KAMPANIE GOOGLE ADS','Kampanie Google Ads.','Wiesz, za co płacisz.','Sprawdzamy, jakie zapytania i zamówienia przynosi reklama. Porządkujemy pomiar, dobieramy kampanie i oceniamy ich wynik na podstawie danych firmy.','Omów kampanie','Google Ads','Kampanie pod konkretny cel','ukads-services','ads','ads'),
  'service-websites'=>array('TWORZENIE STRON INTERNETOWYCH','Strony internetowe.','Klient wie, gdzie kliknąć.','Tworzymy strony firmowe i usługowe, na których klient szybko znajduje ofertę i może wysłać zapytanie z telefonu.','Omów nową stronę','Strony WWW','Dobierz rodzaj strony i zakres prac','category-services','sites','sites'),
  'web-development'=>array('APLIKACJE I INTEGRACJE','Oprogramowanie dla firm.','Mniej ręcznej pracy.','Tworzymy aplikacje webowe, systemy CRM, portale klienta i integracje. Automatyzujemy powtarzalne zadania i raporty oraz wdrażamy agentów AI i chatboty w uzgodnionym zakresie.','Omów projekt','Web Development','Rozwiązania pod proces Twojej firmy','dev-services','dev','dev'),
  default=>null,
 };
}

function mrseo_pl_category_items($key){
 $items=array();
 foreach(mrseo_pl_catalog_slugs($key) as $slug){
  $page=mrseo_pl_service_page($slug);
  $items[$slug]=array(explode(' | ',$page['title'])[0],mrseo_i18n_exact_url('pl',$slug),$page['description']);
 }
 return $items;
}

/** Localize the original script for Polish pages without changing its source asset. */
function mrseo_pl_enqueue_native_script($handle,$file,$labels=array()){
 $source=file_get_contents(get_template_directory().'/assets/'.$file);
 $labels+=array('Увімкнути рух'=>'Wznów animację','Призупинити рух'=>'Wstrzymaj animację');
 wp_register_script($handle,false,array(),null,true);
 wp_enqueue_script($handle);
 wp_add_inline_script($handle,strtr($source,$labels));
}

function mrseo_pl_attach_native_styles($handle,$mobile=true){
 $files=array('ua-unified-style.css');
 if($mobile){
  $files[]='ua-mobile-compact.css';
  mrseo_pl_enqueue_native_script('mrseo-ua-mobile-compact','ua-mobile-compact.js',array(
   'uk-UA'=>'pl',"'uk'"=>"'pl'",
   'Згорнути −'=>'Zwiń −','Деталі проблеми'=>'Szczegóły problemu','Докладніше'=>'Czytaj więcej',
  ));
 }
 foreach($files as $file){
  $css=file_get_contents(get_template_directory().'/assets/'.$file);
  wp_add_inline_style($handle,str_replace('html[lang="uk-UA"]','html[lang="pl"]',$css));
 }
}

function mrseo_pl_ads_brief($slug){
 $page=mrseo_pl_service_page($slug);
 $summary=match($slug){
  'google-shopping'=>array('Google Shopping','Pokaż klientom właściwe produkty z aktualną ceną i dostępnością.','Plik produktowy, statusy Merchant Center, koszty i zarejestrowane zakupy.','Uzgodniona struktura reklamy i kontrola produktów przed emisją.'),
  'local-google-ads'=>array('Google Ads dla firm lokalnych','Docieraj do osób z obszaru, w którym obsługujesz klientów.','Ustawienia lokalizacji, wyszukiwane hasła, telefony i formularze.','Kampania dopasowana do obszaru obsługi z testem pomiaru zapytań.'),
 };
 return array_combine(array('name','goal','check','output'),$summary)+array('solutions'=>array_column($page['problems'],2));
}

function mrseo_pl_ads_position($slug){
 return match($slug){
  'google-ads'=>array('hero'=>'Sprawdź, jak łączymy koszty kampanii z wynikami.','headline'=>array('Każdy wydatek ma cel.','Każdy wynik można sprawdzić.'),'items'=>array(array('Koszt dopasowany do pracy','Wyceniamy ustalony zakres obsługi i oddzielamy go od budżetu wydawanego w Google.'),array('Raport oparty na danych firmy','Porównujemy raport kampanii z dostępnymi zakupami i zapytaniami.'),array('Najpierw priorytety','Zaczynamy od kampanii i zdarzeń najważniejszych dla sprzedaży.')),'close'=>'Zmiany wydatków uzgadniamy po sprawdzeniu pomiaru.'),
  'google-shopping'=>array('hero'=>'Sprawdź, jak oceniamy gotowość katalogu.','headline'=>array('Każdy produkt ma dane.','Każda reklama ma cel.'),'items'=>array(array('Aktualny katalog','Sprawdzamy, czy cena, dostępność i parametry zgadzają się ze sklepem.'),array('Dobór produktów','Uzgadniamy, które produkty promować na podstawie katalogu i dostępnych danych o sprzedaży.'),array('Sprawdzenie zakupów','Łączymy dostępną informację o wydatkach z rzeczywistymi zamówieniami.')),'close'=>'Efektem jest struktura kampanii i lista kontrolna do oceny skuteczności.'),
  'local-google-ads'=>array('hero'=>'Sprawdź, jak zawężamy obszar emisji i mierzymy kontakt.','headline'=>array('Reklama w obszarze obsługi.','Wynik w telefonach i zapytaniach.'),'items'=>array(array('Realna geografia','Ustalamy miasta i dzielnice, do których dojeżdżasz lub w których przyjmujesz klientów.'),array('Konkretna usługa','Kierujemy każde ogłoszenie do odpowiedniej oferty i sprawdzamy hasła w raporcie.'),array('Działający pomiar','Sprawdzamy zapis połączeń i formularzy w uzgodnionym zakresie.')),'close'=>'Zasięg i koszty można zmienić po zebraniu danych z kampanii.'),
  default=>null,
 };
}

function mrseo_pl_seo_copy($slug){
 $page=mrseo_pl_service_page($slug);
 $tabs=match($slug){
  'local-seo'=>array('Mapa','Profil','Kontakt'),
  'ecommerce-seo'=>array('Kategorie','Filtry','Produkty'),
  'service-business-seo'=>array('Zapytanie','Oferta','Kontakt'),
  'international-seo'=>array('Rynek','Język','Adres'),
  'seo-audit'=>array('Adresy','Diagnoza','Zalecenia'),
 };
 return array(
  'title'=>explode(' | ',$page['title'])[0],'kicker'=>$page['kicker'],
  'headline'=>$page['hero'],'lead'=>$page['lead'],'button'=>$page['cta'],'foot'=>$page['risk'],
  'label'=>$page['kicker'],
  'tabs'=>array_map(static fn($tab,$step)=>array($tab,$step[1]),$tabs,array_slice($page['process'],0,3)),
  'faq'=>$page['faq'],'ctaTitle'=>$page['cta'].'.','ctaLead'=>$page['example'][1].' '.$page['example'][2],
 );
}

function mrseo_pl_seo_reference($slug){
 $page=mrseo_pl_service_page($slug);
 $intro=match($slug){
  'ecommerce-seo'=>array('Gdzie klienci tracą <em>drogę do produktu?</em>','Mapa kategorii i filtrów','Przekazujemy listę kategorii i adresów do uporządkowania wraz z zasadami linkowania i indeksowania.'),
  'service-business-seo'=>array('Czy klient trafia <em>na właściwą usługę?</em>','Mapa usług i zapytań','Otrzymujesz plan zmian dla stron usług oraz sposób sprawdzania, z których adresów przychodzą zapytania.'),
  'international-seo'=>array('Czy kupujący trafia <em>na właściwą wersję językową?</em>','Mapa rynków i wersji','Otrzymujesz przypisanie wersji do rynków, listę konfliktów między adresami i plan sprawdzenia zmian.'),
  'seo-audit'=>array('Dlaczego Google omija <em>ważne strony?</em>','Lista usterek z priorytetami','Otrzymujesz adresy, przykłady problemów, sposób odtworzenia i warunki odbioru każdej zalecanej poprawki.'),
 };
 $links=array_values(array_filter($page['related'],static fn($link)=>mrseo_pl_service_page($link[0])||in_array($link[0],array('seo','analytics','contact'),true)));
 return array(
  'kicker'=>$page['kicker'],'button'=>$page['cta'],'foot'=>$page['risk'],
  'problemTitle'=>$intro[0],'problemLead'=>$page['introText'],'problems'=>$page['problems'],
  'workTitle'=>'Co sprawdzamy <em>w pierwszej kolejności?</em>','workLead'=>$page['intro'],
  'work'=>array_slice($page['process'],0,3),
  'resultTitle'=>$intro[1],'result'=>$intro[2],
  'metrics'=>array_column($page['outcomes'],1),'note'=>$page['example'][3],
  'terms'=>array(array('Najpierw zakres.','Potrzebujemy adresu witryny i celu prac.'),array('Uzgodnione koszty.','Wycena uwzględnia liczbę adresów i źródeł danych.'),array('Odbiór.','Pokazujemy wykonane zadania albo wyniki audytu na konkretnych adresach.')),
  'termsNote'=>$page['risk'],'faq'=>array(),'links'=>$links,
 );
}

function mrseo_pl_additional_art_labels(){
 static $labels=null;
 return $labels??($labels=json_decode(<<<'MRSEO_PL_ART'
{
 "Google Ads · поблизу": "Google Ads · w pobliżu",
 "послуга поруч": "usługa w pobliżu",
 "Дзвінок": "Połączenie",
 "З вашого міста": "Z Twojej okolicy",
 "ЛОКАЛЬНА РЕКЛАМА · ПОКАЗИ У ПОТРІБНІЙ ЗОНІ": "REKLAMA LOKALNA · OBSZAR EMISJI",
 "Місто": "Miasto",
 "Запити": "Zapytania",
 "Звернення": "Zgłoszenia",
 "ПЕРЕВІРКА → ПОГОДЖЕНІ ДІЇ → КОНТРОЛЬ": "KONTROLA → ZMIANY → TEST",
 "Зона показів": "Obszar emisji",
 "Потрібне місто": "Wybrane miasto",
 "Пошукова фраза": "Szukana fraza",
 "Локальний попит": "Popyt lokalny",
 "Перевірка звернень": "Kontrola zgłoszeń",
 "Географія реклами": "Zasięg reklamy",
 "Товарний каталог": "Katalog produktów",
 "товари для дому": "artykuły do domu",
 "Спонсоровано": "Sponsorowane",
 "Взуття": "Buty",
 "Світильник": "Lampa",
 "Сумка": "Torba",
 "Покупка": "Zakup",
 "Облік": "Pomiar",
 "SHOPPING · ТОВАРНІ ДАНІ → ОГОЛОШЕННЯ → ЗАМОВЛЕННЯ": "SHOPPING · DANE → REKLAMA → ZAMÓWIENIE",
 "Назви товарів": "Nazwy produktów",
 "Відповідність запиту": "Dopasowanie do zapytania",
 "Структура кампаній": "Struktura kampanii",
 "Групи товарів": "Grupy produktów",
 "Покупки": "Zakupy",
 "Облік замовлень": "Pomiar zamówień",
 "Товарна реклама": "Reklama produktowa",
 "Магазин": "Sklep",
 "Каталог товарів": "Katalog produktów",
 "КАТАЛОГ · КОШИК · ЗАМОВЛЕННЯ": "KATALOG · KOSZYK · ZAMÓWIENIE",
 "Купівля": "Zakup",
 "Побудова магазину": "Budowa sklepu",
 "Готовий магазин": "Gotowy sklep",
 "Пошук товару": "Szukanie produktu",
 "Магазин від каталогу до замовлення": "Od katalogu do zamówienia",
 "Сайт послуг": "Strona usług",
 "Ваша послуга": "Twoja oferta",
 "Послуга": "Usługa",
 "СТРУКТУРА · АДАПТАЦІЯ · ФОРМА": "STRUKTURA · WERSJA MOBILNA · FORMULARZ",
 "Дизайн": "Projekt",
 "Структура": "Struktura",
 "Від прототипу до сайту": "Od prototypu do strony",
 "Робоча форма": "Działający formularz",
 "Довіра": "Zaufanie",
 "Створення сайту послуг": "Tworzenie strony usług",
 "Місцевий бізнес": "Lokalna firma",
 "Адреса · Графік": "Adres · Godziny",
 "Маршрут і телефон": "Dojazd i telefon",
 "ЗНАЙТИ · ЗРОЗУМІТИ · ЗВЕРНУТИСЯ": "ZNAJDŹ · SPRAWDŹ · SKONTAKTUJ SIĘ",
 "Адреса": "Adres",
 "Контакт": "Kontakt",
 "Сайт і контакти": "Strona i kontakt",
 "Запис клієнта": "Rezerwacja",
 "Мобільний зв’язок": "Kontakt mobilny",
 "Сайт місцевого бізнесу": "Strona lokalnej firmy",
 "Продажі": "Sprzedaż",
 "Звіряємо джерела": "Porównanie źródeł",
 "Заявки": "Zgłoszenia",
 "Звіт за каналами": "Raport według kanałów",
 "Рішення за даними": "Decyzja na podstawie danych",
 "ПЛАН РОБОТИ": "PLAN PRAC",
 "Різні джерела": "Różne źródła",
 "Цінність заявки": "Wartość zgłoszenia",
 "Маркетингові дані": "Dane marketingowe",
 "Подія": "Zdarzenie",
 "ОДНА ДІЯ · ОДНА ПІДТВЕРДЖЕНА ПОДІЯ": "JEDNO DZIAŁANIE · JEDNO POTWIERDZONE ZDARZENIE",
 "Звірка подій": "Kontrola zdarzeń",
 "Підтверджена подія": "Potwierdzone zdarzenie",
 "Пропуски": "Brakujące zdarzenia",
 "Параметри": "Parametry",
 "Перевірка подій": "Test zdarzeń",
 "Картка клієнта": "Karta klienta",
 "Статус": "Status",
 "Ваша компанія": "Twoja firma",
 "Адреса · години": "Adres · godziny",
 "Маршрут ↗": "Dojazd ↗",
 "ЛОКАЛЬНИЙ ПОШУК": "WYNIKI W OKOLICY",
 "Профіль компанії": "Profil firmy",
 "Перевірено": "Sprawdzony",
 "Графік": "Godziny",
 "Актуальний": "Aktualne",
 "Телефон": "Telefon",
 "Доступний": "Dostępny",
 "Маршрут": "Dojazd",
 "АКТУАЛЬНІ ДАНІ → ПРОСТИЙ КОНТАКТ": "AKTUALNE DANE → ŁATWY KONTAKT",
 "Профіль Google": "Profil Google",
 "Категорії": "Kategorie",
 "Потрібний URL": "Właściwy URL",
 "Попит покупців": "Popyt kupujących",
 "Категорія / URL": "Kategoria / URL",
 "Корисний фільтр": "Przydatny filtr",
 "Технічний дубль": "Duplikat techniczny",
 "ОКРЕМІ СТОРІНКИ ТАМ, ДЕ Є ПОПИТ": "OSOBNE STRONY TAM, GDZIE JEST POPYT",
 "Модель": "Model",
 "Ремонт кондиціонера": "Naprawa klimatyzacji",
 "Сторінка послуги": "Strona usługi",
 "ЗАПИТ → СТОРІНКА → ЗВЕРНЕННЯ": "ZAPYTANIE → STRONA → KONTAKT",
 "Послуга · відповідь на запит": "Usługa · odpowiedź na pytanie",
 "Зрозуміла пропозиція": "Czytelna oferta",
 "Умови": "Warunki",
 "ЗМІСТ · УМОВИ · ДОВІРА · КОНТАКТ": "TREŚĆ · WARUNKI · ZAUFANIE · KONTAKT",
 "Сторінка": "Strona",
 "Запит клієнта": "Zapytanie klienta",
 "Релевантна послуга": "Właściwa usługa",
 "Надіслати": "Wyślij",
 "Карта адрес": "Mapa adresów",
 "ВЗАЄМНІ ЗВ’ЯЗКИ · HREFLANG": "WZAJEMNE POWIĄZANIA · HREFLANG",
 "Карта мовних версій": "Mapa wersji językowych",
 "Кожна адреса — своя основна версія": "Własny canonical każdego adresu",
 "Пошукові запити": "Zapytania w Google",
 "Краулер · перевірка URL": "Skaner · kontrola URL",
 "Дубль": "Duplikat",
 "ДІАГНОСТИКА · ДОКАЗИ · ПРІОРИТЕТИ": "DIAGNOZA · DOWODY · PRIORYTETY",
 "План технічних змін": "Plan poprawek technicznych",
 "Критична доступність": "Dostępność stron",
 "Структура та дублі": "Struktura i duplikaty",
 "Повторна перевірка": "Ponowna kontrola",
 "ВПЛИВ · РИЗИК · СКЛАДНІСТЬ": "WPŁYW · RYZYKO · NAKŁAD",
 "Єдина картина": "Wspólny obraz",
 "Агент": "Agent",
 "Витрати": "Koszty",
 "Відповідь": "Odpowiedź",
 "Дані": "Dane",
 "Дані для керівника": "Dane dla zespołu",
 "Джерела": "Źródła",
 "Динаміка": "Trend",
 "Заявка": "Zgłoszenie",
 "Звіт": "Raport",
 "Звіт для керівника": "Raport dla zespołu",
 "Канал": "Kanał",
 "Метрики": "Wskaźniki",
 "Модель звіту": "Model raportu",
 "Оновлення": "Aktualizacja",
 "Питання": "Pytanie",
 "Погодження": "Akceptacja",
 "Правила": "Reguły",
 "Результат": "Wynik",
 "Розрізнені дані": "Rozproszone dane",
 "Рішення": "Decyzja",
 "Рішення ↗": "Decyzja ↗",
 "Перевірка URL": "Kontrola URL"
}
MRSEO_PL_ART
 ,true,512,JSON_THROW_ON_ERROR));
}

function mrseo_pl_category_tile_art($slug){
 $references=mrseo_pl_master_references();
 $reference=$references[$slug]??$slug;
 $seo=array('local-seo','ecommerce-seo','service-business-seo','international-seo','seo-audit');
 ob_start();
 echo '<div class="ct-premium-scene" data-ct-service="'.esc_attr($slug).'">';
 if($slug==='client-portals'){
  require_once __DIR__.'/ua-dev-master-hero.php';
  echo '<img src="'.esc_url(mrseo_udv_art_url('portal')).'" alt="" width="1280" height="960" loading="lazy" decoding="async">';
 }elseif(in_array($reference,$seo,true)){
  require_once __DIR__.'/premium-seo-cluster-art.php';
  mrseo_pl_render_art('mrseo_psc_art',mrseo_psc_scene_ids($reference)['hero']);
 }else{
  require_once __DIR__.'/premium-ua-commercial-routes.php';
  require_once __DIR__.'/premium-ua-commercial-art.php';
  mrseo_pl_master_art(mrseo_puc_route($reference)['hero']);
 }
 echo '</div>';
 echo preg_replace('~<(?:animate|animateMotion|animateTransform|set)\b[^>]*?/>~i','',ob_get_clean());
}

function mrseo_pl_header_labels(){
 return array('seo'=>'SEO','ads'=>'Google Ads','horoshop'=>'Sklepy','sites'=>'Strony','dev'=>'Aplikacje');
}

function mrseo_pl_header_groups(){
 $roots=array('seo'=>'seo','ads'=>'google-ads','horoshop'=>'tworzenie-sklepow-internetowych','sites'=>'tworzenie-stron-internetowych','dev'=>'web-development');
 $sections=array(
  'seo'=>array('Pozycjonowanie'=>'seo'),
  'ads'=>array('Reklama i audyt'=>'ads'),
  'horoshop'=>array('Sprzedaż online'=>'commerce'),
  'sites'=>array('Budowa i rozwój stron'=>'sites'),
  'dev'=>array('Aplikacje i systemy'=>'dev-apps','Automatyzacja i AI'=>'dev-automation','Analityka i raportowanie'=>'data'),
 );
 $groups=array();
 foreach($roots as $key=>$parent){
  $group=array('key'=>$key,'parent'=>$parent,'summary'=>mrseo_pl_service_page($parent)['description'],'sections'=>array());
  foreach($sections[$key] as $title=>$catalog){
   $items=array();
   if($catalog==='data')$items[]=array('slug'=>'analytics','url'=>mrseo_url('analytics','pl'),'label'=>'Analityka internetowa');
   foreach(mrseo_pl_category_items($catalog) as $slug=>$item)$items[]=array('slug'=>$slug,'url'=>$item[1],'label'=>$item[0]);
   $group['sections'][]=array('title'=>$title,'items'=>$items);
  }
  $groups[]=$group;
 }
 return $groups;
}
