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
  const images=document.getElementById('imagenes');
  images?.addEventListener('change', () => {
    const files = Array.from(images.files || []);
    const output=document.getElementById('ap-previews');
    output.replaceChildren();
    if (files.length > 8 || files.some(f => f.size > 5*1024*1024 || !['image/jpeg','image/png','image/webp'].includes(f.type))) {
      images.value='';
      alertModal('Revisa las fotografías', 'Puedes subir máximo 8 imágenes JPG, PNG o WEBP, de hasta 5 MB cada una.', null);
      return;
    }
    for(const f of files){
      const img=document.createElement('img'); img.alt=f.name;
      img.src=URL.createObjectURL(f);
      img.addEventListener('load', () => URL.revokeObjectURL(img.src), {once:true});
      output.appendChild(img);
    }
  });
  form.addEventListener('submit', async e => {
    if (verified !== address.value.trim()) { e.preventDefault(); showPage(1); await verify(true); return; }
    if (!form.checkValidity()) { e.preventDefault(); const invalid=form.querySelector(':invalid'); const page=invalid?.closest('.ap-page'); if(page) showPage(Number(page.dataset.page)); invalid?.reportValidity(); return; }
    const save=document.getElementById('ap-save'); save.disabled=true; save.textContent='Guardando propiedad…';
  });
  showPage(1);
})();
