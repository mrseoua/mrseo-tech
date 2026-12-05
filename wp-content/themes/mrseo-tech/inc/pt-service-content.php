<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/pt-service-part1.php';
require_once __DIR__.'/pt-service-part2.php';
require_once __DIR__.'/pt-market-services.php';
function mrseo_pt_legacy_service_data(){
 static $data=null;
 return $data??=array_merge(mrseo_pt_service_part1(),mrseo_pt_service_part2());
}
function mrseo_pt_service_data(){
 static $data=null;
 return $data??=array_replace(mrseo_pt_legacy_service_data(),mrseo_pt_market_services());
}
function mrseo_pt_service_slugs(){return array_keys(mrseo_pt_service_data());}
function mrseo_pt_service_page($slug=null){return mrseo_pt_service_data()[$slug??mrseo_slug()]??null;}
