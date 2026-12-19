<?php
declare(strict_types=1);
const STATE = __DIR__.'/../.nhatbean';
const THEMES=['v1'=>'V1 · Chân dung','v2'=>'V2 · Phòng làm việc xanh','v3'=>'V3 · Creative Developer'];
const GROUPS = [
    'Giao diện V3' => [
        'heroFirst'=>['Tiêu đề dòng 1','Creative',18],
        'heroSecond'=>['Tiêu đề dòng 2','Developer.',18],
        'terminalGreeting'=>['Lời chào terminal','Hello, world!',42],
        'talk'=>['Nút liên hệ','Let’s talk',28],
    ],
    'Giao diện V2' => [
        'pass'=>['Tiêu đề thẻ','Developer Pass',32],
        'edition'=>['Năm trên thẻ','2026',8],
        'preview'=>['Nhãn bản minh họa','Preview',30],
        'prev'=>['Nút lùi','Previous',18],
        'next'=>['Nút tiến','Next',18],
        'heroAlt'=>['Mô tả cảnh mở đầu','Illustration of a developer holding a laptop and a phone in a blue studio',180],
    ],
    'Trang chủ' => [
        'name'=>['Tên hiển thị','Nhat Bean',24],
        'role'=>['Chữ viết tay','Web Developer',32],
        'hello'=>['Lời chào','Hi, I’m Nhat Huy.',64],
        'intro'=>['Giới thiệu ngắn','I’m a developer based in Da Nang, Vietnam. I build websites and mobile apps.',200],
        'action'=>['Nút dự án','View projects',30],
        'place'=>['Địa điểm','Da Nang, Vietnam',50],
        'timezone'=>['Múi giờ','Asia/Ho_Chi_Minh',50],
        'caption'=>['Chú thích ảnh nhỏ','Me at 2 AM',30],
        'portraitAlt'=>['Mô tả ảnh chính','Nhat Huy facing away from the camera in a patterned black shirt',160],
        'coffeeAlt'=>['Mô tả ảnh nhỏ','A developer at a computer surrounded by coffee mugs',160],
    ],
    'Điều hướng' => [
        'home'=>['Trang đầu','Home',24],
        'work'=>['Dự án','Projects',24],
        'about'=>['Giới thiệu','About',24],
        'contact'=>['Liên hệ','Contact',24],
    ],
    'Nhãn dự án' => [
        'featured'=>['Tiêu đề','Selected projects',60],
        'source'=>['Nút mã nguồn','View source',40],
        'demo'=>['Nút xem bản chạy thử','View demo',40],
    ],
    'Về mình' => [
        'journeyLabel'=>['Tiêu đề kinh nghiệm','Experience',48],
        'processLabel'=>['Tiêu đề quy trình','How I work',48],
        'shelfLabel'=>['Tiêu đề tài liệu','Reading list',48],
        'tracksLabel'=>['Tiêu đề trình phát nhạc','Coding playlist',48],
        'cityLabel'=>['Tiêu đề địa điểm','Where I live',48],
        'tagline'=>['Câu chuyện','I started coding in eighth grade. These days, I use it to solve small, everyday problems.',240],
        'bio'=>['Giới thiệu','I’m Nhat Huy, also known as Nhat Bean. I study software engineering at VNUK in Da Nang. When I build an app, I start with a specific question. How many taps should it take to order food from your table?',600],
        'stackLabel'=>['Nhãn công nghệ','My tech stack',60],
        'stack'=>['Danh sách, cách nhau bằng dấu phẩy','JavaScript, TypeScript, PHP, React Native, MySQL, Git',200],
        'schoolLabel'=>['Nhãn học vấn','Education',40],
        'school'=>['Trường','VNUK',100],
        'major'=>['Ngành','Software Engineering',100],
    ],
    'Liên hệ' => [
        'sendLabel'=>['Nút gửi','Send message',40],
        'writeLabel'=>['Tiêu đề biểu mẫu','Send me a message',68],
        'emailHint'=>['Gợi ý tin nhắn','Tell me about your project…',110],
        'invite'=>['Lời mời','Let’s work together.',100],
        'email'=>['Email hiển thị và nhận tin nhắn','m4rt1nsaken@gmail.com',200],
        'github'=>['GitHub','https://github.com/nathyu-le',250],
        'instagram'=>['Instagram','https://instagram.com/m4rt1n',250],
        'back'=>['Nút lên đầu trang','Back to top',32],
        'privacy'=>['Quyền riêng tư','Privacy',40],
        'privacyText'=>['Nội dung quyền riêng tư','This site uses no analytics cookies. The server may log visits. The admin area uses a session cookie to keep you signed in. When you follow an external link, the other site’s privacy policy applies.',900],
        'terms'=>['Điều khoản','Terms of use',40],
        'termsText'=>['Nội dung điều khoản','Project images are illustrations. Check the license in each repository before reusing the code. Please contact me before using images or other content from this website.',900],
    ],
];
const IMAGES = [
    'mascot'=>'V3 · Nhân vật chính (1 × 1)',
    'coder'=>'V3 · Nhân vật cầm laptop (1 × 1)',
    'cloudcoder'=>'V2 · Minh họa Về mình (3 × 2)','danang'=>'V2 · Ảnh địa điểm (2 × 1)','bean'=>'V2 · Chibi tách nền (3 × 2)','desk'=>'V2 · Góc làm việc (3 × 2)','portrait'=>'Ảnh chân dung (ưu tiên ảnh tách nền 4 × 5)','coffee'=>'Ảnh đại diện vuông và ảnh trên thẻ V2','call'=>'V2 · Chibi liên hệ (2 × 3)'];
