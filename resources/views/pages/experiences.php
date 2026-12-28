<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Experiences
 * Curated editorial layout with explicitly matched local images.
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$imageBase = '/assets/images/';

/*
|--------------------------------------------------------------------------
| Exact destination image mapping
|--------------------------------------------------------------------------
| These filenames are taken from your supplied asset list.
| Add or adjust a slug here when you add another destination.
*/

$destinationImages = [
    'addis-ababa' => 'addis_detail1.jpg',
    'addis' => 'addis_detail1.jpg',
    'axum' => 'aksum_1.jpg',
    'aksum' => 'aksum_1.jpg',
    'lalibela' => 'lalibela_1.jpg',
    'simien-mountains' => 'simien-mountains-landscape-4.avif',
    'simien' => 'simien-mountains-landscape-4.avif',
    'bale-mountains' => 'bale-mountains-national-park-sanetti-plateau.avif',
    'bale' => 'bale-mountains-national-park-sanetti-plateau.avif',
    'danakil-depression' => 'Danakil-Depression-23.avif',
    'danakil' => 'Danakil-Depression-23.avif',
    'lake-langano' => 'Boats-in-lake-langano.avif',
    'langano' => 'Boats-in-lake-langano.avif',
    'lake-tana' => 'lake-tana-bahir-dar-ethiopia.avif',
    'bahir-dar' => 'Bahir-Dar-Gallery-2.avif',
    'blue-nile' => 'blue-nile-falls-1.avif',
    'gondar' => 'fasil-ghebbi-royal-enclosure-gondar.avif',
    'harar' => 'Harar-Wall.avif',
    'harar-jugol' => 'Harar-Wall.avif',
    'omo-valley' => 'Omo-gallery.avif',
    'omo' => 'Omo-gallery.avif',
    'wenchi-crater-lake' => 'wanchi_1.jpg',
    'wenchi' => 'wanchi_1.jpg',
    'entoto' => 'Addis-Mount-Entoto-2-1.avif',
    'irecha' => 'Fichee-Chambalaalla1.jpg',
    'gadaa-system' => 'gadaa_system_1792899704.jpg',
    'konso' => 'konso1.jpg',
    'ertale' => 'ertale1.jpg',
    'gheralta' => 'Tigray-Gheralta-View.avif',
    'debre-libanos' => 'debrelib1.jpg',
    'sof-omar-cave' => 'sofumer_1.jpg',
    'sof-omar' => 'sofumer_1.jpg',
    'bishoftu' => 'bishoftu1.jpg',
    'tiya' => 'tiya_1.jpg',
    'meskel' => 'Meskel-Square-addis-ababa.avif',
    'timkat' => 'timket1.jpg',
    'gambella' => 'Gambella-camp-from-aerial.avif',
    'cradle-of-humanity' => 'cradleofhuman1.jpg',
];

$defaultImage = 'hero-ethiopia.jpg';

/*
|--------------------------------------------------------------------------
| Image matching
|--------------------------------------------------------------------------
*/

$normalise = static function (string $value): string {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
};

$destinationImage = static function (
    string $slug,
    string $name = ''
) use ($destinationImages, $normalise, $defaultImage): string {

    $slug = $normalise($slug);
    $name = $normalise($name);

    $combined = $slug . ' ' . $name;

    foreach ($destinationImages as $key => $filename) {
        if (
            $slug === $key ||
            $name === $key ||
            str_contains($combined, $key)
        ) {
            return $filename;
        }
    }

    return $defaultImage;
};

$experienceDestinations = is_array($experienceDestinations ?? null)
    ? $experienceDestinations
    : [];

$tours = is_array($publicTours ?? null)
    ? $publicTours
    : [];

$experienceCards = [];
$totalExperiences = 0;

foreach ($experienceDestinations as $slug => $destination) {
    if (!is_array($destination)) {
        continue;
    }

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

    $name = (string) ($destination['name'] ?? 'Destination');

    $totalExperiences += count($activities);

    $experienceCards[] = [
        'slug' => (string) $slug,
        'destination' => $destination,
        'activities' => $activities,
        'image' => $destinationImage((string) $slug, $name),
    ];
}

