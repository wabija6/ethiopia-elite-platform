<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * About — The Art of Discovering Ethiopia
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$images = [
    'hero' => '/assets/images/hero-ethiopia3.jpg',
    'heritage' => '/assets/images/hero-ethiopia1.jpg',
    'culture' => '/assets/images/hero-ethiopia2.jpg',
    'mountains' => '/assets/images/simien-mountains-landscape-4.avif',
    'lalibela' => '/assets/images/lalibela_1.jpg',
    'coffee' => '/assets/images/hero-ethiopia2.jpg',
];

$pillars = [
    [
        'number' => '01',
        'icon' => 'map-pin.svg',
        'title' => 'Discover places',
        'description' => 'Explore Ethiopia through its remarkable destinations, historic landmarks, natural wonders and extraordinary landscapes.',
        'link' => '/discover',
        'link_text' => 'Explore destinations',
    ],
    [
        'number' => '02',
        'icon' => 'calendar-days.svg',
        'title' => 'Find experiences',
        'description' => 'Go beyond the ordinary. Discover cultural encounters, outdoor adventures and experiences that make every journey meaningful.',
        'link' => '/experiences',
        'link_text' => 'Explore experiences',
    ],
    [
        'number' => '03',
        'icon' => 'calendar-check.svg',
        'title' => 'Plan with confidence',
        'description' => 'Bring inspiration and practical travel information together to prepare for a more rewarding Ethiopian journey.',
        'link' => '/plan-your-visit',
        'link_text' => 'Plan your visit',
    ],
];

$values = [
    [
        'number' => '01',
        'title' => 'Authenticity',
        'description' => 'We celebrate the real character of Ethiopia, its heritage, communities, traditions and extraordinary diversity.',
    ],
    [
        'number' => '02',
        'title' => 'Thoughtful discovery',
        'description' => 'We believe discovering a destination should be inspiring, informative and easy to navigate.',
    ],
    [
        'number' => '03',
        'title' => 'Respect',
        'description' => 'We encourage responsible travel that respects local cultures, natural environments and the communities that welcome visitors.',
    ],
    [
        'number' => '04',
        'title' => 'Excellence',
        'description' => 'We are committed to creating a polished, dependable and memorable travel discovery experience.',
    ],
];

$highlights = [
    [
        'image' => $images['lalibela'],
        'number' => '01',
        'category' => 'HISTORY & HERITAGE',
        'title' => 'Stories carved in stone.',
        'description' => 'Discover the extraordinary history and living heritage found throughout Ethiopia.',
    ],
    [
        'image' => $images['mountains'],
        'number' => '02',
        'category' => 'NATURE & LANDSCAPES',
        'title' => 'A world of natural wonder.',
        'description' => 'From dramatic mountain ranges to beautiful lakes and remarkable wilderness.',
    ],
    [
        'image' => $images['culture'],
        'number' => '03',
        'category' => 'CULTURE & TRADITION',
        'title' => 'A culture to experience.',
        'description' => 'Explore the traditions, creativity, hospitality and everyday life that make Ethiopia unique.',
    ],
];

?>

<link rel="stylesheet" href="/assets/css/about.css?v=3">

