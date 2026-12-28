<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * Premium Destination Experience
 *
 * 1. Cinematic YouTube destination hero.
 * 2. Destination photography gallery.
 * 3. Editorial destination story.
 * 4. Featured destination photograph.
 * 5. Destination rating summary.
 * 6. Customer review experience.
 * 7. Destination highlights.
 * 8. Destination experiences.
 * 9. Plan your visit.
 *
 * Destination pages use YouTube videos only.
 * Local MP4 videos remain reserved for the homepage.
 */

if (!isset($destination) || !is_array($destination)) {
    throw new RuntimeException('Destination data is unavailable.');
}

/*
|--------------------------------------------------------------------------
| HTML ESCAPING
|--------------------------------------------------------------------------
*/

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

/*
|--------------------------------------------------------------------------
| DESTINATION INFORMATION
|--------------------------------------------------------------------------
*/

$destinationName = (string) (
    $destination['name'] ?? 'Ethiopia Destination'
);

$destinationCategory = (string) (
    $destination['category'] ?? 'Discover Ethiopia'
);

$destinationDescription = (string) (
    $destination['description'] ?? ''
);

$destinationImage = (string) (
    $destination['image'] ?? ''
);

$destinationSlug = strtolower(trim((string) (
    $destination['slug'] ?? ''
)));

$imageBasePath = '/assets/images/';

/*
|--------------------------------------------------------------------------
| YOUTUBE DESTINATION HERO VIDEOS
|--------------------------------------------------------------------------
*/

$heroVideoMap = [
    'simien-mountains' => '2SrvuNBKO0A',
    'simien' => '2SrvuNBKO0A',

    'bale-mountains' => 'dIXaqQ_PgG0',
    'bale' => 'dIXaqQ_PgG0',

    'irecha' => 'X2p14i8xorg',

    'lake-langano' => 'oJuhlhRBElQ',
    'langano' => 'oJuhlhRBElQ',

    'gadaa-system' => 'BOc6uD5CW98',
    'gadaa-cultural-heritage' => 'BOc6uD5CW98',

    'axum' => 'S3G5ZklLkm0',

    'harar-jugol' => 'Fwxy1Y-OdqM',
    'harar' => 'Fwxy1Y-OdqM',

    'wenchi-crater-lake' => 'Bk2QWxWWv7w',
    'wenchi' => 'Bk2QWxWWv7w',

    'omo-valley' => 'NGQrrETRmis',

    'entoto' => 'eqRH3r62hVQ',

    'gorgora-eco-resort' => 'oqmvvoDMK2Q',
    'gorgora' => 'oqmvvoDMK2Q',

    'sof-omar-cave' => 'qZuRr-CiQD0',
    'sof-omar' => 'qZuRr-CiQD0',
];

$heroVideoId = $heroVideoMap[$destinationSlug] ?? '';

$heroVideoEmbedUrl = '';

if ($heroVideoId !== '') {
    $heroVideoEmbedUrl =
        'https://www.youtube.com/embed/'
        . rawurlencode($heroVideoId)
        . '?autoplay=1'
        . '&mute=1'
        . '&controls=0'
        . '&loop=1'
        . '&playlist=' . rawurlencode($heroVideoId)
        . '&playsinline=1'
        . '&rel=0'
        . '&modestbranding=1';
}

/*
|--------------------------------------------------------------------------
| DESTINATION GALLERY DATA
|--------------------------------------------------------------------------
*/

$destinationGallery = is_array($destination['gallery'] ?? null)
    ? $destination['gallery']
    : [];

$destinationGalleryCategories = is_array(
    $destination['gallery_categories'] ?? null
)
    ? $destination['gallery_categories']
    : [];

if (
    $destinationGalleryCategories === []
    && $destinationGallery !== []
) {
    $destinationGalleryCategories = [
        'attractions' => [
            'title' => 'Destination Photography',
            'description' => '',
            'images' => $destinationGallery,
        ],
    ];
}

$galleryImages = [];
$seenGalleryImages = [];

