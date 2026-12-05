<?php
$title='Hotels';
$countryCodes = ['AE','PK','TR','GB','US','FR','IT','SA','TH','MY','ES','JP','DE','CA','AU'];
$hotelCountry = strtoupper(trim((string)($_GET['countryCode'] ?? 'AE')));
if (!in_array($hotelCountry, $countryCodes, true)) { $hotelCountry = 'AE'; }
$roomConfig = explode(':', (string)($_GET['roomConfig'] ?? '1:2'));
$hotelRooms = max(1, min(3, (int)($roomConfig[0] ?? 1)));
$hotelAdults = max(1, min(4, (int)($roomConfig[1] ?? 2)));
$hotelDestination = trim((string)($_GET['destination'] ?? 'Dubai'));
$autoHotelSearch = (string)($_GET['autoSearch'] ?? '') === '1';
$hotelCheckin = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($_GET['checkin'] ?? '')) ? $_GET['checkin'] : '';
$hotelCheckout = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($_GET['checkout'] ?? '')) ? $_GET['checkout'] : '';
require 'includes/header.php';
?>
<section class="page-hero page-hero-compact hero-hotels">
  <div class="container"><span class="eyebrow eyebrow-light">A PLACE TO LAND</span><h1>Find your kind of stay.</h1><p>Live hotel rates and property details from Nuitee.</p></div>
</section>
<section class="container page-search-overlap">
  <div class="panel">
    <form data-hotel-search class="hotel-search" data-auto-search="<?= $autoHotelSearch ? 'true' : 'false' ?>">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label class="field"><span>Destination</span><input name="destination" placeholder="City" value="<?= e($hotelDestination) ?>" maxlength="100" required></label>
      <label class="field"><span>Country</span><select name="countryCode" required>
        <?php $countries=['AE'=>'United Arab Emirates','PK'=>'Pakistan','TR'=>'Türkiye','GB'=>'United Kingdom','US'=>'United States','FR'=>'France','IT'=>'Italy','SA'=>'Saudi Arabia','TH'=>'Thailand','MY'=>'Malaysia','ES'=>'Spain','JP'=>'Japan','DE'=>'Germany','CA'=>'Canada','AU'=>'Australia']; foreach($countries as $code=>$name): ?><option value="<?= e($code) ?>"<?= $hotelCountry===$code?' selected':'' ?>><?= e($name) ?></option><?php endforeach; ?>
      </select></label>
      <label class="field"><span>Check in</span><input type="date" name="checkin" value="<?= e($hotelCheckin) ?>" required></label>
      <label class="field"><span>Check out</span><input type="date" name="checkout" value="<?= e($hotelCheckout) ?>" required></label>
      <label class="field"><span>Adults per room</span><select name="adults"><?php foreach([1,2,3,4] as $count): ?><option value="<?= $count ?>"<?= $hotelAdults===$count?' selected':'' ?>><?= $count ?> <?= $count===1?'adult':'adults' ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Rooms</span><select name="rooms"><?php foreach([1,2,3] as $count): ?><option value="<?= $count ?>"<?= $hotelRooms===$count?' selected':'' ?>><?= $count ?> <?= $count===1?'room':'rooms' ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Currency</span><select name="currency"><option>USD</option><option selected>AED</option><option>PKR</option><option>EUR</option><option>GBP</option><option>SAR</option></select></label>
      <label class="field"><span>Guest nationality</span><select name="guestNationality"><option value="PK" selected>Pakistan</option><option value="AE">United Arab Emirates</option><option value="GB">United Kingdom</option><option value="US">United States</option><option value="IN">India</option><option value="SA">Saudi Arabia</option></select></label>
      <button class="button button-primary" type="submit">Search live rates →</button>
    </form>
  </div>
  <div class="results-heading">
    <div><span class="eyebrow">NUITEE HOTEL INVENTORY</span><h2>Stays and available rooms</h2><p>Prices use your selected dates and guests. Select room searches the hotel name on Google in a new tab.</p></div>
    <label class="sort-control">Sort by <select data-hotel-sort><option value="recommended">Recommended</option><option value="price">Lowest total price</option><option value="rating">Highest guest rating</option></select></label>
  </div>
  <div class="hotel-layout">
    <aside class="filter-panel">
      <h3>Refine your stay</h3>
      <label class="field"><span>Maximum total price</span><input type="range" min="0" max="10000" value="10000" data-price-filter><small>Up to <b data-price-label>10,000</b></small></label>
      <fieldset><legend>Minimum guest rating</legend><select data-rating-filter><option value="0">Any rating</option><option value="7">7+</option><option value="8">8+</option><option value="9">9+</option></select></fieldset>
      <fieldset><legend>Minimum hotel stars</legend><select data-stars-filter><option value="0">Any star category</option><option value="3">3+</option><option value="4">4+</option><option value="5">5 stars</option></select></fieldset>
      <fieldset><legend>Room options</legend><label class="check-option"><input type="checkbox" data-refundable-filter> Refundable rates only</label><label class="check-option"><input type="checkbox" data-breakfast-filter> Breakfast included</label></fieldset>
    </aside>
    <div class="hotel-results" data-hotel-results aria-live="polite">
      <p class="hotel-search-meta hidden" data-hotel-meta></p>
      <p class="empty-state" data-hotel-message>Choose destination, dates and guests, then search live rates.</p>
      <p class="empty-state hidden" data-hotel-empty>No available stays match these filters.</p>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
