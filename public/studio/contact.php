<?php if(!defined('STATE')) exit; ?>
<section id="contact" aria-labelledby="contact-title" hidden inert>
    <div class="contact-inner">
        <div class="greeting">
            <h2 id="contact-title" tabindex="-1"><?= t('invite') ?></h2>
            <div class="caller">
                <img src="<?= photo('call') ?>" alt="<?= t('name') ?> <?= t('callAlt') ?>">
                <svg class="ring" viewBox="0 0 64 64" aria-hidden="true"><path d="M50 24 39 4M34 34 7 18M30 51 5 55" stroke="currentColor" fill="none" stroke-width="7" stroke-linecap="round"/></svg>
            </div>
        </div>
        <div class="stationery">
            <form class="compose" data-incomplete="<?= t('incomplete') ?>" data-sending="<?= t('sending') ?>" data-failed="<?= t('failed') ?>" action="/message.php" method="post">
                <svg class="plane" viewBox="0 0 96 96" aria-hidden="true">
                    <path fill="#ffe574" stroke="#12295e" stroke-linejoin="round" stroke-width="3.5" d="M5 36 90 8 63 88 42 58 23 73 26 49Z"/>
                    <path fill="#ffa933" stroke="#12295e" stroke-linejoin="round" stroke-width="3" d="M23 73 26 49 90 8 38 55Z"/>
                    <path fill="#fb861e" stroke="#12295e" stroke-linejoin="round" stroke-width="3" d="M23 73 38 55 44 59Z"/>
                </svg>
                <h3><?= t('writeLabel') ?></h3>
                <div class="pair">
                    <label><?= t('personLabel') ?><input name="name" autocomplete="name" placeholder="<?= t('personHint') ?>" maxlength="90" required></label>
                    <label><?= t('addressLabel') ?><input name="email" autocomplete="email" placeholder="<?= t('addressHint') ?>" type="email" maxlength="200" required></label>
                </div>
                <label><?= t('bodyLabel') ?><textarea name="message" rows="4" placeholder="<?= t('emailHint') ?>" maxlength="3000" required></textarea></label>
                <input class="bot" name="company_url" autocomplete="off" tabindex="-1" aria-hidden="true">
                <button class="send" type="submit"><?= t('sendLabel') ?><?= icon('send') ?></button>
                <p role="status"></p>
            </form>
            <div class="reach">
                <a href="mailto:<?= t('email') ?>" class="to-mail"><?= icon('mail') ?><span><?= t('email') ?></span></a>
                <button class="copy" data-copied="<?= t('copied') ?>" aria-label="<?= t('copyLabel') ?>" title="<?= t('copyLabel') ?>"><span><?= icon('copy') ?></span><span hidden><?= icon('check') ?></span></button>
                <?php networks() ?>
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
    <form method="dialog"><button aria-label="Close"><?= icon('x') ?></button></form>
    <h2><?= t($key) ?></h2><p><?= t($key.'Text') ?></p>
    <?php if($key==='privacy'): ?><p><?= t('privacyForm') ?></p><?php endif ?>
</dialog>
<?php endforeach ?>
