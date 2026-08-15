<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/trips-data.php';

$pageTitle = 'Trips for the Chat';
$pageDescription = 'Short, specific itineraries for trips worth talking about — written to be used, then sent.';
$trips = array_values(tftc_trips());

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">A small magazine of usable trips</p>
            <h1>Go somewhere you can describe without opening the camera roll.</h1>
            <p class="lede">Trips for the Chat is a set of short itineraries — three to five days, one good neighborhood, and enough slack that the story survives the schedule.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="/trips">Browse the trips</a>
                <a class="btn btn-ghost" href="/contact">Pitch one of yours</a>
            </div>
        </div>
        <aside class="hero-card" aria-hidden="true">
            <div class="poster poster-coast">
                <span class="poster-kicker">Featured</span>
                <strong>Highway 1, unhurried</strong>
                <span>Big Sur · 3 days</span>
            </div>
        </aside>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section-head">
            <h2>Trips in the current issue</h2>
            <p>Four itineraries. Each one is built to be followed, not just saved.</p>
        </div>
        <div class="trip-grid">
            <?php foreach ($trips as $trip): ?>
                <a class="trip-card" href="/trips/<?= e($trip['slug']) ?>">
                    <div class="poster poster-<?= e($trip['theme']) ?>">
                        <span><?= e($trip['location']) ?></span>
                    </div>
                    <div class="trip-card-body">
                        <p class="meta"><?= (int) $trip['days'] ?> days · <?= e($trip['season']) ?></p>
                        <h3><?= e($trip['title']) ?></h3>
                        <p><?= e($trip['hook']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="wrap split">
        <div>
            <p class="eyebrow">How these are written</p>
            <h2>Fewer pins. Better nights.</h2>
            <p>Every trip here assumes you will send a recap. That means one hike, not five. One dress-up dinner. Permission to repeat a place you liked. And a backup for when the road, the museum, or the weather says no.</p>
        </div>
        <ol class="rules">
            <li><strong>Stay in one neighborhood.</strong> The chat does not need your hotel-hopping saga.</li>
            <li><strong>Plan the first night lightly.</strong> Arrival days are for walking and sleeping.</li>
            <li><strong>Leave a hole in the afternoon.</strong> That is where the actual story happens.</li>
        </ol>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
