<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/nl-service-part1.php';
require_once __DIR__.'/nl-service-part2.php';
require_once __DIR__.'/nl-market-services.php';
function mrseo_nl_legacy_service_data(){
 static $legacy=null;
 return $legacy??=array_merge(mrseo_nl_service_part1(),mrseo_nl_service_part2());
}

function mrseo_nl_service_data(){
 static $data=null;
 return $data??=array_replace(mrseo_nl_legacy_service_data(),mrseo_nl_market_services());
}
function mrseo_nl_service_slugs(){return array_keys(mrseo_nl_service_data());}
function mrseo_nl_service_page($slug=null){return mrseo_nl_service_data()[$slug??mrseo_slug()]??null;}
