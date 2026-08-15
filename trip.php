<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/trips-data.php';

$slug = preg_replace('/[^a-z0-9-]/', '', (string) ($_GET['slug'] ?? '')) ?? '';
$trip = $slug !== '' ? tftc_trip($slug) : null;

if ($trip === null) {
    http_response_code(404);
    $pageTitle = 'Trip not found — Trips for the Chat';
    $pageDescription = 'That itinerary is not in this issue.';
    require __DIR__ . '/includes/header.php';
    echo '<section class="page-hero"><div class="wrap"><h1>That trip is not here.</h1><p class="lede"><a href="/trips">Back to the list.</a></p></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $trip['title'] . ' — Trips for the Chat';
$pageDescription = $trip['hook'];

require __DIR__ . '/includes/header.php';
?>

<article class="trip-article">
    <header class="page-hero">
        <div class="wrap">
            <p class="eyebrow"><?= e($trip['location']) ?> · <?= (int) $trip['days'] ?> days</p>
            <h1><?= e($trip['title']) ?></h1>
            <p class="lede"><?= e($trip['lede']) ?></p>
        </div>
    </header>

    <div class="wrap trip-layout">
        <div class="poster poster-lg poster-<?= e($trip['theme']) ?>">
            <span><?= e($trip['season']) ?></span>
            <strong><?= e($trip['miles']) ?></strong>
        </div>

        <aside class="trip-aside">
            <h2>Pack</h2>
            <ul>
                <?php foreach ($trip['pack'] as $item): ?>
                    <li><?= e($item) ?></li>
                <?php endforeach; ?>
            </ul>
            <figure class="share-line">
                <blockquote><?= e($trip['share']) ?></blockquote>
                <figcaption>A line for the chat</figcaption>
            </figure>
        </aside>
    </div>

    <div class="wrap day-list">
        <?php foreach ($trip['days_plan'] as $index => $day): ?>
            <section class="day">
                <p class="day-num">Day <?= (int) ($index + 1) ?></p>
                <h2><?= e($day['title']) ?></h2>
                <p><?= e($day['body']) ?></p>
            </section>
        <?php endforeach; ?>
    </div>

    <div class="wrap trip-end">
        <a class="btn btn-primary" href="/trips">More trips</a>
        <a class="btn btn-ghost" href="/contact">Send us one of yours</a>
    </div>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
