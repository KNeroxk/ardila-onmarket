(function () {
  'use strict';
  const form = document.getElementById('ap-wizard');
  if (!form) return;
  const address = document.getElementById('direccion');
  const btn = document.getElementById('ap-check');
  const dialog = document.getElementById('ap-duplicate');
  const modalTitle = document.getElementById('ap-modal-title');
  const modalText = document.getElementById('ap-modal-message');
  const modalGo = document.getElementById('ap-modal-go');
  const pages = Array.from(form.querySelectorAll('.ap-page'));
  const steps = Array.from(document.querySelectorAll('.ap-step'));
  let verified = '';
  let pending = false;
  const showPage = (n) => {
    pages.forEach(el => { el.hidden = Number(el.dataset.page) !== n; });
    steps.forEach((el, i) => {
      el.classList.toggle('is-current', i + 1 === n);
      el.classList.toggle('is-done', i + 1 < n);
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };
  const alertModal = (title, message, href) => {
    modalTitle.textContent = title;
    modalText.textContent = message;
    modalGo.hidden = !href;
    if (href) modalGo.href = href;
    if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
    else window.alert(title + '\n' + message);
  };
  document.getElementById('ap-modal-close')?.addEventListener('click', () => dialog.close());
  dialog?.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
  const verify = async (proceed) => {
    if (pending) return false;
    if (!address.reportValidity()) return false;
    pending = true;
    btn.disabled = true;
    btn.textContent = 'Verificando dirección…';
    try {
      const response = await fetch(form.dataset.verificar + '?direccion=' + encodeURIComponent(address.value.trim()), { credentials:'same-origin', headers:{'Accept':'application/json'} });
      if (!response.ok) throw new Error('No se pudo consultar la base de datos.');
      const data = await response.json();
      if (data.duplicada) {
        verified = '';
        const estado = data.estado === 'descartada' ? 'Descartadas' : 'En línea';
        const base = data.estado === 'descartada' ? 'propiedades/descartadas' : 'propiedades';
        // Deriva el enlace desde la ruta de verificación para respetar /ardila-onmarket/.
        const appRoot = form.dataset.verificar.replace(/propiedades\/verificar-direccion\/?(?:\?.*)?$/, '');
        alertModal('Propiedad ya registrada', 'La dirección «' + data.direccion + '» ya existe en ' + estado + '. No es posible registrarla de nuevo.', appRoot + base + '?q=' + encodeURIComponent(data.direccion));
        showPage(1);
        return false;
      }
      verified = address.value.trim();
      if (proceed) showPage(2);
      return true;
    } catch (err) {
      alertModal('No se pudo verificar la dirección', err.message + ' Revisa tu conexión y vuelve a intentar.', null);
      return false;
    } finally {
      pending = false; btn.disabled = false; btn.innerHTML = 'Verificar y continuar <span>→</span>';
    }
  };
  btn.addEventListener('click', () => verify(true));
  address.addEventListener('input', () => { verified = ''; if(!pages[0].hidden) return; showPage(1); });
  form.querySelectorAll('[data-back]').forEach(b => b.addEventListener('click', () => showPage(Number(b.dataset.back))));
  form.querySelectorAll('[data-next]').forEach(b => b.addEventListener('click', () => {
    const page = b.closest('.ap-page');
    for (const el of page.querySelectorAll('input:not([type="hidden"]),select,textarea')) { if (!el.reportValidity()) return; }
    showPage(Number(b.dataset.next));
  }));
  form.addEventListener('submit', async e => {
    if (verified !== address.value.trim()) { e.preventDefault(); showPage(1); await verify(true); return; }
    if (!form.checkValidity()) { e.preventDefault(); const invalid=form.querySelector(':invalid'); const page=invalid?.closest('.ap-page'); if(page) showPage(Number(page.dataset.page)); invalid?.reportValidity(); return; }
    const save=document.getElementById('ap-save'); save.disabled=true; save.textContent='Guardando propiedad…';
  });
  // Paso 3: comparables manuales; no se consulta ningún portal ni API.
  const compContainer = document.getElementById('ap-comparables');
  const addComp = document.getElementById('ap-add-comparable');
  const formatUsd = n => new Intl.NumberFormat('en-US', {style:'currency',currency:'USD',maximumFractionDigits:0}).format(n);
  const refreshComparables = () => {
    const rows = [...compContainer.querySelectorAll('.ap-comparable-row')];
    rows.forEach((r, i) => {
      r.querySelector('.ap-comp-number').textContent = String(i + 1);
      const remove = r.querySelector('.ap-remove-comp');
      remove.disabled = rows.length <= 3;
      remove.hidden = rows.length <= 3;
    });
    addComp.disabled = rows.length >= 10;
    const prices = rows.map(r => r.querySelector('.ap-comp-price').value).filter(v => v !== '' && Number(v)>0).map(Number);
    const ready = prices.length === rows.length && rows.length>=3;
    const vdr = ready ? prices.reduce((a,b) => a+b,0)/prices.length : null;
    document.getElementById('ap-preview-vdr').textContent = vdr === null ? 'Pendiente (mín. 3)' : formatUsd(vdr);
    document.getElementById('ap-preview-max').textContent = vdr === null ? 'Pendiente' : formatUsd(vdr*.70);
  };
  addComp?.addEventListener('click', () => {
    const rows = compContainer.querySelectorAll('.ap-comparable-row');
    if (rows.length>=10) return;
    const clone = rows[0].cloneNode(true);
    clone.querySelectorAll('input').forEach(input => { input.value=''; });
    compContainer.appendChild(clone);
    refreshComparables();
  });
  compContainer?.addEventListener('click', e => {
    if (!e.target.closest('.ap-remove-comp')) return;
    if (compContainer.querySelectorAll('.ap-comparable-row').length<=3) return;
    e.target.closest('.ap-comparable-row').remove();
    refreshComparables();
  });
  compContainer?.addEventListener('input', refreshComparables);
  refreshComparables();
  showPage(1);
})();
