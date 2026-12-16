'use strict';
const $ = selector => document.querySelector(selector);
const all = selector => Array.from(document.querySelectorAll(selector));
const root = document.documentElement;
const body = document.body;
const reduce = matchMedia('(prefers-reduced-motion:reduce)');
const portrait = matchMedia('(max-width:1024px) and (orientation:portrait)');
const camera = $('.camera');
const film = $('.dive');
const screenView = $('.display');
const plates = {hero:$('.plate'), end:$('.landing'), cut:$('.cut')};
const records = all('.record'), slides = all('.slide');
const heroPieces = ['h1','.signature','.lanyard','.hint','.laptop-hit'];
const previousLabel = $('.prev span').textContent;
let current = 0, busy = false, viewing = false, ready = false, paused = false;
let cameraTween, demoTween, sway, swing, titleFit;
let soundEnabled = false, audio;
const motion = () => !reduce.matches && !!window.gsap;

// All dimensions here refer to the two 1440 x 810 frames in the supplied film.
function pose(project) {
    const w = camera.parentElement.clientWidth, h = camera.parentElement.clientHeight;
    const mobile = portrait.matches;
    let scale, x, y;
    if (!project) {
        if (mobile) {
            const clearTop = Math.max(88,h*.12) + Math.min(w*.21,h*.17)*.76 + Math.min(w*.11,h*.088)*1.18;
            scale = Math.min(w/587,(h-clearTop)/870);
            x = w/2 - scale*787;
            y = h - scale*869;
        } else {
            y = Math.max(68,h*.115);
            scale = Math.max(w/1440,(h-y)/861);
            x = (w-1440*scale)/2 - Math.max(0,scale*1440-w)*.09;
        }
    } else if (mobile) {
        const textBottom = $('.records').getBoundingClientRect().bottom;
        const bottom = $('.next').getBoundingClientRect().top - 16;
        scale = Math.min((w-22)/990, Math.max(.12,(bottom-textBottom-22)/684));
        x = (w-1440*scale)/2;
        y = (textBottom + bottom)/2 - 418*scale;
    } else {
        const top = h<580 ? 54 : Math.max(90,h*.11);
        scale = Math.min(w/1510,(h-top-48)/682);
        x = (w-1440*scale)/2;
        y = top + (h-top-40-683*scale)*.45 - 79*scale;
    }
    return {x,y,scale};
}
const coord = {x:0,y:0,scale:1};
function paint() {
    camera.style.transform = 'translate3d('+coord.x+'px,'+coord.y+'px,0) scale('+coord.scale+')';
}
function frame(project, seconds=0) {
    cameraTween?.kill();
    const end = pose(project);
    const w = camera.parentElement.clientWidth;
    if (!project) {
        const title = $('h1');
        const pad = w*.023;
        title.style.width = (w-pad*2)/end.scale+'px';
        title.style.left = (pad-end.x)/end.scale+'px';
        title.style.height = 'calc(var(--title-height) / '+end.scale+')';
        title.style.top = 'calc((var(--title-top) - '+end.y+'px) / '+end.scale+')';
    } else {
        root.style.setProperty('--screen',end.scale*894.4+'px');
    }
    if (motion() && seconds) {
        cameraTween = gsap.to(coord,{...end,duration:seconds,ease:'power2.inOut',onUpdate:paint});
    } else {
        Object.assign(coord,end);
        paint();
    }
}
function fit() {
    const writing = $('.writing');
    writing.style.fontSize='';
    if (writing.offsetWidth > $('.signature').clientWidth) {
        writing.style.fontSize=parseFloat(getComputedStyle(writing).fontSize) * $('.signature').clientWidth/writing.offsetWidth+'px';
    }
    const mock = slides[current].querySelector('.mock-title');
    mock.style.fontSize='';
    let size=parseFloat(getComputedStyle(mock).fontSize);
    while (mock.offsetHeight>225 && size>30) mock.style.fontSize=(size-=3)+'px';
    frame(viewing);
}
function resized() {
    cancelAnimationFrame(titleFit);
    titleFit=requestAnimationFrame(fit);
}
addEventListener('resize',resized);
document.fonts.ready.then(resized);
reduce.addEventListener('change', () => {
    if (reduce.matches) {sway?.kill();swing?.kill();demoTween?.kill();}
    if (!busy) viewing ? playDemo() : idle();
});
frame(false);
const clock = $('time');
const formatter = new Intl.DateTimeFormat('vi-VN',{timeZone:clock.dataset.zone,hour:'2-digit',minute:'2-digit',second:'2-digit'});
function tick(){clock.textContent=formatter.format(new Date());}
tick();
setInterval(tick,1000);

