#!/usr/bin/env python3
"""Read-only production HTTP audit for the international site.

Runs AFTER WordPress theme deployment on GitHub Actions. Does not modify pages,
send forms, submit sitemaps, change robots or remove noindex.
"""
import concurrent.futures
import html
import os
from html.parser import HTMLParser
from urllib.request import Request, urlopen
from urllib.parse import urljoin, urlsplit
import re, unicodedata
from urllib.error import HTTPError, URLError
import xml.etree.ElementTree as ET

HOST = "https://mrseo.tech"
SITEMAP = HOST + "/mrseo-locales-sitemap.xml"
from pathlib import Path
import json
RETIRED = json.loads((Path(__file__).resolve().parents[1]/'wp-content/themes/mrseo-tech/inc/ua-retired-services.json').read_text())
EXPECTED_PAGES = 985
EXPECT_OPEN = os.environ.get("MRSEO_EXPECT_INDEXING") == "open"
UA_EXTRA = ['client-portals','data-parsing','payment-integration','mobile-app-development','ecommerce-mobile-apps','corporate-mobile-apps','pwa-development'] + ['horoshop/'+key for key in ('setup','seo','audit','ads','search-ads','shopping','pmax','feeds','ga4')]
NS = {"s": "http://www.sitemaps.org/schemas/sitemap/0.9",
      "x": "http://www.w3.org/1999/xhtml"}
USER_AGENT = "MrSeoInternationalPrelaunchAudit/1.0"
SAMPLE = [
    "/", "/ru/", "/en/", "/pl/", "/de/",
    "/seo/", "/ru/seo/", "/en/seo/", "/pl/seo/", "/de/seo/",
    "/en/website-design/", "/pl/tworzenie-stron-internetowych/",
    "/pl/local-seo/", "/pl/landing-pages/", "/pl/international-seo/",
    "/pl/sklepy-woocommerce-shopify/", "/pl/web-applications/",
    "/pl/ga4-conversions/", "/pl/crm-development/",
    "/de/local-seo/", "/de/website-design/", "/de/google-shopping/",
    "/de/online-shop-development/", "/de/web-applications/",
    "/de/woocommerce-shopify-stores/", "/de/merchant-center-help/",
    "/fr/local-seo/", "/fr/woocommerce-shopify-stores/", "/fr/web-applications/",
    "/it/local-seo/", "/it/google-shopping/", "/it/woocommerce-shopify-stores/",
    "/it/api-integrations/", "/it/web-applications/",
    "/es/local-seo/", "/es/google-shopping/", "/es/woocommerce-shopify-stores/",
    "/es/api-integrations/", "/es/web-applications/",
    "/nl/local-seo/", "/nl/google-shopping/", "/nl/woocommerce-shopify-stores/",
    "/nl/api-integrations/", "/nl/web-applications/",
    "/ro/local-seo/", "/ro/google-shopping/", "/ro/woocommerce-shopify-stores/",
    "/ro/api-integrations/", "/ro/web-applications/",
    "/cs/local-seo/", "/cs/google-shopping/", "/cs/woocommerce-shopify-stores/",
    "/cs/api-integrations/", "/cs/web-applications/",
    "/pt/local-seo/", "/pt/google-shopping/", "/pt/woocommerce-shopify-stores/",
    "/pt/api-integrations/", "/pt/web-applications/",
    "/sv/local-seo/", "/sv/google-shopping/", "/sv/woocommerce-shopify-stores/",
    "/sv/api-integrations/", "/sv/web-applications/",
    "/da/local-seo/", "/da/google-shopping/", "/da/woocommerce-shopify-stores/",
    "/da/api-integrations/", "/da/web-applications/",
    "/fi/local-seo/", "/fi/google-shopping/", "/fi/woocommerce-shopify-stores/", "/fi/api-integrations/", "/fi/web-applications/",
    "/hu/local-seo/", "/hu/google-shopping/", "/hu/woocommerce-shopify-stores/", "/hu/api-integrations/", "/hu/web-applications/",
    "/sk/local-seo/", "/sk/google-shopping/", "/sk/woocommerce-shopify-stores/", "/sk/api-integrations/", "/sk/web-applications/",
    "/el/local-seo/", "/el/google-shopping/", "/el/woocommerce-shopify-stores/", "/el/api-integrations/", "/el/web-applications/",
    "/bg/local-seo/", "/bg/google-shopping/", "/bg/woocommerce-shopify-stores/", "/bg/api-integrations/", "/bg/web-applications/",
    "/hr/local-seo/", "/hr/google-shopping/", "/hr/woocommerce-shopify-stores/", "/hr/api-integrations/", "/hr/web-applications/",
    "/en/google-shopping/", "/pl/google-shopping/", "/google-shopping/",
    "/ru/google-shopping/", "/pl/problemy-merchant-center/",
    "/en/merchant-center-help/", "/ru/merchant-center/",
    "/en/wordpress-care/", "/pl/opieka-wordpress/",
    "/online-store-development/", "/pl/tworzenie-sklepow-internetowych/",
    "/en/online-shop-development/",
    "/fr/", "/it/", "/es/", "/nl/", "/ro/", "/cs/",
    "/fr/seo/", "/it/google-ads/", "/es/web-development/",
    "/nl/contact/", "/ro/privacy/", "/cs/seo/",
    "/fr/seo-audit/", "/it/ecommerce-seo/", "/es/analytics/", "/nl/website-design/",
    "/ro/online-shop-development/", "/cs/about/", "/fr/portfolio/",
    "/pt/", "/pt/seo-audit/", "/pt/contact/",
    "/sv/", "/sv/seo-audit/", "/sv/contact/",
    "/da/", "/da/seo-audit/", "/da/contact/",
    "/fi/", "/fi/seo-audit/", "/fi/contact/",
    "/hu/", "/hu/seo-audit/", "/hu/contact/",
    "/sk/", "/sk/seo-audit/", "/sk/contact/",
    "/el/", "/el/seo-audit/", "/el/contact/",
    "/bg/", "/bg/seo-audit/", "/bg/contact/",
    "/hr/", "/hr/seo-audit/", "/hr/contact/"
]
# New offers are Ukrainian-only; inspect all HTML and genuine self hreflang.
SAMPLE.extend(["/semantic-core/","/seo-content/","/google-search-ads/","/google-remarketing/","/consent-mode/","/competitor-price-monitoring/","/wordpress-development/","/business-automation/","/crm-development/","/ai-agents/","/chatbot-development/","/indexing-fixes/","/metadata-optimization/","/internal-linking/","/competitor-seo-analysis/","/search-console-setup/","/crawl-configuration/","/seo-redirects/","/structured-data/","/ai-search-optimization/"])
# Every approved Ukrainian service now has an actual Russian counterpart.
PAIRED_RU_SLUGS = (
    "local-business-websites", "landing-pages", "corporate-websites", "website-redesign",
    "local-seo", "service-business-seo", "international-seo", "local-google-ads",
    "google-ads-audit", "store-conversion", "store-migration",
    "website-maintenance", "website-speed-security",
)
UK_NEW_SLUGS = (
    "local-business-websites", "landing-pages", "corporate-websites", "website-redesign",
    "local-seo", "service-business-seo", "international-seo", "local-google-ads",
    "store-conversion", "store-migration", "website-speed-security",
    "woocommerce-shopify-stores", "catalog-automation", "api-integrations",
    "web-applications", "ga4-conversions",
    "wordpress-development", "business-automation", "crm-development",
    "business-dashboards", "client-portals", "mobile-app-development", "pricing",
    "technical-seo", "shopify-seo", "ai-search-optimization", "white-label-seo", "google-search-ads", "ai-agents", "chatbot-development", "payment-integration",
)
# Only genuine original Polish landing pages join their UA/RU/UK equivalents.
PL_MATCHED = {
    "landing-pages", "corporate-websites", "website-redesign",
    "local-seo", "service-business-seo", "international-seo", "local-google-ads",
    "store-conversion", "store-migration", "website-speed-security",
    "catalog-automation", "api-integrations", "web-applications",
}
UK_PLATFORM = {"woocommerce-shopify-stores": "sklepy-woocommerce-shopify"}
DE_MATCHED = {
    "landing-pages", "corporate-websites", "website-redesign",
    "local-seo", "service-business-seo", "international-seo",
    "local-google-ads", "google-ads-audit", "store-conversion",
    "store-migration", "website-speed-security",
    "catalog-automation", "api-integrations", "web-applications",
}
FR_MATCHED = {
    'local-seo',
    'service-business-seo',
    'international-seo',
    'local-google-ads',
    'google-ads-audit',
    'store-conversion',
    'store-migration',
    'landing-pages',
    'corporate-websites',
    'website-redesign',
    'website-speed-security',
    'catalog-automation',
    'api-integrations',
    'web-applications',
}
FR_COMMERCIAL = {
    'seo',
    'local-seo',
    'ecommerce-seo',
    'service-business-seo',
    'international-seo',
    'seo-audit',
    'seo-consulting',
    'technical-seo',
    'seo-relaunch',
    'shopify-seo',
    'wordpress-seo',
    'google-ads',
    'google-shopping',
    'local-google-ads',
    'google-ads-audit',
    'merchant-center-help',
    'performance-max',
    'online-shop-development',
    'woocommerce-shopify-stores',
    'shopify-development',
    'woocommerce-development',
    'store-conversion',
    'catalog-automation',
    'store-migration',
    'website-design',
    'service-websites',
    'landing-pages',
    'corporate-websites',
    'website-redesign',
    'wordpress-care',
    'website-speed-security',
    'wordpress-development',
    'websites-for-trades',
    'websites-for-lawyers',
    'websites-for-dentists',
    'websites-for-accountants',
    'websites-for-restaurants',
    'websites-for-real-estate',
    'web-development',
    'web-applications',
    'api-integrations',
    'business-automation',
    'ai-agents',
    'chatbot-development',
    'crm-development',
    'client-portals',
    'business-dashboards',
    'analytics',
    'ga4-conversions',
}

