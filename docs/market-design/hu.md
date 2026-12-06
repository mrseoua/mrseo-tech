# Hungary — proposed Ukrainian master reference map
Base e8685b94171490fdefb90ab5fd1d84e9833a10fe. Reuse active Greek #264 native renderer references; verify exact Hungarian routes and matching renderer families. Existing locales/hu-full.json includes 13 pages, hu-services.json includes 19 service routes, generic international routing. Narrowly adapt HU only.

| Hungarian route | Ukrainian reference | Renderer family | Decision |
|---|---|---|---|
| /hu/seo/ | /seo/ | native UA interior and category orbit | KEEP |
| /hu/local-seo/ | /local-seo/ | native SEO cluster reference family | KEEP |
| /hu/ecommerce-seo/ | /ecommerce-seo/ | native SEO cluster reference family | KEEP |
| /hu/service-business-seo/ | /service-business-seo/ | native SEO cluster reference family | KEEP |
| /hu/international-seo/ | /international-seo/ | native SEO cluster reference family | KEEP |
| /hu/seo-audit/ | /seo-audit/ | native SEO cluster reference family | KEEP |
| /hu/seo-consulting/ | /seo-audit/ | native SEO cluster reference family | ADD |
| /hu/technical-seo/ | /seo-audit/ | native SEO cluster reference family | ADD |
| /hu/seo-relaunch/ | /corporate-websites/ | native commercial, archived redesign artwork | CANDIDATE |
| /hu/shopify-seo/ | /ecommerce-seo/ | native SEO cluster reference family | CANDIDATE |
| /hu/wordpress-seo/ | /ecommerce-seo/ | native SEO cluster reference family | CANDIDATE |
| /hu/white-label-seo/ | /service-business-seo/ | native SEO cluster, original UA service artwork | CANDIDATE |
| /hu/google-ads/ | /google-ads/ | native UA interior and category orbit | KEEP |
| /hu/google-shopping/ | /google-shopping/ | native campaign renderer | KEEP |
| /hu/local-google-ads/ | /local-google-ads/ | native campaign renderer | KEEP |
| /hu/google-ads-audit/ | /seo-audit/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/merchant-center-help/ | /google-shopping/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/performance-max/ | /performance-max/ | native campaign renderer | CANDIDATE |
| /hu/online-shop-development/ | /horoshop/ | native Ukrainian category orbit with Hungarian service copy and artwork | KEEP |
| /hu/woocommerce-shopify-stores/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/shopify-development/ | /landing-pages/ | native commercial renderer and archived storefront artwork | ADD |
| /hu/woocommerce-development/ | /landing-pages/ | native commercial renderer and Ukrainian catalogue automation artwork | ADD |
| /hu/store-conversion/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/catalog-automation/ | /business-automation/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/store-migration/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/website-design/ | /service-websites/ | native Ukrainian category orbit with Hungarian service copy and artwork | KEEP |
| /hu/service-websites/ | /local-business-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/landing-pages/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/corporate-websites/ | /corporate-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/website-redesign/ | /corporate-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/wordpress-care/ | /corporate-websites/ | native commercial renderer and archived WordPress maintenance artwork | KEEP |
| /hu/website-speed-security/ | /corporate-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/wordpress-development/ | /wordpress-development/ | native UA expansion renderer | ADD |
| /hu/websites-for-trades/ | /local-business-websites/ | native commercial renderer, original UA service-business artwork with distinctive Hungarian labels | CANDIDATE |
| /hu/web-development/ | /web-development/ | native UA interior and category orbit | KEEP |
| /hu/custom-software/ | /web-applications/ | native commercial renderer and closest service-specific artwork | ADD |
| /hu/web-applications/ | /web-applications/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/api-integrations/ | /api-integrations/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/business-automation/ | /business-automation/ | native UA expansion renderer | CANDIDATE |
| /hu/ai-agents/ | /ai-agents/ | native UA expansion renderer | CANDIDATE |
| /hu/crm-development/ | /crm-development/ | native Ukrainian expansion renderer | ADD |
| /hu/client-portals/ | /client-portals/ | native UA portal WebP scene and controls | CANDIDATE |
| /hu/business-dashboards/ | /business-dashboards/ | native commercial renderer and closest service-specific artwork | CANDIDATE |
| /hu/analytics/ | /business-dashboards/ | native commercial renderer and closest service-specific artwork | KEEP |
| /hu/ga4-conversions/ | /business-dashboards/ | native commercial renderer and closest service-specific artwork | CANDIDATE |
| /hu/ | / | Native Earth and satellites | Preserve |
| /hu/about/ | /about/ | Native About | Preserve |
| /hu/contact/ | /contact/ | Native contact form | Preserve |
| /hu/portfolio/ | /portfolio/ | Native Experience | Preserve |
| /hu/privacy/ | /privacy/ | Native legal page | Preserve |

Original Earth, five category planets, satellites and distinctive service scenes; all visible controls localized. Horoshop artwork only as established visual reference, not Hungarian service. Verify font coverage and long compound words at 360/390/1440 px. Full pair QA, contrast >=4.5:1 normal and hover, keyboard, reduced motion, metadata, canonical, hreflang, sitemap, schema, links, forms, robots meta/header, non-HU regression. Baseline 942 canonicals. Greek deployment and safety/international CI passed; production audits still running at preparation. One draft PR, no merge/deploy/index without approval.
