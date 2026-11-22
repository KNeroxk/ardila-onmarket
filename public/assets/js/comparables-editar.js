(() => {
  'use strict';
  const form=document.getElementById('ap-edit-comparables');
  if (!form) return;
  const container=document.getElementById('ap-edit-comps');
  const add=document.getElementById('ap-edit-add');
  const refresh=()=>{
    const rows=[...container.querySelectorAll('.ap-comparable-row')];
    rows.forEach((r,i)=>{
      r.querySelector('.ap-comp-number').textContent=String(i+1);
      r.querySelector('.ap-remove-comp').hidden=rows.length<=3;
    });
    add.disabled=rows.length>=10;
  };
  add.addEventListener('click',()=>{
    const rows=container.querySelectorAll('.ap-comparable-row');
    if(rows.length>=10)return;
    const clone=rows[0].cloneNode(true);
    clone.querySelectorAll('input').forEach(el=>el.value='');
    container.appendChild(clone);refresh();
  });
  container.addEventListener('click',e=>{
    if(!e.target.closest('.ap-remove-comp'))return;
    if(container.querySelectorAll('.ap-comparable-row').length<=3)return;
    e.target.closest('.ap-comparable-row').remove();refresh();
  });
  refresh();
})();
