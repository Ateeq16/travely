<?php $title='Hotels'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-hotels">
  <div class="container">
    <span class="eyebrow eyebrow-light">A PLACE TO LAND</span>
    <h1>Find your kind of stay.</h1>
    <p>Browse sample stays to shape the feel of your trip.</p>
  </div>
</section>
<section class="container page-search-overlap">
  <div class="panel">
    <form data-hotel-search class="hotel-search">
      <label class="field">
        <span>Destination</span>
        <input name="destination" placeholder="City or region" value="Dubai" required>
      </label>
      <label class="field">
        <span>Check in</span>
        <input type="date" name="checkin" required>
      </label>
      <label class="field">
        <span>Check out</span>
        <input type="date" name="checkout" required>
      </label>
      <label class="field">
        <span>Rooms</span>
        <select>
          <option>1 room</option>
          <option>2 rooms</option>
          <option>3 rooms</option>
        </select>
      </label>
      <label class="field">
        <span>Adults</span>
        <select>
          <option>2 adults</option>
          <option>1 adult</option>
          <option>3 adults</option>
          <option>4 adults</option>
        </select>
      </label>
      <button class="button button-primary" type="submit">Search sample stays →</button>
    </form>
  </div>
  <div class="results-heading">
    <div>
      <span class="eyebrow">STAYS TO INSPIRE</span>
      <h2>Comfort, character, and a good night's rest</h2>
      <p>Illustrative stays and prices only. No live availability or reservations.</p>
    </div>
    <label class="sort-control">Sort by <select data-hotel-sort>
        <option value="recommended">Recommended</option>
        <option value="price">Lowest price</option>
        <option value="rating">Highest rating</option>
      </select>
    </label>
  </div>
  <div class="hotel-layout">
    <aside class="filter-panel">
      <h3>Refine your stay</h3>
      <label class="field">
        <span>Maximum nightly estimate</span>
        <input type="range" min="50" max="600" value="600" data-price-filter>
        <small>Up to $<b data-price-label>600</b> / night</small>
      </label>
      <fieldset>
        <legend>Guest rating</legend>
        <?php foreach(['5 stars','4+ stars','3+ stars'] as $i=>$v): ?>
        <label class="check-option">
          <input type="checkbox" value="<?= 5-$i ?>" data-rating-filter> <?= e($v) ?>
        </label>
        <?php endforeach; ?>
      </fieldset>
      <fieldset>
        <legend>Property type</legend>
        <?php foreach(['Hotel','Apartment','Guesthouse'] as $v): ?>
        <label class="check-option">
          <input type="checkbox" data-type-filter value="<?= e($v) ?>"> <?= e($v) ?>
        </label>
        <?php endforeach; ?>
      </fieldset>
      <fieldset>
        <legend>Amenities</legend>
        <?php foreach(['Wi-Fi','Pool','Breakfast'] as $v): ?>
        <label class="check-option">
          <input type="checkbox"> <?= e($v) ?>
        </label>
        <?php endforeach; ?>
      </fieldset>
    </aside>
    <div class="hotel-results" data-hotel-results>
      <?php
      $hotels = [
        [
          'The Palm House', 'Palm Jumeirah, Dubai', '4.9',
          'A calm, contemporary retreat with generous sea views.',
          'Pool, Wi-Fi, Breakfast', '$245',
          'photo-1571896349842-33c89424de2d', 'Hotel'
        ],
        [
          'Al Seef Heritage Stay', 'Bur Dubai, Dubai', '4.7',
          'A warm boutique stay close to the old creek and souks.',
          'Wi-Fi, Breakfast, Courtyard', '$138',
          'photo-1566073771259-6a8506099945', 'Hotel'
        ],
        [
          'Marina View Residences', 'Dubai Marina, Dubai', '4.6',
          'A bright apartment-style base near the waterfront.',
          'Kitchen, Pool, Wi-Fi', '$172',
          'photo-1522708323590-d24dbb6b0267', 'Apartment'
        ],
      ];
      foreach ($hotels as $h):
      ?>
      <article class="hotel-card" data-price="<?= (int)filter_var($h[5],FILTER_SANITIZE_NUMBER_INT) ?>" data-rating="<?= e($h[2]) ?>" data-type="<?= e($h[7]) ?>">
        <a class="hotel-image" href="destination-details.php?city=Dubai" style="--card-image:url('https://images.unsplash.com/<?= e($h[6]) ?>?auto=format&fit=crop&w=800&q=80')">
          <span class="hotel-type">
            <?= e($h[7]) ?>
          </span>
        </a>
        <div class="hotel-info">
          <div class="hotel-title-row">
            <div>
              <h3>
                <?= e($h[0]) ?>
              </h3>
              <span>
                <?= e($h[1]) ?>
              </span>
            </div>
            <span class="rating-badge">★ <?= e($h[2]) ?>
            </span>
          </div>
          <p>
            <?= e($h[3]) ?>
          </p>
          <span class="amenities">
            <?= e($h[4]) ?>
          </span>
          <div class="hotel-price-row">
            <span>
              <b>
                <?= e($h[5]) ?>
              </b> <small>/ night · estimate</small>
            </span>
            <button class="button button-outline button-small" data-demo-select>View details</button>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
      <p class="empty-state hidden" data-hotel-empty>No sample stays match those filters. Try a wider price range.</p>
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>

