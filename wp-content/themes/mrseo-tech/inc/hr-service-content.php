<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/hr-market-services.php';

function mrseo_hr_legacy_service_data(){
 return mrseo_final_market_data('hr')['pages'];
}

function mrseo_hr_service_data(){
 static $pages=null;
 return $pages??=array_replace(mrseo_hr_legacy_service_data(),mrseo_hr_market_services());
}

function mrseo_hr_service_slugs(){return array_keys(mrseo_hr_service_data());}
function mrseo_hr_service_page($slug=null){return mrseo_hr_service_data()[$slug??mrseo_slug()]??null;}
