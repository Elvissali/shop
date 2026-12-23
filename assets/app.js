document.querySelectorAll('form[data-confirm]').forEach(f =>
  f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));
