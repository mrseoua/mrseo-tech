<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/bg-market-services.php';

function mrseo_bg_legacy_service_data(){
 return mrseo_final_market_data('bg')['pages'];
}

function mrseo_bg_service_data(){
 static $pages=null;
 return $pages??=array_replace(mrseo_bg_legacy_service_data(),mrseo_bg_market_services());
}

function mrseo_bg_service_slugs(){return array_keys(mrseo_bg_service_data());}
function mrseo_bg_service_page($slug=null){return mrseo_bg_service_data()[$slug??mrseo_slug()]??null;}
