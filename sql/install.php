<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This installer is CLI only.\n");
}

require_once dirname(__DIR__) . '/includes/db.php';

$pdo = tftc_pdo();
$sql = file_get_contents(__DIR__ . '/schema.sql');
if ($sql === false) {
    fwrite(STDERR, "Could not read schema.sql\n");
    exit(1);
}

$pdo->exec($sql);
$pdo->exec(
    'CREATE TABLE IF NOT EXISTS option_joins (
      option_id INT UNSIGNED NOT NULL,
      user_id INT UNSIGNED NOT NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (option_id, user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$alters = [
    'options' => [
        'travel_mode' => 'travel_mode VARCHAR(20) NULL',
        'meta' => 'meta TEXT NULL',
    ],
    'rsvps' => [
        'travel_mode' => "travel_mode VARCHAR(20) NOT NULL DEFAULT 'undecided'",
        'travel_from' => 'travel_from VARCHAR(120) NULL',
        'travel_seats' => 'travel_seats TINYINT UNSIGNED NOT NULL DEFAULT 0',
        'travel_detail' => 'travel_detail VARCHAR(240) NULL',
        'home_base' => "home_base VARCHAR(20) NOT NULL DEFAULT 'undecided'",
        'needs_pickup' => 'needs_pickup TINYINT(1) NOT NULL DEFAULT 0',
        'advanced_party' => 'advanced_party TINYINT(1) NOT NULL DEFAULT 0',
        'advanced_roles' => 'advanced_roles VARCHAR(180) NULL',
        'arrive_label' => 'arrive_label VARCHAR(120) NULL',
        'itinerary' => 'itinerary TEXT NULL',
    ],
];
foreach ($alters as $table => $columns) {
    foreach ($columns as $name => $definition) {
        $safeName = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $name);
        $exists = $pdo->query("SHOW COLUMNS FROM `{$table}` LIKE '{$safeName}'")->fetch();
        if ($exists === false) {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN {$definition}");
        }
    }
}

$invite = setting('invite_code');
if ($invite === null || $invite === '') {
    $invite = 'CHAT-' . strtoupper(bin2hex(random_bytes(3)));
    db_query('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', ['invite_code', $invite]);
}

$tripSummary = 'Most of the chat flies in from New York — everyone books their own flight. Some of us already live in Florida and will drive up. Alabama drives in. We want one neighborhood, a house and a shared van with the cost split among whoever joins, personal cars alongside the van, and an advanced party there early for airport pickups and setup.';
$trip = db_one('SELECT id FROM trips WHERE slug = ?', ['orlando-2027']);
if ($trip === null) {
    db_insert(
        'INSERT INTO trips (slug, title, destination, when_label, summary, status) VALUES (?, ?, ?, ?, ?, ?)',
        [
            'orlando-2027',
            'Orlando again — bigger crew',
            'Orlando, Florida',
            'Next year',
            $tripSummary,
            'planning',
        ]
    );
} else {
    db_query('UPDATE trips SET summary = ? WHERE slug = ?', [$tripSummary, 'orlando-2027']);
}

echo "Install complete.\n";
echo "Invite code: {$invite}\n";
echo "First person to join with that code becomes admin.\n";
