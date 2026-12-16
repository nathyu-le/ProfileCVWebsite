<?php
if (!defined('STATE')) {http_response_code(404);exit;}
$media=require __DIR__.'/media.php';
$personal=!empty($data['personalHero']);
header("Content-Security-Policy: default-src 'self'; img-src 'self' https://images.higgs.ai https://d8j0ntlcm91z4.cloudfront.net; media-src 'self' https://d8j0ntlcm91z4.cloudfront.net; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'; object-src 'none'");
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <title><?= t('name').' · '.t('role') ?></title>
    <meta name="description" content="<?= t('hello').' '.t('intro') ?>">
    <meta name="theme-color" content="#083624">
    <meta property="og:title" content="<?= t('name').' · '.t('role') ?>">
    <meta property="og:description" content="<?= t('intro') ?>">
    <meta property="og:image" content="https://nhatbean.cv<?= photo('coffee') ?>">
    <meta property="og:type" content="website">
    <link rel="canonical" href="https://nhatbean.cv/">
    <link rel="icon" href="/assets/logo.svg">
    <link rel="preconnect" href="https://images.higgs.ai">
    <link rel="preconnect" href="https://d8j0ntlcm91z4.cloudfront.net">
    <link rel="preload" as="font" type="font/woff2" href="/studio/inter-tight-latin-wght-normal.woff2" crossorigin>
    <link rel="stylesheet" href="/studio/type.css">
    <link rel="stylesheet" href="<?= asset('/studio/studio.css') ?>">
    <script defer src="/assets/gsap.min.js"></script>
    <script defer src="<?= asset('/studio/studio.js') ?>"></script>
</head>
<body<?= $personal?' class="no-scene"':'' ?>>
<nav aria-label="Điều hướng">
    <button class="logo" data-back aria-label="<?= t('home') ?>"><img src="/assets/logo.svg" alt=""></button>
    <button class="tag about" data-open="profile"><?= t('about') ?></button>
    <button class="tag projects" data-enter><?= t('work') ?> <sup>03</sup></button>
    <button class="word-logo" data-back><?= t('name') ?></button>
    <a class="tag github" href="<?= t('github') ?>" target="_blank" rel="noopener">GitHub <?= icon('arrow-up-right') ?></a>
    <button class="tag contact" data-open="contact"><?= t('contact') ?> <?= icon('arrow-up-right') ?></button>
