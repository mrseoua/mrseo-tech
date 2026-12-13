# MrSeo.tech · Production Launch 1.0

Base production SHA `63ef765e21742d5c2f6a41ab4085b5c79f8148d1`. This draft uses the existing 989-URL registry and all 22 locales. Authorization to merge, deploy, edit hosting settings, send production tests, submit a sitemap or open indexing is separate.

## Indexing and rollback

Production starts closed. The global HTML and HTTP policy now checks all of the following before allowing indexing:

1. WordPress `blog_public=1`.
2. Server-side `MRSEO_INDEXING_RELEASE` and `MRSEO_INDEXING_LOCALES` constants with a nonempty, valid locale list.
3. A protected WordPress option `mrseo_indexing_approval` that matches `mrseo_indexing_release_key()` for that release and exact list.
4. The request is a canonical GET or HEAD in the international registry, belongs to an approved locale, and has no query string. Previews, search, feeds, nonpublic and missing routes stay closed. Retired routes keep their HTTP 410/robots behavior.

The WordPress virtual robots.txt advertises `/mrseo-locales-sitemap.xml` and permits crawlers to read response directives. If there is a physical robots.txt or server-managed policy, verify its equivalent behavior from the public host. The combined sitemap remains useful as a full inventory during staging. If opening a locale subset, wait to submit that sitemap until all its URLs are approved.

**Before a separately authorized rollout:** capture the theme SHA, back up the database and WordPress config using the provider's protected backup path, verify restoration in isolation, and record page-cache/CDN purge and monitoring access. Keep `blog_public=0` and leave the approval option unset until the rollout window. Prepare the exact constants and locale list in the protected config. Verify that redirects, CDN cache keys and the origin do not retain any independent global robots rules that would conflict.

**Rollout:** retrieve the exact approval key via `wp eval 'echo mrseo_indexing_release_key();'` and write it to `mrseo_indexing_approval` with authorized WP-CLI access. Set `blog_public=1` in the approved window. The option changes flush the WordPress object cache and emit `mrseo_indexing_cache_purge`. Integrate that hook with the installed page-cache provider or use its authorized purge command. Purge the CDN and any reverse proxy separately. Compare cold and warmed HTML/HTTP robots on approved, not-yet-approved and protected paths before submitting anything to Search Console. Each locale expansion requires a new approval key and purge.

**Emergency reclose:** set `blog_public=0` and delete `mrseo_indexing_approval`. Purge all cache layers and verify both directives in HTML and HTTP. Roll back theme code to the recorded production SHA only after authorization. That version retains the same private post type, but does not automatically store new enquiries from all locales. Preserve entries received after a release by retaining the current database. Restore or reconcile individual data only if necessary, with a security-controlled backup.

## Enquiry journal and email

- The same private `mrseo_enquiry` records are retained. New entries include a stable WordPress ID and UUID reference, WordPress timestamp, locale and hreflang, validated source page, sanitized UTM fields supplied on the form URL, submitted message and processing state. Only `manage_options` users have access. Records are excluded from public requests, internal search, the REST API, website sitemap and the standard WordPress content export. Form and result responses carry no-cache headers. Verify that production cache rules honor them.
- Storage is completed before mail handoff. The visitor sees a localized receipt after storage, even if handoff fails. A short-lived signed redirect receipt carries no enquiry ID or personal data. No analytics event, cookie or third-party tag is involved.
- The existing primary-database and per-IP mechanisms are required. The journal uses MySQL/MariaDB named locks on its primary connection for concurrent claims. Identical normalized requests within ten minutes reuse the receipt. Distinct requests from the same IP retain the 90-second cooldown. Verify that production's trusted proxy configuration gives WordPress the intended client address before relying on that cooldown. WordPress never trusts arbitrary forwarding headers.
- An administrator can retry pending or failed handoff with a POST and nonce. The journal records UTC attempt times and generic results. `accepted` means WordPress accepted the message for handoff. If a worker dies in `sending`, use provider logs to establish whether the message left before resolving or retrying. Partial multi-recipient handoff can require tracing each recipient individually. An unconfirmed transport result is deliberately not retried automatically.
- The administrator can permanently delete an entry. WordPress cron removes expired records after 90 days by default. An integer `MRSEO_ENQUIRY_RETENTION_DAYS` can set 1–365 days after approval. Ensure scheduled events execute even with CDN caching. Mailbox and backup retention are controlled separately.
- Turnstile keeps the existing opt-in pilot. After site-specific verification, a server-side `MRSEO_TURNSTILE_ALL_LOCALES=true` can expand the widget and verification to all forms. The key and both flags remain server-side. Verify the EU consent requirements and challenge, invalid and unavailable states before expanding, including a user path when the provider is unavailable.

### Prepared canaries (held for separate approval)

