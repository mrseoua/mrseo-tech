<?php
/** Local CI only. Never deploy this fixture as a theme or plugin. */
if(!defined('ABSPATH'))exit;
if(wp_parse_url(home_url(),PHP_URL_HOST)!=='127.0.0.1')return;
add_filter('pre_wp_mail',static function($return,$mail){
 $path='/tmp/mrseo-ci-mail.json';
 $records=is_file($path)?json_decode(file_get_contents($path),true):array();
 $records[]=$mail;
 file_put_contents($path,wp_json_encode($records),LOCK_EX);
 return ($_SERVER['HTTP_X_MRSEO_CI_MAIL']??'')==='accepted' || !str_contains($mail['message'],'CI simulate mail failure'); // no external SMTP request
},10,2);

// Test-only inspector: the isolated localhost DB has synthetic data only.
add_action('admin_post_nopriv_mrseo_ci_enquiry_inspect',static function(){
 if(wp_get_environment_type()!=='local'&&($_SERVER['REMOTE_ADDR']??'')!=='127.0.0.1')wp_die('Local only','',array('response'=>403));
 if(isset($_POST['routes_only'])){
  $path='/tmp/mrseo-ci-mail.json';
  $mail=is_file($path)?json_decode(file_get_contents($path),true):array();
  wp_send_json(array_map(static fn($row)=>array('subject'=>$row['subject'],'to'=>$row['to']),$mail));
 }
 $records=get_posts(array('post_type'=>'mrseo_enquiry','post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC'));
 $data=array_map(static fn($p)=>array('id'=>$p->ID,'status'=>$p->post_status,'body'=>$p->post_content,'mail'=>get_post_meta($p->ID,'_mrseo_mail_state',true),'details'=>get_post_meta($p->ID,'_mrseo_contact_details',true),'attempts'=>get_post_meta($p->ID,'_mrseo_mail_attempt')),$records);
 if(isset($_POST['reset_rate']))delete_transient('mrseo_form_'.hash_hmac('sha256',$_SERVER['REMOTE_ADDR'],wp_salt('nonce')));
 wp_send_json($data);
});

// Browser locale tests exercise signed presentation states without submitting mail.
add_action('admin_post_nopriv_mrseo_ci_receipt', static function () {
    $locale=mrseo_contact_input($_GET,'locale',16);
    $status=mrseo_contact_input($_GET,'state',16);
    if (!isset(mrseo_i18n_locale_codes()[$locale]) || !in_array($status,array('received','invalid','error'),true)) {
        wp_die('Invalid fixture request', '', array('response'=>400));
    }
    wp_safe_redirect(mrseo_contact_status_url(mrseo_url('contact',$locale),$locale,$status),303);
    exit;
});

// Isolated test mode only; simulate Siteverify without network or production credentials.
if(!empty($_SERVER['HTTP_X_MRSEO_CI_TURNSTILE'])&&in_array($_SERVER['HTTP_X_MRSEO_CI_TURNSTILE'],array('mock','mock-all'),true)){
 define('MRSEO_TURNSTILE_ENABLED',true);
 if($_SERVER['HTTP_X_MRSEO_CI_TURNSTILE']==='mock-all')define('MRSEO_TURNSTILE_ALL_LOCALES',true);
 define('MRSEO_TURNSTILE_SECRET_KEY','ci-only-not-a-production-secret');
 add_filter('pre_http_request',static function($pre,$args,$url){
  if($url!=='https://challenges.cloudflare.com/turnstile/v0/siteverify')return $pre;
  $token=$args['body']['response']??'';
  if($token==='ci-outage')return new WP_Error('ci_outage','Simulated network failure');
  $valid=in_array($token,array('ci-valid','ci-wrong-host','ci-wrong-action'),true)&&($args['body']['secret']??'')==='ci-only-not-a-production-secret';
  return array('headers'=>array(),'body'=>wp_json_encode(array('success'=>$valid,
   'hostname'=>$token==='ci-wrong-host'?'wrong.example':'mrseo.tech',
   'action'=>$token==='ci-wrong-action'?'other':'contact')),
   'response'=>array('code'=>200,'message'=>'OK'),'cookies'=>array());
 },10,3);
}

// Vary WordPress and server approvals per request on the isolated fixture.
$indexing = $_SERVER['HTTP_X_MRSEO_CI_INDEXING'] ?? '';
if (in_array($indexing, array('approved', 'wrong-key', 'wp-closed'), true)) {
    define('MRSEO_INDEXING_RELEASE', 'ci-launch-1');
    define('MRSEO_INDEXING_LOCALES', array('uk', 'md'));
    add_filter('pre_option_blog_public', static fn () => $indexing === 'wp-closed' ? '0' : '1');
    add_filter('pre_option_mrseo_indexing_approval', static fn () => $indexing === 'wrong-key' ? 'wrong' : mrseo_indexing_release_key());
} elseif ($indexing === 'production-approval') {
    $approved = explode(' ', 'bg cs da de el en es fi fr hr hu it md md-ru nl pl pt ro ru sk sv uk');
    define('MRSEO_INDEXING_RELEASE', 'indexing-release-1-0');
    define('MRSEO_INDEXING_LOCALES', $approved);
    add_filter('pre_option_blog_public', static fn () => '1');
    add_filter('pre_option_mrseo_indexing_approval',
        static fn () => hash('sha256', 'indexing-release-1-0:' . implode(',', $approved)));
} elseif ($indexing === 'wp-alone') {
    add_filter('pre_option_blog_public', static fn () => '1');
}
