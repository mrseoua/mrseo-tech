<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/es-service-part1.php';
require_once __DIR__.'/es-service-part2.php';
require_once __DIR__.'/es-market-services.php';
function mrseo_es_legacy_service_data(){
 static $legacy=null;
 return $legacy??=array_merge(mrseo_es_service_part1(),mrseo_es_service_part2());
}

function mrseo_es_service_data(){
 static $data=null;
 return $data??=array_replace(mrseo_es_legacy_service_data(),mrseo_es_market_services());
}
function mrseo_es_service_slugs(){return array_keys(mrseo_es_service_data());}
function mrseo_es_service_page($slug=null){return mrseo_es_service_data()[$slug??mrseo_slug()]??null;}
