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
            'hint' => 'One large Airbnb, or a few houses on the same street. Join the house you want. The split stays an estimate until we finalize.',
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
            'purpose' => 'group',
        ],
        'flights' => [
            'label' => 'Getting there',
            'hint' => 'Personal itineraries only. Everyone books their own flight.',
            'purpose' => 'personal',
            'add' => 'Add a way to get there',
            'title' => 'Route or date window',
            'title_ph' => 'MCO, Thu–Mon in March',
            'url' => 'Link',
            'url_ph' => 'https://…',
            'facts' => 'The numbers',
            'facts_ph' => '',
            'why' => 'Notes',
            'why_ph' => '',
            'link_label' => 'Open link',
            'modes' => [
                'driving' => [
                    'title' => 'Who is driving, and from where',
                    'title_ph' => 'Gayle convoy from Montgomery',
                    'url' => 'Map or meetup link',
                    'url_ph' => 'https://maps.google.com/…',
                    'facts' => 'Seats and leave time',
                    'facts_ph' => '5 extra seats · leave Thursday 7am',
                    'why' => 'Who can ride along',
                    'why_ph' => 'Room for two more households. Stopping in Dothan.',
                    'link_label' => 'Open map',
                ],
                'flying' => [
                    'title' => 'Route or date window',
                    'title_ph' => 'BHM → MCO, Thu–Mon in March',
                    'url' => 'Flight search or fare link',
                    'url_ph' => 'https://www.google.com/travel/flights',
                    'facts' => 'Airline, times, ballpark fare',
                    'facts_ph' => 'Southwest · ~$280 round trip · lands 2:10pm',
                    'why' => 'Who this works for',
                    'why_ph' => 'Works for the Alabama crew. Avoids Sunday night departures.',
                    'link_label' => 'Open flight link',
                ],
                'other' => [
                    'title' => 'What it is',
                    'title_ph' => 'Amtrak to Sanford, then a rental',
                    'url' => 'Ticket or info link',
                    'url_ph' => 'https://www.amtrak.com/…',
                    'facts' => 'Cost and timing',
                    'facts_ph' => '~$180 · 14 hours · arrives Friday',
                    'why' => 'Why this one',
                    'why_ph' => 'No one has to drive. Pickup needed in Sanford.',
                    'link_label' => 'Open details',
                ],
            ],
        ],
        'transport' => [
            'label' => 'Group van',
            'hint' => 'One shared rental for airport runs and park hops. Join it to share the cost — the split stays an estimate until we finalize. Personal cars live on your itinerary.',
            'purpose' => 'group',
            'add' => 'Add the group van',
            'title' => 'Van, car, or airport plan',
            'title_ph' => '15-passenger van from MCO',
            'url' => 'Rental or quote link',
            'url_ph' => 'https://vacation.hotwire.com/…',
            'facts' => 'Cost, seats, pickup',
            'facts_ph' => '$45/day · 15 seats · MCO pickup',
            'why' => 'Why this one',
            'why_ph' => 'Covers airport day and park hops. Split stays an estimate until we finalize.',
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
            'purpose' => 'group',
        ],
    ];
}

function tftc_travel_modes(): array
{
    return [
        'flying' => 'Flying',
        'driving' => 'Driving',
        'local' => 'Already in Florida',
        'other' => 'Other',
        'undecided' => 'Not sure yet',
    ];
}

function tftc_home_bases(): array
{
    return [
        'new_york' => ['Coming from New York', 'flying'],
        'florida' => ['Already in Florida', 'local'],
        'alabama' => ['Driving from Alabama', 'driving'],
        'other' => ['Somewhere else', 'undecided'],
        'undecided' => ['Not sure yet', 'undecided'],
    ];
}

function tftc_advanced_roles(): array
{
    return [
        'pickup' => 'Airport pickups',
        'setup' => 'House setup',
        'shuttle' => 'Getting people around',
    ];
}

function tftc_travel_summary(array $row): string
{
    $mode = (string) ($row['travel_mode'] ?? '');
    $from = trim((string) ($row['travel_from'] ?? ''));
    $detail = trim((string) ($row['travel_detail'] ?? ''));
    $seats = (int) ($row['travel_seats'] ?? 0);

    if ($mode === 'driving') {
        $parts = ['Driving'];
        if ($from !== '') {
            $parts[] = 'from ' . $from;
        }
        if ($seats > 0) {
            $parts[] = $seats . ' extra seat' . ($seats === 1 ? '' : 's');
        }
        if ($detail !== '') {
            $parts[] = $detail;
        }
        return implode(' · ', $parts);
    }
    if ($mode === 'flying') {
        $parts = ['Flying'];
        if ($from !== '') {
            $parts[] = 'out of ' . $from;
        }
        if ($detail !== '') {
            $parts[] = $detail;
        }
        return implode(' · ', $parts);
    }
    if ($mode === 'local') {
        return 'Already in Florida';
    }
    if ($mode === 'other') {
        $parts = [];
        if ($from !== '') {
            $parts[] = $from;
        }
        if ($detail !== '') {
            $parts[] = $detail;
        }
        return $parts === [] ? 'Other' : implode(' · ', $parts);
    }
    return '';
}

function tftc_home_base_label(array $row): string
{
    $bases = tftc_home_bases();
    $key = (string) ($row['home_base'] ?? '');
    return $bases[$key][0] ?? '';
}

function tftc_advanced_role_labels(array $row): array
{
    $raw = trim((string) ($row['advanced_roles'] ?? ''));
    if ($raw === '') {
        return [];
    }
    $wanted = array_filter(explode(',', $raw));
    $labels = tftc_advanced_roles();
    $out = [];
    foreach ($wanted as $key) {
        if (isset($labels[$key])) {
            $out[] = $labels[$key];
        }
    }
    return $out;
}
