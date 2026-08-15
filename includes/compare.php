<?php
declare(strict_types=1);

function tftc_flight_fields(): array
{
    return [
        'airline' => ['Airline', 'American Airlines'],
        'from_airport' => ['From airport', 'LGA'],
        'to_airport' => ['To airport', 'MCO'],
        'depart' => ['Departs', '7:33 am'],
        'arrive' => ['Arrives', '10:27 am'],
        'duration' => ['Duration', '2h 54m'],
        'stops' => ['Stops', 'nonstop'],
        'bags' => ['Bags', '1 carry-on'],
        'price' => ['Price', '$207'],
        'fare_class' => ['Fare class', 'Basic Economy'],
    ];
}

function tftc_vehicle_fields(): array
{
    return [
        'category' => ['Vehicle type', 'Fullsize Van'],
        'model' => ['Model or similar', 'Ford Transit 15pax or similar'],
        'seats' => ['Seats', '15'],
        'transmission' => ['Transmission', 'Automatic'],
        'mileage' => ['Mileage', 'Unlimited'],
        'pickup' => ['Pickup', 'Counter in terminal'],
        'company' => ['Rental company', 'Dollar'],
        'price_day' => ['Price per day', '$45'],
        'price_total' => ['Trip total', '$177'],
        'cancel' => ['Cancellation', 'Free cancellation'],
    ];
}

