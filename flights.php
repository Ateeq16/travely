<?php $title='Flights'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact">
  <div class="container">
    <span class="eyebrow eyebrow-light">FIND YOUR WAY THERE</span>
    <h1>Let the journey begin.</h1>
    <p>Compare sample routes and imagine what's possible.</p>
  </div>
</section>
<section class="container page-search-overlap">
  <div class="panel">
    <form class="flight-form" data-flight-search>
      <div class="trip-type" role="group" aria-label="Trip type">
        <label>
          <input type="radio" name="tripType" value="round" checked> Round trip</label>
        <label>
          <input type="radio" name="tripType" value="oneway"> One way</label>
        <label>
          <input type="radio" name="tripType" value="multi"> Multi-city</label>
      </div>
      <div class="form-grid flight-fields">
        <label class="field">
          <span>From</span>
          <input name="from" value="Lahore (LHE)" required>
        </label>
        <button type="button" class="swap-button" data-swap aria-label="Swap locations">↔</button>
        <label class="field">
          <span>To</span>
          <input name="to" placeholder="City or airport" required>
        </label>
        <label class="field">
          <span>Departure</span>
          <input type="date" name="depart" required>
        </label>
        <label class="field">
          <span>Return</span>
          <input type="date" name="return">
        </label>
        <label class="field">
          <span>Adults</span>
          <select name="adults">
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
          </select>
        </label>
        <label class="field">
          <span>Children</span>
          <select name="children">
            <option>0</option>
            <option>1</option>
            <option>2</option>
          </select>
        </label>
        <label class="field">
          <span>Cabin class</span>
          <select name="class">
            <option>Economy</option>
            <option>Premium economy</option>
            <option>Business</option>
            <option>First</option>
          </select>
        </label>
      </div>
      <div class="form-actions">
        <span class="demo-note">Demo routes and prices for planning only.</span>
        <button class="button button-primary" type="submit">Search sample flights →</button>
      </div>
    </form>
  </div>
  <div class="results-heading">
    <div>
      <span class="eyebrow">SAMPLE ITINERARIES</span>
      <h2>Possible ways to get there</h2>
      <p data-flight-route>Example routes from Lahore. Availability and fares are not live.</p>
    </div>
    <span class="demo-badge">DEMO DATA · NOT BOOKABLE</span>
  </div>
  <div class="flight-results" data-flight-results>
    <?php $flights=[['Emirates','EK 625 · Airbus A380','21:45','05:20','7h 35m','LHE · Lahore','DXB · Dubai','Nonstop','$428'],['Qatar Airways','QR 621 · Boeing 787','03:10','10:25','8h 15m','LHE · Lahore','DOH · Doha','1 stop','$512'],['Turkish Airlines','TK 715 · Airbus A330','06:05','12:40','9h 35m','LHE · Lahore','IST · Istanbul','Nonstop','$486']]; foreach($flights as $f): ?>
    <article class="flight-card">
      <div class="airline-mark">
        <?= strtoupper(substr($f[0],0,1)) ?>
      </div>
      <div class="airline-name">
        <b>
          <?= e($f[0]) ?>
        </b>
        <span>
          <?= e($f[1]) ?>
        </span>
      </div>
      <div class="flight-time">
        <b>
          <?= e($f[2]) ?>
        </b>
        <span>
          <?= e($f[5]) ?>
        </span>
      </div>
      <div class="flight-duration">
        <span>
          <?= e($f[4]) ?>
        </span>
        <i>
        </i>
        <small>
          <?= e($f[6]) ?>
        </small>
      </div>
      <div class="flight-time">
        <b>
          <?= e($f[3]) ?>
        </b>
        <span>
          <?= e($f[6]) ?>
        </span>
      </div>
      <div class="flight-price">
        <b>
          <?= e($f[8]) ?>
        </b>
        <span>sample fare</span>
        <button class="button button-dark button-small" type="button" data-demo-select>View details</button>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>

