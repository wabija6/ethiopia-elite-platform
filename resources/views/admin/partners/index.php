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

if (!isset($counts) || !is_array($counts)) {
    $counts = [];
}

if (!isset($applications) || !is_array($applications)) {
    $applications = [];
}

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
    return $businessTypes[$type] ?? ucwords(
        str_replace('_', ' ', (string) $type)
    );
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Partner Management | ETHIOPIA ÉLITE</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f6f8;
            color: #202938;
            font-family: Arial, sans-serif;
        }

        .partner-page {
            max-width: 1450px;
            margin: 0 auto;
            padding: 35px 28px;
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
            font-size: 29px;
        }

        .page-header p {
            margin: 0;
            color: #687386;
            line-height: 1.6;
        }

        .back-link {
            display: inline-block;
            padding: 11px 17px;
            background: #202938;
            color: #fff;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            background: #35445a;
        }

        .notice {
            padding: 14px 17px;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .notice-success {
            background: #e5f5eb;
            color: #17683a;
        }

        .notice-error {
            background: #fdeaea;
            color: #a12626;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.025);
        }

        .stat-card span {
            display: block;
            color: #6d7889;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card strong {
            display: block;
            font-size: 29px;
            color: #202938;
        }

        .applications-panel {
            background: #fff;
            border: 1px solid #e8ebef;
            border-radius: 10px;
            overflow: hidden;
        }

        .panel-heading {
            padding: 21px 23px;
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
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 16px 18px;
            border-bottom: 1px solid #edf0f3;
            font-size: 13px;
        }

        th {
            background: #fafbfc;
            color: #687386;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            color: #354052;
        }

        .business-name {
            font-weight: 700;
            color: #202938;
            margin-bottom: 5px;
        }

        .secondary {
            color: #8490a0;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-draft {
            background: #eef0f3;
            color: #606a78;
        }

        .status-pending {
            background: #fff2d9;
            color: #946200;
        }

        .status-review {
            background: #e7efff;
            color: #2855a0;
        }

        .status-information {
            background: #f0eaff;
            color: #6744a5;
        }

        .status-approved {
            background: #e1f5e8;
            color: #18713e;
        }

        .status-rejected {
            background: #fde8e8;
            color: #a52c2c;
        }

        .status-withdrawn {
            background: #f0f0f0;
            color: #777;
        }

        .view-link {
            color: #8a641c;
            font-weight: 700;
            text-decoration: none;
        }

        .view-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
            color: #778294;
        }

        .empty-state h3 {
            color: #354052;
            margin: 0 0 10px;
        }

        .empty-state p {
            margin: 0;
            font-size: 14px;
        }

        @media (max-width: 850px) {
            .statistics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .partner-page {
                padding: 23px 14px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .statistics {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 18px;
            }
        }

        /* Smooth hover animations for statistic cards */
.stat-card {
    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease,
        border-color 0.25s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.10);
    border-color: rgba(0, 0, 0, 0.12);
}

/* Subtle animation for application table rows */
tbody tr {
    transition:
        background-color 0.2s ease,
        transform 0.2s ease;
}

tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.025);
    transform: translateX(3px);
}

/* Animated application detail links */
.view-link {
    display: inline-block;
    transition:
        transform 0.2s ease,
        color 0.2s ease;
}

.view-link:hover {
    transform: translateX(4px);
}

/* Accessibility: respect reduced-motion preferences */
@media (prefers-reduced-motion: reduce) {
    .stat-card,
    tbody tr,
    .view-link {
        transition: none;
    }

    .stat-card:hover,
    tbody tr:hover,
    .view-link:hover {
        transform: none;
    }
}
    </style>
</head>

<body>

<main class="partner-page">

    <header class="page-header">

        <div>
            <h1>Partner Management</h1>

            <p>
                Review partner registrations, business information
                and verification applications.
            </p>
        </div>

        <a href="/admin" class="back-link">
            ← Admin Dashboard
        </a>

    </header>

    <?php if (is_string($message) && $message !== ''): ?>

        <div class="notice <?= $messageType === 'error' ? 'notice-error' : 'notice-success' ?>">
            <?= $e($message) ?>
        </div>

    <?php endif; ?>

    <section class="statistics">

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

    <section class="applications-panel">

        <div class="panel-heading">

            <h2>Recent Partner Applications</h2>

            <p>
                Review submitted applications and inspect
                the documents provided by each business.
            </p>

        </div>

        <?php if ($applications === []): ?>

            <div class="empty-state">

                <h3>No partner applications yet</h3>

                <p>
                    Partner applications will appear here
                    when businesses submit their registrations.
                </p>

            </div>

        <?php else: ?>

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

                    <tbody>

                    <?php foreach ($applications as $application): ?>

                        <?php
                        $status = (string) ($application['status'] ?? 'draft');

                        $statusLabel = $statusLabels[$status]
                            ?? ucwords(str_replace('_', ' ', $status));

                        $statusClass = $statusClasses[$status]
                            ?? 'status-draft';

                        $location = implode(', ', array_filter([
                            $application['city'] ?? '',
                            $application['region'] ?? '',
                            $application['country'] ?? '',
                        ], static fn ($value) => trim((string) $value) !== ''));

                        $submittedAt = $application['submitted_at'] ?? null;
                        ?>

                        <tr>

                            <td>
                                <div class="business-name">
                                    <?= $e($application['business_name'] ?? 'Unnamed Business') ?>
                                </div>

                                <div class="secondary">
                                    <?= $e($application['application_reference'] ?? '') ?>
                                </div>
                            </td>

                            <td>
                                <?= $e($businessLabel($application['business_type'] ?? '')) ?>
                            </td>

                            <td>
                                <?= $e($application['contact_person'] ?? '') ?>

                                <div class="secondary">
                                    <?= $e($application['contact_email'] ?? '') ?>
                                </div>
                            </td>

                            <td>
                                <?= $e($location !== '' ? $location : 'Not provided') ?>
                            </td>

                            <td>
                                <span class="status <?= $e($statusClass) ?>">
                                    <?= $e($statusLabel) ?>
                                </span>
                            </td>

                            <td>
                                <?= $e(ucfirst((string) ($application['account_status'] ?? 'unknown'))) ?>
                            </td>

                            <td>
                                <?= $submittedAt
                                    ? $e(date('d M Y', strtotime((string) $submittedAt)))
                                    : 'Not submitted' ?>
                            </td>

                            <td>
                                <a
                                    class="view-link"
                                    href="/admin/partners/show?id=<?= (int) ($application['application_id'] ?? 0) ?>"
                                >
                                    View Application →
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