$destinationCount = count($experienceCards);
$tourCount = count($tours);

$featuredDestination = $experienceCards[0] ?? null;

$heroName = $featuredDestination !== null
    ? (string) ($featuredDestination['destination']['name'] ?? 'Ethiopia')
    : 'Ethiopia';

$heroSlug = $featuredDestination !== null
    ? $featuredDestination['slug']
    : '';

$heroImage = $featuredDestination !== null
    ? $featuredDestination['image']
    : $defaultImage;

$validTours = array_values(array_filter(
    $tours,
    static fn ($tour): bool =>
        is_array($tour) && (int) ($tour['id'] ?? 0) > 0
));

$featuredTour = $validTours[0] ?? null;
$otherTours = array_slice($validTours, 1);

$pricingUnitLabel = static function ($unit): string {
    $unit = strtolower(trim((string) $unit));

    return match ($unit) {
        'per_person' => 'per person',
        'per_group' => 'per group',
        'per_day' => 'per day',
        'per_night' => 'per night',
        'per_vehicle' => 'per vehicle',
        'per_package' => 'per package',
        default => $unit !== '' ? str_replace('_', ' ', $unit) : '',
    };
};

$formatPrice = static function ($price): string {
    return is_numeric($price)
        ? number_format((float) $price, 2)
        : '';
};

/*
|--------------------------------------------------------------------------
| Match tour images to their destination
|--------------------------------------------------------------------------
| We intentionally do not use the tour's generic database image.
*/

$tourImage = static function (array $tour) use (
    $destinationImage,
    $defaultImage
): string {

    $destination = trim((string) (
        $tour['destination_name']
        ?? $tour['destination']
        ?? ''
    ));

    $name = trim((string) (
        $tour['service_name']
        ?? $tour['name']
        ?? ''
    ));

    $matched = $destinationImage($destination, $name);

    return $matched !== $defaultImage
        ? $matched
        : $defaultImage;
};

?>

<link rel="stylesheet" href="/assets/css/experience.css">

<div class="experiences-page">

    <!-- =====================================================
         HERO
    ====================================================== -->

    <section class="experience-hero">

        <img
            class="experience-hero-background"
            src="<?= $escape($imageBase . $heroImage) ?>"
            alt="<?= $escape($heroName) ?>"
            fetchpriority="high"
        >

        <div class="experience-hero-overlay"></div>

        <div class="experience-hero-topline">
        </div>

        <div class="experience-hero-content">


            <h1>
                Unforgettable moments.<br>
                <em>Extraordinary Ethiopia.</em>
            </h1>

            <p class="experience-hero-description">
                Discover remarkable landscapes, timeless traditions
                and extraordinary experiences across Ethiopia.
            </p>

            <div class="experience-hero-buttons">

                <a
                    href="#experience-highlights"
                    class="experience-button experience-button-light"
                >
                    Explore experiences <span>↗</span>
                </a>

                <a
                    href="/discover"
                    class="experience-hero-text-link"
                >
                    Discover destinations <span>→</span>
                </a>

            </div>

        </div>

        <div class="experience-hero-bottom">

            <div class="experience-hero-note">

                <span class="experience-note-label">
                    YOUR NEXT ADVENTURE
                </span>

                <h2><?= $escape($heroName) ?></h2>

                <a
                    href="<?= $heroSlug !== ''
                        ? '/discover/' . rawurlencode($heroSlug)
                        : '/discover' ?>"
                >
                    Explore destination <span>↗</span>
                </a>

            </div>

            <div class="experience-hero-preview">

                <?php foreach (array_slice($experienceCards, 0, 3) as $card): ?>

                    <?php
                    $previewName = (string) (
                        $card['destination']['name'] ?? 'Destination'
                    );
                    ?>

                    <a
                        href="/discover/<?= rawurlencode($card['slug']) ?>"
                        class="experience-hero-preview-card"
                    >

                        <img
                            src="<?= $escape($imageBase . $card['image']) ?>"
                            alt="<?= $escape($previewName) ?>"
                            loading="lazy"
                        >

                        <span><?= $escape($previewName) ?></span>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

        <a
            href="#experience-highlights"
            class="experience-hero-scroll"
        >
            <span></span>
            SCROLL TO DISCOVER
        </a>

    </section>