function checkPhoto(image, failure) {
    if (image.complete && !image.naturalWidth) failure();
    image.addEventListener('error',failure,{once:true});
}
for(const photo of [plates.hero,plates.cut]) checkPhoto(photo,()=>body.classList.add('no-scene'));
checkPhoto(plates.end,()=>body.classList.add('no-laptop'));
setTimeout(()=>{
    if(!plates.hero.naturalWidth || !plates.cut.naturalWidth) body.classList.add('no-scene');
    if(!plates.end.naturalWidth) body.classList.add('no-laptop');
    if(!$('.swing>img').naturalWidth) body.classList.add('no-badge');
},7000);
checkPhoto($('.swing>img'),()=>body.classList.add('no-badge'));
function idle(){
    sway?.kill();
    if(motion() && !viewing) sway=gsap.fromTo('.lanyard',{rotation:-2.5},{rotation:1.5,duration:3.2,yoyo:true,repeat:-1,ease:'sine.inOut'});
}
$('.id').addEventListener('pointerenter',()=>{
    if (!motion() || busy || viewing || swing?.isActive()) return;
    swing=gsap.to('.swing',{keyframes:[{rotation:-6},{rotation:3.5},{rotation:-1.5},{rotation:0}],duration:1.4,ease:'power1.out'});
});
let intro;
function enter() {
    if (ready) return;
    ready=true;
    body.classList.add("entered");
    fit();
    if (!motion() || busy || viewing) { $('nav').classList.add('settled');return; }
    intro=gsap.timeline({defaults:{ease:'power3.out'}});
    intro.fromTo('nav .tag,.logo',{y:-60,opacity:0},{y:0,opacity:1,stagger:.075,duration:.7,ease:'back.out(1.4)',clearProps:'transform,opacity',onComplete:()=>$('nav').classList.add('settled')})
        .from('h1 svg',{y:56,opacity:0,clipPath:'inset(100% 0 0 0)',duration:1},.12)
        .from('.writing',{clipPath:'inset(-20% 105% -60% -4%)',duration:.82,ease:'power2.inOut'},.56)
        .from('.lanyard',{yPercent:-130,rotation:10,duration:1.08,ease:'back.out(1.1)',onComplete:idle},.55)
        .from('.hint,footer',{opacity:0,y:12,duration:.65},1.12);
}
function loaded(image) {
    return image.complete ? Promise.resolve() : new Promise(resolve=>{
        image.addEventListener('load',resolve,{once:true});
        image.addEventListener('error',resolve,{once:true});
    });
}
Promise.all([document.fonts.ready,loaded(plates.hero),loaded(plates.cut)]).then(enter);
setTimeout(enter,2000);