foreach ($destinationGalleryCategories as $galleryCategory) {
    if (!is_array($galleryCategory)) {
        continue;
    }

    $categoryTitle = (string) (
        $galleryCategory['title'] ?? 'Destination Photography'
    );

    $categoryImages = $galleryCategory['images'] ?? [];

    if (!is_array($categoryImages)) {
        continue;
    }

    foreach ($categoryImages as $categoryImage) {
        if (
            !is_string($categoryImage)
            || trim($categoryImage) === ''
        ) {
            continue;
        }

        $filename = trim($categoryImage);

        if (
            $filename === ''
            || isset($seenGalleryImages[$filename])
        ) {
            continue;
        }

        $seenGalleryImages[$filename] = true;

        $galleryImages[] = [
            'file' => $filename,
            'category' => $categoryTitle,
        ];
    }
}

/*
|--------------------------------------------------------------------------
| FEATURED DESTINATION IMAGE
|--------------------------------------------------------------------------
*/

$featureImage = $destinationImage !== ''
    ? $destinationImage
    : ($galleryImages[0]['file'] ?? '');

/*
|--------------------------------------------------------------------------
| DESTINATION HIGHLIGHTS AND EXPERIENCES
|--------------------------------------------------------------------------
*/

$destinationHighlights = is_array(
    $destination['highlights'] ?? null
)
    ? $destination['highlights']
    : [];

$destinationExperiences = is_array(
    $destination['experiences'] ?? null
)
    ? $destination['experiences']
    : [];

/*
|--------------------------------------------------------------------------
| REVIEW SUMMARY
|--------------------------------------------------------------------------
*/

$reviewSummary = is_array($ratingSummary ?? null)
    ? $ratingSummary
    : [
        'average' => 0,
        'total' => 0,
        'distribution' => [],
    ];

$reviewList = is_array($approvedReviews ?? null)
    ? $approvedReviews
    : [];

$reviewCount = max(
    0,
    (int) ($reviewSummary['total'] ?? 0)
);

$averageRating = (float) (
    $reviewSummary['average'] ?? 0
);

$averageRating = max(
    0,
    min(5, $averageRating)
);

$ratingDistribution = is_array(
    $reviewSummary['distribution'] ?? null
)
    ? $reviewSummary['distribution']
    : [];

/*
|--------------------------------------------------------------------------
| CUSTOMER REVIEW FORM DATA
|--------------------------------------------------------------------------
*/

$existingCustomerReview = is_array($customerReview ?? null)
    ? $customerReview
    : [];

$reviewFormError = is_string($reviewError ?? null)
    ? $reviewError
    : '';

$reviewFormSuccess = is_string($reviewSuccess ?? null)
    ? $reviewSuccess
    : '';

$hasJustSubmitted = $reviewFormSuccess !== '';

$canSubmitReview = (
    isset($currentUser)
    && is_array($currentUser)
    && ($currentUser['role'] ?? '') === 'customer'
);

$currentUser = is_array($currentUser ?? null)
    ? $currentUser
    : [];

$existingReviewStatus = (string) (
    $existingCustomerReview['status'] ?? ''
);

$existingRating = (int) (
    $existingCustomerReview['rating'] ?? 0
);

?>

