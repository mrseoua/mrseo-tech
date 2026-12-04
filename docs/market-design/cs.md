# Czechia — proposed Ukrainian master references
Baseline 90cf934300a5d9a42748a9249f3e26516a62dd8c. Follow Finland #260 and Denmark #259. Reuse shared native-market adapter. Existing Czech-specific PHP routing, cs-service-content.php and cs-services.json must be inspected; narrowly supersede legacy routing only for native Czech routes. Proposed map; validate actual active UA references and locale URL prefix before implementation.

| Czech route | Ukrainian reference | Decision |
|---|---|---|
| /cs/seo/ | /seo/ | KEEP |
| /cs/local-seo/ | /local-seo/ | KEEP |
| /cs/ecommerce-seo/ | /ecommerce-seo/ | KEEP |
| /cs/service-business-seo/ | /service-business-seo/ | KEEP |
| /cs/international-seo/ | /international-seo/ | KEEP |
| /cs/seo-audit/ | /seo-audit/ | KEEP |
| /cs/google-ads/ | /google-ads/ | KEEP |
| /cs/google-shopping/ | /google-shopping/ | KEEP |
| /cs/local-google-ads/ | /local-google-ads/ | KEEP |
| /cs/google-ads-audit/ | /seo-audit/ | KEEP |
| /cs/merchant-center-help/ | /google-shopping/ | KEEP |
| /cs/online-shop-development/ | /horoshop/ | KEEP |
| /cs/woocommerce-shopify-stores/ | /landing-pages/ | KEEP |
| /cs/store-conversion/ | /landing-pages/ | KEEP |
| /cs/catalog-automation/ | /business-automation/ | KEEP |
| /cs/store-migration/ | /landing-pages/ | KEEP |
| /cs/website-design/ | /service-websites/ | KEEP |
| /cs/service-websites/ | /local-business-websites/ | KEEP |
| /cs/landing-pages/ | /landing-pages/ | KEEP |
| /cs/corporate-websites/ | /corporate-websites/ | KEEP |
| /cs/website-redesign/ | /corporate-websites/ | KEEP |
| /cs/wordpress-care/ | /corporate-websites/ | KEEP |
| /cs/website-speed-security/ | /corporate-websites/ | KEEP |
| /cs/web-development/ | /web-development/ | KEEP |
| /cs/web-applications/ | /web-applications/ | KEEP |
| /cs/api-integrations/ | /api-integrations/ | KEEP |
| /cs/analytics/ | /business-dashboards/ | KEEP |
| /cs/seo-consulting/ | /seo-audit/ | ADD |
| /cs/technical-seo/ | /seo-audit/ | ADD |
| /cs/performance-max/ | /performance-max/ | ADD |
| /cs/shopify-development/ | /landing-pages/ | ADD |
| /cs/wordpress-development/ | /wordpress-development/ | ADD |
| /cs/custom-software/ | /web-applications/ | ADD |
| /cs/business-automation/ | /business-automation/ | ADD |
| /cs/ai-agents/ | /ai-agents/ | ADD |
| /cs/wordpress-seo/ | /ecommerce-seo/ | CANDIDATE |
| /cs/shopify-seo/ | /ecommerce-seo/ | CANDIDATE |
| /cs/woocommerce-development/ | /landing-pages/ | CANDIDATE |
| /cs/seo-relaunch/ | /corporate-websites/ | CANDIDATE |
| /cs/white-label-seo/ | /service-business-seo/ | CANDIDATE |
| /cs/crm-development/ | /crm-development/ | CANDIDATE |
| /cs/client-portals/ | /client-portals/ | CANDIDATE |
| /cs/business-dashboards/ | /business-dashboards/ | CANDIDATE |
| /cs/ga4-conversions/ | /business-dashboards/ | CANDIDATE |
| /cs/websites-for-trades/ | /local-business-websites/ | CANDIDATE |
| /cs/ | / | Preserve Earth |
| /cs/about/ | /about/ | Preserve |
| /cs/contact/ | /contact/ | Preserve |
| /cs/portfolio/ | /portfolio/ | Preserve |
| /cs/privacy/ | /privacy/ | Preserve |

Use original UA Earth, category planets, service-specific artwork, controls and motion. Natural Czech labels and commercial copy. Full pair QA at 360/390/1440 px, CTA contrast >=4.5 normal/hover, keyboard, reduced motion, links, reciprocal hreflang, canonical, sitemap, structured data, form, robots meta/header, non-CS regression. Finland deployed successfully; EU audit passed, Ukrainian live audit failed, international live audit in progress; report separately. One draft PR, no merge or deploy without approval.
