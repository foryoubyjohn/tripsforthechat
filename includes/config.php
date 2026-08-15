<?php
declare(strict_types=1);

if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Trips for the Chat');
}
if (!defined('SITE_URL')) {
    define('SITE_URL', 'https://tripsforthechat.com');
}
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'agmsxxte_tftc');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'agmsxxte_tftc');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}
if (!defined('SESSION_LIFETIME')) {
    define('SESSION_LIFETIME', 60 * 60 * 24 * 60);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = is_string($uri) ? rtrim($uri, '/') : '';
    return $path === '' ? '/' : $path;
}

function nav_active(string $prefix): string
{
    $path = current_path();
    if ($prefix === '/' && $path === '/') {
        return ' is-active';
    }
    if ($prefix !== '/' && str_starts_with($path, $prefix)) {
        return ' is-active';
    }
    return '';
}

function tftc_categories(): array
{
    return [
        'lodging' => [
            'label' => 'Places to stay',
            'hint' => 'One large Airbnb, or a few houses on the same street so the group stays close.',
        ],
        'flights' => [
            'label' => 'Flights',
            'hint' => 'Airports, date windows, and who can travel when.',
        ],
        'transport' => [
            'label' => 'Getting around',
            'hint' => 'Vans, rental cars, airport runs, who drives.',
        ],
        'activities' => [
            'label' => 'What we do',
            'hint' => 'Parks, extra days, and anything else worth putting to a vote.',
        ],
    ];
}
