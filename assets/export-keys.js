/* Annotate native choices without changing values, labels or export requests. */
(() => {
 'use strict';
 if (!window.seExportKeys) return;
 document.querySelectorAll('input[type="radio"][name="content"]').forEach(input => {
  const type = input.value === 'posts' ? 'post' : input.value === 'pages' ? 'page' : input.value;
  if (!Object.hasOwn(seExportKeys.types, type)) return;
  const label = input.closest('label') || (input.id && document.querySelector('label[for="' + CSS.escape(input.id) + '"]'));
  if (!label || label.querySelector('[data-se-export-key]')) return;
  const key = document.createElement('code'); key.dataset.seExportKey = ''; key.textContent = type;
  const count = document.createElement('span'); count.dataset.seExportCount = ''; count.textContent = ' · ' + seExportKeys.types[type]; count.title = seExportKeys.hint;
  label.append(document.createTextNode(' '), key, count);
 });
})();
