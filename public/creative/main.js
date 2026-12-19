'use strict';
(() => {
    const one = selector => document.querySelector(selector);
    const all = selector => [...document.querySelectorAll(selector)];
    const motion = matchMedia('(prefers-reduced-motion: no-preference)');
    const hasGSAP = !!(window.gsap && window.ScrollTrigger);
    const menu = one('.menu');
    const nav = one('#nav');
    const setMenu = open => {
        menu.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('open', open);
    };
    menu.onclick = () => setMenu(!nav.classList.contains('open'));
    document.addEventListener('click', e => {
        if (!menu.contains(e.target)) setMenu(false);
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && nav.classList.contains('open')) {
            e.preventDefault();
            setMenu(false);
            menu.focus();
        }
    });
    document.addEventListener('focusin', e => {
        if (!e.target.closest('header')) setMenu(false);
    });
    matchMedia('(max-width:860px)').addEventListener('change', () => setMenu(false));
    for (const button of all('[data-dialog]')) {
        const dialog = document.getElementById(button.dataset.dialog);
        button.onclick = () => dialog.showModal();
        dialog.onclick = e => {
            if (e.target !== dialog) return;
            const rect = dialog.getBoundingClientRect();
            if (e.clientX<rect.left || e.clientX>rect.right || e.clientY<rect.top || e.clientY>rect.bottom) dialog.close();
        };
    }

    const clock = one('time');
    if (clock) {
        const format = new Intl.DateTimeFormat('en-GB', {
            timeZone: clock.dataset.zone, hour:'2-digit', minute:'2-digit'
        });
        const tick = () => clock.textContent = format.format(new Date());
        tick();
        setInterval(tick, 10000);
    }

    // Short synthesized key sounds only after opt-in. No audio downloads.
    const audio = one('.audio');
    let context;
    function chime(notes) {
        if (!context || audio.getAttribute('aria-pressed') !== 'true') return;
        notes.forEach((tone, i) => {
            const osc = context.createOscillator();
            const gain = context.createGain();
            const start = context.currentTime + i * .074;
            osc.frequency.value = tone;
            osc.type = 'triangle';
            gain.gain.setValueAtTime(.0001, start);
            gain.gain.exponentialRampToValueAtTime(.068, start + .012);
            gain.gain.exponentialRampToValueAtTime(.0001, start + .23);
            osc.connect(gain).connect(context.destination);
            osc.start(start);
            osc.stop(start + .25);
        });
    }
    if (audio) {
        if (!window.AudioContext) audio.hidden = true;
        audio.onclick = () => {
            context ??= new AudioContext();
            context.resume();
            const on = audio.getAttribute('aria-pressed') === 'false';
            audio.setAttribute('aria-pressed', String(on));
            audio.querySelector('b').textContent = on ? 'on' : 'off';
            chime([392, 523, 659]);
        };
        for (const link of all('a,.menu,summary')) link.addEventListener('click', () => chime([440]));
    }

    for (const button of all('.mode,.nav-mode,.key-code')) button.addEventListener('click', () => chime([440,659,880]));
    const character = one('.character');
    const speech = one('.speech');
    const hint = one('.hint');
    const lines = [speech.textContent, 'console.log("👋")', 'Coffee first. Then code.', 'It works on my machine!'];
    let line = 0, hideSpeech;
    character.onclick = () => {
        clearTimeout(hideSpeech);
        speech.textContent = lines[line++ % lines.length];
        speech.hidden = false;
        hint.hidden = true;
        chime([523, 659, 784, 1047]);
        if (motion.matches && hasGSAP) {
            gsap.fromTo(speech, {scale:0,rotation:-9}, {scale:1,rotation:5,duration:.54,transformOrigin:'bottom left',ease:'back.out(2)',overwrite:true});
            const symbols = ['{ }', '</>', '=>', '++', 'λ', '✦', '[ ]', '01'];
            symbols.forEach((token,i) => {
                const span = document.createElement('span');
                span.className = 'particle';
                span.textContent = token;
                span.setAttribute('aria-hidden','true');
                character.append(span);
                const angle = Math.PI * (i + .4) / symbols.length;
                const dx = Math.cos(angle), dy = Math.sin(angle);
                gsap.fromTo(span, {left:50 + dx*20+'%', top:42 - dy*24+'%', scale:.45}, {
                    left:50 + dx*48+'%', top:40 - dy*56+'%',rotation:dx*48,scale:1,
                    duration:.86, delay:i*.025, ease:'power2.out'
                });
                gsap.to(span,{opacity:0,delay:.42+i*.025,duration:.42,onComplete:()=>span.remove()});
            });
        }
        hideSpeech = setTimeout(() => {
            speech.hidden = true;
            hint.hidden = false;
        }, 2600);
    };

    const deck = one('.deck');
    if (deck) {
        const cards = all('article');
        const filters = all('.filters button');
        const pager = one('.paging');
        let list = cards;
        let current = 0;
        const number = n => String(n).padStart(2,'0');
        function show(index) {
            const n = list.length;
            current = (index + n) % n;
            const active = list[current];
            const left = n>2 ? list[(current+n-1)%n] : null;
            const right = n>1 ? list[(current+1)%n] : null;
            for (const card of cards) {
                card.inert = card !== active;
                if (card === left) card.dataset.side = 'left';
                else if (card === right) card.dataset.side = 'right';
                else delete card.dataset.side;
            }
            one('.side.left').hidden = !left;
            one('.side.right').hidden = !right;
            pager.hidden = n < 2;
            pager.querySelector('output').textContent = number(current+1)+' / '+number(n);
            deck.setAttribute('aria-label', active.querySelector('h3').textContent + (n>1 ? ', use left and right arrow keys' : ''));
            if (hasGSAP) ScrollTrigger.refresh();
        }
        function step(dir) {
            if (list.length < 2) return;
            show(current + dir);
            chime([dir > 0 ? 659 : 494]);
        }
        one('.side.left').onclick = one('.prev').onclick = () => step(-1);
        one('.side.right').onclick = one('.next').onclick = () => step(1);
        for (const filter of filters) filter.onclick = () => {
            const tag = filter.dataset.tech;
            list = cards.filter(card => !tag || card.dataset.stack.split('·').map(s=>s.trim()).includes(tag));
            for (const button of filters) button.setAttribute('aria-pressed',String(button===filter));
            show(0);
            chime([523]);
        };
        deck.addEventListener('keydown', e => {
            if (!['ArrowLeft','ArrowRight'].includes(e.key)) return;
            e.preventDefault();
            deck.focus({preventScroll:true});
            step(e.key === 'ArrowLeft' ? -1 : 1);
        });
        let lastWheel = 0;
        deck.addEventListener('wheel', e => {
            if (list.length<2 || Math.abs(e.deltaX)<=Math.abs(e.deltaY) || e.ctrlKey) return;
            e.preventDefault();
            const now = performance.now();
            if (now-lastWheel>220 && Math.abs(e.deltaX)>=4) step(Math.sign(e.deltaX));
            if (Math.abs(e.deltaX)>=4) lastWheel = now;
        },{passive:false});
        // Preserve native vertical scrolling and links on taps.
        let start, swiped = false;
        deck.addEventListener('pointerdown', e => {
            if (!e.isPrimary || e.button !== 0) return;
            start = {x:e.clientX,y:e.clientY,id:e.pointerId};
            swiped = false;
        });
        deck.addEventListener('dragstart', e => e.preventDefault());
        deck.addEventListener('pointercancel', () => start = null);
        window.addEventListener('pointerup', e => {
            if (!start || start.id !== e.pointerId) return;
            const dx = e.clientX-start.x, dy = e.clientY-start.y;
            start = null;
            if (list.length > 1 && Math.abs(dx)>42 && Math.abs(dx)>Math.abs(dy)*1.4) {
                swiped = true;
                step(dx<0 ? 1 : -1);
            }
        });
        deck.addEventListener('click', e => {
            if (swiped && e.detail) {
                e.preventDefault();
                e.stopPropagation();
            }
        },true);
        show(0);
    }

    const stack = one('.stack');
    const headline = one('h1');
    function measure() {
        const mobile = matchMedia('(max-width:720px)').matches;
        const limit = mobile ? one('.stage').clientWidth*.89 : one('.lead').clientWidth*.94;
        headline.style.fontSize = '';
        const width = Math.max(...all('h1 b').map(b => b.offsetWidth));
        if (width > limit) headline.style.fontSize = parseFloat(getComputedStyle(headline).fontSize)*limit/width+'px';
        if (stack) {
            const belt = stack.parentElement;
            const distance = stack.offsetWidth;
            while (belt.children.length > 1) belt.lastChild.remove();
            if (!distance || !motion.matches) return;
            for (let i=0; i < Math.ceil(window.innerWidth/distance); i++) {
                const copy = stack.cloneNode(true);
                copy.setAttribute('aria-hidden','true');
                belt.append(copy);
            }
            belt.style.setProperty('--distance',distance+'px');
            belt.style.setProperty('--duration',distance/65+'s');
            belt.classList.add('loop');
        }
    }
    document.fonts.ready.then(measure);
    let resizeFrame;
    window.addEventListener('resize', () => {
        cancelAnimationFrame(resizeFrame);
        resizeFrame = requestAnimationFrame(measure);
    });
    motion.addEventListener('change',measure);
    if (!hasGSAP) return;
    gsap.registerPlugin(ScrollTrigger);
    for(const detail of all('.steps details')) detail.addEventListener('toggle',()=>ScrollTrigger.refresh());
    for (const link of all('nav a')) {
        ScrollTrigger.create({
            trigger:link.hash,start:'top 32%',end:'bottom 32%',
            onToggle:self=>{
                if (self.isActive) link.setAttribute('aria-current','location');
                else link.removeAttribute('aria-current');
            }
        });
    }
    gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
        const enter = gsap.timeline({defaults:{ease:'power3.out'}});
        enter.from('.figure',{yPercent:18,opacity:0,duration:.86})
            .from('h1 b',{yPercent:120,stagger:.1,duration:.78},.06)
            .from('.intro,.terminal,.hint,.spark',{opacity:0,y:15,duration:.56,stagger:.09},.22);
        gsap.to('.figure',{yPercent:17,ease:'none',scrollTrigger:{
            trigger:'.hero',start:'top top',end:'bottom top',scrub:.6
        }});
        gsap.from('.keycap',{opacity:0,y:55,scale:.5,stagger:.12,duration:.85,ease:'back.out(1.6)',delay:.18});
        gsap.to('.orbit',{rotation:-32,scale:1.16,ease:'none',scrollTrigger:{
            trigger:'.hero',start:'top top',end:'bottom top',scrub:.4
        }});
        if (deck) {
            gsap.from('.laptop',{xPercent:-15,opacity:0,duration:1,ease:'power3.out',
                scrollTrigger:{trigger:'.showcase',start:'top 72%'}});
            gsap.from(deck,{y:80,rotate:6,opacity:0,duration:.88,ease:'power3.out',
                scrollTrigger:{trigger:deck,start:'top 95%'}});
        }
        for (const group of ['.bio','.steps details','#contact>div','.compose']) {
            if (one(group)) gsap.from(group,{opacity:0,y:36,stagger:.1,duration:.7,ease:'power2.out',
                scrollTrigger:{trigger:group,start:'top 94%'}});
        }
        const hero = one('.hero');
        const moveSpark = gsap.quickTo('.spark','x',{duration:.6,ease:'power2.out'});
        const moveHint = gsap.quickTo('.hint','x',{duration:.6,ease:'power2.out'});
        const eyes = one('.gaze');
        const pupils = one('.irises');
        function lookAt(x,y) {
            if (!eyes) return;
            const rect = eyes.getBoundingClientRect();
            const dx = (x - rect.left) / rect.width - .51;
            const dy = (y - rect.top) / rect.height - .34;
            // Bound both eyes to an ellipse so they stay within the eyelids.
            const radius = Math.sqrt(.11 + dx*dx + dy*dy);
            eyes.classList.add('active');
            gsap.to(pupils,{x:dx/radius*47,y:dy/radius*21,duration:.24,ease:'power2.out',overwrite:true});
        }
        const reset = () => {
            eyes?.classList.remove('active');
            moveSpark(0);
            moveHint(0);
            hero.style.removeProperty('--light');
        };
        const follow = e => {
            if(e.pointerType!=='mouse')return;
            if (!document.body.classList.contains('code-mode')) lookAt(e.clientX,e.clientY);
            const x = (e.clientX / window.innerWidth - .5)*36;
            moveSpark(x);
            moveHint(-x);
            hero.style.setProperty('--light',50+x*.5+'%');
        };
        hero.addEventListener('pointermove',follow);
        hero.addEventListener('pointerleave',reset);
        return () => {
            hero.removeEventListener('pointermove',follow);
            hero.removeEventListener('pointerleave',reset);
            eyes?.classList.remove('active');
            hero.style.removeProperty('--light');
        };
    });
})();
