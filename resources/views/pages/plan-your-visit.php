<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * Plan Your Visit — Luxury Editorial Redesign
 *
 * All styling is scoped to .visit-page.
 * No shared CSS, JavaScript, header or footer changes.
 */

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$essentials = [
    [
        'number' => '01',
        'icon' => 'globe%20(1).svg',
        'title' => 'Visa & Entry',
        'description' => 'Prepare your travel documents and review the latest entry requirements before departure.',
        'link' => 'https://www.evisa.gov.et/',
        'label' => 'Official eVisa portal',
        'external' => true,
    ],
    [
        'number' => '02',
        'icon' => 'calendar-days.svg',
        'title' => 'When to Visit',
        'description' => 'Discover how regional climates and seasonal conditions can shape your journey.',
        'link' => '#visit-seasons',
        'label' => 'Explore the seasons',
        'external' => false,
    ],
    [
        'number' => '03',
        'icon' => 'map-pin.svg',
        'title' => 'Getting Around',
        'description' => 'Explore domestic flights, road journeys and local transportation.',
        'link' => '#visit-transport',
        'label' => 'Transportation guide',
        'external' => false,
    ],
    [
        'number' => '04',
        'icon' => 'phone-log.svg',
        'title' => 'Health & Safety',
        'description' => 'Prepare with appropriate travel insurance, health advice and local guidance.',
        'link' => '#visit-safety',
        'label' => 'Travel prepared',
        'external' => false,
    ],
    [
        'number' => '05',
        'icon' => 'globe%20(1).svg',
        'title' => 'Culture & Etiquette',
        'description' => 'Discover local customs, traditions and ways to travel respectfully.',
        'link' => '#visit-culture',
        'label' => 'Discover the culture',
        'external' => false,
    ],
    [
        'number' => '06',
        'icon' => 'map%20(1).svg',
        'title' => 'Plan Your Journey',
        'description' => 'Find extraordinary destinations and experiences for your Ethiopian adventure.',
        'link' => '/discover',
        'label' => 'Explore destinations',
        'external' => false,
    ],
];

$seasons = [
    [
        'number' => '01',
        'period' => 'OCTOBER — JANUARY',
        'title' => 'Clear skies & discovery',
        'description' => 'Often rewarding for sightseeing, cultural exploration and discovering landscapes in many regions.',
        'class' => 'clear',
    ],
    [
        'number' => '02',
        'period' => 'FEBRUARY — MAY',
        'title' => 'Changing landscapes',
        'description' => 'A period of changing conditions, warmer days and opportunities to experience regional traditions.',
        'class' => 'green',
    ],
    [
        'number' => '03',
        'period' => 'JUNE — SEPTEMBER',
        'title' => 'The rainy season',
        'description' => 'Many highland areas receive substantial rainfall. Conditions differ considerably across Ethiopia.',
        'class' => 'rain',
    ],
];

$transport = [
    [
        'number' => '01',
        'icon' => 'googlemaps.svg',
        'title' => 'Domestic flights',
        'description' => 'Consider domestic air connections for longer distances between major destinations. Check airline schedules, availability and baggage requirements.',
        'tag' => 'For longer journeys',
    ],
    [
        'number' => '02',
        'icon' => 'map.svg',
        'title' => 'Road journeys',
        'description' => 'Discover changing landscapes and communities along the way. Check road conditions, travel times and local guidance before departure.',
        'tag' => 'For scenic exploration',
    ],
    [
        'number' => '03',
        'icon' => 'map-pin.svg',
        'title' => 'Local transport',
        'description' => 'Taxis, ride services and local transportation can help you reach attractions and everyday destinations in towns and cities.',
        'tag' => 'For getting around',
    ],
];

$tips = [
    [
        'title' => 'Allow time for altitude',
        'description' => 'Some Ethiopian destinations are located at high elevations. Allow time to acclimatize and avoid rushing strenuous activities.',
    ],
    [
        'title' => 'Respect local traditions',
        'description' => 'Dress appropriately when visiting religious sites and ask permission before photographing people.',
    ],
    [
        'title' => 'Check regional conditions',
        'description' => 'Travel conditions can change. Review current official travel advisories and local guidance before visiting each region.',
    ],
    [
        'title' => 'Keep essentials accessible',
        'description' => 'Carry identification, suitable clothing, necessary medication, travel insurance details and emergency contacts.',
    ],
];