<article class="destination-detail-page">

    <!-- =====================================================
         1. CINEMATIC DESTINATION HERO
         ===================================================== -->

    <section class="destination-hero destination-hero--cinematic">

        <?php if ($destinationImage !== ''): ?>

            <img
                class="destination-hero-image"
                src="<?= $escape(
                    \App\Helpers\ImageUrl::resolve($destinationImage)
                ) ?>"
                alt="<?= $escape($destinationName) ?>"
                fetchpriority="high"
            >

        <?php endif; ?>


        <?php if ($heroVideoEmbedUrl !== ''): ?>

            <div class="destination-hero-youtube">

                <iframe
                    src="<?= $escape($heroVideoEmbedUrl) ?>"
                    title="<?= $escape(
                        $destinationName . ' cinematic background'
                    ) ?>"
                    allow="autoplay; encrypted-media; picture-in-picture"
                    referrerpolicy="strict-origin-when-cross-origin"
                    tabindex="-1"
                    aria-hidden="true"
                ></iframe>

            </div>

        <?php endif; ?>


        <div
            class="destination-hero-overlay"
            aria-hidden="true"
        ></div>


        <div class="destination-hero-content">

            <nav
                class="destination-breadcrumb"
                aria-label="Breadcrumb"
            >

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


            <?php if ($destinationDescription !== ''): ?>

                <p class="destination-hero-description">
                    <?= $escape($destinationDescription) ?>
                </p>

            <?php endif; ?>


            <a
                href="#destination-discover"
                class="destination-hero-explore"
            >

                <span>Discover this destination</span>

                <span aria-hidden="true">↓</span>

            </a>

        </div>


        <div
            class="destination-hero-bottom"
            aria-hidden="true"
        >

            <span>ETHIOPIA ÉLITE</span>

            <span>Discover. Experience. Explore.</span>

        </div>

    </section>


    <!-- =====================================================
         2. DESTINATION PHOTOGRAPHY GALLERY
         ===================================================== -->

    <?php if ($galleryImages !== []): ?>

        <section
            class="destination-gallery-band"
            id="destination-photos"
            aria-labelledby="destination-gallery-title"
        >

            <div class="destination-gallery-band-inner">

                <div class="destination-gallery-heading">

                    <div>

                        <span class="destination-eyebrow">
                            A visual journey
                        </span>

                        <h2 id="destination-gallery-title">
                            Moments of <?= $escape($destinationName) ?>
                        </h2>

                    </div>


                    <div class="destination-gallery-controls">

                        <span class="destination-gallery-count">
                            <?= count($galleryImages) ?> photographs
                        </span>


                        <button
                            type="button"
                            class="destination-gallery-arrow"
                            data-gallery-direction="previous"
                            aria-label="Scroll photographs left"
                        >
                            &larr;
                        </button>


                        <button
                            type="button"
                            class="destination-gallery-arrow"
                            data-gallery-direction="next"
                            aria-label="Scroll photographs right"
                        >
                            &rarr;
                        </button>

                    </div>

                </div>


                <div
                    class="destination-gallery-track"
                    id="destination-gallery-track"
                    tabindex="0"
                    aria-label="Photographs of <?= $escape($destinationName) ?>"
                >

                    <?php foreach ($galleryImages as $index => $galleryImage): ?>

                        <figure class="destination-gallery-slide">

                            <img
                                src="<?= $escape(
                                    \App\Helpers\ImageUrl::resolve($galleryImage['file'])
                                ) ?>"
                                alt="<?= $escape($destinationName) ?> — <?= $escape($galleryImage['category']) ?>"
                                loading="<?= $index < 2 ? 'eager' : 'lazy' ?>"
                            >


                            <figcaption>

                                <span>
                                    <?= $escape($galleryImage['category']) ?>
                                </span>

                                <span>
                                    <?= str_pad(
                                        (string) ($index + 1),
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </span>

                            </figcaption>

                        </figure>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>

    <?php endif; ?>


    <!-- =====================================================
         3. DESTINATION STORY AND FEATURED PHOTOGRAPH
         ===================================================== -->

    <section
        class="destination-detail-layout"
        id="destination-discover"
    >

        <div class="destination-story-column">

            <section class="destination-section destination-intro">

                <span class="destination-eyebrow">
                    The destination
                </span>


                <h2>
                    Discover the story of
                    <?= $escape($destinationName) ?>
                </h2>


                <div class="destination-intro-text">

                    <?php if ($destinationDescription !== ''): ?>

                        <p>
                            <?= nl2br($escape($destinationDescription)) ?>
                        </p>

                    <?php else: ?>

                        <p>
                            Discover <?= $escape($destinationName) ?>,
                            explore its remarkable character and
                            experience the extraordinary beauty of Ethiopia.
                        </p>

                    <?php endif; ?>

                </div>


                <div class="destination-story-signature">

                    <span>ETHIOPIA ÉLITE</span>

                    <span>
                        Extraordinary experiences. Timeless Ethiopia.
                    </span>

                </div>

            </section>

        </div>


        <aside class="destination-visual-column">

            <?php if ($featureImage !== ''): ?>

                <section class="destination-feature-photograph">

                    <figure class="destination-feature-image">

                        <img
                            src="<?= $escape(
                               \App\Helpers\ImageUrl::resolve($featureImage)
                            ) ?>"
                            alt="<?= $escape(
                                $destinationName
                            ) ?> — featured destination photograph"
                            loading="lazy"
                        >


                        <figcaption>

                            <span class="destination-eyebrow">
                                The destination in focus
                            </span>

                            <h2>
                                A closer look at
                                <?= $escape($destinationName) ?>
                            </h2>

                            <p>
                                Discover the atmosphere and visual
                                character of this destination.
                            </p>

                        </figcaption>

                    </figure>

                </section>

            <?php endif; ?>


            <!-- DESTINATION RATING SUMMARY -->

            <section
                class="destination-rating-overview destination-rating-overview--featured"
                aria-label="Destination customer rating summary"
            >

                <div class="destination-rating-score">

                    <span class="destination-rating-caption">
                        Guest rating
                    </span>


                    <strong>
                        <?= $reviewCount > 0
                            ? number_format($averageRating, 1)
                            : '—' ?>
                    </strong>


                    <?php if ($reviewCount > 0): ?>

                        <div
                            class="destination-review-stars"
                            role="img"
                            aria-label="<?= $escape(
                                number_format($averageRating, 1)
                            ) ?> out of 5 stars"
                        >

                            <?= str_repeat(
                                '★',
                                (int) round($averageRating)
                            ) ?><?= str_repeat(
                                '☆',
                                5 - (int) round($averageRating)
                            ) ?>

                        </div>

                    <?php else: ?>

                        <span class="destination-rating-empty">
                            No ratings yet
                        </span>

                    <?php endif; ?>


                    <span class="destination-rating-total">

                        <?= $reviewCount ?>

                        <?= $reviewCount === 1
                            ? 'approved review'
                            : 'approved reviews' ?>

                    </span>

                </div>


                <div class="destination-rating-breakdown">

                    <span class="destination-rating-breakdown-title">
                        Rating breakdown
                    </span>


                    <?php for ($star = 5; $star >= 1; $star--): ?>

                        <?php

                        $starCount = max(
                            0,
                            (int) ($ratingDistribution[$star] ?? 0)
                        );

                        $starPercentage = $reviewCount > 0
                            ? min(
                                100,
                                ($starCount / $reviewCount) * 100
                            )
                            : 0;

                        ?>

                        <div class="destination-rating-row">

                            <span class="destination-rating-label">
                                <?= $star ?> star
                            </span>


                            <div
                                class="destination-rating-track"
                                role="progressbar"
                                aria-label="<?= $star ?> star reviews"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="<?= (int) round(
                                    $starPercentage
                                ) ?>"
                            >

                                <span
                                    style="width: <?= number_format(
                                        $starPercentage,
                                        2,
                                        '.',
                                        ''
                                    ) ?>%"
                                ></span>

                            </div>


                            <span class="destination-rating-count">
                                <?= $starCount ?>
                            </span>

                        </div>

                    <?php endfor; ?>

                </div>

            </section>

        </aside>

    </section>


    <!-- =====================================================
         4. CUSTOMER REVIEWS AND GUEST EXPERIENCES
         ===================================================== -->

    <section
        class="destination-section destination-reviews destination-community-reviews"
        id="reviews"
        aria-labelledby="destination-reviews-title"
    >

        <div class="destination-community-heading">

            <span class="destination-eyebrow">
                The traveller community
            </span>

            <h2 id="destination-reviews-title">
                Experiences worth sharing
            </h2>

            <p>
                Discover what visitors have experienced at
                <?= $escape($destinationName) ?>.
                Your story could inspire someone else's journey.
            </p>

        </div>


        <div class="destination-community-layout">

            <!-- LEFT: WRITE A REVIEW -->

            <div
                class="destination-review-form-wrapper destination-review-invitation"
                id="write-review"
            >

                <div class="destination-review-form-heading">

                    <span class="destination-eyebrow">
                        Your experience matters
                    </span>

                    <h3>Share your journey</h3>

                    <p>
                        Tell other travellers what made your visit
                        memorable.
                    </p>

                </div>


                <?php if ($reviewFormError !== ''): ?>

                    <div
                        class="destination-review-message destination-review-message--error"
                        role="alert"
                    >
                        <?= $escape($reviewFormError) ?>
                    </div>

                <?php endif; ?>


                <?php if ($hasJustSubmitted): ?>

                    <div
                        class="review-success-overlay"
                        id="review-success-popup"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="review-success-title"
                    >

                        <div class="review-success-popup">

                            <button
                                type="button"
                                class="review-success-close"
                                id="review-success-close"
                                aria-label="Close success message"
                            >
                                &times;
                            </button>


                            <div
                                class="review-success-icon"
                                aria-hidden="true"
                            >
                                ✓
                            </div>


                            <span class="destination-eyebrow">
                                ETHIOPIA ÉLITE
                            </span>


                            <h2 id="review-success-title">
                                Successfully submitted!
                            </h2>


                            <p>
                                Thank you for sharing your experience at
                                <?= $escape($destinationName) ?>.
                                Your review has been received and is
                                awaiting approval.
                            </p>


                            <button
                                type="button"
                                class="review-success-confirm"
                                id="review-success-confirm"
                            >
                                Continue
                            </button>

                        </div>

                    </div>

                <?php endif; ?>


                <?php if ($canSubmitReview): ?>

                    <?php if ($existingReviewStatus === 'pending'): ?>

                        <div class="destination-review-status">
                            Your previous review is awaiting approval.
                            You can update it below.
                        </div>

                    <?php elseif ($existingReviewStatus === 'rejected'): ?>

                        <div class="destination-review-status">
                            Your previous review was not approved.
                            You can revise and resubmit it below.
                        </div>

                    <?php elseif ($existingReviewStatus === 'approved'): ?>

                        <div class="destination-review-status">
                            Your previous review is published.
                            Updating it will send it for moderation again.
                        </div>

                    <?php endif; ?>


                    <form
                        class="destination-review-form"
                        action="/discover/review"
                        method="POST"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $escape(
                                (string) ($reviewCsrfToken ?? '')
                            ) ?>"
                        >


                        <input
                            type="hidden"
                            name="destination_slug"
                            value="<?= $escape($destinationSlug) ?>"
                        >


                        <fieldset class="destination-review-rating-field">

                            <legend>Your rating</legend>

                            <div class="destination-review-rating-options">

                                <?php for ($star = 5; $star >= 1; $star--): ?>

                                    <label>

                                        <input
                                            type="radio"
                                            name="rating"
                                            value="<?= $star ?>"
                                            <?= (
                                                !$hasJustSubmitted
                                                && $existingRating === $star
                                            ) ? 'checked' : '' ?>
                                            required
                                        >

                                        <span><?= $star ?> ★</span>

                                    </label>

                                <?php endfor; ?>

                            </div>

                        </fieldset>


                        <div class="destination-review-input-group">

                            <label for="destination-review-title">
                                Review title
                            </label>

                            <input
                                type="text"
                                id="destination-review-title"
                                name="title"
                                maxlength="180"
                                value="<?= $hasJustSubmitted
                                    ? ''
                                    : $escape(
                                        (string) (
                                            $existingCustomerReview['title'] ?? ''
                                        )
                                    ) ?>"
                                placeholder="Give your experience a title"
                                required
                            >

                        </div>


                        <div class="destination-review-input-group">

                            <label for="destination-review-text">
                                Your review
                            </label>

                            <textarea
                                id="destination-review-text"
                                name="review"
                                rows="6"
                                maxlength="5000"
                                placeholder="Tell us about your experience..."
                                required
                            ><?= $hasJustSubmitted
                                ? ''
                                : $escape(
                                    (string) (
                                        $existingCustomerReview['review'] ?? ''
                                    )
                                ) ?></textarea>

                        </div>


                        <p class="destination-review-moderation-note">
                            Reviews are checked by our team before
                            appearing publicly. Only approved reviews
                            contribute to destination ratings.
                        </p>


                        <button
                            type="submit"
                            class="destination-review-submit"
                        >

                            <?= (
                                !$hasJustSubmitted
                                && $existingCustomerReview !== []
                            )
                                ? 'Update my review'
                                : 'Submit my review' ?>

                        </button>

                    </form>


                <?php elseif ($currentUser !== []): ?>

