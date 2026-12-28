<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Partner Service Creation
 */

$escapeServiceForm = static function (mixed $value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

    $destinationOptions = [];

    if (
        isset($availableDestinations) &&
        is_array($availableDestinations)
    ) {
        $destinationOptions = $availableDestinations;
    }

$oldServiceData = $_SESSION['partner_service_old'] ?? [];

if (!is_array($oldServiceData)) {
    $oldServiceData = [];
}

$serviceError = $_SESSION['partner_service_error'] ?? null;

unset(
    $_SESSION['partner_service_old'],
    $_SESSION['partner_service_error']
);

$oldValue = static function (string $key) use (
    $oldServiceData,
    $escapeServiceForm
): string {
    $value = $oldServiceData[$key] ?? '';

    return is_scalar($value)
        ? $escapeServiceForm($value)
        : '';
};

$oldDestinationIds = $oldServiceData['destination_ids'] ?? [];

if (!is_array($oldDestinationIds)) {
    $oldDestinationIds = [];
}

$oldDestinationIds = array_map(
    'strval',
    $oldDestinationIds
);

$oldItineraryDays = $oldServiceData['itinerary_days'] ?? [];

if (!is_array($oldItineraryDays)) {
    $oldItineraryDays = [];
}

$oldServiceType = (string) ($oldServiceData['service_type'] ?? '');

$showTourBuilder = in_array(
    $oldServiceType,
    ['tour', 'package'],
    true
);
?>

<section class="partner-service-form-page">

    <div class="partner-service-form-container">

        <a
            href="/partner/dashboard"
            class="partner-service-back-link"
        >
            <span aria-hidden="true">←</span>
            Back to My Services
        </a>

        <header class="partner-service-form-header">

            <span class="partner-services-eyebrow">
                PARTNER PORTAL
            </span>

            <h1>Add a New Service</h1>

            <p>
                Introduce your tourism service to international
                visitors. Your submission will be reviewed before
                it becomes publicly available.
            </p>

        </header>

        <?php if (is_string($serviceError) && $serviceError !== ''): ?>

            <div class="partner-service-form-alert" role="alert">
                <?= $escapeServiceForm($serviceError) ?>
            </div>

        <?php endif; ?>

        <form
            action="/partner/services/create"
            method="POST"
            class="partner-service-form"
            id="partnerServiceCreationForm"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $escapeServiceForm($csrfToken ?? '') ?>"
            >

            <!-- SECTION 01: BASIC INFORMATION -->

            <div class="partner-service-form-section">

                <div class="partner-service-form-section-heading">
                    <span class="partner-service-form-step">01</span>

                    <div>
                        <h2>Service Information</h2>
                        <p>Tell visitors what your business offers.</p>
                    </div>
                </div>

                <div class="partner-service-form-grid">

                    <div class="partner-service-form-field partner-service-form-field--full">

                        <label for="service_name">
                            Service Name
                            <span aria-hidden="true">*</span>
                        </label>

                        <input
                            type="text"
                            id="service_name"
                            name="service_name"
                            maxlength="180"
                            value="<?= $oldValue('service_name') ?>"
                            placeholder="e.g. Simien Mountains Guided Trek"
                            required
                        >

                    </div>

                    <div class="partner-service-form-field">

                        <label for="service_type">
                            Service Type
                            <span aria-hidden="true">*</span>
                        </label>

                        <select
                            id="service_type"
                            name="service_type"
                            required
                        >
                            <option value="">Select service type</option>

                            <option
                                value="tour"
                                <?= $oldServiceType === 'tour' ? 'selected' : '' ?>
                            >
                                Tour
                            </option>

                            <option
                                value="accommodation"
                                <?= $oldServiceType === 'accommodation' ? 'selected' : '' ?>
                            >
                                Accommodation
                            </option>

                            <option
                                value="experience"
                                <?= $oldServiceType === 'experience' ? 'selected' : '' ?>
                            >
                                Experience
                            </option>

                            <option
                                value="package"
                                <?= $oldServiceType === 'package' ? 'selected' : '' ?>
                            >
                                Travel Package
                            </option>

                        </select>

                        <small>
                            Tours organize guided trips. Packages combine
                            services such as transport, accommodation and activities.
                        </small>

                    </div>

                    <div class="partner-service-form-field">

                        <label for="destination_id">
                            Primary Destination
                            <span aria-hidden="true">*</span>
                        </label>

                        <select
                            id="destination_id"
                            name="destination_id"
                            required
                        >

                            <option value="">
                                Select primary destination
                            </option>

                            <?php foreach ($destinationOptions as $destination): ?>

                                <?php
                                $destinationId = (int) (
                                    $destination['id'] ?? 0
                                );

                                $destinationName = (string) (
                                    $destination['name'] ?? ''
                                );
                                ?>

                                <?php if ($destinationId > 0 && $destinationName !== ''): ?>

                                    <option
                                        value="<?= $destinationId ?>"
                                        <?= $oldValue('destination_id') === (string) $destinationId ? 'selected' : '' ?>
                                    >
                                        <?= $escapeServiceForm($destinationName) ?>
                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <small>
                            Choose the main destination associated with this service.
                        </small>

                        <?php if ($destinationOptions === []): ?>

                            <small>
                                No published destinations are currently available.
                            </small>

                        <?php endif; ?>

                    </div>

                    <div class="partner-service-form-field partner-service-form-field--full">

                        <label for="description">
                            Service Description
                            <span aria-hidden="true">*</span>
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="7"
                            maxlength="5000"
                            placeholder="Describe the service, what visitors can expect, and what makes it special..."
                            required
                        ><?= $oldValue('description') ?></textarea>

                    </div>

                </div>

            </div>

            <!-- SECTION 02: TOUR DESTINATIONS AND ITINERARY -->

            <div
                class="partner-service-tour-builder"
                id="partnerTourBuilder"
                <?= $showTourBuilder ? '' : 'hidden' ?>
            >

                <div class="partner-service-form-section">

                    <div class="partner-service-form-section-heading">
                        <span class="partner-service-form-step">02</span>

                        <div>
                            <h2>Tour Destinations</h2>
                            <p>
                                Select every destination included in your tour
                                or travel package.
                            </p>
                        </div>
                    </div>

                    <div class="partner-tour-intro">
                        <span class="partner-tour-intro-icon">✦</span>

                        <div>
                            <strong>Build a journey across Ethiopia</strong>
                            <p>
                                Your primary destination is included automatically.
                                Add other destinations to show visitors the complete route.
                            </p>
                        </div>
                    </div>

                    <div class="partner-service-form-field partner-service-form-field--full">

                        <label>
                            Additional Destinations
                        </label>

                        <div class="partner-tour-destination-grid">

                            <?php foreach ($destinationOptions as $destination): ?>

                                <?php
                                $destinationId = (int) (
                                    $destination['id'] ?? 0
                                );

                                $destinationName = (string) (
                                    $destination['name'] ?? ''
                                );

                                $isPrimary = $oldValue('destination_id') ===
                                    (string) $destinationId;

                                $isSelected = $isPrimary ||
                                    in_array(
                                        (string) $destinationId,
                                        $oldDestinationIds,
                                        true
                                    );
                                ?>

                                <?php if ($destinationId > 0 && $destinationName !== ''): ?>

                                    <label class="partner-tour-destination-option">

                                        <input
                                            type="checkbox"
                                            name="destination_ids[]"
                                            value="<?= $destinationId ?>"
                                            <?= $isSelected ? 'checked' : '' ?>
                                        >

                                        <span class="partner-tour-destination-check">
                                            ✓
                                        </span>

                                        <span class="partner-tour-destination-name">
                                            <?= $escapeServiceForm($destinationName) ?>
                                        </span>

                                        <?php if ($isPrimary): ?>
                                            <span class="partner-tour-primary-label">
                                                Primary
                                            </span>
                                        <?php endif; ?>

                                    </label>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                        <small>
                            You can select up to 30 destinations.
                            The primary destination is always included.
                        </small>

                    </div>

                </div>

                <div class="partner-service-form-section">

                    <div class="partner-service-form-section-heading">
                        <span class="partner-service-form-step">03</span>

                        <div>
                            <h2>Day-by-Day Itinerary</h2>
                            <p>
                                Organize the visitor's journey into clear,
                                informative daily activities.
                            </p>
                        </div>
                    </div>

                    <div class="partner-tour-itinerary-intro">

                        <div>
                            <span class="partner-tour-itinerary-icon">▤</span>
                        </div>

                        <div>
                            <strong>Your journey, day by day</strong>
                            <p>
                                Explain where visitors will go, what they will
                                experience, and where each day takes place.
                            </p>
                        </div>

                    </div>

                    <div
                        id="partnerItineraryDays"
                        class="partner-itinerary-days"
                    >

                        <?php foreach ($oldItineraryDays as $index => $day): ?>

                            <?php if (!is_array($day)) {
                                continue;
                            } ?>

                            <article class="partner-itinerary-day">

                                <div class="partner-itinerary-day-heading">

                                    <span class="partner-itinerary-day-number">
                                        Day <?= (int) $index + 1 ?>
                                    </span>

                                    <button
                                        type="button"
                                        class="partner-itinerary-remove"
                                        aria-label="Remove this itinerary day"
                                    >
                                        Remove
                                    </button>

                                </div>

                                <div class="partner-service-form-grid">

                                    <div class="partner-service-form-field partner-service-form-field--full">

                                        <label>
                                            Day Title
                                            <span aria-hidden="true">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            name="itinerary_days[<?= (int) $index ?>][title]"
                                            maxlength="180"
                                            value="<?= $escapeServiceForm($day['title'] ?? '') ?>"
                                            placeholder="e.g. Arrival in Addis Ababa"
                                        >

                                    </div>

                                    <div class="partner-service-form-field partner-service-form-field--full">

                                        <label>
                                            Location
                                        </label>

                                        <input
                                            type="text"
                                            name="itinerary_days[<?= (int) $index ?>][location]"
                                            maxlength="180"
                                            value="<?= $escapeServiceForm($day['location'] ?? '') ?>"
                                            placeholder="e.g. Addis Ababa"
                                        >

                                    </div>

                                    <div class="partner-service-form-field partner-service-form-field--full">

                                        <label>
                                            Daily Activities
                                            <span aria-hidden="true">*</span>
                                        </label>

                                        <textarea
                                            name="itinerary_days[<?= (int) $index ?>][description]"
                                            rows="4"
                                            maxlength="20000"
                                            placeholder="Describe the day's activities, places to visit, experiences and arrangements..."
                                        ><?= $escapeServiceForm($day['description'] ?? '') ?></textarea>

                                    </div>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <button
                        type="button"
                        class="partner-itinerary-add-button"
                        id="partnerAddItineraryDay"
                    >
                        <span aria-hidden="true">+</span>
                        Add Another Day
                    </button>

                    <p class="partner-itinerary-help">
                        Adding an itinerary is optional at this submission stage.
                        You can organize up to 60 days.
                    </p>

                </div>

            </div>

            <!-- SECTION: INCLUSIONS AND EXCLUSIONS -->

            <div class="partner-service-form-section">

                <div class="partner-service-form-section-heading">
                    <span class="partner-service-form-step" id="inclusionsStep">
                        <?= $showTourBuilder ? '04' : '02' ?>
                    </span>

                    <div>
                        <h2>What Is Included?</h2>
                        <p>Help visitors understand exactly what they receive.</p>
                    </div>
                </div>

                <div class="partner-service-form-grid">

                    <div class="partner-service-form-field partner-service-form-field--full">

                        <label for="inclusions">
                            Inclusions
                        </label>

                        <textarea
                            id="inclusions"
                            name="inclusions"
                            rows="5"
                            maxlength="5000"
                            placeholder="For example: professional guide, transportation, entrance fees..."
                        ><?= $oldValue('inclusions') ?></textarea>

                        <small>
                            List the services and benefits included in your offer.
                        </small>

                    </div>

                    <div class="partner-service-form-field partner-service-form-field--full">

                        <label for="exclusions">
                            Exclusions
                        </label>

                        <textarea
                            id="exclusions"
                            name="exclusions"
                            rows="5"
                            maxlength="5000"
                            placeholder="For example: personal expenses, international flights, travel insurance..."
                        ><?= $oldValue('exclusions') ?></textarea>

                        <small>
                            Mention additional expenses that visitors should expect.
                        </small>

                    </div>

                </div>

            </div>

            <!-- SUBMISSION NOTICE -->

            <div class="partner-service-form-notice">

                <span
                    class="partner-service-form-notice-icon"
                    aria-hidden="true"
                >
                    i
                </span>

                <div>
                    <strong>What happens next?</strong>

                    <p>
                        Your service will be submitted for review.
                        You can add its pricing after submission.
                        Neither the service nor its prices will appear
                        publicly until approved by ETHIOPIA ÉLITE.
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
                    <?= $destinationOptions === [] ? 'disabled' : '' ?>
                >
                    Submit Service
                    <span aria-hidden="true">→</span>
                </button>

            </div>

        </form>

    </div>

</section>

<style>
.partner-service-tour-builder[hidden] {
    display: none !important;
}

.partner-service-tour-builder {
    animation: partnerTourReveal .35s ease both;
}

@keyframes partnerTourReveal {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.partner-tour-intro,
.partner-tour-itinerary-intro {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 20px;
    margin-bottom: 24px;
    border: 1px solid rgba(198, 161, 91, .25);
    border-radius: 13px;
    background: linear-gradient(120deg, #f8f5ed, #fffdf9);
}

.partner-tour-intro-icon,
.partner-tour-itinerary-icon {
    display: flex;
    flex: 0 0 40px;
    width: 40px;
    height: 40px;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #173d32;
    color: #e5cc91;
    font-size: 20px;
}

.partner-tour-intro strong,
.partner-tour-itinerary-intro strong {
    display: block;
    color: #173d32;
    font-size: 15px;
    margin-bottom: 5px;
}

.partner-tour-intro p,
.partner-tour-itinerary-intro p {
    margin: 0;
    color: #6e7069;
    font-size: 13px;
    line-height: 1.7;
}

.partner-tour-destination-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 11px;
    margin-top: 10px;
}

.partner-tour-destination-option {
    position: relative;
    display: flex;
    min-height: 55px;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border: 1px solid #e6e2d9;
    border-radius: 10px;
    background: #fff;
    cursor: pointer;
    transition: border-color .2s ease, background .2s ease,
                transform .2s ease;
}

.partner-tour-destination-option:hover {
    border-color: #c6a15b;
    transform: translateY(-2px);
}

.partner-tour-destination-option:has(input:checked) {
    border-color: #b99a5b;
    background: #faf7ef;
}

.partner-tour-destination-option input {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
}

.partner-tour-destination-check {
    display: flex;
    flex: 0 0 21px;
    width: 21px;
    height: 21px;
    align-items: center;
    justify-content: center;
    border: 1px solid #c9c6bd;
    border-radius: 6px;
    color: transparent;
    font-size: 12px;
    transition: all .2s ease;
}

.partner-tour-destination-option input:checked +
.partner-tour-destination-check {
    background: #173d32;
    border-color: #173d32;
    color: #fff;
}

.partner-tour-destination-option input:focus-visible +
.partner-tour-destination-check {
    outline: 3px solid rgba(198, 161, 91, .4);
    outline-offset: 3px;
}

.partner-tour-destination-name {
    flex: 1;
    min-width: 0;
    color: #343a34;
    font-size: 13px;
    font-weight: 600;
}

.partner-tour-primary-label {
    padding: 4px 7px;
    border-radius: 5px;
    background: #173d32;
    color: #f5e7c4;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.partner-itinerary-days {
    display: grid;
    gap: 18px;
}

.partner-itinerary-day {
    padding: 23px;
    border: 1px solid #e8e3d9;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(25, 35, 28, .035);
}

.partner-itinerary-day-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 16px;
    margin-bottom: 19px;
    border-bottom: 1px solid #eeeae2;
}

.partner-itinerary-day-number {
    display: inline-flex;
    align-items: center;
    padding: 7px 13px;
    border-radius: 20px;
    background: #173d32;
    color: #f1dfb6;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .5px;
}

.partner-itinerary-remove {
    padding: 7px 11px;
    border: 1px solid #ead9d5;
    border-radius: 7px;
    background: #fff;
    color: #9b4940;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.partner-itinerary-remove:hover {
    background: #fbf0ee;
}

.partner-itinerary-add-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 20px;
    padding: 12px 18px;
    border: 1px dashed #b99a5b;
    border-radius: 9px;
    background: #faf8f2;
    color: #173d32;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
}

