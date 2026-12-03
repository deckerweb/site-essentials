/** Shared local documentation dialogs; no settings data or frontend hooks. */
(function () {
 'use strict';
 if (window.siteEssentialsDialogs) return;
 let opener = null;
 /** Open an existing native dialog while retaining keyboard focus.
  * @param {HTMLDialogElement} dialog Local dialog element.
  * @param {HTMLElement} button Optional initiating control.
  * @returns {void} No return value.
  */
 function open(dialog, button) {
  opener = button || document.activeElement;
  dialog.hidden = false;
  try { HTMLDialogElement.prototype.showModal.call(dialog); if (!dialog.open) throw new Error('Dialog did not open'); }
  catch (error) { dialog.hidden = true; throw error; }
 }
 window.siteEssentialsDialogs = {open};
 document.querySelectorAll('.se-root [data-dialog]').forEach(button => {
  button.setAttribute('aria-haspopup', 'dialog'); button.setAttribute('aria-controls', button.dataset.dialog);
  button.addEventListener('click', event => {
   if (event.defaultPrevented || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button) return;
   try { open(document.getElementById(button.dataset.dialog), button); event.preventDefault(); }
   catch (_) { /* Keep the original documentation link usable. */ }
  });
 });
 document.querySelectorAll('.se-dialog').forEach(dialog => {
  dialog.querySelector('.se-close')?.addEventListener('click', () => { try { HTMLDialogElement.prototype.close.call(dialog); } catch (_) { /* Native method=dialog remains available. */ } });
  dialog.addEventListener('click', event => {
   const bounds = dialog.getBoundingClientRect();
   if (event.target === dialog && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom)) HTMLDialogElement.prototype.close.call(dialog);
  });
  dialog.addEventListener('close', () => { dialog.hidden = true; if (opener?.isConnected) opener.focus(); });
 });
})();
