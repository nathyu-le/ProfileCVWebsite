<?php
require __DIR__.'/content.php';
$preview=$_GET['theme']??null;
if (!is_string($preview) || !isset(THEMES[$preview])) $preview=null;
require __DIR__.'/holidays/season.php';
if ($preview || isset($_GET['holiday'])) header('X-Robots-Tag: noindex, nofollow');
if (($preview??$publishedTheme)==='v3') {
    require __DIR__.'/creative/page.php';
    exit;
}
if (($preview??$publishedTheme)==='v2' && is_file(__DIR__.'/studio/type.css')) {
    require __DIR__.'/studio/scene.php';
    exit;
}
function socials(): void { ?>
<div class="socials">
    <?php networks('circle') ?>
    <a class="circle" aria-label="Email" href="mailto:<?= t('email') ?>"><?= icon('mail') ?></a>
</div>
<?php } ?>
<!doctype html>
<html lang="en" style="<?= themeVars() ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $data['siteTitle']!==''?t('siteTitle'):t('name').' · '.t('role') ?></title>
<meta name="description" content="<?= t('hello').' '.t('intro') ?>">
<meta name="theme-color" content="#f5f4ef">
<meta property="og:title" content="<?= $data['siteTitle']!==''?t('siteTitle'):t('name').' · '.t('role') ?>">
<meta property="og:description" content="<?= t('intro') ?>">
<meta property="og:image" content="https://nhatbean.cv<?= artwork('shareImage') ?>">
<meta property="og:type" content="website">
<link rel="canonical" href="https://nhatbean.cv/">
<link rel="icon" href="<?= artwork('favicon') ?>">
<link rel="preload" href="/assets/anton-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('/assets/site.css') ?>">
<script defer src="/assets/gsap.min.js"></script>
<script defer src="/assets/ScrollTrigger.min.js"></script>
<script defer src="<?= asset('/assets/site.js') ?>"></script>
</head>
<body>
<a class="skip" href="#work">Skip to projects</a>
<header>
    <a href="#home" aria-label="<?= t('name') ?>"><img class="logo" src="<?= artwork('logo') ?>" alt=""></a>
    <nav aria-label="Main navigation">
        <?php foreach(['home','work','about'] as $key): ?>
        <a href="#<?= $key ?>" <?= $key==='home'?'aria-current="location"':'' ?>><?= t($key) ?></a>
        <?php endforeach ?>
    </nav>
    <a class="pill dark" href="#contact"><?= t('contact') ?><?= icon('arrow-up-right') ?></a>
</header>
<main>
<section id="home" class="hero">
    <h1 aria-label="<?= t('name') ?>"><svg viewBox="0 0 1400 300" aria-hidden="true"><text x="0" y="268" textLength="1400" lengthAdjust="spacingAndGlyphs"><?= t('name') ?></text></svg></h1>
    <div class="portrait"><img fetchpriority="high" src="<?= photo('portrait') ?>" alt="<?= t('portraitAlt') ?>"></div>
    <div class="signature">
        <div><?= t('role') ?></div>
        <svg viewBox="0 0 400 40" aria-hidden="true">
            <path d="M6 26 Q132 -2 388 15 Q402 16 383 18 Q235 18 140 32" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
        </svg>
    </div>
    <div class="intro">
        <svg class="spark" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 0v40M0 20h40M6 6l28 28M6 34 34 6" stroke="currentColor" stroke-width="6"/></svg>
        <h2 class="heading-5"><?= t('hello') ?></h2>
        <p><?= t('intro') ?></p>
        <a class="pill outline" href="<?= $total?'#work':'#contact' ?>"><?= t($total?'action':'contact') ?><?= icon('arrow-down') ?></a>
    </div>
    <div class="print-wrap">
        <button class="print" data-modal="avatar" aria-label="View photo <?= t('caption') ?>">
            <img src="<?= photo('coffee') ?>" alt="<?= t('coffeeAlt') ?>">
            <span><?= t('caption') ?></span>
        </button>
        <svg class="scribble" viewBox="0 0 126 95" fill="none" aria-hidden="true">
            <path d="M121 11C121 59 55 75 57 43C59 20 110 36 73 69Q49 90 7 75M27 62Q17 69 5 74Q13 84 23 90" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    <div class="base">
        <?php socials() ?>
        <div class="location" <?= $custom['showClock']?'':'hidden' ?>><span class="dot"></span><?= t('place') ?><time data-zone="<?= t('timezone') ?>"></time></div>
    </div>
