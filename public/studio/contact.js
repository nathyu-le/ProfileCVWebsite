'use strict';
const compose=document.querySelector('.compose');
const sendButton=compose.querySelector('.send');
const feedback=compose.querySelector('[role=status]');
compose.addEventListener('invalid',event=>{
    const field=event.target;
    field.setCustomValidity(field.validity.typeMismatch?'Please enter a valid email address.':compose.dataset.incomplete);
    setTimeout(()=>field.setCustomValidity(''));
},true);
compose.addEventListener('submit',async e=>{
    e.preventDefault();
    if(sendButton.disabled)return;
    const fields=new FormData(compose);
    if(!String(fields.get('name')).trim() || !String(fields.get('message')).trim()){
        feedback.textContent=compose.dataset.incomplete;
        return;
    }
    sendButton.disabled=true;
    const controller=new AbortController();
    const limit=setTimeout(()=>controller.abort(),18000);
    feedback.textContent=compose.dataset.sending;
    try{
        const response=await fetch(compose.action,{method:'POST',body:fields,headers:{'X-Portfolio':'contact'},signal:controller.signal});
        const result=await response.json();
        feedback.textContent=result.message;
        if(response.ok) compose.reset();
    }catch{
        feedback.textContent=compose.dataset.failed;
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
        copyEmail.firstElementChild.hidden=true;
        copyEmail.lastElementChild.hidden=false;
        copyEmail.setAttribute('aria-label',copyEmail.dataset.copied);
        setTimeout(()=>{
            copyEmail.firstElementChild.hidden=false;
            copyEmail.lastElementChild.hidden=true;
            copyEmail.setAttribute('aria-label',copyEmail.title);
        },2000);
    }catch{
        window.prompt(copyEmail.title,address);
    }
};
