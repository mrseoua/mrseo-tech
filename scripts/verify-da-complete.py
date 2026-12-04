#!/usr/bin/env python3
"""Danish market release gate for existing content and native Ukrainian renderer bindings."""
from pathlib import Path
import json,re,subprocess
root=Path(__file__).resolve().parents[1]/"wp-content/themes/mrseo-tech"
def read(path):return (root/path).read_text(encoding="utf-8")
def json_php(path,marker):
    m=re.search(r"<<<'"+re.escape(marker)+r"'\n([\s\S]*?)\n"+re.escape(marker)+r";?\n",read(path))
    assert m,(path,"missing JSON nowdoc")
    return json.loads(m.group(1))
a=json_php("inc/da-service-part1.php","MRSEO_DA_P1")
b=json_php("inc/da-service-part2.php","MRSEO_DA_P2")
pages={**a,**b}
assert len(a)==10 and len(b)==9 and len(pages)==19
for key in ("title","description","kicker","lead","intro","introText","risk","cta"):
    vals=[p[key] for p in pages.values()]
    assert len(set(vals))==19,(key,"duplicate copy")
    assert all(len(v)>12 and (key!="description" or len(v)<=195) for v in vals),key
for slug,p in pages.items():
    assert re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*",slug),slug
    assert len(p["hero"])==2 and all(len(x)>10 for x in p["hero"]),(slug,"hero")
    assert len(p["problems"])==3 and all(len(x)==3 and all(len(y)>10 for y in x) for x in p["problems"]),(slug,"problems")
    assert len(p["process"])==4 and all(len(x)==2 for x in p["process"]),(slug,"process")
    assert len(p["outcomes"])==3 and all(len(x)==2 for x in p["outcomes"]),(slug,"outcomes")
    assert len(p["faq"])==3 and all(len(x)==2 for x in p["faq"]),(slug,"faq")
    assert len(p["example"])==4 and p["example"][0]=="ILLUSTRATIVT EKSEMPEL",(slug,"example")
    assert len(p["visual"])==3 and len(set(p["visual"]))==3,(slug,"visual")
    assert len(p["related"])==2 and all(len(x)==3 and x[0]!=slug and all(isinstance(y,str) and y for y in x) for x in p["related"]),(slug,"related")
assert "Moms" in pages["google-shopping"]["risk"]
assert "CSS" in pages["google-shopping"]["faq"][1][0] and "Comparison Shopping Service" in pages["google-shopping"]["faq"][1][1]
assert len({x["description"] for x in pages.values()}) == 19
assert len({p["hero"][0] for p in pages.values()}) == 19
assert len({tuple(tuple(x) for x in p["process"]) for p in pages.values()}) == 19
assert all(all(len(node)<=8 for node in p["visual"]) for p in pages.values())
assert "omfatter ikke automatisk" in pages["google-ads-audit"]["risk"].lower()
fixture = """<?php
define('ABSPATH', true);
require 'inc/da-service-content.php';
require 'inc/da-native-components.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'da';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(mrseo_da_service_data(),mrseo_native_header_groups()),JSON_UNESCAPED_UNICODE);
"""
legacy=pages
pages,groups=json.loads(subprocess.run(["php"],input=fixture,cwd=root,text=True,capture_output=True,check=True).stdout)
rows=re.findall(r"^\| (/da/[^ ]*) \| (/[^ ]*) \|", (root.parents[2]/"docs/market-design/da.md").read_text(),re.M)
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
routing=read("inc/da-service-routing.php")
for template in ("premium-seo-cluster.php","premium-ua-commercial.php","premium-ua-interior.php","ua-dev-new-landing.php","home-uk-premium.php"):
    assert template in routing
assert "mrseo_da_service_rules_v2" in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "mrseo_da_service_slugs" in read("inc/international-seo.php")
print("Denmark QA PASS: 45 unique commercial destinations, five native catalogue groups and strict noindex.")
