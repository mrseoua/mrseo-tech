<?php
if(!defined('ABSPATH'))exit;

function mrseo_pl_development_services(){
 static $pages=null;
 return $pages??=json_decode(<<<'MRSEO_PL_DEV'
{
 "business-automation":{
  "title":"Automatyzacja procesów biznesowych | MrSeo.tech",
  "description":"Automatyzujemy powtarzalne procesy w firmach: obieg zgłoszeń i zamówień, przydział zadań, akceptacje oraz obsługę wyjątków.",
  "kicker":"AUTOMATYZACJA PROCESÓW BIZNESOWYCH",
  "hero":["Proces stoi, gdy ktoś nie przepisze danych?","Automatyzujemy powtarzalne kroki."],
  "lead":"Łączymy formularze, systemy sprzedaży i narzędzia zespołu tak, aby zgłoszenia, zamówienia i zadania trafiały do właściwej osoby bez ręcznego przekazywania.",
  "intro":"Które czynności opłaca się zautomatyzować?",
  "introText":"Porównujemy częstotliwość, czas i koszt pomyłek. Dobieramy pierwszy proces do wdrożenia na podstawie tych danych.",
  "problems":[["Zgłoszenia krążą między skrzynkami","Bez właściciela trudno ustalić, kto ma odpowiedzieć i do kiedy.","Po zgłoszeniu tworzymy zadanie z właścicielem, terminem i statusem."],["Dane trzeba wpisywać w kilku systemach","Rozbieżne wersje zamówienia powodują poprawki i opóźnienia.","Ustalamy źródło danych i zapisujemy wynik synchronizacji oraz wyjątki."],["Akceptacje zatrzymują pracę","Zespół czeka na decyzję, ale nie ma przypomnienia ani historii.","Wprowadzamy reguły akceptacji z powiadomieniem i zapisem decyzji."]],
  "process":[["Rozpisanie procesu","Wybieramy zdarzenie startowe, odpowiedzialności i etapy wymagające decyzji."],["Wdrożenie reguł i połączeń","Łączymy uzgodnione narzędzia i ustawiamy reakcję na brak danych lub błąd."],["Odbiór na rzeczywistych scenariuszach","Sprawdzamy poprawny przebieg, duplikat, odrzucenie i ponowienie czynności."]],
  "outcomes":[["Działający obieg pracy","Uzgodnione zdarzenie uruchamia kontrolowany obieg, a pracownik widzi status i wyjątki."]],
  "risk":"Zakres zależy od dostępu do używanych systemów i stabilności reguł procesu.",
  "example":["Przykład","Zespół ręcznie dzieli nowe zlecenia według regionu.","Reguły przydzielają typowe zlecenia, a niepełne wpisy trafiają do kolejki wyjaśnień."],
  "faq":[["Czy musimy wymienić obecne programy?","Zwykle zaczynamy od narzędzi, które już macie. Przed wdrożeniem sprawdzamy ich możliwości integracji."],["Co stanie się po błędzie?","Wstrzymujemy dany krok lub ponawiamy go według ustalonych reguł. Osoba odpowiedzialna dostaje informację o wyjątku."],["Czy można zacząć od jednego procesu?","Tak. Ustalamy granice pilotażu i kryteria odbioru przed rozwijaniem kolejnych obiegów."]],
  "cta":"Omów automatyzację procesu",
  "related":[["api-integrations","Integracje API i ERP"],["ai-agents","Agenci AI dla firm"],["business-dashboards","Dashboardy biznesowe"]]
 },
 "ai-agents":{
  "title":"Agenci AI dla firm – projektowanie i wdrożenie | MrSeo.tech",
  "description":"Projektujemy agentów AI do konkretnych zadań firmowych. Ustalamy źródła danych, uprawnienia, akceptację działań i testy jakości.",
  "kicker":"AGENCI AI DLA FIRM",
  "hero":["Agent AI do konkretnego zadania.","Działania pod kontrolą zespołu."],
  "lead":"Tworzymy agentów AI, którzy mogą zebrać dane z dopuszczonych źródeł, przygotować propozycję lub uruchomić uzgodniony krok. Zespół zatwierdza działania wymagające decyzji.",
  "intro":"Jak przydzielić agentowi pracę, którą da się sprawdzić?",
  "introText":"Zaczynamy od jasno określonego zadania i ustalamy, jak ocenić wynik oraz kiedy agent ma przerwać pracę.",
  "problems":[["Zadanie jest zbyt ogólne","Każdy inaczej rozumie, co agent ma zrobić z otrzymanym zgłoszeniem.","Definiujemy wejście, oczekiwany wynik i przykłady spraw wykraczających poza zakres."],["Model sięga po nieaktualne dane","Nie da się uzasadnić rekomendacji na podstawie właściwej wersji dokumentu.","Ograniczamy źródła, kontrolujemy ich dostępność i zapisujemy podstawę odpowiedzi."],["Agent ma zbyt szerokie uprawnienia","Automatyczna akcja mogłaby zmienić dane bez weryfikacji człowieka.","Rozdzielamy odczyt, propozycję i zapis. Zmiany o większym skutku wymagają zatwierdzenia."]],
  "process":[["Wybór zadania i próbki","Przygotowujemy typowe sprawy, błędne wejścia oraz oczekiwane decyzje."],["Podłączenie danych i narzędzi","Nadajemy minimalne uprawnienia oraz wyznaczamy kroki wymagające akceptacji."],["Testy jakości i przekazanie do obsługi","Sprawdzamy trafność, brak danych, koszt wywołań i zapis wykonanych operacji."]],
  "outcomes":[["Agent z ustalonym zakresem","Zespół dostaje wdrożone zadanie, dziennik działań i instrukcję obsługi wyjątków."]],
  "risk":"Zakres zależy od jakości danych, zasad ich przetwarzania i dostępów do narzędzi.",
  "example":["Przykład","Handlowiec przed rozmową zbiera dane o kliencie z kilku źródeł.","Agent przygotowuje sprawdzalne podsumowanie. Handlowiec ocenia materiał przed użyciem."],
  "faq":[["Co odróżnia agenta AI od chatbota?","Agent wykonuje ograniczone zadanie przy użyciu wybranych narzędzi. Chatbot prowadzi rozmowę i przekazuje ją do obsługi, gdy trzeba."],["Czy agent może działać bez zatwierdzenia?","Tylko w uzgodnionych krokach. Uprawnienia i punkty akceptacji wynikają z ryzyka zmiany danych."],["Jak sprawdzicie jakość?","Przed wdrożeniem porównujemy wyniki na próbce spraw, również wtedy, gdy danych brakuje lub instrukcje są niejednoznaczne."]],
  "cta":"Omów zadanie dla agenta AI",
  "related":[["business-automation","Automatyzacja procesów"],["chatbot-development","Tworzenie chatbotów"],["api-integrations","Integracje API"]]
 },
 "chatbot-development":{
  "title":"Tworzenie chatbotów dla firm | MrSeo.tech",
  "description":"Tworzymy chatboty do obsługi powtarzalnych pytań na stronach i w sklepach. Projektujemy dialog, przekazanie do człowieka i pomiar rozmów.",
  "kicker":"TWORZENIE CHATBOTÓW DLA FIRM",
  "hero":["Klienci wracają z tymi samymi pytaniami?","Chatbot odpowiada i przekazuje sprawę dalej."],
  "lead":"Projektujemy chatboty dla stron i sklepów. Pomagają znaleźć informacje o ofercie, zebrać dane potrzebne do zgłoszenia lub przekazać rozmowę pracownikowi wraz z kontekstem.",
  "intro":"Gdzie chatbot może odciążyć obsługę klienta?",
  "introText":"Wybieramy pytania i scenariusze z rzeczywistych rozmów, uwzględniając sytuacje wymagające decyzji pracownika.",
  "problems":[["Pytania powtarzają się po godzinach","Klient szuka informacji o dostawie albo terminie, gdy zespół jest niedostępny.","Tworzymy krótkie odpowiedzi oparte na zatwierdzonych źródłach."],["Bot odsyła klienta do kolejnej kolejki","Pracownik dostaje rozmowę bez danych potrzebnych do zajęcia się sprawą.","Przekazujemy wątek do właściwego kanału razem z podsumowaniem i danymi podanymi przez klienta."],["Treści zmieniają się bez aktualizacji bota","Nieaktualna odpowiedź podaje zły termin lub warunek.","Ustalamy właściciela treści oraz sposób zmian, a odpowiedzi testujemy przed wdrożeniem."]],
  "process":[["Projekt rozmowy","Wybieramy najczęstsze pytania, przebieg dialogu i moment przekazania pracownikowi."],["Implementacja i integracja","Podłączamy źródła treści, odpowiedni kanał i przekazywanie zgłoszeń."],["Test dialogu i przekazanie","Sprawdzamy polskie sformułowania, pytania spoza zakresu, zgody i drogę do człowieka."]],
  "outcomes":[["Chatbot gotowy do obsługi pytań","Zespół otrzymuje uzgodnione dialogi, drogę eskalacji oraz instrukcję aktualizacji odpowiedzi."]],
  "risk":"Kanał, retencję treści rozmów i przetwarzanie danych uzgadniamy przed wdrożeniem.",
  "example":["Przykład","Obsługa sklepu wciąż odpowiada na pytania o warunki zwrotu.","Chatbot podaje zatwierdzone zasady i kieruje sprawy indywidualne do zespołu wraz z kontekstem."],
  "faq":[["Czy chatbot musi używać modelu AI?","Nie. Dobieramy dialog oparty na regułach, wyszukiwanie w wiedzy lub model językowy do wybranego zadania."],["Co jeśli klient potrzebuje pracownika?","Ustalamy prostą ścieżkę przekazania rozmowy z informacją o kolejnych krokach."],["Jak zmienimy odpowiedzi po wdrożeniu?","Wskazujemy źródło treści i opisujemy, jak wprowadzić zmianę oraz sprawdzić jej efekt."]],
  "cta":"Omów chatbot dla firmy",
  "related":[["ai-agents","Agenci AI dla firm"],["business-automation","Automatyzacja procesów"],["crm-development","Dedykowany CRM"]]
 },
 "business-dashboards":{
  "title":"Dashboardy biznesowe i automatyzacja raportowania | MrSeo.tech",
  "description":"Budujemy dashboardy biznesowe na uzgodnionych danych. Łączymy źródła, definiujemy wskaźniki i automatyzujemy aktualizację raportów.",
  "kicker":"DASHBOARDY BIZNESOWE I RAPORTOWANIE",
  "hero":["Dashboard biznesowy dla zespołu.","Najważniejsze liczby pod ręką."],
  "lead":"Budujemy dashboardy sprzedaży i operacji na danych z uzgodnionych systemów. Porządkujemy definicje wskaźników i automatyzujemy odświeżanie raportu.",
  "intro":"Których liczb potrzebujesz do podjęcia decyzji?",
  "introText":"Dobieramy kilka wskaźników do pracy zespołu, a potem sprawdzamy ich źródła i sposób liczenia.",
  "problems":[["Zespół ręcznie składa cykliczny raport","Eksporty z różnych miejsc zajmują czas i łatwo je pomylić.","Łączymy zatwierdzone źródła i przygotowujemy zadanie odświeżania."],["Każdy dział liczy wynik inaczej","Raporty różnią się przez zwroty, daty i definicje statusów.","Zapisujemy definicje i uzgadniamy wyniki na próbce danych."],["Opóźnione dane wyglądają na aktualne","Na wykresie nie widać, że ostatni import się nie powiódł.","Pokazujemy czas aktualizacji i informujemy opiekuna o błędzie zasilania."]],
  "process":[["Wskaźniki i dostęp do danych","Ustalamy odbiorców, decyzje, definicje oraz dostępność systemów."],["Widoki i automatyzacja raportowania","Łączymy dane, budujemy filtry i konfigurujemy harmonogram aktualizacji."],["Weryfikacja i przekazanie","Porównujemy wyniki ze źródłami i sprawdzamy uprawnienia oraz sygnały błędu."]],
  "outcomes":[["Dashboard z opisanymi danymi","Zespół dostaje widoki, definicje wskaźników oraz sprawdzony proces aktualizacji raportu."]],
  "risk":"Częstotliwość odświeżania i poziom szczegółowości zależą od danych oraz uprawnień.",
  "example":["Przykład","Kierownik co tydzień uzgadnia zamówienia, zwroty i koszty w trzech arkuszach.","Raport aktualizuje zestawienie według uzgodnionych definicji i oznacza ostatnie poprawne zasilenie."],
  "faq":[["Czy dashboard może pobierać dane z ERP lub CRM?","Tak, jeśli system zapewnia dostęp przez API, eksport lub inne uzgodnione źródło. Weryfikujemy dostęp przed wyceną."],["Jak często odświeża się raport?","Ustalamy rytm przydatny dla zespołu i możliwy przy dostępnych źródłach, limitach oraz budżecie."],["Czy naprawicie pomiar GA4?","To odrębny zakres. Możemy najpierw sprawdzić źródła raportu, a konfigurację zdarzeń zaplanować osobno."]],
  "cta":"Omów dashboard i raporty",
  "related":[["analytics","Analityka internetowa"],["ga4-conversions","Wdrożenie GA4"],["business-automation","Automatyzacja procesów"]]
 },
 "client-portals":{
  "title":"Tworzenie portali klienta i portali B2B | MrSeo.tech",
  "description":"Tworzymy portale klienta i B2B na zamówienie. Klienci widzą własne zamówienia, dokumenty i zgłoszenia, a zespół zarządza rolami i dostępem.",
  "kicker":"PORTALE KLIENTA I PORTALE B2B",
  "hero":["Tworzenie portali klienta i B2B.","Zamówienia i dokumenty w jednym miejscu."],
  "lead":"Budujemy strefy samoobsługi dla klientów i partnerów. Po zalogowaniu mogą sprawdzić status zamówienia, pobrać dokument albo dodać zgłoszenie. Zakres dobieramy do procesu i uprawnień.",
  "intro":"Co klient może załatwić bez kontaktu z obsługą?",
  "introText":"Wybieramy najczęstsze sprawy i sprawdzamy, które informacje można udostępnić w portalu.",
  "problems":[["Klienci pytają o etap realizacji","Obsługa sprawdza status zamówienia i za każdym razem odpisuje ręcznie.","Portal pokazuje zatwierdzony status z systemu zamówień i datę ostatniej aktualizacji."],["Dokumenty znikają w korespondencji","Trudno znaleźć aktualną fakturę, protokół lub odpowiedź na zgłoszenie.","Pokazujemy właściwe dokumenty i historię spraw w koncie kontrahenta."],["Wspólne loginy utrudniają kontrolę","Zespół nie wie, kto pobrał plik lub do jakich danych ma dostęp.","Nadajemy użytkownikom indywidualne konta i testujemy odseparowanie danych firm."]],
  "process":[["Role oraz zakres samoobsługi","Ustalamy, co widzi klient, opiekun i administrator oraz jakie działania przysługują każdej roli."],["Widoki i integracje","Budujemy pulpit, dokumenty i zgłoszenia, a dane z CRM lub ERP pobieramy w uzgodnionym zakresie."],["Odbiór na kontach testowych","Sprawdzamy logowanie, zmianę uprawnień, dokumenty i aktualizację statusu dla dwóch niezależnych firm."]],
  "outcomes":[["Portal z przetestowanymi rolami","Klienci mają dostęp do własnych spraw i dokumentów, a obsługa dostaje zasady zarządzania kontami."]],
  "risk":"Zakres integracji i uprawnień uzgadniamy przed projektem.",
  "example":["Przykład","Kontrahent potrzebuje statusu zlecenia i ostatniego protokołu.","W strefie klienta znajduje aktualny status i pobiera własny dokument."],
  "faq":[["Czy portal zastąpi wewnętrzny CRM?","Portal służy klientom i partnerom. Może korzystać z zatwierdzonych danych CRM, a obsługa nadal pracuje w swoim systemie."],["Czy przedstawiciele partnera mogą mieć różne role?","Tak. Ustalamy odrębne uprawnienia, np. do składania zgłoszeń, dokumentów i zarządzania użytkownikami."],["Czy można zacząć od statusów i dokumentów?","Tak. Możemy odebrać pierwszy zakres na uzgodnionych scenariuszach, a potem dodać kolejne funkcje."]],
  "cta":"Omów portal klienta",
  "related":[["crm-development","Dedykowany CRM"],["api-integrations","Integracje API i ERP"],["web-applications","Dedykowane aplikacje webowe"]]
 }
}
MRSEO_PL_DEV
 ,true,512,JSON_THROW_ON_ERROR);
}
