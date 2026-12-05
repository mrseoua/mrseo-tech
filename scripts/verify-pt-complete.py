#!/usr/bin/env python3
"""Verify Portuguese service scope and the native catalogue."""
import json
from pathlib import Path
import re
import subprocess

ROOT = Path(__file__).resolve().parents[1]
THEME = ROOT / "wp-content/themes/mrseo-tech"


def read(path):
    return (THEME / path).read_text(encoding="utf-8")


fixture = """<?php
define('ABSPATH', true);
require 'inc/pt-service-content.php';
require 'inc/pt-native-components.php';
require 'inc/pt-native-labels.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'pt';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(
    mrseo_pt_legacy_service_data(), mrseo_pt_service_data(), mrseo_native_header_groups()
), JSON_UNESCAPED_UNICODE);
"""
result = subprocess.run(["php"], input=fixture, cwd=THEME, text=True, capture_output=True, check=True)
legacy, pages, groups = json.loads(result.stdout)
design = (ROOT / "docs/market-design/pt.md").read_text(encoding="utf-8")
rows = re.findall(r"^\| /pt/([^ ]*) \| (/[^ ]*) \|.*\| (KEEP|ADD|Preserve) \|$", design, re.M)
preserved = {path.rstrip("/") for path, _, decision in rows if decision == "KEEP"}
retained_hubs = {"seo", "seo-audit", "ecommerce-seo", "google-ads", "analytics", "web-development", "website-design", "online-shop-development"}
assert len(rows) == 50 and len(pages) == 45 and len(legacy) == 19
assert preserved == set(legacy) | retained_hubs
assert {path.rstrip("/") for path, _, decision in rows if decision != "Preserve"} == set(pages)
assert sum(decision == "ADD" for _, _, decision in rows) == 18

destinations = [group["parent"] for group in groups] + [
    item["slug"] for group in groups for section in group["sections"] for item in section["items"]
]
assert len(groups) == 5 and len(destinations) == len(set(destinations)) == 45
assert set(destinations) == set(pages)
for field in ("title", "description", "lead", "cta"):
    assert len({page[field] for page in pages.values()}) == 45, field
assert len({tuple(page["hero"]) for page in pages.values()}) == 45
for slug, page in pages.items():
    assert len(page["faq"]) == len(page["problems"]) == 3 and len(page["process"]) >= 3, slug
    assert all(link[0] in pages and link[0] != slug for link in page["related"]), slug
    assert 65 < len(page["description"]) <= 195, slug

# Check the locale bundle and the navigation and service labels used by the renderer.
editorial = json.loads(read("locales/pt-full.json"))
assert editorial["code"] == "pt-PT"
portuguese_copy = json.dumps([pages, groups, editorial], ensure_ascii=False)
unexpected = re.search(
    r"\b(?:usuári[oa]s?|celulares?|equipes?|senhas?|contatos?|estoque|frete|hospedagem|aplicativos?)\b",
    portuguese_copy,
    flags=re.I,
)
assert unexpected is None, unexpected.group() if unexpected else ""

routing = read("inc/pt-service-routing.php")
for template in ("premium-seo-cluster.php", "premium-ua-commercial.php", "premium-ua-interior.php", "ua-dev-new-landing.php", "home-uk-premium.php"):
    assert template in routing
assert "mrseo_pt_service_rules_v2" in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "mrseo-pt-services" not in read("functions.php")
print("PT PASS: 45 services, 18 additions, exact native catalogue, noindex safeguards.")
