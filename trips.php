<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/trips-data.php';

$pageTitle = 'Trips — Trips for the Chat';
$pageDescription = 'All current itineraries: Big Sur, New Orleans, Tokyo, and Mexico City.';
$trips = array_values(tftc_trips());

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow">The list</p>
        <h1>Trips you can actually take.</h1>
        <p class="lede">Each guide is three to five days, with a pack list and a line worth pasting into the group chat.</p>
    </div>
</section>

<section class="section">
    <div class="wrap trip-grid">
        <?php foreach ($trips as $trip): ?>
            <a class="trip-card" href="/trips/<?= e($trip['slug']) ?>">
                <div class="poster poster-<?= e($trip['theme']) ?>">
                    <span><?= e($trip['location']) ?></span>
                </div>
                <div class="trip-card-body">
                    <p class="meta"><?= (int) $trip['days'] ?> days · <?= e($trip['miles']) ?></p>
                    <h3><?= e($trip['title']) ?></h3>
                    <p><?= e($trip['hook']) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
