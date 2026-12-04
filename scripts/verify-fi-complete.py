#!/usr/bin/env python3
from pathlib import Path
import json,re,subprocess

root=Path(__file__).resolve().parents[1]/"wp-content/themes/mrseo-tech"
def read(path):
    return (root/path).read_text(encoding="utf-8")

pages=json.loads(read("locales/fi-services.json"))["pages"]
assert len(pages)==19
fixture = """<?php
define('ABSPATH', true);
function add_action(...$args){}
function add_filter(...$args){}
require 'inc/final-market-services.php';
require 'inc/fi-service-content.php';
require 'inc/fi-native-components.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'fi';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(mrseo_fi_service_data(),mrseo_native_header_groups()),JSON_UNESCAPED_UNICODE);
"""
legacy=pages
pages,groups=json.loads(subprocess.run(["php"],input=fixture,cwd=root,text=True,capture_output=True,check=True).stdout)
rows=re.findall(r"^\| (/fi/[^ ]*) \| (/[^ ]*) \|", (root.parents[2]/"docs/market-design/fi.md").read_text(),re.M)
expected={route[4:-1] for route,_ in rows[:-5]}
assert len(rows)==50 and len(pages)==45 and set(pages)==expected
assert set(legacy)<=expected
destinations=[group["parent"] for group in groups]+[item["slug"] for group in groups for section in group["sections"] for item in section["items"]]
assert len(groups)==5 and len(destinations)==len(set(destinations))==45 and set(destinations)==expected
assert len({tuple(page["hero"]) for page in pages.values()})==45
for field in ("title","description","lead"):
    assert len({page[field] for page in pages.values()})==45, field
for slug,page in pages.items():
    assert len(page["faq"])==3 and len(page["problems"])==3 and len(page["process"])>=3, slug
    assert all(item[0] in pages and item[0]!=slug for item in page["related"]), (slug,page["related"])
    assert len(page["description"])<=195 and re.search("[.!?]$",page["description"]), (slug,page["description"])
routing=read("inc/fi-service-routing.php")
for template in ("premium-seo-cluster.php","premium-ua-commercial.php","premium-ua-interior.php","ua-dev-new-landing.php","home-uk-premium.php"):
    assert template in routing
assert "mrseo_fi_service_rules_v2" in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "mrseo_fi_service_slugs" in read("inc/international-seo.php")
print("Finland QA PASS: 45 unique commercial destinations, five native catalogue groups and strict noindex.")
