<?php
require_once __DIR__.'/../includes/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function hotel_reply($status, $data) {
  http_response_code($status);
  echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  exit;
}

function nuitee_credentials() {
  $localFile = __DIR__.'/../includes/nuitee-secret.local.php';
  if (!is_file($localFile)) { return null; }
  $config = require $localFile;
  if (!is_array($config) || empty($config['api_key'])) { return null; }
  return $config;
}

function nuitee_request($path, $method = 'GET', $payload = null, $host = 'https://api.liteapi.travel') {
  $config = nuitee_credentials();
  if (!$config) { hotel_reply(503, ['error' => 'Nuitee API key is not configured on the server.']); }
  $ch = curl_init(rtrim($host, '/').'/v3.0/'.ltrim($path, '/'));
  $headers = ['X-API-Key: '.$config['api_key'], 'Accept: application/json'];
  if ($payload !== null) { $headers[] = 'Content-Type: application/json'; }
  curl_setopt_array($ch, [
    CURLOPT_CUSTOMREQUEST => $method,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 60,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_POSTFIELDS => $payload === null ? null : json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
  ]);
  $raw = curl_exec($ch);
  $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $curlCode = curl_errno($ch);
  $error = curl_error($ch);
  curl_close($ch);
  if ($raw === false) {
    error_log('Nuitee request failed: '.$error);
    if ($curlCode === CURLE_OPERATION_TIMEDOUT) { hotel_reply(504, ['error' => 'Nuitee took too long to return hotel rates. Please try again.']); }
    hotel_reply(502, ['error' => 'Could not reach the hotel service. Please try again.']);
  }
  $decoded = $raw === '' ? [] : json_decode($raw, true);
  if ($status < 200 || $status >= 300 || (is_array($decoded) && isset($decoded['error']))) {
    if ($status === 200 && strpos($path, 'hotels/rates') === 0 && (int)($decoded['error']['code'] ?? 0) === 2001) { return $decoded; }
    $providerError = is_array($decoded) ? ($decoded['error']['description'] ?? $decoded['error']['message'] ?? '') : '';
    error_log('Nuitee returned HTTP '.$status.($providerError ? ': '.$providerError : ''));
    if ($status === 401) { hotel_reply(502, ['error' => 'Nuitee rejected the server API key.']); }
    if ($status === 429) { hotel_reply(429, ['error' => 'Hotel search is busy. Please wait a moment and retry.']); }
    hotel_reply(502, ['error' => $providerError ?: 'The hotel service could not complete this request.']);
  }
  return is_array($decoded) ? $decoded : [];
}

function input_body() {
  $decoded = json_decode(file_get_contents('php://input'), true);
  return is_array($decoded) ? $decoded : [];
}

function need_post() {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    hotel_reply(405, ['error' => 'Use the hotel search form.']);
  }
}

$action = (string)($_GET['action'] ?? 'search');
$body = input_body();

if ($action === 'details') {
  $hotelId = trim((string)($_GET['hotelId'] ?? ''));
  if (!preg_match('/^[a-zA-Z0-9_-]{2,32}$/', $hotelId)) { hotel_reply(422, ['error' => 'Invalid hotel id.']); }
  $response = nuitee_request('data/hotel?hotelId='.rawurlencode($hotelId));
  $hotel = $response['data'] ?? [];
  $facilities = [];
  foreach (($hotel['facilities'] ?? []) as $facility) {
    $name = is_array($facility) ? ($facility['name'] ?? '') : $facility;
    if (is_string($name) && trim($name) !== '') { $facilities[] = substr(trim($name), 0, 80); }
  }
  hotel_reply(200, ['hotel' => [
    'id' => $hotel['id'] ?? $hotelId,
    'description' => $hotel['hotelDescription'] ?? '',
    'important_information' => $hotel['hotelImportantInformation'] ?? '',
    'images' => array_values(array_filter(array_slice($hotel['hotelImages'] ?? [], 0, 8), static fn($url) => is_string($url) && preg_match('#^https://#i', $url))),
    'facilities' => array_values(array_unique($facilities)),
    'website' => isset($hotel['website']) && preg_match('#^https://#i', (string)$hotel['website']) ? $hotel['website'] : null,
    'checkin_checkout_times' => $hotel['checkinCheckoutTimes'] ?? null,
    'policies' => $hotel['policies'] ?? null,
  ]]);
}

