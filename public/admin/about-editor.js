(() => {
    const settings=document.querySelector('#about-settings');
    if(!settings)return;
    const form=settings.closest('form');
    const payload=form.elements.aboutPayload;
    const values=JSON.parse(payload.value);
    const files=JSON.parse(document.querySelector('#saved-songs').dataset.files);
    const sections=[...settings.querySelectorAll('[data-section]')];
    function markChanged(){
        settings.dispatchEvent(new Event('input',{bubbles:true}));
    }
    function bindTrack(row,initial){
        const id=initial.id;
        row.dataset.id=id;
        const mode=row.querySelector('select');
        const file=row.querySelector('[type=file]');
        const listen=row.querySelector('audio');
        const link=row.querySelector('[data-value=url]');
        file.name='song_'+id;
        function preview(){
            if(listen.src.startsWith('blob:'))URL.revokeObjectURL(listen.src);
            const mp3=file.files[0];
            const src=mp3?URL.createObjectURL(mp3):files[id]?'/music.php?file='+files[id]:'';
            listen.hidden=!src;
            if(src)listen.src=src;
            else listen.removeAttribute('src');
            file.setCustomValidity(mp3 && mp3.size>24*1024*1024?'Chọn MP3 tối đa 24 MB.':'');
        }
        file.onchange=preview;
        function changeSource(){
            listen.pause();
            for(const label of row.querySelectorAll('[data-for]'))label.hidden=label.dataset.for!==mode.value;
            file.disabled=mode.value!=='mp3';
            file.required=!file.disabled && !files[id];
            link.disabled=mode.value!=='youtube';
            link.required=!link.disabled;
        }
        mode.onchange=changeSource;
        preview();
        changeSource();
    }
    for(const section of sections){
        const key=section.dataset.section;
        const list=section.querySelector('.entries');
        function refresh(){
            section.querySelector('.number').textContent=list.childElementCount;
            Array.from(list.children).forEach((row,i)=>{
                row.querySelector('[data-dir="-1"]').disabled=i===0;
                row.querySelector('[data-dir="1"]').disabled=i===list.childElementCount-1;
            });
        }
        function add(item){
            const row=section.querySelector('template').content.firstElementChild.cloneNode(true);
            for(const field of row.querySelectorAll('[data-value]'))field.value=item[field.dataset.value]||'';
            if(key==='tracks')bindTrack(row,item);
            row.querySelector('[data-remove]').onclick=()=>{
                if(!confirm('Gỡ mục này khi lưu thay đổi?'))return;
                row.querySelector('audio')?.pause();
                row.remove();
                refresh();
                markChanged();
            };
            for(const btn of row.querySelectorAll('[data-dir]'))btn.onclick=()=>{
                if(btn.dataset.dir==='-1')row.previousElementSibling.before(row);
                else row.nextElementSibling.after(row);
                refresh();
                markChanged();
                row.scrollIntoView({block:'nearest'});
            };
            list.append(row);
            return row;
        }
        values[key].forEach(add);
        refresh();
        section.querySelector('.new-entry').onclick=()=>{
            const id=Array.from(crypto.getRandomValues(new Uint8Array(12)),x=>x.toString(16).padStart(2,'0')).join('');
            const row=add({id,type:'youtube'});
            refresh();
            markChanged();
            row.querySelector('[data-value=title]').focus();
        };
    }
    form.addEventListener('submit',()=>{
        const result={};
        for(const section of sections){
            result[section.dataset.section]=Array.from(section.querySelectorAll('.entry'),row=>{
                const item={};
                if(row.dataset.id)item.id=row.dataset.id;
                for(const field of row.querySelectorAll('[data-value]'))item[field.dataset.value]=field.value.trim();
                return item;
            });
        }
        payload.value=JSON.stringify(result);
    });
})();
