<?php
if(!defined('STATE'))exit;

const HOLIDAY_PRESETS=[
    'noel'=>['name'=>'Noel băng tuyết','particle'=>'snow','trim'=>'ice','lights'=>true,'wind'=>38,'density'=>48,'size'=>100],
    'tet'=>['name'=>'Tết hoa đào','particle'=>'petal','trim'=>'lantern','lights'=>false,'wind'=>64,'density'=>38,'size'=>100],
    'party'=>['name'=>'Đêm giao thừa','particle'=>'confetti','trim'=>'none','lights'=>true,'wind'=>26,'density'=>40,'size'=>100],
    'custom'=>['name'=>'Lễ hội riêng','particle'=>'spark','trim'=>'none','lights'=>false,'wind'=>30,'density'=>36,'size'=>100],
];
const HOLIDAY_SLOTS=['left'=>'Sticker trái','right'=>'Sticker phải','flake'=>'Hạt rơi'];
const HOLIDAY_PARTICLES=['snow'=>'Tuyết và tinh thể','petal'=>'Cánh đào','confetti'=>'Pháo giấy','spark'=>'Sao lấp lánh','none'=>'Không rơi'];
const HOLIDAY_TRIMS=['ice'=>'Quả châu và sao băng','lantern'=>'Đèn lồng hoa đào','none'=>'Không trang trí'];
const HOLIDAY_LIMIT=10;

function holidayLayer(string $theme): void {
    global $data;
    $demo=$_GET['holiday']??'';
    $pack=null;
    $art=[];
    if(is_string($demo) && isset(HOLIDAY_PRESETS[$demo])) {
        $pack=HOLIDAY_PRESETS[$demo];
    } else {
        if(empty($data['holidays']))return;
        $today=(new DateTimeImmutable('now',new DateTimeZone($data['timezone'])))->format('Y-m-d');
        foreach($data['holidays']??[] as $row){
            if(!$row['enabled'] || ($row['from'] && $today<$row['from']) || ($row['to'] && $today>$row['to']))continue;
            $pack=$row;
            foreach(HOLIDAY_SLOTS as $slot=>$_){
                $key=$row['id'].'_'.$slot;
                if(isset($data['images'][$key]))$art[$slot]=photo($key);
            }
            break;
        }
    }
    if(!$pack)return;
    unset($pack['id'],$pack['name'],$pack['from'],$pack['to'],$pack['enabled']);
    ?>
    <canvas aria-hidden="true" data-festive="<?= esc(json_encode($pack+$art,JSON_THROW_ON_ERROR)) ?>" data-layout="<?= $theme ?>"
        style="position:fixed;inset:<?= $theme==='v3'?'var(--bar)':'0' ?> 0 0;width:100%;height:<?= $theme==='v3'?'calc(100% - var(--bar))':'100%' ?>;z-index:7;pointer-events:none;user-select:none"></canvas>
    <script defer src="<?= asset('/holidays/layer.js') ?>"></script>
    <?php
}
