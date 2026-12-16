<?php
if(!defined('STATE') || empty($logged))exit;
$lists=array_intersect_key($profile,ABOUT_LISTS);
$songs=array_column($profile['tracks'],null,'id');
if($error && post('operation')==='save' && hash_equals($csrf,post('csrf'))){
    $submitted=json_decode(post('aboutPayload'),true,8);
    foreach(ABOUT_LISTS as $key=>$_){
        if(isset($submitted[$key]) && is_array($submitted[$key]) && array_is_list($submitted[$key])){
            $lists[$key]=array_values(array_filter($submitted[$key],'is_array'));
        }
    }
    $profile['autoplay']=post('playOnOpen')==='1';
    $profile['interval']=(int)post('cycleSeconds');
}
?>
<details id="about-settings" <?= $error?'open':'' ?>>
    <summary>Về mình · Chuyển động và nhạc V2</summary>
    <p><a href="/?theme=v2#about" target="_blank" rel="noopener">Xem hồ sơ đã lưu ↗</a> · Chỉnh lời chào ở Trang chủ, tiểu sử và công nghệ ở Về mình, ảnh minh họa ở Hình ảnh.</p>
    <div class="fields">
        <label>Tự chuyển sau (giây)<input type="number" name="cycleSeconds" min="3" max="60" value="<?= $profile['interval'] ?>" required></label>
        <label class="autoplay"><input type="checkbox" name="playOnOpen" value="1" <?= $profile['autoplay']?'checked':'' ?>> Tự phát nhạc khi mở Về mình</label>
    </div>
    <p>Các mục chạy theo thứ tự từ trên xuống. Xóa hết các dòng trong một nhóm để ẩn nhóm đó.</p>
    <input type="hidden" name="aboutPayload" value="<?= esc(json_encode($lists,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) ?>">
    <?php foreach(ABOUT_LISTS as $key=>[$title,$addText,$schema]): ?>
    <details class="about-list" data-section="<?= $key ?>">
        <summary><?= $title ?> <span class="number"></span></summary>
        <?php if($key==='tracks'): ?>
        <p>Chọn nhạc có sẵn, dán link video YouTube hoặc tải MP3 bạn được phép sử dụng. Tệp đã lưu sẽ phát công khai. Mỗi MP3 tối đa 24 MB và chịu giới hạn hosting <?= esc(ini_get('upload_max_filesize')) ?> mỗi tệp, <?= esc(ini_get('post_max_size')) ?> mỗi lần lưu. Khi đổi nguồn hoặc xóa bài rồi lưu, tệp cũ sẽ được gỡ.</p>
        <div id="saved-songs" data-files="<?= esc(json_encode(array_column($songs,'file','id'))) ?>"></div>
        <?php endif ?>
        <div class="entries"></div>
        <template>
            <div class="entry">
                <div class="tools">
                    <button type="button" data-dir="-1">↑ Lên</button><button type="button" data-dir="1">↓ Xuống</button>
                    <button type="button" data-remove>Xóa</button>
                </div>
                <div class="fields">
                <?php foreach($schema as $keyName=>[$label,$max]): ?>
                    <label><?= $label ?>
                        <?php if($max===210): ?><textarea data-value="<?= $keyName ?>" rows="3" maxlength="<?= $max ?>"></textarea>
                        <?php else: ?><input data-value="<?= $keyName ?>" type="<?= $keyName==='url'?'url':'text' ?>" maxlength="<?= $max ?>" <?= $keyName==='title'?'required':'' ?>><?php endif ?>
                    </label>
                <?php endforeach ?>
                <?php if($key==='tracks'): ?>
                    <label>Nguồn nhạc<select data-value="type"><option value="studio">Bản nhạc có sẵn</option><option value="youtube">YouTube</option><option value="mp3">Tệp MP3</option></select></label>
                    <label data-for="youtube">Link video YouTube<input data-value="url" type="url" maxlength="1024" placeholder="https://youtu.be/…"></label>
                    <label data-for="mp3">Chọn tệp MP3<input type="file" accept=".mp3,audio/mpeg"><audio controls preload="none" hidden></audio></label>
                <?php endif ?>
                </div>
            </div>
        </template>
        <button type="button" class="pill dark new-entry">+ <?= $addText ?></button>
    </details>
    <?php endforeach ?>
</details>
