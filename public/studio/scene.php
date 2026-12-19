<?php
if (!defined('STATE')) {http_response_code(404);exit;}
?>
<!doctype html>
<html lang="en" style="<?= themeVars() ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <title><?= $data['siteTitle']!==''?t('siteTitle'):t('name').' · '.t('role') ?></title>
    <meta name="description" content="<?= t('hello').' '.t('intro') ?>">
    <meta name="theme-color" content="#1344cc">
    <meta property="og:title" content="<?= $data['siteTitle']!==''?t('siteTitle'):t('name').' · '.t('role') ?>">
    <meta property="og:description" content="<?= t('intro') ?>">
    <meta property="og:image" content="https://nhatbean.cv<?= artwork('shareImage') ?>">
    <meta property="og:type" content="website">
    <link rel="canonical" href="https://nhatbean.cv/">
    <link rel="icon" href="<?= artwork('favicon') ?>">
    <link rel="preload" as="image" href="<?= photo('bean') ?>">
    <link rel="preload" as="font" type="font/woff2" href="/studio/inter-tight-latin-wght-normal.woff2" crossorigin>
    <link rel="stylesheet" href="/studio/type.css">
    <link rel="stylesheet" href="<?= asset('/studio/studio.css') ?>">
    <script defer src="/assets/gsap.min.js"></script>
    <script defer src="<?= asset('/studio/studio.js') ?>"></script>
    <script defer src="<?= asset('/studio/contact.js') ?>"></script>
    <link rel="stylesheet" href="<?= asset('/studio/about.css') ?>">
    <script defer src="<?= asset('/studio/about.js') ?>"></script>
</head>
<body data-chime="<?= (int)$custom['sound'] ?>" style="--cloud-art:url('<?= artwork('clouds') ?>');--cloud-alpha:<?= $custom['showClouds']?'.55':'0' ?>">
<nav aria-label="Main navigation">
    <button class="logo <?= isset($data['images']['logo'])?'custom-logo':'' ?>" data-back aria-label="<?= t('home') ?>"><img src="<?= artwork('logo') ?>" alt=""></button>
    <button class="tag about" data-open="profile"><?= t('about') ?></button>
    <button class="tag projects" data-enter <?= !$total?'hidden':'' ?>><?= t('work') ?> <sup><?= projectNumber($total) ?></sup></button>
    <button class="word-logo" data-back><?= t('name') ?></button>
    <a class="tag github" <?= $custom['showNav']?'':'hidden' ?> href="<?= t('navUrl') ?>" target="_blank" rel="noopener"><?= t('navText') ?> <?= icon('githubButton') ?></a>
    <button class="tag contact" data-contact><?= t('contact') ?> <?= icon('contactButton') ?></button>
