<?php
require_once __DIR__.'/includes/db.php';
require_login();
$id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if (!$id) { header('Location: my-trips.php'); exit; }
try {
  $stmt=db()->prepare('SELECT t.*,p.origin_city,p.duration_days,p.budget_category,p.travel_pace,p.estimated_total,p.estimate_currency FROM trips t LEFT JOIN trip_preferences p ON p.trip_id=t.id WHERE t.id=? AND t.user_id=?');
  $stmt->execute([$id,(int)current_user()['id']]); $trip=$stmt->fetch();
  if (!$trip) { http_response_code(404); $trip=null; }
  $references=[];
  if ($trip) { $ref=db()->prepare('SELECT booking_type,provider_name,reference_code,created_at FROM booking_references WHERE trip_id=? ORDER BY created_at DESC');$ref->execute([$id]);$references=$ref->fetchAll(); }
} catch (PDOException $exception) { show_database_error(); }
$plan=$trip ? (json_decode($trip['itinerary_json'] ?? '{}',true) ?: []) : [];
$days=$plan['daily'] ?? [];
$title=$trip ? 'Trip details' : 'Trip not found'; require 'includes/header.php';
?>
<section class="page-hero page-hero-compact hero-dashboard"><div class="container"><span class="eyebrow eyebrow-light">YOUR SAVED PLAN</span><h1><?= $trip ? e($trip['destination_city']).', '.e($trip['destination_country']) : 'Trip not found' ?></h1><p>Your itinerary and booking references are visible only to your account.</p></div></section>
<section class="container section">
  <?php if (!$trip): ?><div class="panel"><h2>This trip is unavailable.</h2><a class="button button-outline" href="my-trips.php">Back to My Trips</a></div>
  <?php else: ?>
    <div class="dashboard-welcome"><div><span class="eyebrow">TRIP OVERVIEW</span><h2><?= e($trip['departure_date'] ?: 'Dates flexible') ?><?= $trip['return_date']?' – '.e($trip['return_date']):'' ?></h2><p><?= (int)$trip['travelers'] ?> traveller(s)<?php if ($trip['origin_city']): ?> · Starting in <?= e($trip['origin_city']) ?><?php endif; ?><?php if ($trip['estimated_total'] !== null): ?> · Estimated total ~<?= e($trip['estimate_currency'] ?: 'USD') ?> <?= number_format((float)$trip['estimated_total'],0) ?><?php endif; ?></p><small>Generated sample itinerary and cost estimates. Confirm details independently before travel.</small></div><a href="trip-planner.php?edit-db=<?= (int)$trip['id'] ?>" class="button button-primary">Edit trip →</a></div>
    <div class="section-heading"><div><span class="eyebrow">DAY BY DAY</span><h2>Your itinerary</h2></div></div>
    <?php if (!$days): ?><div class="panel"><p>This trip has no saved itinerary yet.</p></div><?php else: foreach ($days as $day): ?>
      <article class="itinerary-day"><div class="itinerary-day-head"><b>Day <?= (int)($day['day'] ?? 0) ?> · <?= e($day['theme'] ?? $trip['destination_city']) ?></b><span>Daily estimate ~USD <?= number_format((float)($day['cost'] ?? 0),0) ?></span></div><div class="day-activities">
        <?php foreach(['morning'=>'Morning','afternoon'=>'Afternoon','evening'=>'Evening'] as $key=>$label): ?><div class="activity-slot"><span><?= e($label) ?></span><b><?= e($day[$key] ?? 'No activity saved') ?></b><p>Suggested activity for <?= e($trip['destination_city']) ?>.</p></div><?php endforeach; ?>
      </div></article>
    <?php endforeach; endif; ?>
    <?php if ($references): ?><div class="section-heading"><div><span class="eyebrow">TRAVEL DOCUMENTS</span><h2>Booking references</h2></div></div><div class="panel"><?php foreach($references as $ref): ?><p><b><?= e(ucfirst($ref['booking_type'])) ?> · <?= e($ref['provider_name']) ?></b><br>Reference: <?= e($ref['reference_code']) ?></p><?php endforeach; ?><small>Reference codes only. Keep payment and passport details secure.</small></div><?php endif; ?>
    <p><a class="text-link" href="my-trips.php">← Back to My Trips</a></p>
  <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
