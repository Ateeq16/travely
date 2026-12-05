<?php $title='Trip planner'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-planner">
  <div class="container">
    <span class="eyebrow eyebrow-light">A TRIP THAT FEELS LIKE YOURS</span>
    <h1>Make a little room for more.</h1>
    <p>Tell us how you like to travel. We'll help sketch out a thoughtful first itinerary.</p>
  </div>
</section>
<section class="container planner-wrap">
  <div class="planner-panel panel">
    <div class="planner-progress">
      <div>
        <span class="eyebrow">YOUR TRIP, YOUR PACE</span>
        <b data-step-count>Step 1 of 6</b>
      </div>
      <div class="progress-track">
        <span data-progress style="width:16.66%">
        </span>
      </div>
    </div>
    <form id="planner-form" data-planner-form data-generate-url="<?= e($basePath) ?>/api/generate-trip.php" data-save-url="<?= e($basePath) ?>/api/save-trip.php" data-get-url="<?= e($basePath) ?>/api/get-trip.php" data-authenticated="<?= current_user() ? '1' : '0' ?>" data-csrf-token="<?= e(csrf_token()) ?>">
      <section class="planner-step active" data-step="1">
        <h2>Where would you like to go?</h2>
        <p>Pick a place to start. You can adjust the details later.</p>
        <div class="form-grid">
          <label class="field">
            <span>Country</span>
            <select name="country" required>
              <option value="">Choose a country</option>
              <option>France</option>
              <option>Japan</option>
              <option>Türkiye</option>
              <option>Italy</option>
              <option>United Arab Emirates</option>
              <option>Thailand</option>
              <option>Malaysia</option>
              <option>United Kingdom</option>
            </select>
          </label>
          <label class="field">
            <span>City or region</span>
            <input name="city" placeholder="e.g. Tokyo" required>
          </label>
          <label class="field">
            <span>Starting from</span>
            <input name="origin" placeholder="e.g. Lahore">
          </label>
        </div>
      </section>
      <section class="planner-step" data-step="2">
        <h2>When are you heading off?</h2>
        <p>Dates help us shape a comfortable pace. Itinerary drafts support trips up to 21 days.</p>
        <div class="form-grid">
          <label class="field">
            <span>Departure</span>
            <input name="depart" type="date" required>
          </label>
          <label class="field">
            <span>Return</span>
            <input name="return" type="date" required>
          </label>
          <label class="field">
            <span>Travellers</span>
            <select name="travellers">
              <option>1</option>
              <option selected>2</option>
              <option>3</option>
              <option>4</option>
              <option>5</option>
              <option>6</option>
            </select>
          </label>
        </div>
      </section>
      <section class="planner-step" data-step="3">
        <h2>What feels comfortable?</h2>
        <p>Choose a budget style. Costs are rough daily estimates, not quotes.</p>
        <div class="budget-options">
          <?php foreach([['Budget','Thoughtful basics'],['Standard','A little more flexibility'],['Premium','Extra comfort'],['Luxury','Make it special']] as $i=>$b): ?>
          <label class="choice-card">
            <input type="radio" name="budget" value="<?= e($b[0]) ?>" <?= $i===1?'checked':'' ?>>
            <span class="choice-check">
            </span>
            <b>
              <?= e($b[0]) ?>
            </b>
            <small>
              <?= e($b[1]) ?>
            </small>
          </label>
          <?php endforeach; ?>
        </div>
        <div class="form-grid">
          <label class="field">
            <span>Total budget estimate</span>
            <input type="number" name="amount" min="1" placeholder="2500">
          </label>
          <label class="field">
            <span>Currency</span>
            <select name="currency">
              <option>USD</option>
              <option>PKR</option>
              <option>EUR</option>
            </select>
          </label>
        </div>
      </section>
      <section class="planner-step" data-step="4">
        <h2>What do you love doing?</h2>
        <p>Choose a few things you'd like your days to include.</p>
        <div class="interest-grid">
          <?php foreach(['Adventure','Nature','History','Shopping','Food','Culture','Beaches','Entertainment','Architecture','Family activities'] as $i): ?>
          <label class="interest-chip">
            <input type="checkbox" name="interests[]" value="<?= e($i) ?>">
            <span>
              <?= e($i) ?>
            </span>
          </label>
          <?php endforeach; ?>
        </div>
      </section>
      <section class="planner-step" data-step="5">
        <h2>Choose your pace</h2>
        <p>We'll use this to balance activity and breathing room.</p>
        <div class="pace-options">
          <?php foreach([['Relaxed','Space to wander and slow down'],['Balanced','A mix of highlights and downtime'],['Fast-paced','See and do as much as you can']] as $i=>$p): ?>
          <label class="pace-card">
            <input type="radio" name="pace" value="<?= e($p[0]) ?>" <?= $i===1?'checked':'' ?>>
            <span>
              <b>
                <?= e($p[0]) ?>
              </b>
              <small>
                <?= e($p[1]) ?>
              </small>
            </span>
            <i>
            </i>
          </label>
          <?php endforeach; ?>
        </div>
        <label class="field">
          <span>Special requests <small>(optional)</small></span>
          <textarea name="notes" rows="3" maxlength="500" placeholder="Accessibility needs, food preferences, or anything else to consider"></textarea>
        </label>
      </section>
      <section class="planner-step" data-step="6">
        <h2>Ready to sketch your trip?</h2>
        <p>Review your trip details before generating an AI itinerary draft.</p>
        <div class="planner-review" data-planner-review>
        </div>
      </section>
      <div class="planner-actions">
        <button type="button" class="button button-outline" data-step-back disabled>← Back</button>
        <span class="demo-note">AI itinerary draft · estimated costs</span>
        <button type="button" class="button button-primary" data-step-next>Continue →</button>
      </div>
    </form>
  </div>
  <section class="itinerary-result hidden" data-itinerary-result>
    <div class="results-heading">
      <div>
        <span class="eyebrow">YOUR FIRST DRAFT</span>
        <h2 data-itinerary-title>Your itinerary</h2>
        <p>AI generated place and food suggestions with rough cost estimates. Hotel rates and availability are not live; confirm details before travel.</p>
      </div>
      <div class="result-actions">
        <button class="button button-outline button-small" data-edit-plan>Edit details</button>
        <button class="button button-outline button-small" data-print-plan>Print</button>
      </div>
    </div>
    <div class="itinerary-overview" data-itinerary-overview>
    </div>
    <div class="trip-recommendations" data-trip-recommendations></div>
    <div class="itinerary-days" data-itinerary-days>
    </div>
    <div class="itinerary-tips">
      <h3>A few helpful reminders</h3>
      <ul>
        <li>Check opening hours and transport routes closer to your travel dates.</li>
        <li>Leave room in your days for a spontaneous stop or a slower morning.</li>
        <li>Confirm current entry requirements through official sources.</li>
      </ul>
    </div>
    <button class="button button-primary" data-save-trip>Save this trip to My Trips →</button>
  </section>
</section>
<?php require 'includes/footer.php'; ?>

