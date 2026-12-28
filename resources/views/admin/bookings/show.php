<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Booking Details
|--------------------------------------------------------------------------
*/

$admin = isset($admin) && is_array($admin) ? $admin : [];
$booking = isset($booking) && is_array($booking) ? $booking : [];
$departures = isset($departures) && is_array($departures) ? $departures : [];
$payments = isset($payments) && is_array($payments) ? $payments : [];

$quotes = isset($booking['quotes']) && is_array($booking['quotes'])
    ? $booking['quotes']
    : [];

$activeQuote = isset($booking['active_quote'])
    && is_array($booking['active_quote'])
        ? $booking['active_quote']
        : null;

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

$isEmbedded = isset($isEmbedded) && $isEmbedded === true;

$message = isset($message) && is_string($message)
    ? $message
    : '';

$messageType = isset($messageType) && is_string($messageType)
    ? strtolower($messageType)
    : 'info';

$escape = static function ($value): string {
    if (!is_scalar($value) && $value !== null) {
        $value = '';
    }

    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

/*
|--------------------------------------------------------------------------
| ACTIVE QUOTATION PREFILL VALUES
|--------------------------------------------------------------------------
*/

$quoteAmountValue = $activeQuote['amount'] ?? '';

$quoteCurrencyValue = strtoupper(
    trim((string) ($activeQuote['currency'] ?? 'ETB'))
);

if (!in_array($quoteCurrencyValue, ['ETB', 'USD'], true)) {
    $quoteCurrencyValue = 'ETB';
}

$quoteExpiryValue = '';

$rawQuoteExpiry = trim(
    (string) ($activeQuote['valid_until'] ?? '')
);

if ($rawQuoteExpiry !== '') {
    try {
        $quoteExpiryValue = (new DateTimeImmutable($rawQuoteExpiry))
            ->format('Y-m-d\TH:i');
    } catch (Throwable $exception) {
        $quoteExpiryValue = '';
    }
}

$quoteMessageValue = (string) (
    $activeQuote['quote_message'] ?? ''
);

/*
|--------------------------------------------------------------------------
| ADMIN AND BOOKING INFORMATION
|--------------------------------------------------------------------------
*/

$adminName = trim((string) ($admin['name'] ?? 'Administrator'));

if ($adminName === '') {
    $adminName = 'Administrator';
}

$initial = strtoupper(substr($adminName, 0, 1));

$bookingId = max(0, (int) ($booking['id'] ?? 0));

$bookingStatus = strtolower(
    trim((string) ($booking['status'] ?? 'new'))
);

$reservationStatus = strtolower(
    trim((string) ($booking['reservation_status'] ?? ''))
);

$bookingStatusOptions = [
    'new',
    'contacted',
    'confirmed',
    'declined',
    'cancelled',
];

if (!in_array($bookingStatus, $bookingStatusOptions, true)) {
    $bookingStatus = 'new';
}

$canCreateQuote = in_array(
    $bookingStatus,
    ['new', 'contacted'],
    true
);

$reservationStatusOptions = [
    'held',
    'confirmed',
    'released',
    'expired',
];

if (!in_array($reservationStatus, $reservationStatusOptions, true)) {
    $reservationStatus = '';
}

$messageTypes = ['success', 'error', 'warning', 'info'];

if (!in_array($messageType, $messageTypes, true)) {
    $messageType = 'info';
}

$formatLabel = static function ($value): string {
    $value = trim((string) ($value ?? ''));

    if ($value === '') {
        return 'Not specified';
    }

    return ucfirst(str_replace('_', ' ', $value));
};

$formatDate = static function ($value): string {
    $value = trim((string) ($value ?? ''));

    return $value !== '' ? $value : 'Not specified';
};

$hasReservation = !empty($booking['reservation_id']);

$reservationId = $hasReservation
    ? (int) $booking['reservation_id']
    : 0;

$travellerCount = max(
    0,
    (int) ($booking['traveller_count'] ?? 0)
);

$reservedTravellers = max(
    0,
    (int) ($booking['reserved_travellers'] ?? $travellerCount)
);

$customerName = trim((string) ($booking['full_name'] ?? ''));

if ($customerName === '') {
    $customerName = 'Customer';
}

$destinationName = trim(
    (string) ($booking['destination_name'] ?? '')
);

$serviceName = trim(
    (string) ($booking['service_name'] ?? '')
);

$isDestinationBooking = !empty($booking['destination_id'])
    && empty($booking['service_id']);

$bookingTitle = $isDestinationBooking
    ? ($destinationName !== '' ? $destinationName : 'Destination booking')
    : ($serviceName !== '' ? $serviceName : 'Service booking');

$bookingType = $isDestinationBooking
    ? 'Direct destination booking'
    : $formatLabel($booking['service_type'] ?? '');

$canReleaseReservation = $hasReservation
    && in_array($reservationStatus, ['held', 'confirmed'], true);

$canConfirmReservation = $hasReservation
    && $reservationStatus === 'held';

/*
|--------------------------------------------------------------------------
| DASHBOARD WORKSPACE URLS
|--------------------------------------------------------------------------
*/

$bookingsUrl = $isEmbedded
    ? '/admin/bookings?embedded=1'
    : '/admin/bookings';

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#142d26">

    <title>Booking #<?= $bookingId ?> | ETHIOPIA ÉLITE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="/assets/css/admin-bookings.css">

</head>

<body class="<?= $isEmbedded ? 'admin-embedded' : '' ?>">

<div class="admin-layout">

    <!-- ADMIN SIDEBAR -->

    <aside class="admin-sidebar">

        <a class="admin-brand" href="/admin">

            <span class="brand-mark">É</span>

            <span>
                ETHIOPIA <strong>ÉLITE</strong>
                <small>ADMINISTRATION</small>
            </span>

        </a>

        <nav class="admin-navigation">

            <a class="nav-item" href="/admin">
                <img src="/assets/images/icons/layout-dashboard.svg" alt="">
                <span>Dashboard</span>
            </a>

            <a class="nav-item" href="/admin/destinations">
                <img src="/assets/images/icons/map.svg" alt="">
                <span>Destinations</span>
            </a>

            <a class="nav-item" href="/admin/tours">
                <img src="/assets/images/icons/globe.svg" alt="">
                <span>Tours & Packages</span>
            </a>

            <a class="nav-item" href="/admin/experiences">
                <img src="/assets/images/icons/globe.svg" alt="">
                <span>Experiences</span>
            </a>

            <a
                class="nav-item active"
                href="<?= $escape($bookingsUrl) ?>"
            >
                <img src="/assets/images/icons/map.svg" alt="">
                <span>Bookings & Payments</span>
            </a>

            <a class="nav-item" href="/admin/departures">
                <img src="/assets/images/icons/map.svg" alt="">
                <span>Departures</span>
            </a>

            <a class="nav-item" href="/admin/users">
                <img src="/assets/images/icons/circle-user.svg" alt="">
                <span>Users</span>
            </a>

            <a class="nav-item" href="/admin/destination-reviews">
                <img src="/assets/images/icons/star.svg" alt="">
                <span>Reviews</span>
            </a>

            <a class="nav-item" href="/discover">
                <img src="/assets/images/icons/globe.svg" alt="">
                <span>View Website</span>
            </a>

        </nav>

        <div class="sidebar-account">

            <div class="account-avatar">
                <?= $escape($initial) ?>
            </div>

            <div class="account-information">
                <strong><?= $escape($adminName) ?></strong>
                <span>Administrator</span>
            </div>

            <form method="POST" action="/admin/logout">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >

                <button
                    class="logout-button"
                    type="submit"
                    title="Log out"
                >
                    <img
                        src="/assets/images/icons/log-out (1).svg"
                        alt="Log out"
                    >
                </button>

            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="admin-main">

        <header class="booking-topbar">

            <div>

                <span class="eyebrow">
                    BOOKING MANAGEMENT / DETAILS
                </span>

                <h1>Booking #<?= $bookingId ?></h1>

                <p>
                    Review customer information, manage reservations
                    and verify payments.
                </p>

            </div>

            <a
                class="booking-secondary-button"
                href="<?= $escape($bookingsUrl) ?>"
            >
                ← All bookings
            </a>

        </header>

        <?php if ($message !== ''): ?>

            <div class="booking-alert <?= $escape($messageType) ?>">
                <?= $escape($message) ?>
            </div>

        <?php endif; ?>

        <?php if ($bookingId <= 0): ?>

            <section class="booking-panel">

                <div class="booking-empty">

                    <span>Booking information unavailable</span>

                    <small>
                        A valid booking identifier was not supplied.
                    </small>

                    <p>
                        <a
                            class="booking-view-link"
                            href="<?= $escape($bookingsUrl) ?>"
                        >
                            Return to bookings
                        </a>
                    </p>

                </div>

            </section>

        <?php else: ?>

            <!-- BOOKING INFORMATION AND RESERVATION -->

            <div class="booking-detail-grid">

                <section class="booking-panel">

                    <div class="booking-panel-heading">

                        <div>
                            <span class="eyebrow">CUSTOMER REQUEST</span>
                            <h2>Enquiry information</h2>
                        </div>

                        <span class="booking-status status-<?= $escape($bookingStatus) ?>">
                            <?= $escape($formatLabel($bookingStatus)) ?>
                        </span>

                    </div>

                    <div class="booking-information-grid">

                        <div>
                            <span>Customer name</span>
                            <strong><?= $escape($customerName) ?></strong>
                        </div>

                        <div>
                            <span>Email address</span>
                            <strong><?= $escape($booking['email'] ?? 'Not provided') ?></strong>
                        </div>

                        <div>
                            <span>Phone number</span>
                            <strong><?= $escape($booking['phone'] ?? 'Not provided') ?></strong>
                        </div>

                        <div>
                            <span><?= $isDestinationBooking ? 'Destination' : 'Tour / Service' ?></span>
                            <strong><?= $escape($bookingTitle) ?></strong>
                        </div>

                        <div>
                            <span>Booking type</span>
                            <strong><?= $escape($bookingType) ?></strong>
                        </div>

                        <div>
                            <span>Number of travellers</span>
                            <strong><?= number_format($travellerCount) ?></strong>
                        </div>

                        <div>
                            <span>Preferred start date</span>
                            <strong><?= $escape($formatDate($booking['preferred_start_date'] ?? '')) ?></strong>
                        </div>

                        <div>
                            <span>Preferred end date</span>
                            <strong><?= $escape($formatDate($booking['preferred_end_date'] ?? '')) ?></strong>
                        </div>

                        <div>
                            <span>Enquiry received</span>
                            <strong><?= $escape($formatDate($booking['created_at'] ?? '')) ?></strong>
                        </div>

                    </div>

                    <div class="booking-message">

                        <span>Customer message</span>

                        <p>
                            <?= nl2br($escape($booking['message'] ?? 'No additional message.')) ?>
                        </p>

                    </div>

                </section>

                <!-- RESERVATION MANAGEMENT -->

                <section class="booking-panel">

                    <div class="booking-panel-heading">

                        <div>
                            <span class="eyebrow">RESERVATION CONTROL</span>
                            <h2>Seat allocation</h2>
                        </div>

                    </div>

                    <?php if ($isDestinationBooking): ?>

                        <div class="reservation-summary">

                            <span>Direct destination booking</span>

                            <strong>Administrator availability management</strong>

                            <p>Destination: <?= $escape($bookingTitle) ?></p>

                            <p>
                                Requested travellers:
                                <?= number_format($travellerCount) ?>
                            </p>

                            <p>
                                Preferred dates:
                                <?= $escape($formatDate($booking['preferred_start_date'] ?? '')) ?>
                                –
                                <?= $escape($formatDate($booking['preferred_end_date'] ?? '')) ?>
                            </p>

                            <p class="booking-help">
                                This booking does not require a tour departure or seat hold.
                                Review availability and manage the customer's request directly.
                            </p>

                        </div>

                    <?php else: ?>

                        <?php if ($hasReservation): ?>

                            <div class="reservation-summary">

                                <span>Reservation #<?= $reservationId ?></span>

                                <strong><?= $escape($formatLabel($reservationStatus)) ?></strong>

                                <p>
                                    Travellers:
                                    <?= number_format($reservedTravellers) ?>
                                </p>

                                <?php if (!empty($booking['hold_expires_at'])): ?>
                                    <p>
                                        Hold expiry:
                                        <?= $escape($booking['hold_expires_at']) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($booking['departure_start_date'])): ?>
                                    <p>
                                        Departure:
                                        <?= $escape($booking['departure_start_date']) ?>
                                    </p>
                                <?php endif; ?>

                            </div>

                            <?php if ($canConfirmReservation): ?>

                                <form
                                    method="POST"
                                    action="/admin/bookings/confirm"
                                    class="booking-form confirm-form"
                                >

                                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">

                                    <?php if ($isEmbedded): ?>
                                        <input type="hidden" name="embedded" value="1">
                                    <?php endif; ?>

                                    <input type="hidden" name="enquiry_id" value="<?= $bookingId ?>">
                                    <input type="hidden" name="reservation_id" value="<?= $reservationId ?>">

                                    <p>
                                        Confirm only after the required payment
                                        has been approved.
                                    </p>

                                    <button class="booking-primary-button full-width" type="submit">
                                        Confirm booking
                                    </button>

                                </form>

                            <?php endif; ?>

                            <?php if ($canReleaseReservation): ?>

                                <form
                                    method="POST"
                                    action="/admin/bookings/release"
                                    class="booking-form"
                                >

                                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">

                                    <?php if ($isEmbedded): ?>
                                        <input type="hidden" name="embedded" value="1">
                                    <?php endif; ?>

                                    <input type="hidden" name="enquiry_id" value="<?= $bookingId ?>">
                                    <input type="hidden" name="reservation_id" value="<?= $reservationId ?>">

                                    <label for="release-notes">
                                        Reason / administrator notes
                                    </label>

                                    <textarea
                                        id="release-notes"
                                        name="administrator_notes"
                                        rows="3"
                                        placeholder="Explain why these seats are being released"
                                    ></textarea>

                                    <button class="booking-danger-button" type="submit">
                                        Release reservation
                                    </button>

                                </form>

                            <?php endif; ?>

                            <?php if (!$canConfirmReservation && !$canReleaseReservation): ?>

                                <p class="booking-help">
                                    This reservation is no longer active.
                                    Its current status is
                                    <?= $escape($formatLabel($reservationStatus)) ?>.
                                </p>

                            <?php endif; ?>

                        <?php else: ?>

                            <p class="booking-help">
                                No seats have been allocated to this enquiry.
                                Select an available departure to create a temporary
                                seat hold.
                            </p>

                            <form
                                method="POST"
                                action="/admin/bookings/hold"
                                class="booking-form"
                            >

                                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">

                                <?php if ($isEmbedded): ?>
                                    <input type="hidden" name="embedded" value="1">
                                <?php endif; ?>

                                <input type="hidden" name="enquiry_id" value="<?= $bookingId ?>">

                                <label for="departure-id">Available departure</label>

                                <select id="departure-id" name="departure_id" required>

                                    <option value="">Choose a departure</option>

                                    <?php foreach ($departures as $departure): ?>

                                        <?php
                                        if (!is_array($departure)) {
                                            continue;
                                        }

                                        $departureStatus = strtolower(
                                            (string) ($departure['status'] ?? '')
                                        );

                                        $availableSeats = max(
                                            0,
                                            (int) ($departure['available_seats'] ?? 0)
                                        );

                                        $departureId = (int) ($departure['id'] ?? 0);

                                        if (
                                            $departureStatus !== 'scheduled'
                                            || $availableSeats < $travellerCount
                                            || $departureId <= 0
                                        ) {
                                            continue;
                                        }
                                        ?>

                                        <option value="<?= $departureId ?>">
                                            <?= $escape($formatDate($departure['start_date'] ?? '')) ?>
                                            —
                                            <?= number_format($availableSeats) ?> seats available
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <label for="hold-minutes">Hold duration</label>

                                <select id="hold-minutes" name="hold_minutes">
                                    <option value="15">15 minutes</option>
                                    <option value="30">30 minutes</option>
                                    <option value="45">45 minutes</option>
                                    <option value="60">60 minutes</option>
                                </select>

                                <button class="booking-primary-button full-width" type="submit">
                                    Create seat hold
                                </button>

                            </form>

                        <?php endif; ?>

                    <?php endif; ?>

                </section>

            </div>

            <!-- QUOTATION MANAGEMENT -->

            <section class="booking-panel quotation-panel">

                <div class="booking-panel-heading">

                    <div>
                        <span class="eyebrow">CUSTOMER PRICING</span>
                        <h2>Booking quotation</h2>
                        <p class="booking-help">
                            Issue a price quotation before the customer makes payment.
                        </p>
                    </div>

                    <?php if ($activeQuote !== null): ?>
                        <span class="booking-status status-approved">
                            Active quotation
                        </span>
                    <?php endif; ?>

                </div>

                <?php if ($activeQuote !== null): ?>

                    <div class="quotation-current">

                        <span>Current quoted amount</span>

                        <strong>
                            <?= number_format((float) ($activeQuote['amount'] ?? 0), 2) ?>
                            <?= $escape($activeQuote['currency'] ?? 'ETB') ?>
                        </strong>

                        <p>
                            Valid until:
                            <?= $escape($formatDate($activeQuote['valid_until'] ?? '')) ?>
                        </p>

                        <?php if (!empty($activeQuote['quote_message'])): ?>

                            <div class="booking-message">
                                <span>Quotation message</span>
                                <p>
                                    <?= nl2br($escape($activeQuote['quote_message'])) ?>
                                </p>
                            </div>

                        <?php endif; ?>

                    </div>

                <?php else: ?>

                    <div class="booking-empty">
                        <span>No quotation issued yet</span>
                        <small>
                            Create a quotation for the customer to review before payment.
                        </small>
                    </div>

                <?php endif; ?>

                <?php if ($canCreateQuote): ?>

                    <form
                        method="POST"
                        action="/admin/bookings/quote"
                        class="booking-form quotation-form"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $escape($csrfToken) ?>"
                        >

                        <?php if ($isEmbedded): ?>
                            <input type="hidden" name="embedded" value="1">
                        <?php endif; ?>

                        <input
                            type="hidden"
                            name="enquiry_id"
                            value="<?= $bookingId ?>"
                        >

                        <h3>
                            <?= $activeQuote !== null
                                ? 'Issue a revised quotation'
                                : 'Create a quotation' ?>
                        </h3>

                        <div class="quotation-fields">

                            <div class="quotation-field">

                                <label for="quote-amount">
                                    Quotation amount
                                </label>

                                <input
                                    type="number"
                                    id="quote-amount"
                                    name="amount"
                                    min="0.01"
                                    max="9999999999.99"
                                    step="0.01"
                                    placeholder="Enter total booking price"
                                    value="<?= $escape($quoteAmountValue) ?>"
                                    required
                                >

                            </div>

                            <div class="quotation-field">

                                <label for="quote-currency">
                                    Currency
                                </label>

                                <select
                                    id="quote-currency"
                                    name="currency"
                                    required
                                >

                                    <option
                                        value="ETB"
                                        <?= $quoteCurrencyValue === 'ETB' ? 'selected' : '' ?>
                                    >
                                        ETB — Ethiopian Birr
                                    </option>

                                    <option
                                        value="USD"
                                        <?= $quoteCurrencyValue === 'USD' ? 'selected' : '' ?>
                                    >
                                        USD — US Dollar
                                    </option>

                                </select>

                            </div>

                            <div class="quotation-field quotation-field-full">

                                <label for="quote-valid-until">
                                    Quotation expiry (optional)
                                </label>

                                <input
                                    type="datetime-local"
                                    id="quote-valid-until"
                                    name="valid_until"
                                    value="<?= $escape($quoteExpiryValue) ?>"
                                >

                                <small>
                                    Leave empty if the quotation has no expiry date.
                                </small>

                            </div>

                            <div class="quotation-field quotation-field-full">

                                <label for="quote-message">
                                    Message and payment instructions
                                </label>

                                <textarea
                                    id="quote-message"
                                    name="quote_message"
                                    rows="4"
                                    maxlength="10000"
                                    placeholder="Explain what is included in this price and any important booking conditions."
                                ><?= $escape($quoteMessageValue) ?></textarea>

                            </div>

                        </div>

                        <button
                            class="booking-primary-button"
                            type="submit"
                        >
                            <?= $activeQuote !== null
                                ? 'Issue revised quotation'
                                : 'Create quotation' ?>
                        </button>

                        <?php if ($activeQuote !== null): ?>

                            <p class="booking-help">
                                Issuing a revised quotation will supersede the previous
                                active quotation. Previous quotation records are preserved.
                            </p>

                        <?php endif; ?>

                    </form>

                <?php else: ?>

                    <p class="booking-help">
                        Quotations cannot be issued while this booking is
                        <?= $escape($formatLabel($bookingStatus)) ?>.
                    </p>

                <?php endif; ?>

                <!-- QUOTATION HISTORY -->

                <?php if ($quotes !== []): ?>

                    <div class="quotation-history">

                        <h3>Quotation history</h3>

                        <div class="booking-table-wrap">

                            <table class="booking-table">

                                <thead>
                                    <tr>
                                        <th>Quotation</th>
                                        <th>Amount</th>
                                        <th>Expiry</th>
                                        <th>Status</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($quotes as $quote): ?>

                                        <?php
                                        if (!is_array($quote)) {
                                            continue;
                                        }

                                        $quoteStatus = strtolower(
                                            trim((string) ($quote['status'] ?? ''))
                                        );

                                        if (!in_array(
                                            $quoteStatus,
                                            ['active', 'superseded', 'withdrawn'],
                                            true
                                        )) {
                                            $quoteStatus = 'withdrawn';
                                        }
                                        ?>

                                        <tr>

                                            <td>
                                                <strong>
                                                    #<?= (int) ($quote['id'] ?? 0) ?>
                                                </strong>

                                                <small>
                                                    <?= $escape($formatDate($quote['created_at'] ?? '')) ?>
                                                </small>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?= number_format((float) ($quote['amount'] ?? 0), 2) ?>
                                                    <?= $escape($quote['currency'] ?? 'ETB') ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= $escape($formatDate($quote['valid_until'] ?? '')) ?>
                                            </td>

                                            <td>
                                                <span class="booking-status status-<?= $escape($quoteStatus) ?>">
                                                    <?= $escape($formatLabel($quoteStatus)) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= $escape($quote['quote_message'] ?? '—') ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                <?php endif; ?>

            </section>

            <!-- PAYMENT RECORDS -->

            <section class="booking-panel">

                <div class="booking-panel-heading">

                    <div>
                        <span class="eyebrow">PAYMENT CONTROL</span>
                        <h2>Payment records</h2>
                    </div>

                    <span class="booking-count">
                        <?= number_format(count($payments)) ?> records
                    </span>

                </div>

                <?php if ($payments === []): ?>

                    <div class="booking-empty">
                        <span>No payment records</span>
                        <small>
                            Payments submitted for this booking will appear here.
                        </small>
                    </div>

                <?php else: ?>

                    <div class="booking-table-wrap">

                        <table class="booking-table">

                            <thead>
                                <tr>
                                    <th>Payment</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Transaction reference</th>
                                    <th>Status</th>
                                    <th>Verification</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($payments as $payment): ?>

                                    <?php
                                    if (!is_array($payment)) {
                                        continue;
                                    }

                                    $paymentId = (int) ($payment['id'] ?? 0);

                                    $paymentStatus = strtolower(
                                        trim((string) ($payment['status'] ?? 'pending'))
                                    );

                                    $allowedPaymentStatuses = [
                                        'pending',
                                        'under_review',
                                        'approved',
                                        'rejected',
                                    ];

                                    if (!in_array($paymentStatus, $allowedPaymentStatuses, true)) {
                                        $paymentStatus = 'pending';
                                    }

                                    $amount = (float) ($payment['amount'] ?? 0);

                                    $currency = trim(
                                        (string) ($payment['currency'] ?? 'ETB')
                                    );

                                    $method = $formatLabel(
                                        $payment['payment_method'] ?? ''
                                    );

                                    $reference = trim(
                                        (string) ($payment['transaction_reference'] ?? '')
                                    );
                                    ?>

                                    <tr>

                                        <td>
                                            <strong>#<?= $paymentId ?></strong>
                                            <small>
                                                <?= $escape($formatDate($payment['created_at'] ?? '')) ?>
                                            </small>
                                        </td>

                                        <td>
                                            <strong>
                                                <?= number_format($amount, 2) ?>
                                                <?= $escape($currency) ?>
                                            </strong>
                                        </td>

                                        <td><?= $escape($method) ?></td>

                                        <td>
                                            <?= $escape(
                                                $reference !== ''
                                                    ? $reference
                                                    : 'Not supplied'
                                            ) ?>
                                        </td>

                                        <td>
                                            <span class="booking-status status-<?= $escape($paymentStatus) ?>">
                                                <?= $escape($formatLabel($paymentStatus)) ?>
                                            </span>
                                        </td>

                                        <td>

                                            <?php if (
                                                $paymentId > 0
                                                && in_array(
                                                    $paymentStatus,
                                                    ['pending', 'under_review'],
                                                    true
                                                )
                                            ): ?>

                                                <div class="payment-actions">

                                                    <form
                                                        method="POST"
                                                        action="/admin/bookings/payments/review"
                                                    >

                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= $escape($csrfToken) ?>"
                                                        >

                                                        <?php if ($isEmbedded): ?>
                                                            <input type="hidden" name="embedded" value="1">
                                                        <?php endif; ?>

                                                        <input
                                                            type="hidden"
                                                            name="enquiry_id"
                                                            value="<?= $bookingId ?>"
                                                        >

                                                        <input
                                                            type="hidden"
                                                            name="payment_id"
                                                            value="<?= $paymentId ?>"
                                                        >

                                                        <input
                                                            type="hidden"
                                                            name="decision"
                                                            value="approved"
                                                        >

                                                        <button class="mini-approve" type="submit">
                                                            Approve
                                                        </button>

                                                    </form>

                                                    <form
                                                        method="POST"
                                                        action="/admin/bookings/payments/review"
                                                    >

                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= $escape($csrfToken) ?>"
                                                        >

                                                        <?php if ($isEmbedded): ?>
                                                            <input type="hidden" name="embedded" value="1">
                                                        <?php endif; ?>

                                                        <input
                                                            type="hidden"
                                                            name="enquiry_id"
                                                            value="<?= $bookingId ?>"
                                                        >

                                                        <input
                                                            type="hidden"
                                                            name="payment_id"
                                                            value="<?= $paymentId ?>"
                                                        >

                                                        <input
                                                            type="hidden"
                                                            name="decision"
                                                            value="rejected"
                                                        >

                                                        <button class="mini-reject" type="submit">
                                                            Reject
                                                        </button>

                                                    </form>

                                                </div>

                                            <?php else: ?>

                                                <span class="payment-reviewed">
                                                    Reviewed
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                    <?php if (!empty($payment['receipt_path'])): ?>

                                        <tr>
                                            <td colspan="6">
                                                <small>
                                                    Receipt has been uploaded.
                                                    Secure receipt viewing is handled
                                                    through the administrator's verification
                                                    interface.
                                                </small>
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </section>

        <?php endif; ?>

    </main>

</div>

</body>
</html>
