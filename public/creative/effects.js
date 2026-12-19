'use strict';
(() => {
    const one = selector => document.querySelector(selector);
    const all = selector => Array.from(document.querySelectorAll(selector));
    const motion = matchMedia('(prefers-reduced-motion: no-preference)');
    const hero = one('.hero');
    const switches = all('.mode,.key-code,.nav-mode');
    const themeColor = one('meta[name="theme-color"]');
    const storageKey = 'nhatbean.v3.codeMode';
    const keys = all('.keycap');
    const face = one('.figure');
    const photo = face.querySelector('img');
    const ascii = one('.ascii');
    const flow = one('.flow');
    const pen = flow.getContext('2d');
    const hint = one('.hint').firstChild;
    const regularHint = hint.textContent;
    let codeMode = false;
    let mouseX = .5, mouseY = .5;
    let x = .5, y = .5;
    let heroVisible = false, frame = 0, last = 0;

    // Create a static glyph atlas from the actual portrait, including Admin uploads.
    // Only the circular cutout needs to move when the pointer crosses it.
    function renderLetters(photo, ascii) {
        if (!photo.naturalWidth || ascii.classList.contains('ready')) return;
        const cols = 94, rows = 68;
        const source = document.createElement('canvas');
        source.width = cols;
        source.height = rows;
        const ctx = source.getContext('2d');
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(photo,0,0,cols,rows);
        const pixels = ctx.getImageData(0,0,cols,rows).data;
        const size = ascii.width = ascii.height = cols*10;
        const ink = ascii.getContext('2d');
        ink.font = 'bold 15px monospace';
        ink.textAlign = 'center';
        ink.textBaseline = 'middle';
        const chars = '.:-_+=<>/?![]{}$%@#';
        for (let row=0;row<rows;row++) for (let col=0;col<cols;col++) {
            const i = (row*cols+col)*4;
            if (pixels[i+3]<40) continue;
            const light = (pixels[i]*.3 + pixels[i+1]*.58 + pixels[i+2]*.12)/255;
            const value = Math.pow(light,.72);
            ink.fillStyle = 'hsl('+(220-33*value)+' 100% '+(47+51*value)+'%)';
            ink.globalAlpha = pixels[i+3]/255;
            ink.globalAlpha *= value*.46;
            ink.fillRect(col*10, row*size/rows, 10, size/rows);
            ink.globalAlpha = pixels[i+3]/255;
            const glyph = chars[Math.min(chars.length-1, Math.floor(value*chars.length))];
            ink.fillText(glyph, col*10+5, (row+.5)*size/rows);
        }
        ascii.classList.add('ready');
    }
    // Reuse the portrait renderer for the lazy-loaded illustration in Projects.
    const artwork = [[photo,ascii]];
    if (one('.code-art')) artwork.push([one('.laptop img'),one('.code-art')]);
    for (const [img,canvas] of artwork) {
        img.addEventListener('load',()=>{if(codeMode)renderLetters(img,canvas)});
    }
    function lens(event) {
        if (!codeMode) return;
        const bounds = face.getBoundingClientRect();
        const mx=(event.clientX-bounds.left)/bounds.width*100;
        const my=(event.clientY-bounds.top)/bounds.height*100;
        face.style.setProperty('--mx',mx+'%');
        face.style.setProperty('--my',my+'%');
        face.style.setProperty('--radius',bounds.width*.17+'px');
        ascii.style.maskImage = 'radial-gradient(circle at var(--mx) var(--my),transparent var(--radius),black calc(var(--radius) + 1px))';
    }
    function closeLens() {
        face.style.removeProperty('--radius');
        ascii.style.maskImage = '';
    }
    face.addEventListener('pointermove',lens);
    face.addEventListener('pointerdown',lens);
    face.addEventListener('pointerleave',closeLens);
    face.addEventListener('pointercancel',closeLens);
    function setMode(enabled, animate) {
        codeMode = enabled;
        if (codeMode) for (const pair of artwork) renderLetters(...pair);
        closeLens();
        for (const button of switches) button.setAttribute('aria-pressed',String(codeMode));
        themeColor.content = codeMode ? '#020f31' : '#ffffff';
        hint.textContent = codeMode ? (matchMedia('(hover:hover)').matches?'Hover me!':'Tap me!') : regularHint;
        document.body.classList.toggle('code-mode',codeMode);
        if (animate && heroVisible && motion.matches && ascii.classList.contains('ready')) {
            const layers = codeMode ? [ascii,photo] : [photo,ascii];
            layers[0].animate([{clipPath:'inset(0 0 100% 0)'},{clipPath:'inset(0)'}],{duration:560,easing:'cubic-bezier(.3,.7,.3,1)'});
            layers[1].animate([{display:'block',clipPath:'inset(0)'},{display:'block',clipPath:'inset(100% 0 0 0)'}],{duration:560,easing:'cubic-bezier(.3,.7,.3,1)'});
            const scan = document.createElement('span');
            scan.className = 'scan';
            face.append(scan);
            scan.animate([{top:'0%',opacity:0},{opacity:1,offset:.17},{top:'100%',opacity:0}],{duration:560,easing:'cubic-bezier(.3,.7,.3,1)'}).onfinish=()=>scan.remove();
        }
        if (!motion.matches) draw(0);
    }
    function toggle() {
        setMode(!codeMode,true);
        try { sessionStorage.setItem(storageKey,String(codeMode)); } catch { /* Storage is optional. */ }
        window.ScrollTrigger?.refresh();
    }
    for (const button of switches) button.addEventListener('click',toggle);
    window.addEventListener('keydown',event=>{
        if(event.key==='Escape' && !event.defaultPrevented && codeMode && !one('dialog[open]') && !one('nav.open')) toggle();
    });

    // A field of points moving in depth. Time, not frame count, controls phase.
    const clamp = n => Math.max(0,Math.min(1,n));
    function draw(time) {
        const w=flow.clientWidth, h=flow.clientHeight;
        pen.clearRect(0,0,w,h);
        const narrow = w<=720;
        const rows = narrow?18:25;
        const cols = Math.min(190,Math.floor(w/8));
        const t=time*.00055;
        pen.fillStyle=codeMode?'#52ddff':'#d6f7ff';
        for(let j=0;j<rows;j++) {
            const d=j/rows;
            const scale=.89+.32*d;
            const wave = Math.sin(t+d*3)*.04;
            for(let i=0;i<=cols;i++) {
                const u=(i/cols-.5)*scale+.5;
                const delta = Math.hypot(u-x, (.33+d*.48-y)*.44);
                const v = .28+d*.54 + .095*Math.sin(u*8+d*3-t)+wave
                    + .09*Math.cos(u*12-d*2+t*.8) - .08*Math.exp(-delta*delta*64);
                const px = u*w;
                const py = (narrow ? .56 + v*.5 : v)*h;
                const fade = clamp((.63-v)*6) + .18;
                pen.globalAlpha = (.11+.25*d)*Math.sin(Math.PI*d)*fade;
                const r=(narrow?.85:1.12)+d*.74;
                pen.fillRect(px,py,r,r);
            }
        }
        pen.globalAlpha=1;
        keys.forEach((cap,index)=>{
            const dir=index?-1:1;
            cap.style.setProperty('--dy', (Math.sin(t*2.3+index*2.1)*8+(y-.5)*22*dir)+'px');
            cap.style.setProperty('--tilt-x', (Math.cos(t*1.7)*8*dir+(x-.5)*31)+'deg');
            cap.style.setProperty('--tilt-y', (Math.sin(t*2)*6-(y-.5)*24)+'deg');
        });
    }
    function animate(now) {
        if (now-last>=32) {
            x+=(mouseX-x)*.14;
            y+=(mouseY-y)*.14;
            draw(now);
            last=now;
        }
        frame=requestAnimationFrame(animate);
    }
    function resume() {
        cancelAnimationFrame(frame);
        if (!heroVisible || document.hidden) return;
        if (motion.matches) frame=requestAnimationFrame(animate);
        else draw(0);
    }
    new ResizeObserver(()=>{
        const ratio=Math.min(devicePixelRatio,1.5);
        flow.width=Math.floor(flow.clientWidth*ratio);
        flow.height=Math.floor(flow.clientHeight*ratio);
        pen.setTransform(ratio,0,0,ratio,0,0);
        draw(0);
    }).observe(hero);
    new IntersectionObserver(entries=>{
        heroVisible=entries[0].isIntersecting;
        resume();
    }).observe(hero);
    document.addEventListener('visibilitychange',resume);
    motion.addEventListener('change',resume);
    let restore = false;
    try { restore = sessionStorage.getItem(storageKey)==='true'; } catch { /* Start in light mode. */ }
    if (restore) setMode(true,false);
    hero.addEventListener('pointermove',event=>{
        const box=hero.getBoundingClientRect();
        mouseX=(event.clientX-box.left)/box.width;
        mouseY=(event.clientY-box.top)/box.height;
    });
    hero.addEventListener('pointerleave',()=>{mouseX=mouseY=.5});

    // Keep selectable, accessible text in place during the one-shot decode.
    const statement=one('.statement');
    const words=all('.statement span');
    const symbols='</>{}[]01#=+$';
    let decoded = false;
    function decode() {
        if (decoded || !motion.matches) return;
        decoded=true;
        const started=performance.now();
        function tick(now) {
            const elapsed=now-started;
            for (let i=0;i<words.length;i++) {
                const word=words[i];
                const delay=850*i/words.length;
                const count=Math.floor((elapsed-delay)/380*word.textContent.length);
                if (count>=word.textContent.length || !motion.matches) {
                    word.classList.remove('decoding');
                    word.removeAttribute('data-code');
                } else {
                    const n=Math.max(0,count);
                    word.classList.add('decoding');
                    const noise=Array.from(word.textContent.slice(n),(_,j)=>symbols[(i+j*5+Math.floor(now/65))%symbols.length]);
                    word.dataset.code=word.textContent.slice(0,n)+noise.join('');
                }
            }
            if(elapsed<1270 && motion.matches) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
    const observeText=new IntersectionObserver(([entry])=>{
        if (entry.isIntersecting) {
            decode();
            observeText.disconnect();
        }
    },{rootMargin:'0px 0px -10% 0px'});
    observeText.observe(statement);
})();

// Render the selected project's real assets in a self-contained CSS playground.
(() => {
    const lab=document.querySelector('.lab');
    if (!lab) return;
    const find=selector=>lab.querySelector(selector);
    const sample=find('.sample');
    const radius=find('[name="radius"]');
    const height=find('[name="height"]');
    const swatches=[...lab.querySelectorAll('[data-accent]')];
    const layouts=[...lab.querySelectorAll('[data-layout]')];
    let accent,layout,copyTimer,night;
    const css=find('pre');
    const copy=find('.copy-style');
    const note=copy.querySelector('span');
    function update() {
        const split=layout==='split';
        radius.parentElement.querySelector('output').value=radius.value+'px';
        height.parentElement.querySelector('output').value=height.value+'px';
        for(const b of layouts)b.setAttribute('aria-pressed',String(b.dataset.layout===layout));
        for(const b of swatches)b.setAttribute('aria-pressed',String(b===accent));
        const cardRules=[
            'display: grid',
            'grid-template-columns: '+(split?'36% 1fr':'1fr'),
            'overflow: hidden',
            'border-radius: '+radius.value+'px',
            'color: '+(night?accent.dataset.night:accent.dataset.accent),
            'background: '+(night?'#092453':'white')
        ];
        const imageRules=[
            'width: 100%',
            'height: '+height.value+'px',
            'object-fit: cover'
        ];
        if(split) imageRules.push('align-self: center');
        if(sample.querySelector('img').getAttribute('src').startsWith('/assets/cover')){
            imageRules.push('filter: grayscale(1) sepia(1) hue-rotate(180deg) saturate(3)');
        }
        sample.style.cssText=cardRules.join(';')+';width:min(100%,'+(split?630:410)+'px)';
        sample.querySelector('img').style.cssText=imageRules.join(';');
        const rule=(selector,props)=>selector+' {\n  '+props.join(';\n  ')+';\n}';
        const copyRules=['color: '+(night?'#c5ddff':'#294572')];
        css.textContent=[rule('.sample',cardRules),rule('.sample img',imageRules),rule('.sample p',copyRules)].join('\n');
        note.textContent='Copy CSS';
    }
    function reset() {
        night=document.body.classList.contains('code-mode');
        for(const b of swatches){
            b.style.setProperty('--color',night?b.dataset.night:b.dataset.accent);
            b.setAttribute('aria-label',night?b.dataset.nightLabel:b.dataset.label);
        }
        accent=swatches[0];
        layout='stack';
        radius.value=radius.defaultValue;
        height.value=height.defaultValue;
        update();
    }
    for(const b of layouts)b.onclick=()=>{layout=b.dataset.layout;update()};
    for(const b of swatches)b.onclick=()=>{accent=b;update()};
    radius.oninput=height.oninput=update;
    find('.restore').onclick=reset;
    copy.onclick=async()=>{
        clearTimeout(copyTimer);
        try {
            await navigator.clipboard.writeText(css.textContent);
            note.textContent='Copied!';
        }catch{
            const range=document.createRange();
            range.selectNodeContents(css);
            const selection=window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);
            note.textContent='Select Copy to finish';
        }
        copyTimer=setTimeout(()=>note.textContent='Copy CSS',2400);
    };
    for(const opener of document.querySelectorAll('.preview')) {
        opener.addEventListener('click',()=>{
            const card=opener.closest('article');
            find('.sample img').src=opener.querySelector('img').getAttribute('src');
            find('.sample small').textContent=card.dataset.stack;
            for(const el of ['h3','p'])find('.sample '+el).textContent=card.querySelector(el).textContent;
            find('.sample .actions').replaceChildren(...Array.from(card.querySelectorAll('.actions a'),link=>link.cloneNode(true)));
            reset();
            lab.showModal();
            lab.scrollTop=0;
            if(matchMedia('(prefers-reduced-motion: no-preference)').matches){
                const from=opener.getBoundingClientRect(),to=lab.getBoundingClientRect();
                const dx=from.left+from.width/2-to.left-to.width/2;
                const dy=from.top+from.height/2-to.top-to.height/2;
                lab.animate([{transform:'translate('+dx+'px,'+dy+'px) scale(.43)',opacity:.3},{transform:'none',opacity:1}],{duration:410,easing:'cubic-bezier(.15,.85,.25,1)'});
            }
        });
    }
    lab.addEventListener('click',e=>{
        if(e.target!==lab)return;
        const r=lab.getBoundingClientRect();
        if(e.clientX<r.left||e.clientY<r.top||e.clientX>r.right||e.clientY>r.bottom)lab.close();
    });
})();
