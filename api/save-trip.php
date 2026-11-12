<?php
require_once __DIR__.'/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
if (!current_user()) { http_response_code(401); echo json_encode(['error'=>'Log in to save this trip to your account.']); exit; }
verify_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) { http_response_code(400); echo json_encode(['error'=>'Invalid request data.']); exit; }
$city = trim((string)($data['city'] ?? ''));
$country = trim((string)($data['country'] ?? ''));
$origin = trim((string)($data['origin'] ?? ''));
$depart = trim((string)($data['depart'] ?? ''));
$return = trim((string)($data['return'] ?? ''));
$travelers = filter_var($data['travelers'] ?? 1, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>20]]);
$budget = $data['amount'] ?? null;
$budget = ($budget === '' || $budget === null) ? null : filter_var($budget, FILTER_VALIDATE_FLOAT);
$currency = strtoupper((string)($data['currency'] ?? 'USD'));
$budgetCategory = (string)($data['budget'] ?? 'Standard');
$pace = (string)($data['pace'] ?? 'Balanced');
$allowedCurrencies = ['USD','PKR','EUR','GBP','AED','JPY'];
if ($city === '' || strlen($city)>120 || $country === '' || strlen($country)>120 || $travelers === false || !in_array($currency,$allowedCurrencies,true) || !in_array($budgetCategory,['Budget','Standard','Premium','Luxury'],true) || !in_array($pace,['Relaxed','Balanced','Fast-paced'],true) || ($budget !== null && ($budget === false || $budget < 0 || $budget > 999999999))) {
  http_response_code(422); echo json_encode(['error'=>'Check the destination, traveller count, currency, and budget fields.']); exit;
}
foreach (['depart'=>$depart,'return'=>$return] as $key=>$date) {
  if ($date !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || DateTime::createFromFormat('!Y-m-d',$date) === false)) {
    http_response_code(422); echo json_encode(['error'=>'Enter valid travel dates.']); exit;
  }
}
if ($depart !== '' && $return !== '' && $return <= $depart) { http_response_code(422); echo json_encode(['error'=>'Return date must be after departure.']); exit; }
$itinerary = $data['daily'] ?? [];
if (!is_array($itinerary) || count($itinerary)>31) { http_response_code(422); echo json_encode(['error'=>'The itinerary must contain no more than 31 days.']); exit; }
$interests = array_values(array_intersect(['Adventure','Nature','History','Shopping','Food','Culture','Beaches','Entertainment','Architecture','Family activities'],(array)($data['interests'] ?? [])));
$tripId = isset($data['id']) && ctype_digit((string)$data['id']) ? (int)$data['id'] : 0;
try {
  $pdo = db(); $pdo->beginTransaction();
  $destStmt = $pdo->prepare('SELECT id FROM destinations WHERE LOWER(city)=LOWER(?) AND LOWER(country)=LOWER(?) LIMIT 1');
  $destStmt->execute([$city,$country]); $destinationId = $destStmt->fetchColumn() ?: null;
  $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  if ($tripId > 0) {
    $check = $pdo->prepare('SELECT id FROM trips WHERE id=? AND user_id=?');
    $check->execute([$tripId,(int)current_user()['id']]);
    if (!$check->fetchColumn()) { $pdo->rollBack(); http_response_code(404); echo json_encode(['error'=>'This saved trip was not found in your account.']); exit; }
    $stmt = $pdo->prepare('UPDATE trips SET destination_id=?,destination_city=?,destination_country=?,departure_date=?,return_date=?,travelers=?,budget_amount=?,budget_currency=?,itinerary_json=? WHERE id=? AND user_id=?');
    $stmt->execute([$destinationId,$city,$country,$depart ?: null,$return ?: null,$travelers,$budget,$currency,$json,$tripId,(int)current_user()['id']]);
  } else {
    $stmt = $pdo->prepare('INSERT INTO trips (user_id,destination_id,destination_city,destination_country,departure_date,return_date,travelers,budget_amount,budget_currency,itinerary_json) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([(int)current_user()['id'],$destinationId,$city,$country,$depart ?: null,$return ?: null,$travelers,$budget,$currency,$json]);
    $tripId = (int)$pdo->lastInsertId();
  }
  $start = $depart !== '' ? new DateTimeImmutable($depart) : null;
  $duration = $start && $return !== '' ? max(1,(int)$start->diff(new DateTimeImmutable($return))->days) : count($itinerary);
  $pref = $pdo->prepare('INSERT INTO trip_preferences (trip_id,origin_city,duration_days,budget_category,travel_pace,estimated_total,estimate_currency) VALUES (?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE origin_city=VALUES(origin_city),duration_days=VALUES(duration_days),budget_category=VALUES(budget_category),travel_pace=VALUES(travel_pace),estimated_total=VALUES(estimated_total),estimate_currency=VALUES(estimate_currency)');
  $pref->execute([$tripId,$origin ?: null,$duration ?: null,$budgetCategory,$pace,is_numeric($data['total'] ?? null)?(float)$data['total']:null,$currency]);
  $pdo->prepare('DELETE FROM trip_interests WHERE trip_id=?')->execute([$tripId]);
  $interestStmt = $pdo->prepare('INSERT INTO trip_interests (trip_id,interest) VALUES (?,?)');
  foreach ($interests as $interest) { $interestStmt->execute([$tripId,$interest]); }
  $pdo->prepare('DELETE FROM itinerary_days WHERE trip_id=?')->execute([$tripId]);
  $dayStmt = $pdo->prepare('INSERT INTO itinerary_days (trip_id,day_number,trip_date,title,estimated_expense,expense_currency) VALUES (?,?,?,?,?,?)');
  $activityStmt = $pdo->prepare('INSERT INTO itinerary_activities (itinerary_day_id,time_of_day,title,description,estimated_cost,cost_currency,sort_order) VALUES (?,?,?,?,?,?,?)');
  foreach ($itinerary as $index=>$day) {
    if (!is_array($day)) { continue; }
    $dayNo = min(31,max(1,(int)($day['day'] ?? ($index+1))));
    $dayDate = $start ? $start->modify('+'.($dayNo-1).' days')->format('Y-m-d') : null;
    $dayStmt->execute([$tripId,$dayNo,$dayDate,substr((string)($day['theme'] ?? ''),0,180),is_numeric($day['cost'] ?? null)?(float)$day['cost']:null,$currency]);
    $dayId = (int)$pdo->lastInsertId();
    foreach (['morning'=>'morning','afternoon'=>'afternoon','evening'=>'evening'] as $key=>$period) {
      if (trim((string)($day[$key] ?? '')) !== '') { $activityStmt->execute([$dayId,$period,substr((string)$day[$key],0,180),null,null,$currency,1]); }
    }
  }
  $pdo->commit();
  echo json_encode(['ok'=>true,'id'=>$tripId]);
} catch (Throwable $exception) {
  if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
  http_response_code(500); echo json_encode(['error'=>'We could not save this trip. Please try again.']);
}
?>
