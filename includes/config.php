<?php
if (session_status() === PHP_SESSION_NONE) {
  session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
  ]);
  session_start();
}

// XAMPP defaults. Set these environment variables on any non-local deployment.
define('DB_HOST', getenv('TRAVELY_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('TRAVELY_DB_NAME') ?: 'travely');
define('DB_USER', getenv('TRAVELY_DB_USER') ?: 'root');
define('DB_PASS', getenv('TRAVELY_DB_PASS') ?: '');

$siteName = 'Travely';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($basePath === '/' || $basePath === '.') { $basePath = ''; }
$navItems = [
  ['Home','index.php'], ['Flights','flights.php'], ['Hotels','hotels.php'],
  ['Destinations','destinations.php'], ['Trip planner','trip-planner.php'],
];
$utilityItems = [
  ['Travel info','visa-requirements.php'], ['Rulebook','country-rulebook.php'],
  ['Currency','currency-converter.php'], ['Emergency','emergency-assistance.php'],
  ['My trips','my-trips.php'],
];

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function page_title($title = '') { return $title ? e($title).' | Travely' : 'Travely - Plan smarter. Travel further.'; }
function active_page($file) { return basename($_SERVER['PHP_SELF'] ?? '') === $file ? ' aria-current="page"' : ''; }
function csrf_token() {
  if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
  return $_SESSION['csrf_token'];
}
function csrf_field() { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }
function verify_csrf($token = null) {
  $token = $token ?? ($_POST['csrf_token'] ?? '');
  if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(419);
    exit('Your session expired. Refresh the page and try again.');
  }
}
function current_user() { return $_SESSION['travely_user'] ?? null; }
function require_login() {
  if (!current_user()) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Please log in to open your private travel space.'];
    header('Location: login.php');
    exit;
  }
}
function set_flash($type, $message) { $_SESSION['flash'] = ['type' => $type, 'message' => $message]; }
function take_flash() {
  $flash = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);
  return $flash;
}
?>