function tftc_option_meta(array $option): array
{
    $raw = $option['meta'] ?? null;
    if (!is_string($raw) || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function tftc_personal_car_fields(): array
{
    return [
        'car' => ['What you are bringing', 'Honda Pilot / my truck'],
        'seats' => ['Seats in the car', '7'],
    ];
}

function tftc_collect_meta(array $fields, array $source, string $prefix = ''): array
{
    $meta = [];
    foreach (array_keys($fields) as $key) {
        $value = trim((string) ($source[$prefix . $key] ?? $source[$key] ?? ''));
        if ($value !== '') {
            $meta[$key] = substr($value, 0, 80);
        }
    }
    return $meta;
}

function tftc_rsvp_itinerary(array $row): array
{
    $raw = $row['itinerary'] ?? null;
    if (!is_string($raw) || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function tftc_parse_money(?string $raw): ?float
{
    if ($raw === null || $raw === '') {
        return null;
    }
    if (preg_match('/([0-9]+(?:\.[0-9]{1,2})?)/', str_replace(',', '', $raw), $match) !== 1) {
        return null;
    }
    return (float) $match[1];
}

function tftc_is_split_category(string $category): bool
{
    return in_array($category, ['lodging', 'transport'], true);
}

function tftc_money_label(float $amount): string
{
    return '$' . rtrim(rtrim(number_format($amount, 2, '.', ''), '0'), '.');
}

function tftc_split_label(array $option, int $joiners, bool $finalized = false): string
{
    $meta = tftc_option_meta($option);
    $total = tftc_parse_money($meta['price_total'] ?? null) ?? tftc_parse_money($option['price_note'] ?? null);
    $who = $joiners === 0
        ? 'Nobody has joined yet.'
        : $joiners . ' household' . ($joiners === 1 ? '' : 's') . ' in so far.';

    if ($total === null) {
        return $finalized
            ? $who
            : $who . ' Split stays a working estimate until we finalize the trip.';
    }

    if (!$finalized) {
        return 'Group total ' . tftc_money_label($total) . '. ' . $who . ' Per-household split is not locked until we finalize.';
    }

    $count = max(1, $joiners);
    $each = $total / $count;
    return 'Final split: ' . tftc_money_label($each) . ' each · ' . $count . ' household' . ($count === 1 ? '' : 's') . ' · ' . tftc_money_label($total) . ' total.';
}

function tftc_flight_title(array $meta, string $fallback): string
{
    $airline = trim((string) ($meta['airline'] ?? ''));
    $from = strtoupper(trim((string) ($meta['from_airport'] ?? '')));
    $to = strtoupper(trim((string) ($meta['to_airport'] ?? '')));
    if ($airline !== '' && $from !== '' && $to !== '') {
        return $airline . ' · ' . $from . '–' . $to;
    }
    if ($airline !== '') {
        return $airline;
    }
    return $fallback;
}

function tftc_vehicle_title(array $meta, string $fallback): string
{
    $category = trim((string) ($meta['category'] ?? ''));
    $model = trim((string) ($meta['model'] ?? ''));
    if ($category !== '' && $model !== '') {
        return $category . ' · ' . $model;
    }
    return $category !== '' ? $category : ($model !== '' ? $model : $fallback);
}

function tftc_flight_price(array $meta): string
{
    return trim((string) ($meta['price'] ?? ''));
}

function tftc_vehicle_price(array $meta): string
{
    $day = trim((string) ($meta['price_day'] ?? ''));
    $total = trim((string) ($meta['price_total'] ?? ''));
    if ($day !== '' && $total !== '') {
        return $day . '/day · ' . $total . ' total';
    }
    return $day !== '' ? $day . '/day' : $total;
}

function tftc_render_compare_fields(array $fields, string $prefix = '', array $values = []): void
{
    echo '<div class="field-row field-row-3">';
    foreach ($fields as $name => $field) {
        echo '<label><span>' . e($field[0]) . '</span>';
        echo '<input type="text" name="' . e($prefix . $name) . '" maxlength="80" placeholder="' . e($field[1]) . '" value="' . e((string) ($values[$name] ?? '')) . '">';
        echo '</label>';
    }
    echo '</div>';
}

function tftc_render_flight_card(array $meta): void
{
    $from = strtoupper(trim((string) ($meta['from_airport'] ?? '')));
    $to = strtoupper(trim((string) ($meta['to_airport'] ?? '')));
    $route = ($from !== '' && $to !== '') ? $from . '–' . $to : '';
    $times = trim(implode(' – ', array_filter([
        trim((string) ($meta['depart'] ?? '')),
        trim((string) ($meta['arrive'] ?? '')),
    ], static fn($v) => $v !== '')));
    $facts = array_filter([
        trim((string) ($meta['duration'] ?? '')),
        trim((string) ($meta['stops'] ?? '')),
        $route,
        trim((string) ($meta['bags'] ?? '')),
    ], static fn($v) => $v !== '');
    ?>
    <div class="compare-card compare-flight">
        <div class="compare-main">
            <p class="compare-kicker"><?= e(trim((string) ($meta['airline'] ?? 'Flight'))) ?></p>
            <?php if ($times !== ''): ?><p class="compare-times"><?= e($times) ?></p><?php endif; ?>
            <?php if ($facts !== []): ?><p class="compare-facts"><?= e(implode(' · ', $facts)) ?></p><?php endif; ?>
        </div>
        <div class="compare-price">
            <?php if (tftc_flight_price($meta) !== ''): ?><strong><?= e((string) $meta['price']) ?></strong><?php endif; ?>
            <?php if (trim((string) ($meta['fare_class'] ?? '')) !== ''): ?><span><?= e((string) $meta['fare_class']) ?></span><?php endif; ?>
        </div>
    </div>
    <?php
}

function tftc_render_vehicle_card(array $meta): void
{
    $specs = array_filter([
        trim((string) ($meta['seats'] ?? '')) !== '' ? trim((string) $meta['seats']) . ' seats' : '',
        trim((string) ($meta['transmission'] ?? '')),
        trim((string) ($meta['mileage'] ?? '')),
        trim((string) ($meta['pickup'] ?? '')),
    ], static fn($v) => $v !== '');
    $company = array_filter([
        trim((string) ($meta['company'] ?? '')),
        trim((string) ($meta['cancel'] ?? '')),
    ], static fn($v) => $v !== '');
    ?>
    <div class="compare-card compare-vehicle">
        <div class="compare-visual" aria-hidden="true"></div>
        <div class="compare-main">
            <p class="compare-kicker"><?= e(trim((string) ($meta['category'] ?? 'Vehicle'))) ?></p>
            <?php if (trim((string) ($meta['model'] ?? '')) !== ''): ?><p class="compare-times"><?= e((string) $meta['model']) ?></p><?php endif; ?>
            <?php if ($specs !== []): ?><p class="compare-facts"><?= e(implode(' · ', $specs)) ?></p><?php endif; ?>
            <?php if ($company !== []): ?><p class="compare-facts"><?= e(implode(' · ', $company)) ?></p><?php endif; ?>
        </div>
        <div class="compare-price">
            <?php if (trim((string) ($meta['price_day'] ?? '')) !== ''): ?><strong><?= e((string) $meta['price_day']) ?></strong><span>per day</span><?php endif; ?>
            <?php if (trim((string) ($meta['price_total'] ?? '')) !== ''): ?><span><?= e((string) $meta['price_total']) ?> total</span><?php endif; ?>
        </div>
    </div>
    <?php
}
