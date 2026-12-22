<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Destination Detail Template
 * Destination hero first, videos below introduction,
 * categorized galleries and horizontal carousel navigation.
 */

if (!isset($destination) || !is_array($destination)) {
    throw new RuntimeException('Destination data is unavailable.');
}

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$destinationName = (string) ($destination['name'] ?? 'Ethiopia Destination');
$destinationCategory = (string) ($destination['category'] ?? 'Discover Ethiopia');
$destinationDescription = (string) ($destination['description'] ?? '');
$destinationImage = (string) ($destination['image'] ?? '');
$destinationVideo = (string) ($destination['video'] ?? '');

$destinationVideos = $destination['videos'] ?? [];

$destinationGallery = $destination['gallery'] ?? [];
$destinationGalleryCategories = $destination['gallery_categories'] ?? [];
$destinationHighlights = $destination['highlights'] ?? [];
$destinationExperiences = $destination['experiences'] ?? [];

/*
|--------------------------------------------------------------------------
| Multiple video compatibility
|--------------------------------------------------------------------------
| If a videos array exists, use it.
| Otherwise, fall back to the original single video field.
*/

if (!is_array($destinationVideos)) {
    $destinationVideos = [];
}

if (empty($destinationVideos) && $destinationVideo !== '') {
    $destinationVideos = [$destinationVideo];
}

$validVideos = [];

foreach ($destinationVideos as $video) {
    if (is_string($video) && trim($video) !== '') {
        $validVideos[] = basename(trim($video));
    }
}

$validVideos = array_values(array_unique($validVideos));

if (!is_array($destinationGallery)) {
    $destinationGallery = [];
}

if (!is_array($destinationGalleryCategories)) {
    $destinationGalleryCategories = [];
}

if (!is_array($destinationHighlights)) {
    $destinationHighlights = [];
}

if (!is_array($destinationExperiences)) {
    $destinationExperiences = [];
}

/*
|--------------------------------------------------------------------------
| Legacy gallery compatibility
|--------------------------------------------------------------------------
| Destinations without categorized galleries continue to use their
| original gallery array.
*/

if (empty($destinationGalleryCategories) && !empty($destinationGallery)) {
    $destinationGalleryCategories = [
        'attractions' => [
            'title' => 'Explore in Pictures',
            'description' => 'Discover the remarkable scenery and character of this destination.',
            'images' => $destinationGallery,
        ],
        'accommodation' => [
            'title' => 'Hotels & Accommodation',
            'description' => 'Explore places to stay during your journey.',
            'images' => [],
        ],
    ];
}

$imageBasePath = '/assets/images/';
$videoBasePath = '/assets/videos/';

?>

