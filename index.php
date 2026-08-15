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
            <h2>Your itinerary. Then the group pieces.</h2>
            <p>Everyone books their own flight. Alabama and Florida bring personal cars. The group van is rented once and split. The house and park days are the other things you join.</p>
        </div>
        <ol class="rules">
            <li><strong>Your details.</strong> Household, where you are coming from, your flight or the car you are bringing.</li>
            <li><strong>Join the group options.</strong> The house, the shared van, the park days. The van cost splits among whoever joins.</li>
            <li><strong>Invite only.</strong> The code lives in the group chat. Family and extras can join with it too.</li>
        </ol>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
