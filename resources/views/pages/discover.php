<?php
declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Discover Ethiopia Page
 */

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$destinationEmojis = [
    '🏛️', '⛰️', '🏞️', '🏰', '🌋', '🦁',
    '🌊', '🏜️', '⛪', '🌿', '🦅', '💧',
    '🌄', '🛕', '🐪', '🌺', '🏕️', '🌍',
];

$destinationIndex = 0;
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

            <a href="#featured-destinations" class="discover-hero-button">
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
                <strong><?= count($destinations) ?></strong>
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

                    $emoji = $destinationEmojis[
                        $destinationIndex % count($destinationEmojis)
                    ];

                    $destinationIndex++;
                ?>

                <article class="discover-destination-card">

                    <a
                        href="/discover/<?= rawurlencode((string) $slug) ?>"
                        class="discover-destination-image-link"
                        aria-label="Explore <?= $escape($name) ?>"
                    >

                        <img
                            class="discover-destination-image"
                            src="/assets/images/<?= $escape($image) ?>"
                            alt="<?= $escape($name) ?>"
                            loading="lazy"
                        >

                        <span
                            class="discover-card-number"
                            aria-hidden="true"
                        ><?= $emoji ?></span>

                        <span class="discover-card-arrow" aria-hidden="true">
                            ↗
                        </span>

                    </a>

                    <div class="discover-destination-details">

                        <span class="discover-destination-category">
                            <?= $escape($category) ?>
                        </span>

                        <h3><?= $escape($name) ?></h3>

                        <p><?= $escape($description) ?></p>

                        <a
                            href="/discover/<?= rawurlencode((string) $slug) ?>"
                            class="discover-card-link"
                        >
                            DISCOVER MORE
                            <span aria-hidden="true">→</span>
                        </a>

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

            <a href="/plan-your-visit" class="discover-closing-button">
                PLAN YOUR VISIT
                <span aria-hidden="true">→</span>
            </a>

        </div>

    </section>

</section>