</section>
<section id="work" class="projects">
    <div class="wrap">
        <div class="row reveal">
            <h2 class="heading-2"><?= t('featured') ?></h2>
            <div class="controls" <?= $total<2?'hidden':'' ?>>
                <button class="circle prev" aria-label="Previous project"><?= icon('prev') ?></button>
                <button class="circle next" aria-label="Next project"><?= icon('next') ?></button>
            </div>
        </div>
        <div class="showcase" tabindex="0" role="region" aria-label="<?= t('work') ?>" aria-live="polite">
        <?php foreach($projects as $pos=>$project): $i=$pos+1; $mode=$project['mode']; ?>
            <article <?= $i!==1?'hidden':'' ?>>
                <div class="screen">
                    <img loading="lazy" src="<?= cover($project['id']) ?>" alt="Preview of <?= esc($project['title']) ?>">
                    <div class="screen-title" <?= ($project['plain']??'')==='yes'?'hidden':'' ?>><?= esc($project['title']) ?></div>
                </div>
                <div class="project-info">
                    <span class="count"><?= projectNumber($i) ?> <span>/ <?= projectNumber($total) ?></span></span>
                    <h3><?= esc($project['title']) ?></h3>
                    <b><?= esc($project['tech']) ?></b>
                    <p><?= esc($project['description']) ?></p>
                    <a class="pill" href="<?= esc($project[$mode]) ?>" target="_blank" rel="noopener"><?= t($mode) ?><?= icon('arrow-up-right') ?></a>
                </div>
            </article>
        <?php endforeach ?>
        <?php if(!$total): ?><a class="pill" href="#contact"><?= t('contact') ?></a><?php endif ?>
        </div>
    </div>
</section>
<section id="about" class="wrap">
    <h2 class="eyebrow"><?= t('about') ?></h2>
    <p class="heading-2 words"><?= t('tagline') ?></p>
    <div class="bento">
        <article class="tile story reveal">
            <img src="<?= photo('coffee') ?>" alt="<?= t('coffeeAlt') ?>" loading="lazy">
            <p><?= t('bio') ?></p>
        </article>
        <article class="tile reveal" <?= $custom['skills']?'':'hidden' ?>>
            <h3><?= icon('stack').t('stackLabel') ?></h3>
            <div class="tags"><?php foreach($custom['skills'] as $item): ?><span><?= $item['icon']?glyph($item['icon']):esc($item['letters']) ?> <?= esc($item['label']) ?></span><?php endforeach ?></div>
        </article>
        <article class="tile school reveal">
            <h3><?= icon('school').t('schoolLabel') ?></h3>
            <strong><?= t('school') ?></strong>
            <p><?= t('major') ?></p>
        </article>
    </div>
</section>
</main>
<footer id="contact">
    <div class="wrap">
        <div class="eyebrow"><?= t('contact') ?></div>
        <h2 class="heading-2 reveal"><?= t('invite') ?></h2>
        <div class="mail">
            <a href="mailto:<?= t('email') ?>"><?= t('email') ?><?= icon('arrow-up-right') ?></a>
            <button class="circle" id="copy" aria-label="<?= t('copyLabel') ?>" data-copied="<?= t('copied') ?>"><?= icon('copy') ?></button>
            <span role="status"></span>
        </div>
        <div class="row"><?php socials() ?><a class="pill outline" href="#home"><?= t('back') ?><?= icon('arrow-up') ?></a></div>
        <div class="legal">
            <span><?= $data['copyright']!==''?t('copyright'):'© '.date('Y').' '.t('name') ?></span>
            <?php foreach(['privacy','terms'] as $key): ?><button data-modal="<?= $key ?>"><?= t($key) ?></button><?php endforeach ?>
        </div>
    </div>
</footer>
<?php foreach(['avatar','terms','privacy'] as $key): ?>
<dialog id="<?= $key ?>" aria-label="<?= t($key==='avatar'?'caption':$key) ?>">
    <form method="dialog"><button class="circle" aria-label="Close"><?= icon('x') ?></button></form>
    <?php if($key==='avatar'): ?>
        <img src="<?= photo('coffee') ?>" alt="<?= t('coffeeAlt') ?>"><span><?= t('caption') ?></span>
    <?php else: ?>
        <h2><?= t($key) ?></h2><p><?= t($key.'Text') ?></p>
    <?php endif ?>
</dialog>
<?php endforeach ?>
<?php holidayLayer('v1') ?>
</body></html>
