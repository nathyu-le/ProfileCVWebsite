<?php
declare(strict_types=1);
const STATE = __DIR__.'/../.nhatbean';
const THEMES=['v1'=>'V1 · Chân dung','v2'=>'V2 · Blue Studio'];
const GROUPS = [
    'Giao diện V2' => [
        'pass'=>['Tiêu đề thẻ','Developer Pass',32],
        'edition'=>['Năm trên thẻ','2026',8],
        'preview'=>['Nhãn bản minh họa','Minh họa',30],
        'prev'=>['Nút lùi','Trước',18],
        'next'=>['Nút tiến','Tiếp theo',18],
        'heroAlt'=>['Mô tả cảnh mở đầu','Nhân vật minh họa cầm laptop và điện thoại trong studio xanh dương',180],
    ],
    'Trang chủ' => [
        'name'=>['Tên hiển thị','Nhat Bean',24],
        'role'=>['Chữ viết tay','Web Developer',32],
        'hello'=>['Lời chào','Mình là Nhật Huy.',64],
        'intro'=>['Giới thiệu ngắn','Lập trình viên tại Đà Nẵng. Mình xây dựng website và ứng dụng di động.',200],
        'action'=>['Nút dự án','Xem dự án',30],
        'place'=>['Địa điểm','Đà Nẵng, VN',50],
        'timezone'=>['Múi giờ','Asia/Ho_Chi_Minh',50],
        'caption'=>['Chú thích ảnh nhỏ','Me at 2 AM',30],
        'portraitAlt'=>['Mô tả ảnh chính','Nhật Huy quay lưng trong chiếc áo đen có hoa văn',160],
        'coffeeAlt'=>['Mô tả ảnh nhỏ','Coder ngồi trước máy tính giữa những cốc cà phê',160],
    ],
    'Điều hướng' => [
        'home'=>['Trang đầu','Trang chủ',24],
        'work'=>['Dự án','Dự án',24],
        'about'=>['Giới thiệu','Về mình',24],
        'contact'=>['Liên hệ','Liên hệ',24],
    ],
    'Nhãn dự án' => [
        'featured'=>['Tiêu đề','Dự án chọn lọc',60],
        'source'=>['Nút mã nguồn','Xem mã nguồn',40],
        'demo'=>['Nút demo','Xem demo',40],
    ],
    'Về mình' => [
        'journeyLabel'=>['Tiêu đề kinh nghiệm','Kinh nghiệm',48],
        'processLabel'=>['Tiêu đề quy trình','Cách mình làm việc',48],
        'shelfLabel'=>['Tiêu đề tài liệu','Góc đọc',48],
        'tracksLabel'=>['Tiêu đề trình phát nhạc','Nhạc khi code',48],
        'cityLabel'=>['Tiêu đề địa điểm','Nơi mình sống',48],
        'tagline'=>['Câu chuyện','Mình thích viết code từ lớp 8. Giờ mình dùng nó để giải quyết những việc nhỏ mỗi ngày.',240],
        'bio'=>['Giới thiệu','Mình là Nhật Huy, còn gọi là Nhat Bean. Mình học Kỹ thuật phần mềm tại VNUK, Đà Nẵng. Khi làm một ứng dụng, mình thích bắt đầu từ một câu hỏi rất cụ thể. Ví dụ, khách đang ngồi ở bàn có thể gọi món bằng mấy lần chạm?',600],
        'stackLabel'=>['Nhãn công nghệ','Công nghệ mình dùng',60],
        'stack'=>['Danh sách, cách nhau bằng dấu phẩy','JavaScript, TypeScript, PHP, React Native, MySQL, Git',200],
        'schoolLabel'=>['Nhãn học vấn','Học vấn',40],
        'school'=>['Trường','VNUK',100],
        'major'=>['Ngành','Kỹ thuật phần mềm',100],
    ],
    'Liên hệ' => [
        'sendLabel'=>['Nút gửi','Gửi tin nhắn',40],
        'writeLabel'=>['Tiêu đề biểu mẫu','Gửi mình một lời nhắn',68],
        'emailHint'=>['Gợi ý tin nhắn','Kể mình nghe về dự án của bạn…',110],
        'invite'=>['Lời mời','Cùng làm dự án nhé?',100],
        'email'=>['Email hiển thị và nhận tin nhắn','m4rt1nsaken@gmail.com',200],
        'github'=>['GitHub','https://github.com/nathyu-le',250],
        'instagram'=>['Instagram','https://instagram.com/m4rt1n',250],
        'back'=>['Nút lên đầu trang','Lên đầu trang',32],
        'privacy'=>['Quyền riêng tư','Quyền riêng tư',40],
        'privacyText'=>['Nội dung quyền riêng tư','Trang công khai không sử dụng cookie phân tích. Máy chủ có thể ghi nhật ký truy cập. Trang quản trị dùng cookie phiên để bảo vệ đăng nhập. Khi bạn mở liên kết ngoài, chính sách của trang đích sẽ áp dụng.',900],
        'terms'=>['Điều khoản','Điều khoản',40],
        'termsText'=>['Nội dung điều khoản','Ảnh dự án là hình minh họa. Xem giấy phép trong từng kho mã nguồn trước khi sử dụng lại. Vui lòng liên hệ với mình nếu bạn muốn dùng hình ảnh hoặc nội dung trên website này.',900],
    ],
];
const IMAGES = ['cloudcoder'=>'V2 · Minh họa Về mình (3 × 2)','danang'=>'V2 · Ảnh địa điểm (2 × 1)','bean'=>'V2 · Chibi tách nền (3 × 2)','desk'=>'V2 · Góc làm việc (3 × 2)','portrait'=>'Ảnh chân dung (ưu tiên ảnh tách nền 4 × 5)','coffee'=>'Avatar vuông và ảnh trên thẻ V2','call'=>'V2 · Chibi liên hệ (2 × 3)'];
// Defaults and old flat field names are used only until the first list save.
const LEGACY = [
        'cta1'=>['Dự án 01 · Chức năng','Quét mã, gọi món tại bàn.',90],
        'cta2'=>['Dự án 02 · Chức năng','Đặt xe cho chuyến đi của bạn.',90],
        'cta3'=>['Dự án 03 · Chức năng','Thực đơn hôm nay.',90],
        'p1'=>['Tên dự án 01','Menu QR',60],
        'tech1'=>['Công nghệ 01','PHP · AI',90],
        'desc1'=>['Mô tả 01','Khách quét mã tại bàn để xem thực đơn, hỏi chatbot về món ăn và gửi đơn thẳng đến nhà hàng.',400],
        'url1'=>['Liên kết 01','https://github.com/nathyu-le/MenuQRWebstie',250],
        'p2'=>['Tên dự án 02','Driver Transfer',60],
        'tech2'=>['Công nghệ 02','PHP · MySQL · REST API',90],
        'desc2'=>['Mô tả 02','Website đặt xe với tính năng tính cước và ước tính giờ đón. Đội điều hành có thể xác minh tài xế, phân chuyến và theo dõi thanh toán.',400],
        'url2'=>['Liên kết 02','https://github.com/nathyu-le/Driver-TP',250],
        'p3'=>['Tên dự án 03','Bếp Nhà',60],
        'tech3'=>['Công nghệ 03','PHP · MariaDB · DevOps',90],
        'desc3'=>['Mô tả 03','Đồ án DevOps trong bốn tuần. Mình xây dựng website để quán ăn quản lý thực đơn và thử nghiệm quy trình triển khai qua từng phiên bản.',400],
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
$data=currentData();
require __DIR__.'/about-data.php';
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
