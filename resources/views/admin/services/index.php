<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Admin Service Management
 */

// =====================================================
// 1. NORMALIZE CONTROLLER DATA
// =====================================================

$services = isset($services) && is_array($services)
    ? $services
    : [];

$destinations = isset($destinations) && is_array($destinations)
    ? $destinations
    : [];

$selectedService = isset($selectedService) && is_array($selectedService)
    ? $selectedService
    : [];

$prices = isset($prices) && is_array($prices)
    ? $prices
    : [];

$serviceDestinations = isset($serviceDestinations)
    && is_array($serviceDestinations)
    ? $serviceDestinations
    : [];

$itineraryDays = isset($itineraryDays) && is_array($itineraryDays)
    ? $itineraryDays
    : [];

$services = array_values(array_filter($services, 'is_array'));
$destinations = array_values(array_filter($destinations, 'is_array'));
$prices = array_values(array_filter($prices, 'is_array'));
$serviceDestinations = array_values(
    array_filter($serviceDestinations, 'is_array')
);
$itineraryDays = array_values(
    array_filter($itineraryDays, 'is_array')
);

// =====================================================
// 2. NORMALIZE NOTIFICATIONS AND SECURITY VARIABLES
// =====================================================

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

$message = isset($message) && is_string($message)
    ? $message
    : '';

$messageType = isset($messageType) && is_string($messageType)
    ? $messageType
    : 'success';

// =====================================================
// 3. SAFE HTML ESCAPING
// =====================================================

$escapeFunction = $escape ?? null;

