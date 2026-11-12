(() => {
  const form=document.querySelector('[data-planner-form]'); if(!form)return;
  let step=1,generated=null;
  const steps=[...form.querySelectorAll('.planner-step')],back=form.querySelector('[data-step-back]'),next=form.querySelector('[data-step-next]'),progress=form.querySelector('[data-progress]');
  const setStep=n=>{step=Math.min(6,Math.max(1,n));steps.forEach(s=>s.classList.toggle('active',Number(s.dataset.step)===step));back.disabled=step===1;next.textContent=step===6?'Generate sample itinerary →':'Continue →';document.querySelector('[data-step-count]').textContent=`Step ${step} of 6`;progress.style.width=`${step/6*100}%`;if(step===6)review();};
  const val=name=>form.elements[name]?.value||'';
  const review=()=>{const panel=document.querySelector('[data-planner-review]');if(panel)panel.innerHTML=`<div><b>Destination</b>${escapeHTML(val('city'))}, ${escapeHTML(val('country'))}</div><div><b>Travelling</b>${escapeHTML(val('depart'))} to ${escapeHTML(val('return'))} · ${escapeHTML(val('travellers'))} travellers</div><div><b>Style</b>${escapeHTML(form.querySelector('[name="budget"]:checked')?.value||'Standard')} budget · ${escapeHTML(form.querySelector('[name="pace"]:checked')?.value||'Balanced')} pace</div><div><b>Interests</b>${[...form.querySelectorAll('[name="interests[]"]:checked')].map(x=>escapeHTML(x.value)).join(', ')||'Open to ideas'}</div>`;};
  const escapeHTML=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  back.addEventListener('click',()=>setStep(step-1));
  next.addEventListener('click',()=>{
    if(step===1&&!form.elements.city.value.trim()){form.elements.city.focus();form.elements.city.reportValidity();return;}
    if(step===2){const a=val('depart'),b=val('return');if(!a||!b){form.reportValidity();return;}if(b<=a){form.elements.return.setCustomValidity('Return date must be after departure.');form.elements.return.reportValidity();return;}form.elements.return.setCustomValidity('');}
    if(step<6){setStep(step+1);return;}generate();
  });
  form.addEventListener('change',e=>{if(e.target.name==='country'&&!val('city'))form.elements.city.placeholder=`A city in ${val('country')}`;});
  const generate=()=>{
    const start=new Date(`${val('depart')}T12:00:00`),end=new Date(`${val('return')}T12:00:00`),days=Math.max(1,Math.min(21,Math.round((end-start)/86400000)||5));
    const city=val('city').trim(),country=val('country'),budget=form.querySelector('[name="budget"]:checked')?.value||'Standard',pace=form.querySelector('[name="pace"]:checked')?.value||'Balanced',interests=[...form.querySelectorAll('[name="interests[]"]:checked')].map(x=>x.value);
    const perDay={Budget:55,Standard:110,Premium:220,Luxury:480}[budget]||110;const choices={Adventure:['Walk a scenic route','Try an outdoor activity','Find a local viewpoint'],Nature:['Visit a garden or green space','Take a relaxed nature walk','Watch the sunset outdoors'],History:['Explore a historic district','Visit a local museum','See a landmark at a quieter hour'],Shopping:['Browse a local market','Explore independent shops','Pick up a small souvenir'],Food:['Try a neighbourhood café','Find a local food market','Choose a restaurant with regional dishes'],Culture:['Visit a cultural landmark','Explore a local gallery','Look for an evening performance'],Beaches:['Spend a slow morning by the water','Explore a nearby coastline','Catch the late afternoon light'],Entertainment:['Find a local show','Explore a lively neighbourhood','Choose an evening activity'],Architecture:['Walk an architectural route','Visit a noted building','Explore a historic quarter'],'Family activities':['Choose a family-friendly museum','Take a park break','Plan an easy shared activity']};
    const picked=interests.length?interests:['Culture','Food','History'],daily=Array.from({length:days},(_,i)=>{const theme=picked[i%picked.length],set=choices[theme]||choices.Culture,factor=(i===0||i===days-1)?0.9:1;return {day:i+1,theme,morning:set[0],afternoon:set[1],evening:set[2],cost:Math.round(perDay*factor)};});
    generated={id:editDbId||editId||`trip-${Date.now()}`,city,country,budget,pace,days,travelers:val('travellers')||'2',depart:val('depart'),return:val('return'),amount:val('amount'),currency:val('currency')||'USD',interests,daily,total:daily.reduce((sum,d)=>sum+d.cost,0),origin:val('origin')};
    form.closest('.planner-panel').classList.add('hidden');const result=document.querySelector('[data-itinerary-result]');result.classList.remove('hidden');document.querySelector('[data-itinerary-title]').textContent=`${city}, your way`;
    document.querySelector('[data-itinerary-overview]').innerHTML=`<div class="overview-stat"><span>DESTINATION</span><b>${escapeHTML(city)}, ${escapeHTML(country)}</b></div><div class="overview-stat"><span>DURATION</span><b>${days} ${days===1?'day':'days'}</b></div><div class="overview-stat"><span>TRAVELLERS</span><b>${escapeHTML(generated.travelers)}</b></div><div class="overview-stat"><span>ESTIMATED TOTAL</span><b>~$${generated.total.toLocaleString()} USD</b></div>`;
    document.querySelector('[data-itinerary-days]').innerHTML=daily.map(d=>`<article class="itinerary-day"><div class="itinerary-day-head"><b>Day ${d.day} · ${escapeHTML(themeLabel(d.theme,city))}</b><span>Daily estimate ~$${d.cost} USD</span></div><div class="day-activities"><div class="activity-slot"><span>Morning</span><b>${escapeHTML(d.morning)}</b><p>Start gently and get your bearings around ${escapeHTML(city)}.</p></div><div class="activity-slot"><span>Afternoon</span><b>${escapeHTML(d.afternoon)}</b><p>Leave time to explore nearby at a comfortable pace.</p></div><div class="activity-slot"><span>Evening</span><b>${escapeHTML(d.evening)}</b><p>Wind down with a local meal or a relaxed walk.</p></div></div></article>`).join('');
    window.scrollTo({top:result.getBoundingClientRect().top+window.scrollY-90,behavior:'smooth'});
  };
  const themeLabel=(theme,city)=>`${theme} around ${city}`;
  const params=new URLSearchParams(location.search),editId=params.get('edit'),editDbId=params.get('edit-db'),presetCity=params.get('destination');
  if(presetCity) form.elements.city.value=presetCity;
  if(editId){try{const saved=JSON.parse(localStorage.getItem('travelyTrips')||'[]').find(x=>x.id===editId);if(saved){form.elements.country.value=saved.country;form.elements.city.value=saved.city;form.elements.origin.value=saved.origin||'';form.elements.depart.value=saved.depart||'';form.elements.return.value=saved.return||'';form.elements.travellers.value=saved.travelers||'2';form.elements.amount.value=saved.amount||'';form.elements.currency.value=saved.currency||'USD';form.querySelectorAll('[name="budget"]').forEach(x=>x.checked=x.value===saved.budget);form.querySelectorAll('[name="pace"]').forEach(x=>x.checked=x.value===saved.pace);form.querySelectorAll('[name="interests[]"]').forEach(x=>x.checked=(saved.interests||[]).includes(x.value));}}catch{}}
  if(editDbId&&form.dataset.authenticated==='1'){
    fetch(`${form.dataset.getUrl}?id=${encodeURIComponent(editDbId)}`,{credentials:'same-origin'})
      .then(r=>r.ok?r.json():Promise.reject())
      .then(saved=>{form.elements.country.value=saved.country||'';form.elements.city.value=saved.city||'';form.elements.origin.value=saved.origin||'';form.elements.depart.value=saved.depart||'';form.elements.return.value=saved.return||'';form.elements.travellers.value=saved.travelers||'2';form.elements.amount.value=saved.amount||'';form.elements.currency.value=saved.currency||'USD';form.querySelectorAll('[name="budget"]').forEach(x=>x.checked=x.value===(saved.budget||'Standard'));form.querySelectorAll('[name="pace"]').forEach(x=>x.checked=x.value===(saved.pace||'Balanced'));form.querySelectorAll('[name="interests[]"]').forEach(x=>x.checked=(saved.interests||[]).includes(x.value));})
      .catch(()=>window.Travely?.toast('Could not load that saved trip.'));
  }
  document.querySelector('[data-edit-plan]')?.addEventListener('click',()=>{document.querySelector('[data-itinerary-result]').classList.add('hidden');form.closest('.planner-panel').classList.remove('hidden');setStep(1);});
  document.querySelector('[data-print-plan]')?.addEventListener('click',()=>window.print());
  document.querySelector('[data-save-trip]')?.addEventListener('click',async()=>{
    if(!generated)return;
    const button=document.querySelector('[data-save-trip]');button.disabled=true;
    try{
      if(form.dataset.authenticated==='1'){
        const response=await fetch(form.dataset.saveUrl,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':form.dataset.csrfToken},body:JSON.stringify(generated)});
        const result=await response.json();if(!response.ok)throw new Error(result.error||'Could not save trip.');generated.id=String(result.id);
      }
      let trips=[];try{trips=JSON.parse(localStorage.getItem('travelyTrips')||'[]');}catch{}
      trips=trips.filter(x=>String(x.id)!==String(generated.id));trips.unshift(generated);localStorage.setItem('travelyTrips',JSON.stringify(trips));
      window.Travely?.toast(form.dataset.authenticated==='1'?'Trip saved to your Travely account.':'Trip saved on this device. Log in to sync saved trips to your account.');
    }catch(error){window.Travely?.toast(error.message||'Could not save trip.');}
    finally{button.disabled=false;}
  });
})();
