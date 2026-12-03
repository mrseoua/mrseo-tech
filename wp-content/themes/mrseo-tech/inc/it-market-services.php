<?php
if(!defined('ABSPATH'))exit;

function mrseo_it_market_services(){
 static $services=null;
 return $services??=json_decode(<<<'MRSEO_IT_MARKET'
{
  "seo": {
    "title": "Agenzia SEO per aziende | MrSeo.tech",
    "description": "Partiamo dalle ricerche dei tuoi clienti e dalle pagine che possono rispondere. Interveniamo sui problemi di visibilità e seguiamo le richieste attribuibili al sito.",
    "kicker": "Agenzia SEO per aziende",
    "hero": [
      "Agenzia SEO per aziende.",
      "Raggiungi chi cerca i tuoi servizi."
    ],
    "lead": "Partiamo dalle ricerche dei tuoi clienti e dalle pagine che possono rispondere. Interveniamo sui problemi di visibilità e seguiamo le richieste attribuibili al sito.",
    "intro": "Pagine in concorrenza",
    "introText": "Più URL cercano di rispondere alla stessa domanda.",
    "problems": [
      [
        "Pagine in concorrenza",
        "Più URL cercano di rispondere alla stessa domanda.",
        "Assegniamo un intento a ogni pagina e correggiamo i collegamenti interni."
      ],
      [
        "Pagine importanti assenti",
        "Google mostra articoli secondari e ignora i servizi.",
        "Controlliamo l’indicizzazione e come si arriva alle pagine commerciali."
      ],
      [
        "Visite poco pertinenti",
        "Il sito attira persone che cercano un altro servizio.",
        "Colleghiamo query, pagine e richieste per capire dove intervenire."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Assegniamo un intento a ogni pagina e correggiamo i collegamenti interni."
      ],
      [
        "Intervento concordato",
        "Controlliamo l’indicizzazione e come si arriva alle pagine commerciali."
      ],
      [
        "Collaudo",
        "Colleghiamo query, pagine e richieste per capire dove intervenire."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un piano SEO con priorità, pagine da migliorare e dati di partenza da confrontare."
      ],
      [
        "Pagine importanti assenti",
        "Controlliamo l’indicizzazione e come si arriva alle pagine commerciali."
      ],
      [
        "Visite poco pertinenti",
        "Colleghiamo query, pagine e richieste per capire dove intervenire."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Più URL cercano di rispondere alla stessa domanda.",
      "Assegniamo un intento a ogni pagina e correggiamo i collegamenti interni.",
      "Un piano SEO con priorità, pagine da migliorare e dati di partenza da confrontare."
    ],
    "faq": [
      [
        "Come controllate i progressi?",
        "Confrontiamo impressioni, clic e richieste sulle pagine trattate, dichiarando i limiti dei dati."
      ],
      [
        "Come affrontate questo caso: pagine importanti assenti?",
        "Controlliamo l’indicizzazione e come si arriva alle pagine commerciali."
      ],
      [
        "Come verificate questo punto: visite poco pertinenti?",
        "Colleghiamo query, pagine e richieste per capire dove intervenire."
      ]
    ],
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "seo-consulting",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "ecommerce-seo": {
    "title": "SEO per e-commerce e cataloghi | MrSeo.tech",
    "description": "Organizziamo categorie, schede e filtri perché i motori raggiungano le pagine utili e i visitatori trovino il prodotto giusto.",
    "kicker": "SEO per e-commerce e cataloghi",
    "hero": [
      "SEO per e-commerce.",
      "Rendi trovabili categorie e prodotti."
    ],
    "lead": "Organizziamo categorie, schede e filtri perché i motori raggiungano le pagine utili e i visitatori trovino il prodotto giusto.",
    "intro": "Troppe URL dei filtri",
    "introText": "Ogni combinazione genera pagine quasi identiche.",
    "problems": [
      [
        "Troppe URL dei filtri",
        "Ogni combinazione genera pagine quasi identiche.",
        "Distinguiamo le selezioni da indicizzare dai filtri destinati alla navigazione."
      ],
      [
        "Prodotti esauriti",
        "Alcune schede continuano a ricevere visite senza merce disponibile.",
        "Concordiamo come gestire ciascun caso in base al rientro, al sostituto o alla dismissione."
      ],
      [
        "Categorie difficili da raggiungere",
        "Le famiglie di prodotto sono sepolte nei menu.",
        "Riduciamo i passaggi verso le categorie utili e verifichiamo i link dalle schede."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Distinguiamo le selezioni da indicizzare dai filtri destinati alla navigazione."
      ],
      [
        "Intervento concordato",
        "Concordiamo come gestire ciascun caso in base al rientro, al sostituto o alla dismissione."
      ],
      [
        "Collaudo",
        "Riduciamo i passaggi verso le categorie utili e verifichiamo i link dalle schede."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Una struttura di catalogo con regole per filtri e prodotti, verificata su schede rappresentative."
      ],
      [
        "Prodotti esauriti",
        "Concordiamo come gestire ciascun caso in base al rientro, al sostituto o alla dismissione."
      ],
      [
        "Categorie difficili da raggiungere",
        "Riduciamo i passaggi verso le categorie utili e verifichiamo i link dalle schede."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Ogni combinazione genera pagine quasi identiche.",
      "Distinguiamo le selezioni da indicizzare dai filtri destinati alla navigazione.",
      "Una struttura di catalogo con regole per filtri e prodotti, verificata su schede rappresentative."
    ],
    "faq": [
      [
        "Sistemate tutte le schede insieme?",
        "Partiamo da modelli e campioni. Estendiamo le regole al catalogo dopo avere verificato che si adattino ai tipi di prodotto."
      ],
      [
        "Come affrontate questo caso: prodotti esauriti?",
        "Concordiamo come gestire ciascun caso in base al rientro, al sostituto o alla dismissione."
      ],
      [
        "Come verificate questo punto: categorie difficili da raggiungere?",
        "Riduciamo i passaggi verso le categorie utili e verifichiamo i link dalle schede."
      ]
    ],
    "related": [
      [
        "shopify-seo",
        ""
      ],
      [
        "store-conversion",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "seo-audit": {
    "title": "Audit SEO con piano di intervento | MrSeo.tech",
    "description": "Verifichiamo su URL reali cosa limita la ricerca organica e consegniamo un rapporto con prove, impatto e ordine di intervento.",
    "kicker": "Audit SEO con piano di intervento",
    "hero": [
      "Audit SEO del sito.",
      "Individua le correzioni prioritarie."
    ],
    "lead": "Verifichiamo su URL reali cosa limita la ricerca organica e consegniamo un rapporto con prove, impatto e ordine di intervento.",
    "intro": "Traffico in calo",
    "introText": "Le visite sono scese dopo diversi aggiornamenti del sito.",
    "problems": [
      [
        "Traffico in calo",
        "Le visite sono scese dopo diversi aggiornamenti del sito.",
        "Confrontiamo le variazioni per pagina con gli interventi noti."
      ],
      [
        "Segnalazioni contraddittorie",
        "Gli strumenti mostrano errori generici o senza conseguenze.",
        "Riproduciamo i problemi sugli URL coinvolti e separiamo gli avvisi dalle priorità."
      ],
      [
        "Richieste senza responsabile",
        "Le attività SEO sono disperse tra più team.",
        "Documentiamo le correzioni e i controlli che aiutano ad assegnarle."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Confrontiamo le variazioni per pagina con gli interventi noti."
      ],
      [
        "Intervento concordato",
        "Riproduciamo i problemi sugli URL coinvolti e separiamo gli avvisi dalle priorità."
      ],
      [
        "Collaudo",
        "Documentiamo le correzioni e i controlli che aiutano ad assegnarle."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un rapporto con URL campione, riscontri, priorità e criteri per verificare le correzioni."
      ],
      [
        "Segnalazioni contraddittorie",
        "Riproduciamo i problemi sugli URL coinvolti e separiamo gli avvisi dalle priorità."
      ],
      [
        "Richieste senza responsabile",
        "Documentiamo le correzioni e i controlli che aiutano ad assegnarle."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Le visite sono scese dopo diversi aggiornamenti del sito.",
      "Confrontiamo le variazioni per pagina con gli interventi noti.",
      "Un rapporto con URL campione, riscontri, priorità e criteri per verificare le correzioni."
    ],
    "faq": [
      [
        "L’audit comprende le modifiche?",
        "L’audit consegna diagnosi e priorità. Le correzioni possono essere concordate in un incarico separato."
      ],
      [
        "Come affrontate questo caso: segnalazioni contraddittorie?",
        "Riproduciamo i problemi sugli URL coinvolti e separiamo gli avvisi dalle priorità."
      ],
      [
        "Come verificate questo punto: richieste senza responsabile?",
        "Documentiamo le correzioni e i controlli che aiutano ad assegnarle."
      ]
    ],
    "related": [
      [
        "technical-seo",
        ""
      ],
      [
        "seo-consulting",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "seo-consulting": {
    "title": "Consulenza SEO e strategia | MrSeo.tech",
    "description": "Aiutiamo il tuo team a leggere i dati, scegliere le pagine da sviluppare e valutare modifiche già pianificate.",
    "kicker": "Consulenza SEO e strategia",
    "hero": [
      "Consulenza SEO per il tuo team.",
      "Decidi quali interventi fare prima."
    ],
    "lead": "Aiutiamo il tuo team a leggere i dati, scegliere le pagine da sviluppare e valutare modifiche già pianificate. La consulenza produce decisioni da usare nel lavoro quotidiano.",
    "intro": "Priorità discordanti",
    "introText": "Redazione e sviluppo hanno liste di attività diverse.",
    "problems": [
      [
        "Priorità discordanti",
        "Redazione e sviluppo hanno liste di attività diverse.",
        "Colleghiamo i problemi osservati ai vincoli e agli obiettivi comuni."
      ],
      [
        "Nuove sezioni in arrivo",
        "Una nuova gamma cambia l’organizzazione del sito.",
        "Rivediamo la proposta per identificare pagine, link e misure coinvolte."
      ],
      [
        "Audit già disponibili",
        "Il team ha rapporti ma le raccomandazioni restano ferme.",
        "Selezioniamo quelle utilizzabili e le trasformiamo in prossime azioni."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Colleghiamo i problemi osservati ai vincoli e agli obiettivi comuni."
      ],
      [
        "Intervento concordato",
        "Rivediamo la proposta per identificare pagine, link e misure coinvolte."
      ],
      [
        "Collaudo",
        "Selezioniamo quelle utilizzabili e le trasformiamo in prossime azioni."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Una nota operativa con decisioni, responsabilità e ordine di intervento."
      ],
      [
        "Nuove sezioni in arrivo",
        "Rivediamo la proposta per identificare pagine, link e misure coinvolte."
      ],
      [
        "Audit già disponibili",
        "Selezioniamo quelle utilizzabili e le trasformiamo in prossime azioni."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Redazione e sviluppo hanno liste di attività diverse.",
      "Colleghiamo i problemi osservati ai vincoli e agli obiettivi comuni.",
      "Una nota operativa con decisioni, responsabilità e ordine di intervento."
    ],
    "faq": [
      [
        "Potete affiancare chi segue già il sito?",
        "Sì. Partiamo dai dati e dai piani del team e concordiamo tempi e formato delle revisioni."
      ],
      [
        "Come affrontate questo caso: nuove sezioni in arrivo?",
        "Rivediamo la proposta per identificare pagine, link e misure coinvolte."
      ],
      [
        "Come verificate questo punto: audit già disponibili?",
        "Selezioniamo quelle utilizzabili e le trasformiamo in prossime azioni."
      ]
    ],
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "seo-relaunch",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "technical-seo": {
    "title": "SEO tecnica e correzioni di indicizzazione | MrSeo.tech",
    "description": "Correggiamo i problemi confermati di scansione, indirizzi di riferimento e accesso alle pagine. Le verifiche si fanno sui modelli interessati.",
    "kicker": "SEO tecnica e correzioni di indicizzazione",
    "hero": [
      "SEO tecnica per siti web.",
      "Rendi visibili le pagine utili."
    ],
    "lead": "Correggiamo i problemi confermati di scansione, indirizzi di riferimento e accesso alle pagine. Le verifiche si fanno sui modelli interessati.",
    "intro": "URL utili esclusi",
    "introText": "Le istruzioni del sito indicano una pagina diversa da quella attesa.",
    "problems": [
      [
        "URL utili esclusi",
        "Le istruzioni del sito indicano una pagina diversa da quella attesa.",
        "Verifichiamo direttive e indirizzo di riferimento e interveniamo sui modelli coinvolti."
      ],
      [
        "Parametri senza controllo",
        "I filtri moltiplicano URL simili.",
        "Raggruppiamo i casi e proviamo le regole su un campione prima di applicarle."
      ],
      [
        "Problemi dopo un aggiornamento",
        "Alcuni collegamenti, reindirizzamenti o tempi sono cambiati.",
        "Isoliamo la modifica e ripetiamo i controlli sulle pagine interessate."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Verifichiamo direttive e indirizzo di riferimento e interveniamo sui modelli coinvolti."
      ],
      [
        "Intervento concordato",
        "Raggruppiamo i casi e proviamo le regole su un campione prima di applicarle."
      ],
      [
        "Collaudo",
        "Isoliamo la modifica e ripetiamo i controlli sulle pagine interessate."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Correzioni tracciabili e controlli ripetibili sugli URL di esempio."
      ],
      [
        "Parametri senza controllo",
        "Raggruppiamo i casi e proviamo le regole su un campione prima di applicarle."
      ],
      [
        "Problemi dopo un aggiornamento",
        "Isoliamo la modifica e ripetiamo i controlli sulle pagine interessate."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Le istruzioni del sito indicano una pagina diversa da quella attesa.",
      "Verifichiamo direttive e indirizzo di riferimento e interveniamo sui modelli coinvolti.",
      "Correzioni tracciabili e controlli ripetibili sugli URL di esempio."
    ],
    "faq": [
      [
        "Potete partire da un audit esistente?",
        "Sì. Confermiamo gli errori e concordiamo con chi gestisce il sito come applicare e verificare gli interventi."
      ],
      [
        "Come affrontate questo caso: parametri senza controllo?",
        "Raggruppiamo i casi e proviamo le regole su un campione prima di applicarle."
      ],
      [
        "Come verificate questo punto: problemi dopo un aggiornamento?",
        "Isoliamo la modifica e ripetiamo i controlli sulle pagine interessate."
      ]
    ],
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "wordpress-seo",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "seo-relaunch": {
    "title": "Migrazione SEO e rifacimento del sito | MrSeo.tech",
    "description": "Prepariamo il passaggio a nuovi URL, dominio o struttura. Controlliamo i reindirizzamenti e i segnali di ricerca prima e dopo la messa online.",
    "kicker": "Migrazione SEO e rifacimento del sito",
    "hero": [
      "Migrazione SEO del sito.",
      "Difendi il valore delle pagine utili."
    ],
    "lead": "Prepariamo il passaggio a nuovi URL, dominio o struttura. Controlliamo i reindirizzamenti e i segnali di ricerca prima e dopo la messa online.",
    "intro": "Indirizzi in dismissione",
    "introText": "Le pagine che ricevono visite stanno per cambiare percorso.",
    "problems": [
      [
        "Indirizzi in dismissione",
        "Le pagine che ricevono visite stanno per cambiare percorso.",
        "Attribuiamo una destinazione pertinente e segnaliamo le rimozioni intenzionali."
      ],
      [
        "Copia di test con direttive provvisorie",
        "Nel nuovo sito rimangono link di collaudo e istruzioni temporanee.",
        "Verifichiamo la configurazione prima del passaggio."
      ],
      [
        "Perdita di pagine dopo il rilascio",
        "La sitemap include URL non più validi o catene di redirect.",
        "Verifichiamo vecchi e nuovi indirizzi e classifichiamo le anomalie."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Attribuiamo una destinazione pertinente e segnaliamo le rimozioni intenzionali."
      ],
      [
        "Intervento concordato",
        "Verifichiamo la configurazione prima del passaggio."
      ],
      [
        "Collaudo",
        "Verifichiamo vecchi e nuovi indirizzi e classifichiamo le anomalie."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Una mappa dei reindirizzamenti, una lista di controlli e un registro delle anomalie dopo il passaggio."
      ],
      [
        "Copia di test con direttive provvisorie",
        "Verifichiamo la configurazione prima del passaggio."
      ],
      [
        "Perdita di pagine dopo il rilascio",
        "Verifichiamo vecchi e nuovi indirizzi e classifichiamo le anomalie."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Le pagine che ricevono visite stanno per cambiare percorso.",
      "Attribuiamo una destinazione pertinente e segnaliamo le rimozioni intenzionali.",
      "Una mappa dei reindirizzamenti, una lista di controlli e un registro delle anomalie dopo il passaggio."
    ],
    "faq": [
      [
        "Quando conviene coinvolgervi?",
        "Quando è disponibile la nuova struttura. Possiamo confrontarla con la versione ancora raggiungibile."
      ],
      [
        "Come affrontate questo caso: copia di test con direttive provvisorie?",
        "Verifichiamo la configurazione prima del passaggio."
      ],
      [
        "Come verificate questo punto: perdita di pagine dopo il rilascio?",
        "Verifichiamo vecchi e nuovi indirizzi e classifichiamo le anomalie."
      ]
    ],
    "related": [
      [
        "website-redesign",
        ""
      ],
      [
        "technical-seo",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "shopify-seo": {
    "title": "SEO Shopify per collezioni e prodotti | MrSeo.tech",
    "description": "Interveniamo su collezioni, URL dei prodotti e tema Shopify per far emergere le pagine che aiutano a scegliere e comprare.",
    "kicker": "SEO Shopify per collezioni e prodotti",
    "hero": [
      "SEO per Shopify.",
      "Dai visibilità alle collezioni utili."
    ],
    "lead": "Interveniamo su collezioni, URL dei prodotti e tema Shopify per far emergere le pagine che aiutano a scegliere e comprare.",
    "intro": "Collezioni sovrapposte",
    "introText": "Più selezioni competono per gli stessi prodotti e termini.",
    "problems": [
      [
        "Collezioni sovrapposte",
        "Più selezioni competono per gli stessi prodotti e termini.",
        "Definiamo il ruolo delle collezioni e la loro posizione nel menu."
      ],
      [
        "Più percorsi allo stesso prodotto",
        "Un articolo appare sotto URL diversi dalle collezioni.",
        "Verifichiamo gli indirizzi di riferimento e i link delle schede."
      ],
      [
        "Tema carico di app",
        "Degli elementi si caricano anche quando non servono.",
        "Individuiamo le risorse più pesanti e verifichiamo gli interventi concordati."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Definiamo il ruolo delle collezioni e la loro posizione nel menu."
      ],
      [
        "Intervento concordato",
        "Verifichiamo gli indirizzi di riferimento e i link delle schede."
      ],
      [
        "Collaudo",
        "Individuiamo le risorse più pesanti e verifichiamo gli interventi concordati."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Regole per collezioni e schede, con verifiche sul tema e sui prodotti campione."
      ],
      [
        "Più percorsi allo stesso prodotto",
        "Verifichiamo gli indirizzi di riferimento e i link delle schede."
      ],
      [
        "Tema carico di app",
        "Individuiamo le risorse più pesanti e verifichiamo gli interventi concordati."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Più selezioni competono per gli stessi prodotti e termini.",
      "Definiamo il ruolo delle collezioni e la loro posizione nel menu.",
      "Regole per collezioni e schede, con verifiche sul tema e sui prodotti campione."
    ],
    "faq": [
      [
        "Serve sostituire il tema?",
        "Lo valutiamo solo dopo aver verificato se il tema e le app attuali consentono le correzioni."
      ],
      [
        "Come affrontate questo caso: più percorsi allo stesso prodotto?",
        "Verifichiamo gli indirizzi di riferimento e i link delle schede."
      ],
      [
        "Come verificate questo punto: tema carico di app?",
        "Individuiamo le risorse più pesanti e verifichiamo gli interventi concordati."
      ]
    ],
    "related": [
      [
        "shopify-development",
        ""
      ],
      [
        "ecommerce-seo",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "wordpress-seo": {
    "title": "SEO WordPress per pagine e archivi | MrSeo.tech",
    "description": "Controlliamo categorie, archivi e impostazioni dei plugin SEO. Ogni tipo di contenuto deve guidare i lettori verso informazioni utili.",
    "kicker": "SEO WordPress per pagine e archivi",
    "hero": [
      "SEO per WordPress.",
      "Metti in evidenza le pagine giuste."
    ],
    "lead": "Controlliamo categorie, archivi e impostazioni dei plugin SEO. Ogni tipo di contenuto deve guidare i lettori verso informazioni utili.",
    "intro": "Molti archivi ripetuti",
    "introText": "Tag, categorie e autori ripropongono gli stessi contenuti.",
    "problems": [
      [
        "Molti archivi ripetuti",
        "Tag, categorie e autori ripropongono gli stessi contenuti.",
        "Identifichiamo quali archivi servono davvero ai lettori."
      ],
      [
        "Impostazioni in conflitto",
        "Tema e plugin producono istruzioni diverse per gli stessi URL.",
        "Controlliamo metadati, indirizzi e sitemap per tipo di pagina."
      ],
      [
        "Servizi isolati",
        "Gli articoli ricevono visite senza portarle alle pagine del servizio.",
        "Individuiamo collegamenti pertinenti nelle pagine già frequentate."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Identifichiamo quali archivi servono davvero ai lettori."
      ],
      [
        "Intervento concordato",
        "Controlliamo metadati, indirizzi e sitemap per tipo di pagina."
      ],
      [
        "Collaudo",
        "Individuiamo collegamenti pertinenti nelle pagine già frequentate."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Una configurazione SEO documentata per tipi di contenuto, con esempi di verifica e link da migliorare."
      ],
      [
        "Impostazioni in conflitto",
        "Controlliamo metadati, indirizzi e sitemap per tipo di pagina."
      ],
      [
        "Servizi isolati",
        "Individuiamo collegamenti pertinenti nelle pagine già frequentate."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Tag, categorie e autori ripropongono gli stessi contenuti.",
      "Identifichiamo quali archivi servono davvero ai lettori.",
      "Una configurazione SEO documentata per tipi di contenuto, con esempi di verifica e link da migliorare."
    ],
    "faq": [
      [
        "Dobbiamo cambiare il plugin SEO?",
        "Verifichiamo prima quello installato, i suoi limiti e gli effetti di un’eventuale sostituzione."
      ],
      [
        "Come affrontate questo caso: impostazioni in conflitto?",
        "Controlliamo metadati, indirizzi e sitemap per tipo di pagina."
      ],
      [
        "Come verificate questo punto: servizi isolati?",
        "Individuiamo collegamenti pertinenti nelle pagine già frequentate."
      ]
    ],
    "related": [
      [
        "technical-seo",
        ""
      ],
      [
        "wordpress-development",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "google-ads": {
    "title": "Agenzia Google Ads e gestione campagne | MrSeo.tech",
    "description": "Impostiamo o riprendiamo campagne partendo da zone, ricerche e obiettivi tracciabili. Analizziamo richieste e vendite che il tuo team può verificare.",
    "kicker": "Agenzia Google Ads e gestione campagne",
    "hero": [
      "Google Ads per aziende.",
      "Collega la spesa a richieste utili."
    ],
    "lead": "Impostiamo o riprendiamo campagne partendo da zone, ricerche e obiettivi tracciabili. Analizziamo richieste e vendite che il tuo team può verificare.",
    "intro": "Ricerche fuori obiettivo",
    "introText": "Gli annunci si attivano per richieste estranee all’offerta.",
    "problems": [
      [
        "Ricerche fuori obiettivo",
        "Gli annunci si attivano per richieste estranee all’offerta.",
        "Esaminiamo i termini e rivediamo targeting ed esclusioni."
      ],
      [
        "Conversioni poco attendibili",
        "Il semplice clic su un pulsante risulta come richiesta inoltrata.",
        "Confrontiamo gli eventi con le azioni realmente completate."
      ],
      [
        "Budget difficile da ripartire",
        "Campagne diverse condividono gli stessi indicatori.",
        "Separiamo gli obiettivi e le voci di spesa nel report."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Esaminiamo i termini e rivediamo targeting ed esclusioni."
      ],
      [
        "Intervento concordato",
        "Confrontiamo gli eventi con le azioni realmente completate."
      ],
      [
        "Collaudo",
        "Separiamo gli obiettivi e le voci di spesa nel report."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un piano di campagne con obiettivi, verifiche di misurazione e report sui costi."
      ],
      [
        "Conversioni poco attendibili",
        "Confrontiamo gli eventi con le azioni realmente completate."
      ],
      [
        "Budget difficile da ripartire",
        "Separiamo gli obiettivi e le voci di spesa nel report."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Gli annunci si attivano per richieste estranee all’offerta.",
      "Esaminiamo i termini e rivediamo targeting ed esclusioni.",
      "Un piano di campagne con obiettivi, verifiche di misurazione e report sui costi."
    ],
    "faq": [
      [
        "Come viene gestito il budget?",
        "La spesa addebitata da Google e il compenso per gestione o configurazione sono concordati separatamente."
      ],
      [
        "Come affrontate questo caso: conversioni poco attendibili?",
        "Confrontiamo gli eventi con le azioni realmente completate."
      ],
      [
        "Come verificate questo punto: budget difficile da ripartire?",
        "Separiamo gli obiettivi e le voci di spesa nel report."
      ]
    ],
    "related": [
      [
        "google-ads-audit",
        ""
      ],
      [
        "ga4-conversions",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "performance-max": {
    "title": "Campagne Performance Max | MrSeo.tech",
    "description": "Rivediamo conversioni, gruppi di prodotti e risorse creative per allineare Performance Max alle azioni e alle vendite che vuoi promuovere.",
    "kicker": "Campagne Performance Max",
    "hero": [
      "Campagne Performance Max.",
      "Imposta obiettivi verificabili."
    ],
    "lead": "Rivediamo conversioni, gruppi di prodotti e risorse creative per allineare Performance Max alle azioni e alle vendite che vuoi promuovere.",
    "intro": "Segnali scollegati dalle vendite",
    "introText": "Azioni di navigazione vengono trattate come acquisti.",
    "problems": [
      [
        "Segnali scollegati dalle vendite",
        "Azioni di navigazione vengono trattate come acquisti.",
        "Controlliamo le conversioni principali e i valori associati."
      ],
      [
        "Offerte diverse nello stesso gruppo",
        "Prodotti con obiettivi diversi condividono testi e immagini.",
        "Organizziamo i gruppi in base al catalogo e ai risultati da misurare."
      ],
      [
        "Prezzi o stock incoerenti",
        "Feed e sito mostrano informazioni differenti.",
        "Confrontiamo le schede e correggiamo le fonti comprese nell’incarico."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Controlliamo le conversioni principali e i valori associati."
      ],
      [
        "Intervento concordato",
        "Organizziamo i gruppi in base al catalogo e ai risultati da misurare."
      ],
      [
        "Collaudo",
        "Confrontiamo le schede e correggiamo le fonti comprese nell’incarico."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Gruppi definiti, conversioni verificate e controlli su feed e pagine prodotto."
      ],
      [
        "Offerte diverse nello stesso gruppo",
        "Organizziamo i gruppi in base al catalogo e ai risultati da misurare."
      ],
      [
        "Prezzi o stock incoerenti",
        "Confrontiamo le schede e correggiamo le fonti comprese nell’incarico."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Azioni di navigazione vengono trattate come acquisti.",
      "Controlliamo le conversioni principali e i valori associati.",
      "Gruppi definiti, conversioni verificate e controlli su feed e pagine prodotto."
    ],
    "faq": [
      [
        "Il feed è sempre necessario?",
        "Per promuovere prodotti serve un catalogo adatto. Una campagna per richieste può avere una configurazione diversa."
      ],
      [
        "Come affrontate questo caso: offerte diverse nello stesso gruppo?",
        "Organizziamo i gruppi in base al catalogo e ai risultati da misurare."
      ],
      [
        "Come verificate questo punto: prezzi o stock incoerenti?",
        "Confrontiamo le schede e correggiamo le fonti comprese nell’incarico."
      ]
    ],
    "related": [
      [
        "google-shopping",
        ""
      ],
      [
        "ga4-conversions",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "online-shop-development": {
    "title": "Creazione di siti e-commerce | MrSeo.tech",
    "description": "Progettiamo il negozio a partire da catalogo, spedizioni e lavoro del team. Scegliamo la piattaforma in base alla gestione quotidiana e alle esigenze di vendita.",
    "kicker": "Creazione di siti e-commerce",
    "hero": [
      "Realizzazione di e-commerce.",
      "Semplifica il percorso di acquisto."
    ],
    "lead": "Progettiamo il negozio a partire da catalogo, spedizioni e lavoro del team. Scegliamo la piattaforma in base alla gestione quotidiana e alle esigenze di vendita.",
    "intro": "Catalogo disordinato",
    "introText": "Varianti, scorte e prezzi seguono regole diverse.",
    "problems": [
      [
        "Catalogo disordinato",
        "Varianti, scorte e prezzi seguono regole diverse.",
        "Definiamo campi, fonti e responsabilità degli aggiornamenti."
      ],
      [
        "Piattaforme difficili da confrontare",
        "Canoni, estensioni e integrazioni non sono chiari.",
        "Confrontiamo le funzioni necessarie e i costi ricorrenti."
      ],
      [
        "Clienti fermi al carrello",
        "Costi e tempi compaiono troppo tardi.",
        "Verifichiamo le informazioni e proviamo acquisto e conferma su mobile."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Definiamo campi, fonti e responsabilità degli aggiornamenti."
      ],
      [
        "Intervento concordato",
        "Confrontiamo le funzioni necessarie e i costi ricorrenti."
      ],
      [
        "Collaudo",
        "Verifichiamo le informazioni e proviamo acquisto e conferma su mobile."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un negozio con catalogo gestibile, acquisto collaudato e indicazioni per gli aggiornamenti."
      ],
      [
        "Piattaforme difficili da confrontare",
        "Confrontiamo le funzioni necessarie e i costi ricorrenti."
      ],
      [
        "Clienti fermi al carrello",
        "Verifichiamo le informazioni e proviamo acquisto e conferma su mobile."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Varianti, scorte e prezzi seguono regole diverse.",
      "Definiamo campi, fonti e responsabilità degli aggiornamenti.",
      "Un negozio con catalogo gestibile, acquisto collaudato e indicazioni per gli aggiornamenti."
    ],
    "faq": [
      [
        "Come scegliete la piattaforma?",
        "Valutiamo catalogo, autonomia del team, strumenti da collegare e regole di pagamento e spedizione."
      ],
      [
        "Come affrontate questo caso: piattaforme difficili da confrontare?",
        "Confrontiamo le funzioni necessarie e i costi ricorrenti."
      ],
      [
        "Come verificate questo punto: clienti fermi al carrello?",
        "Verifichiamo le informazioni e proviamo acquisto e conferma su mobile."
      ]
    ],
    "related": [
      [
        "woocommerce-shopify-stores",
        ""
      ],
      [
        "store-migration",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "shopify-development": {
    "title": "Realizzazione di negozi Shopify | MrSeo.tech",
    "description": "Configuriamo Shopify intorno a varianti, collezioni e aree di spedizione. Il collaudo riproduce un acquisto rappresentativo e le conferme previste.",
    "kicker": "Realizzazione di negozi Shopify",
    "hero": [
      "Sviluppo di negozi Shopify.",
      "Dalle collezioni al primo ordine."
    ],
    "lead": "Configuriamo Shopify intorno a varianti, collezioni e aree di spedizione. Il collaudo riproduce un acquisto rappresentativo e le conferme previste.",
    "intro": "Varianti disomogenee",
    "introText": "Taglie e opzioni hanno nomi diversi tra articoli simili.",
    "problems": [
      [
        "Varianti disomogenee",
        "Taglie e opzioni hanno nomi diversi tra articoli simili.",
        "Uniformiamo gli attributi e proviamo le collezioni campione."
      ],
      [
        "Regole di vendita da verificare",
        "Spedizione e pagamento dipendono dalla destinazione.",
        "Impostiamo i casi concordati e li proviamo con carrelli rappresentativi."
      ],
      [
        "App che interferiscono",
        "Funzioni simili si sovrappongono nel tema.",
        "Riduciamo i conflitti e testiamo le integrazioni scelte."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Uniformiamo gli attributi e proviamo le collezioni campione."
      ],
      [
        "Intervento concordato",
        "Impostiamo i casi concordati e li proviamo con carrelli rappresentativi."
      ],
      [
        "Collaudo",
        "Riduciamo i conflitti e testiamo le integrazioni scelte."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un negozio Shopify configurato, con catalogo iniziale e percorsi d’ordine verificati."
      ],
      [
        "Regole di vendita da verificare",
        "Impostiamo i casi concordati e li proviamo con carrelli rappresentativi."
      ],
      [
        "App che interferiscono",
        "Riduciamo i conflitti e testiamo le integrazioni scelte."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Taglie e opzioni hanno nomi diversi tra articoli simili.",
      "Uniformiamo gli attributi e proviamo le collezioni campione.",
      "Un negozio Shopify configurato, con catalogo iniziale e percorsi d’ordine verificati."
    ],
    "faq": [
      [
        "Un tema a pagamento è obbligatorio?",
        "Valutiamo modelli e costi in base al catalogo. Anche un tema di partenza può coprire i requisiti."
      ],
      [
        "Come affrontate questo caso: regole di vendita da verificare?",
        "Impostiamo i casi concordati e li proviamo con carrelli rappresentativi."
      ],
      [
        "Come verificate questo punto: app che interferiscono?",
        "Riduciamo i conflitti e testiamo le integrazioni scelte."
      ]
    ],
    "related": [
      [
        "shopify-seo",
        ""
      ],
      [
        "store-migration",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "woocommerce-development": {
    "title": "Sviluppo di e-commerce WooCommerce | MrSeo.tech",
    "description": "Costruiamo un negozio con schede, checkout e regole di spedizione adatte ai tuoi prodotti. Il team può aggiustare i contenuti dopo il collaudo.",
    "kicker": "Sviluppo di e-commerce WooCommerce",
    "hero": [
      "Sviluppo WooCommerce.",
      "Gestisci il catalogo da WordPress."
    ],
    "lead": "Costruiamo un negozio con schede, checkout e regole di spedizione adatte ai tuoi prodotti. Il team può aggiustare i contenuti dopo il collaudo.",
    "intro": "Schede difficili da aggiornare",
    "introText": "Il personale deve rifare la stessa configurazione a ogni prodotto.",
    "problems": [
      [
        "Schede difficili da aggiornare",
        "Il personale deve rifare la stessa configurazione a ogni prodotto.",
        "Definiamo attributi e modelli ripetibili e prepariamo esempi."
      ],
      [
        "Plugin che si sovrappongono",
        "Più estensioni modificano carrello e conferme.",
        "Verifichiamo la compatibilità del set scelto su una copia."
      ],
      [
        "Spedizione con eccezioni",
        "Pesi, zone e metodi generano esiti diversi.",
        "Applichiamo le regole approvate e testiamo ordini rappresentativi."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Definiamo attributi e modelli ripetibili e prepariamo esempi."
      ],
      [
        "Intervento concordato",
        "Verifichiamo la compatibilità del set scelto su una copia."
      ],
      [
        "Collaudo",
        "Applichiamo le regole approvate e testiamo ordini rappresentativi."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un negozio WooCommerce gestibile, con pagamenti di prova e indicazioni di manutenzione."
      ],
      [
        "Plugin che si sovrappongono",
        "Verifichiamo la compatibilità del set scelto su una copia."
      ],
      [
        "Spedizione con eccezioni",
        "Applichiamo le regole approvate e testiamo ordini rappresentativi."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Il personale deve rifare la stessa configurazione a ogni prodotto.",
      "Definiamo attributi e modelli ripetibili e prepariamo esempi.",
      "Un negozio WooCommerce gestibile, con pagamenti di prova e indicazioni di manutenzione."
    ],
    "faq": [
      [
        "Si può usare il sito WordPress attuale?",
        "Sì, se tema, hosting e carico previsto risultano adatti dopo la verifica."
      ],
      [
        "Come affrontate questo caso: plugin che si sovrappongono?",
        "Verifichiamo la compatibilità del set scelto su una copia."
      ],
      [
        "Come verificate questo punto: spedizione con eccezioni?",
        "Applichiamo le regole approvate e testiamo ordini rappresentativi."
      ]
    ],
    "related": [
      [
        "wordpress-care",
        ""
      ],
      [
        "catalog-automation",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "website-design": {
    "title": "Realizzazione di siti web professionali | MrSeo.tech",
    "description": "Organizziamo offerta, pagine e percorsi di contatto secondo le domande reali dei tuoi clienti. Verifichiamo l’uso da smartphone prima del rilascio.",
    "kicker": "Realizzazione di siti web professionali",
    "hero": [
      "Realizzazione di siti web.",
      "Aiuta i visitatori a contattarti."
    ],
    "lead": "Organizziamo offerta, pagine e percorsi di contatto secondo le domande reali dei tuoi clienti. Verifichiamo l’uso da smartphone prima del rilascio.",
    "intro": "Offerta difficile da capire",
    "introText": "La struttura riproduce i reparti interni.",
    "problems": [
      [
        "Offerta difficile da capire",
        "La struttura riproduce i reparti interni.",
        "Riorganizziamo le pagine secondo prestazioni e domande degli utenti."
      ],
      [
        "Contatti nascosti",
        "Form e recapiti richiedono troppi passaggi.",
        "Rendiamo più diretto il percorso e inviamo richieste di prova."
      ],
      [
        "Contenuti fermi",
        "Per ogni aggiornamento serve una modifica tecnica.",
        "Definiamo quali campi il team può gestire in autonomia."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Riorganizziamo le pagine secondo prestazioni e domande degli utenti."
      ],
      [
        "Intervento concordato",
        "Rendiamo più diretto il percorso e inviamo richieste di prova."
      ],
      [
        "Collaudo",
        "Definiamo quali campi il team può gestire in autonomia."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un sito responsivo con struttura gestibile e percorsi di contatto provati."
      ],
      [
        "Contatti nascosti",
        "Rendiamo più diretto il percorso e inviamo richieste di prova."
      ],
      [
        "Contenuti fermi",
        "Definiamo quali campi il team può gestire in autonomia."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "La struttura riproduce i reparti interni.",
      "Riorganizziamo le pagine secondo prestazioni e domande degli utenti.",
      "Un sito responsivo con struttura gestibile e percorsi di contatto provati."
    ],
    "faq": [
      [
        "Potete lavorare sul sito esistente?",
        "Sì. Valutiamo quali contenuti e indirizzi conservare e quali percorsi rivedere."
      ],
      [
        "Come affrontate questo caso: contatti nascosti?",
        "Rendiamo più diretto il percorso e inviamo richieste di prova."
      ],
      [
        "Come verificate questo punto: contenuti fermi?",
        "Definiamo quali campi il team può gestire in autonomia."
      ]
    ],
    "related": [
      [
        "service-websites",
        ""
      ],
      [
        "wordpress-development",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "wordpress-development": {
    "title": "Sviluppo e realizzazione di siti WordPress | MrSeo.tech",
    "description": "Progettiamo blocchi, contenuti e ruoli per chi dovrà aggiornare il sito. Definiamo in anticipo le parti gestibili senza intervento tecnico.",
    "kicker": "Sviluppo e realizzazione di siti WordPress",
    "hero": [
      "Siti WordPress su misura.",
      "Aggiorna le pagine con il tuo team."
    ],
    "lead": "Progettiamo blocchi, contenuti e ruoli per chi dovrà aggiornare il sito. Definiamo in anticipo le parti gestibili senza intervento tecnico.",
    "intro": "Pagine da ricostruire ogni volta",
    "introText": "Gli editor copiano manualmente sezioni e impostazioni.",
    "problems": [
      [
        "Pagine da ricostruire ogni volta",
        "Gli editor copiano manualmente sezioni e impostazioni.",
        "Creiamo modelli e blocchi riutilizzabili."
      ],
      [
        "Funzioni duplicate",
        "Diversi plugin gestiscono lo stesso compito.",
        "Confrontiamo requisiti e compatibilità prima di scegliere."
      ],
      [
        "Permessi troppo ampi",
        "Tutti gli utenti possono cambiare configurazioni delicate.",
        "Impostiamo ruoli e testiamo la pubblicazione con profili realistici."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Creiamo modelli e blocchi riutilizzabili."
      ],
      [
        "Intervento concordato",
        "Confrontiamo requisiti e compatibilità prima di scegliere."
      ],
      [
        "Collaudo",
        "Impostiamo ruoli e testiamo la pubblicazione con profili realistici."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un sito WordPress con modelli, permessi e guida alla gestione dei contenuti."
      ],
      [
        "Funzioni duplicate",
        "Confrontiamo requisiti e compatibilità prima di scegliere."
      ],
      [
        "Permessi troppo ampi",
        "Impostiamo ruoli e testiamo la pubblicazione con profili realistici."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Gli editor copiano manualmente sezioni e impostazioni.",
      "Creiamo modelli e blocchi riutilizzabili.",
      "Un sito WordPress con modelli, permessi e guida alla gestione dei contenuti."
    ],
    "faq": [
      [
        "Sviluppate blocchi personalizzati?",
        "Sì, quando i blocchi standard non coprono il flusso di pubblicazione concordato."
      ],
      [
        "Come affrontate questo caso: funzioni duplicate?",
        "Confrontiamo requisiti e compatibilità prima di scegliere."
      ],
      [
        "Come verificate questo punto: permessi troppo ampi?",
        "Impostiamo ruoli e testiamo la pubblicazione con profili realistici."
      ]
    ],
    "related": [
      [
        "wordpress-seo",
        ""
      ],
      [
        "wordpress-care",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "websites-for-hotels": {
    "title": "Realizzazione di siti web per hotel | MrSeo.tech",
    "description": "Organizziamo camere, servizi, posizione e condizioni per chi cerca un soggiorno. Colleghiamo il sistema di prenotazione disponibile e proviamo il passaggio da mobile.",
    "kicker": "Realizzazione di siti web per hotel",
    "hero": [
      "Siti web per hotel.",
      "Facilita le prenotazioni dirette."
    ],
    "lead": "Organizziamo camere, servizi, posizione e condizioni per chi cerca un soggiorno. Colleghiamo il sistema di prenotazione disponibile e proviamo il passaggio da mobile.",
    "intro": "Camere difficili da confrontare",
    "introText": "Dotazioni e capienza sono descritte in modo diverso.",
    "problems": [
      [
        "Camere difficili da confrontare",
        "Dotazioni e capienza sono descritte in modo diverso.",
        "Uniformiamo le schede e rendiamo visibili le differenze utili."
      ],
      [
        "Prenotazione interrotta",
        "Il passaggio al motore esterno perde date o contesto.",
        "Verifichiamo l’integrazione disponibile e riproduciamo il percorso su smartphone."
      ],
      [
        "Informazioni stagionali sparse",
        "Parcheggio, check-in e servizi cambiano nel tempo.",
        "Prepariamo contenuti aggiornabili vicini alle informazioni di soggiorno."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Uniformiamo le schede e rendiamo visibili le differenze utili."
      ],
      [
        "Intervento concordato",
        "Verifichiamo l’integrazione disponibile e riproduciamo il percorso su smartphone."
      ],
      [
        "Collaudo",
        "Prepariamo contenuti aggiornabili vicini alle informazioni di soggiorno."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un sito con schede camere e percorso verso la prenotazione o la richiesta verificato."
      ],
      [
        "Prenotazione interrotta",
        "Verifichiamo l’integrazione disponibile e riproduciamo il percorso su smartphone."
      ],
      [
        "Informazioni stagionali sparse",
        "Prepariamo contenuti aggiornabili vicini alle informazioni di soggiorno."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Dotazioni e capienza sono descritte in modo diverso.",
      "Uniformiamo le schede e rendiamo visibili le differenze utili.",
      "Un sito con schede camere e percorso verso la prenotazione o la richiesta verificato."
    ],
    "faq": [
      [
        "Potete integrare il nostro motore di prenotazione?",
        "Valutiamo i collegamenti o i componenti che fornisce. Proviamo il passaggio e un contatto alternativo se serve."
      ],
      [
        "Come affrontate questo caso: prenotazione interrotta?",
        "Verifichiamo l’integrazione disponibile e riproduciamo il percorso su smartphone."
      ],
      [
        "Come verificate questo punto: informazioni stagionali sparse?",
        "Prepariamo contenuti aggiornabili vicini alle informazioni di soggiorno."
      ]
    ],
    "related": [
      [
        "service-websites",
        ""
      ],
      [
        "local-seo",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "websites-for-lawyers": {
    "title": "Creazione di siti per avvocati | MrSeo.tech",
    "description": "Organizziamo aree di attività, profili e modalità di primo contatto. Lo studio verifica i contenuti professionali prima della pubblicazione.",
    "kicker": "Creazione di siti per avvocati",
    "hero": [
      "Siti web per studi legali.",
      "Indirizza le richieste all’area giusta."
    ],
    "lead": "Organizziamo aree di attività, profili e modalità di primo contatto. Lo studio verifica i contenuti professionali prima della pubblicazione.",
    "intro": "Aree e professionisti scollegati",
    "introText": "Il visitatore non sa chi segue la sua materia.",
    "problems": [
      [
        "Aree e professionisti scollegati",
        "Il visitatore non sa chi segue la sua materia.",
        "Colleghiamo i profili alle attività e mostriamo il contatto appropriato."
      ],
      [
        "Richieste contenenti atti",
        "Il modulo invita ad allegare documenti sensibili.",
        "Limitiamo il primo contatto alle informazioni concordate."
      ],
      [
        "Aggiornamenti ripetuti",
        "Un cambio di recapito richiede modifiche in più punti.",
        "Centralizziamo profili e sedi nei modelli."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Colleghiamo i profili alle attività e mostriamo il contatto appropriato."
      ],
      [
        "Intervento concordato",
        "Limitiamo il primo contatto alle informazioni concordate."
      ],
      [
        "Collaudo",
        "Centralizziamo profili e sedi nei modelli."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un sito con aree di attività chiare, profili aggiornabili e un primo contatto semplice."
      ],
      [
        "Richieste contenenti atti",
        "Limitiamo il primo contatto alle informazioni concordate."
      ],
      [
        "Aggiornamenti ripetuti",
        "Centralizziamo profili e sedi nei modelli."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Il visitatore non sa chi segue la sua materia.",
      "Colleghiamo i profili alle attività e mostriamo il contatto appropriato.",
      "Un sito con aree di attività chiare, profili aggiornabili e un primo contatto semplice."
    ],
    "faq": [
      [
        "Chi valida le informazioni professionali?",
        "Lo studio fornisce o approva i testi. Li integriamo nella struttura e verifichiamo come vengono mostrati."
      ],
      [
        "Come affrontate questo caso: richieste contenenti atti?",
        "Limitiamo il primo contatto alle informazioni concordate."
      ],
      [
        "Come verificate questo punto: aggiornamenti ripetuti?",
        "Centralizziamo profili e sedi nei modelli."
      ]
    ],
    "related": [
      [
        "corporate-websites",
        ""
      ],
      [
        "local-seo",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "websites-for-doctors": {
    "title": "Realizzazione di siti per medici | MrSeo.tech",
    "description": "Presentiamo prestazioni, orari e informazioni di accesso con il linguaggio approvato dallo studio. Verifichiamo il percorso di prenotazione disponibile.",
    "kicker": "Realizzazione di siti per medici",
    "hero": [
      "Siti web per studi medici.",
      "Rendi più semplice prenotare una visita."
    ],
    "lead": "Presentiamo prestazioni, orari e informazioni di accesso con il linguaggio approvato dallo studio. Verifichiamo il percorso di prenotazione disponibile.",
    "intro": "Indicazioni difficili da trovare",
    "introText": "I pazienti telefonano per sapere dove e quando presentarsi.",
    "problems": [
      [
        "Indicazioni difficili da trovare",
        "I pazienti telefonano per sapere dove e quando presentarsi.",
        "Rendiamo orari, accesso e recapiti leggibili nelle pagine pertinenti."
      ],
      [
        "Prestazioni difficili da confrontare",
        "Termini e struttura disorientano chi cerca una prima visita.",
        "Raggruppiamo le prestazioni e riusiamo i testi verificati dallo studio."
      ],
      [
        "Richieste sanitarie nel modulo",
        "I visitatori inseriscono dettagli clinici in un canale generico.",
        "Progettiamo un primo contatto essenziale e indirizziamo gli altri scambi al canale indicato."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Rendiamo orari, accesso e recapiti leggibili nelle pagine pertinenti."
      ],
      [
        "Intervento concordato",
        "Raggruppiamo le prestazioni e riusiamo i testi verificati dallo studio."
      ],
      [
        "Collaudo",
        "Progettiamo un primo contatto essenziale e indirizziamo gli altri scambi al canale indicato."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un sito informativo con percorsi di visita e contatto provati su mobile."
      ],
      [
        "Prestazioni difficili da confrontare",
        "Raggruppiamo le prestazioni e riusiamo i testi verificati dallo studio."
      ],
      [
        "Richieste sanitarie nel modulo",
        "Progettiamo un primo contatto essenziale e indirizziamo gli altri scambi al canale indicato."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "I pazienti telefonano per sapere dove e quando presentarsi.",
      "Rendiamo orari, accesso e recapiti leggibili nelle pagine pertinenti.",
      "Un sito informativo con percorsi di visita e contatto provati su mobile."
    ],
    "faq": [
      [
        "Collegate lo strumento di prenotazione dello studio?",
        "Sì, quando offre un link o un componente compatibile. Verifichiamo anche come il paziente torna al sito."
      ],
      [
        "Come affrontate questo caso: prestazioni difficili da confrontare?",
        "Raggruppiamo le prestazioni e riusiamo i testi verificati dallo studio."
      ],
      [
        "Come verificate questo punto: richieste sanitarie nel modulo?",
        "Progettiamo un primo contatto essenziale e indirizziamo gli altri scambi al canale indicato."
      ]
    ],
    "related": [
      [
        "service-websites",
        ""
      ],
      [
        "local-seo",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "websites-for-dentists": {
    "title": "Creazione di siti per dentisti | MrSeo.tech",
    "description": "Spieghiamo come raggiungere lo studio, come richiedere una prima visita e dove trovare le prestazioni approvate dal personale.",
    "kicker": "Creazione di siti per dentisti",
    "hero": [
      "Siti per studi dentistici.",
      "Organizza la prima visita."
    ],
    "lead": "Spieghiamo come raggiungere lo studio, come richiedere una prima visita e dove trovare le prestazioni approvate dal personale.",
    "intro": "Informazioni per la prima visita frammentate",
    "introText": "Preparazione, indirizzo e contatti sono in pagine isolate.",
    "problems": [
      [
        "Informazioni per la prima visita frammentate",
        "Preparazione, indirizzo e contatti sono in pagine isolate.",
        "Riuniamo le indicazioni utili vicino alla richiesta di appuntamento."
      ],
      [
        "Prestazioni descritte in modo tecnico",
        "Chi legge fatica a orientarsi tra pagine simili.",
        "Presentiamo le prestazioni con i contenuti validati dallo studio."
      ],
      [
        "Appuntamenti poco raggiungibili",
        "Il pulsante di prenotazione è difficile da usare dal telefono.",
        "Proviamo contatto e prenotazione su mobile."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Riuniamo le indicazioni utili vicino alla richiesta di appuntamento."
      ],
      [
        "Intervento concordato",
        "Presentiamo le prestazioni con i contenuti validati dallo studio."
      ],
      [
        "Collaudo",
        "Proviamo contatto e prenotazione su mobile."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un percorso di prima visita verificato, con informazioni di accesso e prestazioni facili da trovare."
      ],
      [
        "Prestazioni descritte in modo tecnico",
        "Presentiamo le prestazioni con i contenuti validati dallo studio."
      ],
      [
        "Appuntamenti poco raggiungibili",
        "Proviamo contatto e prenotazione su mobile."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Preparazione, indirizzo e contatti sono in pagine isolate.",
      "Riuniamo le indicazioni utili vicino alla richiesta di appuntamento.",
      "Un percorso di prima visita verificato, con informazioni di accesso e prestazioni facili da trovare."
    ],
    "faq": [
      [
        "Quali dati chiede il sito?",
        "Il modulo standard raccoglie i dati di primo contatto. I documenti sanitari richiedono un canale scelto dallo studio."
      ],
      [
        "Come affrontate questo caso: prestazioni descritte in modo tecnico?",
        "Presentiamo le prestazioni con i contenuti validati dallo studio."
      ],
      [
        "Come verificate questo punto: appuntamenti poco raggiungibili?",
        "Proviamo contatto e prenotazione su mobile."
      ]
    ],
    "related": [
      [
        "local-seo",
        ""
      ],
      [
        "service-websites",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "websites-for-restaurants": {
    "title": "Realizzazione di siti per ristoranti | MrSeo.tech",
    "description": "Mettiamo menu, orari e indicazioni in un formato leggibile da smartphone. La prenotazione usa il canale che il locale può gestire.",
    "kicker": "Realizzazione di siti per ristoranti",
    "hero": [
      "Siti web per ristoranti.",
      "Aiuta chi vuole scegliere e prenotare."
    ],
    "lead": "Mettiamo menu, orari e indicazioni in un formato leggibile da smartphone. La prenotazione usa il canale che il locale può gestire.",
    "intro": "Menu scomodo su mobile",
    "introText": "Il menu è disponibile solo come foto o PDF pesante.",
    "problems": [
      [
        "Menu scomodo su mobile",
        "Il menu è disponibile solo come foto o PDF pesante.",
        "Strutturiamo piatti, sezioni e prezzi in una pagina leggibile."
      ],
      [
        "Orari che cambiano",
        "Festività e turni speciali non sono facili da segnalare.",
        "Prepariamo campi aggiornabili e rendiamo visibili gli orari prima della prenotazione."
      ],
      [
        "Prenotazione interrotta",
        "Un link esterno porta a una pagina generica.",
        "Proviamo il percorso concordato e mostriamo un recapito di supporto."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Strutturiamo piatti, sezioni e prezzi in una pagina leggibile."
      ],
      [
        "Intervento concordato",
        "Prepariamo campi aggiornabili e rendiamo visibili gli orari prima della prenotazione."
      ],
      [
        "Collaudo",
        "Proviamo il percorso concordato e mostriamo un recapito di supporto."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un sito con menu aggiornabile, orari visibili e prenotazione verificata."
      ],
      [
        "Orari che cambiano",
        "Prepariamo campi aggiornabili e rendiamo visibili gli orari prima della prenotazione."
      ],
      [
        "Prenotazione interrotta",
        "Proviamo il percorso concordato e mostriamo un recapito di supporto."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Il menu è disponibile solo come foto o PDF pesante.",
      "Strutturiamo piatti, sezioni e prezzi in una pagina leggibile.",
      "Un sito con menu aggiornabile, orari visibili e prenotazione verificata."
    ],
    "faq": [
      [
        "Posso aggiornare il menu senza sviluppatore?",
        "Sì. Concordiamo quali voci e prezzi gestire dall’amministrazione e li proviamo con il team."
      ],
      [
        "Come affrontate questo caso: orari che cambiano?",
        "Prepariamo campi aggiornabili e rendiamo visibili gli orari prima della prenotazione."
      ],
      [
        "Come verificate questo punto: prenotazione interrotta?",
        "Proviamo il percorso concordato e mostriamo un recapito di supporto."
      ]
    ],
    "related": [
      [
        "local-seo",
        ""
      ],
      [
        "service-websites",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "websites-for-real-estate": {
    "title": "Creazione di siti per agenzie immobiliari | MrSeo.tech",
    "description": "Organizziamo annunci, filtri e recapiti in base al portafoglio dell’agenzia. Le richieste contengono il riferimento dell’immobile e arrivano al canale concordato.",
    "kicker": "Creazione di siti per agenzie immobiliari",
    "hero": [
      "Siti per agenzie immobiliari.",
      "Aiuta i clienti a chiedere una visita."
    ],
    "lead": "Organizziamo annunci, filtri e recapiti in base al portafoglio dell’agenzia. Le richieste contengono il riferimento dell’immobile e arrivano al canale concordato.",
    "intro": "Annunci scaduti ancora online",
    "introText": "Il sito e la fonte degli annunci si aggiornano in momenti diversi.",
    "problems": [
      [
        "Annunci scaduti ancora online",
        "Il sito e la fonte degli annunci si aggiornano in momenti diversi.",
        "Definiamo gestione degli stati e trattamento delle schede scadute."
      ],
      [
        "Dati irregolari",
        "Superficie, prezzo e disponibilità variano per formato.",
        "Costruiamo un modello coerente con i dati disponibili."
      ],
      [
        "Richieste senza riferimento",
        "Il personale riceve una domanda senza identificativo dell’annuncio.",
        "Includiamo il riferimento nel percorso e lo proviamo fino alla ricezione."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Definiamo gestione degli stati e trattamento delle schede scadute."
      ],
      [
        "Intervento concordato",
        "Costruiamo un modello coerente con i dati disponibili."
      ],
      [
        "Collaudo",
        "Includiamo il riferimento nel percorso e lo proviamo fino alla ricezione."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un catalogo gestibile con schede coerenti, filtri utili e richieste di visita verificabili."
      ],
      [
        "Dati irregolari",
        "Costruiamo un modello coerente con i dati disponibili."
      ],
      [
        "Richieste senza riferimento",
        "Includiamo il riferimento nel percorso e lo proviamo fino alla ricezione."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Il sito e la fonte degli annunci si aggiornano in momenti diversi.",
      "Definiamo gestione degli stati e trattamento delle schede scadute.",
      "Un catalogo gestibile con schede coerenti, filtri utili e richieste di visita verificabili."
    ],
    "faq": [
      [
        "Potete collegare il gestionale immobiliare?",
        "Verifichiamo che il feed o l’interfaccia disponibili forniscano i campi e la frequenza di aggiornamento necessari."
      ],
      [
        "Come affrontate questo caso: dati irregolari?",
        "Costruiamo un modello coerente con i dati disponibili."
      ],
      [
        "Come verificate questo punto: richieste senza riferimento?",
        "Includiamo il riferimento nel percorso e lo proviamo fino alla ricezione."
      ]
    ],
    "related": [
      [
        "api-integrations",
        ""
      ],
      [
        "corporate-websites",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "websites-for-accountants": {
    "title": "Creazione di siti per commercialisti | MrSeo.tech",
    "description": "Presentiamo servizi, settori seguiti e modalità di appuntamento con testi approvati dallo studio. I documenti restano nei canali previsti.",
    "kicker": "Creazione di siti per commercialisti",
    "hero": [
      "Siti per studi contabili.",
      "Chiarisci incarichi e primo contatto."
    ],
    "lead": "Presentiamo servizi, settori seguiti e modalità di appuntamento con testi approvati dallo studio. I documenti restano nei canali previsti.",
    "intro": "Servizi difficili da distinguere",
    "introText": "Apertura di un’attività e gestione ordinaria sono elencate insieme.",
    "problems": [
      [
        "Servizi difficili da distinguere",
        "Apertura di un’attività e gestione ordinaria sono elencate insieme.",
        "Separiamo le esigenze e spieghiamo come chiedere un incontro."
      ],
      [
        "Richieste fuori ambito",
        "Il visitatore non sa quali attività segua lo studio.",
        "Chiariamo i destinatari e l’ambito nelle pagine dei servizi."
      ],
      [
        "Allegati nel modulo generico",
        "I prospect provano a inviare documenti contabili al primo contatto.",
        "Distinguiamo appuntamenti e scambio di documenti."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Separiamo le esigenze e spieghiamo come chiedere un incontro."
      ],
      [
        "Intervento concordato",
        "Chiariamo i destinatari e l’ambito nelle pagine dei servizi."
      ],
      [
        "Collaudo",
        "Distinguiamo appuntamenti e scambio di documenti."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Pagine dei servizi e profili aggiornabili con un percorso di primo contatto verificato."
      ],
      [
        "Richieste fuori ambito",
        "Chiariamo i destinatari e l’ambito nelle pagine dei servizi."
      ],
      [
        "Allegati nel modulo generico",
        "Distinguiamo appuntamenti e scambio di documenti."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Apertura di un’attività e gestione ordinaria sono elencate insieme.",
      "Separiamo le esigenze e spieghiamo come chiedere un incontro.",
      "Pagine dei servizi e profili aggiornabili con un percorso di primo contatto verificato."
    ],
    "faq": [
      [
        "Potete collegare l’area clienti?",
        "Sì. Integriamo il percorso di accesso individuato dallo studio e lo verifichiamo con il team."
      ],
      [
        "Come affrontate questo caso: richieste fuori ambito?",
        "Chiariamo i destinatari e l’ambito nelle pagine dei servizi."
      ],
      [
        "Come verificate questo punto: allegati nel modulo generico?",
        "Distinguiamo appuntamenti e scambio di documenti."
      ]
    ],
    "related": [
      [
        "client-portals",
        ""
      ],
      [
        "corporate-websites",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "web-development": {
    "title": "Sviluppo web per aziende | MrSeo.tech",
    "description": "Esaminiamo il processo e i sistemi esistenti prima di scegliere un’applicazione, un portale, un’integrazione o un’automazione.",
    "kicker": "Sviluppo web per aziende",
    "hero": [
      "Sviluppo web per aziende.",
      "Scegli lo strumento che serve al team."
    ],
    "lead": "Esaminiamo il processo e i sistemi esistenti prima di scegliere un’applicazione, un portale, un’integrazione o un’automazione.",
    "intro": "File duplicati",
    "introText": "Più persone aggiornano copie diverse dello stesso documento.",
    "problems": [
      [
        "File duplicati",
        "Più persone aggiornano copie diverse dello stesso documento.",
        "Identifichiamo le operazioni che serve condividere."
      ],
      [
        "Dati da ricopiare",
        "Richieste e ordini non passano da uno strumento all’altro.",
        "Verifichiamo quali interfacce possono trasferire i dati in modo affidabile."
      ],
      [
        "Ruoli da chiarire",
        "I dati sono visibili a chi non li usa nel proprio lavoro.",
        "Definiamo accessi e controlli per ciascun ruolo coinvolto."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Identifichiamo le operazioni che serve condividere."
      ],
      [
        "Intervento concordato",
        "Verifichiamo quali interfacce possono trasferire i dati in modo affidabile."
      ],
      [
        "Collaudo",
        "Definiamo accessi e controlli per ciascun ruolo coinvolto."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un progetto di sviluppo con priorità, collegamenti e scenari di collaudo concordati."
      ],
      [
        "Dati da ricopiare",
        "Verifichiamo quali interfacce possono trasferire i dati in modo affidabile."
      ],
      [
        "Ruoli da chiarire",
        "Definiamo accessi e controlli per ciascun ruolo coinvolto."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Più persone aggiornano copie diverse dello stesso documento.",
      "Identifichiamo le operazioni che serve condividere.",
      "Un progetto di sviluppo con priorità, collegamenti e scenari di collaudo concordati."
    ],
    "faq": [
      [
        "Serve sostituire tutti i programmi?",
        "Partiamo da quello che già funziona e valutiamo se intervenire su un passaggio o progettare un nuovo strumento."
      ],
      [
        "Come affrontate questo caso: dati da ricopiare?",
        "Verifichiamo quali interfacce possono trasferire i dati in modo affidabile."
      ],
      [
        "Come verificate questo punto: ruoli da chiarire?",
        "Definiamo accessi e controlli per ciascun ruolo coinvolto."
      ]
    ],
    "related": [
      [
        "custom-software",
        ""
      ],
      [
        "web-applications",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "custom-software": {
    "title": "Sviluppo software gestionale su misura | MrSeo.tech",
    "description": "Progettiamo o modernizziamo strumenti interni per pratiche, autorizzazioni e attività operative. Il passaggio dal vecchio sistema si prova prima del rilascio.",
    "kicker": "Sviluppo software gestionale su misura",
    "hero": [
      "Software gestionale su misura.",
      "Sostituisci i passaggi che rallentano il lavoro."
    ],
    "lead": "Progettiamo o modernizziamo strumenti interni per pratiche, autorizzazioni e attività operative. Il passaggio dal vecchio sistema si prova prima del rilascio.",
    "intro": "Procedure fuori dal gestionale",
    "introText": "Il personale integra le schermate del vecchio programma con fogli e note.",
    "problems": [
      [
        "Procedure fuori dal gestionale",
        "Il personale integra le schermate del vecchio programma con fogli e note.",
        "Mappiamo eccezioni e ruoli, poi prototipiamo il flusso interno prioritario."
      ],
      [
        "Dati storici da salvare",
        "Archivi e codifiche legacy non coincidono con i nuovi campi.",
        "Prepariamo una migrazione campione e controlliamo totali e record."
      ],
      [
        "Rilascio che blocca gli uffici",
        "Cambiare tutto in una volta interromperebbe il lavoro.",
        "Concordiamo un passaggio per moduli con verifica degli accessi e piano di ritorno."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Mappiamo eccezioni e ruoli, poi prototipiamo il flusso interno prioritario."
      ],
      [
        "Intervento concordato",
        "Prepariamo una migrazione campione e controlliamo totali e record."
      ],
      [
        "Collaudo",
        "Concordiamo un passaggio per moduli con verifica degli accessi e piano di ritorno."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un primo modulo gestionale collaudato con regole operative, migrazione campione e istruzioni di gestione."
      ],
      [
        "Dati storici da salvare",
        "Prepariamo una migrazione campione e controlliamo totali e record."
      ],
      [
        "Rilascio che blocca gli uffici",
        "Concordiamo un passaggio per moduli con verifica degli accessi e piano di ritorno."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Il personale integra le schermate del vecchio programma con fogli e note.",
      "Mappiamo eccezioni e ruoli, poi prototipiamo il flusso interno prioritario.",
      "Un primo modulo gestionale collaudato con regole operative, migrazione campione e istruzioni di gestione."
    ],
    "faq": [
      [
        "Possiamo modernizzare un modulo per volta?",
        "Sì, se il sistema esistente consente di gestire le dipendenze e verificare lo scambio di dati."
      ],
      [
        "Come affrontate questo caso: dati storici da salvare?",
        "Prepariamo una migrazione campione e controlliamo totali e record."
      ],
      [
        "Come verificate questo punto: rilascio che blocca gli uffici?",
        "Concordiamo un passaggio per moduli con verifica degli accessi e piano di ritorno."
      ]
    ],
    "related": [
      [
        "web-applications",
        ""
      ],
      [
        "api-integrations",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "business-automation": {
    "title": "Automazione dei processi aziendali | MrSeo.tech",
    "description": "Colleghiamo passaggi, approvazioni e strumenti già usati. Il progetto definisce chi interviene quando i dati non bastano o una regola non si applica.",
    "kicker": "Automazione dei processi aziendali",
    "hero": [
      "Automazione dei processi.",
      "Riduci gli inserimenti a mano."
    ],
    "lead": "Colleghiamo passaggi, approvazioni e strumenti già usati. Il progetto definisce chi interviene quando i dati non bastano o una regola non si applica.",
    "intro": "Richieste perse tra i reparti",
    "introText": "La responsabilità del passaggio successivo non è chiara.",
    "problems": [
      [
        "Richieste perse tra i reparti",
        "La responsabilità del passaggio successivo non è chiara.",
        "Definiamo assegnazione, notifiche e controllo dei ritardi."
      ],
      [
        "Doppie registrazioni",
        "Gli stessi campi vengono copiati tra programmi.",
        "Definiamo la fonte di riferimento e collaudiamo l’aggiornamento."
      ],
      [
        "Casi speciali che bloccano il flusso",
        "Un dato mancante mette in attesa tutte le attività.",
        "Prevediamo un percorso per le eccezioni e l’intervento del responsabile."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Definiamo assegnazione, notifiche e controllo dei ritardi."
      ],
      [
        "Intervento concordato",
        "Definiamo la fonte di riferimento e collaudiamo l’aggiornamento."
      ],
      [
        "Collaudo",
        "Prevediamo un percorso per le eccezioni e l’intervento del responsabile."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un flusso verificato con regole dichiarate, avvisi e una procedura per le eccezioni."
      ],
      [
        "Doppie registrazioni",
        "Definiamo la fonte di riferimento e collaudiamo l’aggiornamento."
      ],
      [
        "Casi speciali che bloccano il flusso",
        "Prevediamo un percorso per le eccezioni e l’intervento del responsabile."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "La responsabilità del passaggio successivo non è chiara.",
      "Definiamo assegnazione, notifiche e controllo dei ritardi.",
      "Un flusso verificato con regole dichiarate, avvisi e una procedura per le eccezioni."
    ],
    "faq": [
      [
        "Come prevenite le azioni doppie?",
        "Controlliamo identificativi, ripetizioni e ripristino con scenari di collaudo concordati."
      ],
      [
        "Come affrontate questo caso: doppie registrazioni?",
        "Definiamo la fonte di riferimento e collaudiamo l’aggiornamento."
      ],
      [
        "Come verificate questo punto: casi speciali che bloccano il flusso?",
        "Prevediamo un percorso per le eccezioni e l’intervento del responsabile."
      ]
    ],
    "related": [
      [
        "api-integrations",
        ""
      ],
      [
        "ai-agents",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "ai-agents": {
    "title": "Sviluppo di agenti IA per aziende | MrSeo.tech",
    "description": "Progettiamo agenti per attività definite, con fonti autorizzate e conferma umana per le azioni delicate. Verifichiamo come si comportano nei casi ambigui.",
    "kicker": "Sviluppo di agenti IA per aziende",
    "hero": [
      "Agenti IA per il tuo team.",
      "Circoscrivi compiti e poteri."
    ],
    "lead": "Progettiamo agenti per attività definite, con fonti autorizzate e conferma umana per le azioni delicate. Verifichiamo come si comportano nei casi ambigui.",
    "intro": "Ricerche interne ripetute",
    "introText": "Il personale combina sempre le stesse informazioni.",
    "problems": [
      [
        "Ricerche interne ripetute",
        "Il personale combina sempre le stesse informazioni.",
        "Limitiamo le fonti e verifichiamo il risultato su esempi rappresentativi."
      ],
      [
        "Azioni con effetti rilevanti",
        "L’agente potrebbe scrivere o modificare dati in un sistema.",
        "Configuriamo permessi minimi e conferme prima delle azioni previste."
      ],
      [
        "Risposte difficili da spiegare",
        "Con informazioni incomplete non è chiaro cosa abbia usato l’agente.",
        "Prevediamo tracciabilità e procedure di escalation."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Limitiamo le fonti e verifichiamo il risultato su esempi rappresentativi."
      ],
      [
        "Intervento concordato",
        "Configuriamo permessi minimi e conferme prima delle azioni previste."
      ],
      [
        "Collaudo",
        "Prevediamo tracciabilità e procedure di escalation."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un progetto pilota testato, con ruoli, criteri di accettazione e regole di supervisione."
      ],
      [
        "Azioni con effetti rilevanti",
        "Configuriamo permessi minimi e conferme prima delle azioni previste."
      ],
      [
        "Risposte difficili da spiegare",
        "Prevediamo tracciabilità e procedure di escalation."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Il personale combina sempre le stesse informazioni.",
      "Limitiamo le fonti e verifichiamo il risultato su esempi rappresentativi.",
      "Un progetto pilota testato, con ruoli, criteri di accettazione e regole di supervisione."
    ],
    "faq": [
      [
        "L’agente può operare in autonomia?",
        "Solo entro regole concordate. Le azioni sensibili e i casi incerti passano al responsabile umano."
      ],
      [
        "Come affrontate questo caso: azioni con effetti rilevanti?",
        "Configuriamo permessi minimi e conferme prima delle azioni previste."
      ],
      [
        "Come verificate questo punto: risposte difficili da spiegare?",
        "Prevediamo tracciabilità e procedure di escalation."
      ]
    ],
    "related": [
      [
        "business-automation",
        ""
      ],
      [
        "chatbot-development",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "chatbot-development": {
    "title": "Sviluppo di chatbot per aziende | MrSeo.tech",
    "description": "Impostiamo risposte approvate e un passaggio al personale per le richieste che escono dall’ambito previsto. Il collaudo comprende domande formulate in modi diversi.",
    "kicker": "Sviluppo di chatbot per aziende",
    "hero": [
      "Creazione di chatbot.",
      "Rispondi alle domande più frequenti."
    ],
    "lead": "Impostiamo risposte approvate e un passaggio al personale per le richieste che escono dall’ambito previsto. Il collaudo comprende domande formulate in modi diversi.",
    "intro": "Domande ripetute",
    "introText": "Le stesse richieste occupano più canali di assistenza.",
    "problems": [
      [
        "Domande ripetute",
        "Le stesse richieste occupano più canali di assistenza.",
        "Organizziamo risposte e collegamenti per i temi ricorrenti."
      ],
      [
        "Risposte fuori ambito",
        "Il bot riceve domande che la base di conoscenza non copre.",
        "Verifichiamo le richieste ambigue e predisponiamo un passaggio all’operatore."
      ],
      [
        "Contesto perso nell’inoltro",
        "Il cliente deve riscrivere la domanda al personale.",
        "Concordiamo quali informazioni trasmettere e proviamo il passaggio."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Organizziamo risposte e collegamenti per i temi ricorrenti."
      ],
      [
        "Intervento concordato",
        "Verifichiamo le richieste ambigue e predisponiamo un passaggio all’operatore."
      ],
      [
        "Collaudo",
        "Concordiamo quali informazioni trasmettere e proviamo il passaggio."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Una base di risposte gestibile, percorsi di inoltro e scenari di collaudo."
      ],
      [
        "Risposte fuori ambito",
        "Verifichiamo le richieste ambigue e predisponiamo un passaggio all’operatore."
      ],
      [
        "Contesto perso nell’inoltro",
        "Concordiamo quali informazioni trasmettere e proviamo il passaggio."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Le stesse richieste occupano più canali di assistenza.",
      "Organizziamo risposte e collegamenti per i temi ricorrenti.",
      "Una base di risposte gestibile, percorsi di inoltro e scenari di collaudo."
    ],
    "faq": [
      [
        "Serve un modello generativo?",
        "La scelta dipende dalle domande e dai dati disponibili. Per procedure fisse possono bastare regole e testi approvati."
      ],
      [
        "Come affrontate questo caso: risposte fuori ambito?",
        "Verifichiamo le richieste ambigue e predisponiamo un passaggio all’operatore."
      ],
      [
        "Come verificate questo punto: contesto perso nell’inoltro?",
        "Concordiamo quali informazioni trasmettere e proviamo il passaggio."
      ]
    ],
    "related": [
      [
        "ai-agents",
        ""
      ],
      [
        "crm-development",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "crm-development": {
    "title": "Sviluppo di CRM personalizzati | MrSeo.tech",
    "description": "Progettiamo schede, fasi e promemoria sulla base del vostro processo commerciale. Le integrazioni e gli accessi sono verificati con casi reali di lavoro.",
    "kicker": "Sviluppo di CRM personalizzati",
    "hero": [
      "CRM su misura per aziende.",
      "Ritrova richieste, trattative e prossime azioni."
    ],
    "lead": "Progettiamo schede, fasi e promemoria sulla base del vostro processo commerciale. Le integrazioni e gli accessi sono verificati con casi reali di lavoro.",
    "intro": "Contatti duplicati",
    "introText": "Una persona scrive e chiama con riferimenti diversi.",
    "problems": [
      [
        "Contatti duplicati",
        "Una persona scrive e chiama con riferimenti diversi.",
        "Definiamo come riconoscere e gestire le richieste duplicate."
      ],
      [
        "Follow-up dimenticati",
        "Le attività restano nelle agende personali.",
        "Configuriamo fasi, assegnazioni e promemoria pertinenti."
      ],
      [
        "Permessi indistinti",
        "Tutti vedono informazioni che non servono al loro ruolo.",
        "Definiamo livelli di accesso e li verifichiamo su profili campione."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Definiamo come riconoscere e gestire le richieste duplicate."
      ],
      [
        "Intervento concordato",
        "Configuriamo fasi, assegnazioni e promemoria pertinenti."
      ],
      [
        "Collaudo",
        "Definiamo livelli di accesso e li verifichiamo su profili campione."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un CRM con fasi commerciali, permessi e regole di deduplicazione collaudati."
      ],
      [
        "Follow-up dimenticati",
        "Configuriamo fasi, assegnazioni e promemoria pertinenti."
      ],
      [
        "Permessi indistinti",
        "Definiamo livelli di accesso e li verifichiamo su profili campione."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Una persona scrive e chiama con riferimenti diversi.",
      "Definiamo come riconoscere e gestire le richieste duplicate.",
      "Un CRM con fasi commerciali, permessi e regole di deduplicazione collaudati."
    ],
    "faq": [
      [
        "Si possono recuperare i dati precedenti?",
        "Valutiamo campi, qualità e permessi. Poi decidiamo quali dati trasferire e come controllare l’importazione."
      ],
      [
        "Come affrontate questo caso: follow-up dimenticati?",
        "Configuriamo fasi, assegnazioni e promemoria pertinenti."
      ],
      [
        "Come verificate questo punto: permessi indistinti?",
        "Definiamo livelli di accesso e li verifichiamo su profili campione."
      ]
    ],
    "related": [
      [
        "client-portals",
        ""
      ],
      [
        "api-integrations",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "client-portals": {
    "title": "Sviluppo di portali clienti B2B | MrSeo.tech",
    "description": "Sviluppiamo un’area riservata in cui ogni cliente può consultare documenti e pratiche autorizzati. I ruoli definiscono cosa può vedere e fare.",
    "kicker": "Sviluppo di portali clienti B2B",
    "hero": [
      "Portali clienti B2B.",
      "Condividi documenti e stato delle richieste."
    ],
    "lead": "Sviluppiamo un’area riservata in cui ogni cliente può consultare documenti e pratiche autorizzati. I ruoli definiscono cosa può vedere e fare.",
    "intro": "Allegati inviati più volte",
    "introText": "I clienti chiedono documenti già disponibili.",
    "problems": [
      [
        "Allegati inviati più volte",
        "I clienti chiedono documenti già disponibili.",
        "Individuiamo fonti e categorie da rendere consultabili."
      ],
      [
        "Stato ricevuto per telefono",
        "Gli utenti non vedono l’avanzamento di una pratica.",
        "Definiamo quali aggiornamenti condividere e verifichiamo la fonte."
      ],
      [
        "Account da separare",
        "Più aziende accedono allo stesso portale.",
        "Proviamo permessi e separazione dei documenti per ciascun profilo."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Individuiamo fonti e categorie da rendere consultabili."
      ],
      [
        "Intervento concordato",
        "Definiamo quali aggiornamenti condividere e verifichiamo la fonte."
      ],
      [
        "Collaudo",
        "Proviamo permessi e separazione dei documenti per ciascun profilo."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un portale collaudato con utenze distinte, documenti campione e controlli sui permessi."
      ],
      [
        "Stato ricevuto per telefono",
        "Definiamo quali aggiornamenti condividere e verifichiamo la fonte."
      ],
      [
        "Account da separare",
        "Proviamo permessi e separazione dei documenti per ciascun profilo."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "I clienti chiedono documenti già disponibili.",
      "Individuiamo fonti e categorie da rendere consultabili.",
      "Un portale collaudato con utenze distinte, documenti campione e controlli sui permessi."
    ],
    "faq": [
      [
        "Il portale può leggere i dati del nostro CRM?",
        "Verifichiamo interfaccia e dati disponibili prima di concordare quali informazioni rendere visibili."
      ],
      [
        "Come affrontate questo caso: stato ricevuto per telefono?",
        "Definiamo quali aggiornamenti condividere e verifichiamo la fonte."
      ],
      [
        "Come verificate questo punto: account da separare?",
        "Proviamo permessi e separazione dei documenti per ciascun profilo."
      ]
    ],
    "related": [
      [
        "crm-development",
        ""
      ],
      [
        "api-integrations",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "business-dashboards": {
    "title": "Dashboard aziendali e report automatici | MrSeo.tech",
    "description": "Riuniamo fonti concordate e ritmi di aggiornamento in un report comprensibile. Verifichiamo definizioni e scostamenti sui dati disponibili.",
    "kicker": "Dashboard aziendali e report automatici",
    "hero": [
      "Dashboard aziendali.",
      "Confronta dati utili alle decisioni."
    ],
    "lead": "Riuniamo fonti concordate e ritmi di aggiornamento in un report comprensibile. Verifichiamo definizioni e scostamenti sui dati disponibili.",
    "intro": "Totali discordanti",
    "introText": "Marketing e vendite usano definizioni diverse di conversione.",
    "problems": [
      [
        "Totali discordanti",
        "Marketing e vendite usano definizioni diverse di conversione.",
        "Concordiamo la definizione e confrontiamo i dati dello stesso periodo."
      ],
      [
        "Rapporti preparati a mano",
        "Ogni settimana si esportano e incrociano file.",
        "Automatizziamo gli aggiornamenti possibili e segnaliamo le fonti mancanti."
      ],
      [
        "Troppi indicatori",
        "Il team non capisce quale azione intraprendere.",
        "Organizziamo viste e metriche per responsabilità e decisione."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Concordiamo la definizione e confrontiamo i dati dello stesso periodo."
      ],
      [
        "Intervento concordato",
        "Automatizziamo gli aggiornamenti possibili e segnaliamo le fonti mancanti."
      ],
      [
        "Collaudo",
        "Organizziamo viste e metriche per responsabilità e decisione."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un cruscotto con fonti, formule, frequenza di aggiornamento e indicatori verificabili."
      ],
      [
        "Rapporti preparati a mano",
        "Automatizziamo gli aggiornamenti possibili e segnaliamo le fonti mancanti."
      ],
      [
        "Troppi indicatori",
        "Organizziamo viste e metriche per responsabilità e decisione."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Marketing e vendite usano definizioni diverse di conversione.",
      "Concordiamo la definizione e confrontiamo i dati dello stesso periodo.",
      "Un cruscotto con fonti, formule, frequenza di aggiornamento e indicatori verificabili."
    ],
    "faq": [
      [
        "Possiamo partire dai report attuali?",
        "Sì. Verifichiamo fonti, formule e accessi prima di riutilizzarli."
      ],
      [
        "Come affrontate questo caso: rapporti preparati a mano?",
        "Automatizziamo gli aggiornamenti possibili e segnaliamo le fonti mancanti."
      ],
      [
        "Come verificate questo punto: troppi indicatori?",
        "Organizziamo viste e metriche per responsabilità e decisione."
      ]
    ],
    "related": [
      [
        "analytics",
        ""
      ],
      [
        "api-integrations",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "analytics": {
    "title": "Web analytics e analisi dei dati | MrSeo.tech",
    "description": "Confrontiamo visite, campagne e richieste ricevute per chiarire quali dati orientano davvero le decisioni di acquisizione.",
    "kicker": "Web analytics e analisi dei dati",
    "hero": [
      "Web analytics per aziende.",
      "Capisci da dove arrivano le richieste."
    ],
    "lead": "Confrontiamo visite, campagne e richieste ricevute per chiarire quali dati orientano davvero le decisioni di acquisizione.",
    "intro": "Visite e richieste non coincidono",
    "introText": "Alcuni eventi si ripetono o sono più generici del previsto.",
    "problems": [
      [
        "Visite e richieste non coincidono",
        "Alcuni eventi si ripetono o sono più generici del previsto.",
        "Confrontiamo azioni tracciate e riscontri disponibili."
      ],
      [
        "Canali difficili da attribuire",
        "I link arrivano con convenzioni diverse.",
        "Definiamo una nomenclatura e controlliamo percorsi campione."
      ],
      [
        "Report senza decisioni",
        "I numeri non rispondono alle domande del team.",
        "Colleghiamo ogni lettura a una domanda e a un prossimo controllo."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Confrontiamo azioni tracciate e riscontri disponibili."
      ],
      [
        "Intervento concordato",
        "Definiamo una nomenclatura e controlliamo percorsi campione."
      ],
      [
        "Collaudo",
        "Colleghiamo ogni lettura a una domanda e a un prossimo controllo."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Indicatori definiti, limiti dei dati dichiarati e una lista di verifiche operative."
      ],
      [
        "Canali difficili da attribuire",
        "Definiamo una nomenclatura e controlliamo percorsi campione."
      ],
      [
        "Report senza decisioni",
        "Colleghiamo ogni lettura a una domanda e a un prossimo controllo."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Alcuni eventi si ripetono o sono più generici del previsto.",
      "Confrontiamo azioni tracciate e riscontri disponibili.",
      "Indicatori definiti, limiti dei dati dichiarati e una lista di verifiche operative."
    ],
    "faq": [
      [
        "Configurate anche GA4?",
        "Sì. L’implementazione di eventi e tag ha un perimetro distinto dall’analisi dei dati."
      ],
      [
        "Come affrontate questo caso: canali difficili da attribuire?",
        "Definiamo una nomenclatura e controlliamo percorsi campione."
      ],
      [
        "Come verificate questo punto: report senza decisioni?",
        "Colleghiamo ogni lettura a una domanda e a un prossimo controllo."
      ]
    ],
    "related": [
      [
        "ga4-conversions",
        ""
      ],
      [
        "business-dashboards",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  },
  "ga4-conversions": {
    "title": "Configurazione GA4, GTM e conversioni | MrSeo.tech",
    "description": "Impostiamo eventi per richieste, acquisti e azioni concordate. Verifichiamo che sito, Google Tag Manager e strumenti di analisi registrino il passaggio atteso.",
    "kicker": "Configurazione GA4, GTM e conversioni",
    "hero": [
      "Configurazione GA4 e GTM.",
      "Misura le azioni completate."
    ],
    "lead": "Impostiamo eventi per richieste, acquisti e azioni concordate. Verifichiamo che sito, Google Tag Manager e strumenti di analisi registrino il passaggio atteso.",
    "intro": "Conversioni duplicate",
    "introText": "Il ricaricamento della pagina di conferma registra un altro evento.",
    "problems": [
      [
        "Conversioni duplicate",
        "Il ricaricamento della pagina di conferma registra un altro evento.",
        "Verifichiamo le condizioni di attivazione e gli identificativi disponibili."
      ],
      [
        "Segnali errati nelle campagne",
        "Gli annunci ottimizzano clic anziché richieste arrivate.",
        "Impostiamo come conversioni le azioni completate e ne proviamo la ricezione."
      ],
      [
        "Comportamento diverso dopo il consenso",
        "I tag non rispondono al percorso previsto.",
        "Confrontiamo configurazione e comportamento nei casi di consenso e rifiuto."
      ]
    ],
    "process": [
      [
        "Analisi dei casi",
        "Verifichiamo le condizioni di attivazione e gli identificativi disponibili."
      ],
      [
        "Intervento concordato",
        "Impostiamo come conversioni le azioni completate e ne proviamo la ricezione."
      ],
      [
        "Collaudo",
        "Confrontiamo configurazione e comportamento nei casi di consenso e rifiuto."
      ]
    ],
    "outcomes": [
      [
        "Risultato del lavoro",
        "Un piano di misurazione con eventi, parametri, condizioni di consenso e prove ripetibili."
      ],
      [
        "Segnali errati nelle campagne",
        "Impostiamo come conversioni le azioni completate e ne proviamo la ricezione."
      ],
      [
        "Comportamento diverso dopo il consenso",
        "Confrontiamo configurazione e comportamento nei casi di consenso e rifiuto."
      ]
    ],
    "example": [
      "ESEMPIO DI PARTENZA",
      "Il ricaricamento della pagina di conferma registra un altro evento.",
      "Verifichiamo le condizioni di attivazione e gli identificativi disponibili.",
      "Un piano di misurazione con eventi, parametri, condizioni di consenso e prove ripetibili."
    ],
    "faq": [
      [
        "Il lavoro comprende la verifica del consenso?",
        "Verifichiamo il comportamento tecnico secondo le regole concordate con il titolare del sito."
      ],
      [
        "Come affrontate questo caso: segnali errati nelle campagne?",
        "Impostiamo come conversioni le azioni completate e ne proviamo la ricezione."
      ],
      [
        "Come verificate questo punto: comportamento diverso dopo il consenso?",
        "Confrontiamo configurazione e comportamento nei casi di consenso e rifiuto."
      ]
    ],
    "related": [
      [
        "analytics",
        ""
      ],
      [
        "google-ads",
        ""
      ]
    ],
    "cta": "Parliamo del progetto",
    "risk": "Ambito, accessi e controlli sono concordati prima di iniziare."
  }
}
MRSEO_IT_MARKET
 ,true,512,JSON_THROW_ON_ERROR);
}