if ($action === 'search') {
  need_post();
  verify_csrf($body['csrf_token'] ?? null);
  $destination = trim((string)($body['destination'] ?? ''));
  $countryCode = strtoupper(trim((string)($body['countryCode'] ?? '')));
  $checkin = trim((string)($body['checkin'] ?? ''));
  $checkout = trim((string)($body['checkout'] ?? ''));
  $currency = strtoupper(trim((string)($body['currency'] ?? 'USD')));
  $nationality = strtoupper(trim((string)($body['guestNationality'] ?? 'PK')));
  $adults = filter_var($body['adults'] ?? 2, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 8]]);
  $rooms = filter_var($body['rooms'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
  $in = DateTimeImmutable::createFromFormat('!Y-m-d', $checkin);
  $out = DateTimeImmutable::createFromFormat('!Y-m-d', $checkout);
  if ($destination === '' || strlen($destination) > 100 || !preg_match('/^[A-Z]{2}$/', $countryCode)) { hotel_reply(422, ['error' => 'Enter a destination and choose its country.']); }
  if (!$in || !$out || $in->format('Y-m-d') !== $checkin || $out->format('Y-m-d') !== $checkout || $in < new DateTimeImmutable('today') || $out <= $in) { hotel_reply(422, ['error' => 'Choose valid future check-in and check-out dates.']); }
  if (!preg_match('/^[A-Z]{3}$/', $currency) || !preg_match('/^[A-Z]{2}$/', $nationality) || $adults === false || $rooms === false) { hotel_reply(422, ['error' => 'Choose valid guest, room, currency and nationality values.']); }

  $occupancies = [];
  for ($i = 0; $i < $rooms; $i++) { $occupancies[] = ['adults' => $adults, 'children' => []]; }
  $result = nuitee_request('hotels/rates', 'POST', [
    'cityName' => $destination,
    'countryCode' => $countryCode,
    'checkin' => $checkin,
    'checkout' => $checkout,
    'currency' => $currency,
    'guestNationality' => $nationality,
    'occupancies' => $occupancies,
    'limit' => 40,
    'maxRatesPerHotel' => 1,
    'timeout' => 8,
  ]);
  if (isset($result['error'])) { hotel_reply(200, ['hotels' => [], 'message' => 'No available rooms matched these dates and guests.']); }
  $metadata = [];
  foreach (($result['hotels'] ?? []) as $hotel) { if (!empty($hotel['id'])) { $metadata[$hotel['id']] = $hotel; } }
  $hotels = [];
  foreach (($result['data'] ?? []) as $item) {
    $id = (string)($item['hotelId'] ?? '');
    if ($id === '') { continue; }
    $hotel = $metadata[$id] ?? [];
    $offers = [];
    foreach (($item['roomTypes'] ?? []) as $roomType) {
      foreach (($roomType['rates'] ?? []) as $rate) {
        $total = $rate['retailRate']['total'][0] ?? [];
        $offers[] = [
          'offer_id' => $roomType['offerId'] ?? null,
          'occupancy_number' => (int)($rate['occupancyNumber'] ?? $roomType['occupancyNumber'] ?? 1),
          'room_name' => $rate['name'] ?? 'Room option',
          'board_name' => $rate['boardName'] ?? 'Meal plan not specified',
          'board_type' => $rate['boardType'] ?? '',
          'price' => isset($total['amount']) ? (float)$total['amount'] : null,
          'currency' => $total['currency'] ?? $currency,
          'payment_types' => $rate['paymentTypes'] ?? [],
          'refundable' => (($rate['cancellationPolicies']['refundableTag'] ?? '') === 'RFN'),
          'cancellation' => $rate['cancellationPolicies']['cancelPolicyInfos'] ?? [],
          'remarks' => strip_tags((string)($rate['remarks'] ?? '')),
        ];
      }
    }
    if (!$offers) { continue; }
    usort($offers, static fn($a, $b) => ($a['price'] ?? PHP_FLOAT_MAX) <=> ($b['price'] ?? PHP_FLOAT_MAX));
    $hotels[] = [
      'id' => $id,
      'name' => $hotel['name'] ?? 'Hotel',
      'address' => $hotel['address'] ?? '',
      'city' => $hotel['city_name'] ?? $destination,
      'image' => $hotel['main_photo'] ?? null,
      'thumbnail' => $hotel['thumbnail'] ?? null,
      'rating' => isset($hotel['rating']) ? (float)$hotel['rating'] : null,
      'stars' => isset($hotel['stars']) ? (float)$hotel['stars'] : null,
      'review_count' => isset($hotel['review_count']) ? (int)$hotel['review_count'] : null,
      'latitude' => $hotel['latitude'] ?? null,
      'longitude' => $hotel['longitude'] ?? null,
      'offers' => array_slice($offers, 0, 6),
    ];
  }
  hotel_reply(200, ['hotels' => $hotels, 'sandbox' => (bool)($result['sandbox'] ?? true), 'searched_at' => gmdate('c')]);
}

if ($action === 'prebook') {
  need_post();
  verify_csrf($body['csrf_token'] ?? null);
  $offerId = trim((string)($body['offer_id'] ?? ''));
  $hotelId = trim((string)($body['hotel_id'] ?? ''));
  $rate = nuitee_request('rates/prebook', 'POST', ['offerId' => $offerId, 'usePaymentSdk' => false], 'https://book.liteapi.travel');
  $data = $rate['data'] ?? [];
  if (empty($data['prebookId'])) { hotel_reply(502, ['error' => 'Nuitee could not confirm this room. Search again for a current rate.']); }
  $selection = bin2hex(random_bytes(24));
  $credentials = nuitee_credentials();
  $guestCount = 0;
  $guestOccupancies = [];
  $confirmedRates = $data['roomTypes'][0]['rates'] ?? [];
  foreach ($confirmedRates as $confirmedRate) {
    $occupancyNumber = (int)($confirmedRate['occupancyNumber'] ?? 1);
    $guestCount++;
    $guestOccupancies[] = $occupancyNumber;
  }
  $_SESSION['nuitee_prebooks'][$selection] = [
    'prebook_id' => $data['prebookId'],
    'hotel_id' => $hotelId,
    'sandbox' => (bool)($data['sandbox'] ?? str_starts_with((string)$credentials['api_key'], 'sand_')),
    'guest_count' => max(1, min(16, $guestCount)),
    'guest_occupancies' => array_slice($guestOccupancies, 0, 16),
    'created_at' => time(),
  ];
  hotel_reply(200, [
    'selection' => $selection,
    'sandbox' => (bool)($data['sandbox'] ?? str_starts_with((string)$credentials['api_key'], 'sand_')),
    'price' => $data['price'] ?? null,
    'currency' => $data['currency'] ?? '',
    'price_difference_percent' => $data['priceDifferencePercent'] ?? 0,
    'cancellation_changed' => $data['cancellationChanged'] ?? false,
    'board_changed' => $data['boardChanged'] ?? false,
    'guest_count' => max(1, min(16, $guestCount)),
    'terms' => $data['termsAndConditions'] ?? '',
  ]);
}

if ($action === 'book') {
  need_post();
  verify_csrf($body['csrf_token'] ?? null);
  $selection = trim((string)($body['selection'] ?? ''));
  $prebook = $_SESSION['nuitee_prebooks'][$selection] ?? null;
  if (!$prebook || time() - (int)$prebook['created_at'] > 1800) { hotel_reply(410, ['error' => 'This checkout expired. Search and select a room again.']); }
  if (empty($prebook['sandbox'])) { hotel_reply(403, ['error' => 'Live payment is not configured. This checkout only supports sandbox bookings.']); }
  $firstName = trim((string)($body['firstName'] ?? ''));
  $lastName = trim((string)($body['lastName'] ?? ''));
  $email = trim((string)($body['email'] ?? ''));
  if ($firstName === '' || $lastName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { hotel_reply(422, ['error' => 'Enter the lead guest’s first name, last name and a valid email.']); }
  $guestInput = is_array($body['guests'] ?? null) ? $body['guests'] : [];
  if (count($guestInput) !== (int)$prebook['guest_count']) { hotel_reply(422, ['error' => 'Enter the name of each guest.']); }
  $guests = [];
  foreach ($guestInput as $guest) {
    $guestFirst = trim((string)($guest['firstName'] ?? ''));
    $guestLast = trim((string)($guest['lastName'] ?? ''));
    if ($guestFirst === '' || $guestLast === '') { hotel_reply(422, ['error' => 'Enter a first and last name for every guest.']); }
    $guestIndex = count($guests);
    $guests[] = [
      'occupancyNumber' => (int)($prebook['guest_occupancies'][$guestIndex] ?? 1),
      'firstName' => substr($guestFirst, 0, 80),
      'lastName' => substr($guestLast, 0, 80),
      'email' => $email,
    ];
  }
  $clientReference = 'TRAVELY-SB-'.bin2hex(random_bytes(12));
  $booking = nuitee_request('rates/book', 'POST', [
    'prebookId' => $prebook['prebook_id'],
    'clientReference' => $clientReference,
    'holder' => ['firstName' => $firstName, 'lastName' => $lastName, 'email' => $email],
    'guests' => $guests,
    'payment' => ['method' => 'ACC_CREDIT_CARD'],
  ], 'https://book.liteapi.travel');
  unset($_SESSION['nuitee_prebooks'][$selection]);
  hotel_reply(200, ['booking' => $booking['data'] ?? $booking, 'sandbox' => true]);
}

hotel_reply(404, ['error' => 'Unknown hotel action.']);
