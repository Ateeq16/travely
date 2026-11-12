<?php
require_once __DIR__.'/includes/db.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: my-trips.php'); exit; }
verify_csrf();
$tripId = filter_input(INPUT_POST,'trip_id',FILTER_VALIDATE_INT);
$type = (string)($_POST['booking_type'] ?? '');
$provider = trim((string)($_POST['provider_name'] ?? ''));
$reference = trim((string)($_POST['reference_code'] ?? ''));
if (!$tripId || !in_array($type,['flight','hotel','other'],true) || $provider==='' || strlen($provider)>160 || $reference==='' || strlen($reference)>120) {
  set_flash('error','Enter a valid provider and booking reference.'); header('Location: my-trips.php'); exit;
}
try {
  $pdo=db(); $owns=$pdo->prepare('SELECT id FROM trips WHERE id=? AND user_id=?');
  $owns->execute([$tripId,(int)current_user()['id']]);
  if (!$owns->fetchColumn()) { set_flash('error','That trip was not found in your account.'); }
  else {
    $stmt=$pdo->prepare('INSERT INTO booking_references (trip_id,booking_type,provider_name,reference_code) VALUES (?,?,?,?)');
    $stmt->execute([$tripId,$type,$provider,$reference]); set_flash('success','Booking reference saved to your trip.');
  }
} catch (PDOException $exception) { show_database_error(); }
header('Location: my-trips.php'); exit;
?>
