<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/hu-market-services.php';

function mrseo_hu_legacy_service_data(){
 return mrseo_final_market_data('hu')['pages'];
}

function mrseo_hu_service_data(){
 static $pages=null;
 return $pages??=array_replace(mrseo_hu_legacy_service_data(),mrseo_hu_market_services());
}

function mrseo_hu_service_slugs(){return array_keys(mrseo_hu_service_data());}
function mrseo_hu_service_page($slug=null){return mrseo_hu_service_data()[$slug??mrseo_slug()]??null;}
