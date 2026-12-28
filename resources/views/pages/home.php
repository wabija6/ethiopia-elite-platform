<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * Homepage — Cinematic Editorial Experience
 */

$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

/*
|--------------------------------------------------------------------------
| Destination data
|--------------------------------------------------------------------------
*/

$destinationItems = isset($destinations) && is_array($destinations)
    ? $destinations
    : [];

$getDestinationName = static function (array $destination): string {
    return (string) (
        $destination['name']
        ?? $destination['title']
        ?? 'Discover Ethiopia'
    );
};

$getDestinationLocation = static function (array $destination): string {
    return (string) (
        $destination['region']
        ?? $destination['location']
        ?? $destination['category']
        ?? 'Ethiopia'
    );
};

$getDestinationSlug = static function ($key, array $destination): string {
    return (string) (
        $destination['slug']
        ?? (is_string($key) ? $key : '')
    );
};

$getDestinationDescription = static function (array $destination): string {
    return (string) (
        $destination['description']
        ?? $destination['short_description']
        ?? $destination['summary']
        ?? 'Discover the remarkable landscapes, culture and heritage of Ethiopia.'
    );
};

$getDestinationImage = static function (array $destination): string {
    $image = trim((string) ($destination['image'] ?? ''));

    if ($image === '') {
        return '/assets/images/hero-ethiopia.jpg';
    }

    // Preserve an existing absolute URL if the project uses one.
    if (preg_match('~^https?://~i', $image)) {
        return $image;
    }

    // Keep local destination images inside the public images directory.
    $image = basename(str_replace('\\', '/', $image));

    return '/assets/images/' . rawurlencode($image);
};

/*
|--------------------------------------------------------------------------
| Prepare featured destinations and slideshow
|--------------------------------------------------------------------------
*/

$destinationEntries = [];

foreach ($destinationItems as $key => $destination) {
    if (!is_array($destination)) {
        continue;
    }

    $slug = $getDestinationSlug($key, $destination);

    if ($slug === '') {
        continue;
    }

    $destinationEntries[] = [
        'slug' => $slug,
        'name' => $getDestinationName($destination),
        'location' => $getDestinationLocation($destination),
        'description' => $getDestinationDescription($destination),
        'image' => $getDestinationImage($destination),
        'category' => (string) ($destination['category'] ?? 'Destination'),
    ];
}

$slideshowDestinations = array_slice($destinationEntries, 0, 15);
$featuredDestinations = array_slice($destinationEntries, 0, 6);

if ($slideshowDestinations === []) {
    $slideshowDestinations[] = [
        'slug' => '',
        'name' => 'Discover Ethiopia',
        'location' => 'The Land of Origins',
        'description' => 'A land of extraordinary landscapes, ancient civilizations and unforgettable experiences.',
        'image' => '/assets/images/hero-ethiopia.jpg',
        'category' => 'Explore Ethiopia',
    ];
}

/*
|--------------------------------------------------------------------------
| Homepage asset configuration
|--------------------------------------------------------------------------
*/

$pageStylesheet = '/assets/css/home.css';
$pageScript = '/assets/js/home.js';

?>

