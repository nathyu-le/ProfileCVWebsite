'use strict';
const $ = selector => document.querySelector(selector);
const all = selector => Array.from(document.querySelectorAll(selector));
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const animate = () => !reduced.matches && !!window.gsap;
const clock = $('time');
const formatter = new Intl.DateTimeFormat('en-GB', {
    timeZone: clock.dataset.zone, hour:'2-digit', minute:'2-digit', second:'2-digit'
});
function tick() { clock.textContent = formatter.format(new Date()); }
tick();
setInterval(tick, 1000);

const navLinks = all('nav a');
const sections = navLinks.map(link => $(link.hash));
let pending = false;
function updateNavigation() {
    pending = false;
    const index = sections.findLastIndex(section => section.getBoundingClientRect().top <= innerHeight * .38);
    navLinks.forEach((link,i) => {
        if (i === index) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
    });
}
function scheduleUpdate() {
    if (!pending) requestAnimationFrame(updateNavigation);
    pending = true;
}
addEventListener('scroll', scheduleUpdate, {passive:true});
addEventListener('resize', scheduleUpdate);
updateNavigation();

const shots = all('.showcase article');
const showcase = $('.showcase');
let selected = 0;
function changeProject(direction) {
    if(shots.length<2)return;
    shots[selected].hidden = true;
    selected = (selected + direction + shots.length) % shots.length;
    const active = shots[selected];
    active.hidden = false;
    if (animate()) {
        const pieces = active.querySelectorAll('.screen img, .screen-title, .project-info > *');
        gsap.fromTo(pieces, {opacity:0, x:direction*24}, {
            opacity:1,x:0,stagger:.035,duration:.5,ease:'power3.out',overwrite:true,clearProps:'opacity,transform'
        });
    }
}
$('.next').onclick = () => changeProject(1);
$('.prev').onclick = () => changeProject(-1);
$('#work').addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft') changeProject(-1);
    if (event.key === 'ArrowRight') changeProject(1);
});
let touch;
showcase.addEventListener('touchstart',e => { touch = e.touches[0]; },{passive:true});
showcase.addEventListener('touchend',e => {
    if (!touch) return;
    const dx = touch.clientX - e.changedTouches[0].clientX;
    const dy = touch.clientY - e.changedTouches[0].clientY;
    if (Math.abs(dx) > Math.max(55, Math.abs(dy)*1.3)) changeProject(Math.sign(dx));
    touch = null;
});

for (const button of all('[data-modal]')) {
    const modal = document.getElementById(button.dataset.modal);
    button.onclick = () => {
        modal.showModal();
        if (animate()) gsap.fromTo(modal,{opacity:0,y:24,rotation:-3},{opacity:1,rotation:0,y:0,duration:.5,ease:'power3.out'});
    };
    modal.onclick = e => { if (e.target === modal) modal.close(); };
}
let clearNotice;
$('#copy').onclick = async () => {
    const notice = $('.mail [role=status]');
    try {
        await navigator.clipboard.writeText($('.mail a').textContent.trim());
        notice.textContent = $('#copy').dataset.copied;
    } catch {
        notice.textContent = 'Select the email address to copy it.';
    }
    clearTimeout(clearNotice);
    clearNotice = setTimeout(() => { notice.textContent = ''; },2600);
};

function fitHero() {
    const role = $('.signature div');
    role.style.fontSize = '';
    role.style.whiteSpace = 'nowrap';
    if (role.scrollWidth > role.clientWidth) role.style.fontSize = (role.clientWidth / role.scrollWidth) + 'em';
    const hero = $('.hero');
    hero.classList.remove('long');
    const intro = $('.intro').getBoundingClientRect();
    if (innerWidth > 640 && intro.bottom + 16 > $('.base').getBoundingClientRect().top) {
        hero.style.setProperty('--copy-height', Math.ceil((intro.height + 76) / .46) + 'px');
        hero.classList.add('long');
    }
}
document.fonts.ready.then(fitHero);
addEventListener('resize', fitHero);

if (window.gsap && window.ScrollTrigger) {
    gsap.registerPlugin(ScrollTrigger);
    const words = $('.words');
    const sentence = words.textContent;
    words.replaceChildren();
    for (const word of sentence.split(/\s+/)) {
        const span = document.createElement('span');
        span.textContent = word;
        words.append(span,' ');
    }
    gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
        const ease = 'power3.out';
        if (scrollY < 10 && (!location.hash || location.hash==='#home')) {
            gsap.timeline({defaults:{duration:.85,ease,clearProps:'transform,opacity'}})
              .from('h1 svg',{y:55,opacity:0})
              .from('.portrait img',{y:65,opacity:0},.11)
              .from('.intro,.base',{opacity:0,y:24,stagger:.08},.32)
              .from('.print-wrap',{opacity:0,rotation:25,y:-40},.38)
              .from('.signature div,.signature svg,.scribble',{opacity:0,x:-16,stagger:.12},.48);
        }
        const scene = gsap.timeline({scrollTrigger:{
            trigger:'.hero',start:'top top',end:'bottom top',scrub:.5
        }});
        scene.to('h1',{yPercent:-32,ease:'none'},0)
             .to('.portrait',{scale:1.14,transformOrigin:'50% 70%',ease:'none'},0)
             .to('.signature',{y:-45,ease:'none'},0)
             .to('.spark',{rotation:135,ease:'none'},0);
        gsap.from('.showcase',{rotationX:18,scale:.84,y:48,opacity:.2,transformPerspective:900,
            scrollTrigger:{trigger:'#work',start:'top 88%',end:'top 14%',scrub:.6},ease:'power1.out'});
        for (const node of all('.reveal')) {
            gsap.from(node,{opacity:0,y:32,ease,duration:.72,
                scrollTrigger:{trigger:node,start:'top 94%',once:true}});
        }
        gsap.fromTo('.words span',{opacity:.28},{opacity:1,duration:.42,stagger:.12,ease,
            scrollTrigger:{trigger:words,start:'top 85%',end:'bottom 55%',scrub:.45}});
        gsap.to('.dot',{opacity:.45,duration:1.4,ease:'sine.inOut',repeat:-1,yoyo:true});
        const move = gsap.quickTo('.print-wrap','rotation',{duration:.7,ease});
        const tilt = e => move(9 + (e.clientX/innerWidth-.5)*7);
        const reset = () => move(9);
        const hero = $('.hero');
        if (matchMedia('(hover:hover)').matches) {
            hero.addEventListener('pointermove',tilt);
            hero.addEventListener('pointerleave',reset);
        }
        return () => {
            hero.removeEventListener('pointermove',tilt);
            hero.removeEventListener('pointerleave',reset);
        };
    });
    document.fonts.ready.then(() => ScrollTrigger.refresh());
}
