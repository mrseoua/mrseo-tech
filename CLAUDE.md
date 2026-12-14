# MrSeo.tech — Development and Design Guidelines for Claude Code

This file is a repository-local brief for all contributors (ChatGPT, Claude, Codex and autonomous tasks). **Mandatory first read: [Development Playbook](docs/DEVELOPMENT-PLAYBOOK.md), [current queue #243](https://github.com/mrseoua/mrseo-tech/issues/243) and [Project Handoff](docs/PROJECT-HANDOFF.md).** The owner's current instructions and playbook override historical guidance. Reconstruct the active work from GitHub, not by asking the owner to repeat it. The project is a live WordPress theme and uses GitHub as source of truth.

## Project and architecture

- Repository: `mrseoua/mrseo-tech`.
- Primary WordPress theme: `wp-content/themes/mrseo-tech/`.
- `orbit-lab.php`: approved premium **homepage**, with the actual animated 3D Earth and service satellites.
- `international-landing.php`: PL/DE localized internal service pages.
- `development-landing.php` + `inc/development-content.php`: full-stack / SaaS / CRM / integrations service.
- `seo-landing.php`, `ecommerce-landing.php`, `service-localized.php`, `specialized-landing.php`: other service pages.
- `inc/motion-scenes.php`, `inc/motion-scenes-copy.php`, `assets/motion-scenes.css`, `assets/motion-scenes.js`: **distinct animated service visualizations**.
- `inc/i18n-routing.php`, `inc/international-content.php`, `inc/international-home-copy.php`: language routes, international copy, and alternate links.
- `assets/horoshop-hero.css` and `assets/horoshop-interactive.js`: separately approved Horoshop-specific design.
- `.github/workflows/php-lint.yml`: theme PHP, JS and international content regression checks.

## Visual direction — not negotiable without owner approval

Warm ivory / cream backgrounds, graphite / black typography, restrained muted red accents, generous whitespace, highly readable headings and descriptions, premium minimalism, polished but light motion. Use the **actual approved Ukrainian page, page by page**, as the sole design reference; reuse its native components and CSS, including for market-specific new services. See the playbook.

- Never replace premium styling with generic SaaS dashboards, neon green, dark full-page backgrounds, vibrant orange Horoshop panels, giant blurred glows or toy-like illustrations.
- Never reduce legibility to make a mockup look trendy. Verify readable text contrast, fonts, spacing and responsive layout at desktop (1440px) and mobile (390px and 360px); avoid sideways overflow.
- **Homepage:** maintain the real rotating 3D Earth and usable service satellites on all 20 versions.
- **Internal service pages:** each should have a distinctive service-relevant animated scene — SEO/SERP, SEO audit scanner, e-commerce catalog, Google Ads campaigns, analytics event flow, Web Development SaaS↔API↔CRM, Website Creation wireframes, Performance Max feeds. Do **not** put the same Earth on every service page.
- **Horoshop:** preserve the approved interactive partner/commerce visual and authentic partner logo, in the neutral premium palette; service is **Ukrainian and Russian only**.
- Motion must respect `prefers-reduced-motion`, be performant, avoid layout shifts, and remain useful without JavaScript. Interactive controls must work with keyboard and show focus.

## Languages and SEO

- Twenty languages: Ukrainian `/` (default), Russian `/ru/`, English `/en/`, Polish `/pl/`, German `/de/`; also French, Italian, Spanish, Dutch, Romanian, Czech, Portuguese, Swedish, Danish, Finnish, Hungarian, Slovak, Greek, Bulgarian, Croatian. Preserve existing routes and genuine (not invented) hreflang equivalents.
- PL/DE pages have market-specific content and SEO; never make automatic literal duplicate translations.
- Preserve page URLs, anchors, links, hreflang, self-canonicals, metadata, XML sitemap, localized contact forms and working internal navigation.
- `/horoshop/` and `/ru/horoshop/` exist; do not introduce `/en/horoshop/`, `/pl/horoshop/`, or `/de/horoshop/`.
- **CRITICAL: Global WordPress `noindex, nofollow` is intentionally enabled. Never turn indexing on, change robots policy or submit a sitemap without the owner's explicit approval.**
- No fabricated ROI, growth percentages, ranking promises, client testimonials, offices, credentials, results, or case studies.
- Emphasize **client business problem → diagnosis → concrete solution → verified deliverable**, not lists of vague buzzwords.
- **UA commercial copy rule:** A non-expert must understand each page without knowing SEO, Google Ads or developer jargon. Give one recognisable situation (e.g., Merchant rejected a product, a purchase is counted twice, an order never reaches the CRM), what we check/change in normal words, and one concrete, scoped output (fixed form, verified feed, list of problematic URLs, working integration). Explain unavoidable technical terms in the same sentence. Do not pad with methodology, repeated generic promises or unverified results. Keep 3 concise problem cards, 3 action cards, compact FAQ and a single clear result. Preserve service intent: an audit reports findings; implementation is separate unless specifically included.

- Web Development (SaaS, CRM, client portals, API integrations, automation) and Website Creation are intentionally separate services.

## Collaboration protocol: Claude + ChatGPT + owner

GitHub is the handoff surface; neither agent sees the other agent's ongoing conversation.

1. **Before edits:** pull the latest `main`; inspect existing related PHP/CSS/JS and the design. Record intended changes in the PR, not in routine owner-facing status reports.
2. **Never push directly to `main`.** Use a distinct branch, such as `claude/design-service-hero`, and create a Pull Request. `main` may deploy automatically.
3. Keep changes narrow and reversible; do not simultaneously rewrite the homepage, headers, translations, and all service pages to solve one visual issue.
4. Do not reformat entire large PHP files or replace other contributors' work unrelated to the task.
5. For a design PR: describe original visual problem, the intended design, animations, mobile changes, accessibility and performance.
6. Run checks: `php -l` on changed PHP, `node --check` for changed JS, and repo CI. Verify URLs, H1/metadata, language switches, contact links, and `noindex`.
7. **Visual verification:** capture and inspect actual paired UA/localized desktop and mobile screenshots for design changes. A passing structural test is not visual parity. If screenshots are inaccessible, do not claim visual completion. Never assert a live deploy is confirmed without checking.
8. PR must include a concise diff summary, affected languages/routes, risk assessment, check outcomes, before/after screenshots where possible, and a rollback path.
9. Require explicit release approval before merging; do not repeat approval for an unchanged already-authorized release. Never bypass checks or alter deployment settings. Resolve routine defects autonomously.
10. ChatGPT can review the Claude PR via the connected GitHub repository and provide architecture/SEO/content feedback. Claude can also review ChatGPT branches. Neither agent is an automatic reviewer without a deliberately configured trigger.

## Priority work

1. Make existing service visuals **beautiful, coherent and unique** while preserving the high-quality homepage Earth.
2. Fix mobile overflow, readability, collision/overlap and lack of visual rhythm.
3. Clarify each service's tangible client problem, actual solution, and relevant conversion path.
4. Keep performance, accessibility, security and SEO routing stable while improving design.

## Security

- Never put passwords, API keys, tokens, cookies or private client data into Git, comments, issue text or screenshots.
- For Claude GitHub Actions, only use GitHub Actions Secrets / supported federated authentication.
- Do not change deployment, credentials, WordPress database, billing or production settings without explicit owner approval.