<div class="destination-review-login-notice">

    <h3>Your journey deserves to be shared.</h3>

    <p>
        Join our traveller community and share your experience
        to inspire other visitors.
    </p>

    <div class="review-auth-buttons">

        <a
            href="/register?return_to=<?= rawurlencode('/discover/' . $slug . '#write-review') ?>"
            class="review-register-button"
        >
            CREATE YOUR ACCOUNT
            <span aria-hidden="true">→</span>
        </a>

        <a
            href="/login"
            class="review-signin-button"
        >
            SIGN IN
            <span aria-hidden="true">→</span>
        </a>

    </div>

</div>


            <?php else: ?>

                <div class="destination-review-login-notice">

                    <h3>Your journey deserves to be shared.</h3>

                    <p>
                        Join our traveller community and share your experience
                        to inspire other visitors.
                    </p>

                    <div class="review-auth-buttons">

                        <a
                            href="/register?return_to=<?= rawurlencode(
                                '/discover/' . $destinationSlug . '#write-review'
                            ) ?>"
                            class="review-register-button"
                        >
                            CREATE YOUR ACCOUNT
                            <span aria-hidden="true">→</span>
                        </a>

                        <a
                            href="/login"
                            class="review-signin-button"
                        >
                            SIGN IN
                            <span aria-hidden="true">→</span>
                        </a>

                    </div>

                </div>

            <?php endif; ?>

            </div>


            <!-- RIGHT: APPROVED GUEST EXPERIENCES -->

            <div class="destination-guest-experiences">

                <div class="destination-reviews-heading">

                    <span class="destination-eyebrow">
                        Traveller testimonials
                    </span>

                    <h3>Guest experiences</h3>

                    <p>
                        Real experiences shared by visitors to
                        <?= $escape($destinationName) ?>.
                    </p>


                    <a
                        href="#write-review"
                        class="destination-review-write-link"
                    >
                        Share your experience
                        <span aria-hidden="true">↗</span>
                    </a>

                </div>


                <div class="destination-review-list">

                    <?php if ($reviewList !== []): ?>

                        <?php foreach ($reviewList as $publicReview): ?>

                            <?php

                            if (!is_array($publicReview)) {
                                continue;
                            }

                            $publicRating = max(
                                1,
                                min(
                                    5,
                                    (int) ($publicReview['rating'] ?? 1)
                                )
                            );

                            $reviewerName = (string) (
                                $publicReview['reviewer_name'] ?? 'Visitor'
                            );

                            $reviewDate = '';

                            if (!empty($publicReview['created_at'])) {

                                $timestamp = strtotime(
                                    (string) $publicReview['created_at']
                                );

                                if ($timestamp !== false) {
                                    $reviewDate = date(
                                        'F j, Y',
                                        $timestamp
                                    );
                                }
                            }

                            ?>


                            <article class="destination-review-card">

                                <div class="destination-review-card-top">

                                    <div class="destination-review-avatar">
                                        <?= $escape(
                                            strtoupper(
                                                substr($reviewerName, 0, 1)
                                            )
                                        ) ?>
                                    </div>


                                    <div class="destination-review-author">

                                        <h4>
                                            <?= $escape($reviewerName) ?>
                                        </h4>


                                        <?php if ($reviewDate !== ''): ?>

                                            <span>
                                                <?= $escape($reviewDate) ?>
                                            </span>

                                        <?php endif; ?>

                                    </div>


                                    <?php if (
                                        !empty($publicReview['is_verified_visit'])
                                    ): ?>

                                        <span class="destination-review-verified">
                                            Verified Visit
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <div
                                    class="destination-review-card-stars"
                                    role="img"
                                    aria-label="<?= $publicRating ?> out of 5 stars"
                                >

                                    <?= str_repeat('★', $publicRating) ?><?= str_repeat(
                                        '☆',
                                        5 - $publicRating
                                    ) ?>

                                </div>


                                <?php if (!empty($publicReview['title'])): ?>

                                    <h4 class="destination-review-title">
                                        <?= $escape(
                                            (string) $publicReview['title']
                                        ) ?>
                                    </h4>

                                <?php endif; ?>


                                <p>
                                    <?= nl2br(
                                        $escape(
                                            (string) (
                                                $publicReview['review'] ?? ''
                                            )
                                        )
                                    ) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>


                    <?php else: ?>

                        <div class="destination-review-empty">

                            <span class="destination-review-empty-icon">
                                ☆
                            </span>


                            <h3>
                                Be the first to share your experience
                            </h3>


                            <p>
                                There are no approved customer reviews
                                for this destination yet.
                            </p>

                        <a
                            href="/register?return_to=<?= rawurlencode(
                                '/discover/' . $destinationSlug . '#write-review'
                            ) ?>"
                        >
                            Create an account to share your experience →
                        </a>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>


    <!-- =====================================================
         5. DESTINATION HIGHLIGHTS
         ===================================================== -->

    <?php if ($destinationHighlights !== []): ?>

        <section
            class="destination-section destination-highlights destination-editorial-section destination-editorial-section--highlights"
            aria-labelledby="destination-highlights-title"
        >

            <div class="destination-editorial-heading">

                <span class="destination-eyebrow">
                    Discover more
                </span>

                <h2 id="destination-highlights-title">
                    Highlights of <?= $escape($destinationName) ?>
                </h2>

                <p>
                    Explore the defining places, stories and
                    characteristics that make this destination special.
                </p>

            </div>


            <div class="destination-content-grid">

                <?php foreach ($destinationHighlights as $index => $highlight): ?>

                    <?php

                    if (
                        !is_string($highlight)
                        || trim($highlight) === ''
                    ) {
                        continue;
                    }

                    ?>

                    <article class="destination-content-card">

                        <span class="destination-card-number">
                            <?= str_pad(
                                (string) ($index + 1),
                                2,
                                '0',
                                STR_PAD_LEFT
                            ) ?>
                        </span>


                        <h3>
                            <?= $escape(trim($highlight)) ?>
                        </h3>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>


    <!-- =====================================================
         6. DESTINATION EXPERIENCES
         ===================================================== -->

    <?php if ($destinationExperiences !== []): ?>

        <section
            class="destination-section destination-experiences destination-editorial-section destination-editorial-section--experiences"
            aria-labelledby="destination-experiences-title"
        >

            <div class="destination-editorial-heading">

                <span class="destination-eyebrow">
                    Make it memorable
                </span>

                <h2 id="destination-experiences-title">
                    Experiences in <?= $escape($destinationName) ?>
                </h2>

                <p>
                    Find meaningful ways to explore, experience
                    and connect with this remarkable destination.
                </p>

            </div>


            <div class="destination-content-grid">

                <?php foreach ($destinationExperiences as $index => $experience): ?>

                    <?php

                    if (
                        !is_string($experience)
                        || trim($experience) === ''
                    ) {
                        continue;
                    }

                    ?>

                    <article class="destination-content-card">

                        <span class="destination-card-number">
                            <?= str_pad(
                                (string) ($index + 1),
                                2,
                                '0',
                                STR_PAD_LEFT
                            ) ?>
                        </span>


                        <h3>
                            <?= $escape(trim($experience)) ?>
                        </h3>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>


    <!-- =====================================================
         7. PLAN YOUR VISIT
         ===================================================== -->


