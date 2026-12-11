# Moldova release acceptance

## Scope and dependency

This draft is stacked on the accepted Bulgaria draft [PR #268](https://github.com/mrseoua/mrseo-tech/pull/268), exactly `d19c3de15d0d1c21f0737e2d8e0ed10e324c0b78`. The integration target for this draft is its Bulgaria base. The six required workflows accept the stacked base and retain their existing `main` triggers. Following owner-approved incorporation of the Bulgarian dependency, compare the accepted base with `main`, retarget the Moldova draft and verify the resulting candidate before any separate Moldova merge.

The rollout adds nine `ro-MD` URLs at `/md/` and eight `ru-MD` URLs at `/md-ru/`. Seven are commercial. Russian Google Ads and separate city routes are outside the current demand scope. The original `/ro/`, `/ru/` and Bulgarian routes retain their inventory and self-canonicals. The 20 existing locales retain their checks. Header and footer add the two new language destinations. Equivalent pages use reciprocal hreflang and distinct regional copy. Fallback links in the selector go to the destination homepage if no true equivalent exists.

The [Moldovan demand study](market-research/md.md) records the Serpstat country data, competitor evidence and Google Keyword Planner access limitation. The [design matrix](market-design/md.md) maps each route to the approved Ukrainian source. Moldova uses the original Earth and orbit engine, existing editorial templates and service scenes. The scope does not introduce a design, evidence of local offices, results or clients.

## Verification

- The isolated WordPress crawl returned 989 canonical URLs, including 17 new pages, and 70,346 internal source/destination pairs. It verified HTTP status, metadata, self-canonical, reciprocal hreflang, sitemap, both HTML and HTTP robots directives and internal anchors. No missing internal targets or anchors were reported. The 88 original equivalence groups remain.
- Every Moldovan service has three visible FAQ answers and localized WebPage/Service JSON-LD, with the Republic of Moldova specified as the service area. Editorial pages have the same regional language metadata and the appropriate page type. Eligibility and visibility in live search or AI results were not measured.
- Playwright passed 51 local page/reference comparisons at 360, 390 and 1440 px and produced 102 screenshots. The checks cover language, titles, headings, layout overflow, CTA contrast, menus, catalogs, orbit controls and reduced motion. Across 75 primary CTA observations the minimum was 5.66:1 normally and 4.71:1 on hover. The two-line homepage heading was checked separately at all three widths after the final wording adjustment. Both locales are included in all four browser shards.
- The messenger interface and phone availability are verified at 320, 360 and 390 px, plus desktop. Both WordPress forms accepted a valid synthetic enquiry with local mail interception and rejected invalid nonce, email and honeypot submissions. Rendered confirmation, validation error and send error are checked in both languages.
- PHP and JavaScript syntax, exact SEO inventory, Ukrainian homepage orbit protection, Croatian native scope and Bulgarian native scope are covered by the local/static checks and GitHub Actions.

The production site, search indexing and external delivery of emails remain outside this isolated verification. Merge, publication and any change to indexing require owner approval. The draft can be rolled back before merge by closing it. After any separately approved deployment, revert the Moldova merge in a new PR and verify the 972-route Bulgarian baseline before authorizing another deployment.
