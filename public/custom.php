<?php
if(!defined('STATE'))exit;
require __DIR__.'/icon-set.php';
const EXTRA=[
    'missingPage'=>['Thông báo trang 404','Trang này không tồn tại.',110],
    'siteTitle'=>['Tiêu đề tab và khi chia sẻ', '',100],
    'navText'=>['Tên nút liên kết','GitHub',22],
    'navUrl'=>['Đường dẫn nút trên cùng','https://github.com/nathyu-le',500],
    'heroName'=>['Tên lớn sau lưng nhân vật','',28],
    'badgeName'=>['Tên trên thẻ','',24],
    'badgeRole'=>['Vai trò trên thẻ','',32],
    'badgeCity'=>['Địa điểm trên thẻ','',38],
    'strapText'=>['Chữ lặp trên dây','✳ NB',14],
    'sticker'=>['Ký hiệu trên laptop và thẻ','</>',6],
    'aboutBack'=>['Nút quay lại','Quay lại',26],
    'aboutName'=>['Tên cạnh ảnh đại diện','',32],
    'aboutRole'=>['Vai trò cạnh ảnh','',40],
    'mapLink'=>['Liên kết bản đồ','',700],
    'tabCode'=>['Tên tab thông tin kỹ thuật','project.json',32],
    'personLabel'=>['Nhãn tên khách','Họ và tên',40],
    'personHint'=>['Gợi ý nhập tên','Tên của bạn',90],
    'addressLabel'=>['Nhãn email','Email',40],
    'addressHint'=>['Gợi ý nhập email','ban@email.com',90],
    'bodyLabel'=>['Nhãn lời nhắn','Tin nhắn',45],
    'sending'=>['Khi đang gửi','Đang gửi…',80],
    'sent'=>['Gửi thành công','Mình đã nhận được tin nhắn. Cảm ơn bạn!',220],
    'failed'=>['Gửi không thành công','Chưa xác nhận được tin nhắn. Bạn có thể gửi qua email bên dưới.',220],
    'incomplete'=>['Thiếu thông tin','Bạn kiểm tra lại tên, email và nội dung nhé.',160],
    'copyLabel'=>['Nút sao chép','Sao chép email',48],
    'copied'=>['Đã sao chép','Đã sao chép email',60],
    'callAlt'=>['Mô tả ảnh liên hệ','Cầm điện thoại, chỉ về phía biểu mẫu',160],
    'privacyForm'=>['Thông báo lưu tin nhắn','Khi bạn gửi lời nhắn, trang lưu tên, địa chỉ email và nội dung trong hộp thư riêng, đồng thời gửi thông báo qua email. Hộp thư giữ tối đa 500 tin gần nhất. Trang dùng mã băm từ địa chỉ mạng để giới hạn thư rác.',750],
    'copyright'=>['Dòng bản quyền V1','',100],
    'audioBlocked'=>['Khi trình duyệt chặn tự phát','Bấm phát để nghe nhạc.',100],
    'audioError'=>['Khi bài nhạc bị lỗi','Không mở được bài nhạc này.',100],
];
const ART=[
    'logo'=>['Logo chính','/assets/logo.svg'],
    'favicon'=>['Icon tab trình duyệt','logo'],
    'shareImage'=>['Ảnh khi chia sẻ liên kết','coffee'],
    'passImage'=>['Ảnh trên thẻ DEV','coffee'],
    'album'=>['Bìa đĩa nhạc','coffee'],
    'avatar'=>['Ảnh nhỏ cạnh lời chào','portrait'],
    'clouds'=>['Mây ở trang đầu và liên hệ','/studio/cloud.webp'],
    'laptop'=>['Khung laptop sau khi zoom','/studio/laptop.webp'],
];
const STYLE_DEFAULTS=['skyTop'=>'#0a30ac','skyBlue'=>'#1b64ed','skyLight'=>'#80bdff','accent'=>'#ffe683','ink'=>'#0a2150','orange'=>'#ff5016','paper'=>'#f5f4ef'];
const SLOTS=[
    'journey'=>['Kinh nghiệm','briefcase'],'process'=>['Cách làm việc','path'],'tracks'=>['Nhạc','headphones'],
    'city'=>['Địa điểm','map-pin'],'shelf'=>['Góc đọc','book-open'],'stack'=>['Công nghệ','code'],
    'school'=>['Học vấn V1','graduation-cap'],'note'=>['Trên mây · bên trái','music-notes'],'brackets'=>['Trên mây · bên phải','code'],
    'githubButton'=>['Liên kết đầu trang','arrow-up-right'],'contactButton'=>['Nút liên hệ','arrow-up-right'],
    'mail'=>['Địa chỉ email','envelope-simple'],'send'=>['Gửi tin nhắn','arrow-up-right'],
    'tab'=>['Tab kỹ thuật','code'],'prev'=>['Dự án trước','arrow-left'],'next'=>['Dự án tiếp','arrow-right'],
    'arrow-up-right'=>['Liên kết ngoài','arrow-up-right'],'arrow-left'=>['Quay lại','arrow-left'],'arrow-right'=>['Tài liệu tiếp','arrow-right'],
    'arrow-up'=>['Lên','arrow-up'],'arrow-down'=>['Xuống','arrow-down'],'x'=>['Đóng','x'],
    'copy'=>['Sao chép','copy'],'check'=>['Đã sao chép','check'],
    'speaker-high'=>['Đang bật tiếng','speaker-high'],'speaker-slash'=>['Đang tắt tiếng','speaker-slash'],
    'play'=>['Phát','play'],'pause'=>['Tạm dừng','pause'],'back'=>['Bài trước','skip-back'],'skip'=>['Bài tiếp','skip-forward'],
];
function fromCustom(array $state): array {
    $skills=[];
    foreach(array_filter(array_map('trim',explode(',',$state['stack']))) as $skill){
        $key=strtolower(str_replace(' ','',$skill));
        $key=['chatgpt'=>'open-ai-logo','openai'=>'open-ai-logo','reactnative'=>'react','react.js'=>'react','node.js'=>'nodedotjs','nodejs'=>'nodedotjs','next.js'=>'nextdotjs','nextjs'=>'nextdotjs','tailwind'=>'tailwindcss','c++'=>'cplusplus','c#'=>'csharp','java'=>'openjdk','vue'=>'vuejs','html'=>'html5','css'=>'css3'][$key]??$key;
        $skills[]=['label'=>$skill,'icon'=>in_array($key,explode(' ',ICON_SET),true)?$key:'','color'=>'','letters'=>''];
    }
    return ($state['custom']??[])+[
        'links'=>[
            ['label'=>'GitHub','url'=>$state['github'],'icon'=>'github-logo','visible'=>true],
            ['label'=>'Instagram','url'=>$state['instagram'],'icon'=>'instagram-logo','visible'=>true]
        ],
        'skills'=>$skills,'icons'=>[],'library'=>[],'colors'=>STYLE_DEFAULTS,
        'effect'=>'flip','tempo'=>'normal','sound'=>true,'showNav'=>true,'showClock'=>true,'showMap'=>true,
        'showBadge'=>true,'showMouse'=>true,'showClouds'=>true,'showDesk'=>true,'showBooks'=>true,
    ];
}
function artwork(string $key): string {
    global $data;
    if(isset($data['images'][$key]))return photo($key);
    $fallback=ART[$key][1];
    if(str_starts_with($fallback,'/'))return asset($fallback);
    return isset(ART[$fallback])?artwork($fallback):photo($fallback);
}
function altText(string $key,string $fallback): string {
    global $data;
    return t($data[$key]!==''?$key:$fallback);
}
function glyph(string $name,string $class='icon'): string {
    global $data;
    if(str_starts_with($name,'glyph_') && isset($data['images'][$name]))
        return '<img class="'.$class.'" src="'.photo($name).'" alt="">';
    return '<svg class="'.$class.'" aria-hidden="true"><use href="'.asset('/assets/library.svg').'#'.esc($name).'"/></svg>';
}
function icon(string $slot): string {
    global $custom;
    return glyph(($custom['icons'][$slot]??'')?: (SLOTS[$slot][1]??$slot));
}
function networks(string $class=''): void {
    global $custom;
    foreach($custom['links'] as $link){
        if(!$link['visible'])continue;
        $title=esc($link['label']);
        echo '<a class="'.$class.'" aria-label="'.$title.'" title="'.$title.'" href="'.esc($link['url']).'" target="_blank" rel="noopener noreferrer">'.glyph($link['icon']?:'link').'</a>';
    }
}
function themeVars(): string {
    global $custom;
    $styles=[];
    foreach(STYLE_DEFAULTS as $key=>$default){
        $value=$custom['colors'][$key]??$default;
        if(preg_match('/^#[0-9a-f]{6}$/iD',$value))$styles[]='--brand-'.$key.':'.$value;
    }
    return implode(';',$styles);
}

function contrastInk(string $color): string {
    [$r,$g,$b]=sscanf($color,'#%02x%02x%02x');
    return ($r*299+$g*587+$b*114)>150000?'#081737':'#ffffff';
}
const CLIPS=['flight'=>'Phóng từ trang chủ vào dự án','close'=>'Gập laptop sang liên hệ'];
function clipUrl(string $key): string {
    global $data;
    return isset($data['clips'][$key])?'/music.php?file='.$data['clips'][$key]:asset('/studio/'.$key.'.mp4');
}
