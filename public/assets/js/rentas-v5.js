(function(){
  'use strict';
  const form=document.querySelector('[data-rent-form]') || document.getElementById('ap-wizard');
  if (!form) return;
  const tipo=form.querySelector('#tipo_propiedad');
  const n=form.querySelector('#numero_unidades');
  const modo=form.querySelector('#modalidad_renta');
  const iguales=form.querySelector('#ap-renta-igual');
  const igual=iguales.querySelector('#renta_igual');
  const diferentes=form.querySelector('#ap-rentas-diferentes');
  const factor=form.querySelector('#factor_renta');
  const totalEl=form.querySelector('#ap-preview-renta-total');
  const valorEl=form.querySelector('#ap-preview-valor-renta');
  const prices=window.__apRentasIniciales || [];
  const fmt=amount=>new Intl.NumberFormat('en-US',{style:'currency',currency:'USD',maximumFractionDigits:0}).format(amount);
  const cantidades={single_family:1,duplex:2,triplex:3,fourplex:4};
  const totals=()=>{
    const units=Number(n.value);
    const coef=Number(factor.value);
    let rents=[];
    if (modo.value==='iguales') {
      const price=Number(igual.value);
      if (igual.value!==''&&price>0) rents=Array(units).fill(price);
    } else {
      const inputs=[...diferentes.querySelectorAll('input')];
      if(inputs.length===units && inputs.every(e=>e.value!==''&&Number(e.value)>0)) rents=inputs.map(e=>Number(e.value));
    }
    const ready=tipo.value!=='' && units>0 && rents.length===units && coef>=.001 && coef<=.1;
    const total=ready?rents.reduce((a,b)=>a+b,0):null;
    totalEl.textContent=total===null?'Pendiente':fmt(total);
    valorEl.textContent=total===null?'Pendiente':fmt(total/coef);
  };
  const drawUnits=()=>{
    let units=Math.min(100,Math.max(1,Number(n.value)||1));
    const saved=[...diferentes.querySelectorAll('input')].map(e=>e.value);
    diferentes.replaceChildren();
    for(let i=0;i<units;i++){
      const box=document.createElement('div');box.className='ap-field';
      const label=document.createElement('label');label.textContent='Unidad '+(i+1)+' · renta mensual (USD) *';
      const input=document.createElement('input');input.type='number';input.name='renta_unidad[]';input.min='0.01';input.max='999999999';input.step='0.01';input.placeholder='1500';input.required=true;
      input.value=saved[i] ?? prices[i] ?? '';
      box.append(label,input);diferentes.append(box);
    }
  };
  const update=()=>{
    const fixed=cantidades[tipo.value];
    n.readOnly=Boolean(fixed)||tipo.value!=='multifamily';
    if (fixed) n.value=String(fixed);
    else if(tipo.value==='multifamily' && Number(n.value)<5) n.value='5';
    else if(tipo.value==='') n.value='1';
    n.min=tipo.value==='multifamily'?'5':'1';
    const diff=modo.value==='diferentes';
    iguales.hidden=diff;
    diferentes.hidden=!diff;
    igual.disabled=diff;
    if(diff){
      const prevCount=diferentes.querySelectorAll('input').length;
      if(prevCount!==Number(n.value)) drawUnits();
      diferentes.querySelectorAll('input').forEach(e=>{e.disabled=false;});
    } else diferentes.querySelectorAll('input').forEach(e=>{e.disabled=true;});
    totals();
  };
  tipo.addEventListener('change',update);n.addEventListener('input',update);
  modo.addEventListener('change',update);
  [factor,igual,diferentes].forEach(el=>el.addEventListener('input',totals));
  // For the standalone edit form, initially populate previous data before re-render.
  if(prices.length) {
    if(modo.value==='iguales') igual.value=prices[0];
    drawUnits();
  }
  update();
})();
