<?php
if(!defined('STATE'))exit;
require __DIR__.'/icon-set.php';
const EXTRA=[
    'missingPage'=>['Thông báo trang 404','Page not found.',110],
    'siteTitle'=>['Tiêu đề trang khi mở và chia sẻ', '',100],
    'navText'=>['Tên nút liên kết','GitHub',22],
    'navUrl'=>['Đường dẫn nút trên cùng','https://github.com/nathyu-le',500],
    'heroName'=>['Tên lớn sau lưng nhân vật','',28],
    'badgeName'=>['Tên trên thẻ','',24],
    'badgeRole'=>['Vai trò trên thẻ','',32],
    'badgeCity'=>['Địa điểm trên thẻ','',38],
    'strapText'=>['Chữ lặp trên dây','✳ NB',14],
    'sticker'=>['Ký hiệu trên máy tính và thẻ','</>',6],
    'aboutBack'=>['Nút quay lại','Back',26],
    'aboutName'=>['Tên cạnh ảnh đại diện','',32],
    'aboutRole'=>['Vai trò cạnh ảnh','',40],
    'mapLink'=>['Liên kết bản đồ','',700],
    'tabCode'=>['Nhãn thông tin kỹ thuật','project.json',32],
    'personLabel'=>['Nhãn tên khách','Name',40],
    'personHint'=>['Gợi ý nhập tên','Your name',90],
    'addressLabel'=>['Nhãn email','Email',40],
    'addressHint'=>['Gợi ý nhập email','you@example.com',90],
    'bodyLabel'=>['Nhãn lời nhắn','Message',45],
    'sending'=>['Khi đang gửi','Sending…',80],
    'sent'=>['Gửi thành công','Thanks! I’ve received your message.',220],
    'failed'=>['Gửi không thành công','I couldn’t confirm delivery. Please use the email address below to reach me.',220],
    'incomplete'=>['Thiếu thông tin','Please check your name, email address and message.',160],
    'copyLabel'=>['Nút sao chép','Copy email address',48],
    'copied'=>['Đã sao chép','Email address copied',60],
    'callAlt'=>['Mô tả ảnh liên hệ','holding a phone and pointing to the contact form',160],
    'privacyForm'=>['Thông báo lưu tin nhắn','When you send a message, this site stores your name, email address and message in a private inbox and sends me an email notification. The inbox keeps the 500 most recent messages. The site uses a hash of your IP address to limit spam.',750],
    'copyright'=>['Dòng bản quyền V1','',100],
    'audioBlocked'=>['Khi trình duyệt chặn tự phát','Press play to listen.',100],
    'audioError'=>['Khi bài nhạc bị lỗi','This track couldn’t be played.',100],
];
const ART=[
    'logo'=>['Biểu trưng chính','/assets/logo.svg'],
    'favicon'=>['Biểu tượng thẻ trình duyệt','logo'],
    'shareImage'=>['Ảnh khi chia sẻ liên kết','coffee'],
    'passImage'=>['Ảnh trên thẻ DEV','coffee'],
    'album'=>['Bìa đĩa nhạc','coffee'],
    'avatar'=>['Ảnh nhỏ cạnh lời chào','portrait'],
    'clouds'=>['Mây ở trang đầu và liên hệ','/studio/cloud.webp'],
    'laptop'=>['Khung máy tính sau khi zoom','/studio/laptop.webp'],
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
const CLIPS=['flight'=>'Phóng từ trang chủ vào dự án','close'=>'Gập máy tính sang liên hệ'];
function clipUrl(string $key): string {
    global $data;
    return isset($data['clips'][$key])?'/music.php?file='.$data['clips'][$key]:asset('/studio/'.$key.'.mp4');
}
