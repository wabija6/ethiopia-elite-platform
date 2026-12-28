<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Public Tours & Packages
 */

$escape = static function (mixed $value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$tours = isset($tours) && is_array($tours) ? $tours : [];
$destinations = isset($destinations) && is_array($destinations)
    ? $destinations
    : [];

$search = isset($search) && is_string($search) ? $search : '';

$formatPrice = static function (array $tour): string {
    $amount = $tour['starting_price'] ?? null;

    if (!is_numeric($amount)) {
        return 'Price on request';
    }

    $currency = strtoupper((string) ($tour['price_currency'] ?? 'USD'));
    $unit = (string) ($tour['pricing_unit'] ?? 'per_package');

    $unitLabels = [
        'per_person' => 'per person',
        'per_night' => 'per night',
        'per_package' => 'per package',
    ];

    return $currency . ' ' . number_format((float) $amount, 2)
        . ' / ' . ($unitLabels[$unit] ?? 'package');
};

$destinationName = static function (array $tour): string {
    return (string) (
        $tour['destination_name']
        ?? $tour['primary_destination_name']
        ?? $tour['destination']
        ?? 'Ethiopia'
    );
};

$partnerName = static function (array $tour): string {
    return (string) (
        $tour['partner_name']
        ?? $tour['business_name']
        ?? 'Verified local partner'
    );
};

?>

<section class="tours-page">

    <header class="tours-hero">
        <div class="tours-hero-overlay"></div>

        <div class="tours-hero-content">
            <span class="tours-eyebrow">
                DISCOVER ETHIOPIA WITH CONFIDENCE
            </span>

            <h1>
                Journeys Worth<br>
                <em>Remembering.</em>
            </h1>

            <p>
                Explore thoughtfully curated tours and travel packages
                created by local experts. Discover extraordinary places,
                meaningful experiences and the beauty of Ethiopia.
            </p>

            <a href="#available-tours" class="tours-hero-button">
                Explore Tours
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="tours-hero-caption">
            <span>ETHIOPIA</span>
            <span>LAND OF ORIGINS</span>
        </div>
    </header>

    <section class="tours-introduction">
        <div class="tours-section-heading">
            <span class="tours-eyebrow">TRAVEL, BEAUTIFULLY ARRANGED</span>

            <h2>
                More than a destination.<br>
                <em>A complete journey.</em>
            </h2>
        </div>

        <p>
            From cultural discoveries and mountain adventures to
            unforgettable multi-day journeys, find a trip that brings
            Ethiopia closer to you.
        </p>
    </section>

    <section class="tours-listing" id="available-tours">

        <div class="tours-listing-heading">
            <div>
                <span class="tours-eyebrow">FIND YOUR NEXT JOURNEY</span>
                <h2>Explore Tours & Packages</h2>
                <p>
                    Discover trips offered by approved travel partners.
                </p>
            </div>

            <span class="tours-result-count">
                <?= count($tours) ?>
                <?= count($tours) === 1 ? 'journey' : 'journeys' ?>
            </span>
        </div>

        <form
            class="tours-search-form"
            action="/tours"
            method="GET"
            role="search"
        >
            <label class="tours-search-field">
                <span class="tours-search-icon" aria-hidden="true">⌕</span>

                <input
                    type="search"
                    name="search"
                    value="<?= $escape($search) ?>"
                    placeholder="Search tours, destinations or experiences..."
                    aria-label="Search tours and destinations"
                >
            </label>

            <button type="submit" class="tours-search-button">
                Search Journeys
            </button>
        </form>

        <?php if ($tours === []): ?>

            <div class="tours-empty-state">
                <span class="tours-empty-icon" aria-hidden="true">✧</span>

                <h3>
                    <?= $search !== ''
                        ? 'No matching journeys found'
                        : 'New journeys are on their way' ?>
                </h3>

                <p>
                    <?= $search !== ''
                        ? 'Try another search term to discover available tours and packages.'
                        : 'Our travel partners are preparing exceptional journeys across Ethiopia. Please check back soon.' ?>
                </p>

                <?php if ($search !== ''): ?>
                    <a href="/tours" class="tours-reset-link">
                        View all tours →
                    </a>
                <?php endif; ?>
            </div>

        <?php else: ?>

            <div class="tours-grid">

                <?php foreach ($tours as $tour): ?>

                    <?php
                    if (!is_array($tour)) {
                        continue;
                    }

                    $serviceId = (int) ($tour['id'] ?? 0);

                    if ($serviceId <= 0) {
                        continue;
                    }

                    $serviceName = (string) (
                        $tour['service_name'] ?? 'Ethiopian Journey'
                    );

                    $description = trim((string) (
                        $tour['description'] ?? ''
                    ));

                    $destination = $destinationName($tour);
                    $partner = $partnerName($tour);

                    $serviceType = (string) (
                        $tour['service_type'] ?? 'tour'
                    );

                    $typeLabel = $serviceType === 'package'
                        ? 'Travel Package'
                        : 'Guided Tour';

                    $image = trim((string) (
                        $tour['cover_image']
                        ?? $tour['featured_image']
                        ?? $tour['image']
                        ?? $tour['image_path']
                        ?? ''
                    ));

                    $imageIsSafe = $image !== ''
                        && preg_match('~^/?[a-zA-Z0-9/_\-.%]+$~', $image) === 1
                        && !str_contains($image, '..');

                    $detailUrl = '/tours/show?id=' . $serviceId;
                    ?>

                    <article class="tour-card">

                        <a
                            class="tour-card-image"
                            href="<?= $escape($detailUrl) ?>"
                            aria-label="Explore <?= $escape($serviceName) ?>"
                        >
                            <?php if ($imageIsSafe): ?>
                                <img
                                    src="<?= $escape(
                                        str_starts_with($image, '/')
                                            ? $image
                                            : '/' . $image
                                    ) ?>"
                                    alt="<?= $escape($serviceName) ?>"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <div class="tour-image-placeholder">
                                    <span>ETHIOPIA ÉLITE</span>
                                    <strong><?= $escape($destination) ?></strong>
                                </div>
                            <?php endif; ?>

                            <span class="tour-type-label">
                                <?= $escape($typeLabel) ?>
                            </span>
                        </a>

                        <div class="tour-card-content">

                            <div class="tour-card-location">
                                <span aria-hidden="true">⌖</span>
                                <?= $escape($destination) ?>
                            </div>

                            <h3>
                                <a href="<?= $escape($detailUrl) ?>">
                                    <?= $escape($serviceName) ?>
                                </a>
                            </h3>

                            <p class="tour-card-description">
                                <?= $escape(
                                    $description !== ''
                                        ? mb_strimwidth($description, 0, 145, '...')
                                        : 'Discover this journey through Ethiopia with a trusted local travel partner.'
                                ) ?>
                            </p>

                            <div class="tour-card-partner">
                                <span class="tour-partner-icon" aria-hidden="true">✧</span>
                                <span>
                                    Offered by
                                    <strong><?= $escape($partner) ?></strong>
                                </span>
                            </div>

                            <div class="tour-card-footer">
                                <div class="tour-price">
                                    <span>Starting from</span>
                                    <strong><?= $escape($formatPrice($tour)) ?></strong>
                                </div>

                                <a
                                    href="<?= $escape($detailUrl) ?>"
                                    class="tour-card-link"
                                    aria-label="View <?= $escape($serviceName) ?>"
                                >
                                    <span aria-hidden="true">→</span>
                                </a>
                            </div>

                        </div>
                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

    <section class="tours-partner-banner">
        <div>
            <span class="tours-eyebrow">ARE YOU A TRAVEL PROFESSIONAL?</span>
            <h2>Share your journeys with the world.</h2>
            <p>
                Bring your tours and travel packages to a wider audience
                through ETHIOPIA ÉLITE.
            </p>
        </div>

        <a href="/partner/register" class="tours-partner-button">
            Become a Partner <span aria-hidden="true">→</span>
        </a>
    </section>

</section>
