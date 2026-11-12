(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const toast = (message, type = '') => {
    const region = $('.toast-region'); if (!region) return;
    const node = document.createElement('div'); node.className = `toast ${type}`; node.textContent = message; region.append(node);
    window.setTimeout(() => node.remove(), 3600);
  };
  window.Travely = { toast };

  const toggle = $('.menu-toggle'), nav = $('.primary-nav');
  const header = $('.site-header');
  if (header && document.body.classList.contains('home-page')) {
    const updateHeader = () => header.classList.toggle('scrolled', window.scrollY > 90);
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
  }
  toggle?.addEventListener('click', () => { const open = nav.classList.toggle('open'); toggle.setAttribute('aria-expanded', String(open)); });
  $$('.nav-more-toggle').forEach(btn => btn.addEventListener('click', () => {
    const parent = btn.closest('.nav-more'), open = parent.classList.toggle('open'); btn.setAttribute('aria-expanded', String(open));
  }));

  const searchTabs = $$('[data-search-tab]');
  searchTabs.forEach(tab => tab.addEventListener('click', () => {
    searchTabs.forEach(t => { const active = t === tab; t.classList.toggle('active', active); t.setAttribute('aria-selected', String(active)); });
    $$('[data-search-panel]').forEach(p => p.classList.toggle('active', p.dataset.searchPanel === tab.dataset.searchTab));
  }));
  $$('[data-return-date]').forEach(input => {
    const form = input.closest('form');
    form?.addEventListener('submit', e => {
      const depart = $('input[name="depart"]', form);
      if (depart?.value && input.value && input.value < depart.value) { e.preventDefault(); input.setCustomValidity('Return date must be on or after departure.'); input.reportValidity(); }
      else input.setCustomValidity('');
    });
  });
  $$('[data-swap], .search-form .swap-button').forEach(btn => btn.addEventListener('click', () => {
    const form = btn.closest('form'), fields = $$('input[name="from"], input[name="to"]', form);
    if (fields.length > 1) [fields[0].value, fields[1].value] = [fields[1].value, fields[0].value];
  }));
  $$('[data-demo-select]').forEach(btn => btn.addEventListener('click', () => toast('Sample information only — live booking is not connected.')));

  const cards = $$('[data-destination-card]');
  const destinationSearch = $('[data-destination-search]');
  const applyDestinations = () => {
    if (!destinationSearch) return;
    const q = destinationSearch.value.trim().toLowerCase(), country = $('[data-country-filter]')?.value || '', continent = $('[data-continent-filter]')?.value || '', category = $('[data-category-filter]')?.value || '';
    const allCards = $$('[data-name]'); let count = 0;
    allCards.forEach(card => {
      const show = (!q || card.dataset.name.toLowerCase().includes(q)) && (!country || card.dataset.country === country) && (!continent || card.dataset.continent === continent) && (!category || card.dataset.category === category);
      card.classList.toggle('hidden', !show); if (show) count++;
    });
    $('[data-destination-empty]')?.classList.toggle('hidden', count > 0);
  };
  [destinationSearch, $('[data-country-filter]'), $('[data-continent-filter]'), $('[data-category-filter]')].filter(Boolean).forEach(el => el.addEventListener('input', applyDestinations));

  const applyRules = () => {
    const q = ($('[data-rule-search]')?.value || '').toLowerCase(), country = $('[data-rule-country]')?.value || '', category = $('[data-rule-category]')?.value || '';
    let count = 0;
    $$('[data-search-text]').forEach(card => {
      const show = (!q || card.dataset.searchText.toLowerCase().includes(q)) && (!country || card.dataset.country === country) && (!category || card.dataset.category === category);
      card.classList.toggle('hidden', !show); if (show) count++;
    });
    $('[data-rule-empty]')?.classList.toggle('hidden', count > 0);
  };
  ['[data-rule-search]','[data-rule-country]','[data-rule-category]'].map(s => $(s)).filter(Boolean).forEach(el => el.addEventListener('input', applyRules));

  $('[data-guidance-form]')?.addEventListener('submit', e => {
    e.preventDefault(); const form = e.currentTarget, country = form.destination.value;
    const result = $('[data-guidance-results]'); if (result) { $('h2', result).textContent = `Things to verify for ${country}`; const source=$('.info-card a',result); if(source){if(country==='Japan'){source.href='https://www.mofa.go.jp/j_info/visit/visa/';source.target='_blank';source.rel='noopener';source.textContent='Japan Ministry of Foreign Affairs ↗';}else{source.removeAttribute('href');source.removeAttribute('target');source.textContent=`Find ${country}'s official immigration or embassy website`;}} result.scrollIntoView({behavior:'smooth',block:'start'}); }
    toast('Showing general demo guidance. Check official government sources.');
  });
  $('[data-emergency-country]')?.addEventListener('change', e => {
    const country = e.target.value;
    $$('[data-contact]').forEach(node => { node.textContent = `${country}: verify contact through an official source`; });
  });

  const profileForm = $('[data-profile-form]');
  if (profileForm) {
    try { const p = JSON.parse(localStorage.getItem('travelyProfile') || '{}');
      Object.entries(p).forEach(([key,value]) => { if (key === 'interests') $$('input[name="interests[]"]',profileForm).forEach(x=>x.checked=value.includes(x.value)); else if (profileForm.elements[key]) profileForm.elements[key].value=value; });
      if (p.name) $('[data-profile-avatar]').textContent = p.name.trim().charAt(0).toUpperCase();
    } catch {}
    profileForm.addEventListener('submit', e => { e.preventDefault(); const fd = new FormData(profileForm), p = {name:fd.get('name'),email:fd.get('email'),home:fd.get('home'),currency:fd.get('currency'),interests:fd.getAll('interests[]')}; localStorage.setItem('travelyProfile', JSON.stringify(p)); $('[data-profile-avatar]').textContent = p.name.trim().charAt(0).toUpperCase(); $('[data-profile-message]').textContent='Preferences saved on this device.'; toast('Your demo preferences are saved.'); });
  }
  $$('[data-auth-form]').forEach(form => form.addEventListener('submit', e => {
    e.preventDefault(); const data = new FormData(form), mode = form.dataset.authMode;
    if (mode === 'register' && data.get('password') !== data.get('confirm')) { $('[data-auth-message]',form).textContent='Those passwords do not match.'; return; }
    const profile = JSON.parse(localStorage.getItem('travelyProfile') || '{}');
    if (mode === 'register') { profile.name = data.get('name'); profile.email = data.get('email'); localStorage.setItem('travelyProfile', JSON.stringify(profile)); $('[data-auth-message]',form).textContent='Demo profile created on this device. Your password was not saved.'; }
    else { $('[data-auth-message]',form).textContent='Demo sign-in complete for this session. No password was saved.'; }
  }));
  $('[data-contact-form]')?.addEventListener('submit', e => { e.preventDefault(); $('[data-contact-message]').textContent='Thanks for your note. This demo form does not send messages.'; e.currentTarget.reset(); });

  const currencyPref = $('[data-display-currency]');
  if (currencyPref) { const profile = JSON.parse(localStorage.getItem('travelyProfile') || '{}'); if (profile.currency) currencyPref.value=profile.currency; currencyPref.addEventListener('change',()=>toast(`Display preference set to ${currencyPref.value}. Sample prices may still show USD.`)); }

  const savedTrips = $('[data-saved-trips]');
  if (savedTrips) {
    let trips=[]; try { trips=JSON.parse(localStorage.getItem('travelyTrips')||'[]'); } catch {}
    if (trips.length) {
      savedTrips.innerHTML=trips.map(trip=>`<article class="saved-trip-card" data-trip-id="${safeText(trip.id)}"><div><h3>${safeText(trip.city)}, ${safeText(trip.country)}</h3><p>${safeText(trip.depart||'Dates flexible')} · ${safeText(trip.days)} days · ${safeText(trip.travelers)} travellers · ~${safeText(trip.currency||'USD')} ${Number(trip.total||0).toLocaleString()} estimate</p></div><div class="saved-trip-actions"><button type="button" data-view-trip>View plan</button><a href="trip-planner.php?edit=${encodeURIComponent(trip.id)}">Edit</a><button type="button" data-delete-trip>Delete</button></div><div class="saved-trip-detail hidden"></div></article>`).join('');
      savedTrips.addEventListener('click',e=>{
        const card=e.target.closest('[data-trip-id]'); if(!card)return; const trip=trips.find(x=>x.id===card.dataset.tripId); if(!trip)return;
        if(e.target.closest('[data-delete-trip]')) { trips=trips.filter(x=>x.id!==trip.id); localStorage.setItem('travelyTrips',JSON.stringify(trips)); card.remove(); if(!trips.length) location.reload(); }
        if(e.target.closest('[data-view-trip]')) { const box=$('.saved-trip-detail',card); if(box.classList.contains('hidden')) { box.innerHTML=`<b>${safeText(trip.pace||'Balanced')} pace · ${safeText(trip.budget||'Standard')} style</b><p>${(trip.daily||[]).map(d=>`Day ${safeText(d.day)}: ${safeText(d.morning)}, ${safeText(d.afternoon)}, ${safeText(d.evening)}`).join('<br>')}</p><small>All activities and costs are sample estimates.</small>`; box.classList.remove('hidden'); } else box.classList.add('hidden'); }
      });
    }
  }
  function safeText(v) { return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
})();
