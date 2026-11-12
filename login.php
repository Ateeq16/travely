<?php
require_once __DIR__.'/includes/db.php';
if (current_user()) { header('Location: my-trips.php'); exit; }
$error = '';
$email = '';
$flash = take_flash();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $email = strtolower(trim((string)($_POST['email'] ?? '')));
  $password = (string)($_POST['password'] ?? '');
  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    $error = 'Enter a valid email and password.';
  } else {
    try {
      $stmt = db()->prepare('SELECT id,full_name,email,password_hash FROM users WHERE email = ? LIMIT 1');
      $stmt->execute([$email]);
      $user = $stmt->fetch();
      if (!$user || !password_verify($password, $user['password_hash'])) {
        $error = 'Email or password was not recognized.';
      } else {
        session_regenerate_id(true);
        $_SESSION['travely_user'] = ['id'=>(int)$user['id'],'name'=>$user['full_name'],'email'=>$user['email']];
        header('Location: my-trips.php'); exit;
      }
    } catch (PDOException $exception) { show_database_error(); }
  }
}
$title='Log in'; require 'includes/header.php';
?>
<section class="auth-page">
  <div class="auth-visual"><span class="eyebrow eyebrow-light">WELCOME BACK</span><h1>The world<br>is still waiting.</h1><p>Pick up where your plans left off.</p></div>
  <div class="auth-form-wrap">
    <form class="auth-form" method="post" action="login.php">
      <?= csrf_field() ?>
      <a class="brand" href="index.php"><span class="brand-mark">✈</span><span>travely<span class="brand-dot">.</span></span></a>
      <span class="eyebrow">YOUR TRAVEL SPACE</span><h2>Good to see you.</h2><p>Log in to open your profile and saved trips.</p>
      <?php if ($flash): ?><div class="auth-message" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="auth-message" role="alert"><?= e($error) ?></div><?php endif; ?>
      <label class="field"><span>Email address</span><input type="email" name="email" autocomplete="email" maxlength="254" value="<?= e($email) ?>" required></label>
      <label class="field"><span>Password</span><input type="password" name="password" autocomplete="current-password" required></label>
      <button class="button button-primary button-full" type="submit">Log in →</button>
      <div class="auth-divider"><span>SECURE PHP SESSION</span></div>
      <p class="auth-switch">New to Travely? <a href="register.php">Create an account</a></p>
    </form>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
