<?php
if (!defined('STATE')) {http_response_code(404); exit;}
$title=$data['siteTitle']!==''?t('siteTitle'):t('name').' · '.t('role');
$intro = trim($data['intro']) !== '' ? t('intro') : t('hello');
$sections=[];
if($total)$sections['work']=t('work');
$sections['about']=t('about');
if($profile['process'])$sections['process']='Process';
$sections['contact']=t('contact');
$filters=[];
foreach($projects as $project){
    foreach(explode('·',$project['tech']) as $tech){
        $tech=trim($tech);
        if($tech!=='')$filters[$tech]=true;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <meta name="description" content="<?= $intro ?>">
    <meta name="theme-color" content="#ffffff">
    <meta property="og:title" content="<?= $title ?>">
    <meta property="og:description" content="<?= $intro ?>">
    <meta property="og:image" content="https://nhatbean.cv<?= artwork('shareImage') ?>">
    <meta property="og:type" content="website">
    <link rel="canonical" href="https://nhatbean.cv/">
    <link rel="icon" href="<?= isset($data['images']['favicon']) || isset($data['images']['logo']) ? artwork('favicon') : asset('/creative/icon.svg') ?>">
    <link rel="preload" as="image" href="<?= photo('mascot') ?>">
    <link rel="preload" href="/assets/anton-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('/assets/fonts.css') ?>">
    <link rel="stylesheet" href="<?= asset('/creative/style.css') ?>">
    <script defer src="/assets/gsap.min.js"></script>
    <script defer src="/assets/ScrollTrigger.min.js"></script>
    <script defer src="<?= asset('/creative/main.js') ?>"></script>
    <script defer src="<?= asset('/creative/effects.js') ?>"></script>
    <script defer src="<?= asset('/studio/contact.js') ?>"></script>
</head>
<body id="top">
<header>
    <div class="wrap bar">
        <a href="#top" class="brand" aria-label="<?= t('name').' · '.t('home') ?>">
            <?php if(isset($data['images']['logo'])): ?><img src="<?= artwork('logo') ?>" alt="">
            <?php else: ?><svg viewBox="0 0 48 36" aria-hidden="true"><path d="m14 8-11 10 11 10M34 8l11 10-11 10M29 3 19 33"/></svg><?= t('name') ?><?php endif ?>
        </a>
        <nav id="nav" aria-label="Main navigation">
            <?php foreach($sections as $id=>$label): ?><a href="#<?= $id ?>"><?= $label ?></a><?php endforeach ?>
            <button type="button" class="nav-mode" aria-label="Code mode" title="Code mode" aria-pressed="false">
                <span aria-hidden="true">&gt;_</span><b>Code mode</b>
            </button>
        </nav>
        <div class="tools">
            <?php if($custom['sound']): ?>
            <button class="audio" type="button" aria-pressed="false" aria-label="Sound">
                <span class="bars" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>
                <span>Sound <b>off</b></span>
            </button>
            <?php endif ?>
            <a href="#contact" class="pill"><?= t('talk') ?><?= icon('contactButton') ?></a>
            <button class="menu" aria-expanded="false" aria-controls="nav" aria-label="Menu"><span></span><span></span></button>
        </div>
    </div>
</header>
<main>
    <section class="hero" aria-labelledby="headline">
        <canvas class="flow" aria-hidden="true"></canvas>
        <div class="wrap stage">
            <div class="orbit" aria-hidden="true">
                <svg viewBox="0 0 900 400" fill="none">
                    <ellipse cx="450" cy="200" rx="444" ry="164" />
                    <ellipse cx="450" cy="200" rx="419" ry="147" stroke-dasharray="2 10" />
                    <path class="trail" d="M6 200a444 164 0 1 0 888 0a444 164 0 1 0-888 0" pathLength="100"/>
                </svg>
            </div>
            <div class="lead">
                <div class="eyebrow terminal"><span aria-hidden="true">&gt;_</span> <?= t('terminalGreeting') ?><i></i></div>
                <h1 id="headline">
                    <?php foreach(['heroFirst','heroSecond'] as $key): ?>
                    <span><b><?= t($key) ?></b></span>
                    <?php endforeach ?>
                </h1>
            </div>
            <div class="portrait">
                <button class="character" aria-label="Say hi to <?= t('name') ?>">
                    <span class="figure">
                        <img src="<?= photo('mascot') ?>" fetchpriority="high" alt="" width="1254" height="1254">
                        <?php if(!isset($data['images']['mascot']))require __DIR__.'/gaze.php'; ?>
                        <canvas class="ascii" aria-hidden="true"></canvas>
                    </span>
                    <span class="hint" aria-hidden="true">Click me!
                        <svg viewBox="0 0 112 68"><path d="M107 5C94 52 40 47 56 26C68 10 101 64 5 54M20 43 4 54l17 11"/></svg>
                    </span>
                    <svg class="spark" viewBox="0 0 90 82" aria-hidden="true"><path d="M68 5q-3 24-22 26 19 1 22 24 3-23 21-24Q71 29 68 5ZM22 45Q20 60 7 62q13 1 15 16 2-15 15-16-13-2-15-17Z"/></svg>
                </button>
                <button class="keycap key-code" type="button" aria-label="Code mode" aria-pressed="false">
                    <span class="key-body"><span class="key-face"><svg viewBox="0 0 48 36" aria-hidden="true"><path d="m14 8-11 10 11 10M34 8l11 10-11 10M29 3 19 33" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="5"/></svg></span></span>
                </button>
                <a class="keycap key-go" href="#<?= $total?'work':'contact' ?>" aria-label="<?= t($total?'action':'contact') ?>">
                    <span class="key-body"><span class="key-face"><svg viewBox="0 0 42 36" aria-hidden="true"><path d="M36 4v17H6m10-10L6 21l10 10"/></svg></span></span>
                </a>
                <output class="speech" hidden><?= t('hello') ?></output>
            </div>
            <div class="intro">
                <p><?= $intro ?></p>
                <div class="hero-actions">
                    <a class="pill" href="#<?= $total?'work':'contact' ?>"><?= t($total?'action':'contact') ?><?= icon('arrow-down') ?></a>
                    <button class="mode" type="button" aria-pressed="false"><span></span>Code mode</button>
                </div>
            </div>
        </div>
    </section>
    <section id="about">
        <div class="wrap block">
            <div class="eyebrow dot about-label">About me <span aria-hidden="true">~/about.ts</span></div>
            <h2 class="statement"><?php foreach(preg_split('/\s+/u',trim($data['tagline'])) as $word): ?><span><?= esc($word) ?></span> <?php endforeach ?></h2>
            <div class="bio">
                <p><?= t('bio') ?></p>
                <?php if($custom['showNav']): ?><a href="<?= t('navUrl') ?>" class="pill" target="_blank" rel="noopener"><?= t('navText') ?><?= icon('githubButton') ?></a><?php endif ?>
            </div>
        </div>
    </section>
    <?php if($total): ?>
    <section class="paper" id="work">
        <div class="wrap showcase">
            <div class="coder" aria-hidden="true">
                <span>&lt;/&gt;</span>
                <div class="laptop">
                    <img alt="" loading="lazy" src="<?= photo('coder') ?>" width="1254" height="1254">
                    <?php if(!isset($data['images']['coder'])): ?>
                    <svg viewBox="0 0 1254 1254">
                        <path d="M1148 767C1115 741 1141 721 1152 736C1170 708 1185 739 1148 767Z" fill="var(--blue)" stroke="white" stroke-width="3"/>
                    </svg>
                    <?php endif ?>
                    <canvas class="code-art" aria-hidden="true"></canvas>
                </div>
            </div>
            <div class="gallery" role="region" aria-label="<?= t('work') ?>" aria-roledescription="carousel">
                <h2><?= t('featured') ?><sup>(<?= projectNumber($total) ?>)</sup></h2>
                <?php if($total>1 && $filters): ?>
                <div class="filters" role="group" aria-label="Filter projects by technology">
                    <button aria-pressed="true" data-tech="">All</button>
                    <?php foreach(array_keys($filters) as $filter): ?>
                    <button aria-pressed="false" data-tech="<?= esc($filter) ?>"><?= esc($filter) ?></button>
                    <?php endforeach ?>
                </div>
                <?php endif ?>
                <div class="deck" tabindex="0" aria-label="Projects, use left and right arrow keys">
                    <?php foreach($projects as $index=>$project): $mode=$project['mode']; ?>
                    <article data-stack="<?= esc($project['tech']) ?>" <?= $index?'inert':'' ?>>
                        <button type="button" class="preview" aria-label="Open playground · <?= esc($project['title']) ?>" aria-haspopup="dialog">
                            <img src="<?= cover($project['id']) ?>" alt="" loading="lazy">
                            <span><?= glyph('sliders-horizontal') ?> Playground</span>
                        </button>
                        <div class="details">
                            <span class="eyebrow"><?= esc($project['tech']) ?></span>
                            <h3><?= esc($project['title']) ?></h3>
                            <p><?= esc($project['description']) ?></p>
                            <div class="actions">
                                <a target="_blank" rel="noopener" href="<?= esc($project[$mode]) ?>"><?= t($mode) ?><?= icon('arrow-up-right') ?></a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach ?>
                    <button class="side left" tabindex="-1" aria-label="<?= t('prev') ?>" hidden></button>
                    <button class="side right" tabindex="-1" aria-label="<?= t('next') ?>" hidden></button>
                </div>
                <div class="paging" <?= $total<2?'hidden':'' ?>>
                    <button type="button" class="round prev" aria-label="<?= t('prev') ?>"><?= icon('prev') ?></button>
                    <output aria-live="polite">01 / <?= projectNumber($total) ?></output>
                    <button type="button" class="round next" aria-label="<?= t('next') ?>"><?= icon('next') ?></button>
                </div>
            </div>
        </div>
    </section>
    <?php require __DIR__.'/playground.php'; endif ?>
    <?php if($custom['skills']): ?>
    <section class="marquee" id="skills" aria-label="<?= t('stackLabel') ?>">
        <div class="belt">
            <div class="stack">
                <?php foreach($custom['skills'] as $skill): ?>
                <span><?= $skill['icon']?glyph($skill['icon']):esc($skill['letters']) ?> <?= esc($skill['label']) ?></span>
                <?php endforeach ?>
            </div>
        </div>
    </section>
    <?php endif ?>
    <?php if($profile['process']): ?>
    <section class="paper" id="process">
        <div class="wrap block method">
            <div><div class="eyebrow dot">Process</div><h2><?= t('processLabel') ?></h2></div>
            <div class="steps">
                <?php foreach($profile['process'] as $i=>$step): ?>
                <details <?= $i===0?'open':'' ?>>
                    <summary><small><?= projectNumber($i+1) ?></small><?= esc($step['title']) ?><span></span></summary>
                    <p><?= esc($step['detail']) ?></p>
                </details>
                <?php endforeach ?>
            </div>
        </div>
    </section>
    <?php endif ?>
    <section id="contact" class="wrap block">
        <div>
            <div class="eyebrow dot"><?= t('contact') ?></div>
            <h2><?= t('invite') ?></h2>
            <div class="social">
                <a href="mailto:<?= t('email') ?>" class="to-mail"><span><?= t('email') ?></span></a>
                <button class="copy" data-copied="<?= t('copied') ?>" aria-label="<?= t('copyLabel') ?>" title="<?= t('copyLabel') ?>"><span><?= icon('copy') ?></span><span hidden><?= icon('check') ?></span></button>
            </div>
            <div class="networks"><?php networks('round') ?></div>
        </div>
        <form class="compose" data-incomplete="<?= t('incomplete') ?>" data-sending="<?= t('sending') ?>" data-failed="<?= t('failed') ?>" action="/message.php" method="post">
            <div class="file-bar" aria-hidden="true"><i></i>~/contact.ts</div>
            <h3><?= t('writeLabel') ?></h3>
            <label><?= t('personLabel') ?><input name="name" autocomplete="name" placeholder="<?= t('personHint') ?>" maxlength="90" required></label>
            <label><?= t('addressLabel') ?><input name="email" autocomplete="email" placeholder="<?= t('addressHint') ?>" type="email" maxlength="200" required></label>
            <label><?= t('bodyLabel') ?><textarea name="message" rows="3" placeholder="<?= t('emailHint') ?>" maxlength="3000" required></textarea></label>
            <input type="hidden" name="company_url">
            <button class="send pill" type="submit"><?= t('sendLabel') ?><?= icon('send') ?></button>
            <p role="status"></p>
        </form>
    </section>
</main>
<footer class="wrap">
    <span>© <?= date('Y').' '.t('name') ?></span>
    <?php if($custom['showClock']): ?><span><?= t('place') ?> <time data-zone="<?= t('timezone') ?>"></time></span><?php endif ?>
    <?php foreach(['privacy','terms'] as $key): ?>
    <button data-dialog="<?= $key ?>"><?= t($key) ?></button>
    <dialog id="<?= $key ?>" aria-label="<?= t($key) ?>">
        <form method="dialog"><button aria-label="Close"><?= icon('x') ?></button></form>
        <h2><?= t($key) ?></h2><p><?= t($key.'Text') ?></p>
        <?php if($key==='privacy'): ?><p><?= t('privacyForm') ?></p><?php endif ?>
    </dialog>
    <?php endforeach ?>
    <a href="#top"><?= t('back') ?><?= icon('arrow-up') ?></a>
</footer>
<?php holidayLayer('v3') ?>
</body>
</html>
