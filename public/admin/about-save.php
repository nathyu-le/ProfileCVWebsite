<?php
if(!defined('STATE'))exit;
function readAbout(array $old,array &$musicUploads): array {
    $payload=json_decode(post('aboutPayload'),true,8);
    $settings=['autoplay'=>post('playOnOpen')==='1','interval'=>(int)post('cycleSeconds')];
    if($settings['interval']<3||$settings['interval']>60)message('Thời gian chuyển bước phải từ 3 đến 60 giây.');
    $known=array_column(aboutFrom($old)['tracks'],null,'id');
    $seen=[];
    foreach(ABOUT_LISTS as $key=>[$title,,$fields]){
        $list=$payload[$key]??null;
        if(!is_array($list)||!array_is_list($list))message("Vui lòng kiểm tra lại mục $title.");
        $settings[$key]=[];
        foreach($list as $index=>$input){
            $item=[];
            $where=$title.' · '.($index+1);
            foreach($fields as $k=>[$label,$max]){
                $v=is_string($input[$k]??null)?trim($input[$k]):'';
                if(($k==='title' && $v==='')||!preg_match('//u',$v)||preg_match_all('/./us',$v)>$max)message("Kiểm tra $label trong $where.");
                if($k==='url' && $v!=='' && (!filter_var($v,FILTER_VALIDATE_URL) || parse_url($v,PHP_URL_SCHEME)!=='https' || parse_url($v,PHP_URL_USER)!==null))
                    message("$where cần một liên kết HTTPS hợp lệ.");
                $item[$k]=$v;
            }
            if($key==='tracks'){
                $id=$input['id']??'';
                $type=$input['type']??'';
                if(!is_string($id)||!preg_match('/^(?:original|[a-f0-9]{24})$/D',$id)||isset($seen[$id])||!in_array($type,['studio','mp3','youtube'],true))
                    message("Kiểm tra nguồn phát trong $where.");
                $seen[$id]=true;
                $item+=['id'=>$id,'type'=>$type,'url'=>''];
                if($type==='youtube'){
                    $url=is_string($input['url']??null)?trim($input['url']):'';
                    if(strlen($url)>1024 || !youtubeVideo($url))message("$where cần liên kết video YouTube hợp lệ.");
                    $item['url']=$url;
                }
                if($type==='mp3'){
                    $file=$_FILES['song_'.$id]??null;
                    if(!$file || $file['error']===UPLOAD_ERR_NO_FILE){
                        $item['file']=$known[$id]['file']??'';
                        if(!$item['file'])message("Hãy chọn tệp MP3 cho $where.");
                    }else{
                        if($file['error']!==UPLOAD_ERR_OK || $file['size']>24*1024*1024 || !is_uploaded_file($file['tmp_name']))
                            message("Tải MP3 thất bại ở $where. Hãy kiểm tra giới hạn dung lượng.");
                        if(!class_exists('finfo') || strtolower(pathinfo($file['name'],PATHINFO_EXTENSION))!=='mp3' ||
                            (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])!=='audio/mpeg')message("$where cần tệp âm thanh MP3.");
                        $item['file']=bin2hex(random_bytes(16)).'.mp3';
                        $musicUploads[$item['file']]=$file['tmp_name'];
                    }
                }
            }
            $settings[$key][]=$item;
        }
    }
    return $settings;
}
