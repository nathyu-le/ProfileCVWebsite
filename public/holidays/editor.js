'use strict';
(() => {
    const root=document.querySelector('#festivals');
    if(!root)return;
    const list=root.querySelector('#fest-list');
    const tabs=root.querySelector('.fest-tabs');
    const stage=root.querySelector('#fest-preview');
    const state=root.querySelector('#fest-state');
    const input=root.querySelector('[name=holidayData]');
    const art=JSON.parse(root.dataset.art);
    const presets=JSON.parse(root.dataset.presets);
    const cards=()=>Array.from(list.children);
    const fields=card=>Array.from(card.querySelectorAll('[data-f]'));
    const changed=()=>input.dispatchEvent(new Event('input',{bubbles:true}));
    let selected=null;
    function read(card){
        const pack={id:card.id};
        for(const el of fields(card)){
            pack[el.dataset.f]=el.type==='checkbox'?el.checked:el.type==='range'?el.valueAsNumber:el.value.trim();
        }
        return pack;
    }
    function preview(){
        for(const btn of root.querySelectorAll('[data-new-fest]'))btn.disabled=cards().length>=Number(root.dataset.limit);
        if(!selected){
            state.textContent='Chưa có bộ trang trí. Chọn một mẫu để xem thử.';
            stage.dispatchEvent(new CustomEvent('decorate'));
            return;
        }
        const pack=read(selected);
        for(const el of selected.querySelectorAll('[type=range]'))el.previousElementSibling.value=el.value+'%';
        for(const slot of selected.querySelectorAll('[data-slot]')){
            const img=slot.querySelector('img');
            if(!img.hidden)pack[slot.dataset.slot]=img.src;
        }
        const tab=tabs.querySelector('[aria-pressed=true]');
        tab.textContent=pack.name||'Chưa đặt tên';
        tab.classList.toggle('on',pack.enabled);
        state.textContent='Xem thử · '+(!pack.enabled?'Đang tắt':pack.from||pack.to?
            'Bật theo lịch '+(pack.from||'từ trước')+' → '+(pack.to||'không giới hạn'):'Bật liên tục');
        stage.dispatchEvent(new CustomEvent('decorate',{detail:pack}));
    }
    function select(card){
        selected=card;
        for(const row of cards())row.hidden=row!==card;
        for(const tab of tabs.children)tab.setAttribute('aria-pressed',String(tab.dataset.target===card?.id));
        preview();
    }
    function add(pack){
        const card=root.querySelector('template').content.firstElementChild.cloneNode(true);
        card.id=pack.id;
        card.hidden=true;
        for(const el of fields(card)){
            const value=pack[el.dataset.f];
            if(el.type==='checkbox')el.checked=value;
            else el.value=value??'';
        }
        const tab=document.createElement('button');
        tab.type='button';
        tab.textContent=pack.name;
        tab.classList.toggle('on',pack.enabled);
        tab.dataset.target=card.id;
        tab.onclick=()=>select(card);
        tabs.append(tab);
        list.append(card);
        card.querySelector('[data-delete]').onclick=()=>{
            if(!confirm('Xoá bộ trang trí này và ảnh riêng khi lưu thay đổi?'))return;
            for(const img of card.querySelectorAll('img'))if(img.src.startsWith('blob:'))URL.revokeObjectURL(img.src);
            tab.remove();card.remove();select(list.firstElementChild);changed();
        };
        for(const slot of card.querySelectorAll('[data-slot]')){
            const file=slot.querySelector('[type=file]');
            const reset=slot.querySelector('[type=hidden]');
            const img=slot.querySelector('img');
            const remove=slot.querySelector('button');
            file.name=card.id+'_'+slot.dataset.slot;
            reset.name='reset_'+file.name;
            if(art[file.name]){
                img.src=art[file.name];
                img.hidden=remove.hidden=false;
            }
            remove.onclick=()=>{
                file.value='';
                reset.value='1';
                file.dispatchEvent(new Event('change',{bubbles:true}));
                changed();
            };
        }
        return card;
    }
    for(const pack of JSON.parse(input.value)){
        if(/^fest_[a-f0-9]{16}$/.test(pack?.id))add(pack);
    }
    select(list.firstElementChild);
    for(const button of root.querySelectorAll('[data-new-fest]')){
        button.onclick=()=>{
            if(cards().length>=Number(root.dataset.limit))return;
            const id='fest_'+Array.from(crypto.getRandomValues(new Uint8Array(8)),n=>n.toString(16).padStart(2,'0')).join('');
            select(add({...presets[button.dataset.newFest],id,enabled:false}));
            changed();
        };
    }
    root.querySelector('[data-background]').onclick=()=>stage.parentElement.classList.toggle('night');
    // Read the blob URL after the main editor has prepared its local image preview.
    input.form.addEventListener('change',e=>{
        const file=e.target;
        if(file.type!=='file'||!list.contains(file))return;
        const slot=file.closest('[data-slot]');
        const reset=slot.querySelector('[type=hidden]');
        if(file.files.length)reset.value='0';
        const blank=!file.files.length && (!art[file.name]||reset.value==='1');
        slot.querySelector('img').hidden=slot.querySelector('button').hidden=blank;
        preview();
    });
    list.addEventListener('input',e=>{if(e.target.hasAttribute('data-f'))preview()});
    list.addEventListener('invalid',e=>select(e.target.closest('.fest-card')),true);
    input.form.addEventListener('submit',()=>{input.value=JSON.stringify(cards().map(read))});
})();