<section class="destination-booking-section" id="destination-booking">
    <div class="destination-booking-inner">

        <div class="destination-booking-heading">
            <span class="destination-booking-eyebrow">
                YOUR ETHIOPIAN JOURNEY STARTS HERE
            </span>

            <h2>Book This Destination</h2>

            <p>
                Tell us about your travel plans. Our team will contact you
                to check availability and help arrange your visit.
            </p>
        </div>

        <?php if (!empty($bookingSuccess)): ?>
            <div class="destination-booking-message success" role="status">
                <?= $escape($bookingSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($bookingError)): ?>
            <div class="destination-booking-message error" role="alert">
                <?= $escape($bookingError) ?>
            </div>
        <?php endif; ?>

        <form
            class="destination-booking-form"
            action="/discover/booking"
            method="POST"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?= $escape($reviewCsrfToken) ?>"
            >

            <input
                type="hidden"
                name="destination_slug"
                value="<?= $escape($slug) ?>"
            >

            <div class="destination-booking-grid">

                <div class="destination-booking-field">
                    <label for="booking-full-name">Full name *</label>
                    <input
                        type="text"
                        id="booking-full-name"
                        name="full_name"
                        maxlength="180"
                        autocomplete="name"
                        placeholder="Enter your full name"
                        required
                    >
                </div>

                <div class="destination-booking-field">
                    <label for="booking-email">Email address *</label>
                    <input
                        type="email"
                        id="booking-email"
                        name="email"
                        maxlength="190"
                        autocomplete="email"
                        placeholder="you@example.com"
                        required
                    >
                </div>

                <div class="destination-booking-field">
                    <label for="booking-phone">Phone number</label>
                    <input
                        type="tel"
                        id="booking-phone"
                        name="phone"
                        maxlength="40"
                        autocomplete="tel"
                        placeholder="+251..."
                    >
                </div>

                <div class="destination-booking-field">
                    <label for="booking-travellers">Number of travellers *</label>
                    <input
                        type="number"
                        id="booking-travellers"
                        name="traveller_count"
                        min="1"
                        max="100"
                        value="1"
                        required
                    >
                </div>

                <div class="destination-booking-field">
                    <label for="booking-start-date">Preferred arrival date *</label>
                    <input
                        type="date"
                        id="booking-start-date"
                        name="preferred_start_date"
                        min="<?= date('Y-m-d') ?>"
                        required
                    >
                </div>

                <div class="destination-booking-field">
                    <label for="booking-end-date">Preferred departure date</label>
                    <input
                        type="date"
                        id="booking-end-date"
                        name="preferred_end_date"
                    >
                </div>

                <div class="destination-booking-field full-width">
                    <label for="booking-message">Additional information</label>
                    <textarea
                        id="booking-message"
                        name="message"
                        rows="5"
                        placeholder="Tell us about your travel plans, interests, or special requirements..."
                    ></textarea>
                </div>

            </div>

            <div class="destination-booking-footer">
                <p>
                    Submitting this form is a booking request, not a
                    confirmed reservation. Our team will contact you.
                </p>

                <button type="submit" class="destination-booking-submit">
                    SUBMIT BOOKING REQUEST
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </form>

    </div>
