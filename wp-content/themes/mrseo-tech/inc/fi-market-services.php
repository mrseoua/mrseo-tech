<?php
if(!defined('ABSPATH'))exit;

function mrseo_fi_market_services(){
 return json_decode(<<<'MRSEO_FI_MARKET'
{
  "seo": {
    "title": "Hakukoneoptimointi yrityksille | MrSeo.tech",
    "description": "Jatkuva SEO-palvelu yrityksille. Korjaamme hakunäkyvyyttä rajoittavia ongelmia, selkeytämme palvelusivuja ja seuraamme, mihin hakuliikenne johtaa.",
    "kicker": "HAKUKONEOPTIMOINTI",
    "hero": [
      "SEO yrityksille.",
      "Auta asiakasta löytämään oikea palvelu."
    ],
    "lead": "Jatkuva SEO-palvelu yrityksille. Korjaamme hakunäkyvyyttä rajoittavia ongelmia, selkeytämme palvelusivuja ja seuraamme, mihin hakuliikenne johtaa.",
    "intro": "Miksi kävijät eivät päädy yhteydenottoon?",
    "introText": "Sivusto voi kerätä liikennettä hauista, joilla on vähän tekemistä ostamisen kanssa. Kartoitamme, mitä palvelua asiakas etsii ja mitä tietoa hän tarvitsee seuraavaksi.",
    "problems": [
      [
        "Hakutuloksissa näkyy väärä sivu",
        "Ostamiseen liittyvä haku johtaa vanhaan artikkeliin tai etusivulle.",
        "Yhdistä tärkeät haut sivuihin, joilta asiakas saa hinnan, sisällön tai yhteystiedot sovitulla tarkkuudella."
      ],
      [
        "Sivut kilpailevat keskenään",
        "Usealla osoitteella esitellään lähes samaa palvelua.",
        "Päätä jokaiselle sivulle oma tehtävä ja yhdistä päällekkäinen sisältö."
      ],
      [
        "Kävijämäärä ei kerro tulosta",
        "Raportista ei näe, syntyykö yhteydenottoja asiakkaiden kannalta tärkeillä sivuilla.",
        "Vertaa hakutietoja mitattuihin yhteydenottoihin ja seuraa sovittuja sivuja."
      ]
    ],
    "process": [
      [
        "Hakutuloksissa näkyy väärä sivu",
        "Yhdistä tärkeät haut sivuihin, joilta asiakas saa hinnan, sisällön tai yhteystiedot sovitulla tarkkuudella."
      ],
      [
        "Sivut kilpailevat keskenään",
        "Päätä jokaiselle sivulle oma tehtävä ja yhdistä päällekkäinen sisältö."
      ],
      [
        "Kävijämäärä ei kerro tulosta",
        "Vertaa hakutietoja mitattuihin yhteydenottoihin ja seuraa sovittuja sivuja."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat priorisoidun toteutussuunnitelman, dokumentoidut muutokset ja katsauksen valittujen sivujen hakunäkyvyyteen."
      ],
      [
        "Sivut kilpailevat keskenään",
        "Päätä jokaiselle sivulle oma tehtävä ja yhdistä päällekkäinen sisältö."
      ],
      [
        "Kävijämäärä ei kerro tulosta",
        "Vertaa hakutietoja mitattuihin yhteydenottoihin ja seuraa sovittuja sivuja."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Hakutuloksissa näkyy väärä sivu",
      "Yhdistä tärkeät haut sivuihin, joilta asiakas saa hinnan, sisällön tai yhteystiedot sovitulla tarkkuudella.",
      "Saat priorisoidun toteutussuunnitelman, dokumentoidut muutokset ja katsauksen valittujen sivujen hakunäkyvyyteen."
    ],
    "faq": [
      [
        "Voimmeko aloittaa kartoituksesta?",
        "Kyllä. Erillinen SEO-auditointi auttaa arvioimaan ongelmien laajuuden ennen toteutusta."
      ],
      [
        "Miten jatkuvasta työstä sovitaan?",
        "Valitsemme yhdessä sivut, tekniset muutokset ja seurannan."
      ],
      [
        "Miten työtä voi arvioida?",
        "Saat listan tehdyistä muutoksista ja vertailun valittujen sivujen hakunäkyvyydestä ja mitattavista tapahtumista."
      ]
    ],
    "risk": "SEO-työn laajuus riippuu sivuston rakenteesta, sisällöstä ja siitä, kuka tekee muutokset.",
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
      ],
      [
        "local-seo",
        ""
      ]
    ],
    "cta": "Keskustele hakunäkyvyydestä"
  },
  "seo-audit": {
    "title": "SEO-auditointi verkkosivustolle | MrSeo.tech",
    "description": "Tilaa SEO-auditointi. Saat perustellun listan hakunäkyvyyden ongelmista, esimerkit sivuilta ja selkeän järjestyksen korjaustyölle.",
    "kicker": "SEO-AUDITOINTI",
    "hero": [
      "Sivuston SEO-auditointi.",
      "Selvitä, mitä kannattaa korjata ensin."
    ],
    "lead": "Tilaa SEO-auditointi. Saat perustellun listan hakunäkyvyyden ongelmista, esimerkit sivuilta ja selkeän järjestyksen korjaustyölle.",
    "intro": "Kun tiedät ongelman mutta et sen syytä",
    "introText": "Käymme läpi hakukonenäkyvyyden esteet, sisällön ja linkityksen. Jokainen tärkeä havainto sidotaan konkreettiseen osoitteeseen tai sivutyyppiin.",
    "problems": [
      [
        "Sivuja puuttuu Googlesta",
        "Uusi sivupohja, linkkimuutos tai indeksointiohje voi vaikuttaa kokonaiseen sivuryhmään.",
        "Tarkista havaitut sivut, niiden vastaus ja tapa, jolla hakukone pääsee niihin."
      ],
      [
        "Työkalu näyttää liikaa varoituksia",
        "Sama tekninen virhe voi näkyä tuhansina ilmoituksina.",
        "Ryhmittele havainnot juurisyyn ja asiakkaalle tärkeiden sivujen perusteella."
      ],
      [
        "Palvelua ei löydä sille kuuluvilla hauilla",
        "Useat ostotarpeet ohjataan yleissivulle, joka ei vastaa kysymykseen.",
        "Vertaa tärkeimpiä hakuja nykyiseen sivurakenteeseen ja kirjaa puuttuvat vastaukset."
      ]
    ],
    "process": [
      [
        "Sivuja puuttuu Googlesta",
        "Tarkista havaitut sivut, niiden vastaus ja tapa, jolla hakukone pääsee niihin."
      ],
      [
        "Työkalu näyttää liikaa varoituksia",
        "Ryhmittele havainnot juurisyyn ja asiakkaalle tärkeiden sivujen perusteella."
      ],
      [
        "Palvelua ei löydä sille kuuluvilla hauilla",
        "Vertaa tärkeimpiä hakuja nykyiseen sivurakenteeseen ja kirjaa puuttuvat vastaukset."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat listan todennetuista havainnoista ja kontrollipisteet, joilla korjausten valmistumisen voi tarkistaa."
      ],
      [
        "Työkalu näyttää liikaa varoituksia",
        "Ryhmittele havainnot juurisyyn ja asiakkaalle tärkeiden sivujen perusteella."
      ],
      [
        "Palvelua ei löydä sille kuuluvilla hauilla",
        "Vertaa tärkeimpiä hakuja nykyiseen sivurakenteeseen ja kirjaa puuttuvat vastaukset."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Sivuja puuttuu Googlesta",
      "Tarkista havaitut sivut, niiden vastaus ja tapa, jolla hakukone pääsee niihin.",
      "Saat listan todennetuista havainnoista ja kontrollipisteet, joilla korjausten valmistumisen voi tarkistaa."
    ],
    "faq": [
      [
        "Sisältyvätkö korjaukset auditointiin?",
        "Auditointi sisältää havainnot ja toimenpide-ehdotukset. Toteutuksesta voidaan sopia erikseen."
      ],
      [
        "Mitä pääsyjä tarvitaan?",
        "Julkisilla sivuilla pääsee alkuun. Search Consolen lukuoikeus auttaa varmistamaan havaintoja."
      ],
      [
        "Mitä aineistoa saamme?",
        "Saat esimerkkiosoitteet, vaikutusarvion ja tarkistusohjeet omalle tiimille tai toteuttajalle."
      ]
    ],
    "risk": "Tarkistukseen tarvitaan sovittu sivujoukko ja pääsy tarvittaviin hakutietoihin.",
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
        "seo-relaunch",
        ""
      ]
    ],
    "cta": "Pyydä SEO-auditointia"
  },
  "ecommerce-seo": {
    "title": "Verkkokaupan hakukoneoptimointi | MrSeo.tech",
    "description": "Paranna verkkokaupan hakunäkyvyyttä selkeillä kategorioilla, tuotelinkeillä ja toimivilla suodattimilla. Testaamme muutokset käytännön tuotesivuilla.",
    "kicker": "VERKKOKAUPAN SEO",
    "hero": [
      "Verkkokaupan SEO.",
      "Ohjaa haku oikeaan tuoteryhmään."
    ],
    "lead": "Paranna verkkokaupan hakunäkyvyyttä selkeillä kategorioilla, tuotelinkeillä ja toimivilla suodattimilla. Testaamme muutokset käytännön tuotesivuilla.",
    "intro": "Kun asiakas ei pääse hakutuloksesta tuotteeseen",
    "introText": "Tutkimme, miten kategoriat, tuoteversiot ja suodattimet vaikuttavat sekä ostamiseen että Googlen näkymään kaupasta.",
    "problems": [
      [
        "Tuoteryhmät ovat liian samanlaisia",
        "Usealla kategorialla on sama sisältö, vaikka asiakkaan käyttötarkoitukset eroavat.",
        "Rajaa kunkin pääkategorian valikoima ja kirjoita sille oma hyödyllinen kuvaus."
      ],
      [
        "Suodattimet luovat rinnakkaisia osoitteita",
        "Värin tai koon valinta näyttää saman valikoiman monessa osoitteessa.",
        "Määritä, mistä suodatinryhmistä on hyötyä haussa ja miten muut rajataan."
      ],
      [
        "Loppunut tuote katkaisee ostopolun",
        "Poistuneen tuotteen sivulla ei tarjoilla korvaavaa vaihtoehtoa.",
        "Sovi eri varastotilojen toimintatapa ja varmista, että hyödylliset tuoteryhmät löytyvät."
      ]
    ],
    "process": [
      [
        "Tuoteryhmät ovat liian samanlaisia",
        "Rajaa kunkin pääkategorian valikoima ja kirjoita sille oma hyödyllinen kuvaus."
      ],
      [
        "Suodattimet luovat rinnakkaisia osoitteita",
        "Määritä, mistä suodatinryhmistä on hyötyä haussa ja miten muut rajataan."
      ],
      [
        "Loppunut tuote katkaisee ostopolun",
        "Sovi eri varastotilojen toimintatapa ja varmista, että hyödylliset tuoteryhmät löytyvät."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat tärkeiden kategorioiden hakukartan sekä testitulokset valituista tuote- ja suodatinsivuista."
      ],
      [
        "Suodattimet luovat rinnakkaisia osoitteita",
        "Määritä, mistä suodatinryhmistä on hyötyä haussa ja miten muut rajataan."
      ],
      [
        "Loppunut tuote katkaisee ostopolun",
        "Sovi eri varastotilojen toimintatapa ja varmista, että hyödylliset tuoteryhmät löytyvät."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Tuoteryhmät ovat liian samanlaisia",
      "Rajaa kunkin pääkategorian valikoima ja kirjoita sille oma hyödyllinen kuvaus.",
      "Saat tärkeiden kategorioiden hakukartan sekä testitulokset valituista tuote- ja suodatinsivuista."
    ],
    "faq": [
      [
        "Onko mainonta mukana?",
        "Tämä työ koskee orgaanisia hakutuloksia. Google Shoppingille on oma palvelu."
      ],
      [
        "Voimmeko käyttää nykyistä teemaa?",
        "Usein kyllä. Käymme ensin läpi, miten teema ja sovellukset muodostavat sivut."
      ],
      [
        "Miten tulos tarkistetaan?",
        "Käymme läpi esimerkkejä kategorioista, tuotteista ja suodattimista ja dokumentoimme verkkokaupan muutokset."
      ]
    ],
    "risk": "Käymme läpi suurimmat tuote- ja kategoriaryhmät sekä käytössä olevat suodattimet.",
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
        "google-shopping",
        ""
      ],
      [
        "catalog-automation",
        ""
      ]
    ],
    "cta": "Arvioi verkkokauppasi hakunäkyvyys"
  },
  "google-ads": {
    "title": "Google Ads -mainonta yrityksille | MrSeo.tech",
    "description": "Hallitse Google Ads -mainontaa selkeillä tavoitteilla. Tarkistamme hakutermit, kampanjoiden rakenteen ja mitattavat ostot tai yhteydenotot.",
    "kicker": "GOOGLE ADS",
    "hero": [
      "Google Ads -mainonta yrityksille.",
      "Seuraa, mitä mainoksen jälkeen tapahtuu."
    ],
    "lead": "Hallitse Google Ads -mainontaa selkeillä tavoitteilla. Tarkistamme hakutermit, kampanjoiden rakenteen ja mitattavat ostot tai yhteydenotot.",
    "intro": "Kun klikkaukset vievät rahaa ilman selkeää tulosta",
    "introText": "Käymme läpi asiakkaiden todelliset hakutermit, laskeutumissivut ja tavat mitata ostot ja yhteydenotot.",
    "problems": [
      [
        "Budjetti kuluu vääriin hakuihin",
        "Mainoksia näytetään myös sellaisista tarpeista, joita yritys ei palvele.",
        "Säädä hakusanoja, poissulkuja ja mainosten sisältöä todellisten hakujen perusteella."
      ],
      [
        "Mittaus liioittelee yhteydenottoja",
        "Napin painallus voi kirjautua, vaikka lomake ei menisi perille.",
        "Tarkista onnistunut lähetys ja määritä, minkä tapahtuman perusteella mainontaa ohjataan."
      ],
      [
        "Mainos ja sivu lupaavat eri asiaa",
        "Asiakas saapuu yleissivulle, jolta haettua palvelua on vaikea löytää.",
        "Yhdistä mainos sivuun, joka vastaa haun tarpeeseen ja ohjaa eteenpäin."
      ]
    ],
    "process": [
      [
        "Budjetti kuluu vääriin hakuihin",
        "Säädä hakusanoja, poissulkuja ja mainosten sisältöä todellisten hakujen perusteella."
      ],
      [
        "Mittaus liioittelee yhteydenottoja",
        "Tarkista onnistunut lähetys ja määritä, minkä tapahtuman perusteella mainontaa ohjataan."
      ],
      [
        "Mainos ja sivu lupaavat eri asiaa",
        "Yhdistä mainos sivuun, joka vastaa haun tarpeeseen ja ohjaa eteenpäin."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat sovitun kampanjarakenteen, tiedon tehdyistä muutoksista ja seurannan liiketoiminnalle tärkeistä tapahtumista."
      ],
      [
        "Mittaus liioittelee yhteydenottoja",
        "Tarkista onnistunut lähetys ja määritä, minkä tapahtuman perusteella mainontaa ohjataan."
      ],
      [
        "Mainos ja sivu lupaavat eri asiaa",
        "Yhdistä mainos sivuun, joka vastaa haun tarpeeseen ja ohjaa eteenpäin."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Budjetti kuluu vääriin hakuihin",
      "Säädä hakusanoja, poissulkuja ja mainosten sisältöä todellisten hakujen perusteella.",
      "Saat sovitun kampanjarakenteen, tiedon tehdyistä muutoksista ja seurannan liiketoiminnalle tärkeistä tapahtumista."
    ],
    "faq": [
      [
        "Kuka omistaa mainostilin?",
        "Tili pysyy teillä. Työt tehdään sovituilla käyttöoikeuksilla."
      ],
      [
        "Miten mainosraha laskutetaan?",
        "Mainosbudjetti maksetaan Googlelle. Työmme hinnoittelu sovitaan erikseen."
      ],
      [
        "Voitteko jatkaa nykyisellä tilillä?",
        "Kyllä. Aloitamme tilin historian ja mittauksen tarkistuksella."
      ]
    ],
    "risk": "Mainosbudjetti ja tilin hallintaoikeudet sovitaan ennen kampanjan käynnistämistä.",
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
      ],
      [
        "ga4-conversions",
        ""
      ]
    ],
    "cta": "Keskustele Google Ads -mainonnasta"
  },
  "online-shop-development": {
    "title": "Verkkokaupan toteutus yritykselle | MrSeo.tech",
    "description": "Perusta verkkokauppa, jossa tuotteita on helppo hallita. Suunnittelemme alustan, testaamme kassan ja käymme kaupan käytön läpi tiimisi kanssa.",
    "kicker": "VERKKOKAUPAN TOTEUTUS",
    "hero": [
      "Verkkokaupan toteutus yritykselle.",
      "Testaa koko osto tuotteesta tilaukseen."
    ],
    "lead": "Perusta verkkokauppa, jossa tuotteita on helppo hallita. Suunnittelemme alustan, testaamme kassan ja käymme kaupan käytön läpi tiimisi kanssa.",
    "intro": "Kun kaupan pitää toimia myös tilauksen jälkeen",
    "introText": "Suunnittelemme tuotevalikoiman, kassan ja kaupan arjen asiakkaiden ja tilausten käsittelijöiden tarpeista.",
    "problems": [
      [
        "Alusta valitaan ennen tarpeiden rajausta",
        "Lisäosat, toimitustavat ja ylläpito voivat vaikuttaa valintaan vasta myöhemmin.",
        "Vertaa Shopifyta ja WooCommercea oikeilla tuotteilla, toimituksilla ja ylläpitotehtävillä."
      ],
      [
        "Kassa toimii vain tutuissa tapauksissa",
        "Alennus, toimitus tai lomake voi toimia eri tavalla puhelimella.",
        "Tee sovitut testiostot eri laitteilla sekä valituilla maksu- ja toimitustavoilla."
      ],
      [
        "Tilaukset kirjataan useaan paikkaan",
        "Tietoa siirretään kaupasta muihin järjestelmiin käsin.",
        "Kuvaa, mikä järjestelmä ylläpitää varastoa ja minne tilaukset välitetään."
      ]
    ],
    "process": [
      [
        "Alusta valitaan ennen tarpeiden rajausta",
        "Vertaa Shopifyta ja WooCommercea oikeilla tuotteilla, toimituksilla ja ylläpitotehtävillä."
      ],
      [
        "Kassa toimii vain tutuissa tapauksissa",
        "Tee sovitut testiostot eri laitteilla sekä valituilla maksu- ja toimitustavoilla."
      ],
      [
        "Tilaukset kirjataan useaan paikkaan",
        "Kuvaa, mikä järjestelmä ylläpitää varastoa ja minne tilaukset välitetään."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat testatun kaupan ja ohjeet tuotteiden, tilausten sekä sovittujen toimintojen hallintaan."
      ],
      [
        "Kassa toimii vain tutuissa tapauksissa",
        "Tee sovitut testiostot eri laitteilla sekä valituilla maksu- ja toimitustavoilla."
      ],
      [
        "Tilaukset kirjataan useaan paikkaan",
        "Kuvaa, mikä järjestelmä ylläpitää varastoa ja minne tilaukset välitetään."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Alusta valitaan ennen tarpeiden rajausta",
      "Vertaa Shopifyta ja WooCommercea oikeilla tuotteilla, toimituksilla ja ylläpitotehtävillä.",
      "Saat testatun kaupan ja ohjeet tuotteiden, tilausten sekä sovittujen toimintojen hallintaan."
    ],
    "faq": [
      [
        "Voiko vanhan kaupan tiedot siirtää?",
        "Selvitämme ensin, mitkä tuotteet, tilaukset, asiakastiedot ja osoitteet pitää käsitellä."
      ],
      [
        "Kuka tekee maksusopimuksen?",
        "Yrityksesi tekee sopimuksen. Tarkistamme sovitun yhteyden, kun palvelun ehdot ja käyttöoikeus ovat selvillä."
      ],
      [
        "Mitä luovutuksessa käydään läpi?",
        "Näytämme tuotteiden muokkauksen, testioston, tilausvahvistuksen ja tilauksen käsittelyn."
      ]
    ],
    "risk": "Maksamisen, toimitusten ja varastoyhteyksien saatavuus tarkistetaan ennen toteutusta.",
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
      ],
      [
        "store-migration",
        ""
      ]
    ],
    "cta": "Suunnittele verkkokauppasi"
  },
  "website-design": {
    "title": "Kotisivut yritykselle | MrSeo.tech",
    "description": "Toteutamme yrityksen kotisivut, joilla palvelut löytyvät ja yhteydenotto toimii puhelimella. Rakennamme sisällöstä tiimillesi muokattavaa.",
    "kicker": "YRITYKSEN VERKKOSIVUT",
    "hero": [
      "Kotisivut yritykselle.",
      "Tee palvelun valinnasta helppoa."
    ],
    "lead": "Toteutamme yrityksen kotisivut, joilla palvelut löytyvät ja yhteydenotto toimii puhelimella. Rakennamme sisällöstä tiimillesi muokattavaa.",
    "intro": "Kun asiakas ei löydä sitä, minkä takia hän tuli sivulle",
    "introText": "Järjestämme sivut todellisten kysymysten mukaan. Työskentelemme etänä Ukrainasta suomalaisten yritysten kanssa.",
    "problems": [
      [
        "Palvelujen erot jäävät epäselviksi",
        "Rakenne kertoo, miten yritys on järjestetty, mutta ei auta asiakasta valitsemaan palvelua.",
        "Ryhmät ja sivut laaditaan ostajan kysymysten ja päätösten mukaan."
      ],
      [
        "Lomake on hankala puhelimella",
        "Kenttiä, virheviestejä ja nappeja ei ole testattu eri tilanteissa.",
        "Tarkista onnistunut ja hylätty lähetys, puhelulinkki ja käyttö näppäimistöllä."
      ],
      [
        "Pieni päivitys tarvitsee kehittäjän",
        "Toistuvat osiot on kirjoitettu kiinteästi sivupohjaan.",
        "Rakenna muokattavat osiot ja näytä, miten tiimi käyttää niitä."
      ]
    ],
    "process": [
      [
        "Palvelujen erot jäävät epäselviksi",
        "Ryhmät ja sivut laaditaan ostajan kysymysten ja päätösten mukaan."
      ],
      [
        "Lomake on hankala puhelimella",
        "Tarkista onnistunut ja hylätty lähetys, puhelulinkki ja käyttö näppäimistöllä."
      ],
      [
        "Pieni päivitys tarvitsee kehittäjän",
        "Rakenna muokattavat osiot ja näytä, miten tiimi käyttää niitä."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat mobiilissa testatun sivuston, muokattavat osiot ja ohjeet tavallisiin päivityksiin."
      ],
      [
        "Lomake on hankala puhelimella",
        "Tarkista onnistunut ja hylätty lähetys, puhelulinkki ja käyttö näppäimistöllä."
      ],
      [
        "Pieni päivitys tarvitsee kehittäjän",
        "Rakenna muokattavat osiot ja näytä, miten tiimi käyttää niitä."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Palvelujen erot jäävät epäselviksi",
      "Ryhmät ja sivut laaditaan ostajan kysymysten ja päätösten mukaan.",
      "Saat mobiilissa testatun sivuston, muokattavat osiot ja ohjeet tavallisiin päivityksiin."
    ],
    "faq": [
      [
        "Voimmeko säilyttää verkkotunnuksen?",
        "Kyllä. Suunnittelemme julkaisun niin, että tärkeät osoitteet voidaan säilyttää tai ohjata oikein."
      ],
      [
        "Mitä aineistoa tarvitsette meiltä?",
        "Käymme läpi olemassa olevat tekstit, kuvat ja tiedot ja sovimme puuttuvista asioista."
      ],
      [
        "Voiko sivustoa kokeilla ennen julkaisua?",
        "Kyllä. Sovitut sivut, muokkaus ja yhteydenotto voidaan testata erillisessä ympäristössä."
      ]
    ],
    "risk": "Sovimme sisällön, julkaisuvalmiuden ja jatkossa tarvittavan ylläpidon vastuut.",
    "related": [
      [
        "service-websites",
        ""
      ],
      [
        "corporate-websites",
        ""
      ],
      [
        "wordpress-development",
        ""
      ],
      [
        "websites-for-trades",
        ""
      ]
    ],
    "cta": "Suunnittele yrityksesi kotisivut"
  },
  "web-development": {
    "title": "Verkkokehitys yrityksille | MrSeo.tech",
    "description": "Verkkokehitystä yrityksille, jotka tarvitsevat integraation, selainsovelluksen tai työnkulun automaatiota. Sovimme ensimmäisen testattavan toimituksen.",
    "kicker": "VERKKOKEHITYS",
    "hero": [
      "Verkkokehitys yrityksille.",
      "Ratkaise työvaihe, joka vie turhaan aikaa."
    ],
    "lead": "Verkkokehitystä yrityksille, jotka tarvitsevat integraation, selainsovelluksen tai työnkulun automaatiota. Sovimme ensimmäisen testattavan toimituksen.",
    "intro": "Kun järjestelmien väliin jää käsityötä",
    "introText": "Selvitämme, mikä tehtävä toistuu, kuka tekee sen ja missä tieto muuttuu. Ensimmäinen toteutus rajataan tehtävään, jonka tiimi voi kokeilla.",
    "problems": [
      [
        "Sama tieto syötetään kahdesti",
        "Verkkokauppa ja muut järjestelmät eivät välitä tarvittavia kenttiä.",
        "Määritä tiedon lähde ja sääntö, milloin tieto lähetetään toiseen järjestelmään."
      ],
      [
        "Työ kulkee taulukoissa",
        "Yhteinen näkymä puuttuu, eikä työn seuraavaa vastuuhenkilöä näe.",
        "Mallinna yksi todellinen työketju ja kokeile sitä henkilöillä, jotka työtä tekevät."
      ],
      [
        "Virhe huomataan liian myöhään",
        "Manuaalinen kiertotapa ei jätä tietoa siitä, missä suoritus jäi kesken.",
        "Sovi virheloki, vastuuhenkilö ja tapa jatkaa keskeytetyssä tapauksessa."
      ]
    ],
    "process": [
      [
        "Sama tieto syötetään kahdesti",
        "Määritä tiedon lähde ja sääntö, milloin tieto lähetetään toiseen järjestelmään."
      ],
      [
        "Työ kulkee taulukoissa",
        "Mallinna yksi todellinen työketju ja kokeile sitä henkilöillä, jotka työtä tekevät."
      ],
      [
        "Virhe huomataan liian myöhään",
        "Sovi virheloki, vastuuhenkilö ja tapa jatkaa keskeytetyssä tapauksessa."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat rajatun toteutuksen, jolla on sovitut testit, käyttöoikeudet ja ohjeet ylläpitoon."
      ],
      [
        "Työ kulkee taulukoissa",
        "Mallinna yksi todellinen työketju ja kokeile sitä henkilöillä, jotka työtä tekevät."
      ],
      [
        "Virhe huomataan liian myöhään",
        "Sovi virheloki, vastuuhenkilö ja tapa jatkaa keskeytetyssä tapauksessa."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Sama tieto syötetään kahdesti",
      "Määritä tiedon lähde ja sääntö, milloin tieto lähetetään toiseen järjestelmään.",
      "Saat rajatun toteutuksen, jolla on sovitut testit, käyttöoikeudet ja ohjeet ylläpitoon."
    ],
    "faq": [
      [
        "Voitteko jatkaa olemassa olevaa ohjelmistoa?",
        "Kyllä, kun koodi, lisenssit ja käyttöoikeudet voidaan ensin arvioida."
      ],
      [
        "Miten laaja hanke kannattaa aloittaa?",
        "Rajataan ensimmäiseen kokonaiseen tehtävään ja testataan se ennen seuraavaa vaihetta."
      ],
      [
        "Mitä tiimimme saa käyttöön jäävää aineistoa?",
        "Sovimme koodin, määritysten, testien ja käyttöohjeiden luovutuksesta alussa."
      ]
    ],
    "risk": "Rajaamme liiketoimintasäännöt, tiedot ja käyttöoikeudet ennen toteutusta.",
    "related": [
      [
        "custom-software",
        ""
      ],
      [
        "web-applications",
        ""
      ],
      [
        "api-integrations",
        ""
      ],
      [
        "business-automation",
        ""
      ]
    ],
    "cta": "Kuvaa kehitettävä verkkopalvelu"
  },
  "analytics": {
    "title": "Verkkoanalytiikka yrityksille | MrSeo.tech",
    "description": "Saat verkkoanalyysin sivuston osto- tai yhteydenottopolusta. Tunnistamme avainkohdat, tarkistamme aineiston ja annamme testattavat jatkoehdotukset.",
    "kicker": "VERKKOANALYTIIKKA",
    "hero": [
      "Sivuston analytiikka.",
      "Katso, missä kohdassa asiakas poistuu."
    ],
    "lead": "Saat verkkoanalyysin sivuston osto- tai yhteydenottopolusta. Tunnistamme avainkohdat, tarkistamme aineiston ja annamme testattavat jatkoehdotukset.",
    "intro": "Kun raportti ei kerro, mitä pitäisi tehdä seuraavaksi",
    "introText": "Aloitamme kysymyksestä, johon tarvitset vastauksen. Selvitämme, mitä nykyinen aineisto mittaa ja millaisia päätelmiä siitä voi tehdä.",
    "problems": [
      [
        "Liikenne kasvaa mutta yhteydenotot eivät",
        "Uudet kävijät voivat tulla sivulle, jolta ei pääse olennaiseen palveluun.",
        "Vertaa eri aloitussivuja ja sitä, miten kävijät siirtyvät seuraavaan vaiheeseen."
      ],
      [
        "Raportteihin tulee eri lukuja",
        "Kanavat, aikarajat ja tapahtumat voidaan laskea eri tavalla.",
        "Tarkista määritelmät ja vertaa samoja ajanjaksoja samoilla suodattimilla."
      ],
      [
        "Keskiarvo peittää pulman",
        "Puhelimella ja tietokoneella asiakkailla voi olla eri esteitä.",
        "Rajaa tarkastelu laitteen, aloitussivun ja mitatun vaiheen mukaan."
      ]
    ],
    "process": [
      [
        "Liikenne kasvaa mutta yhteydenotot eivät",
        "Vertaa eri aloitussivuja ja sitä, miten kävijät siirtyvät seuraavaan vaiheeseen."
      ],
      [
        "Raportteihin tulee eri lukuja",
        "Tarkista määritelmät ja vertaa samoja ajanjaksoja samoilla suodattimilla."
      ],
      [
        "Keskiarvo peittää pulman",
        "Rajaa tarkastelu laitteen, aloitussivun ja mitatun vaiheen mukaan."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat perustellut löydökset, tiedossa olevat datan rajoitukset ja ehdotukset seuraaviin kokeiluihin."
      ],
      [
        "Raportteihin tulee eri lukuja",
        "Tarkista määritelmät ja vertaa samoja ajanjaksoja samoilla suodattimilla."
      ],
      [
        "Keskiarvo peittää pulman",
        "Rajaa tarkastelu laitteen, aloitussivun ja mitatun vaiheen mukaan."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Liikenne kasvaa mutta yhteydenotot eivät",
      "Vertaa eri aloitussivuja ja sitä, miten kävijät siirtyvät seuraavaan vaiheeseen.",
      "Saat perustellut löydökset, tiedossa olevat datan rajoitukset ja ehdotukset seuraaviin kokeiluihin."
    ],
    "faq": [
      [
        "Voitteko käyttää nykyistä aineistoamme?",
        "Kyllä. Kerromme, mitä aineistoa voi käyttää ja missä tarvitaan varovaisuutta."
      ],
      [
        "Onko uuden seurannan asennus mukana?",
        "Tarvittaessa mittauksen korjaukset voidaan tilata erikseen GA4- ja Tag Manager -työnä."
      ],
      [
        "Millaisen tuloksen saamme?",
        "Saat havainnot, esimerkit ja parhaat jatkokysymykset, jotka voi muuttaa testiksi."
      ]
    ],
    "risk": "Tulkintaan vaikuttavat mittauksen rajat, suostumukset ja havaintomäärä.",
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
    "cta": "Selvitä, mitä kävijät tekevät"
  },
  "seo-consulting": {
    "title": "SEO-konsultti yrityksen tueksi | MrSeo.tech",
    "description": "Saat SEO-konsultilta apua hakusanojen, sisältöjen ja teknisten vaatimusten suunnitteluun. Tiimisi saa prioriteetit ja tarkistettavat jatkotehtävät.",
    "kicker": "SEO-NEUVONTA",
    "hero": [
      "SEO-konsultti yrityksen tueksi.",
      "Selkeytä oman tiimin seuraava työvaihe."
    ],
    "lead": "Saat SEO-konsultilta apua hakusanojen, sisältöjen ja teknisten vaatimusten suunnitteluun. Tiimisi saa prioriteetit ja tarkistettavat jatkotehtävät.",
    "intro": "Kun tekijät ovat valmiina mutta suunta puuttuu",
    "introText": "Sparraamme sisältöä, sivurakennetta ja teknisiä vaatimuksia, jotta oman tiimin on helpompi sopia työn laajuudesta.",
    "problems": [
      [
        "Avainsanalista ei muutu sivuiksi",
        "Listasta ei näe, mitkä tarpeet voi käsitellä yhdessä ja mitkä erikseen.",
        "Kytke valitut hakuryhmät tarkoitukseen, sivuston kohtaan ja asiakkaan seuraavaan askeleeseen."
      ],
      [
        "Tekniset toiveet jonoutuvat",
        "Ehdotuksissa ei kerrota, mitä ne ratkaisevat tai miten tulos varmennetaan.",
        "Kirjaa tehtävien vaikutus, riippuvuudet ja käytännön hyväksymisehdot."
      ],
      [
        "Tarjouspyynnössä on avoimia ehtoja",
        "Yleisluonteista SEO-vaatimusta ei voi verrata eri toimittajien välillä.",
        "Määritä sivupohjat, osoitteet ja tarkistukset, jotka pyydetään mukaan."
      ]
    ],
    "process": [
      [
        "Avainsanalista ei muutu sivuiksi",
        "Kytke valitut hakuryhmät tarkoitukseen, sivuston kohtaan ja asiakkaan seuraavaan askeleeseen."
      ],
      [
        "Tekniset toiveet jonoutuvat",
        "Kirjaa tehtävien vaikutus, riippuvuudet ja käytännön hyväksymisehdot."
      ],
      [
        "Tarjouspyynnössä on avoimia ehtoja",
        "Määritä sivupohjat, osoitteet ja tarkistukset, jotka pyydetään mukaan."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat työlistan, jossa näkyvät prioriteetit, perustelut ja tapa tarkistaa, että sovitut tehtävät on toteutettu."
      ],
      [
        "Tekniset toiveet jonoutuvat",
        "Kirjaa tehtävien vaikutus, riippuvuudet ja käytännön hyväksymisehdot."
      ],
      [
        "Tarjouspyynnössä on avoimia ehtoja",
        "Määritä sivupohjat, osoitteet ja tarkistukset, jotka pyydetään mukaan."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Avainsanalista ei muutu sivuiksi",
      "Kytke valitut hakuryhmät tarkoitukseen, sivuston kohtaan ja asiakkaan seuraavaan askeleeseen.",
      "Saat työlistan, jossa näkyvät prioriteetit, perustelut ja tapa tarkistaa, että sovitut tehtävät on toteutettu."
    ],
    "faq": [
      [
        "Voinko varata yhden tapaamisen?",
        "Kyllä. Aineisto ja päätös, johon tarvitset apua, auttavat rajaamaan keskustelun."
      ],
      [
        "Voimmeko jatkaa nykyisellä toteuttajalla?",
        "Kyllä. Neuvonta antaa teille ja toteuttajalle yhteisen suunnan."
      ],
      [
        "Mitä jää kirjalliseksi?",
        "Sovitut toimet, perustelut ja tarkistuskriteerit kootaan yhteen."
      ]
    ],
    "risk": "Sovimme ennen tapaamista yhden tai kaksi päätöstä, joihin tarvitset perustellun vastauksen.",
    "related": [
      [
        "seo-audit",
        ""
      ],
      [
        "seo",
        ""
      ],
      [
        "technical-seo",
        ""
      ]
    ],
    "cta": "Varaa SEO-keskustelu"
  },
  "technical-seo": {
    "title": "Tekninen hakukoneoptimointi | MrSeo.tech",
    "description": "Korjaa teknisen SEO:n ongelmat osoitteissa, indeksoinnissa ja sivupohjissa. Varmistamme tuloksen vertaamalla vanhaa ja uutta toimintaa.",
    "kicker": "TEKNINEN SEO",
    "hero": [
      "Tekninen SEO.",
      "Korjaa esteet, jotka piilottavat sivuja."
    ],
    "lead": "Korjaa teknisen SEO:n ongelmat osoitteissa, indeksoinnissa ja sivupohjissa. Varmistamme tuloksen vertaamalla vanhaa ja uutta toimintaa.",
    "intro": "Kun sivusto kertoo hakukoneelle väärän asian",
    "introText": "Tarkistamme, miten sivupohjat, indeksointisäännöt ja uudelleenohjaukset toimivat. Korjaukset testataan todellisilla osoitteilla.",
    "problems": [
      [
        "Toinen osoite on merkitty pääsivuksi",
        "Sivupohja voi kirjoittaa saman canonicalin usealle sivulle.",
        "Korjaa sivupohjan sääntö ja lue pääosoite sivun lopullisesta HTML:stä."
      ],
      [
        "Sivustokartta on ristiriidassa linkkien kanssa",
        "Karttaan on päätynyt osoitteita, joihin sivuston navigointi ei johda.",
        "Tarkista osoitteiden saavutettavuus ja korjaa ero syntypaikassa."
      ],
      [
        "Vanha osoite kulkee liian monen ohjauksen läpi",
        "Aiemmat muutokset ovat jättäneet useita ketjutettuja askelia.",
        "Etsi oikea lopullinen osoite ja testaa tilakoodit sekä sisäiset linkit."
      ]
    ],
    "process": [
      [
        "Toinen osoite on merkitty pääsivuksi",
        "Korjaa sivupohjan sääntö ja lue pääosoite sivun lopullisesta HTML:stä."
      ],
      [
        "Sivustokartta on ristiriidassa linkkien kanssa",
        "Tarkista osoitteiden saavutettavuus ja korjaa ero syntypaikassa."
      ],
      [
        "Vanha osoite kulkee liian monen ohjauksen läpi",
        "Etsi oikea lopullinen osoite ja testaa tilakoodit sekä sisäiset linkit."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat testatut tekniset korjaukset ja tarkistettavat esimerkit jokaisesta työhön valitusta sivutyypistä."
      ],
      [
        "Sivustokartta on ristiriidassa linkkien kanssa",
        "Tarkista osoitteiden saavutettavuus ja korjaa ero syntypaikassa."
      ],
      [
        "Vanha osoite kulkee liian monen ohjauksen läpi",
        "Etsi oikea lopullinen osoite ja testaa tilakoodit sekä sisäiset linkit."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Toinen osoite on merkitty pääsivuksi",
      "Korjaa sivupohjan sääntö ja lue pääosoite sivun lopullisesta HTML:stä.",
      "Saat testatut tekniset korjaukset ja tarkistettavat esimerkit jokaisesta työhön valitusta sivutyypistä."
    ],
    "faq": [
      [
        "Voitteko aloittaa valmiista auditoinnista?",
        "Kyllä. Varmistamme ensin, mitä löydöksiä ryhdytään korjaamaan."
      ],
      [
        "Tarvitsetteko muokkausoikeudet?",
        "Toteutustapa sovitaan. Korjaukset voi tehdä myös oman kehittäjänne kanssa."
      ],
      [
        "Mitä korjausten jälkeen saa?",
        "Saat listan muutetuista säännöistä, esimerkkisivut ja testitulokset."
      ]
    ],
    "risk": "Tekniset korjaukset testataan sovitulla joukolla URL-osoitteita ennen laajempaa julkaisua.",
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
    "cta": "Käy tekniset SEO-virheet läpi"
  },
  "shopify-seo": {
    "title": "Shopify-kaupan hakukoneoptimointi | MrSeo.tech",
    "description": "Kehitä Shopify-kaupan hakunäkyvyyttä. Selkeytämme kokoelmat, tuotepolut ja metatiedot ja testaamme muutokset kauppasi osoitteissa.",
    "kicker": "SHOPIFY SEO",
    "hero": [
      "Shopify-kaupan SEO.",
      "Auta ostajia löytämään tärkeät kokoelmat."
    ],
    "lead": "Kehitä Shopify-kaupan hakunäkyvyyttä. Selkeytämme kokoelmat, tuotepolut ja metatiedot ja testaamme muutokset kauppasi osoitteissa.",
    "intro": "Kun sama tuote löytyy useasta osoitteesta",
    "introText": "Käymme läpi, miten teema, sovellukset ja kokoelmat rakentavat valikoiman ja tuotepolut.",
    "problems": [
      [
        "Kokoelmat vastaavat samaan hakuun",
        "Eri kokoelmat käyttävät lähes samoja otsikoita, eikä asiakas ymmärrä niiden eroa.",
        "Suunnittele jokaiselle tärkeälle kokoelmalle oma tehtävä ja sitä tukevat linkit."
      ],
      [
        "Samaan tuotteeseen on monta linkkiä",
        "Teema voi muodostaa eri osoitteita suoraan ja kokoelman kautta.",
        "Tarkista ensisijainen osoite ja yhdenmukaista tuotteen linkit tarvittavilta osin."
      ],
      [
        "Sovellukset muuttavat sivun sisältöä",
        "Suodatin tai suositussovellus voi lisätä uusia osoitteita yllätyksenä.",
        "Testaa valitut tilanteet teemakopiossa ja dokumentoi havaittujen erojen syyt."
      ]
    ],
    "process": [
      [
        "Kokoelmat vastaavat samaan hakuun",
        "Suunnittele jokaiselle tärkeälle kokoelmalle oma tehtävä ja sitä tukevat linkit."
      ],
      [
        "Samaan tuotteeseen on monta linkkiä",
        "Tarkista ensisijainen osoite ja yhdenmukaista tuotteen linkit tarvittavilta osin."
      ],
      [
        "Sovellukset muuttavat sivun sisältöä",
        "Testaa valitut tilanteet teemakopiossa ja dokumentoi havaittujen erojen syyt."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat kokoelmien parannussuunnitelman ja tarkistukset siitä, miten valitut tuotteet linkittyvät ja näkyvät hakukoneelle."
      ],
      [
        "Samaan tuotteeseen on monta linkkiä",
        "Tarkista ensisijainen osoite ja yhdenmukaista tuotteen linkit tarvittavilta osin."
      ],
      [
        "Sovellukset muuttavat sivun sisältöä",
        "Testaa valitut tilanteet teemakopiossa ja dokumentoi havaittujen erojen syyt."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Kokoelmat vastaavat samaan hakuun",
      "Suunnittele jokaiselle tärkeälle kokoelmalle oma tehtävä ja sitä tukevat linkit.",
      "Saat kokoelmien parannussuunnitelman ja tarkistukset siitä, miten valitut tuotteet linkittyvät ja näkyvät hakukoneelle."
    ],
    "faq": [
      [
        "Pitääkö teema vaihtaa?",
        "Päätös tehdään vasta, kun nykyisen teeman mahdollisuudet on käyty läpi."
      ],
      [
        "Saako työn tarkistaa ennen julkaisua?",
        "Kyllä. Voimme valmistella sovitut muutokset erillisessä teemakopiossa."
      ],
      [
        "Rakennatteko myös uuden Shopify-kaupan?",
        "Uusi kauppa toteutetaan omana projektinaan. Siinä sovitaan myös kassasta ja tuotteiden hallinnasta."
      ]
    ],
    "risk": "Selvitämme ensin teeman, sovellusten ja Shopify-alustan asettamat rajat muutoksille.",
    "related": [
      [
        "shopify-development",
        ""
      ],
      [
        "ecommerce-seo",
        ""
      ],
      [
        "technical-seo",
        ""
      ]
    ],
    "cta": "Käy läpi Shopify-kaupan SEO"
  },
  "wordpress-seo": {
    "title": "WordPress-sivuston hakukoneoptimointi | MrSeo.tech",
    "description": "Korjaa WordPressin hakunäkyvyyden esteitä. Tarkistamme arkistot, metatiedot, linkit ja sivustokartan todellisilla sivupohjilla.",
    "kicker": "WORDPRESS SEO",
    "hero": [
      "WordPress-sivuston SEO.",
      "Selvitä, mistä metatiedot tulevat."
    ],
    "lead": "Korjaa WordPressin hakunäkyvyyden esteitä. Tarkistamme arkistot, metatiedot, linkit ja sivustokartan todellisilla sivupohjilla.",
    "intro": "Kun teema ja lisäosat ohjaavat samoja sivuja",
    "introText": "Selvitämme, mitkä WordPressin osat tuottavat arkistot, metatiedot ja sivustokartan. Työ kohdistetaan sivutyyppeihin, joissa on todettu ongelma.",
    "problems": [
      [
        "Arkistot kasvavat ilman käyttötarkoitusta",
        "Avainsanat ja päivämäärät voivat luoda paljon lähes samanlaisia sivuja.",
        "Valitse käyttäjälle hyödylliset arkistot ja määritä muille sopiva sääntö."
      ],
      [
        "Metatiedot toistuvat",
        "Teema ja SEO-lisäosa voivat julkaista saman tiedon kahteen kertaan.",
        "Etsi tiedosta vastaava osa ja tarkista valmis HTML muutoksen jälkeen."
      ],
      [
        "Palvelut jäävät blogin varjoon",
        "Sisäiset linkit osoittavat pääasiassa uusimpiin kirjoituksiin.",
        "Lisää palvelevat linkit tärkeisiin palveluihin ja tarkista niiden tavoitettavuus."
      ]
    ],
    "process": [
      [
        "Arkistot kasvavat ilman käyttötarkoitusta",
        "Valitse käyttäjälle hyödylliset arkistot ja määritä muille sopiva sääntö."
      ],
      [
        "Metatiedot toistuvat",
        "Etsi tiedosta vastaava osa ja tarkista valmis HTML muutoksen jälkeen."
      ],
      [
        "Palvelut jäävät blogin varjoon",
        "Lisää palvelevat linkit tärkeisiin palveluihin ja tarkista niiden tavoitettavuus."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat sivutyyppien korjatut säännöt sekä esimerkit metatietojen, linkkien ja sivustokartan tarkistuksista."
      ],
      [
        "Metatiedot toistuvat",
        "Etsi tiedosta vastaava osa ja tarkista valmis HTML muutoksen jälkeen."
      ],
      [
        "Palvelut jäävät blogin varjoon",
        "Lisää palvelevat linkit tärkeisiin palveluihin ja tarkista niiden tavoitettavuus."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Arkistot kasvavat ilman käyttötarkoitusta",
      "Valitse käyttäjälle hyödylliset arkistot ja määritä muille sopiva sääntö.",
      "Saat sivutyyppien korjatut säännöt sekä esimerkit metatietojen, linkkien ja sivustokartan tarkistuksista."
    ],
    "faq": [
      [
        "Onko lisäosa vaihdettava?",
        "Usein nykyinen riittää. Arvioimme ensin, miten teema ja lisäosa toimivat yhdessä."
      ],
      [
        "Voiko korjaukset kokeilla testisivulla?",
        "Kyllä. Sivupohjia ja lisäosia varten voidaan käyttää sivuston testikopiota."
      ],
      [
        "Sisältyykö ylläpito samaan työhön?",
        "Säännölliset päivitykset ja varmistukset sovitaan erillisessä ylläpitopalvelussa."
      ]
    ],
    "risk": "Tarkistamme teeman ja käytössä olevien lisäosien tuottamat osoitteet ennen muutoksia.",
    "related": [
      [
        "wordpress-care",
        ""
      ],
      [
        "wordpress-development",
        ""
      ],
      [
        "technical-seo",
        ""
      ]
    ],
    "cta": "Käy läpi WordPress-sivuston SEO"
  },
  "white-label-seo": {
    "title": "SEO-alihankinta digitoimistoille | MrSeo.tech",
    "description": "Tilaa hakusanakartoitus, SEO-auditointi tai tekninen työ oman toimistosi brändin alle. Sovimme luottamuksellisuudesta ja asiakasyhteyksistä etukäteen.",
    "kicker": "SEO TOIMISTOILLE",
    "hero": [
      "SEO-alihankinta toimistoille.",
      "Pidä asiakassuhde omissa käsissä."
    ],
    "lead": "Tilaa hakusanakartoitus, SEO-auditointi tai tekninen työ oman toimistosi brändin alle. Sovimme luottamuksellisuudesta ja asiakasyhteyksistä etukäteen.",
    "intro": "Kun asiakasprojekti tarvitsee lisää hakukoneosaamista",
    "introText": "Sovimme projektin osan, jonka haluat ulkoistaa, sekä tavan toimittaa havainnot ja muutokset oman toimistosi käyttöön.",
    "problems": [
      [
        "Asiakastyön määräaika lähestyy",
        "Omalla tiimillä ei ole aikaa tarkistaa kaikkia julkaisun kannalta tärkeitä sivuja.",
        "Rajaa tarkistus priorisoituihin sivuihin ja määritä, mitä vastaanottaja saa."
      ],
      [
        "Asiakkaan kehittäjät tarvitsevat toteutusohjeet",
        "Yleisluonteinen huomio jää projektipäällikön tulkittavaksi.",
        "Toimita osoitteet, esimerkit ja tarkistusohjeet sovitussa muodossa."
      ],
      [
        "Vastuut ja käyttöoikeudet ovat epäselviä",
        "Viestintä ja asiakastunnukset hajaantuvat useaan paikkaan.",
        "Määritä yhteyshenkilöt, tiedon käsittely ja kuka hyväksyy toimituksen."
      ]
    ],
    "process": [
      [
        "Asiakastyön määräaika lähestyy",
        "Rajaa tarkistus priorisoituihin sivuihin ja määritä, mitä vastaanottaja saa."
      ],
      [
        "Asiakkaan kehittäjät tarvitsevat toteutusohjeet",
        "Toimita osoitteet, esimerkit ja tarkistusohjeet sovitussa muodossa."
      ],
      [
        "Vastuut ja käyttöoikeudet ovat epäselviä",
        "Määritä yhteyshenkilöt, tiedon käsittely ja kuka hyväksyy toimituksen."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat tarkistetun SEO-aineiston ja selkeän rajauksen, jonka voit välittää asiakkaan projektitiimille."
      ],
      [
        "Asiakkaan kehittäjät tarvitsevat toteutusohjeet",
        "Toimita osoitteet, esimerkit ja tarkistusohjeet sovitussa muodossa."
      ],
      [
        "Vastuut ja käyttöoikeudet ovat epäselviä",
        "Määritä yhteyshenkilöt, tiedon käsittely ja kuka hyväksyy toimituksen."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Asiakastyön määräaika lähestyy",
      "Rajaa tarkistus priorisoituihin sivuihin ja määritä, mitä vastaanottaja saa.",
      "Saat tarkistetun SEO-aineiston ja selkeän rajauksen, jonka voit välittää asiakkaan projektitiimille."
    ],
    "faq": [
      [
        "Voitteko käyttää toimistomme pohjaa?",
        "Kyllä. Varmistamme etukäteen, että käytössä ovat raportin tarvitsemat tiedot."
      ],
      [
        "Tarvitsetteko yhteyden loppuasiakkaaseen?",
        "Työ voidaan sopia kokonaan oman toimistosi kautta."
      ],
      [
        "Miten aineisto ja käyttöoikeudet luovutetaan?",
        "Sovimme kirjallisesti luovutuksesta, säilytyksestä ja käyttöoikeuksien päättymisestä."
      ]
    ],
    "risk": "Sovimme asiakkaan yhteyshenkilön, käyttöoikeudet ja aineiston jakamisen rajat etukäteen.",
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
    "cta": "Keskustele SEO-alihankinnasta"
  },
  "performance-max": {
    "title": "Performance Max verkkokaupoille | MrSeo.tech",
    "description": "Ota Performance Max käyttöön tai korjaa nykyinen kampanja. Tarkistamme tuotteet, ostopäätösten mittauksen ja kampanjan materiaalit.",
    "kicker": "PERFORMANCE MAX",
    "hero": [
      "Performance Max kaupoille.",
      "Anna kampanjalle mitattava ostotavoite."
    ],
    "lead": "Ota Performance Max käyttöön tai korjaa nykyinen kampanja. Tarkistamme tuotteet, ostopäätösten mittauksen ja kampanjan materiaalit.",
    "intro": "Kun mainonnan automaatio saa väärää tietoa",
    "introText": "Käymme läpi mainosmateriaalit, tuotteiden hyväksynnät ja sen, mitä ostotapahtumia kampanja käyttää.",
    "problems": [
      [
        "Osa tuotteista ei näy mainoksissa",
        "Saatavuus, hinta tai pakolliset tiedot voivat poiketa Merchant Centerissä.",
        "Selvitä valittujen tuotteiden hylkäysten syyt ja korjaa tiedon lähde."
      ],
      [
        "Sama osto ohjaa mainontaa monta kertaa",
        "Ostotapahtuma voi käynnistyä kahdessa mittauksessa.",
        "Varmista tilaustunnus, valuutta ja ostosumma sovitulla testiostolla."
      ],
      [
        "Tuoteryhmiä ei voi arvioida erikseen",
        "Eri tavoitteen ja katteen tuotteet ovat samassa kokonaisuudessa.",
        "Ryhmittele sovitut tuotteet ja määritä, mitä lukuja niistä seurataan."
      ]
    ],
    "process": [
      [
        "Osa tuotteista ei näy mainoksissa",
        "Selvitä valittujen tuotteiden hylkäysten syyt ja korjaa tiedon lähde."
      ],
      [
        "Sama osto ohjaa mainontaa monta kertaa",
        "Varmista tilaustunnus, valuutta ja ostosumma sovitulla testiostolla."
      ],
      [
        "Tuoteryhmiä ei voi arvioida erikseen",
        "Ryhmittele sovitut tuotteet ja määritä, mitä lukuja niistä seurataan."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat kampanjarakenteen, testatut ostotiedot ja sovitun seurannan ryhmille, joiden mainontaa ohjataan."
      ],
      [
        "Sama osto ohjaa mainontaa monta kertaa",
        "Varmista tilaustunnus, valuutta ja ostosumma sovitulla testiostolla."
      ],
      [
        "Tuoteryhmiä ei voi arvioida erikseen",
        "Ryhmittele sovitut tuotteet ja määritä, mitä lukuja niistä seurataan."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Osa tuotteista ei näy mainoksissa",
      "Selvitä valittujen tuotteiden hylkäysten syyt ja korjaa tiedon lähde.",
      "Saat kampanjarakenteen, testatut ostotiedot ja sovitun seurannan ryhmille, joiden mainontaa ohjataan."
    ],
    "faq": [
      [
        "Voimmeko aloittaa osalla tuotteista?",
        "Kyllä. Rajattu tuoteryhmä helpottaa alkuvaiheen muutosten ja kulujen seurantaa."
      ],
      [
        "Tarvitaanko omia kuvia ja videoita?",
        "Käymme läpi olemassa olevan materiaalin ja sovimme, mitä kampanja tarvitsee."
      ],
      [
        "Mistä tiedämme mittauksen toimivan?",
        "Testaamme oikean ostotapahtuman ja varmistamme, että kampanja hyödyntää sovittua tavoitetta."
      ]
    ],
    "risk": "Mainosmateriaalien, ostotapahtumien ja tuotetietojen pitää olla tarkistettavissa ennen käynnistystä.",
    "related": [
      [
        "google-ads",
        ""
      ],
      [
        "google-shopping",
        ""
      ],
      [
        "merchant-center-help",
        ""
      ],
      [
        "ga4-conversions",
        ""
      ]
    ],
    "cta": "Suunnittele Performance Max -kampanja"
  },
  "shopify-development": {
    "title": "Shopify-verkkokaupan toteutus | MrSeo.tech",
    "description": "Toteutamme Shopify-kaupan, jossa on muokattava teema ja testattu ostopolku. Käymme läpi tuotteet, sovellukset, toimitukset ja ylläpidon.",
    "kicker": "SHOPIFY",
    "hero": [
      "Shopify-kaupan toteutus.",
      "Rakenna hallittava kauppa ja testaa osto."
    ],
    "lead": "Toteutamme Shopify-kaupan, jossa on muokattava teema ja testattu ostopolku. Käymme läpi tuotteet, sovellukset, toimitukset ja ylläpidon.",
    "intro": "Kun tuotteiden ylläpito ja tilaukset pitää hoitaa itse",
    "introText": "Suunnittelemme teeman, tuoteryhmät ja kassan sen mukaan, miten asiakkaat ostavat ja miten tiimisi hoitaa tilaukset.",
    "problems": [
      [
        "Valikoimassa on vaikea liikkua",
        "Kokoelmat noudattavat toimittajan listaa eivätkä asiakkaan tarpeita.",
        "Järjestä valikoima asiakkaan kysymysten mukaan ja suunnittele tarvittavat suodattimet."
      ],
      [
        "Useampi sovellus tekee saman asian",
        "Teeman ominaisuudet ja sovellukset voivat mennä päällekkäin.",
        "Valitse kullekin puuttuvalle toiminnolle sopiva toteutus ja kirjaa kustannukset."
      ],
      [
        "Koko ostoa ei ole kokeiltu",
        "Maksu, toimitus ja viestit voivat toimia erikseen mutta eivät yhdessä.",
        "Tee testiosto puhelimella ja käy läpi tilaus, vahvistus ja käsittely."
      ]
    ],
    "process": [
      [
        "Valikoimassa on vaikea liikkua",
        "Järjestä valikoima asiakkaan kysymysten mukaan ja suunnittele tarvittavat suodattimet."
      ],
      [
        "Useampi sovellus tekee saman asian",
        "Valitse kullekin puuttuvalle toiminnolle sopiva toteutus ja kirjaa kustannukset."
      ],
      [
        "Koko ostoa ei ole kokeiltu",
        "Tee testiosto puhelimella ja käy läpi tilaus, vahvistus ja käsittely."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat muokattavan teeman, dokumentoidun kaupan asetuksen ja todennetun testioston."
      ],
      [
        "Useampi sovellus tekee saman asian",
        "Valitse kullekin puuttuvalle toiminnolle sopiva toteutus ja kirjaa kustannukset."
      ],
      [
        "Koko ostoa ei ole kokeiltu",
        "Tee testiosto puhelimella ja käy läpi tilaus, vahvistus ja käsittely."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Valikoimassa on vaikea liikkua",
      "Järjestä valikoima asiakkaan kysymysten mukaan ja suunnittele tarvittavat suodattimet.",
      "Saat muokattavan teeman, dokumentoidun kaupan asetuksen ja todennetun testioston."
    ],
    "faq": [
      [
        "Voitteko mukauttaa valmista teemaa?",
        "Kyllä. Tarkistamme, mitkä teeman osiot sopivat ja mitkä pitää muokata."
      ],
      [
        "Voiko vanhan valikoiman tuoda uuteen kauppaan?",
        "Selvitämme ensin muodot, tuoteversiot, kuvat ja osoitteet."
      ],
      [
        "Kuka omistaa Shopify-kaupan?",
        "Yrityksesi omistaa kaupan ja siihen liittyvät sopimukset. Työ tehdään sovituilla käyttöoikeuksilla."
      ]
    ],
    "risk": "Tarkistamme ensin teeman, paketoinnin, maksamisen ja toimitusten ehdot ja kulut.",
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
    "cta": "Suunnittele Shopify-kauppasi"
  },
  "woocommerce-development": {
    "title": "WooCommerce-verkkokaupan toteutus | MrSeo.tech",
    "description": "Saat WooCommerce-kaupan, jossa tuotesivut, tuoteversiot ja kassa on testattu. Sovimme lisäosista, ylläpidosta ja henkilöstön ohjeista.",
    "kicker": "WOOCOMMERCE",
    "hero": [
      "Kauppa WooCommercella.",
      "Liitä tuotteet ja kassa WordPressiin."
    ],
    "lead": "Saat WooCommerce-kaupan, jossa tuotesivut, tuoteversiot ja kassa on testattu. Sovimme lisäosista, ylläpidosta ja henkilöstön ohjeista.",
    "intro": "Kun sivusto ja verkkokauppa jakavat saman alustan",
    "introText": "Käymme yhdessä läpi tuoterakenteen, maksamisen, toimitukset ja sen, miten kaupan päivityksiä testataan.",
    "problems": [
      [
        "Kassalla törmää ristiriitoihin",
        "Maksamisen, toimituksen tai alennusten lisäosat voivat vaatia eri versioita.",
        "Kokeile valittuja lisäosia testikaupassa todellisilla ostoskoreilla."
      ],
      [
        "Tuoteominaisuudet ovat epäyhtenäisiä",
        "Samaa kokoa, väriä tai materiaalia kuvataan eri tavoin.",
        "Määritä yhteiset ominaisuudet, kategoriat ja tuontimuoto ennen sivupohjia."
      ],
      [
        "Kaupan ylläpidon vastuu on epäselvä",
        "Tiimi ei tiedä, mitä voi päivittää tai miten virheestä palaudutaan.",
        "Kirjaa roolit, varmistukset ja testisivuston käyttö luovutukseen."
      ]
    ],
    "process": [
      [
        "Kassalla törmää ristiriitoihin",
        "Kokeile valittuja lisäosia testikaupassa todellisilla ostoskoreilla."
      ],
      [
        "Tuoteominaisuudet ovat epäyhtenäisiä",
        "Määritä yhteiset ominaisuudet, kategoriat ja tuontimuoto ennen sivupohjia."
      ],
      [
        "Kaupan ylläpidon vastuu on epäselvä",
        "Kirjaa roolit, varmistukset ja testisivuston käyttö luovutukseen."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat toimivan WooCommerce-kaupan, testatut tuote- ja kassapolut sekä ohjeet tilausten hallintaan."
      ],
      [
        "Tuoteominaisuudet ovat epäyhtenäisiä",
        "Määritä yhteiset ominaisuudet, kategoriat ja tuontimuoto ennen sivupohjia."
      ],
      [
        "Kaupan ylläpidon vastuu on epäselvä",
        "Kirjaa roolit, varmistukset ja testisivuston käyttö luovutukseen."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Kassalla törmää ristiriitoihin",
      "Kokeile valittuja lisäosia testikaupassa todellisilla ostoskoreilla.",
      "Saat toimivan WooCommerce-kaupan, testatut tuote- ja kassapolut sekä ohjeet tilausten hallintaan."
    ],
    "faq": [
      [
        "Voiko nykyiseen WordPress-sivuun lisätä kaupan?",
        "Kyllä, jos teema ja lisäosat soveltuvat siihen. Tämä tarkistetaan ennen toteutusta."
      ],
      [
        "Voitteko testata maksu- ja toimitusvaihtoehdot?",
        "Testaamme sovitut vaihtoehdot niillä oikeuksilla ja testitavoilla, joita palveluntarjoaja sallii."
      ],
      [
        "Onko ylläpito mukana?",
        "Käymme läpi ylläpidon luovutuksessa. Jatkuvasta työstä sovitaan erikseen."
      ]
    ],
    "risk": "Varmistamme WordPressin, WooCommercen ja tarvittavien lisäosien yhteensopivuuden.",
    "related": [
      [
        "woocommerce-shopify-stores",
        ""
      ],
      [
        "wordpress-care",
        ""
      ],
      [
        "catalog-automation",
        ""
      ]
    ],
    "cta": "Suunnittele WooCommerce-kauppasi"
  },
  "wordpress-development": {
    "title": "WordPress-kotisivut yritykselle | MrSeo.tech",
    "description": "Tilaa WordPress-sivusto, jossa toistuvat osiot, sivupohjat ja toimitusroolit tukevat päivittäistä työtä. Testaamme muokkauksen ennen luovutusta.",
    "kicker": "WORDPRESS",
    "hero": [
      "Kotisivut WordPressillä.",
      "Anna tiimille työkalut sivujen muokkaukseen."
    ],
    "lead": "Tilaa WordPress-sivusto, jossa toistuvat osiot, sivupohjat ja toimitusroolit tukevat päivittäistä työtä. Testaamme muokkauksen ennen luovutusta.",
    "intro": "Kun tavallinen päivitys vaatii kehittäjää",
    "introText": "Suunnittelemme sivupohjat niiden sivujen ja toimintojen perusteella, joita tiimisi käyttää usein.",
    "problems": [
      [
        "Uusi palvelusivu rakennetaan aina alusta",
        "Toistuville osioille ei ole yhteisiä sivumalleja.",
        "Rakenna sovitut mallit palveluille, projekteille ja yhteystiedoille."
      ],
      [
        "Kaikki ovat ylläpitäjiä",
        "Sisältöpäivitykset tehdään oikeuksilla, joilla voi muuttaa koko sivustoa.",
        "Määritä tarkoitukseen sopivat roolit ja kokeile niitä tavallisilla päivityksillä."
      ],
      [
        "Teema tai lisäosa voi rikkoa sivupohjan",
        "Toimivuus on sidottu nykyisiin versioihin, mutta riippuvuuksia ei tunneta.",
        "Testaa sovittu kokonaisuus erillisessä ympäristössä ja kirjaa riippuvuudet sekä palauttaminen."
      ]
    ],
    "process": [
      [
        "Uusi palvelusivu rakennetaan aina alusta",
        "Rakenna sovitut mallit palveluille, projekteille ja yhteystiedoille."
      ],
      [
        "Kaikki ovat ylläpitäjiä",
        "Määritä tarkoitukseen sopivat roolit ja kokeile niitä tavallisilla päivityksillä."
      ],
      [
        "Teema tai lisäosa voi rikkoa sivupohjan",
        "Testaa sovittu kokonaisuus erillisessä ympäristössä ja kirjaa riippuvuudet sekä palauttaminen."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat muokattavat sivupohjat, käytännössä testatut toimitusroolit ja ohjeet tavallisiin päivityksiin."
      ],
      [
        "Kaikki ovat ylläpitäjiä",
        "Määritä tarkoitukseen sopivat roolit ja kokeile niitä tavallisilla päivityksillä."
      ],
      [
        "Teema tai lisäosa voi rikkoa sivupohjan",
        "Testaa sovittu kokonaisuus erillisessä ympäristössä ja kirjaa riippuvuudet sekä palauttaminen."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Uusi palvelusivu rakennetaan aina alusta",
      "Rakenna sovitut mallit palveluille, projekteille ja yhteystiedoille.",
      "Saat muokattavat sivupohjat, käytännössä testatut toimitusroolit ja ohjeet tavallisiin päivityksiin."
    ],
    "faq": [
      [
        "Teettekö omia WordPress-lohkoja?",
        "Tarpeen mukaan. Käytämme vakiolohkoja silloin, kun ne palvelevat tehtävää."
      ],
      [
        "Voiko vanhan teeman säilyttää?",
        "Arvioimme, tukeeko se uusia sivupohjia, sisältöjä ja rooleja."
      ],
      [
        "Miten tiimi oppii muokkaamaan sivustoa?",
        "Käymme tavalliset muokkaukset yhdessä läpi ja jätämme niistä ohjeet."
      ]
    ],
    "risk": "Käymme läpi ylläpitovalmiudet ja sen, mitkä osiot haluat pystyä muokkaamaan itse.",
    "related": [
      [
        "website-design",
        ""
      ],
      [
        "wordpress-care",
        ""
      ],
      [
        "wordpress-seo",
        ""
      ]
    ],
    "cta": "Suunnittele WordPress-sivustosi"
  },
  "websites-for-trades": {
    "title": "Kotisivut rakentajille ja remontoijille | MrSeo.tech",
    "description": "Rakennus- ja remonttiyrityksen sivusto omille työkohteille, palveluille ja tarjouspyynnöille. Testaamme yhteydenoton puhelimella.",
    "kicker": "RAKENNUS- JA REMONTTIALA",
    "hero": [
      "Kotisivut rakentajille ja remontoijille.",
      "Näytä aiemmat työt ja helpota tarjouksen pyytämistä."
    ],
    "lead": "Rakennus- ja remonttiyrityksen sivusto omille työkohteille, palveluille ja tarjouspyynnöille. Testaamme yhteydenoton puhelimella.",
    "intro": "Kun tarjouspyynnöstä puuttuu olennaisia tietoja",
    "introText": "Rakennamme sivut, joilta asiakas näkee työn tyypin, oikean toimialueen ja sen, mitä ensimmäistä tarjousta varten tarvitaan.",
    "problems": [
      [
        "Tarjouspyyntö ei koske sopivaa työtä",
        "Palvelukuvauksesta ei käy ilmi, millaisia urakoita yritys tekee.",
        "Näytä sovitut työtyypit, esimerkit ja todellinen toimialue omissa sivuosioissaan."
      ],
      [
        "Myyjä joutuu kyselemään puuttuvat tiedot",
        "Lomakkeessa on vain vapaa viestikenttä.",
        "Sovi, mitkä perustiedot tarvitaan työn luonteesta, kohteesta ja ajankohdasta."
      ],
      [
        "Kuvat eivät kerro työn sisältöä",
        "Galleria näyttää kohteet ilman kuvausta tehdystä työstä.",
        "Yhdistä omat hyväksytyt projektikuvat niitä kuvaaviin palveluihin."
      ]
    ],
    "process": [
      [
        "Tarjouspyyntö ei koske sopivaa työtä",
        "Näytä sovitut työtyypit, esimerkit ja todellinen toimialue omissa sivuosioissaan."
      ],
      [
        "Myyjä joutuu kyselemään puuttuvat tiedot",
        "Sovi, mitkä perustiedot tarvitaan työn luonteesta, kohteesta ja ajankohdasta."
      ],
      [
        "Kuvat eivät kerro työn sisältöä",
        "Yhdistä omat hyväksytyt projektikuvat niitä kuvaaviin palveluihin."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat muokattavat kohde- ja palvelusivut sekä testatun tarjouspyynnön, joka kerää työlle sovitut lähtötiedot."
      ],
      [
        "Myyjä joutuu kyselemään puuttuvat tiedot",
        "Sovi, mitkä perustiedot tarvitaan työn luonteesta, kohteesta ja ajankohdasta."
      ],
      [
        "Kuvat eivät kerro työn sisältöä",
        "Yhdistä omat hyväksytyt projektikuvat niitä kuvaaviin palveluihin."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Tarjouspyyntö ei koske sopivaa työtä",
      "Näytä sovitut työtyypit, esimerkit ja todellinen toimialue omissa sivuosioissaan.",
      "Saat muokattavat kohde- ja palvelusivut sekä testatun tarjouspyynnön, joka kerää työlle sovitut lähtötiedot."
    ],
    "faq": [
      [
        "Tarvitaanko jokaiselle kaupungille oma sivu?",
        "Todellinen toimialue kuvataan asiakkaan tarpeen mukaan. Erillinen sivu tarvitaan vain, jos sillä on oma hyödyllinen sisältö."
      ],
      [
        "Voimmeko lisätä omia kohteita myöhemmin?",
        "Kyllä. Rakennamme muokattavan pohjan kohteen kuvausta ja omia kuvia varten."
      ],
      [
        "Saako tarjouspyynnön tehdä puhelimella?",
        "Kyllä. Testaamme sovitun lomakkeen, puhelulinkin ja lähetyksen vahvistuksen."
      ]
    ],
    "risk": "Kohdekuvat, julkaisuun annetut luvat ja palvelualueet selvitämme yhdessä ennen julkaisua.",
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
        "local-google-ads",
        ""
      ]
    ],
    "cta": "Suunnittele rakennusyrityksesi kotisivut"
  },
  "custom-software": {
    "title": "Räätälöity ohjelmistokehitys | MrSeo.tech",
    "description": "Räätälöity ohjelmisto sisäisiin prosesseihin, joissa tarvitaan omia sääntöjä tai käyttöoikeuksia. Sovimme ensimmäisen toimituksen, jonka tiimisi voi testata.",
    "kicker": "SISÄISET JÄRJESTELMÄT",
    "hero": [
      "Ohjelmisto omiin tarpeisiin.",
      "Tee sisäisestä työstä helpommin hallittavaa."
    ],
    "lead": "Räätälöity ohjelmisto sisäisiin prosesseihin, joissa tarvitaan omia sääntöjä tai käyttöoikeuksia. Sovimme ensimmäisen toimituksen, jonka tiimisi voi testata.",
    "intro": "Kun tärkeä työvaihe on hajautunut taulukoihin ja järjestelmiin",
    "introText": "Selvitämme, kuka omistaa kunkin tiedon ja miten työ etenee poikkeuksissa. Kehitys aloitetaan yhdestä todellisesta tehtävästä.",
    "problems": [
      [
        "Vastuuhenkilö ei näy muille",
        "Työ siirtyy henkilöltä toiselle sähköpostilla ilman yhteistä tilaa.",
        "Määritä työvaiheiden omistajat, sallitut siirtymät ja hyväksynnät."
      ],
      [
        "Sama tieto elää eri versioina",
        "Taulukon muutokset eivät aina päivity muihin työkaluihin.",
        "Päätä tiedon ensisijainen lähde ja miten muut järjestelmät lukevat sitä."
      ],
      [
        "Ylläpito jää muutaman henkilön varaan",
        "Sääntöjä, riippuvuuksia ja käyttöoikeuksia ei ole kirjattu.",
        "Dokumentoi toiminta, käyttöoikeudet ja tärkeimmät testit osana luovutusta."
      ]
    ],
    "process": [
      [
        "Vastuuhenkilö ei näy muille",
        "Määritä työvaiheiden omistajat, sallitut siirtymät ja hyväksynnät."
      ],
      [
        "Sama tieto elää eri versioina",
        "Päätä tiedon ensisijainen lähde ja miten muut järjestelmät lukevat sitä."
      ],
      [
        "Ylläpito jää muutaman henkilön varaan",
        "Dokumentoi toiminta, käyttöoikeudet ja tärkeimmät testit osana luovutusta."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat yhden toimivan sisäisen työnkulun, testatut roolit ja ohjeet järjestelmän ylläpitoon."
      ],
      [
        "Sama tieto elää eri versioina",
        "Päätä tiedon ensisijainen lähde ja miten muut järjestelmät lukevat sitä."
      ],
      [
        "Ylläpito jää muutaman henkilön varaan",
        "Dokumentoi toiminta, käyttöoikeudet ja tärkeimmät testit osana luovutusta."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Vastuuhenkilö ei näy muille",
      "Määritä työvaiheiden omistajat, sallitut siirtymät ja hyväksynnät.",
      "Saat yhden toimivan sisäisen työnkulun, testatut roolit ja ohjeet järjestelmän ylläpitoon."
    ],
    "faq": [
      [
        "Milloin valmis työkalu kannattaa valita?",
        "Kun se kattaa tärkeät työnkulut ja oikeudet ilman laajaa käsityötä, valmis ratkaisu voi riittää."
      ],
      [
        "Voimmeko aloittaa yhdestä tehtävästä?",
        "Kyllä. Valitsemme käyttäjät, työn alun ja lopun sekä poikkeukset, jotka pitää testata."
      ],
      [
        "Voiko ratkaisusta tehdä myös asiakasnäkymän?",
        "Sovimme, mitkä tiedot kuuluvat sisäiseen työkaluun ja mitkä voidaan näyttää erillisessä asiakasportaalissa."
      ]
    ],
    "risk": "Rajaamme ensimmäiseen toimitukseen ne työvaiheet, joihin omasta ohjelmistosta on hyötyä.",
    "related": [
      [
        "web-applications",
        ""
      ],
      [
        "api-integrations",
        ""
      ],
      [
        "crm-development",
        ""
      ]
    ],
    "cta": "Kuvaa ohjelmiston tarve"
  },
  "web-applications": {
    "title": "Verkkosovellusten kehitys | MrSeo.tech",
    "description": "Saat verkkosovelluksen tai prototyypin, jossa sovitut tehtävät voidaan testata selaimessa. Rajataan ensimmäinen versio tärkeimpään käyttäjäpolkuun.",
    "kicker": "VERKKOSOVELLUKSET",
    "hero": [
      "Verkkosovellus yritykselle.",
      "Kokeile työtehtävää suoraan selaimessa."
    ],
    "lead": "Saat verkkosovelluksen tai prototyypin, jossa sovitut tehtävät voidaan testata selaimessa. Rajataan ensimmäinen versio tärkeimpään käyttäjäpolkuun.",
    "intro": "Kun selainpalvelussa pitää pystyä tekemään enemmän kuin lukemaan",
    "introText": "Kuvaamme käyttäjän tehtävän alusta valmiiseen tulokseen. Käymme läpi oikeudet, laitteet ja mahdolliset virheet ennen kehitystä.",
    "problems": [
      [
        "Ensimmäisen version laajuus kasvaa",
        "Useita käyttäjärooleja ja ominaisuuksia suunnitellaan ennen ensimmäistä käyttäjätestiä.",
        "Valitse yksi käyttäjäryhmä ja tehtävä, joka voidaan tehdä alusta loppuun."
      ],
      [
        "Käyttäjä ei tiedä, tallentuiko tieto",
        "Verkkoyhteyden katkeaminen tai virhe voi jäädä epäselväksi.",
        "Testaa onnistunut, keskeytynyt ja hylätty toiminto ja näytä selkeä palaute."
      ],
      [
        "Sovellus toimii vain tietokoneella",
        "Pienellä näytöllä tärkeät valinnat tai napit on vaikea löytää.",
        "Kokeile sovittuja polkuja puhelimella ja näppäimistöllä."
      ]
    ],
    "process": [
      [
        "Ensimmäisen version laajuus kasvaa",
        "Valitse yksi käyttäjäryhmä ja tehtävä, joka voidaan tehdä alusta loppuun."
      ],
      [
        "Käyttäjä ei tiedä, tallentuiko tieto",
        "Testaa onnistunut, keskeytynyt ja hylätty toiminto ja näytä selkeä palaute."
      ],
      [
        "Sovellus toimii vain tietokoneella",
        "Kokeile sovittuja polkuja puhelimella ja näppäimistöllä."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat selaimessa testatun käyttäjäpolun, tiedon rajoituksista ja dokumentoidut seuraavat vaiheet."
      ],
      [
        "Käyttäjä ei tiedä, tallentuiko tieto",
        "Testaa onnistunut, keskeytynyt ja hylätty toiminto ja näytä selkeä palaute."
      ],
      [
        "Sovellus toimii vain tietokoneella",
        "Kokeile sovittuja polkuja puhelimella ja näppäimistöllä."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Ensimmäisen version laajuus kasvaa",
      "Valitse yksi käyttäjäryhmä ja tehtävä, joka voidaan tehdä alusta loppuun.",
      "Saat selaimessa testatun käyttäjäpolun, tiedon rajoituksista ja dokumentoidut seuraavat vaiheet."
    ],
    "faq": [
      [
        "Voimmeko aloittaa prototyypistä?",
        "Kyllä. Sovimme kysymyksen, johon prototyypin käyttäjätestin täytyy vastata."
      ],
      [
        "Voiko sovellus käyttää nykyisen järjestelmän tietoja?",
        "Kun oikeudet ja rajapinta ovat tiedossa, voimme testata sovitun tiedonsiirron."
      ],
      [
        "Milloin ensimmäinen vaihe voidaan hyväksyä?",
        "Kun sovitut käyttäjät pystyvät tekemään tärkeimmät tehtävät ja tulokset on kirjattu."
      ]
    ],
    "risk": "Sovimme ensimmäisen version roolit ja ne tilanteet, joissa käyttäjä tarvitsee apua.",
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
        "api-integrations",
        ""
      ]
    ],
    "cta": "Keskustele verkkosovelluksesta"
  },
  "business-automation": {
    "title": "Työnkulkujen automatisointi | MrSeo.tech",
    "description": "Automatisoi ilmoitukset, tiedonsiirrot ja hyväksynnät. Testaamme toistot, virhetilanteet ja vastuuhenkilön toiminnan ennen luovutusta.",
    "kicker": "LIIKETOIMINNAN AUTOMAATIO",
    "hero": [
      "Työnkulkujen automatisointi.",
      "Siirrä toistuvat vaiheet järjestelmien hoidettaviksi."
    ],
    "lead": "Automatisoi ilmoitukset, tiedonsiirrot ja hyväksynnät. Testaamme toistot, virhetilanteet ja vastuuhenkilön toiminnan ennen luovutusta.",
    "intro": "Kun sama tieto kopioidaan joka viikko käsin",
    "introText": "Kartoitamme toimistotyön työnkulun alun, säännöt ja poikkeukset. Sovimme, milloin työ vaatii ihmisen tarkistuksen.",
    "problems": [
      [
        "Sama tilaus kirjataan moneen paikkaan",
        "Tiedot viedään järjestelmästä toiseen käsin tai toisto käynnistyy kahdesti.",
        "Sovi tiedon lähde, käynnistysehto ja tunniste, jolla toisto huomataan."
      ],
      [
        "Virhe havaitaan vasta viikkoja myöhemmin",
        "Puuttuva tieto pysäyttää työn, mutta kukaan ei saa ilmoitusta.",
        "Lisää virheloki ja ilmoitus henkilölle, joka voi ratkaista tilanteen."
      ],
      [
        "Hyväksyntä jää odottamaan",
        "Sopiva vastuuhenkilö ei näe, milloin asia on hänen vuorollaan.",
        "Määritä hyväksyjä, muistutus ja sääntö prosessin jatkamiselle."
      ]
    ],
    "process": [
      [
        "Sama tilaus kirjataan moneen paikkaan",
        "Sovi tiedon lähde, käynnistysehto ja tunniste, jolla toisto huomataan."
      ],
      [
        "Virhe havaitaan vasta viikkoja myöhemmin",
        "Lisää virheloki ja ilmoitus henkilölle, joka voi ratkaista tilanteen."
      ],
      [
        "Hyväksyntä jää odottamaan",
        "Määritä hyväksyjä, muistutus ja sääntö prosessin jatkamiselle."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat toimivan työnkulun ja testit tavallisille tapauksille, poikkeuksille ja toistolle."
      ],
      [
        "Virhe havaitaan vasta viikkoja myöhemmin",
        "Lisää virheloki ja ilmoitus henkilölle, joka voi ratkaista tilanteen."
      ],
      [
        "Hyväksyntä jää odottamaan",
        "Määritä hyväksyjä, muistutus ja sääntö prosessin jatkamiselle."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Sama tilaus kirjataan moneen paikkaan",
      "Sovi tiedon lähde, käynnistysehto ja tunniste, jolla toisto huomataan.",
      "Saat toimivan työnkulun ja testit tavallisille tapauksille, poikkeuksille ja toistolle."
    ],
    "faq": [
      [
        "Tarvitaanko toimintoon tekoälyä?",
        "Kiinteät päätössäännöt voidaan usein toteuttaa suoraan. Tekoäly arvioidaan erikseen, jos työ vaatii tulkintaa."
      ],
      [
        "Voimmeko automatisoida yhden vaiheen?",
        "Kyllä. Valitsemme rajatun tehtävän, jonka normaalit tilanteet ja poikkeukset tunnette."
      ],
      [
        "Mitä käyttökatkossa tapahtuu?",
        "Sovimme lokituksen, ilmoituksen ja turvallisen tavan yrittää epäonnistunutta vaihetta uudelleen."
      ]
    ],
    "risk": "Sovimme, mistä tieto tulee ja kuka käsittelee tapaukset, jotka vaativat päätöksen.",
    "related": [
      [
        "api-integrations",
        ""
      ],
      [
        "ai-agents",
        ""
      ],
      [
        "custom-software",
        ""
      ]
    ],
    "cta": "Kuvaa automatisoitava työvaihe"
  },
  "ai-agents": {
    "title": "Tekoälyagentit yrityksille | MrSeo.tech",
    "description": "Toteutamme rajattuja tekoälyagentteja yrityksen työnkulkuihin. Arvioimme tietolähteet, testitapaukset, käyttöoikeudet ja ihmisen hyväksynnän.",
    "kicker": "TEKOÄLYAGENTIT",
    "hero": [
      "Tekoälyagentit yrityksille.",
      "Rajaa tehtävä ja jätä hyväksyntä ihmiselle."
    ],
    "lead": "Toteutamme rajattuja tekoälyagentteja yrityksen työnkulkuihin. Arvioimme tietolähteet, testitapaukset, käyttöoikeudet ja ihmisen hyväksynnän.",
    "intro": "Kun toistuva työ vaatii tekstin tulkitsemista",
    "introText": "Sovimme, mitä agentti saa lukea tai tehdä, ja valitsemme tilanteet, joissa työntekijä tarkistaa vastauksen.",
    "problems": [
      [
        "Vapaamuotoinen teksti ei sovi kiinteään sääntöön",
        "Sama asia voidaan kertoa viestissä tai asiakirjassa eri tavoilla.",
        "Kerää edustavat esimerkit ja määritä, milloin käsittely siirretään ihmiselle."
      ],
      [
        "Yhteinen tunnus antaa liian suuren pääsyn",
        "Agentille voi avautua tietoja tai toimintoja, joita tehtävässä ei tarvita.",
        "Rajaa tietolähteet ja työkalut ja vaadi hyväksyntä ennen sovittuja toimia."
      ],
      [
        "Vastaus voi näyttää varmalta puutteista huolimatta",
        "Mallin tuottama teksti ei itsessään kerro, mitä lähteistä löytyi.",
        "Kirjaa käytetty lähde ja testaa tavalliset, epäselvät ja puutteelliset tapaukset."
      ]
    ],
    "process": [
      [
        "Vapaamuotoinen teksti ei sovi kiinteään sääntöön",
        "Kerää edustavat esimerkit ja määritä, milloin käsittely siirretään ihmiselle."
      ],
      [
        "Yhteinen tunnus antaa liian suuren pääsyn",
        "Rajaa tietolähteet ja työkalut ja vaadi hyväksyntä ennen sovittuja toimia."
      ],
      [
        "Vastaus voi näyttää varmalta puutteista huolimatta",
        "Kirjaa käytetty lähde ja testaa tavalliset, epäselvät ja puutteelliset tapaukset."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat rajatun pilotin, testitulokset ja dokumentoidut käyttö- ja hyväksymisrajat."
      ],
      [
        "Yhteinen tunnus antaa liian suuren pääsyn",
        "Rajaa tietolähteet ja työkalut ja vaadi hyväksyntä ennen sovittuja toimia."
      ],
      [
        "Vastaus voi näyttää varmalta puutteista huolimatta",
        "Kirjaa käytetty lähde ja testaa tavalliset, epäselvät ja puutteelliset tapaukset."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Vapaamuotoinen teksti ei sovi kiinteään sääntöön",
      "Kerää edustavat esimerkit ja määritä, milloin käsittely siirretään ihmiselle.",
      "Saat rajatun pilotin, testitulokset ja dokumentoidut käyttö- ja hyväksymisrajat."
    ],
    "faq": [
      [
        "Saako agentti lähettää viestejä?",
        "Sovimme, minkä toiminnon agentti voi tehdä ja missä vaaditaan aina ihmisen hyväksyntä."
      ],
      [
        "Miten luottamuksellista tietoa käsitellään?",
        "Arvioimme tiedot, käyttöoikeudet ja toimittajan ehdot ennen tietojen käsittelyä."
      ],
      [
        "Miten pilotti hyväksytään?",
        "Käydään läpi sovitut esimerkit, virheet ja ihmisen arvioitaviksi jääneet tapaukset."
      ]
    ],
    "risk": "Hyväksymisrajat ja käyttöoikeudet tarkistetaan ennen yhteyksiä yrityksen työkaluihin.",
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
        "custom-software",
        ""
      ]
    ],
    "cta": "Rajaa tekoälyagentin tehtävä"
  },
  "crm-development": {
    "title": "CRM-järjestelmä myynnin tueksi | MrSeo.tech",
    "description": "Saat CRM-ratkaisun, joka tukee sovittuja myyntivaiheita, asiakastietoja ja seuraavia tehtäviä. Testaamme käytännön myyntipolut tiimisi kanssa.",
    "kicker": "CRM-KEHITYS",
    "hero": [
      "CRM-järjestelmä myynnin tueksi.",
      "Anna jokaiselle yhteydenotolle vastuuhenkilö."
    ],
    "lead": "Saat CRM-ratkaisun, joka tukee sovittuja myyntivaiheita, asiakastietoja ja seuraavia tehtäviä. Testaamme käytännön myyntipolut tiimisi kanssa.",
    "intro": "Kun asiakas ja tarjous löytyvät eri paikoista",
    "introText": "Kartoitamme myynnin ketjun ensimmäisestä yhteydenotosta sovittuun seurantaan ja sitä käyttävät henkilöt.",
    "problems": [
      [
        "Yhteydenotto jää yhteiseen postilaatikkoon",
        "Kukaan ei tiedä, kenen pitäisi toimia tai mihin mennessä.",
        "Määritä omistaja, seuraava tehtävä ja ilmoitus viivästyneistä asioista."
      ],
      [
        "Samalle asiakkaalle syntyy monta tietuetta",
        "Tietoa tuodaan lomakkeelta, taulukoista ja vanhasta järjestelmästä eri muodoissa.",
        "Sovi yhteiset kentät ja kaksoiskappaleiden käsittely ja tee koetuonti."
      ],
      [
        "Kaikilla on liian laajat oikeudet",
        "Myyjät näkevät tarpeettomia tietoja muiden tiimien asiakkaista.",
        "Määritä eri roolit ja varmista käyttöoikeudet erillisillä testikäyttäjillä."
      ]
    ],
    "process": [
      [
        "Yhteydenotto jää yhteiseen postilaatikkoon",
        "Määritä omistaja, seuraava tehtävä ja ilmoitus viivästyneistä asioista."
      ],
      [
        "Samalle asiakkaalle syntyy monta tietuetta",
        "Sovi yhteiset kentät ja kaksoiskappaleiden käsittely ja tee koetuonti."
      ],
      [
        "Kaikilla on liian laajat oikeudet",
        "Määritä eri roolit ja varmista käyttöoikeudet erillisillä testikäyttäjillä."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat testatut myyntivaiheet ja roolit sekä esimerkit asiakastietojen tuonnista ja seurannasta."
      ],
      [
        "Samalle asiakkaalle syntyy monta tietuetta",
        "Sovi yhteiset kentät ja kaksoiskappaleiden käsittely ja tee koetuonti."
      ],
      [
        "Kaikilla on liian laajat oikeudet",
        "Määritä eri roolit ja varmista käyttöoikeudet erillisillä testikäyttäjillä."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Yhteydenotto jää yhteiseen postilaatikkoon",
      "Määritä omistaja, seuraava tehtävä ja ilmoitus viivästyneistä asioista.",
      "Saat testatut myyntivaiheet ja roolit sekä esimerkit asiakastietojen tuonnista ja seurannasta."
    ],
    "faq": [
      [
        "Tarvitsemmeko kokonaan uuden CRM:n?",
        "Jos valmis järjestelmä kattaa myynnin vaiheet ja tarvittavat yhteydet, sen mukauttaminen voi riittää."
      ],
      [
        "Voiko vanhat asiakastiedot siirtää?",
        "Arvioimme viennin, kentät, oikeudet ja tietojen laadun ennen siirtopäätöstä."
      ],
      [
        "Mitä tiimi voi tarkistaa etukäteen?",
        "Käymme läpi esimerkkimyynnin yhteydenotosta tarjoukseen ja sovittuun jatkotehtävään."
      ]
    ],
    "risk": "Tarkistamme, miten nykyiset tiedot voidaan tuoda ja kenen käyttöön ne kuuluvat.",
    "related": [
      [
        "custom-software",
        ""
      ],
      [
        "client-portals",
        ""
      ],
      [
        "api-integrations",
        ""
      ]
    ],
    "cta": "Kuvaa myynnin työnkulku"
  },
  "client-portals": {
    "title": "Asiakasportaali yritysasiakkaille | MrSeo.tech",
    "description": "Toteutamme B2B-asiakasportaalin sovituille asiakirjoille, tilaustiedoille ja palveluille. Testaamme erikseen eri asiakkaiden näkyvyyden.",
    "kicker": "ASIAKASPORTAALIT",
    "hero": [
      "Portaali yritysasiakkaille.",
      "Näytä omat tilaukset ja asiakirjat kirjautumisen takana."
    ],
    "lead": "Toteutamme B2B-asiakasportaalin sovituille asiakirjoille, tilaustiedoille ja palveluille. Testaamme erikseen eri asiakkaiden näkyvyyden.",
    "intro": "Kun asiakkaat kysyvät samat tiedot asiakaspalvelusta",
    "introText": "Selvitämme, mitä asiakas voi itse tarkistaa, mistä tieto tulee ja kenen pitää saada muuttaa sitä.",
    "problems": [
      [
        "Tilauksen tila on vain tukitiimin tiedossa",
        "Asiakas joutuu soittamaan tai lähettämään sähköpostin tavallisesta tilauksesta.",
        "Valitse asiakkaalle hyödylliset tilat ja määritä, mistä ne haetaan."
      ],
      [
        "Asiakirjat hukkuvat viesteihin",
        "Samasta asiasta voi olla monta liitettä, eikä uusinta ole helppo löytää.",
        "Järjestä sovitut asiakirjat asiakaskohtaisesti ja kokeile niiden käyttöä eri rooleilla."
      ],
      [
        "Portaalin kopio jää vanhaksi",
        "Lähdejärjestelmän muutos ei saavuta portaalia samaan aikaan.",
        "Sovi synkronointi, virheen käsittely ja tapa osoittaa viimeisin päivitysaika."
      ]
    ],
    "process": [
      [
        "Tilauksen tila on vain tukitiimin tiedossa",
        "Valitse asiakkaalle hyödylliset tilat ja määritä, mistä ne haetaan."
      ],
      [
        "Asiakirjat hukkuvat viesteihin",
        "Järjestä sovitut asiakirjat asiakaskohtaisesti ja kokeile niiden käyttöä eri rooleilla."
      ],
      [
        "Portaalin kopio jää vanhaksi",
        "Sovi synkronointi, virheen käsittely ja tapa osoittaa viimeisin päivitysaika."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat toimivan portaalin, testatut asiakaspolut ja dokumentoidut käyttöoikeustarkistukset."
      ],
      [
        "Asiakirjat hukkuvat viesteihin",
        "Järjestä sovitut asiakirjat asiakaskohtaisesti ja kokeile niiden käyttöä eri rooleilla."
      ],
      [
        "Portaalin kopio jää vanhaksi",
        "Sovi synkronointi, virheen käsittely ja tapa osoittaa viimeisin päivitysaika."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Tilauksen tila on vain tukitiimin tiedossa",
      "Valitse asiakkaalle hyödylliset tilat ja määritä, mistä ne haetaan.",
      "Saat toimivan portaalin, testatut asiakaspolut ja dokumentoidut käyttöoikeustarkistukset."
    ],
    "faq": [
      [
        "Voiko yrityksellä olla monta käyttäjää?",
        "Kyllä. Sovimme rooleista ja siitä, kuka voi lisätä tai poistaa käyttäjän."
      ],
      [
        "Voiko portaali lukea tilausjärjestelmäämme?",
        "Arvioimme ensin käyttöoikeuden, tietorakenteen ja toimittajan ehdot."
      ],
      [
        "Miten asiakastietojen erottelu tarkistetaan?",
        "Kokeilemme tavalliset toimet ja myös toisen testiasiakkaan tietoihin pääsyn, jonka täytyy estyä."
      ]
    ],
    "risk": "Ennen toteutusta määritämme, mihin tietoihin kukin asiakas saa pääsyn.",
    "related": [
      [
        "api-integrations",
        ""
      ],
      [
        "web-applications",
        ""
      ],
      [
        "crm-development",
        ""
      ]
    ],
    "cta": "Suunnittele asiakasportaalisi"
  },
  "ga4-conversions": {
    "title": "GA4 ja konversioseurannan asennus | MrSeo.tech",
    "description": "Asennamme GA4:n ja Google Tag Managerin sovituille tapahtumille. Testaamme ostot, lomakkeet, tunnisteet ja evästesuostumuksen vaikutuksen.",
    "kicker": "GA4 JA TAG MANAGER",
    "hero": [
      "GA4 ja konversioseuranta.",
      "Mittaa vahvistetut ostot ja yhteydenotot."
    ],
    "lead": "Asennamme GA4:n ja Google Tag Managerin sovituille tapahtumille. Testaamme ostot, lomakkeet, tunnisteet ja evästesuostumuksen vaikutuksen.",
    "intro": "Kun mainostili näyttää eri ostomäärän kuin kauppa",
    "introText": "Määritämme, mitä todella halutaan mitata, ja testaamme, mitä selain lähettää onnistuneessa ja epäonnistuneessa tilanteessa.",
    "problems": [
      [
        "Nappi lasketaan yhteydenotoksi",
        "Tunniste voi laueta, vaikka lomakkeen lähetys epäonnistuisi.",
        "Mittaa vahvistettu lähetys ja kokeile myös, että hylätystä lomakkeesta ei synny tapahtumaa."
      ],
      [
        "Sama tilaus kirjautuu uudelleen",
        "Kuitin uudelleenlataus tai kaksi tunnistetta voi lähettää saman oston.",
        "Varmista testiostolla tilausnumero, valuutta ja arvo sekä ostojen laskutapa."
      ],
      [
        "Suostumuksen valinta ei vaikuta tunnisteisiin",
        "Tunnisteiden ja suostumustyökalun välinen määritys voi puuttua.",
        "Testaa hyväksyntä, hylkäys ja valinnan muuttaminen ja dokumentoi liikenne."
      ]
    ],
    "process": [
      [
        "Nappi lasketaan yhteydenotoksi",
        "Mittaa vahvistettu lähetys ja kokeile myös, että hylätystä lomakkeesta ei synny tapahtumaa."
      ],
      [
        "Sama tilaus kirjautuu uudelleen",
        "Varmista testiostolla tilausnumero, valuutta ja arvo sekä ostojen laskutapa."
      ],
      [
        "Suostumuksen valinta ei vaikuta tunnisteisiin",
        "Testaa hyväksyntä, hylkäys ja valinnan muuttaminen ja dokumentoi liikenne."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat testatun mittauksen ja suunnitelman, jolla tiimi voi varmistaa seurannan myös seuraavan sivustopäivityksen jälkeen."
      ],
      [
        "Sama tilaus kirjautuu uudelleen",
        "Varmista testiostolla tilausnumero, valuutta ja arvo sekä ostojen laskutapa."
      ],
      [
        "Suostumuksen valinta ei vaikuta tunnisteisiin",
        "Testaa hyväksyntä, hylkäys ja valinnan muuttaminen ja dokumentoi liikenne."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Nappi lasketaan yhteydenotoksi",
      "Mittaa vahvistettu lähetys ja kokeile myös, että hylätystä lomakkeesta ei synny tapahtumaa.",
      "Saat testatun mittauksen ja suunnitelman, jolla tiimi voi varmistaa seurannan myös seuraavan sivustopäivityksen jälkeen."
    ],
    "faq": [
      [
        "Pysyvätkö GA4 ja Tag Manager meidän hallinnassamme?",
        "Kyllä. Työ tehdään yrityksesi tileillä sovituilla oikeuksilla."
      ],
      [
        "Voimmeko verrata tietoja tilausjärjestelmään?",
        "Kyllä, jos käytettävissä on hyväksytty testitilaus tai tarvittava aineisto."
      ],
      [
        "Mitä dokumentaatioon sisältyy?",
        "Tapahtumat, niiden laukaisuehdot, tärkeät kentät ja esimerkit tehdyistä testeistä."
      ]
    ],
    "risk": "Käyttöönotossa testataan tapahtumat ja suostumusvalinnat eri ostotilanteissa.",
    "related": [
      [
        "analytics",
        ""
      ],
      [
        "business-dashboards",
        ""
      ],
      [
        "google-ads",
        ""
      ]
    ],
    "cta": "Käy konversioseuranta läpi"
  },
  "seo-relaunch": {
    "title": "Hakukoneoptimointi sivustouudistuksessa | MrSeo.tech",
    "description": "Saat SEO-tuen sivustosiirtoon. Kartoitamme osoitteet, testaamme uudelleenohjaukset ja tarkistamme sivustokartan ja indeksointisäännöt.",
    "kicker": "SEO SIVUSTOSIIRROSSA",
    "hero": [
      "SEO sivuston uudistuksessa.",
      "Sovi vanhojen osoitteiden uudet kohteet."
    ],
    "lead": "Saat SEO-tuen sivustosiirtoon. Kartoitamme osoitteet, testaamme uudelleenohjaukset ja tarkistamme sivustokartan ja indeksointisäännöt.",
    "intro": "Kun sivuston osoitteet tai alusta vaihtuvat",
    "introText": "Kokoamme tärkeät nykyiset osoitteet ja päätämme, minne ne kuuluvat uudessa rakenteessa. Sovimme testit ennen julkaisua ja sen jälkeen.",
    "problems": [
      [
        "Palvelusivu muuttaa osoitetta",
        "Aiemmat hakutulokset ja ulkopuoliset linkit voivat ohjata vanhaan paikkaan.",
        "Laadi osoitekartta ja tarkista, että vanha osoite vie sisällöltään vastaavalle sivulle."
      ],
      [
        "Testiympäristön sääntö siirtyy julkaisuun",
        "Kopioitu sääntö voi estää hakukonetta käsittelemästä uutta sivua.",
        "Tarkista indeksointi, ensisijaiset osoitteet ja sivustokartta ennen vaihtoa ja sen jälkeen."
      ],
      [
        "Jälkiseurannalla ei ole omistajaa",
        "Kukaan ei tarkista vanhojen osoitteiden virheitä tai poikkeamia julkaisun jälkeen.",
        "Sovi vastuuhenkilö, tarkistettavat osoitteet ja seurantajakso."
      ]
    ],
    "process": [
      [
        "Palvelusivu muuttaa osoitetta",
        "Laadi osoitekartta ja tarkista, että vanha osoite vie sisällöltään vastaavalle sivulle."
      ],
      [
        "Testiympäristön sääntö siirtyy julkaisuun",
        "Tarkista indeksointi, ensisijaiset osoitteet ja sivustokartta ennen vaihtoa ja sen jälkeen."
      ],
      [
        "Jälkiseurannalla ei ole omistajaa",
        "Sovi vastuuhenkilö, tarkistettavat osoitteet ja seurantajakso."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat osoitekartan, dokumentoidut julkaisun tarkistukset ja seurantalistan tärkeimmille muutoksille."
      ],
      [
        "Testiympäristön sääntö siirtyy julkaisuun",
        "Tarkista indeksointi, ensisijaiset osoitteet ja sivustokartta ennen vaihtoa ja sen jälkeen."
      ],
      [
        "Jälkiseurannalla ei ole omistajaa",
        "Sovi vastuuhenkilö, tarkistettavat osoitteet ja seurantajakso."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Palvelusivu muuttaa osoitetta",
      "Laadi osoitekartta ja tarkista, että vanha osoite vie sisällöltään vastaavalle sivulle.",
      "Saat osoitekartan, dokumentoidut julkaisun tarkistukset ja seurantalistan tärkeimmille muutoksille."
    ],
    "faq": [
      [
        "Milloin työ kannattaa aloittaa?",
        "Kun uutta rakennetta suunnitellaan. Näin tärkeisiin osoitteisiin ja niiden ohjauksiin voi vaikuttaa ennen julkaisua."
      ],
      [
        "Voitteko auttaa siirron jo tapahduttua?",
        "Kyllä. Vertaamme saatavilla olevia vanhoja ja uusia osoitteita ja priorisoimme korjaukset."
      ],
      [
        "Kuuluuko tuotteiden siirtäminen samaan työhön?",
        "Verkkokaupan tuotetiedot ja tilaukset sisältyvät erikseen sovittavaan kaupan siirtoon."
      ]
    ],
    "risk": "Tarvitsemme osoitelistauksen ja julkaisuaikataulun ajoissa, jotta ohjaukset ehditään tarkistaa.",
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
    "cta": "Suunnittele sivustouudistuksen SEO"
  },
  "business-dashboards": {
    "title": "Markkinoinnin raportit ja dashboardit | MrSeo.tech",
    "description": "Rakennamme markkinoinnin dashboardin sovituista lähteistä, kuten GA4:stä, Google Adsista ja Search Consolesta. Tarkistamme laskennan ja käyttöoikeudet.",
    "kicker": "MARKKINOINNIN RAPORTOINTI",
    "hero": [
      "Markkinoinnin raportit ja dashboardit.",
      "Yhdistä luvut, joiden perusteella päätetään."
    ],
    "lead": "Rakennamme markkinoinnin dashboardin sovituista lähteistä, kuten GA4:stä, Google Adsista ja Search Consolesta. Tarkistamme laskennan ja käyttöoikeudet.",
    "intro": "Kun raportointiin kuluu enemmän aikaa kuin päätöksiin",
    "introText": "Määrittelemme, mitä kukin luku tarkoittaa, mistä se tulee ja mitä raportissa pitää näkyä, jos tieto viivästyy.",
    "problems": [
      [
        "Sama mittari tarkoittaa eri asioita",
        "Myynti ja markkinointi laskevat yhteydenotot eri aikajaksoilla tai ehdoilla.",
        "Kirjaa kullekin mittarille lähde, suodatin ja laskutapa."
      ],
      [
        "Luvut kopioidaan käsin",
        "Toistuva kopiointi synnyttää poikkeamia ja hämärtää päivitysajan.",
        "Kytke hyväksytyt lähteet ja tee päivitysajan ja mahdollisten virheiden tarkistus näkyväksi."
      ],
      [
        "Raportista ei näe syytä muutokseen",
        "Yhden näkymän luvut eivät kerro, mistä eroa kannattaa etsiä.",
        "Tee yhteenveto ja tarkempi näkymä, jossa sovittuja lähteitä voi vertailla."
      ]
    ],
    "process": [
      [
        "Sama mittari tarkoittaa eri asioita",
        "Kirjaa kullekin mittarille lähde, suodatin ja laskutapa."
      ],
      [
        "Luvut kopioidaan käsin",
        "Kytke hyväksytyt lähteet ja tee päivitysajan ja mahdollisten virheiden tarkistus näkyväksi."
      ],
      [
        "Raportista ei näe syytä muutokseen",
        "Tee yhteenveto ja tarkempi näkymä, jossa sovittuja lähteitä voi vertailla."
      ]
    ],
    "outcomes": [
      [
        "Mitä saat",
        "Saat jaettavan raportin, dokumentoidut mittarit ja ohjeet tietojen, käyttöoikeuksien ja päivitysten tarkistamiseen."
      ],
      [
        "Luvut kopioidaan käsin",
        "Kytke hyväksytyt lähteet ja tee päivitysajan ja mahdollisten virheiden tarkistus näkyväksi."
      ],
      [
        "Raportista ei näe syytä muutokseen",
        "Tee yhteenveto ja tarkempi näkymä, jossa sovittuja lähteitä voi vertailla."
      ]
    ],
    "example": [
      "Esimerkki työstä",
      "Sama mittari tarkoittaa eri asioita",
      "Kirjaa kullekin mittarille lähde, suodatin ja laskutapa.",
      "Saat jaettavan raportin, dokumentoidut mittarit ja ohjeet tietojen, käyttöoikeuksien ja päivitysten tarkistamiseen."
    ],
    "faq": [
      [
        "Voiko raportin tehdä Looker Studiossa?",
        "Kyllä, jos tietolähteet ja jakamisen ehdot sopivat siihen. Sovimme työkalun ennen toteutusta."
      ],
      [
        "Miten tarkistamme, että luvut ovat oikein?",
        "Valitsemme tarkistusjakson ja vertaamme sovittuja mittareita alkuperäisiin lähteisiin."
      ],
      [
        "Kuuluuko seurantakoodin asennus tähän?",
        "Tarvittavat muutokset mitattaviin tapahtumiin voidaan sopia erillisenä GA4-työnä."
      ]
    ],
    "risk": "Sovimme mittareiden laskennan, tietolähteet ja päivitysrytmin ennen raportin rakentamista.",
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
        "business-automation",
        ""
      ]
    ],
    "cta": "Suunnittele raporttinäkymäsi"
  }
}
MRSEO_FI_MARKET
 ,true,512,JSON_THROW_ON_ERROR);
}
