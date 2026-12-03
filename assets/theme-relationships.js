/* Keep relationship labels present when core redraws or filters its theme cards. */
(() => {
 'use strict';
 if (!window.seThemeRelationships) return;
 const root = document.querySelector('.theme-browser'); if (!root) return;
 const mark = () => root.querySelectorAll('.theme[data-slug]').forEach(card => {
  const info = seThemeRelationships.themes[card.dataset.slug];
  if (!info || card.querySelector('[data-se-theme-relationship]')) return;
  const box = document.createElement('div'); box.dataset.seThemeRelationship = '';
  const title = document.createElement('strong'); title.textContent = info.title;
  const detail = document.createElement('span'); detail.textContent = info.detail;
  box.append(title, detail); card.append(box); card.classList.add('se-related-theme');
 });
 mark(); new MutationObserver(mark).observe(root, {childList:true, subtree:true});
})();