<!-- =====================================================
     SECTION 01 — INFINITE EXPERIENCE GALLERY
====================================================== -->

<section
    class="experience-highlights"
    id="experience-highlights"
>

    <div class="experience-section-heading">

        <div class="experience-section-kicker">
            <span>01</span>
            <span>EXPERIENCES ACROSS ETHIOPIA</span>
        </div>

        <h2>
            Unforgettable moments in the<br>
            heart of <em>Ethiopia.</em>
        </h2>

        <p>
            Explore extraordinary landscapes, discover ancient
            cultures and create memories in places unlike anywhere else.
        </p>

    </div>

    <?php if ($experienceCards !== []): ?>

        <div
            class="experience-gallery-shell"
            data-experience-gallery
            data-experience-marquee
        >

            <div class="experience-gallery-toolbar">

                <span>
                    EXPLORE ETHIOPIA · MOVE THROUGH THE EXTRAORDINARY
                </span>


            </div>

            <div
                class="experience-gallery-viewport"
                data-gallery-viewport
            >

                <div
                    class="experience-gallery-track"
                    data-gallery-track
                >

                    <?php for ($copy = 0; $copy < 2; $copy++): ?>

                        <div
                            class="experience-gallery-set"
                            <?= $copy === 1 ? 'aria-hidden="true"' : '' ?>
                        >

                            <?php foreach ($experienceCards as $index => $card): ?>

                                <?php
                                $destination = $card['destination'];

                                $destinationName = (string) (
                                    $destination['name'] ?? 'Destination'
                                );

                                $category = (string) (
                                    $destination['category'] ?? 'ETHIOPIA'
                                );

                                $activity = $card['activities'][0] ?? '';

                                $activityText = is_array($activity)
                                    ? (string) ($activity['content'] ?? '')
                                    : (string) $activity;

                                $activityText = trim($activityText);
                                ?>

                                <a
                                    href="/discover/<?= rawurlencode($card['slug']) ?>"
                                    class="experience-gallery-card <?= $index === 1 ? 'is-featured' : '' ?>"
                                    <?= $copy === 1 ? 'tabindex="-1"' : '' ?>
                                >

                                    <img
                                        src="<?= $escape($imageBase . $card['image']) ?>"
                                        alt="<?= $escape($destinationName) ?>"
                                        loading="lazy"
                                    >

                                    <span class="experience-gallery-overlay"></span>

                                    <span class="experience-gallery-number">
                                        <?= str_pad(
                                            (string) ($index + 1),
                                            2,
                                            '0',
                                            STR_PAD_LEFT
                                        ) ?>
                                    </span>

                                    <span class="experience-gallery-content">

                                <small class="experience-category">
                                    <img
                                        src="/assets/images/icons/map-pin.svg"
                                        alt=""
                                        class="experience-icon experience-location-icon"
                                    >
                                    <?= $escape($category) ?>
                                </small>

                                        <strong>
                                            <?= $escape($destinationName) ?>
                                        </strong>

                                        <?php if ($activityText !== ''): ?>

                                            <span class="experience-gallery-description">
                                                <?= $escape(
                                                    mb_strimwidth(
                                                        $activityText,
                                                        0,
                                                        90,
                                                        '...'
                                                    )
                                                ) ?>
                                            </span>

                                        <?php endif; ?>

                                        <span class="experience-gallery-link">
                                            EXPLORE DESTINATION <b>↗</b>
                                        </span>

                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    <?php endfor; ?>

                </div>

            </div>

            <div class="experience-gallery-footer">

                <span>
                    <?= number_format($destinationCount) ?> destinations
                    <span>·</span>
                    <?= number_format($totalExperiences) ?> experiences
                </span>

                <a href="/discover">
                    VIEW ALL DESTINATIONS <span>↗</span>
                </a>

            </div>

        </div>

    <?php else: ?>

        <div class="experience-empty-state">

            <h3>New experiences are on the way.</h3>

            <p>
                Explore our destinations while we prepare more adventures.
            </p>

            <a href="/discover">
                Discover Ethiopia ↗
            </a>

        </div>

    <?php endif; ?>

