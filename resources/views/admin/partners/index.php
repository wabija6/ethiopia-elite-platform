<?php

declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$message = $_SESSION['admin_partner_message'] ?? '';
$messageType = $_SESSION['admin_partner_message_type'] ?? 'success';

unset(
    $_SESSION['admin_partner_message'],
    $_SESSION['admin_partner_message_type']
);

$counts = isset($counts) && is_array($counts) ? $counts : [];
$applications = isset($applications) && is_array($applications) ? $applications : [];

$totalPartners = (int) ($counts['total_partners'] ?? 0);
$pendingApplications = (int) ($counts['pending_applications'] ?? 0);
$approvedApplications = (int) ($counts['approved_applications'] ?? 0);
$rejectedApplications = (int) ($counts['rejected_applications'] ?? 0);
$informationRequested = (int) ($counts['information_requested'] ?? 0);
$draftApplications = (int) ($counts['draft_applications'] ?? 0);

$statusLabels = [
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'under_review' => 'Under Review',
    'needs_information' => 'Needs Information',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'withdrawn' => 'Withdrawn',
];

$statusClasses = [
    'draft' => 'status-draft',
    'submitted' => 'status-pending',
    'under_review' => 'status-review',
    'needs_information' => 'status-information',
    'approved' => 'status-approved',
    'rejected' => 'status-rejected',
    'withdrawn' => 'status-withdrawn',
];

$businessTypes = [
    'hotel' => 'Hotel',
    'resort' => 'Resort',
    'lodge' => 'Lodge',
    'guesthouse' => 'Guesthouse',
    'tour_operator' => 'Tour Operator',
    'travel_agency' => 'Travel Agency',
    'tour_guide' => 'Tour Guide',
    'transportation' => 'Transportation',
    'experience_provider' => 'Experience Provider',
];

$businessLabel = static function ($type) use ($businessTypes): string {
    $type = (string) $type;

    return $businessTypes[$type] ?? ucwords(
        str_replace('_', ' ', $type)
    );
};

$formatDate = static function ($value): string {
    if (!is_string($value) || trim($value) === '') {
        return 'Not submitted';
    }

    try {
        return (new DateTimeImmutable($value))->format('d M Y');
    } catch (Throwable) {
        return 'Date unavailable';
    }
};

$accountStatusLabels = [
    'active' => 'Active',
    'pending' => 'Pending',
    'suspended' => 'Suspended',
    'inactive' => 'Inactive',
];

