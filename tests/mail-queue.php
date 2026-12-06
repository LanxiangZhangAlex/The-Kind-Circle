<?php
/** Synthetic queue boundary tests. No connection to WordPress, Zone or real mail. */
define('ABSPATH', '/'); define('DAY_IN_SECONDS', 86400);
$options = ['tkcmq_schema'=>'1', 'tkcmq_paused'=>1]; $sent=[]; $transport=true; $checks=0;
function add_action(...$a){} function add_filter(...$a){}
function get_option($k,$d=false){global$options;return$options[$k]??$d;}
function update_option($k,$v,...$a){global$options;$options[$k]=$v;return true;}
function wp_parse_args($v,$d){return array_merge($d,$v);}
function apply_filters($k,$v){return $k==='wp_mail_content_type'?'text/html':$v;}
function get_bloginfo($k){return 'UTF-8';} function home_url(){return 'https://example.test/';}
function wp_parse_url($u,$c){return parse_url($u,$c);} function wp_json_encode($v){return json_encode($v);}
function do_action(...$a){} class WP_Error{function __construct(...$a){}}
function tkcq_private_dir(...$a){return sys_get_temp_dir().'/tkc-queue-test-'.getmypid();}
function is_wp_error($v){return $v instanceof WP_Error;}
function wp_mkdir_p($p){return is_dir($p)||mkdir($p,0700,true);} function sanitize_file_name($n){return basename($n);}
function wp_delete_file($f){if(is_file($f))unlink($f);}
function wp_mail($to,$subject,$message,$headers,$attachments){
 global$sent,$transport;
 if(tkcmq_capture(null,compact('to','subject','message','headers','attachments'))!==null)throw new RuntimeException('worker recursively queued itself');
 $sent[]=compact('to','subject','message','headers','attachments');
 if($transport==='throw')throw new RuntimeException('synthetic exception');
 return $transport;
}
class FakeDB {
 public $prefix='test_', $rows=[], $locked=false, $fail=false, $failUpdate=false;
 function prepare($sql,...$a){foreach($a as$v)$sql=preg_replace('/%[sd]/',is_numeric($v)?(string)$v:"'".str_replace("'","''",$v)."'",$sql,1);return$sql;}
 function get_var($sql){if(strpos($sql,'RELEASE_LOCK')!==false){$this->locked=false;return 1;}if(strpos($sql,'GET_LOCK')!==false){if($this->locked)return 0;$this->locked=true;return 1;}return null;}
 function insert($t,$data){if($this->fail)return false;$id=count($this->rows)+1;$this->rows[$id]=(object)array_merge(['id'=>$id,'attempts'=>0],$data);return 1;}
 function update($t,$data,$where){if($this->failUpdate)return false;$id=$where['id'];foreach($data as$k=>$v)$this->rows[$id]->$k=$v;return 1;}
 function get_row($sql){foreach($this->rows as$r)if($r->state==='queued'&&$r->available<=time())return clone$r;return null;}
 function query($sql){return 0;}
}
$wpdb=new FakeDB;
require dirname(__DIR__).'/site-source/tkc-setup/mail-queue.php';
function check($v,$label){global$checks;if(!$v)throw new RuntimeException('FAIL: '.$label);$checks++;}
function enqueue($s='Synthetic notice',$files=[]){return tkcmq_capture(null,['to'=>'recipient@example.test','subject'=>$s,'message'=>'<p>Test</p>','attachments'=>$files]);}
check(enqueue()===true,'capture acknowledges durable save');
check(count($sent)===0,'capture never sends synchronously');
$a=json_decode($wpdb->rows[1]->payload,true);
check(in_array('Content-Type: text/html; charset=UTF-8',$a['headers'],true),'temporary HTML context preserved');
check(strpos(implode("\n",$a['headers']),'wordpress@example.test')!==false,'sender captured without credentials');
tkcmq_process();check(count($sent)===0,'paused queue sends nothing');
$options['tkcmq_paused']=0;tkcmq_process();
check(count($sent)===1&&$wpdb->rows[1]->state==='handed_off','worker hands off exactly one saved message');
check($wpdb->rows[1]->payload==='','accepted payload removed');check(!$wpdb->locked,'worker releases lock');
enqueue('second');tkcmq_process();check(count($sent)===1,'consecutive worker blocked by global cooldown');
$options['tkcmq_last_attempt']=0;$wpdb->locked=true;tkcmq_process();check(count($sent)===1,'concurrent worker cannot pass lock');$wpdb->locked=false;
$transport=false;tkcmq_process();check($wpdb->rows[2]->state==='queued'&&$wpdb->rows[2]->available>time(),'false transport delayed for retry');
for($i=0;$i<2;$i++){$options['tkcmq_last_attempt']=0;$wpdb->rows[2]->available=0;tkcmq_process();}
check($wpdb->rows[2]->state==='failed'&&$wpdb->rows[2]->attempts===3,'transport failures stop after three attempts');
$transport='throw';$options['tkcmq_last_attempt']=0;enqueue('uncertain');tkcmq_process();
check($wpdb->rows[3]->state==='uncertain','exception held for manual investigation');
$before=count($sent);$options['tkcmq_last_attempt']=0;tkcmq_process();check(count($sent)===$before,'uncertain delivery never automatically resent');
check(tkcmq_capture(false,[])===false&&tkcmq_capture(true,[])===true,'prior short circuit respected');
$wpdb->fail=true;check(enqueue()===false,'storage failure fails closed');check(!empty($options['tkcmq_enqueue_error']),'storage failure surfaced to admin');$wpdb->fail=false;
$tmp=tempnam(sys_get_temp_dir(),'tkcmq');file_put_contents($tmp,'synthetic attachment');check(enqueue('attachment',[$tmp])===true,'attachment persisted before source cleanup');
$a=json_decode($wpdb->rows[4]->payload,true);unlink($tmp);
check(is_file($a['attachments'][0]),'queued attachment survives original deletion');
$transport=true;$options['tkcmq_last_attempt']=0;tkcmq_process();check(!is_file($a['attachments'][0]),'private copy removed after handoff');
check(enqueue('missing attachment',['/nonexistent/synthetic-tkc'])===false,'missing attachment never silently dropped');
enqueue('claim failure');$before=count($sent);$wpdb->failUpdate=true;$options['tkcmq_last_attempt']=0;tkcmq_process();check(count($sent)===$before,'failed database claim cannot send or duplicate a queued message');check(!$wpdb->locked,'claim failure still releases worker lock');
@rmdir(tkcq_private_dir().'/mail-queue');@rmdir(tkcq_private_dir());
echo 'PASS: '.$checks." mail queue checks\n";
