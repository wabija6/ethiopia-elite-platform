<?php

declare(strict_types=1);

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$partnerServices = [];

if (isset($services) && is_array($services)) {
    $partnerServices = $services;
} elseif (isset($partnerServices) && is_array($partnerServices)) {
    $partnerServices = $partnerServices;
}

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

$serviceTypes = [
    'tour' => 'Tour',
    'package' => 'Travel Package',
    'accommodation' => 'Accommodation',
    'experience' => 'Experience',
];

$statusLabels = [
    'draft' => 'Draft',
    'submitted' => 'Pending Review',
    'under_review' => 'Under Review',
    'needs_information' => 'Changes Requested',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'suspended' => 'Suspended',
];

$totalServices = count($partnerServices);
$totalTours = 0;
$totalPackages = 0;
$approvedServices = 0;
$pendingServices = 0;

foreach ($partnerServices as $item) {
    if (!is_array($item)) {
        continue;
    }

    $type = (string) ($item['service_type'] ?? '');
    $status = (string) ($item['status'] ?? '');

    if ($type === 'tour') {
        $totalTours++;
    }

    if ($type === 'package') {
        $totalPackages++;
    }

    if ($status === 'approved') {
        $approvedServices++;
    }

    if (in_array($status, ['submitted', 'under_review'], true)) {
        $pendingServices++;
    }
}

?>

<link rel="stylesheet" href="/assets/css/partner-tours-dashboard.css">

<section class="partner-tours-page">

    <div class="partner-tours-heading">
        <div>
            <span class="partner-tours-eyebrow">PARTNER MANAGEMENT</span>
            <h1>My Services</h1>
            <p>
                Manage your tours, travel packages, accommodation and
                experiences from one place.
            </p>
        </div>

        <a href="/partner/services/create" class="partner-tours-create">
            <span aria-hidden="true">＋</span>
            Create New Service
        </a>
    </div>

    <div class="partner-tours-stat-grid">

        <article class="partner-tours-stat">
            <span class="partner-tours-stat-icon">▦</span>
            <div>
                <span class="partner-tours-stat-label">All Services</span>
                <strong><?= $totalServices ?></strong>
            </div>
        </article>

        <article class="partner-tours-stat">
            <span class="partner-tours-stat-icon">✈</span>
            <div>
                <span class="partner-tours-stat-label">Tours</span>
                <strong><?= $totalTours ?></strong>
            </div>
        </article>

        <article class="partner-tours-stat">
            <span class="partner-tours-stat-icon">◇</span>
            <div>
                <span class="partner-tours-stat-label">Travel Packages</span>
                <strong><?= $totalPackages ?></strong>
            </div>
        </article>

        <article class="partner-tours-stat">
            <span class="partner-tours-stat-icon">✓</span>
            <div>
                <span class="partner-tours-stat-label">Approved</span>
                <strong><?= $approvedServices ?></strong>
            </div>
        </article>

    </div>

    <div class="partner-tours-section-heading">
        <div>
            <h2>Your listings</h2>
            <p>Review your services and manage their pricing.</p>
        </div>

        <span class="partner-tours-total">
            <?= $totalServices ?> listing<?= $totalServices === 1 ? '' : 's' ?>
        </span>
    </div>

    <?php if ($totalServices === 0): ?>

        <div class="partner-tours-empty">
            <div class="partner-tours-empty-icon">✈</div>
            <h2>Your journey starts here</h2>
            <p>
                You have not created any services yet. Add your first tour,
                travel package, accommodation or experience.
            </p>
            <a href="/partner/services/create" class="partner-tours-create">
                Create Your First Service
            </a>
        </div>

    <?php else: ?>

        <div class="partner-tours-list">

            <?php foreach ($partnerServices as $partnerService): ?>

                <?php
                if (!is_array($partnerService)) {
                    continue;
                }

                $serviceId = (int) ($partnerService['id'] ?? 0);
                $serviceName = (string) (
                    $partnerService['service_name']
                    ?? $partnerService['name']
                    ?? 'Untitled Service'
                );

                $serviceType = (string) (
                    $partnerService['service_type'] ?? ''
                );

                $serviceStatus = (string) (
                    $partnerService['status'] ?? 'draft'
                );

                $destinationName = (string) (
                    $partnerService['destination_name']
                    ?? $partnerService['destination']
                    ?? 'Not specified'
                );

                $destinationCount = (int) (
                    $partnerService['destination_count'] ?? 0
                );

                $itineraryCount = (int) (
                    $partnerService['itinerary_day_count'] ?? 0
                );

                $priceCount = (int) (
                    $partnerService['total_prices']
                    ?? $partnerService['price_count']
                    ?? 0
                );

                $approvedPrices = (int) (
                    $partnerService['approved_prices'] ?? 0
                );

                $typeLabel = $serviceTypes[$serviceType]
                    ?? ucfirst($serviceType ?: 'Service');

                $statusLabel = $statusLabels[$serviceStatus]
                    ?? ucfirst(str_replace('_', ' ', $serviceStatus));

                $statusClass = preg_replace(
                    '/[^a-z0-9-]/',
                    '',
                    strtolower($serviceStatus)
                );

                $isTourOrPackage = in_array(
                    $serviceType,
                    ['tour', 'package'],
                    true
                );
                ?>

                <article class="partner-tour-card">

                    <div class="partner-tour-card-main">

                        <div class="partner-tour-card-top">
                            <span class="partner-tour-type">
                                <?= $escape($typeLabel) ?>
                            </span>

                            <span class="partner-tour-status status-<?= $escape($statusClass) ?>">
                                <?= $escape($statusLabel) ?>
                            </span>
                        </div>

                        <h3><?= $escape($serviceName) ?></h3>

                        <div class="partner-tour-details">

                            <span>
                                <strong>Primary destination</strong>
                                <?= $escape($destinationName) ?>
                            </span>

                            <?php if ($isTourOrPackage): ?>

                                <span>
                                    <strong>Destinations</strong>
                                    <?= $destinationCount > 0
                                        ? $destinationCount
                                        : '1' ?>
                                </span>

                                <span>
                                    <strong>Itinerary</strong>
                                    <?= $itineraryCount ?>
                                    day<?= $itineraryCount === 1 ? '' : 's' ?>
                                </span>

                            <?php endif; ?>

                            <span>
                                <strong>Pricing</strong>
                                <?= $priceCount ?>
                                price option<?= $priceCount === 1 ? '' : 's' ?>
                            </span>

                            <span>
                                <strong>Approved prices</strong>
                                <?= $approvedPrices ?>
                            </span>

                        </div>

                    </div>

                    <div class="partner-tour-card-actions">

                        <?php if ($serviceId > 0): ?>
                            <a
                                href="/partner/services/prices?service_id=<?= $serviceId ?>"
                                class="partner-tour-manage"
                            >
                                Manage Pricing
                                <span aria-hidden="true">→</span>
                            </a>
                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <div class="partner-tours-note">
        <strong>Listing approval</strong>
        <p>
            Submitted services are reviewed before they become publicly
            available. Approved services and approved prices are managed
            separately.
        </p>
    </div>

</section>
