<?php
require_once __DIR__.'/includes/db.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: my-trips.php'); exit; }
verify_csrf();
$id = filter_input(INPUT_POST,'trip_id',FILTER_VALIDATE_INT);
if ($id) {
  try {
    $stmt = db()->prepare('DELETE FROM trips WHERE id=? AND user_id=?');
    $stmt->execute([$id,(int)current_user()['id']]);
    set_flash('success', $stmt->rowCount() ? 'Trip and its saved references were deleted.' : 'That trip was not found in your account.');
  } catch (PDOException $exception) { show_database_error(); }
}
header('Location: my-trips.php'); exit;
?>