</section>


    <section class="destination-cta destination-cta--luxury">

        <?php if ($destinationImage !== ''): ?>

            <div class="destination-cta-background">

                <img
                    src="<?= $escape(
                        \App\Helpers\ImageUrl::resolve($destinationImage)
                    ) ?>"
                    alt=""
                    loading="lazy"
                >

            </div>

        <?php endif; ?>


        <div
            class="destination-cta-overlay"
            aria-hidden="true"
        ></div>


        <div class="destination-cta-content">

            <span class="destination-cta-eyebrow">

                <span></span>

                DISCOVER EXTRAORDINARY ETHIOPIA

                <span></span>

            </span>


            <h2>
                Your journey to
                <span><?= $escape($destinationName) ?></span>
                begins here.
            </h2>


            <p>
                Let the extraordinary landscapes, remarkable heritage
                and unforgettable experiences of Ethiopia inspire
                your next journey.
            </p>


            <a
                class="destination-cta-link"
                href="/plan-your-visit"
            >

                <span>Plan your visit</span>

                <span
                    class="destination-cta-arrow"
                    aria-hidden="true"
                >
                    ↗
                </span>

            </a>


            <span class="destination-cta-signature">
                ETHIOPIA ÉLITE — DISCOVER THE EXTRAORDINARY
            </span>

        </div>

    </section>

