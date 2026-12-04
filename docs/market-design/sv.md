# Sweden — Ukrainian master references (implementation brief)
Baseline 0e51568338254816f994e429de9587fe143007ea. Reuse the existing shared DE/FR/IT/ES/NL native-market adapter. Existing Swedish service routing uses priority 140 and its own template; inspect and narrowly bypass only for native Swedish routes; ensure no duplicate title/description, canonical or rewrite handlers. Verify actual active UA routes and renderer availability in implementation; this is a proposed reference map based on the completed NL map, not visual QA.

| Proposed SV route | UA reference | Decision |
|---|---|---|
| /sv/seo/ | /seo/ | KEEP |
| /sv/local-seo/ | /local-seo/ | KEEP |
| /sv/ecommerce-seo/ | /ecommerce-seo/ | KEEP |
| /sv/service-business-seo/ | /service-business-seo/ | KEEP |
| /sv/international-seo/ | /international-seo/ | KEEP |
| /sv/seo-audit/ | /seo-audit/ | KEEP |
| /sv/google-ads/ | /google-ads/ | KEEP |
| /sv/google-shopping/ | /google-shopping/ | KEEP |
| /sv/local-google-ads/ | /local-google-ads/ | KEEP |
| /sv/google-ads-audit/ | /seo-audit/ | KEEP |
| /sv/merchant-center-help/ | /google-shopping/ | KEEP |
| /sv/online-shop-development/ | /horoshop/ | KEEP |
| /sv/woocommerce-shopify-stores/ | /landing-pages/ | KEEP |
| /sv/store-conversion/ | /landing-pages/ | KEEP |
| /sv/catalog-automation/ | /business-automation/ | KEEP |
| /sv/store-migration/ | /landing-pages/ | KEEP |
| /sv/website-design/ | /service-websites/ | KEEP |
| /sv/service-websites/ | /local-business-websites/ | KEEP |
| /sv/landing-pages/ | /landing-pages/ | KEEP |
| /sv/corporate-websites/ | /corporate-websites/ | KEEP |
| /sv/website-redesign/ | /corporate-websites/ | KEEP |
| /sv/wordpress-care/ | /corporate-websites/ | KEEP |
| /sv/website-speed-security/ | /corporate-websites/ | KEEP |
| /sv/web-development/ | /web-development/ | KEEP |
| /sv/web-applications/ | /web-applications/ | KEEP |
| /sv/api-integrations/ | /api-integrations/ | KEEP |
| /sv/analytics/ | /business-dashboards/ | KEEP |
| /sv/seo-consulting/ | /seo-audit/ | PROPOSE ADD |
| /sv/technical-seo/ | /seo-audit/ | PROPOSE ADD |
| /sv/shopify-seo/ | /ecommerce-seo/ | PROPOSE ADD |
| /sv/wordpress-seo/ | /ecommerce-seo/ | PROPOSE ADD |
| /sv/white-label-seo/ | /service-business-seo/ | PROPOSE ADD |
| /sv/performance-max/ | /performance-max/ | PROPOSE ADD |
| /sv/shopify-development/ | /landing-pages/ | PROPOSE ADD |
| /sv/woocommerce-development/ | /landing-pages/ | PROPOSE ADD |
| /sv/wordpress-development/ | /wordpress-development/ | PROPOSE ADD |
| /sv/websites-for-trades/ | /local-business-websites/ | PROPOSE ADD |
| /sv/custom-software/ | /web-applications/ | PROPOSE ADD |
| /sv/business-automation/ | /business-automation/ | PROPOSE ADD |
| /sv/ai-agents/ | /ai-agents/ | PROPOSE ADD |
| /sv/client-portals/ | /client-portals/ | PROPOSE ADD |
| /sv/ga4-conversions/ | /business-dashboards/ | PROPOSE ADD |
| /sv/ | / | Preserve Earth |
| /sv/about/ | /about/ | Preserve |
| /sv/contact/ | /contact/ | Preserve |
| /sv/portfolio/ | /portfolio/ | Preserve |
| /sv/privacy/ | /privacy/ | Preserve |

All labels, scene text, SVG controls, nav, forms and metadata native Swedish. Keep original Ukrainian assets and five category planets; no new bespoke design. Reuse NL gate for all final SV routes and UA pairs at 360/390/1440 px; contrast >=4.5 normal/hover; reduced motion, links, reciprocal hreflang, sitemap, robots meta/header, form nonce/honeypot and non-SV regression. Known previous live failures: client-portals hreflang assertion and UA HTTP429; report separately, do not suppress or silently claim resolved. Draft only, explicit approval before merge.
