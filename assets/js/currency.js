(() => {
  const form=document.querySelector('[data-currency-form]');if(!form)return;
  const usd={USD:1,PKR:278.5,EUR:.92,GBP:.79,JPY:149,AED:3.67,TRY:32.2};
  const fmt=(value,currency)=>{try{return new Intl.NumberFormat(undefined,{style:'currency',currency,maximumFractionDigits:2}).format(value);}catch{return `${currency} ${value.toFixed(2)}`;}};
  const convert=()=>{const amount=Number(form.elements.amount.value),from=form.elements.from.value,to=form.elements.to.value;if(!(amount>0))return;const rate=usd[to]/usd[from],converted=amount*rate;document.querySelector('[data-converted-amount]').textContent=fmt(converted,to);document.querySelector('[data-conversion-rate]').textContent=`1 ${from} ≈ ${rate.toLocaleString(undefined,{maximumFractionDigits:4})} ${to} · sample rate`;};
  form.addEventListener('submit',e=>{e.preventDefault();if(!form.reportValidity())return;convert();});
  form.querySelector('[data-currency-swap]')?.addEventListener('click',()=>{[form.elements.from.value,form.elements.to.value]=[form.elements.to.value,form.elements.from.value];convert();});
  form.elements.from.addEventListener('change',convert);form.elements.to.addEventListener('change',convert);form.elements.amount.addEventListener('input',convert);convert();
})();
