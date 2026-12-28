<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Public Tour Detail
 */

use App\Core\Csrf;

$escape = static function (mixed $value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$tour = isset($tour) && is_array($tour) ? $tour : null;

$tourDestinations = isset($tourDestinations) && is_array($tourDestinations)
    ? $tourDestinations
    : [];

$itineraryDays = isset($itineraryDays) && is_array($itineraryDays)
    ? $itineraryDays
    : [];

$prices = isset($prices) && is_array($prices) ? $prices : [];

$enquiryStatus = isset($enquiryStatus)
    ? (string) $enquiryStatus
    : '';

$csrfToken = Csrf::token();

$pageStylesheet = '/assets/css/tour-detail.css';

$formatAmount = static function (array $price): string {
    $amount = $price['amount'] ?? $price['starting_price'] ?? null;

    if (!is_numeric($amount)) {
        return 'Price on request';
    }

    $currency = strtoupper((string) (
        $price['currency'] ?? $price['price_currency'] ?? 'USD'
    ));

    $unit = (string) (
        $price['pricing_unit'] ?? 'per_package'
    );

    $units = [
        'per_person' => 'per person',
        'per_night' => 'per night',
        'per_package' => 'per package',
    ];

    return $currency . ' ' . number_format((float) $amount, 2)
        . ' / ' . ($units[$unit] ?? 'per package');
};

$renderList = static function (mixed $value) use ($escape): void {
    if (!is_string($value) || trim($value) === '') {
        echo '<p class="tour-detail-muted">Further information will be provided by the ETHIOPIA ÉLITE team.</p>';
        return;
    }

    $items = preg_split('/[\r\n]+/', $value) ?: [];

    if (count($items) === 1 && str_contains($value, ',')) {
        $items = explode(',', $value);
    }

    echo '<ul class="tour-detail-list">';

    foreach ($items as $item) {
        $item = trim($item, " \t\n\r\0\x0B-•");

        if ($item === '') {
            continue;
        }

        echo '<li><span aria-hidden="true">✓</span> '
            . $escape($item)
            . '</li>';
    }

    echo '</ul>';
};

?>

<section class="tour-detail-page">

    <?php if ($tour === null): ?>

        <div class="tour-detail-not-found">
            <span class="tour-detail-eyebrow">ETHIOPIA ÉLITE</span>
            <h1>This journey is currently unavailable.</h1>
            <p>
                This tour may have been removed or is no longer publicly
                available. Explore our other approved journeys.
            </p>
            <a href="/tours" class="tour-detail-button">
                Explore all tours →
            </a>
        </div>

    <?php else: ?>

        <?php
        $name = (string) ($tour['service_name'] ?? 'Ethiopian Journey');
        $description = trim((string) ($tour['description'] ?? ''));

        $destinationName = (string) (
            $tour['destination_name']
            ?? $tour['primary_destination_name']
            ?? 'Ethiopia'
        );

        $serviceType = (string) ($tour['service_type'] ?? 'tour');

        $typeLabel = $serviceType === 'package'
            ? 'Travel Package'
            : 'Guided Tour';

        $inclusions = $tour['inclusions'] ?? '';
        $exclusions = $tour['exclusions'] ?? '';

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

        $startingPrice = $tour['starting_price'] ?? null;
        $startingCurrency = $tour['price_currency'] ?? 'USD';
        $startingUnit = $tour['pricing_unit'] ?? 'per_package';

        $startingPriceText = is_numeric($startingPrice)
            ? $formatAmount([
                'amount' => $startingPrice,
                'currency' => $startingCurrency,
                'pricing_unit' => $startingUnit,
            ])
            : 'Price on request';
        ?>

        <header class="tour-detail-hero">

            <?php if ($imageIsSafe): ?>
                <img
                    class="tour-detail-hero-image"
                    src="<?= $escape(
                        str_starts_with($image, '/')
                            ? $image
                            : '/' . $image
                    ) ?>"
                    alt="<?= $escape($name) ?>"
                >
            <?php endif; ?>

            <div class="tour-detail-hero-overlay"></div>

            <div class="tour-detail-hero-content">

                <a href="/tours" class="tour-detail-back">
                    ← Back to Tours & Packages
                </a>

                <span class="tour-detail-eyebrow">
                    <?= $escape($typeLabel) ?>
                    <span>·</span>
                    <?= $escape($destinationName) ?>
                </span>

                <h1><?= $escape($name) ?></h1>

                <p>
                    Discover an extraordinary journey through Ethiopia.
                </p>

                <a href="#tour-enquiry" class="tour-detail-button">
                    Enquire About This Tour →
                </a>

            </div>

            <div class="tour-detail-hero-bottom">
                <span>ETHIOPIA ÉLITE</span>
                <span>LAND OF ORIGINS</span>
            </div>

        </header>

        <div class="tour-detail-main">

            <main class="tour-detail-content">

                <section class="tour-detail-overview">

                    <span class="tour-detail-eyebrow">
                        THE JOURNEY
                    </span>

                    <h2>Discover the experience.</h2>

                    <?php if ($description !== ''): ?>
                        <div class="tour-detail-description">
                            <?= nl2br($escape($description)) ?>
                        </div>
                    <?php else: ?>
                        <p class="tour-detail-muted">
                            More information about this journey will be
                            provided by the ETHIOPIA ÉLITE team.
                        </p>
                    <?php endif; ?>

                </section>

                <?php if ($tourDestinations !== []): ?>

                    <section class="tour-detail-section">

                        <span class="tour-detail-eyebrow">
                            PLACES YOU WILL DISCOVER
                        </span>

                        <h2>Destinations along the way</h2>

                        <div class="tour-destinations-list">

                            <?php foreach ($tourDestinations as $index => $destination): ?>

                                <?php
                                if (!is_array($destination)) {
                                    continue;
                                }

                                $destinationTitle = (string) (
                                    $destination['destination_name']
                                    ?? $destination['name']
                                    ?? $destination['title']
                                    ?? 'Destination'
                                );

                                $destinationDescription = (string) (
                                    $destination['description'] ?? ''
                                );
                                ?>

                                <article class="tour-destination-item">

                                    <span class="tour-destination-number">
                                        <?= str_pad(
                                            (string) ($index + 1),
                                            2,
                                            '0',
                                            STR_PAD_LEFT
                                        ) ?>
                                    </span>

                                    <div>
                                        <h3>
                                            <?= $escape($destinationTitle) ?>
                                        </h3>

                                        <?php if ($destinationDescription !== ''): ?>
                                            <p>
                                                <?= $escape($destinationDescription) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    </section>

                <?php endif; ?>

                <section class="tour-detail-section">

                    <span class="tour-detail-eyebrow">
                        YOUR TRAVEL PLAN
                    </span>

                    <h2>Day-by-day itinerary</h2>

                    <?php if ($itineraryDays !== []): ?>

                        <div class="tour-itinerary">

                            <?php foreach ($itineraryDays as $day): ?>

                                <?php
                                if (!is_array($day)) {
                                    continue;
                                }

                                $dayNumber = (int) (
                                    $day['day_number'] ?? 0
                                );

                                $dayTitle = (string) (
                                    $day['title']
                                    ?? $day['day_title']
                                    ?? 'Daily itinerary'
                                );

                                $dayDescription = (string) (
                                    $day['description'] ?? ''
                                );

                                $dayLocation = (string) (
                                    $day['location'] ?? ''
                                );
                                ?>

                                <article class="tour-itinerary-day">

                                    <div class="tour-itinerary-number">
                                        <span>DAY</span>
                                        <strong><?= $dayNumber > 0
                                            ? $dayNumber
                                            : '—' ?></strong>
                                    </div>

                                    <div class="tour-itinerary-information">

                                        <h3><?= $escape($dayTitle) ?></h3>

                                        <?php if ($dayLocation !== ''): ?>
                                            <span class="tour-itinerary-location">
                                                ⌖ <?= $escape($dayLocation) ?>
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($dayDescription !== ''): ?>
                                            <p>
                                                <?= nl2br($escape($dayDescription)) ?>
                                            </p>
                                        <?php else: ?>
                                            <p class="tour-detail-muted">
                                                Further itinerary details
                                                will be provided by our team.
                                            </p>
                                        <?php endif; ?>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="tour-detail-information-box">
                            <p>
                                The detailed itinerary will be provided
                                by the ETHIOPIA ÉLITE team when you enquire.
                            </p>
                        </div>

                    <?php endif; ?>

                </section>

                <section class="tour-detail-section">

                    <span class="tour-detail-eyebrow">
                        WHAT IS INCLUDED?
                    </span>

                    <h2>Inclusions & exclusions</h2>

                    <div class="tour-inclusion-grid">

                        <article class="tour-inclusion-card">
                            <h3>
                                <span>✓</span> Included
                            </h3>

                            <?php $renderList($inclusions); ?>
                        </article>

                        <article class="tour-inclusion-card tour-exclusion-card">
                            <h3>
                                <span>−</span> Not included
                            </h3>

                            <?php $renderList($exclusions); ?>
                        </article>

                    </div>

                </section>

                <section class="tour-detail-section tour-detail-pricing">

                    <span class="tour-detail-eyebrow">
                        TRANSPARENT PRICING
                    </span>

                    <h2>Available prices</h2>

                    <?php if ($prices !== []): ?>

                        <div class="tour-prices-list">

                            <?php foreach ($prices as $price): ?>

                                <?php if (!is_array($price)) continue; ?>

                                <article class="tour-price-row">
                                    <div>
                                        <span>Travel price</span>
                                        <strong>
                                            <?= $escape($formatAmount($price)) ?>
                                        </strong>
                                    </div>

                                    <?php if (!empty($price['minimum_quantity'])): ?>
                                        <span class="tour-price-minimum">
                                            Minimum:
                                            <?= (int) $price['minimum_quantity'] ?>
                                        </span>
                                    <?php endif; ?>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="tour-detail-information-box">
                            <p>
                                Contact ETHIOPIA ÉLITE for current pricing
                                and availability.
                            </p>
                        </div>

                    <?php endif; ?>

                </section>

                <section class="tour-detail-partner">

                    <span class="tour-detail-eyebrow">
                        THE ETHIOPIA ÉLITE EXPERIENCE
                    </span>

                    <h2>Your journey, thoughtfully arranged.</h2>

                    <p>
                        Discover Ethiopia with a travel experience designed
                        around its extraordinary destinations, culture,
                        landscapes and hospitality. Our team is here to help
                        you explore the details and plan your journey.
                    </p>

                    <span class="tour-partner-verification">
                        ✓ ETHIOPIA ÉLITE curated journey
                    </span>

                </section>

            </main>

            <aside class="tour-detail-sidebar">

                <div class="tour-booking-card">

                    <span class="tour-detail-eyebrow">
                        PLAN YOUR JOURNEY
                    </span>

                    <h3>Make this journey yours.</h3>

                    <div class="tour-sidebar-price">
                        <span>Starting from</span>
                        <strong><?= $escape($startingPriceText) ?></strong>
                    </div>

                    <div class="tour-sidebar-information">
                        <div>
                            <span>Journey</span>
                            <strong><?= $escape($typeLabel) ?></strong>
                        </div>

                        <div>
                            <span>Primary destination</span>
                            <strong><?= $escape($destinationName) ?></strong>
                        </div>

                        <div>
                            <span>Travel planning</span>
                            <strong>ETHIOPIA ÉLITE</strong>
                        </div>
                    </div>

                    <a
                        href="#tour-enquiry"
                        class="tour-detail-enquiry-button"
                    >
                        Enquire About This Tour →
                    </a>

                    <p class="tour-sidebar-note">
                        No payment required to submit an enquiry.
                    </p>

                </div>

            </aside>

        </div>

        <section class="tour-enquiry-introduction" id="tour-enquiry">

            <span class="tour-detail-eyebrow">
                YOUR ETHIOPIAN JOURNEY STARTS HERE
            </span>

            <h2>Interested in this journey?</h2>

            <p>
                Tell us about your travel plans. The ETHIOPIA ÉLITE team
                will receive your enquiry and follow up to discuss
                availability and arrangements.
            </p>

            <?php if ($enquiryStatus === 'success'): ?>

                <div class="tour-enquiry-message tour-enquiry-success" role="status">
                    <strong>Enquiry submitted successfully!</strong>
                    <p>
                        Thank you for your interest. Your enquiry has been
                        received by ETHIOPIA ÉLITE.
                    </p>
                </div>

            <?php elseif ($enquiryStatus === 'invalid'): ?>

                <div class="tour-enquiry-message tour-enquiry-error" role="alert">
                    <strong>We couldn't submit your enquiry.</strong>
                    <p>
                        Please check your information and try submitting again.
                    </p>
                </div>

            <?php elseif ($enquiryStatus === 'error'): ?>

                <div class="tour-enquiry-message tour-enquiry-error" role="alert">
                    <strong>Something went wrong.</strong>
                    <p>
                        Your enquiry could not be saved. Please try again later.
                    </p>
                </div>

            <?php endif; ?>

            <form
                class="tour-enquiry-form"
                action="/tours/enquiry"
                method="POST"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >

                <input
                    type="hidden"
                    name="service_id"
                    value="<?= (int) $tour['id'] ?>"
                >

                <div class="tour-enquiry-form-heading">
                    <span class="tour-detail-eyebrow">BOOKING ENQUIRY</span>
                    <h3>Tell us about your journey</h3>
                    <p>
                        Submitting this form is free and does not confirm
                        a booking or require payment.
                    </p>
                </div>

                <div class="tour-enquiry-fields">

                    <div class="tour-enquiry-field">
                        <label for="tour-full-name">Full name *</label>
                        <input
                            type="text"
                            id="tour-full-name"
                            name="full_name"
                            maxlength="180"
                            autocomplete="name"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="tour-enquiry-field">
                        <label for="tour-email">Email address *</label>
                        <input
                            type="email"
                            id="tour-email"
                            name="email"
                            maxlength="190"
                            autocomplete="email"
                            placeholder="you@example.com"
                            required
                        >
                    </div>

                    <div class="tour-enquiry-field">
                        <label for="tour-phone">Phone number</label>
                        <input
                            type="tel"
                            id="tour-phone"
                            name="phone"
                            maxlength="40"
                            autocomplete="tel"
                            placeholder="+251 ..."
                        >
                    </div>

                    <div class="tour-enquiry-field">
                        <label for="tour-travellers">Number of travellers *</label>
                        <input
                            type="number"
                            id="tour-travellers"
                            name="traveller_count"
                            min="1"
                            max="1000"
                            value="1"
                            required
                        >
                    </div>

                    <div class="tour-enquiry-field">
                        <label for="tour-start-date">Preferred start date</label>
                        <input
                            type="date"
                            id="tour-start-date"
                            name="preferred_start_date"
                        >
                    </div>

                    <div class="tour-enquiry-field">
                        <label for="tour-end-date">Preferred end date</label>
                        <input
                            type="date"
                            id="tour-end-date"
                            name="preferred_end_date"
                        >
                    </div>

                    <div class="tour-enquiry-field tour-enquiry-field-full">
                        <label for="tour-message">Additional requests or questions</label>
                        <textarea
                            id="tour-message"
                            name="message"
                            rows="5"
                            placeholder="Tell us about your interests, travel preferences or any questions..."
                        ></textarea>
                    </div>

                </div>

                <button
                    type="submit"
                    class="tour-detail-enquiry-button tour-enquiry-submit"
                >
                    Submit Tour Enquiry →
                </button>

                <p class="tour-sidebar-note">
                    Your information will be used to respond to this tour enquiry.
                    No online payment is required.
                </p>

            </form>

            <div class="tour-enquiry-contact">
                <span>
                    Email:
                    <a href="mailto:wabijabesa127@gmail.com">
                        wabijabesa127@gmail.com
                    </a>
                </span>

                <span>
                    Phone:
                    <a href="tel:+251942501020">
                        +251 942 501 020
                    </a>
                </span>
            </div>

        </section>

    <?php endif; ?>

</section>
