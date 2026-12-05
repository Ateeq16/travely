<?php
require_once __DIR__.'/includes/db.php';
require_login();
$user = current_user();
try {
  $stmt = db()->prepare('SELECT t.id,t.destination_city,t.destination_country,t.departure_date,t.return_date,t.travelers,t.budget_amount,t.budget_currency,t.created_at,p.origin_city,p.duration_days,p.budget_category,p.travel_pace,p.estimated_total FROM trips t LEFT JOIN trip_preferences p ON p.trip_id=t.id WHERE t.user_id=? ORDER BY COALESCE(t.departure_date,t.created_at) DESC,t.id DESC');
  $stmt->execute([(int)$user['id']]); $trips = $stmt->fetchAll();
  $refsStmt = db()->prepare('SELECT b.* FROM booking_references b INNER JOIN trips t ON t.id=b.trip_id WHERE t.user_id=? ORDER BY b.created_at DESC');
  $refsStmt->execute([(int)$user['id']]); $references = $refsStmt->fetchAll();
} catch (PDOException $exception) { show_database_error(); }
$refsByTrip=[]; foreach ($references as $reference) { $refsByTrip[$reference['trip_id']][]=$reference; }
$flash = take_flash();
$title='My trips'; require 'includes/header.php';
?>
<section class="page-hero page-hero-compact hero-dashboard"><div class="container"><span class="eyebrow eyebrow-light">YOUR TRAVEL SPACE</span><h1>A little place for big plans.</h1><p>Your profile, saved itineraries and booking references are private to your account.</p></div></section>
<section class="container section dashboard-layout">
  <div class="dashboard-main">
    <div class="dashboard-welcome"><div><span class="eyebrow">WELCOME, <?= e($user['name']) ?></span><h2>Your next story is waiting.</h2><p>Save a generated itinerary to keep it here across your devices.</p></div><a href="trip-planner.php" class="button button-primary">Plan a new trip →</a></div>
    <?php if ($flash): ?><div class="auth-message" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
    <div class="dashboard-heading"><h2>Saved trips</h2><span class="demo-badge">YOUR ACCOUNT</span></div>
    <?php if (!$trips): ?>
      <div class="empty-dashboard"><span class="empty-icon">✧</span><h3>No saved trips yet</h3><p>Generate a sample itinerary and save it to your account.</p><a class="button button-outline" href="trip-planner.php">Open trip planner →</a></div>
    <?php else: foreach ($trips as $trip): ?>
      <article class="saved-trip-card">
        <div><h3><?= e($trip['destination_city']) ?>, <?= e($trip['destination_country']) ?></h3>
          <p><?= e($trip['departure_date'] ?: 'Dates flexible') ?><?= $trip['return_date']?' – '.e($trip['return_date']):'' ?> · <?= (int)$trip['travelers'] ?> traveller(s)<?php if ($trip['estimated_total'] !== null): ?> · Estimated total ~USD <?= number_format((float)$trip['estimated_total'],0) ?><?php endif; ?><?php if ($trip['budget_amount'] !== null): ?> · Budget <?= e($trip['budget_currency']) ?> <?= number_format((float)$trip['budget_amount'],0) ?><?php endif; ?></p>
          <?php if ($trip['budget_category']): ?><small><?= e($trip['budget_category']) ?> budget · <?= e($trip['travel_pace'] ?: 'Balanced') ?> pace · estimates only</small><?php endif; ?>
        </div>
        <div class="saved-trip-actions"><a href="trip-details.php?id=<?= (int)$trip['id'] ?>">View plan</a><a href="trip-planner.php?edit-db=<?= (int)$trip['id'] ?>">Edit trip</a>
          <form method="post" action="delete-trip.php" onsubmit="return confirm('Delete this saved trip and its booking references?')"><?= csrf_field() ?><input type="hidden" name="trip_id" value="<?= (int)$trip['id'] ?>"><button type="submit">Delete</button></form>
        </div>
        <?php if (!empty($refsByTrip[$trip['id']])): ?><div class="saved-trip-detail"><b>Booking references</b><?php foreach($refsByTrip[$trip['id']] as $ref): ?><p><?= e(ucfirst($ref['booking_type'])) ?> · <?= e($ref['provider_name']) ?> · <span><?= e($ref['reference_code']) ?></span></p><?php endforeach; ?></div><?php endif; ?>
        <details class="booking-reference-form"><summary>Add a booking reference</summary><form method="post" action="save-booking-reference.php" class="form-grid"><?= csrf_field() ?><input type="hidden" name="trip_id" value="<?= (int)$trip['id'] ?>"><label class="field"><span>Type</span><select name="booking_type"><option value="flight">Flight</option><option value="hotel">Hotel</option><option value="other">Other</option></select></label><label class="field"><span>Provider</span><input name="provider_name" maxlength="160" required placeholder="Airline or hotel provider"></label><label class="field"><span>Booking reference</span><input name="reference_code" maxlength="120" required autocomplete="off"></label><button class="button button-outline" type="submit">Save reference</button><small>Reference only. Do not enter payment card or passport details.</small></form></details>
      </article>
    <?php endforeach; endif; ?>
    <div class="dashboard-heading"><h2>Quick actions</h2></div>
    <div class="quick-action-grid"><a href="destinations.php"><span>⌖</span><b>Explore places</b><small>Find somewhere new</small></a><a href="visa-requirements.php"><span>▤</span><b>Check travel info</b><small>Make a research checklist</small></a><a href="currency-converter.php"><span>↔</span><b>Convert currency</b><small>Estimate a travel budget</small></a></div>
  </div>
  <aside class="dashboard-side"><div class="panel profile-summary"><div class="avatar"><?= e(strtoupper(substr($user['name'],0,1))) ?></div><span class="eyebrow">TRAVELLER ACCOUNT</span><h3><?= e($user['name']) ?></h3><p><?= e($user['email']) ?></p><a href="profile.php" class="text-link">Edit preferences →</a></div><div class="panel preference-summary"><span class="eyebrow">TRAVEL NOTES</span><h3>Your preferences</h3><p>Update your home city, nationality, currency and interests.</p><a href="profile.php">Set preferences →</a></div></aside>
</section>
<?php require 'includes/footer.php'; ?>