</section>



    <!-- =====================================================
         SECTION 02 — TOURS AND PACKAGES
    ====================================================== -->

    <section
        class="experience-tours"
        id="tours-packages"
    >

        <div class="experience-section-heading">

            <div class="experience-section-kicker">
                <span>02</span>
                <span>CURATED FOR EVERY TRAVELLER</span>
            </div>

            <h2>
                Discover the best Ethiopian adventures<br>
                for <em>every kind of traveller.</em>
            </h2>

            <p>
                Carefully curated tour packages for every traveller,
                whether you're chasing scenic views, cultural traditions
                or extraordinary adventures.
            </p>

        </div>

        <?php if ($featuredTour !== null): ?>

            <?php
            $featuredId = (int) $featuredTour['id'];

            $featuredName = trim((string) (
                $featuredTour['service_name'] ?? 'Ethiopian adventure'
            ));

            $featuredImageName = $tourImage($featuredTour);

            $featuredPrice = $featuredTour['starting_price'] ?? null;

            $featuredCurrency = strtoupper(trim((string) (
                $featuredTour['price_currency'] ?? 'ETB'
            )));

            $featuredHasPrice = is_numeric($featuredPrice)
                && (float) $featuredPrice > 0;

            $featuredType = strtolower(trim((string) (
                $featuredTour['service_type'] ?? 'tour'
            )));

            $featuredDescription = trim((string) (
                $featuredTour['description'] ?? ''
            ));
            ?>

            <div class="experience-tour-layout">

                <!-- LARGE FEATURED TOUR -->

                <article class="experience-tour-featured">

                    <a
                        href="/tours/show?id=<?= $featuredId ?>"
                        class="experience-tour-featured-image"
                    >

                        <img
                            src="<?= $escape($imageBase . $featuredImageName) ?>"
                            alt="<?= $escape($featuredName) ?>"
                            loading="lazy"
                        >

                        <span class="experience-tour-image-shade"></span>

                        <span class="experience-tour-featured-label">
                            FEATURED EXPERIENCE
                        </span>

                        <span class="experience-tour-featured-content">

                            <small>
                                <?= $featuredType === 'package'
                                    ? 'CURATED TRAVEL PACKAGE'
                                    : 'GUIDED ETHIOPIAN ADVENTURE' ?>
                            </small>

                            <strong>
                                <?= $escape($featuredName) ?>
                            </strong>

                            <?php if ($featuredDescription !== ''): ?>
                                <span>
                                    <?= $escape(
                                        mb_strimwidth(
                                            $featuredDescription,
                                            0,
                                            140,
                                            '...'
                                        )
                                    ) ?>
                                </span>
                            <?php endif; ?>

                            <b>DISCOVER EXPERIENCE ↗</b>

                        </span>

                    </a>

                    <div class="experience-tour-featured-footer">

                        <span>
                            <?= $featuredHasPrice
                                ? 'From ' . $escape($featuredCurrency) . ' ' .
                                    $formatPrice($featuredPrice) . ' / person'
                                : 'Explore pricing and details' ?>
                        </span>

                        <a href="/tours/show?id=<?= $featuredId ?>">
                            VIEW EXPERIENCE ↗
                        </a>

                    </div>

                </article>


                <!-- SMALLER TOUR CARDS -->

                <div class="experience-tour-grid">

                    <?php foreach ($otherTours as $tour): ?>

                        <?php
                        $tourId = (int) $tour['id'];

                        $name = trim((string) (
                            $tour['service_name'] ?? 'Tour experience'
                        ));

                        $description = trim((string) (
                            $tour['description'] ?? ''
                        ));

                        $image = $tourImage($tour);

                        $serviceType = strtolower(trim((string) (
                            $tour['service_type'] ?? 'tour'
                        )));

                        $price = $tour['starting_price'] ?? null;

                        $currency = strtoupper(trim((string) (
                            $tour['price_currency'] ?? 'ETB'
                        )));

                        $unit = $pricingUnitLabel(
                            $tour['pricing_unit'] ?? ''
                        );

                        $hasPrice = is_numeric($price)
                            && (float) $price > 0;

                        $destinationName = trim((string) (
                            $tour['destination_name'] ?? ''
                        ));
                        ?>

                        <article class="experience-tour-card">

                            <a
                                href="/tours/show?id=<?= $tourId ?>"
                                class="experience-tour-card-image"
                            >

                                <img
                                    src="<?= $escape($imageBase . $image) ?>"
                                    alt="<?= $escape($name) ?>"
                                    loading="lazy"
                                >

                                <span>
                                    <?= $serviceType === 'package'
                                        ? 'TRAVEL PACKAGE'
                                        : 'GUIDED TOUR' ?>
                                </span>

                            </a>

                            <div class="experience-tour-card-body">

                                <?php if ($destinationName !== ''): ?>
                                <small class="experience-tour-location">
                                    <img
                                        src="/assets/images/icons/map-pin.svg"
                                        alt=""
                                        class="experience-icon"
                                    >
                                    <?= $escape($destinationName) ?>
                                </small>
                                <?php endif; ?>

                                <h3>
                                    <a href="/tours/show?id=<?= $tourId ?>">
                                        <?= $escape($name) ?>
                                    </a>
                                </h3>

                                <?php if ($description !== ''): ?>
                                    <p>
                                        <?= $escape(
                                            mb_strimwidth($description, 0, 110, '...')
                                        ) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="experience-tour-card-footer">

                                <div class="experience-tour-price">
                                    <img
                                        src="/assets/images/icons/wallet.svg"
                                        alt=""
                                        class="experience-icon experience-price-icon"
                                    >
                                        <?php if ($hasPrice): ?>

                                            <strong>
                                                <?= $escape($currency) ?>
                                                <?= $formatPrice($price) ?>
                                            </strong>

                                            <?php if ($unit !== ''): ?>
                                                <small><?= $escape($unit) ?></small>
                                            <?php endif; ?>

                                        <?php else: ?>

                                            <strong>View pricing</strong>

                                        <?php endif; ?>

                                    </div>

                                <a href="/tours/show?id=<?= $tourId ?>">
                                    <img
                                        src="/assets/images/icons/calendar-check.svg"
                                        alt=""
                                        class="experience-icon experience-booking-icon"
                                    >
                                    Book now <span>↗</span>
                                </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

            <div class="experience-tours-bottom">

                <span>
                    <?= number_format($tourCount) ?>
                    curated tours and packages
                </span>

                <a href="/tours">
                    EXPLORE ALL TOURS <span>↗</span>
                </a>

            </div>

        <?php else: ?>

            <div class="experience-empty-state">
                <h3>New adventures are being prepared.</h3>
                <p>
                    More guided tours and travel packages across Ethiopia
                    will be available soon.
                </p>
                <a href="/discover">Explore destinations ↗</a>
            </div>

        <?php endif; ?>

    </section>


    <!-- =====================================================
         FINAL DISCOVERY
    ====================================================== -->

    <section class="experience-final">

        <div class="experience-final-background"></div>

        <div class="experience-final-content">

            <span>ETHIOPIA IS WAITING</span>

            <h2>
                Your story begins<br>
                <em>somewhere extraordinary.</em>
            </h2>

            <p>
                Discover a destination, find an experience
                and make your next journey unforgettable.
            </p>

            <a href="/discover">
                Discover Ethiopia <span>↗</span>
            </a>

        </div>

    </section>
<script src="/assets/js/experience-gallery.js" defer></script>

</div>
