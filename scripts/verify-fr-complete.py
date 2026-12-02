#!/usr/bin/env python3
"""Validate French service inventory and native Ukrainian renderer bindings."""
from pathlib import Path
import json,re,subprocess
root=Path(__file__).resolve().parents[1]/"wp-content/themes/mrseo-tech"
def read(path):return (root/path).read_text(encoding="utf-8")
def load(path,marker):
    text=read(path)
    m=re.search(r"<<<'"+re.escape(marker)+r"'\n([\s\S]*?)\n"+re.escape(marker)+r"\n",text)
    assert m,(path,"missing content")
    return json.loads(m.group(1))
part1=load("inc/fr-service-part1.php","MRSEO_FR_P1")
part2=load("inc/fr-service-part2.php","MRSEO_FR_P2")
data={**part1,**part2}
assert len(part1)==10 and len(part2)==9 and len(data)==19
titles=[];leads=[];descriptions=[];scenes=[]
for slug,page in data.items():
    assert re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*",slug),slug
    for field in ("title","description","kicker","lead","intro","introText","risk","cta"):
        assert len(page[field])>=(8 if field=='kicker' else 15),(slug,field)
    assert len(page["description"])<=195,(slug,"description")
    assert len(page["hero"])==2 and all(len(x)>10 for x in page["hero"]),slug
    assert len(page["problems"])==3 and all(len(x)==3 and all(x) for x in page["problems"]),slug
    assert len(page["process"])==4 and all(len(x)==2 for x in page["process"]),slug
    assert len(page["outcomes"])==3 and all(len(x)==2 for x in page["outcomes"]),slug
    assert len(page["faq"])==3 and all(len(x)==2 for x in page["faq"]),slug
    assert len(page["related"])==2 and all(len(x)==3 for x in page["related"]),slug
    assert all(x[0]!=slug for x in page["related"]),slug
    assert len(page["example"])==4 and page["example"][0]=="EXEMPLE DE SITUATION",slug
    assert len(page["visual"])==3 and len(set(page["visual"]))==3,slug
    assert "garantie de première place" not in page["lead"],slug
    titles.append(page["title"]);leads.append(page["lead"]);descriptions.append(page["description"])
assert len(set(titles))==len(set(leads))==len(set(descriptions))==19,"Duplicated FR SEO content"

fixture = """<?php
define('ABSPATH', true);
require 'inc/fr-service-content.php';
require 'inc/fr-native-components.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'fr';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(mrseo_fr_service_data(),mrseo_native_header_groups()),JSON_UNESCAPED_UNICODE);
"""
pages,groups=json.loads(subprocess.run(["php"],input=fixture,cwd=root,text=True,capture_output=True,check=True).stdout)
expected=re.findall(r"^\| /fr/([^/ ]+)/ \|",(root.parents[2]/"docs/market-design/fr.md").read_text(),re.M)[:-4]
assert len(pages)==49 and set(pages)==set(expected)
destinations=[group["parent"] for group in groups]+[item["slug"] for group in groups for section in group["sections"] for item in section["items"]]
assert len(groups)==5 and len(destinations)==len(set(destinations))==49 and set(destinations)==set(pages)
assert len({tuple(page["hero"]) for page in pages.values()})==49
for field in ("title","description","lead"):
    assert len({page[field] for page in pages.values()})==49, field
for slug,page in pages.items():
    assert len(page["faq"])==3 and len(page["problems"])==3 and len(page["process"])>=3, slug
    assert all(item[0] in pages and item[0]!=slug for item in page["related"]), slug
    assert re.search("[.!?]$",page["description"]), (slug,page["description"])
routing=read("inc/fr-service-routing.php")
for template in ("premium-seo-cluster.php","premium-ua-commercial.php","premium-ua-interior.php","ua-dev-new-landing.php","home-uk-premium.php"):
    assert template in routing
assert "mrseo_fr_service_rules_v2" in routing
assert "fr-service-landing.php" not in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "mrseo_fr_service_slugs" in read("inc/international-seo.php")
print("France QA PASS: 49 unique commercial destinations, five native catalogue groups and strict noindex.")
