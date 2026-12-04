#!/usr/bin/env python3
"""Verify Czech service scope and the native catalogue."""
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
require 'inc/cs-service-content.php';
require 'inc/cs-native-components.php';
require 'inc/cs-native-labels.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'cs';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(
    mrseo_cs_legacy_service_data(), mrseo_cs_service_data(), mrseo_native_header_groups()
), JSON_UNESCAPED_UNICODE);
"""
result = subprocess.run(["php"], input=fixture, cwd=THEME, text=True, capture_output=True, check=True)
legacy, pages, groups = json.loads(result.stdout)
design = (ROOT / "docs/market-design/cs.md").read_text(encoding="utf-8")
rows = re.findall(r"^\| /cs/([^ ]*) \| (/[^ ]*) \|.*\| (KEEP|ADD|Preserve) \|$", design, re.M)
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

assert "DPH" in pages["google-shopping"]["risk"]
assert "Comparison Shopping Service" in pages["google-shopping"]["faq"][1][1]
assert "nezahrnuje automaticky" in pages["google-ads-audit"]["risk"].lower()
routing = read("inc/cs-service-routing.php")
for template in ("premium-seo-cluster.php", "premium-ua-commercial.php", "premium-ua-interior.php", "ua-dev-new-landing.php", "home-uk-premium.php"):
    assert template in routing
assert "mrseo_cs_service_rules_v2" in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "mrseo-cs-services" not in read("functions.php")
print("CS PASS: 45 services, 18 additions, exact native catalogue, noindex safeguards.")