<div class="elite-home">

    <!-- =====================================================
         HERO — CINEMATIC DESTINATION EXPERIENCE
    ====================================================== -->

    <section class="elite-home-hero" id="elite-home-hero" aria-label="Discover Ethiopia">

        <div class="elite-home-slideshow" id="elite-home-slideshow">

            <?php foreach ($slideshowDestinations as $index => $destination): ?>
                <div
                    class="elite-home-slide <?= $index === 0 ? 'is-active' : '' ?>"
                    data-home-slide
                    data-slide-index="<?= (int) $index ?>"
                    aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"
                >
                    <img
                        src="<?= $escape($destination['image']) ?>"
                        alt=""
                        <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                        decoding="async"
                    >
                </div>
            <?php endforeach; ?>

        </div>

        <div class="elite-home-hero-shade"></div>

        <div class="elite-home-hero-inner">

            <div class="elite-home-hero-copy">

                <span class="elite-home-eyebrow">
                    <?= $escape($slideshowDestinations[0]['location']) ?>
                    <span class="elite-home-hero-eyebrow-dot">·</span>
                    The Land of Origins
                </span>

                <h1>
                    Discover<br>
                    <em>the extraordinary.</em>
                </h1>

                <p>
                    Beyond the familiar lies a world of ancient wonders,
                    breathtaking landscapes and living traditions.
                    Your Ethiopian story begins here.
                </p>

                <div class="elite-home-hero-actions">

                    <a href="/discover" class="elite-home-button elite-home-button-primary">
                        Explore destinations
                        <span aria-hidden="true">↗</span>
                    </a>

                    <a href="/experiences" class="elite-home-button elite-home-button-outline">
                        Discover experiences
                    </a>

                </div>

            </div>

            <aside class="elite-home-hero-side">
                <p>
                    A thousand stories.
                    One extraordinary destination.
                </p>

                <span>Experience Ethiopia</span>
            </aside>

        </div>

        <div class="elite-home-hero-footer">

            <p>
                ETHIOPIA ÉLITE
                <span aria-hidden="true">·</span>
                Explore beyond
            </p>

            <div class="elite-home-slide-counter">

                <span id="elite-home-slide-current">01</span>

                <span class="elite-home-slide-counter-line"></span>

                <span id="elite-home-slide-total">
                    <?= str_pad((string) count($slideshowDestinations), 2, '0', STR_PAD_LEFT) ?>
                </span>

            </div>

            <span id="elite-home-slide-location">
                <?= $escape($slideshowDestinations[0]['name']) ?>
            </span>

        </div>

        <!-- Destination selectors are generated from published destinations. -->
        <div class="elite-home-slide-selectors" id="elite-home-slide-selectors" aria-label="Choose a destination">

            <?php foreach ($slideshowDestinations as $index => $destination): ?>
                <button
                    type="button"
                    class="elite-home-slide-selector <?= $index === 0 ? 'is-active' : '' ?>"
                    data-home-slide-select="<?= (int) $index ?>"
                    aria-label="Show <?= $escape($destination['name']) ?>"
                    aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                ></button>
            <?php endforeach; ?>

        </div>

    </section>


    <!-- =====================================================
         EDITORIAL INTRODUCTION
    ====================================================== -->

    <section class="elite-home-intro">

        <div class="elite-home-container elite-home-intro-inner">

            <div class="elite-home-intro-heading">

                <span class="elite-home-eyebrow">
                    More than a destination
                </span>

                <h2>
                    A world waiting<br>
                    to be <em>discovered.</em>
                </h2>

            </div>

            <div class="elite-home-intro-content">

                <p>
                    Ethiopia is a country of remarkable contrasts.
                    From dramatic highlands and ancient rock-hewn
                    architecture to vibrant cities and extraordinary
                    cultural traditions, every journey reveals
                    something unexpected.
                </p>

                <p>
                    ETHIOPIA ÉLITE brings together the places,
                    experiences and exceptional stays that make
                    discovering Ethiopia truly unforgettable.
                </p>

                <a href="/about" class="elite-home-editorial-link">
                    The story of Ethiopia Élite
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </div>

    </section>


    <!-- =====================================================
         DESTINATION COLLECTION
    ====================================================== -->

    <section class="elite-home-destinations">

        <div class="elite-home-container">

            <div class="elite-home-section-heading">

                <div>
                    <span class="elite-home-eyebrow">
                        Places worth discovering
                    </span>

                    <h2>
                        Explore the<br>
                        <em>extraordinary.</em>
                    </h2>
                </div>

                <p>
                    From timeless heritage to extraordinary natural
                    wonders, discover destinations that tell the
                    many stories of Ethiopia.
                </p>

            </div>


            <?php if ($featuredDestinations !== []): ?>

                <div class="elite-home-destination-grid">

                    <?php foreach ($featuredDestinations as $index => $destination): ?>

                        <a
                            class="elite-home-destination-card"
                            href="/discover/<?= rawurlencode($destination['slug']) ?>"
                        >

                            <div class="elite-home-destination-image">

                                <img
                                    src="<?= $escape($destination['image']) ?>"
                                    alt="<?= $escape($destination['name']) ?>"
                                    loading="lazy"
                                    decoding="async"
                                >

                            </div>

                            <div class="elite-home-destination-content">

                                <span class="elite-home-destination-category">
                                    <?= $escape($destination['category']) ?>
                                    <span aria-hidden="true">·</span>
                                    <?= $escape($destination['location']) ?>
                                </span>

                                <h3>
                                    <?= $escape($destination['name']) ?>
                                </h3>

                                <p>
                                    <?= $escape($destination['description']) ?>
                                </p>

                                <span class="elite-home-destination-link">
                                    Discover this place
                                    <span aria-hidden="true">↗</span>
                                </span>

                            </div>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="elite-home-empty-destinations">
                    <p>Our destination collection is being prepared.</p>
                </div>

            <?php endif; ?>


            <div class="elite-home-destinations-footer">

                <a href="/discover" class="elite-home-button elite-home-button-primary">
                    Explore all destinations
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </div>

    </section>


    <!-- =====================================================
         EXPERIENCES — EDITORIAL FEATURE
    ====================================================== -->

    <section class="elite-home-experiences">

        <div class="elite-home-container elite-home-experience-inner">

            <div class="elite-home-experience-image">

                <img
                    src="/assets/images/hero-ethiopia1.jpg"
                    alt="Discover the culture and landscapes of Ethiopia"
                    loading="lazy"
                    decoding="async"
                >

                <span class="elite-home-image-caption">
                    Experiences beyond expectations
                </span>

            </div>


            <div class="elite-home-experience-content">

                <span class="elite-home-eyebrow">
                    Travel differently
                </span>

                <h2>
                    Not just places.<br>
                    <em>Unforgettable moments.</em>
                </h2>

                <p>
                    Walk through centuries of history, meet communities
                    whose traditions remain alive, explore extraordinary
                    landscapes and discover experiences that stay with
                    you long after the journey ends.
                </p>

                <p>
                    Find experiences that connect you more deeply
                    with the heart of Ethiopia.
                </p>

                <a href="/experiences" class="elite-home-button elite-home-button-primary">
                    Explore experiences
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </div>

    </section>


    <!-- =====================================================
         HERITAGE — CULTURE AND IDENTITY
    ====================================================== -->

    <section class="elite-home-heritage">

        <div class="elite-home-heritage-image">

            <img
                src="/assets/images/hero-ethiopia2.jpg"
                alt="Ethiopian cultural heritage"
                loading="lazy"
                decoding="async"
            >

        </div>

        <div class="elite-home-heritage-content">

            <span class="elite-home-eyebrow">
                A heritage unlike any other
            </span>

            <h2>
                Ancient roots.<br>
                <em>Living traditions.</em>
            </h2>

            <p>
                Discover a remarkable heritage shaped by civilizations,
                faith, craftsmanship, music, food and generations of
                living traditions.
            </p>

            <a href="/discover" class="elite-home-button elite-home-button-outline">
                Discover our heritage
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </section>


    <!-- =====================================================
         FINAL CALL TO ACTION
    ====================================================== -->

    <section class="elite-home-final">

        <div class="elite-home-final-inner">

            <span class="elite-home-eyebrow">
                Your story starts here
            </span>

            <h2>
                Ethiopia is calling.<br>
                <em>Come discover.</em>
            </h2>

            <p>
                Find your next destination, discover extraordinary
                experiences and begin planning a journey through
                one of the world's most fascinating countries.
            </p>

            <a href="/plan-your-visit" class="elite-home-button elite-home-button-primary">
                Plan your visit
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </section>

</div>

<script src="/assets/js/home.js" defer></script>
