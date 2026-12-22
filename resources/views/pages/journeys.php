<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Journeys
 */

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$journeys = [
    [
        'number' => '01',
        'name' => 'The Historic North',
        'region' => 'Northern Ethiopia',
        'description' => 'Discover historic towns, remarkable architecture and some of Ethiopia’s most significant heritage sites.',
        'places' => 'Bahir Dar · Gondar · Lalibela',
        'image' => '/assets/images/hero-ethiopia1.jpg',
        'duration' => 'Custom itinerary',
        'price' => 'Price on request',
        'difficulty' => 'Depends on route',
        'rating' => 'Not yet rated',
        'type' => 'Heritage & Culture',
    ],
    [
        'number' => '02',
        'name' => 'Highlands & Wilderness',
        'region' => 'Ethiopian Highlands',
        'description' => 'Explore mountain scenery, remarkable landscapes and the natural character of the Ethiopian highlands.',
        'places' => 'Highland destinations',
        'image' => '/assets/images/hero-ethiopia2.jpg',
        'duration' => 'Custom itinerary',
        'price' => 'Price on request',
        'difficulty' => 'Depends on route',
        'rating' => 'Not yet rated',
        'type' => 'Nature & Adventure',
    ],
    [
        'number' => '03',
        'name' => 'Lakes & Southern Landscapes',
        'region' => 'Rift Valley & Southern Ethiopia',
        'description' => 'Discover lakeside scenery, changing landscapes and the cultural diversity of southern Ethiopia.',
        'places' => 'Rift Valley · Southern Ethiopia',
        'image' => '/assets/images/hero-ethiopia3.jpg',
        'duration' => 'Custom itinerary',
        'price' => 'Price on request',
        'difficulty' => 'Depends on route',
        'rating' => 'Not yet rated',
        'type' => 'Landscapes & Culture',
    ],
];

?>

<main class="journeys-page">

    <!-- HERO -->
    <section class="journeys-hero">

        <img
            class="journeys-hero-image"
            src="/assets/images/hero-ethiopia.jpg"
            alt="A view across the Ethiopian landscape"
            fetchpriority="high"
        >

        <div class="journeys-hero-overlay" aria-hidden="true"></div>

        <div class="journeys-hero-content">

            <p class="journeys-eyebrow">Journeys across Ethiopia</p>

            <h1>
                Take the <em>long way.</em>
            </h1>

            <p>
                Discover travel routes that bring together Ethiopia’s
                historic places, landscapes and living cultures.
                Find a journey that matches the way you like to travel.
            </p>

            <a href="#journey-collection" class="journeys-button">
                Explore journeys
                <span aria-hidden="true">↓</span>
            </a>

        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="journeys-intro">

        <div class="journeys-intro-inner">

            <p class="journeys-eyebrow journeys-dark-eyebrow">
                Travel at your own pace
            </p>

            <h2>
                More than one destination.
                <em>One memorable journey.</em>
            </h2>

            <p>
                From historic towns to mountain landscapes and
                lakeside destinations, discover different ways
                to experience Ethiopia.
            </p>

        </div>

    </section>


    <!-- JOURNEY COLLECTION -->
    <section
        class="journey-collection"
        id="journey-collection"
    >

        <div class="journey-collection-heading">

            <div>

                <p class="journeys-eyebrow journeys-dark-eyebrow">
                    Suggested travel routes
                </p>

                <h2>
                    Find your <em>way through Ethiopia.</em>
                </h2>

            </div>

            <p>
                Explore these route ideas and use them as a starting
                point for planning your own trip.
            </p>

        </div>


        <div class="journey-grid">

            <?php foreach ($journeys as $journey): ?>

                <article class="journey-card">

                    <a
                        href="/discover"
                        class="journey-card-image"
                        aria-label="Explore destinations for <?= $escape($journey['name']) ?>"
                    >

                        <img
                            src="<?= $escape($journey['image']) ?>"
                            alt="<?= $escape($journey['name']) ?>"
                            loading="lazy"
                        >

                        <span class="journey-number">
                            <?= $escape($journey['number']) ?>
                        </span>

                    </a>


                    <div class="journey-card-content">

                        <p class="journey-region">
                            <?= $escape($journey['region']) ?>
                        </p>

                        <h3>
                            <?= $escape($journey['name']) ?>
                        </h3>

                        <p class="journey-description">
                            <?= $escape($journey['description']) ?>
                        </p>


                        <!-- JOURNEY INFORMATION -->
                        <div class="journey-information">

                            <div class="journey-information-item">
                                <span>Journey type</span>
                                <strong>
                                    <?= $escape($journey['type']) ?>
                                </strong>
                            </div>

                            <div class="journey-information-item">
                                <span>Duration</span>
                                <strong>
                                    <?= $escape($journey['duration']) ?>
                                </strong>
                            </div>

                            <div class="journey-information-item">
                                <span>Estimated cost</span>
                                <strong>
                                    <?= $escape($journey['price']) ?>
                                </strong>
                            </div>

                            <div class="journey-information-item">
                                <span>Difficulty</span>
                                <strong>
                                    <?= $escape($journey['difficulty']) ?>
                                </strong>
                            </div>

                            <div class="journey-information-item">
                                <span>Guest rating</span>
                                <strong>
                                    <?= $escape($journey['rating']) ?>
                                </strong>
                            </div>

                        </div>


                        <!-- ROUTE -->
                        <div class="journey-places">

                            <span>Places along the way</span>

                            <p>
                                <?= $escape($journey['places']) ?>
                            </p>

                        </div>


                        <a href="/discover" class="journey-link">
                            Explore destinations
                            <span aria-hidden="true">↗</span>
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- PLANNING SECTION -->
    <section class="journeys-planning">

        <div class="journeys-planning-image">

            <img
                src="/assets/images/hero-ethiopia2.jpg"
                alt="Ethiopian mountain scenery"
                loading="lazy"
            >

        </div>

        <div class="journeys-planning-content">

            <p class="journeys-eyebrow">
                Make it your own
            </p>

            <h2>
                A good journey starts with a good plan.
            </h2>

            <p>
                Travel time, the season and the places you want to
                visit all matter when planning a route.
                Start with the destinations that interest you most.
            </p>

            <a href="/plan-your-visit" class="journeys-button">
                Plan your visit
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </section>


    <!-- CLOSING -->
    <section class="journeys-ending">

        <p class="journeys-eyebrow journeys-dark-eyebrow">
            Start exploring
        </p>

        <h2>
            Ethiopia is waiting
            <em>to be discovered.</em>
        </h2>

        <a href="/discover" class="journeys-ending-link">
            Discover destinations
            <span aria-hidden="true">↗</span>
        </a>

    </section>

</main>
