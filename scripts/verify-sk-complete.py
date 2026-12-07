#!/usr/bin/env python3
"""Verify Slovak service scope and the native catalogue."""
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
require 'inc/sk-service-content.php';
require 'inc/sk-native-components.php';
require 'inc/sk-native-labels.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'sk';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(
    mrseo_sk_legacy_service_data(), mrseo_sk_service_data(), mrseo_native_header_groups(), mrseo_sk_service_labels()
), JSON_UNESCAPED_UNICODE);
"""
result = subprocess.run(["php"], input=fixture, cwd=THEME, text=True, capture_output=True, check=True)
legacy, pages, groups, labels = json.loads(result.stdout)
design = (ROOT / "docs/market-design/sk.md").read_text(encoding="utf-8")
rows = re.findall(r"^\| /sk/([^ ]*) \| (/[^ ]*) \|.*\| (KEEP|ADD|Preserve) \|$", design, re.M)
preserved = {path.rstrip("/") for path, _, decision in rows if decision == "KEEP"}
retained_hubs = {"seo", "seo-audit", "ecommerce-seo", "google-ads", "analytics", "web-development", "website-design", "online-shop-development"}
assert len(rows) == 37 and len(pages) == 32 and len(legacy) == 19
assert preserved == set(legacy) | retained_hubs
assert {path.rstrip("/") for path, _, decision in rows if decision != "Preserve"} == set(pages)
assert sum(decision == "ADD" for _, _, decision in rows) == 5

destinations = [group["parent"] for group in groups] + [
    item["slug"] for group in groups for section in group["sections"] for item in section["items"]
]
assert len(groups) == 5 and len(destinations) == len(set(destinations)) == 32
assert set(destinations) == set(pages) == set(labels)
assert len(set(labels.values())) == 32 and all(0 < len(label) <= 25 for label in labels.values())
for field in ("title", "description", "lead", "cta"):
    assert len({page[field] for page in pages.values()}) == 32, field
assert len({tuple(page["hero"]) for page in pages.values()}) == 32
for slug, page in pages.items():
    assert len(page["faq"]) == len(page["problems"]) == 3 and len(page["process"]) >= 3, slug
    assert all(link[0] in pages and link[0] != slug for link in page["related"]), slug
    assert 65 < len(page["description"]) <= 220, slug

# Check the locale bundle and the navigation and service labels used by the renderer.
editorial = json.loads(read("locales/sk-full.json"))
assert editorial["code"] == "sk-SK" and set(editorial["pages"]) >= {"about", "portfolio"}
slovak_copy = json.dumps([pages, groups, editorial], ensure_ascii=False)
assert re.search(r"[äčďĺľňôŕšťž]", slovak_copy), "Slovak accents are missing."
assert not re.search(r"[\u0400-\u04ff]", slovak_copy), "Unexpected Cyrillic in Slovak content."

routing = read("inc/sk-service-routing.php")
for template in ("premium-seo-cluster.php", "premium-ua-commercial.php", "premium-ua-interior.php", "home-uk-premium.php"):
    assert template in routing
assert "mrseo_sk_service_rules_v1" in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "array('fi','el','hu','sk','hr','bg')" in read("inc/final-market-services.php")
print("SK PASS: 32 services, 5 additions, exact native catalogue, noindex safeguards.")
