<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/fi-market-services.php';

function mrseo_fi_legacy_service_data(){
 return mrseo_final_market_data('fi')['pages'];
}

function mrseo_fi_service_data(){
 static $data=null;
 return $data??=array_replace(mrseo_fi_legacy_service_data(),mrseo_fi_market_services());
}
function mrseo_fi_service_slugs(){return array_keys(mrseo_fi_service_data());}
function mrseo_fi_service_page($slug=null){return mrseo_fi_service_data()[$slug??mrseo_slug()]??null;}
