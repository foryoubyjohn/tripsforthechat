<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only\n");
}

require_once dirname(__DIR__) . '/includes/db.php';

$pdo = tftc_pdo();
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
            echo "added {$table}.{$name}\n";
        } else {
            echo "exists {$table}.{$name}\n";
        }
    }
}

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS option_joins (
      option_id INT UNSIGNED NOT NULL,
      user_id INT UNSIGNED NOT NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (option_id, user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);
echo "option_joins ready\n";
