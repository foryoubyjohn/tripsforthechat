<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$user = require_login();
$slug = preg_replace('/[^a-z0-9-]/', '', (string) ($_GET['slug'] ?? '')) ?? '';

if ($slug === '') {
    $trip = db_one("SELECT * FROM trips ORDER BY FIELD(status, 'planning', 'booked', 'done'), id DESC LIMIT 1");
} else {
    $trip = db_one('SELECT * FROM trips WHERE slug = ?', [$slug]);
}

if ($trip === null) {
    http_response_code(404);
    $pageTitle = 'No trip yet — Trips for the Chat';
    require __DIR__ . '/includes/header.php';
    echo '<section class="page-hero"><div class="wrap"><h1>No trip on the board yet.</h1></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$tripId = (int) $trip['id'];
$rsvps = db_all(
    'SELECT r.*, u.name FROM rsvps r JOIN users u ON u.id = r.user_id WHERE r.trip_id = ? ORDER BY r.status, u.name',
    [$tripId]
);
$mine = db_one('SELECT * FROM rsvps WHERE trip_id = ? AND user_id = ?', [$tripId, $user['id']]);

$going = array_values(array_filter($rsvps, static fn($r) => $r['status'] === 'going'));
$maybe = array_values(array_filter($rsvps, static fn($r) => $r['status'] === 'maybe'));
$out = array_values(array_filter($rsvps, static fn($r) => $r['status'] === 'not_going'));
$adults = 0;
$kids = 0;
foreach ($going as $row) {
    $adults += (int) $row['adults'];
    $kids += (int) $row['kids'];
}
$advance = array_values(array_filter($rsvps, static fn($r) => (int) ($r['advanced_party'] ?? 0) === 1 && $r['status'] !== 'not_going'));
$needPickup = array_values(array_filter($rsvps, static fn($r) => (int) ($r['needs_pickup'] ?? 0) === 1 && $r['status'] !== 'not_going'));
$fromNy = count(array_filter($rsvps, static fn($r) => ($r['home_base'] ?? '') === 'new_york' && $r['status'] !== 'not_going'));
$fromFl = count(array_filter($rsvps, static fn($r) => ($r['home_base'] ?? '') === 'florida' && $r['status'] !== 'not_going'));
$fromAl = count(array_filter($rsvps, static fn($r) => ($r['home_base'] ?? '') === 'alabama' && $r['status'] !== 'not_going'));

$options = db_all(
    'SELECT o.*, u.name AS author,
            (SELECT COUNT(*) FROM votes v WHERE v.option_id = o.id) AS vote_count
     FROM options o
     JOIN users u ON u.id = o.created_by
     WHERE o.trip_id = ?
     ORDER BY o.is_chosen DESC, vote_count DESC, o.created_at ASC',
    [$tripId]
);

$votesByOption = [];
if ($options !== []) {
    $ids = array_map(static fn($o) => (int) $o['id'], $options);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $voteRows = db_all(
        "SELECT v.option_id, v.user_id, u.name
         FROM votes v JOIN users u ON u.id = v.user_id
         WHERE v.option_id IN ({$placeholders})
         ORDER BY u.name",
        $ids
    );
    foreach ($voteRows as $vote) {
        $votesByOption[(int) $vote['option_id']][] = $vote;
    }
}

$myVotes = [];
foreach ($votesByOption as $optionId => $rows) {
    foreach ($rows as $row) {
        if ((int) $row['user_id'] === (int) $user['id']) {
            $myVotes[$optionId] = true;
        }
    }
}

$byCategory = [];
foreach (array_keys(tftc_categories()) as $key) {
    $byCategory[$key] = [];
}
foreach ($options as $option) {
    $byCategory[$option['category']][] = $option;
}

$joinsByOption = [];
$myJoins = [];
if ($options !== []) {
    $ids = array_map(static fn($o) => (int) $o['id'], $options);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $joinRows = db_all(
        "SELECT j.option_id, j.user_id, u.name
         FROM option_joins j JOIN users u ON u.id = j.user_id
         WHERE j.option_id IN ({$placeholders})
         ORDER BY u.name",
        $ids
    );
    foreach ($joinRows as $join) {
        $joinsByOption[(int) $join['option_id']][] = $join;
        if ((int) $join['user_id'] === (int) $user['id']) {
            $myJoins[(int) $join['option_id']] = true;
        }
    }
}

$flyers = [];
$cars = [];
foreach ($rsvps as $row) {
    if ($row['status'] === 'not_going') {
        continue;
    }
    $itin = tftc_rsvp_itinerary($row);
    if (($row['travel_mode'] ?? '') === 'flying' || !empty($itin['flight'])) {
        $flyers[] = $row;
    }
    if (!empty($itin['car']) || in_array($row['travel_mode'] ?? '', ['driving', 'local'], true)) {
        $cars[] = $row;
    }
}

$invite = is_admin($user) ? setting('invite_code', '') : null;
$tripFinalized = ($trip['status'] ?? '') === 'booked';
$categories = tftc_categories();
$posters = ['lodging' => 'coast', 'flights' => 'city', 'transport' => 'mesa', 'activities' => 'jazz'];

$pageTitle = $trip['title'] . ' — Trips for the Chat';
$pageDescription = $trip['summary'];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow"><?= e($trip['destination']) ?> · <?= e($trip['when_label']) ?></p>
        <h1><?= e($trip['title']) ?></h1>
        <p class="lede"><?= e($trip['summary']) ?></p>
        <p class="lede">Two jobs on this page: put in <strong>your itinerary</strong> (your flight or the car you are bringing), then <strong>join the group pieces</strong> — the house, the shared van, the park days. Everyone books their own flight. The house and the van are split among whoever joins — that number stays a working estimate until we finalize the trip.</p>
        <?php if ($tripFinalized): ?>
            <p class="flash flash-ok">This trip is finalized. House and van splits below are locked.</p>
        <?php else: ?>
            <p class="flash">Joining the house or van is a yes, not a bill. The split will not be locked until we finalize.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="wrap board-grid">
        <div class="panel">
            <h2>Who’s in</h2>
            <p class="meta"><?= count($going) ?> households going · <?= count($maybe) ?> maybe · <?= $adults + $kids ?> people if the going list holds (<?= $adults ?> adults, <?= $kids ?> kids)</p>
            <p class="meta"><?= $fromNy ?> from New York · <?= $fromFl ?> already in Florida · <?= $fromAl ?> from Alabama</p>
            <?php if ($going === [] && $maybe === [] && $out === []): ?>
                <p>Nobody has RSVP’d yet. Be the first.</p>
            <?php endif; ?>
            <?php foreach ([['Going', $going], ['Maybe', $maybe], ['Can’t', $out]] as [$label, $rows]): ?>
                <?php if ($rows !== []): ?>
                    <h3 class="list-label"><?= e($label) ?></h3>
                    <ul class="people">
                        <?php foreach ($rows as $row): ?>
                            <li>
                                <strong><?= e($row['name']) ?></strong>
                                <?php if ($row['status'] !== 'not_going'): ?>
                                    <span><?= (int) $row['adults'] ?> adult<?= (int) $row['adults'] === 1 ? '' : 's' ?><?php if ((int) $row['kids'] > 0): ?>, <?= (int) $row['kids'] ?> kid<?= (int) $row['kids'] === 1 ? '' : 's' ?><?php endif; ?></span>
                                <?php endif; ?>
                                <?php $base = tftc_home_base_label($row); ?>
                                <?php if ($base !== '' && ($row['home_base'] ?? '') !== 'undecided'): ?>
                                    <span><?= e($base) ?></span>
                                <?php endif; ?>
                                <?php $travel = tftc_travel_summary($row); ?>
                                <?php if ($travel !== ''): ?>
                                    <span><?= e($travel) ?></span>
                                <?php endif; ?>
                                <?php if ((int) ($row['advanced_party'] ?? 0) === 1): ?>
                                    <span>Advanced party<?php $roles = tftc_advanced_role_labels($row); ?><?php if ($roles !== []): ?> · <?= e(implode(', ', $roles)) ?><?php endif; ?><?php if (trim((string) ($row['arrive_label'] ?? '')) !== ''): ?> · <?= e((string) $row['arrive_label']) ?><?php endif; ?></span>
                                <?php endif; ?>
                                <?php if ((int) ($row['needs_pickup'] ?? 0) === 1): ?>
                                    <span>Needs an airport pickup</span>
                                <?php endif; ?>
                                <?php if (trim((string) $row['notes']) !== ''): ?>
                                    <em><?= e((string) $row['notes']) ?></em>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <form class="panel contact-form" method="post" action="/actions/rsvp.php" data-mode-form>
            <?= csrf_field() ?>
            <input type="hidden" name="trip_id" value="<?= $tripId ?>">
            <h2>Your itinerary</h2>
            <p class="meta">Your household, your flight or drive. Group things — the house, the van, park days — are below. Join those separately.</p>
            <fieldset class="choice-row">
                <legend>Where are you coming from?</legend>
                <?php foreach (tftc_home_bases() as $value => $info): ?>
                    <label class="chip">
                        <input type="radio" name="home_base" value="<?= e($value) ?>" data-suggest-mode="<?= e($info[1]) ?>" <?= (($mine['home_base'] ?? 'undecided') === $value) ? 'checked' : '' ?>>
                        <span><?= e($info[0]) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <fieldset class="choice-row">
                <legend class="sr-only">Are you in?</legend>
                <?php foreach (['going' => 'Going', 'maybe' => 'Maybe', 'not_going' => 'Can’t'] as $value => $label): ?>
                    <label class="chip">
                        <input type="radio" name="status" value="<?= e($value) ?>" <?= (($mine['status'] ?? 'going') === $value) ? 'checked' : '' ?>>
                        <span><?= e($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <div class="field-row">
                <label>
                    <span>Adults</span>
                    <input type="number" name="adults" min="1" max="20" value="<?= e((string) ($mine['adults'] ?? '1')) ?>">
                </label>
                <label>
                    <span>Kids</span>
                    <input type="number" name="kids" min="0" max="20" value="<?= e((string) ($mine['kids'] ?? '0')) ?>">
                </label>
            </div>
            <fieldset class="mode-block">
                <legend>How are you getting there?</legend>
                <div class="choice-row">
                    <?php foreach (tftc_travel_modes() as $value => $label): ?>
                        <label class="chip">
                            <input type="radio" name="travel_mode" value="<?= e($value) ?>" data-mode-select <?= (($mine['travel_mode'] ?? 'undecided') === $value) ? 'checked' : '' ?>>
                            <span><?= e($label) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php $mineItin = tftc_rsvp_itinerary($mine ?? []); ?>
                <div data-mode="driving"<?= (($mine['travel_mode'] ?? 'undecided') === 'driving') ? '' : ' hidden' ?>>
                    <p class="meta">Your personal car. The group van is a separate shared rental below.</p>
                    <label>
                        <span>Leaving from</span>
                        <input type="text" name="travel_from" maxlength="120" placeholder="Montgomery" value="<?= e((string) (($mine['travel_mode'] ?? '') === 'driving' ? ($mine['travel_from'] ?? '') : '')) ?>">
                    </label>
                    <label>
                        <span>Extra seats you can offer</span>
                        <input type="number" name="travel_seats" min="0" max="20" value="<?= e((string) (($mine['travel_mode'] ?? '') === 'driving' ? ($mine['travel_seats'] ?? '0') : '0')) ?>">
                    </label>
                    <label>
                        <span>Leave day or meetup</span>
                        <input type="text" name="travel_detail" maxlength="240" placeholder="Thursday 7am" value="<?= e((string) (($mine['travel_mode'] ?? '') === 'driving' ? ($mine['travel_detail'] ?? '') : '')) ?>">
                    </label>
                    <?php tftc_render_compare_fields(tftc_personal_car_fields(), 'car_', $mineItin['car'] ?? []); ?>
                </div>
                <div data-mode="flying"<?= (($mine['travel_mode'] ?? '') === 'flying') ? '' : ' hidden' ?>>
                    <p class="meta">Everyone books their own flight. Put yours here so the advanced party knows when to be at MCO.</p>
                    <?php tftc_render_compare_fields(tftc_flight_fields(), 'flight_', $mineItin['flight'] ?? []); ?>
                    <label>
                        <span>Date window or extra notes</span>
                        <input type="text" name="travel_detail" maxlength="240" placeholder="Thu–Mon, open to Saturday return" value="<?= e((string) (($mine['travel_mode'] ?? '') === 'flying' ? ($mine['travel_detail'] ?? '') : '')) ?>">
                    </label>
                </div>
                <div data-mode="local"<?= (($mine['travel_mode'] ?? '') === 'local') ? '' : ' hidden' ?>>
                    <p class="meta">You’re already in Florida and driving up. Note the car you’ll bring — it sits alongside the group van.</p>
                    <?php tftc_render_compare_fields(tftc_personal_car_fields(), 'car_', $mineItin['car'] ?? []); ?>
                    <label>
                        <span>Extra seats you can offer</span>
                        <input type="number" name="travel_seats" min="0" max="20" value="<?= e((string) (($mine['travel_mode'] ?? '') === 'local' ? ($mine['travel_seats'] ?? '0') : '0')) ?>">
                    </label>
                </div>
                <div data-mode="other"<?= (($mine['travel_mode'] ?? '') === 'other') ? '' : ' hidden' ?>>
                    <label>
                        <span>What it is</span>
                        <input type="text" name="travel_from" maxlength="120" placeholder="Amtrak, bus, ride with another household" value="<?= e((string) (($mine['travel_mode'] ?? '') === 'other' ? ($mine['travel_from'] ?? '') : '')) ?>">
                    </label>
                    <label>
                        <span>Details</span>
                        <input type="text" name="travel_detail" maxlength="240" placeholder="Needs a Sanford pickup Friday afternoon" value="<?= e((string) (($mine['travel_mode'] ?? '') === 'other' ? ($mine['travel_detail'] ?? '') : '')) ?>">
                    </label>
                </div>
            </fieldset>
            <label class="chip">
                <input type="checkbox" name="needs_pickup" value="1" <?= ((int) ($mine['needs_pickup'] ?? 0) === 1) ? 'checked' : '' ?>>
                <span>I need a ride from the airport</span>
            </label>
            <label class="chip">
                <input type="checkbox" name="advanced_party" value="1" data-toggle-target="advanced-fields" <?= ((int) ($mine['advanced_party'] ?? 0) === 1) ? 'checked' : '' ?>>
                <span>I’ll be on the advanced party</span>
            </label>
            <div id="advanced-fields"<?= ((int) ($mine['advanced_party'] ?? 0) === 1) ? '' : ' hidden' ?>>
                <p class="meta">There early to pick people up, set the house up, and get people around.</p>
                <div class="choice-row">
                    <?php
                    $myRoles = array_filter(explode(',', (string) ($mine['advanced_roles'] ?? '')));
                    foreach (tftc_advanced_roles() as $role => $label):
                    ?>
                        <label class="chip">
                            <input type="checkbox" name="advanced_roles[]" value="<?= e($role) ?>" <?= in_array($role, $myRoles, true) ? 'checked' : '' ?>>
                            <span><?= e($label) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <label>
                    <span>When do you get there?</span>
                    <input type="text" name="arrive_label" maxlength="120" placeholder="Day before, Wednesday afternoon" value="<?= e((string) ($mine['arrive_label'] ?? '')) ?>">
                </label>
            </div>
            <label>
                <span>Other notes</span>
                <input type="text" name="notes" maxlength="400" placeholder="Bringing parents, arriving Thursday…" value="<?= e((string) ($mine['notes'] ?? '')) ?>">
            </label>
            <button class="btn btn-primary" type="submit">Save RSVP</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="wrap board-grid">
        <div class="panel">
            <h2>Advanced party</h2>
            <p class="meta">There early to pick people up from MCO, set the house up, and get people around.</p>
            <?php if ($advance === []): ?>
                <p>Nobody has signed up yet. If you can arrive early, mark it on your RSVP.</p>
            <?php else: ?>
                <ul class="people">
                    <?php foreach ($advance as $row): ?>
                        <li>
                            <strong><?= e($row['name']) ?></strong>
                            <?php $roles = tftc_advanced_role_labels($row); ?>
                            <?php if ($roles !== []): ?><span><?= e(implode(', ', $roles)) ?></span><?php endif; ?>
                            <?php if (trim((string) ($row['arrive_label'] ?? '')) !== ''): ?><span><?= e((string) $row['arrive_label']) ?></span><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <div class="panel">
            <h2>Need a pickup</h2>
            <p class="meta">New York flights into MCO, and anyone else who wants a ride from the airport.</p>
            <?php if ($needPickup === []): ?>
                <p>Nobody has asked for a pickup yet.</p>
            <?php else: ?>
                <ul class="people">
                    <?php foreach ($needPickup as $row): ?>
                        <li>
                            <strong><?= e($row['name']) ?></strong>
                            <?php $travel = tftc_travel_summary($row); ?>
                            <?php if ($travel !== ''): ?><span><?= e($travel) ?></span><?php endif; ?>
                            <span><?= (int) $row['adults'] + (int) $row['kids'] ?> people</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section-alt" id="arrivals">
    <div class="wrap">
        <div class="section-head">
            <p class="eyebrow">Personal itineraries</p>
            <h2>Everyone’s own flight or car. Not a group vote.</h2>
        </div>
        <div class="board-grid">
            <div>
                <h3>Flights into MCO</h3>
                <?php if ($flyers === []): ?>
                    <p class="meta">No personal flights posted yet. New York folks add theirs on the itinerary form.</p>
                <?php endif; ?>
                <?php foreach ($flyers as $row): ?>
                    <?php $flight = tftc_rsvp_itinerary($row)['flight'] ?? []; ?>
                    <article class="option-card">
                        <div class="option-body">
                            <p class="mode-badge"><?= e($row['name']) ?><?php if ((int) ($row['needs_pickup'] ?? 0) === 1): ?> · needs pickup<?php endif; ?></p>
                            <?php if ($flight !== []): ?>
                                <?php tftc_render_flight_card($flight); ?>
                            <?php else: ?>
                                <p><?= e(tftc_travel_summary($row)) ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div>
                <h3>Personal cars</h3>
                <p class="meta">Alabama driving in, Florida driving up. These sit next to the group van.</p>
                <?php if ($cars === []): ?>
                    <p class="meta">No personal cars posted yet.</p>
                <?php endif; ?>
                <ul class="people">
                    <?php foreach ($cars as $row): ?>
                        <?php $car = tftc_rsvp_itinerary($row)['car'] ?? []; ?>
                        <li>
                            <strong><?= e($row['name']) ?></strong>
                            <span><?= e(tftc_travel_summary($row)) ?></span>
                            <?php if ($car !== []): ?>
                                <span><?= e(trim(($car['car'] ?? '') . ((isset($car['seats']) && $car['seats'] !== '') ? ' · ' . $car['seats'] . ' seats' : ''))) ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php foreach ($categories as $key => $meta): ?>
    <?php if (($meta['purpose'] ?? 'group') !== 'group') { continue; } ?>
    <section class="section" id="<?= e($key) ?>">
        <div class="wrap">
            <div class="section-head">
                <p class="eyebrow"><?= e($meta['label']) ?></p>
                <h2><?= e($meta['hint']) ?></h2>
            </div>

            <div class="option-grid<?= in_array($key, ['flights', 'transport'], true) ? ' is-compare' : '' ?>">
                <?php foreach ($byCategory[$key] as $option): ?>
                    <?php
                    $oid = (int) $option['id'];
                    $voters = $votesByOption[$oid] ?? [];
                    $voted = isset($myVotes[$oid]);
                    $optionMeta = tftc_option_meta($option);
                    $optionMode = (string) ($option['travel_mode'] ?? '');
                    $isFlightCard = $key === 'flights' && $optionMode === 'flying' && $optionMeta !== [];
                    $isVehicleCard = ($key === 'transport' || ($key === 'flights' && $optionMode === 'driving')) && $optionMeta !== [];
                    ?>
                    <article class="option-card<?= $option['is_chosen'] ? ' is-chosen' : '' ?>">
                        <?php if (!$isFlightCard && !$isVehicleCard): ?>
                            <div class="poster poster-sm poster-<?= e($posters[$key]) ?>">
                                <?php if ($option['is_chosen']): ?><span>The pick</span><?php endif; ?>
                                <strong><?= (int) $option['vote_count'] ?> vote<?= (int) $option['vote_count'] === 1 ? '' : 's' ?></strong>
                            </div>
                        <?php endif; ?>
                        <div class="option-body">
                            <?php if ($isFlightCard): ?>
                                <?php if ($option['is_chosen']): ?><p class="mode-badge">The pick</p><?php endif; ?>
                                <?php tftc_render_flight_card($optionMeta); ?>
                            <?php elseif ($isVehicleCard): ?>
                                <?php if ($option['is_chosen']): ?><p class="mode-badge">The pick</p><?php endif; ?>
                                <?php if ($key === 'flights'): ?><p class="mode-badge">Driving</p><?php endif; ?>
                                <?php tftc_render_vehicle_card($optionMeta); ?>
                            <?php else: ?>
                                <h3><?= e($option['title']) ?></h3>
                                <?php
                                $modeLabels = tftc_travel_modes();
                                if ($key === 'flights' && isset($modeLabels[$optionMode]) && $optionMode !== 'undecided'):
                                ?>
                                    <p class="mode-badge"><?= e($modeLabels[$optionMode]) ?></p>
                                <?php endif; ?>
                                <?php if (trim((string) $option['price_note']) !== ''): ?>
                                    <p class="meta"><?= e((string) $option['price_note']) ?></p>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (trim((string) $option['details']) !== ''): ?>
                                <p><?= nl2br(e((string) $option['details'])) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($option['url'])): ?>
                                <?php
                                $linkLabel = $meta['link_label'];
                                if ($isFlightCard) {
                                    $linkLabel = 'Open fare';
                                } elseif ($isVehicleCard) {
                                    $linkLabel = 'Open quote';
                                } elseif ($key === 'flights' && isset($meta['modes'][$optionMode]['link_label'])) {
                                    $linkLabel = $meta['modes'][$optionMode]['link_label'];
                                }
                                ?>
                                <p><a href="<?= e((string) $option['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($linkLabel) ?></a></p>
                            <?php endif; ?>
                            <p class="meta">Added by <?= e((string) $option['author']) ?></p>
                            <?php
                            $joiners = $joinsByOption[$oid] ?? [];
                            $joined = isset($myJoins[$oid]);
                            ?>
                            <?php if (tftc_is_split_category($key)): ?>
                                <p class="meta"><?= e(tftc_split_label($option, count($joiners), $tripFinalized)) ?></p>
                            <?php endif; ?>
                            <?php if ($joiners !== []): ?>
                                <p class="voters">In: <?= e(implode(', ', array_map(static fn($j) => (string) $j['name'], $joiners))) ?></p>
                            <?php endif; ?>
                            <?php if ($voters !== []): ?>
                                <p class="voters">Voted: <?= e(implode(', ', array_map(static fn($v) => (string) $v['name'], $voters))) ?></p>
                            <?php endif; ?>
                            <div class="option-actions">
                                <form method="post" action="/actions/join.php">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="option_id" value="<?= $oid ?>">
                                    <button class="btn <?= $joined ? 'btn-primary' : 'btn-ghost' ?>" type="submit"><?= $joined ? 'Joined' : (tftc_is_split_category($key) ? 'Join the split' : 'Join') ?></button>
                                </form>
                                <?php if ($key !== 'transport'): ?>
                                    <form method="post" action="/actions/vote.php">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="option_id" value="<?= $oid ?>">
                                        <button class="btn <?= $voted ? 'btn-primary' : 'btn-ghost' ?>" type="submit"><?= $voted ? 'Voted' : 'Vote' ?></button>
                                    </form>
                                <?php endif; ?>
                                <?php if (is_admin($user)): ?>
                                    <form method="post" action="/actions/choose.php">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="option_id" value="<?= $oid ?>">
                                        <button class="btn btn-ghost" type="submit"><?= $option['is_chosen'] ? 'Unmark pick' : 'Mark as the pick' ?></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

                <form class="option-card add-card contact-form" method="post" action="/actions/option-add.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="trip_id" value="<?= $tripId ?>">
                    <input type="hidden" name="category" value="<?= e($key) ?>">
                    <h3><?= e($meta['add']) ?></h3>
                    <?php if ($key === 'lodging'): ?>
                        <p class="meta">Put the weekly total in the price field. People can join now. The per-household split stays an estimate until we finalize.</p>
                    <?php endif; ?>
                    <?php if ($key === 'transport'): ?>
                        <p class="meta">The shared van. Paste the Hotwire facts. People can join now. The split stays an estimate until we finalize.</p>
                        <?php tftc_render_compare_fields(tftc_vehicle_fields()); ?>
                        <label>
                            <span>Quote link</span>
                            <input type="url" name="url" maxlength="500" placeholder="https://vacation.hotwire.com/…">
                        </label>
                        <label>
                            <span>Notes</span>
                            <textarea name="details" rows="2" maxlength="2000" placeholder="Airport runs and park hops. Personal cars still come too."></textarea>
                        </label>
                    <?php else: ?>
                        <label>
                            <span><?= e($meta['title']) ?></span>
                            <input type="text" name="title" required maxlength="180" placeholder="<?= e($meta['title_ph']) ?>">
                        </label>
                        <label>
                            <span><?= e($meta['url']) ?></span>
                            <input type="url" name="url" maxlength="500" placeholder="<?= e($meta['url_ph']) ?>">
                        </label>
                        <label>
                            <span><?= e($meta['facts']) ?></span>
                            <input type="text" name="price_note" maxlength="180" placeholder="<?= e($meta['facts_ph']) ?>">
                        </label>
                        <label>
                            <span><?= e($meta['why']) ?></span>
                            <textarea name="details" rows="3" maxlength="2000" placeholder="<?= e($meta['why_ph']) ?>"></textarea>
                        </label>
                    <?php endif; ?>
                    <button class="btn btn-primary" type="submit">Add option</button>
                </form>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<?php if (is_admin($user)): ?>
    <section class="section section-alt">
        <div class="wrap narrow">
            <?php if ($invite): ?>
                <h2>Invite code</h2>
                <p>Share this in the group chat. Family and extras can use it too.</p>
                <p class="invite-code"><?= e($invite) ?></p>
            <?php endif; ?>
            <form method="post" action="/actions/finalize.php">
                <?= csrf_field() ?>
                <input type="hidden" name="trip_id" value="<?= (int) $trip['id'] ?>">
                <p class="meta"><?= $tripFinalized ? 'Unlock the trip if the plan changes. Splits go back to estimates.' : 'Finalize only when the house and van are set. That locks the per-household split.' ?></p>
                <button class="btn <?= $tripFinalized ? 'btn-ghost' : 'btn-primary' ?>" type="submit"><?= $tripFinalized ? 'Reopen the trip' : 'Finalize the trip' ?></button>
            </form>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
