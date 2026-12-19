<?php
if(!defined('STATE') || empty($logged))exit;
$pages=[
    'site'=>['Giao diện','squares-four','Chọn phiên bản công khai, màu sắc và nhận diện trang.'],
    'holidays'=>['Lễ hội','star','Trang trí V1, V2 và V3. Tắt để giữ bộ trang trí, xoá để gỡ cả ảnh riêng sau khi lưu.'],
    'home'=>['Trang chủ','house','Thông tin dùng chung, thanh điều hướng và cảnh mở đầu.'],
    'pass'=>['Thẻ DEV','identification-card','Chỉnh riêng thẻ đeo ở góc phải trang chủ V2.'],
    'projects'=>['Dự án','folders','Sắp xếp các dự án, chỉnh nội dung trên máy tính và nút mở liên kết.'],
    'clips'=>['Cảnh máy tính','film-strip','Thay video chuyển cảnh và khung máy tính của V2.'],
    'about'=>['Về mình','user-circle','Hồ sơ, các mốc kinh nghiệm, cách làm việc và góc đọc.'],
    'skills'=>['Công nghệ','code','Thêm từng công nghệ và chọn biểu tượng hoặc chữ viết tắt.'],
    'music'=>['Nhạc','headphones','Quản lý các bài nhạc khi khách mở Về mình trên V2.'],
    'contact'=>['Liên hệ','paper-plane-tilt','Email nhận thư, ảnh liên hệ và các ô trong biểu mẫu.'],
    'links'=>['Mạng xã hội','link','Các nút liên hệ dùng chung cho cả ba giao diện.'],
    'icons'=>['Thư viện biểu tượng','palette','Đổi biểu tượng của từng nút và tiêu đề, hoặc tải biểu tượng riêng.'],
    'v3'=>['Creative Developer · V3','code','Tiêu đề, lời chào và ảnh minh họa riêng của V3.'],
    'v1'=>['Chân dung · V1','devices','Câu chuyện và nút lên đầu trang dùng chung với V3.'],
    'legal'=>['Điều khoản','book-open','Các trang thông tin ở cuối trang.'],
    'inbox'=>['Hộp thư','tray','Tin nhắn khách gửi qua biểu mẫu liên hệ.'],
    'account'=>['Tài khoản','lock-key','Đổi mật khẩu đăng nhập trang quản trị.']
];
$retry=$error && post('operation')==='save' && hash_equals($csrf,post('csrf'));
$input=$retry?json_decode(post('customData'),true,8):[];
$draft=$custom;
if($retry){
    foreach(['skills','links'] as $name)if(is_array($input[$name]??null))$draft[$name]=$input[$name];
    foreach(SLOTS as $key=>$_)$draft['icons'][$key]=post('slot_'.$key);
    foreach(STYLE_DEFAULTS as $key=>$_)$draft['colors'][$key]=post('brand_'.$key);
    foreach($draft as $key=>$v)if(is_bool($v))$draft[$key]=post($key)==='1';
    foreach(['effect','tempo'] as $k)$draft[$k]=post($k);
}
$fields=EXTRA;
foreach(GROUPS as $g)$fields+=$g;
function inputs(string $keys): void{
    global $fields,$data;
    echo '<div class="fields">';
    foreach(explode(' ',$keys) as $key){
        [$name,$default,$max]=$fields[$key];
        $fallback=['heroName'=>'name','badgeName'=>'name','badgeRole'=>'role','badgeCity'=>'place','aboutName'=>'name','aboutRole'=>'role'][$key]??null;
        $ph=$fallback?'Theo thông tin chung · '.$data[$fallback]:($key==='mapLink'?'Tự tìm theo địa điểm trên Google Maps':($key==='siteTitle'?'Tên hiển thị · Vai trò':($key==='copyright'?'Năm hiện tại và tên hiển thị':'')));
        $kind=in_array($key,['mapLink','navUrl'],true)?'url':($key==='email'?'email':'text');
        $large=$max>=160 && $kind==='text';
        $attrs=' name="'.$key.'" maxlength="'.$max.'" placeholder="'.esc($ph).'"'.($default!==''?' required':'');
        echo '<label'.($large?' class="wide"':'').'>'.$name;
        if($large)echo '<textarea rows="'.($max>400?5:2).'"'.$attrs.'>'.t($key).'</textarea>';
        else echo '<input type="'.$kind.'"'.$attrs.' value="'.t($key).'">';
        echo '</label>';
    }
    echo '</div>';
}
function filePicker(string $accept,string $name=''): void { ?>
    <span class="choose-file">
        <input type="file" accept="<?= esc($accept) ?>" <?= $name!==''?'name="'.esc($name).'"':'' ?>>
        <b aria-hidden="true">Chọn tệp</b><span aria-hidden="true">Chưa chọn tệp</span>
    </span>
<?php }
function images(string $keys): void{
    global $data;
    echo '<div class="previews">';
    foreach(explode(' ',$keys) as $key){
        $src=isset(ART[$key])?artwork($key):photo($key);
        $label=ART[$key][0]??IMAGES[$key];
        echo '<div><label><img src="'.$src.'" alt="">'.esc($label);
        filePicker('image/png,image/jpeg,image/webp',$key);
        echo '</label>';
        if(isset($data['images'][$key]))echo '<label><input type="checkbox" name="reset_'.$key.'" value="1"> Dùng ảnh mặc định</label>';
        echo '</div>';
    }
    echo '</div><small>PNG, JPEG, WebP · Tối đa 5 MB mỗi ảnh, trong giới hạn máy chủ '.esc(ini_get('upload_max_filesize')).'.</small>';
}
function checkOption(string $key,string $label): void {
    global $draft;
    echo '<label class="switch"><input type="checkbox" value="1" name="'.$key.'" '.($draft[$key]?'checked':'').'>'.$label.'</label>';
}
function selectOption(string $key,string $label,array $choices): void{
    global $draft;
    echo '<label>'.$label.'<select name="'.$key.'">';
    foreach($choices as $k=>$v)echo '<option value="'.$k.'" '.($draft[$key]===$k?'selected':'').'>'.$v.'</option>';
    echo '</select></label>';
}
function pageHead(string $key): void{
    global $pages;
    [$label,,$subtitle]=$pages[$key];
    echo '<section class="pane" data-page="'.$key.'"><div class="section-title"><h2>'.$label.'</h2><p>'.$subtitle.'</p></div>';
}
function pickIcon(string $key='',string $label='Chọn biểu tượng'): void{
    global $draft;
    $value=$key?($draft['icons'][$key]??''):'';
    $fallback=SLOTS[$key][1]??'';
    echo '<div class="icon-field"><input type="hidden" '.($key?'name="slot_'.$key.'"':'data-icon-value').' value="'.esc($value).'"><button type="button" data-pick="'.$fallback.'"><span></span>'.$label.glyph('caret-down').'</button></div>';
}
$lib=[];
foreach($custom['library'] as $id=>$label)$lib[]=['id'=>$id,'label'=>$label,'src'=>photo($id)];
?>
<aside class="rail">
    <div class="wordmark"><img src="/assets/logo.svg" alt=""> Quản trị</div>
    <div class="find"><?= glyph('magnifying-glass') ?><input type="search" placeholder="Tìm mục cần chỉnh" aria-label="Tìm mục cần chỉnh" id="find"></div>
    <div class="results" hidden></div>
    <div class="menu">
    <?php foreach($pages as $key=>[$label,$symbol]): ?>
        <?php if(isset(['site'=>1,'links'=>1,'inbox'=>1][$key])): ?><strong><?= ['site'=>'Trang cá nhân','links'=>'Tùy chỉnh','inbox'=>'Quản lý'][$key] ?></strong><?php endif ?>
        <a href="#<?= $key ?>" data-go="<?= $key ?>"><?= glyph($symbol) ?><?= $label ?><?php if($key==='projects'): ?><small id="project-total"><?= $total ?></small><?php endif ?></a>
    <?php endforeach ?>
    </div>
    <form method="post" class="logout"><?php hiddenFields('logout') ?><button><?= glyph('sign-out') ?>Đăng xuất</button></form>
