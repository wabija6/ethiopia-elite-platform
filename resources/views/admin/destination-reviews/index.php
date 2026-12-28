<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * ADMIN — DESTINATION REVIEW MANAGEMENT
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$status = $status ?? '';
$search = $search ?? '';
$reviews = $reviews ?? [];

$totalReviews = (int) ($totalReviews ?? 0);
$pendingCount = (int) ($pendingCount ?? 0);
$approvedCount = (int) ($approvedCount ?? 0);
$rejectedCount = (int) ($rejectedCount ?? 0);

$page = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);

$adminReviewMessage = $adminReviewMessage ?? null;
$adminReviewMessageType = $adminReviewMessageType ?? 'success';

$filterUrl = static function (string $filter, string $searchTerm): string {
    return '/admin/destination-reviews?' . http_build_query([
        'status' => $filter,
        'search' => $searchTerm,
    ]);
};

$paginationUrl = static function (
    int $pageNumber,
    string $filter,
    string $searchTerm
): string {
    return '/admin/destination-reviews?' . http_build_query([
        'status' => $filter,
        'search' => $searchTerm,
        'page' => $pageNumber,
    ]);
};

$statusLabels = [
    '' => 'All reviews',
    'pending' => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Destination Reviews | ETHIOPIA ÉLITE Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>
        :root {
            --review-forest: #173d32;
            --review-deep: #102c25;
            --review-gold: #c6a15b;
            --review-cream: #f7f5ef;
            --review-white: #ffffff;
            --review-text: #252923;
            --review-muted: #858980;
            --review-border: #e9e7df;
            --review-green-soft: #e9f3ed;
            --review-red-soft: #faecea;
            --review-orange-soft: #fff4e4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--review-cream);
            color: var(--review-text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .review-admin-page {
            width: min(1440px, 100%);
            margin: 0 auto;
            padding: 42px 34px 70px;
        }

        .review-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 38px;
        }

        .review-brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .review-brand-mark {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--review-forest);
            color: var(--review-gold);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            border-radius: 10px;
        }

        .review-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--review-deep);
        }

        .review-brand-subtitle {
            display: block;
            margin-top: 3px;
            color: var(--review-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        .review-back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 17px;
            border: 1px solid var(--review-border);
            border-radius: 7px;
            background: var(--review-white);
            color: var(--review-forest);
            font-size: 12px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .review-back-link:hover {
            border-color: var(--review-gold);
            transform: translateY(-2px);
        }

        .review-heading {
            margin-bottom: 30px;
        }

        .review-eyebrow {
            margin-bottom: 10px;
            color: #a47c36;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2.2px;
            text-transform: uppercase;
        }

        .review-heading h1 {
            margin: 0;
            color: var(--review-deep);
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 600;
            letter-spacing: -1px;
        }

        .review-heading p {
            max-width: 650px;
            margin: 11px 0 0;
            color: var(--review-muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .review-alert {
            margin-bottom: 25px;
            padding: 15px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .review-alert.success {
            background: var(--review-green-soft);
            border-color: #cce3d3;
            color: #24613c;
        }

        .review-alert.error {
            background: var(--review-red-soft);
            border-color: #efd0ca;
            color: #a43b32;
        }

        .review-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 32px;
        }

        .review-stat-card {
            min-height: 126px;
            padding: 22px;
            background: var(--review-white);
            border: 1px solid var(--review-border);
            border-radius: 10px;
        }

        .review-stat-label {
            color: var(--review-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .review-stat-number {
            margin-top: 15px;
            color: var(--review-deep);
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 600;
            line-height: 1;
        }

        .review-stat-card.pending .review-stat-number {
            color: #b47723;
        }

        .review-stat-card.approved .review-stat-number {
            color: #347b50;
        }

        .review-stat-card.rejected .review-stat-number {
            color: #b84d43;
        }

        .review-section {
            overflow: hidden;
            background: var(--review-white);
            border: 1px solid var(--review-border);
            border-radius: 11px;
        }

        .review-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 23px 25px;
            border-bottom: 1px solid var(--review-border);
        }

        .review-section-header h2 {
            margin: 0;
            color: var(--review-deep);
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
        }

        .review-section-header p {
            margin: 5px 0 0;
            color: var(--review-muted);
            font-size: 11px;
        }

        .review-filter-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 19px 25px 0;
        }

        .review-filter-tab {
            padding: 9px 14px;
            border: 1px solid var(--review-border);
            border-radius: 5px;
            color: #777d74;
            font-size: 11px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .review-filter-tab:hover,
        .review-filter-tab.active {
            background: var(--review-forest);
            border-color: var(--review-forest);
            color: var(--review-white);
        }

        .review-search-form {
            display: flex;
            gap: 10px;
            padding: 18px 25px;
        }

        .review-search-input {
            width: min(390px, 100%);
            min-height: 42px;
            padding: 0 14px;
            border: 1px solid var(--review-border);
            border-radius: 5px;
            outline: none;
            background: #fff;
            color: var(--review-text);
            font-size: 12px;
        }

        .review-search-input:focus {
            border-color: var(--review-gold);
        }

        .review-search-button {
            min-height: 42px;
            padding: 0 20px;
            border: 0;
            border-radius: 5px;
            background: var(--review-forest);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .review-search-button:hover {
            background: var(--review-deep);
        }

        .review-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .review-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
        }

        .review-table thead {
            background: #f9f8f4;
        }

        .review-table th {
            padding: 14px 20px;
            color: #81867e;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .review-table td {
            padding: 18px 20px;
            border-top: 1px solid #f0eee8;
            vertical-align: middle;
        }

        .review-table tbody tr {
            transition: background 0.2s ease;
        }

        .review-table tbody tr:hover {
            background: #fcfbf8;
        }

        .review-customer-name {
            display: block;
            color: var(--review-deep);
            font-size: 12px;
            font-weight: 700;
        }

        .review-destination-name {
            display: block;
            color: #4d594f;
            font-size: 12px;
            font-weight: 600;
        }

        .review-title {
            display: block;
            max-width: 210px;
            overflow: hidden;
            color: #303a31;
            font-size: 12px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .review-date {
            color: var(--review-muted);
            font-size: 11px;
            white-space: nowrap;
        }

        .review-stars {
            color: #c18c35;
            font-size: 15px;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .review-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .review-status.pending {
            background: var(--review-orange-soft);
            color: #a66b17;
        }

        .review-status.approved {
            background: var(--review-green-soft);
            color: #347b50;
        }

        .review-status.rejected {
            background: var(--review-red-soft);
            color: #b84d43;
        }

        .review-action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: 1px solid #d9d7ce;
            border-radius: 5px;
            color: var(--review-forest);
            font-size: 10px;
            font-weight: 800;
            transition: 0.2s ease;
            white-space: nowrap;
        }

        .review-action-link:hover {
            background: var(--review-forest);
            border-color: var(--review-forest);
            color: #fff;
        }

        .review-empty {
            padding: 65px 25px;
            text-align: center;
        }

        .review-empty-icon {
            margin-bottom: 15px;
            color: var(--review-gold);
            font-size: 32px;
        }

        .review-empty h3 {
            margin: 0;
            color: var(--review-deep);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .review-empty p {
            margin: 9px 0 0;
            color: var(--review-muted);
            font-size: 12px;
        }

        .review-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 19px 25px;
            border-top: 1px solid var(--review-border);
        }

        .review-pagination-info {
            color: var(--review-muted);
            font-size: 11px;
        }

        .review-pagination-links {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .review-page-link {
            min-width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            padding: 0 9px;
            border: 1px solid var(--review-border);
            border-radius: 5px;
            color: var(--review-forest);
            font-size: 11px;
            font-weight: 700;
        }

        .review-page-link.active {
            background: var(--review-forest);
            border-color: var(--review-forest);
            color: #fff;
        }

        .review-page-link.disabled {
            opacity: 0.4;
            pointer-events: none;
        }

        .review-footer {
            padding-top: 24px;
            color: #999b93;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .review-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .review-admin-page {
                padding: 30px 22px 50px;
            }
        }

        @media (max-width: 560px) {
            .review-admin-page {
                padding: 23px 14px 40px;
            }

            .review-topbar {
                align-items: flex-start;
            }

            .review-brand-name {
                font-size: 15px;
            }

            .review-back-link {
                padding: 9px 11px;
                font-size: 10px;
            }

            .review-stat-grid {
                gap: 10px;
            }

            .review-stat-card {
                min-height: 105px;
                padding: 16px;
            }

            .review-stat-number {
                font-size: 29px;
            }

            .review-section-header {
                align-items: flex-start;
                padding: 19px 16px;
            }

            .review-filter-tabs {
                padding-right: 16px;
                padding-left: 16px;
            }

            .review-search-form {
                padding-right: 16px;
                padding-left: 16px;
            }

            .review-pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<main class="review-admin-page">

    <header class="review-topbar">

        <div class="review-brand">
            <div class="review-brand-mark">É</div>

            <div>
                <div class="review-brand-name">ETHIOPIA ÉLITE</div>
                <span class="review-brand-subtitle">Administration</span>
            </div>
        </div>

        <a href="/admin" class="review-back-link">
            <span aria-hidden="true">←</span>
            Back to Dashboard
        </a>

    </header>

    <section class="review-heading">

        <div class="review-eyebrow">
            CUSTOMER EXPERIENCE MANAGEMENT
        </div>

        <h1>Destination Reviews</h1>

        <p>
            Manage customer feedback, moderate destination reviews,
            and maintain the quality and credibility of the ETHIOPIA ÉLITE
            destination experience.
        </p>

    </section>

    <?php if (!empty($adminReviewMessage)): ?>

        <div class="review-alert <?= $adminReviewMessageType === 'error' ? 'error' : 'success' ?>">
            <?= $escape($adminReviewMessage) ?>
        </div>

    <?php endif; ?>

    <section class="review-stat-grid">

        <article class="review-stat-card">
            <div class="review-stat-label">All Reviews</div>
            <div class="review-stat-number">
                <?= number_format($totalReviews) ?>
            </div>
        </article>

        <article class="review-stat-card pending">
            <div class="review-stat-label">Awaiting Moderation</div>
            <div class="review-stat-number">
                <?= number_format($pendingCount) ?>
            </div>
        </article>

        <article class="review-stat-card approved">
            <div class="review-stat-label">Approved Reviews</div>
            <div class="review-stat-number">
                <?= number_format($approvedCount) ?>
            </div>
        </article>

        <article class="review-stat-card rejected">
            <div class="review-stat-label">Rejected Reviews</div>
            <div class="review-stat-number">
                <?= number_format($rejectedCount) ?>
            </div>
        </article>

    </section>

    <section class="review-section">

        <div class="review-section-header">

            <div>
                <h2>Customer Feedback</h2>
                <p>
                    Review submissions and moderation activity.
                </p>
            </div>

        </div>

        <nav class="review-filter-tabs" aria-label="Review status filters">

            <?php foreach ($statusLabels as $filter => $label): ?>

                <a
                    href="<?= $escape($filterUrl($filter, $search)) ?>"
                    class="review-filter-tab <?= $status === $filter ? 'active' : '' ?>"
                >
                    <?= $escape($label) ?>
                </a>

            <?php endforeach; ?>

        </nav>

        <form
            method="GET"
            action="/admin/destination-reviews"
            class="review-search-form"
        >

            <input
                type="hidden"
                name="status"
                value="<?= $escape($status) ?>"
            >

            <input
                type="search"
                name="search"
                class="review-search-input"
                placeholder="Search customer, destination or review..."
                value="<?= $escape($search) ?>"
            >

            <button type="submit" class="review-search-button">
                Search
            </button>

        </form>

        <?php if ($reviews !== []): ?>

            <div class="review-table-wrap">

                <table class="review-table">

                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Destination</th>
                            <th>Review</th>
                            <th>Rating</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($reviews as $review): ?>

                            <?php
                            $reviewStatus = (string) ($review['status'] ?? 'pending');

                            $reviewDate = !empty($review['created_at'])
                                ? date(
                                    'd M Y',
                                    strtotime((string) $review['created_at'])
                                )
                                : '—';

                            $rating = max(
                                0,
                                min(5, (int) ($review['rating'] ?? 0))
                            );
                            ?>

                            <tr>

                                <td>
                                    <span class="review-customer-name">
                                        <?= $escape($review['reviewer_name'] ?? 'Customer') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="review-destination-name">
                                        <?= $escape($review['destination_name'] ?? 'Unknown destination') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="review-title">
                                        <?= $escape($review['title'] ?? 'Untitled review') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="review-stars">
                                        <?= str_repeat('★', $rating) ?><?= str_repeat('☆', 5 - $rating) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="review-date">
                                        <?= $escape($reviewDate) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="review-status <?= $escape($reviewStatus) ?>">
                                        <?= $escape($reviewStatus) ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="/admin/destination-reviews/show?id=<?= (int) ($review['id'] ?? 0) ?>"
                                        class="review-action-link"
                                    >
                                        View Review
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="review-empty">

                <div class="review-empty-icon">✦</div>

                <h3>No Reviews Found</h3>

                <p>
                    No destination reviews match your current search or filter.
                </p>

            </div>

        <?php endif; ?>

        <?php if ($totalPages > 1): ?>

            <div class="review-pagination">

                <div class="review-pagination-info">
                    Page <?= $page ?> of <?= $totalPages ?>
                </div>

                <div class="review-pagination-links">

                    <a
                        href="<?= $escape($paginationUrl(max(1, $page - 1), $status, $search)) ?>"
                        class="review-page-link <?= $page <= 1 ? 'disabled' : '' ?>"
                    >
                        ‹
                    </a>

                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    ?>

                    <?php for ($pageNumber = $startPage; $pageNumber <= $endPage; $pageNumber++): ?>

                        <a
                            href="<?= $escape($paginationUrl($pageNumber, $status, $search)) ?>"
                            class="review-page-link <?= $pageNumber === $page ? 'active' : '' ?>"
                        >
                            <?= $pageNumber ?>
                        </a>

                    <?php endfor; ?>

                    <a
                        href="<?= $escape($paginationUrl(min($totalPages, $page + 1), $status, $search)) ?>"
                        class="review-page-link <?= $page >= $totalPages ? 'disabled' : '' ?>"
                    >
                        ›
                    </a>

                </div>

            </div>

        <?php endif; ?>

    </section>

    <footer class="review-footer">
        ETHIOPIA ÉLITE · Destination Review Administration
    </footer>

</main>

</body>
</html>
