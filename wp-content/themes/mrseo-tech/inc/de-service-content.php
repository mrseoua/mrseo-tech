<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/de-service-part1.php';
require_once __DIR__.'/de-service-part2.php';
require_once __DIR__.'/de-market-services.php';
function mrseo_de_service_data(){
 static $data=null;
 if($data!==null)return $data;
 $original=array_merge(mrseo_de_service_part1(),mrseo_de_service_part2());
 // Earlier cards used hard-truncated descriptions. Keep complete German sentences.
 foreach($original as &$page){
  $page['description']=preg_split('~(?<=[.!?])\s+~u',$page['lead'],2)[0];
 }
 unset($page);
 return $data=array_merge($original,mrseo_de_market_services());
}
function mrseo_de_service_slugs(){return array_keys(mrseo_de_service_data());}
function mrseo_de_service_page($slug=null){return mrseo_de_service_data()[$slug??mrseo_slug()]??null;}
