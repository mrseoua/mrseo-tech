# MrSeo.tech · production diagnostics without data changes

Candidate [Draft PR #271](https://github.com/mrseoua/mrseo-tech/pull/271), HEAD `9beda7396b1e5f500444ce09ebff7b764908df68`. The live audit observes production on `63ef765`. Execute the private checks in the hosting control panel or in an authorized SSH session, as the existing WordPress service user. Share the listed fields and aggregates only. Do not share environment dumps, credentials, private log lines, request bodies, addresses, database dumps or mail subjects.

## 1. WordPress, PHP and plugins

From the site's WordPress directory:

```sh
wp core version
wp plugin list --skip-plugins --skip-themes --fields=name,status,version,update,update_version --format=table
wp theme list --skip-plugins --skip-themes --status=active --fields=name,status,version --format=table
wp config get DISABLE_WP_CRON --type=constant 2>/dev/null || true
wp cron event list --skip-plugins --skip-themes --fields=hook,next_run_gmt,recurrence --format=csv |
  awk -F, '$1 ~ /^mrseo_enquiry_cleanup(_backlog)?$/'
php -r '
printf("php=%s sapi=%s opcache.enable=%s opcache.enable_cli=%s opcache.validate_timestamps=%s opcache.revalidate_freq=%s mbstring=%s\n",
PHP_VERSION, PHP_SAPI, ini_get("opcache.enable"), ini_get("opcache.enable_cli"),
ini_get("opcache.validate_timestamps"), ini_get("opcache.revalidate_freq"), extension_loaded("mbstring") ? "on" : "off");'
```

Cross-check the versions against vendor advisories. The PHP command reads the CLI SAPI. For live PHP-FPM, use the hosting dashboard's runtime settings or existing restricted metrics. Share web PHP version, OPcache enabled flag, timestamp validation, revalidation frequency, memory usage, hit rate and restarts. Compare the CLI and web PHP versions and whether the expected cache drop-ins exist. If WP-CLI is unavailable, obtain the equivalent read-only status from the hosting dashboard. A hosting-managed cron runner must be confirmed separately. Do not run the cron job to test it.

## 2. Candidate journal and database

The candidate stores enquiries in the existing private post type `mrseo_enquiry` and standard WordPress posts/postmeta tables. It requires no migration or new table. It uses `GET_LOCK` and `RELEASE_LOCK` to serialize claims and requires the relevant work to use the same primary MySQL/MariaDB connection. PHP must support `mbstring`. Admin-only access and storage before mail passed isolated WordPress QA.

The following commands inspect the engine and schema. The lock probe acquires and immediately releases a unique session-scoped advisory lock without changing records. Run it once as the configured WordPress database user on the approved connection.

```sh
wp db query "SELECT VERSION() AS db_version, @@read_only AS connection_read_only;"
wp db query "
SELECT GET_LOCK(CONCAT('mrseo-readonly-audit:',CONNECTION_ID()),0) AS acquired;
SELECT RELEASE_LOCK(CONCAT('mrseo-readonly-audit:',CONNECTION_ID())) AS released;"
wp_prefix="$(wp config get table_prefix --type=variable)"
case "$wp_prefix" in
  ''|*[!a-zA-Z0-9_]*) exit 1 ;;
esac
wp db query "
SELECT TABLE_NAME, ENGINE
FROM information_schema.TABLES
WHERE TABLE_SCHEMA=DATABASE()
  AND TABLE_NAME IN ('${wp_prefix}posts','${wp_prefix}postmeta','${wp_prefix}options');
SELECT TABLE_NAME,COLUMN_NAME
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA=DATABASE()
  AND ((TABLE_NAME='${wp_prefix}posts' AND COLUMN_NAME IN ('ID','post_content','post_date_gmt','post_type','post_status'))
    OR (TABLE_NAME='${wp_prefix}postmeta' AND COLUMN_NAME IN ('post_id','meta_key','meta_value'))
    OR (TABLE_NAME='${wp_prefix}options' AND COLUMN_NAME IN ('option_id','option_name','option_value')));"
for wp_dropin in db.php object-cache.php advanced-cache.php; do
  if test -f "wp-content/$wp_dropin"; then printf '%s present\n' "$wp_dropin"; fi
done
```

Expected `acquired=1` and `released=1` on the primary. If a database drop-in, proxy, connection pool or read/write split is present, ask the host to confirm the exact PHP/WordPress path keeps named-lock acquisition, data writes and release on the same primary session. A direct WP-CLI database probe alone establishes only its own connection. Avoid listing grants or database usernames. Have the host confirm that the WordPress service retains ordinary post, postmeta and options read/write access.

Where the host confirms a safe read-only WordPress bootstrap, check the database drop-in through `$wpdb` as well. WP-CLI skips ordinary themes and plugins below. Must-use plugins and drop-ins can still load, so use the host's approved read-only session or a representative clone if their startup behavior is unknown.

```sh
wp --skip-plugins --skip-themes eval '
global $wpdb;
$id = (string) $wpdb->get_var("SELECT CONNECTION_ID()");
$key = "mrseo-readonly-audit:" . substr(hash("sha256", $id . ":" . wp_generate_uuid4()), 0, 32);
$acquired = (string) $wpdb->get_var($wpdb->prepare("SELECT GET_LOCK(%s,0)", $key));
try {
    $owned = (string) $wpdb->get_var($wpdb->prepare("SELECT IS_USED_LOCK(%s)", $key));
    echo "acquired=" . ($acquired === "1" ? "yes" : "no") . " same_session=" . ($id !== "" && $owned === $id ? "yes" : "no") . PHP_EOL;
} finally {
    if ($acquired === "1") {
        $released = (string) $wpdb->get_var($wpdb->prepare("SELECT RELEASE_LOCK(%s)", $key));
        echo "released=" . ($released === "1" ? "yes" : "no") . PHP_EOL;
    }
}'
```

A successful CLI probe supports the database compatibility assessment. The hosting side must still confirm the same behavior through the PHP-FPM connection and under normal worker routing.

Scheduled deletion cannot be inferred from HTTP. Confirm the agreed retention before releasing the candidate. The proposed setting is 90 days for the private WordPress journal, with mailbox and backup policies decided separately. Compare legacy cleanup events and the host scheduler state without firing the hook.

## 3. Cache, WAF and server limits

1. From the edge and page-cache dashboards, export the configured cache scope/methods, request cookie and query-string keys, explicit bypass rules, cache statuses, and aggregate hit rate for the measurement period. Identify the persistent object cache, eviction risk for the existing 90-second rate transient, and consistency across PHP workers.
2. For the candidate, verify through the platform configuration that POST, WordPress admin, contact routes, signed receipt URLs and responses with `private, no-store` bypass all shared caches. Preserve query-string isolation and the indexing rollout's object/page/CDN purge sequence. The existing release and candidate can give different contact-page headers. Compare staged candidate headers independently from this live baseline. A GET-only check cannot validate the handling of a POST on production.
3. Read WAF/CDN and hostname access metrics for timestamped 429 responses. Share only time window, rule identifier or class, rate threshold, counts and `Retry-After` behavior. Identify whether the response came from the CDN, reverse proxy, WordPress or hosting limits. For PHP-FPM, report limits and aggregate saturation for workers, upstream timeouts and memory/CPU. No configuration changes or load tests are needed.

## 4. Mail transport and DNS

1. In the mail or WordPress SMTP dashboard, record the transport type (local MTA, SMTP relay or API), provider, port/TLS policy, queue health, failures, deferrals and bounces as aggregate counts. Keep configuration values such as usernames, API keys, relay passwords and full messages private.
2. In the DNS dashboard, verify a single SPF policy, MX providers and DMARC policy. Confirm the actual DKIM selector with the provider and look up its public record. Share selector presence and authentication outcomes only. Avoid printing DMARC report recipients.
3. For actual inbox verification, confirm the two configured routes privately and obtain separate approval for the two synthetic submissions. Compare arrival, spam placement, SPF/DKIM/DMARC alignment and delivery to each destination using redacted provider evidence. `wp_mail()` acceptance is a transport handoff state.

## 5. Report scope

- Public smoke evidence comes from the [production-only GitHub workflow](https://github.com/mrseoua/mrseo-tech/actions/runs/48969962105). The run contains sampled paths and minimized HTTP/browser/DNS values. No production credentials, forms or deployment steps are involved.
- No live database credentials are passed to GitHub. Read-only database, hosting and mail configuration remain separate verification steps. Public headers and browser results cannot establish server-side configuration or authentication.

## Production observations

[Public browser, HTTP and DNS run 48969962105](https://github.com/mrseoua/mrseo-tech/actions/runs/48969962105) sampled nine routes in 21 navigations. Every sampled HTTPS page returned 200 and contained both `noindex` and `nofollow` in the HTML and HTTP headers. HTTP redirected to HTTPS with 301. The browser observed no mixed content. The virtual production robots.txt allowed crawling and lacked a sitemap declaration. The candidate adds that declaration.

The fresh anonymous sessions showed no cookie names, Set-Cookie, analytics/advertising endpoints, dataLayer, gtag or detected CMP. The only third-party host was the functional Turnstile service on UA and PL contacts. The probe did not submit any form or challenge. Consent Mode v2 and a CMP are not indicated by the traffic observed on these paths. Reassess if adding advertising or analytics, or if authenticated, geo-targeted or tag-manager configurations enable other traffic.

All inspected responses lacked HSTS, CSP and CSP Report-Only, X-Frame-Options, X-Content-Type-Options, Referrer-Policy and Permissions-Policy. Web policy owners should confirm and introduce suitable headers through a tested configuration. Turnstile, WordPress and the existing visual effects must be included in policy testing. No change was made during the audit.

Production responded with both Brotli and Gzip in explicit negotiation and uncompressed HTML for identity. No page exposed a CDN HIT/MISS signal or an Age value in the browser probe. UA contact returned private/no-store. PL and MD-RU contact did not expose equivalent Cache-Control in the sample. This is a header observation and does not establish that personal data or form POSTs are cached. The candidate's contact no-cache behavior passed isolated QA. Review the actual reverse-proxy and CDN bypass rules before release.

Cold synthetic TTFB was 809–1,043 ms, cold LCP 1,424–1,964 ms, and maximum observed CLS 0.0084. Repeated public navigations of four core paths returned TTFB 426–629 ms. Network interception disables the browser cache, so repeat is a second request to the public edge. No field percentile or CDN cache hit ratio can be computed from this sample.

### Homepage TBT attribution

The original cold series was 128, 136, 247 ms before and 751, 182, 342 ms after. Those three-per-version observations were from separate runs without a main-thread trace. In a new interleaved matched comparison with the same isolated WordPress database, browser settings and 4× CPU throttle, five samples per combination gave these cold medians:

| Version | Normal motion TBT | Reduced motion TBT |
| --- | ---: | ---: |
| `63ef765` | 1,023 ms | 435 ms |
| `9beda73` | 846 ms | 574 ms |

The absolute values depend on the software-rendered Chromium environment and trace settings. Both isolated revisions and the public homepage attributed the main long frames to the existing `home-uk-premium.js` module. The module, static assets and home template match across both revisions. On production, cold normal-motion TBT varied from 105 to 567 ms within one build. The historical increase did not reproduce as a consistent candidate regression. This comparison identifies an existing source of main-thread load and leaves the exact cause of the historical 136 → 342 ms shift undetermined.

### DNS and caching cross-check

[Public cache and DNS run 48970467303](https://github.com/mrseoua/mrseo-tech/actions/runs/48970467303) confirmed a single SPF policy with an include mechanism and a terminal SPF rule. The first run observed `~all` and an MX response. Google and Cloudflare both returned no DMARC TXT policy for `_dmarc.mrseo.tech`. Set a DMARC policy only after identifying authorized transports and checking SPF/DKIM alignment. DKIM signing on actual mail and inbox delivery remain unverified.

The homepage, `site.js` and `contact-ui.css` each served Brotli and Gzip on request without advertising `Vary: Accept-Encoding`. The two assets exposed ETag and Last-Modified with no explicit cache TTL in the response. UA contact consistently returned `private, no-store` while the PL and Moldovan Russian contact GETs repeated without Cache-Control. These checks do not establish shared-cache behavior for contact POST, receipt query strings, the object cache, or the CDN cache hit rate.

### Acceptance gates retained

- P1 · hosting owner to verify or implement the missing HTTP security policies and cache/compression handling in a separately approved change.
- P1 · mail owner to confirm the effective sender configuration and DMARC/DKIM status before public launch.
- P1 · production platform verification of primary-session locks, table types and cache bypass is pending. Confirm expiry and isolation using the preceding read-only commands and dashboard checks.
- The 90-day production retention period is an owner decision. The web and mail audit made no production changes.
