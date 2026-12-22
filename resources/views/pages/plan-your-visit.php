<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Plan Your Visit
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

$travelEssentials = [
    [
        'number' => '01',
        'icon' => '✦',
        'title' => 'Visa & Entry',
        'description' => 'Prepare your travel documents and check the latest entry requirements before departure.',
        'link' => 'https://www.evisa.gov.et/',
        'linkText' => 'Official eVisa portal',
    ],
    [
        'number' => '02',
        'icon' => '◷',
        'title' => 'Best Time to Visit',
        'description' => 'Explore Ethiopia throughout the year, considering regional climates and seasonal conditions.',
        'link' => '#seasons',
        'linkText' => 'Explore seasons',
    ],
    [
        'number' => '03',
        'icon' => '⌖',
        'title' => 'Getting Around',
        'description' => 'Discover domestic flights, road travel and transportation options between destinations.',
        'link' => '#transport',
        'linkText' => 'Travel information',
    ],
    [
        'number' => '04',
        'icon' => '⌂',
        'title' => 'Where to Stay',
        'description' => 'Find accommodation ranging from distinguished city hotels to unique countryside lodges.',
        'link' => '/stay',
        'linkText' => 'Explore accommodation',
    ],
    [
        'number' => '05',
        'icon' => '♡',
        'title' => 'Health & Safety',
        'description' => 'Prepare thoughtfully with appropriate travel insurance, health advice and local guidance.',
        'link' => '#safety',
        'linkText' => 'Travel responsibly',
    ],
    [
        'number' => '06',
        'icon' => '◎',
        'title' => 'Culture & Etiquette',
        'description' => 'Learn about local customs, traditions, cultural heritage and respectful travel.',
        'link' => '#culture',
        'linkText' => 'Discover Ethiopian culture',
    ],
];

$seasons = [
    [
        'period' => 'OCTOBER – JANUARY',
        'title' => 'The Clear Season',
        'description' => 'Often rewarding for sightseeing, landscapes and cultural exploration in many parts of the country.',
        'class' => 'season-clear',
    ],
    [
        'period' => 'FEBRUARY – MAY',
        'title' => 'The Green Season Begins',
        'description' => 'A period of changing landscapes, warmer days and opportunities to experience regional traditions.',
        'class' => 'season-green',
    ],
    [
        'period' => 'JUNE – SEPTEMBER',
        'title' => 'The Main Rainy Season',
        'description' => 'Many highland areas receive substantial rainfall. Conditions vary considerably by region.',
        'class' => 'season-rain',
    ],
];

$travelTips = [
    [
        'title' => 'Plan for altitude',
        'description' => 'Some Ethiopian destinations are located at high elevations. Allow time to acclimatize and avoid rushing strenuous activities.',
    ],
    [
        'title' => 'Respect local traditions',
        'description' => 'Dress appropriately when visiting religious sites and always ask permission before photographing people.',
    ],
    [
        'title' => 'Check regional conditions',
        'description' => 'Travel conditions can change. Check current official travel advisories and local guidance before visiting each region.',
    ],
    [
        'title' => 'Prepare your essentials',
        'description' => 'Carry identification, suitable clothing, necessary medication, travel insurance details and emergency contacts.',
    ],
];

?>

<section class="visit-hero">
    <div class="visit-hero-image"></div>
    <div class="visit-hero-overlay"></div>

    <div class="visit-hero-content">
        <span class="visit-eyebrow">YOUR JOURNEY STARTS HERE</span>

        <h1>
            Plan Your Visit.<br>
            <span>Discover Ethiopia.</span>
        </h1>

        <p>
            Everything you need to prepare for an extraordinary
            journey through the Land of Origins.
        </p>

        <a href="#travel-essentials" class="visit-primary-button">
            Explore Travel Guide
            <span aria-hidden="true">↗</span>
        </a>
    </div>

    <div class="visit-hero-bottom">
        <span>PREPARE · EXPLORE · EXPERIENCE</span>
        <span>ETHIOPIA ÉLITE</span>
    </div>
</section>

<section class="visit-introduction">
    <div class="visit-intro-label">
        <span class="visit-section-index">01 / INTRODUCTION</span>
    </div>

    <div class="visit-intro-content">
        <span class="visit-eyebrow">A JOURNEY WORTH PREPARING FOR</span>

        <h2>
            More than a destination.<br>
            <span>A world waiting to be discovered.</span>
        </h2>

        <p>
            From ancient civilizations and extraordinary landscapes
            to vibrant cities and remarkable traditions, Ethiopia
            offers experiences unlike anywhere else.
        </p>

        <p>
            Use this guide to prepare for your journey, understand
            essential travel information and make the most of
            your time exploring Ethiopia.
        </p>
    </div>
</section>

