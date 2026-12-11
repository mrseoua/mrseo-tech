import json
from html.parser import HTMLParser
from pathlib import Path
from urllib.request import Request, urlopen
import re
import time

routes = json.loads(Path("bg-production-sitemap.json").read_text())
origin = "https://mrseo.tech"
editorial = {origin + "/bg/" + part for part in ("", "about/", "contact/", "portfolio/", "privacy/")}
commercial = set(routes) - editorial


class PageParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.language = ""
        self.canonicals = []
        self.alternates = []
        self.robots = []
        self.services = set()
        self.forms = []
        self.inputs = {}

    def handle_starttag(self, tag, attributes):
        attrs = dict(attributes)
        if tag == "html":
            self.language = attrs.get("lang")
        if tag == "link" and attrs.get("rel") == "canonical":
            self.canonicals.append(attrs.get("href"))
        if tag == "link" and attrs.get("rel") == "alternate" and attrs.get("hreflang"):
            self.alternates.append((attrs["hreflang"], attrs.get("href")))
        if tag == "meta" and attrs.get("name") == "robots":
            self.robots.append(attrs.get("content", ""))
        if tag == "a" and {"mrseo-catalog-parent", "mrseo-catalog-link"}.intersection(attrs.get("class", "").split()):
            self.services.add(attrs.get("href"))
        if tag == "form" and attrs.get("id") == "contact-form":
            self.forms.append((attrs.get("action"), attrs.get("method")))
        if tag == "input" and attrs.get("name", "").startswith(("contact_", "mrseo_")):
            self.inputs[attrs["name"]] = attrs


def robots(value):
    return set(re.findall(r"\b[a-z]+\b", value.lower()))


errors = []
for url, alternate in routes.items():
    try:
        request = Request(url, headers={"User-Agent": "MrSeoInternationalPrelaunchAudit/1.0", "Accept": "text/html"})
        with urlopen(request, timeout=25) as response:
            assert response.status == 200 and response.geturl() == url, (response.status, response.geturl())
            assert {"noindex", "nofollow"} <= robots(response.headers.get("X-Robots-Tag", "")), "HTTP robots"
            parser = PageParser()
            parser.feed(response.read().decode("utf-8"))
        assert parser.language == "bg-BG"
        assert parser.canonicals == [url], parser.canonicals
        assert len(alternate) == len(parser.alternates) and dict(parser.alternates) == alternate, "HTML hreflang"
        assert len(parser.robots) == 1 and {"noindex", "nofollow"} <= robots(parser.robots[0]), "HTML robots"
        assert parser.services == commercial, (len(parser.services), len(commercial))
        if url == origin + "/bg/contact/":
            assert len(parser.forms) == 1 and parser.forms[0][1].lower() == "post"
            assert parser.inputs["mrseo_lang"].get("value") == "bg"
            assert parser.inputs["mrseo_nonce"].get("value"), "form nonce"
            assert parser.inputs["contact_email"].get("type") == "email"
        print("HTTP PASS", url, flush=True)
    except Exception as exc:
        errors.append((url, str(exc)))
        print("HTTP FAIL", url, str(exc), flush=True)
    time.sleep(.25)
assert not errors, errors
print("All 36 Bulgarian production HTML responses returned HTTP 200 and passed canonical, hreflang, HTML/HTTP robots and menu validation.", flush=True)
