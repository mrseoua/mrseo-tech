# MrSeo.tech — SEO architecture v1
Date: 2026-10-29. Status: research-backed intent map, **not** verified keyword-volume analysis. Staging remains noindex.

## Positioning
Problem → root cause → recommended solution → measurable deliverable.
Focus: ecommerce SEO, Horoshop platform, service-business websites, Google Ads/PMax and analytics.
Primary market: Ukraine. Ukrainian root, Russian /ru/, English /en/. English keyword strategy requires independent target-country research.

## Existing URL ownership (all language versions)
| URL slug | Core Ukrainian intent | Secondary intent | Boundary / avoid cannibalization | Priority |
|---|---|---|---|---|
| /seo/ | seo просування сайту, пошукове просування сайтів | замовити SEO просування | umbrella only; link category-specific users to /ecommerce-seo/ and /service-websites/ | P0 |
| /seo-audit/ | технічний SEO аудит сайту, замовити SEO аудит | аудит індексації сайту | diagnostics, not monthly SEO service | P0 |
| /ecommerce-seo/ | SEO просування інтернет-магазину | оптимізація категорій, фільтрів, товарів | cross-platform shops; don't target Horoshop-specific primary phrases | P0 |
| /horoshop/ | SEO просування сайту на Хорошоп, налаштування Хорошоп | створення магазину на Хорошоп | platform hub; choose priority based on volumes; link to separate child offerings when justified | P0 |
| /service-websites/ | створення сайтів послуг, SEO сайтів послуг | сайт послуг під ключ | potentially mixed intent: split development vs promotion after SERP validation | P0 |
| /google-ads/ | налаштування Google Ads, ведення Google реклами | контекстна реклама, PPC | general Search + Shopping management; PMax-specific goes to /performance-max/ | P0 |
| /performance-max/ | налаштування Performance Max, ведення PMax | PMax для інтернет-магазину | exclude generic Google Ads page primary targeting | P0 |
| /analytics/ | налаштування аналітики сайту, GA4 для бізнесу | відстеження конверсій, аналітика реклами | dedicated implementation service; don't promise full BI without scope | P1 |
| /about/ | про SEO спеціаліста, SEO агентство | досвід, підхід | trust page, not core commercial keyword target | P1 |
| /portfolio/ | портфоліо SEO, клієнти агентства | досвід з магазинами й послугами | confidentiality: no fabricated KPIs, client outbound links or sensitive project details | P1 |
| /contact/ | зв'язатися з SEO фахівцем | консультація | conversion only | P1 |

## Candidate new commercial pages: create only after intent and SERP differentiation
| Candidate slug | Hypothesis cluster UA | Why separate | Priority |
|---|---|---|---|
| /google-shopping/ | налаштування Google Shopping, товарна реклама Google | Shopping & Merchant Center differs from PMax-only management | P0 proposal |
| /seo-services/ | SEO просування сайту послуг, просування сайту послуг | distinct intent from building a new website | P0 proposal |
| /website-development/ | розробка сайту послуг, створення сайту для бізнесу | development-oriented intent, separate scope | P1 proposal |
| /horoshop-seo/ | SEO просування Хорошоп, SEO оптимізація Хорошоп | platform SEO intent vs build/configure intent | P1 conditional |
| /horoshop-development/ | створення магазину на Хорошоп, налаштування магазину Хорошоп | platform build/setup intent vs SEO | P1 conditional |
| /conversion-tracking/ | налаштування конверсій Google Ads, GA4 ecommerce | clear implementation goal vs analytics strategy | P1 conditional |
| /seo-migration/ | SEO міграція сайту, переїзд інтернет-магазину без втрати трафіку | specialized high-risk work, validate actual delivery capability | P2 |

