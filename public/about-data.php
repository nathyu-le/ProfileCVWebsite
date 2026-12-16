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
            ['title'=>'Software Engineering','detail'=>'VNUK · Da Nang'],
            ['title'=>'Menu QR','detail'=>'Tableside ordering · PHP & AI'],
            ['title'=>'Driver Transfer','detail'=>'Ride booking · REST API'],
            ['title'=>'Bếp Nhà','detail'=>'DevOps project · MariaDB'],
        ],
        'process'=>[
            ['title'=>'Understand the problem','detail'=>'I start with two questions. What is the person trying to do? Where do they get stuck?'],
            ['title'=>'Map the flow','detail'=>'I sketch the path from the first tap to the final step, then cut anything unnecessary.'],
            ['title'=>'Build a feature','detail'=>'I get one small feature working from the interface to the database before I build the next one.'],
            ['title'=>'Test and refine','detail'=>'I test on a phone, watch how people use the app and fix the parts that make them hesitate.'],
        ],
        'shelf'=>[
            ['title'=>'JavaScript Guide','detail'=>'MDN Web Docs','url'=>'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide'],
            ['title'=>'The TypeScript Handbook','detail'=>'Microsoft','url'=>'https://www.typescriptlang.org/docs/handbook/intro.html'],
            ['title'=>'React Native','detail'=>'React Native Docs','url'=>'https://reactnative.dev/docs/getting-started'],
        ],
        'tracks'=>[['id'=>'original','type'=>'studio','title'=>'Han River Clouds','detail'=>'Blue Studio','url'=>'']],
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
