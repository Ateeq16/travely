(() => {
  const form = document.querySelector('[data-planner-form]');
  if (!form) return;

  let step = 1;
  let generated = null;
  const steps = [...form.querySelectorAll('.planner-step')];
  const back = form.querySelector('[data-step-back]');
  const next = form.querySelector('[data-step-next]');
  const progress = form.querySelector('[data-progress]');
  const params = new URLSearchParams(location.search);
  const editId = params.get('edit');
  const editDbId = params.get('edit-db');
  const val = name => form.elements[name]?.value || '';
  const escapeHTML = value => String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
  const money = (value, currency) => {
    try { return new Intl.NumberFormat(undefined, {style:'currency',currency,maximumFractionDigits:0}).format(value); }
    catch { return `${currency} ${Math.round(value).toLocaleString()}`; }
  };

  const review = () => {
    const panel = document.querySelector('[data-planner-review]');
    const interests = [...form.querySelectorAll('[name="interests[]"]:checked')].map(x => escapeHTML(x.value)).join(', ') || 'Open to ideas';
    if (panel) panel.innerHTML = `<div><b>Destination</b>${escapeHTML(val('city'))}, ${escapeHTML(val('country'))}</div><div><b>Travelling</b>${escapeHTML(val('depart'))} to ${escapeHTML(val('return'))} · ${escapeHTML(val('travellers'))} travellers</div><div><b>Style</b>${escapeHTML(form.querySelector('[name="budget"]:checked')?.value || 'Standard')} budget · ${escapeHTML(form.querySelector('[name="pace"]:checked')?.value || 'Balanced')} pace</div><div><b>Interests</b>${interests}</div>${val('notes').trim() ? `<div><b>Notes</b>${escapeHTML(val('notes').trim())}</div>` : ''}`;
  };

  const setStep = number => {
    step = Math.min(6, Math.max(1, number));
    steps.forEach(section => section.classList.toggle('active', Number(section.dataset.step) === step));
    back.disabled = step === 1;
    next.textContent = step === 6 ? 'Create itinerary →' : 'Continue →';
    document.querySelector('[data-step-count]').textContent = `Step ${step} of 6`;
    progress.style.width = `${step / 6 * 100}%`;
    if (step === 6) review();
  };

  const render = () => {
    const result = document.querySelector('[data-itinerary-result]');
    form.closest('.planner-panel').classList.add('hidden');
    result.classList.remove('hidden');
    document.querySelector('[data-itinerary-title]').textContent = `${generated.city}, your way`;
    document.querySelector('[data-itinerary-overview]').innerHTML = `<div class="overview-stat"><span>DESTINATION</span><b>${escapeHTML(generated.city)}, ${escapeHTML(generated.country)}</b></div><div class="overview-stat"><span>DURATION</span><b>${generated.days} ${generated.days === 1 ? 'day' : 'days'}</b></div><div class="overview-stat"><span>TRAVELLERS</span><b>${escapeHTML(generated.travelers)}</b></div><div class="overview-stat"><span>ESTIMATED TOTAL</span><b>~${money(generated.total, generated.currency)}</b></div>`;
    const mapLink = query => `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${query}, ${generated.city}, ${generated.country}`)}`;
    const recCard = (title, items, main, location, detail) => items?.length ? `<section class="trip-recommendation-card"><h3>${title}</h3><ul>${items.map(item => `<li><b>${escapeHTML(item[main])}</b><span>${escapeHTML(item[location])} · ${escapeHTML(item[detail])}</span><a class="text-link" href="${mapLink(`${item[main]} ${item[location]}`)}" target="_blank" rel="noopener noreferrer">Open in Maps ↗</a></li>`).join('')}</ul></section>` : '';
    document.querySelector('[data-trip-recommendations]').innerHTML = [
      recCard('Hotel suggestions',generated.stays,'name','area','reason'),
      recCard('Local food to try',generated.foods,'dish','place','reason'),
      recCard('Beaches and waterfronts',generated.beaches,'name','area','activity')
    ].filter(Boolean).join('');
    document.querySelector('[data-itinerary-days]').innerHTML = generated.daily.map(day => {
      const activity = (period, label) => {
        const place = day[`${period}Place`] || day[period] || 'Place details unavailable';
        const description = day[`${period}Activity`] || '';
        const query = encodeURIComponent(`${place}, ${generated.city}, ${generated.country}`);
        const mapUrl = `https://www.google.com/maps/search/?api=1&query=${query}`;
        return `<div class="activity-slot"><span>${label}</span><b>${escapeHTML(place)}</b>${description ? `<p>${escapeHTML(description)}</p>` : ''}<a class="text-link" href="${mapUrl}" target="_blank" rel="noopener noreferrer">Find this place on Google Maps ↗</a></div>`;
      };
      return `<article class="itinerary-day"><div class="itinerary-day-head"><b>Day ${day.day} · ${escapeHTML(day.theme)}</b><span>Daily estimate ~${money(day.cost, generated.currency)}</span></div><div class="day-activities">${activity('morning','Morning')}${activity('afternoon','Afternoon')}${activity('evening','Evening')}</div></article>`;
    }).join('');
    window.scrollTo({top:result.getBoundingClientRect().top + window.scrollY - 90,behavior:'smooth'});
  };

  const generate = async () => {
    const buttonText = next.textContent;
    next.disabled = true;
    next.textContent = 'Creating your itinerary…';
    try {
      const payload = {
        city:val('city').trim(), country:val('country'), origin:val('origin').trim(),
        depart:val('depart'), return:val('return'), travelers:val('travellers') || '2',
        budget:form.querySelector('[name="budget"]:checked')?.value || 'Standard',
        pace:form.querySelector('[name="pace"]:checked')?.value || 'Balanced',
        amount:val('amount'), currency:val('currency') || 'USD',
        interests:[...form.querySelectorAll('[name="interests[]"]:checked')].map(input => input.value),
        notes:val('notes').trim()
      };
      const response = await fetch(form.dataset.generateUrl, {
        method:'POST', credentials:'same-origin',
        headers:{'Content-Type':'application/json','X-CSRF-Token':form.dataset.csrfToken},
        body:JSON.stringify(payload)
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'Could not create the itinerary. Please try again.');
      const start = new Date(`${payload.depart}T12:00:00`);
      const end = new Date(`${payload.return}T12:00:00`);
      const days = Math.round((end - start) / 86400000);
      generated = {
        id:editDbId || editId || `trip-${Date.now()}`,
        city:payload.city, country:payload.country, origin:payload.origin,
        depart:payload.depart, return:payload.return, travelers:payload.travelers,
        budget:payload.budget, pace:payload.pace, amount:payload.amount, currency:payload.currency,
        interests:payload.interests, notes:payload.notes, days,
        daily:result.daily, total:result.total, stays:result.stays || [], foods:result.foods || [], beaches:result.beaches || [], modelUsed:result.modelUsed
      };
      render();
    } catch (error) {
      window.Travely?.toast(error.message || 'Could not create the itinerary. Please try again.');
    } finally {
      next.disabled = false;
      next.textContent = buttonText;
    }
  };

  back.addEventListener('click', () => setStep(step - 1));
  next.addEventListener('click', () => {
    if (step === 1 && !form.elements.city.value.trim()) { form.elements.city.focus(); form.elements.city.reportValidity(); return; }
    if (step === 2) {
      const departure = val('depart'), returning = val('return');
      if (!departure || !returning) { form.reportValidity(); return; }
      if (returning <= departure) { form.elements.return.setCustomValidity('Return date must be after departure.'); form.elements.return.reportValidity(); return; }
      form.elements.return.setCustomValidity('');
    }
    if (step < 6) { setStep(step + 1); return; }
    generate();
  });
  form.addEventListener('change', event => {
    if (event.target.name === 'country' && !val('city')) form.elements.city.placeholder = `A city in ${val('country')}`;
  });

  const presetCity = params.get('destination');
  if (presetCity) form.elements.city.value = presetCity;
  const restore = saved => {
    form.elements.country.value = saved.country || '';
    form.elements.city.value = saved.city || '';
    form.elements.origin.value = saved.origin || '';
    form.elements.depart.value = saved.depart || '';
    form.elements.return.value = saved.return || '';
    form.elements.travellers.value = saved.travelers || '2';
    form.elements.amount.value = saved.amount || '';
    form.elements.currency.value = saved.currency || 'USD';
    if (form.elements.notes) form.elements.notes.value = saved.notes || '';
    form.querySelectorAll('[name="budget"]').forEach(input => input.checked = input.value === (saved.budget || 'Standard'));
    form.querySelectorAll('[name="pace"]').forEach(input => input.checked = input.value === (saved.pace || 'Balanced'));
    form.querySelectorAll('[name="interests[]"]').forEach(input => input.checked = (saved.interests || []).includes(input.value));
  };
  if (editId) {
    try { const saved = JSON.parse(localStorage.getItem('travelyTrips') || '[]').find(trip => String(trip.id) === editId); if (saved) restore(saved); } catch {}
  }
  if (editDbId && form.dataset.authenticated === '1') {
    fetch(`${form.dataset.getUrl}?id=${encodeURIComponent(editDbId)}`,{credentials:'same-origin'})
      .then(response => response.ok ? response.json() : Promise.reject())
      .then(restore).catch(() => window.Travely?.toast('Could not load that saved trip.'));
  }

  document.querySelector('[data-edit-plan]')?.addEventListener('click', () => {
    document.querySelector('[data-itinerary-result]').classList.add('hidden');
    form.closest('.planner-panel').classList.remove('hidden');
    setStep(1);
  });
  document.querySelector('[data-print-plan]')?.addEventListener('click', () => window.print());
  document.querySelector('[data-save-trip]')?.addEventListener('click', async () => {
    if (!generated) return;
    const button = document.querySelector('[data-save-trip]');
    button.disabled = true;
    try {
      if (form.dataset.authenticated === '1') {
        const response = await fetch(form.dataset.saveUrl,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':form.dataset.csrfToken},body:JSON.stringify(generated)});
        const result = await response.json();
        if (!response.ok) throw new Error(result.error || 'Could not save trip.');
        generated.id = String(result.id);
      }
      let trips = [];
      try { trips = JSON.parse(localStorage.getItem('travelyTrips') || '[]'); } catch {}
      trips = trips.filter(trip => String(trip.id) !== String(generated.id));
      trips.unshift(generated);
      localStorage.setItem('travelyTrips',JSON.stringify(trips));
      window.Travely?.toast(form.dataset.authenticated === '1' ? 'Trip saved to your Travely account.' : 'Trip saved on this device. Log in to sync saved trips to your account.');
    } catch (error) {
      window.Travely?.toast(error.message || 'Could not save trip.');
    } finally { button.disabled = false; }
  });
})();
