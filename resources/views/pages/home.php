<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * Editorial Luxury Travel Homepage
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

/*
|--------------------------------------------------------------------------
| Destination data
|--------------------------------------------------------------------------
| DestinationRepository returns destinations indexed by their slugs.
| Preserve those keys so destination links use /discover/{slug}.
*/

$destinationItems = [];

if (isset($destinations) && is_array($destinations)) {
    $destinationItems = $destinations;
}

$featuredDestinations = array_slice(
    $destinationItems,
    0,
    6,
    true
);

/*
|--------------------------------------------------------------------------
| Destination image helper
|--------------------------------------------------------------------------
*/

$getDestinationImage = static function (array $destination): string {
    $image = trim((string) ($destination['image'] ?? ''));

    if ($image === '') {
        return '/assets/images/hero-ethiopia.jpg';
    }

    $filename = basename(str_replace('\\', '/', $image));

    if (
        $filename === ''
        || $filename === '.'
        || $filename === '..'
    ) {
        return '/assets/images/hero-ethiopia.jpg';
    }

    return '/assets/images/' . rawurlencode($filename);
};

/*
|--------------------------------------------------------------------------
| Page assets
|--------------------------------------------------------------------------
*/

$pageStylesheet = '/assets/css/home.css';
$pageScript = '/assets/js/home.js';

?>

<!-- =====================================================
     HERO — CINEMATIC EDITORIAL INTRODUCTION
====================================================== -->

<section class="elite-home-hero">

    <video
        class="elite-home-hero-video"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
        poster="/assets/images/hero-ethiopia.jpg"
        aria-hidden="true"
        tabindex="-1"
    >
        <source
            src="/assets/videos/addis_ababa1.mp4"
            type="video/mp4"
        >
    </video>

    <div class="elite-home-hero-shade"></div>

    <div class="elite-home-hero-inner">

        <div class="elite-home-hero-copy">

            <span class="elite-home-kicker">
                THE LAND OF ORIGINS
            </span>

            <h1>
                Some places<br>
                <em>stay with you.</em>
            </h1>

            <p>
                Discover a country of extraordinary landscapes,
                ancient civilizations and living traditions.
                Experience Ethiopia beyond the expected.
            </p>

            <div class="elite-home-hero-actions">

                <a href="/discover" class="elite-home-button">
                    Discover Ethiopia
                    <span aria-hidden="true">↗</span>
                </a>

                <a href="/experiences" class="elite-home-text-button">
                    Explore experiences
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        </div>

        <div class="elite-home-hero-side">

            <span class="elite-home-hero-side-line"></span>

            <span>AN EXTRAORDINARY COUNTRY</span>

            <span>WAITING TO BE DISCOVERED</span>

        </div>

    </div>

    <div class="elite-home-hero-footer">

        <span>ETHIOPIA ÉLITE</span>

        <span class="elite-home-hero-scroll">
            SCROLL TO EXPLORE
            <span aria-hidden="true">↓</span>
        </span>

        <span>09°00′ N &nbsp; 38°45′ E</span>

    </div>

    <!-- Existing welcome message functionality retained -->

    <aside
        id="home-welcome-toast"
        class="home-welcome-toast"
        role="status"
        aria-live="polite"
        aria-label="Ethiopia Élite welcome message"
        hidden
    >

        <div class="home-welcome-toast-header">

            <span class="home-welcome-toast-badge">

                <span
                    class="home-welcome-toast-dot"
                    aria-hidden="true"
                ></span>

                <span
                    id="home-welcome-toast-tag"
                    class="home-welcome-toast-tag"
                >
                    SELAM · ADDIS ABABA
                </span>

            </span>

            <button
                type="button"
                id="home-welcome-toast-close"
                class="home-welcome-toast-close"
                aria-label="Dismiss welcome message"
            >
                &times;
            </button>

        </div>

        <p
            id="home-welcome-toast-text"
            class="home-welcome-toast-text"
        ></p>

        <div class="home-welcome-toast-footer">

            <span
                id="home-welcome-toast-counter"
                class="home-welcome-toast-counter"
            >
                01 / 06
            </span>

            <div
                id="home-welcome-toast-dots"
                class="home-welcome-toast-dots"
                aria-hidden="true"
            ></div>

        </div>

    </aside>

</section>


<!-- =====================================================
     INTRODUCTION — EDITORIAL STATEMENT
====================================================== -->

<section class="elite-home-intro">

    <div class="elite-home-container">

        <div class="elite-home-intro-top">

            <span class="elite-home-overline">
                A DIFFERENT KIND OF DISCOVERY
            </span>

            <span class="elite-home-index">
                01 / ETHIOPIA
            </span>

        </div>

        <div class="elite-home-intro-content">

            <h2>
                A world of its own.<br>
                <em>A story unlike any other.</em>
            </h2>

            <div class="elite-home-intro-description">

                <p>
                    Ethiopia is a place where history lives in
                    the present, where extraordinary landscapes
                    stretch beyond the horizon and where every
                    journey reveals something unexpected.
                </p>

                <a href="/about" class="elite-home-editorial-link">
                    The story of ETHIOPIA ÉLITE
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </div>

        <div class="elite-home-intro-bottom">

            <span>ANCIENT HERITAGE</span>
            <span>EXTRAORDINARY LANDSCAPES</span>
            <span>TIMELESS CULTURE</span>

        </div>

    </div>

</section>


<!-- =====================================================
     DESTINATIONS — LARGE EDITORIAL PHOTOGRAPHY
====================================================== -->

