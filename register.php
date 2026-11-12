<?php
require_once __DIR__.'/includes/db.php';
if (current_user()) { header('Location: my-trips.php'); exit; }
$errors = [];
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $name = trim((string)($_POST['name'] ?? ''));
  $email = strtolower(trim((string)($_POST['email'] ?? '')));
  $password = (string)($_POST['password'] ?? '');
  $confirm = (string)($_POST['confirm'] ?? '');
  if ($name === '' || strlen($name) > 160) { $errors[] = 'Enter your name (up to 160 characters).'; }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) { $errors[] = 'Enter a valid email address.'; }
  if (strlen($password) < 8 || strlen($password) > 200) { $errors[] = 'Password must be between 8 and 200 characters.'; }
  if ($password !== $confirm) { $errors[] = 'The passwords do not match.'; }
  if (!$errors) {
    try {
      $pdo = db(); $pdo->beginTransaction();
      $stmt = $pdo->prepare('INSERT INTO users (full_name,email,password_hash) VALUES (:name,:email,:hash)');
      $stmt->execute(['name'=>$name,'email'=>$email,'hash'=>password_hash($password, PASSWORD_DEFAULT)]);
      $userId = (int)$pdo->lastInsertId();
      $pdo->prepare('INSERT INTO user_preferences (user_id) VALUES (?)')->execute([$userId]);
      $pdo->prepare('INSERT INTO user_profile_details (user_id) VALUES (?)')->execute([$userId]);
      $pdo->commit();
      set_flash('success', 'Your Travely account is ready. Log in to continue.');
      header('Location: login.php'); exit;
    } catch (PDOException $exception) {
      if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
      if ($exception->getCode() === '23000') { $errors[] = 'An account with that email already exists. Try logging in.'; }
      else { show_database_error(); }
    }
  }
}
$title='Create account'; require 'includes/header.php';
?>
<section class="auth-page">
  <div class="auth-visual"><span class="eyebrow eyebrow-light">MAKE TRAVEL YOURS</span><h1>More places.<br>More possibility.</h1><p>Keep your ideas, preferences and sample itineraries in one place.</p></div>
  <div class="auth-form-wrap">
    <form class="auth-form" method="post" action="register.php">
      <?= csrf_field() ?>
      <a class="brand" href="index.php"><span class="brand-mark">✈</span><span>travely<span class="brand-dot">.</span></span></a>
      <span class="eyebrow">START EXPLORING</span><h2>Create your account.</h2><p>Your profile and saved trips stay private to your account.</p>
      <?php if ($errors): ?><div class="auth-message" role="alert"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
      <label class="field"><span>Full name</span><input name="name" autocomplete="name" maxlength="160" value="<?= e($name) ?>" required></label>
      <label class="field"><span>Email address</span><input type="email" name="email" autocomplete="email" maxlength="254" value="<?= e($email) ?>" required></label>
      <label class="field"><span>Password</span><input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="200" required><small>Use at least 8 characters.</small></label>
      <label class="field"><span>Confirm password</span><input type="password" name="confirm" autocomplete="new-password" minlength="8" maxlength="200" required></label>
      <label class="check-option terms-check"><input type="checkbox" required> I understand this account stores my profile and saved trip data.</label>
      <button class="button button-primary button-full" type="submit">Create account →</button>
      <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
      <p class="small-muted">Travely stores a password hash, never your original password.</p>
    </form>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