<article class="destination-page">

    <!-- =====================================================
         DESTINATION HERO
         First section immediately below the shared header.
         ===================================================== -->

    <section class="destination-hero">

        <?php if ($destinationImage !== ''): ?>

            <img
                class="destination-hero-image"
                src="<?= $escape($imageBasePath . basename($destinationImage)) ?>"
                alt="<?= $escape($destinationName) ?> landscape"
                fetchpriority="high"
            >

        <?php endif; ?>

        <div class="destination-hero-content">

            <nav class="destination-breadcrumb" aria-label="Breadcrumb">

                <a href="/">Home</a>

                <span aria-hidden="true">/</span>

                <a href="/discover">Discover Ethiopia</a>

                <span aria-hidden="true">/</span>

                <span><?= $escape($destinationName) ?></span>

            </nav>

            <span class="destination-hero-category">
                <?= $escape($destinationCategory) ?>
            </span>

            <h1><?= $escape($destinationName) ?></h1>

            <p class="destination-hero-description">
                <?= $escape($destinationDescription) ?>
            </p>

        </div>

    </section>


    <!-- =====================================================
         DESTINATION INTRODUCTION
         ===================================================== -->

    <section class="destination-section destination-intro">

        <span class="destination-eyebrow">
            Discover Ethiopia
        </span>

        <h2>
            Discover the story of <?= $escape($destinationName) ?>
        </h2>

        <div class="destination-intro-text">

            <p><?= $escape($destinationDescription) ?></p>

        </div>

    </section>


    <!-- =====================================================
         DESTINATION VIDEOS
         Displays all configured videos.
         Supports multiple and legacy single-video entries.
         ===================================================== -->

    <?php if (!empty($validVideos)): ?>

        <section class="destination-section destination-video-section">

            <span class="destination-eyebrow">
                Experience the Destination
            </span>

            <h2>
                Discover <?= $escape($destinationName) ?> in Motion
            </h2>

            <?php foreach ($validVideos as $videoIndex => $videoFile): ?>

                <div class="destination-video-wrapper">

                    <video
                        class="destination-video-player"
                        controls
                        playsinline
                        preload="metadata"
                        aria-label="<?= $escape($destinationName) ?> destination video <?= (int) ($videoIndex + 1) ?>"
                    >

                        <source
                            src="<?= $escape($videoBasePath . $videoFile) ?>"
                            type="video/mp4"
                        >

                        Your browser does not support HTML video.

                    </video>

                </div>

            <?php endforeach; ?>

            <p class="destination-video-caption">
                Explore the landscapes, heritage and experiences
                that make <?= $escape($destinationName) ?> remarkable.
            </p>

        </section>

    <?php endif; ?>


    <!-- =====================================================
         CATEGORIZED DESTINATION PHOTO GALLERIES
         ===================================================== -->

    <?php if (!empty($destinationGalleryCategories)): ?>

        <section class="destination-section destination-gallery-section">

            <span class="destination-eyebrow">
                Explore in Pictures
            </span>

            <h2>
                Discover <?= $escape($destinationName) ?>
            </h2>

            <?php foreach ($destinationGalleryCategories as $categoryKey => $galleryCategory): ?>

                <?php

                if (!is_array($galleryCategory)) {
                    continue;
                }

                $categoryTitle = (string) (
                    $galleryCategory['title'] ?? 'Explore More'
                );

                $categoryDescription = (string) (
                    $galleryCategory['description'] ?? ''
                );

                $categoryImages = $galleryCategory['images'] ?? [];

                if (!is_array($categoryImages)) {
                    $categoryImages = [];
                }

                $validImages = [];

                foreach ($categoryImages as $categoryImage) {
                    if (is_string($categoryImage) && trim($categoryImage) !== '') {
                        $validImages[] = basename(trim($categoryImage));
                    }
                }

                $isAccommodation = $categoryKey === 'accommodation';

                if (empty($validImages) && !$isAccommodation) {
                    continue;
                }

                ?>

                <div class="destination-gallery-category">

                    <h3><?= $escape($categoryTitle) ?></h3>

                    <?php if ($categoryDescription !== ''): ?>

                        <p><?= $escape($categoryDescription) ?></p>

                    <?php endif; ?>


                    <?php if (!empty($validImages)): ?>

                        <div class="destination-gallery-carousel">

                            <?php if (count($validImages) > 1): ?>

                                <button
                                    class="destination-gallery-arrow destination-gallery-arrow--previous"
                                    type="button"
                                    aria-label="Scroll gallery left"
                                    data-gallery-direction="previous"
                                >
                                    &#8249;
                                </button>

                            <?php endif; ?>


                            <div
                                class="destination-gallery"
                                tabindex="0"
                                aria-label="<?= $escape($categoryTitle) ?> photographs"
                            >

                                <?php foreach ($validImages as $index => $galleryImage): ?>

                                    <figure class="destination-gallery-item">

                                        <img
                                            src="<?= $escape($imageBasePath . $galleryImage) ?>"
                                            alt="<?= $escape($destinationName) ?> — <?= $escape($categoryTitle) ?> photograph <?= (int) ($index + 1) ?>"
                                            loading="lazy"
                                        >

                                    </figure>

                                <?php endforeach; ?>

                            </div>


                            <?php if (count($validImages) > 1): ?>

                                <button
                                    class="destination-gallery-arrow destination-gallery-arrow--next"
                                    type="button"
                                    aria-label="Scroll gallery right"
                                    data-gallery-direction="next"
                                >
                                    &#8250;
                                </button>

                            <?php endif; ?>

                        </div>

                    <?php elseif ($isAccommodation): ?>

                        <div class="destination-gallery-empty">

                            Accommodation photographs for
                            <?= $escape($destinationName) ?>
                            will be added soon.

                        </div>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </section>

    <?php endif; ?>


    <!-- =====================================================
         DESTINATION HIGHLIGHTS
         ===================================================== -->

    <?php if (!empty($destinationHighlights)): ?>

        <section class="destination-section destination-highlights">

            <span class="destination-eyebrow">
                Places Worth Discovering
            </span>

            <h2>
                Highlights of <?= $escape($destinationName) ?>
            </h2>

            <div class="destination-content-grid">

                <?php foreach ($destinationHighlights as $index => $highlight): ?>

                    <?php if (!is_string($highlight) || $highlight === ''): ?>
                        <?php continue; ?>
                    <?php endif; ?>

                    <article class="destination-content-card">

                        <span class="destination-card-number">
                            <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                        </span>

                        <h3><?= $escape($highlight) ?></h3>

                        <p>
                            Discover this remarkable part of
                            <?= $escape($destinationName) ?>
                            and explore its unique heritage and character.
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>


    <!-- =====================================================
         DESTINATION EXPERIENCES
         ===================================================== -->

    <?php if (!empty($destinationExperiences)): ?>

        <section class="destination-section destination-experiences">

            <span class="destination-eyebrow">
                Make Your Journey Memorable
            </span>

            <h2>
                Experiences in <?= $escape($destinationName) ?>
            </h2>

            <div class="destination-content-grid">

                <?php foreach ($destinationExperiences as $index => $experience): ?>

                    <?php if (!is_string($experience) || $experience === ''): ?>
                        <?php continue; ?>
                    <?php endif; ?>

                    <article class="destination-content-card">

                        <span class="destination-card-number">
                            <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                        </span>

                        <h3>
                            Experience <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                        </h3>

                        <p><?= $escape($experience) ?></p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>


    <!-- =====================================================
         PLAN YOUR VISIT
         ===================================================== -->

    <section class="destination-cta">

        <span class="destination-eyebrow">
            Your Ethiopian Journey
        </span>

        <h2>
            Your journey to <?= $escape($destinationName) ?> begins here.
        </h2>

        <p>
            Start planning an unforgettable experience and discover
            the extraordinary beauty of Ethiopia.
        </p>

        <a
            class="destination-cta-link"
            href="/plan-your-visit"
        >
            Plan Your Visit
        </a>

    </section>

