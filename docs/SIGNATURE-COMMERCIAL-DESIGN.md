# Signature commercial page previews

The five WordPress previews use the existing site chrome. The only routes in this release are unlisted Ukrainian review pages.

| Variant | Preview |
| --- | --- |
| SEO | `/seo-signature-preview/` |
| Google Ads | `/google-ads-signature-preview/` |
| Online stores | `/online-store-signature-preview/` |
| Website creation | `/website-design-signature-preview/` |
| Web development | `/web-development-signature-preview/` |

Each direct URL serves HTTP 200 with `noindex, nofollow` in HTML and HTTP and a `no-store` response. The previews are excluded from the international canonical inventory, hreflang, sitemap and GA4. Publishing the previews does not switch any service page to Signature.

## Editing the content and visuals

- `inc/signature/content/{locale}.php` contains the copy, headings, service links, FAQ and diagram labels. Shared UI strings and quality copy sit alongside the market's variant data. `uk-services.php` contains the four additions to the reviewed Ukrainian SEO example.
- `inc/signature-seo-preview.php` is the common WordPress renderer. The diagram component uses the layout and labels provided by the content. The original SEO artwork and the shared quality illustration are separate partials in `inc/signature/`.
- `assets/signature-pilot.css` supplies the shared typography, grid, colours and quality motion. `assets/signature-diagrams.css` supplies the diagram layouts and their variant colours. The scoped motion script starts the quality and diagram animations when the viewer reaches them. Reduced-motion mode displays the complete diagrams with animations disabled.
- Locale keys come from the existing international SEO registry. Add a reviewed content file for a locale using the Ukrainian content contract. Service links resolve through the existing exact equivalence groups. Links without a localized counterpart are omitted. No shared renderer change is required to add a locale. Only Ukrainian content is included for these five visual reviews.

## Verification

The pre-merge WordPress workflow runs `scripts/verify-signature-preview.cjs` on all five variants at 360, 390, 768, 1440 and 1920 px. It captures full-page screenshots, activates the FAQ and primary CTA, verifies motion and its reduced-motion alternative, checks link destinations and compares the preview indexing directives with the public `/seo/` route. The live SEO workflow repeats the browser checks after a successful deployment.
