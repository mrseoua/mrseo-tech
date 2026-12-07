#!/usr/bin/env python3
"""Verify Croatian service scope and the native catalogue."""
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
function add_action(...$args){}
function add_filter(...$args){}
require 'inc/final-market-services.php';
require 'inc/hr-service-content.php';
require 'inc/hr-native-components.php';
require 'inc/hr-native-labels.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'hr';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(
    mrseo_hr_legacy_service_data(), mrseo_hr_service_data(), mrseo_native_header_groups(), mrseo_hr_service_labels()
), JSON_UNESCAPED_UNICODE);
"""
result = subprocess.run(["php"], input=fixture, cwd=THEME, text=True, capture_output=True, check=True)
legacy, pages, groups, labels = json.loads(result.stdout)
design = (ROOT / "docs/market-design/hr.md").read_text(encoding="utf-8")
rows = re.findall(r"^\| /hr/([^ ]*) \| (/[^ ]*) \|.*\| (KEEP|ADD|Preserve) \|$", design, re.M)
preserved = {path.rstrip("/") for path, _, decision in rows if decision == "KEEP"}
retained_hubs = {"seo", "seo-audit", "ecommerce-seo", "google-ads", "analytics", "web-development", "website-design", "online-shop-development"}
assert len(rows) == 35 and len(pages) == 30 and len(legacy) == 19
assert preserved == set(legacy) | retained_hubs
assert {path.rstrip("/") for path, _, decision in rows if decision != "Preserve"} == set(pages)
assert sum(decision == "ADD" for _, _, decision in rows) == 3

destinations = [group["parent"] for group in groups] + [
    item["slug"] for group in groups for section in group["sections"] for item in section["items"]
]
assert len(groups) == 5 and len(destinations) == len(set(destinations)) == 30
assert set(destinations) == set(pages) == set(labels)
assert len(set(labels.values())) == 30 and all(0 < len(label) <= 25 for label in labels.values())
for field in ("title", "description", "lead", "cta"):
    assert len({page[field] for page in pages.values()}) == 30, field
assert len({tuple(page["hero"]) for page in pages.values()}) == 30
for slug, page in pages.items():
    assert len(page["faq"]) == len(page["problems"]) == 3 and len(page["process"]) >= 3, slug
    assert all(link[0] in pages and link[0] != slug for link in page["related"]), slug
    assert 65 < len(page["description"]) <= 220, slug

# Check the locale bundle and the navigation and service labels used by the renderer.
editorial = json.loads(read("locales/hr-full.json"))
assert editorial["code"] == "hr-HR" and set(editorial["pages"]) >= {"about", "portfolio"}
croatian_copy = json.dumps([pages, groups, editorial], ensure_ascii=False)
assert re.search(r"[čćđšž]", croatian_copy), "Croatian accents are missing."
assert not re.search(r"[\u0400-\u04ff]", croatian_copy), "Unexpected Cyrillic in Croatian content."

routing = read("inc/hr-service-routing.php")
for template in ("premium-seo-cluster.php", "premium-ua-commercial.php", "premium-ua-interior.php", "home-uk-premium.php"):
    assert template in routing
assert "mrseo_hr_service_rules_v1" in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "array('fi','el','hu','sk','hr','bg')" in read("inc/final-market-services.php")
print("HR PASS: 30 services, 3 additions, exact native catalogue, noindex safeguards.")
