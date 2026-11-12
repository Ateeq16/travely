<?php $title='Currency converter'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-currency">
  <div class="container">
    <span class="eyebrow eyebrow-light">GET A SENSE OF THE NUMBERS</span>
    <h1>Make your money make sense.</h1>
    <p>Try a simple conversion with clearly labelled demonstration rates.</p>
  </div>
</section>
<section class="container currency-wrap">
  <div class="currency-card panel">
    <span class="eyebrow">TRAVEL BUDGET HELPER</span>
    <h2>Currency converter</h2>
    <p>Estimate a conversion for your trip planning.</p>
    <form data-currency-form>
      <label class="field">
        <span>Amount</span>
        <input name="amount" type="number" value="100" min="0.01" step="any" required>
      </label>
      <div class="currency-pair">
        <label class="field">
          <span>From</span>
          <select name="from">
            <option>USD</option>
            <option>PKR</option>
            <option>EUR</option>
            <option>GBP</option>
            <option>JPY</option>
            <option>AED</option>
            <option>TRY</option>
          </select>
        </label>
        <button class="swap-button" type="button" data-currency-swap aria-label="Swap currencies">↔</button>
        <label class="field">
          <span>To</span>
          <select name="to">
            <option>PKR</option>
            <option>USD</option>
            <option>EUR</option>
            <option>GBP</option>
            <option>JPY</option>
            <option>AED</option>
            <option>TRY</option>
          </select>
        </label>
      </div>
      <button class="button button-primary" type="submit">Convert estimate →</button>
    </form>
    <div class="conversion-result" data-conversion-result aria-live="polite">
      <span>Estimated conversion</span>
      <strong data-converted-amount>₨ 27,850.00</strong>
      <p data-conversion-rate>1 USD ≈ 278.50 PKR</p>
    </div>
    <div class="notice notice-info">
      <b>Sample rates only</b>
      <p>Rates are static demonstration values and are not live, guaranteed or suitable for financial transactions. Checked: <?= date('F Y') ?>.</p>
    </div>
  </div>
  <aside class="currency-aside">
    <div class="aside-illustration">↗</div>
    <h3>Planning a trip budget?</h3>
    <p>Use this tool for a rough idea, then check a trusted current source before exchanging money or making a payment.</p>
    <a class="text-link" href="trip-planner.php">Build a trip plan →</a>
  </aside>
</section>
<?php require 'includes/footer.php'; ?>

