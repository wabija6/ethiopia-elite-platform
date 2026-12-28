<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Admin Booking Management
|--------------------------------------------------------------------------
*/

$admin = isset($admin) && is_array($admin) ? $admin : [];
$summary = isset($summary) && is_array($summary) ? $summary : [];
$bookings = isset($bookings) && is_array($bookings) ? $bookings : [];

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

$isEmbedded = isset($isEmbedded) && $isEmbedded === true;

$message = isset($message) && is_string($message)
    ? $message
    : '';

$messageType = isset($messageType) && is_string($messageType)
    ? $messageType
    : 'success';

$adminName = trim((string) ($admin['name'] ?? 'Administrator'));

if ($adminName === '') {
    $adminName = 'Administrator';
}

$initial = strtoupper(substr($adminName, 0, 1));

$activeStatus = isset($_GET['status']) && is_string($_GET['status'])
    ? strtolower(trim($_GET['status']))
    : 'all';

$statuses = [
    'all' => 'All bookings',
    'new' => 'New',
    'contacted' => 'Contacted',
    'confirmed' => 'Confirmed',
    'declined' => 'Declined',
    'cancelled' => 'Cancelled',
];

if (!array_key_exists($activeStatus, $statuses)) {
    $activeStatus = 'all';
}

/*
|--------------------------------------------------------------------------
| Safe HTML escaping
|--------------------------------------------------------------------------
*/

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
| Summary values
|--------------------------------------------------------------------------
*/

$summaryValue = static function (array $keys) use ($summary): int {
    foreach ($keys as $key) {
        if (array_key_exists($key, $summary)) {
            return max(0, (int) $summary[$key]);
        }
    }

    return 0;
};

$totalEnquiries = $summaryValue([
    'total',
    'total_enquiries',
    'total_bookings',
]);

$newEnquiries = $summaryValue([
    'new_count',
    'new_enquiries',
    'new',
]);

$confirmedEnquiries = $summaryValue([
    'confirmed_count',
    'confirmed_enquiries',
    'confirmed',
]);

$paymentsToReview = $summaryValue([
    'awaiting_review',
    'payments_to_review',
    'pending_payments',
    'under_review_payments',
]);

/*
|--------------------------------------------------------------------------
| Booking helpers
|--------------------------------------------------------------------------
*/

$bookingStatus = static function (array $booking): string {
    $status = strtolower(
        trim((string) ($booking['status'] ?? 'new'))
    );

    $allowed = [
        'new',
        'contacted',
        'confirmed',
        'declined',
        'cancelled',
    ];

    return in_array($status, $allowed, true) ? $status : 'new';
};

$paymentStatus = static function (array $booking): string {
    $paymentCount = (int) ($booking['payment_count'] ?? 0);
    $approvedCount = (int) ($booking['approved_payment_count'] ?? 0);
    $reviewCount = (int) ($booking['review_payment_count'] ?? 0);

    if ($approvedCount > 0) {
        return 'approved';
    }

    if ($reviewCount > 0) {
        return 'under_review';
    }

    if ($paymentCount > 0) {
        return 'pending';
    }

    return 'unpaid';
};

$formatDate = static function ($value): string {
    $value = trim((string) ($value ?? ''));

    return $value !== '' ? $value : 'Not specified';
};

$formatLabel = static function (string $value): string {
    return ucfirst(str_replace('_', ' ', $value));
};

/*
|--------------------------------------------------------------------------
| Message styling
|--------------------------------------------------------------------------
*/

$messageType = strtolower($messageType);

if (!in_array($messageType, ['success', 'error', 'warning', 'info'], true)) {
    $messageType = 'info';
}

/*
|--------------------------------------------------------------------------
| Embedded navigation URLs
|--------------------------------------------------------------------------
*/

$bookingListBaseUrl = '/admin/bookings';

$bookingFilterUrl = static function (string $status) use (
    $bookingListBaseUrl,
    $isEmbedded
): string {
    $url = $bookingListBaseUrl . '?status=' . rawurlencode($status);

    if ($isEmbedded) {
        $url .= '&embedded=1';
    }

    return $url;
};

