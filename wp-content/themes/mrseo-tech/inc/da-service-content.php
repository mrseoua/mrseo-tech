<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/da-service-part1.php';
require_once __DIR__.'/da-service-part2.php';
require_once __DIR__.'/da-market-services.php';
function mrseo_da_legacy_service_data(){
 static $legacy=null;
 return $legacy??=array_merge(mrseo_da_service_part1(),mrseo_da_service_part2());
}

function mrseo_da_service_data(){
 static $data=null;
 return $data??=array_replace(mrseo_da_legacy_service_data(),mrseo_da_market_services());
}
function mrseo_da_service_slugs(){return array_keys(mrseo_da_service_data());}
function mrseo_da_service_page($slug=null){return mrseo_da_service_data()[$slug??mrseo_slug()]??null;}