if (!is_callable($escapeFunction)) {
    $escapeFunction = static function ($value): string {
        return htmlspecialchars(
            (string) ($value ?? ''),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    };
}

$escape = $escapeFunction;

// =====================================================
// 4. SERVICE CONFIGURATION
// =====================================================

$selectedServiceId = (int) ($selectedService['id'] ?? 0);
$isEditing = $selectedServiceId > 0;

$serviceTypes = [
    'tour' => 'Tour',
    'experience' => 'Experience',
    'package' => 'Travel package',
    'accommodation' => 'Accommodation',
];

$serviceStatuses = [
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'under_review' => 'Under review',
    'needs_information' => 'Needs information',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'suspended' => 'Suspended',
];

// =====================================================
// 5. PREPARE SELECTED DESTINATIONS
// =====================================================

$selectedDestinationIds = [];

foreach ($serviceDestinations as $serviceDestination) {
    $destinationId = (int) (
        $serviceDestination['destination_id'] ?? 0
    );

    if ($destinationId > 0) {
        $selectedDestinationIds[] = $destinationId;
    }
}

// Always retain the primary destination in the selection.
$primaryDestinationId = (int) (
    $selectedService['destination_id'] ?? 0
);

if ($primaryDestinationId > 0) {
    $selectedDestinationIds[] = $primaryDestinationId;
}

$selectedDestinationIds = array_values(
    array_unique($selectedDestinationIds)
);

// =====================================================
// 6. PRICE FORMATTER
// =====================================================

$formatMoney = static function (
    $amount,
    string $currency = 'ETB'
): string {
    return $currency . ' ' . number_format((float) $amount, 2);
};

// =====================================================
// 7. SUMMARY COUNTS
// =====================================================

$totalServices = count($services);

$approvedServices = count(array_filter(
    $services,
    static fn (array $item): bool =>
        ($item['status'] ?? '') === 'approved'
));

$draftServices = count(array_filter(
    $services,
    static fn (array $item): bool =>
        ($item['status'] ?? '') === 'draft'
));

// =====================================================
// 8. ITINERARY EDITOR ROWS
// =====================================================

// Existing days are shown first. One blank row is always
// available so the administrator can add another day.

$itineraryEditorRows = $itineraryDays;

$itineraryEditorRows[] = [
    'day_number' => count($itineraryDays) + 1,
    'title' => '',
    'description' => '',
    'location' => '',
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Manage ETHIOPIA ÉLITE tours, experiences, travel packages and accommodation."
    >

    <title>Service Management | ETHIOPIA ÉLITE</title>

    <link rel="stylesheet" href="/assets/css/admin-services.css">
</head>

<body class="admin-services-page">

<main class="service-workspace">

    <!-- =================================================
         PAGE HEADER
    ================================================== -->

    <header class="service-page-header">

        <div class="service-header-content">

            <a
                href="/admin"
                target="_top"
                class="service-back-button"
                aria-label="Return to administrator dashboard"
            >
                <span aria-hidden="true">←</span>
                Back to Dashboard
            </a>

            <span class="service-eyebrow">
                ETHIOPIA ÉLITE / ADMINISTRATION
            </span>

            <h1>Service Management</h1>

            <p>
                Create and manage the experiences, tours, packages
                and accommodation offered on the platform.
            </p>

        </div>

        <a class="service-primary-link" href="/admin/services">
            <span aria-hidden="true">＋</span>
            New service
        </a>

    </header>

    <!-- =================================================
         FLASH MESSAGE
    ================================================== -->

    <?php if ($message !== ''): ?>

        <div
            class="service-flash <?= $messageType === 'error' ? 'is-error' : 'is-success' ?>"
            role="status"
        >
            <?= $escape($message) ?>
        </div>

    <?php endif; ?>

    <!-- =================================================
         SUMMARY CARDS
    ================================================== -->

    <section class="service-summary">

        <article class="service-summary-card">
            <span class="summary-label">Total services</span>
            <strong><?= $totalServices ?></strong>
            <span class="summary-note">Services in the catalogue</span>
        </article>

        <article class="service-summary-card">
            <span class="summary-label">Approved</span>
            <strong><?= $approvedServices ?></strong>
            <span class="summary-note">Eligible for public display</span>
        </article>

        <article class="service-summary-card">
            <span class="summary-label">Drafts</span>
            <strong><?= $draftServices ?></strong>
            <span class="summary-note">Still being prepared</span>
        </article>

    </section>

    <!-- =================================================
         MAIN SERVICE MANAGEMENT LAYOUT
    ================================================== -->

    <div class="service-layout">

        <!-- =============================================
             SERVICE CATALOGUE
        ============================================== -->

        <section class="service-panel service-list-panel">

            <div class="service-panel-heading">

                <div>
                    <span class="service-eyebrow">CATALOGUE</span>
                    <h2>All services</h2>
                </div>

                <span class="service-count">
                    <?= $totalServices ?> records
                </span>

            </div>

            <?php if ($services === []): ?>

                <div class="service-empty-state">

                    <span class="empty-icon" aria-hidden="true">◇</span>

                    <h3>Your catalogue starts here</h3>

                    <p>Create your first service using the form.</p>

                </div>

            <?php else: ?>

                <div class="service-table-wrap">

                    <table class="service-table">

                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Prices</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($services as $item): ?>

                            <?php

                            $itemId = (int) ($item['id'] ?? 0);

                            $itemStatus = (string) (
                                $item['status'] ?? 'draft'
                            );

                            $itemType = (string) (
                                $item['service_type'] ?? ''
                            );

                            $itemStatusLabel = $serviceStatuses[$itemStatus]
                                ?? ucfirst(str_replace('_', ' ', $itemStatus));

                            $itemTypeLabel = $serviceTypes[$itemType]
                                ?? ucfirst($itemType);

                            ?>

                            <tr class="<?= $itemId === $selectedServiceId ? 'is-selected' : '' ?>">

                                <td>
                                    <strong>
                                        <?= $escape($item['service_name'] ?? 'Untitled service') ?>
                                    </strong>

                                    <small>
                                        <?= $escape($item['destination_name'] ?? 'Destination not set') ?>
                                    </small>
                                </td>

                                <td><?= $escape($itemTypeLabel) ?></td>

                                <td>
                                    <span class="service-status status-<?= $escape(str_replace('_', '-', $itemStatus)) ?>">
                                        <?= $escape($itemStatusLabel) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= (int) ($item['price_count'] ?? 0) ?>
                                </td>

                                <td>
                                    <a
                                        class="service-row-link"
                                        href="/admin/services?id=<?= $itemId ?>"
                                    >
                                        Manage
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

        <!-- =============================================
             SERVICE EDITOR
        ============================================== -->

        <section
            class="service-panel service-editor-panel"
            id="service-editor"
        >

            <div class="service-panel-heading">

                <div>

                    <span class="service-eyebrow">
                        <?= $isEditing ? 'SERVICE DETAILS' : 'NEW CATALOGUE ITEM' ?>
                    </span>

                    <h2>
                        <?= $isEditing ? 'Edit service' : 'Create a service' ?>
                    </h2>

                </div>

                <?php if ($isEditing): ?>
                    <span class="service-id">
                        #<?= $selectedServiceId ?>
                    </span>
                <?php endif; ?>

            </div>

            <!-- =========================================
                 CREATE / UPDATE SERVICE FORM
            ========================================== -->

            <form
                class="service-form"
                id="service-details-form"
                method="post"
                action="<?= $isEditing ? '/admin/services/update' : '/admin/services' ?>"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >

                <?php if ($isEditing): ?>

                    <input
                        type="hidden"
                        name="service_id"
                        value="<?= $selectedServiceId ?>"
                    >

                <?php endif; ?>

                <label class="service-field">

                    <span>Service name <b>*</b></span>

                    <input
                        type="text"
                        name="service_name"
                        maxlength="200"
                        required
                        placeholder="e.g. Simien Mountains Guided Trekking Adventure"
                        value="<?= $escape($selectedService['service_name'] ?? '') ?>"
                    >

                </label>

                <div class="service-form-grid">

                    <label class="service-field">

                        <span>Service type <b>*</b></span>

                        <select name="service_type" required>

                            <option value="">Choose type</option>

                            <?php foreach ($serviceTypes as $typeValue => $typeLabel): ?>

                                <option
                                    value="<?= $escape($typeValue) ?>"
                                    <?= ($selectedService['service_type'] ?? '') === $typeValue ? 'selected' : '' ?>
                                >
                                    <?= $escape($typeLabel) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </label>

                    <label class="service-field">

                        <span>Primary destination <b>*</b></span>

                        <select name="destination_id" required>

                            <option value="">Choose primary destination</option>

                            <?php foreach ($destinations as $destination): ?>

                                <?php
                                $destinationId = (int) ($destination['id'] ?? 0);
                                ?>

                                <option
                                    value="<?= $destinationId ?>"
                                    <?= $primaryDestinationId === $destinationId ? 'selected' : '' ?>
                                >
                                    <?= $escape($destination['name'] ?? '') ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </label>

                </div>

                <!-- =====================================
                     ADDITIONAL DESTINATIONS
                ====================================== -->

                <section class="service-itinerary-section">

                    <div class="service-section-divider"></div>

                    <div class="service-panel-heading">

                        <div>
                            <span class="service-eyebrow">
                                DESTINATION ROUTE
                            </span>

                            <h2>Additional destinations</h2>
                        </div>

                    </div>

                    <p class="service-form-hint">
                        Select every destination included in this tour
                        or package. The primary destination above is
                        included automatically.
                    </p>

                    <label class="service-field">

                        <span>Other destinations</span>

                        <input
                            type="hidden"
                            name="destination_ids_present"
                            value="1"
                        >

                        <select
                            name="destination_ids[]"
                            multiple
                            size="6"
                            class="service-multiple-select"
                            aria-describedby="destination-selection-help"
                        >

                            <?php foreach ($destinations as $destination): ?>

                                <?php
                                $destinationId = (int) ($destination['id'] ?? 0);
                                ?>

                                <option
                                    value="<?= $destinationId ?>"
                                    <?= in_array(
                                        $destinationId,
                                        $selectedDestinationIds,
                                        true
                                    ) ? 'selected' : '' ?>
                                >
                                    <?= $escape($destination['name'] ?? '') ?>
                                    <?= $destinationId === $primaryDestinationId
                                        ? ' — Primary destination'
                                        : '' ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </label>

                    <p
                        class="service-form-hint"
                        id="destination-selection-help"
                    >
                        On a computer, hold Ctrl (Windows) or Command (Mac)
                        while clicking to select multiple destinations.
                    </p>

                </section>

                <!-- =====================================
                     SERVICE DESCRIPTION
                ====================================== -->

                <label class="service-field">

                    <span>Description <b>*</b></span>

                    <textarea
                        name="description"
                        rows="5"
                        required
                        placeholder="Describe the service, what guests will experience and what makes it special."
                    ><?= $escape($selectedService['description'] ?? '') ?></textarea>

                </label>

                <label class="service-field">

                    <span>What's included</span>

                    <textarea
                        name="inclusions"
                        rows="3"
                        placeholder="One item per line"
                    ><?= $escape($selectedService['inclusions'] ?? '') ?></textarea>

                </label>

                <label class="service-field">

                    <span>What's not included</span>

                    <textarea
                        name="exclusions"
                        rows="3"
                        placeholder="One item per line"
                    ><?= $escape($selectedService['exclusions'] ?? '') ?></textarea>

                </label>

                <!-- =====================================
                     DAILY ITINERARY EDITOR
                ====================================== -->

                <section class="service-itinerary-section">

                    <div class="service-section-divider"></div>

                    <div class="service-panel-heading">

                        <div>
                            <span class="service-eyebrow">
                                TRIP SCHEDULE
                            </span>

                            <h2>Day-by-day itinerary</h2>
                        </div>

                        <span class="service-count" id="itinerary-day-count">
                            <?= count($itineraryDays) ?> saved days
                        </span>

                    </div>

                    <p class="service-form-hint">
                        Build the travel schedule one day at a time.
                        Add a title, explain the activities and specify
                        the location for each day.
                    </p>

                    <div
                        class="service-itinerary-list"
                        id="service-itinerary-list"
                        data-next-index="<?= count($itineraryEditorRows) ?>"
                    >

                        <?php foreach ($itineraryEditorRows as $index => $day): ?>

                            <article class="service-itinerary-day">

                                <div class="itinerary-day-heading">

                                    <strong>
                                        Day <?= (int) ($day['day_number'] ?? ($index + 1)) ?>
                                    </strong>

                                    <button
                                        type="button"
                                        class="itinerary-remove-button"
                                        aria-label="Remove this itinerary day"
                                    >
                                        Remove
                                    </button>

                                </div>

                                <div class="service-form-grid">

                                    <label class="service-field">

                                        <span>Day title</span>

                                        <input
                                            type="text"
                                            name="itinerary_days[<?= $index ?>][title]"
                                            maxlength="200"
                                            value="<?= $escape($day['title'] ?? '') ?>"
                                            placeholder="e.g. Arrival and cultural welcome"
                                        >

                                    </label>

                                    <label class="service-field">

                                        <span>Location</span>

                                        <input
                                            type="text"
                                            name="itinerary_days[<?= $index ?>][location]"
                                            maxlength="200"
                                            value="<?= $escape($day['location'] ?? '') ?>"
                                            placeholder="e.g. Addis Ababa"
                                        >

                                    </label>

                                </div>

                                <label class="service-field">

                                    <span>Activities and description</span>

                                    <textarea
                                        name="itinerary_days[<?= $index ?>][description]"
                                        rows="3"
                                        placeholder="Describe the activities, places to visit and planned experiences."
                                    ><?= $escape($day['description'] ?? '') ?></textarea>

                                </label>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <button
                        type="button"
                        class="service-add-day-button"
                        id="add-itinerary-day"
                    >
                        <span aria-hidden="true">＋</span>
                        Add another day
                    </button>

                </section>

                <!-- =====================================
                     SERVICE FORM ACTIONS
                ====================================== -->

                <div class="service-form-actions">

                    <button
                        type="submit"
                        class="service-submit-button"
                    >
                        <?= $isEditing ? 'Save service changes' : 'Create service' ?>
                        <span aria-hidden="true">→</span>
                    </button>

                    <?php if ($isEditing): ?>

                        <a
                            class="service-cancel-link"
                            href="/admin/services"
                        >
                            Cancel
                        </a>

                    <?php endif; ?>

                </div>

            </form>

            <!-- =========================================
                 ITINERARY ROW TEMPLATE
            ========================================== -->

            <template id="itinerary-day-template">

                <article class="service-itinerary-day">

                    <div class="itinerary-day-heading">

                        <strong>New itinerary day</strong>

                        <button
                            type="button"
                            class="itinerary-remove-button"
                            aria-label="Remove this itinerary day"
                        >
                            Remove
                        </button>

                    </div>

                    <div class="service-form-grid">

                        <label class="service-field">

                            <span>Day title</span>

                            <input
                                type="text"
                                name="itinerary_days[__INDEX__][title]"
                                maxlength="200"
                                placeholder="e.g. Arrival and cultural welcome"
                            >

                        </label>

                        <label class="service-field">

                            <span>Location</span>

                            <input
                                type="text"
                                name="itinerary_days[__INDEX__][location]"
                                maxlength="200"
                                placeholder="e.g. Addis Ababa"
                            >

                        </label>

                    </div>

                    <label class="service-field">

                        <span>Activities and description</span>

                        <textarea
                            name="itinerary_days[__INDEX__][description]"
                            rows="3"
                            placeholder="Describe the activities, places to visit and planned experiences."
                        ></textarea>

                    </label>

                </article>

            </template>

            <!-- =========================================
                 SERVICE PRICING
            ========================================== -->

            <?php if ($isEditing): ?>

                <div class="service-price-section">

                    <div class="service-section-divider"></div>

                    <div class="service-panel-heading price-heading">

                        <div>
                            <span class="service-eyebrow">PRICING</span>
                            <h2>Service prices</h2>
                        </div>

                        <span class="service-count">
                            <?= count($prices) ?> prices
                        </span>

                    </div>

                    <?php if ($prices !== []): ?>

                        <div class="price-list">

                            <?php foreach ($prices as $price): ?>

                                <?php

                                $priceStatus = (string) (
                                    $price['status'] ?? 'draft'
                                );

                                $priceStatusLabel = ucfirst(
                                    str_replace('_', ' ', $priceStatus)
                                );

                                $priceCurrency = (string) (
                                    $price['currency'] ?? 'ETB'
                                );

                                $priceAmount = $price['amount'] ?? 0;

                                $priceUnit = (string) (
                                    $price['pricing_unit'] ?? ''
                                );

                                ?>

                                <article class="price-list-item">

                                    <div>

                                        <strong>
                                            <?= $escape(
                                                $formatMoney(
                                                    $priceAmount,
                                                    $priceCurrency
                                                )
                                            ) ?>
                                        </strong>

                                        <span>

                                            <?= $escape(
                                                str_replace('_', ' ', $priceUnit)
                                            ) ?>

                                            · Minimum
                                            <?= (int) ($price['minimum_quantity'] ?? 1) ?>

                                            <?php if (!empty($price['maximum_quantity'])): ?>

                                                · Maximum
                                                <?= (int) $price['maximum_quantity'] ?>

                                            <?php endif; ?>

                                        </span>

                                    </div>

                                    <span class="service-status status-<?= $escape(str_replace('_', '-', $priceStatus)) ?>">
                                        <?= $escape($priceStatusLabel) ?>
                                    </span>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <p class="price-empty-note">
                            No prices have been added to this service yet.
                        </p>

                    <?php endif; ?>

                    <!-- ADD PRICE FORM -->

                    <form
                        class="service-form price-form"
                        method="post"
                        action="/admin/services/prices"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $escape($csrfToken) ?>"
                        >

                        <input
                            type="hidden"
                            name="service_id"
                            value="<?= $selectedServiceId ?>"
                        >

                        <h3>Add a price</h3>

                        <div class="service-form-grid price-grid">

                            <label class="service-field">

                                <span>Amount <b>*</b></span>

                                <input
                                    type="number"
                                    name="amount"
                                    min="0.01"
                                    step="0.01"
                                    required
                                    placeholder="18500"
                                >

                            </label>

                            <label class="service-field">

                                <span>Currency <b>*</b></span>

                                <select name="currency" required>

                                    <option value="ETB" selected>
                                        ETB — Ethiopian Birr
                                    </option>

                                    <option value="USD">
                                        USD — US Dollar
                                    </option>

                                    <option value="EUR">
                                        EUR — Euro
                                    </option>

                                </select>

                            </label>

                            <label class="service-field">

                                <span>Pricing unit <b>*</b></span>

                                <select name="pricing_unit" required>

                                    <option value="per_person">
                                        Per person
                                    </option>

                                    <option value="per_night">
                                        Per night
                                    </option>

                                    <option value="per_package">
                                        Per package
                                    </option>

                                </select>

                            </label>

                            <label class="service-field">

                                <span>Minimum quantity</span>

                                <input
                                    type="number"
                                    name="minimum_quantity"
                                    min="1"
                                    value="1"
                                    required
                                >

                            </label>

                            <label class="service-field">

                                <span>Maximum quantity</span>

                                <input
                                    type="number"
                                    name="maximum_quantity"
                                    min="1"
                                    placeholder="No limit"
                                >

                            </label>

                            <label class="service-field">

                                <span>Valid from</span>

                                <input
                                    type="date"
                                    name="valid_from"
                                >

                            </label>

                            <label class="service-field">

                                <span>Valid until</span>

                                <input
                                    type="date"
                                    name="valid_until"
                                >

                            </label>

                        </div>

                        <p class="service-form-hint">
                            New prices are saved as drafts. They are not
                            automatically published or used to confirm bookings.
                        </p>

                        <button
                            type="submit"
                            class="service-submit-button price-submit-button"
                        >
                            Add price
                            <span aria-hidden="true">＋</span>
                        </button>

                    </form>

                </div>

            <?php endif; ?>

        </section>

    </div>

</main>

<!-- =====================================================
     ITINERARY EDITOR INTERACTION
====================================================== -->

<script>
(function () {
    'use strict';

    const list = document.getElementById('service-itinerary-list');
    const addButton = document.getElementById('add-itinerary-day');
    const template = document.getElementById('itinerary-day-template');
    const countLabel = document.getElementById('itinerary-day-count');

    if (!list || !addButton || !template) {
        return;
    }

    let nextIndex = Number(list.dataset.nextIndex || 0);

    function updateDayLabels() {
        const rows = Array.from(
            list.querySelectorAll('.service-itinerary-day')
        );

        rows.forEach(function (row, index) {
            const heading = row.querySelector('.itinerary-day-heading strong');

            if (heading) {
                heading.textContent = 'Day ' + (index + 1);
            }
        });

        if (countLabel) {
            const completedRows = rows.filter(function (row) {
                const title = row.querySelector('input[name*="[title]"]');

                return title && title.value.trim() !== '';
            });

            countLabel.textContent =
                completedRows.length + ' itinerary days';
        }
    }

    function addDay() {
        const fragment = template.content.cloneNode(true);

        fragment.querySelectorAll('[name]').forEach(function (field) {
            field.name = field.name.replace(
                '__INDEX__',
                String(nextIndex)
            );
        });

        nextIndex += 1;

        list.appendChild(fragment);
        updateDayLabels();

        const newRow = list.lastElementChild;
        const titleInput = newRow
            ? newRow.querySelector('input[name*="[title]"]')
            : null;

        if (titleInput) {
            titleInput.focus();
        }
    }

    addButton.addEventListener('click', addDay);

    list.addEventListener('click', function (event) {
        const removeButton = event.target.closest(
            '.itinerary-remove-button'
        );

        if (!removeButton) {
            return;
        }

        const row = removeButton.closest('.service-itinerary-day');

        if (!row) {
            return;
        }

        const rows = list.querySelectorAll('.service-itinerary-day');

        if (rows.length <= 1) {
            row.querySelectorAll('input, textarea').forEach(function (field) {
                field.value = '';
            });
        } else {
            row.remove();
        }

        updateDayLabels();
    });

    list.addEventListener('input', function (event) {
        if (event.target.matches('input[name*="[title]"]')) {
            updateDayLabels();
        }
    });

    updateDayLabels();
})();
</script>

</body>
</html>
