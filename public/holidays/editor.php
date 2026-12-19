<?php
if(!defined('STATE') || empty($logged))exit;
$packs=$data['holidays']??[];
$art=[];
foreach($packs as $pack)foreach(HOLIDAY_SLOTS as $slot=>$_){
    $key=$pack['id'].'_'.$slot;
    if(isset($data['images'][$key]))$art[$key]=photo($key);
}
$previous=$retry?json_decode(post('holidayData'),true,6):null;
if(is_array($previous) && array_is_list($previous) && count($previous)<=HOLIDAY_LIMIT)$packs=$previous;
?>
<div id="festivals" data-limit="<?= HOLIDAY_LIMIT ?>" data-presets="<?= esc(json_encode(HOLIDAY_PRESETS)) ?>" data-art="<?= esc(json_encode($art)) ?>">
    <input type="hidden" name="holidayData" value="<?= esc(json_encode($packs)) ?>">
    <div class="box">
        <h3>Thêm bộ trang trí</h3>
        <p>Chọn một mẫu để chỉnh thử. Bộ mới mặc định tắt, chỉ xuất hiện trên trang khi bạn bật và lưu.</p>
        <div class="fest-options">
        <?php foreach(['noel'=>'❄','tet'=>'✿','party'=>'✦','custom'=>'+'] as $key=>$symbol): ?>
            <button type="button" data-new-fest="<?= $key ?>"><span aria-hidden="true"><?= $symbol ?></span><?= HOLIDAY_PRESETS[$key]['name'] ?></button>
        <?php endforeach ?>
        </div>
        <div class="fest-tabs" aria-label="Các bộ đã tạo"></div>
        <div class="fest-scene">
            <strong><?= t('name') ?></strong><span>Portfolio &nbsp; / &nbsp; <?= t('role') ?></span>
            <canvas id="fest-preview" aria-hidden="true"></canvas>
        </div>
        <div class="fest-caption">
            <small id="fest-state" role="status"></small>
            <button type="button" data-background class="light">Đổi nền thử</button>
        </div>
    </div>
    <div id="fest-list"></div>
    <template id="fest-card">
        <div class="box fest-card">
            <div class="fest-caption">
                <label class="switch"><input type="checkbox" data-f="enabled">Bật bộ này</label>
                <button type="button" class="light" data-delete>Xoá bộ</button>
            </div>
            <div class="fields">
                <label class="wide">Tên bộ trang trí<input data-f="name" maxlength="60" required></label>
                <label>Từ ngày<input type="date" data-f="from" max="9999-12-31"></label>
                <label>Đến hết ngày<input type="date" data-f="to" max="9999-12-31"></label>
            </div>
            <p>Để trống hai ngày để hiện liên tục. Tính theo múi giờ trong Trang chủ. Mỗi ngày chỉ bật một bộ.</p>
            <div class="fields">
                <?php foreach(['particle'=>['Hạt rơi',HOLIDAY_PARTICLES],'trim'=>['Hai góc trên',HOLIDAY_TRIMS]] as $field=>[$title,$choices]): ?>
                <label><?= $title ?><select data-f="<?= $field ?>">
                    <?php foreach($choices as $value=>$label): ?><option value="<?= $value ?>"><?= $label ?></option><?php endforeach ?>
                </select></label>
                <?php endforeach ?>
                <label class="switch"><input type="checkbox" data-f="lights">Dây đèn nhấp nháy</label>
                <?php foreach(['size'=>'Kích thước','density'=>'Mật độ hạt','wind'=>'Sức gió'] as $key=>$label): ?>
                <label><?= $label ?><output></output><input type="range" data-f="<?= $key ?>" min="<?= $key==='size'?50:0 ?>" max="<?= $key==='size'?150:100 ?>"></label>
                <?php endforeach ?>
            </div>
            <h3>Ảnh riêng</h3>
            <p>Ảnh tải lên thay mẫu ở đúng vị trí đó. Để chỉ dùng ảnh riêng, chọn “Không trang trí” hoặc “Không rơi” cho phần còn lại.</p>
            <div class="previews">
                <?php foreach(HOLIDAY_SLOTS as $slot=>$label): ?>
                <div data-slot="<?= $slot ?>">
                    <label><img alt="" hidden><?= $label ?><?php filePicker('image/png,image/jpeg,image/webp') ?></label>
                    <input type="hidden" value="0">
                    <button type="button" class="light" hidden>Gỡ ảnh</button>
                </div>
                <?php endforeach ?>
            </div>
            <small>Ưu tiên PNG hoặc WebP nền trong suốt. Tối đa 5 MB mỗi ảnh, trong giới hạn máy chủ <?= esc(ini_get('upload_max_filesize')) ?>. Dùng ảnh nhỏ cho hạt rơi.</small>
        </div>
    </template>
</div>