## On-page structure guidelines
- H1 answers the client's recognized problem but includes the primary service phrase naturally.
- Opening 120–180 words: specific situation, likely causes, scope, CTA.
- Distinct problem scenarios → diagnostic method → what is delivered → proof/clients (with confidentiality) → pricing factors (no invented fees) → FAQ → CTA.
- Semantically distinct H2s about actual subservices, not repeating the H1.
- Unique visuals only when they clarify technical concepts; avoid decorative KPI charts that imply actual outcomes.
- Clear one service per page; natural crosslinks in problem/solution copy.
- Build localized semantic clusters independently, not just translate keywords.

## Internal linking rules
Home problem "ads waste budget" → /google-ads/, catalog problems → /ecommerce-seo/, local leads → /service-websites/.
SEO umbrella → /ecommerce-seo/, /service-websites/, /seo-audit/.
Ecommerce SEO → /horoshop/ when platform-specific, /performance-max/ for paid commerce, /analytics/ for measurement.
Horoshop → /ecommerce-seo/ as general approach; /google-ads/ and future /google-shopping/ for acquisition.
Google Ads → /performance-max/ for campaign type, /analytics/ for conversion quality.
Service sites → /seo/ and /analytics/ for existing-service SEO and tracking; future split if validated.

## Validation before implementation
1. Keyword Planner + Serpstat: exact/phrase Ukrainian and Russian clusters, market Ukraine; collect volumes, CPC, trend and URL SERP.
2. Manually classify top 10 results: transactional service, informational, platform marketplace, freelancer, agency.
3. Decide merge/split based on SERP overlap. Reserve standalone URLs only for meaningfully distinct user goals.
4. Write UA titles/H1/meta and structural content; adapt RU and EN based on distinct market searches.
5. Check canonical, hreflang, links, robots and response codes after deployment.
6. Keep noindex until explicit user approval.

## Public evidence / competitors (2026-10-29)
- https://horoshop.ua/ua/offers/ — active categories for SEO, Google Shopping, Google Ads, shop setup, analytics.
- https://horoshop.ua/ua/offers/seo-prodvizhenie-sayta-na-platforme-horoshop/ — independent commercial Horoshop SEO intent.
- https://horoshop.ua/ua/seo/ — built-in SEO capabilities, avoid suggesting all low-level work requires custom development.
- https://ideadigital.agency/seo-audit-sajtiv/ — separate technical vs comprehensive audits.
- https://help.horoshop.ua/uk/articles/1703611-індексація-фільтрів — filter preset indexing capabilities.

Note: exploratory query variants are hypotheses, NOT a full validated semantic core; no search-volume, competitor traffic, or keyword difficulty numbers claimed.

## 2026-12-20 — Global Navigation UA/RU: Wave 1 (draft, no runtime changes)

Baseline main: `2584d50f12ad2723329dbf48642601d4c8d100cb`. PR #280 established 84 UA menu items (30 canonical links, 54 contact destinations). The source of truth is `inc/global-navigation.php` + the canonical registry; do not duplicate that catalog. Cross-check with `inc/ua-retired-services.json` and the 42 active UA intent records.

| Group | Already linked | New candidates | Previously consolidated |
|---|---:|---:|---:|
| SEO | 7 | 7 | 1 |
| Google Ads | 4 | 4 | 3 |
| Internet stores | 1 | 15 | 1 |
| Websites | 4 | 11 | 3 |
| Web development | 14 | 8 | 1 |
| Total | 30 | 45 | 9 |