$bookingDetailsUrl = static function (int $bookingId) use (
    $isEmbedded
): string {
    $url = '/admin/bookings/show?id=' . max(0, $bookingId);

    if ($isEmbedded) {
        $url .= '&embedded=1';
    }

    return $url;
};

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Management | ETHIOPIA ÉLITE</title>

    <meta name="theme-color" content="#142d26">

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

    <!-- =====================================================
         ADMIN SIDEBAR
    ====================================================== -->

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
                <img
                    src="/assets/images/icons/layout-dashboard.svg"
                    alt=""
                >
                <span>Dashboard</span>
            </a>

            <a class="nav-item" href="/admin/destinations">
                <img
                    src="/assets/images/icons/map.svg"
                    alt=""
                >
                <span>Destinations</span>
            </a>

            <a class="nav-item" href="/admin/tours">
                <img
                    src="/assets/images/icons/globe.svg"
                    alt=""
                >
                <span>Tours & Packages</span>
            </a>

            <a class="nav-item" href="/admin/experiences">
                <img
                    src="/assets/images/icons/globe.svg"
                    alt=""
                >
                <span>Experiences</span>
            </a>

            <a class="nav-item active" href="/admin/bookings">
                <img
                    src="/assets/images/icons/map.svg"
                    alt=""
                >
                <span>Bookings & Payments</span>
            </a>

            <a class="nav-item" href="/admin/departures">
                <img
                    src="/assets/images/icons/map.svg"
                    alt=""
                >
                <span>Departures</span>
            </a>

            <a class="nav-item" href="/admin/users">
                <img
                    src="/assets/images/icons/circle-user.svg"
                    alt=""
                >
                <span>Users</span>
            </a>

            <a class="nav-item" href="/admin/destination-reviews">
                <img
                    src="/assets/images/icons/star.svg"
                    alt=""
                >
                <span>Reviews</span>
            </a>

            <a class="nav-item" href="/discover">
                <img
                    src="/assets/images/icons/globe.svg"
                    alt=""
                >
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

    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->

    <main class="admin-main">

        <!-- PAGE HEADER -->

        <header class="booking-topbar">

            <div>

                <span class="eyebrow">
                    OPERATIONS / BOOKINGS
                </span>

                <h1>Bookings & Payments</h1>

                <p>
                    Manage customer enquiries, reservations and payment
                    verification from one place.
                </p>

            </div>

            <a
                class="booking-primary-button"
                href="/admin/departures"
            >
                Manage departures
                <span>→</span>
            </a>

        </header>

        <!-- NOTIFICATIONS -->

        <?php if ($message !== ''): ?>

            <div class="booking-alert <?= $escape($messageType) ?>">
                <?= $escape($message) ?>
            </div>

        <?php endif; ?>

        <!-- =================================================
             SUMMARY CARDS
        ================================================== -->

        <section class="booking-stat-grid">

            <article class="booking-stat-card">

                <span>Total enquiries</span>

                <strong>
                    <?= number_format($totalEnquiries) ?>
                </strong>

                <small>All customer requests</small>

            </article>

            <article class="booking-stat-card">

                <span>New enquiries</span>

                <strong>
                    <?= number_format($newEnquiries) ?>
                </strong>

                <small>Awaiting administrator review</small>

            </article>

            <article class="booking-stat-card">

                <span>Confirmed bookings</span>

                <strong>
                    <?= number_format($confirmedEnquiries) ?>
                </strong>

                <small>Confirmed by administration</small>

            </article>

            <article class="booking-stat-card">

                <span>Payments to review</span>

                <strong>
                    <?= number_format($paymentsToReview) ?>
                </strong>

                <small>Awaiting payment verification</small>

            </article>

        </section>

        <!-- =================================================
             BOOKING ENQUIRIES
        ================================================== -->

        <section class="booking-panel">

            <div class="booking-panel-heading">

                <div>

                    <span class="eyebrow">
                        CUSTOMER REQUESTS
                    </span>

                    <h2>Booking enquiries</h2>

                </div>

                <span class="booking-count">
                    <?= number_format(count($bookings)) ?> shown
                </span>

            </div>

            <!-- STATUS FILTERS -->

            <div class="booking-filters">

                <?php foreach ($statuses as $key => $label): ?>

                    <a
                        class="<?= $activeStatus === $key ? 'selected' : '' ?>"
                        href="<?= $escape($bookingFilterUrl($key)) ?>"
                        <?= $activeStatus === $key ? 'aria-current="page"' : '' ?>
                    >
                        <?= $escape($label) ?>
                    </a>

                <?php endforeach; ?>

            </div>

            <!-- BOOKINGS TABLE -->

            <div class="booking-table-wrap">

                <table class="booking-table">

                    <thead>

                        <tr>
                            <th>Booking</th>
                            <th>Customer</th>
                            <th>Destination / Service</th>
                            <th>Travel date</th>
                            <th>Travellers</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($bookings === []): ?>

                        <tr>

                            <td colspan="8" class="booking-empty">

                                <span>No booking enquiries yet</span>

                                <small>
                                    Customer booking requests will appear
                                    here when submitted through the website.
                                </small>

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($bookings as $booking): ?>

                            <?php

                            if (!is_array($booking)) {
                                continue;
                            }

                            $bookingId = (int) ($booking['id'] ?? 0);

                            $status = $bookingStatus($booking);

                            $payment = $paymentStatus($booking);

                            $customerName = trim(
                                (string) ($booking['full_name'] ?? '')
                            );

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
                                ? (
                                    $destinationName !== ''
                                        ? $destinationName
                                        : 'Destination booking'
                                )
                                : (
                                    $serviceName !== ''
                                        ? $serviceName
                                        : 'Service booking'
                                );

                            $bookingType = $isDestinationBooking
                                ? 'Destination booking'
                                : (
                                    !empty($booking['service_type'])
                                        ? $formatLabel(
                                            (string) $booking['service_type']
                                        )
                                        : 'Service booking'
                                );

                            $approvedPaymentAmount = (float) (
                                $booking['payment_total'] ?? 0
                            );

                            $currency = 'ETB';

                            $travellerCount = max(
                                0,
                                (int) ($booking['traveller_count'] ?? 0)
                            );

                            ?>

                            <tr>

                                <!-- BOOKING ID -->

                                <td>

                                    <strong>
                                        #<?= $bookingId ?>
                                    </strong>

                                    <small>
                                        <?= $escape(
                                            $formatDate(
                                                $booking['created_at'] ?? ''
                                            )
                                        ) ?>
                                    </small>

                                </td>

                                <!-- CUSTOMER -->

                                <td>

                                    <strong>
                                        <?= $escape($customerName) ?>
                                    </strong>

                                    <small>
                                        <?= $escape(
                                            $booking['email'] ?? 'No email'
                                        ) ?>
                                    </small>

                                </td>

                                <!-- DESTINATION / SERVICE -->

                                <td>

                                    <strong>
                                        <?= $escape($bookingTitle) ?>
                                    </strong>

                                    <small>
                                        <?= $escape($bookingType) ?>
                                    </small>

                                </td>

                                <!-- TRAVEL DATE -->

                                <td>
                                    <?= $escape(
                                        $formatDate(
                                            $booking['preferred_start_date'] ?? ''
                                        )
                                    ) ?>
                                </td>

                                <!-- TRAVELLERS -->

                                <td>
                                    <?= number_format($travellerCount) ?>
                                </td>

                                <!-- BOOKING STATUS -->

                                <td>

                                    <span class="booking-status status-<?= $escape($status) ?>">
                                        <?= $escape($formatLabel($status)) ?>
                                    </span>

                                </td>

                                <!-- PAYMENT STATUS -->

                                <td>

                                    <span class="booking-status status-<?= $escape($payment) ?>">
                                        <?= $escape($formatLabel($payment)) ?>
                                    </span>

                                    <?php if ($approvedPaymentAmount > 0): ?>

                                        <small class="booking-payment-amount">

                                            <?= number_format($approvedPaymentAmount, 2) ?>

                                            <?= $escape($currency) ?>

                                        </small>

                                    <?php endif; ?>

                                </td>

                                <!-- ACTION -->

                                <td>

                                    <?php if ($bookingId > 0): ?>

                                        <a
                                            class="booking-view-link"
                                            href="<?= $escape(
                                                $bookingDetailsUrl($bookingId)
                                            ) ?>"
                                        >
                                            View →
                                        </a>

                                    <?php else: ?>

                                        <span>Unavailable</span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
