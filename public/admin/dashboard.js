'use strict';
(()=>{
    const $=(q,el=document)=>el.querySelector(q);
    const all=(q,el=document)=>[...el.querySelectorAll(q)];
    const editor=$('#content');
    if(!editor)return;
    const field=name=>editor.elements.namedItem(name);
    const mark=()=>editor.dispatchEvent(new Event('input',{bubbles:true}));
    const picker=$('#icon-dialog'),search=$('input',picker);
    const asset=picker.dataset.src, names=picker.dataset.set.split(' ');
    const values=JSON.parse(field('customData').value);
    const music=$('#music-area');
    music.classList.add('box');
    music.append($('.autoplay'),$('[data-section=tracks]'));
    $('details',music).open=true;
    const menu=$('.open-menu'),rail=$('.rail'),veil=$('.veil'),find=$('#find');
    const normalize=s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replaceAll('đ','d');
    function openMenu(visible){
        rail.classList.toggle('visible',visible);
        menu.setAttribute('aria-expanded',String(visible));
        veil.hidden=!visible;
    }
    menu.onclick=()=>openMenu(true);
    veil.onclick=()=>openMenu(false);
    document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!picker.open)openMenu(false);});
    const pages=all('[data-page]');
    function showPage(key,scroll=true){
        if(!pages.some(el=>el.dataset.page===key))key='site';
        for(const page of pages)page.hidden=page.dataset.page!==key;
        for(const a of all('[data-go]'))a.setAttribute('aria-current',a.dataset.go===key?'page':'false');
        $('.save').hidden=['account','inbox'].includes(key);
        $('.view-site').href=key==='contact'||key==='links'?'/?theme=v2#contact':['about','music','skills'].includes(key)?'/?theme=v2#about':key==='v1'?'/?theme=v1':'/';
        openMenu(false);
        find.value='';
        find.oninput();
        if(scroll)window.scrollTo({top:0,behavior:'instant'});
    }
    function jump(el){
        const key=el.closest('[data-page]').dataset.page;
        history.replaceState(null,'','#'+key);
        showPage(key,false);
        for(let d=el.closest('details');d;d=d.parentElement.closest('details'))d.open=true;
        el.scrollIntoView({block:'center',behavior:'instant'});
    }
    let invalid=false;
    editor.addEventListener('invalid',e=>{
        if(invalid)return;
        invalid=true;
        jump(e.target);
        setTimeout(()=>invalid=false);
    },true);
    const results=$('.results');
    find.oninput=()=>{
        const term=normalize(find.value.trim());
        results.replaceChildren();
        results.hidden=!term;
        $('.menu').hidden=!!term;
        if(!term)return;
        for(const el of all('.pane :is(h2,h3,label,summary,[data-pick])')){
            if(el.closest('[hidden]:not(.pane)'))continue;
            const label=el.textContent.trim().replace(/\s+/g,' ');
            const input=$('input:not([type=password]),textarea',el);
            if(!normalize(label+' '+(input?.value||'')).includes(term))continue;
            const item=document.createElement('button');
            item.textContent=$('h2',el.closest('.pane')).textContent+' · '+label.slice(0,62);
            item.onclick=()=>{jump(el);if(el.tagName==='SUMMARY')el.parentElement.open=true;else (input||el).focus({preventScroll:true});};
            results.append(item);
        }
        if(!results.childElementCount)results.textContent='Không tìm thấy mục phù hợp.';
    };
    addEventListener('hashchange',()=>showPage(location.hash.slice(1)));
    $('.menu').onclick=e=>{if(e.target.closest('a'))openMenu(false);};
    showPage(location.hash.slice(1));
    function refreshPreview(){
        $('#project-total').textContent=$('#quantity').textContent;
        for(const el of all('[data-sync]')){
            const key=el.dataset.sync;
            el.textContent=field(key).value.trim() || field(({badgeName:'name',badgeRole:'role',badgeCity:'place'})[key])?.value || '';
        }
        const img=field('passImage');
        const fallback=field('coffee');
        $('.preview-pass img').src=(field('reset_passImage')?.checked || (!img.files.length && !field('reset_passImage'))?fallback:img).parentElement.querySelector('img').src;
        for(const color of all('[data-default]'))color.style.setProperty('--tone',color.value);
    }
    editor.addEventListener('input',()=>{
        $('#dirty').textContent='Chưa lưu';
        $('.success')?.remove();
        requestAnimationFrame(refreshPreview);
    });
    $('#reset-colors').onclick=()=>{for(const el of all('[data-default]'))el.value=el.dataset.default;mark();};
    refreshPreview();
    const library=new Map();
    const create=(name,cls,text)=>{
        const el=document.createElement(name);
        el.className=cls;
        el.textContent=text||'';
        return el;
    };
    function renderIcon(name){
        if(library.has(name)){
            const img=create('img','icon');
            img.alt='';
            img.src=library.get(name).src;
            return img;
        }
        const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');
        const use=document.createElementNS(svg.namespaceURI,'use');
        use.setAttribute('href',asset+'#'+(names.includes(name)?name:'plus'));
        svg.append(use);
        svg.classList.add('icon');
        return svg;
    }
    function repaint(){
        for(const btn of all('[data-pick]')){
            const input=btn.previousElementSibling;
            if(input.value.startsWith('glyph_') && !library.has(input.value))input.value='';
            $('span',btn).replaceChildren(renderIcon(input.value||btn.dataset.pick));
        }
    }
    let target;
    function choose(value){
        target.value=value;
        picker.close();
        repaint();
        mark();
    }
    const aliases={'open-ai':'openai chatgpt chat gpt','openjdk':'java','cplusplus':'c++','csharp':'c#','nodedotjs':'node.js nodejs','nextdotjs':'next.js nextjs','mail':'email thư','map':'địa điểm bản đồ','phone':'điện thoại','music':'nhạc','book':'sách','user':'người','house':'nhà','arrow':'mũi tên','briefcase':'kinh nghiệm','link':'liên kết','spark':'sao','code':'lập trình','github':'git','facebook':'fb','instagram':'ig','youtube':'yt'};
    let category='all';
    function group(name){
        if(library.has(name))return 'mine';
        if(['zalo','line','viber','linktree','gmail'].includes(name))return 'social';
        if(names.indexOf(name)>=names.indexOf('javascript') || ['angular-logo','open-ai-logo','figma-logo','codesandbox-logo','linux-logo','android-logo'].includes(name))return 'tech';
        return name.endsWith('-logo')?'social':'ui';
    }
    for(const btn of all('[data-category]',picker))btn.onclick=()=>{
        category=btn.dataset.category;
        search.value='';
        options();
    };
    function options(){
        for(const btn of all('[data-category]',picker))btn.setAttribute('aria-pressed',String(btn.dataset.category===category));
        const list=$('.icon-options');
        list.replaceChildren();
        const term=normalize(search.value.trim());
        for(const name of [...library.keys(),...names]){
            if(category!=='all' && group(name)!==category)continue;
            const label=library.get(name)?.label||(name==='open-ai-logo'?'ChatGPT':name.replace('-logo',''));
            const tags=Object.entries(aliases).filter(([word])=>name.includes(word)).map(([,tag])=>tag).join(' ');
            if(!normalize(label+' '+tags).includes(term))continue;
            const button=create('button','');
            button.type='button';
            button.title=label;
            button.setAttribute('aria-pressed',String(target.value===name));
            button.append(renderIcon(name),create('small','',label));
            button.onclick=()=>choose(name);
            list.append(button);
        }
        if(!list.childElementCount)list.textContent='Không tìm thấy icon. Bạn có thể tải ảnh riêng lên.';
        list.scrollTop=0;
    }
    search.oninput=options;
    $('.dismiss').onclick=()=>picker.close();
    $('#default-icon').onclick=()=>choose('');
    editor.addEventListener('click',e=>{
        const button=e.target.closest('[data-pick]');
        if(!button)return;
        target=button.previousElementSibling;
        category='all';
        search.value='';
        $('#default-icon').textContent=target.closest('[data-collection=skills]')?'Dùng chữ viết tắt':'Về mặc định';
        options();
        picker.showModal();
        search.focus();
    });
    function addUpload(item,file){
        const row=create('div','upload');
        const preview=create('img','icon');
        preview.alt='';
        const label=create('input','');
        label.type='text';
        label.maxLength=70;
        label.required=true;
        label.setAttribute('aria-label','Tên icon');
        label.value=item.label;
        const remove=create('button','light','Xóa');
        remove.type='button';
        const state={src:item.src,label:item.label};
        label.oninput=()=>{state.label=label.value.trim();};
        file.name=item.id;
        file.hidden=true;
        preview.src=state.src;
        library.set(item.id,state);
        remove.onclick=()=>{
            if(!confirm('Xóa icon này? Các vị trí đang dùng sẽ trở về mặc định khi lưu.'))return;
            if(state.src.startsWith('blob:'))URL.revokeObjectURL(state.src);
            library.delete(item.id);
            row.remove();
            repaint();
            mark();
        };
        row.append(preview,label,file,remove);
        $('.uploads').append(row);
    }
    function upload(forPicker){
        const file=create('input','');
        file.type='file';
        file.accept='image/png,image/webp,image/jpeg';
        file.onchange=()=>{
            const image=file.files[0];
            if(!image)return;
            if(image.size>5242880||!file.accept.split(',').includes(image.type)){
                alert('Hãy dùng PNG, JPEG hoặc WebP tối đa 5 MB.');
                return;
            }
            const id='glyph_'+Array.from(crypto.getRandomValues(new Uint8Array(12)),v=>v.toString(16).padStart(2,'0')).join('');
            addUpload({id,label:image.name.slice(0,70),src:URL.createObjectURL(image)},file);
            if(forPicker)choose(id);
            else mark();
        };
        file.click();
    }
    $('#add-icon').onclick=()=>upload(false);
    $('#pick-upload').onclick=()=>upload(true);
    for(const item of values.library){const empty=document.createElement('input');empty.type='file';addUpload(item,empty);}
    for(const section of all('[data-collection]')){
        const list=$('.entries',section),key=section.dataset.collection;
        function refresh(){
            for(const row of list.children){
                $('[data-dir="-1"]',row).disabled=!row.previousElementSibling;
                $('[data-dir="1"]',row).disabled=!row.nextElementSibling;
            }
        }
        function add(item){
            const row=$('template',section).content.firstElementChild.cloneNode(true);
            for(const el of all('[data-prop]',row)){
                const v=item[el.dataset.prop];
                if(el.type==='checkbox')el.checked=!!v;
                else if(v)el.value=v;
            }
            $('[data-icon-value]',row).value=item.icon||'';
            if(key==='skills'){
                const color=$('[type=color]',row),use=$('[type=checkbox]',row);
                use.checked=!!item.color;
                color.disabled=!use.checked;
                use.onchange=()=>color.disabled=!use.checked;
            }
            for(const btn of all('[data-dir]',row))btn.onclick=()=>{
                if(btn.dataset.dir==='1')row.nextElementSibling.after(row);
                else row.previousElementSibling.before(row);
                refresh();mark();row.scrollIntoView({block:'nearest'});
            };
            $('[data-remove]',row).onclick=()=>{if(confirm('Gỡ mục này khi lưu?')){row.remove();refresh();mark();}};
            list.append(row);
            return row;
        }
        values[key].forEach(add);
        refresh();
        $('.append',section).onclick=()=>{
            const row=add({visible:true});
            refresh();repaint();mark();$('[data-prop=label]',row).focus();
        };
    }
    editor.addEventListener('icons',repaint);
    repaint();
    editor.addEventListener('submit',()=>{
        const payload={library:Array.from(library,([id,s])=>({id,label:s.label}))};
        for(const section of all('[data-collection]')){
            payload[section.dataset.collection]=all('.entry',section).map(row=>{
                const item={icon:$('[data-icon-value]',row).value};
                for(const el of all('[data-prop]',row))item[el.dataset.prop]=el.type==='checkbox'?el.checked:el.disabled?'':el.value.trim();
                return item;
            });
        }
        field('customData').value=JSON.stringify(payload);
    });
})();
