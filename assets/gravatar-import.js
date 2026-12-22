/* Explicit foreground batches only: closing the page stops future work. */
(() => {
 'use strict';
 const config = window.seGravatarImport;
 const result = document.getElementById('se-gravatar-result');
 if (!config || !result) return;
 let running = false, paused = false;
 const buttons = [...document.querySelectorAll('[data-se-gravatar], #se-gravatar-resume')];
 const busy = value => buttons.forEach(button => { button.disabled = value; });
 async function request(type) {
  const body = new URLSearchParams({action: 'se_gravatar_import', nonce: config.nonce, type, consent: '1'});
  const response = await fetch(config.url, {method: 'POST', credentials: 'same-origin', body});
  const data = await response.json();
  if (!response.ok || !data.success) throw new Error(data.data?.message || config.failed);
  result.textContent = data.data.message;
  return data.data;
 }
 async function run(type) {
  if (running) return;
  if (type !== 'next' && !document.getElementById('se-gravatar-consent').checked) {
   document.getElementById('se-gravatar-consent').focus(); return;
  }
  running = true; paused = false; busy(true);
  try {
   let data = await request(type);
   while (!data.done && !paused) data = await request('next');
  } catch (error) { result.textContent = error.message || config.failed; }
  finally { running = false; busy(false); }
 }
 buttons.forEach(button => button.addEventListener('click', () => run(button.dataset.seGravatar || 'next')));
 document.getElementById('se-gravatar-pause').addEventListener('click', () => { paused = true; });
})();