</article>



<!-- =========================================================
     HORIZONTAL GALLERY NAVIGATION
     ========================================================= -->

<script>
document.querySelectorAll('.destination-gallery-carousel').forEach(function (carousel) {

    const gallery = carousel.querySelector('.destination-gallery');

    const previousButton = carousel.querySelector(
        '[data-gallery-direction="previous"]'
    );

    const nextButton = carousel.querySelector(
        '[data-gallery-direction="next"]'
    );

    if (!gallery) {
        return;
    }

    function scrollGallery(direction) {

        const firstImage = gallery.querySelector(
            '.destination-gallery-item'
        );

        if (!firstImage) {
            return;
        }

        // Calculate the actual image width and CSS gap.
        const imageWidth = firstImage.getBoundingClientRect().width;

        const galleryStyles = window.getComputedStyle(gallery);

        const gap = parseFloat(galleryStyles.columnGap) || 0;

        const scrollDistance = imageWidth + gap;

        // Respect the visitor's reduced-motion preference.
        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        gallery.scrollBy({
            left: direction * scrollDistance,
            behavior: reducedMotion ? 'auto' : 'smooth'
        });
    }

    // Previous photograph
    if (previousButton) {
        previousButton.addEventListener('click', function () {
            scrollGallery(-1);
        });
    }

    // Next photograph
    if (nextButton) {
        nextButton.addEventListener('click', function () {
            scrollGallery(1);
        });
    }

});
</script>