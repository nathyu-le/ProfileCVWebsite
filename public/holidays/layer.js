'use strict';
(() => {
    const TAU = Math.PI*2;
    const random = (a,b) => a+Math.random()*(b-a);
    const cold = ['#75d9ff','#ffffff','#c1f8ff','#6d9dff'];
    const warm = ['#fff1b2','#ffc0de','#ffedec','#ffbf75'];
    function circle(c,x,y,r,fill) {
        c.beginPath();
        c.arc(x,y,r,0,TAU);
        c.fillStyle=fill;
        c.fill();
    }
    function frost(c,r) {
        c.save();
        c.lineCap='round';
        c.strokeStyle='#f7ffff';
        c.lineWidth=r*.105;
        c.beginPath();
        for(let i=0;i<6;i++){
            c.rotate(Math.PI/3);
            c.moveTo(0,0); c.lineTo(0,-r);
            for(const d of [-1,1]){
                c.moveTo(0,-r*.53); c.lineTo(d*r*.25,-r*.78);
            }
        }
        c.stroke();
        c.restore();
    }
    function sparkle(c,r) {
        c.beginPath();
        c.moveTo(0,-r);
        for(let i=0;i<4;i++){
            c.quadraticCurveTo(.08*r,-.08*r,r,0);
            c.rotate(Math.PI/2);
        }
        c.fillStyle='#fff';
        c.fill();
    }
    // Each ornament is drawn around its hanging point in local coordinates.
    function bauble(c,r) {
        c.scale(r/40,r/40);
        const glass=c.createRadialGradient(-15,-19,0,0,0,41);
        for(const [at,color] of [[0,'#eeffff'],[.28,'#8cf0ff'],[.62,'#298aff'],[.87,'#0a48b9'],[1,'#74c9ff']])glass.addColorStop(at,color);
        c.fillStyle='#dbf4ff';
        c.fillRect(-8,-45,16,9);
        c.fillStyle='#77afff';
        for(let i=-6;i<=6;i+=4)c.fillRect(i,-44,2,7);
        circle(c,0,0,40,glass);
        c.strokeStyle='#d7fbff';
        c.lineWidth=1.5;
        c.stroke();
        c.rotate(.22);
        c.translate(4,4);
        frost(c,23);
        c.fillStyle='#ffffffbc';
        c.beginPath();c.ellipse(-20,-23,10,5,-.62,0,TAU);c.fill();
        for(const [x,y] of [[20,-21],[-26,13],[13,26]])circle(c,x,y,1.7,'#ecfcff');
    }
    function star(c,r) {
        c.lineJoin='round';
        c.beginPath();
        for(let i=0;i<10;i++){
            const a=i*TAU/10,dist=i%2?.53*r:r;
            c.lineTo(Math.sin(a)*dist,-Math.cos(a)*dist);
        }
        c.closePath();
        const light=c.createLinearGradient(0,-r*.55,r*.4,r);
        light.addColorStop(0,'#ffffff');light.addColorStop(.48,'#aaefff');light.addColorStop(1,'#3479ff');
        c.fillStyle=light;c.fill();
        c.lineWidth=.11*r;c.strokeStyle='#efffff';c.stroke();
        sparkle(c,.35*r);
    }
    function lantern(c,r) {
        c.scale(r/40,r/40);
        const silk=c.createRadialGradient(-9,-4,0,0,0,42);
        silk.addColorStop(0,'#fff5ad');silk.addColorStop(.52,'#ffb9aa');silk.addColorStop(1,'#db497b');
        c.fillStyle='#ffda82';c.fillRect(-15,-49,30,8);c.fillRect(-15,41,30,8);
        for(let i=-4;i<=4;i+=2)c.fillRect(i,48,1.5,20-Math.abs(i));
        c.fillStyle=silk;c.beginPath();c.ellipse(0,0,40,43,0,0,TAU);c.fill();
        c.strokeStyle='#fff4c6';c.lineWidth=1.5;
        for(const w of [14,30,40]){c.beginPath();c.ellipse(0,0,w,43,0,0,TAU);c.stroke()}
        c.fillStyle='#fff8da';
        for(let i=0;i<5;i++){c.rotate(TAU/5);circle(c,0,-9,7,'#fff6e2')}
        circle(c,0,0,5,'#ffa50b');
    }

    function decorate(canvas,config,preview=false) {
        const ctx=canvas.getContext('2d');
        const still=matchMedia('(prefers-reduced-motion: reduce)');
        let width=0,height=0,dots=[],time=0,wind=0,frame=0,last=0,visible=false;
        const colors=config.trim==='lantern'||config.particle==='petal'?warm:cold;
        const images={};
        let disposed=false;
        for(const key of ['left','right','flake']){
            if(!config[key])continue;
            const img=new Image();
            img.onload=()=>{
                if(disposed)return;
                const sprite=document.createElement('canvas');
                const scale=Math.min(1,(key==='flake'?84:360)/Math.max(img.width,img.height));
                sprite.width=Math.max(1,Math.round(img.width*scale));
                sprite.height=Math.max(1,Math.round(img.height*scale));
                sprite.getContext('2d').drawImage(img,0,0,sprite.width,sprite.height);
                images[key]=sprite;
                draw(0);
            };
            img.src=config[key];
        }
        function resize() {
            width=canvas.clientWidth;
            height=canvas.clientHeight;
            const ratio=Math.min(devicePixelRatio,1.6,Math.sqrt(3800000/Math.max(1,width*height)));
            canvas.width=Math.round(width*ratio);
            canvas.height=Math.round(height*ratio);
            ctx.setTransform(ratio,0,0,ratio,0,0);
            const count=Math.min(185,Math.round(config.density*(preview ? .76 : Math.min(2.4,.52+width*height/970000))));
            dots=Array.from({length:count},(_,i)=>({
                x:Math.random(),y:Math.random(),depth:random(.35,1),phase:random(0,TAU),spin:random(-1.4,1.4),color:colors[i%4]
            }));
            draw(0);
        }
        function cable(s) {
            const count=Math.max(2,Math.round(width/(s*235)));
            const w=width/count;
            ctx.lineWidth=1.25*s;
            ctx.strokeStyle='#89cfffbc';
            for(let i=0;i<count;i++){
                const start=i*w;
                ctx.beginPath();ctx.moveTo(start,-2);
                ctx.quadraticCurveTo(start+w*.5,31*s,start+w,-2);ctx.stroke();
                for(let n=0;n<7;n++){
                    const k=i*7+n, t=(n+.5)/7;
                    const x=start+t*w,y=62*s*t*(1-t)-2;
                    ctx.save();ctx.translate(x,y);ctx.rotate(.39*(1-2*t)+.09*Math.sin(time*1.3+k));
                    const color=colors[k%4];
                    ctx.fillStyle='#70b4ef';ctx.fillRect(-2*s,-s,4*s,5*s);
                    ctx.globalAlpha*=.79+.21*Math.cos(time*2.1+k*1.7);
                    ctx.shadowColor=color;ctx.shadowBlur=9*s;
                    ctx.fillStyle=color;ctx.beginPath();ctx.ellipse(0,7*s,3*s,4.7*s,0,0,TAU);ctx.fill();
                    circle(ctx,-s,6*s,1.25*s,'#fff');ctx.restore();
                }
            }
        }
        function corner(side,s) {
            const left=side==='left',img=images[side],dir=left?1:-1;
            if(!img && config.trim==='none')return;
            const swing=(1+config.wind/50)*.026;
            const legacy=canvas.dataset.layout==='v1'||canvas.dataset.layout==='v2';
            const compact=legacy && width<860;
            const offset=legacy?(compact?57:44):0;
            function hang(pos,length,r,paint) {
                ctx.save();
                ctx.translate(left?pos*s:width-pos*s,offset);
                ctx.scale(s,s);
                ctx.rotate(swing*Math.sin(time*1.38+pos)+wind*.012);
                ctx.strokeStyle=colors[1];ctx.lineWidth=1.25;
                ctx.beginPath();ctx.moveTo(0,-offset/s);ctx.lineTo(0,length);ctx.stroke();
                for(let j=23;j<length-r-6;j+=21)circle(ctx,0,j,1.9,colors[2]);
                ctx.translate(0,length);
                ctx.shadowColor='#003b974f';ctx.shadowBlur=5*s;ctx.shadowOffsetY=2;
                paint(ctx,r);
                ctx.restore();
            }
            if(img){
                const scale=Math.min(108/img.width,138/img.height)*s;
                const w=img.width*scale,h=img.height*scale;
                ctx.save();ctx.translate(left?8*s:width-8*s,legacy?70:(config.lights?23*s:6*s));
                ctx.rotate(dir*.035*Math.sin(time*1.25));
                ctx.drawImage(img,left?0:-w,0,w,h);ctx.restore();
                return;
            }
            if(compact){
                hang(43,42,config.trim==='lantern'?19:23,config.trim==='lantern'?lantern:bauble);
            }else if(config.trim==='lantern'){
                hang(39,legacy?64:97,30,lantern);hang(94,legacy?42:52,16,lantern);
            }else{
                hang(40,legacy?68:(left?110:101),31,bauble);
                hang(94,legacy?41:(left?57:68),20,star);
                if(!legacy)hang(132,38,9,sparkle);
            }
        }
        function draw(dt) {
            if(!width || !height)return;
            time+=dt;
            ctx.clearRect(0,0,width,height);
            const s=Math.min(1.35,width/1160,height/590);
            const scale=(preview?Math.min(.83,width/700):Math.max(.46,s))*config.size/100;
            ctx.save();
            // Tuck the hanging ornaments away as the reader scrolls into the content.
            const lift=preview?0:Math.min(300*scale+80,window.scrollY);
            ctx.translate(0,-lift);
            if(config.lights)cable(Math.min(1.23,Math.max(.62,scale)));
            corner('left',scale);corner('right',scale);
            ctx.restore();
            if(config.particle==='none' && !images.flake)return;
            const breeze=config.wind/100;
            wind*=Math.exp(-3*dt);
            const drift=(Math.sin(time*.71)*33+Math.cos(time*.31)*42+wind*100)*breeze;
            const flake=images.flake;
            dots.forEach((p,i)=>{
                const a=time*1.3+p.phase;
                const size=(.42+p.depth*.7)*(preview ? .77 : width<650 ? .8 : 1)*config.size/100;
                p.y+=dt*(16+p.depth*43)/(height+52);
                p.x+=dt*(drift*p.depth+Math.sin(a)*10)/(width+52);
                if(p.y>1){p.y-=1;p.x=Math.random()}
                p.x=(p.x+1)%1;
                const x=p.x*(width+52)-26,y=p.y*(height+52)-26;
                ctx.save();ctx.translate(x,y);
                ctx.globalAlpha=(.35+.53*p.depth)*(.9+.1*Math.sin(a*2));
                ctx.scale(size,size);
                ctx.rotate(p.phase+time*p.spin*(flake ? .27 : .64));
                if(flake){
                    const k=25/Math.max(flake.width,flake.height),w=flake.width*k,h=flake.height*k;
                    ctx.drawImage(flake,-w/2,-h/2,w,h);
                }else if(config.particle==='petal'){
                    ctx.scale(1,.7+.3*Math.cos(a));
                    ctx.fillStyle=p.color;ctx.beginPath();ctx.moveTo(-8,0);
                    ctx.bezierCurveTo(-3,-8,6,-6,8,-2);ctx.lineTo(5,0);ctx.lineTo(8,2);
                    ctx.bezierCurveTo(6,6,-3,8,-8,0);ctx.fill();
                }else if(config.particle==='confetti'){
                    ctx.fillStyle=p.color;ctx.fillRect(-3,-5,6*Math.sin(a),10);
                }else if(config.particle==='spark'||i%13===0){
                    ctx.shadowBlur=4;ctx.shadowColor='#2087ff';sparkle(ctx,4+2*Math.sin(a));
                }else if(i%8===0){
                    ctx.shadowBlur=3;ctx.shadowColor='#369fff';frost(ctx,7);
                }else{
                    circle(ctx,0,0,1.3+p.depth*1.55,i%3?'#fff':'#99e2ff');
                }
                ctx.restore();
            });
        }
        function tick(now) {
            if(now-last>=32){draw(Math.min((now-last)/1000,.06));last=now}
            frame=requestAnimationFrame(tick);
        }
        function refresh() {
            cancelAnimationFrame(frame);
            last=performance.now();
            if(!visible||document.hidden)return;
            if(still.matches)draw(0);
            else frame=requestAnimationFrame(tick);
        }
        function gust(e) {
            if(!still.matches && e.pointerType==='mouse')wind=Math.max(-1.7,Math.min(1.7,wind+e.movementX*.009));
        }
        function scroll() {if(still.matches)draw(0)}
        const sizeObserver=new ResizeObserver(resize);
        const observer=new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;refresh()});
        sizeObserver.observe(canvas);
        observer.observe(canvas);
        const bindings=new AbortController();
        const options={passive:true,signal:bindings.signal};
        document.addEventListener('visibilitychange',refresh,options);
        still.addEventListener('change',refresh,options);
        window.addEventListener('pointermove',gust,options);
        if(!preview)window.addEventListener('scroll',scroll,options);
        return ()=>{
            bindings.abort();observer.disconnect();sizeObserver.disconnect();cancelAnimationFrame(frame);
            disposed=true;
        };
    }
    const canvas=document.querySelector('canvas[data-festive]');
    if(canvas)decorate(canvas,JSON.parse(canvas.dataset.festive));
    const stage=document.querySelector('#fest-preview');
    if(stage){
        let stop;
        stage.addEventListener('decorate',event=>{
            stop?.();
            stop=event.detail?decorate(stage,event.detail,true):null;
            if(!stop)stage.getContext('2d').clearRect(0,0,stage.width,stage.height);
        });
    }
})();
