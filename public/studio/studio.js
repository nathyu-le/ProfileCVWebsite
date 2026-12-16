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
const landing = $('.landing'), hero = $('.intro'), light = $('.studio-light');
const records = all('.record'), slides = all('.slide');

const previousLabel = $('.prev span').textContent;
let current = 0, busy = false, viewing = false, ready = false, paused = false;
let demoTween, sway, swing, titleFit;
let soundEnabled = false, audio;
const motion = () => !reduce.matches && !!window.gsap;

// The projected display in the last frame is 1114 × 683 on a 1600 × 1100 canvas.
// Lay the live UI over the same frame at a design scale of 896 / 1114.
function destination() {
    const w=body.clientWidth, h=body.clientHeight;
    const top=portrait.matches ? $('.records').getBoundingClientRect().bottom + 6 : h<580 ? 49 : Math.max(84,h*.11);
    const bottom=portrait.matches ? $('.next').getBoundingClientRect().top-8 : h-(h<580?15:58);
    const scale=Math.min(w/(portrait.matches?1200:1590),Math.max(.12,(bottom-top)/735));
    return {x:w/2-644.5*scale,y:(top+bottom)/2-504*scale,scale};
}
function frame(){
    const {x,y,scale}=destination();
    root.style.setProperty('--screen',scale*896+'px');
    camera.style.transform='translate3d('+x+'px,'+y+'px,0) scale('+scale+')';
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
    while (mock.offsetHeight>196 && size>30) mock.style.fontSize=(size-=3)+'px';
    frame();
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
frame();
const clock = $('time');
const formatter = new Intl.DateTimeFormat('vi-VN',{timeZone:clock.dataset.zone,hour:'2-digit',minute:'2-digit',second:'2-digit'});
function tick(){clock.textContent=formatter.format(new Date());}
tick();
setInterval(tick,1000);

landing.addEventListener('error',()=>body.classList.add('no-laptop'));
if(landing.complete && !landing.naturalWidth) body.classList.add('no-laptop');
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
Promise.all([document.fonts.ready,loaded($('.cut')),loaded($('.desk'))]).then(enter);
setTimeout(enter,2000);


function show(target,visible) {
    const el = typeof target==='string'?$(target):target;
    el.style.visibility=visible?'visible':'hidden';
    el.style.opacity=visible?'1':'0';
}
const later = ms => new Promise(resolve=>setTimeout(resolve,ms));
const ease=t=>{t=Math.max(0,Math.min(1,t));return t*t*(3-2*t)};
const mix=(a,b,t)=>a+(b-a)*t;
async function playDive(){
    if (!motion()) return;
    const r=$('.laptop-hit').getBoundingClientRect();
    const start={x:r.left+r.width/2,y:r.top+r.height/2,scale:r.width/484};
    const wash=()=>gsap.to(light,{opacity:1,duration:.38});
    if(film.error) return wash();
    film.currentTime=0;
    try {
        const started=await Promise.race([film.play().then(()=>true),later(700).then(()=>false)]);
        if(!started){film.pause();return wash();}
    } catch {return wash();}
    const end=destination();
    hero.style.transformOrigin=start.x+'px '+start.y+'px';
    body.classList.add('zooming');
    const zero=performance.now();
    film.style.visibility='visible';
    // Anchor the silver lid to the character, then track the film's own clock.
    return new Promise(resolve=>{
        function step(time){
            const t=film.currentTime/(film.duration||2);
            if(film.ended || film.error || t>=.999 || time-zero>3300 || reduce.matches){
                film.pause();
                resolve();
                return;
            }
            const move=ease(t/.46), zoom=ease(t/.24);
            const scale=mix(start.scale*(1+.38*zoom),end.scale*1289/1600,move);
            const x=mix(start.x,end.x+end.scale*644.5,move);
            const center=end.y+end.scale*443;
            const aim=portrait.matches ? mix(body.clientHeight*.54,center,ease((t-.49)/.49)) : center;
            const y=mix(start.y,aim,move);
            const radius=312+430*zoom+445*ease((t-.25)/.42);
            if(t<.28) hero.style.transform='translate3d('+(x-start.x)+'px,'+(y-start.y)+'px,0) scale('+(1+.38*zoom)+')';
            film.style.transform='translate3d('+(x-mix(824,800,move)*scale)+'px,'+(y-mix(539,550,move)*scale)+'px,0) scale('+scale+')';
            film.style.maskImage='radial-gradient(ellipse '+radius+'px '+radius*.668+'px at 51% 49%,black 73%,transparent 100%)';
            film.style.opacity=ease(t/.08);
            light.style.opacity=ease(t/.24);
            requestAnimationFrame(step);
        }
        step(zero);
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
    intro?.progress(1);
    sway?.kill(); swing?.kill();
    hero.inert=true;
    viewing=true;
    updateProject(0);
    tab('preview');
    fit();
    if(motion()){
        gsap.to(['h1','.signature','.hint'],{y:-42,opacity:0,duration:.38,ease:'power2.in'});
        gsap.to('.lanyard',{yPercent:-105,duration:.47,ease:'power2.in'});
        gsap.to('.stickers,.rays',{opacity:0,duration:.24});
    }
    await playDive();
    show(hero,false);
    hero.style.transform='';
    body.classList.remove('zooming');
    light.style.opacity=1;
    show(film,false);
    show(landing,true);
    show('.cases',true);
    show(screenView,true);
    body.classList.add('viewing');
    $('.cases').inert=false;
    screenView.inert=false;
    fit();
    if(motion()) gsap.fromTo('.step',{opacity:0,y:12},{opacity:1,y:0,duration:.5,overwrite:true});
    caseIn();
    if(motion()) await later(500);
}
async function home(){
    viewing=false;
    demoTween?.kill();
    screenView.inert=true;
    $('.cases').inert=true;
    body.classList.remove('viewing');
    $('.projects').removeAttribute('aria-current');
    const pieces=['h1','.signature','.hint','.stickers','.rays','.lanyard','.swing'];
    if(window.gsap) gsap.set(pieces,{clearProps:'transform,opacity'});
    show(hero,true);
    if(motion()){
        gsap.to([screenView,'.cases',landing],{opacity:0,duration:.36});
        gsap.from('.character,.desk',{y:60,scale:.94,duration:.72,ease:'power3.out'});
        gsap.from('.lanyard',{yPercent:-108,duration:.88,ease:'back.out(1.12)',clearProps:'transform'});
        await gsap.to(light,{opacity:0,duration:.7});
        idle();
    }
    light.style.opacity=0;
    [screenView,'.cases',landing].forEach(el=>show(el,false));
    hero.inert=false;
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
    if(busy||Math.abs(dy)<3||now-lastWheel<925) return;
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
