<?php
// Uploaded MP3s and transition clips are public portfolio media. Serve only the random file IDs.
$name=$_GET['file']??'';
if(!is_string($name) || !preg_match('/^[a-f0-9]{32}\.mp[34]$/D',$name)
    || !is_file($file=__DIR__.'/../.nhatbean/music/'.$name)){
    http_response_code(404);exit;
}
$fh=fopen($file,'rb');
$length=filesize($file);
$start=0;
$end=$length-1;
header('Content-Type: '.(str_ends_with($name,'.mp4')?'video/mp4':'audio/mpeg'));
header('X-Content-Type-Options: nosniff');
header('Accept-Ranges: bytes');
header('Cache-Control: public, max-age=86400, no-transform');
if(isset($_SERVER['HTTP_RANGE'])){
    $ok=preg_match('/^bytes=(\d*)-(\d*)$/D',trim($_SERVER['HTTP_RANGE']),$r);
    if($ok && $r[1]!=='' ){
        $start=(int)$r[1];
        if($r[2]!=='')$end=min($end,(int)$r[2]);
    }elseif($ok && $r[2]!=='')$start=max(0,$length-(int)$r[2]);
    else $ok=false;
    if(!$ok || $start>$end) {
        header("Content-Range: bytes */$length");
        http_response_code(416);exit;
    }
    http_response_code(206);
    header("Content-Range: bytes $start-$end/$length");
}
$remaining=$end-$start+1;
header('Content-Length: '.$remaining);
if($_SERVER['REQUEST_METHOD']==='HEAD')exit;
fseek($fh,$start);
while($remaining>0 && !connection_aborted()){
    $piece=fread($fh,min(65536,$remaining));
    if($piece===false || $piece==='')break;
    echo $piece;
    $remaining-=strlen($piece);
}
fclose($fh);
