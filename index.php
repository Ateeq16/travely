<?php $title='Plan smarter. Travel further.'; $description='Build thoughtful international trips with destination inspiration, practical guidance and a personal itinerary.'; $bodyClass='home-page'; require 'includes/header.php'; ?>
<section class="home-hero">
  <div class="hero-backdrop">
  </div>
  <div class="container hero-content">
    <div class="hero-copy">
      <span class="eyebrow eyebrow-light hero-kicker sr-only">YOUR JOURNEY BEGINS HERE</span>
      <h1 class="sr-only">Travely</h1>
      <p class="sr-only">More than a destination, it&apos;s an experience.</p>
    </div>
  </div>
  <div class="container search-shell">
    <div class="search-card">
      <div class="search-tabs" role="tablist" aria-label="Search travel services">
        <button class="search-tab active" role="tab" aria-selected="true" data-search-tab="flights">
          <span>✈</span> Flights</button>
        <button class="search-tab" role="tab" aria-selected="false" data-search-tab="hotels">
          <span>▣</span> Stays</button>
        <button class="search-tab" role="tab" aria-selected="false" data-search-tab="activities">
          <span>⌖</span> Experiences</button>
        <button class="search-tab" role="tab" aria-selected="false" data-search-tab="planner">
          <span>✳</span> Trip planner</button>
      </div>
      <form class="search-form active" data-search-panel="flights" action="flights.php">
        <label class="field">
          <span>From</span>
          <input name="from" placeholder="City or airport" value="Lahore (LHE)" required>
        </label>
        <button class="swap-button" type="button" aria-label="Swap departure and destination">↔</button>
        <label class="field">
          <span>To</span>
          <input name="to" placeholder="Where to?" required>
        </label>
        <label class="field">
          <span>Depart</span>
          <input type="date" name="depart" required>
        </label>
        <label class="field">
          <span>Return</span>
          <input type="date" name="return" data-return-date>
        </label>
        <label class="field field-compact">
          <span>Travellers</span>
          <select name="travelers">
            <option>1 traveller</option>
            <option>2 travellers</option>
            <option>3 travellers</option>
            <option>4 travellers</option>
          </select>
        </label>
        <button class="button button-dark search-submit" type="submit">Search flights <span>→</span>
        </button>
      </form>
      <form class="search-form" data-search-panel="hotels" action="hotels.php" method="get">
        <input type="hidden" name="autoSearch" value="1">
        <label class="field">
          <span>Destination</span>
          <input name="destination" placeholder="City, region or hotel" required>
        </label>
        <label class="field">
          <span>Country</span>
          <select name="countryCode" required>
            <option value="AE" selected>United Arab Emirates</option><option value="PK">Pakistan</option><option value="TR">Türkiye</option><option value="GB">United Kingdom</option><option value="US">United States</option><option value="FR">France</option><option value="IT">Italy</option><option value="SA">Saudi Arabia</option><option value="TH">Thailand</option><option value="MY">Malaysia</option>
          </select>
        </label>
        <label class="field">
          <span>Check in</span>
          <input type="date" name="checkin" required>
        </label>
        <label class="field">
          <span>Check out</span>
          <input type="date" name="checkout" required>
        </label>
        <label class="field field-compact">
          <span>Rooms & guests</span>
          <select name="roomConfig">
            <option value="1:2">1 room · 2 guests</option>
            <option value="1:1">1 room · 1 guest</option>
            <option value="2:2">2 rooms · 4 guests</option>
          </select>
        </label>
        <button class="button button-dark search-submit" type="submit">Find a stay <span>→</span>
        </button>
      </form>
      <form class="search-form" data-search-panel="activities" action="destinations.php">
        <label class="field">
          <span>Destination</span>
          <input name="destination" placeholder="Where are you going?" required>
        </label>
        <label class="field">
          <span>Experience</span>
          <select name="category">
            <option>Any experience</option>
            <option>Culture & history</option>
            <option>Food & drink</option>
            <option>Outdoor adventure</option>
          </select>
        </label>
        <label class="field">
          <span>When</span>
          <input type="date" name="date">
        </label>
        <button class="button button-dark search-submit" type="submit">Find experiences <span>→</span>
        </button>
      </form>
      <form class="search-form" data-search-panel="planner" action="trip-planner.php">
        <label class="field">
          <span>Destination</span>
          <input name="destination" placeholder="A city or country" required>
        </label>
        <label class="field">
          <span>Duration</span>
          <select name="duration">
            <option>5 days</option>
            <option>7 days</option>
            <option>10 days</option>
            <option>14 days</option>
          </select>
        </label>
        <label class="field">
          <span>Budget</span>
          <select name="budget">
            <option>Standard</option>
            <option>Budget</option>
            <option>Premium</option>
            <option>Luxury</option>
          </select>
        </label>
        <button class="button button-dark search-submit" type="submit">Build my trip <span>→</span>
        </button>
      </form>
      <p class="demo-note">
        <span>i</span> Planning tools use sample information. No live availability or bookings.</p>
    </div>
  </div>
