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
$stays=$plan['stays'] ?? [];
$foods=$plan['foods'] ?? [];
$beaches=$plan['beaches'] ?? [];
$title=$trip ? 'Trip details' : 'Trip not found'; require 'includes/header.php';
?>
<section class="page-hero page-hero-compact hero-dashboard"><div class="container"><span class="eyebrow eyebrow-light">YOUR SAVED PLAN</span><h1><?= $trip ? e($trip['destination_city']).', '.e($trip['destination_country']) : 'Trip not found' ?></h1><p>Your itinerary and booking references are visible only to your account.</p></div></section>
<section class="container section">
  <?php if (!$trip): ?><div class="panel"><h2>This trip is unavailable.</h2><a class="button button-outline" href="my-trips.php">Back to My Trips</a></div>
  <?php else: ?>
    <div class="dashboard-welcome"><div><span class="eyebrow">TRIP OVERVIEW</span><h2><?= e($trip['departure_date'] ?: 'Dates flexible') ?><?= $trip['return_date']?' – '.e($trip['return_date']):'' ?></h2><p><?= (int)$trip['travelers'] ?> traveller(s)<?php if ($trip['origin_city']): ?> · Starting in <?= e($trip['origin_city']) ?><?php endif; ?><?php if ($trip['estimated_total'] !== null): ?> · Estimated total ~<?= e($trip['estimate_currency'] ?: 'USD') ?> <?= number_format((float)$trip['estimated_total'],0) ?><?php endif; ?></p><small>AI itinerary suggestions and rough cost estimates. Confirm details independently before travel.</small></div><a href="trip-planner.php?edit-db=<?= (int)$trip['id'] ?>" class="button button-primary">Edit trip →</a></div>
    <?php if ($stays || $foods || $beaches): ?><div class="trip-recommendations"><?php foreach([['Hotel suggestions',$stays,'name','area','reason'],['Local food to try',$foods,'dish','place','reason'],['Beaches',$beaches,'name','area','activity']] as [$heading,$items,$main,$where,$detail]): if ($items): ?><section class="trip-recommendation-card"><h3><?= e($heading) ?></h3><ul><?php foreach($items as $item): $mapQuery=urlencode(implode(' ',array_filter([$item[$main]??'',$item[$where]??''])).', '.$trip['destination_city'].', '.$trip['destination_country']); ?><li><b><?= e($item[$main] ?? '') ?></b><span><?= e($item[$where] ?? '') ?> · <?= e($item[$detail] ?? '') ?></span><a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($mapQuery) ?>" target="_blank" rel="noopener noreferrer">Open in Maps ↗</a></li><?php endforeach; ?></ul></section><?php endif; endforeach; ?><small>AI suggestions; verify hotel details, opening hours and availability before booking.</small></div><?php endif; ?>
    <div class="section-heading"><div><span class="eyebrow">DAY BY DAY</span><h2>Your itinerary</h2></div></div>
    <?php if (!$days): ?><div class="panel"><p>This trip has no saved itinerary yet.</p></div><?php else: foreach ($days as $day): ?>
      <article class="itinerary-day"><div class="itinerary-day-head"><b>Day <?= (int)($day['day'] ?? 0) ?> · <?= e($day['theme'] ?? $trip['destination_city']) ?></b><span>Daily estimate ~<?= e($trip['budget_currency'] ?: 'USD') ?> <?= number_format((float)($day['cost'] ?? 0),0) ?></span></div><div class="day-activities">
        <?php foreach(['morning'=>'Morning','afternoon'=>'Afternoon','evening'=>'Evening'] as $key=>$label): $placeText=(string)($day[$key.'Place'] ?? $day[$key] ?? 'No place saved'); $activityText=(string)($day[$key.'Activity'] ?? ''); $mapQuery=urlencode($placeText.', '.$trip['destination_city'].', '.$trip['destination_country']); ?><div class="activity-slot"><span><?= e($label) ?></span><b><?= e($placeText) ?></b><?php if ($activityText !== ''): ?><p><?= e($activityText) ?></p><?php endif; ?><a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($mapQuery) ?>" target="_blank" rel="noopener noreferrer">Find this place on Google Maps ↗</a></div><?php endforeach; ?>
      </div></article>
    <?php endforeach; endif; ?>
    <?php if ($references): ?><div class="section-heading"><div><span class="eyebrow">TRAVEL DOCUMENTS</span><h2>Booking references</h2></div></div><div class="panel"><?php foreach($references as $ref): ?><p><b><?= e(ucfirst($ref['booking_type'])) ?> · <?= e($ref['provider_name']) ?></b><br>Reference: <?= e($ref['reference_code']) ?></p><?php endforeach; ?><small>Reference codes only. Keep payment and passport details secure.</small></div><?php endif; ?>
    <p><a class="text-link" href="my-trips.php">← Back to My Trips</a></p>
  <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