</nav>
<main>
    <section class="intro" aria-label="<?= t('home') ?>">
        <img class="clouds" src="<?= artwork('clouds') ?>" <?= $custom['showClouds']?'':'hidden' ?> alt="">
        <h1 aria-label="<?= altText('heroName','name') ?>">
            <svg viewBox="0 0 1440 260" preserveAspectRatio="none" aria-hidden="true">
                <defs><linearGradient id="ink" x2="0" y2="1"><stop stop-color="#fff"/><stop offset=".56" stop-color="#f3faff" stop-opacity=".97"/><stop offset="1" stop-color="#c2e2ff" stop-opacity=".7"/></linearGradient></defs>
                <text x="6" y="232" textLength="1428" lengthAdjust="spacingAndGlyphs" fill="url(#ink)"><?= altText('heroName','name') ?></text>
            </svg>
        </h1>
        <img class="desk" <?= $custom['showDesk']?'':'hidden' ?> src="<?= photo('desk') ?>" alt="">
        <div class="character">
            <img class="cut" src="<?= photo('bean') ?>" fetchpriority="high" alt="<?= t('heroAlt') ?>">
            <button class="phone" data-contact aria-label="<?= t('contact') ?>"></button>
            <button class="laptop-hit" data-enter aria-label="<?= t($total?'action':'contact') ?>"><span class="stickers"><?= t('sticker') ?></span></button>
            <svg class="rays" viewBox="0 0 68 68" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="7" aria-hidden="true"><path d="M52 29 46 5M35 38 11 21M31 54 6 59"/></svg>
        </div>
        <div class="signature">
            <div class="writing"><span><?= t('role') ?></span>
            <svg viewBox="0 0 410 62" aria-hidden="true">
                <path d="M7 29Q93 6 393 20Q422 22 389 24Q254 28 191 46" stroke="currentColor" stroke-width="5" stroke-linecap="round" fill="none"/>
            </svg></div>
        </div>
        <div class="lanyard" <?= $custom['showBadge']?'':'hidden' ?>>
            <div class="swing">
                <div class="strap" aria-hidden="true"><span><?= t('strapText') ?> &nbsp; <?= t('sticker') ?> &nbsp; <?= t('strapText') ?> &nbsp; <?= t('sticker') ?> &nbsp; <?= t('strapText') ?></span></div>
                <svg class="clip" aria-hidden="true" viewBox="0 0 100 168">
                    <defs><linearGradient id="metal"><stop stop-color="#8190ad"/><stop offset=".22" stop-color="white"/><stop offset=".53" stop-color="#a3adc5"/><stop offset=".85" stop-color="#f8fbff"/><stop offset="1" stop-color="#657390"/></linearGradient></defs>
                    <g stroke="#293556" stroke-width="4" fill="url(#metal)">
                        <path fill="none" stroke-width="14" d="M10 10H90V26Q90 52 50 52T10 26Z"/>
                        <path fill="none" stroke="url(#metal)" stroke-width="8" d="M10 10H90V26Q90 52 50 52T10 26Z"/>
                        <rect x="39" y="42" width="22" height="50" rx="7"/>
                        <rect x="32" y="65" width="36" height="21" rx="6"/>
                        <path fill-rule="evenodd" d="M39 86H61C56 103 80 108 77 135A28 28 0 0 1 22 135C20 115 42 101 39 86ZM50 109Q15 148 50 151Q85 148 50 109"/>
                    </g>
                </svg>
                <button class="id" data-open="profile" aria-label="<?= t('about') ?>">
                    <span class="pass-title"><?= t('pass') ?></span>
                    <span class="id-year"><?= t('edition') ?></span>
                    <span class="role"><?= altText('badgeRole','role') ?> <b><?= t('sticker') ?></b></span>
                    <img src="<?= artwork('passImage') ?>" alt="<?= t('coffeeAlt') ?>">
                    <strong><?= altText('badgeName','name') ?></strong>
                    <span class="line"><?= altText('badgeCity','place') ?></span>
                    <span class="barcode"></span>
                </button>
            </div>
        </div>
        <button class="hint" <?= $custom['showMouse']?'':'hidden' ?> data-enter aria-label="<?= t($total?'action':'contact') ?>">
            <span class="mouse" aria-hidden="true"></span>
        </button>
    </section>
    <div class="studio-light"></div>
    <video class="dive" src="<?= clipUrl('flight') ?>" muted playsinline preload="auto" aria-hidden="true"></video>
    <video class="fold" src="<?= clipUrl('close') ?>" muted playsinline preload="metadata" aria-hidden="true" hidden></video>
    <div class="camera">
        <img class="landing" src="<?= artwork('laptop') ?>" alt="">
        <section class="display" inert aria-label="<?= t('featured') ?>">
            <div class="tabs">
                <span class="dots"></span>
                <button data-tab="preview" aria-pressed="true"><?= t('preview') ?></button>
                <button data-tab="code" aria-pressed="false"><?= icon('tab').t('tabCode') ?></button>
                <button class="pause" aria-label="Pause animations" aria-pressed="false"></button>
            </div>
            <?php foreach($projects as $pos=>$project): $i=$pos+1; $mode=$project['mode']; ?>
            <article class="slide s<?= ($pos%3)+1 ?>" <?= $i===1?'':'hidden' ?>>
                <a class="demo <?= ($project['plain']??'')==='yes'?'plain':'' ?>" href="<?= esc($project[$mode]) ?>" target="_blank" rel="noopener" aria-label="<?= t($mode).' · '.esc($project['title']) ?>">
                    <img class="art" loading="<?= $pos<2?'eager':'lazy' ?>" src="<?= cover($project['id']) ?>" alt="<?= esc($project['title']) ?>">
                    <span class="sample-brand"><span class="mark"><?= !empty($project['icon'])?glyph($project['icon']):['✳','»','✽'][$pos%3] ?></span><?= esc($project['title']) ?></span>
                    <span class="mock-title"><?= esc($project['cta']?:$project['title']) ?></span>
                    <span class="mock-cta"><?= icon('arrow-up-right') ?></span>
                    <span class="index"><?= projectNumber($i) ?> / <?= projectNumber($total) ?></span>
                </a>
                <div class="code" hidden>
                    <pre tabindex="0"><span class="dim">// <?= t('name') ?> · <?= projectNumber($i) ?> / <?= projectNumber($total) ?></span>
{
<?php
$meta=['name'=>$project['title'],'stack'=>array_map('trim',explode('·',$project['tech'])),'description'=>$project['description'],'url'=>$project[$mode]];
foreach ($meta as $key=>$value): ?>
  <span class="property">"<?= $key ?>"</span>: <span class="value"><?= esc(json_encode($value,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) ?></span><?= $key==='url'?'':',' ?>

<?php endforeach ?>
}</pre>
                </div>
            </article>
            <?php endforeach ?>
            <div class="flash"></div>
        </section>
    </div>
    <section class="cases" inert aria-label="<?= t('work') ?>">
        <div class="records" aria-live="polite">
        <?php foreach($projects as $pos=>$project): $i=$pos+1; $mode=$project['mode']; ?>
            <article class="record" <?= $i===1?'':'hidden' ?>>
                <div class="ticket">
                    <div class="perfs"></div>
                    <small><?= t('featured') ?> <b><?= projectNumber($i) ?> / <?= projectNumber($total) ?></b></small>
                    <h2><?= esc($project['title']) ?></h2>
                    <div class="tech"><?= esc($project['tech']) ?></div>
                    <div class="perfs"></div>
                </div>
                <div class="description">
                    <span>// <?= esc($project['title']) ?></span>
                    <p tabindex="0"><?= esc($project['description']) ?></p>
                    <a href="<?= esc($project[$mode]) ?>" target="_blank" rel="noopener"><?= t($mode) ?> <?= icon('arrow-up-right') ?></a>
                </div>
            </article>
        <?php endforeach ?>
        </div>
        <button class="step prev"><?= icon('prev') ?><span data-home="<?= t('home') ?>"><?= t('prev') ?></span></button>
        <button class="step next"><span><?= t('next') ?></span><?= icon('next') ?></button>
    </section>
    <?php require __DIR__.'/contact.php' ?>
</main>
<footer <?= $custom['showClock']?'':'hidden' ?>>
    <span class="local"><i></i><?= t('place') ?><time data-zone="<?= t('timezone') ?>"></time></span>
</footer>
<?php require __DIR__.'/about.php' ?>
<noscript><p><?= t('hello').' '.t('intro') ?> <a href="/?theme=v1"><?= t('work') ?></a></p></noscript>
<?php holidayLayer('v2') ?>
</body></html>
