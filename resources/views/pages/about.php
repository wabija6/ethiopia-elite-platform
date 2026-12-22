<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — About Us
 */

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$values = [
    [
        'number' => '01',
        'title' => 'A deeper sense of place',
        'description' => 'Every destination has a story. We bring attention to Ethiopia’s landscapes, heritage, communities and local character.',
    ],
    [
        'number' => '02',
        'title' => 'Travel with consideration',
        'description' => 'We believe travel should respect local traditions, natural environments and the people who make each place special.',
    ],
    [
        'number' => '03',
        'title' => 'Information you can use',
        'description' => 'Planning a trip should be clearer. Our aim is to bring useful destination information and travel opportunities together.',
    ],
];

?>

<main class="about-page">

    <!-- HERO -->
    <section class="about-hero">

        <img
            class="about-hero-image"
            src="/assets/images/hero-ethiopia3.jpg"
            alt="The landscapes and natural beauty of Ethiopia"
            fetchpriority="high"
        >

        <div class="about-hero-overlay" aria-hidden="true"></div>

        <div class="about-hero-content">

            <p class="about-eyebrow">Our story</p>

            <h1>
                A country of many stories.
                <em>One place to begin.</em>
            </h1>

            <p>
                ETHIOPIA ÉLITE is a travel platform created to bring
                Ethiopia's remarkable destinations, experiences and
                culture closer to the people who want to discover them.
            </p>

        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="about-introduction">

        <div class="about-introduction-label">

            <p class="about-eyebrow about-dark-eyebrow">
                About ETHIOPIA ÉLITE
            </p>

        </div>

        <div class="about-introduction-content">

            <h2>
                Ethiopia deserves to be
                <em>discovered in its full richness.</em>
            </h2>

            <p>
                From ancient places and historic towns to mountain
                landscapes, lakes and living cultural traditions,
                Ethiopia offers an extraordinary range of places to explore.
            </p>

            <p>
                Finding the right information and bringing the different
                parts of a trip together can take time. ETHIOPIA ÉLITE
                aims to make that process easier through one place to
                discover destinations, explore experiences and prepare
                for travel.
            </p>

        </div>

    </section>


    <!-- OUR PURPOSE -->
    <section class="about-purpose">

        <div class="about-purpose-image">

            <img
                src="/assets/images/hero-ethiopia1.jpg"
                alt="A view of Ethiopia's historic and natural landscapes"
                loading="lazy"
            >

        </div>

        <div class="about-purpose-content">

            <p class="about-eyebrow">Why we exist</p>

            <h2>
                Making the journey
                <em>easier to discover.</em>
            </h2>

            <p>
                We want visitors to see more than a list of places.
                We want them to understand what makes each destination
                distinctive, what they can experience there and how
                to prepare for the journey.
            </p>

            <p>
                Our focus is Ethiopia: its places, its people,
                its heritage and its many different travel experiences.
            </p>

            <a href="/discover" class="about-button">
                Explore Ethiopia
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </section>


    <!-- VISION AND MISSION -->
    <section class="about-vision">

        <div class="about-vision-heading">

            <p class="about-eyebrow about-dark-eyebrow">
                Our direction
            </p>

            <h2>
                What guides <em>our work.</em>
            </h2>

        </div>

        <div class="about-vision-grid">

            <article class="about-vision-card">

                <span class="about-card-number">01</span>

                <h3>Our Vision</h3>

                <p>
                    To help make Ethiopia easier to discover and
                    more accessible to travelers through a thoughtful,
                    connected travel platform.
                </p>

            </article>


            <article class="about-vision-card">

                <span class="about-card-number">02</span>

                <h3>Our Mission</h3>

                <p>
                    To bring destination information, travel experiences
                    and useful planning resources together while creating
                    opportunities for local tourism businesses.
                </p>

            </article>

        </div>

    </section>


    <!-- OUR VALUES -->
    <section class="about-values">

        <div class="about-values-heading">

            <p class="about-eyebrow">What matters to us</p>

            <h2>
                The principles behind
                <em>every journey.</em>
            </h2>

        </div>


        <div class="about-values-list">

            <?php foreach ($values as $value): ?>

                <article class="about-value-item">

                    <span class="about-value-number">
                        <?= $escape($value['number']) ?>
                    </span>

                    <h3>
                        <?= $escape($value['title']) ?>
                    </h3>

                    <p>
                        <?= $escape($value['description']) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- PARTNERS -->
    <section class="about-partners">

        <div class="about-partners-content">

            <p class="about-eyebrow about-dark-eyebrow">
                Working together
            </p>

            <h2>
                Ethiopia's tourism story
                <em>is built together.</em>
            </h2>

            <p>
                Local guides, accommodation providers, tour operators
                and experience providers each play an important role
                in how visitors discover a place.
            </p>

            <p>
                ETHIOPIA ÉLITE aims to create a space where travelers
                can discover these opportunities and tourism businesses
                can present their services.
            </p>

            <a href="/partner/register" class="about-button">
                Become a partner
                <span aria-hidden="true">↗</span>
            </a>

        </div>

        <div class="about-partners-image">

            <img
                src="/assets/images/hero-ethiopia2.jpg"
                alt="The natural landscapes of Ethiopia"
                loading="lazy"
            >

        </div>

    </section>


    <!-- CLOSING -->
    <section class="about-closing">

        <p class="about-eyebrow">Discover Ethiopia</p>

        <h2>
            Every journey begins
            <em>with a place.</em>
        </h2>

        <p>
            Start exploring the destinations and experiences
            that make Ethiopia extraordinary.
        </p>

        <div class="about-closing-actions">

            <a href="/discover" class="about-button">
                Discover destinations
                <span aria-hidden="true">↗</span>
            </a>

            <a href="/experiences" class="about-text-link">
                Explore experiences
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </section>

</main>
