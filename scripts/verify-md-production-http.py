from collections import Counter
import hashlib
from html.parser import HTMLParser
import json
from pathlib import Path
import re
import time
from urllib.request import Request, urlopen
import xml.etree.ElementTree as ET

origin = "https://mrseo.tech"
theme = Path("wp-content/themes/mrseo-tech")
ns = {"s": "http://www.sitemaps.org/schemas/sitemap/0.9", "x": "http://www.w3.org/1999/xhtml"}


def read(url, accept):
    request = Request(url, headers={"User-Agent": "MrSeoInternationalPrelaunchAudit/1.0", "Accept": accept})
    with urlopen(request, timeout=25) as response:
        assert response.status == 200 and response.geturl() == url, (response.status, response.geturl())
        return response.read(), response.headers


def route_map(market):
    lines = Path(f"docs/market-design/{market}.md").read_text().splitlines()
    return {origin + row.split("|")[1].strip() for row in lines if row.startswith(("| /md/", "| /md-ru/") if market == "md" else "| /bg/")}


routes = {}
locales = {}
root = ET.fromstring(read(origin + "/mrseo-locales-sitemap.xml", "application/xml")[0])
for row in root.findall("s:url", ns):
    url = row.findtext("s:loc", namespaces=ns)
    assert url and url.startswith(origin + "/") and url not in routes, url
    links = [(link.attrib["hreflang"], link.attrib["href"]) for link in row.findall("x:link", ns)]
    assert len(dict(links)) == len(links), url
    own = [code for code, href in links if code != "x-default" and href == url]
    assert len(own) == 1, url
    routes[url] = dict(links)
    locales[url] = own[0]

assert len(routes) == 989
for url, alternates in routes.items():
    assert all(routes.get(destination) == alternates for destination in alternates.values()), url
counts = Counter(locales.values())
assert len(counts) == 22
assert all(counts[key] == count for key, count in {"ro-MD": 9, "ru-MD": 8, "ro-RO": 50, "ru": 57, "bg-BG": 36, "uk-UA": 42}.items()), counts
md = {url: links for url, links in routes.items() if locales[url] in ("ro-MD", "ru-MD")}
assert set(md) == route_map("md")
assert {url for url, locale in locales.items() if locale == "bg-BG"} == route_map("bg")
print("Production sitemap PASS: 989 URLs, 22 locales, reciprocal XML alternates", flush=True)

assets = ("assets/contact-ui.css", "assets/contact-ui.js", "assets/language-dropdown.css", "assets/site.js")
checksum = {}
for asset in assets:
    source = hashlib.sha256((theme / asset).read_bytes()).hexdigest()
    actual = hashlib.sha256(read(f"{origin}/{theme}/{asset}", "*/*")[0]).hexdigest()
    assert actual == source, (asset, source, actual)
    checksum[asset] = actual
    print("Production SHA-256 PASS", asset, actual, flush=True)


class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.lang = None
        self.canonical = []
        self.alternates = []
        self.robots = []
        self.descriptions = []
        self.title = []
        self.title_open = False

    def handle_starttag(self, tag, pairs):
        attrs = dict(pairs)
        if tag == "html":
            self.lang = attrs.get("lang")
        if tag == "title":
            self.title_open = True
        if tag == "link" and attrs.get("rel") == "canonical":
            self.canonical.append(attrs.get("href"))
        if tag == "link" and attrs.get("rel") == "alternate" and attrs.get("hreflang"):
            self.alternates.append((attrs["hreflang"], attrs.get("href")))
        if tag == "meta" and attrs.get("name") == "robots":
            self.robots.append(attrs.get("content", ""))
        if tag == "meta" and attrs.get("name") == "description":
            self.descriptions.append(attrs.get("content", ""))

    def handle_endtag(self, tag):
        if tag == "title":
            self.title_open = False

    def handle_data(self, data):
        if self.title_open:
            self.title.append(data)


def has_robots(value):
    return {"noindex", "nofollow"} <= set(re.findall(r"\b[a-z]+\b", value.lower()))


tested = {}
titles = set()
descriptions = set()
preserved = {
    origin + f"/{market}/{slug}"
    for market in ("ro", "ru", "bg") for slug in ("", "contact/", "seo/")
}
for url in sorted(set(md) | preserved):
    body, headers = read(url, "text/html")
    page = Page()
    page.feed(body.decode("utf-8"))
    assert page.canonical == [url] and has_robots(headers.get("X-Robots-Tag", "")), url
    assert len(page.robots) == 1 and has_robots(page.robots[0]), url
    assert dict(page.alternates) == routes[url] and len(page.alternates) == len(routes[url]), url
    assert page.lang == locales[url], (url, page.lang, locales[url])
    title = "".join(page.title).strip()
    assert title and len(page.descriptions) == 1 and page.descriptions[0].strip(), url
    if url in md:
        assert title not in titles and page.descriptions[0] not in descriptions, url
        titles.add(title)
        descriptions.add(page.descriptions[0])
    tested[url] = {"http": 200, "language": page.lang, "title": title, "description": page.descriptions[0], "robots": ["noindex", "nofollow"]}
    print("Production HTTP PASS", url, flush=True)
    time.sleep(.2)

Path("md-production-inventory.json").write_text(json.dumps(md, indent=2))
Path("md-production-http.json").write_text(json.dumps({"counts": counts, "checksums": checksum, "pages": tested}, ensure_ascii=False, indent=2))
print("Production HTTP PASS: 17 Moldova pages, 9 retained-market pages, canonical, hreflang, metadata and both robots directives.", flush=True)
