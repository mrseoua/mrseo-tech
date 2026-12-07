# Bulgaria — proposed Ukrainian reference map
Base c4cbd42bf244d166570136ab26ddf1628f114b5a. Final market. Reuse Croatian #267 and Slovak #266 native adapter and selective expansion. Existing bg-full.json has 13 pages, bg-services.json 19. Preserve 32 URLs and verify historical anchors against base. Isolate Bulgaria only.

| Bulgarian route | Ukrainian reference | Renderer family | Decision |
|---|---|---|---|
| /bg/seo/ | /seo/ | native UA interior and category orbit | KEEP |
| /bg/local-seo/ | /local-seo/ | native SEO cluster reference family | KEEP |
| /bg/ecommerce-seo/ | /ecommerce-seo/ | native SEO cluster reference family | KEEP |
| /bg/service-business-seo/ | /service-business-seo/ | native SEO cluster reference family | KEEP |
| /bg/international-seo/ | /international-seo/ | native SEO cluster reference family | KEEP |
| /bg/seo-audit/ | /seo-audit/ | native SEO cluster reference family | KEEP |
| /bg/seo-consulting/ | /seo-audit/ | native SEO cluster reference family | PROPOSE |
| /bg/technical-seo/ | /seo-audit/ | native SEO cluster reference family | CANDIDATE |
| /bg/seo-relaunch/ | /corporate-websites/ | native commercial, archived redesign artwork | CANDIDATE |
| /bg/shopify-seo/ | /ecommerce-seo/ | native SEO cluster reference family | CANDIDATE |
| /bg/wordpress-seo/ | /ecommerce-seo/ | native SEO cluster reference family | CANDIDATE |
| /bg/white-label-seo/ | /service-business-seo/ | native SEO cluster, original UA service artwork | CANDIDATE |
| /bg/google-ads/ | /google-ads/ | native UA interior and category orbit | KEEP |
| /bg/google-shopping/ | /google-shopping/ | native campaign renderer | KEEP |
| /bg/local-google-ads/ | /local-google-ads/ | native campaign renderer | KEEP |
| /bg/google-ads-audit/ | /seo-audit/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/merchant-center-help/ | /google-shopping/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/performance-max/ | /performance-max/ | native campaign renderer | CANDIDATE |
| /bg/online-shop-development/ | /horoshop/ | native Ukrainian category orbit with Bulgarian service copy and artwork | KEEP |
| /bg/woocommerce-shopify-stores/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/shopify-development/ | /landing-pages/ | native commercial renderer and archived storefront artwork | CANDIDATE |
| /bg/woocommerce-development/ | /landing-pages/ | native commercial renderer and Ukrainian catalogue automation artwork | CANDIDATE |
| /bg/store-conversion/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/catalog-automation/ | /business-automation/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/store-migration/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/website-design/ | /service-websites/ | native Ukrainian category orbit with Bulgarian service copy and artwork | KEEP |
| /bg/service-websites/ | /local-business-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/landing-pages/ | /landing-pages/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/corporate-websites/ | /corporate-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/website-redesign/ | /corporate-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/wordpress-care/ | /corporate-websites/ | native commercial renderer and archived WordPress maintenance artwork | KEEP |
| /bg/website-speed-security/ | /corporate-websites/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/wordpress-development/ | /wordpress-development/ | native UA expansion renderer | PROPOSE |
| /bg/websites-for-trades/ | /local-business-websites/ | native commercial renderer, original UA service-business artwork with distinctive Bulgarian labels | CANDIDATE |
| /bg/web-development/ | /web-development/ | native UA interior and category orbit | KEEP |
| /bg/custom-software/ | /web-applications/ | native commercial renderer and closest service-specific artwork | PROPOSE |
| /bg/web-applications/ | /web-applications/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/api-integrations/ | /api-integrations/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/business-automation/ | /business-automation/ | native UA expansion renderer | PROPOSE |
| /bg/ai-agents/ | /ai-agents/ | native UA expansion renderer | CANDIDATE |
| /bg/crm-development/ | /crm-development/ | native Ukrainian expansion renderer | CANDIDATE |
| /bg/client-portals/ | /client-portals/ | native UA portal WebP scene and controls | CANDIDATE |
| /bg/business-dashboards/ | /business-dashboards/ | native commercial renderer and closest service-specific artwork | CANDIDATE |
| /bg/analytics/ | /business-dashboards/ | native commercial renderer and closest service-specific artwork | KEEP |
| /bg/ga4-conversions/ | /business-dashboards/ | native commercial renderer and closest service-specific artwork | CANDIDATE |
| /bg/ | / | Native Earth and satellites | Preserve |
| /bg/about/ | /about/ | Native About | Preserve |
| /bg/contact/ | /contact/ | Native contact form | Preserve |
| /bg/portfolio/ | /portfolio/ | Native Experience | Preserve |
| /bg/privacy/ | /privacy/ | Native legal page | Preserve |

Preserve original Earth, five category planets, satellites, and distinctive service scenes. Horoshop artwork as reference only, service UA/RU only. Localize every visible label. Verify Bulgarian Cyrillic glyph shaping, typography, responsive heading wrap, keyboard, reduced motion, contrast >=4.5 normal/hover, 360/390/1440 screenshot pairs. Preserve all non-BG canonicals, links, schema, reciprocal alternates, sitemap, forms, HTML/HTTP robots. Baseline 968 canonicals; final count depends on additions. Contact QA: PR #267 currently uses Bulgaria as legacy visible-call guard. When Bulgaria is intentionally converted, replace that single legacy expectation with explicit BG compact checks at 320/360/390, exact WhatsApp/Telegram/Viber order (international rule), menu bounds and interaction, desktop/footer/contact phone availability; retain every prior locale assertion. Do not weaken regression checks. With all markets converted there is no legacy foreign locale remaining; document this, do not invent one. No shared production design changes or index activation. One draft PR, no merge/deploy without explicit owner approval.