IT_MATCHED = {
    'local-seo',
    'service-business-seo',
    'international-seo',
    'local-google-ads',
    'google-ads-audit',
    'store-conversion',
    'store-migration',
    'landing-pages',
    'corporate-websites',
    'website-redesign',
    'website-speed-security',
    'catalog-automation',
    'api-integrations',
    'web-applications',
}
IT_COMMERCIAL = {
    'seo',
    'local-seo',
    'ecommerce-seo',
    'service-business-seo',
    'international-seo',
    'seo-audit',
    'seo-consulting',
    'technical-seo',
    'seo-relaunch',
    'shopify-seo',
    'wordpress-seo',
    'google-ads',
    'google-shopping',
    'local-google-ads',
    'google-ads-audit',
    'merchant-center-help',
    'performance-max',
    'online-shop-development',
    'woocommerce-shopify-stores',
    'shopify-development',
    'woocommerce-development',
    'store-conversion',
    'catalog-automation',
    'store-migration',
    'website-design',
    'service-websites',
    'landing-pages',
    'corporate-websites',
    'website-redesign',
    'wordpress-care',
    'website-speed-security',
    'wordpress-development',
    'websites-for-hotels',
    'websites-for-lawyers',
    'websites-for-doctors',
    'websites-for-dentists',
    'websites-for-accountants',
    'websites-for-restaurants',
    'websites-for-real-estate',
    'web-development',
    'custom-software',
    'web-applications',
    'api-integrations',
    'business-automation',
    'ai-agents',
    'chatbot-development',
    'crm-development',
    'client-portals',
    'business-dashboards',
    'analytics',
    'ga4-conversions',
}
ES_MATCHED = {
    'local-seo',
    'service-business-seo',
    'international-seo',
    'local-google-ads',
    'google-ads-audit',
    'store-conversion',
    'store-migration',
    'landing-pages',
    'corporate-websites',
    'website-redesign',
    'website-speed-security',
    'catalog-automation',
    'api-integrations',
    'web-applications',
}
ES_ALL_NEW = {
    'local-seo',
    'service-business-seo',
    'international-seo',
    'google-shopping',
    'local-google-ads',
    'google-ads-audit',
    'merchant-center-help',
    'woocommerce-shopify-stores',
    'store-conversion',
    'catalog-automation',
    'store-migration',
    'service-websites',
    'landing-pages',
    'corporate-websites',
    'website-redesign',
    'wordpress-care',
    'api-integrations',
    'website-speed-security',
    'web-applications',
}
ES_NATIVE_ADDITIONS = {
    'ai-agents',
    'business-automation',
    'business-dashboards',
    'chatbot-development',
    'client-portals',
    'crm-development',
    'custom-software',
    'ga4-conversions',
    'performance-max',
    'seo-consulting',
    'seo-for-dentists',
    'seo-for-hotels',
    'seo-for-lawyers',
    'seo-for-real-estate',
    'seo-for-restaurants',
    'seo-relaunch',
    'shopify-development',
    'shopify-seo',
    'technical-seo',
    'websites-for-dentists',
    'websites-for-hotels',
    'websites-for-lawyers',
    'websites-for-real-estate',
    'websites-for-restaurants',
    'woocommerce-development',
    'wordpress-development',
    'wordpress-seo',
}
NL_MATCHED = set(ES_MATCHED)
NL_ALL_NEW = set(ES_ALL_NEW)
NL_NATIVE_ADDITIONS = {
    'ai-agents',
    'business-automation',
    'business-dashboards',
    'chatbot-development',
    'client-portals',
    'crm-development',
    'custom-software',
    'ga4-conversions',
    'performance-max',
    'seo-consulting',
    'seo-for-lawyers',
    'seo-relaunch',
    'shopify-development',
    'shopify-seo',
    'technical-seo',
    'websites-for-dentists',
    'websites-for-real-estate',
    'websites-for-trades',
    'websites-for-zzp',
    'white-label-seo',
    'woocommerce-development',
    'wordpress-development',
    'wordpress-seo',
}
RO_MATCHED = NL_MATCHED | {'ga4-conversions', 'business-dashboards'}
RO_ALL_NEW = set(NL_ALL_NEW)
CS_MATCHED = RO_MATCHED | {'ga4-conversions', 'business-dashboards'}
CS_ALL_NEW = set(RO_ALL_NEW)
PT_MATCHED = RO_MATCHED | {'ga4-conversions', 'business-dashboards'}
PT_ALL_NEW = set(CS_ALL_NEW)
SV_MATCHED = set(PT_MATCHED) | {'ga4-conversions', 'business-dashboards'}
SV_ALL_NEW = set(PT_ALL_NEW)
SV_NATIVE_ADDITIONS = {
    'ai-agents',
    'business-automation',
    'business-dashboards',
    'client-portals',
    'custom-software',
    'ga4-conversions',
    'performance-max',
    'seo-consulting',
    'seo-relaunch',
    'shopify-development',
    'shopify-seo',
    'technical-seo',
    'websites-for-trades',
    'white-label-seo',
    'woocommerce-development',
    'wordpress-development',
    'wordpress-seo',
}
OTHER_EU_MATCHED = set(NL_MATCHED)
DA_MATCHED = OTHER_EU_MATCHED | {'ga4-conversions', 'business-dashboards'}
DA_ALL_NEW = set(SV_ALL_NEW)
DA_NATIVE_ADDITIONS = {
    'ai-agents',
    'business-automation',
    'business-dashboards',
    'client-portals',
    'crm-development',
    'custom-software',
    'ga4-conversions',
    'performance-max',
    'seo-consulting',
    'seo-relaunch',
    'shopify-development',
    'shopify-seo',
    'technical-seo',
    'websites-for-trades',
    'white-label-seo',
    'woocommerce-development',
    'wordpress-development',
    'wordpress-seo',
}
FI_NATIVE_ADDITIONS = {
    'ai-agents',
    'business-automation',
    'business-dashboards',
    'client-portals',
    'crm-development',
    'custom-software',
    'ga4-conversions',
    'performance-max',
    'seo-consulting',
    'seo-relaunch',
    'shopify-development',
    'shopify-seo',
    'technical-seo',
    'websites-for-trades',
    'white-label-seo',
    'woocommerce-development',
    'wordpress-development',
    'wordpress-seo',
}
FI_MATCHED = DA_MATCHED
CS_NATIVE_ADDITIONS = {
    'seo-consulting', 'technical-seo', 'seo-relaunch', 'shopify-seo', 'wordpress-seo',
    'white-label-seo', 'performance-max', 'shopify-development', 'woocommerce-development',
    'wordpress-development', 'websites-for-trades', 'custom-software', 'business-automation',
    'ai-agents', 'crm-development', 'client-portals', 'business-dashboards', 'ga4-conversions',
}
PT_NATIVE_ADDITIONS = {
    'seo-consulting', 'technical-seo', 'seo-relaunch', 'shopify-seo', 'wordpress-seo',
    'white-label-seo', 'performance-max', 'shopify-development', 'woocommerce-development',
    'wordpress-development', 'websites-for-trades', 'custom-software', 'business-automation',
    'ai-agents', 'crm-development', 'client-portals', 'business-dashboards', 'ga4-conversions',
}
RO_NATIVE_ADDITIONS = set(PT_NATIVE_ADDITIONS)
EL_NATIVE_ADDITIONS = set(PT_NATIVE_ADDITIONS)
HU_NATIVE_ADDITIONS = set(PT_NATIVE_ADDITIONS)
SK_NATIVE_ADDITIONS = {'seo-consulting','technical-seo','shopify-development','wordpress-development','custom-software'}
FINAL_MARKETS = {"hu":"hu-HU","sk":"sk-SK","el":"el-GR","bg":"bg-BG","hr":"hr-HR"}
DE_ALL_NEW = {
    "local-seo", "service-business-seo", "international-seo",
    "google-shopping", "local-google-ads", "google-ads-audit",
    "merchant-center-help", "online-shop-development", "woocommerce-shopify-stores",
    "store-conversion", "catalog-automation", "store-migration",
    "website-design", "service-websites", "landing-pages",
    "corporate-websites", "website-redesign", "wordpress-care",
    "api-integrations", "website-speed-security", "web-applications",
}
UK_MICRO = {"ga4-conversions", "catalog-automation",
            "api-integrations", "web-applications"}