The existing wide menu is Ukrainian-only; RU retains its existing navigation. The 54 destinations are **not** 54 proven missing RU URLs. Do not infer a 108-page deficit. Build paired UA/RU pages only for approved, differentiated intents. Preserve 21 active locales (Russian Moldova retired in #276), homepage, canonical routes, header/footer, forms, analytics and noindex. No restoration of retired pages by default. The nine retired menu identifiers have approved consolidation targets:

- ai-search-optimization → seo
- merchant-center → google-shopping; google-ads-audit and ga4-conversions → google-ads
- catalog-automation → business-automation
- website-redesign, website-speed-security, website-maintenance → service-websites
- analytics → business-dashboards

These should first receive appropriate coverage within their existing target or a deliberate split decision — not duplicate URLs or automatic navigation changes.

### Wave 1: CMS SEO — micro-research (Serpstat Google Ukraine, 2026-12-20)

18 exact UA/RU variants requested once. Six metric rows returned: «продвижение сайта opencart» 20/mo; «seo продвижение opencart» 10; «seo продвижение wordpress» 10; «продвижение сайта wordpress» 10; «seo woocommerce» 10; «seo shopify» 10. The other twelve variants had no returned metric; this is not evidence of zero demand. Volumes are estimates, not additive reach. Four top-10 snapshots inspected. OpenCart: independent dedicated service URLs from Idea Digital, Voll, i-pr; WordPress: eprofit dedicated service plus ecommerce service from Lemarbet amid informational results. Shopify: two specialized agency results amid predominantly documentation/guides; WooCommerce: mostly documentation/plugins and guides, including duplicate URL in positions 9/10. Do not treat bare platform terms as proof of transactional demand. No Keyword Planner access or full semantic expansion; UA volumes unconfirmed. Do not claim platform delivery experience not substantiated by the owner.

**First proposed pair of intents:** OpenCart SEO and WordPress SEO, four localized pages. Start with these rather than all four platforms, using the existing Signature style and current section renderer rather than new global design. WooCommerce remains conditional (commercial intent needs evidence); Shopify remains conditional (confirm commercial scope and delivery capability). Distinguish WordPress SEO editorial/service sites from e-commerce SEO; WooCommerce work initially belongs in general ecommerce SEO rather than a competing WordPress store landing. OpenCart page targets platform-specific catalog technical issues; cross-platform ecommerce SEO remains at /ecommerce-seo/, and SEO diagnosis-only /seo-audit/. New routes shown below are proposed, not live. No changes to menu or registry until implementation and explicit approval.

### Editorial draft — OpenCart SEO
Proposed exact pair: `/opencart-seo/` and `/ru/opencart-seo/`. Existing crosslinks: /ecommerce-seo/, /seo-audit/, /contact/ and their RU counterparts. Visual direction: one compact OpenCart catalog tree with category, filter and product canonical paths; reuse available generic catalog art if compatible (no logo or simulated client metrics); no new layout.

**UA**
- Title: SEO-просування інтернет-магазину на OpenCart | MrSeo.tech
- Description: SEO для OpenCart: перевіряємо категорії, фільтри й картки товарів, усуваємо технічні перешкоди індексації та впорядковуємо внутрішні посилання.
- H1: SEO-просування інтернет-магазинів на OpenCart
- Lead: Якщо асортимент великий, а Google знаходить не ті сторінки, проблема може бути в структурі каталогу. Перевіримо, які адреси мають потрапляти в пошук, чому утворюються дублікати та з яких змін варто почати.
- Problems: одна категорія відкривається за кількома URL; фільтри створюють зайві адреси, а потрібні посадкові губляться; шаблонні метатеги не пояснюють, чим відрізняються товари.
- Work: звіряємо фактичні маршрути, canonical, robots і sitemap; визначаємо, які категорії та фільтри відповідають окремому попиту; готуємо метадані й контекстні посилання, перевіряємо зміни на вибірці до масового впровадження.
- Output: узгоджений план за пріоритетами та перелік перевірених змін у каталозі. Не чіпаємо облік, оплату чи імпорт без окремо погодженої потреби.
- FAQ: «Чи потрібно замінювати OpenCart?» — Не обов'язково. Спочатку визначаємо, які недоліки можна усунути в поточній версії та модулях. «Чи варто індексувати всі фільтри?» — Ні. Окремі посадкові потрібні лише за наявності відповідного попиту, асортименту та унікальної користі. «Чи можна почати з аудиту?» — Так, за окремим обсягом діагностики; його результати визначать подальші роботи.
- CTA: Обговорити SEO вашого магазину.

**RU**
- Title: SEO-продвижение интернет-магазинов на OpenCart | MrSeo.tech
- Description: SEO для OpenCart: анализ категорий, фильтров и карточек товаров, устранение проблем индексации и настройка внутренней перелинковки.
- H1: SEO-продвижение интернет-магазина на OpenCart
- Lead: Когда каталог растёт, поисковик может находить дубли вместо нужных категорий. Разберёмся, какие страницы должны появляться в поиске, где теряются внутренние ссылки и какие исправления принесут пользу в первую очередь.
- Problems: один раздел доступен по нескольким адресам; фильтры раздувают число URL, а нужные посадочные остаются без ссылок; одинаковые метатеги мешают различать товарные страницы.
- Work: проверяем реальные маршруты, canonical, robots и sitemap; разделяем полезные посадочные и технические адреса без поискового спроса; подготавливаем метаданные и перелинковку, проверяем изменения на выборке перед массовым внедрением.
- Output: согласованный перечень приоритетных исправлений и проверенных изменений каталога. Учётные системы, оплата и импорт не затрагиваются без отдельного согласования.
- FAQ: «Придётся менять OpenCart?» — Не обязательно: сначала проверяем возможности установленной версии и модулей. «Нужно индексировать все фильтры?» — Нет, отдельные посадочные оправданы спросом, ассортиментом и самостоятельной пользой для покупателя. «Можно заказать только аудит?» — Да, диагностика оформляется как отдельный объём, а внедрение определяется по результатам.
- CTA: Обсудить продвижение магазина.

### Editorial draft — WordPress SEO
Proposed exact pair: `/wordpress-seo/` and `/ru/wordpress-seo/`. Existing crosslinks: /service-business-seo/, /seo-audit/, /wordpress-development/, /contact/ and their RU counterparts. Visual direction: one schematic WordPress page/archives hierarchy showing an intended service page and accidental duplicate archives; reuse existing SEO audit visual primitives. Focus on already operating WordPress sites, not building sites or WooCommerce catalogs.

**UA**
- Title: SEO-просування сайтів на WordPress | MrSeo.tech
- Description: SEO для WordPress: налаштування індексації, перевірка SEO-плагінів, структури сторінок, метаданих та внутрішніх посилань без необґрунтованого редизайну.
- H1: SEO-просування сайтів на WordPress
- Lead: Сайт може виглядати готовим, але пошукові системи бачать архіви, дублікати чи непотрібні сторінки замість послуг. Перевіримо, як тема, плагіни й структура впливають на індексацію та видимість.
- Problems: архіви й теги дублюють основні сторінки; кілька плагінів формують суперечливі SEO-директиви; важливі послуги не мають окремих зрозумілих сторінок.
- Work: звіряємо HTML і налаштування індексації; розподіляємо пошукові наміри між сторінками послуг; оптимізуємо метадані та внутрішні переходи, перевіряємо результат після погоджених правок.
- Output: чіткий план змін і перевірка їхнього фактичного відображення у WordPress. Не замінюємо тему чи плагіни без обґрунтування.
- FAQ: «Достатньо встановити SEO-плагін?» — Ні. Плагін допомагає керувати технічними параметрами, проте не замінює семантику, структуру та зміст. «Чи потрібен редизайн?» — Лише якщо перевірка виявить конкретну проблему, яку неможливо усунути точково. «Ви працюєте з наявним сайтом?» — Так, спочатку оцінюємо встановлену тему, плагіни та доступні способи внесення змін.
- CTA: Обговорити SEO сайту на WordPress.

**RU**
- Title: SEO-продвижение сайтов на WordPress | MrSeo.tech
- Description: SEO для WordPress: проверка индексации, SEO-плагинов, структуры, метатегов и внутренней перелинковки без ненужного редизайна.
- H1: SEO-продвижение сайта на WordPress
- Lead: Даже готовый сайт может плохо представлять услуги в поиске, если система видит архивы, дубли или противоречивые настройки. Проверим, как тема, плагины и структура влияют на доступность нужных страниц для Google.
- Problems: архивы и метки конкурируют с основными страницами; плагины выводят конфликтующие SEO-директивы; услуги спрятаны в общих разделах без самостоятельных посадочных.
- Work: проверяем итоговый HTML и настройки индексации; распределяем поисковые запросы по страницам услуг; дорабатываем метаданные и внутренние ссылки, проверяем результат после согласованных изменений.
- Output: приоритетный план исправлений и проверка внесённых изменений в действующем WordPress. Тему и плагины меняем только при обоснованной необходимости.
- FAQ: «Хватит установить SEO-плагин?» — Нет, он управляет настройками, но не решает задачи структуры, семантики и контента. «Нужно переделывать дизайн?» — Только при выявленной проблеме, если точечное исправление не подходит. «Можно работать с существующим сайтом?» — Да, сначала оцениваем текущую тему, плагины и способы внесения правок.
- CTA: Обсудить SEO сайта на WordPress.

### Implementation gate / economic verification
The first wave is a proposal only. Use existing approved components; agree scope before introducing canonical URLs or new visual composition. Implement the four pages in one branch/PR, avoid separate language passes and global CSS. Validate exact UA/RU pairs, unique metadata, reciprocal hreflang and links, 200, robots, sitemap, layout and CTA. Existing route tests must reflect genuine new inventory; do not weaken branch protection. Current ci-scope.cjs only classifies specifically allowlisted demo/CSS files as scoped; new canonical routes or registry changes require the existing full CI automatically. No second manual full regression unless required by a failure. Do not merge/publish or enable indexing from this draft.

### Wave 1 implementation — isolated review only
Four preview routes reuse the unchanged Signature renderer, shared diagram CSS, existing header/footer and contact destinations:
- /opencart-seo-signature-preview/
- /wordpress-seo-signature-preview/
- /ru/opencart-seo-signature-preview/
- /ru/wordpress-seo-signature-preview/

Original localized content lives in `inc/signature/content/cms-services.php`. Four service-specific diagrams and three FAQs per page; no simulated customer numbers. Existing title/meta and canonical service inventory are unchanged. Preview metadata is localized; the previews remain noindex/nofollow, no-store, without canonical/hreflang, analytics or sitemap entries. The existing Signature Playwright test now includes four routes and can be run with `--cms` for a targeted local check. The branch still needs PHP/browser CI and visual review. No merge/deploy or public route creation in this phase. Once accepted, introduce actual canonical UA/RU routes, ensure reciprocal alternates and activate exactly the two approved menu destinations.

### Wave 1 — canonical implementation (owner authorization 2026-12-20)
Four services in UA/RU reuse the existing Signature renderer and preview copy. Canonical paths: `/opencart-seo/`, `/ru/opencart-seo/`, `/wordpress-seo/`, `/ru/wordpress-seo/`. WordPress joins the existing international intent group; OpenCart forms one new UA/RU group. The UA global menu resolves the two new URLs automatically; the existing RU menu has a CMS SEO subsection. Expected inventory: 985 URLs, 89 groups, 44 UA canonicals, 32 UA global-menu canonical services and 52 contact destinations. No indexing approval/configuration change, no new assets. The draft's original previews remain isolated. Current status: implementation pending mandatory CI, visual review of canonical pages, merge and live QA; not published.


### Compact service design — OpenCart UA/RU
Owner approved revision 6 on 2026-12-21 (PR #290 comment 7913225978). The compact service renderer is opt-in for the two existing noindex Signature preview paths only; canonical CMS pages and all other routes remain on their existing renderer. Shared header, footer, URLs, metadata, inventory, menu and indexing gates stay unchanged. The private approved reference uses 19–20px desktop and 18–19px mobile body text, weight 500, dark contrast, four concise service cards, six separated technical topics, explicit deliverables, four process steps, a short trust statement, FAQ, a hero CTA without duplicated footer CTA, and an illustrative service-specific storefront (not client data). Localized content is separate from template and illustration. Future services use unique localized copy and relevant visuals, not duplicated layouts or keyword blocks. Before release: mandatory CI, visual acceptance at 360/390/768/1440/1920; separately authorized canonical opt-in and production readback.
