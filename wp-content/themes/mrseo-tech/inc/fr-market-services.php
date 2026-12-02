<?php
if(!defined('ABSPATH'))exit;

/** Market-specific French service briefs. */
function mrseo_fr_market_services(){
 static $services=null;
 return $services??=json_decode(<<<'MRSEO_FR_MARKET'
{
  "seo": {
    "title": "Agence SEO et référencement naturel | MrSeo.tech",
    "description": "Nous relions vos pages aux recherches de vos prospects et corrigeons les obstacles à leur visibilité. Le suivi porte sur les demandes et les ventes observables.",
    "kicker": "Agence SEO et référencement naturel",
    "hero": [
      "Agence SEO pour entreprises.",
      "Attirez des clients qui cherchent vos services."
    ],
    "lead": "Nous relions vos pages aux recherches de vos prospects et corrigeons les obstacles à leur visibilité. Le suivi porte sur les demandes et les ventes observables.",
    "intro": "Des pages se concurrencent",
    "introText": "Vous savez quelles pages retravailler, dans quel ordre et avec quels indicateurs de suivi.",
    "problems": [
      [
        "Des pages se concurrencent",
        "Deux pages répondent aux mêmes requêtes.",
        "Nous attribuons un rôle à chaque URL et clarifions les liens entre elles."
      ],
      [
        "Google ignore des pages utiles",
        "Des prestations clés restent introuvables.",
        "Nous examinons leur indexation et les liens qui permettent de les découvrir."
      ],
      [
        "Le trafic ne génère pas de demandes",
        "Les pages visibles attirent un public mal ciblé.",
        "Nous rapprochons les requêtes, le contenu et les prises de contact."
      ]
    ],
    "process": [
      [
        "Cadrage — des pages se concurrencent",
        "Nous attribuons un rôle à chaque URL et clarifions les liens entre elles."
      ],
      [
        "Intervention — google ignore des pages utiles",
        "Nous examinons leur indexation et les liens qui permettent de les découvrir."
      ],
      [
        "Vérification — le trafic ne génère pas de demandes",
        "Nous rapprochons les requêtes, le contenu et les prises de contact."
      ]
    ],
    "outcomes": [
      [
        "Une feuille de route SEO priorisée",
        "Vous savez quelles pages retravailler, dans quel ordre et avec quels indicateurs de suivi."
      ],
      [
        "Google ignore des pages utiles",
        "Nous examinons leur indexation et les liens qui permettent de les découvrir."
      ],
      [
        "Le trafic ne génère pas de demandes",
        "Nous rapprochons les requêtes, le contenu et les prises de contact."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Deux pages répondent aux mêmes requêtes.",
      "Nous attribuons un rôle à chaque URL et clarifions les liens entre elles.",
      "Vous savez quelles pages retravailler, dans quel ordre et avec quels indicateurs de suivi."
    ],
    "faq": [
      [
        "Peut-on commencer par un audit ?",
        "Oui. L’audit documente les obstacles et leurs priorités. Le suivi récurrent peut ensuite être défini séparément."
      ],
      [
        "Comment évaluez-vous les progrès ?",
        "Nous rapprochons impressions, clics et demandes sur les pages travaillées, en indiquant les limites des mesures."
      ],
      [
        "Quels accès sont utiles ?",
        "Un accès consultatif à Search Console et aux statistiques disponibles suffit pour commencer l’analyse."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "ecommerce-seo": {
    "title": "Référencement naturel e-commerce | MrSeo.tech",
    "description": "Nous travaillons sur la structure des catégories, les fiches et les filtres afin que Google découvre les pages utiles et que les visiteurs trouvent le bon rayon.",
    "kicker": "Référencement naturel e-commerce",
    "hero": [
      "SEO pour boutiques en ligne.",
      "Aidez vos clients à trouver le bon produit."
    ],
    "lead": "Nous travaillons sur la structure des catégories, les fiches et les filtres afin que Google découvre les pages utiles et que les visiteurs trouvent le bon rayon.",
    "intro": "Les filtres multiplient les adresses",
    "introText": "Vous disposez d’une carte des catégories, de règles pour les filtres et de contrôles sur des fiches représentatives.",
    "problems": [
      [
        "Les filtres multiplient les adresses",
        "Une combinaison de critères crée de nombreuses URL proches.",
        "Nous distinguons les sélections à référencer des variantes de navigation."
      ],
      [
        "Des produits ne sont plus disponibles",
        "Certaines fiches reçoivent encore des visites après un retrait.",
        "Nous définissons une règle selon le stock, le remplacement et la valeur de l’adresse."
      ],
      [
        "Les catégories sont difficiles à trouver",
        "Les visiteurs passent par une succession de collections.",
        "Nous retravaillons les catégories et les liens pour réduire les étapes utiles."
      ]
    ],
    "process": [
      [
        "Cadrage — les filtres multiplient les adresses",
        "Nous distinguons les sélections à référencer des variantes de navigation."
      ],
      [
        "Intervention — des produits ne sont plus disponibles",
        "Nous définissons une règle selon le stock, le remplacement et la valeur de l’adresse."
      ],
      [
        "Vérification — les catégories sont difficiles à trouver",
        "Nous retravaillons les catégories et les liens pour réduire les étapes utiles."
      ]
    ],
    "outcomes": [
      [
        "Un catalogue dont le référencement est maîtrisé",
        "Vous disposez d’une carte des catégories, de règles pour les filtres et de contrôles sur des fiches représentatives."
      ],
      [
        "Des produits ne sont plus disponibles",
        "Nous définissons une règle selon le stock, le remplacement et la valeur de l’adresse."
      ],
      [
        "Les catégories sont difficiles à trouver",
        "Nous retravaillons les catégories et les liens pour réduire les étapes utiles."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Une combinaison de critères crée de nombreuses URL proches.",
      "Nous distinguons les sélections à référencer des variantes de navigation.",
      "Vous disposez d’une carte des catégories, de règles pour les filtres et de contrôles sur des fiches représentatives."
    ],
    "faq": [
      [
        "Référencez-vous chaque filtre ?",
        "Seulement les sélections utiles et suffisamment distinctes. Les autres filtres restent disponibles pour naviguer."
      ],
      [
        "Pouvez-vous intervenir sur Shopify ?",
        "Oui. Nous évaluons les règles propres à la plateforme et les changements qu’autorise le thème."
      ],
      [
        "Le SEO remplace-t-il Shopping ?",
        "Les deux répondent à des besoins différents. Le référencement travaille la visibilité naturelle et Shopping la diffusion payante."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "seo-audit": {
    "title": "Audit SEO et plan d’action | MrSeo.tech",
    "description": "Nous cherchons les causes de la perte de visibilité sur des adresses précises et livrons des constats vérifiables, classés selon leur impact et leur effort.",
    "kicker": "Audit SEO et plan d’action",
    "hero": [
      "Audit SEO de votre site.",
      "Identifiez les corrections prioritaires."
    ],
    "lead": "Nous cherchons les causes de la perte de visibilité sur des adresses précises et livrons des constats vérifiables, classés selon leur impact et leur effort.",
    "intro": "La visibilité baisse sans cause claire",
    "introText": "Des URL d’exemple, les preuves, l’ordre de traitement et les contrôles à effectuer après correction.",
    "problems": [
      [
        "La visibilité baisse sans cause claire",
        "Les courbes ont changé après plusieurs mises à jour.",
        "Nous mettons en relation les variations de trafic et les modifications du site."
      ],
      [
        "Les rapports automatiques se contredisent",
        "Les outils signalent parfois des alertes sans impact commercial.",
        "Nous vérifions les anomalies sur des exemples reproductibles."
      ],
      [
        "Votre équipe manque de priorités",
        "Les tickets SEO se mélangent aux autres chantiers.",
        "Nous indiquons les corrections à programmer et les critères de validation."
      ]
    ],
    "process": [
      [
        "Diagnostic — la visibilité baisse sans cause claire",
        "Nous mettons en relation les variations de trafic et les modifications du site."
      ],
      [
        "Vérification — les rapports automatiques se contredisent",
        "Nous vérifions les anomalies sur des exemples reproductibles."
      ],
      [
        "Validation — votre équipe manque de priorités",
        "Nous indiquons les corrections à programmer et les critères de validation."
      ]
    ],
    "outcomes": [
      [
        "Un rapport exploitable par votre équipe",
        "Des URL d’exemple, les preuves, l’ordre de traitement et les contrôles à effectuer après correction."
      ],
      [
        "Les rapports automatiques se contredisent",
        "Nous vérifions les anomalies sur des exemples reproductibles."
      ],
      [
        "Votre équipe manque de priorités",
        "Nous indiquons les corrections à programmer et les critères de validation."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Les courbes ont changé après plusieurs mises à jour.",
      "Nous mettons en relation les variations de trafic et les modifications du site.",
      "Des URL d’exemple, les preuves, l’ordre de traitement et les contrôles à effectuer après correction."
    ],
    "faq": [
      [
        "Incluez-vous les corrections ?",
        "L’audit couvre le diagnostic et la restitution. Les corrections peuvent faire l’objet d’un périmètre distinct."
      ],
      [
        "Faut-il ouvrir l’administration du site ?",
        "Les données en lecture seule et un échantillon accessible suffisent pour les premiers contrôles."
      ],
      [
        "Contrôlez-vous les pages invisibles dans Google ?",
        "Oui, en croisant le site, le sitemap et les indications disponibles dans Search Console."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "seo-consulting": {
    "title": "Consultant SEO et conseil stratégique | MrSeo.tech",
    "description": "Nous aidons votre équipe à décider quelles pages créer, modifier ou consolider. Les recommandations s’appuient sur vos prospects, vos données et vos moyens.",
    "kicker": "Consultant SEO et conseil stratégique",
    "hero": [
      "Conseil SEO pour votre équipe.",
      "Choisissez les chantiers qui comptent."
    ],
    "lead": "Nous aidons votre équipe à décider quelles pages créer, modifier ou consolider. Les recommandations s’appuient sur vos prospects, vos données et vos moyens.",
    "intro": "Chaque équipe a sa priorité",
    "introText": "Une note de cadrage ou une feuille de route avec les actions, leur raison et leurs conditions de réussite.",
    "problems": [
      [
        "Chaque équipe a sa priorité",
        "Technique, marketing et contenu proposent des actions qui se chevauchent.",
        "Nous cadrons les responsabilités et l’ordre de traitement des sujets communs."
      ],
      [
        "Un projet change la structure du site",
        "Une nouvelle gamme ou une nouvelle arborescence est prévue.",
        "Nous examinons les pages touchées et proposons des critères avant la validation."
      ],
      [
        "Vous avez des recommandations sans suite",
        "Des audits se sont accumulés sans décision concrète.",
        "Nous transformons les constats utiles en actions adaptées à votre capacité de mise en œuvre."
      ]
    ],
    "process": [
      [
        "Cadrage — chaque équipe a sa priorité",
        "Nous cadrons les responsabilités et l’ordre de traitement des sujets communs."
      ],
      [
        "Intervention — un projet change la structure du site",
        "Nous examinons les pages touchées et proposons des critères avant la validation."
      ],
      [
        "Vérification — vous avez des recommandations sans suite",
        "Nous transformons les constats utiles en actions adaptées à votre capacité de mise en œuvre."
      ]
    ],
    "outcomes": [
      [
        "Des décisions prêtes à être partagées",
        "Une note de cadrage ou une feuille de route avec les actions, leur raison et leurs conditions de réussite."
      ],
      [
        "Un projet change la structure du site",
        "Nous examinons les pages touchées et proposons des critères avant la validation."
      ],
      [
        "Vous avez des recommandations sans suite",
        "Nous transformons les constats utiles en actions adaptées à votre capacité de mise en œuvre."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Technique, marketing et contenu proposent des actions qui se chevauchent.",
      "Nous cadrons les responsabilités et l’ordre de traitement des sujets communs.",
      "Une note de cadrage ou une feuille de route avec les actions, leur raison et leurs conditions de réussite."
    ],
    "faq": [
      [
        "Pouvez-vous relire un cahier des charges ?",
        "Oui. Nous signalons les impacts SEO et proposons des contrôles à intégrer aux critères de recette."
      ],
      [
        "Le conseil inclut-il la production ?",
        "Les décisions et leur revue sont au cœur du conseil. L’exécution peut être estimée selon les besoins."
      ],
      [
        "Travaillez-vous avec notre équipe actuelle ?",
        "Oui. Nous reprenons ses données et son calendrier afin que les décisions puissent être suivies."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "technical-seo": {
    "title": "SEO technique et corrections d’indexation | MrSeo.tech",
    "description": "Nous traitons les obstacles confirmés à l’exploration et à l’indexation. Chaque changement est vérifié sur des modèles de pages et des adresses représentatives.",
    "kicker": "SEO technique et corrections d’indexation",
    "hero": [
      "SEO technique pour sites web.",
      "Corrigez ce qui bloque Google."
    ],
    "lead": "Nous traitons les obstacles confirmés à l’exploration et à l’indexation. Chaque changement est vérifié sur des modèles de pages et des adresses représentatives.",
    "intro": "Des pages utiles sont écartées",
    "introText": "Les anomalies traitées sont documentées avec un avant et un après, et des vérifications reproductibles.",
    "problems": [
      [
        "Des pages utiles sont écartées",
        "Des consignes contradictoires orientent Google vers une autre adresse.",
        "Nous vérifions les directives et corrigeons les adresses de référence."
      ],
      [
        "Le site envoie trop d’URL secondaires",
        "Des paramètres et filtres détournent l’exploration.",
        "Nous regroupons les cas et vérifions les règles sur un échantillon."
      ],
      [
        "Une mise à jour fragilise certaines pages",
        "Des liens, redirections ou temps de chargement ont changé.",
        "Nous isolons le changement et retestons les parcours concernés."
      ]
    ],
    "process": [
      [
        "Cadrage — des pages utiles sont écartées",
        "Nous vérifions les directives et corrigeons les adresses de référence."
      ],
      [
        "Intervention — le site envoie trop d’url secondaires",
        "Nous regroupons les cas et vérifions les règles sur un échantillon."
      ],
      [
        "Vérification — une mise à jour fragilise certaines pages",
        "Nous isolons le changement et retestons les parcours concernés."
      ]
    ],
    "outcomes": [
      [
        "Des corrections confirmées après intervention",
        "Les anomalies traitées sont documentées avec un avant et un après, et des vérifications reproductibles."
      ],
      [
        "Le site envoie trop d’URL secondaires",
        "Nous regroupons les cas et vérifions les règles sur un échantillon."
      ],
      [
        "Une mise à jour fragilise certaines pages",
        "Nous isolons le changement et retestons les parcours concernés."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Des consignes contradictoires orientent Google vers une autre adresse.",
      "Nous vérifions les directives et corrigeons les adresses de référence.",
      "Les anomalies traitées sont documentées avec un avant et un après, et des vérifications reproductibles."
    ],
    "faq": [
      [
        "Faut-il un audit avant d’intervenir ?",
        "Nous pouvons reprendre un audit existant. Nous confirmons les écarts avant de modifier le site."
      ],
      [
        "Modifiez-vous directement le thème ?",
        "Selon le périmètre, nous préparons le correctif sur une copie ou accompagnons votre équipe technique."
      ],
      [
        "Intervenez-vous sur les performances ?",
        "Lorsque la lenteur touche les modèles utiles, nous mesurons les entrées et vérifions les améliorations sur ces modèles."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "seo-relaunch": {
    "title": "Refonte et migration SEO | MrSeo.tech",
    "description": "Nous recensons les adresses utiles, planifions leur transfert et vérifions les signaux envoyés aux moteurs avant et après une refonte.",
    "kicker": "Refonte et migration SEO",
    "hero": [
      "Préparez votre migration SEO.",
      "Protégez les pages qui génèrent des demandes."
    ],
    "lead": "Nous recensons les adresses utiles, planifions leur transfert et vérifions les signaux envoyés aux moteurs avant et après une refonte.",
    "intro": "Les anciennes URL vont disparaître",
    "introText": "Une carte des redirections, une liste de contrôles avant et après ouverture et un suivi des écarts.",
    "problems": [
      [
        "Les anciennes URL vont disparaître",
        "Des pages utiles ont accumulé du trafic et des liens.",
        "Nous attribuons une destination pertinente ou documentons la suppression de chaque adresse prioritaire."
      ],
      [
        "Le nouveau site a des règles différentes",
        "La copie de test contient des directives temporaires et des liens d’essai.",
        "Nous vérifions les redirections, les liens internes et les consignes d’indexation avant ouverture."
      ],
      [
        "Des pages se perdent après le changement",
        "Les sitemaps et rapports révèlent des erreurs ou des détours.",
        "Nous contrôlons les anciennes et nouvelles adresses, puis classons les écarts à corriger."
      ]
    ],
    "process": [
      [
        "Cadrage — les anciennes url vont disparaître",
        "Nous attribuons une destination pertinente ou documentons la suppression de chaque adresse prioritaire."
      ],
      [
        "Intervention — le nouveau site a des règles différentes",
        "Nous vérifions les redirections, les liens internes et les consignes d’indexation avant ouverture."
      ],
      [
        "Vérification — des pages se perdent après le changement",
        "Nous contrôlons les anciennes et nouvelles adresses, puis classons les écarts à corriger."
      ]
    ],
    "outcomes": [
      [
        "Un plan de migration testable",
        "Une carte des redirections, une liste de contrôles avant et après ouverture et un suivi des écarts."
      ],
      [
        "Le nouveau site a des règles différentes",
        "Nous vérifions les redirections, les liens internes et les consignes d’indexation avant ouverture."
      ],
      [
        "Des pages se perdent après le changement",
        "Nous contrôlons les anciennes et nouvelles adresses, puis classons les écarts à corriger."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Des pages utiles ont accumulé du trafic et des liens.",
      "Nous attribuons une destination pertinente ou documentons la suppression de chaque adresse prioritaire.",
      "Une carte des redirections, une liste de contrôles avant et après ouverture et un suivi des écarts."
    ],
    "faq": [
      [
        "Quand faut-il commencer ?",
        "Dès que l’arborescence est connue, pour pouvoir comparer les contenus avant la mise en ligne."
      ],
      [
        "Pouvez-vous intervenir après un incident ?",
        "Oui, à partir des anciennes URL, de la configuration et des données encore disponibles."
      ],
      [
        "Refaites-vous le design ?",
        "Cette prestation traite la continuité SEO. La conception d’un nouveau site correspond à un chantier distinct."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "shopify-seo": {
    "title": "Agence SEO Shopify | MrSeo.tech",
    "description": "Nous travaillons les collections, les variantes et le thème Shopify pour que les pages qui aident à acheter soient faciles à explorer et à trouver.",
    "kicker": "Agence SEO Shopify",
    "hero": [
      "SEO Shopify.",
      "Rendez vos collections et produits visibles."
    ],
    "lead": "Nous travaillons les collections, les variantes et le thème Shopify pour que les pages qui aident à acheter soient faciles à explorer et à trouver.",
    "intro": "Les collections se recouvrent",
    "introText": "Des priorités pour les collections, des règles produit et des vérifications sur les modèles concernés.",
    "problems": [
      [
        "Les collections se recouvrent",
        "Des sélections proches visent les mêmes recherches.",
        "Nous définissons le rôle des collections et leur place dans la navigation."
      ],
      [
        "Un produit a plusieurs chemins",
        "Catégories et variantes peuvent conduire à des adresses voisines.",
        "Nous vérifions les URL de référence et les liens produits."
      ],
      [
        "Le thème ralentit les pages",
        "Des applications et blocs chargent des éléments superflus.",
        "Nous relevons les ressources qui pénalisent les pages et testons les corrections convenues."
      ]
    ],
    "process": [
      [
        "Cadrage — les collections se recouvrent",
        "Nous définissons le rôle des collections et leur place dans la navigation."
      ],
      [
        "Intervention — un produit a plusieurs chemins",
        "Nous vérifions les URL de référence et les liens produits."
      ],
      [
        "Vérification — le thème ralentit les pages",
        "Nous relevons les ressources qui pénalisent les pages et testons les corrections convenues."
      ]
    ],
    "outcomes": [
      [
        "Un plan SEO adapté au thème et au catalogue",
        "Des priorités pour les collections, des règles produit et des vérifications sur les modèles concernés."
      ],
      [
        "Un produit a plusieurs chemins",
        "Nous vérifions les URL de référence et les liens produits."
      ],
      [
        "Le thème ralentit les pages",
        "Nous relevons les ressources qui pénalisent les pages et testons les corrections convenues."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Des sélections proches visent les mêmes recherches.",
      "Nous définissons le rôle des collections et leur place dans la navigation.",
      "Des priorités pour les collections, des règles produit et des vérifications sur les modèles concernés."
    ],
    "faq": [
      [
        "Faut-il changer de thème ?",
        "Souvent, des ajustements ciblés suffisent. Nous examinons le thème et les extensions avant de proposer un remplacement."
      ],
      [
        "Traitez-vous les variantes ?",
        "Oui. Nous tenons compte de ce que les variantes apportent à l’acheteur et de la façon dont Shopify les expose."
      ],
      [
        "Incluez-vous Shopping ?",
        "La diffusion payante et le flux Merchant Center sont traités séparément si nécessaire."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "wordpress-seo": {
    "title": "Agence SEO WordPress | MrSeo.tech",
    "description": "Nous vérifions comment WordPress publie les pages, les catégories et les archives.",
    "kicker": "Agence SEO WordPress",
    "hero": [
      "SEO WordPress.",
      "Rendez visibles les bonnes pages."
    ],
    "lead": "Nous vérifions comment WordPress publie les pages, les catégories et les archives. Les réglages du thème et des extensions doivent refléter la structure utile à vos lecteurs.",
    "intro": "Les archives concurrencent les pages",
    "introText": "Les types de contenus utiles sont documentés, avec les réglages validés et des exemples de contrôle.",
    "problems": [
      [
        "Les archives concurrencent les pages",
        "Des catégories, étiquettes et archives d’auteur reprennent les mêmes contenus.",
        "Nous définissons quelles archives aident réellement vos visiteurs."
      ],
      [
        "Les extensions ajoutent des consignes",
        "Les réglages SEO peuvent diverger entre les types de publication.",
        "Nous vérifions les adresses, les balises et le sitemap dans chaque modèle."
      ],
      [
        "Les pages importantes sont peu reliées",
        "Des services ou articles restent isolés malgré un contenu pertinent.",
        "Nous ajoutons des liens utiles depuis les pages que les lecteurs consultent."
      ]
    ],
    "process": [
      [
        "Cadrage — les archives concurrencent les pages",
        "Nous définissons quelles archives aident réellement vos visiteurs."
      ],
      [
        "Intervention — les extensions ajoutent des consignes",
        "Nous vérifions les adresses, les balises et le sitemap dans chaque modèle."
      ],
      [
        "Vérification — les pages importantes sont peu reliées",
        "Nous ajoutons des liens utiles depuis les pages que les lecteurs consultent."
      ]
    ],
    "outcomes": [
      [
        "Des règles SEO cohérentes dans WordPress",
        "Les types de contenus utiles sont documentés, avec les réglages validés et des exemples de contrôle."
      ],
      [
        "Les extensions ajoutent des consignes",
        "Nous vérifions les adresses, les balises et le sitemap dans chaque modèle."
      ],
      [
        "Les pages importantes sont peu reliées",
        "Nous ajoutons des liens utiles depuis les pages que les lecteurs consultent."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Des catégories, étiquettes et archives d’auteur reprennent les mêmes contenus.",
      "Nous définissons quelles archives aident réellement vos visiteurs.",
      "Les types de contenus utiles sont documentés, avec les réglages validés et des exemples de contrôle."
    ],
    "faq": [
      [
        "Travaillez-vous avec mon extension SEO ?",
        "Nous commençons avec l’extension en place et vérifions ses réglages avant de proposer un changement."
      ],
      [
        "Intervenez-vous aussi sur le contenu ?",
        "Nous précisons quelles pages et quels liens sont à revoir. La production de contenu est cadrée séparément."
      ],
      [
        "Est-ce une maintenance WordPress ?",
        "Ici, l’intervention porte sur la visibilité naturelle et l’indexation. La maintenance couvre notamment les mises à jour et sauvegardes."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "google-ads": {
    "title": "Agence Google Ads et gestion SEA | MrSeo.tech",
    "description": "Nous préparons ou reprenons vos campagnes en reliant zones, requêtes, annonces et conversion aux contacts ou ventes que votre entreprise peut réellement traiter.",
    "kicker": "Agence Google Ads et gestion SEA",
    "hero": [
      "Google Ads pour votre entreprise.",
      "Reliez les dépenses aux demandes utiles."
    ],
    "lead": "Nous préparons ou reprenons vos campagnes en reliant zones, requêtes, annonces et conversion aux contacts ou ventes que votre entreprise peut réellement traiter.",
    "intro": "Votre budget part dans de mauvaises recherches",
    "introText": "Des objectifs de diffusion, des contrôles de mesure et un suivi qui rapproche dépenses et actions utiles.",
    "problems": [
      [
        "Votre budget part dans de mauvaises recherches",
        "Les expressions déclenchées n’ont rien à voir avec votre offre.",
        "Nous analysons les requêtes et réorganisons le ciblage ou les exclusions."
      ],
      [
        "Les chiffres d’Ads sont difficiles à croire",
        "Un clic sur un bouton peut être compté comme une demande reçue.",
        "Nous confrontons les événements publicitaires aux actions réellement abouties."
      ],
      [
        "Vous manquez de visibilité sur les dépenses",
        "Les objectifs et la répartition du budget ne sont pas clairs.",
        "Nous séparons les objectifs et rendons lisible le lien entre dépenses et résultats."
      ]
    ],
    "process": [
      [
        "Cadrage — votre budget part dans de mauvaises recherches",
        "Nous analysons les requêtes et réorganisons le ciblage ou les exclusions."
      ],
      [
        "Intervention — les chiffres d’ads sont difficiles à croire",
        "Nous confrontons les événements publicitaires aux actions réellement abouties."
      ],
      [
        "Vérification — vous manquez de visibilité sur les dépenses",
        "Nous séparons les objectifs et rendons lisible le lien entre dépenses et résultats."
      ]
    ],
    "outcomes": [
      [
        "Un compte que vous pouvez comprendre",
        "Des objectifs de diffusion, des contrôles de mesure et un suivi qui rapproche dépenses et actions utiles."
      ],
      [
        "Les chiffres d’Ads sont difficiles à croire",
        "Nous confrontons les événements publicitaires aux actions réellement abouties."
      ],
      [
        "Vous manquez de visibilité sur les dépenses",
        "Nous séparons les objectifs et rendons lisible le lien entre dépenses et résultats."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Les expressions déclenchées n’ont rien à voir avec votre offre.",
      "Nous analysons les requêtes et réorganisons le ciblage ou les exclusions.",
      "Des objectifs de diffusion, des contrôles de mesure et un suivi qui rapproche dépenses et actions utiles."
    ],
    "faq": [
      [
        "Le budget publicitaire est-il inclus ?",
        "Le budget versé à Google et nos honoraires sont définis séparément."
      ],
      [
        "Pouvez-vous reprendre un compte existant ?",
        "Oui. Nous commençons par l’historique et les objectifs avant toute modification importante."
      ],
      [
        "Faut-il commencer par un audit ?",
        "Un audit ponctuel est pertinent pour décider quoi corriger avant de reprendre la gestion."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "performance-max": {
    "title": "Agence Performance Max | MrSeo.tech",
    "description": "Nous configurons ou reprenons vos campagnes Performance Max avec des objectifs vérifiés, des groupes adaptés et des produits que vous souhaitez réellement promouvoir.",
    "kicker": "Agence Performance Max",
    "hero": [
      "Campagnes Performance Max.",
      "Gardez la main sur leurs objectifs."
    ],
    "lead": "Nous configurons ou reprenons vos campagnes Performance Max avec des objectifs vérifiés, des groupes adaptés et des produits que vous souhaitez réellement promouvoir.",
    "intro": "La campagne apprend sur de mauvais signaux",
    "introText": "Vous disposez d’objectifs expliqués, de regroupements utiles et de points de contrôle sur les conversions et le catalogue.",
    "problems": [
      [
        "La campagne apprend sur de mauvais signaux",
        "Les actions secondaires sont comptées comme des ventes ou des demandes.",
        "Nous vérifions les conversions principales et leurs valeurs."
      ],
      [
        "Toutes les offres partagent les mêmes ressources",
        "Des familles de produits différentes utilisent les mêmes textes et visuels.",
        "Nous les séparons selon les objectifs et les éléments disponibles."
      ],
      [
        "Le catalogue envoie des données instables",
        "Stocks, prix ou produits exclus ne correspondent pas à ce que voit le client.",
        "Nous rapprochons les annonces, le flux et les pages marchandes."
      ]
    ],
    "process": [
      [
        "Cadrage — la campagne apprend sur de mauvais signaux",
        "Nous vérifions les conversions principales et leurs valeurs."
      ],
      [
        "Intervention — toutes les offres partagent les mêmes ressources",
        "Nous les séparons selon les objectifs et les éléments disponibles."
      ],
      [
        "Vérification — le catalogue envoie des données instables",
        "Nous rapprochons les annonces, le flux et les pages marchandes."
      ]
    ],
    "outcomes": [
      [
        "Des campagnes organisées autour de résultats vérifiables",
        "Vous disposez d’objectifs expliqués, de regroupements utiles et de points de contrôle sur les conversions et le catalogue."
      ],
      [
        "Toutes les offres partagent les mêmes ressources",
        "Nous les séparons selon les objectifs et les éléments disponibles."
      ],
      [
        "Le catalogue envoie des données instables",
        "Nous rapprochons les annonces, le flux et les pages marchandes."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Les actions secondaires sont comptées comme des ventes ou des demandes.",
      "Nous vérifions les conversions principales et leurs valeurs.",
      "Vous disposez d’objectifs expliqués, de regroupements utiles et de points de contrôle sur les conversions et le catalogue."
    ],
    "faq": [
      [
        "Faut-il un flux produits ?",
        "Il est utile pour promouvoir un catalogue e-commerce. D’autres configurations peuvent viser des demandes sans flux."
      ],
      [
        "Pouvez-vous reprendre une campagne active ?",
        "Oui. Nous revoyons les conversions, les éléments créatifs et le flux avant de toucher au budget."
      ],
      [
        "Quelles données fournissez-vous au suivi ?",
        "Nous vérifions les actions et valeurs transmises et précisons ce que les rapports permettent d’attribuer."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "online-shop-development": {
    "title": "Création de site e-commerce | MrSeo.tech",
    "description": "Nous concevons votre boutique à partir du catalogue, de la livraison et du travail de votre équipe. Les scénarios de commande déterminent le choix de la plateforme.",
    "kicker": "Création de site e-commerce",
    "hero": [
      "Créez votre boutique en ligne.",
      "Offrez un parcours d’achat clair."
    ],
    "lead": "Nous concevons votre boutique à partir du catalogue, de la livraison et du travail de votre équipe. Les scénarios de commande déterminent le choix de la plateforme.",
    "intro": "Les produits sont difficiles à gérer",
    "introText": "Le catalogue, les paramètres convenus et un parcours de commande testés, avec les consignes de prise en main.",
    "problems": [
      [
        "Les produits sont difficiles à gérer",
        "Variantes, prix et stocks changent sans procédure commune.",
        "Nous définissons les champs produits, leurs sources et les règles de mise à jour."
      ],
      [
        "Le choix de plateforme bloque le projet",
        "Les coûts et possibilités du paiement sont difficiles à comparer.",
        "Nous comparons les fonctions dont votre équipe a réellement besoin."
      ],
      [
        "Le paiement doit inspirer confiance",
        "Les acheteurs hésitent face à des frais ou des délais peu lisibles.",
        "Nous testons la commande sur mobile, les frais et les messages de confirmation."
      ]
    ],
    "process": [
      [
        "Cadrage — les produits sont difficiles à gérer",
        "Nous définissons les champs produits, leurs sources et les règles de mise à jour."
      ],
      [
        "Intervention — le choix de plateforme bloque le projet",
        "Nous comparons les fonctions dont votre équipe a réellement besoin."
      ],
      [
        "Vérification — le paiement doit inspirer confiance",
        "Nous testons la commande sur mobile, les frais et les messages de confirmation."
      ]
    ],
    "outcomes": [
      [
        "Une boutique que votre équipe peut gérer",
        "Le catalogue, les paramètres convenus et un parcours de commande testés, avec les consignes de prise en main."
      ],
      [
        "Le choix de plateforme bloque le projet",
        "Nous comparons les fonctions dont votre équipe a réellement besoin."
      ],
      [
        "Le paiement doit inspirer confiance",
        "Nous testons la commande sur mobile, les frais et les messages de confirmation."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Variantes, prix et stocks changent sans procédure commune.",
      "Nous définissons les champs produits, leurs sources et les règles de mise à jour.",
      "Le catalogue, les paramètres convenus et un parcours de commande testés, avec les consignes de prise en main."
    ],
    "faq": [
      [
        "Shopify ou WooCommerce ?",
        "Le choix dépend du catalogue, des systèmes à relier, du budget de fonctionnement et de votre autonomie."
      ],
      [
        "Reprenez-vous un catalogue existant ?",
        "Oui, après avoir évalué les données à reprendre, leurs variantes et le format disponible."
      ],
      [
        "Comment testez-vous la commande ?",
        "Nous convenons de cas de paiement, de livraison et de confirmation puis les reproduisons sur la boutique de test."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "shopify-development": {
    "title": "Agence Shopify et création de boutique | MrSeo.tech",
    "description": "Nous configurons Shopify autour de vos collections, de vos règles de livraison et de vos besoins en paiement. Une commande d’essai valide le parcours convenu.",
    "kicker": "Agence Shopify et création de boutique",
    "hero": [
      "Création de boutique Shopify.",
      "Passez du catalogue à la commande."
    ],
    "lead": "Nous configurons Shopify autour de vos collections, de vos règles de livraison et de vos besoins en paiement. Une commande d’essai valide le parcours convenu.",
    "intro": "Les variantes ne sont pas normalisées",
    "introText": "Des collections organisées, un thème configuré et des parcours de commande testés sur les cas convenus.",
    "problems": [
      [
        "Les variantes ne sont pas normalisées",
        "Les produits ont des tailles et options saisies différemment.",
        "Nous mettons au propre les attributs et vérifions un échantillon de collections."
      ],
      [
        "Le paiement ne reflète pas les règles de vente",
        "Taxes, moyens de paiement et zones de livraison restent à préciser.",
        "Nous configurons les choix convenus et vérifions leurs conditions."
      ],
      [
        "Les applications alourdissent le thème",
        "Des fonctions ajoutées ralentissent ou perturbent le panier.",
        "Nous sélectionnons les fonctions utiles et testons leur intégration sur mobile."
      ]
    ],
    "process": [
      [
        "Cadrage — les variantes ne sont pas normalisées",
        "Nous mettons au propre les attributs et vérifions un échantillon de collections."
      ],
      [
        "Intervention — le paiement ne reflète pas les règles de vente",
        "Nous configurons les choix convenus et vérifions leurs conditions."
      ],
      [
        "Vérification — les applications alourdissent le thème",
        "Nous sélectionnons les fonctions utiles et testons leur intégration sur mobile."
      ]
    ],
    "outcomes": [
      [
        "Une boutique Shopify prête pour la recette",
        "Des collections organisées, un thème configuré et des parcours de commande testés sur les cas convenus."
      ],
      [
        "Le paiement ne reflète pas les règles de vente",
        "Nous configurons les choix convenus et vérifions leurs conditions."
      ],
      [
        "Les applications alourdissent le thème",
        "Nous sélectionnons les fonctions utiles et testons leur intégration sur mobile."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Les produits ont des tailles et options saisies différemment.",
      "Nous mettons au propre les attributs et vérifions un échantillon de collections.",
      "Des collections organisées, un thème configuré et des parcours de commande testés sur les cas convenus."
    ],
    "faq": [
      [
        "Faut-il utiliser un thème payant ?",
        "Nous choisissons en fonction du catalogue et des fonctions. Un thème existant peut suffire après analyse."
      ],
      [
        "Faut-il prévoir des abonnements ?",
        "Les frais de plateforme et d’extensions sont identifiés séparément du développement."
      ],
      [
        "Pouvez-vous reprendre des données d’une autre boutique ?",
        "Oui, si l’export et les nouveaux modèles de données permettent de reprendre les éléments convenus."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "woocommerce-development": {
    "title": "Agence WooCommerce et création de boutique | MrSeo.tech",
    "description": "Nous construisons une boutique dans WordPress avec des fiches, une caisse et des options de livraison adaptées à vos produits. Les principales commandes sont testées.",
    "kicker": "Agence WooCommerce et création de boutique",
    "hero": [
      "Création de boutique WooCommerce.",
      "Gardez un catalogue facile à modifier."
    ],
    "lead": "Nous construisons une boutique dans WordPress avec des fiches, une caisse et des options de livraison adaptées à vos produits. Les principales commandes sont testées.",
    "intro": "Votre équipe peine à modifier les fiches",
    "introText": "Un catalogue administrable, un paiement vérifié et des consignes sur les réglages et les mises à jour.",
    "problems": [
      [
        "Votre équipe peine à modifier les fiches",
        "Les variantes mélangent des modèles et attributs différents.",
        "Nous établissons des règles de saisie et un catalogue d’exemple."
      ],
      [
        "Le paiement dépend de plusieurs extensions",
        "Des modules peuvent modifier le même parcours.",
        "Nous vérifions la compatibilité des choix retenus sur une boutique de test."
      ],
      [
        "Les livraisons ont des règles particulières",
        "Les zones ou poids déclenchent des frais différents.",
        "Nous configurons les règles validées et testons des paniers représentatifs."
      ]
    ],
    "process": [
      [
        "Cadrage — votre équipe peine à modifier les fiches",
        "Nous établissons des règles de saisie et un catalogue d’exemple."
      ],
      [
        "Intervention — le paiement dépend de plusieurs extensions",
        "Nous vérifions la compatibilité des choix retenus sur une boutique de test."
      ],
      [
        "Vérification — les livraisons ont des règles particulières",
        "Nous configurons les règles validées et testons des paniers représentatifs."
      ]
    ],
    "outcomes": [
      [
        "Une boutique WooCommerce transmissible",
        "Un catalogue administrable, un paiement vérifié et des consignes sur les réglages et les mises à jour."
      ],
      [
        "Le paiement dépend de plusieurs extensions",
        "Nous vérifions la compatibilité des choix retenus sur une boutique de test."
      ],
      [
        "Les livraisons ont des règles particulières",
        "Nous configurons les règles validées et testons des paniers représentatifs."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Les variantes mélangent des modèles et attributs différents.",
      "Nous établissons des règles de saisie et un catalogue d’exemple.",
      "Un catalogue administrable, un paiement vérifié et des consignes sur les réglages et les mises à jour."
    ],
    "faq": [
      [
        "Peut-on ajouter la boutique à un site WordPress ?",
        "Oui, si le thème et l’hébergement supportent le catalogue et le parcours prévu."
      ],
      [
        "Migrez-vous les commandes existantes ?",
        "Nous évaluons la structure des exports et les données nécessaires avant d’annoncer un périmètre."
      ],
      [
        "Qui gère les mises à jour ?",
        "Votre équipe peut les gérer ou convenir d’un suivi de maintenance séparé."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "website-design": {
    "title": "Création de site internet professionnel | MrSeo.tech",
    "description": "Nous organisons vos contenus et concevons des parcours lisibles sur mobile. Vos visiteurs doivent comprendre votre activité et savoir comment vous contacter.",
    "kicker": "Création de site internet professionnel",
    "hero": [
      "Créez votre site internet.",
      "Aidez vos visiteurs à passer à l’action."
    ],
    "lead": "Nous organisons vos contenus et concevons des parcours lisibles sur mobile. Vos visiteurs doivent comprendre votre activité et savoir comment vous contacter.",
    "intro": "Votre offre reste difficile à comprendre",
    "introText": "Une structure, des pages adaptatives et des parcours testés, avec les consignes nécessaires aux mises à jour.",
    "problems": [
      [
        "Votre offre reste difficile à comprendre",
        "Le site reprend l’organisation interne de l’entreprise.",
        "Nous structurons les pages à partir des questions de vos prospects."
      ],
      [
        "Les visites s’arrêtent avant le contact",
        "Le formulaire ou le numéro est difficile à atteindre.",
        "Nous raccourcissons les parcours et testons les actions sur smartphone."
      ],
      [
        "Les mises à jour dépendent de prestataires",
        "Les contenus courants sont pénibles à modifier.",
        "Nous proposons une structure que votre équipe peut maintenir."
      ]
    ],
    "process": [
      [
        "Cadrage — votre offre reste difficile à comprendre",
        "Nous structurons les pages à partir des questions de vos prospects."
      ],
      [
        "Intervention — les visites s’arrêtent avant le contact",
        "Nous raccourcissons les parcours et testons les actions sur smartphone."
      ],
      [
        "Vérification — les mises à jour dépendent de prestataires",
        "Nous proposons une structure que votre équipe peut maintenir."
      ]
    ],
    "outcomes": [
      [
        "Un site prêt à être utilisé au quotidien",
        "Une structure, des pages adaptatives et des parcours testés, avec les consignes nécessaires aux mises à jour."
      ],
      [
        "Les visites s’arrêtent avant le contact",
        "Nous raccourcissons les parcours et testons les actions sur smartphone."
      ],
      [
        "Les mises à jour dépendent de prestataires",
        "Nous proposons une structure que votre équipe peut maintenir."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Le site reprend l’organisation interne de l’entreprise.",
      "Nous structurons les pages à partir des questions de vos prospects.",
      "Une structure, des pages adaptatives et des parcours testés, avec les consignes nécessaires aux mises à jour."
    ],
    "faq": [
      [
        "Démarrez-vous à partir d’un site existant ?",
        "Oui. Nous pouvons conserver les contenus utiles et travailler sur les parties qui bloquent les visiteurs."
      ],
      [
        "Qui prépare les contenus ?",
        "Nous cadrons la structure et les éléments à réunir. La rédaction et la validation sont convenues au départ."
      ],
      [
        "Le site inclut-il une boutique ?",
        "Les commandes et paiements font partie d’un projet e-commerce à cadrer avec le catalogue."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "wordpress-development": {
    "title": "Agence WordPress et création de site | MrSeo.tech",
    "description": "Nous construisons les contenus avec des blocs, menus et types de pages adaptés à votre organisation. Les réglages sont pensés pour les éditeurs qui s’en serviront.",
    "kicker": "Agence WordPress et création de site",
    "hero": [
      "Développement de site WordPress.",
      "Donnez une vraie autonomie à votre équipe."
    ],
    "lead": "Nous construisons les contenus avec des blocs, menus et types de pages adaptés à votre organisation. Les réglages sont pensés pour les éditeurs qui s’en serviront.",
    "intro": "Les pages sont difficiles à publier",
    "introText": "Des types de contenus, des blocs et des permissions vérifiés, ainsi qu’un guide de prise en main.",
    "problems": [
      [
        "Les pages sont difficiles à publier",
        "Chaque service reproduit de nombreux réglages à la main.",
        "Nous définissons des blocs réutilisables et une structure d’édition simple."
      ],
      [
        "Des extensions font double emploi",
        "Plusieurs extensions couvrent les mêmes besoins avec des effets différents.",
        "Nous retenons les fonctions requises et vérifions leur compatibilité."
      ],
      [
        "La gestion n’est pas assez claire",
        "Les mêmes permissions sont attribuées à tous les éditeurs.",
        "Nous réglons les rôles et testons la publication avec des profils représentatifs."
      ]
    ],
    "process": [
      [
        "Cadrage — les pages sont difficiles à publier",
        "Nous définissons des blocs réutilisables et une structure d’édition simple."
      ],
      [
        "Intervention — des extensions font double emploi",
        "Nous retenons les fonctions requises et vérifions leur compatibilité."
      ],
      [
        "Vérification — la gestion n’est pas assez claire",
        "Nous réglons les rôles et testons la publication avec des profils représentatifs."
      ]
    ],
    "outcomes": [
      [
        "Un site WordPress que vos équipes savent éditer",
        "Des types de contenus, des blocs et des permissions vérifiés, ainsi qu’un guide de prise en main."
      ],
      [
        "Des extensions font double emploi",
        "Nous retenons les fonctions requises et vérifions leur compatibilité."
      ],
      [
        "La gestion n’est pas assez claire",
        "Nous réglons les rôles et testons la publication avec des profils représentatifs."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Chaque service reproduit de nombreux réglages à la main.",
      "Nous définissons des blocs réutilisables et une structure d’édition simple.",
      "Des types de contenus, des blocs et des permissions vérifiés, ainsi qu’un guide de prise en main."
    ],
    "faq": [
      [
        "Pouvez-vous reprendre un thème existant ?",
        "Nous examinons ses limites et les coûts avant de recommander une adaptation ou un nouveau thème."
      ],
      [
        "Créez-vous des blocs personnalisés ?",
        "Oui, lorsque les blocs standards ne répondent pas au besoin de publication convenu."
      ],
      [
        "Qu’en est-il des mises à jour après livraison ?",
        "Nous documentons les éléments à maintenir. Le suivi peut être défini à part."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "websites-for-trades": {
    "title": "Création de site internet pour artisans | MrSeo.tech",
    "description": "Nous présentons votre métier, vos réalisations et les secteurs dans lesquels vous intervenez. Le visiteur peut décrire son chantier sans vous faire perdre de temps.",
    "kicker": "Création de site internet pour artisans",
    "hero": [
      "Site internet pour artisans.",
      "Recevez des demandes de devis précises."
    ],
    "lead": "Nous présentons votre métier, vos réalisations et les secteurs dans lesquels vous intervenez. Le visiteur peut décrire son chantier sans vous faire perdre de temps.",
    "intro": "Vous recevez des demandes hors secteur",
    "introText": "Vos prestations, références validées, zones de déplacement et modalités de contact sont faciles à consulter.",
    "problems": [
      [
        "Vous recevez des demandes hors secteur",
        "La zone d’intervention n’est pas visible dès les premières pages.",
        "Nous l’affichons près des prestations et au niveau du formulaire."
      ],
      [
        "Les photos de chantiers sont sans contexte",
        "Les prospects ne reconnaissent pas leur propre besoin dans la galerie.",
        "Nous associons des réalisations approuvées aux prestations pertinentes."
      ],
      [
        "Les demandes sont trop vagues",
        "Il manque la nature du chantier ou la commune.",
        "Nous préparons un formulaire court avec les renseignements utiles au premier échange."
      ]
    ],
    "process": [
      [
        "Cadrage — vous recevez des demandes hors secteur",
        "Nous l’affichons près des prestations et au niveau du formulaire."
      ],
      [
        "Intervention — les photos de chantiers sont sans contexte",
        "Nous associons des réalisations approuvées aux prestations pertinentes."
      ],
      [
        "Vérification — les demandes sont trop vagues",
        "Nous préparons un formulaire court avec les renseignements utiles au premier échange."
      ]
    ],
    "outcomes": [
      [
        "Un site vitrine organisé autour des devis",
        "Vos prestations, références validées, zones de déplacement et modalités de contact sont faciles à consulter."
      ],
      [
        "Les photos de chantiers sont sans contexte",
        "Nous associons des réalisations approuvées aux prestations pertinentes."
      ],
      [
        "Les demandes sont trop vagues",
        "Nous préparons un formulaire court avec les renseignements utiles au premier échange."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "La zone d’intervention n’est pas visible dès les premières pages.",
      "Nous l’affichons près des prestations et au niveau du formulaire.",
      "Vos prestations, références validées, zones de déplacement et modalités de contact sont faciles à consulter."
    ],
    "faq": [
      [
        "Puis-je ajouter mes chantiers moi-même ?",
        "Oui. Nous pouvons prévoir un modèle éditable avec photos, contexte et légende."
      ],
      [
        "Puis-je choisir quelles demandes recevoir ?",
        "Oui. Nous clarifions le périmètre et les informations à demander avant de configurer le formulaire."
      ],
      [
        "Une fiche Google est-elle incluse ?",
        "Le site présente les informations de votre activité. Le travail sur la fiche et le SEO local peut être cadré à part."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "websites-for-lawyers": {
    "title": "Création de site internet pour avocats | MrSeo.tech",
    "description": "Nous structurons le site de votre cabinet par domaine, public et modalités de rendez-vous. Votre équipe valide les contenus professionnels et les mentions présentées.",
    "kicker": "Création de site internet pour avocats",
    "hero": [
      "Site internet pour avocats.",
      "Rendez vos domaines d’intervention clairs."
    ],
    "lead": "Nous structurons le site de votre cabinet par domaine, public et modalités de rendez-vous. Votre équipe valide les contenus professionnels et les mentions présentées.",
    "intro": "Les visiteurs ne savent pas à qui s’adresser",
    "introText": "Des parcours organisés par matière et une recette sur mobile, avec publication des textes validés par le cabinet.",
    "problems": [
      [
        "Les visiteurs ne savent pas à qui s’adresser",
        "Plusieurs avocats interviennent sur des dossiers différents.",
        "Nous relions les domaines aux profils et moyens de contact adaptés."
      ],
      [
        "Le premier échange recueille trop d’informations",
        "Un champ libre invite à transmettre un récit ou des pièces sensibles.",
        "Nous limitons le formulaire aux informations de contact nécessaires."
      ],
      [
        "Une mise à jour touche plusieurs pages",
        "Une modification d’équipe doit être recopiée partout.",
        "Nous centralisons les profils et les relions aux domaines présentés."
      ]
    ],
    "process": [
      [
        "Cadrage — les visiteurs ne savent pas à qui s’adresser",
        "Nous relions les domaines aux profils et moyens de contact adaptés."
      ],
      [
        "Intervention — le premier échange recueille trop d’informations",
        "Nous limitons le formulaire aux informations de contact nécessaires."
      ],
      [
        "Vérification — une mise à jour touche plusieurs pages",
        "Nous centralisons les profils et les relions aux domaines présentés."
      ]
    ],
    "outcomes": [
      [
        "Un site informatif et un premier contact clair",
        "Des parcours organisés par matière et une recette sur mobile, avec publication des textes validés par le cabinet."
      ],
      [
        "Le premier échange recueille trop d’informations",
        "Nous limitons le formulaire aux informations de contact nécessaires."
      ],
      [
        "Une mise à jour touche plusieurs pages",
        "Nous centralisons les profils et les relions aux domaines présentés."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Plusieurs avocats interviennent sur des dossiers différents.",
      "Nous relions les domaines aux profils et moyens de contact adaptés.",
      "Des parcours organisés par matière et une recette sur mobile, avec publication des textes validés par le cabinet."
    ],
    "faq": [
      [
        "Rédigez-vous nos mentions professionnelles ?",
        "Le cabinet fournit ou approuve les textes et mentions. Nous les intégrons à la structure convenue."
      ],
      [
        "Peut-on limiter les données demandées ?",
        "Oui. Nous pouvons garder un formulaire de prise de contact sans transmission de pièces ni récit détaillé."
      ],
      [
        "Le site présente-t-il plusieurs bureaux ?",
        "Oui, avec les informations réelles, horaires et contacts fournis pour chaque lieu."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "websites-for-dentists": {
    "title": "Création de site internet pour dentistes | MrSeo.tech",
    "description": "Nous organisons les informations du cabinet, les soins proposés et l’accès au rendez-vous. Les contenus sont validés par votre équipe.",
    "kicker": "Création de site internet pour dentistes",
    "hero": [
      "Site internet pour dentistes.",
      "Simplifiez le premier rendez-vous."
    ],
    "lead": "Nous organisons les informations du cabinet, les soins proposés et l’accès au rendez-vous. Les contenus sont validés par votre équipe.",
    "intro": "Les informations pratiques sont dispersées",
    "introText": "Les informations de visite et le parcours de rendez-vous sont vérifiés sur des scénarios convenus.",
    "problems": [
      [
        "Les informations pratiques sont dispersées",
        "Les patients appellent pour connaître l’adresse ou les horaires.",
        "Nous créons un parcours mobile avec les informations au bon endroit."
      ],
      [
        "Les soins sont difficiles à repérer",
        "Les intitulés techniques ne correspondent pas aux questions courantes.",
        "Nous organisons les pages selon les soins et explications validés."
      ],
      [
        "Le rendez-vous n’est pas facile à trouver",
        "Le bouton et la plateforme de réservation sont trop éloignés.",
        "Nous vérifions le lien et les alternatives de contact sur smartphone."
      ]
    ],
    "process": [
      [
        "Cadrage — les informations pratiques sont dispersées",
        "Nous créons un parcours mobile avec les informations au bon endroit."
      ],
      [
        "Intervention — les soins sont difficiles à repérer",
        "Nous organisons les pages selon les soins et explications validés."
      ],
      [
        "Vérification — le rendez-vous n’est pas facile à trouver",
        "Nous vérifions le lien et les alternatives de contact sur smartphone."
      ]
    ],
    "outcomes": [
      [
        "Un site de cabinet facile à consulter",
        "Les informations de visite et le parcours de rendez-vous sont vérifiés sur des scénarios convenus."
      ],
      [
        "Les soins sont difficiles à repérer",
        "Nous organisons les pages selon les soins et explications validés."
      ],
      [
        "Le rendez-vous n’est pas facile à trouver",
        "Nous vérifions le lien et les alternatives de contact sur smartphone."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Les patients appellent pour connaître l’adresse ou les horaires.",
      "Nous créons un parcours mobile avec les informations au bon endroit.",
      "Les informations de visite et le parcours de rendez-vous sont vérifiés sur des scénarios convenus."
    ],
    "faq": [
      [
        "Pouvez-vous intégrer notre outil de rendez-vous ?",
        "Oui, si votre outil fournit un lien ou un module adapté. Nous testons l’ouverture et le retour."
      ],
      [
        "Le formulaire recueille-t-il des données médicales ?",
        "Le formulaire standard est prévu pour le contact simple. Les échanges médicaux demandent un canal approprié."
      ],
      [
        "Publiez-vous des promesses de traitement ?",
        "Les pages décrivent les soins et informations approuvés par le cabinet, sans promesse de résultat."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "websites-for-accountants": {
    "title": "Création de site internet pour experts-comptables | MrSeo.tech",
    "description": "Nous organisons les missions, les secteurs accompagnés et le premier rendez-vous.",
    "kicker": "Création de site internet pour experts-comptables",
    "hero": [
      "Site web pour experts-comptables.",
      "Aidez vos prospects à choisir leur mission."
    ],
    "lead": "Nous organisons les missions, les secteurs accompagnés et le premier rendez-vous. Le site présente des informations validées par votre cabinet et laisse les documents aux canaux convenus.",
    "intro": "Vos missions se ressemblent pour le visiteur",
    "introText": "Des pages par mission, des profils éditables et un trajet court vers la prise de rendez-vous.",
    "problems": [
      [
        "Vos missions se ressemblent pour le visiteur",
        "Création d’entreprise et suivi comptable apparaissent dans une même liste.",
        "Nous distinguons les besoins et les étapes de prise de contact."
      ],
      [
        "Les demandes ne correspondent pas au cabinet",
        "Le public accompagné ou les types de mission restent flous.",
        "Nous expliquons le périmètre dès les pages de services."
      ],
      [
        "Des documents arrivent par le formulaire",
        "Des visiteurs joignent des pièces à un canal peu adapté.",
        "Nous séparons la demande de rendez-vous et les échanges documentaires."
      ]
    ],
    "process": [
      [
        "Cadrage — vos missions se ressemblent pour le visiteur",
        "Nous distinguons les besoins et les étapes de prise de contact."
      ],
      [
        "Intervention — les demandes ne correspondent pas au cabinet",
        "Nous expliquons le périmètre dès les pages de services."
      ],
      [
        "Vérification — des documents arrivent par le formulaire",
        "Nous séparons la demande de rendez-vous et les échanges documentaires."
      ]
    ],
    "outcomes": [
      [
        "Un site clair pour les prospects du cabinet",
        "Des pages par mission, des profils éditables et un trajet court vers la prise de rendez-vous."
      ],
      [
        "Les demandes ne correspondent pas au cabinet",
        "Nous expliquons le périmètre dès les pages de services."
      ],
      [
        "Des documents arrivent par le formulaire",
        "Nous séparons la demande de rendez-vous et les échanges documentaires."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Création d’entreprise et suivi comptable apparaissent dans une même liste.",
      "Nous distinguons les besoins et les étapes de prise de contact.",
      "Des pages par mission, des profils éditables et un trajet court vers la prise de rendez-vous."
    ],
    "faq": [
      [
        "Pouvez-vous relier un espace client ?",
        "Oui, en utilisant le lien ou le mécanisme d’accès convenu et en le testant avec votre équipe."
      ],
      [
        "Qui valide les contenus professionnels ?",
        "Les contenus et mentions sont fournis ou approuvés par le cabinet avant la mise en ligne."
      ],
      [
        "Peut-on prévoir des pages sectorielles ?",
        "Oui, si elles reflètent des prestations réelles et apportent des informations propres à chaque secteur."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "websites-for-restaurants": {
    "title": "Création de site internet pour restaurants | MrSeo.tech",
    "description": "Nous présentons la carte, les horaires et l’accès dans un format lisible sur smartphone. La réservation utilise le canal que votre équipe peut gérer.",
    "kicker": "Création de site internet pour restaurants",
    "hero": [
      "Site internet pour restaurants.",
      "Facilitez le choix et la réservation."
    ],
    "lead": "Nous présentons la carte, les horaires et l’accès dans un format lisible sur smartphone. La réservation utilise le canal que votre équipe peut gérer.",
    "intro": "La carte est illisible sur téléphone",
    "introText": "Une carte, des horaires et un lien de réservation vérifiés sur mobile, avec des consignes de mise à jour.",
    "problems": [
      [
        "La carte est illisible sur téléphone",
        "Le menu existe seulement en PDF ou en photo.",
        "Nous préparons une carte accessible et facile à actualiser."
      ],
      [
        "Les horaires changent sans être retrouvés",
        "Les jours fériés et services ponctuels ne sont pas clairement indiqués.",
        "Nous rendons les horaires modifiables et les affichons avant la réservation."
      ],
      [
        "La réservation s’interrompt",
        "Le lien vers le prestataire ouvre une page confuse ou indisponible.",
        "Nous testons votre solution et prévoyons un contact de secours si nécessaire."
      ]
    ],
    "process": [
      [
        "Cadrage — la carte est illisible sur téléphone",
        "Nous préparons une carte accessible et facile à actualiser."
      ],
      [
        "Intervention — les horaires changent sans être retrouvés",
        "Nous rendons les horaires modifiables et les affichons avant la réservation."
      ],
      [
        "Vérification — la réservation s’interrompt",
        "Nous testons votre solution et prévoyons un contact de secours si nécessaire."
      ]
    ],
    "outcomes": [
      [
        "Un site que les clients consultent avant de venir",
        "Une carte, des horaires et un lien de réservation vérifiés sur mobile, avec des consignes de mise à jour."
      ],
      [
        "Les horaires changent sans être retrouvés",
        "Nous rendons les horaires modifiables et les affichons avant la réservation."
      ],
      [
        "La réservation s’interrompt",
        "Nous testons votre solution et prévoyons un contact de secours si nécessaire."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Le menu existe seulement en PDF ou en photo.",
      "Nous préparons une carte accessible et facile à actualiser.",
      "Une carte, des horaires et un lien de réservation vérifiés sur mobile, avec des consignes de mise à jour."
    ],
    "faq": [
      [
        "Peut-on changer le menu sans développeur ?",
        "Oui. Nous prévoyons des champs que l’équipe peut modifier pour les plats, prix et horaires."
      ],
      [
        "Intégrez-vous une plateforme de réservation ?",
        "Oui, selon le lien ou module fourni par le prestataire. Nous testons le parcours retenu."
      ],
      [
        "Prenez-vous en charge les photos ?",
        "Nous intégrons les photos validées que vous fournissez. Les besoins de production se discutent en amont."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "websites-for-real-estate": {
    "title": "Création de site internet immobilier | MrSeo.tech",
    "description": "Nous organisons les annonces, les secteurs et les contacts. Le site facilite la consultation des biens sur mobile et la transmission d’une demande à la bonne personne.",
    "kicker": "Création de site internet immobilier",
    "hero": [
      "Site pour agence immobilière.",
      "Aidez les visiteurs à demander une visite."
    ],
    "lead": "Nous organisons les annonces, les secteurs et les contacts. Le site facilite la consultation des biens sur mobile et la transmission d’une demande à la bonne personne.",
    "intro": "Des biens retirés restent visibles",
    "introText": "Des filtres utiles, des fiches cohérentes et des demandes de visite qui conservent la référence du bien.",
    "problems": [
      [
        "Des biens retirés restent visibles",
        "Le stock et les fiches publiques ne sont pas mis à jour ensemble.",
        "Nous définissons les changements de statut et le traitement des fiches expirées."
      ],
      [
        "Les informations des biens varient",
        "La surface, le prix ou la disponibilité ne sont pas toujours renseignés.",
        "Nous établissons un modèle de fiche adapté aux données réellement fournies."
      ],
      [
        "Des demandes perdent leur contexte",
        "L’équipe reçoit un formulaire sans la référence du bien.",
        "Nous ajoutons la référence et testons son arrivée dans le canal convenu."
      ]
    ],
    "process": [
      [
        "Cadrage — des biens retirés restent visibles",
        "Nous définissons les changements de statut et le traitement des fiches expirées."
      ],
      [
        "Intervention — les informations des biens varient",
        "Nous établissons un modèle de fiche adapté aux données réellement fournies."
      ],
      [
        "Vérification — des demandes perdent leur contexte",
        "Nous ajoutons la référence et testons son arrivée dans le canal convenu."
      ]
    ],
    "outcomes": [
      [
        "Un catalogue immobilier administrable",
        "Des filtres utiles, des fiches cohérentes et des demandes de visite qui conservent la référence du bien."
      ],
      [
        "Les informations des biens varient",
        "Nous établissons un modèle de fiche adapté aux données réellement fournies."
      ],
      [
        "Des demandes perdent leur contexte",
        "Nous ajoutons la référence et testons son arrivée dans le canal convenu."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Le stock et les fiches publiques ne sont pas mis à jour ensemble.",
      "Nous définissons les changements de statut et le traitement des fiches expirées.",
      "Des filtres utiles, des fiches cohérentes et des demandes de visite qui conservent la référence du bien."
    ],
    "faq": [
      [
        "Pouvez-vous connecter notre logiciel métier ?",
        "Nous vérifions le flux ou l’interface disponible, les champs transmis et le rythme de mise à jour."
      ],
      [
        "Qui valide les contenus d’annonce ?",
        "L’agence fournit les annonces et mentions, puis valide leur présentation avant publication."
      ],
      [
        "Peut-on ajouter un formulaire d’estimation ?",
        "Oui, avec les champs convenus et un parcours distinct des demandes de visite."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "web-development": {
    "title": "Agence de développement web et logiciel sur mesure | MrSeo.tech",
    "description": "Nous concevons des applications, des espaces clients et des intégrations à partir d’un processus réel.",
    "kicker": "Agence de développement web et logiciel sur mesure",
    "hero": [
      "Développement web sur mesure.",
      "Simplifiez les tâches de votre équipe."
    ],
    "lead": "Nous concevons des applications, des espaces clients et des intégrations à partir d’un processus réel. Les règles, les accès et la manière de vérifier le résultat sont cadrés avant le développement.",
    "intro": "Les tableaux circulent par e-mail",
    "introText": "Des fonctionnalités convenues et des scénarios de recette qui permettent de vérifier le travail avant lancement.",
    "problems": [
      [
        "Les tableaux circulent par e-mail",
        "Votre équipe ne sait plus quelle version doit être utilisée.",
        "Nous identifions les opérations à centraliser et construisons un premier parcours autour d’elles."
      ],
      [
        "Vos outils ne se synchronisent pas",
        "Les commandes ou demandes doivent être recopiées.",
        "Nous examinons les interfaces disponibles et les contrôles d’erreur."
      ],
      [
        "Les accès ne correspondent pas aux métiers",
        "Les mêmes informations sont visibles par des personnes aux rôles différents.",
        "Nous définissons les accès avec l’équipe et les vérifions sur chaque profil utile."
      ]
    ],
    "process": [
      [
        "Cadrage — les tableaux circulent par e-mail",
        "Nous identifions les opérations à centraliser et construisons un premier parcours autour d’elles."
      ],
      [
        "Intervention — vos outils ne se synchronisent pas",
        "Nous examinons les interfaces disponibles et les contrôles d’erreur."
      ],
      [
        "Vérification — les accès ne correspondent pas aux métiers",
        "Nous définissons les accès avec l’équipe et les vérifions sur chaque profil utile."
      ]
    ],
    "outcomes": [
      [
        "Un outil testé sur vos usages réels",
        "Des fonctionnalités convenues et des scénarios de recette qui permettent de vérifier le travail avant lancement."
      ],
      [
        "Vos outils ne se synchronisent pas",
        "Nous examinons les interfaces disponibles et les contrôles d’erreur."
      ],
      [
        "Les accès ne correspondent pas aux métiers",
        "Nous définissons les accès avec l’équipe et les vérifions sur chaque profil utile."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Votre équipe ne sait plus quelle version doit être utilisée.",
      "Nous identifions les opérations à centraliser et construisons un premier parcours autour d’elles.",
      "Des fonctionnalités convenues et des scénarios de recette qui permettent de vérifier le travail avant lancement."
    ],
    "faq": [
      [
        "Peut-on commencer par un prototype ?",
        "Oui. Nous choisissons les actions qui aideront à décider du périmètre de la première version."
      ],
      [
        "Faut-il changer tous nos outils ?",
        "Souvent, une intégration ciblée suffit. Nous examinons d’abord les systèmes en place."
      ],
      [
        "Qui valide le résultat ?",
        "Nous convenons des scénarios de recette avec vos utilisateurs avant de commencer les travaux."
      ]
    ],
    "related": [
      [
        "web-applications",
        ""
      ],
      [
        "business-automation",
        ""
      ]
    ],
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "business-automation": {
    "title": "Automatisation des processus métier | MrSeo.tech",
    "description": "Nous repérons les actions répétitives, définissons qui valide chaque passage et connectons les outils utiles. Les exceptions gardent un parcours clairement identifié.",
    "kicker": "Automatisation des processus métier",
    "hero": [
      "Automatisez vos processus métier.",
      "Réduisez les ressaisies et les oublis."
    ],
    "lead": "Nous repérons les actions répétitives, définissons qui valide chaque passage et connectons les outils utiles. Les exceptions gardent un parcours clairement identifié.",
    "intro": "Une demande se perd entre deux équipes",
    "introText": "Les étapes, décisions et cas d’erreur sont documentés et testés sur des exemples représentatifs.",
    "problems": [
      [
        "Une demande se perd entre deux équipes",
        "Le suivi dépend de la boîte mail de quelqu’un.",
        "Nous établissons les règles d’assignation, les relances et les alertes."
      ],
      [
        "Les mêmes données sont ressaisies",
        "Les équipes recopi­ent des champs dans plusieurs outils.",
        "Nous définissons la source de référence et testons les échanges."
      ],
      [
        "Les cas inhabituels bloquent tout",
        "Un formulaire incomplet relance le processus sans avertissement.",
        "Nous prévoyons des contrôles et l’intervention d’une personne pour les exceptions."
      ]
    ],
    "process": [
      [
        "Cadrage — une demande se perd entre deux équipes",
        "Nous établissons les règles d’assignation, les relances et les alertes."
      ],
      [
        "Intervention — les mêmes données sont ressaisies",
        "Nous définissons la source de référence et testons les échanges."
      ],
      [
        "Vérification — les cas inhabituels bloquent tout",
        "Nous prévoyons des contrôles et l’intervention d’une personne pour les exceptions."
      ]
    ],
    "outcomes": [
      [
        "Un processus automatisé que votre équipe garde en main",
        "Les étapes, décisions et cas d’erreur sont documentés et testés sur des exemples représentatifs."
      ],
      [
        "Les mêmes données sont ressaisies",
        "Nous définissons la source de référence et testons les échanges."
      ],
      [
        "Les cas inhabituels bloquent tout",
        "Nous prévoyons des contrôles et l’intervention d’une personne pour les exceptions."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Le suivi dépend de la boîte mail de quelqu’un.",
      "Nous établissons les règles d’assignation, les relances et les alertes.",
      "Les étapes, décisions et cas d’erreur sont documentés et testés sur des exemples représentatifs."
    ],
    "faq": [
      [
        "Utilisez-vous n8n ?",
        "Nous pouvons l’utiliser lorsque les connecteurs et les conditions d’hébergement répondent aux besoins du projet."
      ],
      [
        "Faut-il changer notre CRM ?",
        "Nous étudions son interface et ses règles avant de proposer une intégration ou un remplacement."
      ],
      [
        "Comment éviter les actions en double ?",
        "Nous vérifions les identifiants, la gestion des reprises et les alertes lors de la recette."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "ai-agents": {
    "title": "Création d’agents IA pour entreprises | MrSeo.tech",
    "description": "Nous développons des agents pour des tâches bien définies. Ils s’appuient sur les données autorisées et transmettent les décisions sensibles aux personnes responsables.",
    "kicker": "Création d’agents IA pour entreprises",
    "hero": [
      "Agents IA pour votre équipe.",
      "Gardez la main sur les décisions sensibles."
    ],
    "lead": "Nous développons des agents pour des tâches bien définies. Ils s’appuient sur les données autorisées et transmettent les décisions sensibles aux personnes responsables.",
    "intro": "Votre équipe répète les mêmes recherches",
    "introText": "Vous disposez d’une tâche testée, de règles d’accès et d’une liste des cas demandant une intervention humaine.",
    "problems": [
      [
        "Votre équipe répète les mêmes recherches",
        "Des réponses doivent être recomposées à partir de nombreuses informations.",
        "Nous limitons les sources et vérifions la qualité sur des cas réels préparés."
      ],
      [
        "L’agent pourrait modifier des données",
        "Une action risquée ne doit pas partir sans contrôle.",
        "Nous réglons les accès, les déclencheurs et les validations nécessaires."
      ],
      [
        "Il est difficile de contrôler ses réponses",
        "Les résultats changent selon les cas et les données disponibles.",
        "Nous journalisons les interventions et testons des situations ambiguës ou incomplètes."
      ]
    ],
    "process": [
      [
        "Cadrage — votre équipe répète les mêmes recherches",
        "Nous limitons les sources et vérifions la qualité sur des cas réels préparés."
      ],
      [
        "Intervention — l’agent pourrait modifier des données",
        "Nous réglons les accès, les déclencheurs et les validations nécessaires."
      ],
      [
        "Vérification — il est difficile de contrôler ses réponses",
        "Nous journalisons les interventions et testons des situations ambiguës ou incomplètes."
      ]
    ],
    "outcomes": [
      [
        "Un pilote aux limites claires",
        "Vous disposez d’une tâche testée, de règles d’accès et d’une liste des cas demandant une intervention humaine."
      ],
      [
        "L’agent pourrait modifier des données",
        "Nous réglons les accès, les déclencheurs et les validations nécessaires."
      ],
      [
        "Il est difficile de contrôler ses réponses",
        "Nous journalisons les interventions et testons des situations ambiguës ou incomplètes."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Des réponses doivent être recomposées à partir de nombreuses informations.",
      "Nous limitons les sources et vérifions la qualité sur des cas réels préparés.",
      "Vous disposez d’une tâche testée, de règles d’accès et d’une liste des cas demandant une intervention humaine."
    ],
    "faq": [
      [
        "Commencez-vous par un pilote ?",
        "Oui. Nous définissons une tâche limitée et des critères de réussite avant de connecter d’autres outils."
      ],
      [
        "L’agent prend-il des décisions à notre place ?",
        "Les actions autorisées sont convenues. Les décisions sensibles passent par une personne désignée."
      ],
      [
        "Comment sont traitées nos données ?",
        "Nous définissons les sources, accès, traces et usages autorisés avant le choix des services techniques."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "chatbot-development": {
    "title": "Agence chatbot et assistants IA | MrSeo.tech",
    "description": "Nous concevons des assistants qui utilisent vos réponses approuvées et transfèrent les demandes à l’équipe lorsque le sujet dépasse leur périmètre.",
    "kicker": "Agence chatbot et assistants IA",
    "hero": [
      "Création de chatbot pour entreprises.",
      "Répondez vite et transmettez les cas complexes."
    ],
    "lead": "Nous concevons des assistants qui utilisent vos réponses approuvées et transfèrent les demandes à l’équipe lorsque le sujet dépasse leur périmètre.",
    "intro": "Les mêmes questions arrivent toute la journée",
    "introText": "La base de réponses, les chemins de transfert et les scénarios de vérification sont documentés.",
    "problems": [
      [
        "Les mêmes questions arrivent toute la journée",
        "Vos équipes répètent les mêmes informations sur des canaux différents.",
        "Nous sélectionnons les réponses sûres et les adaptons au canal choisi."
      ],
      [
        "Le chatbot peut donner une réponse non approuvée",
        "Une question imprécise sollicite une information absente de la base.",
        "Nous testons les limites et programmons un relais lorsqu’une réponse manque."
      ],
      [
        "Le transfert perd le contexte",
        "Les interlocuteurs doivent réexpliquer leur demande à un conseiller.",
        "Nous transmettons les éléments convenus en préservant les règles de collecte."
      ]
    ],
    "process": [
      [
        "Cadrage — les mêmes questions arrivent toute la journée",
        "Nous sélectionnons les réponses sûres et les adaptons au canal choisi."
      ],
      [
        "Intervention — le chatbot peut donner une réponse non approuvée",
        "Nous testons les limites et programmons un relais lorsqu’une réponse manque."
      ],
      [
        "Vérification — le transfert perd le contexte",
        "Nous transmettons les éléments convenus en préservant les règles de collecte."
      ]
    ],
    "outcomes": [
      [
        "Un assistant dont les réponses sont maintenues",
        "La base de réponses, les chemins de transfert et les scénarios de vérification sont documentés."
      ],
      [
        "Le chatbot peut donner une réponse non approuvée",
        "Nous testons les limites et programmons un relais lorsqu’une réponse manque."
      ],
      [
        "Le transfert perd le contexte",
        "Nous transmettons les éléments convenus en préservant les règles de collecte."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Vos équipes répètent les mêmes informations sur des canaux différents.",
      "Nous sélectionnons les réponses sûres et les adaptons au canal choisi.",
      "La base de réponses, les chemins de transfert et les scénarios de vérification sont documentés."
    ],
    "faq": [
      [
        "Peut-on commencer sur un seul canal ?",
        "Oui. Un premier canal permet de vérifier les besoins et la qualité du relais avant d’étendre le périmètre."
      ],
      [
        "Comment modifions-nous les réponses ?",
        "Nous convenons d’une façon de mettre à jour les réponses utiles et de vérifier leur publication."
      ],
      [
        "Faut-il utiliser un modèle génératif ?",
        "Cela dépend des questions. Certaines réponses sont mieux couvertes par des règles ou des réponses approuvées."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "crm-development": {
    "title": "Développement de CRM sur mesure | MrSeo.tech",
    "description": "Nous construisons un CRM autour de vos étapes de vente, de vos responsabilités et des données utiles. Les intégrations sont cadrées avec vos outils existants.",
    "kicker": "Développement de CRM sur mesure",
    "hero": [
      "CRM sur mesure pour entreprises.",
      "Retrouvez le bon dossier au bon moment."
    ],
    "lead": "Nous construisons un CRM autour de vos étapes de vente, de vos responsabilités et des données utiles. Les intégrations sont cadrées avec vos outils existants.",
    "intro": "Les demandes se retrouvent en double",
    "introText": "Des fiches, étapes et permissions testées, avec des règles de reprise de données validées.",
    "problems": [
      [
        "Les demandes se retrouvent en double",
        "Une même personne écrit ou appelle depuis plusieurs canaux.",
        "Nous définissons des règles de rapprochement et de traitement des doublons."
      ],
      [
        "Les relances passent à la trappe",
        "Les commerciaux n’ont pas tous le même suivi.",
        "Nous organisons les étapes, les responsables et les rappels utiles."
      ],
      [
        "Les accès sont mal définis",
        "Des équipes voient plus de données qu’elles ne doivent gérer.",
        "Nous réglons les droits par rôle et testons les accès avec des cas représentatifs."
      ]
    ],
    "process": [
      [
        "Cadrage — les demandes se retrouvent en double",
        "Nous définissons des règles de rapprochement et de traitement des doublons."
      ],
      [
        "Intervention — les relances passent à la trappe",
        "Nous organisons les étapes, les responsables et les rappels utiles."
      ],
      [
        "Vérification — les accès sont mal définis",
        "Nous réglons les droits par rôle et testons les accès avec des cas représentatifs."
      ]
    ],
    "outcomes": [
      [
        "Un CRM aligné sur vos étapes commerciales",
        "Des fiches, étapes et permissions testées, avec des règles de reprise de données validées."
      ],
      [
        "Les relances passent à la trappe",
        "Nous organisons les étapes, les responsables et les rappels utiles."
      ],
      [
        "Les accès sont mal définis",
        "Nous réglons les droits par rôle et testons les accès avec des cas représentatifs."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Une même personne écrit ou appelle depuis plusieurs canaux.",
      "Nous définissons des règles de rapprochement et de traitement des doublons.",
      "Des fiches, étapes et permissions testées, avec des règles de reprise de données validées."
    ],
    "faq": [
      [
        "Peut-on conserver des données existantes ?",
        "Oui, après vérification de la qualité, des formats et des droits liés aux données."
      ],
      [
        "Faut-il développer toutes les fonctions au départ ?",
        "Nous priorisons le parcours principal pour tester son usage avant de compléter les fonctions."
      ],
      [
        "Peut-on relier les formulaires du site ?",
        "Oui lorsqu’ils fournissent les données prévues. Nous testons l’arrivée des demandes et le traitement des doublons."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "client-portals": {
    "title": "Création de portail client et extranet B2B | MrSeo.tech",
    "description": "Nous développons un espace connecté pour que chaque client retrouve ses documents, demandes et commandes selon des droits vérifiés.",
    "kicker": "Création de portail client et extranet B2B",
    "hero": [
      "Portail client et extranet B2B.",
      "Donnez accès aux bons documents et suivis."
    ],
    "lead": "Nous développons un espace connecté pour que chaque client retrouve ses documents, demandes et commandes selon des droits vérifiés.",
    "intro": "Votre équipe renvoie les mêmes documents",
    "introText": "Les parcours convenus, les sources de données et les permissions sont validés avant ouverture.",
    "problems": [
      [
        "Votre équipe renvoie les mêmes documents",
        "Les clients doivent demander des fichiers qui existent déjà.",
        "Nous identifions les documents à afficher et leurs sources."
      ],
      [
        "Les mises à jour restent dans vos outils",
        "Les clients ne voient pas le progrès de leur dossier.",
        "Nous définissons les statuts à partager et testons leur transmission."
      ],
      [
        "Des comptes doivent rester isolés",
        "Plusieurs entreprises utilisent le même portail.",
        "Nous définissons les rôles et vérifions les restrictions d’accès dossier par dossier."
      ]
    ],
    "process": [
      [
        "Cadrage — votre équipe renvoie les mêmes documents",
        "Nous identifions les documents à afficher et leurs sources."
      ],
      [
        "Intervention — les mises à jour restent dans vos outils",
        "Nous définissons les statuts à partager et testons leur transmission."
      ],
      [
        "Vérification — des comptes doivent rester isolés",
        "Nous définissons les rôles et vérifions les restrictions d’accès dossier par dossier."
      ]
    ],
    "outcomes": [
      [
        "Un espace client testé avec des profils distincts",
        "Les parcours convenus, les sources de données et les permissions sont validés avant ouverture."
      ],
      [
        "Les mises à jour restent dans vos outils",
        "Nous définissons les statuts à partager et testons leur transmission."
      ],
      [
        "Des comptes doivent rester isolés",
        "Nous définissons les rôles et vérifions les restrictions d’accès dossier par dossier."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Les clients doivent demander des fichiers qui existent déjà.",
      "Nous identifions les documents à afficher et leurs sources.",
      "Les parcours convenus, les sources de données et les permissions sont validés avant ouverture."
    ],
    "faq": [
      [
        "Le portail se connecte-t-il à notre CRM ?",
        "Nous vérifions l’interface et les données disponibles avant de convenir des informations à synchroniser."
      ],
      [
        "Les clients peuvent-ils télécharger des documents ?",
        "Oui, si cela fait partie du périmètre et si les règles d’accès sont définies."
      ],
      [
        "Peut-on le tester avec quelques clients ?",
        "Nous pouvons convenir d’un pilote avec des droits, documents et scénarios précis."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "business-dashboards": {
    "title": "Tableaux de bord et reporting automatisé | MrSeo.tech",
    "description": "Nous rassemblons les données utiles dans un rapport conçu pour les décisions de votre équipe. Les chiffres sont rapprochés des sources et actualisés au rythme convenu.",
    "kicker": "Tableaux de bord et reporting automatisé",
    "hero": [
      "Tableaux de bord pour entreprises.",
      "Prenez vos décisions avec des chiffres clairs."
    ],
    "lead": "Nous rassemblons les données utiles dans un rapport conçu pour les décisions de votre équipe. Les chiffres sont rapprochés des sources et actualisés au rythme convenu.",
    "intro": "Les chiffres diffèrent entre les rapports",
    "introText": "Les sources, règles de calcul et délais de mise à jour sont documentés. Les indicateurs sont testés sur des cas comparables.",
    "problems": [
      [
        "Les chiffres diffèrent entre les rapports",
        "Ventes et marketing ne définissent pas la même conversion.",
        "Nous convenons d’une définition et vérifions l’écart sur une période."
      ],
      [
        "La préparation du rapport prend trop de temps",
        "Les données doivent être exportées et rapprochées à la main.",
        "Nous automatisons les sources justifiées et signalons les mises à jour incomplètes."
      ],
      [
        "Le tableau montre trop d’indicateurs",
        "Les utilisateurs peinent à identifier l’action à prendre.",
        "Nous adaptons les vues aux décisions et aux responsabilités de chaque équipe."
      ]
    ],
    "process": [
      [
        "Cadrage — les chiffres diffèrent entre les rapports",
        "Nous convenons d’une définition et vérifions l’écart sur une période."
      ],
      [
        "Intervention — la préparation du rapport prend trop de temps",
        "Nous automatisons les sources justifiées et signalons les mises à jour incomplètes."
      ],
      [
        "Vérification — le tableau montre trop d’indicateurs",
        "Nous adaptons les vues aux décisions et aux responsabilités de chaque équipe."
      ]
    ],
    "outcomes": [
      [
        "Un rapport avec des chiffres traçables",
        "Les sources, règles de calcul et délais de mise à jour sont documentés. Les indicateurs sont testés sur des cas comparables."
      ],
      [
        "La préparation du rapport prend trop de temps",
        "Nous automatisons les sources justifiées et signalons les mises à jour incomplètes."
      ],
      [
        "Le tableau montre trop d’indicateurs",
        "Nous adaptons les vues aux décisions et aux responsabilités de chaque équipe."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Ventes et marketing ne définissent pas la même conversion.",
      "Nous convenons d’une définition et vérifions l’écart sur une période.",
      "Les sources, règles de calcul et délais de mise à jour sont documentés. Les indicateurs sont testés sur des cas comparables."
    ],
    "faq": [
      [
        "Pouvez-vous reprendre notre outil actuel ?",
        "Oui, selon les sources, formats et droits dont dispose votre équipe."
      ],
      [
        "Peut-on réunir l’acquisition et les ventes ?",
        "Oui, si les données permettent un rapprochement fiable. Nous signalons les limites d’attribution."
      ],
      [
        "Qui reçoit les alertes ?",
        "Nous convenons des personnes qui doivent être informées d’un écart ou d’une source indisponible."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "analytics": {
    "title": "Agence web analytics et analyse des données | MrSeo.tech",
    "description": "Nous relions les visites, les campagnes et les demandes reçues pour répondre à des questions métier. Les rapports distinguent les données fiables des chiffres à confirmer.",
    "kicker": "Agence web analytics et analyse des données",
    "hero": [
      "Analyse web pour entreprises.",
      "Comprenez d’où viennent vos demandes."
    ],
    "lead": "Nous relions les visites, les campagnes et les demandes reçues pour répondre à des questions métier. Les rapports distinguent les données fiables des chiffres à confirmer.",
    "intro": "Le trafic ne correspond pas aux demandes",
    "introText": "Vous disposez d’indicateurs définis, d’un relevé des limites et d’actions à vérifier.",
    "problems": [
      [
        "Le trafic ne correspond pas aux demandes",
        "Certaines actions sont mesurées plusieurs fois ou de façon trop large.",
        "Nous comparons les mesures aux événements et sources disponibles."
      ],
      [
        "Les canaux sont mal identifiés",
        "Des liens arrivent sans marquage ou avec des noms incohérents.",
        "Nous convenons d’une nomenclature et vérifions les parcours représentatifs."
      ],
      [
        "Votre rapport ne débouche sur aucune décision",
        "Les indicateurs sont nombreux mais ne répondent pas aux questions de l’équipe.",
        "Nous proposons des lectures séparées par objectif et une priorité pour chaque problème utile."
      ]
    ],
    "process": [
      [
        "Cadrage — le trafic ne correspond pas aux demandes",
        "Nous comparons les mesures aux événements et sources disponibles."
      ],
      [
        "Intervention — les canaux sont mal identifiés",
        "Nous convenons d’une nomenclature et vérifions les parcours représentatifs."
      ],
      [
        "Vérification — votre rapport ne débouche sur aucune décision",
        "Nous proposons des lectures séparées par objectif et une priorité pour chaque problème utile."
      ]
    ],
    "outcomes": [
      [
        "Des mesures interprétables pour suivre l’acquisition",
        "Vous disposez d’indicateurs définis, d’un relevé des limites et d’actions à vérifier."
      ],
      [
        "Les canaux sont mal identifiés",
        "Nous convenons d’une nomenclature et vérifions les parcours représentatifs."
      ],
      [
        "Votre rapport ne débouche sur aucune décision",
        "Nous proposons des lectures séparées par objectif et une priorité pour chaque problème utile."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Certaines actions sont mesurées plusieurs fois ou de façon trop large.",
      "Nous comparons les mesures aux événements et sources disponibles.",
      "Vous disposez d’indicateurs définis, d’un relevé des limites et d’actions à vérifier."
    ],
    "faq": [
      [
        "Configurez-vous également GA4 ?",
        "Oui, comme chantier distinct lorsque les événements ou leurs déclencheurs doivent être mis en place."
      ],
      [
        "Pouvez-vous reprendre des rapports existants ?",
        "Oui. Nous vérifions leurs sources et définitions avant de réutiliser des chiffres."
      ],
      [
        "Comment prenez-vous en compte le consentement ?",
        "Nous vérifions les comportements observés et les limites sur les mesures, selon les règles que vous utilisez."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  },
  "ga4-conversions": {
    "title": "Configuration GA4, GTM et suivi des conversions | MrSeo.tech",
    "description": "Nous définissons et testons la remontée des demandes, achats et actions utiles entre votre site, Google Tag Manager, GA4 et les outils publicitaires convenus.",
    "kicker": "Configuration GA4, GTM et suivi des conversions",
    "hero": [
      "Configuration GA4 et GTM.",
      "Mesurez les actions qui aboutissent."
    ],
    "lead": "Nous définissons et testons la remontée des demandes, achats et actions utiles entre votre site, Google Tag Manager, GA4 et les outils publicitaires convenus.",
    "intro": "Une conversion est comptée deux fois",
    "introText": "Les événements, paramètres et règles de déclenchement sont documentés, avec les résultats de tests sur les parcours convenus.",
    "problems": [
      [
        "Une conversion est comptée deux fois",
        "Le rechargement d’une confirmation relance les balises.",
        "Nous vérifions le déclenchement et utilisons les identifiants disponibles pour éviter les doublons."
      ],
      [
        "Les campagnes ne récupèrent pas les actions utiles",
        "Le compte Ads optimise des clics au lieu des demandes reçues.",
        "Nous définissons les conversions de référence et testons leur remontée."
      ],
      [
        "Le consentement change le comportement",
        "Les balises ne réagissent pas comme prévu au choix du visiteur.",
        "Nous vérifions les configurations et documentons les différents parcours de consentement."
      ]
    ],
    "process": [
      [
        "Cadrage — une conversion est comptée deux fois",
        "Nous vérifions le déclenchement et utilisons les identifiants disponibles pour éviter les doublons."
      ],
      [
        "Intervention — les campagnes ne récupèrent pas les actions utiles",
        "Nous définissons les conversions de référence et testons leur remontée."
      ],
      [
        "Vérification — le consentement change le comportement",
        "Nous vérifions les configurations et documentons les différents parcours de consentement."
      ]
    ],
    "outcomes": [
      [
        "Un plan de marquage vérifié",
        "Les événements, paramètres et règles de déclenchement sont documentés, avec les résultats de tests sur les parcours convenus."
      ],
      [
        "Les campagnes ne récupèrent pas les actions utiles",
        "Nous définissons les conversions de référence et testons leur remontée."
      ],
      [
        "Le consentement change le comportement",
        "Nous vérifions les configurations et documentons les différents parcours de consentement."
      ]
    ],
    "example": [
      "SITUATION COURANTE",
      "Le rechargement d’une confirmation relance les balises.",
      "Nous vérifions le déclenchement et utilisons les identifiants disponibles pour éviter les doublons.",
      "Les événements, paramètres et règles de déclenchement sont documentés, avec les résultats de tests sur les parcours convenus."
    ],
    "faq": [
      [
        "Pouvez-vous corriger une configuration en place ?",
        "Oui. Nous reprenons les mesures existantes et vérifions les écarts avant de remplacer des balises."
      ],
      [
        "Intervenez-vous après une refonte ?",
        "Oui. Nous vérifions les déclencheurs, formulaires et pages qui ont changé."
      ],
      [
        "Le réglage assure-t-il la conformité ?",
        "Nous pouvons tester le comportement technique prévu. Vos décisions de collecte et leur validation restent dans le périmètre de votre organisation."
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
    "cta": "Parlons de votre projet",
    "risk": "Les changements et les critères de vérification sont convenus avant l’intervention."
  }
}
MRSEO_FR_MARKET
 ,true,512,JSON_THROW_ON_ERROR);
}
