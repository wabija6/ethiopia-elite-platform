<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Departure Management
|--------------------------------------------------------------------------
*/

$admin = isset($admin) && is_array($admin) ? $admin : [];
$services = isset($services) && is_array($services) ? $services : [];
$departures = isset($departures) && is_array($departures) ? $departures : [];
$summary = isset($summary) && is_array($summary) ? $summary : [];

$csrfToken = isset($csrfToken) && is_string($csrfToken) ? $csrfToken : '';
$message = isset($message) && is_string($message) ? $message : '';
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

$adminName = trim((string) ($admin['name'] ?? 'Administrator'));
$adminName = $adminName !== '' ? $adminName : 'Administrator';
$initial = strtoupper(substr($adminName, 0, 1));

if (!in_array($messageType, ['success', 'error', 'warning', 'info'], true)) {
    $messageType = 'info';
}

$formatLabel = static function ($value): string {
    $value = trim((string) ($value ?? ''));

    return $value !== ''
        ? ucfirst(str_replace('_', ' ', $value))
        : 'Not specified';
};

$formatDate = static function ($value): string {
    $value = trim((string) ($value ?? ''));

    return $value !== '' ? $value : '—';
};

/*
|--------------------------------------------------------------------------
| CAPACITY SUMMARY
|--------------------------------------------------------------------------
*/

$totalDepartures = count($departures);
$totalCapacity = 0;
$totalConfirmed = 0;
$totalHeld = 0;
$totalReserved = 0;
$totalAvailable = 0;
$scheduledCount = 0;

