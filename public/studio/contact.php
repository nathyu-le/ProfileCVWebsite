<?php if(!defined('STATE')) exit; ?>
<section id="contact" aria-labelledby="contact-title" hidden inert>
    <div class="contact-inner">
        <div class="greeting">
            <h2 id="contact-title" tabindex="-1"><?= t('invite') ?></h2>
            <div class="caller">
                <img src="<?= photo('call') ?>" alt="<?= t('name') ?> cầm điện thoại, chỉ về phía biểu mẫu">
                <svg class="ring" viewBox="0 0 64 64" aria-hidden="true"><path d="M50 24 39 4M34 34 7 18M30 51 5 55" stroke="currentColor" fill="none" stroke-width="7" stroke-linecap="round"/></svg>
            </div>
        </div>
        <div class="stationery">
            <form class="compose" action="/message.php" method="post">
                <svg class="plane" viewBox="0 0 96 96" aria-hidden="true">
                    <path fill="#ffe574" stroke="#12295e" stroke-linejoin="round" stroke-width="3.5" d="M5 36 90 8 63 88 42 58 23 73 26 49Z"/>
                    <path fill="#ffa933" stroke="#12295e" stroke-linejoin="round" stroke-width="3" d="M23 73 26 49 90 8 38 55Z"/>
                    <path fill="#fb861e" stroke="#12295e" stroke-linejoin="round" stroke-width="3" d="M23 73 38 55 44 59Z"/>
                </svg>
                <h3><?= t('writeLabel') ?></h3>
                <div class="pair">
                    <label>Họ và tên<input name="name" autocomplete="name" placeholder="Tên của bạn" maxlength="90" required></label>
                    <label>Email<input name="email" autocomplete="email" placeholder="ban@email.com" type="email" maxlength="200" required></label>
                </div>
                <label>Tin nhắn<textarea name="message" rows="4" placeholder="<?= t('emailHint') ?>" maxlength="3000" required></textarea></label>
                <input class="bot" name="company_url" autocomplete="off" tabindex="-1" aria-hidden="true">
                <button class="send" type="submit"><?= t('sendLabel') ?><?= icon('arrow-up-right') ?></button>
                <p role="status"></p>
            </form>
            <div class="reach">
                <a href="mailto:<?= t('email') ?>" class="to-mail"><?= icon('envelope-simple') ?><span><?= t('email') ?></span></a>
                <button class="copy" aria-label="Sao chép email" title="Sao chép email"><?= icon('copy') ?></button>
                <a href="<?= t('github') ?>" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub"><?= icon('github-logo') ?></a>
                <a href="<?= t('instagram') ?>" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram"><?= icon('instagram-logo') ?></a>
            </div>
        </div>
    </div>
    <div class="contact-base">
        <button class="return"><?= icon('arrow-left') ?> <span><?= t($total?'work':'home') ?></span></button>
        <?php foreach(['privacy','terms'] as $key): ?><button data-open="<?= $key ?>"><?= t($key) ?></button><?php endforeach ?>
    </div>
</section>
<?php foreach(['privacy','terms'] as $key): ?>
<dialog id="<?= $key ?>" aria-label="<?= t($key) ?>">
    <form method="dialog"><button aria-label="Đóng"><?= icon('x') ?></button></form>
    <h2><?= t($key) ?></h2><p><?= t($key.'Text') ?></p>
    <?php if($key==='privacy'): ?><p>Khi bạn gửi lời nhắn, trang lưu tên, địa chỉ email và nội dung trong hộp thư riêng, đồng thời gửi thông báo qua email. Hộp thư giữ tối đa 500 tin gần nhất. Trang dùng mã băm từ địa chỉ mạng để giới hạn thư rác.</p><?php endif ?>
</dialog>
<?php endforeach ?>
