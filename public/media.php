<?php
$name=$_GET['file']??'';
if (!is_string($name) || !preg_match('/^[a-f0-9]{32}\.(jpeg|webp|png)$/D',$name,$m)
    || !is_file($path=__DIR__.'/../.nhatbean/images/'.$name)) {
    http_response_code(404); exit;
}
header('Content-Type: image/'.$m[1]);
header('Content-Length: '.filesize($path));
header('Cache-Control: public, max-age=86400');
header('X-Content-Type-Options: nosniff');
readfile($path);
