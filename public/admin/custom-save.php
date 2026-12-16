<?php
if(!defined('STATE'))exit;
function shortText(mixed $value,int $limit,string $label,bool $required=true): string {
    $v=is_string($value)?trim($value):'';
    if(($required && $v==='')||!preg_match('//u',$v)||preg_match_all('/./us',$v)>$limit)message("Kiểm tra $label (tối đa $limit ký tự).");
    return $v;
}
function webLink(string $url): bool {
    return filter_var($url,FILTER_VALIDATE_URL) && parse_url($url,PHP_URL_SCHEME)==='https' && parse_url($url,PHP_URL_USER)===null;
}
function validColor(mixed $value): string {
    if(!is_string($value)||!preg_match('/^#[a-f0-9]{6}$/iD',$value)) message('Mã màu cần có dạng #1256ee.');
    return $value;
}
function selectedIcon(mixed $name,array $library): string {
    if(!is_string($name))message('Biểu tượng không hợp lệ.');
    if($name==='' || in_array($name,explode(' ',ICON_SET),true) || isset($library[$name]))return $name;
    if(preg_match('/^glyph_[a-f0-9]{24}$/D',$name))return '';
    message('Hãy chọn lại biểu tượng trong thư viện.');
}
function readCustom(array &$result,array $old,array &$images): array {
    foreach(EXTRA as $key=>[$label,$default,$max]){
        $value=shortText(post($key),$max,$label,$default!=='');
        if($value!=='' && in_array($key,['navUrl','mapLink'],true) && !webLink($value))message("$label cần một liên kết HTTPS.");
        $result[$key]=$value;
    }
    $input=json_decode(post('customData'),true,8);
    foreach(['library','skills','links'] as $key)
        if(!isset($input[$key])||!is_array($input[$key])||!array_is_list($input[$key]))message('Vui lòng tải lại trang để cập nhật trình chỉnh sửa.');
    $out=['library'=>[],'icons'=>[],'links'=>[],'skills'=>[]];
    foreach($input['library'] as $entry){
        $id=$entry['id']??null;
        if(!is_string($id)||!preg_match('/^glyph_[0-9a-f]{24}$/D',$id)||isset($out['library'][$id]))message('Mã biểu tượng không hợp lệ.');
        if(!isset($old['images'][$id]) && empty($_FILES[$id]['size']))message('Hãy chọn lại tệp cho biểu tượng vừa thêm.');
        $images[$id]=$out['library'][$id]=shortText($entry['label']??'',70,'tên biểu tượng');
    }
    foreach($old['custom']['library']??[] as $id=>$_)
        if(!isset($out['library'][$id]))unset($result['images'][$id]);
    foreach(SLOTS as $key=>$_)$out['icons'][$key]=selectedIcon(post('slot_'.$key),$out['library']);
    foreach($result['projects'] as &$project)$project['icon']=selectedIcon($project['icon'],$out['library']);
    unset($project);
    foreach(['skills','links'] as $key){
        foreach($input[$key] as $i=>$entry){
            $tag=($key==='skills'?'công nghệ ':'liên kết ').($i+1);
            $item=['label'=>shortText($entry['label']??'',60,$tag),'icon'=>selectedIcon($entry['icon']??'',$out['library'])];
            if($key==='links'){
                $url=shortText($entry['url']??'',1200,$tag);
                if(!webLink($url) && !preg_match('/^tel:\+?[0-9 ()-]{5,30}$/D',$url) && !(str_starts_with($url,'mailto:') && filter_var(substr($url,7),FILTER_VALIDATE_EMAIL)))message("Kiểm tra $tag. Chỉ dùng https://, tel: hoặc mailto:.");
                $item+=['url'=>$url,'visible'=>!empty($entry['visible'])];
            }else{
                $item+=['letters'=>shortText($entry['letters']??'',6,$tag,false),'color'=>empty($entry['color'])?'':validColor($entry['color'])];
            }
            $out[$key][]=$item;
        }
    }
    $result['stack']=implode(', ',array_column($out['skills'],'label'));
    foreach(STYLE_DEFAULTS as $name=>$_)$out['colors'][$name]=validColor(post('brand_'.$name));
    foreach(['effect'=>['flip','zoom','none'],'tempo'=>['slow','normal','fast']] as $key=>$choices){
        if(!in_array(post($key),$choices,true))message('Hãy chọn hiệu ứng thẻ DEV.');
        $out[$key]=post($key);
    }
    foreach(['sound','showNav','showClock','showMap','showBadge','showMouse','showClouds','showDesk','showBooks'] as $key)$out[$key]=post($key)==='1';
    return $out;
}
function readClips(array &$result,array &$uploads): void{
    foreach(CLIPS as $key=>$title){
        $input='clip_'.$key;
        $file=$_FILES[$input]??null;
        if(post('reset_'.$input)==='1')unset($result['clips'][$key]);
        if(!$file || $file['error']===UPLOAD_ERR_NO_FILE)continue;
        if($file['error']!==UPLOAD_ERR_OK || $file['size']>24*1024*1024 || !is_uploaded_file($file['tmp_name']))
            message("Không tải được video $title. Kiểm tra giới hạn tệp của máy chủ.");
        if(strtolower(pathinfo($file['name'],PATHINFO_EXTENSION))!=='mp4' || !class_exists('finfo') ||
            (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])!=='video/mp4')message("$title cần tệp MP4 hợp lệ.");
        $name=bin2hex(random_bytes(16)).'.mp4';
        $result['clips'][$key]=$name;
        $uploads[$name]=$file['tmp_name'];
    }
}
