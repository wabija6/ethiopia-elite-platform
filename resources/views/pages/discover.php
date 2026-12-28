<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Discover Ethiopia Page
 */

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$destinationIndex = 0;

$currencySymbols = [
    'USD' => '$',
    'EUR' => '€',
    'GBP' => '£',
    'ETB' => 'ETB ',
];

?>

<section class="discover-page">

    <!-- DISCOVER HERO -->
    <section class="discover-hero">

        <video
            class="discover-hero-video"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            poster="/assets/images/lalibela.png"
            aria-label="Discover the extraordinary landscapes and beauty of Ethiopia"
        >
            <source
                src="/assets/videos/ethiopia_vedio.mp4"
                type="video/mp4"
            >
            Your browser does not support HTML5 video.
        </video>

        <div class="discover-hero-overlay"></div>

        <div class="discover-hero-content">

            <span class="discover-eyebrow">
                THE LAND OF ORIGINS
            </span>

            <h1>
                Discover the Extraordinary
            </h1>

            <p>
                From ancient civilizations and sacred landmarks
                to breathtaking landscapes and vibrant cultures,
                discover the many wonders of Ethiopia.
            </p>

            <a
                href="#featured-destinations"
                class="discover-hero-button"
            >
                EXPLORE DESTINATIONS
                <span aria-hidden="true">→</span>
            </a>

        </div>

        <div class="discover-hero-caption">
            <span>01 / ETHIOPIA</span>
            <span>Discover. Experience. Explore.</span>
        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="discover-introduction">

        <div class="discover-section-label">
            <span></span>
            A COUNTRY OF EXTRAORDINARY DISCOVERIES
        </div>

        <div class="discover-introduction-grid">

            <h2>
                One destination.
                <span>A thousand stories.</span>
            </h2>

            <div class="discover-introduction-text">

                <p>
                    Ethiopia invites you to experience a remarkable
                    world of history, natural beauty, cultural
                    richness and unforgettable adventures.
                </p>

                <p>
                    Explore extraordinary places, discover
                    fascinating traditions and find the experiences
                    that make every journey unique.
                </p>

            </div>

        </div>

    </section>


    <!-- DESTINATIONS -->
    <section
        class="discover-destinations"
        id="featured-destinations"
    >

        <div class="discover-section-heading">

            <div>

                <div class="discover-section-label">
                    <span></span>
                    EXPLORE ETHIOPIA
                </div>

                <h2>Destinations to Discover</h2>

                <p>
                    Explore remarkable places across Ethiopia,
                    each with its own character and story.
                </p>

            </div>

            <div class="discover-destination-count">

                <strong>
                    <?= count($destinations) ?>
                </strong>

                <span>DESTINATIONS</span>

            </div>

        </div>


        <div class="discover-destination-grid">

            <?php foreach ($destinations as $slug => $destination): ?>

                <?php

                    $name = (string) ($destination['name'] ?? '');
                    $category = (string) ($destination['category'] ?? '');
                    $description = (string) ($destination['description'] ?? '');
                    $image = (string) ($destination['image'] ?? '');

                    $destinationIndex++;

                    $destinationNumber = str_pad(
                        (string) $destinationIndex,
                        2,
                        '0',
                        STR_PAD_LEFT
                    );

                    /*
                     * PUBLIC RATINGS
                     *
                     * Display only approved review information
                     * supplied by the destination repository.
                     */

                    $ratingAverage = is_numeric(
                        $destination['rating_average'] ?? null
                    )
                        ? (float) $destination['rating_average']
                        : 0.0;

                    $reviewCount = is_numeric(
                        $destination['review_count'] ?? null
                    )
                        ? max(0, (int) $destination['review_count'])
                        : 0;

                    $hasRating = $ratingAverage > 0 && $reviewCount > 0;

                    /*
                     * PUBLISHED STARTING PRICE
                     *
                     * Do not display estimated or invented prices.
                     */

                    $startingPrice = is_numeric(
                        $destination['starting_price'] ?? null
                    )
                        ? (float) $destination['starting_price']
                        : 0.0;

                    $currency = strtoupper(
                        (string) ($destination['currency'] ?? 'USD')
                    );

                    $priceUnit = trim(
                        (string) ($destination['price_unit'] ?? '')
                    );

                    $currencySymbol = $currencySymbols[$currency]
                        ?? $currency . ' ';

                    $hasPrice = $startingPrice > 0;

                    $destinationUrl = '/discover/' . rawurlencode(
                        (string) $slug
                    );

                ?>


                <article class="discover-destination-card">

                    <!-- DESTINATION IMAGE -->
                    <a
                        href="<?= $escape($destinationUrl) ?>"
                        class="discover-destination-image-link"
                        aria-label="Explore <?= $escape($name) ?>"
                    >

                        <img
                            class="discover-destination-image"
                            src="<?= $escape(\App\Helpers\ImageUrl::resolve((string) $image)) ?>"
                            alt="<?= $escape($name) ?>"
                            loading="lazy"
                        >

                        <span
                            class="discover-card-number"
                            aria-hidden="true"
                        >
                            <?= $destinationNumber ?>
                        </span>

                        <span
                            class="discover-card-arrow"
                            aria-hidden="true"
                        >
                            ↗
                        </span>

                    </a>


                    <!-- RATING AND PRICE -->
                    <div class="discover-card-meta">

                        <div class="discover-card-rating">

                            <?php if ($hasRating): ?>

                                <span
                                    class="discover-rating-star"
                                    aria-hidden="true"
                                >★</span>

                                <strong>
                                    <?= number_format($ratingAverage, 1) ?>
                                </strong>

                                <span class="discover-rating-count">
                                    (<?= number_format($reviewCount) ?>
                                    <?= $reviewCount === 1
                                        ? 'review'
                                        : 'reviews' ?>)
                                </span>

                            <?php else: ?>

                                <span class="discover-rating-unavailable">
                                    Not yet rated
                                </span>

                            <?php endif; ?>

                        </div>


                        <div class="discover-card-price">

                            <?php if ($hasPrice): ?>

                                <span class="discover-price-label">
                                    From
                                </span>

                                <strong>
                                    <?= $escape($currencySymbol) ?><?= number_format($startingPrice, 2) ?>
                                </strong>

                                <?php if ($priceUnit !== ''): ?>

                                    <span class="discover-price-unit">
                                        / <?= $escape($priceUnit) ?>
                                    </span>

                                <?php endif; ?>

                            <?php else: ?>

                                <span class="discover-price-on-request">
                                    Price on request
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- DESTINATION INFORMATION -->
                    <div class="discover-destination-details">

                        <span class="discover-destination-category">

                            <img
                                src="/assets/images/icons/map-pin.svg"
                                alt=""
                                class="discover-category-icon"
                                aria-hidden="true"
                            >

                            <?= $escape($category) ?>

                        </span>


                        <h3>
                            <?= $escape($name) ?>
                        </h3>


                        <p>
                            <?= $escape($description) ?>
                        </p>


                        <!-- DESTINATION ACTIONS -->
                        <div class="discover-card-actions">

                            <a
                                href="<?= $escape($destinationUrl) ?>"
                                class="discover-card-link"
                            >
                                DISCOVER MORE
                                <span aria-hidden="true">↗</span>
                            </a>


                            <a
                                href="<?= $escape($destinationUrl) ?>#destination-booking"
                                class="discover-book-button"
                            >
                                BOOK NOW
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- CLOSING FEATURE -->
    <section class="discover-closing">

        <div class="discover-closing-content">

            <span class="discover-eyebrow">
                YOUR ETHIOPIAN JOURNEY STARTS HERE
            </span>

            <h2>
                There is more to Ethiopia than you imagine.
            </h2>

            <p>
                Discover its places, embrace its culture and
                experience the extraordinary.
            </p>

            <a
                href="/plan-your-visit"
                class="discover-closing-button"
            >
                PLAN YOUR VISIT
                <span aria-hidden="true">→</span>
            </a>

        </div>

    </section>

</section>