SAMPLE.extend("/en/" + slug + "/" for slug in UK_NEW_SLUGS)
SAMPLE.extend("/" + slug + "/" for slug in PAIRED_RU_SLUGS)
SAMPLE.extend("/ru/" + slug + "/" for slug in PAIRED_RU_SLUGS)

def native_service_alternates(slug):
    locales = {
        "de-DE": "de", "fr-FR": "fr", "it-IT": "it", "es-ES": "es", "nl-NL": "nl"
    }
    if slug in {"ga4-conversions", "business-dashboards", "business-automation",
                "crm-development", "ai-agents", "chatbot-development", "client-portals"}:
        locales["pl-PL"] = "pl"
    if slug in SV_NATIVE_ADDITIONS:
        locales["sv-SE"] = "sv"
    if slug in DA_NATIVE_ADDITIONS:
        locales["da-DK"] = "da"
    if slug in FI_NATIVE_ADDITIONS:
        locales["fi-FI"] = "fi"
    if slug in CS_NATIVE_ADDITIONS:
        locales["cs-CZ"] = "cs"
    if slug in PT_NATIVE_ADDITIONS:
        locales["pt-PT"] = "pt"
    if slug in RO_NATIVE_ADDITIONS:
        locales["ro-RO"] = "ro"
    if slug in EL_NATIVE_ADDITIONS:
        locales["el-GR"] = "el"
    if slug in HU_NATIVE_ADDITIONS:
        locales["hu-HU"] = "hu"
    if slug in SK_NATIVE_ADDITIONS:
        locales["sk-SK"] = "sk"
    if slug == "business-automation":
        locales["hr-HR"] = "hr"
    if slug in ("wordpress-development", "business-automation"):
        locales["bg-BG"] = "bg"
    return {code: f"{HOST}/{locale}/{slug}/" for code, locale in locales.items()}


