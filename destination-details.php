<?php $city=trim($_GET['city'] ?? 'Tokyo'); $destData=['Tokyo'=>['Japan','A city of many rhythms','From quiet temple paths to late-night ramen counters, Tokyo rewards the curious. Leave time to wander between neighbourhoods.','March–May and October–November','JPY · Japanese yen','Japanese','photo-1536098561742-ca998e48cbcc',['Asakusa and Senso-ji','Meiji Shrine','Shibuya and Harajuku','Ueno Park'],120], 'Dubai'=>['United Arab Emirates','A city built for discovery','A vibrant mix of waterfront neighbourhoods, design-forward spaces and traditional markets.','November–March','AED · UAE dirham','Arabic and English','photo-1512453979798-5ea266f8880c',['Al Fahidi Historical Neighbourhood','Dubai Creek','Museum of the Future','Jumeirah Beach'],95], 'Paris'=>['France','Take the scenic way around','Find art, architecture and neighbourhood life on foot, with time for café stops along the way.','April–June and September–October','€ · Euro','French','photo-1502602898657-3e91760cbb34',['Musée d’Orsay','Le Marais','Canal Saint-Martin','Jardin du Luxembourg'],145]]; $d=$destData[$city] ?? ['Türkiye','A city between two continents','Explore historic streets, lively markets and waterfront views with time to pause and take it in.','April–May and September–October','₺ · Turkish lira','Turkish','photo-1524231757912-21f4fe3a7200',['Historic peninsula','Grand Bazaar','Galata and Karaköy','Bosphorus waterfront'],75]; $title=$city; require 'includes/header.php'; ?>
<section class="detail-hero" style="--detail-image:url('https://images.unsplash.com/<?= e($d[6]) ?>?auto=format&fit=crop&w=1800&q=90')">
  <div class="container detail-hero-content">
    <a class="back-link" href="destinations.php">← All destinations</a>
    <span class="eyebrow eyebrow-light">
      <?= e(strtoupper($d[0])) ?> · DESTINATION GUIDE</span>
    <h1>
      <?= e($city) ?>
    </h1>
    <p>
      <?= e($d[1]) ?>
    </p>
  </div>
</section>
<section class="container detail-layout">
  <div class="detail-main">
    <span class="eyebrow">A FIRST LOOK</span>
    <h2>
      <?= e($d[1]) ?>
    </h2>
    <p class="detail-lead">
      <?= e($d[2]) ?>
    </p>
    <h3>Ideas for your days</h3>
    <ul class="attraction-list">
      <?php foreach($d[7] as $a): ?>
      <li>
        <span>↗</span>
        <?= e($a) ?>
      </li>
      <?php endforeach; ?>
    </ul>
    <div class="notice notice-info">
      <b>Travel thoughtfully</b>
      <p>Opening times, local conditions and entry requirements can change. Check current official and venue sources before you go.</p>
    </div>
    <h3>Getting around</h3>
    <p>Public transport and walking can be practical ways to explore central areas. Check local transit maps and accessibility information when planning your stay.</p>
  </div>
  <aside class="detail-aside">
    <div class="detail-facts">
      <span class="eyebrow">QUICK NOTES</span>
      <div>
        <small>Best time to visit</small>
        <b>
          <?= e($d[3]) ?>
        </b>
      </div>
      <div>
        <small>Daily budget estimate</small>
        <b>$<?= e($d[8]) ?> USD / day</b>
      </div>
      <div>
        <small>Local currency</small>
        <b>
          <?= e($d[4]) ?>
        </b>
      </div>
      <div>
        <small>Language</small>
        <b>
          <?= e($d[5]) ?>
        </b>
      </div>
      <div>
        <small>Weather</small>
        <b>Check a current forecast</b>
      </div>
    </div>
    <a class="button button-primary button-full" href="trip-planner.php?destination=<?= urlencode($city) ?>">Plan a trip here →</a>
    <span class="small-muted">Costs are sample planning estimates, not live prices.</span>
  </aside>
</section>
<section class="section section-soft">
  <div class="container section-heading">
    <div>
      <span class="eyebrow">KEEP EXPLORING</span>
      <h2>More places to put on your list</h2>
    </div>
    <a class="text-link" href="destinations.php">All destinations →</a>
  </div>
</section>
<?php require 'includes/footer.php'; ?>


