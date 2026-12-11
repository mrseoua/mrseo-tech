import json
import xml.etree.ElementTree as ET
from pathlib import Path
from urllib.request import urlopen, Request

origin = "https://mrseo.tech"
ns = {"s": "http://www.sitemaps.org/schemas/sitemap/0.9", "x": "http://www.w3.org/1999/xhtml"}
request = Request(origin + "/mrseo-locales-sitemap.xml", headers={"Accept": "application/xml"})
with urlopen(request, timeout=25) as r:
    assert r.status == 200 and r.geturl() == request.full_url, (r.status, r.geturl())
    root = ET.fromstring(r.read())

routes = {}
for row in root.findall("s:url", ns):
    addr = row.findtext("s:loc", namespaces=ns)
    assert addr and addr.startswith(origin + "/") and addr not in routes, addr
    alternatives = [(item.attrib.get("hreflang"), item.attrib.get("href")) for item in row.findall("x:link", ns)]
    assert alternatives and len(dict(alternatives)) == len(alternatives), addr
    assert addr in {url for locale, url in alternatives if locale != "x-default"}, addr
    routes[addr] = dict(alternatives)
assert len(routes) == 972, len(routes)
for addr, alternatives in routes.items():
    for url in alternatives.values():
        assert routes.get(url) == alternatives, (addr, url)

route_table = Path("docs/market-design/bg.md").read_text().splitlines()
expected = {origin + row.split("|")[1].strip() for row in route_table if row.startswith("| /bg/")}
actual = {url: alternates for url, alternates in routes.items() if url.startswith(origin + "/bg/")}
assert len(expected) == len(actual) == 36 and set(actual) == expected, (expected - actual.keys(), actual.keys() - expected)
Path("bg-production-sitemap.json").write_text(json.dumps(actual, indent=2))
print("Production sitemap PASS: 972 distinct canonical URLs with mutually matching hreflang groups; all 36 Bulgarian URLs.")
