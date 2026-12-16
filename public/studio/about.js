'use strict';
(() => {
    const view=document.querySelector('#profile');
    const one=q=>view.querySelector(q);
    const many=q=>Array.from(view.querySelectorAll(q));
    const toggle=one('.stop-motion');
    const reduced=matchMedia('(prefers-reduced-motion: reduce)');
    const seconds=Number(view.dataset.delay);
    const clock=one('time');
    const local=new Intl.DateTimeFormat('vi-VN',{hour:'2-digit',minute:'2-digit',second:'2-digit',timeZone:clock.dataset.zone});
    const phases=many('.phase'), markers=many('.phase-nav button'), books=many('.reading');
    const historyList=one('.history ol');
    const skills=one('.skill-line');
    const radio=one('.radio');
    let phaseIndex=0,bookIndex=0,still=reduced.matches,previousHash='';
    let animations,progress,clockTick,careerTick,bookTick,slideTween;
    const canAnimate=()=>window.gsap && !still && !document.hidden && view.open;
    const player=radio?createPlayer(radio):null;

    function createPlayer(box){
        const songs=JSON.parse(box.dataset.songs);
        const audio=one('.radio audio'), bar=one('.scrub input'), slot=one('.yt-slot');
        const button=one('.play-song'), mute=one('.silence'), external=one('.watch');
        const status=one('.audio-status');
        let index=0;
        audio.loop=songs.length===1;
        audio.volume=.46;
        const timeText=value=>Number.isFinite(value)?Math.floor(value/60)+':'+String(Math.floor(value%60)).padStart(2,'0'):'0:00';
        function updateTime(){
            const pct=audio.duration?100*audio.currentTime/audio.duration:0;
            bar.value=pct;
            bar.style.setProperty('--pct',pct+'%');
            bar.previousElementSibling.textContent=timeText(audio.currentTime);
            bar.nextElementSibling.textContent=timeText(audio.duration);
            bar.setAttribute('aria-valuetext',timeText(audio.currentTime));
        }
        function updatePlay(){
            box.classList.toggle('playing',!audio.paused);
            button.setAttribute('aria-label',audio.paused?'Phát nhạc':'Tạm dừng nhạc');
        }
        function play(){
            status.textContent='';
            audio.play().catch(error=>{
                if(error.name==='AbortError'||!view.open)return;
                status.textContent=error.name==='NotAllowedError'?view.dataset.blocked:view.dataset.error;
                updatePlay();
            });
        }
        function select(n,start){
            index=(n+songs.length)%songs.length;
            const track=songs[index];
            const video=track.type==='youtube';
            audio.pause();
            audio.removeAttribute('src');
            audio.load();
            slot.replaceChildren();
            slot.hidden=external.hidden=!video;
            for(const el of many('.record-deck,.scrub,.play-song,.silence,.levels'))el.hidden=video;
            status.textContent='';
            if(video){
                const iframe=document.createElement('iframe');
                iframe.title=track.title;
                iframe.allow='autoplay; encrypted-media; picture-in-picture; fullscreen';
                iframe.referrerPolicy='strict-origin-when-cross-origin';
                iframe.src='https://www.youtube-nocookie.com/embed/'+track.src+'?playsinline=1&autoplay='+Number(start)+'&rel=0';
                slot.append(iframe);
                external.href='https://www.youtube.com/watch?v='+track.src;
                external.querySelector('span').textContent=track.title+' · YouTube';
            }else{
                one('.song-info strong').textContent=track.title;
                one('.song-info span').textContent=track.detail;
                audio.preload='metadata';
                audio.src=track.src;
                updateTime();
                if(start)play();
            }
        }
        button.onclick=()=>audio.paused?play():audio.pause();
        mute.onclick=()=>{
            audio.muted=!audio.muted;
            mute.setAttribute('aria-label',audio.muted?'Mở tiếng':'Tắt tiếng');
            mute.firstElementChild.hidden=audio.muted;
            mute.lastElementChild.hidden=!audio.muted;
        };
        bar.oninput=()=>{
            if(Number.isFinite(audio.duration))audio.currentTime=audio.duration*Number(bar.value)/100;
            updateTime();
        };
        one('.previous-song').onclick=()=>select(index-1,true);
        one('.next-song').onclick=()=>select(index+1,true);
        audio.onended=()=>{if(view.open)select(index+1,true);};
        audio.onplay=audio.onpause=updatePlay;
        audio.ontimeupdate=audio.onloadedmetadata=updateTime;
        audio.onerror=()=>{if(audio.hasAttribute('src') && view.open)status.textContent=view.dataset.error;};
        return {
            open:()=>select(index,box.dataset.auto==='1'),
            close:()=>{audio.pause();slot.replaceChildren();}
        };
    }

    // Keep the original nodes and reorder them as the timeline advances.
    function moveJourney(direction){
        if(!historyList || historyList.children.length<2 || slideTween)return;
        const stride=historyList.firstElementChild.getBoundingClientRect().height;
        const previous=direction<0;
        if(previous)historyList.prepend(historyList.lastElementChild);
        const finishSlide=()=>{
            if(!previous)historyList.append(historyList.firstElementChild);
            historyList.style.removeProperty('transform');
            Array.from(historyList.children).forEach((item,i)=>item.classList.toggle('now',i===0));
            slideTween=null;
        };
        if(!canAnimate()){finishSlide();return;}
        slideTween=gsap.fromTo(historyList,{y:previous?-stride:0},{y:previous?0:-stride,duration:.7,ease:'power3.inOut',onComplete:finishSlide});
    }
    if(historyList){
        for(const row of historyList.children)row.title=row.innerText;
        historyList.firstElementChild.classList.add('now');
        if(one('.earlier')){
            one('.earlier').onclick=()=>moveJourney(-1);
            one('.later').onclick=()=>moveJourney(1);
        }
    }
    function setPhase(n,animate=true){
        if(!phases.length)return;
        phaseIndex=n%phases.length;
        phases.forEach((phase,i)=>{
            phase.hidden=i!==phaseIndex;
            markers[i].setAttribute('aria-pressed',String(i===phaseIndex));
        });
        const current=markers[phaseIndex];
        const count=n=>String(n).padStart(2,'0');
        one('.phase-count').textContent=count(phaseIndex+1)+' / '+count(phases.length);
        const parent=current.parentElement;
        parent.scrollLeft=current.offsetLeft-(parent.clientWidth-current.clientWidth)/2;
        progress?.kill();
        if(canAnimate()){
            if(animate)gsap.fromTo(phases[phaseIndex],{opacity:0,y:13},{y:0,opacity:1,duration:.46,clearProps:'opacity,transform',overwrite:true});
            if(phases.length>1)progress=gsap.fromTo(current.querySelector('i'),{scaleX:0},{scaleX:1,duration:seconds,ease:'none',onComplete:()=>setPhase(phaseIndex+1)});
        }
    }
    markers.forEach((el,i)=>el.onclick=()=>setPhase(i));
    function nextBook(){
        if(books.length<2)return;
        books[bookIndex].hidden=true;
        bookIndex=(bookIndex+1)%books.length;
        const target=books[bookIndex];
        target.hidden=false;
        if(canAnimate()){
            gsap.fromTo(target.querySelector('span'),{opacity:0,x:-14},{opacity:1,x:0,duration:.55,clearProps:'opacity,transform'});
            gsap.fromTo(target.querySelector('.book-shape'),{rotationY:-85,y:-12},{rotationY:-18,y:0,duration:.69,ease:'back.out(1.4)',clearProps:'transform'});
        }
    }
    if(one('.next-book'))one('.next-book').onclick=nextBook;

    const initials={javascript:'JS',typescript:'TS',php:'php',mysql:'SQL',git:'Git'};
    for(const skill of skills.children){
        if(skill.querySelector('b').hasChildNodes())continue;
        const label=skill.dataset.tool;
        skill.querySelector('b').textContent=initials[label]||(label.startsWith('react')?'⚛':Array.from(label).slice(0,2).join('').toUpperCase());
    }
    const copy=skills.cloneNode(true);
    copy.setAttribute('aria-hidden','true');
    skills.after(copy);
    function resetMotion(){
        clearInterval(careerTick);
        clearInterval(bookTick);
        progress?.kill();
        slideTween?.progress(1);
        animations?.revert();
        animations=null;
        many('.phase-nav i').forEach(el=>el.style.removeProperty('transform'));
    }
    function setMotion(){
        resetMotion();
        view.classList.toggle('still',still);
        const label=still?'Bật chuyển động':'Tạm dừng chuyển động';
        toggle.title=label;
        toggle.setAttribute('aria-label',label);
        copy.hidden=still;
        setPhase(phaseIndex,false);
        if(!canAnimate())return;
        animations=gsap.context(()=>{
            gsap.to('.on-cloud img',{y:-10,duration:2.6,repeat:-1,yoyo:true,ease:'sine.inOut'});
            gsap.to('.notes,.brackets,.twinkle',{rotation:9,y:-8,duration:1.8,stagger:.38,repeat:-1,yoyo:true,ease:'sine.inOut'});
            gsap.to('.skill-line',{xPercent:-100,repeat:-1,duration:Math.max(10,skills.children.length*2.4),ease:'none'});
        },view);
        if(historyList)careerTick=setInterval(()=>{
            if(!one('.career').matches(':hover,:focus-within'))moveJourney(1);
        },seconds*760);
        bookTick=setInterval(()=>{
            if(books.length && !one('.bookshelf').matches(':hover,:focus-within'))nextBook();
        },seconds*1300);
    }
    toggle.onclick=()=>{entering?.progress(1);still=!still;setMotion();};
    reduced.addEventListener('change',()=>{
        entering?.progress(1);
        still=reduced.matches;
        if(view.open)setMotion();
    });
    document.addEventListener('visibilitychange',()=>{
        if(view.open)setMotion();
    });
    function tick(){clock.textContent=local.format(new Date());}
    let entering,flightCard,origin;
    function finishEntry(){
        if(origin){
            origin.style.visibility='';
            origin.closest('.lanyard').classList.remove('detached');
        }
        flightCard?.remove();
        entering=flightCard=origin=null;
        view.classList.remove('scanning');
        view.style.removeProperty('--radius');
    }
    function flyPass(source,tl){
        // Animate a measured copy in the dialog's top layer. Keep audio in the click event.
        const rect=source.getBoundingClientRect();
        const x=rect.left+rect.width/2, y=rect.top+rect.height/2;
        const centerX=view.clientWidth/2,centerY=view.clientHeight/2;
        const scale=Math.min(248,view.clientWidth*.54,view.clientHeight*.35)/source.offsetWidth;
        origin=source;
        flightCard=document.createElement('div');
        flightCard.className='flight-card';
        flightCard.setAttribute('aria-hidden','true');
        flightCard.inert=true;
        const clone=source.cloneNode(true);
        const reverse=document.createElement('div');
        reverse.className='pass-reverse';
        reverse.textContent=source.querySelector('.role b').textContent;
        flightCard.append(clone,reverse);
        view.append(flightCard);
        const shine=document.createElement('i');
        shine.className='scan-beam';
        clone.append(shine);
        gsap.set(flightCard,{width:source.offsetWidth,height:source.offsetHeight,xPercent:-50,yPercent:-50,x,y,transformPerspective:920});
        source.style.visibility='hidden';
        source.closest('.lanyard').classList.add('detached');
        const end=one('.profile-role img').getBoundingClientRect();

        tl.set(view,{'--radius':'0px'})
          .fromTo(one('.about-bar'),{opacity:0},{opacity:1,duration:.3,clearProps:'opacity'},.86)
          .to(flightCard,{x:centerX,y:centerY,scale,rotation:-7,rotationY:-14,duration:.47,ease:'power3.inOut'},0)
          .to(shine,{top:'110%',duration:.51,ease:'power2.inOut'},.14)
          .to(flightCard,{rotation:3,rotationY:view.dataset.effect==='flip'?360:0,duration:.55,ease:'power2.inOut'},.42)
          .to(view,{'--radius':Math.ceil(Math.hypot(centerX,centerY)+5)+'px',duration:.64,ease:'power3.inOut'},.43)
          .to(flightCard,{x:end.x+end.width/2,y:end.y+end.height/2,rotation:0,scale:end.width/source.offsetWidth,opacity:0,duration:.42,ease:'power3.in'},.74)
          .call(()=>{flightCard?.remove();view.classList.remove('scanning');},[],1.17);
    }
    window.openProfile=source=>{
        if(view.open || document.querySelector('dialog[open]'))return;
        previousHash=location.hash==='#about'?'':location.hash;
        const pass=source?.matches('.id') && window.gsap && !still && view.dataset.effect!=='none';
        if(pass && !document.hidden)view.classList.add('scanning');
        view.showModal();
        view.scrollTop=0;
        if(location.hash!=='#about')history.replaceState(null,'','#about');
        player?.open();
        tick();
        clockTick=setInterval(tick,1000);
        setMotion();
        if(canAnimate()){
            const timeline=gsap.timeline({onComplete:finishEntry});
            entering=timeline;
            if(pass)flyPass(source,timeline);
            else timeline.fromTo(view,{opacity:0},{opacity:1,duration:.28,clearProps:'opacity'});
            timeline.fromTo(many('.sky-text > *,.on-cloud,.panel'),{opacity:0,y:26},{opacity:1,y:0,duration:.58,stagger:.044,ease:'power3.out',clearProps:'transform,opacity'},pass ? .71 : .06);
            if(pass)timeline.timeScale(({fast:1.42,slow:.77})[view.dataset.tempo]||1);
        }
    };
    one('.close-profile').onclick=()=>view.close();
    view.addEventListener('close',()=>{
        entering?.progress(1);
        finishEntry();
        player?.close();
        clearInterval(clockTick);
        resetMotion();
        if(previousHash==='#contact' && !document.body.classList.contains('contacting'))previousHash='';
        if(location.hash==='#about')history.replaceState(null,'',location.pathname+location.search+previousHash);
    });
    function syncHash(){
        if(location.hash==='#about')openProfile();
        else if(view.open)view.close();
    }
    addEventListener('hashchange',syncHash);
    syncHash();
})();