def assert_paired_ru_pages(sitemap):
    for slug in PAIRED_RU_SLUGS:
        ua = HOST + "/" + slug + "/"
        ru = HOST + "/ru/" + slug + "/"
        expected = {"uk-UA": ua, "ru": ru}
        if slug in UK_NEW_SLUGS or slug == "google-ads-audit":
            expected["en-GB"] = HOST + "/en/" + slug + "/"
        if slug in PL_MATCHED:
            expected["pl-PL"] = HOST + "/pl/" + slug + "/"
        if slug == "google-ads-audit":
            expected["pl-PL"] = HOST + "/pl/audyt-google-ads/"
        if slug in DE_MATCHED:
            expected["de-DE"] = HOST + "/de/" + slug + "/"
        if slug in FR_MATCHED:
            expected["fr-FR"] = HOST + "/fr/" + slug + "/"
        if slug in IT_MATCHED:
            expected["it-IT"] = HOST + "/it/" + slug + "/"
        if slug in ES_MATCHED:
            expected["es-ES"] = HOST + "/es/" + slug + "/"
        if slug in NL_MATCHED:
            expected["nl-NL"] = HOST + "/nl/" + slug + "/"
        if slug in RO_MATCHED:
            expected["ro-RO"] = HOST + "/ro/" + slug + "/"
        if slug in CS_MATCHED:
            expected["cs-CZ"] = HOST + "/cs/" + slug + "/"
        if slug in PT_MATCHED:
            expected["pt-PT"] = HOST + "/pt/" + slug + "/"
        if slug in SV_MATCHED:
            expected["sv-SE"] = HOST + "/sv/" + slug + "/"
        if slug in DA_MATCHED:
            expected["da-DK"] = HOST + "/da/" + slug + "/"
        if slug in FI_MATCHED:
            expected["fi-FI"] = HOST + "/fi/" + slug + "/"
        if slug in OTHER_EU_MATCHED:
            for locale, code in FINAL_MARKETS.items():
                expected[code] = HOST + "/" + locale + "/" + slug + "/"
        if slug in RETIRED: expected.pop("uk-UA",None)
        if slug == "google-ads-audit":
            if sitemap.get(HOST + "/en/google-ads-audit/") != expected:
                fail("UK Ads audit not reciprocal with UA/RU/PL/DE")
            if sitemap.get(HOST + "/pl/audyt-google-ads/") != expected:
                fail("PL Ads audit not reciprocal with UA/RU/UK/DE")
        if (slug not in RETIRED and sitemap.get(ua) != expected) or sitemap.get(ru) != expected:
            fail(f"RU/UA real hreflang counterpart missing or invented: {slug}")

def fetch(url, method="GET", timeout=16):
    req = Request(url, method=method,
                  headers={"User-Agent": USER_AGENT, "Accept": "text/html,application/xml;q=0.9,*/*;q=0.8"})
    with urlopen(req, timeout=timeout) as resp:
        body = resp.read() if method == "GET" else b""
        return resp.status, resp.geturl(), dict(resp.headers.items()), body

class HeadParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.in_head = False
        self.links = []
        self.robots = []
        self.titles = []
        self.descriptions = []
        self.anchors = []
        self.in_title = False
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "head":
            self.in_head = True
        if tag == 'a' and a.get('href'):
            self.anchors.append(a['href'])
        if not self.in_head:
            return
        if tag == 'title':
            self.titles.append('')
            self.in_title = True
        if tag == 'meta' and a.get('name','').lower() == 'description':
            self.descriptions.append(a.get('content',''))
        if tag == "link":
            self.links.append(a)
        if tag == "meta" and a.get("name", "").lower() == "robots":
            self.robots.append(a.get("content", ""))
    def handle_data(self, data):
        if self.in_title:
            self.titles[-1] += data
    def handle_endtag(self, tag):
        if tag == 'title':
            self.in_title = False
        if tag == "head":
            self.in_head = False

def fail(message):
    raise AssertionError(message)

