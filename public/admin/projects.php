<?php
if (!defined('STATE')) exit;
$payload=json_encode($projects,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
if($error && post('operation')==='save' && hash_equals($csrf,post('csrf')) && is_array(json_decode(post('projectList'),true)))
    $payload=post('projectList');
?>
<section class="manager">
    <div class="row"><h2>Dự án <span id="quantity"></span></h2><button type="button" id="add" class="pill dark">+ Thêm dự án</button></div>
    <p>Chọn nút hiển thị cho từng dự án. Chỉ đường dẫn đã chọn được công khai. Thứ tự ở đây là thứ tự trên cả V1, V2 và V3.</p>
    <input type="hidden" id="list-data" name="projectList" value="<?= esc($payload) ?>">
    <input type="hidden" name="uploadCount" value="0">
    <div id="project-list" data-covers="<?= esc(json_encode(array_map(fn($p)=>cover($p['id']),array_column($projects,null,'id')))) ?>"></div>
    <template id="project-card">
        <details class="project">
            <summary><span class="number"></span> <span class="project-name"></span><span class="kind"></span></summary>
            <div class="tools"><button type="button" data-move="-1">↑ Lên</button><button type="button" data-move="1">↓ Xuống</button><button type="button" data-remove>Xóa dự án</button></div>
            <div class="fields">
                <label>Tên dự án<input data-key="title" required maxlength="60"></label>
                <label>Công nghệ<input data-key="tech" maxlength="90" placeholder="PHP · MySQL"></label>
                <label>Chữ trên màn hình máy tính<input data-key="cta" maxlength="90"></label>
                <label>Nút hiển thị<select data-key="mode"><option value="demo">Xem bản chạy thử</option><option value="source">Xem mã nguồn</option></select></label>
                <label>Liên kết chạy thử<input data-key="demo" type="url" pattern="https://.+" maxlength="1000" placeholder="https://…"></label>
                <label>Liên kết mã nguồn<input data-key="source" type="url" pattern="https://.+" maxlength="1000" placeholder="https://github.com/…"></label>
                <label>Kiểu hiển thị bìa<select data-key="plain"><option value="no">Ảnh có chữ và biểu tượng</option><option value="yes">Chỉ ảnh gốc</option></select></label>
                <div>Biểu tượng cạnh tên trên máy tính<?php pickIcon() ?></div>
                <label>Mô tả<textarea data-key="description" rows="5" maxlength="400"></textarea></label>
                <div class="previews"><div><label><img alt="">Bìa dự án<?php filePicker('image/png,image/jpeg,image/webp') ?></label>
                <label><input type="checkbox" value="1"> Khôi phục bìa mặc định</label></div></div>
            </div>
        </details>
    </template>
    <noscript>Bật JavaScript để chỉnh danh sách dự án.</noscript>
</section>
