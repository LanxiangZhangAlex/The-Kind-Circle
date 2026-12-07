<?php
/** Synthetic tests: no real tokens, keys, WordPress database or outbound mail. */
define('ABSPATH', '/');
$hooks=[]; $checks=0; $remoteCalls=0; $remote=[]; $active=true; $admin=false; $cron=false; $ajax=false;
function add_action($name,$callback,...$rest){global$hooks;$hooks[$name]=$callback;}
function add_filter($name,$callback,...$rest){add_action($name,$callback,...$rest);}
function wp_unslash($s){return stripslashes($s);}
function home_url($p){return 'https://example.test/';}
function wp_parse_url($u,$component){return parse_url($u,$component);}
class WP_Error {}
function is_wp_error($v){return $v instanceof WP_Error;}
function wp_remote_post($url,$args){global$remoteCalls,$remote;$remoteCalls++;return $remote;}
function wp_remote_retrieve_response_code($r){return $r['code']??0;}
function wp_remote_retrieve_body($r){return $r['body']??'';}
function wp_doing_cron(){global$cron;return $cron;}
function wp_doing_ajax(){global$ajax;return $ajax;}
function is_admin(){global$admin;return $admin;}
function current_user_can($cap){global$admin;return $admin;}
function wp_send_json_error($data,$status){throw new RuntimeException((string)$status);}
class WPCF7_Turnstile {
 static function get_instance(){return new self;}
 function is_active(){global$active;return $active;}
 function get_sitekey(){return 'synthetic-public';}
 function get_secret($key){return 'synthetic-secret';}
}
class Booking {public $errors=[];function add_error($s){$this->errors[]=$s;}}
require dirname(__DIR__).'/site-source/tkc-setup/form-protection.php';
function check($v,$label){global$checks;if(!$v)throw new RuntimeException('FAIL: '.$label);$checks++;}
function response($data,$code=200){global$remote;$remote=['code'=>$code,'body'=>json_encode($data)];}
$_POST=[];check(!tkcf_verify('booking'),'missing token rejected');
$_POST['tkc_turnstile_response']=['invalid'];check(!tkcf_verify('booking'),'array token rejected');
$_POST['tkc_turnstile_response']=str_repeat('x',2049);check(!tkcf_verify('booking'),'oversized token rejected');
check($remoteCalls===0,'malformed tokens never sent to provider');
$_POST['tkc_turnstile_response']='synthetic';$active=false;
check(!tkcf_verify('booking'),'disabled integration fails closed');$active=true;
$remote=new WP_Error;check(!tkcf_verify('booking'),'network error fails closed');
response(['success'=>true,'hostname'=>'example.test','action'=>'booking'],503);check(!tkcf_verify('booking'),'HTTP failure rejected');
$remote=['code'=>200,'body'=>'not JSON'];check(!tkcf_verify('booking'),'malformed provider response rejected');
response(['success'=>false]);check(!tkcf_verify('booking'),'failed or replayed token rejected');
response(['success'=>true,'hostname'=>'attacker.test','action'=>'booking']);check(!tkcf_verify('booking'),'wrong hostname rejected');
response(['success'=>true,'hostname'=>'example.test','action'=>'newsletter']);check(!tkcf_verify('booking'),'cross-form token rejected');
response(['success'=>true,'hostname'=>'example.test','action'=>'booking']);check(tkcf_verify('booking'),'valid booking token accepted');
$_REQUEST=['action'=>'booking_save'];$booking=new Booking;
check(tkcf_booking(true,$booking)===true,'admin editing and cancellation are unaffected');
$_REQUEST=['action'=>'booking_add'];$_POST=[];
check(tkcf_booking(true,$booking)===false&&count($booking->errors)===1,'new booking stops before storage or mail');
$remoteCalls=0;check(tkcf_booking(false,$booking)===false&&$remoteCalls===0,'existing booking validation failure preserved');
$subscription=(object)['send_emails'=>true];check(tkcf_subscription($subscription)===false,'public subscription without token blocked before mail');
$admin=true;check(tkcf_subscription($subscription)===$subscription,'trusted administrator imports preserved');
$ajax=true;check(tkcf_subscription($subscription)===false,'admin-ajax does not bypass guard');$admin=false;$ajax=false;
$cron=true;check(tkcf_subscription($subscription)===$subscription,'trusted cron workflow preserved');$cron=false;
$_POST['tkc_turnstile_response']='synthetic';response(['success'=>true,'hostname'=>'example.test','action'=>'newsletter']);
check(tkcf_subscription($subscription)===$subscription,'verified subscription preserved');
$active=false;check($hooks['wpcf7_spam'](false)===true,'CF7 fails closed when disabled');$active=true;
check($hooks['wpcf7_spam'](true)===true,'CF7 native spam rejection preserved');
check($hooks['wpcf7_spam'](false)===false,'CF7 native validation success preserved');
$_POST=['operation'=>'state'];tkcf_comment_guard();check(true,'reading comments does not require token');
$_POST=['operation'=>'reply'];$blocked=false;try{tkcf_comment_guard();}catch(RuntimeException $e){$blocked=$e->getMessage()==='403';}
check($blocked,'anonymous comment writes without token rejected');
echo "PASS: $checks form protection boundary checks\n";
