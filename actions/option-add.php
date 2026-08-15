<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /trip');
    exit;
}

$user = require_login();
csrf_verify();

$tripId = (int) ($_POST['trip_id'] ?? 0);
$category = (string) ($_POST['category'] ?? '');
$title = trim((string) ($_POST['title'] ?? ''));
$url = trim((string) ($_POST['url'] ?? ''));
$price = trim((string) ($_POST['price_note'] ?? ''));
$details = trim((string) ($_POST['details'] ?? ''));
$travelMode = trim((string) ($_POST['travel_mode'] ?? ''));

$trip = db_one('SELECT slug FROM trips WHERE id = ?', [$tripId]);
$categories = tftc_categories();

if ($trip === null || !isset($categories[$category])) {
    flash_set('err', 'Could not add that option.');
    header('Location: /trip');
    exit;
}

if ($category === 'flights') {
    if (!in_array($travelMode, ['driving', 'flying', 'other'], true)) {
        flash_set('err', 'Pick driving, flying, or other.');
        header('Location: /trip/' . rawurlencode((string) $trip['slug']) . '#flights');
        exit;
    }
} else {
    $travelMode = null;
}

$meta = [];
if ($category === 'flights' && $travelMode === 'flying') {
    $meta = tftc_collect_meta(tftc_flight_fields(), $_POST);
    $title = tftc_flight_title($meta, $title);
    $built = tftc_flight_price($meta);
    if ($built !== '') {
        $price = $built;
    }
} elseif ($category === 'transport' || ($category === 'flights' && $travelMode === 'driving')) {
    $meta = tftc_collect_meta(tftc_vehicle_fields(), $_POST);
    $title = tftc_vehicle_title($meta, $title);
    $built = tftc_vehicle_price($meta);
    if ($built !== '') {
        $price = $built;
    }
}

if (strlen($title) < 3 || strlen($title) > 180) {
    flash_set('err', 'Add enough detail to name the option — airline and airports, or vehicle type and model.');
    header('Location: /trip/' . rawurlencode((string) $trip['slug']) . '#' . rawurlencode($category));
    exit;
}

if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
    flash_set('err', 'That link does not look like a URL.');
    header('Location: /trip/' . rawurlencode((string) $trip['slug']) . '#' . rawurlencode($category));
    exit;
}

if ($url !== '' && !preg_match('#^https?://#i', $url)) {
    flash_set('err', 'Links need to start with http:// or https://.');
    header('Location: /trip/' . rawurlencode((string) $trip['slug']) . '#' . rawurlencode($category));
    exit;
}

db_insert(
    'INSERT INTO options (trip_id, category, title, url, price_note, details, created_by, travel_mode, meta) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
    [
        $tripId,
        $category,
        $title,
        $url === '' ? null : $url,
        $price === '' ? null : substr($price, 0, 180),
        $details === '' ? null : substr($details, 0, 2000),
        $user['id'],
        $travelMode,
        $meta === [] ? null : json_encode($meta, JSON_UNESCAPED_SLASHES),
    ]
);

flash_set('ok', 'Option added. Others can vote on it now.');
header('Location: /trip/' . rawurlencode((string) $trip['slug']) . '#' . rawurlencode($category));
exit;
