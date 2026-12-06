<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/el-market-services.php';

function mrseo_el_legacy_service_data(){
 return mrseo_final_market_data('el')['pages'];
}

function mrseo_el_service_data(){
 static $pages=null;
 return $pages??=array_replace(mrseo_el_legacy_service_data(),mrseo_el_market_services());
}

function mrseo_el_service_slugs(){return array_keys(mrseo_el_service_data());}
function mrseo_el_service_page($slug=null){return mrseo_el_service_data()[$slug??mrseo_slug()]??null;}
