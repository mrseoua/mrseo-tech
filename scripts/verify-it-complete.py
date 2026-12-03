#!/usr/bin/env python3
"""Require original Italian editorial content and the complete native catalogue."""
from pathlib import Path
import json,re,subprocess
root=Path(__file__).resolve().parents[1]/"wp-content/themes/mrseo-tech"
def read(path):return (root/path).read_text(encoding="utf-8")
def load(path,marker):
    m=re.search(r"<<<'"+re.escape(marker)+r"'\n([\s\S]*?)\n"+re.escape(marker)+r";?\n",read(path))
    assert m,(path,"missing or malformed JSON")
    return json.loads(m.group(1))
p1=load("inc/it-service-part1.php","MRSEO_IT_P1")
p2=load("inc/it-service-part2.php","MRSEO_IT_P2")
pages={**p1,**p2}
assert len(p1)==10 and len(p2)==9 and len(pages)==19
titles=[];descriptions=[];leads=[];heroes=[]
for slug,page in pages.items():
    assert re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*",slug),slug
    for key in ("title","description","kicker","lead","intro","introText","risk","cta"):
        assert len(page[key].strip())>=(8 if key=="kicker" else 12),(slug,key)
    assert len(page["description"])<=195,(slug,"long meta")
    assert len(page["hero"])==2 and all(len(x.strip())>=10 for x in page["hero"]),(slug,"hero")
    assert len(page["problems"])==3 and all(len(x)==3 and all(len(y)>12 for y in x) for x in page["problems"]),(slug,"problems")
    assert len(page["process"])==4 and all(len(x)==2 and all(x) for x in page["process"]),(slug,"process")
    assert len(page["outcomes"])==3 and all(len(x)==2 and all(x) for x in page["outcomes"]),(slug,"outcomes")
    assert len(page["faq"])==3 and all(len(x)==2 and all(x) for x in page["faq"]),(slug,"faq")
    assert len(page["related"])==2 and all(len(x)==3 and x[0]!=slug for x in page["related"]),(slug,"related")
    assert len(page["example"])==4 and page["example"][0]=="ESEMPIO DI SITUAZIONE",(slug,"example")
    assert len(page["visual"])==3 and len(set(page["visual"]))==3,(slug,"visual")
    assert "garantiamo il primo posto" not in page["lead"].lower(),slug
    titles.append(page["title"]);descriptions.append(page["description"]);leads.append(page["lead"]);heroes.append(" ".join(page["hero"]))
assert len(set(titles))==len(set(descriptions))==len(set(leads))==len(set(heroes))==19,"Italian duplicate copy"

# Italy-specific commerce facts and native-language quality guards.
assert "Servizio di shopping comparativo" in pages["google-shopping"]["lead"]
assert "In Italia" in pages["google-shopping"]["faq"][0][0]
assert "CSS" in pages["google-shopping"]["faq"][0][1]
assert "rifiuti Merchant" not in pages["merchant-center-help"]["cta"]
assert "per voi?" not in pages["web-applications"]["hero"][1]
assert "Potremo integrare" not in pages["web-applications"]["faq"][1][0]
assert "redirezioni" not in str(pages["website-redesign"])
existing_it=load("inc/eu-content.php","MRSEO_EU_JSON")["it"]
assert existing_it["code"]=="it-IT"
assert existing_it["nav"][0]=="Servizi"
assert "Non inviare credenziali" in existing_it["pages"]["contact"]["lead"]
assert existing_it["pages"]["contact"]["lead"].count("Non inviare")==1
assert "inviata" in existing_it["ui"][12]
assert "collaboriamo" in existing_it["ui"][16].lower()

fixture = """<?php
define('ABSPATH', true);
require 'inc/it-service-content.php';
require 'inc/it-native-components.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'it';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(mrseo_it_service_data(),mrseo_native_header_groups()),JSON_UNESCAPED_UNICODE);
"""
pages,groups=json.loads(subprocess.run(["php"],input=fixture,cwd=root,text=True,capture_output=True,check=True).stdout)
expected=re.findall(r"^\| /it/([^/ ]+)/ \|",(root.parents[2]/"docs/market-design/it.md").read_text(),re.M)[:-4]
assert len(pages)==51 and set(pages)==set(expected)
destinations=[group["parent"] for group in groups]+[item["slug"] for group in groups for section in group["sections"] for item in section["items"]]
assert len(groups)==5 and len(destinations)==len(set(destinations))==51 and set(destinations)==set(pages)
assert len({tuple(page["hero"]) for page in pages.values()})==51
for field in ("title","description","lead"):
    assert len({page[field] for page in pages.values()})==51, field
for slug,page in pages.items():
    assert len(page["faq"])==3 and len(page["problems"])==3 and len(page["process"])>=3, slug
    assert all(item[0] in pages and item[0]!=slug for item in page["related"]), slug
    assert re.search("[.!?]$",page["description"]), (slug,page["description"])
routing=read("inc/it-service-routing.php")
for template in ("premium-seo-cluster.php","premium-ua-commercial.php","premium-ua-interior.php","ua-dev-new-landing.php","home-uk-premium.php"):
    assert template in routing
assert "mrseo_it_service_rules_v2" in routing
assert "it-service-landing.php" not in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "mrseo_it_service_slugs" in read("inc/international-seo.php")
print("Italy QA PASS: 51 unique commercial destinations, five native catalogue groups and strict noindex.")
