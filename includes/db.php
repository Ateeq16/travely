<?php
require_once __DIR__.'/config.php';

function db(): PDO {
  static $connection = null;
  if ($connection instanceof PDO) { return $connection; }
  $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
  $connection = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
  return $connection;
}

function show_database_error(): void {
  http_response_code(503);
  $title = 'Database setup needed';
  require __DIR__.'/header.php';
  echo '<section class="container section"><div class="panel"><h1>Travely database is not connected</h1><p>Start MySQL in XAMPP, import <code>database/travely.sql</code> in phpMyAdmin, then refresh this page.</p></div></section>';
  require __DIR__.'/footer.php';
  exit;
}
?>