def check_head(url):
    status, target, headers, body = fetch(url)
    if status != 200 or target != url:
        fail(f"GET response not canonical: {url} returned {status}, {target}")
    parser = HeadParser()
    parser.feed(body.decode("utf-8", errors="replace"))
    canonicals = [a.get("href") for a in parser.links if a.get("rel", "").lower() == "canonical"]
    if canonicals != [url]:
        fail(f"Canonical mismatch/duplication on {url}: {canonicals}")
    alternates = {}
    for a in parser.links:
        if a.get("rel", "").lower() == "alternate" and a.get("hreflang"):
            code = a["hreflang"]
            if code in alternates:
                fail(f"Duplicated hreflang {code} on {url}")
            alternates[code] = a.get("href")
    if alternates != sitemap[url]:
        fail(f"HTML vs sitemap hreflang mismatch on {url}: {alternates}, expected {sitemap[url]}")
    headers_lower = {k.lower():v.lower() for k,v in headers.items()}
    robots_header = headers_lower.get("x-robots-tag", "")
    robots_meta = " ".join(parser.robots)
    if EXPECT_OPEN:
        if re.search(r"\b(?:noindex|nofollow|none)\b", robots_header + " " + robots_meta, re.I):
            fail(f"Blocking robots directive on canonical URL: {url}")
    else:
        if not re.search(r"\bnoindex\b", robots_header + " " + robots_meta, re.I):
            fail(f"Staging noindex missing on {url}")
        if url.startswith(HOST + "/md/"):
            for location, value in (("robots header", robots_header), ("robots meta", robots_meta)):
                if not re.search(r"\bnoindex\b", value, re.I) or not re.search(r"\bnofollow\b", value, re.I):
                    fail(f"Missing noindex or nofollow in {location}: {url}")
    return parser

def check_head_request(url):
    status, target, headers, _ = fetch(url, method="HEAD")
    if status != 200 or target != url:
        fail(f"HEAD response bad: {url}: {status} -> {target}")
    if EXPECT_OPEN:
        robots = ", ".join(value for name, value in headers.items() if name.lower() == "x-robots-tag")
        if re.search(r"\b(?:noindex|nofollow|none)\b", robots, re.I):
            fail(f"Blocking X-Robots-Tag on canonical URL: {url}")
    return url

