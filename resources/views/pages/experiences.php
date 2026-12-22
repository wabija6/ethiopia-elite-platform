<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Experiences
 */

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$imageUrl = static function (string $image): string {
    $image = trim($image);

    if ($image === '') {
        return '/assets/images/hero-ethiopia.jpg';
    }

    if (filter_var($image, FILTER_VALIDATE_URL)) {
        return $image;
    }

    if (str_starts_with($image, '/')) {
        return $image;
    }

    return '/assets/images/' . ltrim($image, '/');
};

$experienceCards = [];
$totalExperiences = 0;

foreach ($experienceDestinations as $slug => $destination) {
    $activities = $destination['experiences'] ?? [];

    if (!is_array($activities)) {
        continue;
    }

    $activities = array_values(array_filter(
        $activities,
        static function ($activity): bool {
            $content = is_array($activity)
                ? ($activity['content'] ?? '')
                : $activity;

            return is_string($content) && trim($content) !== '';
        }
    ));

    if ($activities === []) {
        continue;
    }

    $totalExperiences += count($activities);

    $experienceCards[] = [
        'slug' => (string) $slug,
        'destination' => $destination,
        'activities' => $activities,
    ];
}

$destinationCount = count($experienceCards);
$heroImage = '/assets/images/hero-ethiopia.jpg';

?>

<main class="experiences-page">

    <!-- HERO -->
    <section class="experiences-hero">

        <img
            class="experiences-hero-image"
            src="<?= $escape($heroImage) ?>"
            alt="Landscape of Ethiopia"
            fetchpriority="high"
        >

        <div class="experiences-hero-shade" aria-hidden="true"></div>

        <div class="experiences-hero-content">

            <p class="experiences-eyebrow">Discover Ethiopia</p>

            <h1>
                Experience <em>Ethiopia.</em>
            </h1>

            <p class="experiences-hero-lead">
                From mountain paths and ancient places of worship
                to lakeside towns and living cultural traditions,
                discover the many ways to experience Ethiopia.
            </p>

            <div class="experiences-hero-actions">

                <a href="#experience-collection" class="exp-btn exp-btn-primary">
                    Explore experiences
                    <span aria-hidden="true">↓</span>
                </a>

                <a href="/discover" class="exp-btn exp-btn-ghost">
                    Discover destinations
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="experiences-intro">

        <div class="experiences-intro-grid">

            <div>

                <p class="experiences-eyebrow experiences-eyebrow-dark">
                    Beyond the familiar
                </p>

                <h2>
                    There is more to <em>discover.</em>
                </h2>

            </div>

            <div class="experiences-intro-copy">

                <p>
                    Every part of Ethiopia has its own character.
                    Explore the places, activities and traditions
                    that make each destination worth visiting.
                </p>

                <a href="/discover" class="exp-inline-link">
                    Explore all destinations
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </div>

    </section>


    <!-- EXPERIENCE COLLECTION -->
    <section
        class="experience-collection"
        id="experience-collection"
    >

        <div class="experience-collection-header">

            <div>

                <p class="experiences-eyebrow experiences-eyebrow-dark">
                    Explore by destination
                </p>

                <h2>
                    Find your <em>experience.</em>
                </h2>

            </div>

            <dl class="experience-stats" aria-label="Collection totals">

                <div>
                    <dt>Experiences</dt>
                    <dd><?= number_format($totalExperiences) ?></dd>
                </div>

                <span aria-hidden="true">/</span>

                <div>
                    <dt>Destinations</dt>
                    <dd><?= number_format($destinationCount) ?></dd>
                </div>

            </dl>

        </div>


        <?php if ($experienceCards !== []): ?>

            <div class="experience-destination-grid">

                <?php foreach ($experienceCards as $index => $card): ?>

                    <?php
                    $destination = $card['destination'];
                    $slug = $card['slug'];
                    $activities = $card['activities'];

                    $activityCount = count($activities);
                    $previewActivities = array_slice($activities, 0, 4);

                    $remainingCount = max(
                        0,
                        $activityCount - count($previewActivities)
                    );

                    $image = $imageUrl(
                        (string) ($destination['image'] ?? '')
                    );

                    $destinationUrl = '/discover/' . rawurlencode($slug);

                    $destinationName = (string) (
                        $destination['name'] ?? 'Destination'
                    );

                    $destinationCategory = (string) (
                        $destination['category'] ?? 'Destination'
                    );

                    $description = trim(
                        (string) ($destination['description'] ?? '')
                    );
                    ?>

                    <article class="experience-card">

                        <a
                            class="experience-card-media"
                            href="<?= $escape($destinationUrl) ?>"
                            aria-label="Explore <?= $escape($destinationName) ?>"
                        >

                            <img
                                src="<?= $escape($image) ?>"
                                alt="<?= $escape($destinationName) ?>"
                                loading="lazy"
                            >

                        </a>


                        <div class="experience-card-body">

                            <div class="experience-card-meta">

                                <span>
                                    <?= str_pad(
                                        (string) ($index + 1),
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </span>

                                <span>
                                    <?= $escape($destinationCategory) ?>
                                </span>

                                <span>
                                    <?= number_format($activityCount) ?>
                                    <?= $activityCount === 1
                                        ? 'experience'
                                        : 'experiences' ?>
                                </span>

                            </div>


                            <h3>

                                <a href="<?= $escape($destinationUrl) ?>">
                                    <?= $escape($destinationName) ?>
                                </a>

                            </h3>


                            <?php if ($description !== ''): ?>

                                <p class="experience-card-summary">
                                    <?= $escape($description) ?>
                                </p>

                            <?php endif; ?>


                            <ul class="experience-card-activities">

                                <?php foreach ($previewActivities as $activity): ?>

                                    <?php
                                    $activityText = is_array($activity)
                                        ? (string) ($activity['content'] ?? '')
                                        : (string) $activity;
                                    ?>

                                    <li>
                                        <?= $escape(trim($activityText)) ?>
                                    </li>

                                <?php endforeach; ?>

                            </ul>


                            <div class="experience-card-footer">

                                <?php if ($remainingCount > 0): ?>

                                    <span class="experience-card-more">
                                        +<?= number_format($remainingCount) ?> more
                                    </span>

                                <?php else: ?>

                                    <span></span>

                                <?php endif; ?>


                                <a
                                    href="<?= $escape($destinationUrl) ?>"
                                    class="exp-inline-link"
                                >
                                    Explore destination
                                    <span aria-hidden="true">↗</span>
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="experiences-empty">

                <p class="experiences-eyebrow experiences-eyebrow-dark">
                    Experiences
                </p>

                <h3>More experiences are on the way.</h3>

                <p>
                    In the meantime, explore the destinations
                    already featured on ETHIOPIA ÉLITE.
                </p>

                <a href="/discover" class="exp-inline-link">
                    Explore destinations
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        <?php endif; ?>

    </section>


    <!-- CLOSING -->
    <section class="experiences-closing">

        <div class="experiences-closing-inner">

            <p class="experiences-eyebrow experiences-eyebrow-dark">
                Start exploring
            </p>

            <h2>
                Your next destination is <em>waiting.</em>
            </h2>

            <p>
                Take a closer look at Ethiopia's destinations
                and find a place that speaks to you.
            </p>

            <a href="/discover" class="exp-btn exp-btn-primary">
                Discover Ethiopia
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </section>

</main>
