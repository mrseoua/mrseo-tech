<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/sv-service-part1.php';
require_once __DIR__.'/sv-service-part2.php';
require_once __DIR__.'/sv-market-services.php';
function mrseo_sv_legacy_service_data(){
 static $legacy=null;
 return $legacy??=array_merge(mrseo_sv_service_part1(),mrseo_sv_service_part2());
}

function mrseo_sv_service_data(){
 static $data=null;
 return $data??=array_replace(mrseo_sv_legacy_service_data(),mrseo_sv_market_services());
}
function mrseo_sv_service_slugs(){return array_keys(mrseo_sv_service_data());}
function mrseo_sv_service_page($slug=null){return mrseo_sv_service_data()[$slug??mrseo_slug()]??null;}