</aside>
<button type="button" class="veil" aria-label="Đóng danh mục" hidden></button>
<div class="worktop">
    <button type="button" class="open-menu" aria-expanded="false"><?= glyph('rows') ?> Danh mục</button>
    <span class="crumb"><b><?= t('name') ?></b> / <?= strtoupper($publishedTheme) ?></span>
    <a href="/" class="view-site" target="_blank" rel="noopener">Xem trang <?= glyph('arrow-up-right') ?></a>
    <span id="dirty"></span>
    <div class="save"><button type="submit" class="pill dark" form="content"><?= glyph('floppy-disk') ?>Lưu thay đổi</button></div>
</div>
<div class="workspace">
    <?php if($error): ?><p class="warning" role="alert"><?= esc($error) ?> Nếu vừa tải tệp, hãy chọn lại tệp trước khi lưu.</p><?php endif ?>
    <?php if($notice): ?><p class="success" role="status"><?= esc($notice) ?></p><?php endif ?>
    <form id="content" method="post" enctype="multipart/form-data">
        <?php hiddenFields('save') ?>
        <input type="hidden" name="revision" value="<?= esc($retry?post('revision'):revision(currentData())) ?>">
        <input type="hidden" name="customData" value="<?= esc(json_encode(['skills'=>$draft['skills'],'links'=>$draft['links'],'library'=>$lib],JSON_UNESCAPED_UNICODE)) ?>">
        <?php pageHead('site') ?>
        <fieldset class="themes">
            <legend>Phiên bản công khai</legend>
            <p>Đang dùng <b><?= THEMES[$publishedTheme] ?></b>. Chọn ảnh rồi lưu để xuất bản. Nội dung trong các ô nhập sẽ hiện nguyên văn trên trang tiếng Anh.</p>
            <div class="choices">
            <?php foreach(THEMES as $id=>$title): ?>
                <div class="choice">
                    <label><input type="radio" required name="theme" value="<?= $id ?>" <?= (($retry && isset(THEMES[post('theme')]))?post('theme'):$publishedTheme)===$id?'checked':'' ?>><strong><?= $title ?></strong>
                    <img src="<?= asset('/admin/'.$id.'.webp') ?>" alt=""></label>
                    <a href="/?theme=<?= $id ?>" target="_blank" rel="noopener">Xem bản đã lưu <?= glyph('arrow-up-right') ?></a>
                </div>
            <?php endforeach ?>
            </div>
        </fieldset>
        <div class="box"><h3>Biểu trưng và ảnh chia sẻ</h3><?php inputs('siteTitle missingPage'); images('logo favicon shareImage') ?></div>
        <div class="box"><h3>Màu giao diện</h3><p>Ba màu nền dùng cho trang đầu, Về mình và Liên hệ của V2.</p>
            <div class="swatches">
            <?php foreach(['skyTop'=>'Đầu nền','skyBlue'=>'Giữa nền','skyLight'=>'Cuối nền','accent'=>'Điểm nhấn','ink'=>'Chữ đậm','orange'=>'Điểm nhấn V1','paper'=>'Nền V1'] as $name=>$label): ?>
                <label><?= $label ?><input type="color" name="brand_<?= $name ?>" data-default="<?= STYLE_DEFAULTS[$name] ?>" value="<?= esc($draft['colors'][$name]) ?>"></label>
            <?php endforeach ?>
            </div>
            <button class="light" type="button" id="reset-colors">Khôi phục bảng màu gốc</button>
        </div>
        </section>
        <?php pageHead('holidays'); require dirname(__DIR__).'/holidays/editor.php' ?>
        </section>
        <?php pageHead('home') ?>
        <div class="box"><h3>Thông tin chung · V1, V2 và V3</h3><p>Tên và vai trò dùng cho trang đầu, thẻ DEV và hồ sơ. Bạn có thể đặt tên riêng trong từng mục.</p>
            <?php inputs('name role place timezone hello intro'); checkOption('showClock','Hiện địa điểm và đồng hồ') ?>
        </div>
        <div class="box"><h3>Thanh điều hướng</h3><?php inputs('home about work contact navText navUrl'); checkOption('showNav','Hiện nút liên kết ngoài trên V2 và V3') ?></div>
        <div class="box"><h3>Cảnh mở đầu · V2</h3><?php inputs('heroName sticker heroAlt'); checkOption('showMouse','Hiện biểu tượng cuộn'); checkOption('showDesk','Hiện bàn làm việc'); checkOption('showClouds','Hiện mây nền'); checkOption('sound','Âm thanh V2 và nút bật âm thanh V3') ?>
            <p>Giữ khung nhân vật 3 × 2 trong suốt để máy tính khớp với video. <a href="/assets/bean.webp" download>Tải ảnh mẫu</a></p><?php images('bean desk clouds') ?>
        </div></section>
        <?php pageHead('pass') ?>
        <div class="box"><h3>Chuyển cảnh khi bấm thẻ</h3><p>Hiệu ứng áp dụng khi khách nhấn thẻ. Thiết bị bật giảm chuyển động sẽ mở hồ sơ trực tiếp.</p>
            <div class="fields"><?php selectOption('effect','Kiểu chuyển',['flip'=>'Quét sáng và lật thẻ','zoom'=>'Quét sáng và phóng to','none'=>'Mở trực tiếp']); selectOption('tempo','Tốc độ',['slow'=>'Chậm','normal'=>'Vừa','fast'=>'Nhanh']) ?></div>
            <?php checkOption('showBadge','Hiện thẻ trên trang chủ') ?>
        </div>
        <div class="box pass-editor"><div><h3>Nội dung thẻ</h3><p>Để trống tên, vai trò hoặc địa điểm để dùng thông tin chung.</p><?php inputs('pass edition badgeName badgeRole badgeCity strapText') ?></div>
            <div class="sample"><div class="preview-pass"><b data-sync="pass"></b><small data-sync="edition"></small><span data-sync="badgeRole"></span><img src="<?= artwork('passImage') ?>" alt=""><strong data-sync="badgeName"></strong><span data-sync="badgeCity"></span><i></i></div></div>
        </div>
        <div class="box"><h3>Ảnh thẻ</h3><p>Ảnh mặc định dùng chung với ảnh đại diện vuông V1. Nên chọn ảnh vuông, rõ mặt.</p><?php images('passImage') ?></div></section>
        <?php pageHead('projects');require __DIR__.'/projects.php' ?>
        <div class="box"><h3>Nhãn nút và màn hình máy tính</h3><?php inputs('featured action source demo preview tabCode prev next') ?></div>
        </section>
        <?php pageHead('clips') ?>
        <div class="box"><h3>Video chuyển cảnh</h3>
        <p>Dùng MP4 H.264, khung hình 1600 × 1100, giữ vị trí máy tính như bản mẫu. Đoạn mở nên dài 2 giây, đoạn gập khoảng 1,4 giây. Video phát không tiếng. Mỗi tệp tối đa 24 MB hoặc giới hạn máy chủ <?= esc(ini_get('upload_max_filesize')) ?>, tổng lần lưu <?= esc(ini_get('post_max_size')) ?>.</p>
        <div class="fields">
        <?php foreach(CLIPS as $key=>$title): ?>
            <div class="film-card">
                <video controls playsinline muted preload="metadata" src="<?= clipUrl($key) ?>"></video>
                <label><?= $title ?><?php filePicker('video/mp4,.mp4','clip_'.$key) ?></label>
                <a href="<?= asset('/studio/'.$key.'.mp4') ?>" download>Tải video mẫu</a>
                <?php if(isset($data['clips'][$key])): ?><label class="switch"><input type="checkbox" name="reset_clip_<?= $key ?>" value="1">Dùng video gốc</label><?php endif ?>
            </div>
        <?php endforeach ?>
        </div></div>
        <details open><summary>Ảnh khung máy tính</summary><p>Giữ đúng kích thước và vị trí màn hình trong ảnh gốc để khớp video. <a href="/studio/laptop.webp" download>Tải ảnh gốc</a></p><?php images('laptop') ?></details></section>
        <?php pageHead('about') ?>
        <div class="box"><h3>Lời giới thiệu</h3><p>Lời chào dùng chung với <a href="#home">Trang chủ</a>. <a href="/?theme=v2#about" target="_blank" rel="noopener">Xem hồ sơ đã lưu ↗</a></p>
        <?php inputs('aboutName aboutRole bio aboutBack');images('avatar cloudcoder') ?></div>
        <?php require __DIR__.'/about-editor.php' ?>
        <div class="box"><h3>Tiêu đề và địa điểm</h3><?php inputs('journeyLabel processLabel shelfLabel cityLabel mapLink');checkOption('showMap','Hiện thẻ địa điểm');checkOption('showBooks','Hiện góc đọc');images('danang') ?></div></section>
        <?php pageHead('music') ?>
        <div id="music-area"></div>
        <div class="box"><h3>Trình phát</h3><?php inputs('tracksLabel audioBlocked audioError');images('album') ?></div></section>
        <?php foreach(['skills'=>'công nghệ','links'=>'liên kết'] as $key=>$label):pageHead($key) ?>
        <div class="box" data-collection="<?= $key ?>">
            <?php if($key==='skills'):inputs('stackLabel'); ?><p>Chọn biểu tượng hoặc nhập chữ viết tắt. Bỏ chọn màu riêng để dùng màu tự động. Xóa hết để ẩn mục này.</p>
            <?php else: ?><p>Dùng HTTPS, mailto: hoặc tel: cho từng nút. Chỉnh liên kết trên thanh điều hướng trong <a href="#home">Trang chủ</a>.</p><?php endif ?>
            <div class="entries"></div>
            <button type="button" class="pill dark append">+ Thêm <?= $label ?></button>
            <template><div class="entry">
                <div class="tools"><button type="button" data-dir="-1">↑ Lên</button><button type="button" data-dir="1">↓ Xuống</button><button type="button" data-remove>Xóa</button></div>
                <div class="fields">
                    <label>Tên <?= $label ?><input data-prop="label" maxlength="60" required></label>
                    <div>Biểu tượng<?php pickIcon() ?></div>
                    <?php if($key==='links'): ?>
                        <label>Đường dẫn<input data-prop="url" type="url" maxlength="1200" required placeholder="https://…"></label>
                        <label class="switch"><input type="checkbox" data-prop="visible"> Hiển thị công khai</label>
                    <?php else: ?>
                        <label>Chữ thay cho biểu tượng<input data-prop="letters" maxlength="6" placeholder="VD · JS"></label>
                        <div class="tint"><label class="switch"><input type="checkbox"> Màu riêng</label><input aria-label="Màu nền" type="color" value="#1659ee" data-prop="color"></div>
                    <?php endif ?>
                </div>
            </div></template>
        </div></section>
        <?php endforeach;pageHead('contact') ?>
        <div class="box"><h3>Liên hệ chung</h3><p>Email này hiển thị công khai và nhận thông báo khi có tin mới. Thêm nút liên hệ trong <a href="#links">Mạng xã hội</a>.</p><?php inputs('invite email copyLabel copied') ?></div>
        <div class="box"><h3>Biểu mẫu V2 và V3</h3><?php inputs('writeLabel sendLabel personLabel personHint addressLabel addressHint bodyLabel emailHint') ?></div>
        <details><summary>Thông báo khi gửi</summary><?php inputs('sending sent failed incomplete') ?></details>
        <div class="box"><?php images('call');inputs('callAlt') ?></div></section>
        <?php pageHead('icons') ?>
        <div class="box"><h3>Biểu tượng của bạn</h3><p>Tải ảnh vuông nền trong suốt. Sau đó bấm “Chọn biểu tượng” trong <a href="#skills">Công nghệ</a>, <a href="#links">Mạng xã hội</a>, <a href="#projects">Dự án</a> hoặc ở bên dưới.</p>
            <div class="uploads"></div><button type="button" class="pill dark" id="add-icon">+ Tải biểu tượng lên</button>
        </div>
        <div class="box"><h3>Biểu tượng trên trang</h3><p>Bấm vào từng mục để chọn icon. Mũi tên dùng chung sẽ đổi ở mọi vị trí dùng mũi tên đó.</p>
            <div class="slot-grid"><?php foreach(SLOTS as $key=>[$label])pickIcon($key,$label) ?></div>
        </div></section>
        <?php pageHead('v3') ?>
        <div class="box"><h3>Cảnh mở đầu</h3><?php inputs('heroFirst heroSecond terminalGreeting talk') ?>
            <p>Sửa tên và giới thiệu ngắn ở <a href="#home">Trang chủ</a>. Câu chuyện dưới ảnh dùng chung với <a href="#v1">Chân dung · V1</a>.</p>
        </div>
        <div class="box"><h3>Nhân vật</h3><p>Dùng ảnh vuông PNG hoặc WebP nền trong suốt, nhân vật chạm cạnh dưới. Mắt chỉ nhìn theo chuột khi dùng ảnh chính mặc định.</p>
            <?php images('mascot coder') ?>
        </div></section>
        <?php pageHead('v1') ?>
        <div class="box"><?php inputs('tagline schoolLabel school major back caption copyright portraitAlt coffeeAlt') ?></div>
        <div class="box"><h3>Ảnh gốc dùng chung</h3><p>Ảnh chân dung cũng là ảnh đại diện trong phần Về mình mặc định. Ảnh vuông được dùng cho thẻ DEV, bìa nhạc và khi chia sẻ nếu chưa chọn ảnh riêng.</p><?php images('portrait coffee') ?></div></section>
        <?php pageHead('legal') ?>
        <div class="box"><?php inputs('privacy privacyText privacyForm terms termsText') ?></div></section>
    </form>
    <?php pageHead('inbox');require __DIR__.'/inbox.php' ?>
    </section>
    <?php pageHead('account') ?>
    <form method="post" class="box"><?php hiddenFields('change') ?>
        <label>Mật khẩu hiện tại<input type="password" autocomplete="current-password" name="password" required></label>
        <?php passwordFields() ?><button class="pill dark">Cập nhật mật khẩu</button>
    </form></section>
</div>
<dialog id="icon-dialog" aria-labelledby="picker-title" data-src="<?= asset('/assets/library.svg') ?>" data-set="<?= ICON_SET ?>">
    <div class="row"><h3 id="picker-title">Chọn biểu tượng</h3><button type="button" aria-label="Đóng" class="dismiss"><?= glyph('x') ?></button></div>
    <input type="search" placeholder="Tìm biểu tượng · Facebook, React, email…" aria-label="Tìm biểu tượng" autofocus>
    <div class="picker-tools"><button type="button" class="light" id="default-icon">Mặc định</button><button type="button" class="light" id="pick-upload">+ Tải biểu tượng lên</button></div>
    <div class="icon-filters" role="group" aria-label="Nhóm biểu tượng">
        <?php foreach(['all'=>'Tất cả','social'=>'Mạng xã hội','tech'=>'Công nghệ','ui'=>'Giao diện','mine'=>'Đã tải lên'] as $id=>$label): ?>
            <button type="button" data-category="<?= $id ?>"><?= $label ?></button>
        <?php endforeach ?>
    </div>
    <div class="icon-options"></div>
</dialog>
