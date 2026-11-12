(() => {
  const form=document.querySelector('[data-flight-search]'); if(!form)return;
  const tripInputs=[...form.querySelectorAll('input[name="tripType"]')],returnField=form.querySelector('input[name="return"]');
  tripInputs.forEach(input=>input.addEventListener('change',()=>{const one=input.value==='oneway';returnField.disabled=one;returnField.required=!one;if(input.value==='multi')window.Travely?.toast('Multi-city itinerary planning is a demo feature. This list shows sample routes.');}));
  form.addEventListener('submit',e=>{e.preventDefault();if(!form.reportValidity())return;const from=form.elements.from.value,to=form.elements.to.value;const route=document.querySelector('[data-flight-route]');if(route)route.textContent=`Example routes from ${from} to ${to}. Availability and fares are not live.`;document.querySelector('[data-flight-results]')?.scrollIntoView({behavior:'smooth',block:'start'});window.Travely?.toast('Showing illustrative sample fares, not live availability.');});
})();
