<?php

declare(strict_types=1);

use App\Core\Csrf;

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$formatDate = static function ($value): string {
    if (empty($value)) {
        return 'Not specified';
    }

    try {
        return (new DateTimeImmutable((string) $value))
            ->format('d M Y');
    } catch (Throwable $exception) {
        return 'Not specified';
    }
};

$statusLabels = [
    'new' => 'Submitted',
    'contacted' => 'Under review',
    'confirmed' => 'Confirmed',
    'declined' => 'Declined',
    'cancelled' => 'Cancelled',
];

$statusClasses = [
    'new' => 'booking-status-new',
    'contacted' => 'booking-status-review',
    'confirmed' => 'booking-status-confirmed',
    'declined' => 'booking-status-declined',
    'cancelled' => 'booking-status-cancelled',
];

$activeAccountPage = 'bookings';

$paymentSuccess = $_SESSION['customer_booking_success'] ?? null;
$paymentError = $_SESSION['customer_booking_error'] ?? null;

unset(
    $_SESSION['customer_booking_success'],
    $_SESSION['customer_booking_error'],
    $_SESSION['customer_booking_payment_id']
);

$csrfToken = Csrf::token();
?>

<section class="customer-account-page customer-bookings-account-page">
    <div class="customer-account-container">

        <div class="account-dashboard-grid">

            <?php
            require BASE_PATH . '/resources/views/components/customer-account-sidebar.php';
            ?>

            <main class="account-main">

                <section class="customer-bookings-page">
                    <div class="customer-bookings-shell">

                        <?php if (is_string($paymentSuccess) && $paymentSuccess !== ''): ?>
                            <div class="customer-booking-flash customer-booking-flash-success" role="status">
                                <?= $escape($paymentSuccess) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (is_string($paymentError) && $paymentError !== ''): ?>
                            <div class="customer-booking-flash customer-booking-flash-error" role="alert">
                                <?= $escape($paymentError) ?>
                            </div>
                        <?php endif; ?>

                        <header class="customer-bookings-hero">
                            <div class="customer-bookings-hero-copy">
                                <span class="customer-bookings-eyebrow">
                                    YOUR TRAVEL JOURNEY
                                </span>

                                <h1>My Bookings</h1>

                                <p>
                                    Keep track of your travel requests, review quotations
                                    and follow the progress of your bookings.
                                </p>
                            </div>

                            <div class="customer-bookings-hero-count">
                                <span>Total requests</span>
                                <strong><?= (int) $bookingCount ?></strong>
                                <small>Booking enquiries</small>
                            </div>
                        </header>

                        <div class="customer-bookings-heading">
                            <div>
                                <span class="customer-bookings-section-label">
                                    BOOKING OVERVIEW
                                </span>
                                <h2>Your travel requests</h2>
                            </div>

                            <a href="/discover" class="customer-bookings-browse">
                                Explore destinations
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>

                        <?php if ($customerBookings === []): ?>

                            <div class="customer-bookings-empty">
                                <div class="customer-bookings-empty-icon" aria-hidden="true">
                                    <span>✦</span>
                                </div>

                                <h2>Your journey starts here</h2>

                                <p>
                                    You haven't submitted a booking request yet.
                                    Explore Ethiopia and send us a travel enquiry
                                    to begin planning your experience.
                                </p>

                                <a href="/discover" class="customer-bookings-primary-button">
                                    Discover Ethiopia
                                </a>
                            </div>

                        <?php else: ?>

                            <div class="customer-bookings-list">

                                <?php foreach ($customerBookings as $booking): ?>

                                    <?php
                                    $bookingId = (int) ($booking['id'] ?? 0);
                                    $status = (string) ($booking['status'] ?? 'new');

                                    $statusLabel = $statusLabels[$status] ?? 'Processing';
                                    $statusClass = $statusClasses[$status] ?? 'booking-status-new';

                                    $serviceName = trim(
                                        (string) ($booking['service_name'] ?? '')
                                    );

                                    $destinationName = trim(
                                        (string) ($booking['destination_name'] ?? '')
                                    );

                                    $bookingTitle = $serviceName !== ''
                                        ? $serviceName
                                        : ($destinationName !== ''
                                            ? $destinationName
                                            : 'Travel enquiry');

                                    $activeQuoteId = (int) (
                                        $booking['active_quote_id'] ?? 0
                                    );

                                    $hasQuote = $activeQuoteId > 0
                                        && isset($booking['active_quote_amount'])
                                        && $booking['active_quote_amount'] !== null;

                                    $quoteCurrency = strtoupper(
                                        (string) ($booking['active_quote_currency'] ?? 'ETB')
                                    );

                                    $quoteAmount = $hasQuote
                                        ? number_format(
                                            (float) $booking['active_quote_amount'],
                                            2
                                        )
                                        : null;

                                    $destinationSlug = trim(
                                        (string) ($booking['destination_slug'] ?? '')
                                    );
                                    ?>

                                    <article class="customer-booking-card">

                                        <div class="customer-booking-topline">
                                            <span class="customer-booking-reference">
                                                BOOKING #<?= $bookingId ?>
                                            </span>

                                            <span class="customer-booking-status <?= $escape($statusClass) ?>">
                                                <?= $escape($statusLabel) ?>
                                            </span>
                                        </div>

                                        <div class="customer-booking-main">
                                            <div class="customer-booking-details">

                                                <h3><?= $escape($bookingTitle) ?></h3>

                                                <?php if ($destinationName !== ''): ?>
                                                    <p class="customer-booking-destination">
                                                        <span aria-hidden="true">⌖</span>
                                                        <?= $escape($destinationName) ?>
                                                    </p>
                                                <?php endif; ?>

                                                <div class="customer-booking-facts">
                                                    <div>
                                                        <span>Travel dates</span>
                                                        <strong>
                                                            <?= $escape($formatDate($booking['preferred_start_date'] ?? null)) ?>
                                                            <?php if (!empty($booking['preferred_end_date'])): ?>
                                                                – <?= $escape($formatDate($booking['preferred_end_date'])) ?>
                                                            <?php endif; ?>
                                                        </strong>
                                                    </div>

                                                    <div>
                                                        <span>Travellers</span>
                                                        <strong>
                                                            <?= (int) ($booking['traveller_count'] ?? 1) ?>
                                                            <?= (int) ($booking['traveller_count'] ?? 1) === 1 ? 'person' : 'people' ?>
                                                        </strong>
                                                    </div>

                                                    <div>
                                                        <span>Submitted</span>
                                                        <strong>
                                                            <?= $escape($formatDate($booking['created_at'] ?? null)) ?>
                                                        </strong>
                                                    </div>
                                                </div>

                                                <?php if (!empty($booking['message'])): ?>
                                                    <div class="customer-booking-message">
                                                        <span>Your message</span>
                                                        <p><?= nl2br($escape($booking['message'])) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($destinationSlug !== ''): ?>
                                                    <a
                                                        class="customer-booking-destination-link"
                                                        href="/discover/<?= rawurlencode($destinationSlug) ?>"
                                                    >
                                                        View destination
                                                        <span aria-hidden="true">↗</span>
                                                    </a>
                                                <?php endif; ?>

                                            </div>

                                            <aside class="customer-booking-quotation">

                                                <?php if ($hasQuote): ?>

                                                    <span class="customer-quote-label">
                                                        ADMINISTRATOR QUOTATION
                                                    </span>

                                                    <strong class="customer-quote-amount">
                                                        <?= $escape($quoteCurrency) ?>
                                                        <?= $escape($quoteAmount) ?>
                                                    </strong>

                                                    <span class="customer-quote-reference">
                                                        Quote #<?= $activeQuoteId ?>
                                                    </span>

                                                    <?php if (!empty($booking['active_quote_valid_until'])): ?>
                                                        <p class="customer-quote-expiry">
                                                            Valid until
                                                            <?= $escape($formatDate($booking['active_quote_valid_until'])) ?>
                                                        </p>
                                                    <?php endif; ?>

                                                    <?php if (!empty($booking['active_quote_message'])): ?>
                                                        <div class="customer-quote-message">
                                                            <?= nl2br($escape($booking['active_quote_message'])) ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <div class="customer-payment-panel">
                                                        <div class="customer-payment-heading">
                                                            <span class="customer-quote-label">
                                                                PAYMENT SUBMISSION
                                                            </span>
                                                            <h4>Pay your quotation</h4>
                                                            <p>
                                                                Transfer the quoted amount using the payment
                                                                details provided by our team. Then submit your
                                                                transaction reference and receipt below.
                                                            </p>
                                                        </div>

                                                        <form
                                                            class="customer-payment-form"
                                                            action="/account/bookings/payment"
                                                            method="POST"
                                                            enctype="multipart/form-data"
                                                        >
                                                            <input
                                                                type="hidden"
                                                                name="csrf_token"
                                                                value="<?= $escape($csrfToken) ?>"
                                                            >

                                                            <input
                                                                type="hidden"
                                                                name="enquiry_id"
                                                                value="<?= $bookingId ?>"
                                                            >

                                                            <label for="payment-method-<?= $bookingId ?>">
                                                                Payment method
                                                            </label>
                                                            <select
                                                                id="payment-method-<?= $bookingId ?>"
                                                                name="payment_method"
                                                                required
                                                            >
                                                                <option value="">Choose a payment method</option>
                                                                <option value="telebirr">Telebirr</option>
                                                                <option value="bank_transfer">Bank transfer</option>
                                                            </select>

                                                            <label for="transaction-reference-<?= $bookingId ?>">
                                                                Transaction reference
                                                            </label>
                                                            <input
                                                                id="transaction-reference-<?= $bookingId ?>"
                                                                type="text"
                                                                name="transaction_reference"
                                                                maxlength="150"
                                                                autocomplete="off"
                                                                placeholder="Enter your transaction ID"
                                                                required
                                                            >

                                                            <label for="payment-receipt-<?= $bookingId ?>">
                                                                Upload payment receipt
                                                            </label>
                                                            <input
                                                                id="payment-receipt-<?= $bookingId ?>"
                                                                type="file"
                                                                name="receipt"
                                                                accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                                                                required
                                                            >
                                                            <small class="customer-payment-file-note">
                                                                PDF, JPG, PNG or WebP. Maximum file size: 5 MB.
                                                            </small>

                                                            <button type="submit" class="customer-payment-submit">
                                                                Submit payment for verification
                                                                <span aria-hidden="true">↗</span>
                                                            </button>
                                                        </form>

                                                        <p class="customer-payment-security-note">
                                                            Your receipt is submitted privately for administrator
                                                            verification. Your booking is not confirmed until
                                                            payment has been verified.
                                                        </p>
                                                    </div>

                                                <?php else: ?>

                                                    <span class="customer-quote-label">
                                                        QUOTATION
                                                    </span>

                                                    <strong class="customer-quote-pending">
                                                        Awaiting quotation
                                                    </strong>

                                                    <p>
                                                        The administrator will review your
                                                        request and provide a quotation
                                                        when available.
                                                    </p>

                                                <?php endif; ?>

                                            </aside>
                                        </div>

                                    </article>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                        <div class="customer-bookings-help">
                            <div>
                                <span class="customer-bookings-section-label">
                                    NEED ASSISTANCE?
                                </span>
                                <h2>We're here to help plan your journey.</h2>
                                <p>
                                    If you have a question about a booking request,
                                    contact our team.
                                </p>
                            </div>

                            <a href="/contact" class="customer-bookings-contact-button">
                                Contact us
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>

                    </div>
                </section>

            </main>

        </div>

    </div>
</section>
