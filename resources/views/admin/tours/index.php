<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — ADMIN TOURS & PACKAGES MANAGEMENT
|--------------------------------------------------------------------------
*/

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$admin = isset($admin) && is_array($admin) ? $admin : [];
$adminName = (string) ($admin['name'] ?? 'Administrator');

$services = isset($services) && is_array($services) ? $services : [];
$summary = isset($summary) && is_array($summary) ? $summary : [];

$serviceCounts = isset($summary['services']) && is_array($summary['services'])
    ? $summary['services']
    : [];

$priceCounts = isset($summary['prices']) && is_array($summary['prices'])
    ? $summary['prices']
    : [];

$selectedService = isset($selectedService) && is_array($selectedService)
    ? $selectedService
    : null;

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

$message = isset($message) && is_string($message)
    ? $message
    : '';

$messageType = isset($messageType) && $messageType === 'error'
    ? 'error'
    : 'success';

$formatDate = static function ($value): string {
    if (empty($value)) {
        return 'Not available';
    }

    try {
        return (new DateTimeImmutable((string) $value))
            ->format('d M Y, H:i');
    } catch (Throwable $exception) {
        return 'Not available';
    }
};

$formatPrice = static function (
    $amount,
    string $currency = 'ETB'
): string {
    if (!is_numeric($amount)) {
        return 'Price not available';
    }

    return strtoupper($currency) . ' ' .
        number_format((float) $amount, 2);
};

$statusLabels = [
        'draft' => 'Draft',
    'submitted' => 'Submitted',
    'under_review' => 'Under review',
    'needs_information' => 'Needs information',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'suspended' => 'Suspended',
    'inactive' => 'Inactive',
];

$allowedFilters = [
    'all',
    'draft',
    'submitted',
    'under_review',
    'needs_information',
    'approved',
    'rejected',
    'suspended',
];

$filter = isset($filter) &&
    in_array($filter, $allowedFilters, true)
        ? $filter
        : 'all';

if ($selectedService !== null) {
    $selectedService['itinerary'] =
        is_array($selectedService['itinerary'] ?? null)
            ? $selectedService['itinerary']
            : [];

    $selectedService['prices'] =
        is_array($selectedService['prices'] ?? null)
            ? $selectedService['prices']
            : [];

    $selectedService['destinations'] =
        is_array($selectedService['destinations'] ?? null)
            ? $selectedService['destinations']
            : [];
}