<section class="visit-essentials" id="travel-essentials">
    <div class="visit-section-heading">
        <div>
            <span class="visit-eyebrow">TRAVEL WITH CONFIDENCE</span>
            <h2>Your travel essentials.</h2>
        </div>

        <p>
            Thoughtful preparation makes every journey
            more rewarding.
        </p>
    </div>

    <div class="visit-essential-grid">
        <?php foreach ($travelEssentials as $item): ?>
            <article class="visit-essential-card">

                <div class="visit-card-top">
                    <span class="visit-card-number">
                        <?= $escape($item['number']) ?>
                    </span>

                    <span class="visit-card-icon" aria-hidden="true">
                        <?= $escape($item['icon']) ?>
                    </span>
                </div>

                <h3><?= $escape($item['title']) ?></h3>

                <p><?= $escape($item['description']) ?></p>

                <a
                    href="<?= $escape($item['link']) ?>"
                    <?= str_starts_with($item['link'], 'https://')
                        ? 'target="_blank" rel="noopener noreferrer"'
                        : '' ?>
                >
                    <?= $escape($item['linkText']) ?>
                    <span aria-hidden="true">↗</span>
                </a>

            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="visit-seasons" id="seasons">
    <div class="visit-season-image">
        <img
            src="/assets/images/hero-ethiopia1.jpg"
            alt="Ethiopian landscape during a beautiful travel season"
            loading="lazy"
        >
        <div class="visit-season-image-caption">
            <span>THE BEAUTY OF EVERY SEASON</span>
        </div>
    </div>

    <div class="visit-season-content">
        <span class="visit-eyebrow">WHEN TO TRAVEL</span>

        <h2>
            Ethiopia through<br>
            <span>the seasons.</span>
        </h2>

        <p>
            Ethiopia has diverse climates influenced by altitude,
            geography and regional weather patterns. Your ideal
            travel season depends on where you want to go.
        </p>

        <div class="visit-season-list">
            <?php foreach ($seasons as $season): ?>
                <article class="visit-season-item">
                    <span class="visit-season-period">
                        <?= $escape($season['period']) ?>
                    </span>

                    <h3><?= $escape($season['title']) ?></h3>

                    <p><?= $escape($season['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="visit-transport" id="transport">
    <div class="visit-transport-heading">
        <span class="visit-eyebrow">EXPLORE WITH FREEDOM</span>
        <h2>Getting around Ethiopia.</h2>
        <p>
            Every region offers a different journey.
            Choose transportation that suits your destination,
            schedule and travel style.
        </p>
    </div>

    <div class="visit-transport-grid">

        <article class="visit-transport-card">
            <span class="visit-transport-icon">✈</span>
            <h3>Domestic Flights</h3>
            <p>
                Consider domestic air connections for longer
                distances between major destinations.
                Check schedules, availability and baggage rules
                with airlines.
            </p>
        </article>

        <article class="visit-transport-card">
            <span class="visit-transport-icon">↗</span>
            <h3>Road Journeys</h3>
            <p>
                Road travel offers opportunities to discover
                landscapes and communities along the way.
                Check road conditions and journey times before departure.
            </p>
        </article>

        <article class="visit-transport-card">
            <span class="visit-transport-icon">⌖</span>
            <h3>Local Transport</h3>
            <p>
                In towns and cities, taxis, ride services and
                local transportation can help you reach nearby
                attractions and everyday destinations.
            </p>
        </article>

    </div>
</section>

<section class="visit-safety" id="safety">
    <div class="visit-safety-heading">
        <span class="visit-eyebrow">TRAVEL WELL · TRAVEL RESPONSIBLY</span>
        <h2>Travel prepared.<br><span>Experience more.</span></h2>
        <p>
            A little preparation goes a long way.
            Keep these practical considerations in mind
            before and throughout your journey.
        </p>
    </div>

    <div class="visit-tips-list">
        <?php foreach ($travelTips as $index => $tip): ?>
            <article class="visit-tip">
                <span class="visit-tip-number">
                    <?= $escape(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>
                </span>

                <div>
                    <h3><?= $escape($tip['title']) ?></h3>
                    <p><?= $escape($tip['description']) ?></p>
                </div>

                <span class="visit-tip-arrow" aria-hidden="true">↗</span>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="visit-culture" id="culture">
    <div class="visit-culture-image">
        <img
            src="/assets/images/hero-ethiopia2.jpg"
            alt="Ethiopian cultural heritage and traditional architecture"
            loading="lazy"
        >
    </div>

    <div class="visit-culture-content">
        <span class="visit-eyebrow">BEYOND THE ORDINARY</span>

        <h2>
            Discover the heart<br>
            <span>of Ethiopian culture.</span>
        </h2>

        <p>
            Ethiopia's cultural heritage is expressed through
            its languages, music, cuisine, craftsmanship,
            architecture and diverse traditions.
        </p>

        <p>
            Approach every encounter with curiosity and respect.
            Learn from local communities and support responsible
            tourism experiences.
        </p>

        <a href="/experiences" class="visit-text-link">
            Discover Ethiopian experiences
            <span aria-hidden="true">↗</span>
        </a>
    </div>
</section>

<section class="visit-cta">
    <div class="visit-cta-content">
        <span class="visit-eyebrow">YOUR ETHIOPIAN STORY AWAITS</span>

        <h2>
            The extraordinary<br>
            is closer than you think.
        </h2>

        <p>
            Start exploring destinations, discover remarkable
            experiences and create a journey worth remembering.
        </p>

        <div class="visit-cta-actions">
            <a href="/discover" class="visit-primary-button">
                Discover Ethiopia
                <span aria-hidden="true">↗</span>
            </a>

            <a href="/journeys" class="visit-secondary-button">
                Explore Journeys
            </a>
        </div>
    </div>
</section>