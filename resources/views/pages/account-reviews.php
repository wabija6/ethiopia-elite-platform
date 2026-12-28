<?php

declare(strict_types=1);

$escape = static function (mixed $value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

$reviewCounts = is_array($reviewCounts ?? null)
    ? $reviewCounts
    : [
        'total' => 0,
        'pending' => 0,
        'approved' => 0,
        'rejected' => 0,
    ];

$customerReviews = is_array($customerReviews ?? null)
    ? $customerReviews
    : [];

$activeReviewFilter = (string) ($activeReviewFilter ?? '');

$activeAccountPage = 'reviews';

$filters = [
    '' => 'All Reviews',
    'pending' => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];

$formatDate = static function (mixed $date): string {
    if (!is_string($date) || trim($date) === '') {
        return 'Date unavailable';
    }

    try {
        return (new DateTimeImmutable($date))->format('F j, Y');
    } catch (Throwable) {
        return 'Date unavailable';
    }
};
?>

<section class="customer-account-page customer-reviews-page">
    <div class="customer-account-container">

        <div class="account-dashboard-grid">

            <?php
            require BASE_PATH . '/resources/views/components/customer-account-sidebar.php';
            ?>

            <main class="account-main">

                <header class="account-page-header">
                    <span class="account-eyebrow">YOUR TRAVEL EXPERIENCES</span>

                    <h1>My Reviews</h1>

                    <p>
                        See the reviews you have shared, check their moderation
                        status, and revisit the destinations you reviewed.
                    </p>
                </header>

                <section class="review-summary-grid" aria-label="Review summary">

                    <article class="review-summary-card">
                        <span>Total Reviews</span>
                        <strong><?= (int) ($reviewCounts['total'] ?? 0) ?></strong>
                    </article>

                    <article class="review-summary-card">
                        <span>Pending</span>
                        <strong><?= (int) ($reviewCounts['pending'] ?? 0) ?></strong>
                    </article>

                    <article class="review-summary-card">
                        <span>Approved</span>
                        <strong><?= (int) ($reviewCounts['approved'] ?? 0) ?></strong>
                    </article>

                    <article class="review-summary-card">
                        <span>Rejected</span>
                        <strong><?= (int) ($reviewCounts['rejected'] ?? 0) ?></strong>
                    </article>

                </section>

                <section class="customer-review-list-section">

                    <div class="review-list-heading">
                        <div>
                            <span class="account-eyebrow">YOUR CONTRIBUTIONS</span>
                            <h2>Submitted Reviews</h2>
                        </div>

                        <a href="/discover" class="review-explore-link">
                            Explore destinations
                        </a>
                    </div>

                    <nav class="review-filter-navigation" aria-label="Filter reviews">
                        <?php foreach ($filters as $filterValue => $filterLabel): ?>
                            <?php
                            $filterCount = $filterValue === ''
                                ? (int) ($reviewCounts['total'] ?? 0)
                                : (int) ($reviewCounts[$filterValue] ?? 0);

                            $filterUrl = $filterValue === ''
                                ? '/account/reviews'
                                : '/account/reviews?status=' . rawurlencode($filterValue);

                            $isActive = $activeReviewFilter === $filterValue;
                            ?>

                            <a
                                href="<?= $escape($filterUrl) ?>"
                                class="review-filter-link<?= $isActive ? ' is-active' : '' ?>"
                                <?= $isActive ? 'aria-current="page"' : '' ?>
                            >
                                <?= $escape($filterLabel) ?>
                                <span><?= $filterCount ?></span>
                            </a>
                        <?php endforeach; ?>
                    </nav>

                    <?php if ($customerReviews === []): ?>

                        <div class="reviews-empty-state">
                            <span class="reviews-empty-icon" aria-hidden="true">
                                ☆
                            </span>

                            <h3>
                                <?= $activeReviewFilter === ''
                                    ? 'You have not written any reviews yet.'
                                    : 'No reviews in this category.' ?>
                            </h3>

                            <p>
                                Share your experience with other travellers.
                                Visit a destination and leave your first review.
                            </p>

                            <a href="/discover" class="review-primary-link">
                                Discover Ethiopia
                            </a>
                        </div>

                    <?php else: ?>

                        <div class="customer-review-list">

                            <?php foreach ($customerReviews as $review): ?>

                                <?php
                                $destinationName = (string) (
                                    $review['destination_name'] ?? 'Destination'
                                );

                                $destinationSlug = (string) (
                                    $review['destination_slug'] ?? ''
                                );

                                $destinationUrl = '/discover/' .
                                    rawurlencode($destinationSlug) .
                                    '#reviews';

                                $rating = max(
                                    0,
                                    min(5, (int) ($review['rating'] ?? 0))
                                );

                                $status = (string) ($review['status'] ?? 'pending');

                                $statusClass = in_array(
                                    $status,
                                    ['pending', 'approved', 'rejected'],
                                    true
                                ) ? $status : 'pending';

                                $reviewTitle = (string) (
                                    $review['title'] ?? 'Untitled review'
                                );

                                $reviewText = (string) (
                                    $review['review'] ?? ''
                                );

                                $moderationNotes = trim((string) (
                                    $review['moderation_notes'] ?? ''
                                ));
                                ?>

                                <article class="customer-review-card">

                                    <div class="customer-review-card-top">

                                        <div class="customer-review-destination">
                                            <span class="review-destination-label">
                                                DESTINATION
                                            </span>

                                            <h3>
                                                <a href="<?= $escape($destinationUrl) ?>">
                                                    <?= $escape($destinationName) ?>
                                                </a>
                                            </h3>
                                        </div>

                                        <span class="review-status review-status-<?= $escape($statusClass) ?>">
                                            <?= $escape(ucfirst($statusClass)) ?>
                                        </span>

                                    </div>

                                    <div class="customer-review-rating">
                                        <span class="review-stars" aria-label="<?= $rating ?> out of 5 stars">
                                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                                <?= $star <= $rating ? '★' : '☆' ?>
                                            <?php endfor; ?>
                                        </span>

                                        <span><?= $rating ?>/5</span>
                                    </div>

                                    <h4><?= $escape($reviewTitle) ?></h4>

                                    <p class="customer-review-text">
                                        <?= nl2br($escape($reviewText)) ?>
                                    </p>

                                    <?php if (
                                        $statusClass === 'rejected'
                                        && $moderationNotes !== ''
                                    ): ?>
                                        <div class="review-moderation-notes">
                                            <strong>Moderator feedback</strong>
                                            <p><?= nl2br($escape($moderationNotes)) ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <footer class="customer-review-card-footer">

                                        <span>
                                            Submitted:
                                            <?= $escape($formatDate($review['created_at'] ?? null)) ?>
                                        </span>

                                        <a href="<?= $escape($destinationUrl) ?>">
                                            View destination
                                            <span aria-hidden="true">→</span>
                                        </a>

                                    </footer>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </section>

            </main>

        </div>

    </div>
</section>