foreach ($departures as $departure) {
    if (!is_array($departure)) {
        continue;
    }

    $capacity = max(0, (int) ($departure['total_capacity'] ?? 0));
    $confirmed = max(0, (int) ($departure['confirmed_seats'] ?? 0));
    $held = max(0, (int) ($departure['held_seats'] ?? 0));
    $available = max(0, (int) ($departure['available_seats'] ?? 0));

    $reserved = $confirmed + $held;

    $totalCapacity += $capacity;
    $totalConfirmed += $confirmed;
    $totalHeld += $held;
    $totalReserved += $reserved;
    $totalAvailable += $available;

    if (($departure['status'] ?? '') === 'scheduled') {
        $scheduledCount++;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#142d26">

    <title>Departure Management | ETHIOPIA ÉLITE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="/assets/css/admin-bookings.css">
</head>

<body>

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

            <a class="nav-item" href="/admin/bookings">
                <img src="/assets/images/icons/map.svg" alt="">
                <span>Bookings & Payments</span>
            </a>

            <a class="nav-item active" href="/admin/departures">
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
                <span class="eyebrow">OPERATIONS / CAPACITY</span>

                <h1>Departure Management</h1>

                <p>
                    Schedule tour departures and manage available
                    traveller capacity.
                </p>
            </div>

            <a class="booking-secondary-button" href="/admin/bookings">
                ← Bookings
            </a>

        </header>

        <!-- NOTIFICATIONS -->

        <?php if ($message !== ''): ?>

            <div class="booking-alert <?= $escape($messageType) ?>">
                <?= $escape($message) ?>
            </div>

        <?php endif; ?>

        <!-- CAPACITY OVERVIEW -->

        <section class="booking-stat-grid">

            <article class="booking-stat-card">
                <span>Total departures</span>

                <strong><?= number_format($totalDepartures) ?></strong>

                <small>All scheduled and past departures</small>
            </article>

            <article class="booking-stat-card">
                <span>Scheduled departures</span>

                <strong><?= number_format($scheduledCount) ?></strong>

                <small>Currently scheduled</small>
            </article>

            <article class="booking-stat-card">
                <span>Total seat capacity</span>

                <strong><?= number_format($totalCapacity) ?></strong>

                <small>Seats across all departures</small>
            </article>

            <article class="booking-stat-card">
                <span>Available seats</span>

                <strong><?= number_format($totalAvailable) ?></strong>

                <small>
                    <?= number_format($totalConfirmed) ?> confirmed
                    · <?= number_format($totalHeld) ?> temporarily held
                </small>
            </article>

        </section>

        <!-- CREATE DEPARTURE -->

        <section class="booking-panel departure-create-panel">

            <div class="booking-panel-heading">

                <div>
                    <span class="eyebrow">NEW SCHEDULE</span>

                    <h2>Create a departure</h2>

                    <p>
                        Set travel dates and the total seat capacity
                        for an approved service.
                    </p>
                </div>

            </div>

            <form
                method="POST"
                action="/admin/departures"
                class="departure-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >


                <!-- SERVICE -->

                <div class="form-field">

                    <label for="service-id">Approved service</label>

                    <select
                        id="service-id"
                        name="service_id"
                        required
                    >

                        <option value="">
                            Choose a tour, experience or package
                        </option>

                        <?php foreach ($services as $service): ?>

                            <?php
                            if (!is_array($service)) {
                                continue;
                            }

                            $serviceId = (int) ($service['id'] ?? 0);

                            if ($serviceId <= 0) {
                                continue;
                            }

                            $serviceName = trim(
                                (string) ($service['service_name'] ?? '')
                            );

                            $serviceType = $formatLabel(
                                $service['service_type'] ?? ''
                            );
                            ?>

                            <option value="<?= $serviceId ?>">
                                <?= $escape(
                                    $serviceName !== ''
                                        ? $serviceName
                                        : 'Unnamed service'
                                ) ?>
                                — <?= $escape($serviceType) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?php if ($services === []): ?>

                        <small>
                            No approved services are currently available.
                            Approve a tour, experience or package before
                            scheduling its departure.
                        </small>

                    <?php endif; ?>

                </div>

                <!-- START DATE -->

                <div class="form-field">

                    <label for="start-date">Departure date</label>

                    <input
                        id="start-date"
                        type="date"
                        name="start_date"
                        min="<?= $escape(date('Y-m-d')) ?>"
                        required
                    >

                </div>

                <!-- END DATE -->

                <div class="form-field">

                    <label for="end-date">Return date (optional)</label>

                    <input
                        id="end-date"
                        type="date"
                        name="end_date"
                    >

                </div>

                <!-- CAPACITY -->

                <div class="form-field">

                    <label for="total-capacity">Total seat capacity</label>

                    <input
                        id="total-capacity"
                        type="number"
                        name="total_capacity"
                        min="1"
                        max="10000"
                        value="10"
                        required
                    >

                    <small>
                        This is the total capacity of this departure,
                        not the maximum travellers allowed per booking.
                    </small>

                </div>

                <!-- NOTES -->

                <div class="form-field form-field-wide">

                    <label for="departure-notes">
                        Administrator notes (optional)
                    </label>

                    <textarea
                        id="departure-notes"
                        name="administrator_notes"
                        rows="3"
                        placeholder="Internal scheduling information"
                    ></textarea>

                </div>

                <!-- SUBMIT -->

                <div class="form-field form-field-wide">

                    <button
                        class="booking-primary-button"
                        type="submit"
                        <?= $services === [] ? 'disabled' : '' ?>
                    >
                        Create departure
                        <span>→</span>
                    </button>

                </div>

            </form>

        </section>

        <!-- DEPARTURE INVENTORY -->

        <section class="booking-panel">

            <div class="booking-panel-heading">

                <div>
                    <span class="eyebrow">SCHEDULED INVENTORY</span>
                    <h2>All departures</h2>
                </div>

                <span class="booking-count">
                    <?= number_format($totalDepartures) ?> departures
                </span>

            </div>

            <div class="booking-table-wrap">

                <table class="booking-table">

                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Departure</th>
                            <th>Return</th>
                            <th>Capacity</th>
                            <th>Confirmed</th>
                            <th>Held</th>
                            <th>Available</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($departures === []): ?>

                        <tr>
                            <td colspan="8" class="booking-empty">

                                <span>No departures scheduled</span>

                                <small>
                                    Create a departure above to begin
                                    managing seat availability.
                                </small>

                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($departures as $departure): ?>

                            <?php
                            if (!is_array($departure)) {
                                continue;
                            }

                            $capacity = max(
                                0,
                                (int) ($departure['total_capacity'] ?? 0)
                            );

                            $confirmed = max(
                                0,
                                (int) ($departure['confirmed_seats'] ?? 0)
                            );

                            $held = max(
                                0,
                                (int) ($departure['held_seats'] ?? 0)
                            );

                            $available = max(
                                0,
                                (int) ($departure['available_seats'] ?? 0)
                            );

                            $departureStatus = strtolower(
                                trim(
                                    (string) (
                                        $departure['status'] ?? 'scheduled'
                                    )
                                )
                            );

                            $allowedStatuses = [
                                'scheduled',
                                'closed',
                                'cancelled',
                            ];

                            if (!in_array(
                                $departureStatus,
                                $allowedStatuses,
                                true
                            )) {
                                $departureStatus = 'scheduled';
                            }
                            ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= $escape(
                                            $departure['service_name'] ?? 'Service'
                                        ) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= $escape(
                                        $formatDate(
                                            $departure['start_date'] ?? ''
                                        )
                                    ) ?>
                                </td>

                                <td>
                                    <?= $escape(
                                        $formatDate(
                                            $departure['end_date'] ?? ''
                                        )
                                    ) ?>
                                </td>

                                <td>
                                    <?= number_format($capacity) ?>
                                </td>

                                <td>
                                    <?= number_format($confirmed) ?>
                                </td>

                                <td>
                                    <?= number_format($held) ?>
                                </td>

                                <td>
                                    <strong class="available-seat-count">
                                        <?= number_format($available) ?>
                                    </strong>
                                </td>

                                <td>
                                    <span class="booking-status status-<?= $escape($departureStatus) ?>">
                                        <?= $escape(
                                            $formatLabel($departureStatus)
                                        ) ?>
                                    </span>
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

<!-- DATE VALIDATION -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startDate = document.getElementById('start-date');
    const endDate = document.getElementById('end-date');

    if (!startDate || !endDate) {
        return;
    }

    startDate.addEventListener('change', function () {
        endDate.min = startDate.value;

        if (
            endDate.value &&
            startDate.value &&
            endDate.value < startDate.value
        ) {
            endDate.value = '';
        }
    });
});
</script>

</body>
</html>