$filters = [
    'all' => 'All tours',
    'draft' => 'Drafts',
    'submitted' => 'Submitted',
    'under_review' => 'Under review',
    'needs_information' => 'Needs information',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'suspended' => 'Suspended',
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Manage ETHIOPIA ÉLITE tours, packages, destinations, itineraries and pricing."
    >

    <title>Tours & Packages | ETHIOPIA ÉLITE Administration</title>

    <link rel="stylesheet" href="/assets/css/admin-tours.css">
</head>

<body>

<div class="tour-admin">

    <header class="tour-topbar">

        <a href="/admin" class="tour-brand">
            ETHIOPIA <span>ÉLITE</span>
            <small>ADMINISTRATION</small>
        </a>

        <div class="tour-topbar-right">

            <span class="tour-admin-name">
                <?= $escape($adminName) ?>
            </span>

            <a href="/admin" class="tour-back-link">
                Dashboard
            </a>

        </div>

    </header>

    <main class="tour-main">

        <!-- PAGE INTRODUCTION -->

        <section class="tour-heading">

            <div>

                <span class="tour-eyebrow">
                    ETHIOPIA ÉLITE MANAGEMENT
                </span>

                <h1>Tours & Packages</h1>

                <p>
                    Manage travel experiences, destinations, itineraries,
                    pricing and publication approvals from one place.
                </p>

            </div>

            <a href="/admin" class="tour-secondary-button">
                Back to dashboard
            </a>

        </section>

        <!-- SYSTEM NOTIFICATIONS -->

        <?php if ($message !== ''): ?>

            <div
                class="tour-alert <?= $messageType === 'error' ? 'is-error' : 'is-success' ?>"
                role="status"
            >
                <?= $escape($message) ?>
            </div>

        <?php endif; ?>

        <!-- TOUR STATISTICS -->

        <section class="tour-stat-grid">
            <article class="tour-stat-card">
                <span>Draft tours & packages</span>

                <strong>
                    <?= (int) ($serviceCounts['draft'] ?? 0) ?>
                </strong>

                <small>Unpublished records being prepared</small>
            </article>

            <article class="tour-stat-card">

                <span>Total tours & packages</span>

                <strong>
                    <?= (int) ($serviceCounts['total'] ?? 0) ?>
                </strong>

                <small>All registered tour records</small>

            </article>

            <article class="tour-stat-card is-gold">

                <span>Awaiting review</span>

                <strong>
                    <?= (int) ($serviceCounts['submitted'] ?? 0) ?>
                </strong>

                <small>New submissions requiring attention</small>

            </article>

            <article class="tour-stat-card">

                <span>Under review</span>

                <strong>
                    <?= (int) ($serviceCounts['under_review'] ?? 0) ?>
                </strong>

                <small>Currently being reviewed</small>

            </article>

            <article class="tour-stat-card">

                <span>Approved</span>

                <strong>
                    <?= (int) ($serviceCounts['approved'] ?? 0) ?>
                </strong>

                <small>Approved tours and packages</small>

            </article>

        </section>

        <!-- PRICE STATISTICS -->

        <section class="tour-stat-grid tour-price-stats">

        <article class="tour-stat-card">
            <span>Draft prices</span>

            <strong>
                <?= (int) ($priceCounts['draft'] ?? 0) ?>
            </strong>

            <small>Prices not yet approved</small>
        </article>

            <article class="tour-stat-card">

                <span>Submitted prices</span>

                <strong>
                    <?= (int) ($priceCounts['submitted'] ?? 0) ?>
                </strong>

                <small>Waiting for price approval</small>

            </article>

            <article class="tour-stat-card">

                <span>Approved prices</span>

                <strong>
                    <?= (int) ($priceCounts['approved'] ?? 0) ?>
                </strong>

                <small>Approved pricing records</small>

            </article>

            <article class="tour-stat-card">

                <span>Rejected prices</span>

                <strong>
                    <?= (int) ($priceCounts['rejected'] ?? 0) ?>
                </strong>

                <small>Prices not approved</small>

            </article>

        </section>

        <!-- MAIN MANAGEMENT WORKSPACE -->

        <section class="tour-workspace">

            <!-- LEFT: TOUR LIST -->

            <div class="tour-list-panel">

                <div class="tour-panel-heading">

                    <div>

                        <h2>Tour catalogue</h2>

                        <p>
                            Select a tour or package to manage its details.
                        </p>

                    </div>

                </div>

                <!-- STATUS FILTERS -->

                <nav
                    class="tour-filters"
                    aria-label="Filter tours"
                >

                    <?php foreach ($filters as $key => $label): ?>

                        <a
                            href="/admin/tours?status=<?= $escape($key) ?>"
                            class="<?= $filter === $key ? 'active' : '' ?>"
                            <?= $filter === $key ? 'aria-current="page"' : '' ?>
                        >
                            <?= $escape($label) ?>
                        </a>

                    <?php endforeach; ?>

                </nav>

                <?php if ($services === []): ?>

                    <div class="tour-empty">

                        <span class="tour-empty-icon">◇</span>

                        <h3>No tours found</h3>

                        <p>
                            There are currently no tours or packages
                            matching this status filter.
                        </p>

                    </div>

                <?php else: ?>

                    <div class="tour-submission-list">

                        <?php foreach ($services as $service): ?>

                            <?php
                            $serviceId = (int) ($service['id'] ?? 0);

                            $serviceStatus = (string) (
                                $service['status'] ?? ''
                            );

                            $isSelected = $selectedService !== null &&
                                (int) ($selectedService['id'] ?? 0) === $serviceId;
                            ?>

                            <a
                                href="/admin/tours?id=<?= $serviceId ?>&status=<?= $escape($filter) ?>"
                                class="tour-submission <?= $isSelected ? 'is-selected' : '' ?>"
                                <?= $isSelected ? 'aria-current="true"' : '' ?>
                            >

                                <div class="tour-submission-top">

                                    <span class="tour-type">
                                        <?= $escape(
                                            ucfirst(
                                                (string) (
                                                    $service['service_type'] ?? 'tour'
                                                )
                                            )
                                        ) ?>
                                    </span>

                                    <span class="tour-status status-<?= $escape($serviceStatus) ?>">
                                        <?= $escape(
                                            $statusLabels[$serviceStatus]
                                            ?? ucfirst($serviceStatus)
                                        ) ?>
                                    </span>

                                </div>

                                <h3>
                                    <?= $escape(
                                        $service['service_name']
                                        ?? 'Untitled tour'
                                    ) ?>
                                </h3>

                                <p class="tour-submission-partner">
                                    <?= $escape(
                                        $service['primary_destination']
                                        ?? 'Destination not assigned'
                                    ) ?>
                                </p>

                                <div class="tour-submission-meta">

                                    <span>
                                        <?= (int) (
                                            $service['destination_count'] ?? 0
                                        ) ?>
                                        destinations
                                    </span>

                                    <span>
                                        <?= (int) (
                                            $service['itinerary_day_count'] ?? 0
                                        ) ?>
                                        itinerary days
                                    </span>

                                </div>

                                <div class="tour-submission-bottom">

                                    <small>
                                        Created
                                        <?= $escape(
                                            $formatDate(
                                                $service['created_at'] ?? null
                                            )
                                        ) ?>
                                    </small>

                                    <span class="tour-view-link">
                                        Manage details →
                                    </span>

                                </div>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>

            <!-- RIGHT: TOUR DETAILS -->

            <div class="tour-detail-panel">

                <?php if ($selectedService === null): ?>

                    <div class="tour-detail-empty">

                        <span>✦</span>

                        <h2>Select a tour or package</h2>

                        <p>
                            Choose a record from the catalogue to view
                            its description, destinations, itinerary,
                            pricing and administrative review options.
                        </p>

                    </div>

                <?php else: ?>

                    <?php
                    $detailStatus = (string) (
                        $selectedService['status'] ?? ''
                    );

                    $detailType = (string) (
                        $selectedService['service_type'] ?? 'tour'
                    );
                    ?>

                    <!-- TOUR HEADER -->

                    <div class="tour-detail-header">

                        <div>

                            <span class="tour-eyebrow">
                                <?= $escape(strtoupper($detailType)) ?>
                                MANAGEMENT
                            </span>

                            <h2>
                                <?= $escape(
                                    $selectedService['service_name'] ?? ''
                                ) ?>
                            </h2>

                            <span class="tour-status status-<?= $escape($detailStatus) ?>">
                                <?= $escape(
                                    $statusLabels[$detailStatus]
                                    ?? ucfirst($detailStatus)
                                ) ?>
                            </span>

                        </div>

                        <span class="tour-service-id">
                            #<?= (int) ($selectedService['id'] ?? 0) ?>
                        </span>

                    </div>

                    <!-- DESCRIPTION -->

                    <section class="tour-detail-section">

                        <h3>Tour overview</h3>

                        <p class="tour-description">
                            <?= nl2br(
                                $escape(
                                    $selectedService['description'] ?? ''
                                )
                            ) ?>
                        </p>

                        <div class="tour-two-columns">

                            <div>

                                <h4>What's included</h4>

                                <p>
                                    <?= nl2br(
                                        $escape(
                                            $selectedService['inclusions']
                                            ?? 'Not provided'
                                        )
                                    ) ?>
                                </p>

                            </div>

                            <div>

                                <h4>What's excluded</h4>

                                <p>
                                    <?= nl2br(
                                        $escape(
                                            $selectedService['exclusions']
                                            ?? 'Not provided'
                                        )
                                    ) ?>
                                </p>

                            </div>

                        </div>

                    </section>

                    <!-- DESTINATIONS -->

                    <section class="tour-detail-section">

                        <h3>Destinations</h3>

                        <?php if (!empty($selectedService['destinations'])): ?>

                            <div class="tour-destination-list">

                                <?php foreach (
                                    $selectedService['destinations']
                                    as $destination
                                ): ?>

                                    <span>
                                        <?= $escape(
                                            $destination['name'] ?? ''
                                        ) ?>
                                    </span>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <p>
                                <?= $escape(
                                    $selectedService['primary_destination']
                                    ?? 'No destination information available.'
                                ) ?>
                            </p>

                        <?php endif; ?>

                    </section>

                    <!-- ITINERARY -->

                    <section class="tour-detail-section">

                        <h3>Day-by-day itinerary</h3>

                        <?php if (!empty($selectedService['itinerary'])): ?>

                            <div class="tour-itinerary">

                                <?php foreach (
                                    $selectedService['itinerary']
                                    as $day
                                ): ?>

                                    <article class="tour-itinerary-day">

                                        <span class="tour-day-number">
                                            DAY
                                            <?= (int) (
                                                $day['day_number'] ?? 0
                                            ) ?>
                                        </span>

                                        <div>

                                            <h4>
                                                <?= $escape(
                                                    $day['title'] ?? ''
                                                ) ?>
                                            </h4>

                                            <?php if (!empty($day['location'])): ?>

                                                <small>
                                                    <?= $escape(
                                                        $day['location']
                                                    ) ?>
                                                </small>

                                            <?php endif; ?>

                                            <p>
                                                <?= nl2br(
                                                    $escape(
                                                        $day['description'] ?? ''
                                                    )
                                                ) ?>
                                            </p>

                                        </div>

                                    </article>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <p class="tour-muted">
                                No day-by-day itinerary is available.
                            </p>

                        <?php endif; ?>

                    </section>

                    <!-- PRICING -->

                    <section class="tour-detail-section">

                        <h3>Tour pricing</h3>

                        <?php if (!empty($selectedService['prices'])): ?>

                            <div class="tour-price-list">

                                <?php foreach (
                                    $selectedService['prices']
                                    as $price
                                ): ?>

                                    <?php
                                    $priceStatus = (string) (
                                        $price['status'] ?? ''
                                    );
                                    ?>

                                    <article class="tour-price-card">

                                        <div class="tour-price-top">

                                            <strong>
                                                <?= $escape(
                                                    $formatPrice(
                                                        $price['amount'] ?? null,
                                                        (string) (
                                                            $price['currency']
                                                            ?? 'ETB'
                                                        )
                                                    )
                                                ) ?>
                                            </strong>

                                            <span class="tour-status status-<?= $escape($priceStatus) ?>">
                                                <?= $escape(
                                                    $statusLabels[$priceStatus]
                                                    ?? ucfirst($priceStatus)
                                                ) ?>
                                            </span>

                                        </div>

                                        <p>

                                            <?= $escape(
                                                ucfirst(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        (string) (
                                                            $price['pricing_unit']
                                                            ?? ''
                                                        )
                                                    )
                                                )
                                            ) ?>

                                            · Minimum
                                            <?= (int) (
                                                $price['minimum_quantity'] ?? 1
                                            ) ?>

                                            <?php if (!empty($price['maximum_quantity'])): ?>

                                                · Maximum
                                                <?= (int) $price['maximum_quantity'] ?>

                                            <?php endif; ?>

                                        </p>

                                        <small>
                                            Valid from
                                            <?= $escape(
                                                $price['valid_from']
                                                ?: 'Any date'
                                            ) ?>

                                            to

                                            <?= $escape(
                                                $price['valid_until']
                                                ?: 'No end date'
                                            ) ?>
                                        </small>

                                        <?php if (in_array($priceStatus, ['draft', 'submitted'], true)): ?>

                                            <form
                                                method="POST"
                                                action="/admin/tours/prices/moderate"
                                                class="tour-price-review-form"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= $escape($csrfToken) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="price_id"
                                                    value="<?= (int) (
                                                        $price['id'] ?? 0
                                                    ) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="service_id"
                                                    value="<?= (int) (
                                                        $selectedService['id'] ?? 0
                                                    ) ?>"
                                                >

                                                <label>

                                                    Administrator note

                                                    <textarea
                                                        name="administrator_notes"
                                                        rows="3"
                                                        placeholder="Add an optional note. A reason is required when rejecting."
                                                    ></textarea>

                                                </label>

                                                <div class="tour-form-actions">

                                                    <button
                                                        type="submit"
                                                        name="status"
                                                        value="approved"
                                                        class="tour-button tour-button-approve"
                                                    >
                                                        Approve price
                                                    </button>

                                                    <button
                                                        type="submit"
                                                        name="status"
                                                        value="rejected"
                                                        class="tour-button tour-button-reject"
                                                    >
                                                        Reject price
                                                    </button>

                                                </div>

                                            </form>

                                        <?php endif; ?>

                                        <?php if (!empty($price['administrator_notes'])): ?>

                                            <div class="tour-existing-note">

                                                <strong>
                                                    Administrator note
                                                </strong>

                                                <p>
                                                    <?= nl2br(
                                                        $escape(
                                                            $price['administrator_notes']
                                                        )
                                                    ) ?>
                                                </p>

                                            </div>

                                        <?php endif; ?>

                                    </article>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <p class="tour-muted">
                                No pricing records are available for this tour.
                            </p>

                        <?php endif; ?>

                    </section>

                    <!-- ADMINISTRATIVE REVIEW -->

                    <section class="tour-review-box">

                        <div>

                            <span class="tour-eyebrow">
                                ADMINISTRATOR CONTROLS
                            </span>

                            <h3>Tour approval & management</h3>

                            <p>
                                Review the tour information and choose
                                the appropriate publication or moderation
                                decision.
                            </p>

                        </div>

                        <form
                            method="POST"
                            action="/admin/tours/moderate"
                            class="tour-service-review-form"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= $escape($csrfToken) ?>"
                            >

                            <input
                                type="hidden"
                                name="service_id"
                                value="<?= (int) (
                                    $selectedService['id'] ?? 0
                                ) ?>"
                            >

                            <label>

                                Administrator notes

                                <textarea
                                    name="administrator_notes"
                                    rows="4"
                                    placeholder="Record your review, approval notes or required corrections..."
                                ><?= $escape(
                                    $selectedService['administrator_notes']
                                    ?? ''
                                ) ?></textarea>

                            </label>

                            <?php if (!empty($selectedService['rejection_reason'])): ?>

                                <div class="tour-existing-note">

                                    <strong>
                                        Previous rejection reason
                                    </strong>

                                    <p>
                                        <?= nl2br(
                                            $escape(
                                                $selectedService['rejection_reason']
                                            )
                                        ) ?>
                                    </p>

                                </div>

                            <?php endif; ?>

                            <div class="tour-review-actions">

                                <button
                                    type="submit"
                                    name="status"
                                    value="under_review"
                                    class="tour-button tour-button-review"
                                >
                                    Mark under review
                                </button>

                                <button
                                    type="submit"
                                    name="status"
                                    value="needs_information"
                                    class="tour-button tour-button-information"
                                >
                                    Request corrections
                                </button>

                                <button
                                    type="submit"
                                    name="status"
                                    value="approved"
                                    class="tour-button tour-button-approve"
                                >
                                    Approve tour
                                </button>

                                <button
                                    type="submit"
                                    name="status"
                                    value="rejected"
                                    class="tour-button tour-button-reject"
                                >
                                    Reject tour
                                </button>

                                <button
                                    type="submit"
                                    name="status"
                                    value="suspended"
                                    class="tour-button tour-button-suspend"
                                >
                                    Suspend tour
                                </button>

                            </div>

                        </form>

                        <div class="tour-review-meta">

                            <span>
                                Created:
                                <?= $escape(
                                    $formatDate(
                                        $selectedService['created_at']
                                        ?? null
                                    )
                                ) ?>
                            </span>

                            <span>
                                Last reviewed:
                                <?= $escape(
                                    $formatDate(
                                        $selectedService['reviewed_at']
                                        ?? null
                                    )
                                ) ?>
                            </span>

                        </div>

                    </section>

                <?php endif; ?>

            </div>

        </section>

        <footer class="tour-footer">
            ETHIOPIA ÉLITE · Tours & Packages Management
        </footer>

    </main>

</div>

<script src="/assets/js/admin-tours.js" defer></script>

</body>
</html>
