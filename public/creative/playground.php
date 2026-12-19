<?php if(!defined('STATE'))exit; ?>
<dialog class="lab" aria-labelledby="lab-title">
    <div class="lab-top">
        <span><?= glyph('code') ?> Playground</span>
        <form method="dialog"><button aria-label="Close playground"><?= icon('x') ?></button></form>
    </div>
    <div class="lab-body">
        <div class="lab-stage">
            <div class="sample">
                <img alt="">
                <div>
                    <small></small>
                    <h3 id="lab-title"></h3>
                    <p></p>
                    <div class="actions"></div>
                </div>
            </div>
        </div>
        <div class="editor">
            <div class="editor-top"><span>card.css</span><button class="restore">Reset</button></div>
            <fieldset>
                <legend>Layout</legend>
                <button data-layout="stack" aria-pressed="true">Stack</button>
                <button data-layout="split" aria-pressed="false">Split</button>
            </fieldset>
            <label>Corner radius <output></output><input type="range" min="0" max="48" value="22" name="radius"></label>
            <label>Image height <output></output><input type="range" min="90" max="245" value="178" name="height"></label>
            <fieldset class="swatches">
                <legend>Accent</legend>
                <?php foreach([['Cobalt','#124ee7','Ice','#91f0ff'],['Midnight','#082661','Snow','#f2f8ff'],['Ocean','#006e9b','Sky','#64bcff'],['Indigo','#413ed5','Periwinkle','#a7baff']] as [$color,$hex,$nightColor,$nightHex]): ?>
                <button data-accent="<?= $hex ?>" data-label="<?= $color ?>" data-night="<?= $nightHex ?>" data-night-label="<?= $nightColor ?>" aria-label="<?= $color ?>"></button>
                <?php endforeach ?>
            </fieldset>
            <pre></pre>
            <button class="copy-style"><?= icon('copy') ?><span>Copy CSS</span></button>
        </div>
    </div>
</dialog>