</nav>
<main>
    <div class="studio-light"></div>
    <div class="camera">
        <img class="plate" <?= $personal?'':'src="'.esc($media['plate']).'"' ?> fetchpriority="high" alt="<?= t('heroAlt') ?>">
        <h1 aria-label="<?= t('name') ?>">
            <svg viewBox="0 0 1440 260" preserveAspectRatio="none" aria-hidden="true">
                <defs><linearGradient id="ink" x2="0" y2="1"><stop stop-color="#fff"/><stop offset=".56" stop-color="#f3faf5" stop-opacity=".97"/><stop offset="1" stop-color="#d4e8de" stop-opacity=".36"/></linearGradient></defs>
                <text x="6" y="232" textLength="1428" lengthAdjust="spacingAndGlyphs" fill="url(#ink)"><?= t('name') ?></text>
            </svg>
        </h1>
        <img class="cut" <?= $personal?'':'src="'.esc($media['cut']).'"' ?> fetchpriority="high" alt="">
        <img class="backup" src="<?= photo('portrait') ?>" alt="<?= t('portraitAlt') ?>">
        <button class="laptop-hit" data-enter aria-label="<?= t('action') ?>">
            <span class="stickers"><b>&lt;/&gt;</b><i>✳</i></span>
        </button>
        <video class="dive" <?= $personal?'':'src="'.esc($media['trans']).'"' ?> muted playsinline preload="auto" aria-hidden="true"></video>
        <img class="landing" src="<?= esc($media['casePlate']) ?>" alt="">
        <section class="display" inert aria-label="<?= t('featured') ?>">
            <div class="tabs">
                <span class="dots"></span>
                <button data-tab="preview" aria-pressed="true"><?= t('preview') ?></button>
                <button data-tab="code" aria-pressed="false"><?= icon('code') ?>project.json</button>
                <button class="pause" aria-label="Tạm dừng chuyển động" aria-pressed="false"></button>
            </div>
            <?php for ($i=1;$i<=3;$i++): ?>
            <article class="slide s<?= $i ?>" <?= $i===1?'':'hidden' ?>>
                <button class="demo" aria-label="<?= t('next') ?>">
                    <img class="art" src="<?= photo('cover'.$i) ?>" alt="<?= t('p'.$i) ?>">
                    <span class="sample-brand"><span class="mark"><?= ['','✳','»','✽'][$i] ?></span><?= t('p'.$i) ?></span>
                    <span class="mock-title"><?= t('cta'.$i) ?></span>
                    <span class="mock-cta"><?= icon('arrow-right') ?></span>
                    <span class="index">0<?= $i ?> / 03</span>
                </button>
                <div class="code" hidden>
                    <pre tabindex="0"><span class="dim">// <?= t('name') ?> · 0<?= $i ?> / 03</span>
{
<?php
$meta=['name'=>$data['p'.$i],'stack'=>array_map('trim',explode('·',$data['tech'.$i])),'description'=>$data['desc'.$i],'url'=>$data['url'.$i]];
foreach ($meta as $key=>$value): ?>
  <span class="property">"<?= $key ?>"</span>: <span class="value"><?= esc(json_encode($value,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) ?></span><?= $key==='url'?'':',' ?>

<?php endforeach ?>
}</pre>
                </div>
            </article>
            <?php endfor ?>
            <div class="flash"></div>
        </section>
    </div>
    <section class="intro" aria-label="<?= t('home') ?>">
        <div class="signature">
            <div class="writing"><span><?= t('role') ?></span>
            <svg viewBox="0 0 410 62" aria-hidden="true">
                <path d="M7 29Q93 6 393 20Q422 22 389 24Q254 28 191 46" stroke="currentColor" stroke-width="5" stroke-linecap="round" fill="none"/>
            </svg></div>
        </div>
        <div class="lanyard">
            <div class="swing">
                <img src="<?= esc($media['badge']) ?>" alt="">
                <button class="id" data-open="profile" aria-label="<?= t('about') ?>">
                    <span class="pass-title"><?= t('pass') ?></span>
                    <span class="id-year"><?= t('edition') ?></span>
                    <span class="role"><?= t('role') ?> <b>&lt;/&gt;</b></span>
                    <img src="<?= photo('coffee') ?>" alt="<?= t('coffeeAlt') ?>">
                    <strong><?= t('name') ?></strong>
                    <span class="line"><?= t('place') ?></span>
                    <span class="barcode"></span>
                </button>
            </div>
        </div>
        <button class="hint" data-enter>
            <span class="mouse"></span>
            <span><?= t('dive') ?></span>
        </button>
    </section>
    <section class="cases" inert aria-label="<?= t('work') ?>">
        <div class="records" aria-live="polite">
        <?php for($i=1;$i<=3;$i++): ?>
            <article class="record" <?= $i===1?'':'hidden' ?>>
                <div class="ticket">
                    <div class="perfs"></div>
                    <small><?= t('featured') ?> <b>0<?= $i ?> / 03</b></small>
                    <h2><?= t('p'.$i) ?></h2>
                    <div class="tech"><?= t('tech'.$i) ?></div>
                    <div class="perfs"></div>
                </div>
                <div class="description">
                    <span>// <?= t('p'.$i) ?></span>
                    <p tabindex="0"><?= t('desc'.$i) ?></p>
                    <a href="<?= t('url'.$i) ?>" target="_blank" rel="noopener"><?= t('source') ?> <?= icon('arrow-up-right') ?></a>
                </div>
            </article>
        <?php endfor ?>
        </div>
        <button class="step prev"><?= icon('arrow-left') ?><span data-home="<?= t('home') ?>"><?= t('prev') ?></span></button>
        <button class="step next"><span><?= t('next') ?></span><?= icon('arrow-right') ?></button>
    </section>
</main>
<footer>
    <span class="local"><i></i><?= t('place') ?><time data-zone="<?= t('timezone') ?>"></time></span>
    <button class="sound" aria-pressed="false" aria-label="Âm thanh"><span class="wave"><i></i><i></i><i></i><i></i><i></i></span><span>Sound off</span></button>
</footer>
<dialog id="profile" aria-labelledby="profile-title">
    <form method="dialog"><button aria-label="Đóng"><?= icon('x') ?></button></form>
    <div class="file-name"><?= icon('code') ?> about.md</div>
    <div class="bio">
        <img src="<?= photo('portrait') ?>" alt="<?= t('portraitAlt') ?>">
        <div><h2 id="profile-title"><?= t('hello') ?></h2>
        <p><?= t('bio') ?></p></div>
    </div>
    <h3><?= t('stackLabel') ?></h3>
    <div class="stack"><?php foreach(explode(',',$data['stack']) as $item): ?><span><?= esc(trim($item)) ?></span><?php endforeach ?></div>
    <button class="open-project" data-enter><?= t('action') ?> <?= icon('arrow-right') ?></button>
</dialog>
<dialog id="contact" aria-labelledby="contact-title">
    <form method="dialog"><button aria-label="Đóng"><?= icon('x') ?></button></form>
    <div class="file-name"><?= icon('envelope-simple').' '.t('contact') ?></div>
    <h2 id="contact-title"><?= t('invite') ?></h2>
    <p><?= t('intro') ?></p>
    <div class="email"><a href="mailto:<?= t('email') ?>"><?= t('email') ?></a><button class="copy" aria-label="Sao chép email"><?= icon('copy') ?></button></div>
    <div class="networks"><a href="<?= t('github') ?>" target="_blank" rel="noopener">GitHub <?= icon('arrow-up-right') ?></a>
    <a href="<?= t('instagram') ?>" target="_blank" rel="noopener">Instagram <?= icon('arrow-up-right') ?></a></div>
    <div class="fine"><?php foreach(['privacy','terms'] as $key): ?><details><summary><?= t($key) ?></summary><p><?= t($key.'Text') ?></p><?php if($key==='privacy'): ?><p>Ảnh và video studio được tải từ Higgs và CloudFront.</p><?php endif ?></details><?php endforeach ?></div>
    <span role="status"></span>
</dialog>
<noscript><p><?= t('hello').' '.t('intro') ?> <a href="/?theme=v1"><?= t('work') ?></a></p></noscript>
</body></html>
