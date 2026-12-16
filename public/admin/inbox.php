<?php
if(!defined('STATE') || empty($logged)) exit;
$box=STATE.'/inbox.json';
$messages=is_file($box)?json_decode(file_get_contents($box),true):[];
?>
<details id="inbox" open>
    <summary>Hộp thư liên hệ (<?= count($messages) ?>)</summary>
    <p>Giữ tối đa 500 tin gần nhất. Thư thông báo được chuyển đến <?= t('email') ?>. Trạng thái gửi chỉ xác nhận máy chủ đã nhận yêu cầu gửi email.</p>
    <?php foreach(array_reverse($messages) as $note): ?>
        <article class="letter">
            <b><?= esc($note['name']) ?></b> · <a href="mailto:<?= esc($note['email']) ?>"><?= esc($note['email']) ?></a>
            <small><?= (new DateTimeImmutable('@'.$note['time']))->setTimezone(new DateTimeZone(in_array($data['timezone'],timezone_identifiers_list(),true)?$data['timezone']:'Asia/Ho_Chi_Minh'))->format('d/m/Y H:i') ?> · <?= $note['mail']?'Đã chuyển tới máy chủ email':'Đã lưu tại đây, chưa xác nhận gửi email' ?></small>
            <p><?= nl2br(esc($note['message'])) ?></p>
        </article>
    <?php endforeach ?>
</details>
