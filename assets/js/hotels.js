(() => {
  const form = document.querySelector('[data-hotel-search]');
  const results = document.querySelector('[data-hotel-results]');
  if (!form || !results) return;
  const message = results.querySelector('[data-hotel-message]');
  const empty = results.querySelector('[data-hotel-empty]');
  const meta = results.querySelector('[data-hotel-meta]');
  const submit = form.querySelector('[type="submit"]');
  let hotels = [];

  const el = (tag, className, text) => {
    const item = document.createElement(tag);
    if (className) item.className = className;
    if (text !== undefined) item.textContent = text;
    return item;
  };
  const safeLink = (url) => {
    try { const parsed = new URL(url); return ['https:', 'http:'].includes(parsed.protocol) ? parsed.href : ''; }
    catch { return ''; }
  };
  const currencyText = (amount, currency) => `${currency || ''} ${Number(amount || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`.trim();
  const payloadPost = async (url, payload) => {
    const response = await fetch(url, {method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(payload),cache:'no-store'});
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Hotel service request failed.');
    return data;
  };

  const refreshFilter = () => {
    const maxPrice = Number(document.querySelector('[data-price-filter]')?.value || Infinity);
    const minRating = Number(document.querySelector('[data-rating-filter]')?.value || 0);
    const minStars = Number(document.querySelector('[data-stars-filter]')?.value || 0);
    const refundableOnly = Boolean(document.querySelector('[data-refundable-filter]')?.checked);
    const breakfastOnly = Boolean(document.querySelector('[data-breakfast-filter]')?.checked);
    let visible = 0;
    results.querySelectorAll('.hotel-card').forEach((card) => {
      const hotel = card._hotelData;
      const offers = hotel.offers.filter((offer) => Number(offer.price) <= maxPrice && (!refundableOnly || offer.refundable) && (!breakfastOnly || /breakfast/i.test(offer.board_name || '')));
      const show = Number(hotel.rating || 0) >= minRating && Number(hotel.stars || 0) >= minStars && offers.length > 0;
      card.classList.toggle('hidden', !show);
      card.querySelector('[data-room-select]').replaceChildren();
      offers.forEach((offer) => {
        const option = el('option','',`${offer.room_name} · ${currencyText(offer.price,offer.currency)} · ${offer.board_name}${offer.refundable?' · refundable':''}`);
        option.value = String(hotel.offers.indexOf(offer));
        card.querySelector('[data-room-select]').append(option);
      });
      const select = card.querySelector('[data-room-select]');
      if (offers.length) {
        select.disabled = false;
        select.value = String(hotel.offers.indexOf(offers[0]));
        card.querySelector('[data-card-price]').textContent = currencyText(offers[0].price, offers[0].currency);
      } else {
        select.disabled = true;
        card.querySelector('[data-card-price]').textContent = 'No matching rate';
      }
      if (show) visible++;
    });
    empty?.classList.toggle('hidden', hotels.length === 0 || visible > 0);
    if (hotels.length && visible === 0 && message) { message.textContent = 'No available stays match these filters.'; message.classList.remove('hidden'); }
    else if (message && hotels.length) message.classList.add('hidden');
  };

  const createCard = (hotel) => {
    const card = el('article','hotel-card');
    card._hotelData = hotel;
    const image = el('div','hotel-image');
    const imageUrl = safeLink(hotel.image);
    if (imageUrl) image.style.setProperty('--card-image',`url("${imageUrl.replace(/["\\]/g,'')}")`);
    image.append(el('span','hotel-type',hotel.stars ? `${hotel.stars} stars` : 'Hotel'));
    card.append(image);

    const info = el('div','hotel-info');
    const title = el('div','hotel-title-row');
    const heading = el('div');
    heading.append(el('h3','',hotel.name));
    heading.append(el('span','',hotel.address || hotel.city || ''));
    title.append(heading);
    if (Number.isFinite(Number(hotel.rating))) title.append(el('span','rating-badge',`★ ${hotel.rating}/10`));
    info.append(title);
    info.append(el('small','hotel-research-note',`${hotel.review_count || 0} reviews · live rate for selected dates`));

    const rateRow = el('div','hotel-rate-select-row');
    const select = el('select','hotel-room-select'); select.dataset.roomSelect='';
    rateRow.append(select);
    info.append(rateRow);

    const actions = el('div','hotel-price-row');
    const price = el('b','',currencyText(hotel.offers[0].price,hotel.offers[0].currency)); price.dataset.cardPrice='';
    actions.append(price);
    const detailsButton = el('button','button button-outline button-small','Hotel details');
    detailsButton.type='button'; detailsButton.dataset.hotelDetails=''; actions.append(detailsButton);
    const selectRoom = el('a','button button-primary button-small','Select room');
    selectRoom.href = `https://www.google.com/search?q=${encodeURIComponent(hotel.name)}`;
    selectRoom.target = '_blank';
    selectRoom.rel = 'noopener noreferrer';
    actions.append(selectRoom);
    info.append(actions);

    const detailBox = el('div','hotel-detail-box hidden'); detailBox.dataset.hotelDetailBox='';
    info.append(detailBox);
    card.append(info);

    select.addEventListener('change', () => {
      const offer = hotel.offers[Number(select.value)];
      if (offer) price.textContent=currencyText(offer.price,offer.currency);
    });
    detailsButton.addEventListener('click', async () => {
      if (detailBox.dataset.loaded === 'true') { detailBox.classList.toggle('hidden'); return; }
      detailsButton.disabled=true; detailsButton.textContent='Loading details…';
      try {
        const response=await fetch(`api/hotels.php?action=details&hotelId=${encodeURIComponent(hotel.id)}`,{headers:{Accept:'application/json'},cache:'no-store'});
        const data=await response.json(); if(!response.ok) throw new Error(data.error||'Could not load hotel details.');
        const detail=data.hotel||{};
        if(detail.description) detailBox.append(el('p','',detail.description.replace(/<[^>]*>/g,' ').replace(/\s+/g,' ').trim()));
        if(detail.important_information) detailBox.append(el('p','',detail.important_information));
        if(Array.isArray(detail.facilities)&&detail.facilities.length) detailBox.append(el('p','hotel-detail-facilities',`Facilities: ${detail.facilities.join(' · ')}`));
        if(detail.checkin_checkout_times) detailBox.append(el('p','',`Check-in/out: ${JSON.stringify(detail.checkin_checkout_times)}`));
        const website=safeLink(detail.website);
        if(website){const a=el('a','','Hotel website');a.href=website;a.target='_blank';a.rel='noopener noreferrer';detailBox.append(a);}
        if(Array.isArray(detail.images)&&detail.images.length){const gallery=el('div','hotel-detail-gallery');detail.images.slice(0,4).forEach((url)=>{const src=safeLink(url);if(src){const img=document.createElement('img');img.src=src;img.alt=`${hotel.name} property photo`;img.loading='lazy';gallery.append(img);}});detailBox.append(gallery);}
        detailBox.dataset.loaded='true';detailBox.classList.remove('hidden');
      } catch(error){window.Travely?.toast(error.message,'error');}
      finally{detailsButton.disabled=false;detailsButton.textContent='Hotel details';}
    });
    return card;
  };

  document.querySelectorAll('[data-rating-filter],[data-stars-filter],[data-refundable-filter],[data-breakfast-filter]').forEach((control)=>control.addEventListener('change',refreshFilter));
  document.querySelector('[data-price-filter]')?.addEventListener('input',(event)=>{document.querySelector('[data-price-label]').textContent=Number(event.target.value).toLocaleString();refreshFilter();});
  document.querySelector('[data-hotel-sort]')?.addEventListener('change',(event)=>{
    const cards=[...results.querySelectorAll('.hotel-card')];
    if(event.target.value==='name') cards.sort((a,b)=>a._hotelData.name.localeCompare(b._hotelData.name));
    if(event.target.value==='price') cards.sort((a,b)=>a._hotelData.offers[0].price-b._hotelData.offers[0].price);
    if(event.target.value==='rating') cards.sort((a,b)=>(b._hotelData.rating||0)-(a._hotelData.rating||0));
    cards.forEach((card)=>results.insertBefore(card,empty));
  });

  const today=new Date();const localDate=new Date(today.getTime()-today.getTimezoneOffset()*60000).toISOString().slice(0,10);
  const checkin=form.elements.checkin,checkout=form.elements.checkout;checkin.min=localDate;checkout.min=localDate;
  checkin.addEventListener('change',()=>{checkout.min=checkin.value||localDate;});
  form.addEventListener('submit',async(event)=>{
    event.preventDefault();if(!form.reportValidity())return;
    if(checkout.value<=checkin.value){checkout.setCustomValidity('Check-out must be after check-in.');checkout.reportValidity();return;}checkout.setCustomValidity('');
    submit.disabled=true;submit.textContent='Searching rates…';
    results.querySelectorAll('.hotel-card').forEach((card)=>card.remove());hotels=[];empty?.classList.add('hidden');meta?.classList.add('hidden');
    if(message){message.textContent='Searching available hotels and room rates…';message.classList.remove('hidden');}
    try{
      const payload=Object.fromEntries(new FormData(form).entries());
      const data=await payloadPost('api/hotels.php?action=search',payload);hotels=data.hotels||[];
      if(!hotels.length){if(message){message.textContent=data.message||'No hotels with rates were found for those dates. Try different dates or a nearby destination.';message.classList.remove('hidden');}return;}
      hotels.forEach((hotel)=>results.insertBefore(createCard(hotel),empty));
      if(message)message.classList.add('hidden');
      const searched=new Date(data.searched_at||Date.now());
      if(meta){meta.textContent=`${hotels.length} properties with available room rates · searched ${searched.toLocaleString()} · ${data.sandbox?'Sandbox rates; verify prices on the hotel site.':'Live Nuitee rates; booking continues on Google.'}`;meta.classList.remove('hidden');}
      const prices=hotels.flatMap((hotel)=>hotel.offers.map((offer)=>Number(offer.price))).filter(Number.isFinite);
      if(prices.length){const maximum=Math.ceil(Math.max(...prices)/100)*100;const slider=document.querySelector('[data-price-filter]');slider.max=String(Math.max(maximum,100));slider.value=slider.max;document.querySelector('[data-price-label]').textContent=Number(slider.value).toLocaleString();}
      refreshFilter();
    }catch(error){if(message){message.textContent=error.message||'Hotel search failed.';message.classList.remove('hidden');}window.Travely?.toast(error.message||'Hotel search failed.','error');}
    finally{submit.disabled=false;submit.textContent='Search live rates →';}
  });

  const homeSearch = new URLSearchParams(window.location.search).get('autoSearch') === '1';
  if (homeSearch) {
    window.history.replaceState({}, '', window.location.pathname);
    if (form.elements.destination.value && checkin.value && checkout.value) form.requestSubmit();
  }

})();