<section class="elite-home-destinations">

    <div class="elite-home-container">

        <div class="elite-home-section-heading">

            <div>

                <span class="elite-home-overline">
                    PLACES TO EXPERIENCE
                </span>

                <h2>
                    The extraordinary<br>
                    <em>starts here.</em>
                </h2>

            </div>

            <p>
                From dramatic mountain ranges to remarkable
                historical wonders, discover the places that
                make Ethiopia unforgettable.
            </p>

        </div>

        <?php if ($featuredDestinations !== []): ?>

            <div class="elite-home-destination-grid">

                <?php
                $destinationIndex = 0;
                ?>

                <?php foreach ($featuredDestinations as $slug => $destination): ?>

                    <?php if (!is_array($destination)) { continue; } ?>

                    <?php
                    $destinationIndex++;

                    $slug = (string) $slug;

                    $destinationName = (string) (
                        $destination['name']
                        ?? 'Discover Ethiopia'
                    );

                    $destinationCategory = (string) (
                        $destination['category']
                        ?? 'DESTINATION'
                    );

                    $destinationDescription = trim((string) (
                        $destination['description']
                        ?? ''
                    ));

                    $destinationImage = $getDestinationImage(
                        $destination
                    );

                    $destinationUrl = $slug !== ''
                        ? '/discover/' . rawurlencode($slug)
                        : '/discover';

                    $cardClass = $destinationIndex === 1
                        ? 'elite-home-destination-card elite-home-destination-featured'
                        : 'elite-home-destination-card';
                    ?>

                    <article class="<?= $escape($cardClass) ?>">

                        <a
                            href="<?= $escape($destinationUrl) ?>"
                            class="elite-home-destination-link"
                            aria-label="Discover <?= $escape($destinationName) ?>"
                        >

                            <img
                                src="<?= $escape($destinationImage) ?>"
                                alt="<?= $escape($destinationName) ?>"
                                loading="lazy"
                            >

                            <span class="elite-home-destination-overlay"></span>

                            <span class="elite-home-destination-number">
                                <?= $escape(str_pad(
                                    (string) $destinationIndex,
                                    2,
                                    '0',
                                    STR_PAD_LEFT
                                )) ?>
                            </span>

                            <span class="elite-home-destination-content">

                                <span class="elite-home-destination-category">
                                    <?= $escape($destinationCategory) ?>
                                </span>

                                <span class="elite-home-destination-name">
                                    <?= $escape($destinationName) ?>
                                </span>

                                <?php if ($destinationDescription !== ''): ?>

                                    <span class="elite-home-destination-description">
                                        <?= $escape($destinationDescription) ?>
                                    </span>

                                <?php endif; ?>

                                <span class="elite-home-destination-explore">
                                    EXPLORE DESTINATION
                                    <span aria-hidden="true">↗</span>
                                </span>

                            </span>

                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="elite-home-empty">
                Our destinations are being prepared.
                Visit Discover to explore Ethiopia.
            </p>

        <?php endif; ?>

        <div class="elite-home-destinations-footer">

            <span>
                DISCOVER THE MANY FACES OF ETHIOPIA
            </span>

            <a href="/discover" class="elite-home-editorial-link">
                Explore all destinations
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </div>

</section>


<!-- =====================================================
     EXPERIENCES — VISUAL STORY
====================================================== -->

<section class="elite-home-experience">

    <div class="elite-home-experience-image">

        <img
            src="/assets/images/hero-ethiopia1.jpg"
            alt="The extraordinary scenery of Ethiopia"
            loading="lazy"
        >

    </div>

    <div class="elite-home-experience-copy">

        <span class="elite-home-overline">
            MORE THAN A DESTINATION
        </span>

        <h2>
            Travel with<br>
            <em>meaning.</em>
        </h2>

        <p>
            Meet the cultures, discover the traditions,
            walk through remarkable landscapes and experience
            the extraordinary spirit of Ethiopia.
        </p>

        <a href="/experiences" class="elite-home-button elite-home-button-dark">
            Discover experiences
            <span aria-hidden="true">↗</span>
        </a>

        <span class="elite-home-experience-number">
            02 — EXPERIENCES
        </span>

    </div>

</section>


<!-- =====================================================
     HERITAGE — FULL IMAGE EDITORIAL
====================================================== -->

<section class="elite-home-heritage">

    <div class="elite-home-heritage-image"></div>

    <div class="elite-home-heritage-content">

        <span class="elite-home-overline">
            A HERITAGE THAT LIVES ON
        </span>

        <h2>
            Thousands of years.<br>
            <em>Countless stories.</em>
        </h2>

        <p>
            Explore the remarkable history, living traditions
            and cultural richness of a country that has shaped
            its own extraordinary place in the world.
        </p>

        <a href="/about" class="elite-home-heritage-link">
            Discover our story
            <span aria-hidden="true">↗</span>
        </a>

    </div>

    <span class="elite-home-heritage-caption">
        ETHIOPIA — LAND OF ORIGINS
    </span>

</section>


<!-- =====================================================
     FINAL INVITATION
====================================================== -->

<section class="elite-home-final">

    <div class="elite-home-container">

        <span class="elite-home-overline">
            YOUR STORY BEGINS HERE
        </span>

        <h2>
            Come closer<br>
            <em>to the extraordinary.</em>
        </h2>

        <p>
            Let Ethiopia surprise you. Discover the places,
            experiences and stories waiting to become part
            of your journey.
        </p>

        <a href="/plan-your-visit" class="elite-home-button">
            Begin your discovery
            <span aria-hidden="true">↗</span>
        </a>

        <span class="elite-home-final-signature">
            ETHIOPIA ÉLITE
        </span>

    </div>

</section>


<script src="/assets/js/home.js" defer></script>