$accountStatusClasses = [
    'active' => 'account-active',
    'pending' => 'account-pending',
    'suspended' => 'account-suspended',
    'inactive' => 'account-inactive',
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#142d26">

    <title>Partner Management | ETHIOPIA ÉLITE</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f6f8;
            color: #202938;
            font-family: Arial, sans-serif;
        }

        .partner-page {
            width: min(100% - 40px, 1450px);
            margin: 0 auto;
            padding: 35px 0 50px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .page-header h1 {
            margin: 0 0 8px;
            font-size: clamp(24px, 3vw, 30px);
            letter-spacing: -.5px;
        }

        .page-header p {
            margin: 0;
            color: #687386;
            line-height: 1.6;
            font-size: 14px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 11px 17px;
            background: #142d26;
            color: #fff;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: background .2s ease, transform .2s ease;
        }

        .back-link:hover {
            background: #23483c;
            transform: translateY(-1px);
        }

        .notice {
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.5;
        }

        .notice-success {
            background: #e5f5eb;
            color: #17683a;
            border: 1px solid #ccebd7;
        }

        .notice-error {
            background: #fdeaea;
            color: #a12626;
            border: 1px solid #f5cccc;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat-card {
            min-width: 0;
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 10px;
            padding: 21px 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.025);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(20,45,38,.08);
            border-color: #d8dfda;
        }

        .stat-card span {
            display: block;
            color: #6d7889;
            font-size: 13px;
            line-height: 1.45;
            margin-bottom: 11px;
        }

        .stat-card strong {
            display: block;
            color: #202938;
            font-size: 29px;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .applications-panel {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.02);
        }

        .panel-heading {
            padding: 21px 23px 17px;
            border-bottom: 1px solid #edf0f3;
        }

        .panel-heading h2 {
            margin: 0 0 6px;
            font-size: 19px;
        }

        .panel-heading p {
            margin: 0;
            color: #748092;
            font-size: 13px;
            line-height: 1.5;
        }

        .application-tools {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 17px 22px;
            border-bottom: 1px solid #edf0f3;
            background: #fcfcfb;
        }

        .search-field {
            position: relative;
            flex: 1 1 280px;
            min-width: 210px;
        }

        .search-field span {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #8993a1;
            font-size: 17px;
            pointer-events: none;
        }

        .search-field input,
        .filter-field select {
            width: 100%;
            min-height: 43px;
            padding: 10px 13px;
            border: 1px solid #dfe4e8;
            border-radius: 7px;
            background: #fff;
            color: #263244;
            font: inherit;
            font-size: 13px;
            outline: none;
        }

        .search-field input { padding-left: 39px; }

        .search-field input:focus,
        .filter-field select:focus {
            border-color: #b89a65;
            box-shadow: 0 0 0 3px rgba(184,154,101,.13);
        }

        .filter-field {
            flex: 0 1 220px;
            min-width: 180px;
        }

        .filter-field select { cursor: pointer; }

        .clear-filters {
            min-height: 42px;
            padding: 10px 14px;
            border: 1px solid #dfe4e8;
            border-radius: 7px;
            background: #fff;
            color: #526071;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease;
        }

        .clear-filters:hover {
            background: #f3f5f4;
            border-color: #cbd4ce;
        }

        .results-summary {
            padding: 12px 22px 0;
            color: #788394;
            font-size: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            overscroll-behavior-x: contain;
        }

        table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 15px 17px;
            border-bottom: 1px solid #edf0f3;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #fafbfc;
            color: #687386;
            font-weight: 700;
            white-space: nowrap;
            font-size: 12px;
            letter-spacing: .15px;
        }

        td { color: #354052; }

        tbody tr {
            transition: background-color .18s ease;
        }

        tbody tr:hover { background: #fbfcfa; }
        tbody tr:last-child td { border-bottom: 0; }

        .business-name {
            color: #202938;
            font-weight: 700;
            margin-bottom: 5px;
            line-height: 1.4;
        }

        .secondary {
            color: #8490a0;
            font-size: 11px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .status,
        .account-status {
            display: inline-flex;
            align-items: center;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-draft { background: #eef0f3; color: #606a78; }
        .status-pending { background: #fff2d9; color: #946200; }
        .status-review { background: #e7efff; color: #2855a0; }
        .status-information { background: #f0eaff; color: #6744a5; }
        .status-approved { background: #e1f5e8; color: #18713e; }
        .status-rejected { background: #fde8e8; color: #a52c2c; }
        .status-withdrawn { background: #f0f0f0; color: #777; }

        .account-active { background: #e1f5e8; color: #18713e; }
        .account-pending { background: #fff2d9; color: #946200; }
        .account-suspended { background: #fde8e8; color: #a52c2c; }
        .account-inactive { background: #eef0f3; color: #606a78; }
        .account-unknown { background: #f0f0f0; color: #687386; }

        .view-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #8a641c;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: color .2s ease, gap .2s ease;
        }

        .view-link:hover {
            color: #60430e;
            gap: 9px;
        }

        .empty-state {
            padding: 54px 20px;
            text-align: center;
            color: #778294;
        }

        .empty-state h3 {
            color: #354052;
            margin: 0 0 9px;
            font-size: 17px;
        }

        .empty-state p {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
        }

        .empty-state[hidden],
        .application-row[hidden] { display: none; }

        @media (max-width: 850px) {
            .statistics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 520px) {
            .partner-page {
                width: min(100% - 28px, 1450px);
                padding: 23px 0 35px;
            }

            .page-header { align-items: flex-start; }
            .page-header h1 { font-size: 24px; }
            .statistics { grid-template-columns: 1fr 1fr; gap: 10px; }
            .stat-card { padding: 16px; }
            .stat-card span { font-size: 11px; min-height: 32px; }
            .stat-card strong { font-size: 25px; }
            .application-tools { padding: 14px; }
            .search-field, .filter-field { flex-basis: 100%; min-width: 100%; }
            .clear-filters { width: 100%; }
            .panel-heading { padding: 18px 16px; }
            .results-summary { padding-left: 16px; padding-right: 16px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body>
<main class="partner-page">

    <header class="page-header">
        <div>
            <h1>Partner Management</h1>
            <p>Review partner registrations, business information and verification applications.</p>
        </div>

        <a href="/admin" class="back-link">← Admin Dashboard</a>
    </header>

    <?php if (is_string($message) && $message !== ''): ?>
        <div class="notice <?= $messageType === 'error' ? 'notice-error' : 'notice-success' ?>" role="status">
            <?= $e($message) ?>
        </div>
    <?php endif; ?>

    <section class="statistics" aria-label="Partner application statistics">
        <article class="stat-card">
            <span>Total Partner Accounts</span>
            <strong><?= $totalPartners ?></strong>
        </article>
        <article class="stat-card">
            <span>Applications Awaiting Review</span>
            <strong><?= $pendingApplications ?></strong>
        </article>
        <article class="stat-card">
            <span>Approved Applications</span>
            <strong><?= $approvedApplications ?></strong>
        </article>
        <article class="stat-card">
            <span>Rejected Applications</span>
            <strong><?= $rejectedApplications ?></strong>
        </article>
        <article class="stat-card">
            <span>Information Requested</span>
            <strong><?= $informationRequested ?></strong>
        </article>
        <article class="stat-card">
            <span>Draft Applications</span>
            <strong><?= $draftApplications ?></strong>
        </article>
    </section>

    <section class="applications-panel" aria-labelledby="applications-title">
        <div class="panel-heading">
            <h2 id="applications-title">Recent Partner Applications</h2>
            <p>Search the applications shown here, filter by status, and open a record to review its details and documents.</p>
        </div>

        <?php if ($applications === []): ?>
            <div class="empty-state">
                <h3>No partner applications yet</h3>
                <p>Partner applications will appear here when businesses submit their registrations.</p>
            </div>
        <?php else: ?>

            <div class="application-tools">
                <label class="search-field">
                    <span aria-hidden="true">⌕</span>
                    <input
                        type="search"
                        id="applicationSearch"
                        placeholder="Search business, reference, contact or location..."
                        autocomplete="off"
                        aria-label="Search partner applications"
                    >
                </label>

                <label class="filter-field">
                    <select id="applicationStatus" aria-label="Filter by application status">
                        <option value="">All application statuses</option>
                        <?php foreach ($statusLabels as $value => $label): ?>
                            <option value="<?= $e($value) ?>"><?= $e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <button type="button" class="clear-filters" id="clearApplicationFilters">
                    Clear filters
                </button>
            </div>

            <div class="results-summary" id="applicationResults" aria-live="polite">
                Showing <?= count($applications) ?> application<?= count($applications) === 1 ? '' : 's' ?>.
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Business</th>
                            <th>Business Type</th>
                            <th>Contact Person</th>
                            <th>Location</th>
                            <th>Application Status</th>
                            <th>Account Status</th>
                            <th>Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="applicationTableBody">
                    <?php foreach ($applications as $application): ?>
                        <?php
                        $status = (string) ($application['status'] ?? 'draft');
                        $statusLabel = $statusLabels[$status]
                            ?? ucwords(str_replace('_', ' ', $status));
                        $statusClass = $statusClasses[$status] ?? 'status-draft';

                        $location = implode(', ', array_filter([
                            $application['city'] ?? '',
                            $application['region'] ?? '',
                            $application['country'] ?? '',
                        ], static fn ($value): bool => trim((string) $value) !== ''));

                        $accountStatus = strtolower((string) ($application['account_status'] ?? 'unknown'));
                        $accountLabel = $accountStatusLabels[$accountStatus]
                            ?? ucwords(str_replace('_', ' ', $accountStatus));
                        $accountClass = $accountStatusClasses[$accountStatus] ?? 'account-unknown';

                        $searchText = implode(' ', array_filter([
                            $application['business_name'] ?? '',
                            $application['application_reference'] ?? '',
                            $application['business_type'] ?? '',
                            $application['contact_person'] ?? '',
                            $application['contact_email'] ?? '',
                            $location,
                            $statusLabel,
                            $accountLabel,
                        ], static fn ($value): bool => trim((string) $value) !== ''));

                        $applicationId = (int) ($application['application_id'] ?? 0);
                        ?>
                        <tr
                            class="application-row"
                            data-status="<?= $e($status) ?>"
                            data-search="<?= $e($searchText) ?>"
                        >
                            <td>
                                <div class="business-name">
                                    <?= $e($application['business_name'] ?? 'Unnamed Business') ?>
                                </div>
                                <div class="secondary">
                                    <?= $e($application['application_reference'] ?? 'Reference unavailable') ?>
                                </div>
                            </td>
                            <td><?= $e($businessLabel($application['business_type'] ?? '')) ?></td>
                            <td>
                                <?= $e($application['contact_person'] ?? 'Not provided') ?>
                                <div class="secondary"><?= $e($application['contact_email'] ?? '') ?></div>
                            </td>
                            <td><?= $e($location !== '' ? $location : 'Not provided') ?></td>
                            <td>
                                <span class="status <?= $e($statusClass) ?>">
                                    <?= $e($statusLabel) ?>
                                </span>
                            </td>
                            <td>
                                <span class="account-status <?= $e($accountClass) ?>">
                                    <?= $e($accountLabel) ?>
                                </span>
                            </td>
                            <td><?= $e($formatDate($application['submitted_at'] ?? null)) ?></td>
                            <td>
                                <?php if ($applicationId > 0): ?>
                                    <a class="view-link" href="/admin/partners/show?id=<?= $applicationId ?>">
                                        View Application <span aria-hidden="true">→</span>
                                    </a>
                                <?php else: ?>
                                    <span class="secondary">Unavailable</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="empty-state" id="noMatchingApplications" hidden>
                <h3>No matching applications</h3>
                <p>Try another search term or choose a different status filter.</p>
            </div>

        <?php endif; ?>
    </section>
</main>

<?php if ($applications !== []): ?>
<script>
(() => {
    'use strict';

    const searchInput = document.getElementById('applicationSearch');
    const statusSelect = document.getElementById('applicationStatus');
    const clearButton = document.getElementById('clearApplicationFilters');
    const rows = Array.from(document.querySelectorAll('.application-row'));
    const results = document.getElementById('applicationResults');
    const noMatches = document.getElementById('noMatchingApplications');

    if (!searchInput || !statusSelect || !clearButton || !results || !noMatches) {
        return;
    }

    const applyFilters = () => {
        const query = searchInput.value.trim().toLocaleLowerCase();
        const selectedStatus = statusSelect.value;
        let visibleCount = 0;

        rows.forEach((row) => {
            const rowText = (row.dataset.search || '').toLocaleLowerCase();
            const rowStatus = row.dataset.status || '';
            const matchesSearch = query === '' || rowText.includes(query);
            const matchesStatus = selectedStatus === '' || rowStatus === selectedStatus;
            const visible = matchesSearch && matchesStatus;

            row.hidden = !visible;

            if (visible) {
                visibleCount += 1;
            }
        });

        results.textContent = `Showing ${visibleCount} of ${rows.length} application${rows.length === 1 ? '' : 's'}.`;
        noMatches.hidden = visibleCount !== 0;
    };

    searchInput.addEventListener('input', applyFilters);
    statusSelect.addEventListener('change', applyFilters);

    clearButton.addEventListener('click', () => {
        searchInput.value = '';
        statusSelect.value = '';
        applyFilters();
        searchInput.focus();
    });
})();
</script>
<?php endif; ?>

</body>
</html>
