<?php
require_once __DIR__.'/includes/db.php';
require_login();
$userId = (int)current_user()['id'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $name = trim((string)($_POST['name'] ?? ''));
  $email = strtolower(trim((string)($_POST['email'] ?? '')));
  $home = trim((string)($_POST['home'] ?? ''));
  $currency = strtoupper(trim((string)($_POST['currency'] ?? 'USD')));
  $nationality = strtoupper(trim((string)($_POST['nationality'] ?? '')));
  $pace = (string)($_POST['pace'] ?? 'balanced');
  $allowedCurrencies = ['USD','PKR','EUR','GBP','AED','JPY'];
  $allowedPaces = ['relaxed','balanced','fast-paced'];
  $allowedInterests = ['Culture','Food','Nature','History','Beaches','City breaks','Adventure','Family travel','Shopping','Architecture','Entertainment'];
  $interests = array_values(array_intersect($allowedInterests, (array)($_POST['interests'] ?? [])));
  if ($name === '' || strlen($name) > 160) { $errors[] = 'Enter a name up to 160 characters.'; }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) { $errors[] = 'Enter a valid email address.'; }
  if (!in_array($currency, $allowedCurrencies, true)) { $errors[] = 'Choose a supported preferred currency.'; }
  if ($nationality !== '' && !preg_match('/^[A-Z]{2}$/', $nationality)) { $errors[] = 'Use the two-letter nationality code, for example PK.'; }
  if (!in_array($pace, $allowedPaces, true)) { $errors[] = 'Choose a valid travel pace.'; }
  if ($home !== '' && strlen($home) > 120) { $errors[] = 'Home city must be 120 characters or fewer.'; }
  if (!$errors) {
    try {
      $pdo = db(); $pdo->beginTransaction();
      $pdo->prepare('UPDATE users SET full_name=?,email=? WHERE id=?')->execute([$name,$email,$userId]);
      $prefs = $pdo->prepare('INSERT INTO user_preferences (user_id,home_city,preferred_currency,interests_json) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE home_city=VALUES(home_city),preferred_currency=VALUES(preferred_currency),interests_json=VALUES(interests_json)');
      $prefs->execute([$userId,$home !== '' ? $home : null,$currency,json_encode($interests, JSON_UNESCAPED_UNICODE)]);
      $details = $pdo->prepare('INSERT INTO user_profile_details (user_id,nationality_code,travel_pace) VALUES (?,?,?) ON DUPLICATE KEY UPDATE nationality_code=VALUES(nationality_code),travel_pace=VALUES(travel_pace)');
      $details->execute([$userId,$nationality !== '' ? $nationality : null,$pace]);
      $pdo->commit();
      $_SESSION['travely_user']['name'] = $name;
      $_SESSION['travely_user']['email'] = $email;
      set_flash('success', 'Your profile and travel preferences were saved.');
      header('Location: profile.php'); exit;
    } catch (PDOException $exception) {
      if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
      if ($exception->getCode() === '23000') { $errors[] = 'That email address is already used by another Travely account.'; }
      else { show_database_error(); }
    }
  }
}
try {
  $stmt = db()->prepare('SELECT u.full_name,u.email,p.home_city,p.preferred_currency,p.interests_json,d.nationality_code,d.travel_pace FROM users u LEFT JOIN user_preferences p ON p.user_id=u.id LEFT JOIN user_profile_details d ON d.user_id=u.id WHERE u.id=?');
  $stmt->execute([$userId]); $profile = $stmt->fetch();
  if (!$profile) { session_destroy(); header('Location: login.php'); exit; }
  $savedInterests = json_decode($profile['interests_json'] ?? '[]', true) ?: [];
} catch (PDOException $exception) { show_database_error(); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $errors) {
  $profile = array_merge($profile, ['full_name'=>$_POST['name'] ?? '', 'email'=>$_POST['email'] ?? '', 'home_city'=>$_POST['home'] ?? '', 'preferred_currency'=>$_POST['currency'] ?? 'USD', 'nationality_code'=>$_POST['nationality'] ?? '', 'travel_pace'=>$_POST['pace'] ?? 'balanced']);
  $savedInterests = (array)($_POST['interests'] ?? []);
}
$flash = take_flash();
$title='Profile & preferences'; require 'includes/header.php';
?>
<section class="page-hero page-hero-compact hero-dashboard"><div class="container"><span class="eyebrow eyebrow-light">YOUR TRAVEL STYLE</span><h1>Make this space feel like yours.</h1><p>Your profile and preferences are saved to your Travely account.</p></div></section>
<section class="container profile-page section">
  <form class="panel profile-form" method="post" action="profile.php">
    <?= csrf_field() ?>
    <div class="form-section-heading"><div><span class="eyebrow">TRAVELLER PROFILE</span><h2>Your details</h2><p>Only you can see and update this account profile.</p></div><div class="avatar" data-profile-avatar><?= e(strtoupper(substr($profile['full_name'],0,1))) ?></div></div>
    <?php if ($flash): ?><div class="auth-message" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
    <?php if ($errors): ?><div class="auth-message" role="alert"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <div class="form-grid">
      <label class="field"><span>Full name</span><input name="name" maxlength="160" value="<?= e($profile['full_name']) ?>" required></label>
      <label class="field"><span>Email address</span><input type="email" name="email" maxlength="254" value="<?= e($profile['email']) ?>" required></label>
      <label class="field"><span>Home city</span><input name="home" maxlength="120" value="<?= e($profile['home_city'] ?? '') ?>" placeholder="e.g. Lahore"></label>
      <label class="field"><span>Nationality code</span><input name="nationality" maxlength="2" pattern="[A-Za-z]{2}" value="<?= e($profile['nationality_code'] ?? '') ?>" placeholder="e.g. PK"><small>Two-letter country code used for travel guidance.</small></label>
      <label class="field"><span>Preferred currency</span><select name="currency"><?php foreach(['USD','PKR','EUR','GBP','AED','JPY'] as $code): ?><option value="<?= $code ?>" <?= ($profile['preferred_currency'] ?? 'USD')===$code?'selected':'' ?>><?= $code ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Travel pace</span><select name="pace"><?php foreach(['relaxed'=>'Relaxed','balanced'=>'Balanced','fast-paced'=>'Fast-paced'] as $value=>$label): ?><option value="<?= e($value) ?>" <?= ($profile['travel_pace'] ?? 'balanced')===$value?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
    </div>
    <fieldset><legend>What do you enjoy when travelling?</legend><div class="interest-grid">
      <?php foreach(['Culture','Food','Nature','History','Beaches','City breaks','Adventure','Family travel','Shopping','Architecture','Entertainment'] as $interest): ?>
      <label class="interest-chip"><input type="checkbox" name="interests[]" value="<?= e($interest) ?>" <?= in_array($interest,$savedInterests,true)?'checked':'' ?>><span><?= e($interest) ?></span></label>
      <?php endforeach; ?>
    </div></fieldset>
    <div class="form-actions"><button class="button button-primary" type="submit">Save preferences →</button><a class="text-link" href="my-trips.php">Back to My Trips</a></div>
  </form>
</section>
<?php require 'includes/footer.php'; ?>