<main class="about-page">

    <!-- HERO -->

    <section class="ab-hero">

        <img
            class="ab-hero-image"
            src="<?= $escape($images['hero']) ?>"
            alt="The extraordinary beauty of Ethiopia"
            fetchpriority="high"
        >

        <div class="ab-hero-shade"></div>

        <div class="ab-hero-content">

            <span class="ab-eyebrow">
                A DIFFERENT WAY TO DISCOVER
            </span>

            <h1>
                Ethiopia is<br>
                <em>extraordinary.</em>
            </h1>

            <p>
                We bring the places, stories and experiences
                of Ethiopia closer to the people who want
                to discover them.
            </p>

            <div class="ab-hero-actions">

                <a href="/discover" class="ab-button ab-button-gold">
                    EXPLORE ETHIOPIA
                    <span aria-hidden="true">↗</span>
                </a>

                <a href="#our-story" class="ab-text-link">
                    GET TO KNOW US
                    <span aria-hidden="true">↓</span>
                </a>

            </div>

        </div>

        <div class="ab-hero-bottom">

            <span>DISCOVER. EXPERIENCE. REMEMBER.</span>

            <span class="ab-hero-coordinate">
                A JOURNEY THROUGH ETHIOPIA
            </span>

        </div>

        <div class="ab-hero-side-note">
            THE BEGINNING OF SOMETHING EXTRAORDINARY
        </div>

    </section>

    <!-- BRAND INTRODUCTION -->

    <section class="ab-intro" id="our-story">

        <div class="ab-intro-label">
            <span>01</span>
            <span>OUR STORY</span>
        </div>

        <div class="ab-intro-main">

            <span class="ab-eyebrow ab-eyebrow-dark">
                MORE THAN A TRAVEL PLATFORM
            </span>

            <h2>
                Every journey begins<br>
                with a <em>discovery.</em>
            </h2>

            <p class="ab-intro-lead">
                Some places stay with you long after you leave.
                Ethiopia is one of them.
            </p>

            <p>
                A country shaped by ancient civilizations, extraordinary
                landscapes, diverse cultures and generations of stories.
                Every destination reveals something different.
            </p>

            <p>
                ETHIOPIA ÉLITE was created to bring these discoveries
                together through one thoughtfully designed tourism
                and travel platform.
            </p>

            <a href="/discover" class="ab-dark-link">
                FIND YOUR NEXT DISCOVERY
                <span aria-hidden="true">↗</span>
            </a>

        </div>

        <div class="ab-intro-image-wrap">

            <img
                src="<?= $escape($images['heritage']) ?>"
                alt="The beautiful landscapes and heritage of Ethiopia"
                loading="lazy"
            >

            <div class="ab-image-caption">
                <span>THE BEAUTY OF ETHIOPIA</span>
                <span>01 / 03</span>
            </div>

            <div class="ab-intro-image-mark">
                É
            </div>

        </div>

    </section>

    <!-- ETHIOPIA FEATURE -->

    <section class="ab-discover">

        <div class="ab-discover-heading">

            <div>
                <span class="ab-eyebrow">
                    A COUNTRY OF MANY WORLDS
                </span>

                <h2>
                    One country.<br>
                    <em>Endless discoveries.</em>
                </h2>
            </div>

            <p>
                From extraordinary historical landmarks to
                remarkable natural environments and vibrant
                traditions, Ethiopia invites you to look closer.
            </p>

        </div>

        <div class="ab-discover-grid">

            <?php foreach ($highlights as $highlight): ?>

                <article class="ab-discover-card">

                    <div class="ab-discover-image">

                        <img
                            src="<?= $escape($highlight['image']) ?>"
                            alt="<?= $escape($highlight['title']) ?>"
                            loading="lazy"
                        >

                        <span class="ab-discover-number">
                            <?= $escape($highlight['number']) ?>
                        </span>

                        <span class="ab-discover-overlay"></span>

                    </div>

                    <div class="ab-discover-card-content">

                        <span class="ab-card-category">
                            <?= $escape($highlight['category']) ?>
                        </span>

                        <h3>
                            <?= $escape($highlight['title']) ?>
                        </h3>

                        <p>
                            <?= $escape($highlight['description']) ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="ab-discover-footer">
            <span>THE LAND OF ORIGINS</span>
            <a href="/discover">
                DISCOVER MORE OF ETHIOPIA
                <span aria-hidden="true">↗</span>
            </a>
        </div>

    </section>

    <!-- OUR PURPOSE -->

    <section class="ab-purpose">

        <div class="ab-purpose-image">

            <img
                src="<?= $escape($images['mountains']) ?>"
                alt="The dramatic Ethiopian highlands"
                loading="lazy"
            >

            <div class="ab-purpose-image-label">
                <span>EXPLORE BEYOND THE EXPECTED</span>
            </div>

        </div>

        <div class="ab-purpose-content">

            <span class="ab-eyebrow">
                02 — WHY WE EXIST
            </span>

            <h2>
                Making Ethiopia<br>
                easier to <em>discover.</em>
            </h2>

            <p class="ab-purpose-lead">
                Inspiration should lead somewhere.
                Discovery should open possibilities.
            </p>

            <p>
                Planning a journey involves finding destinations,
                understanding experiences and bringing useful
                information together.
            </p>

            <p>
                Our purpose is to make that process more connected.
                ETHIOPIA ÉLITE brings destination discovery,
                travel experiences and planning resources into
                one accessible digital destination.
            </p>

            <a href="/plan-your-visit" class="ab-button ab-button-outline">
                START PLANNING
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </section>

    <!-- WHAT WE OFFER -->

    <section class="ab-platform">

        <div class="ab-platform-heading">

            <span class="ab-eyebrow ab-eyebrow-dark">
                03 — THE ETHIOPIA ÉLITE EXPERIENCE
            </span>

            <h2>
                Everything begins<br>
                with <em>exploration.</em>
            </h2>

            <p>
                A connected way to discover places, find inspiration
                and prepare for your next journey.
            </p>

        </div>

        <div class="ab-platform-grid">

            <?php foreach ($pillars as $pillar): ?>

                <article class="ab-platform-card">

                    <div class="ab-platform-card-top">

                        <span class="ab-platform-number">
                            <?= $escape($pillar['number']) ?>
                        </span>

                        <img
                            src="/assets/images/icons/<?= $escape($pillar['icon']) ?>"
                            alt=""
                            loading="lazy"
                        >

                    </div>

                    <h3>
                        <?= $escape($pillar['title']) ?>
                    </h3>

                    <p>
                        <?= $escape($pillar['description']) ?>
                    </p>

                    <a href="<?= $escape($pillar['link']) ?>">
                        <?= $escape($pillar['link_text']) ?>
                        <span aria-hidden="true">↗</span>
                    </a>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- OUR VISION -->

    <section class="ab-vision">

        <div class="ab-vision-background"></div>

        <div class="ab-vision-inner">

            <span class="ab-eyebrow">
                04 — OUR VISION
            </span>

            <span class="ab-vision-quote-mark" aria-hidden="true">
                “
            </span>

            <h2>
                To bring the beauty,<br>
                heritage and possibilities<br>
                of Ethiopia <em>closer to the world.</em>
            </h2>

            <div class="ab-vision-bottom">
                <span>OUR VISION FOR THE FUTURE</span>
                <span>ETHIOPIA ÉLITE</span>
            </div>

        </div>

    </section>

    <!-- OUR VALUES -->

    <section class="ab-values">

        <div class="ab-values-heading">

            <span class="ab-eyebrow ab-eyebrow-dark">
                05 — WHAT GUIDES US
            </span>

            <h2>
                Built on values.<br>
                Driven by <em>discovery.</em>
            </h2>

            <p>
                The principles behind the experience we are building
                and the way we believe Ethiopia should be discovered.
            </p>

        </div>

        <div class="ab-values-list">

            <?php foreach ($values as $value): ?>

                <article class="ab-value-item">

                    <span class="ab-value-number">
                        <?= $escape($value['number']) ?>
                    </span>

                    <div class="ab-value-copy">

                        <h3>
                            <?= $escape($value['title']) ?>
                        </h3>

                        <p>
                            <?= $escape($value['description']) ?>
                        </p>

                    </div>

                    <span class="ab-value-arrow" aria-hidden="true">
                        ↗
                    </span>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- FINAL CTA -->

    <section class="ab-final">

        <img
            src="<?= $escape($images['hero']) ?>"
            alt=""
            class="ab-final-image"
            loading="lazy"
        >

        <div class="ab-final-overlay"></div>

        <div class="ab-final-content">

            <span class="ab-eyebrow">
                YOUR STORY IS WAITING
            </span>

            <h2>
                Come closer<br>
                to <em>extraordinary.</em>
            </h2>

            <p>
                Discover the places. Explore the experiences.
                Let Ethiopia become part of your story.
            </p>

            <div class="ab-final-actions">

                <a href="/discover" class="ab-button ab-button-gold">
                    DISCOVER ETHIOPIA
                    <span aria-hidden="true">↗</span>
                </a>

                <a href="/contact" class="ab-final-contact">
                    GET IN TOUCH
                </a>

            </div>

        </div>

        <div class="ab-final-footer">
            <span>ETHIOPIA ÉLITE</span>
            <span>DISCOVER · EXPERIENCE · EXPLORE</span>
        </div>

    </section>

</main>