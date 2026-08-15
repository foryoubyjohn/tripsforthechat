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
            'add' => 'Add a place to stay',
            'title' => 'House or listing name',
            'title_ph' => '9-bed house near the parks',
            'url' => 'Airbnb or listing link',
            'url_ph' => 'https://www.airbnb.com/rooms/…',
            'facts' => 'Price, bedrooms, sleeps',
            'facts_ph' => '$4,200 / week · 9 bedrooms · sleeps 22',
            'why' => 'Why this one',
            'why_ph' => 'Same street as the other house, pool, two living rooms…',
            'link_label' => 'Open listing',
        ],
        'flights' => [
            'label' => 'Flights',
            'hint' => 'Airports, date windows, and who can travel when.',
            'add' => 'Add a flight option',
            'title' => 'Route or date window',
            'title_ph' => 'MCO, Thu–Mon in March',
            'url' => 'Flight search or fare link',
            'url_ph' => 'https://www.google.com/travel/flights',
            'facts' => 'Airline, times, ballpark fare',
            'facts_ph' => 'Southwest · ~$280 round trip · lands 2:10pm',
            'why' => 'Who this works for',
            'why_ph' => 'Works for the Alabama crew. Avoids Sunday night departures.',
            'link_label' => 'Open flight link',
        ],
        'transport' => [
            'label' => 'Getting around',
            'hint' => 'Vans, rental cars, airport runs, who drives.',
            'add' => 'Add a ride option',
            'title' => 'Van, car, or airport plan',
            'title_ph' => 'Two 12-passenger vans from the airport',
            'url' => 'Rental or quote link',
            'url_ph' => 'https://www.enterprise.com/…',
            'facts' => 'Cost, seats, pickup',
            'facts_ph' => '$90/day · 12 seats · MCO pickup',
            'why' => 'Why this one',
            'why_ph' => 'Covers airport day and park hops. John can drive one.',
            'link_label' => 'Open quote',
        ],
        'activities' => [
            'label' => 'What we do',
            'hint' => 'Parks, extra days, and anything else worth putting to a vote.',
            'add' => 'Add something to do',
            'title' => 'Park, day, or extra',
            'title_ph' => 'Universal, day 2 — Islands of Adventure',
            'url' => 'Tickets or info link',
            'url_ph' => 'https://www.universalorlando.com/…',
            'facts' => 'Cost, hours, or which day',
            'facts_ph' => 'Park-to-park · ~$180 · Saturday',
            'why' => 'Why this one',
            'why_ph' => 'Kids want Hagrid’s. Rest day after SeaWorld.',
            'link_label' => 'Open details',
        ],
    ];
}
