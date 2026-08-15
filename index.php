<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    header('Location: /trip');
    exit;
}

$pageTitle = 'Trips for the Chat';
$pageDescription = 'The group chat trip desk. Next up: Orlando again — more people, one neighborhood.';

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">The group chat trip desk</p>
            <h1>Plan the next one together. Then vote.</h1>
            <p class="lede">Most of the chat is coming from New York. Some of us already live in Florida. Alabama drives in. Next year we want the bigger crew in one neighborhood — and an advanced party there early for airport pickups and setup.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="/join">Join with the invite code</a>
                <a class="btn btn-ghost" href="/login">Log in</a>
            </div>
        </div>
        <aside class="hero-card" aria-hidden="true">
            <div class="poster poster-city">
                <span class="poster-kicker">Next trip</span>
                <strong>Orlando again</strong>
                <span>Universal + SeaWorld · bigger crew</span>
            </div>
        </aside>
    </div>
</section>

<section class="section section-alt">
    <div class="wrap split">
        <div>
            <p class="eyebrow">What this is for</p>
            <h2>Houses, flights, rides, and park days — on one page.</h2>
            <p>Drop in Airbnb links. Compare an 8-bedroom with two smaller houses down the block. Vote. Same thing for flights, vans, and which days we do Universal or SeaWorld.</p>
        </div>
        <ol class="rules">
            <li><strong>Invite only.</strong> The code lives in the group chat. Family and extras can join with it too.</li>
            <li><strong>RSVP with headcount.</strong> Say if you are in, where you are coming from, and whether you can be on the advanced party.</li>
            <li><strong>Vote on real options.</strong> Whoever finds a listing or a flight window can add it. Everyone else votes.</li>
        </ol>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
