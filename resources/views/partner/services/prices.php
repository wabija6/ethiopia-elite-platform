<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Partner Service Pricing
 */

$escapePrice = static function (mixed $value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$selectedService = is_array($service ?? null)
    ? $service
    : [];

$submittedPrices = is_array($prices ?? null)
    ? $prices
    : [];

$serviceId = (int) ($selectedService['id'] ?? 0);

$serviceName = (string) (
    $selectedService['service_name'] ?? 'Service'
);

$serviceStatus = (string) (
    $selectedService['status'] ?? 'submitted'
);

$serviceStatusLabels = [
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'under_review' => 'Under Review',
    'needs_information' => 'Needs Information',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'suspended' => 'Suspended',
];

$serviceStatusLabel = $serviceStatusLabels[$serviceStatus]
    ?? 'Pending';

$priceError = $_SESSION['partner_price_error'] ?? null;

$oldPriceData = $_SESSION['partner_price_old'] ?? [];

unset(
    $_SESSION['partner_price_error'],
    $_SESSION['partner_price_old']
);

if (!is_array($oldPriceData)) {
    $oldPriceData = [];
}

$oldPriceValue = static function (
    string $key,
    string $default = ''
) use ($oldPriceData): string {
    return htmlspecialchars(
        (string) ($oldPriceData[$key] ?? $default),
        ENT_QUOTES,
        'UTF-8'
    );
};

$priceStatusLabels = [
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'inactive' => 'Inactive',
];

$priceStatusClasses = [
    'draft' => 'draft',
    'submitted' => 'submitted',
    'approved' => 'approved',
    'rejected' => 'rejected',
    'inactive' => 'inactive',
];
?>

<section class="partner-service-pricing-page">

    <div class="partner-service-pricing-container">

        <a
            href="/partner/dashboard"
            class="partner-service-back-link"
        >
            <span aria-hidden="true">←</span>
            Back to My Services
        </a>

        <header class="partner-service-pricing-header">

            <span class="partner-services-eyebrow">
                PARTNER PORTAL
            </span>

            <h1>Service Pricing</h1>

            <p>
                Set clear, transparent prices for your service.
                Visitors will only see prices approved by
                ETHIOPIA ÉLITE.
            </p>

        </header>

        <!-- SELECTED SERVICE -->
        <article class="partner-pricing-service-summary">

            <div>
                <span class="partner-pricing-summary-label">
                    SELECTED SERVICE
                </span>

                <h2>
                    <?= $escapePrice($serviceName) ?>
                </h2>
            </div>

            <span class="partner-service-status partner-service-status--<?= $escapePrice($serviceStatus) ?>">
                <?= $escapePrice($serviceStatusLabel) ?>
            </span>

        </article>

        <?php if (is_string($priceError) && $priceError !== ''): ?>

            <div class="partner-service-form-alert" role="alert">
                <?= $escapePrice($priceError) ?>
            </div>

        <?php endif; ?>

        <!-- ADD PRICE FORM -->
        <div class="partner-pricing-form-card">

            <div class="partner-pricing-section-heading">

                <span class="partner-service-form-step">01</span>

                <div>
                    <h2>Add a Price</h2>

                    <p>
                        Enter the amount and explain how the price is calculated.
                    </p>
                </div>

            </div>

            <form
                action="/partner/services/prices"
                method="POST"
                class="partner-service-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escapePrice($csrfToken ?? '') ?>"
                >

                <input
                    type="hidden"
                    name="service_id"
                    value="<?= $serviceId ?>"
                >

                <div class="partner-service-form-grid">

                    <div class="partner-service-form-field">

                        <label for="amount">
                            Price Amount
                            <span aria-hidden="true">*</span>
                        </label>

                        <input
                            type="number"
                            id="amount"
                            name="amount"
                            min="0.01"
                            max="999999999"
                            step="0.01"
                            value="<?= $oldPriceValue('amount') ?>"
                            placeholder="e.g. 150.00"
                            required
                        >

                    </div>

                    <div class="partner-service-form-field">

                        <label for="currency">
                            Currency
                            <span aria-hidden="true">*</span>
                        </label>

                        <?php
                        $currencyOptions = [
                            'USD' => 'USD — US Dollar',
                            'ETB' => 'ETB — Ethiopian Birr',
                            'EUR' => 'EUR — Euro',
                            'GBP' => 'GBP — British Pound',
                            'AED' => 'AED — UAE Dirham',
                            'KES' => 'KES — Kenyan Shilling',
                        ];

                        $selectedCurrency = $oldPriceData['currency']
                            ?? 'USD';
                        ?>

                        <select
                            id="currency"
                            name="currency"
                            required
                        >

                            <?php foreach ($currencyOptions as $code => $label): ?>

                                <option
                                    value="<?= $escapePrice($code) ?>"
                                    <?= $selectedCurrency === $code ? 'selected' : '' ?>
                                >
                                    <?= $escapePrice($label) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="partner-service-form-field partner-service-form-field--full">

                        <label for="pricing_unit">
                            Pricing Unit
                            <span aria-hidden="true">*</span>
                        </label>

                        <?php
                        $selectedUnit = $oldPriceData['pricing_unit']
                            ?? 'per_person';
                        ?>

                        <select
                            id="pricing_unit"
                            name="pricing_unit"
                            required
                        >

                            <option
                                value="per_person"
                                <?= $selectedUnit === 'per_person' ? 'selected' : '' ?>
                            >
                                Per Person
                            </option>

                            <option
                                value="per_night"
                                <?= $selectedUnit === 'per_night' ? 'selected' : '' ?>
                            >
                                Per Night
                            </option>

                            <option
                                value="per_package"
                                <?= $selectedUnit === 'per_package' ? 'selected' : '' ?>
                            >
                                Per Package
                            </option>

                        </select>

                        <small>
                            Choose the unit that accurately describes your price.
                        </small>

                    </div>

                </div>

                <div class="partner-pricing-divider"></div>

                <div class="partner-pricing-section-heading">

                    <span class="partner-service-form-step">02</span>

                    <div>
                        <h2>Quantity and Validity</h2>

                        <p>
                            These details are optional. Add them when
                            your pricing has specific conditions.
                        </p>
                    </div>

                </div>

                <div class="partner-service-form-grid">

                    <div class="partner-service-form-field">

                        <label for="minimum_quantity">
                            Minimum Quantity
                        </label>

                        <input
                            type="number"
                            id="minimum_quantity"
                            name="minimum_quantity"
                            min="1"
                            max="100000"
                            step="1"
                            value="<?= $oldPriceValue('minimum_quantity') ?>"
                            placeholder="e.g. 1"
                        >

                    </div>

                    <div class="partner-service-form-field">

                        <label for="maximum_quantity">
                            Maximum Quantity
                        </label>

                        <input
                            type="number"
                            id="maximum_quantity"
                            name="maximum_quantity"
                            min="1"
                            max="100000"
                            step="1"
                            value="<?= $oldPriceValue('maximum_quantity') ?>"
                            placeholder="e.g. 10"
                        >

                    </div>

                    <div class="partner-service-form-field">

                        <label for="valid_from">
                            Valid From
                        </label>

                        <input
                            type="date"
                            id="valid_from"
                            name="valid_from"
                            value="<?= $oldPriceValue('valid_from') ?>"
                        >

                    </div>

                    <div class="partner-service-form-field">

                        <label for="valid_until">
                            Valid Until
                        </label>

                        <input
                            type="date"
                            id="valid_until"
                            name="valid_until"
                            value="<?= $oldPriceValue('valid_until') ?>"
                        >

                    </div>

                </div>

                <div class="partner-service-form-notice">

                    <span
                        class="partner-service-form-notice-icon"
                        aria-hidden="true"
                    >
                        i
                    </span>

                    <div>
                        <strong>Price approval</strong>

                        <p>
                            Your submitted price will be reviewed
                            separately from your service. It will not
                            appear publicly until an administrator
                            approves it.
                        </p>
                    </div>

                </div>

                <div class="partner-service-form-actions">

                    <a
                        href="/partner/dashboard"
                        class="partner-service-secondary-button"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="partner-service-primary-button"
                    >
                        Submit Price
                        <span aria-hidden="true">→</span>
                    </button>

                </div>

            </form>

        </div>

        <!-- EXISTING PRICES -->
        <section class="partner-pricing-history">

            <div class="partner-pricing-section-heading">

                <div>
                    <span class="partner-services-eyebrow">
                        PRICE HISTORY
                    </span>

                    <h2>Submitted Prices</h2>

                    <p>
                        Review the pricing records associated with this service.
                    </p>
                </div>

            </div>

            <?php if ($submittedPrices === []): ?>

                <div class="partner-pricing-empty">
                    <h3>No prices submitted yet</h3>

                    <p>
                        Your submitted prices will appear here
                        with their review status.
                    </p>
                </div>

            <?php else: ?>

                <div class="partner-pricing-table-wrapper">

                    <table class="partner-pricing-table">

                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Pricing Unit</th>
                                <th>Validity</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($submittedPrices as $price): ?>

                                <?php
                                $priceAmount = (float) (
                                    $price['amount'] ?? 0
                                );

                                $priceCurrency = (string) (
                                    $price['currency'] ?? 'USD'
                                );

                                $priceUnit = (string) (
                                    $price['pricing_unit'] ?? ''
                                );

                                $unitLabels = [
                                    'per_person' => 'Per Person',
                                    'per_night' => 'Per Night',
                                    'per_package' => 'Per Package',
                                ];

                                $unitLabel = $unitLabels[$priceUnit]
                                    ?? ucfirst(str_replace('_', ' ', $priceUnit));

                                $priceStatus = (string) (
                                    $price['status'] ?? 'submitted'
                                );

                                $priceStatusLabel = $priceStatusLabels[$priceStatus]
                                    ?? 'Pending';

                                $priceStatusClass = $priceStatusClasses[$priceStatus]
                                    ?? 'submitted';

                                $validFrom = $price['valid_from'] ?? null;
                                $validUntil = $price['valid_until'] ?? null;
                                ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?= $escapePrice($priceCurrency) ?>
                                            <?= number_format($priceAmount, 2) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= $escapePrice($unitLabel) ?>
                                    </td>

                                    <td>
                                        <?php if ($validFrom || $validUntil): ?>

                                            <?= $validFrom
                                                ? $escapePrice($validFrom)
                                                : 'No start date' ?>

                                            <span aria-hidden="true">–</span>

                                            <?= $validUntil
                                                ? $escapePrice($validUntil)
                                                : 'No end date' ?>

                                        <?php else: ?>

                                            No date restriction

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="partner-service-status partner-service-status--<?= $escapePrice($priceStatusClass) ?>">
                                            <?= $escapePrice($priceStatusLabel) ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    </div>

</section>