| Route | Configured recipient(s) | Test payload |
| --- | --- | --- |
| `/contact/` for UA, RU and EN routing | `mrseo.com.ua@gmail.com` and `chessnok@ukr.net` | `MrSeo.tech Launch QA DIRECT — synthetic, no reply needed` |
| `/md/contact/` for the other 19 locales | `hello@mrseo.tech` | `MrSeo.tech Launch QA INTERNATIONAL — synthetic, no reply needed` |

The From address is `hello@mrseo.tech`. Confirm the working recipient mailboxes, any forwarding and the domain-controlled Reply-To with the owner before submitting. For each approved canary capture its private reference, transport provider message ID, inbox or spam outcome, SMTP deferrals and final recipient. Inspect public DNS SPF and DMARC, the actual DKIM selector and Authentication-Results from the received message. Admin retry can redeliver after an observed failure.

## Audit boundaries and remaining production proof

- **Consent:** neither the theme source nor the local browser sample provided evidence of optional analytics/ad tags or cookies. A production plugin, CDN or tag manager can inject these and requires a production browser trace. Review fresh sessions in EU and non-EU regions before the first decision, then refusal, approval, category changes and revocation. Test contact forms under refusal. Enable an appropriately localized Consent Mode v2 interface only if the actual inventory warrants it. No GA4, GTM, Ads IDs or paid CMP are assumed. Verify legal-operator identity and actual enquiry retention and processors on the existing privacy notices before launch.
- **Security:** deployment is theme-only. Obtain read-only WordPress and host access for actual core/PHP/plugin version and patch reports, active plugins, trusted proxy/WAF rules, REST/XML-RPC dependency review, file permissions and webroot policy, HTTPS/mixed content, headers and public exclusion of sensitive files. Test known, approved URLs at low rate and inspect backup placement in hosting rather than enumerating paths. Do not disable WordPress endpoints without checking dependants.
- **Performance:** preserve 3D and existing bundles. With public host access, compare browser cold/repeat and CDN MISS/HIT separately. Measure TTFB, compression, asset/font waterfall, long tasks and response headers. Check OPcache and host metrics through the host's read-only dashboard. Investigate server-side causes of 429 through logs. Pace requests and honor both forms of `Retry-After`; stop a long run if the server still throttles. Use 28-day CrUX p75 or an approved, consent-aware RUM stream for LCP, CLS and INP. A lab long-task measurement is not INP.
- **Access needed:** restricted HTTPS access to the public host for the browser/headers/consent checks, read-only WordPress and host health/config views, and a restricted mail transport and inbox trace for delivery. Production HTTPS could not be reached from this managed workspace. No production action was performed.

## Isolated before/after lab sample

Chromium Pixel 5 profile, 4× CPU slowdown, three fresh contexts per route and one repeat load per context, local PHP/WordPress and network. Values are medians in milliseconds (cold / repeat). Baseline and candidate both returned 42/42 HTTP 200 and issued zero external requests or cookies on the sampled pages. Maximum observed CLS was 0 before and 0.0049 after. These observations do not reproduce hosting, CDN conditions or field INP.

| Route | LCP baseline | LCP candidate | TTFB baseline | TTFB candidate |
| --- | ---: | ---: | ---: | ---: |
| `/` | 860 / 388 | 968 / 492 | 299 / 122 | 284 / 175 |
| `/seo/` | 1020 / 668 | 908 / 492 | 227 / 143 | 250 / 150 |
| `/google-ads/` | 924 / 504 | 884 / 648 | 208 / 123 | 242 / 143 |
| `/web-development/` | 940 / 528 | 980 / 536 | 272 / 134 | 187 / 134 |
| `/fr/seo/` | 924 / 608 | 944 / 672 | 267 / 146 | 299 / 149 |
| `/md/seo/` | 992 / 572 | 908 / 568 | 218 / 151 | 266 / 168 |
| `/pl/contact/` | 796 / 360 | 876 / 448 | 295 / 115 | 286 / 120 |

The homepage lab median TBT moved from 136 / 85 ms to 342 / 264 ms. The sample and unchanged artwork, CSS and JavaScript do not identify a cause. Profile the homepage first when a comparable production or public-like test circuit is available. The automated UA performance script now handles delta-seconds and HTTP-date `Retry-After`, makes one bounded retry and stops the shard if throttling persists. The recorded baseline production holdout was `/seo/` at LCP 2512 ms, TTFB 1406 ms in a cold lab sample. [Baseline production artifact](https://github.com/mrseoua/mrseo-tech/actions/runs/48950669623/artifacts/16606358991)

The isolated launch suite verified staged robots rules, 989 unique sitemap URLs, 22 private enquiry records after mocked transport failures, deduplication, UTM/source fields and the administrator retry with nonce validation. SMTP and field CWV remain production acceptance steps.