// Defaults and old flat field names are used only until the first list save.
const LEGACY = [
        'cta1'=>['Dự án 01 · Chức năng','Scan the code. Order at your table.',90],
        'cta2'=>['Dự án 02 · Chức năng','Book your ride.',90],
        'cta3'=>['Dự án 03 · Chức năng','Today’s menu.',90],
        'p1'=>['Tên dự án 01','Menu QR',60],
        'tech1'=>['Công nghệ 01','PHP · AI',90],
        'desc1'=>['Mô tả 01','Guests scan a QR code at their table to browse the menu, ask a chatbot about dishes and send their order straight to the restaurant.',400],
        'url1'=>['Liên kết 01','https://github.com/nathyu-le/MenuQRWebstie',250],
        'p2'=>['Tên dự án 02','Driver Transfer',60],
        'tech2'=>['Công nghệ 02','PHP · MySQL · REST API',90],
        'desc2'=>['Mô tả 02','A booking site that estimates fares and pickup times. Dispatchers can verify drivers, assign rides and track payments.',400],
        'url2'=>['Liên kết 02','https://github.com/nathyu-le/Driver-TP',250],
        'p3'=>['Tên dự án 03','Bếp Nhà',60],
        'tech3'=>['Công nghệ 03','PHP · MariaDB · DevOps',90],
        'desc3'=>['Mô tả 03','For a four-week DevOps project, I built a restaurant menu manager and tested the deployment process with each release.',400],
        'url3'=>['Liên kết 03','https://github.com/nathyu-le/DevopQLYFood',250],
];
function projectsFrom(array $state): array {
    if(isset($state['projects'])) return $state['projects'];
    $list=[];
    foreach([1,2,3] as $n) {
        $item=['id'=>'cover'.$n,'mode'=>'source','demo'=>''];
        foreach(['title'=>'p','tech'=>'tech','description'=>'desc','cta'=>'cta','source'=>'url'] as $key=>$prefix)
            $item[$key]=$state[$prefix.$n]??LEGACY[$prefix.$n][1];
        $list[]=$item;
    }
    return $list;
}
function projectNumber(int $n): string {return str_pad((string)$n,2,'0',STR_PAD_LEFT);}
function cover(string $id): string {
    global $data;
    if(isset($data['images'][$id]) || in_array($id,['cover1','cover2','cover3'],true)) return photo($id);
    return '/assets/project.svg';
}
function esc(string $s): string {return htmlspecialchars($s,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8');}
function currentData(): array {
    $file=STATE.'/content.json';
    return is_file($file) ? json_decode(file_get_contents($file),true,32,JSON_THROW_ON_ERROR) : [];
}
require __DIR__.'/legacy-copy.php';
$data=upgradePublicCopy(currentData());
require __DIR__.'/about-data.php';
$profile=aboutFrom($data);
$projects=projectsFrom($data);
$total=count($projects);
$publishedTheme=isset(THEMES[$data['theme']??'']) ? $data['theme'] : 'v2';
foreach(GROUPS as $group) foreach($group as $key=>$spec) $data[$key]??=$spec[1];
require __DIR__.'/custom.php';
$data['navUrl']??=$data['github'];
foreach(EXTRA as $key=>$spec)$data[$key]??=$spec[1];
$custom=fromCustom($data);
function t(string $key): string {global $data; return esc($data[$key]);}
function photo(string $key): string {
    global $data;
    if(isset($data['images'][$key]))return '/media.php?file='.rawurlencode($data['images'][$key]);
    $path='/assets/'.$key.'.webp';
    return in_array($key,['cloudcoder','danang'],true)?asset($path):$path;
}
function asset(string $path): string {
    return $path.'?v='.filemtime(__DIR__.$path);
}
header('Cache-Control: no-cache, no-transform');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' blob:; media-src 'self' blob:; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-src https://www.youtube-nocookie.com; frame-ancestors 'none'; base-uri 'none'; form-action 'self'; object-src 'none'");
