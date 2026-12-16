<?php
declare(strict_types=1);
require dirname(__DIR__).'/content.php';
header('Cache-Control: no-store, private, no-transform');
header('X-Robots-Tag: noindex, nofollow');
umask(0077);
$local = PHP_SAPI==='cli-server';
if (!$local && empty($_SERVER['HTTPS']) && ($_SERVER['HTTP_X_FORWARDED_PROTO']??'')!=='https') {
    header('Location: https://nhatbean.cv/admin/',true,301);
    exit;
}
ini_set('display_errors','0');
ini_set('session.use_strict_mode','1');
session_name('nb_editor');
session_set_cookie_params(['secure'=>!$local,'httponly'=>true,'samesite'=>'Strict','path'=>'/admin/']);
if (is_dir(STATE)) {
    if (!is_dir(STATE.'/sessions')) @mkdir(STATE.'/sessions',0700);
    session_save_path(STATE.'/sessions');
    ini_set('session.gc_probability','1');
    ini_set('session.gc_divisor','100');
    ini_set('session.gc_maxlifetime','3600');
}
session_start();
const HASH_FILE=STATE.'/password.hash';
const CODE_FILE=STATE.'/activation.txt';
function redirectAdmin(string $notice=''): never {
    $_SESSION['notice']=$notice;
    header('Location: /admin/',true,303);
    exit;
}
function message(string $msg): never {throw new DomainException($msg);}
function post(string $key): string {return is_string($_POST[$key]??null)?$_POST[$key]:'';}
function writePrivate(string $path,string $value): void {
    $file=tempnam(STATE,'nb');
    if (!$file || file_put_contents($file,$value)!==strlen($value) || !rename($file,$path)) {
        message('Không ghi được tệp. Kiểm tra dung lượng và quyền thư mục trên hosting.');
    }
}
function savePassword(): void {
    $password=post('newPassword');
    if (strlen($password)<12 || strlen($password)>72 || str_contains($password,"\0"))
        message('Mật khẩu cần từ 12 đến 72 byte.');
    if ($password!==post('confirm')) message('Hai mật khẩu chưa khớp.');
    writePrivate(HASH_FILE,password_hash($password,PASSWORD_DEFAULT));
}
function authenticate(bool $creating): void {
    $rate=STATE.'/rate-'.hash('sha256',$_SERVER['REMOTE_ADDR']);
    $attempts=is_file($rate)?json_decode(file_get_contents($rate),true):[];
    $attempts=array_values(array_filter($attempts,fn($t)=>$t>time()-600));
    if(count($attempts)>=8) message('Đăng nhập sai nhiều lần. Hãy thử lại sau 10 phút.');
    if ($creating) {
        $expected=is_file(CODE_FILE)?trim(file_get_contents(CODE_FILE)):'';
        $valid=strlen($expected)>=24 && hash_equals($expected,trim(post('password')));
    } else $valid=password_verify(post('password'),trim(file_get_contents(HASH_FILE)));
    if (!$valid) {
        $attempts[]=time();
        writePrivate($rate,json_encode($attempts));
        message($creating?'Mã kích hoạt không đúng.':'Mật khẩu không đúng.');
    }
    if ($creating) {
        savePassword();
        unlink(CODE_FILE);
    }
    if (is_file($rate)) unlink($rate);
    session_regenerate_id(true);
    $_SESSION=['csrf'=>bin2hex(random_bytes(32)), 'identity'=>hash_file('sha256',HASH_FILE),'last'=>time()];
    redirectAdmin($creating?'Đã đặt mật khẩu và vô hiệu hóa mã kích hoạt.':'');
}
function validateText(): array {
    $result=[];
    foreach(GROUPS as $group) foreach($group as $key=>[$label,,$max]) {
        $value=trim(post($key));
        if ($value==='' || !preg_match('//u',$value) || preg_match_all('/./us',$value)>$max) message("Kiểm tra mục “$label” (tối đa $max ký tự).");
        if(in_array($key,['github','instagram'],true) &&
           (!filter_var($value,FILTER_VALIDATE_URL) || parse_url($value,PHP_URL_SCHEME)!=='https')) message("$label phải là liên kết HTTPS.");
        if($key==='email' && !filter_var($value,FILTER_VALIDATE_EMAIL)) message('Địa chỉ email không hợp lệ.');
        if($key==='timezone' && !in_array($value,timezone_identifiers_list(),true)) message('Múi giờ không hợp lệ. Ví dụ Asia/Ho_Chi_Minh.');
        $result[$key]=$value;
    }
    return $result;
}
function projectList(): array {
    $items=json_decode(post('projectList'),true,8);
    if(!is_array($items) || !array_is_list($items)) message('Danh sách dự án không hợp lệ. Hãy tải lại trang.');
    $result=[];
    foreach($items as $i=>$item) {
        $n=$i+1;
        $id=$item['id']??null;
        if(!is_string($id) || !preg_match('/^cover(?:[123]|_[a-f0-9]{24})$/D',$id) || isset($result[$id]))
            message("Mã dự án $n không hợp lệ.");
        $mode=$item['mode']??'';
        if(!in_array($mode,['demo','source'],true)) message("Chọn loại liên kết dự án $n.");
        $row=['id'=>$id,'mode'=>$mode];
        foreach(['title'=>60,'tech'=>90,'cta'=>90,'description'=>400,'demo'=>1000,'source'=>1000] as $key=>$max){
            $v=is_string($item[$key]??null)?trim($item[$key]):'';
            if(($v==='' && in_array($key,['title',$mode],true)) || !preg_match('//u',$v) || preg_match_all('/./us',$v)>$max)
                message("Kiểm tra tên, nội dung và đường dẫn dự án $n.");
            if($v!=='' && in_array($key,['demo','source'],true) &&
               (!filter_var($v,FILTER_VALIDATE_URL) || parse_url($v,PHP_URL_SCHEME)!=='https' || parse_url($v,PHP_URL_USER)!==null))
                message("Liên kết dự án $n phải là HTTPS hợp lệ.");
            $row[$key]=$v;
        }
        $result[$id]=$row;
    }
    return array_values($result);
}
require __DIR__.'/about-save.php';
function saveContent(): void {
    $old=currentData();
    if (!hash_equals(revision($old),post('revision'))) message('Nội dung đã thay đổi ở cửa sổ khác. Tải lại trước khi lưu.');
    $result=validateText();
    $result['theme']=post('theme');
    // Retain values from earlier layouts when publishing a new theme.
    $result+=$old;
    if (!isset(THEMES[$result['theme']])) message('Hãy chọn V1 hoặc V2.');
    $result['images']=$old['images']??[];
    $result['projects']=projectList();
    $musicUploads=[];
    $result['aboutSettings']=readAbout($old,$musicUploads);
    $images=IMAGES;
    foreach($result['projects'] as $project) $images[$project['id']]='Bìa '.$project['title'];
    foreach(projectsFrom($old) as $project)
        if(!isset($images[$project['id']])) unset($result['images'][$project['id']]);
    $uploads=[];
    foreach($images as $key=>$label) {
        $file=$_FILES[$key]??null;
        if (post('reset_'.$key)==='1') unset($result['images'][$key]);
        if (!$file || $file['error']===UPLOAD_ERR_NO_FILE) continue;
        if ($file['error']!==UPLOAD_ERR_OK || $file['size']>5*1024*1024 || !is_uploaded_file($file['tmp_name'])) message("Không tải được $label. Kiểm tra giới hạn tải lên.");
        $info=@getimagesize($file['tmp_name']);
        if (!$info || !in_array($info['mime'],['image/png','image/jpeg','image/webp'],true) || $info[0]*$info[1]>24000000)
            message("$label cần là PNG, JPEG hoặc WebP, tối đa 24 megapixel.");
        $name=bin2hex(random_bytes(16)).'.'.substr($info['mime'],6);
        $uploads[$name]=$file['tmp_name'];
        $result['images'][$key]=$name;
    }
    if(count($uploads)+count($musicUploads)!==(int)post('uploadCount')) message('Số tệp vượt giới hạn hosting. Hãy lưu theo từng nhóm nhỏ.');
    if ($musicUploads && !is_dir(STATE.'/music') && !mkdir(STATE.'/music',0700)) message('Không tạo được thư mục nhạc.');
    foreach($musicUploads as $name=>$tmp) if(!move_uploaded_file($tmp,STATE.'/music/'.$name)) message('Không lưu được MP3.');
    if ($uploads && !is_dir(STATE.'/images') && !mkdir(STATE.'/images',0700)) message('Không tạo được thư mục ảnh.');
    foreach($uploads as $name=>$tmp) if(!move_uploaded_file($tmp,STATE.'/images/'.$name)) message('Không lưu được ảnh.');
    $json=json_encode($result,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
    writePrivate(STATE.'/content.json',$json);
    $obsolete=array_diff(array_column(aboutFrom($old)['tracks'],'file'),array_column($result['aboutSettings']['tracks'],'file'));
    foreach($obsolete as $track) if(preg_match('/^[a-f0-9]{32}\.mp3$/D',$track)) @unlink(STATE.'/music/'.$track);
    foreach(array_diff($old['images']??[],$result['images']) as $name) {
        if(preg_match('/^[a-f0-9]{32}\.(jpeg|webp|png)$/D',$name)) @unlink(STATE.'/images/'.$name);
    }
    redirectAdmin('Đã cập nhật portfolio.');
}
function revision(array $values): string {return hash('sha256',serialize($values));}
$notice=$_SESSION['notice']??'';
unset($_SESSION['notice']);
$csrf=$_SESSION['csrf']??=bin2hex(random_bytes(32));
$ready=is_dir(STATE) && is_writable(STATE);
$posted=$_SERVER['REQUEST_METHOD']==='POST';
if ($posted && $ready) {
    $lock=fopen(STATE.'/editor.lock','c');
    if(!$lock || !flock($lock,LOCK_EX)){http_response_code(503);exit;}
    clearstatcache();
}
$creating=!is_file(HASH_FILE);
$logged=!$creating && ($_SESSION['last']??0)>time()-3600 && hash_equals(hash_file('sha256',HASH_FILE),$_SESSION['identity']??'');
if($logged) $_SESSION['last']=time();
$error='';
if (!$ready || ($creating && !is_file(CODE_FILE))) $error='Chưa cấu hình mã kích hoạt trên hosting.';
elseif ($posted) {
    try {
        if(!$_POST) message('Tổng dung lượng vượt giới hạn hosting. Hãy giảm dung lượng ảnh hoặc MP3 rồi tải từng tệp.');
        if(!hash_equals($csrf,post('csrf'))) message('Phiên đã thay đổi. Tải lại trang và thử lại.');
        if(post('operation')==='logout') {
            $_SESSION=[];
            session_destroy();
            header('Location: /admin/',true,303);exit;
        }
        if (!$logged) {
            if(post('operation')!=='login') message('Phiên đã hết hạn. Hãy đăng nhập lại.');
            authenticate($creating);
        }
        if(post('operation')==='change') {
            if(!password_verify(post('password'),trim(file_get_contents(HASH_FILE)))) message('Mật khẩu hiện tại không đúng.');
            savePassword();
            session_regenerate_id(true);
            $_SESSION['identity']=hash_file('sha256',HASH_FILE);
            redirectAdmin('Đã đổi mật khẩu.');
        }
        if(post('operation')==='save') saveContent();
    } catch (DomainException $e) {
        $error=$e->getMessage();
        if($logged && post('operation')==='save' && hash_equals($csrf,post('csrf')))
            foreach(GROUPS as $group) foreach($group as $k=>$_) if(isset($_POST[$k])) $data[$k]=post($k);
    }
}
function hiddenFields(string $action): void {
    global $csrf;
    echo '<input type="hidden" name="csrf" value="'.$csrf.'"><input type="hidden" name="operation" value="'.$action.'">';
}
function passwordFields(): void { ?>
    <label>Mật khẩu mới<input type="password" name="newPassword" minlength="12" maxlength="72" autocomplete="new-password" required></label>
    <label>Nhập lại mật khẩu<input type="password" name="confirm" minlength="12" maxlength="72" autocomplete="new-password" required></label>
<?php } ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Quản trị · <?= t('name') ?></title>
<link rel="icon" href="/assets/logo.svg">
<link rel="stylesheet" href="<?= asset('/assets/site.css') ?>">
<link rel="stylesheet" href="<?= asset('/admin/editor.css') ?>">
<script src="<?= asset('/admin/editor.js') ?>" defer></script>
<script defer src="<?= asset('/admin/about-editor.js') ?>"></script>
</head>
<body>
<main class="<?= $logged?'editor':'login' ?>">
    <div class="row">
        <a href="/" target="_blank" rel="noopener"><img class="logo" src="/assets/logo.svg" alt="Nhat Bean"></a>
        <a href="/" target="_blank" rel="noopener">Xem website <svg class="icon" aria-hidden="true"><use href="/assets/icons.svg#arrow-up-right"/></svg></a>
        <?php if($logged): ?><form method="post"><?php hiddenFields('logout') ?><button>Đăng xuất</button></form><?php endif ?>
    </div>
    <h1><?= $logged?'Chỉnh sửa portfolio':($creating?'Kích hoạt quản trị':'Đăng nhập') ?></h1>
    <?php if($error): ?><p class="warning" role="alert"><?= esc($error) ?></p><?php endif ?>
    <?php if($notice): ?><p class="success" role="status"><?= esc($notice) ?></p><?php endif ?>
    <?php if(!$logged): ?>
    <form method="post">
        <?php hiddenFields('login') ?>
        <?php if($creating): ?><p>Lấy mã một lần trong tệp <code>.nhatbean/activation.txt</code> tại thư mục chính của cPanel. Đặt mật khẩu riêng từ 12 ký tự.</p><?php endif ?>
        <label><?= $creating?'Mã kích hoạt':'Mật khẩu' ?><input type="password" name="password" required autocomplete="<?= $creating?'one-time-code':'current-password' ?>"></label>
        <?php if($creating) passwordFields() ?>
        <button class="pill dark"><?= $creating?'Đặt mật khẩu':'Đăng nhập' ?></button>
    </form>
    <?php else: ?>
    <?php require __DIR__.'/inbox.php' ?>
    <form id="content"  method="post" enctype="multipart/form-data">
        <?php hiddenFields('save') ?>
        <input type="hidden" name="revision" value="<?= esc($posted && post('operation')==='save'?post('revision'):revision(currentData())) ?>">
        <fieldset class="themes">
            <legend>Giao diện website</legend>
            <p>Đang hiển thị <strong><?= THEMES[$publishedTheme] ?></strong>. Chọn một phiên bản rồi lưu để áp dụng cho mọi khách truy cập. Hai phiên bản dùng chung thông tin và dự án.</p>
            <div class="choices">
            <?php foreach(THEMES as $id=>$title): ?>
                <div class="choice">
                    <label>
                        <input type="radio" required name="theme" value="<?= $id ?>" <?= (($error && isset(THEMES[post('theme')]))?post('theme'):$publishedTheme)===$id?'checked':'' ?>>
                        <strong><?= $title ?></strong>
                        <img src="<?= asset('/admin/'.$id.'.webp') ?>" alt="">
                    </label>
                    <a href="/?theme=<?= $id ?>" target="_blank" rel="noopener">Xem trước <?= strtoupper($id) ?><svg class="icon" aria-hidden="true"><use href="/assets/icons.svg#arrow-up-right"/></svg></a>
                </div>
            <?php endforeach ?>
            </div>
            <small>Bản xem trước dùng nội dung đã lưu. Ảnh chibi và góc làm việc chỉ áp dụng cho V2.</small>
        </fieldset>
        <?php require __DIR__.'/about-editor.php' ?>
        <?php require __DIR__.'/projects.php' ?>
        <details open><summary>Hình ảnh</summary>
            <p>PNG, JPEG hoặc WebP. Mỗi ảnh tối đa 5 MB hoặc giới hạn máy chủ (<?= esc(ini_get('upload_max_filesize')) ?>). Tổng mỗi lần lưu tối đa <?= esc(ini_get('post_max_size')) ?>.</p>
            <p>Để video khớp tay nhân vật, hãy giữ nguyên khung chibi 3 × 2 trong suốt, kể cả khoảng trống hai bên. <a href="/assets/bean.webp" download="nhat-bean.webp">Tải ảnh mẫu</a></p>
            <div class="previews">
            <?php foreach(IMAGES as $key=>$label): ?>
                <div>
                    <label><img src="<?= photo($key) ?>" alt=""><?= $label ?>
                        <input type="file" name="<?= $key ?>" accept="image/png,image/jpeg,image/webp">
                    </label>
                    <?php if(isset($data['images'][$key])): ?><label><input type="checkbox" name="reset_<?= $key ?>" value="1"> Khôi phục ảnh gốc</label><?php endif ?>
                </div>
            <?php endforeach ?>
            </div>
        </details>
        <?php foreach(GROUPS as $title=>$group): ?>
        <details <?= $title==='Trang chủ' || $error?'open':'' ?>><summary><?= $title ?></summary>
            <div class="fields">
            <?php foreach($group as $k=>[$label,,$max]):
                $kind=in_array($k,['github','instagram'])?'url':($k==='email'?'email':'text'); ?>
                <label><?= $label ?>
                <?php if($max>=160 && $kind==='text'): ?>
                <textarea name="<?= $k ?>" maxlength="<?= $max ?>" rows="4" required><?= t($k) ?></textarea>
                <?php else: ?>
                <input type="<?= $kind ?>" name="<?= $k ?>" maxlength="<?= $max ?>" value="<?= t($k) ?>" required>
                <?php endif ?>
                </label>
            <?php endforeach ?>
            </div>
        </details>
        <?php endforeach ?>
        <div class="save"><span>Thay đổi sẽ hiển thị công khai sau khi lưu.</span><button class="pill dark">Lưu thay đổi</button></div>
    </form>
    <details><summary>Đổi mật khẩu</summary>
        <form method="post"><?php hiddenFields('change') ?>
            <label>Mật khẩu hiện tại<input type="password" autocomplete="current-password" name="password" required></label>
            <?php passwordFields() ?><button class="pill dark">Cập nhật mật khẩu</button>
        </form>
    </details>
    <?php endif ?>
</main></body></html>
