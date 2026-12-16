<?php
if(!defined('STATE')) exit;
function symbol(string $key): string {
    global $custom;
    if(!empty($custom['icons'][$key]))return glyph($custom['icons'][$key],'glyph g-'.$key);
    $d=[
        'back'=>'M18 5 8 12 18 19ZM6 5V19',
        'skip'=>'M6 5 16 12 6 19ZM18 5V19',
        'play'=>'M7 4 20 12 7 20Z',
        'pause'=>'M8 5V19M16 5V19',
        'note'=>'M8 17V6L21 3V15M8 10L21 7M8 17c0-4-7-3-7 .6C1 22 8 21 8 17ZM21 15c0-4-7-3-7 .6C14 20 21 19 21 15Z',
        'spark'=>'M12 1Q13 11 23 12Q13 13 12 23Q11 13 1 12Q11 11 12 1Z'
    ];
    return '<svg viewBox="0 0 24 24" aria-hidden="true" class="glyph g-'.$key.'" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" stroke-linecap="round"><path d="'.$d[$key].'"/></svg>';
}
function sectionTitle(string $key): string{
    return '<h3>'.icon($key).t($key.'Label').'</h3>';
}
$trackData=array_map(fn($track)=>['title'=>$track['title'],'detail'=>$track['detail'],'src'=>trackSource($track),'type'=>$track['type']],$profile['tracks']);
?>
<dialog id="profile" data-effect="<?= esc($custom['effect']) ?>" data-tempo="<?= esc($custom['tempo']) ?>" data-blocked="<?= t('audioBlocked') ?>" data-error="<?= t('audioError') ?>"  aria-labelledby="profile-title" data-delay="<?= $profile['interval'] ?>">
    <div class="sky-page">
        <div class="about-bar">
            <button class="close-profile" autofocus><?= icon('arrow-left') ?> <?= t('aboutBack') ?></button>
            <button class="stop-motion" aria-label="Pause animations" title="Pause animations"><?= symbol('pause').symbol('play') ?></button>
            <button class="see-projects" data-enter><?= t($total?'action':'contact').icon('arrow-up-right') ?></button>
        </div>
        <section class="sky-intro">
            <div class="sky-text">
                <div class="profile-role"><img src="<?= artwork('avatar') ?>" alt="<?= t('portraitAlt') ?>"><?= altText('aboutName','name') ?><i></i><?= altText('aboutRole','role') ?></div>
                <h2 id="profile-title"><?= t('hello') ?></h2>
                <p><?= t('bio') ?></p>
            </div>
            <div class="on-cloud" aria-hidden="true">
                <svg viewBox="0 0 500 260" class="trail"><path d="M26 188C-19 125 123 30 333 34C558 39 511 191 270 209C166 217 78 207 43 191" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-dasharray="6 11"/></svg>
                <img src="<?= photo('cloudcoder') ?>" width="1128" height="752" alt="">
                <span class="notes"><?= symbol('note') ?></span>
                <span class="brackets"><?= !empty($custom['icons']['brackets'])?icon('brackets'):t('sticker') ?></span>
                <span class="twinkle"><?= symbol('spark').symbol('spark') ?></span>
            </div>
        </section>
        <div class="about-grid">
            <?php if($profile['journey']): ?>
            <section class="panel career">
                <div class="panel-top"><?= sectionTitle('journey') ?>
                    <?php if(count($profile['journey'])>1): ?>
                    <button class="earlier" aria-label="Previous milestone"><?= icon('arrow-up') ?></button>
                    <button class="later" aria-label="Next milestone"><?= icon('arrow-down') ?></button>
                    <?php endif ?>
                </div>
                <div class="history">
                    <ol>
                        <?php foreach($profile['journey'] as $item): ?>
                        <li><strong><?= esc($item['title']) ?></strong><span><?= esc($item['detail']) ?></span></li>
                        <?php endforeach ?>
                    </ol>
                </div>
            </section>
            <?php endif ?>
            <?php if($trackData): ?>
            <section class="panel radio" data-auto="<?= (int)$profile['autoplay'] ?>" data-songs="<?= esc(json_encode($trackData,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) ?>">
                <div class="panel-top"><?= sectionTitle('tracks') ?>
                    <div class="levels" aria-hidden="true"><?php for($j=0;$j<9;$j++): ?><i style="--i:<?= $j ?>"></i><?php endfor ?></div>
                    <button class="silence" aria-label="Mute"><span><?= icon('speaker-high') ?></span><span hidden><?= icon('speaker-slash') ?></span></button>
                </div>
                <audio preload="none"></audio>
                <div class="record-deck">
                    <div class="record-art" aria-hidden="true">
                        <div class="vinyl"><img src="<?= artwork('album') ?>" alt=""></div>
                        <img class="sleeve" src="<?= artwork('album') ?>" alt="">
                    </div>
                    <div class="song-info">
                        <strong></strong><span></span>
                        <div class="audio-status" role="status"></div>
                    </div>
                </div>
                <div class="yt-slot" hidden></div>
                <div class="scrub">
                    <span>0:00</span><input aria-label="Playback position" type="range" min="0" max="100" step=".1" value="0"><span>0:00</span>
                </div>
                <div class="transport">
                    <button class="previous-song" aria-label="Previous track" <?= count($trackData)===1?'hidden':'' ?>><?= symbol('back') ?></button>
                    <button class="play-song" aria-label="Play music"><?= symbol('play').symbol('pause') ?></button>
                    <a class="watch" href="https://www.youtube.com/" rel="noopener" target="_blank" hidden><span></span><?= icon('arrow-up-right') ?></a>
                    <button class="next-song" aria-label="Next track" <?= count($trackData)===1?'hidden':'' ?>><?= symbol('skip') ?></button>
                </div>
            </section>
            <?php endif ?>
            <?php if($profile['process']): ?>
            <section class="panel process">
                <div class="panel-top"><?= sectionTitle('process') ?><span class="phase-count"></span></div>
                <div class="phase-body">
                    <?php foreach($profile['process'] as $i=>$item): ?>
                    <div class="phase" <?= $i?'hidden':'' ?>>
                        <strong><?= esc($item['title']) ?></strong>
                        <p><?= esc($item['detail']) ?></p>
                    </div>
                    <?php endforeach ?>
                </div>
                <div class="phase-nav">
                    <?php foreach($profile['process'] as $i=>$item): ?>
                    <button type="button" aria-label="<?= esc($item['title']) ?>" aria-pressed="<?= $i?'false':'true' ?>"><i></i><span><?= projectNumber($i+1) ?></span></button>
                    <?php endforeach ?>
                </div>
            </section>
            <?php endif ?>
            <a class="panel city-scene" <?= $custom['showMap']?'':'hidden' ?> href="<?= $data['mapLink']!==''?t('mapLink'):'https://www.google.com/maps/search/?api=1&amp;query='.rawurlencode($data['place']) ?>"  target="_blank" rel="noopener">
                <img src="<?= photo('danang') ?>" alt="" loading="lazy">
                <div class="panel-top"><?= sectionTitle('city').icon('arrow-up-right') ?></div>
                <strong><?= t('place') ?></strong>
                <time data-zone="<?= t('timezone') ?>"></time>
            </a>
            <section class="panel toolkit" <?= $custom['skills']?'':'hidden' ?>>
                <div class="panel-top"><h3><?= icon('stack').t('stackLabel') ?></h3></div>
                <div class="skills-loop">
                    <div class="skill-line">
                        <?php foreach($custom['skills'] as $skill): ?>
                        <span class="skill" data-tool="<?= esc(strtolower($skill['label'])) ?>">
                            <b aria-hidden="true" <?= $skill['color']?'style="background:'.esc($skill['color']).';color:'.contrastInk($skill['color']).'"':'' ?>><?= $skill['icon']?glyph($skill['icon']):esc($skill['letters']) ?></b>
                            <?= esc($skill['label']) ?>
                        </span>
                        <?php endforeach ?>
                    </div>
                </div>
            </section>
            <?php if($profile['shelf'] && $custom['showBooks']): ?>
            <section class="panel bookshelf">
                <div class="panel-top"><?= sectionTitle('shelf') ?>
                    <?php if(count($profile['shelf'])>1): ?><button class="next-book" aria-label="Next reading suggestion"><?= icon('arrow-right') ?></button><?php endif ?>
                </div>
                <div class="book-stack">
                <?php foreach($profile['shelf'] as $i=>$item): ?>
                <a class="reading" <?= $item['url']!==''?'href="'.esc($item['url']).'" target="_blank" rel="noopener"':'' ?> <?= $i?'hidden':'' ?>>
                    <span><strong><?= esc($item['title']) ?></strong><small><?= esc($item['detail']) ?> <?= $item['url']?icon('arrow-up-right'):'' ?></small></span>
                    <span class="book-shape" aria-hidden="true"><b><?= ($item['sign']??'')!==''?esc($item['sign']):['{ }','&lt;/&gt;','[ ]'][$i%3] ?></b></span>
                </a>
                <?php endforeach ?>
                </div>
            </section>
            <?php endif ?>
        </div>
    </div>
</dialog>
