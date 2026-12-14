<?php
define('ABSPATH', __DIR__);
$home = 'https://mrseo.tech/';
$env = 'production';
$logged = false;
$entry = true;
$hooks = [];
function add_action($hook,$fn,$priority=10) { $GLOBALS['hooks'][$hook]=$fn; }
function home_url($path='/') { return $GLOBALS['home']; }
function wp_parse_url($url,$component) { return parse_url($url,$component); }
function wp_get_environment_type() { return $GLOBALS['env']; }
function is_admin(){return false;}
function is_user_logged_in(){return $GLOBALS['logged'];}
function is_preview(){return false;}
function is_404(){return false;}
function is_feed(){return false;}
function is_search(){return false;}
function mrseo_private_concept_route(){return false;}
function mrseo_i18n_current_entry(){return $GLOBALS['entry'];}
require __DIR__.'/../wp-content/themes/mrseo-tech/inc/ga4-direct.php';
function check_ga4($name,$expected) {
    ob_start();
    ($GLOBALS['hooks']['wp_head'])();
    $html=ob_get_clean();
    if (mrseo_ga4_eligible() !== $expected || (strpos($html,'G-BYZP3E7PME')!==false) !== $expected) {
        throw new RuntimeException($name.' failed');
    }
    if ($expected && (strpos($html,"navigator.webdriver === true")===false || strpos($html,"location.origin !== 'https://mrseo.tech'")===false)) {
        throw new RuntimeException('Missing browser-side protection');
    }
    echo $name." PASS\n";
}
$_SERVER=['HTTP_HOST'=>'mrseo.tech','REQUEST_METHOD'=>'GET','HTTP_USER_AGENT'=>'Mozilla/5.0 Chrome/130.0'];
check_ga4('Production visitor',true);
$_SERVER['HTTP_HOST']='127.0.0.1:8080'; check_ga4('Local CI host',false);
$_SERVER['HTTP_HOST']='preview.mrseo.tech'; check_ga4('Preview host',false);
$_SERVER['HTTP_HOST']='mrseo.tech.example.org'; check_ga4('Untrusted host',false);
$_SERVER['HTTP_HOST']='mrseo.tech';
$home='http://127.0.0.1:8080/'; check_ga4('Local configured home',false);
$home='https://mrseo.tech/';
$env='staging'; check_ga4('Staging environment',false);
$env='production';
foreach(['HeadlessChrome/130.0','Playwright','Puppeteer','MRSEO-QA/1.0'] as $ua){
    $_SERVER['HTTP_USER_AGENT']=$ua; check_ga4($ua,false);
}
$_SERVER['HTTP_USER_AGENT']='Mozilla/5.0 Chrome/130.0';
$logged=true; check_ga4('Logged-in administrator',false);
$logged=false;
$entry=false; check_ga4('Non-inventory route',false);
$entry=true;
$_GET['receipt']='test'; check_ga4('Receipt URL',false);
unset($_GET['receipt']);
check_ga4('Ordinary visitor after exclusions',true);