// Keep the transition as a direct video source so hosts without CORS still play.
function show(target,visible) {
    const el = typeof target==='string'?$(target):target;
    el.style.visibility=visible?'visible':'hidden';
    el.style.opacity=visible?'1':'0';
}
const later = ms => new Promise(resolve=>setTimeout(resolve,ms));
async function playDive(){
    if(!motion() || film.readyState<2 || body.classList.contains('no-scene') || !plates.end.naturalWidth) return false;
    film.currentTime=0;
    film.playbackRate=1.8;
    try {
        const started=await Promise.race([film.play().then(()=>true),later(350).then(()=>false)]);
        if(!started){film.pause();return false;}
    } catch {return false;}
    show(film,true);
    frame(true,1.7);
    gsap.to('.studio-light',{opacity:1,duration:1.5});
    gsap.to([plates.cut,plates.hero],{opacity:0,delay:.21,duration:.48});
    return new Promise(resolve=>{
        const start=performance.now();
        function step(time){
            const p=film.currentTime/film.duration;
            if(film.ended || film.error || p>=.995 || time-start>2600 || reduce.matches){
                film.pause();
                resolve(true);
                return;
            }
            film.playbackRate=1.8+2.4*Math.sin(Math.PI*Math.min(p*1.08,1));
            requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });
}
function updateProject(index){
    current=index;
    records.forEach((record,i)=>{
        record.hidden=i!==index;
        slides[i].hidden=i!==index;
    });
    $('.prev span').textContent=current ? previousLabel : $('.prev span').dataset.home;
    $('.projects').setAttribute('aria-current','page');
}
function playDemo(){
    demoTween?.kill();
    demoTween=null;
    const art=slides[current].querySelector('.art');
    if (window.gsap) gsap.set(art,{clearProps:'transform'});
    if (!motion() || paused || !viewing || slides[current].querySelector('.demo').hidden) return;
    demoTween=gsap.fromTo(art,{scale:1.02},{scale:1.15,duration:8,yoyo:true,repeat:-1,ease:'sine.inOut'});
}
function tab(name){
    for (const button of all('[data-tab]')) button.setAttribute('aria-pressed',String(button.dataset.tab===name));
    for (const slide of slides) {
        slide.querySelector('.code').hidden=name!=='code';
        slide.querySelector('.demo').hidden=name!=='preview';
    }
    $('.pause').hidden=name==='code'||!motion();
    playDemo();
}
function caseIn() {
    const record=records[current], slide=slides[current];
    if (motion()) {
        gsap.fromTo(record.querySelector('.ticket'),{y:-80,rotation:-6,opacity:0},{y:0,rotation:portrait.matches?1.6:5,opacity:1,duration:.76,ease:'back.out(1.4)',overwrite:true});
        gsap.fromTo(record.querySelectorAll('.description > *'),{opacity:0,y:16},{opacity:1,y:0,duration:.55,stagger:.06,ease:'power3.out',overwrite:true});
        gsap.fromTo(slide,{opacity:0},{opacity:1,duration:.4,overwrite:true});
        gsap.fromTo(slide.querySelectorAll('.sample-brand,.mock-title,.mock-cta,.index'),{y:38,opacity:0},{y:0,opacity:1,stagger:.06,duration:.75,ease:'power3.out',overwrite:true});
        gsap.fromTo('.flash',{opacity:.48},{opacity:0,duration:.65,overwrite:true});
    }
    playDemo();
}
function finish() {
    busy=false;
    body.classList.remove('busy');
    fit();
}
async function dive(){
    enter();
    viewing=true;
    intro?.progress(1);
    sway?.kill(); swing?.kill();
    $('.intro').inert=true;
    $('.laptop-hit').inert=true;
    updateProject(0);
    tab('preview');
    if (motion()) {
        gsap.to(['h1','.signature','.hint'],{y:-40,opacity:0,duration:.34,ease:'power2.in'});
        gsap.to('.lanyard',{yPercent:-115,rotation:-5,opacity:0,duration:.44,ease:'power2.in'});
        gsap.to('.stickers',{opacity:0,duration:.34});
        await later(345);
    }
    const played=await playDive();
    if (!played && motion()) {
        frame(true,.65);
        await gsap.to([plates.hero,plates.cut,'.backup'],{opacity:0,duration:.58,ease:'power2.inOut'});
    }
    heroPieces.forEach(el=>show(el,false));
    [plates.hero,plates.cut,'.backup'].forEach(el=>show(el,false));
    show('.studio-light',true);
    frame(true);
    show(plates.end,true);
    show(film,false);
    show('.cases',true);
    show(screenView,true);
    body.classList.add('viewing');
    $('.cases').inert=false;
    screenView.inert=false;
    fit();
    if (motion()) gsap.fromTo('.step',{opacity:0,y:12},{opacity:1,y:0,duration:.5,overwrite:true});
    caseIn();
    if(motion()) await later(510);
}
async function home(){
    viewing=false;
    demoTween?.kill();
    screenView.inert=true;
    $('.cases').inert=true;
    body.classList.remove('viewing');
    $('.projects').removeAttribute('aria-current');
    if (motion()) await gsap.to([screenView,'.cases'],{opacity:0,duration:.25});
    show(screenView,false);show('.cases',false);
    frame(false,.9);
    const layers=[plates.hero,plates.cut,'.backup'];
    if (motion()) {
        gsap.to([plates.end,'.studio-light'],{autoAlpha:0,duration:.76,ease:'power2.inOut'});
        gsap.fromTo(layers,{autoAlpha:0},{autoAlpha:1,duration:.68,delay:.14});
        gsap.fromTo(['h1','.signature','.hint','.laptop-hit','.stickers'],{y:28,autoAlpha:0},{autoAlpha:1,y:0,duration:.56,delay:.28,stagger:.04,ease:'power3.out'});
        gsap.set('.swing',{rotation:0});
        await gsap.fromTo('.lanyard',{autoAlpha:0,yPercent:-114},{autoAlpha:1,yPercent:0,duration:.94,delay:.24,ease:'back.out(1.15)'});
        idle();
    } else {
        [plates.end,'.studio-light'].forEach(el=>show(el,false));
        [...layers,...heroPieces,'.stickers','.swing'].forEach(el=>{
            show(el,true);
            if(typeof el==='string') $(el).style.removeProperty('transform');
        });
    }
    $('.intro').inert=false;
    $('.laptop-hit').inert=false;
}
async function swap(n){
    const record=records[current];
    demoTween?.kill();
    if (motion()){
        gsap.to(record.querySelector('.ticket'),{y:-36,rotation:10,opacity:0,duration:.28,overwrite:true});
        gsap.to(record.querySelectorAll('.description > *'),{y:-12,opacity:0,duration:.28,overwrite:true});
        await gsap.to(slides[current],{opacity:0,duration:.28,overwrite:true});
    }
    updateProject(n);
    fit();
    caseIn();
    if (motion()) await later(460);
}
async function navigate(direction) {
    if (busy || $('dialog[open]') || (!viewing && direction<1)) return;
    busy=true;
    body.classList.add('busy');
    chime(direction);
    try {
        if (!viewing) await dive();
        else if (direction===0 || (current===0 && direction<0)) await home();
        else await swap((current+direction+slides.length)%slides.length);
    } finally {finish();}
}
for(const btn of all('[data-enter]')) btn.onclick=()=>{
    $('dialog[open]')?.close();
    if(!viewing) navigate(1);
    else if(!busy) {tab('preview');if(current!==0) navigate(slides.length-current);}
};
for(const btn of all('[data-back]')) btn.onclick=()=>navigate(0);
for(const btn of all('[data-tab]')) btn.onclick=()=>{tab(btn.dataset.tab);chime(1);};
for(const btn of all('.demo,.next')) btn.onclick=()=>navigate(1);
$('.prev').onclick=()=>navigate(-1);
$('.pause').onclick=()=>{
    paused=!paused;
    $('.pause').setAttribute('aria-pressed',String(paused));
    $('.pause').setAttribute('aria-label',paused?'Tiếp tục chuyển động':'Tạm dừng chuyển động');
    if(paused) demoTween?.pause();
    else if(demoTween?.paused()) demoTween.resume();
    else playDemo();
};
function scrollable(el){
    const box=el.closest('.description p, pre');
    return box && box.scrollHeight>box.clientHeight;
}
let lastWheel=0;
addEventListener('wheel',e=>{
    if (e.ctrlKey || $('dialog[open]') || scrollable(e.target)) return;
    e.preventDefault();
    const dy=e.deltaY*(e.deltaMode===1?18:1);
    const now=performance.now();
    if(busy||Math.abs(dy)<18||now-lastWheel<925) return;
    lastWheel=now;
    navigate(Math.sign(dy));
},{passive:false});
let finger;
addEventListener('touchstart',e=>{
    finger=e.touches.length===1 && !scrollable(e.target) && !$('dialog[open]') ? e.touches[0] : null;
},{passive:true});
addEventListener('touchend',e=>{
    if(!finger || window.visualViewport?.scale>1) return;
    const dx=finger.clientX-e.changedTouches[0].clientX,dy=finger.clientY-e.changedTouches[0].clientY;
    finger=null;
    const d=viewing && Math.abs(dx)>Math.abs(dy)?dx:dy;
    if(Math.abs(d)>40) navigate(Math.sign(d));
});
addEventListener('keydown',e=>{
    if(e.metaKey||e.ctrlKey||e.altKey||$('dialog[open]')||scrollable(e.target)) return;
    if(e.code==='Space' && e.target.closest('button,a')) return;
    const direction={ArrowDown:1,ArrowRight:1,PageDown:1,Space:1,ArrowLeft:-1,ArrowUp:-1,PageUp:-1,Escape:0,Home:0}[e.code];
    if(direction!==undefined){e.preventDefault();if(!e.repeat) navigate(direction);}
});
for(const btn of all('[data-open]')){
    const modal=document.getElementById(btn.dataset.open);
    btn.onclick=()=>{
        if(busy)return;
        modal.showModal();
        chime(1);
        if(motion()) gsap.fromTo(modal,{y:36,rotation:-2,opacity:0},{y:0,rotation:0,opacity:1,duration:.48,ease:'power3.out'});
    };
    modal.onclick=e=>{
        const rect=modal.getBoundingClientRect();
        if(e.target===modal && (e.clientX<rect.left || e.clientX>rect.right || e.clientY<rect.top || e.clientY>rect.bottom)) modal.close();
    };
}
$('.copy').onclick=async()=>{
    const status=$('#contact [role=status]');
    try {await navigator.clipboard.writeText($('.email a').textContent);status.textContent='Đã sao chép email.';}
    catch {status.textContent='Hãy chọn địa chỉ email để sao chép.';}
    setTimeout(()=>status.textContent='',2500);
};
function chime(direction) {
    if(!soundEnabled || !audio) return;
    const notes = direction>0 ? [392,587,784] : [587,392];
    notes.forEach((freq,i)=>{
        const osc=audio.createOscillator(), gain=audio.createGain(), t=audio.currentTime+.055*i;
        osc.frequency.value=freq;
        gain.gain.setValueAtTime(0,t);
        gain.gain.linearRampToValueAtTime(.045,t+.012);
        gain.gain.exponentialRampToValueAtTime(.0001,t+.24);
        osc.connect(gain).connect(audio.destination);
        osc.start(t); osc.stop(t+.25);
    });
}
if(!window.AudioContext) $('.sound').hidden=true;
$('.sound').onclick=()=>{
    audio??=new AudioContext();
    audio.resume();
    soundEnabled=!soundEnabled;
    $('.sound').setAttribute('aria-pressed',String(soundEnabled));
    $('.sound span+span').textContent=soundEnabled?'Sound on':'Sound off';
    chime(1);
};
