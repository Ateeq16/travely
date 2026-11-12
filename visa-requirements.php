<?php $title='Visa & travel requirements'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-info">
  <div class="container">
    <span class="eyebrow eyebrow-light">A MORE PREPARED DEPARTURE</span>
    <h1>Know what to check before you go.</h1>
    <p>A useful starting point for your research. Always confirm details with official authorities.</p>
  </div>
</section>
<section class="container section">
  <div class="panel info-search-panel">
    <form data-guidance-form class="form-grid">
      <label class="field">
        <span>Traveler nationality</span>
        <select name="nationality">
          <option>Pakistan</option>
          <option>United Kingdom</option>
          <option>United States</option>
          <option>France</option>
        </select>
      </label>
      <label class="field">
        <span>Destination</span>
        <select name="destination">
          <option>Japan</option>
          <option>France</option>
          <option>United Arab Emirates</option>
          <option>Türkiye</option>
        </select>
      </label>
      <label class="field">
        <span>Travel purpose</span>
        <select name="purpose">
          <option>Tourism</option>
          <option>Business</option>
          <option>Study</option>
          <option>Transit</option>
        </select>
      </label>
      <label class="field">
        <span>Duration</span>
        <select name="duration">
          <option>Up to 30 days</option>
          <option>31–90 days</option>
          <option>More than 90 days</option>
        </select>
      </label>
      <button class="button button-primary" type="submit">Show guidance →</button>
    </form>
  </div>
  <div class="notice notice-warning">
    <b>General guidance only</b>
    <p>Visa and immigration information is provided for general guidance only. Always verify the latest requirements through official government and embassy sources.</p>
  </div>
  <div class="info-results" data-guidance-results>
    <div class="section-heading">
      <div>
        <span class="eyebrow">DEMO RESEARCH CHECKLIST</span>
        <h2>Things to verify for Japan</h2>
        <p>Illustrative information for demonstration · reviewed <?= date('F Y') ?>
        </p>
      </div>
      <span class="demo-badge">NOT OFFICIAL ADVICE</span>
    </div>
    <div class="guidance-grid">
      <article class="info-card">
        <span class="info-icon">01</span>
        <h3>Entry permission</h3>
        <p>Visa rules depend on nationality, purpose and length of stay. Confirm eligibility and application steps with the destination country's official immigration and embassy resources.</p>
        <a href="https://www.mofa.go.jp/j_info/visit/visa/" target="_blank" rel="noopener">Japan Ministry of Foreign Affairs ↗</a>
      </article>
      <article class="info-card">
        <span class="info-icon">02</span>
        <h3>Passport validity</h3>
        <p>Check that your passport is valid for your full stay and has space for entry documentation. Requirements can vary by itinerary and carrier.</p>
      </article>
      <article class="info-card">
        <span class="info-icon">03</span>
        <h3>Documents to prepare</h3>
        <p>Consider keeping a copy of your return details, accommodation information, proof of funds and travel insurance details accessible.</p>
      </article>
      <article class="info-card">
        <span class="info-icon">04</span>
        <h3>Embassy & consulate</h3>
        <p>Locate your country's embassy or consular services before departure. Save their official contact details for your destination.</p>
      </article>
    </div>
    <p class="small-muted">Last reviewed: <?= date('F Y') ?> · Demonstration content. Travely does not provide legal or immigration decisions.</p>
  </div>
</section>
<?php require 'includes/footer.php'; ?>

