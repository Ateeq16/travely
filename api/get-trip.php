<?php
require_once __DIR__.'/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');
if (!current_user()) { http_response_code(401); echo json_encode(['error'=>'Log in to view this saved trip.']); exit; }
$id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); echo json_encode(['error'=>'A valid trip ID is required.']); exit; }
try {
  $stmt = db()->prepare('SELECT id,destination_city AS city,destination_country AS country,departure_date AS depart,return_date AS return_date,travelers,budget_amount AS amount,budget_currency AS currency,itinerary_json FROM trips WHERE id=? AND user_id=?');
  $stmt->execute([$id,(int)current_user()['id']]); $trip = $stmt->fetch();
  if (!$trip) { http_response_code(404); echo json_encode(['error'=>'Saved trip not found.']); exit; }
  $payload = json_decode($trip['itinerary_json'] ?? '{}',true) ?: [];
  $trip['id'] = (int)$trip['id']; $trip['travelers'] = (string)$trip['travelers'];
  unset($trip['itinerary_json']);
  $result = array_merge($payload,$trip);
  $result['depart'] = $result['depart'] ?? '';
  $result['return'] = $trip['return_date'] ?? '';
  unset($result['return_date']);
  echo json_encode($result,JSON_UNESCAPED_UNICODE);
} catch (PDOException $exception) { http_response_code(500); echo json_encode(['error'=>'Could not load this trip.']); }
?>
