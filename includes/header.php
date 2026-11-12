<?php require_once __DIR__.'/config.php'; $travelyUser = current_user(); $title = $title ?? 'Travel smarter'; $description = $description ?? 'Plan international journeys with Travely.'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($description) ?>">
    <title>
      <?= page_title($title) ?>
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=3">
    <link rel="stylesheet" href="assets/css/components.css?v=3">
    <link rel="stylesheet" href="assets/css/responsive.css?v=3">
    <link rel="stylesheet" href="assets/css/mobile-fixes.css?v=3">
    <link rel="stylesheet" href="assets/css/home-hero.css?v=4">
  </head>
<body class="<?= e($bodyClass ?? '') ?>">
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
      <div class="nav-wrap">
        <a class="brand" href="index.php" aria-label="Travely home">
          <span class="brand-mark">
            <svg viewBox="0 0 32 32" aria-hidden="true">
              <path d="M4 18.5 27.5 5l-7.4 23-4.2-8.1L4 18.5Z"/>
              <path d="m15.9 19.9 6.2-7.3"/>
            </svg>
          </span>
          <span>travely<span class="brand-dot">.</span>
          </span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
          <span>
          </span>
          <span>
          </span>
          <span class="sr-only">Toggle navigation</span>
        </button>
        <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
          <?php foreach($navItems as [$label,$url]): ?>
          <a href="<?= $url ?>"<?= active_page($url) ?>>
            <?= e($label) ?>
          </a>
          <?php endforeach; ?>
          <div class="nav-more">
            <button type="button" class="nav-more-toggle" aria-expanded="false">Travel tools <span aria-hidden="true">⌄</span>
            </button>
            <div class="nav-dropdown">
              <?php foreach($utilityItems as [$label,$url]): ?>
              <a href="<?= $url ?>">
                <?= e($label) ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="mobile-auth">
            <?php if ($travelyUser): ?>
              <a href="profile.php">Hi, <?= e($travelyUser['name']) ?></a>
              <form method="post" action="logout.php"><?= csrf_field() ?><button type="submit">Sign out</button></form>
            <?php else: ?>
              <a href="login.php">Log in</a><a class="button button-primary" href="register.php">Create account</a>
            <?php endif; ?>
          </div>
        </nav>
        <div class="nav-actions">
          <label class="currency-select">
            <span class="sr-only">Display currency</span>
            <select data-display-currency>
              <option>USD</option>
              <option>PKR</option>
              <option>EUR</option>
            </select>
          </label>
          <?php if ($travelyUser): ?>
            <a class="login-link" href="profile.php"><?= e($travelyUser['name']) ?></a>
            <form method="post" action="logout.php"><?= csrf_field() ?><button class="button button-dark button-small" type="submit">Sign out</button></form>
          <?php else: ?>
            <a class="login-link" href="login.php">Log in</a><a class="button button-dark button-small" href="register.php">Sign up</a>
          <?php endif; ?>
        </div>
      </div>
    </header>
    <main id="main">

