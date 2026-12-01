# Poland — UA design reference inventory (2026-12-01)

Actual Ukrainian route is the design master; map is not an hreflang assertion. Existing 25 menu routes plus SEO and analytics inventory, 27 distinct commercial routes. Twelve selected specialist routes now directly dispatch to `premium-ua-commercial.php`, the same PHP renderer as their UA counterparts, using localized data adapter `inc/pl-master-commercial.php` and actual UA SVG labels, styles and controls. No separate UK-derived layout. 72 SVGs checked statically for complete Polish text substitution. No visual parity claim until actual screenshots and geometry compared. The remaining families must be adapted using their actual UA PHP, not forced into this generic specialist renderer. Preserve main homepage Earth, 20 locales, existing URLs, noindex, contact and all existing UA behavior.

| PL URL | UA design URL | Template/family | Status |
|---|---|---|---|
| /pl/seo/ | /seo/ | native hub | Existing route, adapter not yet implemented |
| /pl/ecommerce-seo/ | /ecommerce-seo/ | SEO reference sibling | Existing route, adapter not yet implemented |
| /pl/local-seo/ | /local-seo/ | SEO reference | Existing route, adapter not yet implemented |
| /pl/service-business-seo/ | /service-business-seo/ | SEO reference sibling | Existing route, adapter not yet implemented |
| /pl/international-seo/ | /international-seo/ | SEO reference sibling | Existing route, adapter not yet implemented |
| /pl/seo-audit/ | /seo-audit/ | SEO reference sibling | Existing route, adapter not yet implemented |
| /pl/google-ads/ | /google-ads/ | native hub | Existing route, adapter not yet implemented |
| /pl/google-shopping/ | /google-shopping/ | native paid campaign | Existing route, adapter not yet implemented |
| /pl/local-google-ads/ | /local-google-ads/ | native paid campaign | Existing route, adapter not yet implemented |
| /pl/audyt-google-ads/ | /google-ads-audit/ | native audit | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/problemy-merchant-center/ | /merchant-center/ | native merchant | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/tworzenie-sklepow-internetowych/ | /online-store-development/ | native commerce/catalog | Existing route, adapter not yet implemented |
| /pl/sklepy-woocommerce-shopify/ | /online-store-development/ | native commerce, platform-specific copy | Existing route, adapter not yet implemented |
| /pl/store-conversion/ | /store-conversion/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/catalog-automation/ | /catalog-automation/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/store-migration/ | /store-migration/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/tworzenie-stron-internetowych/ | /service-websites/ | native hub | Existing route, adapter not yet implemented |
| /pl/service-websites/ | /local-business-websites/ | closest specialist, distinct from website hub | Existing route, adapter not yet implemented |
| /pl/landing-pages/ | /landing-pages/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/corporate-websites/ | /corporate-websites/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/website-redesign/ | /website-redesign/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/opieka-wordpress/ | /website-maintenance/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/api-integrations/ | /api-integrations/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/website-speed-security/ | /website-speed-security/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/web-development/ | /web-development/ | native hub | Existing route, adapter not yet implemented |
| /pl/web-applications/ | /web-applications/ | shared commercial | Shared renderer implemented; fresh browser and paired visual QA required |
| /pl/analytics/ | /analytics/ | native analytics with plan/catalog | Existing route, adapter not yet implemented |

For new commercial clusters in research/pl.md select the actual UA route/template first and establish real Polish intent/capability. Hubs retain their category planets, specialist pages use individual scenes. Include about/portfolio/contact/home parity separately; not part of this 27-route map. Do not release this partial market branch.
