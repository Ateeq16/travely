<?php $title='Explore destinations'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-destinations">
  <div class="container">
    <span class="eyebrow eyebrow-light">FIND YOUR SOMEWHERE</span>
    <h1>Go where curiosity takes you.</h1>
    <p>Explore city breaks, cultural journeys, coastlines and wide-open spaces.</p>
  </div>
</section>
<section class="container section">
  <div class="destination-tools panel">
    <label class="field">
      <span>Search places</span>
      <input type="search" placeholder="Try Paris or Japan" data-destination-search>
    </label>
    <label class="field">
      <span>Continent</span>
      <select data-continent-filter>
        <option value="">Everywhere</option>
        <option>Asia</option>
        <option>Europe</option>
        <option>Middle East</option>
      </select>
    </label>
    <label class="field">
      <span>Travel mood</span>
      <select data-category-filter>
        <option value="">All moods</option>
        <option>Culture</option>
        <option>City break</option>
        <option>Beach</option>
        <option>Food</option>
      </select>
    </label>
    <label class="field">
      <span>Country</span>
      <select data-country-filter>
        <option value="">All countries</option>
        <option>France</option>
        <option>United Arab Emirates</option>
        <option>Türkiye</option>
        <option>United Kingdom</option>
        <option>Japan</option>
        <option>Thailand</option>
        <option>Malaysia</option>
        <option>Italy</option>
      </select>
    </label>
  </div>
  <div class="section-heading results-heading">
    <div>
      <span class="eyebrow">THE WORLD IS OPEN</span>
      <h2>Popular places to begin</h2>
      <p>Ideas, planning notes and daily costs are illustrative estimates.</p>
    </div>
    <span class="demo-badge">8 DESTINATIONS</span>
  </div>
  <div class="destination-grid directory-grid" data-destination-grid>
    <?php $places=[['Paris','France','Europe','Culture','A city for art, long lunches and unhurried walks.','$145','photo-1502602898657-3e91760cbb34'],['Dubai','United Arab Emirates','Middle East','City break','A lively mix of new landmarks and old neighbourhoods.','$95','photo-1512453979798-5ea266f8880c'],['Istanbul','Türkiye','Europe','Food','Crossroads of history, spice and everyday city life.','$75','photo-1524231757912-21f4fe3a7200'],['London','United Kingdom','Europe','Culture','Neighbourhoods, galleries and green corners to explore.','$155','photo-1513635269975-59663e0ac1ad'],['Tokyo','Japan','Asia','City break','A thousand small discoveries in one endlessly layered city.','$120','photo-1536098561742-ca998e48cbcc'],['Bangkok','Thailand','Asia','Food','Street food, river life and temples in joyful contrast.','$65','photo-1508009603885-50cf7c579365'],['Kuala Lumpur','Malaysia','Asia','City break','Big-city energy, lush parks and a brilliant food scene.','$70','photo-1596422846543-75c6fc197f07'],['Rome','Italy','Europe','Culture','Walk through layers of history, one espresso at a time.','$135','photo-1552832230-c0197dd311b5']]; foreach($places as $p): ?>
    <article class="destination-card directory-card" data-country="<?= e($p[1]) ?>" data-continent="<?= e($p[2]) ?>" data-category="<?= e($p[3]) ?>" data-name="<?= e($p[0].' '.$p[1]) ?>">
      <a href="destination-details.php?city=<?= urlencode($p[0]) ?>" class="destination-image" style="--card-image:url('https://images.unsplash.com/<?= e($p[6]) ?>?auto=format&fit=crop&w=900&q=80')">
        <span class="destination-tag">
          <?= e(strtoupper($p[2])) ?>
        </span>
        <span class="destination-arrow">↗</span>
      </a>
      <div class="destination-info">
        <h3>
          <a href="destination-details.php?city=<?= urlencode($p[0]) ?>">
            <?= e($p[0]) ?>
          </a>
        </h3>
        <span>
          <?= e($p[1]) ?>
        </span>
        <p>
          <?= e($p[4]) ?>
        </p>
        <div class="destination-meta">
          <span>
            <?= e($p[5]) ?> <small>daily estimate</small>
          </span>
          <a href="destination-details.php?city=<?= urlencode($p[0]) ?>">Discover →</a>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <p class="empty-state hidden" data-destination-empty>No places found. Try another search or filter.</p>
</section>
<?php require 'includes/footer.php'; ?>


