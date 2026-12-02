<?php
if(!defined('ABSPATH'))exit;
require_once __DIR__.'/fr-service-part1.php';
require_once __DIR__.'/fr-service-part2.php';
require_once __DIR__.'/fr-market-services.php';

function mrseo_fr_service_data(){
 static $data=null;
 if($data!==null)return $data;
 $data=array_merge(mrseo_fr_service_part1(),mrseo_fr_service_part2());
 foreach($data as &$page){
  $description=preg_split('/(?<=\.)\s/u',$page['lead'],2)[0];
  $page['description']=mb_strlen($description)<=178?$description:$page['outcomes'][0][0].'. '.$page['introText'];
  if(mb_strlen($page['description'])>185)$page['description']=preg_split('/(?<=\.)\s/u',$page['introText'],2)[0];
 }
 unset($page);
 return $data+=mrseo_fr_market_services();
}

function mrseo_fr_service_slugs(){return array_keys(mrseo_fr_service_data());}
function mrseo_fr_service_page($slug=null){return mrseo_fr_service_data()[$slug??mrseo_slug()]??null;}