?>

<link
    rel="stylesheet"
    href="/assets/css/plan-your-visit.css?v=2"
>

<main class="visit-page">

    <!-- HERO -->
    <section class="vp-hero">

        <div class="vp-hero-copy">

            <span class="vp-eyebrow">
                YOUR JOURNEY BEGINS HERE
            </span>

            <h1>
                Discover<br>
                <span>Ethiopia.</span>
            </h1>

            <p>
                Ancient wonders. Extraordinary landscapes.
                Remarkable cultures. Prepare for a journey
                through one of the world's most fascinating destinations.
            </p>

            <div class="vp-hero-actions">

                <a href="/discover" class="vp-button">
                    EXPLORE DESTINATIONS
                </a>

                <a href="#visit-guide" class="vp-hero-secondary">
                    START PLANNING
                </a>

            </div>

        </div>

        <div class="vp-hero-visual">

            <img
                src="/assets/images/hero-ethiopia1.jpg"
                alt="The remarkable landscapes of Ethiopia"
                fetchpriority="high"
            >

            <div class="vp-hero-stamp">
                <strong>13+</strong>
                <span>MONTHS OF<br>ETHIOPIAN SUNSHINE</span>
            </div>

        </div>

        <div class="vp-hero-bottom">
            <span>PREPARE · EXPLORE · EXPERIENCE</span>
            <span>ETHIOPIA ÉLITE — TRAVEL GUIDE</span>
        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="vp-intro">

        <div class="vp-intro-index">
            01 / THE EXPERIENCE
        </div>

        <div class="vp-intro-copy">

            <span class="vp-eyebrow">A DIFFERENT KIND OF JOURNEY</span>

            <h2>
                A country of<br>
                <em>extraordinary stories.</em>
            </h2>

            <p>
                Ethiopia is a destination of remarkable contrasts.
                From ancient civilizations and historic cities to
                dramatic mountains, beautiful lakes and vibrant
                cultural traditions, every region has its own story.
            </p>

            <p>
                Use this guide to prepare thoughtfully, discover
                essential travel information and make more of
                every moment along the way.
            </p>

        </div>

        <div class="vp-intro-aside">

            <strong>Travel with intention.</strong>

            <span>
                Explore responsibly, connect with local communities
                and experience the richness of Ethiopia.
            </span>

        </div>

    </section>


    <!-- TRAVEL PLANNING GUIDE -->
    <section class="vp-guide" id="visit-guide">

        <div class="vp-section-heading">

            <div>
                <span class="vp-eyebrow">BEFORE YOU DEPART</span>
                <h2>Prepare for your journey.</h2>
            </div>

            <p>
                Six important considerations to help you
                plan a smoother and more rewarding visit.
            </p>

        </div>

        <div class="vp-guide-grid">

            <?php foreach ($essentials as $item): ?>

                <article class="vp-guide-card">

                <div class="vp-guide-top">

                    <img
                        src="/assets/images/icons/<?= $escape($item['icon']) ?>"
                        alt=""
                        class="vp-guide-icon"
                        loading="lazy"
                    >

                    <span class="vp-guide-number">
                        <?= $escape($item['number']) ?>
                    </span>

                </div>

                    <h3><?= $escape($item['title']) ?></h3>

                    <p><?= $escape($item['description']) ?></p>

                    <a
                        href="<?= $escape($item['link']) ?>"
                        <?= $item['external']
                            ? 'target="_blank" rel="noopener noreferrer"'
                            : '' ?>
                    >
                        <?= $escape($item['label']) ?>
                        <span aria-hidden="true">↗</span>
                    </a>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- SEASONS -->
    <section class="vp-seasons" id="visit-seasons">

        <div class="vp-season-photo">

            <img
                src="/assets/images/hero-ethiopia1.jpg"
                alt="Ethiopian highland landscape"
                loading="lazy"
            >

            <div class="vp-season-photo-caption">
                EVERY SEASON HAS A STORY
            </div>

        </div>

        <div class="vp-season-content">

            <span class="vp-eyebrow">FIND YOUR MOMENT</span>

            <h2>
                Ethiopia<br>
                <em>through the seasons.</em>
            </h2>

            <p class="vp-season-intro">
                Ethiopia's climate varies with altitude, geography
                and region. Your ideal travel period depends on
                the destinations and experiences you have in mind.
            </p>

            <div class="vp-season-list">

                <?php foreach ($seasons as $season): ?>

                    <article class="vp-season-item">

                        <span class="vp-season-number">
                            <?= $escape($season['number']) ?>
                        </span>

                        <div>

                            <span>
                                <?= $escape($season['period']) ?>
                            </span>

                            <h3>
                                <?= $escape($season['title']) ?>
                            </h3>

                            <p>
                                <?= $escape($season['description']) ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- TRANSPORT -->
    <section class="vp-transport" id="visit-transport">

        <div class="vp-transport-intro">

            <span class="vp-eyebrow">THE JOURNEY BETWEEN DESTINATIONS</span>

            <h2>Find your way around.</h2>

            <p>
                From convenient air connections to scenic road journeys,
                choose transportation that suits your destinations,
                schedule and travel style.
            </p>

        </div>

        <div class="vp-transport-grid">

            <?php foreach ($transport as $item): ?>

                <article class="vp-transport-card">

                <span class="vp-transport-icon" aria-hidden="true">
                    <img
                        src="/assets/images/icons/<?= $escape($item['icon']) ?>"
                        alt=""
                        loading="lazy"
                    >
                </span>

                    <h3><?= $escape($item['title']) ?></h3>

                    <p><?= $escape($item['description']) ?></p>

                    <span class="vp-transport-tag">
                        <?= $escape($item['tag']) ?>
                    </span>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- CULTURE -->
    <section class="vp-culture" id="visit-culture">

        <div class="vp-culture-image">

            <img
                src="/assets/images/hero-ethiopia2.jpg"
                alt="Ethiopian cultural heritage"
                loading="lazy"
            >

        </div>

        <div class="vp-culture-copy">

            <span class="vp-eyebrow">THE SOUL OF ETHIOPIA</span>

            <h2>
                Discover the<br>
                <em>heart of a culture.</em>
            </h2>

            <p>
                Ethiopia's heritage lives through its languages,
                music, cuisine, craftsmanship, architecture and
                diverse traditions.
            </p>

            <p>
                Approach every encounter with curiosity and respect.
                Learn from local communities, appreciate their
                traditions and support responsible tourism.
            </p>

            <a href="/experiences" class="vp-culture-link">
                DISCOVER ETHIOPIAN EXPERIENCES
            </a>

        </div>

    </section>


    <!-- SAFETY AND PRACTICAL ADVICE -->
    <section class="vp-safety" id="visit-safety">

        <div class="vp-safety-heading">

            <span class="vp-eyebrow">THOUGHTFUL TRAVEL</span>

            <h2>
                Travel prepared.<br>
                <em>Experience more.</em>
            </h2>

            <p>
                A little preparation makes a meaningful difference.
                Keep these practical considerations in mind
                before and throughout your journey.
            </p>

        </div>

        <div class="vp-tips">

            <?php foreach ($tips as $index => $tip): ?>

                <article class="vp-tip">

                    <span class="vp-tip-number">
                        <?= $escape(str_pad(
                            (string) ($index + 1),
                            2,
                            '0',
                            STR_PAD_LEFT
                        )) ?>
                    </span>

                    <div>

                        <h3><?= $escape($tip['title']) ?></h3>

                        <p><?= $escape($tip['description']) ?></p>

                    </div>


                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- FINAL CALL TO ACTION -->
    <section class="vp-final">

        <div class="vp-final-content">

            <span class="vp-eyebrow">
                YOUR ETHIOPIAN STORY STARTS HERE
            </span>

            <h2>
                The extraordinary<br>
                <em>awaits you.</em>
            </h2>

            <p>
                Discover remarkable destinations, explore
                unforgettable experiences and start creating
                a journey worth remembering.
            </p>

            <a href="/discover" class="vp-button">
                DISCOVER ETHIOPIA
            </a>

        </div>

    </section>

</main>
