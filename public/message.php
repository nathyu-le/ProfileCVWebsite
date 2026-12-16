<?php
declare(strict_types=1);
require __DIR__.'/content.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
umask(0077);
function answer(int $code,string $message): never {
    http_response_code($code);
    echo json_encode(['message'=>$message],JSON_UNESCAPED_UNICODE);
    exit;
}
function field(string $key,int $max): string {
    $s=$_POST[$key]??'';
    if (!is_string($s) || !preg_match('//u',$s) || str_contains($s,"\0") || preg_match_all('/./us',$s)>$max || trim($s)==='')
        answer(422,'Bạn kiểm tra lại tên, email và nội dung nhé.');
    return trim($s);
}
if($_SERVER['REQUEST_METHOD']!=='POST') {header('Allow: POST');answer(405,'Chỉ nhận yêu cầu gửi tin.');}
// A custom request header requires a same-origin fetch. This endpoint has no CORS permissions.
if(($_SERVER['HTTP_X_PORTFOLIO']??'')!=='contact' || ($_SERVER['HTTP_SEC_FETCH_SITE']??'same-origin')!=='same-origin' || !empty($_POST['company_url']))
    answer(403,'Yêu cầu không hợp lệ. Hãy tải lại trang.');
if((int)($_SERVER['CONTENT_LENGTH']??0)>24000)answer(413,'Tin nhắn quá dài.');
$name=field('name',90);
$reply=field('email',200);
$body=field('message',3000);
if(!filter_var($reply,FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/',$name.$reply))answer(422,'Kiểm tra tên và email của bạn nhé.');
$fail='Chưa thể lưu tin nhắn. Bạn có thể gửi trực tiếp qua biểu tượng email bên dưới.';
$lock=@fopen(STATE.'/mail.lock','c');
if(!$lock || !flock($lock,LOCK_EX))answer(503,$fail);
$box=STATE.'/inbox.json';
$now=time();
$inbox=is_file($box)?json_decode(file_get_contents($box),true):[];
if(!is_array($inbox))answer(503,$fail);
$salt=STATE.'/mail.key';
if(!is_file($salt) && !file_put_contents($salt,random_bytes(32)))answer(503,$fail);
$ip=hash_hmac('sha256',$_SERVER['REMOTE_ADDR'],file_get_contents($salt));
$recent=array_filter($inbox,fn($m)=>$m['time']>$now-900);
if(count($recent)>=60 || count(array_filter($recent,fn($m)=>$m['sender']===$ip))>=4)
    answer(429,'Bạn đã gửi nhiều tin. Vui lòng thử lại sau 15 phút.');
$id=bin2hex(random_bytes(12));
$inbox[$id]=['name'=>$name,'email'=>$reply,'message'=>$body,'sender'=>$ip,'time'=>$now,'mail'=>false];
function persistInbox(array $messages): void {
    global $box,$fail;
    $tmp=$box.'.new';
    $json=json_encode($messages,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    if(@file_put_contents($tmp,$json)!==strlen($json) || !@rename($tmp,$box))answer(503,$fail);
}
$inbox=array_slice($inbox,-500,null,true);
persistInbox($inbox);
flock($lock,LOCK_UN);
$to=$data['email'];
$sent=false;
try {
    if(function_exists('mail') && filter_var($to,FILTER_VALIDATE_EMAIL)) {
        $text="Tin nhắn mới từ nhatbean.cv\n\nTên: $name\nEmail: $reply\n\n$body";
        $sent=@mail($to,'[nhatbean.cv] Tin nhan moi',chunk_split(base64_encode($text)),[
            'From'=>'Nhat Bean <portfolio@nhatbean.cv>',
            'Reply-To'=>$reply,
            'MIME-Version'=>'1.0',
            'Content-Type'=>'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding'=>'base64'
        ]);
    }
} catch(Throwable $e) {error_log('Portfolio mail transport unavailable');}
if($sent && flock($lock,LOCK_EX)){
    $inbox=json_decode(file_get_contents($box),true);
    if(isset($inbox[$id])){
        $inbox[$id]['mail']=true;
        persistInbox($inbox);
    }
}
answer(201,'Mình đã nhận được tin nhắn. Cảm ơn bạn!');
