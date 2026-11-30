<?php
if(!defined('ABSPATH'))exit;
/** UK-specific commercial clusters validated with Serpstat search demand and SERPs. */
function mrseo_en_gb_part5(){static $data=null;if($data!==null)return $data;
 $raw=<<<'MRSEO_GB_PART5'
{
  "technical-seo": {
    "title": "Technical SEO Agency & Services UK",
    "kicker": "TECHNICAL SEO",
    "scene": "technical-seo",
    "headline": [
      "Technical SEO services.",
      "Fix barriers to crawling and indexing."
    ],
    "lead": "We implement and verify technical SEO improvements for websites and online shops. Unlike a one-off SEO audit, this service covers the agreed corrections, controlled releases and checks after implementation.",
    "pains": [
      [
        "Important pages remain excluded",
        "Canonical, robots or rendering issues prevent discovery."
      ],
      [
        "Crawling is wasted on duplicate URLs",
        "Filters and parameters create unnecessary crawl paths."
      ],
      [
        "Releases introduce new SEO faults",
        "Template changes or migrations break previously working pages."
      ]
    ],
    "benefits": [
      [
        "Prioritise evidence-backed fixes",
        "Review crawl data, Search Console and affected templates against business priorities."
      ],
      [
        "Implement agreed technical changes",
        "Work on canonicals, redirects, crawl paths, structured data and rendering where appropriate."
      ],
      [
        "Verify deployment and monitor",
        "Re-crawl affected URLs and record indexation and performance signals without promising rankings."
      ]
    ],
    "result": "A documented technical SEO implementation with verified changes, rollback considerations and a monitoring plan.",
    "faq": [
      [
        "How is this different from an audit?",
        "An audit identifies and prioritises problems; this service implements and verifies agreed changes."
      ],
      [
        "Can you work with our developers?",
        "Yes. We can supply actionable specifications or implement within agreed access."
      ],
      [
        "When will rankings improve?",
        "Search engines decide crawling and ranking; we report evidence, not guaranteed positions."
      ]
    ],
    "related": [
      [
        "seo-audit",
        "Technical SEO audit"
      ],
      [
        "ecommerce-seo",
        "Ecommerce SEO"
      ]
    ],
    "description": "Technical SEO services for UK businesses: crawlability, indexing, redirects, structured data and verified implementation after an audit.",
    "button": "Discuss technical SEO",
    "foot": "Crawl · Fix · Verify",
    "sectionTitle": "Fix what holds your site back. <em>Verify the work.</em>",
    "ctaTitle": "Need more than an audit? <em>Agree the implementation.</em>",
    "ctaLead": "Share the affected URLs, platform and available crawl or Search Console evidence.",
    "scenelabel": "Illustrative technical seo workflow, not client data"
  },
  "shopify-seo": {
    "title": "Shopify SEO Agency & Services UK",
    "kicker": "SHOPIFY SEO",
    "scene": "shopify-seo",
    "headline": [
      "Shopify SEO for online shops.",
      "Help buyers find the right collections."
    ],
    "lead": "We optimise Shopify shops around category and product demand, collection architecture, internal links and theme-level SEO. We separate organic search work from Shopify development and paid advertising, with changes tested on the agreed store.",
    "pains": [
      [
        "Collections compete with one another",
        "Similar collections target the same searches without a clear purpose."
      ],
      [
        "Product variants create unclear paths",
        "Product and collection links may lead to duplicate or less useful URLs."
      ],
      [
        "Theme or app changes affect discovery",
        "Metadata, rendering and links can change when a theme or app is updated."
      ]
    ],
    "benefits": [
      [
        "Map collections to buying intent",
        "Review UK search demand and assign meaningful product and collection pages."
      ],
      [
        "Improve storefront SEO",
        "Work on collection copy, titles, navigation, canonical signals and theme issues within Shopify constraints."
      ],
      [
        "Check the resulting storefront",
        "Validate changed URLs, crawl paths and measurement against agreed organic search objectives."
      ]
    ],
    "result": "A prioritised Shopify SEO plan with implemented agreed storefront improvements and documented organic-search checks.",
    "faq": [
      [
        "Is this Shopify development?",
        "No. This service focuses on organic search; custom theme and shop development are scoped separately."
      ],
      [
        "Can you optimise an existing store?",
        "Yes, after reviewing its collection structure, theme and available data."
      ],
      [
        "Do you promise sales or rankings?",
        "No. We improve measurable foundations and report actual performance."
      ]
    ],
    "related": [
      [
        "ecommerce-seo",
        "Ecommerce SEO agency"
      ],
      [
        "woocommerce-shopify-stores",
        "Shopify and WooCommerce development"
      ]
    ],
    "description": "Shopify SEO agency for UK online shops: collection and product optimisation, technical SEO, internal links and verified storefront improvements.",
    "button": "Discuss Shopify SEO",
    "foot": "Collections · Products · Search",
    "sectionTitle": "Build a discoverable Shopify catalogue. <em>Connect demand to products.</em>",
    "ctaTitle": "Want more relevant organic traffic? <em>Start with your collections.</em>",
    "ctaLead": "Send your Shopify URL and the categories that matter most.",
    "scenelabel": "Illustrative shopify seo workflow, not client data"
  },
  "ai-search-optimization": {
    "title": "AI SEO Agency & AI Search Optimisation UK",
    "kicker": "AI SEARCH OPTIMISATION",
    "scene": "ai-search-optimization",
    "headline": [
      "AI SEO & search optimisation.",
      "Make your expertise easier to understand."
    ],
    "lead": "We help businesses improve how their website communicates its services, evidence and expertise for conventional search and AI-assisted discovery. We review relevant questions, sources and technical accessibility, then agree changes that are useful to real readers.",
    "pains": [
      [
        "Answers omit important business information",
        "Service pages lack clear explanations, evidence or consistent entity details."
      ],
      [
        "AI-generated answers are hard to assess",
        "Mentions and citations differ by query, system and time."
      ],
      [
        "Content is written for algorithms rather than people",
        "Generic claims and repetitive articles do not establish useful expertise."
      ]
    ],
    "benefits": [
      [
        "Review relevant questions and sources",
        "Sample AI-assisted and traditional search results for an agreed set of queries."
      ],
      [
        "Improve useful source material",
        "Clarify service information, original evidence, structured data and internal links where justified."
      ],
      [
        "Track observable visibility",
        "Record dated samples of mentions and citations with limitations; avoid attributing changes without evidence."
      ]
    ],
    "result": "A documented AI-search visibility baseline and agreed content and technical improvements, with repeatable observation of relevant questions.",
    "faq": [
      [
        "Can you guarantee a ChatGPT citation?",
        "No. AI and search systems select their own sources and outputs."
      ],
      [
        "Is GEO separate from SEO?",
        "There is overlap. We combine sound search foundations with explicit evaluation of AI-assisted answers."
      ],
      [
        "Will you publish AI-generated articles in bulk?",
        "No. Content should answer genuine questions and be reviewed for accuracy and usefulness."
      ]
    ],
    "related": [
      [
        "technical-seo",
        "Technical SEO"
      ],
      [
        "seo",
        "SEO agency"
      ]
    ],
    "description": "AI SEO and generative engine optimisation for UK businesses: question research, source quality, technical accessibility and monitored AI search visibility.",
    "button": "Discuss AI search",
    "foot": "Questions · Sources · Answers",
    "sectionTitle": "Make useful expertise discoverable. <em>Measure what can be observed.</em>",
    "ctaTitle": "Explore AI search visibility. <em>Start with real customer questions.</em>",
    "ctaLead": "Tell us which services and questions you want to be visible for.",
    "scenelabel": "Illustrative ai search optimisation workflow, not client data"
  },
  "white-label-seo": {
    "title": "White Label SEO Services for UK Agencies",
    "kicker": "WHITE LABEL SEO",
    "scene": "white-label-seo",
    "headline": [
      "White label SEO for agencies.",
      "Extend capacity without losing client ownership."
    ],
    "lead": "We provide scoped SEO delivery for agencies that need technical analysis, on-page work or ecommerce optimisation under an agreed white label arrangement. The agency retains client ownership, and reporting, access, confidentiality and approval boundaries are agreed before work starts.",
    "pains": [
      [
        "Your team has more work than capacity",
        "Audits and implementation tasks accumulate across client accounts."
      ],
      [
        "External delivery is difficult to review",
        "Unclear scopes and generic reports create rework for account managers."
      ],
      [
        "Client confidentiality matters",
        "Access and communication need clear ownership and permissions."
      ]
    ],
    "benefits": [
      [
        "Agree delivery and review standards",
        "Set the tasks, outputs, acceptance criteria and communication channel."
      ],
      [
        "Deliver auditable SEO work",
        "Provide evidence-backed audits, recommendations or approved implementation with change records."
      ],
      [
        "Hand work back to your agency",
        "Supply agreed reporting and documentation without bypassing the client relationship."
      ]
    ],
    "result": "An agreed white label SEO delivery arrangement with documented tasks, reviewable outputs and defined confidentiality boundaries.",
    "faq": [
      [
        "Can we keep our branding?",
        "Yes, reporting and communication format can be agreed as part of the engagement."
      ],
      [
        "Do you contact our clients?",
        "Only if authorised and explicitly agreed."
      ],
      [
        "Can we start with one project?",
        "Yes. A scoped pilot can establish delivery quality and working arrangements."
      ]
    ],
    "related": [
      [
        "technical-seo",
        "Technical SEO delivery"
      ],
      [
        "ecommerce-seo",
        "Ecommerce SEO delivery"
      ]
    ],
    "description": "White label SEO for UK agencies: scoped technical SEO, ecommerce optimisation and reporting with agreed confidentiality and client ownership.",
    "button": "Discuss agency partnership",
    "foot": "Agency · Delivery · Review",
    "sectionTitle": "Extend your team's capacity. <em>Keep control of delivery.</em>",
    "ctaTitle": "Need a reliable SEO delivery partner? <em>Define the first project.</em>",
    "ctaLead": "Share your typical scope, review process and required turnaround.",
    "scenelabel": "Illustrative white label seo workflow, not client data"
  },
  "google-search-ads": {
    "title": "Paid Search Agency & Google Search Ads Management UK",
    "kicker": "PAID SEARCH · GOOGLE ADS",
    "scene": "paid-search",
    "headline": [
      "Paid search management.",
      "Turn relevant searches into useful enquiries."
    ],
    "lead": "We set up and manage Google Search campaigns around commercially relevant queries, service areas and landing pages. Paid search is distinct from Shopping and Performance Max: we focus on search keywords, adverts, query quality and verified conversion tracking.",
    "pains": [
      [
        "Search terms are not relevant",
        "Budget goes to queries for jobs, free information or unrelated products."
      ],
      [
        "Adverts and landing pages disagree",
        "The offer after a click does not answer the searcher's need."
      ],
      [
        "Cost per enquiry is misleading",
        "Duplicate or low-quality conversion events distort optimisation."
      ]
    ],
    "benefits": [
      [
        "Research paid search intent",
        "Agree keyword groups, negative keywords, coverage and campaign structure."
      ],
      [
        "Build relevant adverts and landing links",
        "Connect each ad group to a clear offer, with tracking and settings checked before launch."
      ],
      [
        "Optimise search terms and outcomes",
        "Review spend, search terms and genuine enquiries against agreed economics."
      ]
    ],
    "result": "A managed Google Search campaign structure with documented keyword choices, tested conversions and transparent optimisation decisions.",
    "faq": [
      [
        "Is paid search the same as PPC?",
        "Paid search is one PPC channel; this service focuses on search campaigns rather than Shopping or PMax."
      ],
      [
        "Is media spend included?",
        "No. The advertising budget and management fee are agreed separately."
      ],
      [
        "Can you review existing Search campaigns?",
        "Yes, after obtaining authorised access and agreeing the scope."
      ]
    ],
    "related": [
      [
        "google-ads",
        "Google Ads management"
      ],
      [
        "google-ads-audit",
        "Google Ads audit"
      ]
    ],
    "description": "Paid search agency for UK businesses: Google Search campaign management, keyword research, negative keywords, adverts and verified conversions.",
    "button": "Discuss paid search",
    "foot": "Query · Advert · Enquiry",
    "sectionTitle": "Reach relevant demand. <em>Measure real enquiries.</em>",
    "ctaTitle": "Need better search campaigns? <em>Review your paid search.</em>",
    "ctaLead": "Share your service areas, campaign goals and advertising budget.",
    "scenelabel": "Illustrative paid search · google ads workflow, not client data"
  },
  "ai-agents": {
    "title": "AI Automation Services & AI Agent Development UK",
    "kicker": "AI AUTOMATION",
    "scene": "ai-automation",
    "headline": [
      "AI automation & agent development.",
      "Use AI where it adds measurable value."
    ],
    "lead": "We assess business workflows and develop scoped AI-assisted automation and agents where appropriate. We agree inputs, permitted actions, human approval, data handling and failure controls before connecting an assistant to business systems.",
    "pains": [
      [
        "Staff repeatedly process similar requests",
        "Manual classification and drafting consume time that could go to customer work."
      ],
      [
        "AI outputs cannot be trusted blindly",
        "Models may produce inaccurate answers or act outside the intended workflow."
      ],
      [
        "Tools do not connect reliably",
        "Access, permissions and system failures can interrupt automation."
      ]
    ],
    "benefits": [
      [
        "Select a bounded use case",
        "Map the workflow and decide whether rules, AI or a combination fits."
      ],
      [
        "Implement controlled agent actions",
        "Use authorised interfaces, validation, approval steps and clear limits on actions."
      ],
      [
        "Test edge cases and supervision",
        "Evaluate representative inputs, errors, escalation and rollback before rollout."
      ]
    ],
    "result": "A scoped AI automation or agent workflow with documented permissions, test cases, human oversight and failure handling.",
    "faq": [
      [
        "Do all automations need AI?",
        "No. Rules and standard integrations are often more reliable for predictable tasks."
      ],
      [
        "Can agents change live data?",
        "Only within explicitly agreed permissions and approval controls."
      ],
      [
        "Can AI replace our entire team?",
        "We scope specific workflows and assess their results rather than make blanket replacement claims."
      ]
    ],
    "related": [
      [
        "business-automation",
        "Business process automation"
      ],
      [
        "chatbot-development",
        "Chatbot development"
      ]
    ],
    "description": "AI automation services for UK businesses: scoped AI agents, workflow integrations, human approval, validation and monitored implementation.",
    "button": "Discuss AI automation",
    "foot": "Input · Approval · Action",
    "sectionTitle": "Automate the right work. <em>Keep people in control.</em>",
    "ctaTitle": "Considering AI agents? <em>Start with a bounded workflow.</em>",
    "ctaLead": "Describe the repetitive task, systems, data and decisions involved.",
    "scenelabel": "Illustrative ai automation workflow, not client data"
  },
  "chatbot-development": {
    "title": "Chatbot Development Agency UK",
    "kicker": "CHATBOT DEVELOPMENT",
    "scene": "chatbot-development",
    "headline": [
      "Chatbot development.",
      "Help customers find accurate answers."
    ],
    "lead": "We design chatbots for defined customer support and enquiry journeys, using approved business information and an agreed route to human staff. We choose rule-based or AI-assisted approaches based on the task, accuracy requirements and integration constraints.",
    "pains": [
      [
        "Routine questions occupy staff",
        "People repeatedly ask about delivery, opening times or available services."
      ],
      [
        "Generic answers frustrate customers",
        "A chatbot that guesses can give incorrect prices or misleading advice."
      ],
      [
        "Enquiries are lost between channels",
        "Conversations need a reliable handover to the correct team."
      ]
    ],
    "benefits": [
      [
        "Map approved questions and answers",
        "Identify useful conversation paths, information sources and limits."
      ],
      [
        "Implement the agreed bot",
        "Connect permitted knowledge and systems, with safe fallback responses."
      ],
      [
        "Test handover and accuracy",
        "Check representative questions, unsupported requests and transfer to staff."
      ]
    ],
    "result": "A tested chatbot with agreed conversation journeys, approved information sources, escalation and a documented maintenance process.",
    "faq": [
      [
        "Can a chatbot use our product catalogue?",
        "Yes, if the data is accessible and rules for its use are agreed."
      ],
      [
        "Does every bot use generative AI?",
        "No. We choose a suitable approach and test its limitations."
      ],
      [
        "Can visitors reach a person?",
        "We agree a clear escalation route for requests the bot cannot resolve."
      ]
    ],
    "related": [
      [
        "ai-agents",
        "AI automation services"
      ],
      [
        "api-integrations",
        "API integration services"
      ]
    ],
    "description": "Chatbot development for UK businesses: customer support and enquiry bots, approved knowledge, tested integrations and human handover.",
    "button": "Discuss a chatbot",
    "foot": "Question · Answer · Handover",
    "sectionTitle": "Answer useful questions. <em>Know when to hand over.</em>",
    "ctaTitle": "Want a chatbot that helps customers? <em>Define its job first.</em>",
    "ctaLead": "Share the questions customers ask and the systems the bot needs to connect.",
    "scenelabel": "Illustrative chatbot development workflow, not client data"
  },
  "payment-integration": {
    "title": "Payment Gateway Integration Services UK",
    "kicker": "PAYMENT INTEGRATION",
    "scene": "payment-integration",
    "headline": [
      "Payment gateway integration.",
      "Connect checkout to verified order status."
    ],
    "lead": "We implement scoped payment gateway integrations for websites and business applications using the selected provider's supported interfaces. We focus on reliable checkout, authenticated notifications, order reconciliation and controlled testing rather than providing merchant acquiring services.",
    "pains": [
      [
        "Payments and order statuses disagree",
        "Successful payments may not update the order record correctly."
      ],
      [
        "Retries create duplicate transactions",
        "Repeated callbacks or uncertain responses need safe handling."
      ],
      [
        "Checkout changes are risky",
        "Unsupported integrations or missing tests can disrupt legitimate purchases."
      ]
    ],
    "benefits": [
      [
        "Review provider and checkout requirements",
        "Agree supported payment methods, sandbox access and the order lifecycle."
      ],
      [
        "Implement the approved integration",
        "Use provider-supported flows, authenticated callbacks and idempotent status changes."
      ],
      [
        "Test successful and failed payments",
        "Verify sandbox scenarios, refunds where scoped and reconciliation before rollout."
      ]
    ],
    "result": "A tested payment gateway integration with documented checkout, status mapping, exception handling and agreed release criteria.",
    "faq": [
      [
        "Do you provide payment accounts?",
        "No. The merchant chooses and contracts with the payment provider."
      ],
      [
        "Can you integrate Stripe or another gateway?",
        "We assess supported APIs, account access and platform requirements before quoting."
      ],
      [
        "Do you store card details?",
        "We prefer supported hosted or tokenised flows; applicable compliance obligations are agreed separately."
      ]
    ],
    "related": [
      [
        "api-integrations",
        "API integration services"
      ],
      [
        "online-shop-development",
        "Ecommerce development"
      ]
    ],
    "description": "Payment gateway integration services for UK websites and apps: supported checkout flows, verified callbacks, order reconciliation and sandbox testing.",
    "button": "Discuss payment integration",
    "foot": "Checkout · Gateway · Order",
    "sectionTitle": "Connect payments reliably. <em>Verify every status.</em>",
    "ctaTitle": "Need a payment integration? <em>Start with your checkout flow.</em>",
    "ctaLead": "Share the platform, chosen provider and required payment scenarios.",
    "scenelabel": "Illustrative payment integration workflow, not client data"
  }
}
MRSEO_GB_PART5;
 return $data=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
}
