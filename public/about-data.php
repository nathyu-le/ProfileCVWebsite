<?php
if(!defined('STATE'))exit;
const ABOUT_LISTS=[
    'journey'=>['Kinh nghiệm','Thêm mốc',['title'=>['Vai trò hoặc cột mốc',72],'detail'=>['Khoảng thời gian, nơi làm hoặc công nghệ',90]]],
    'process'=>['Cách mình làm việc','Thêm bước',['title'=>['Tên bước',58],'detail'=>['Nội dung',210]]],
    'shelf'=>['Góc đọc','Thêm tài liệu',['title'=>['Tên sách hoặc tài liệu',68],'detail'=>['Tác giả hoặc nguồn',68],'url'=>['Đường dẫn HTTPS',500],'sign'=>['Chữ trên bìa',7]]],
    'tracks'=>['Nhạc','Thêm bài',['title'=>['Tên bài',80],'detail'=>['Nghệ sĩ',72]]],
];
function aboutFrom(array $values): array {
    return ($values['aboutSettings']??[])+[
        'autoplay'=>true,'interval'=>6,
        'journey'=>[
            ['title'=>'Kỹ thuật phần mềm','detail'=>'VNUK · Đà Nẵng'],
            ['title'=>'Menu QR','detail'=>'Gọi món tại bàn · PHP & AI'],
            ['title'=>'Driver Transfer','detail'=>'Đặt xe · REST API'],
            ['title'=>'Bếp Nhà','detail'=>'Đồ án DevOps · MariaDB'],
        ],
        'process'=>[
            ['title'=>'Hiểu vấn đề','detail'=>'Mình bắt đầu bằng một câu hỏi. Người dùng đang muốn làm gì, và họ vướng ở đâu?'],
            ['title'=>'Phác thảo luồng','detail'=>'Mình vẽ đường đi từ lần chạm đầu tiên đến lúc hoàn tất, rồi bỏ những bước thừa.'],
            ['title'=>'Viết code','detail'=>'Mình làm một tính năng nhỏ chạy được từ giao diện đến dữ liệu, rồi mới mở rộng.'],
            ['title'=>'Thử và cải tiến','detail'=>'Mình thử trên điện thoại, quan sát cách mọi người sử dụng và sửa những chỗ khiến họ chần chừ.'],
        ],
        'shelf'=>[
            ['title'=>'JavaScript Guide','detail'=>'MDN Web Docs','url'=>'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide'],
            ['title'=>'The TypeScript Handbook','detail'=>'Microsoft','url'=>'https://www.typescriptlang.org/docs/handbook/intro.html'],
            ['title'=>'React Native','detail'=>'React Native Docs','url'=>'https://reactnative.dev/docs/getting-started'],
        ],
        'tracks'=>[['id'=>'original','type'=>'studio','title'=>'Mây qua sông Hàn','detail'=>'Blue Studio','url'=>'']],
    ];
}
function youtubeVideo(string $url): ?string {
    $parts=parse_url($url);
    if(($parts['scheme']??'')!=='https'||isset($parts['user'])||isset($parts['port']))return null;
    $host=strtolower($parts['host']??'');
    $path=trim($parts['path']??'','/');
    if($host==='youtu.be') $id=$path;
    elseif(in_array($host,['youtube.com','www.youtube.com','m.youtube.com','music.youtube.com','www.youtube-nocookie.com'],true)){
        if($path==='watch'){
            parse_str($parts['query']??'',$query);
            $id=$query['v']??'';
        }elseif(preg_match('~^(?:embed|shorts|live)/([^/]+)$~D',$path,$match)) $id=$match[1];
    }
    return isset($id) && is_string($id) && preg_match('/^[a-zA-Z0-9_-]{11}$/D',$id)?$id:null;
}
function trackSource(array $track): string {
    return match($track['type']){
        'youtube'=>youtubeVideo($track['url'])??'',
        'mp3'=>'/music.php?file='.$track['file'],
        default=>asset('/studio/han-river.mp3')
    };
}
$profile=aboutFrom($data);
