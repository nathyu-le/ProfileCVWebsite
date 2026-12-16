'use strict';
// The browser's own validation messages follow its UI language.
document.addEventListener('invalid',event=>{
    const field=event.target, validity=field.validity;
    if(validity.customError)return;
    const message=validity.valueMissing?'Vui lòng điền mục này.':
        validity.tooShort?'Vui lòng nhập ít nhất '+field.minLength+' ký tự.':
        field.type==='email'?'Vui lòng nhập địa chỉ email hợp lệ.':
        field.type==='url'?'Vui lòng nhập liên kết hợp lệ.':'Vui lòng kiểm tra lại giá trị này.';
    field.setCustomValidity(message);
    setTimeout(()=>{if(field.validationMessage===message)field.setCustomValidity('');});
},true);
const form = document.querySelector('#content');
if (form) {
    const list=document.querySelector('#project-list'), data=document.querySelector('#list-data');
    const covers=JSON.parse(list.dataset.covers);
    const projectRows=()=>Array.from(list.children);
    let dirty = false;
    function refresh(){
        const rows=projectRows();
        document.querySelector('#quantity').textContent=rows.length;
        rows.forEach((row,i)=>{
            row.querySelector('.number').textContent=String(i+1).padStart(2,'0');
            row.querySelector('[data-move="-1"]').disabled=i===0;
            row.querySelector('[data-move="1"]').disabled=i===rows.length-1;
        });
    }
    function add(item){
        const row=document.querySelector('#project-card').content.firstElementChild.cloneNode(true);
        const field=key=>row.querySelector('[data-key="'+key+'"]');
        row.dataset.id=item.id;
        row.querySelector('img').src=covers[item.id]||'/assets/project.svg';
        row.querySelector('[type=file]').name=item.id;
        row.querySelector('[type=checkbox]').name='reset_'+item.id;
        for(const el of row.querySelectorAll('[data-key]')) el.value=item[el.dataset.key]||(el.dataset.key==='plain'?'no':'');
        row.querySelector('[data-icon-value]').value=item.icon||'';
        function sync(){
            row.querySelector('.project-name').textContent=field('title').value.trim()||'Dự án mới';
            const demo=field('mode').value==='demo';
            row.querySelector('.kind').textContent=demo?'Bản chạy thử':'Mã nguồn';
            field('demo').required=demo;
            field('source').required=!demo;
        }
        sync();
        row.addEventListener('input',sync);
        for(const button of row.querySelectorAll('[data-move]')) button.onclick=()=>{
            if(button.dataset.move==='1') row.nextElementSibling.after(row);
            else row.previousElementSibling.before(row);
            form.dispatchEvent(new Event('input',{bubbles:true}));
            refresh();
            row.scrollIntoView({block:'nearest'});
        };
        row.querySelector('[data-remove]').onclick=()=>{
            if(!confirm('Gỡ dự án này khỏi cả hai giao diện khi lưu?'))return;
            row.remove();
            form.dispatchEvent(new Event('input',{bubbles:true}));
            refresh();
        };
        list.append(row);
        form.dispatchEvent(new Event('icons'));
        return row;
    }
    JSON.parse(data.value).forEach(add);
    refresh();
    document.querySelector('#add').onclick=()=>{
        const id='cover_'+Array.from(crypto.getRandomValues(new Uint8Array(12)),x=>x.toString(16).padStart(2,'0')).join('');
        const row=add({id,mode:'demo'});
        form.dispatchEvent(new Event('input',{bubbles:true}));
        refresh();
        row.open=true;
        row.querySelector('input').focus();
        row.scrollIntoView({block:'start',behavior:'smooth'});
    };
    form.addEventListener('input', () => {dirty=true;});
    form.addEventListener('invalid', e=>{for(let d=e.target.closest('details');d;d=d.parentElement.closest('details'))d.open=true;},true);
    form.addEventListener('submit', () => {
        const projects=projectRows().map(row=>{
            const item={id:row.dataset.id,icon:row.querySelector('[data-icon-value]').value};
            for(const el of row.querySelectorAll('[data-key]')) item[el.dataset.key]=el.value.trim();
            return item;
        });
        data.value=JSON.stringify(projects);
        // Skip empty multipart fields so PHP's part limit only affects actual uploads.
        const files=Array.from(form.querySelectorAll('[type=file]:enabled'));
        files.forEach(input=>input.disabled=!input.files.length);
        form.elements.uploadCount.value=files.filter(input=>input.files.length).length;
        dirty=false;
        const button=document.querySelector('.save button');
        button.disabled=true;
        button.textContent='Đang lưu…';
    });
    window.addEventListener('beforeunload', e=>{if(dirty){e.preventDefault();e.returnValue='';}});
    form.addEventListener('change',e=>{
        const input=e.target;
        if(input.type!=='file'||input.closest('.uploads'))return;
        const display=input.closest('.choose-file')?.querySelector('span');
        if(display)display.textContent=input.files[0]?.name||'Chưa chọn tệp';
        if(input.closest('[data-section=tracks]'))return;
        if(input.closest('.film-card')){
            const video=input.closest('.film-card').querySelector('video');
            const file=input.files[0];
            video.dataset.original??=video.src;
            if(video.src.startsWith('blob:'))URL.revokeObjectURL(video.src);
            video.src=file?URL.createObjectURL(file):video.dataset.original;
            input.setCustomValidity(file && file.size>25165824?'Chọn MP4 tối đa 24 MB.':'');
            return;
        }
        const image=input.closest('label').querySelector('img');
        image.dataset.original??=image.src;
        const file=input.files[0];
        if(image.src.startsWith('blob:')) URL.revokeObjectURL(image.src);
        image.src=file?URL.createObjectURL(file):image.dataset.original;
        input.setCustomValidity(file && file.size>5242880?'Chọn ảnh nhỏ hơn 5 MB.':'');
    });
}
