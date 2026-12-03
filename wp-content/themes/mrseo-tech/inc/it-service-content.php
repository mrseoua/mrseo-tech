<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/it-service-part1.php';
require_once __DIR__.'/it-service-part2.php';
require_once __DIR__.'/it-market-services.php';

function mrseo_it_service_data(){
 static $data=null;
 if($data!==null)return $data;
 $data=array_merge(mrseo_it_service_part1(),mrseo_it_service_part2());
 foreach($data as &$page){
  $description=preg_split('/(?<=\.)\s/u',$page['lead'],2)[0];
  $page['description']=mb_strlen($description)<=178?$description:$page['outcomes'][0][0].'. '.$page['introText'];
  if(mb_strlen($page['description'])>185)$page['description']=preg_split('/(?<=\.)\s/u',$page['introText'],2)[0];
 }
 unset($page);
 return $data+=mrseo_it_market_services();
}

function mrseo_it_service_slugs(){return array_keys(mrseo_it_service_data());}
function mrseo_it_service_page($slug=null){return mrseo_it_service_data()[$slug??mrseo_slug()]??null;}