</section>
<section class="section section-destinations">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">A LITTLE INSPIRATION</span>
        <h2>Places that stay with you</h2>
        <p>Start with a feeling. We'll help with the details.</p>
      </div>
      <a href="destinations.php" class="text-link">Explore all places <span>→</span>
      </a>
    </div>
    <div class="destination-grid home-destination-grid">
      <?php $cards=[['Dubai','United Arab Emirates','A city of bold ideas and golden evenings.','From $95 / day','photo-1512453979798-5ea266f8880c','DXB'],['Tokyo','Japan','Find your rhythm in a city of contrasts.','From $120 / day','photo-1536098561742-ca998e48cbcc','TYO'],['Istanbul','Türkiye','Where stories, flavours and continents meet.','From $75 / day','photo-1524231757912-21f4fe3a7200','IST'],['Paris','France','Slow mornings and timeless city walks.','From $145 / day','photo-1502602898657-3e91760cbb34','PAR']]; foreach($cards as $i=>$c): ?>
      <article class="destination-card">
        <a href="destination-details.php?city=<?= urlencode($c[0]) ?>" class="destination-image" style="--card-image:url('https://images.unsplash.com/<?= $c[4] ?>?auto=format&fit=crop&w=900&q=85')">
          <span class="destination-tag">
            <?= $i===0?'CITY ESCAPE':'TRAVELLER FAVOURITE' ?>
          </span>
          <span class="destination-arrow">↗</span>
        </a>
        <div class="destination-info">
          <div>
            <h3>
              <a href="destination-details.php?city=<?= urlencode($c[0]) ?>">
                <?= e($c[0]) ?>
              </a>
            </h3>
            <span>
              <?= e($c[1]) ?>
            </span>
          </div>
          <span class="destination-code">
            <?= e($c[5]) ?>
          </span>
          <p>
            <?= e($c[2]) ?>
          </p>
          <div class="destination-meta">
            <span>
              <?= e($c[3]) ?> <small>estimate</small>
            </span>
            <a href="destination-details.php?city=<?= urlencode($c[0]) ?>">Explore →</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section section-soft">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">A BETTER WAY TO GET THERE</span>
        <h2>Good plans make room for wonder</h2>
        <p>Everything you need to feel more prepared, all in one place.</p>
      </div>
    </div>
    <div class="feature-grid">
      <a class="feature-card" href="trip-planner.php">
        <span class="feature-icon teal">✳</span>
        <h3>Trips that fit you</h3>
        <p>Shape an itinerary around your pace, interests and budget.</p>
        <span class="feature-link">Make a plan →</span>
      </a>
      <a class="feature-card" href="visa-requirements.php">
        <span class="feature-icon gold">⌕</span>
        <h3>Know before you go</h3>
        <p>Find a practical starting point for travel documents and requirements.</p>
        <span class="feature-link">Check travel info →</span>
      </a>
      <a class="feature-card" href="country-rulebook.php">
        <span class="feature-icon navy">◈</span>
        <h3>Travel thoughtfully</h3>
        <p>Get familiar with local customs and everyday considerations.</p>
        <span class="feature-link">Browse the rulebook →</span>
      </a>
      <a class="feature-card" href="emergency-assistance.php">
        <span class="feature-icon coral">+</span>
        <h3>Feel supported</h3>
        <p>Keep useful emergency guidance and contacts close at hand.</p>
        <span class="feature-link">See assistance →</span>
      </a>
    </div>
  </div>
</section>
<section class="section how-section">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">FROM DAYDREAM TO DEPARTURE</span>
        <h2>Your next trip, in four easy steps</h2>
      </div>
    </div>
    <div class="steps-grid">
      <div class="step-card">
        <span>01</span>
        <h3>Pick a place</h3>
        <p>Find a destination that feels like you.</p>
      </div>
      <div class="step-card">
        <span>02</span>
        <h3>Make it yours</h3>
        <p>Set your dates, travel style and budget.</p>
      </div>
      <div class="step-card">
        <span>03</span>
        <h3>Get a first draft</h3>
        <p>Build a flexible, day-by-day itinerary.</p>
      </div>
      <div class="step-card">
        <span>04</span>
        <h3>Go with confidence</h3>
        <p>Keep your plans and practical notes together.</p>
      </div>
    </div>
  </div>
</section>
<section class="travel-callout">
  <div class="container callout-inner">
    <div>
      <span class="eyebrow eyebrow-light">THE DETAILS MATTER</span>
      <h2>Travel-ready feels<br>better than just ready.</h2>
      <p>Gather helpful reminders about documents, local guidance, money and staying safe.</p>
      <a class="button button-white" href="visa-requirements.php">Explore travel essentials <span>→</span>
      </a>
    </div>
    <div class="callout-links">
      <a href="visa-requirements.php">
        <span>01</span> Visa & document guidance <b>↗</b>
      </a>
      <a href="country-rulebook.php">
        <span>02</span> Local customs & rules <b>↗</b>
      </a>
      <a href="currency-converter.php">
        <span>03</span> Currency conversion <b>↗</b>
      </a>
      <a href="emergency-assistance.php">
        <span>04</span> Emergency information <b>↗</b>
      </a>
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>


