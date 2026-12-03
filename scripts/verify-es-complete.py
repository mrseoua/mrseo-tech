#!/usr/bin/env python3
"""Spain market release gates: original commercial copy, actual service links and safety."""
from pathlib import Path
import json,re,subprocess
root=Path(__file__).resolve().parents[1]/"wp-content/themes/mrseo-tech"
def read(path):return (root/path).read_text(encoding="utf-8")
def load(path,marker):
    m=re.search(r"<<<'"+re.escape(marker)+r"'\n([\s\S]*?)\n"+re.escape(marker)+r";?\n",read(path))
    assert m,(path,"missing or malformed JSON data")
    return json.loads(m.group(1))
p1=load("inc/es-service-part1.php","MRSEO_ES_P1")
p2=load("inc/es-service-part2.php","MRSEO_ES_P2")
pages={**p1,**p2}
assert len(p1)==10 and len(p2)==9 and len(pages)==19
titles=[];descriptions=[];leads=[];heroes=[];intros=[]
for slug,page in pages.items():
    assert re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*",slug),slug
    for field in ("title","description","kicker","lead","intro","introText","risk","cta"):
        assert len(page[field].strip())>=(8 if field=="kicker" else 12),(slug,field)
    assert len(page["description"])<=195,(slug,"meta too long")
    assert len(page["hero"])==2 and all(len(x)>10 for x in page["hero"]),(slug,"hero")
    assert len(page["problems"])==3 and all(len(x)==3 and all(len(y)>12 for y in x) for x in page["problems"]),(slug,"problems")
    assert len(page["process"])==4 and all(len(x)==2 and all(x) for x in page["process"]),(slug,"process")
    assert len(page["outcomes"])==3 and all(len(x)==2 for x in page["outcomes"]),(slug,"outcomes")
    assert len(page["faq"])==3 and all(len(x)==2 and all(x) for x in page["faq"]),(slug,"faq")
    assert len(page["related"])==2 and all(len(x)==3 and x[0]!=slug for x in page["related"]),(slug,"related")
    assert len(page["example"])==4 and page["example"][0]=="EJEMPLO DE SITUACIÓN",(slug,"example")
    assert len(page["visual"])==3 and len(set(page["visual"]))==3,(slug,"visual")
    titles.append(page["title"]);descriptions.append(page["description"]);leads.append(page["lead"]);heroes.append(" ".join(page["hero"]))
    assert len(page["intro"])<=88 and " — " not in page["intro"],(slug,"cluttered section heading")
    intros.append(page["intro"])
assert len(set(titles))==len(set(descriptions))==len(set(leads))==len(set(heroes))==19,"Duplicated Spanish commercial copy"
assert len(set(intros))==19,"Spanish section headings must be original and concise"
# Spanish-local Google Shopping requirement, from official Merchant Center help.
assert "servicio de comparación de precios" in pages["google-shopping"]["lead"]
assert "En España" in pages["google-shopping"]["faq"][0][0]
assert "CSS" in pages["google-shopping"]["faq"][0][1]
assert "Google Shopping" in pages["google-shopping"]["faq"][0][1]
assert "aprobar" not in pages["merchant-center-help"]["cta"].lower()
fixture = """<?php
define('ABSPATH', true);
require 'inc/es-service-content.php';
require 'inc/es-native-components.php';
require 'inc/native-market-components.php';
function mrseo_locale(){return 'es';}
function mrseo_i18n_exact_url($language,$slug){return '/'.$language.'/'.$slug.'/';}
echo json_encode(array(mrseo_es_service_data(),mrseo_native_header_groups()),JSON_UNESCAPED_UNICODE);
"""
legacy=pages
pages,groups=json.loads(subprocess.run(["php"],input=fixture,cwd=root,text=True,capture_output=True,check=True).stdout)
rows=re.findall(r"^\| (/es/[^ ]*) \| (/[^ ]*) \|", (root.parents[2]/"docs/market-design/es.md").read_text(),re.M)
expected={route[4:-1] for route,_ in rows[:-5]}
assert len(rows)==59 and len(pages)==54 and set(pages)==expected
assert set(legacy)<=expected
destinations=[group["parent"] for group in groups]+[item["slug"] for group in groups for section in group["sections"] for item in section["items"]]
assert len(groups)==5 and len(destinations)==len(set(destinations))==54 and set(destinations)==expected
assert len({tuple(page["hero"]) for page in pages.values()})==54
for field in ("title","description","lead"):
    assert len({page[field] for page in pages.values()})==54, field
for slug,page in pages.items():
    assert len(page["faq"])==3 and len(page["problems"])==3 and len(page["process"])>=3, slug
    assert all(item[0] in pages and item[0]!=slug for item in page["related"]), (slug,page["related"])
    assert len(page["description"])<=195 and re.search("[.!?]$",page["description"]), (slug,page["description"])
routing=read("inc/es-service-routing.php")
for template in ("premium-seo-cluster.php","premium-ua-commercial.php","premium-ua-interior.php","ua-dev-new-landing.php","home-uk-premium.php"):
    assert template in routing
assert "mrseo_es_service_rules_v2" in routing
assert "X-Robots-Tag: noindex, nofollow" in read("functions.php")
assert "mrseo_es_service_slugs" in read("inc/international-seo.php")
print("Spain QA PASS: 54 unique commercial destinations, five native catalogue groups and strict noindex.")