</article>


<!-- =====================================================
     8. REVIEW SUCCESS POPUP STYLES
     ===================================================== -->

<style>
.review-success-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(12, 18, 15, 0.78);
    backdrop-filter: blur(8px);
    animation: reviewOverlayAppear 0.3s ease;
}

.review-success-popup {
    position: relative;
    width: min(100%, 460px);
    padding: 48px 38px 40px;
    text-align: center;
    background: #fbf9f5;
    border: 1px solid #c9a45c;
    box-shadow: 0 25px 90px rgba(0, 0, 0, 0.35);
    animation: reviewPopupAppear 0.4s ease;
}

.review-success-close {
    position: absolute;
    top: 12px;
    right: 17px;
    border: 0;
    background: transparent;
    color: #151210;
    font-size: 30px;
    cursor: pointer;
}

.review-success-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 66px;
    height: 66px;
    margin: 0 auto 22px;
    border-radius: 50%;
    background: #142d26;
    color: #e5cc91;
    font-size: 34px;
}

.review-success-popup h2 {
    margin: 14px 0;
    color: #151210;
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: 36px;
}

.review-success-popup p {
    margin: 0 0 28px;
    color: #625d54;
    font-size: 15px;
    line-height: 1.8;
}

.review-success-confirm {
    min-width: 160px;
    padding: 14px 28px;
    border: 1px solid #142d26;
    background: #142d26;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.25s ease;
}

.review-success-confirm:hover {
    background: #23483c;
}

@keyframes reviewOverlayAppear {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

@keyframes reviewPopupAppear {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@media (max-width: 520px) {
    .review-success-popup {
        padding: 42px 24px 30px;
    }

    .review-success-popup h2 {
        font-size: 30px;
    }
}
</style>


<!-- =====================================================
     9. REVIEW POPUP JAVASCRIPT
     ===================================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('review-success-popup');

    if (!popup) {
        return;
    }

    const closeButton = document.getElementById('review-success-close');
    const confirmButton = document.getElementById('review-success-confirm');

    function closePopup() {
        popup.remove();
    }

    if (closeButton) {
        closeButton.addEventListener('click', closePopup);
    }

    if (confirmButton) {
        confirmButton.addEventListener('click', closePopup);
    }

    popup.addEventListener('click', function (event) {
        if (event.target === popup) {
            closePopup();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePopup();
        }
    });
});
</script>


<!-- =====================================================
     10. DESTINATION PAGE JAVASCRIPT
     ===================================================== -->

<script
    src="/assets/js/destination-detail.js"
    defer
></script>
