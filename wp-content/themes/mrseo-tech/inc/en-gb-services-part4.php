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
      "Need a WordPress website?",
      "Build it around customers and your team."
    ],
    "lead": "We develop WordPress websites with the pages, editing tools and integrations your business needs. We test key features and forms before handover, so managing the site is straightforward.",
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
    "result": "A working WordPress website with agreed features, editable content and tested contact routes.",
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
    "scenelabel": "Illustration of wordpress development, not client data"
  },
  "business-automation": {
    "title": "Business Process Automation Services UK",
    "kicker": "BUSINESS PROCESS AUTOMATION",
    "scene": "business-automation",
    "headline": [
      "Repetitive work eating into your day?",
      "Give your team that time back."
    ],
    "lead": "We automate practical tasks such as sending enquiries to your CRM, synchronising orders and preparing reports. We test the rules and add safeguards so exceptions are visible rather than silently lost.",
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
    "result": "A working automation for the agreed task, with tested error handling and manual fallback.",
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
    "scenelabel": "Illustration of business process automation, not client data"
  },
  "crm-development": {
    "title": "Bespoke CRM Development Services UK",
    "kicker": "CRM DEVELOPMENT",
    "scene": "crm-development",
    "headline": [
      "Losing track of leads and orders?",
      "Give your team one place to manage them."
    ],
    "lead": "We configure or develop CRM tools around your sales process, connect relevant systems and test how leads move from first contact to follow-up. We recommend custom software only when it adds value.",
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
    "result": "A usable CRM with the agreed sales stages, customer records, permissions and tested integrations.",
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
    "scenelabel": "Illustration of crm development, not client data"
  },
  "business-dashboards": {
    "title": "Business Intelligence Dashboard Development UK",
    "kicker": "BUSINESS INTELLIGENCE DASHBOARDS",
    "scene": "business-dashboards",
    "headline": [
      "Reports take hours to prepare?",
      "See the numbers that matter."
    ],
    "lead": "We connect the relevant data sources and build dashboards around the decisions your team makes. We reconcile metric definitions and check refreshes so reports are easier to trust and use.",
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
    "result": "A working dashboard with checked data sources, clear metric definitions and repeatable updates.",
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
    "scenelabel": "Illustration of business intelligence dashboards, not client data"
  },
  "client-portals": {
    "title": "Client Portal Development Services UK",
    "kicker": "CLIENT PORTAL DEVELOPMENT",
    "scene": "client-portals",
    "headline": [
      "Customers keep asking for updates?",
      "Give them a secure way to help themselves."
    ],
    "lead": "We build client portals for order updates, documents, invoices or support requests. We connect the necessary systems and test permissions so customers can access their own information.",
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
    "result": "A tested client portal with agreed self-service features and checked access controls.",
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
    "scenelabel": "Illustration of client portal development, not client data"
  },
  "mobile-app-development": {
    "title": "Mobile App Development Services UK",
    "kicker": "MOBILE APP DEVELOPMENT",
    "scene": "mobile-app-development",
    "headline": [
      "Need a mobile app for your business?",
      "Build something people will use."
    ],
    "lead": "We develop mobile solutions around real customer or staff tasks, choosing native, cross-platform or web technology according to the need. We test the essential features before release.",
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
    "result": "A tested first app release or agreed prototype with the core user journeys and integrations covered.",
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
    "scenelabel": "Illustration of mobile app development, not client data"
  }
}
MRSEO_GB_PART4;
 return $data=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
}