.partner-itinerary-add-button:hover {
    background: #f2ecdc;
    border-color: #173d32;
}

.partner-itinerary-add-button span {
    font-size: 22px;
    line-height: 1;
}

.partner-itinerary-help {
    margin-top: 12px;
    color: #77766f;
    font-size: 12px;
    line-height: 1.6;
}

@media (max-width: 650px) {
    .partner-tour-destination-grid {
        grid-template-columns: 1fr;
    }

    .partner-itinerary-day {
        padding: 16px;
    }

    .partner-tour-intro,
    .partner-tour-itinerary-intro {
        padding: 15px;
    }
}
</style>

<script>
(function () {
    'use strict';

    const serviceType = document.getElementById('service_type');
    const primaryDestination = document.getElementById('destination_id');
    const tourBuilder = document.getElementById('partnerTourBuilder');
    const itineraryContainer = document.getElementById('partnerItineraryDays');
    const addDayButton = document.getElementById('partnerAddItineraryDay');
    const inclusionsStep = document.getElementById('inclusionsStep');

    if (
        !serviceType ||
        !primaryDestination ||
        !tourBuilder ||
        !itineraryContainer ||
        !addDayButton
    ) {
        return;
    }

    let nextDayIndex = 0;

    function updateDayNumbers() {
        const days = itineraryContainer.querySelectorAll(
            '.partner-itinerary-day'
        );

        days.forEach(function (day, index) {
            const number = day.querySelector(
                '.partner-itinerary-day-number'
            );

            if (number) {
                number.textContent = 'Day ' + (index + 1);
            }
        });
    }

    function synchronizePrimaryDestination() {
        const primaryId = primaryDestination.value;

        document.querySelectorAll(
            'input[name="destination_ids[]"]'
        ).forEach(function (checkbox) {
            const option = checkbox.closest(
                '.partner-tour-destination-option'
            );

            const label = option
                ? option.querySelector('.partner-tour-primary-label')
                : null;

            if (checkbox.value === primaryId) {
                checkbox.checked = true;

                if (!label && option) {
                    const primaryLabel = document.createElement('span');
                    primaryLabel.className = 'partner-tour-primary-label';
                    primaryLabel.textContent = 'Primary';
                    option.appendChild(primaryLabel);
                }
            } else if (label) {
                label.remove();
            }
        });
    }

    function updateServiceType() {
        const isTourOrPackage = (
            serviceType.value === 'tour' ||
            serviceType.value === 'package'
        );

        tourBuilder.hidden = !isTourOrPackage;

        if (inclusionsStep) {
            inclusionsStep.textContent = isTourOrPackage ? '04' : '02';
        }

        if (isTourOrPackage) {
            synchronizePrimaryDestination();
        }
    }

    function addItineraryDay() {
        const currentDays = itineraryContainer.querySelectorAll(
            '.partner-itinerary-day'
        ).length;

        if (currentDays >= 60) {
            alert('You can add a maximum of 60 itinerary days.');
            return;
        }

        const index = nextDayIndex++;

        const article = document.createElement('article');
        article.className = 'partner-itinerary-day';

        article.innerHTML = `
            <div class="partner-itinerary-day-heading">
                <span class="partner-itinerary-day-number"></span>

                <button
                    type="button"
                    class="partner-itinerary-remove"
                    aria-label="Remove this itinerary day"
                >
                    Remove
                </button>
            </div>

            <div class="partner-service-form-grid">

                <div class="partner-service-form-field partner-service-form-field--full">
                    <label>
                        Day Title
                        <span aria-hidden="true">*</span>
                    </label>

                    <input
                        type="text"
                        name="itinerary_days[${index}][title]"
                        maxlength="180"
                        placeholder="e.g. Arrival in Addis Ababa"
                    >
                </div>

                <div class="partner-service-form-field partner-service-form-field--full">
                    <label>Location</label>

                    <input
                        type="text"
                        name="itinerary_days[${index}][location]"
                        maxlength="180"
                        placeholder="e.g. Addis Ababa"
                    >
                </div>

                <div class="partner-service-form-field partner-service-form-field--full">
                    <label>
                        Daily Activities
                        <span aria-hidden="true">*</span>
                    </label>

                    <textarea
                        name="itinerary_days[${index}][description]"
                        rows="4"
                        maxlength="20000"
                        placeholder="Describe the day's activities, places to visit, experiences and arrangements..."
                    ></textarea>
                </div>

            </div>
        `;

        itineraryContainer.appendChild(article);

        updateDayNumbers();

        article.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        const titleInput = article.querySelector(
            'input[name$="[title]"]'
        );

        if (titleInput) {
            titleInput.focus({
                preventScroll: true
            });
        }
    }

    addDayButton.addEventListener('click', addItineraryDay);

    serviceType.addEventListener('change', updateServiceType);

    primaryDestination.addEventListener(
        'change',
        synchronizePrimaryDestination
    );

    itineraryContainer.addEventListener('click', function (event) {
        const removeButton = event.target.closest(
            '.partner-itinerary-remove'
        );

        if (!removeButton) {
            return;
        }

        const day = removeButton.closest(
            '.partner-itinerary-day'
        );

        if (day) {
            day.remove();
            updateDayNumbers();
        }
    });

    // Ensure dynamically added indexes do not conflict with restored rows.
    itineraryContainer.querySelectorAll(
        'input[name], textarea[name]'
    ).forEach(function (field) {
        const match = field.name.match(
            /^itinerary_days\[(\d+)\]/
        );

        if (match) {
            nextDayIndex = Math.max(
                nextDayIndex,
                Number(match[1]) + 1
            );
        }
    });

    updateDayNumbers();
    updateServiceType();

})();
</script>
