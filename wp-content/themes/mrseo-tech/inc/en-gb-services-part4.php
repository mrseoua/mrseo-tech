<?php
if(!defined('ABSPATH'))exit;
/** Original Serpstat-informed British service copy. */
function mrseo_en_gb_part4(){static $data=null;if($data!==null)return $data;
 $raw=<<<'MRSEO_GB_PART4'
{
  "wordpress-development": {
    "title": "WordPress Development Agency UK",
    "kicker": "WORDPRESS DEVELOPMENT",
    "scene": "wordpress-development",
    "headline": [
      "Need a WordPress website built properly?",
      "Keep control of your content."
    ],
    "lead": "We develop WordPress websites around your customers and the people who manage the site. We agree the content model, page templates, integrations and editing workflow before choosing plugins or custom code.",
    "pains": [
      [
        "Editing is harder than it should be",
        "Staff rely on a developer for routine content changes."
      ],
      [
        "Too many plugins create conflicts",
        "A growing stack slows updates and complicates the site."
      ],
      [
        "A new design could damage search visibility",
        "Changing templates and URLs without planning risks losing useful pages."
      ]
    ],
    "benefits": [
      [
        "Design editable page templates",
        "Agree what staff can change and define reusable blocks around real content."
      ],
      [
        "Build the agreed functionality",
        "Choose maintainable code and necessary plugins, with staging and backups."
      ],
      [
        "Test and hand over",
        "Check mobile layouts, forms, redirects and the editor before launch."
      ]
    ],
    "result": "A tested WordPress build with agreed functionality, editable content templates and a documented handover.",
    "faq": [
      [
        "Do you use off-the-shelf themes?",
        "We compare suitable options with a bespoke theme, based on editing, performance and cost."
      ],
      [
        "Can you rebuild my existing site?",
        "Yes, with a URL and content migration plan agreed before changes."
      ],
      [
        "Does development include ongoing maintenance?",
        "Maintenance and support are separately scoped."
      ]
    ],
    "related": [
      [
        "website-design",
        "Web design agency"
      ],
      [
        "wordpress-care",
        "WordPress maintenance"
      ]
    ],
    "description": "WordPress development for UK businesses: bespoke themes, manageable content, integrations, responsive testing and a clear handover.",
    "button": "Discuss WordPress development",
    "foot": "Content · Build · Handover",
    "sectionTitle": "A site your team can manage. <em>Built around real requirements.</em>",
    "ctaTitle": "Planning a WordPress build? <em>Start with your content and goals.</em>",
    "ctaLead": "Share the existing site, the pages you need and who will edit them.",
    "scenelabel": "Illustrative WordPress Development Agency workflow, not client data"
  },
  "business-automation": {
    "title": "Business Process Automation Services UK",
    "kicker": "BUSINESS PROCESS AUTOMATION",
    "scene": "business-automation",
    "headline": [
      "Still copying the same data every day?",
      "Automate the steps that waste time."
    ],
    "lead": "We analyse repetitive business workflows before choosing automation tools. From passing enquiries to a CRM to synchronising orders and reporting, we agree rules, exceptions and a way to measure the completed process.",
    "pains": [
      [
        "Staff repeat the same manual task",
        "Orders, leads and records are copied between systems."
      ],
      [
        "Errors are only discovered later",
        "A missing update or failed transfer is not reported."
      ],
      [
        "Automation is hard to trust",
        "Nobody knows what happens when input is incomplete or a service is unavailable."
      ]
    ],
    "benefits": [
      [
        "Map the workflow",
        "Identify inputs, decisions, owners and exception cases."
      ],
      [
        "Implement agreed automation",
        "Connect supported APIs, add validation and retain human approval where needed."
      ],
      [
        "Test normal and failed runs",
        "Check representative records, retry behaviour and alerts."
      ]
    ],
    "result": "A documented automated workflow with tested rules, error handling and a clear route to manual intervention.",
    "faq": [
      [
        "Can you automate any process?",
        "Not necessarily. Access, reliable source data and system constraints determine what is practical."
      ],
      [
        "Do we need AI for automation?",
        "Only when it fits the task. Deterministic rules are often simpler and more reliable."
      ],
      [
        "Will you change our production systems immediately?",
        "No. We agree access, test cases and a controlled rollout first."
      ]
    ],
    "related": [
      [
        "ai-agents",
        "AI automation and agents"
      ],
      [
        "crm-development",
        "CRM development"
      ]
    ],
    "description": "Business process automation for UK firms: workflow mapping, API integration, validation, failure alerts and controlled implementation.",
    "button": "Review a workflow",
    "foot": "Triggers · Rules · Results",
    "sectionTitle": "Less repetitive work. <em>More reliable processes.</em>",
    "ctaTitle": "Which task should stop consuming your team's time? <em>Show us the workflow.</em>",
    "ctaLead": "Describe the repetitive step, systems involved and how often it happens.",
    "scenelabel": "Illustrative Business Process Automation Services workflow, not client data"
  },
  "crm-development": {
    "title": "Bespoke CRM Development Services UK",
    "kicker": "CRM DEVELOPMENT",
    "scene": "crm-development",
    "headline": [
      "Enquiries and orders live in different places?",
      "Give your team one reliable workflow."
    ],
    "lead": "We design CRM solutions around the way your team handles enquiries, customers and orders. We assess whether adapting an existing CRM is sufficient before recommending bespoke development, integrations or migration.",
    "pains": [
      [
        "Customer information is scattered",
        "Teams search spreadsheets, inboxes and messages for the same record."
      ],
      [
        "No one owns the next step",
        "Enquiries remain unassigned or their status is unclear."
      ],
      [
        "A ready-made CRM does not fit",
        "Staff work around required fields or duplicate tasks outside the system."
      ]
    ],
    "benefits": [
      [
        "Define the process and roles",
        "Map stages, ownership, permissions and the information needed at each step."
      ],
      [
        "Build or adapt the right CRM",
        "Implement agreed records, workflows and integrations rather than unnecessary features."
      ],
      [
        "Verify real scenarios",
        "Test assignment, access, updates, imports and exception handling."
      ]
    ],
    "result": "A scoped CRM implementation with agreed customer records, pipeline stages, access controls and tested business workflows.",
    "faq": [
      [
        "Must we replace our existing CRM?",
        "No. We review whether configuration or integration will solve the problem first."
      ],
      [
        "Can you connect our website?",
        "Yes, where the necessary API and permissions are available."
      ],
      [
        "Can we migrate customer data?",
        "We agree field mapping, access and validation before migrating any personal data."
      ]
    ],
    "related": [
      [
        "business-automation",
        "Business automation"
      ],
      [
        "client-portals",
        "Client portals"
      ]
    ],
    "description": "Bespoke CRM development for UK businesses: enquiry pipelines, customer records, access roles, migration and tested integrations.",
    "button": "Discuss your CRM",
    "foot": "Enquiries · Records · Status",
    "sectionTitle": "A CRM that fits your team. <em>Not the other way round.</em>",
    "ctaTitle": "Is your CRM slowing your team down? <em>Explain how you work.</em>",
    "ctaLead": "Share your current systems, the process you need and the main obstacles.",
    "scenelabel": "Illustrative Bespoke CRM Development Services workflow, not client data"
  },
  "business-dashboards": {
    "title": "Business Intelligence Dashboard Development UK",
    "kicker": "BUSINESS INTELLIGENCE DASHBOARDS",
    "scene": "business-dashboards",
    "headline": [
      "Reports disagree or take hours to assemble?",
      "Put useful figures in one place."
    ],
    "lead": "We build business dashboards around the decisions your team needs to make. We establish the source of each metric, reporting frequency and data definitions before connecting systems and designing a useful reporting interface.",
    "pains": [
      [
        "Reports arrive too late",
        "Staff manually export and combine spreadsheets before meetings."
      ],
      [
        "Different reports show different totals",
        "Definitions of revenue, orders or leads are inconsistent."
      ],
      [
        "A dashboard looks good but does not answer questions",
        "Charts are not connected to a concrete business decision."
      ]
    ],
    "benefits": [
      [
        "Agree metric definitions",
        "Document how each measure is calculated, including dates and source systems."
      ],
      [
        "Connect reliable data",
        "Implement authorised data feeds and reporting logic with checks for missing records."
      ],
      [
        "Validate reports",
        "Reconcile sample periods with source systems and test filters and access."
      ]
    ],
    "result": "A business dashboard with documented metrics, verified source connections, access controls and a repeatable update process.",
    "faq": [
      [
        "Can you use GA4 and Google Ads data?",
        "Yes, subject to account access and agreed reporting definitions."
      ],
      [
        "Will the dashboard update in real time?",
        "Refresh frequency depends on the data source and the decisions the dashboard supports."
      ],
      [
        "Can you guarantee identical totals across all tools?",
        "No. Attribution and timing can differ; we explain and reconcile meaningful differences."
      ]
    ],
    "related": [
      [
        "analytics",
        "Marketing analytics"
      ],
      [
        "api-integrations",
        "API integrations"
      ]
    ],
    "description": "Business intelligence dashboard development for UK firms: defined KPIs, data connections, validated reporting and useful decision-making views.",
    "button": "Discuss reporting",
    "foot": "Sources · Metrics · Decisions",
    "sectionTitle": "Make reporting useful. <em>Know where every figure comes from.</em>",
    "ctaTitle": "Need a clearer view of your business? <em>Start with the decisions you make.</em>",
    "ctaLead": "Tell us what you measure, your data sources and what the current reports fail to show.",
    "scenelabel": "Illustrative Business Intelligence Dashboard Development workflow, not client data"
  },
  "client-portals": {
    "title": "Client Portal Development Services UK",
    "kicker": "CLIENT PORTAL DEVELOPMENT",
    "scene": "client-portals",
    "headline": [
      "Customers keep asking for updates?",
      "Give them a secure place to find answers."
    ],
    "lead": "We develop client portals around self-service needs, such as order status, documents, invoices and support requests. We define who can access each record and how updates arrive from your existing systems before implementation.",
    "pains": [
      [
        "Customers call for routine updates",
        "Staff spend time repeating information already held in another system."
      ],
      [
        "Documents are scattered",
        "Invoices and files are shared through separate emails or links."
      ],
      [
        "Access is difficult to control",
        "Shared accounts or generic links can expose information to the wrong person."
      ]
    ],
    "benefits": [
      [
        "Design account roles",
        "Agree what customers, staff and administrators can view or change."
      ],
      [
        "Build self-service journeys",
        "Implement the agreed document, status and enquiry screens for desktop and mobile."
      ],
      [
        "Connect systems and test access",
        "Verify records, permissions, updates and error handling against agreed scenarios."
      ]
    ],
    "result": "A tested customer portal with agreed self-service functions, account roles and verified access to the right customer records.",
    "faq": [
      [
        "Do customers need an app?",
        "Not necessarily. A responsive web portal often covers the required tasks."
      ],
      [
        "Can you connect the portal to a CRM?",
        "Yes, where supported APIs and authorised access are available."
      ],
      [
        "Can customers view invoices?",
        "We agree document access, storage and data protection requirements before building."
      ]
    ],
    "related": [
      [
        "crm-development",
        "CRM development"
      ],
      [
        "api-integrations",
        "API integrations"
      ]
    ],
    "description": "Client portal development for UK businesses: secure accounts, document and order access, mobile self-service and CRM integrations.",
    "button": "Discuss a client portal",
    "foot": "Sign in · Documents · Status",
    "sectionTitle": "Let customers help themselves. <em>Keep access under control.</em>",
    "ctaTitle": "Which information do customers ask for repeatedly? <em>Make it available safely.</em>",
    "ctaLead": "Share the tasks customers need to complete and the systems that hold their data.",
    "scenelabel": "Illustrative Client Portal Development Services workflow, not client data"
  },
  "mobile-app-development": {
    "title": "Mobile App Development Services UK",
    "kicker": "MOBILE APP DEVELOPMENT",
    "scene": "mobile-app-development",
    "headline": [
      "Your service needs a mobile app?",
      "Build around a task people actually use."
    ],
    "lead": "We scope mobile applications for business workflows and customer services, reviewing whether a native app, cross-platform application or responsive web solution is the right fit. We define the first useful release and testable user journeys.",
    "pains": [
      [
        "The idea has too many features",
        "A large first release delays testing with users."
      ],
      [
        "Existing systems must work with the app",
        "Accounts, orders or records need reliable data exchange."
      ],
      [
        "Release and maintenance are unclear",
        "Device support, store requirements and ongoing updates need planning."
      ]
    ],
    "benefits": [
      [
        "Define the first release",
        "Prioritise tasks such as ecommerce checkout or internal team workflows; compare native, cross-platform and progressive web app approaches."
      ],
      [
        "Build agreed screens and integrations",
        "Implement the scoped journeys, permissions and supported backend connections."
      ],
      [
        "Test the app and handover",
        "Verify representative devices, error states and agreed release requirements."
      ]
    ],
    "result": "A scoped mobile application or validated prototype with tested core journeys, integration documentation and an agreed release plan.",
    "faq": [
      [
        "Do we need native apps, a cross-platform app or a PWA?",
        "We assess audience, offline features, app-store distribution and maintenance before choosing. Ecommerce and internal team apps have distinct requirements, assessed within the project scope."
      ],
      [
        "Will app-store approval be guaranteed?",
        "No. Store review is controlled by the platform; we plan for relevant requirements."
      ],
      [
        "Can you start with a prototype?",
        "Yes. A defined prototype can validate the core user journey before a wider build."
      ]
    ],
    "related": [
      [
        "web-applications",
        "Web application development"
      ],
      [
        "api-integrations",
        "API integrations"
      ]
    ],
    "description": "Mobile app development services for UK businesses: user journeys, platform choice, integrations, device testing and scoped release planning.",
    "button": "Discuss a mobile app",
    "foot": "User task · App · Release",
    "sectionTitle": "Start with the useful journey. <em>Build the right mobile product.</em>",
    "ctaTitle": "Have a mobile application idea? <em>Define the first useful release.</em>",
    "ctaLead": "Describe the audience, core tasks and existing systems the app needs to use.",
    "scenelabel": "Illustrative Mobile App Development Services workflow, not client data"
  }
}
MRSEO_GB_PART4;
 return $data=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
}
