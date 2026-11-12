<?php $title='Emergency assistance'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-emergency">
  <div class="container">
    <span class="eyebrow eyebrow-light">KEEP USEFUL DETAILS CLOSE</span>
    <h1>Support for the unexpected.</h1>
    <p>Prepare before you travel, so it is easier to know where to turn if plans change.</p>
  </div>
</section>
<section class="container section">
  <div class="notice notice-danger">
    <b>If you are in immediate danger</b>
    <p>Contact local emergency services directly. This demo page is not monitored and cannot dispatch assistance.</p>
  </div>
  <div class="emergency-search panel">
    <label class="field">
      <span>Select destination country</span>
      <select data-emergency-country>
        <option>Japan</option>
        <option>France</option>
        <option>United Arab Emirates</option>
        <option>Thailand</option>
        <option>United Kingdom</option>
      </select>
    </label>
    <span class="demo-badge">DEMONSTRATION CONTACTS — VERIFY OFFICIALLY</span>
  </div>
  <div class="emergency-grid" data-emergency-grid>
    <?php foreach([['Police','Police services','police'],['Ambulance','Medical emergency','ambulance'],['Fire department','Fire and rescue','fire'],['Tourist police','Visitor assistance','tourist'],['Embassy / consulate','Your home country representation','embassy']] as $x): ?>
    <article class="emergency-card">
      <span class="emergency-symbol">+</span>
      <div>
        <small>
          <?= e($x[1]) ?>
        </small>
        <h3>
          <?= e($x[0]) ?>
        </h3>
        <b data-contact="<?= e($x[2]) ?>">Check official local source</b>
        <p>Example contact guidance only. Confirm the number and availability with official sources.</p>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <div class="checklist-panel">
    <div>
      <span class="eyebrow">BEFORE YOU NEED IT</span>
      <h2>A simple emergency checklist</h2>
    </div>
    <div class="checklist-items">
      <?php foreach(['Contact local emergency services','Contact your embassy or consulate if needed','Keep passport and insurance details accessible','Let your travel companion know where you are','Follow instructions from local authorities'] as $x): ?>
      <label>
        <input type="checkbox"> <span>
          <?= e($x) ?>
        </span>
      </label>
      <?php endforeach; ?>
    </div>
  </div>
  <p class="small-muted">Emergency contacts vary and can change. Verify the right numbers and procedures through official government, emergency service and embassy sources before travel.</p>
</section>
<?php require 'includes/footer.php'; ?>

