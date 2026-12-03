/* Native forms remain the fallback; unsent text never leaves this page. */
(() => {
 'use strict';
 const root=document.querySelector('.se-conversations');if(!root || !window.seConversations)return;
 root.addEventListener('click',event=>{
  const button=event.target.closest('.se-conv-reply-toggle');if(!button)return;
  const form=document.getElementById(button.getAttribute('aria-controls'));if(!form)return;
  const open=button.getAttribute('aria-expanded')!=='true';button.setAttribute('aria-expanded',String(open));
  button.textContent=open?seConversations.cancel:seConversations.reply;form.hidden=!open;if(open)form.querySelector('textarea').focus();
 });
 root.addEventListener('submit',event=>{
  if(event.target.matches('.is-destructive')&&!window.confirm(seConversations.confirm)){event.preventDefault();return;}
  if(event.target.querySelector('[name=operation][value=reply]')){const button=event.target.querySelector('button[type=submit]');button.disabled=true;button.textContent=seConversations.saving;}
 });
 // Only automatically mark a fully displayed conversation; long threads require an explicit choice.
 const read=root.querySelector('#se-conv-read[data-auto-read] form');
 if(read){const body=new FormData(read);body.set('async','1');fetch(read.action,{method:'POST',body,credentials:'same-origin'}).then(response=>response.json()).then(data=>{if(data.success){read.hidden=true;root.querySelector('.se-conv-item.is-selected .se-conv-new')?.remove();}}).catch(()=>{});}
})();
