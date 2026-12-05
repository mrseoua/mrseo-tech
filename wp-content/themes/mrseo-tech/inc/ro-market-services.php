<?php
if(!defined('ABSPATH'))exit;

/** Romanian service copy for the original Ukrainian renderers. */
function mrseo_ro_market_services(){
 return json_decode(<<<'MRSEO_RO_MARKET'
{
  "seo": {
    "title": "Servicii SEO pentru firme | MrSeo.tech",
    "description": "Verificăm ce caută clienții, ce pagini găsesc și unde se opresc. Prioritizăm și aplicăm îmbunătățirile convenite, apoi urmărim datele disponibile.",
    "kicker": "VIZIBILITATE ÎN GOOGLE",
    "hero": [
      "SEO pentru firme.",
      "Ajutăm clienții să găsească serviciul potrivit."
    ],
    "lead": "Verificăm ce caută clienții, ce pagini găsesc și unde se opresc. Prioritizăm și aplicăm îmbunătățirile convenite, apoi urmărim datele disponibile.",
    "intro": "Ce îi împiedică pe clienți să ajungă la ofertă?",
    "introText": "O firmă de instalații publică montajul și mentenanța pe aceeași pagină.",
    "problems": [
      [
        "Ofertă răspândită",
        "Același serviciu apare în pagini cu denumiri diferite.",
        "Grupăm căutările și stabilim pagina care trebuie să răspundă fiecărei intenții."
      ],
      [
        "Servicii ascunse",
        "Paginile rămase în afara meniului sunt greu de găsit.",
        "Verificăm traseele și adăugăm legături spre paginile importante."
      ],
      [
        "Vizite fără cereri",
        "Oferta răspunde unei căutări, dar formularul este greu de găsit pe telefon.",
        "Clarificăm pagina și testăm o cerere de ofertă."
      ]
    ],
    "process": [
      [
        "Ofertă răspândită",
        "Grupăm căutările și stabilim pagina care trebuie să răspundă fiecărei intenții."
      ],
      [
        "Servicii ascunse",
        "Verificăm traseele și adăugăm legături spre paginile importante."
      ],
      [
        "Vizite fără cereri",
        "Clarificăm pagina și testăm o cerere de ofertă."
      ]
    ],
    "outcomes": [
      [
        "Fișă de lucru pentru fiecare pagină",
        "Primești prioritățile, modificările efectuate și indicatorii pe care îi poți urmări."
      ],
      [
        "Servicii ascunse",
        "Verificăm traseele și adăugăm legături spre paginile importante."
      ],
      [
        "Vizite fără cereri",
        "Clarificăm pagina și testăm o cerere de ofertă."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O firmă de instalații publică montajul și mentenanța pe aceeași pagină.",
      "Separăm serviciile când datele arată că oamenii le caută și le aleg diferit.",
      "Primești prioritățile, modificările efectuate și indicatorii pe care îi poți urmări."
    ],
    "faq": [
      [
        "Care sunt indicatorii utili?",
        "Urmărim afișările, accesările și cererile măsurabile pe paginile lucrate."
      ],
      [
        "Există și o etapă de analiză?",
        "Poți începe cu auditul pentru un diagnostic mai larg sau cu o consultanță pentru o decizie punctuală."
      ],
      [
        "Cine publică schimbările?",
        "Stabilim de la început ce putem implementa noi și ce rămâne în sarcina echipei tale."
      ]
    ],
    "risk": "Începem cu paginile care pot răspunde cererilor relevante pentru firmă.",
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "seo-consulting",
        ""
      ],
      [
        "technical-seo",
        ""
      ]
    ],
    "cta": "Discută vizibilitatea site-ului"
  },
  "seo-audit": {
    "title": "Audit SEO cu priorități de remediere | MrSeo.tech",
    "description": "Analizăm paginile, legăturile și datele din Search Console. Primești exemple de adrese afectate, priorități și instrucțiuni pentru fiecare verificare.",
    "kicker": "DIAGNOSTIC SEO",
    "hero": [
      "Audit SEO.",
      "Află ce merită remediat întâi."
    ],
    "lead": "Analizăm paginile, legăturile și datele din Search Console. Primești exemple de adrese afectate, priorități și instrucțiuni pentru fiecare verificare.",
    "intro": "Care dintre probleme afectează paginile importante?",
    "introText": "Un site are mai multe semnale de avertizare după o schimbare de temă.",
    "problems": [
      [
        "Pagină dispărută",
        "O adresă de serviciu nu mai apare după o modificare.",
        "Comparăm răspunsul serverului, legăturile și starea raportată de Google."
      ],
      [
        "Avertismente greu de interpretat",
        "Instrumentele listează erori fără să explice importanța fiecăreia.",
        "Verificăm ce pagini sunt afectate și dacă există o piedică reală."
      ],
      [
        "Căutări suprapuse",
        "Două pagini despre aceeași ofertă concurează pentru aceleași rezultate.",
        "Comparăm întrebările, titlurile și conținutul paginilor."
      ]
    ],
    "process": [
      [
        "Pagină dispărută",
        "Comparăm răspunsul serverului, legăturile și starea raportată de Google."
      ],
      [
        "Avertismente greu de interpretat",
        "Verificăm ce pagini sunt afectate și dacă există o piedică reală."
      ],
      [
        "Căutări suprapuse",
        "Comparăm întrebările, titlurile și conținutul paginilor."
      ]
    ],
    "outcomes": [
      [
        "Raport gata de folosit",
        "Predăm dovezi, ordinea recomandată și un test de acceptanță pentru fiecare remediere."
      ],
      [
        "Avertismente greu de interpretat",
        "Verificăm ce pagini sunt afectate și dacă există o piedică reală."
      ],
      [
        "Căutări suprapuse",
        "Comparăm întrebările, titlurile și conținutul paginilor."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un site are mai multe semnale de avertizare după o schimbare de temă.",
      "Arătăm exact ce pagini sunt afectate, cum se reproduce problema și cine o poate remedia.",
      "Predăm dovezi, ordinea recomandată și un test de acceptanță pentru fiecare remediere."
    ],
    "faq": [
      [
        "Include implementarea?",
        "Auditul include diagnosticul și instrucțiunile. Intervenția tehnică se poate comanda separat."
      ],
      [
        "Pot folosi raportul cu dezvoltatorul meu?",
        "Da. Fiecare constatare descrie ce trebuie schimbat și cum se poate verifica."
      ],
      [
        "Este obligatoriu accesul la Search Console?",
        "Putem începe cu paginile publice. Datele din cont clarifică problemele de indexare și evoluția lor."
      ]
    ],
    "risk": "Estimăm volumul după accesul la date și numărul de pagini de verificat.",
    "related": [
      [
        "technical-seo",
        ""
      ],
      [
        "seo-consulting",
        ""
      ],
      [
        "seo",
        ""
      ]
    ],
    "cta": "Cere un audit SEO"
  },
  "ecommerce-seo": {
    "title": "SEO pentru magazine online și categorii de produse | MrSeo.tech",
    "description": "Verificăm structura categoriilor, filtrele, variantele și produsele indisponibile. Prioritizăm paginile care răspund căutărilor cumpărătorilor.",
    "kicker": "VIZIBILITATEA CATALOGULUI",
    "hero": [
      "SEO pentru magazine online.",
      "Fă produsele mai ușor de găsit."
    ],
    "lead": "Verificăm structura categoriilor, filtrele, variantele și produsele indisponibile. Prioritizăm paginile care răspund căutărilor cumpărătorilor.",
    "intro": "Ce blochează accesul la categorii și produse?",
    "introText": "Un magazin cu articole sportive are categorii filtrate după mărime și utilizare.",
    "problems": [
      [
        "Filtre cu multe adrese",
        "Filtrarea generează combinații aproape identice.",
        "Identificăm filtrele utile în căutare și stabilim reguli pentru rest."
      ],
      [
        "Categorii greu de găsit",
        "Meniul și legăturile interne duc rar la categoriile cu cerere.",
        "Reconstruim traseele pornind de la căutări și stoc."
      ],
      [
        "Produse retrase",
        "O pagină cu vizite dispare când se termină stocul.",
        "Definim când păstrăm adresa și când trimitem utilizatorul la un înlocuitor."
      ]
    ],
    "process": [
      [
        "Filtre cu multe adrese",
        "Identificăm filtrele utile în căutare și stabilim reguli pentru rest."
      ],
      [
        "Categorii greu de găsit",
        "Reconstruim traseele pornind de la căutări și stoc."
      ],
      [
        "Produse retrase",
        "Definim când păstrăm adresa și când trimitem utilizatorul la un înlocuitor."
      ]
    ],
    "outcomes": [
      [
        "Reguli pentru catalog",
        "Primești paginile prioritare, regulile de indexare și verificări pentru produse active, epuizate și retrase."
      ],
      [
        "Categorii greu de găsit",
        "Reconstruim traseele pornind de la căutări și stoc."
      ],
      [
        "Produse retrase",
        "Definim când păstrăm adresa și când trimitem utilizatorul la un înlocuitor."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin cu articole sportive are categorii filtrate după mărime și utilizare.",
      "Comparăm căutările și alegem paginile care merită să apară în rezultate.",
      "Primești paginile prioritare, regulile de indexare și verificări pentru produse active, epuizate și retrase."
    ],
    "faq": [
      [
        "Lucrați și cu un catalog mare?",
        "Analizăm mai întâi eșantioane din categoriile cu mize comerciale diferite."
      ],
      [
        "Ce se întâmplă cu produsele epuizate?",
        "Tratăm separat produsele care revin în stoc și pe cele retrase definitiv."
      ],
      [
        "Se poate comanda o intervenție pe platformă?",
        "Da. Pentru Shopify și WordPress există servicii cu verificări specifice."
      ]
    ],
    "risk": "Alegem un eșantion care acoperă categorii, produse și situații de stoc diferite.",
    "related": [
      [
        "shopify-seo",
        ""
      ],
      [
        "wordpress-seo",
        ""
      ],
      [
        "catalog-automation",
        ""
      ]
    ],
    "cta": "Discută vizibilitatea catalogului"
  },
  "google-ads": {
    "title": "Administrare campanii Google Ads | MrSeo.tech",
    "description": "Administrăm campanii Google Ads în funcție de oferta, bugetul și cererile pe care le poți măsura. Verificăm publicitatea până la pagina de destinație.",
    "kicker": "PUBLICITATE ÎN GOOGLE",
    "hero": [
      "Campanii Google Ads.",
      "Vezi ce aduce bugetul investit."
    ],
    "lead": "Administrăm campanii Google Ads în funcție de oferta, bugetul și cererile pe care le poți măsura. Verificăm publicitatea până la pagina de destinație.",
    "intro": "Pentru ce căutări merită să plătești?",
    "introText": "Un furnizor primește multe clicuri pe căutări despre reparații pe care nu le oferă.",
    "problems": [
      [
        "Buget consumat pe căutări nepotrivite",
        "Anunțurile apar și pentru persoane care caută informații sau locuri de muncă.",
        "Revizuim termenii declanșați și excludem căutările nepotrivite."
      ],
      [
        "Prea multe conversii raportate",
        "Un formular ori un apel se înregistrează de mai multe ori.",
        "Testăm ce se raportează și alegem acțiunile utile pentru campanie."
      ],
      [
        "Vizite care nu duc la ofertă",
        "Anunțul trimite spre o pagină prea generală.",
        "Alegem pagina care răspunde căutării și verificăm cererea pe telefon."
      ]
    ],
    "process": [
      [
        "Buget consumat pe căutări nepotrivite",
        "Revizuim termenii declanșați și excludem căutările nepotrivite."
      ],
      [
        "Prea multe conversii raportate",
        "Testăm ce se raportează și alegem acțiunile utile pentru campanie."
      ],
      [
        "Vizite care nu duc la ofertă",
        "Alegem pagina care răspunde căutării și verificăm cererea pe telefon."
      ]
    ],
    "outcomes": [
      [
        "Raport legat de obiectiv",
        "Predăm modificările, cheltuielile și acțiunile relevante pe care le putem verifica."
      ],
      [
        "Prea multe conversii raportate",
        "Testăm ce se raportează și alegem acțiunile utile pentru campanie."
      ],
      [
        "Vizite care nu duc la ofertă",
        "Alegem pagina care răspunde căutării și verificăm cererea pe telefon."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un furnizor primește multe clicuri pe căutări despre reparații pe care nu le oferă.",
      "Revizuim termenii, zona și anunțurile, apoi comparăm cererile utile.",
      "Predăm modificările, cheltuielile și acțiunile relevante pe care le putem verifica."
    ],
    "faq": [
      [
        "Administrați și reclame pe rețele sociale?",
        "Acest serviciu acoperă campanii din Google Ads."
      ],
      [
        "Cum se împarte bugetul?",
        "Stabilim separat cheltuielile cu reclamele și costul administrării."
      ],
      [
        "Pot începe cu o verificare independentă?",
        "Da. Auditul examinează contul și indică prioritățile fără administrare continuă."
      ]
    ],
    "risk": "Stabilim împreună obiectivele, bugetul și acțiunile pe care le putem măsura.",
    "related": [
      [
        "google-ads-audit",
        ""
      ],
      [
        "performance-max",
        ""
      ],
      [
        "local-google-ads",
        ""
      ]
    ],
    "cta": "Discută campaniile Google Ads"
  },
  "online-shop-development": {
    "title": "Creare magazine online pentru firme | MrSeo.tech",
    "description": "Construim catalogul, coșul și finalizarea comenzii în jurul produselor și regulilor tale. Testăm operațiunile esențiale înainte de lansare.",
    "kicker": "DEZVOLTARE E-COMMERCE",
    "hero": [
      "Creare magazin online.",
      "Verificăm drumul de la produs la comandă."
    ],
    "lead": "Construim catalogul, coșul și finalizarea comenzii în jurul produselor și regulilor tale. Testăm operațiunile esențiale înainte de lansare.",
    "intro": "De ce are nevoie magazinul ca să poată vinde?",
    "introText": "Un magazin de accesorii vinde produse simple și seturi cu mai multe variante.",
    "problems": [
      [
        "Catalog greu de administrat",
        "Prețurile și variantele se gestionează în fișiere separate.",
        "Proiectăm câmpuri de produs și verificăm importul cu un lot mic."
      ],
      [
        "Confuzie la livrare",
        "Cumpărătorul vede costurile prea târziu.",
        "Configurăm opțiunile convenite și verificăm prețul afișat înainte de comandă."
      ],
      [
        "Comenzi preluate manual",
        "Echipa trebuie să copieze fiecare comandă în alt tabel.",
        "Verificăm ce poate fi preluat printr-un export sau o integrare documentată."
      ]
    ],
    "process": [
      [
        "Catalog greu de administrat",
        "Proiectăm câmpuri de produs și verificăm importul cu un lot mic."
      ],
      [
        "Confuzie la livrare",
        "Configurăm opțiunile convenite și verificăm prețul afișat înainte de comandă."
      ],
      [
        "Comenzi preluate manual",
        "Verificăm ce poate fi preluat printr-un export sau o integrare documentată."
      ]
    ],
    "outcomes": [
      [
        "Magazin verificat înainte de predare",
        "Primești catalogul configurat, instrucțiuni de administrare și rezultate pentru comenzile de probă."
      ],
      [
        "Confuzie la livrare",
        "Configurăm opțiunile convenite și verificăm prețul afișat înainte de comandă."
      ],
      [
        "Comenzi preluate manual",
        "Verificăm ce poate fi preluat printr-un export sau o integrare documentată."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin de accesorii vinde produse simple și seturi cu mai multe variante.",
      "Încercăm cumpărarea din ambele categorii și verificăm datele ajunse la echipă.",
      "Primești catalogul configurat, instrucțiuni de administrare și rezultate pentru comenzile de probă."
    ],
    "faq": [
      [
        "Ce platforme folosiți?",
        "Dezvoltăm magazine în Shopify și WooCommerce. Alegerea depinde de catalog și echipă."
      ],
      [
        "Puteți folosi un furnizor existent?",
        "Îi verificăm documentația, costurile și condițiile înainte să îl includem."
      ],
      [
        "Este necesar ca produsele să fie gata?",
        "Putem începe cu un eșantion complet și stabili formatul pentru restul catalogului."
      ]
    ],
    "risk": "Verificăm furnizorii de plăți și livrare conveniți înainte de a-i include.",
    "related": [
      [
        "woocommerce-shopify-stores",
        ""
      ],
      [
        "shopify-development",
        ""
      ],
      [
        "woocommerce-development",
        ""
      ]
    ],
    "cta": "Cere o ofertă pentru magazin"
  },
  "website-design": {
    "title": "Creare site-uri web profesionale | MrSeo.tech",
    "description": "Construim site-uri cu pagini de ofertă, informații clare și formulare ușor de folosit. Încercăm traseele importante pe telefon și calculator.",
    "kicker": "SITE-URI PENTRU FIRME",
    "hero": [
      "Creare site web.",
      "Ajutăm vizitatorii să ceară o ofertă."
    ],
    "lead": "Construim site-uri cu pagini de ofertă, informații clare și formulare ușor de folosit. Încercăm traseele importante pe telefon și calculator.",
    "intro": "Ce trebuie să afle un client înainte să te contacteze?",
    "introText": "Un cabinet tehnic oferă expertize și verificări la fața locului.",
    "problems": [
      [
        "Ofertă greu de înțeles",
        "Toate serviciile apar într-un singur text lung.",
        "Structurăm paginile după întrebările care preced o cerere."
      ],
      [
        "Prezentare greu de actualizat",
        "Fiecare schimbare de text depinde de cineva din exterior.",
        "Alegem ce poate edita echipa și pregătim un exemplu de actualizare."
      ],
      [
        "Contact ascuns pe telefon",
        "Numărul și formularul sunt greu de găsit pe ecrane mici.",
        "Testăm apelul și trimiterea unei cereri de pe telefon."
      ]
    ],
    "process": [
      [
        "Ofertă greu de înțeles",
        "Structurăm paginile după întrebările care preced o cerere."
      ],
      [
        "Prezentare greu de actualizat",
        "Alegem ce poate edita echipa și pregătim un exemplu de actualizare."
      ],
      [
        "Contact ascuns pe telefon",
        "Testăm apelul și trimiterea unei cereri de pe telefon."
      ]
    ],
    "outcomes": [
      [
        "Site cu pagini ușor de administrat",
        "Predăm paginile agreate, accesul de editare și o verificare a formularului."
      ],
      [
        "Prezentare greu de actualizat",
        "Alegem ce poate edita echipa și pregătim un exemplu de actualizare."
      ],
      [
        "Contact ascuns pe telefon",
        "Testăm apelul și trimiterea unei cereri de pe telefon."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un cabinet tehnic oferă expertize și verificări la fața locului.",
      "Punem cerințele și formularul lângă fiecare tip de serviciu și testăm traseele.",
      "Predăm paginile agreate, accesul de editare și o verificare a formularului."
    ],
    "faq": [
      [
        "Faceți și magazine online?",
        "Da. Magazinul are un proiect separat pentru catalog și comenzi."
      ],
      [
        "Poate echipa să schimbe singură textele?",
        "Stabilim câmpurile editabile și exersăm o actualizare înainte de predare."
      ],
      [
        "Cine se ocupă de materialele inițiale?",
        "Stabilim ce informații și fotografii poate pune la dispoziție echipa ta și ce redactăm noi."
      ]
    ],
    "risk": "Stabilim paginile și materialele pe care le poate pune la dispoziție firma ta.",
    "related": [
      [
        "service-websites",
        ""
      ],
      [
        "wordpress-development",
        ""
      ],
      [
        "corporate-websites",
        ""
      ]
    ],
    "cta": "Discută proiectul site-ului"
  },
  "web-development": {
    "title": "Dezvoltare web pentru procese de afaceri | MrSeo.tech",
    "description": "Dezvoltăm aplicații, portaluri și integrări pentru operațiuni pe care un site de prezentare nu le poate gestiona. Începem cu un flux care poate fi testat.",
    "kicker": "SISTEME ȘI APLICAȚII",
    "hero": [
      "Dezvoltare web.",
      "Pune datele și echipa la un loc."
    ],
    "lead": "Dezvoltăm aplicații, portaluri și integrări pentru operațiuni pe care un site de prezentare nu le poate gestiona. Începem cu un flux care poate fi testat.",
    "intro": "Ce se pierde când echipa lucrează în mai multe sisteme?",
    "introText": "O firmă tehnică distribuie solicitările manual și primește aceeași cerere pe două canale.",
    "problems": [
      [
        "Date introduse de două ori",
        "Aceeași comandă este copiată între aplicații.",
        "Verificăm sursa și proiectăm transferul cu un identificator stabil."
      ],
      [
        "Acces prea larg",
        "Utilizatorii văd informații de care nu au nevoie.",
        "Definim roluri și verificăm ce poate vedea fiecare cont."
      ],
      [
        "Stare greu de urmărit",
        "Echipa întreabă prin e-mail cine trebuie să preia o cerere.",
        "Punem stările și responsabilitățile într-un flux verificabil."
      ]
    ],
    "process": [
      [
        "Date introduse de două ori",
        "Verificăm sursa și proiectăm transferul cu un identificator stabil."
      ],
      [
        "Acces prea larg",
        "Definim roluri și verificăm ce poate vedea fiecare cont."
      ],
      [
        "Stare greu de urmărit",
        "Punem stările și responsabilitățile într-un flux verificabil."
      ]
    ],
    "outcomes": [
      [
        "Flux gata de testat",
        "Primești sistemul pentru fluxul agreat, regulile de acces și scenariile de acceptare."
      ],
      [
        "Acces prea larg",
        "Definim roluri și verificăm ce poate vedea fiecare cont."
      ],
      [
        "Stare greu de urmărit",
        "Punem stările și responsabilitățile într-un flux verificabil."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O firmă tehnică distribuie solicitările manual și primește aceeași cerere pe două canale.",
      "Pornim cu înregistrarea, atribuirea și verificarea unei cereri de probă.",
      "Primești sistemul pentru fluxul agreat, regulile de acces și scenariile de acceptare."
    ],
    "faq": [
      [
        "Se poate porni de la un prototip?",
        "Da. Alegem o etapă inițială pe care o pot încerca utilizatori reali."
      ],
      [
        "Puteți păstra aplicațiile existente?",
        "Verificăm interfețele și accesul la date înainte de a decide ce păstrăm."
      ],
      [
        "Este dezvoltarea același lucru cu realizarea unui site?",
        "Dezvoltarea acoperă procese, date și reguli. Site-ul de prezentare acoperă oferta publică."
      ]
    ],
    "risk": "Începem cu un traseu pe care echipa îl poate încerca pe date aprobate.",
    "related": [
      [
        "web-applications",
        ""
      ],
      [
        "custom-software",
        ""
      ],
      [
        "api-integrations",
        ""
      ]
    ],
    "cta": "Descrie fluxul de lucru"
  },
  "analytics": {
    "title": "Analiză web și performanță digitală | MrSeo.tech",
    "description": "Analizăm traficul, paginile și finalizarea cererilor sau comenzilor. Clarificăm limitele datelor și propunem ipoteze pe care le poți verifica.",
    "kicker": "DATE PENTRU DECIZII",
    "hero": [
      "Analiză web.",
      "Înțelege unde se pierd cererile."
    ],
    "lead": "Analizăm traficul, paginile și finalizarea cererilor sau comenzilor. Clarificăm limitele datelor și propunem ipoteze pe care le poți verifica.",
    "intro": "Ce poți afla din datele pe care le ai?",
    "introText": "Un magazin primește vizite mai multe, dar observă mai puține comenzi finalizate.",
    "problems": [
      [
        "Canale comparate incorect",
        "Rapoartele atribuie aceeași comandă unor canale diferite.",
        "Verificăm perioadele, definițiile și modul de atribuire."
      ],
      [
        "Scădere într-o singură etapă",
        "Vizitatorii ajung în coș, dar nu trec mai departe.",
        "Separăm situațiile după dispozitiv și tip de cumpărător."
      ],
      [
        "Schimbări fără reper",
        "Mai multe modificări au loc între două rapoarte.",
        "Notăm datele și folosim perioade comparabile înainte să tragem concluzii."
      ]
    ],
    "process": [
      [
        "Canale comparate incorect",
        "Verificăm perioadele, definițiile și modul de atribuire."
      ],
      [
        "Scădere într-o singură etapă",
        "Separăm situațiile după dispozitiv și tip de cumpărător."
      ],
      [
        "Schimbări fără reper",
        "Notăm datele și folosim perioade comparabile înainte să tragem concluzii."
      ]
    ],
    "outcomes": [
      [
        "Analiză și pași de verificare",
        "Primești sursele, observațiile documentate și un plan de testare cu limitele fiecărei comparații."
      ],
      [
        "Scădere într-o singură etapă",
        "Separăm situațiile după dispozitiv și tip de cumpărător."
      ],
      [
        "Schimbări fără reper",
        "Notăm datele și folosim perioade comparabile înainte să tragem concluzii."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin primește vizite mai multe, dar observă mai puține comenzi finalizate.",
      "Separăm dispozitivele și identificăm etapa pe care merită să o testăm întâi.",
      "Primești sursele, observațiile documentate și un plan de testare cu limitele fiecărei comparații."
    ],
    "faq": [
      [
        "Configurați și măsurarea de la zero?",
        "Pentru implementarea evenimentelor GA4 și GTM avem un serviciu separat."
      ],
      [
        "Pot folosi numai datele existente?",
        "Da. Marcăm întrebările la care nu putem răspunde fără date suplimentare."
      ],
      [
        "Raportul include recomandări?",
        "Da, fiecare recomandare este legată de o observație și de un mod de verificare."
      ]
    ],
    "risk": "Notăm sursele, perioadele comparabile și datele care lipsesc.",
    "related": [
      [
        "ga4-conversions",
        ""
      ],
      [
        "business-dashboards",
        ""
      ],
      [
        "store-conversion",
        ""
      ]
    ],
    "cta": "Cere o analiză a datelor"
  },
  "seo-consulting": {
    "title": "Consultanță SEO pentru decizii de business | MrSeo.tech",
    "description": "Discutăm o problemă SEO concretă, verificăm exemplele relevante și îți predăm decizia, acțiunile și criteriile de verificare în scris.",
    "kicker": "CONSULTANȚĂ PUNCTUALĂ",
    "hero": [
      "Consultanță SEO.",
      "Pleci cu o decizie și pașii următori."
    ],
    "lead": "Discutăm o problemă SEO concretă, verificăm exemplele relevante și îți predăm decizia, acțiunile și criteriile de verificare în scris.",
    "intro": "Ce decizie vrei să iei pentru site?",
    "introText": "Un comerciant vrea să lanseze o categorie pentru produse la comandă.",
    "problems": [
      [
        "Priorități în conflict",
        "Toate ideile par urgente înaintea unei lansări.",
        "Verificăm impactul și dependențele, apoi alegem ordinea."
      ],
      [
        "Pagină nouă sau pagină existentă",
        "Nu e clar dacă aceeași ofertă merită o adresă separată.",
        "Comparăm căutările și paginile care le satisfac."
      ],
      [
        "Decizie fără criteriu",
        "Echipa nu știe când intervenția a rezolvat problema.",
        "Notăm ce trebuie să observe după schimbare."
      ]
    ],
    "process": [
      [
        "Priorități în conflict",
        "Verificăm impactul și dependențele, apoi alegem ordinea."
      ],
      [
        "Pagină nouă sau pagină existentă",
        "Comparăm căutările și paginile care le satisfac."
      ],
      [
        "Decizie fără criteriu",
        "Notăm ce trebuie să observe după schimbare."
      ]
    ],
    "outcomes": [
      [
        "Decizia în scris",
        "Primești opțiunile discutate, recomandarea motivată și ce verifici înainte de implementare."
      ],
      [
        "Pagină nouă sau pagină existentă",
        "Comparăm căutările și paginile care le satisfac."
      ],
      [
        "Decizie fără criteriu",
        "Notăm ce trebuie să observe după schimbare."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un comerciant vrea să lanseze o categorie pentru produse la comandă.",
      "Verificăm căutările și datele categoriei actuale, apoi alegem o structură.",
      "Primești opțiunile discutate, recomandarea motivată și ce verifici înainte de implementare."
    ],
    "faq": [
      [
        "Este o analiză completă a site-ului?",
        "Sesiunea tratează întrebările convenite. Pentru o analiză amplă există auditul SEO."
      ],
      [
        "Pot veni cu dezvoltatorul?",
        "Da. Putem clarifica împreună condițiile și criteriile de acceptare."
      ],
      [
        "Urmează un abonament?",
        "Consultanța se poate comanda ca intervenție unică."
      ]
    ],
    "risk": "Trimite înainte o întrebare și exemplele relevante ca să pregătim discuția.",
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "technical-seo",
        ""
      ],
      [
        "seo",
        ""
      ]
    ],
    "cta": "Programează o consultanță SEO"
  },
  "technical-seo": {
    "title": "SEO tehnic și implementarea corecțiilor | MrSeo.tech",
    "description": "Implementăm corecții SEO tehnice pentru acces, adrese, indexare și conținutul redat. Verificăm aceleași cazuri înainte și după schimbare.",
    "kicker": "IMPLEMENTARE TEHNICĂ",
    "hero": [
      "SEO tehnic.",
      "Remediem blocajele de acces la pagini."
    ],
    "lead": "Implementăm corecții SEO tehnice pentru acces, adrese, indexare și conținutul redat. Verificăm aceleași cazuri înainte și după schimbare.",
    "intro": "Ce oprește paginile să fie citite corect?",
    "introText": "O categorie dispare din căutare după o schimbare de șablon.",
    "problems": [
      [
        "Pagină blocată din greșeală",
        "O setare folosită la test a rămas activă după lansare.",
        "Confirmăm ce adrese trebuie să fie accesibile și corectăm semnalele convenite."
      ],
      [
        "Adresă canonică greșită",
        "O pagină trimite motorul de căutare spre altă ofertă.",
        "Aliniem adresele canonice, legăturile și fișierul sitemap."
      ],
      [
        "Conținut lipsă la încărcare",
        "O informație importantă apare doar după interacțiune.",
        "Comparăm pagina inițială cu cea redată și corectăm încărcarea."
      ]
    ],
    "process": [
      [
        "Pagină blocată din greșeală",
        "Confirmăm ce adrese trebuie să fie accesibile și corectăm semnalele convenite."
      ],
      [
        "Adresă canonică greșită",
        "Aliniem adresele canonice, legăturile și fișierul sitemap."
      ],
      [
        "Conținut lipsă la încărcare",
        "Comparăm pagina inițială cu cea redată și corectăm încărcarea."
      ]
    ],
    "outcomes": [
      [
        "Modificări cu teste",
        "Predăm lista intervențiilor și verificările pentru fiecare adresă afectată."
      ],
      [
        "Adresă canonică greșită",
        "Aliniem adresele canonice, legăturile și fișierul sitemap."
      ],
      [
        "Conținut lipsă la încărcare",
        "Comparăm pagina inițială cu cea redată și corectăm încărcarea."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O categorie dispare din căutare după o schimbare de șablon.",
      "Reproducem eroarea într-un mediu de test și verificăm un eșantion din categorie.",
      "Predăm lista intervențiilor și verificările pentru fiecare adresă afectată."
    ],
    "faq": [
      [
        "Aveți nevoie de un audit propriu?",
        "Putem folosi un audit existent după ce reproducem problemele din el."
      ],
      [
        "Modificați direct site-ul live?",
        "Folosim mai întâi un mediu de test când există și convenim publicarea."
      ],
      [
        "În cât timp reflectă Google schimbările?",
        "Verificarea tehnică este imediată. Actualizarea rezultatelor depinde de accesarea ulterioară de către Google."
      ]
    ],
    "risk": "Planificăm accesul, mediul de test și publicarea împreună cu echipa site-ului.",
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "seo-relaunch",
        ""
      ],
      [
        "wordpress-seo",
        ""
      ]
    ],
    "cta": "Cere o intervenție de SEO tehnic"
  },
  "shopify-development": {
    "title": "Creare magazin Shopify pentru firme | MrSeo.tech",
    "description": "Construim un magazin Shopify cu colecții, variante, temă și traseu de cumpărare. Testăm o comandă completă înainte de predare.",
    "kicker": "DEZVOLTARE SHOPIFY",
    "hero": [
      "Creare magazin Shopify.",
      "Pregătim colecțiile și comenzile."
    ],
    "lead": "Construim un magazin Shopify cu colecții, variante, temă și traseu de cumpărare. Testăm o comandă completă înainte de predare.",
    "intro": "Ce trebuie configurat pentru prima comandă?",
    "introText": "Un brand de încălțăminte lansează colecții sezoniere.",
    "problems": [
      [
        "Variante greu de găsit",
        "Mărimile și culorile nu sunt organizate la fel pentru toate produsele.",
        "Pregătim opțiunile în șablon și importăm un lot de probă."
      ],
      [
        "Temă greu de folosit",
        "Informațiile esențiale apar sub secțiuni lungi pe telefon.",
        "Organizăm pagina produsului și verificăm alegerea variantei."
      ],
      [
        "Finalizare configurată parțial",
        "Echipa nu cunoaște regulile comerciale aplicate la comandă.",
        "Verificăm plata și livrarea convenite cu date de test."
      ]
    ],
    "process": [
      [
        "Variante greu de găsit",
        "Pregătim opțiunile în șablon și importăm un lot de probă."
      ],
      [
        "Temă greu de folosit",
        "Organizăm pagina produsului și verificăm alegerea variantei."
      ],
      [
        "Finalizare configurată parțial",
        "Verificăm plata și livrarea convenite cu date de test."
      ]
    ],
    "outcomes": [
      [
        "Magazin Shopify configurat",
        "Primești colecțiile agreate, traseul testat și instrucțiuni de administrare."
      ],
      [
        "Temă greu de folosit",
        "Organizăm pagina produsului și verificăm alegerea variantei."
      ],
      [
        "Finalizare configurată parțial",
        "Verificăm plata și livrarea convenite cu date de test."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un brand de încălțăminte lansează colecții sezoniere.",
      "Testăm un produs în mai multe mărimi, o reducere și preluarea comenzii.",
      "Primești colecțiile agreate, traseul testat și instrucțiuni de administrare."
    ],
    "faq": [
      [
        "Cine decide ce aplicații instalăm?",
        "Îți prezentăm scopul, costul și alternativele fiecărei aplicații înainte de alegere."
      ],
      [
        "Puteți muta catalogul existent?",
        "Evaluăm un eșantion și discutăm separat exportul și migrarea."
      ],
      [
        "Include și SEO pentru o temă existentă?",
        "Pentru un magazin deja lansat există serviciul SEO Shopify."
      ]
    ],
    "risk": "Alegem tema, aplicațiile și planul Shopify după verificarea costurilor și cerințelor.",
    "related": [
      [
        "shopify-seo",
        ""
      ],
      [
        "woocommerce-shopify-stores",
        ""
      ],
      [
        "store-migration",
        ""
      ]
    ],
    "cta": "Discută un magazin Shopify"
  },
  "wordpress-development": {
    "title": "Creare site WordPress cu pagini editabile | MrSeo.tech",
    "description": "Construim site-ul WordPress cu modele de pagină, roluri și formulare. Verificăm publicarea unei pagini și trimiterea unei cereri înainte de predare.",
    "kicker": "DEZVOLTARE WORDPRESS",
    "hero": [
      "Creare site WordPress.",
      "Actualizează oferta din propriul cont."
    ],
    "lead": "Construim site-ul WordPress cu modele de pagină, roluri și formulare. Verificăm publicarea unei pagini și trimiterea unei cereri înainte de predare.",
    "intro": "Ce trebuie să poată edita echipa?",
    "introText": "O firmă publică periodic servicii și lucrări noi.",
    "problems": [
      [
        "Actualizări greu de făcut",
        "Schimbarea unei pagini poate strica întregul aspect.",
        "Pregătim blocuri editabile cu structură stabilă."
      ],
      [
        "Drepturi prea largi",
        "Cine editează un text primește și acces la setări.",
        "Configurăm rolurile și testăm ce poate face fiecare cont."
      ],
      [
        "Formular fără destinatar clar",
        "Cererile ajung într-o singură căsuță care nu este urmărită.",
        "Stabilim destinatarii și testăm o trimitere."
      ]
    ],
    "process": [
      [
        "Actualizări greu de făcut",
        "Pregătim blocuri editabile cu structură stabilă."
      ],
      [
        "Drepturi prea largi",
        "Configurăm rolurile și testăm ce poate face fiecare cont."
      ],
      [
        "Formular fără destinatar clar",
        "Stabilim destinatarii și testăm o trimitere."
      ]
    ],
    "outcomes": [
      [
        "Site administrabil",
        "Primești paginile convenite, accesul editorilor și instrucțiuni pentru actualizări."
      ],
      [
        "Drepturi prea largi",
        "Configurăm rolurile și testăm ce poate face fiecare cont."
      ],
      [
        "Formular fără destinatar clar",
        "Stabilim destinatarii și testăm o trimitere."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O firmă publică periodic servicii și lucrări noi.",
      "Predăm un model repetabil și lucrăm împreună la prima pagină de probă.",
      "Primești paginile convenite, accesul editorilor și instrucțiuni pentru actualizări."
    ],
    "faq": [
      [
        "Oferiți și găzduire?",
        "Putem analiza opțiunile și cerințele. Stabilim separat cine contractează și administrează găzduirea."
      ],
      [
        "Pot păstra domeniul actual?",
        "Da, dacă ai acces la administrarea domeniului și putem programa mutarea."
      ],
      [
        "Include abonament de mentenanță?",
        "Mentenanța și actualizările ulterioare se stabilesc separat."
      ]
    ],
    "risk": "Stabilim ce editează echipa și cine administrează tema și extensiile.",
    "related": [
      [
        "wordpress-care",
        ""
      ],
      [
        "wordpress-seo",
        ""
      ],
      [
        "website-design",
        ""
      ]
    ],
    "cta": "Cere o ofertă pentru un site WordPress"
  },
  "custom-software": {
    "title": "Dezvoltare software la comandă pentru firme | MrSeo.tech",
    "description": "Dezvoltăm software pentru procese interne, aprobări și excepții specifice firmei. Stabilim scenarii verificabile înainte să construim sistemul.",
    "kicker": "SISTEME INTERNE",
    "hero": [
      "Software la comandă.",
      "Păstrează controlul asupra regulilor de lucru."
    ],
    "lead": "Dezvoltăm software pentru procese interne, aprobări și excepții specifice firmei. Stabilim scenarii verificabile înainte să construim sistemul.",
    "intro": "Ce reguli nu încap în programul actual?",
    "introText": "O firmă de distribuție aprobă manual comenzile mari și modificările de termen.",
    "problems": [
      [
        "Reguli păstrate în fișiere",
        "Fiecare departament aplică alte condiții pentru aceeași comandă.",
        "Documentăm regulile și încercăm cazurile care diferă."
      ],
      [
        "Excepții prin mesaje",
        "O cerere neobișnuită se rezolvă în afara sistemului.",
        "Introducem stări, aprobări și explicații vizibile."
      ],
      [
        "Date greu de mutat",
        "Istoricul este împărțit în tabele cu formate diferite.",
        "Validăm un import restrâns și notăm câmpurile care trebuie curățate."
      ]
    ],
    "process": [
      [
        "Reguli păstrate în fișiere",
        "Documentăm regulile și încercăm cazurile care diferă."
      ],
      [
        "Excepții prin mesaje",
        "Introducem stări, aprobări și explicații vizibile."
      ],
      [
        "Date greu de mutat",
        "Validăm un import restrâns și notăm câmpurile care trebuie curățate."
      ]
    ],
    "outcomes": [
      [
        "Sistem livrat pe etape",
        "Primești funcțiile convenite, documentația și exemple pentru testarea regulilor."
      ],
      [
        "Excepții prin mesaje",
        "Introducem stări, aprobări și explicații vizibile."
      ],
      [
        "Date greu de mutat",
        "Validăm un import restrâns și notăm câmpurile care trebuie curățate."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O firmă de distribuție aprobă manual comenzile mari și modificările de termen.",
      "Construim fluxul cu roluri diferite și testăm aprobarea, refuzul și reluarea.",
      "Primești funcțiile convenite, documentația și exemple pentru testarea regulilor."
    ],
    "faq": [
      [
        "Putem integra software-ul existent?",
        "Da, dacă sunt disponibile interfețe documentate sau exporturi utilizabile."
      ],
      [
        "Cum acceptăm o etapă?",
        "Stabilim exemplele înainte de lucru și verificăm aceleași cazuri la predare."
      ],
      [
        "Construiți și produse SaaS?",
        "Pentru un produs destinat mai multor clienți, vezi dezvoltarea de aplicații web."
      ]
    ],
    "risk": "Alegem prima etapă după regulile pe care le putem descrie și testa.",
    "related": [
      [
        "web-applications",
        ""
      ],
      [
        "business-automation",
        ""
      ],
      [
        "crm-development",
        ""
      ]
    ],
    "cta": "Descrie procesul pentru care ai nevoie de software"
  },
  "wordpress-seo": {
    "title": "Optimizare SEO pentru site-uri WordPress | MrSeo.tech",
    "description": "Corectăm titluri, legături, categorii și setări de indexare în WordPress. Verificăm ce afișează tema și extensiile pe pagini reale.",
    "kicker": "VIZIBILITATE WORDPRESS",
    "hero": [
      "SEO pentru WordPress.",
      "Pune în valoare paginile importante."
    ],
    "lead": "Corectăm titluri, legături, categorii și setări de indexare în WordPress. Verificăm ce afișează tema și extensiile pe pagini reale.",
    "intro": "Ce setări ale site-ului produc semnale contradictorii?",
    "introText": "Un site publică același titlu în două locuri și generează arhive goale.",
    "problems": [
      [
        "Titluri dublate",
        "Tema și extensia SEO scriu amândouă titlul.",
        "Identificăm sursa fiecărui semnal și păstrăm o singură configurație."
      ],
      [
        "Arhive fără utilitate",
        "Etichetele multiplică paginile fără să ajute utilizatorii.",
        "Verificăm ce arhive au scop și tratăm paginile redundante."
      ],
      [
        "Articole greu de găsit",
        "Legăturile dintre servicii și ghiduri lipsesc.",
        "Adăugăm legături utile și verificăm traseul între pagini."
      ]
    ],
    "process": [
      [
        "Titluri dublate",
        "Identificăm sursa fiecărui semnal și păstrăm o singură configurație."
      ],
      [
        "Arhive fără utilitate",
        "Verificăm ce arhive au scop și tratăm paginile redundante."
      ],
      [
        "Articole greu de găsit",
        "Adăugăm legături utile și verificăm traseul între pagini."
      ]
    ],
    "outcomes": [
      [
        "Setări documentate",
        "Predăm modificările, exemplele de adrese și verificările pentru publicările următoare."
      ],
      [
        "Arhive fără utilitate",
        "Verificăm ce arhive au scop și tratăm paginile redundante."
      ],
      [
        "Articole greu de găsit",
        "Adăugăm legături utile și verificăm traseul între pagini."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un site publică același titlu în două locuri și generează arhive goale.",
      "Verificăm setările temei și extensiilor pe categorii, articole și pagini.",
      "Predăm modificările, exemplele de adrese și verificările pentru publicările următoare."
    ],
    "faq": [
      [
        "Trebuie schimbată extensia SEO?",
        "Începem cu configurația existentă și discutăm înlocuirea numai dacă este necesară."
      ],
      [
        "Include actualizări de rutină?",
        "Actualizările, copiile de rezervă și monitorizarea țin de mentenanță."
      ],
      [
        "Lucrați și pe WooCommerce?",
        "Pentru un magazin analizăm separat categoriile, produsele și filtrele."
      ]
    ],
    "risk": "Începem cu verificarea semnalelor generate de tema și extensiile instalate.",
    "related": [
      [
        "technical-seo",
        ""
      ],
      [
        "ecommerce-seo",
        ""
      ],
      [
        "wordpress-care",
        ""
      ]
    ],
    "cta": "Cere o verificare SEO WordPress"
  },
  "shopify-seo": {
    "title": "SEO pentru magazine Shopify | MrSeo.tech",
    "description": "Verificăm colecții, variante, titluri și semnalele trimise de tema Shopify. Implementăm corecțiile convenite și testăm pagini de produs și de colecție.",
    "kicker": "VIZIBILITATE SHOPIFY",
    "hero": [
      "SEO pentru Shopify.",
      "Ajută clienții să găsească produsele."
    ],
    "lead": "Verificăm colecții, variante, titluri și semnalele trimise de tema Shopify. Implementăm corecțiile convenite și testăm pagini de produs și de colecție.",
    "intro": "Cum ies colecțiile din umbra variantelor?",
    "introText": "Un magazin de mobilier are produse listate în mai multe colecții.",
    "problems": [
      [
        "Adrese care se repetă",
        "Același produs poate fi deschis din colecții diferite.",
        "Verificăm legăturile și semnalul canonic pentru aceleași produse."
      ],
      [
        "Colecții prea generale",
        "Numele colecției nu răspunde căutării pe care o folosesc cumpărătorii.",
        "Comparăm termenii și îmbunătățim structura colecției."
      ],
      [
        "Schimbări care dispar odată cu tema",
        "O nouă temă poate reveni la alte setări.",
        "Notăm verificările care trebuie repetate înainte de a o publica."
      ]
    ],
    "process": [
      [
        "Adrese care se repetă",
        "Verificăm legăturile și semnalul canonic pentru aceleași produse."
      ],
      [
        "Colecții prea generale",
        "Comparăm termenii și îmbunătățim structura colecției."
      ],
      [
        "Schimbări care dispar odată cu tema",
        "Notăm verificările care trebuie repetate înainte de a o publica."
      ]
    ],
    "outcomes": [
      [
        "Colecții și produse verificate",
        "Primești modificările, regulile de publicare și eșantionul verificat."
      ],
      [
        "Colecții prea generale",
        "Comparăm termenii și îmbunătățim structura colecției."
      ],
      [
        "Schimbări care dispar odată cu tema",
        "Notăm verificările care trebuie repetate înainte de a o publica."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin de mobilier are produse listate în mai multe colecții.",
      "Verificăm adresele duplicat și stabilim paginile care răspund căutărilor relevante.",
      "Primești modificările, regulile de publicare și eșantionul verificat."
    ],
    "faq": [
      [
        "Include și reclame?",
        "Serviciul vizează rezultatele organice. Reclamele sunt un serviciu separat."
      ],
      [
        "Pot păstra tema actuală?",
        "De regulă începem cu tema actuală și verificăm limitele înainte de intervenție."
      ],
      [
        "Include dezvoltarea unui magazin nou?",
        "Acest serviciu lucrează pe un magazin existent. Pentru o construcție nouă există dezvoltarea Shopify."
      ]
    ],
    "risk": "Orice schimbare de temă se verifică pe produse și colecții reprezentative.",
    "related": [
      [
        "ecommerce-seo",
        ""
      ],
      [
        "shopify-development",
        ""
      ],
      [
        "technical-seo",
        ""
      ]
    ],
    "cta": "Discută SEO pentru magazinul Shopify"
  },
  "seo-relaunch": {
    "title": "SEO la migrarea și relansarea site-ului | MrSeo.tech",
    "description": "Inventariem paginile care merită păstrate, alegem destinații echivalente și testăm redirecționările și indexarea înainte de lansare.",
    "kicker": "PREGĂTIRE SEO PENTRU LANSARE",
    "hero": [
      "SEO la migrarea site-ului.",
      "Pregătește fiecare adresă care se schimbă."
    ],
    "lead": "Inventariem paginile care merită păstrate, alegem destinații echivalente și testăm redirecționările și indexarea înainte de lansare.",
    "intro": "Ce găsesc vizitatorii la vechile adrese?",
    "introText": "O firmă își mută site-ul și schimbă structura serviciilor.",
    "problems": [
      [
        "Adrese fără destinație",
        "Legăturile vechi duc spre pagini care nu mai există.",
        "Asociem fiecare adresă cu oferta relevantă din noul site."
      ],
      [
        "Redirecționări în lanț",
        "Mai multe mutări intermediare ascund destinația finală.",
        "Testăm traseul și eliminăm pașii inutili."
      ],
      [
        "Setări de test rămase active",
        "O restricție de acces poate rămâne după lansare.",
        "Includem regulile de indexare în lista de verificare a lansării."
      ]
    ],
    "process": [
      [
        "Adrese fără destinație",
        "Asociem fiecare adresă cu oferta relevantă din noul site."
      ],
      [
        "Redirecționări în lanț",
        "Testăm traseul și eliminăm pașii inutili."
      ],
      [
        "Setări de test rămase active",
        "Includem regulile de indexare în lista de verificare a lansării."
      ]
    ],
    "outcomes": [
      [
        "Plan de migrare testat",
        "Primești corespondența adreselor, testele și verificările care se repetă după lansare."
      ],
      [
        "Redirecționări în lanț",
        "Testăm traseul și eliminăm pașii inutili."
      ],
      [
        "Setări de test rămase active",
        "Includem regulile de indexare în lista de verificare a lansării."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O firmă își mută site-ul și schimbă structura serviciilor.",
      "Folosim adresele vizitate și legăturile existente pentru a construi harta mutării.",
      "Primești corespondența adreselor, testele și verificările care se repetă după lansare."
    ],
    "faq": [
      [
        "Puteți ajuta și dacă site-ul a fost mutat?",
        "Da. Avem nevoie de cât mai multe adrese vechi și de versiunea publicată."
      ],
      [
        "Include schimbarea designului?",
        "Migrarea SEO tratează adresele și semnalele de căutare. Redesignul are proiect separat."
      ],
      [
        "Puteți garanta același trafic?",
        "Verificăm erorile controlabile și urmărim evoluția după mutare."
      ]
    ],
    "risk": "Păstrează, dacă poți, lista vechilor adrese și accesul la datele de căutare.",
    "related": [
      [
        "technical-seo",
        ""
      ],
      [
        "website-redesign",
        ""
      ],
      [
        "store-migration",
        ""
      ]
    ],
    "cta": "Pregătește migrarea SEO"
  },
  "white-label-seo": {
    "title": "SEO white label pentru agenții digitale | MrSeo.tech",
    "description": "Preluăm sarcinile SEO convenite, documentăm rezultatele și predăm materiale pe care agenția le poate valida înainte de a le trimite clientului.",
    "kicker": "COLABORARE PENTRU AGENȚII",
    "hero": [
      "SEO white label.",
      "Păstrezi relația cu clientul tău."
    ],
    "lead": "Preluăm sarcinile SEO convenite, documentăm rezultatele și predăm materiale pe care agenția le poate valida înainte de a le trimite clientului.",
    "intro": "Ce lucrări SEO trebuie să poată prelua un partener?",
    "introText": "O agenție de web design are nevoie de verificări SEO pentru două lansări.",
    "problems": [
      [
        "Echipă ocupată",
        "Un proiect nou depășește capacitatea agenției.",
        "Definim pachetul concret și criteriile pentru livrare."
      ],
      [
        "Roluri neclare",
        "Clientul primește mesaje diferite de la mai mulți furnizori.",
        "Stabilim canalul, aprobările și cine comunică în numele agenției."
      ],
      [
        "Raport greu de predat",
        "Observațiile tehnice nu pot fi explicate ușor.",
        "Predăm dovezi, priorități și explicații potrivite pentru client."
      ]
    ],
    "process": [
      [
        "Echipă ocupată",
        "Definim pachetul concret și criteriile pentru livrare."
      ],
      [
        "Roluri neclare",
        "Stabilim canalul, aprobările și cine comunică în numele agenției."
      ],
      [
        "Raport greu de predat",
        "Predăm dovezi, priorități și explicații potrivite pentru client."
      ]
    ],
    "outcomes": [
      [
        "Pachet gata de validare",
        "Primești rezultatele, exemplele și fișierele într-un format pe care agenția îl poate folosi."
      ],
      [
        "Roluri neclare",
        "Stabilim canalul, aprobările și cine comunică în numele agenției."
      ],
      [
        "Raport greu de predat",
        "Predăm dovezi, priorități și explicații potrivite pentru client."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O agenție de web design are nevoie de verificări SEO pentru două lansări.",
      "Convenim accesul și formatul comun, apoi predăm câte o listă de testare.",
      "Primești rezultatele, exemplele și fișierele într-un format pe care agenția îl poate folosi."
    ],
    "faq": [
      [
        "Lucrați direct cu clientul?",
        "Comunicarea directă are loc numai dacă este convenită în prealabil cu agenția."
      ],
      [
        "Pot comanda o singură intervenție?",
        "Da. Putem stabili un pilot cu un obiectiv și un livrabil."
      ],
      [
        "Ce date trebuie să ofer?",
        "Doar accesul necesar lucrării. Stabilim cum se acordă și se retrage înainte de începere."
      ]
    ],
    "risk": "Agenția stabilește cum se aprobă și se transmite fiecare livrabil.",
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "technical-seo",
        ""
      ],
      [
        "seo-consulting",
        ""
      ]
    ],
    "cta": "Discută o colaborare SEO"
  },
  "performance-max": {
    "title": "Administrare campanii Google Performance Max | MrSeo.tech",
    "description": "Configurăm obiectivele, materialele și grupurile de produse pentru Performance Max. Verificăm măsurarea înainte de a interpreta rezultatele.",
    "kicker": "CAMPANII PERFORMANCE MAX",
    "hero": [
      "Performance Max.",
      "Trimite campaniei semnale corecte."
    ],
    "lead": "Configurăm obiectivele, materialele și grupurile de produse pentru Performance Max. Verificăm măsurarea înainte de a interpreta rezultatele.",
    "intro": "Ce trebuie să învețe campania din conversii?",
    "introText": "Un magazin vrea să distingă comenzile de înscrierile la newsletter.",
    "problems": [
      [
        "Obiective prea multe",
        "Campania tratează un clic la fel ca o comandă.",
        "Separăm acțiunile utile și testăm transmiterea valorii."
      ],
      [
        "Materiale amestecate",
        "Anunțul poate combina mesaje din categorii diferite.",
        "Grupăm materialele și alegem paginile potrivite."
      ],
      [
        "Catalog incomplet",
        "Produsele fără date bune nu apar unde sunt eligibile.",
        "Verificăm articolele din sursa de produse și erorile relevante."
      ]
    ],
    "process": [
      [
        "Obiective prea multe",
        "Separăm acțiunile utile și testăm transmiterea valorii."
      ],
      [
        "Materiale amestecate",
        "Grupăm materialele și alegem paginile potrivite."
      ],
      [
        "Catalog incomplet",
        "Verificăm articolele din sursa de produse și erorile relevante."
      ]
    ],
    "outcomes": [
      [
        "Campanie cu setări documentate",
        "Primești verificările de conversie, grupurile și notițele de administrare."
      ],
      [
        "Materiale amestecate",
        "Grupăm materialele și alegem paginile potrivite."
      ],
      [
        "Catalog incomplet",
        "Verificăm articolele din sursa de produse și erorile relevante."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin vrea să distingă comenzile de înscrierile la newsletter.",
      "Testăm evenimentele și alegem ce obiectiv folosește campania.",
      "Primești verificările de conversie, grupurile și notițele de administrare."
    ],
    "faq": [
      [
        "Este identic cu Shopping standard?",
        "Performance Max folosește mai multe canale și materiale. Shopping standard oferă alt mod de administrare a catalogului."
      ],
      [
        "Se poate porni fără catalog?",
        "Pentru unele oferte da. Alegem obiectivul și materialele în funcție de tipul proiectului."
      ],
      [
        "Când putem evalua rezultatele?",
        "Când există suficiente acțiuni relevante și datele urmărite sunt stabile."
      ]
    ],
    "risk": "Verificăm obiectivele și valorile înregistrate înainte de a folosi datele pentru campanie.",
    "related": [
      [
        "google-shopping",
        ""
      ],
      [
        "ga4-conversions",
        ""
      ],
      [
        "google-ads-audit",
        ""
      ]
    ],
    "cta": "Discută o campanie Performance Max"
  },
  "woocommerce-development": {
    "title": "Creare magazin WooCommerce pe WordPress | MrSeo.tech",
    "description": "Configurăm WooCommerce, catalogul, coșul și fluxul de comandă. Verificăm compatibilitatea extensiilor și facem cumpărături de probă.",
    "kicker": "DEZVOLTARE WOOCOMMERCE",
    "hero": [
      "Creare magazin WooCommerce.",
      "Administrează produsele din WordPress."
    ],
    "lead": "Configurăm WooCommerce, catalogul, coșul și fluxul de comandă. Verificăm compatibilitatea extensiilor și facem cumpărături de probă.",
    "intro": "Ce trebuie să funcționeze înainte să primești comenzi?",
    "introText": "Un magazin vinde pachete și produse individuale din același catalog.",
    "problems": [
      [
        "Extensii incompatibile",
        "Funcții din mai multe extensii modifică același ecran.",
        "Încercăm extensiile necesare într-un mediu separat."
      ],
      [
        "Reguli diferite pe produse",
        "Atributele produselor nu se potrivesc catalogului actual.",
        "Definim modele pentru produse simple și cu variante."
      ],
      [
        "Comandă blocată",
        "Reducerea ori livrarea schimbă neașteptat totalul.",
        "Testăm combinațiile relevante înainte să lansăm."
      ]
    ],
    "process": [
      [
        "Extensii incompatibile",
        "Încercăm extensiile necesare într-un mediu separat."
      ],
      [
        "Reguli diferite pe produse",
        "Definim modele pentru produse simple și cu variante."
      ],
      [
        "Comandă blocată",
        "Testăm combinațiile relevante înainte să lansăm."
      ]
    ],
    "outcomes": [
      [
        "Magazin pe care îl poți administra",
        "Predăm configurarea, comenzile de probă și instrucțiuni pentru echipă."
      ],
      [
        "Reguli diferite pe produse",
        "Definim modele pentru produse simple și cu variante."
      ],
      [
        "Comandă blocată",
        "Testăm combinațiile relevante înainte să lansăm."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin vinde pachete și produse individuale din același catalog.",
      "Încercăm fiecare tip de achiziție și arătăm ce date vede administratorul.",
      "Predăm configurarea, comenzile de probă și instrucțiuni pentru echipă."
    ],
    "faq": [
      [
        "Este inclusă găzduirea?",
        "Analizăm cerințele și alegem împreună cine asigură găzduirea."
      ],
      [
        "Puteți porni de la site-ul actual?",
        "Da, dacă tema și extensiile permit o implementare verificabilă."
      ],
      [
        "Ce se întâmplă după lansare?",
        "Stabilim separat actualizările, monitorizarea și copiile de rezervă."
      ]
    ],
    "risk": "Testăm combinația de extensii înainte de a activa cumpărăturile în magazin.",
    "related": [
      [
        "wordpress-care",
        ""
      ],
      [
        "woocommerce-shopify-stores",
        ""
      ],
      [
        "catalog-automation",
        ""
      ]
    ],
    "cta": "Discută un magazin WooCommerce"
  },
  "websites-for-trades": {
    "title": "Site-uri pentru firme de construcții și renovări | MrSeo.tech",
    "description": "Organizăm lucrările, serviciile și zonele acoperite. Construim un formular de ofertare cu detaliile de care echipa ta are nevoie pentru primul răspuns.",
    "kicker": "SITE-URI PENTRU CONSTRUCȚII",
    "hero": [
      "Site pentru firma de construcții.",
      "Primește cereri de ofertă mai clare."
    ],
    "lead": "Organizăm lucrările, serviciile și zonele acoperite. Construim un formular de ofertare cu detaliile de care echipa ta are nevoie pentru primul răspuns.",
    "intro": "Ce trebuie să arate site-ul ca să primești cereri potrivite?",
    "introText": "O echipă de renovări primește mesaje cu o singură fotografie și fără adresă.",
    "problems": [
      [
        "Lucrări greu de comparat",
        "Fotografiile nu explică ce a făcut echipa.",
        "Prezentăm tipul lucrării și contextul, folosind imagini aprobate."
      ],
      [
        "Cereri din afara zonei",
        "Vizitatorii nu știu unde poate ajunge firma.",
        "Precizăm localitățile deservite pe paginile relevante."
      ],
      [
        "Estimare fără date",
        "Mesajele omit suprafața, localitatea și termenul.",
        "Un formular scurt cere datele necesare discuției inițiale."
      ]
    ],
    "process": [
      [
        "Lucrări greu de comparat",
        "Prezentăm tipul lucrării și contextul, folosind imagini aprobate."
      ],
      [
        "Cereri din afara zonei",
        "Precizăm localitățile deservite pe paginile relevante."
      ],
      [
        "Estimare fără date",
        "Un formular scurt cere datele necesare discuției inițiale."
      ]
    ],
    "outcomes": [
      [
        "Site cu solicitare de ofertă testată",
        "Primești pagini pentru servicii, modele pentru portofoliu și o cerere de probă."
      ],
      [
        "Cereri din afara zonei",
        "Precizăm localitățile deservite pe paginile relevante."
      ],
      [
        "Estimare fără date",
        "Un formular scurt cere datele necesare discuției inițiale."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O echipă de renovări primește mesaje cu o singură fotografie și fără adresă.",
      "Testăm formularul cu două tipuri de lucrări și verificăm datele ajunse la ofertare.",
      "Primești pagini pentru servicii, modele pentru portofoliu și o cerere de probă."
    ],
    "faq": [
      [
        "Pot completa portofoliul pe parcurs?",
        "Da. Predăm un model în care poți adăuga lucrări și imagini cu acordul necesar."
      ],
      [
        "Faceți pagini pentru fiecare oraș?",
        "Descriem zonele reale deservite și evităm paginile identice cu localități schimbate."
      ],
      [
        "Poate formularul să afișeze un preț?",
        "Poate colecta datele pentru estimare. Calculele automate se discută dacă există reguli clare."
      ]
    ],
    "risk": "Pregătește exemple de lucrări, fotografii aprobate și zonele pe care le deservești.",
    "related": [
      [
        "service-websites",
        ""
      ],
      [
        "local-seo",
        ""
      ],
      [
        "wordpress-development",
        ""
      ]
    ],
    "cta": "Discută site-ul firmei de construcții"
  },
  "business-automation": {
    "title": "Automatizarea proceselor pentru firme | MrSeo.tech",
    "description": "Automatizăm transferuri, aprobări și notificări pornind de la un flux clar. Echipa păstrează controlul asupra excepțiilor și erorilor.",
    "kicker": "FLUXURI AUTOMATE",
    "hero": [
      "Automatizarea proceselor.",
      "Mai puțină muncă repetitivă."
    ],
    "lead": "Automatizăm transferuri, aprobări și notificări pornind de la un flux clar. Echipa păstrează controlul asupra excepțiilor și erorilor.",
    "intro": "Ce sarcină repeți de fiecare dată în același fel?",
    "introText": "O firmă trimite în fiecare dimineață comenzile noi către depozit.",
    "problems": [
      [
        "Fișiere mutate manual",
        "Echipa descarcă și încarcă aceleași date în fiecare zi.",
        "Stabilim când pornește transferul și verificăm formatul."
      ],
      [
        "Aprobări întârziate",
        "Cererea rămâne fără responsabil când un coleg lipsește.",
        "Definim persoana responsabilă, termenul și traseul alternativ."
      ],
      [
        "Erori ascunse",
        "Un pas poate eșua fără să afle echipa.",
        "Înregistrăm rezultatele și notificăm persoana potrivită."
      ]
    ],
    "process": [
      [
        "Fișiere mutate manual",
        "Stabilim când pornește transferul și verificăm formatul."
      ],
      [
        "Aprobări întârziate",
        "Definim persoana responsabilă, termenul și traseul alternativ."
      ],
      [
        "Erori ascunse",
        "Înregistrăm rezultatele și notificăm persoana potrivită."
      ]
    ],
    "outcomes": [
      [
        "Flux verificat cu excepții",
        "Primești automatizarea, jurnalul, notificările și un ghid pentru reluarea unui pas."
      ],
      [
        "Aprobări întârziate",
        "Definim persoana responsabilă, termenul și traseul alternativ."
      ],
      [
        "Erori ascunse",
        "Înregistrăm rezultatele și notificăm persoana potrivită."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O firmă trimite în fiecare dimineață comenzile noi către depozit.",
      "Automatizăm transferul și testăm o comandă validă, una repetată și una incompletă.",
      "Primești automatizarea, jurnalul, notificările și un ghid pentru reluarea unui pas."
    ],
    "faq": [
      [
        "Se poate automatiza o singură etapă?",
        "Da. Alegem etapa unde regulile și rezultatul sunt ușor de verificat."
      ],
      [
        "Ce facem dacă o aplicație nu răspunde?",
        "Stabilim numărul de reîncercări și situațiile cedate operatorului."
      ],
      [
        "Trebuie schimbate aplicațiile?",
        "Pornim de la aplicațiile existente și verificăm interfețele disponibile."
      ]
    ],
    "risk": "Verificăm cum se urmărește o eroare și cine poate relua pasul oprit.",
    "related": [
      [
        "api-integrations",
        ""
      ],
      [
        "custom-software",
        ""
      ],
      [
        "ai-agents",
        ""
      ]
    ],
    "cta": "Descrie o sarcină repetitivă"
  },
  "ai-agents": {
    "title": "Dezvoltare de agenți AI pentru companii | MrSeo.tech",
    "description": "Construim agenți AI pentru sarcini delimitate, cum ar fi clasificarea cererilor. Verificăm exemplele, permisiunile și situațiile care cer aprobare umană.",
    "kicker": "AGENȚI AI CU APROBARE UMANĂ",
    "hero": [
      "Agenți AI pentru firme.",
      "Începe cu o sarcină verificabilă."
    ],
    "lead": "Construim agenți AI pentru sarcini delimitate, cum ar fi clasificarea cererilor. Verificăm exemplele, permisiunile și situațiile care cer aprobare umană.",
    "intro": "Ce activitate poate fi asistată în siguranță?",
    "introText": "O echipă primește mesaje de ofertare și de suport în aceeași căsuță.",
    "problems": [
      [
        "Mesaje greu de sortat",
        "Cererile sosesc cu subiecte și formate diferite.",
        "Stabilim categoriile și încercăm exemple reale aprobate."
      ],
      [
        "Răspunsuri nesigure",
        "Un model poate completa informațiile lipsă cu presupuneri.",
        "Limităm sursele și marcăm cazurile trimise la om."
      ],
      [
        "Acces prea larg",
        "Un agent ar putea modifica date fără aprobarea echipei.",
        "Limităm acțiunile permise și înregistrăm ce s-a făcut."
      ]
    ],
    "process": [
      [
        "Mesaje greu de sortat",
        "Stabilim categoriile și încercăm exemple reale aprobate."
      ],
      [
        "Răspunsuri nesigure",
        "Limităm sursele și marcăm cazurile trimise la om."
      ],
      [
        "Acces prea larg",
        "Limităm acțiunile permise și înregistrăm ce s-a făcut."
      ]
    ],
    "outcomes": [
      [
        "Pilot cu limite și rezultate verificabile",
        "Primești un agent pentru sarcina aleasă, jurnal, exemple și criterii de trecere la etapa următoare."
      ],
      [
        "Răspunsuri nesigure",
        "Limităm sursele și marcăm cazurile trimise la om."
      ],
      [
        "Acces prea larg",
        "Limităm acțiunile permise și înregistrăm ce s-a făcut."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O echipă primește mesaje de ofertare și de suport în aceeași căsuță.",
      "Testăm clasificarea și cerem aprobare când mesajul este ambiguu.",
      "Primești un agent pentru sarcina aleasă, jurnal, exemple și criterii de trecere la etapa următoare."
    ],
    "faq": [
      [
        "E nevoie de acces la toate documentele?",
        "Folosim un set limitat de surse convenite pentru sarcină."
      ],
      [
        "Poate trimite răspunsuri singur?",
        "Activăm doar acțiunile validate. În pilot putem păstra orice trimitere sub aprobare umană."
      ],
      [
        "Ce se întâmplă cu un răspuns incert?",
        "Marcăm situațiile în care agentul se oprește și cere ajutor."
      ]
    ],
    "risk": "Definim sursele și acțiunile permise, cu aprobare umană la cazurile incerte.",
    "related": [
      [
        "business-automation",
        ""
      ],
      [
        "api-integrations",
        ""
      ],
      [
        "client-portals",
        ""
      ]
    ],
    "cta": "Descrie o sarcină pentru un agent AI"
  },
  "crm-development": {
    "title": "Dezvoltare CRM personalizat pentru vânzări | MrSeo.tech",
    "description": "Dezvoltăm un CRM cu etape, roluri și istoric potrivite echipei tale. Verificăm traseul unei cereri și accesul fiecărui rol.",
    "kicker": "CRM PENTRU ECHIPE COMERCIALE",
    "hero": [
      "CRM personalizat.",
      "Urmărește fiecare cerere de la început."
    ],
    "lead": "Dezvoltăm un CRM cu etape, roluri și istoric potrivite echipei tale. Verificăm traseul unei cereri și accesul fiecărui rol.",
    "intro": "Ce informații se pierd între cerere și ofertă?",
    "introText": "O firmă de servicii urmărește separat discuțiile și ofertele trimise.",
    "problems": [
      [
        "Cereri împrăștiate",
        "Mesajele de la clienți ajung în mai multe locuri.",
        "Stabilim canalul de intrare și regulile de preluare."
      ],
      [
        "Istoric incomplet",
        "Un coleg nu vede ce i s-a promis clientului.",
        "Notăm stările, acțiunile și responsabilul cu accesul potrivit."
      ],
      [
        "Atribuire neclară",
        "Două persoane răspund aceleiași cereri.",
        "Definim când se atribuie o solicitare și când poate fi preluată."
      ]
    ],
    "process": [
      [
        "Cereri împrăștiate",
        "Stabilim canalul de intrare și regulile de preluare."
      ],
      [
        "Istoric incomplet",
        "Notăm stările, acțiunile și responsabilul cu accesul potrivit."
      ],
      [
        "Atribuire neclară",
        "Definim când se atribuie o solicitare și când poate fi preluată."
      ]
    ],
    "outcomes": [
      [
        "CRM cu etape testate",
        "Primești fluxul comercial, drepturile, importul convenit și scenariile de predare."
      ],
      [
        "Istoric incomplet",
        "Notăm stările, acțiunile și responsabilul cu accesul potrivit."
      ],
      [
        "Atribuire neclară",
        "Definim când se atribuie o solicitare și când poate fi preluată."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O firmă de servicii urmărește separat discuțiile și ofertele trimise.",
      "Reconstruim traseul unei solicitări începând de la mesaj și până la decizie.",
      "Primești fluxul comercial, drepturile, importul convenit și scenariile de predare."
    ],
    "faq": [
      [
        "Puteți importa date din tabele?",
        "Da, după ce verificăm coloanele și duplicatele într-un eșantion."
      ],
      [
        "Clienții pot intra în același sistem?",
        "CRM-ul este pentru echipă. Accesul clienților se poate construi ca portal separat."
      ],
      [
        "Este potrivit un CRM standard?",
        "Comparăm opțiunile când cerințele sunt uzuale și recomandăm dezvoltare doar pentru diferențe reale."
      ]
    ],
    "risk": "Alegem etapele și câmpurile pornind de la cereri și oferte reale.",
    "related": [
      [
        "client-portals",
        ""
      ],
      [
        "custom-software",
        ""
      ],
      [
        "business-automation",
        ""
      ]
    ],
    "cta": "Discută CRM-ul echipei tale"
  },
  "client-portals": {
    "title": "Dezvoltare portaluri pentru clienți și parteneri B2B | MrSeo.tech",
    "description": "Construim portaluri în care clienții și partenerii își pot consulta comenzile, cererile și documentele. Verificăm accesul la date pentru fiecare cont.",
    "kicker": "PORTALURI CU ACCES CONTROLAT",
    "hero": [
      "Portaluri pentru clienți și B2B.",
      "Oferă acces la documente și stări."
    ],
    "lead": "Construim portaluri în care clienții și partenerii își pot consulta comenzile, cererile și documentele. Verificăm accesul la date pentru fiecare cont.",
    "intro": "Ce informații cer partenerii în mod repetat?",
    "introText": "Un distribuitor vrea să ofere clienților acces la documentele comenzilor.",
    "problems": [
      [
        "Actualizări cerute prin telefon",
        "Partenerii sună să afle dacă o comandă este gata.",
        "Afișăm starea disponibilă și ultima actualizare."
      ],
      [
        "Documente trimise greșit",
        "Fișierele sunt preluate din foldere comune.",
        "Testăm permisiunile și împiedicăm accesul la documentele altui cont."
      ],
      [
        "Solicitări fără istoric",
        "Discuția se împarte între multe mesaje.",
        "Păstrăm solicitările și răspunsurile în același loc."
      ]
    ],
    "process": [
      [
        "Actualizări cerute prin telefon",
        "Afișăm starea disponibilă și ultima actualizare."
      ],
      [
        "Documente trimise greșit",
        "Testăm permisiunile și împiedicăm accesul la documentele altui cont."
      ],
      [
        "Solicitări fără istoric",
        "Păstrăm solicitările și răspunsurile în același loc."
      ]
    ],
    "outcomes": [
      [
        "Portal testat pe roluri",
        "Primești interfața convenită, scenariile de acces și instrucțiuni de administrare."
      ],
      [
        "Documente trimise greșit",
        "Testăm permisiunile și împiedicăm accesul la documentele altui cont."
      ],
      [
        "Solicitări fără istoric",
        "Păstrăm solicitările și răspunsurile în același loc."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un distribuitor vrea să ofere clienților acces la documentele comenzilor.",
      "Testăm fiecare rol și încercăm accesul cu două organizații diferite.",
      "Primești interfața convenită, scenariile de acces și instrucțiuni de administrare."
    ],
    "faq": [
      [
        "Poate portalul folosi datele din CRM?",
        "Da, dacă accesul și interfața permit un transfer documentat."
      ],
      [
        "Putem afișa prețuri diferite?",
        "Putem analiza regulile comerciale și testa ce vede fiecare tip de partener."
      ],
      [
        "Este nevoie de înregistrare publică?",
        "Putem porni cu invitații și drepturi acordate de administrator."
      ]
    ],
    "risk": "Verificăm drepturile de acces separat pentru fiecare organizație și rol.",
    "related": [
      [
        "crm-development",
        ""
      ],
      [
        "api-integrations",
        ""
      ],
      [
        "web-applications",
        ""
      ]
    ],
    "cta": "Cere o ofertă pentru portal"
  },
  "business-dashboards": {
    "title": "Dashboard-uri de marketing și raportare automată | MrSeo.tech",
    "description": "Construim tablouri de bord din surse agreate, cu definiții, filtre și actualizare documentate. Verificăm totalurile pe perioade concrete.",
    "kicker": "TABLOURI DE BORD",
    "hero": [
      "Dashboard-uri de marketing.",
      "Compară cifrele folosind aceleași reguli."
    ],
    "lead": "Construim tablouri de bord din surse agreate, cu definiții, filtre și actualizare documentate. Verificăm totalurile pe perioade concrete.",
    "intro": "De ce arată rapoartele cifre diferite?",
    "introText": "O echipă compară costurile reclamelor cu cererile primite în CRM.",
    "problems": [
      [
        "Indicatori cu definiții diferite",
        "Două echipe numesc conversii acțiuni diferite.",
        "Stabilim ce intră în fiecare indicator și notăm filtrele."
      ],
      [
        "Rapoarte refăcute manual",
        "Același tabel este copiat în fiecare săptămână.",
        "Automatizăm preluarea unde o permite sursa și afișăm ultima actualizare."
      ],
      [
        "Acces neclar",
        "Un raport este partajat mai larg decât trebuie.",
        "Stabilim rolurile și verificăm accesul înainte de predare."
      ]
    ],
    "process": [
      [
        "Indicatori cu definiții diferite",
        "Stabilim ce intră în fiecare indicator și notăm filtrele."
      ],
      [
        "Rapoarte refăcute manual",
        "Automatizăm preluarea unde o permite sursa și afișăm ultima actualizare."
      ],
      [
        "Acces neclar",
        "Stabilim rolurile și verificăm accesul înainte de predare."
      ]
    ],
    "outcomes": [
      [
        "Raport ușor de verificat",
        "Primești tabloul de bord, dicționarul indicatorilor și testele pentru surse și actualizare."
      ],
      [
        "Rapoarte refăcute manual",
        "Automatizăm preluarea unde o permite sursa și afișăm ultima actualizare."
      ],
      [
        "Acces neclar",
        "Stabilim rolurile și verificăm accesul înainte de predare."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "O echipă compară costurile reclamelor cu cererile primite în CRM.",
      "Aliniem intervalul și definițiile, apoi confruntăm datele pentru o săptămână.",
      "Primești tabloul de bord, dicționarul indicatorilor și testele pentru surse și actualizare."
    ],
    "faq": [
      [
        "Se poate folosi Looker Studio?",
        "Da, dacă sursele și cerințele permit. Verificăm conectorii înainte de alegere."
      ],
      [
        "Ce se întâmplă când o sursă întârzie?",
        "Afișăm ultima actualizare și convenim cum se anunță lipsa datelor."
      ],
      [
        "Include interpretarea lunară?",
        "Configurarea raportului și analiza periodică se pot contracta separat."
      ]
    ],
    "risk": "Notăm perioada, sursa și ultima actualizare pentru fiecare indicator.",
    "related": [
      [
        "analytics",
        ""
      ],
      [
        "ga4-conversions",
        ""
      ],
      [
        "api-integrations",
        ""
      ]
    ],
    "cta": "Discută un tablou de bord"
  },
  "ga4-conversions": {
    "title": "Configurare GA4, Google Tag Manager și conversii | MrSeo.tech",
    "description": "Configurăm evenimente GA4 și GTM pentru acțiunile relevante. Testăm valorile, evenimentele repetate și cazurile de consimțământ stabilite.",
    "kicker": "MĂSURAREA ACȚIUNILOR",
    "hero": [
      "GA4 și conversii.",
      "Verifică ce măsoară site-ul."
    ],
    "lead": "Configurăm evenimente GA4 și GTM pentru acțiunile relevante. Testăm valorile, evenimentele repetate și cazurile de consimțământ stabilite.",
    "intro": "Este înregistrată corect fiecare comandă sau cerere?",
    "introText": "Un magazin vede în rapoarte mai multe achiziții decât are în sistem.",
    "problems": [
      [
        "Comandă numărată de două ori",
        "Reîncărcarea paginii trimite din nou evenimentul.",
        "Verificăm identificatorul și eliminăm transmiterile duplicate."
      ],
      [
        "Formular numărat prea devreme",
        "Un clic se înregistrează chiar dacă trimiterea a eșuat.",
        "Trimitem evenimentul la confirmarea primirii."
      ],
      [
        "Date diferite între platforme",
        "Evenimentele folosesc monede ori câmpuri diferite.",
        "Comparăm valorile într-o sesiune de probă."
      ]
    ],
    "process": [
      [
        "Comandă numărată de două ori",
        "Verificăm identificatorul și eliminăm transmiterile duplicate."
      ],
      [
        "Formular numărat prea devreme",
        "Trimitem evenimentul la confirmarea primirii."
      ],
      [
        "Date diferite între platforme",
        "Comparăm valorile într-o sesiune de probă."
      ]
    ],
    "outcomes": [
      [
        "Măsurare documentată",
        "Primești lista evenimentelor, configurarea agreată și rezultatele pentru fiecare scenariu testat."
      ],
      [
        "Formular numărat prea devreme",
        "Trimitem evenimentul la confirmarea primirii."
      ],
      [
        "Date diferite între platforme",
        "Comparăm valorile într-o sesiune de probă."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin vede în rapoarte mai multe achiziții decât are în sistem.",
      "Simulăm o comandă și o reîncărcare, apoi comparăm evenimentele.",
      "Primești lista evenimentelor, configurarea agreată și rezultatele pentru fiecare scenariu testat."
    ],
    "faq": [
      [
        "Trebuie să schimbăm proprietatea GA4?",
        "Începem cu proprietatea existentă și discutăm separat dacă este nevoie de alta."
      ],
      [
        "Faceți și analiza datelor?",
        "Instalarea și verificarea măsurării sunt separate de analiza de performanță."
      ],
      [
        "Puteți testa comportamentul cu opțiuni diferite de consimțământ?",
        "Da. Verificăm ce evenimente se trimit în scenariile tehnice convenite."
      ]
    ],
    "risk": "Convenim ce acțiuni trebuie măsurate și în ce condiții se trimit datele.",
    "related": [
      [
        "analytics",
        ""
      ],
      [
        "google-ads-audit",
        ""
      ],
      [
        "business-dashboards",
        ""
      ]
    ],
    "cta": "Cere configurarea conversiilor"
  },
  "woocommerce-shopify-stores": {
    "title": "Shopify sau WooCommerce pentru magazinul tău | MrSeo.tech",
    "description": "Comparăm Shopify și WooCommerce după catalog, operare, plată, livrare și costuri. Primești o recomandare motivată înainte să comanzi dezvoltarea.",
    "kicker": "COMPARAȚIA PLATFORMELOR",
    "hero": [
      "Shopify sau WooCommerce?",
      "Alege după cum lucrează echipa."
    ],
    "lead": "Comparăm Shopify și WooCommerce după catalog, operare, plată, livrare și costuri. Primești o recomandare motivată înainte să comanzi dezvoltarea.",
    "intro": "Ce trebuie să poată face magazinul tău?",
    "introText": "Un comerciant cu multe mărimi vrea să schimbe rapid prețuri și stocuri.",
    "problems": [
      [
        "Catalog cu multe variante",
        "Schimbările de preț și stoc consumă timp.",
        "Încercăm un set reprezentativ de produse pe ambele platforme."
      ],
      [
        "Necesități la plată și livrare",
        "O opțiune poate depinde de regiune, contract și plan.",
        "Verificăm documentația și costurile cunoscute pentru soluțiile cerute."
      ],
      [
        "Costuri greu de comparat",
        "Licențele, găzduirea și mentenanța intră în bugete diferite.",
        "Separăm investiția inițială de costurile recurente și explicăm responsabilitățile."
      ]
    ],
    "process": [
      [
        "Catalog cu multe variante",
        "Încercăm un set reprezentativ de produse pe ambele platforme."
      ],
      [
        "Necesități la plată și livrare",
        "Verificăm documentația și costurile cunoscute pentru soluțiile cerute."
      ],
      [
        "Costuri greu de comparat",
        "Separăm investiția inițială de costurile recurente și explicăm responsabilitățile."
      ]
    ],
    "outcomes": [
      [
        "Decizie argumentată",
        "Primești criteriile, recomandarea și dependențele de verificat înaintea construcției."
      ],
      [
        "Necesități la plată și livrare",
        "Verificăm documentația și costurile cunoscute pentru soluțiile cerute."
      ],
      [
        "Costuri greu de comparat",
        "Separăm investiția inițială de costurile recurente și explicăm responsabilitățile."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un comerciant cu multe mărimi vrea să schimbe rapid prețuri și stocuri.",
      "Comparăm administrarea variantelor și o comandă de probă în ambele opțiuni.",
      "Primești criteriile, recomandarea și dependențele de verificat înaintea construcției."
    ],
    "faq": [
      [
        "Care este opțiunea mai simplă?",
        "Depinde de catalog, de extensii și de cine administrează magazinul."
      ],
      [
        "Puteți verifica furnizorul actual?",
        "Da, pe baza documentației, contractului și informațiilor disponibile."
      ],
      [
        "Include construirea magazinului?",
        "Comparația se încheie cu o recomandare. Dezvoltarea platformei alese este separată."
      ]
    ],
    "risk": "Comparăm opțiunile disponibile în regiunea și planul potrivit magazinului.",
    "related": [
      [
        "shopify-development",
        ""
      ],
      [
        "woocommerce-development",
        ""
      ],
      [
        "online-shop-development",
        ""
      ]
    ],
    "cta": "Compară platformele magazinului"
  },
  "google-shopping": {
    "title": "Administrare Google Shopping pentru magazine online | MrSeo.tech",
    "description": "Configurăm și analizăm campanii Shopping standard. Verificăm datele produselor și bugetul pe grupuri înainte de a face schimbări.",
    "kicker": "CAMPANII GOOGLE SHOPPING",
    "hero": [
      "Google Shopping pentru magazine.",
      "Urmărește bugetul pe produse."
    ],
    "lead": "Configurăm și analizăm campanii Shopping standard. Verificăm datele produselor și bugetul pe grupuri înainte de a face schimbări.",
    "intro": "Ce produse consumă buget și ce comenzi aduc?",
    "introText": "Un magazin de casă și grădină vrea să trateze separat produsele sezoniere.",
    "problems": [
      [
        "Produse cu informații diferite",
        "Prețul și disponibilitatea nu coincid cu pagina magazinului.",
        "Comparăm loturi de produse cu datele din Merchant Center."
      ],
      [
        "Buget împărțit la întâmplare",
        "Produse cu marje diferite folosesc aceleași setări.",
        "Separăm grupurile după criteriile comerciantului."
      ],
      [
        "Comenzi raportate incorect",
        "O comandă apare de două ori sau cu altă valoare.",
        "Verificăm o comandă de probă și documentăm rezultatul."
      ]
    ],
    "process": [
      [
        "Produse cu informații diferite",
        "Comparăm loturi de produse cu datele din Merchant Center."
      ],
      [
        "Buget împărțit la întâmplare",
        "Separăm grupurile după criteriile comerciantului."
      ],
      [
        "Comenzi raportate incorect",
        "Verificăm o comandă de probă și documentăm rezultatul."
      ]
    ],
    "outcomes": [
      [
        "Campanie Shopping verificată",
        "Primești structura grupurilor, observațiile despre catalog și verificările de măsurare."
      ],
      [
        "Buget împărțit la întâmplare",
        "Separăm grupurile după criteriile comerciantului."
      ],
      [
        "Comenzi raportate incorect",
        "Verificăm o comandă de probă și documentăm rezultatul."
      ]
    ],
    "example": [
      "Situație ilustrativă",
      "Un magazin de casă și grădină vrea să trateze separat produsele sezoniere.",
      "Comparăm categoriile, cheltuielile și semnalele de conversie.",
      "Primești structura grupurilor, observațiile despre catalog și verificările de măsurare."
    ],
    "faq": [
      [
        "Când are sens Shopping standard?",
        "Când ai nevoie de grupuri de produse și de controlul direct al campaniei de catalog."
      ],
      [
        "Include Performance Max?",
        "Îl poți contracta separat pentru obiective, materiale și inventar pe mai multe canale."
      ],
      [
        "Puteți rezolva și produsele respinse?",
        "Asistența Merchant Center tratează separat diagnosticarea și remedierea respingerilor."
      ]
    ],
    "risk": "Începem cu datele din Merchant Center și produsele reprezentative pentru buget.",
    "related": [
      [
        "merchant-center-help",
        ""
      ],
      [
        "performance-max",
        ""
      ],
      [
        "catalog-automation",
        ""
      ]
    ],
    "cta": "Discută campania Shopping"
  }
}
MRSEO_RO_MARKET
 ,true,512,JSON_THROW_ON_ERROR);
}
