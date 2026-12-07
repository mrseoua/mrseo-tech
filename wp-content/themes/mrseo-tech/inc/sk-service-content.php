<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/sk-market-services.php';

function mrseo_sk_legacy_service_data(){
 return mrseo_final_market_data('sk')['pages'];
}

function mrseo_sk_service_data(){
 static $pages=null;
 return $pages??=array_replace(mrseo_sk_legacy_service_data(),mrseo_sk_market_services());
}

function mrseo_sk_service_slugs(){return array_keys(mrseo_sk_service_data());}
function mrseo_sk_service_page($slug=null){return mrseo_sk_service_data()[$slug??mrseo_slug()]??null;}