if __name__ == "__main__":
    # Indexing must not be defeated by a blanket robots.txt disallow.
    robots_status, robots_target, _, robots_bytes = fetch(HOST + "/robots.txt")
    if robots_status != 200:
        fail(f"robots.txt did not return 200: {robots_status}")
    robots_text = robots_bytes.decode("utf-8", "replace")
    if any(line.strip().lower() == "disallow: /"
           for line in robots_text.splitlines()):
        fail("robots.txt contains a full-site Disallow: /")
    status, target, headers, body = fetch(SITEMAP)
    if status != 200 or target != SITEMAP:
        fail(f"Sitemap inaccessible: {status} {target}")
    try:
        root = ET.fromstring(body)
    except ET.ParseError as exc:
        fail(f"Invalid raw sitemap XML at {SITEMAP}: {exc}")
    if root.tag != "{"+NS["s"]+"}urlset":
        fail(f"Unexpected sitemap root: {root.tag}")
    content_type = next((v for k,v in headers.items() if k.lower()=="content-type"), "")
    if "xml" not in content_type.lower():
        fail(f"Sitemap response is not XML: {content_type}")
    sitemap = {}
    for node in root.findall("s:url", NS):
        loc_node = node.find("s:loc", NS)
        if loc_node is None or not loc_node.text:
            fail("Sitemap URL has no <loc>")
        loc = loc_node.text.strip()
        if loc in sitemap:
            fail(f"Duplicate loc {loc}")
        if not loc.startswith(HOST + "/"):
            fail(f"External/unexpected canonical {loc}")
        alts = {}
        for item in node.findall("x:link", NS):
            code = item.attrib.get("hreflang")
            href = item.attrib.get("href")
            if not code or not href or code in alts:
                fail(f"Invalid/duplicate alternate on {loc}")
            alts[code] = href
        if not alts:
            fail(f"Missing hreflang on {loc}")
        sitemap[loc] = alts
    if len(sitemap) != EXPECTED_PAGES:
        fail(f"Sitemap has {len(sitemap)} URLs; expected {EXPECTED_PAGES}")

    ua_urls = [url for url, alts in sitemap.items() if alts.get('uk-UA') == url]
    assert len(ua_urls) == 44, ('UA sitemap count', len(ua_urls))
    for slug in ('opencart-seo','wordpress-seo'):
        ua, ru = HOST+'/'+slug+'/', HOST+'/ru/'+slug+'/'
        assert sitemap[ua]['ru'] == ru and sitemap[ru]['uk-UA'] == ua
        SAMPLE.extend([ua[len(HOST):],ru[len(HOST):]])
    assert sitemap.get(HOST+'/pricing/') == {'uk-UA':HOST+'/pricing/', 'ru':HOST+'/ru/pricing/', 'en-GB':HOST+'/en/pricing/'}
    for slug in UA_EXTRA:
        if slug in RETIRED: continue
        url = HOST + '/' + slug + '/'
        expected = {'uk-UA': url, 'ru': HOST + '/ru/' + slug + '/'}
        if slug in UK_NEW_SLUGS: expected['en-GB'] = HOST + '/en/' + slug + '/'
        if slug == 'client-portals':
            expected.update(native_service_alternates(slug))
        assert sitemap.get(url) == expected, ('Unexpected development service alternates', slug)
    SAMPLE[:] = sorted(path for path in set(SAMPLE) | {url[len(HOST):] for url in ua_urls} if path.strip('/') not in RETIRED)
    for slug,target in RETIRED.items():
        old=HOST+'/'+slug+'/'
        assert old not in sitemap and HOST+'/'+target+'/' in sitemap
        status,final,_,_=fetch(old,method='HEAD')
        assert status==200 and final==HOST+'/'+target+'/', ('Retired URL not redirected',old,final)
    for slug in ('orbit-lab','orbit-light','premium-tech-preview'):
        url=HOST+'/'+slug+'/'
        assert url not in sitemap
        try:
            fetch(url,method='HEAD')
            fail('Public test page still accessible: '+url)
        except HTTPError as error:
            if error.code!=410: raise
    assert_paired_ru_pages(sitemap)
    for slug in UK_NEW_SLUGS:
        uk_url = HOST + "/en/" + slug + "/"
        if slug in UK_PLATFORM:
            expected = {"en-GB": uk_url,
                        "pl-PL": HOST + "/pl/" + UK_PLATFORM[slug] + "/",
                        "de-DE": HOST + "/de/woocommerce-shopify-stores/",
                        "fr-FR": HOST + "/fr/woocommerce-shopify-stores/",
                        "it-IT": HOST + "/it/woocommerce-shopify-stores/",
                        "es-ES": HOST + "/es/woocommerce-shopify-stores/",
                        "nl-NL": HOST + "/nl/woocommerce-shopify-stores/",
                        "ro-RO": HOST + "/ro/woocommerce-shopify-stores/",
                        "cs-CZ": HOST + "/cs/woocommerce-shopify-stores/",
                        "pt-PT": HOST + "/pt/woocommerce-shopify-stores/",
                        "sv-SE": HOST + "/sv/woocommerce-shopify-stores/",
                        "da-DK": HOST + "/da/woocommerce-shopify-stores/",
                        "fi-FI": HOST + "/fi/woocommerce-shopify-stores/",
                        "hu-HU": HOST + "/hu/woocommerce-shopify-stores/",
                        "sk-SK": HOST + "/sk/woocommerce-shopify-stores/",
                        "el-GR": HOST + "/el/woocommerce-shopify-stores/",
                        "bg-BG": HOST + "/bg/woocommerce-shopify-stores/",
                        "hr-HR": HOST + "/hr/woocommerce-shopify-stores/"}
        elif slug in UK_MICRO:
            expected = {"uk-UA": HOST + "/" + slug + "/",
                        "ru": HOST + "/ru/" + slug + "/",
                        "en-GB": uk_url}
            if slug in PL_MATCHED:
                expected["pl-PL"] = HOST + "/pl/" + slug + "/"
            if slug in DE_MATCHED:
                expected["de-DE"] = HOST + "/de/" + slug + "/"
            if slug in FR_MATCHED:
                expected["fr-FR"] = HOST + "/fr/" + slug + "/"
            if slug in IT_MATCHED:
                expected["it-IT"] = HOST + "/it/" + slug + "/"
            if slug in ES_MATCHED:
                expected["es-ES"] = HOST + "/es/" + slug + "/"
            if slug in NL_MATCHED:
                expected["nl-NL"] = HOST + "/nl/" + slug + "/"
            if slug in RO_MATCHED:
                expected["ro-RO"] = HOST + "/ro/" + slug + "/"
            if slug in CS_MATCHED:
                expected["cs-CZ"] = HOST + "/cs/" + slug + "/"
            if slug in PT_MATCHED:
                expected["pt-PT"] = HOST + "/pt/" + slug + "/"
            if slug in SV_MATCHED:
                expected["sv-SE"] = HOST + "/sv/" + slug + "/"
            if slug in DA_MATCHED:
                expected["da-DK"] = HOST + "/da/" + slug + "/"
            if slug in FI_MATCHED:
                expected["fi-FI"] = HOST + "/fi/" + slug + "/"
            if slug in OTHER_EU_MATCHED:
                for locale, code in FINAL_MARKETS.items():
                    expected[code] = HOST + "/" + locale + "/" + slug + "/"
        else:
            expected = {"uk-UA": HOST + "/" + slug + "/",
                        "ru": HOST + "/ru/" + slug + "/",
                        "en-GB": uk_url}
            if slug in PL_MATCHED:
                expected["pl-PL"] = HOST + "/pl/" + slug + "/"
            if slug in DE_MATCHED:
                expected["de-DE"] = HOST + "/de/" + slug + "/"
            if slug in FR_MATCHED:
                expected["fr-FR"] = HOST + "/fr/" + slug + "/"
            if slug in IT_MATCHED:
                expected["it-IT"] = HOST + "/it/" + slug + "/"
            if slug in ES_MATCHED:
                expected["es-ES"] = HOST + "/es/" + slug + "/"
            if slug in NL_MATCHED:
                expected["nl-NL"] = HOST + "/nl/" + slug + "/"
            if slug in RO_MATCHED:
                expected["ro-RO"] = HOST + "/ro/" + slug + "/"
            if slug in CS_MATCHED:
                expected["cs-CZ"] = HOST + "/cs/" + slug + "/"
            if slug in PT_MATCHED:
                expected["pt-PT"] = HOST + "/pt/" + slug + "/"
            if slug in SV_MATCHED:
                expected["sv-SE"] = HOST + "/sv/" + slug + "/"
            if slug in DA_MATCHED:
                expected["da-DK"] = HOST + "/da/" + slug + "/"
            if slug in FI_MATCHED:
                expected["fi-FI"] = HOST + "/fi/" + slug + "/"
            if slug in OTHER_EU_MATCHED:
                for locale, code in FINAL_MARKETS.items():
                    expected[code] = HOST + "/" + locale + "/" + slug + "/"
        if slug in RETIRED: expected.pop("uk-UA",None)
        if slug in {"technical-seo", "shopify-seo", "white-label-seo", "ai-search-optimization"}:
            expected = {"en-GB": uk_url}
        if slug in {"ga4-conversions", "wordpress-development", "business-automation",
                    "crm-development", "business-dashboards", "client-portals", "technical-seo",
                    "shopify-seo", "ai-agents", "chatbot-development"}:
            expected.update(native_service_alternates(slug))
        if any(sitemap.get(href) != expected for href in expected.values()):
            fail(f"Unpaired real international service: {slug}")


    # Standalone Poland-specific pages must be in the sitemap and must have
    # truthful self or reciprocally matched hreflang, never a fabricated translation.
    for slug in PL_MATCHED:
        url = HOST + "/pl/" + slug + "/"
        if url not in sitemap or sitemap[url].get("pl-PL") != url:
            fail(f"Missing real Polish canonical: {slug}")
    for slug in FR_COMMERCIAL:
        url = HOST + "/fr/" + slug + "/"
        if url not in sitemap or sitemap[url].get("fr-FR") != url:
            fail(f"Missing French canonical: {slug}")
    if sum(url.startswith(HOST + "/fr/") for url in sitemap) != 54:
        fail("Incorrect French sitemap coverage")
    for slug in IT_COMMERCIAL:
        url = HOST + "/it/" + slug + "/"
        if url not in sitemap or sitemap[url].get("it-IT") != url:
            fail(f"Missing Italian canonical: {slug}")
    if sum(url.startswith(HOST + "/it/") for url in sitemap) != 56:
        fail("Incorrect Italian sitemap coverage")
    for slug in ES_ALL_NEW | ES_NATIVE_ADDITIONS:
        url = HOST + "/es/" + slug + "/"
        if url not in sitemap or sitemap[url].get("es-ES") != url:
            fail(f"Missing Spanish canonical: {slug}")

    for slug in NL_ALL_NEW | NL_NATIVE_ADDITIONS:
        url = HOST + "/nl/" + slug + "/"
        if url not in sitemap or sitemap[url].get("nl-NL") != url:
            fail(f"Missing Dutch canonical: {slug}")

    if sum(url.startswith(HOST + "/ro/") for url in sitemap) != 50:
        fail("Incorrect Romanian sitemap coverage")
    for slug in RO_ALL_NEW | RO_NATIVE_ADDITIONS:
        url = HOST + "/ro/" + slug + "/"
        if url not in sitemap or sitemap[url].get("ro-RO") != url:
            fail(f"Missing Romanian canonical: {slug}")

    for slug in CS_ALL_NEW | CS_NATIVE_ADDITIONS:
        url = HOST + "/cs/" + slug + "/"
        if url not in sitemap or sitemap[url].get("cs-CZ") != url:
            fail(f"Missing Czech canonical: {slug}")

    for slug in PT_ALL_NEW | PT_NATIVE_ADDITIONS:
        url = HOST + "/pt/" + slug + "/"
        if url not in sitemap or sitemap[url].get("pt-PT") != url:
            fail(f"Missing Portuguese canonical: {slug}")

    for slug in SV_ALL_NEW | SV_NATIVE_ADDITIONS:
        url = HOST + "/sv/" + slug + "/"
        if url not in sitemap or sitemap[url].get("sv-SE") != url:
            fail(f"Missing Swedish canonical: {slug}")

    for slug in DA_ALL_NEW | DA_NATIVE_ADDITIONS:
        url = HOST + "/da/" + slug + "/"
        if url not in sitemap or sitemap[url].get("da-DK") != url:
            fail(f"Missing Danish canonical: {slug}")

    for slug in DA_ALL_NEW | FI_NATIVE_ADDITIONS:
        url = HOST + "/fi/" + slug + "/"
        if url not in sitemap or sitemap[url].get("fi-FI") != url:
            fail(f"Missing Finnish canonical: {slug}")

    if sum(url.startswith(HOST + "/el/") for url in sitemap) != 50:
        fail("Incorrect Greek sitemap coverage")
    for slug in EL_NATIVE_ADDITIONS:
        url = HOST + "/el/" + slug + "/"
        if url not in sitemap or sitemap[url].get("el-GR") != url:
            fail(f"Missing Greek canonical: {slug}")

    if sum(url.startswith(HOST + "/hu/") for url in sitemap) != 50:
        fail("Incorrect Hungarian sitemap coverage")
    for slug in HU_NATIVE_ADDITIONS:
        url = HOST + "/hu/" + slug + "/"
        if url not in sitemap or sitemap[url].get("hu-HU") != url:
            fail(f"Missing Hungarian canonical: {slug}")

    if sum(url.startswith(HOST + "/sk/") for url in sitemap) != 37:
        fail("Incorrect Slovak sitemap coverage")
    for slug in SK_NATIVE_ADDITIONS:
        url = HOST + "/sk/" + slug + "/"
        if url not in sitemap or sitemap[url].get("sk-SK") != url:
            fail(f"Missing Slovak canonical: {slug}")

    for locale, code in FINAL_MARKETS.items():
        for slug in DA_ALL_NEW:
            url = HOST + "/" + locale + "/" + slug + "/"
            if url not in sitemap or sitemap[url].get(code) != url:
                fail(f"Missing final-market canonical: {locale}/{slug}")

    if sum(url.startswith(HOST + "/bg/") for url in sitemap) != 36:
        fail("Incorrect Bulgarian sitemap coverage")
    for slug in ("seo-consulting", "wordpress-development", "custom-software", "business-automation"):
        url = HOST + "/bg/" + slug + "/"
        if url not in sitemap or sitemap[url].get("bg-BG") != url:
            fail(f"Missing Bulgarian canonical: {slug}")
    if sum(url.startswith(HOST + "/hr/") for url in sitemap) != 35:
        fail("Incorrect Croatian sitemap coverage")
    for slug in ("websites-for-trades", "business-automation", "custom-software"):
        url = HOST + "/hr/" + slug + "/"
        if url not in sitemap or sitemap[url].get("hr-HR") != url:
            fail(f"Missing Croatian canonical: {slug}")

    md_core = {'', 'about', 'contact', 'portfolio', 'privacy', 'seo', 'website-design', 'online-shop-development'}
    if any('/md-ru/' in loc or 'ru-MD' in alternates for loc, alternates in sitemap.items()):
        fail('Retired ru-MD remains in sitemap')
    for market, code, slugs in (('md', 'ro-MD', md_core | {'google-ads'}),):
        expected = {f"{HOST}/{market}/" + (slug + "/" if slug else "") for slug in slugs}
        if {loc for loc in sitemap if loc.startswith(f"{HOST}/{market}/")} != expected:
            fail(f"Incorrect Moldovan {market} sitemap coverage")
        for slug in slugs:
            suffix = slug + "/" if slug else ""
            route = f"{HOST}/{market}/{suffix}"
            if sitemap[route].get(code) != route or sitemap[route].get('ro-RO') != f"{HOST}/ro/{suffix}":
                fail(f"Moldovan counterpart mismatch: {route}")
            SAMPLE.append(route[len(HOST):])

    # Completed Germany-specific service URLs must be real canonical pages.
    for slug in DE_ALL_NEW:
        url = HOST + "/de/" + slug + "/"
        if url not in sitemap or sitemap[url].get("de-DE") != url:
            fail(f"Missing real German canonical: {slug}")

    platform = HOST + "/pl/sklepy-woocommerce-shopify/"
    expected_platform = {"en-GB": HOST + "/en/woocommerce-shopify-stores/",
                         "pl-PL": platform,
                         "de-DE": HOST + "/de/woocommerce-shopify-stores/",
                         "fr-FR": HOST + "/fr/woocommerce-shopify-stores/",
                         "it-IT": HOST + "/it/woocommerce-shopify-stores/",
                         "es-ES": HOST + "/es/woocommerce-shopify-stores/",
                         "nl-NL": HOST + "/nl/woocommerce-shopify-stores/",
                        "ro-RO": HOST + "/ro/woocommerce-shopify-stores/",
                        "cs-CZ": HOST + "/cs/woocommerce-shopify-stores/",
                        "pt-PT": HOST + "/pt/woocommerce-shopify-stores/",
                        "sv-SE": HOST + "/sv/woocommerce-shopify-stores/",
                        "da-DK": HOST + "/da/woocommerce-shopify-stores/",
                        "fi-FI": HOST + "/fi/woocommerce-shopify-stores/",
                        "hu-HU": HOST + "/hu/woocommerce-shopify-stores/",
                        "sk-SK": HOST + "/sk/woocommerce-shopify-stores/",
                        "el-GR": HOST + "/el/woocommerce-shopify-stores/",
                        "bg-BG": HOST + "/bg/woocommerce-shopify-stores/",
                        "hr-HR": HOST + "/hr/woocommerce-shopify-stores/"}
    if sitemap.get(platform) != expected_platform:
        fail("PL WooCommerce and Shopify route not reciprocally matched")

    # Cross-check published XML for self, reciprocal tags and no invented URLs.
    for loc, alts in sitemap.items():
        if loc not in alts.values():
            fail(f"Missing self-referencing hreflang for {loc}")
        for code, href in alts.items():
            if href not in sitemap:
                fail(f"Alternate URL absent from sitemap: {loc} {code} {href}")
            if sitemap[href] != alts:
                fail(f"Non-reciprocal hreflang: {loc} -> {href}")

    # HEAD checks cover the complete inventory without downloading every HTML page.
    problems = []
    with concurrent.futures.ThreadPoolExecutor(max_workers=4) as pool:
        futures = {pool.submit(check_head_request, url):url for url in sitemap}
        for future in concurrent.futures.as_completed(futures):
            try:
                future.result()
            except Exception as exc:
                problems.append(f"{futures[future]}: {exc}")
    if problems:
        fail(f"{len(problems)} URLs failed live HEAD checks:\n" + "\n".join(problems[:24]))

    # These routes are deliberately not available as translated public services.
    for path in ("/en/horoshop/", "/pl/horoshop/", "/de/horoshop/", "/en/not-a-real-service/",
                 "/fr/horoshop/", "/it/horoshop/", "/es/horoshop/", "/nl/horoshop/",
                 "/ro/horoshop/", "/cs/horoshop/", "/fr/not-a-real-service/",
    "/pt/horoshop/",
    "/sv/horoshop/",
    "/da/horoshop/",
    "/fi/horoshop/",
    "/hu/horoshop/",
    "/sk/horoshop/",
    "/el/horoshop/",
    "/bg/horoshop/",
    "/hr/horoshop/"):
        try:
            code, final, _, _ = fetch(HOST + path, method="HEAD")
            fail(f"Unavailable service unexpectedly returns HTTP {code}: {final}")
        except HTTPError as error:
            if error.code != 404:
                fail(f"Expected 404 for {path}, got {error.code}")

    ua_metadata = {'title':{}, 'description':{}}
    ua_extra_links = {}
    ua_errors = []
    for path in SAMPLE:
        url = HOST + path
        if url not in sitemap:
            fail(f"Sample URL missing from inventory: {url}")
        parser = check_head(url)
        if url not in ua_urls:
            continue
        for field, values in (('title',parser.titles),('description',parser.descriptions)):
            if len(values)!=1 or not values[0].strip():
                ua_errors.append(f'{url}: missing or duplicate {field} elements')
                continue
            key=re.sub(r'\s+',' ',unicodedata.normalize('NFKC',values[0]).casefold()).strip()
            old=ua_metadata[field].get(key)
            if old and old!=url:
                ua_errors.append(f'Duplicate {field}: {old} / {url}')
            ua_metadata[field][key]=url
        for href in parser.anchors:
            if not href or href.startswith('#'):
                continue
            dest=urlsplit(urljoin(url,href))
            if dest.scheme not in ('http','https') or dest.hostname!='mrseo.tech':
                continue
            if dest.path.startswith(('/wp-admin/','/wp-login.php','/wp-json/','/wp-content/')) or dest.query:
                continue
            clean=HOST+(dest.path or '/')
            if clean not in sitemap:
                ua_extra_links.setdefault(clean,set()).add(url)
    for link,sources in sorted(ua_extra_links.items()):
        try:
            code,final,_,_=fetch(link,method='HEAD')
            if code!=200:
                ua_errors.append(f'HTTP {code}: {link}, linked from {sorted(sources)}')
            elif final!=link:
                print(f'UA internal redirect: {link} -> {final}')
        except Exception as exc:
            ua_errors.append(f'Internal link check failed: {link}, linked from {sorted(sources)}: {exc}')
    if ua_errors:
        fail('UA live metadata/link audit:\n'+'\n'.join(ua_errors))
    print(f'UA live metadata PASS: {len(ua_urls)} pages; unique titles/descriptions; {len(ua_extra_links)} extra internal destinations checked.')
    print(f"Live international SEO PASS: {len(sitemap)} actual HTTP 200 pages, "
          f"{len(SAMPLE)} HTML/canonical/hreflang checks, reciprocal XML sitemap, "
          f"and {'open canonical indexing' if EXPECT_OPEN else 'staging noindex'}.")
