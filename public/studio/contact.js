'use strict';
const compose=document.querySelector('.compose');
const sendButton=compose.querySelector('.send');
const feedback=compose.querySelector('[role=status]');
compose.addEventListener('submit',async e=>{
    e.preventDefault();
    if(sendButton.disabled)return;
    const fields=new FormData(compose);
    if(!String(fields.get('name')).trim() || !String(fields.get('message')).trim()){
        feedback.textContent='Bạn điền tên và nội dung tin nhắn nhé.';
        return;
    }
    sendButton.disabled=true;
    const controller=new AbortController();
    const limit=setTimeout(()=>controller.abort(),18000);
    feedback.textContent='Đang gửi…';
    try{
        const response=await fetch(compose.action,{method:'POST',body:fields,headers:{'X-Portfolio':'contact'},signal:controller.signal});
        const result=await response.json();
        feedback.textContent=result.message;
        if(response.ok) compose.reset();
    }catch{
        feedback.textContent='Chưa xác nhận được tin nhắn. Bạn có thể gửi qua email bên dưới.';
    }finally{
        clearTimeout(limit);
        sendButton.disabled=false;
    }
});
const copyEmail=document.querySelector('.copy');
copyEmail.onclick=async()=>{
    const address=document.querySelector('.to-mail span').textContent;
    try {
        await navigator.clipboard.writeText(address);
        copyEmail.innerHTML='<svg class="icon" aria-hidden="true"><use href="/assets/icons.svg#check"/></svg>';
        copyEmail.setAttribute('aria-label','Đã sao chép email');
        setTimeout(()=>{
            copyEmail.querySelector('use').setAttribute('href','/assets/icons.svg#copy');
            copyEmail.setAttribute('aria-label','Sao chép email');
        },2000);
    }catch{
        window.prompt('Sao chép email',address);
    }
};
