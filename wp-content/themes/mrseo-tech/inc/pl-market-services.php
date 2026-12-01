<?php
if(!defined('ABSPATH'))exit;

/** Services with their own Polish search intent and a corresponding delivery scope. */
function mrseo_pl_market_service_data(){
 static $pages=null;
 if($pages!==null)return $pages;
 return $pages=json_decode(<<<'MRSEO_PL_MARKET'
{
 "seo":{
  "title":"Pozycjonowanie stron internetowych dla firm | MrSeo.tech",
  "description":"Pozycjonowanie w Google dla polskich firm. Dobieramy frazy do usług, porządkujemy strukturę strony i sprawdzamy, które wejścia prowadzą do zapytań.",
  "kicker":"POZYCJONOWANIE STRON",
  "hero":["Pozycjonowanie stron.","Klienci muszą Cię znaleźć."],
  "lead":"Sprawdzamy, co klienci wpisują w Google, które strony konkurencji znajdują i czego brakuje w Twoim serwisie. Zaczynamy od usług, które chcesz rozwijać.",
  "intro":"Gdzie strona traci szansę na zapytania?",
  "introText":"Porównujemy zapytania klientów z ofertą i stronami, które faktycznie wyświetla Google.",
  "problems":[["W Google widać głównie nazwę firmy","Klienci, którzy jeszcze Cię nie znają, znajdują konkurencję.","Dobieramy konkretne usługi i strony do zapytań, po których szukają ich klienci."],["Wyniki prowadzą na niewłaściwą stronę","Google pokazuje ogólną stronę zamiast tej z szukaną usługą.","Porządkujemy adresy, nagłówki i odnośniki wewnętrzne, aby właściwa oferta była łatwa do znalezienia."],["Wejścia kończą się bez kontaktu","Raport pokazuje ruch, ale nie wiesz, z których stron przychodzą zapytania.","Sprawdzamy ścieżkę kontaktu i podstawowy pomiar formularzy oraz telefonów."]],
  "process":[["Dobór usług i fraz","Sprawdzamy popyt, konkurencję i to, jakie strony już wyświetlają się na ważne zapytania."],["Plan zmian i wdrożenie","Ustalamy kolejność zmian technicznych, treści i linków. Prowadzimy prace w uzgodnionym zakresie."],["Kontrola po zmianach","Sprawdzamy, czy Google widzi poprawione strony i czy ruch dociera do właściwej oferty."]],
  "outcomes":[["Mapa zapytań i adresów","Każda ważna grupa zapytań ma docelową stronę."],["Lista priorytetów","Wiadomo, które zmiany robimy najpierw i jak sprawdzimy ich wykonanie."],["Raport z efektów prac","Obejmuje wykonane zmiany, widoczność i dostępne dane o zapytaniach."]],
  "example":["PRZYKŁAD","Firma remontowa pojawia się po wpisaniu nazwy, ale rzadko na zapytania o konkretne usługi.","Porównujemy strony konkurentów i przypisujemy usługi do istniejących lub potrzebnych podstron.","Po zmianach sprawdzamy adresy oraz pomiar zgłoszeń."],
  "faq":[["Kiedy zobaczę zmiany w Google?","Tempo zależy od stanu strony, konkurencji i tego, kiedy Google ponownie odczyta adresy. Ustalamy punkty kontroli dla uzgodnionych prac."],["Czy mogę zamówić sam audyt?","Tak. Audyt kończy się listą problemów i zaleceń. Wdrożenia można zamówić osobno."],["Czy raport pokaże liczbę zapytań?","Jeżeli formularze i telefony są mierzone, łączymy dostępne dane o zapytaniach z ruchem organicznym."]],
  "risk":"Zakres ustalamy po sprawdzeniu witryny, ofert i konkurencji w Polsce.",
  "related":[["seo-audit","Audyt SEO"],["local-seo","Pozycjonowanie lokalne"],["analytics","Analityka internetowa"]],
  "cta":"Omów pozycjonowanie"
 },
 "analytics":{
  "title":"Analityka internetowa dla firm – GA4 i raporty | MrSeo.tech",
  "description":"Łączymy dane o ruchu, kosztach reklamy, zapytaniach i zamówieniach. Ustalamy, skąd biorą się rozbieżności i jak prowadzić czytelny raport.",
  "kicker":"ANALITYKA INTERNETOWA",
  "hero":["Analityka internetowa.","Połącz koszty ze sprzedażą."],
  "lead":"Google Ads pokazuje więcej zakupów niż sklep? Sprawdzamy, kiedy i gdzie każde narzędzie zapisuje zakup, a potem ustalamy wspólne zasady raportowania.",
  "intro":"Którym liczbom możesz zaufać?",
  "introText":"Zaczynamy od decyzji, którą masz podjąć, i sprawdzamy, czy dostępne dane wystarczą do jej oceny.",
  "problems":[["GA4 i sklep pokazują różne wyniki","Te same zakupy mogą być przypisane inaczej, pominięte albo policzone wielokrotnie.","Porównujemy identyfikatory zamówień, zdarzenia, źródła i okres raportu."],["Raport kończy się na kliknięciach","Wiesz, ile kosztuje ruch, ale nie znasz liczby wartościowych zapytań.","Ustalamy, które formularze, telefony i etapy sprzedaży można mierzyć i porównywać."],["Każdy raport wygląda inaczej","Marketing, sklep i dział sprzedaży operują różnymi definicjami.","Zapisujemy definicje, źródła oraz sposób dopisywania zmian i sprawdzania odchyleń."]],
  "process":[["Mapa źródeł i decyzji","Ustalamy, które dane pochodzą z GA4, Google Ads, sklepu lub CRM oraz komu potrzebny jest raport."],["Sprawdzenie rozbieżności","Przechodzimy przykładową ścieżkę, od wejścia na stronę po zapis zakupu lub kontakt w systemie."],["Raport i przekazanie","Tworzymy uzgodniony raport, opisujemy założenia i pokazujemy, jak go czytać oraz aktualizować."]],
  "outcomes":[["Raport według źródeł","Widzisz koszty, zapytania i sprzedaż w zakresie, na jaki pozwalają dane."],["Uzgodnione definicje","Wiadomo, kiedy raport zalicza zakup, zgłoszenie lub zwrot."],["Lista zmian w pomiarze","Masz opis usterek, ich wpływu i sposobu ponownego testu."]],
  "example":["PRZYKŁAD","Sklep ma inne liczby zakupów w panelu i w Google Ads.","Sprawdzamy próbkę transakcji, strefę czasową i sposób przypisywania konwersji.","Przekazujemy raport z wyjaśnieniem różnic i tabelą kontroli."],
  "faq":[["Czy GA4 i sklep muszą mieć identyczne liczby?","Mogą się różnić ze względu na zgodę, zasady raportowania lub moment zapisu zdarzenia. Sprawdzamy, które różnice mają uzasadnienie."],["Czy możecie przygotować raport z CRM?","Tak, gdy system udostępnia potrzebne dane. Najpierw sprawdzamy pola, dostęp i częstotliwość aktualizacji."],["Czy pomożecie z konfiguracją GA4?","Tak. Wdrożenie i test zdarzeń zamówisz także jako oddzielną usługę."]],
  "risk":"Wyniki raportu zależą od dostępności i jakości danych źródłowych.",
  "related":[["ga4-conversions","Wdrożenie GA4 i konwersji"],["google-ads","Prowadzenie Google Ads"],["api-integrations","Integracje API"]],
  "cta":"Omów analitykę"
 },
 "ga4-conversions":{
  "title":"Wdrożenie GA4 i śledzenie konwersji | MrSeo.tech",
  "description":"Konfigurujemy Google Analytics 4, Google Tag Manager i pomiar formularzy, zakupów oraz konwersji. Sprawdzamy zdarzenia po wdrożeniu.",
  "kicker":"WDROŻENIE GA4 I KONWERSJI",
  "hero":["Wdrożenie GA4.","Sprawdź, czy pomiar działa."],
  "lead":"Zamówienie zapisuje się dwa razy albo formularz nie pojawia się w raporcie? Ustalamy, jakie zdarzenia mierzyć, konfigurujemy je i sprawdzamy na kontrolnych zgłoszeniach i zakupach.",
  "intro":"Skąd biorą się błędy w pomiarze?",
  "introText":"Testujemy rzeczywiste działania na stronie i śledzimy, kiedy informacja trafia do GA4.",
  "problems":[["Jedno zamówienie liczy się dwa razy","Przeładowanie potwierdzenia wysyła drugi zakup.","Sprawdzamy wyzwalacze i przekazywanie identyfikatora transakcji."],["Formularz kończy się bez zdarzenia","Samo kliknięcie przycisku nie potwierdza wysłania formularza.","Mierzymy potwierdzone wysłanie i odróżniamy je od błędu walidacji."],["W raporcie brakuje kwoty lub waluty","Reklama optymalizuje się na podstawie niepełnych danych o zakupie.","Sprawdzamy wartości wysyłane z koszyka, ustawienia aktywnych tagów i warianty zgody."]],
  "process":[["Lista zdarzeń","Określamy, które formularze, zakupy i inne działania obejmie pomiar oraz jakie dane mają zawierać."],["Konfiguracja tagów","Wdrażamy uzgodnione zdarzenia w Google Tag Managerze i GA4. Sprawdzamy zachowanie po zmianie zgody."],["Zapis wyników testów","Przechodzimy scenariusze i dokumentujemy zdarzenia, parametry oraz ograniczenia pomiaru."]],
  "outcomes":[["Działający pomiar uzgodnionych zdarzeń","Możesz sprawdzić je w ustalonych raportach GA4."],["Instrukcja dla zespołu","Znasz nazwy zdarzeń, wymagane parametry i miejsca konfiguracji."],["Potwierdzenie testów","Dostajesz opis przejścia i oczekiwanych wartości."]],
  "example":["PRZYKŁAD","Formularz porzuca zgłoszenie, ale raport liczy kliknięcie jako konwersję.","Przenosimy pomiar na sygnał potwierdzenia zapisu.","Sprawdzamy osobno poprawne wysłanie i odrzucenie formularza."],
  "faq":[["Czy GTM jest konieczny?","Zależy od sposobu budowy strony. Sprawdzamy istniejący pomiar i wybieramy rozwiązanie w ramach uzgodnionego dostępu."],["Czy da się odzyskać wcześniej pominięte zdarzenia?","Standardowe wdrożenie działa od uruchomienia. Dostępność danych historycznych sprawdzamy oddzielnie."],["Czy mogę mierzyć zakupy w złotych?","Tak. Testujemy walutę i wartość przekazywane przy zamówieniu, także gdy sklep obsługuje różne rynki."]],
  "risk":"Zakres pomiaru zależy od platformy, dostępów i zasad uzyskiwania zgody.",
  "related":[["analytics","Analityka internetowa"],["google-ads","Prowadzenie Google Ads"]],
  "cta":"Omów wdrożenie GA4"
 },
 "crm-development":{
  "title":"Dedykowany system CRM dla firm | MrSeo.tech",
  "description":"Projektujemy dedykowany CRM pod proces firmy. Ustalamy etapy sprzedaży, role, przepływ zapytań i potrzebne integracje.",
  "kicker":"DEDYKOWANY SYSTEM CRM",
  "hero":["Dedykowany CRM.","Pilnuj każdej sprawy klienta."],
  "lead":"Zapytania wpadają do skrzynek handlowców, a nikt nie widzi, które czekają na odpowiedź? Budujemy CRM wokół etapów obsługi i uprawnień Twojego zespołu.",
  "intro":"Kiedy potrzebujesz własnego CRM?",
  "introText":"Przechodzimy z zespołem przez realny proces, od pierwszego zgłoszenia po zamknięcie sprawy.",
  "problems":[["Zgłoszenia giną w skrzynkach","Trudno ustalić, kto ma oddzwonić i do kiedy.","Kierujemy zgłoszenia do wspólnej kolejki z właścicielem, terminem i historią."],["Każdy dział prowadzi własny arkusz","Handlowiec i obsługa widzą różny stan tej samej sprawy.","Projektujemy wspólną kartę klienta, etapy pracy oraz dostęp odpowiedni dla ról."],["Dane trzeba wpisywać ponownie","Dane ze sklepu lub formularza są przepisywane ręcznie.","Sprawdzamy dostępne integracje i ustalamy, które pola można przekazywać automatycznie."]],
  "process":[["Scenariusze i role","Ustalamy etapy, dostęp i obowiązkowe dane na podstawie typowych spraw."],["Budowa modułu i integracji","Wdrażamy uzgodnione widoki oraz wymianę danych i obsługę błędów."],["Odbiór na przykładzie","Zespół przechodzi próbne zgłoszenie od przyjęcia przez zmianę właściciela do zamknięcia."]],
  "outcomes":[["Moduł CRM z uprawnieniami","Użytkownicy widzą zadania i dane zgodne z rolą."],["Historia zgłoszenia","Widać zmiany, właściciela i termin kolejnego kroku."],["Plan przekazania","Zespół dostaje zasady obsługi i opis zakresu integracji."]],
  "example":["PRZYKŁAD","Zapytanie z formularza zostaje w skrzynce ogólnej.","Podłączamy formularz do kolejki z przypisaniem opiekuna.","Sprawdzamy, czy pracownik widzi sprawę, a kierownik może ją przekazać."],
  "faq":[["Czy możemy zacząć od jednego procesu?","Tak. Ustalamy pierwszy zakres i jego kryteria odbioru przed budową."],["Czy przeniesiecie dane z arkuszy?","Po obejrzeniu danych ustalamy mapowanie, porządkowanie duplikatów i próbny import."],["Czy połączycie CRM z naszym sklepem?","Sprawdzamy dostęp do API i wymaganą częstotliwość wymiany. Zakres integracji uzgadniamy oddzielnie."]],
  "risk":"Wycena zależy od liczby procesów, ról, integracji i stanu danych do przeniesienia.",
  "related":[["web-development","Aplikacje i systemy dla firm"],["api-integrations","Integracje API"],["web-applications","Tworzenie aplikacji webowych"]],
  "cta":"Omów własny CRM"
 }
}
MRSEO_PL_MARKET
,true,512,JSON_THROW_ON_ERROR);
}
