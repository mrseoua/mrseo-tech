<?php
/** Five UK service pages: original British commercial content, not literal translations. */
if(!defined('ABSPATH'))exit;
function mrseo_en_gb_part1(){
 static $data=null;if($data!==null)return $data;
 $raw=<<<'MRSEO_GB_PART1'
{
  "local-business-websites": {
    "title": "Small Business Web Design UK",
    "kicker": "LOCAL BUSINESS WEBSITE DESIGN",
    "scene": "local",
    "headline": [
      "Need more local enquiries?",
      "Make it easy to choose you."
    ],
    "lead": "We build websites that help local customers find your services, understand your coverage and get in touch on their phones. From service pages to booking forms, we make the path to an enquiry straightforward.",
    "pains": [
      [
        "Your information is scattered",
        "Visitors have to check several profiles to find your services, hours and contact details."
      ],
      [
        "The mobile enquiry journey is awkward",
        "Telephone links, directions or booking forms are difficult to use on a phone."
      ],
      [
        "New customers cannot judge the business",
        "There is little information about what is offered, where you operate or how an appointment works."
      ]
    ],
    "sectionTitle": "Make it easy to find you. <em>Make it easy to get in touch.</em>",
    "benefits": [
      [
        "Plan the information people need",
        "Agree service pages, genuine coverage areas, opening times and contact options."
      ],
      [
        "Design mobile-first contact journeys",
        "Use readable service details, tap-to-call controls, directions and a short enquiry form."
      ],
      [
        "Test enquiries before handover",
        "Check contact links, opening-hours details and the destination of a test enquiry."
      ]
    ],
    "result": "A mobile-friendly local business website with clear services, useful location details and tested contact forms.",
    "faq": [
      [
        "Do I need a physical shopfront?",
        "No. We describe your real service model and areas accurately, without invented business addresses."
      ],
      [
        "Will the site automatically rank first locally?",
        "No. A well-structured website supports visibility, but local SEO is a separate ongoing service."
      ],
      [
        "Can I edit my opening times?",
        "Where the chosen content system supports it, we configure an appropriate editing route."
      ]
    ],
    "ctaTitle": "Need a stronger local presence? <em>Start with how customers contact you.</em>",
    "ctaLead": "Share your services, real coverage area and current website, if you have one.",
    "related": [
      [
        "local-seo",
        "Local SEO"
      ],
      [
        "service-websites",
        "Service business websites"
      ]
    ],
    "foot": "Services · Location · Enquiries",
    "description": "Local business website design for UK service providers: clear services, real opening hours, mobile contact options and working enquiry forms.",
    "button": "Plan my local website",
    "scenelabel": "Illustration of local business website design, not client data"
  },
  "landing-pages": {
    "title": "PPC Landing Page Design UK",
    "kicker": "PPC LANDING PAGE DESIGN",
    "scene": "landing",
    "headline": [
      "Paying for clicks?",
      "Give visitors a reason to enquire."
    ],
    "lead": "We design landing pages that match your adverts, explain your offer and make the next step clear. We test forms and conversion tracking so you can see whether the campaign brings business.",
    "pains": [
      [
        "The ad and page tell different stories",
        "Visitors expect one service but arrive at a page covering the whole business."
      ],
      [
        "Questions remain unanswered",
        "The offer, process or eligibility is unclear, so visitors cannot make an informed decision."
      ],
      [
        "The form makes contact difficult",
        "Calls to action are hard to spot, fields are excessive or submissions fail."
      ]
    ],
    "sectionTitle": "One relevant offer. <em>One straightforward next step.</em>",
    "benefits": [
      [
        "Match the page to the advertising intent",
        "Agree the audience, offer and information needed before writing the page."
      ],
      [
        "Make the decision simple",
        "Present service details, genuine proof where available, FAQs and a prominent contact route."
      ],
      [
        "Test mobile enquiries and events",
        "Check the form and any agreed conversion event before traffic is sent to the page."
      ]
    ],
    "result": "A campaign-specific landing page with a clear offer, tested forms and conversion tracking where included.",
    "faq": [
      [
        "Is a landing page the same as a full website?",
        "No. A landing page concentrates on one offer or campaign. A business website usually covers several services."
      ],
      [
        "Can you manage the PPC campaign too?",
        "Yes, but campaign management and landing page delivery have separate agreed scopes."
      ],
      [
        "Can this run on our current domain?",
        "Often it can. We first check the existing platform and technical constraints."
      ]
    ],
    "ctaTitle": "Getting clicks but few useful enquiries? <em>Show us the ad and page.</em>",
    "ctaLead": "Send the campaign offer and destination URL. We'll discuss what the landing page needs to do.",
    "related": [
      [
        "google-ads",
        "Google Ads management"
      ],
      [
        "service-websites",
        "Service business websites"
      ]
    ],
    "foot": "Offer · Trust · Enquiry",
    "description": "PPC landing pages for UK Google Ads campaigns: clear offers, mobile-first layouts, tested enquiry forms and optional conversion measurement.",
    "button": "Discuss a landing page",
    "scenelabel": "Illustration of ppc landing page design, not client data"
  },
  "corporate-websites": {
    "title": "Corporate Web Design UK",
    "kicker": "CORPORATE WEBSITE DESIGN",
    "scene": "corporate",
    "headline": [
      "Your business has grown.",
      "Has your website kept up?"
    ],
    "lead": "We build corporate websites that communicate what your company does, why customers should choose you and how to get in touch. Your team can keep important information up to date.",
    "pains": [
      [
        "The company's offer is hard to understand",
        "A busy homepage fails to explain which services are provided and for whom."
      ],
      [
        "Relevant evidence is difficult to find",
        "Visitors cannot easily locate genuine work examples, team information or contact details."
      ],
      [
        "Keeping content current is laborious",
        "Small page changes require developer intervention or repeated manual work."
      ]
    ],
    "sectionTitle": "Present your business clearly. <em>Make credible information easy to find.</em>",
    "benefits": [
      [
        "Create a useful structure",
        "Organise departments, services, audience types and approved portfolio material."
      ],
      [
        "Build a coherent responsive interface",
        "Use the company's real brand language with clear navigation and prominent contact paths."
      ],
      [
        "Plan practical content management",
        "Agree who can update pages and test important forms and layouts before launch."
      ]
    ],
    "result": "A responsive corporate website with clear service pages, tested contact routes and a practical editing system.",
    "faq": [
      [
        "Can we use our existing brand guidelines?",
        "Yes. We work from supplied brand assets and agreed design requirements."
      ],
      [
        "Can the website support multiple languages?",
        "Yes, provided each version has accurate content and a planned URL and SEO structure."
      ],
      [
        "Will you publish client names and case studies?",
        "Only where there is appropriate permission and a factual basis for the claims."
      ]
    ],
    "ctaTitle": "Does your website undersell the company? <em>Let's define what it should explain.</em>",
    "ctaLead": "Tell us your business areas, audiences and which information users struggle to find.",
    "related": [
      [
        "web-development",
        "Bespoke web development"
      ],
      [
        "seo",
        "SEO services"
      ]
    ],
    "foot": "Business · Expertise · Contact",
    "description": "Corporate website design for UK companies: clear services, genuine company information, mobile navigation and easy content management.",
    "button": "Discuss a corporate website",
    "scenelabel": "Illustration of corporate website design, not client data"
  },
  "website-redesign": {
    "title": "Website Redesign Services UK",
    "kicker": "WEBSITE REDESIGN",
    "scene": "redesign",
    "headline": [
      "Is your website costing you enquiries?",
      "Improve it without losing what works."
    ],
    "lead": "We identify confusing navigation, slow pages and awkward forms, then redesign the areas that need improvement. We protect valuable URLs and existing features as we make your website easier to use.",
    "pains": [
      [
        "The offer is buried in dated layouts",
        "People struggle to understand what you do or find an appropriate service."
      ],
      [
        "Mobile pages are frustrating",
        "Buttons, forms or navigation are awkward to operate on smaller screens."
      ],
      [
        "A redesign could create new problems",
        "Unplanned URL changes, lost content or broken forms may affect customers and organic search."
      ]
    ],
    "sectionTitle": "Improve the experience. <em>Protect what already works.</em>",
    "benefits": [
      [
        "Review the actual obstacles",
        "Look at priority pages, mobile interactions and the enquiry journey."
      ],
      [
        "Redesign with clear scope",
        "Agree prototypes and improve the sections that matter, not every page automatically."
      ],
      [
        "Verify critical continuity",
        "Check important URLs, redirects where needed and test forms and mobile layouts."
      ]
    ],
    "result": "Improved priority pages, tested mobile layouts and forms, with important search URLs protected through a migration plan.",
    "faq": [
      [
        "Do we need to migrate to another platform?",
        "Not necessarily. We first assess whether the current platform can support the required improvements."
      ],
      [
        "Will search rankings stay exactly the same?",
        "No one can guarantee that. We reduce avoidable risk by retaining key URLs and checking redirects and content."
      ],
      [
        "Can we start with mobile problems?",
        "Yes, if the evidence supports a limited mobile-first improvement project."
      ]
    ],
    "ctaTitle": "Ready to improve an ageing website? <em>Show us where it fails.</em>",
    "ctaLead": "Send the existing URL and examples of pages or forms customers find difficult.",
    "related": [
      [
        "seo-audit",
        "Technical SEO audit"
      ],
      [
        "wordpress-care",
        "WordPress maintenance"
      ]
    ],
    "foot": "Clarity · Mobile · Continuity",
    "description": "Website redesign for UK businesses: improve mobile layouts, navigation and enquiry forms while controlling URL and search migration risks.",
    "button": "Review my existing website",
    "scenelabel": "Illustration of website redesign, not client data"
  },
  "local-seo": {
    "title": "Local SEO Agency UK | Local SEO Services",
    "kicker": "LOCAL SEO · UNITED KINGDOM",
    "scene": "local-seo",
    "headline": [
      "Local customers are searching.",
      "Are they finding your competitors?"
    ],
    "lead": "We improve your service pages, local search relevance and eligible Google Business Profile so customers in the areas you serve can find and contact you. We track local visibility and enquiry signals.",
    "pains": [
      [
        "Relevant local searches miss your pages",
        "Customers use town or service terms that your website does not address clearly."
      ],
      [
        "Business details are inconsistent",
        "Opening hours, categories or contact details vary across the site and public profile."
      ],
      [
        "Visitors do not follow through",
        "They reach the profile or website but cannot easily call, find directions or ask a question."
      ]
    ],
    "sectionTitle": "Make your service relevant <em>where you genuinely operate.</em>",
    "benefits": [
      [
        "Review local search demand",
        "Check relevant queries, locations and the existing pages they reach."
      ],
      [
        "Fix confirmed information issues",
        "Agree updates to verified contact details, profile categories and important service pages."
      ],
      [
        "Check practical enquiry routes",
        "Measure available directions, calls and enquiry signals without claiming guaranteed rankings."
      ]
    ],
    "result": "Improved priority local pages and business information, with clear reporting on relevant searches and enquiries.",
    "faq": [
      [
        "Do we need an address in every town?",
        "No. We only work with genuine business locations or eligible service areas, never invented premises."
      ],
      [
        "Can you improve our Google Business Profile?",
        "Where the business is eligible and access is granted, we can review and support its settings."
      ],
      [
        "Can you guarantee a top Maps position?",
        "No. Results depend on relevance, distance, competition and other factors."
      ]
    ],
    "ctaTitle": "Want more relevant local enquiries? <em>Tell us where you work.</em>",
    "ctaLead": "Share your website, main services and actual locations or coverage areas.",
    "related": [
      [
        "local-business-websites",
        "Local business websites"
      ],
      [
        "seo-audit",
        "Technical SEO audit"
      ]
    ],
    "foot": "Area · Search · Contact",
    "description": "Local SEO for UK businesses: relevant service searches, Google Business Profile checks, accurate locations and better routes to enquiries.",
    "button": "Review local visibility",
    "scenelabel": "Illustration of local seo, not client data"
  }
}
MRSEO_GB_PART1;
 return $data=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
}
