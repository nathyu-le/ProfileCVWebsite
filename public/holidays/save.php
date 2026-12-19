<?php
if(!defined('STATE'))exit;

function readHolidays(array &$result,array &$images): void {
    // An older editor tab must not remove settings when it submits another section.
    if(!isset($_POST['holidayData']))return;
    $rows=json_decode(post('holidayData'),true,6);
    if(!is_array($rows)||!array_is_list($rows)||count($rows)>HOLIDAY_LIMIT)message('Danh sách lễ hội không hợp lệ.');
    $packs=[];
    foreach($rows as $row){
        $id=$row['id']??null;
        if(!is_string($id)||!preg_match('/^fest_[a-f0-9]{16}$/D',$id)||isset($packs[$id]))message('Mã lễ hội không hợp lệ.');
        $pack=['id'=>$id,'name'=>shortText($row['name']??null,60,'tên lễ hội')];
        foreach(['from','to'] as $key){
            $day=$row[$key]??null;
            if($day!==''){
                if(!is_string($day)||!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$day,$m)||!checkdate((int)$m[2],(int)$m[3],(int)$m[1]))
                    message('Ngày lễ hội không hợp lệ.');
            }
            $pack[$key]=$day;
        }
        if($pack['to'] && $pack['from']>$pack['to'])message('Ngày kết thúc lễ hội cần bằng hoặc sau ngày bắt đầu.');
        foreach(['enabled','lights'] as $key)$pack[$key]=($row[$key]??false)===true;
        foreach(['particle'=>HOLIDAY_PARTICLES,'trim'=>HOLIDAY_TRIMS] as $key=>$choices){
            if(!is_string($row[$key]??null)||!isset($choices[$row[$key]]))message('Chọn lại mẫu trang trí.');
            $pack[$key]=$row[$key];
        }
        foreach(['size'=>[50,150],'wind'=>[0,100],'density'=>[0,100]] as $key=>[$min,$max]){
            if(!is_int($row[$key]??null)||$row[$key]<$min||$row[$key]>$max)message('Kiểm tra kích thước, gió và mật độ lễ hội.');
            $pack[$key]=$row[$key];
        }
        foreach($packs as $other){
            if($pack['enabled'] && $other['enabled'] && $pack['from']<=($other['to']?:'9999-12-31') && $other['from']<=($pack['to']?:'9999-12-31'))
                message("Lịch “{$pack['name']}” trùng với “{$other['name']}”. Đổi ngày hoặc tắt một bộ.");
        }
        $packs[$id]=$pack;
        foreach(HOLIDAY_SLOTS as $slot=>$label)$images[$id.'_'.$slot]=$label;
    }
    foreach($result['holidays']??[] as $old)if(!isset($packs[$old['id']]))
        foreach(HOLIDAY_SLOTS as $slot=>$_)unset($result['images'][$old['id'].'_'.$slot]);
    $result['holidays']=array_values($packs);
}
