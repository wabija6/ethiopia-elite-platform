<?php

declare(strict_types=1);

use App\Core\Csrf;

$adminName = isset($admin['name']) && is_string($admin['name'])
    ? $admin['name']
    : 'Administrator';

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$csrfToken = Csrf::token();
$isEmbedded = isset($_GET['embedded'])
    && $_GET['embedded'] === '1';

$totalDestinations = (int) ($counts['total'] ?? 0);
$publishedDestinations = (int) ($counts['published'] ?? 0);
$draftDestinations = (int) ($counts['drafts'] ?? 0);

$searchValue = isset($currentSearch) && is_string($currentSearch)
    ? $currentSearch
    : '';

$statusValue = isset($currentStatus) && is_string($currentStatus)
    ? $currentStatus
    : '';

$pageNumber = max(1, (int) ($currentPage ?? 1));
$pageCount = max(1, (int) ($totalPages ?? 1));
$totalRows = max(0, (int) ($total ?? 0));

$successMessage = isset($_SESSION['admin_destination_message'])
    && is_string($_SESSION['admin_destination_message'])
    ? $_SESSION['admin_destination_message']
    : '';

$successType = isset($_SESSION['admin_destination_message_type'])
    && is_string($_SESSION['admin_destination_message_type'])
    ? $_SESSION['admin_destination_message_type']
    : 'success';

unset(
    $_SESSION['admin_destination_message'],
    $_SESSION['admin_destination_message_type']
);

$buildPageUrl = static function (
    int $page,
    string $search,
    string $status
): string {
    $parameters = ['page' => $page];

    if ($search !== '') {
        $parameters['search'] = $search;
    }

    if ($status !== '') {
        $parameters['status'] = $status;
    }

    return '/admin/destinations?' . http_build_query($parameters);
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Destinations | ETHIOPIA ÉLITE</title>

    <meta name="robots" content="noindex, nofollow">

    <link rel="stylesheet" href="/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="/assets/css/admin-destinations.css">

    <style>
        .destination-create-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 21px;
            border-radius: 8px;
            background: #a77b42;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: background .2s ease, transform .2s ease;
        }

        .destination-create-button:hover {
            background: #896332;
            transform: translateY(-2px);
        }

        .destination-create-button:focus-visible {
            outline: 3px solid #d7b47d;
            outline-offset: 3px;
        }

        .destination-success-message,
        .destination-error-message {
            margin-bottom: 22px;
            padding: 15px 18px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
        }

        .destination-success-message {
            border: 1px solid #b7dfc2;
            background: #edf8f0;
            color: #21643a;
        }

        .destination-error-message {
            border: 1px solid #edc1c1;
            background: #fff1f1;
            color: #9b2929;
        }

        .destination-actions-heading {
            min-width: 145px;
        }

        .destination-row-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .destination-action-link,
        .destination-delete-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 13px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s ease;
        }

        .destination-action-link {
            background: #eaf1ed;
            color: #214d3b;
        }

        .destination-action-link:hover {
            background: #d6e5dc;
        }

        .destination-delete-button {
            border: 1px solid #edcccc;
            background: #fff1f1;
            color: #a32c2c;
        }

        .destination-delete-button:hover {
            background: #fbdede;
        }

        .destination-delete-form {
            margin: 0;
        }

        .destination-action-link:focus-visible,
        .destination-delete-button:focus-visible {
            outline: 3px solid #d7b47d;
            outline-offset: 3px;
        }

        @media (max-width: 600px) {
            .destination-create-button {
                width: 100%;
            }

            .destination-row-actions {
                min-width: 145px;
            }
        }

        /* =========================================================
   DESTINATIONS — DASHBOARD EMBEDDED MODE
   Use the dashboard's existing sidebar and top navigation.
   ========================================================= */

body.admin-embedded {
    min-width: 320px;
    background: #f4f6f2;
}

body.admin-embedded .admin-dashboard {
    display: block;
    min-height: 0;
}

body.admin-embedded .admin-sidebar,
body.admin-embedded .admin-topbar,
body.admin-embedded .admin-footer {
    display: none !important;
}

body.admin-embedded .admin-main {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 0;
    margin: 0;
}

body.admin-embedded .destination-management-content {
    width: min(100%, 1420px);
    margin: 0 auto;
    padding: 28px clamp(18px, 3vw, 40px) 40px;
}

body.admin-embedded .destination-back-link {
    display: none;
}

@media (max-width: 600px) {
    body.admin-embedded .destination-management-content {
        padding: 18px 14px 28px;
    }
}
    </style>
</head>
<body class="<?= $isEmbedded ? 'admin-embedded' : '' ?>">

<div class="admin-dashboard">

    <aside class="admin-sidebar">

        <a href="/admin" class="admin-brand">
            ETHIOPIA <span>ÉLITE</span>
            <small>ADMINISTRATION</small>
        </a>

        <div class="sidebar-divider"></div>

        <p class="sidebar-label">MAIN MENU</p>

        <nav class="admin-navigation" aria-label="Administrator navigation">

            <a href="/admin" class="nav-item">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a href="/admin/destinations"
               class="nav-item active"
               aria-current="page">
                <span class="nav-icon">◇</span>
                Destinations
            </a>

            <a href="/discover" class="nav-item">
                <span class="nav-icon">↗</span>
                View Website
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-account">
                <div class="account-avatar">
                    <?= $escape(strtoupper(substr($adminName, 0, 1))) ?>
                </div>

                <div class="account-details">
                    <strong><?= $escape($adminName) ?></strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="/admin/logout" method="POST">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >

                <button type="submit" class="logout-button">
                    <span aria-hidden="true">↪</span>
                    Sign out
                </button>
            </form>

        </div>

    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <span class="topbar-label">CONTENT MANAGEMENT</span>
                <h1>Destinations</h1>
            </div>

            <div class="topbar-profile">
                <span class="profile-status"></span>
                <span>Administrator account</span>
            </div>
        </header>

        <section class="destination-management-content">

            <div class="destination-page-heading">

                <div>
                    <span class="welcome-eyebrow">
                        ETHIOPIA ÉLITE CONTENT CENTER
                    </span>

                    <h2>Destination management</h2>

                    <p>
                        Monitor and organize the destinations featured
                        across your tourism platform.
                    </p>
                </div>

                <a href="/admin" class="destination-back-link">
                    ← Back to dashboard
                </a>

            </div>

            <?php if ($successMessage !== ''): ?>
                <div
                    class="<?= $successType === 'error'
                        ? 'destination-error-message'
                        : 'destination-success-message' ?>"
                    role="status"
                >
                    <?= $escape($successMessage) ?>
                </div>
            <?php endif; ?>

            <section class="destination-statistics"
                     aria-label="Destination statistics">

                <article class="destination-stat-card">
                    <span class="destination-stat-label">
                        Total destinations
                    </span>

                    <strong><?= $totalDestinations ?></strong>

                    <span class="destination-stat-description">
                        All destination records
                    </span>
                </article>

                <article class="destination-stat-card published">
                    <span class="destination-stat-label">
                        Published
                    </span>

                    <strong><?= $publishedDestinations ?></strong>

                    <span class="destination-stat-description">
                        Visible on the website
                    </span>
                </article>

                <article class="destination-stat-card drafts">
                    <span class="destination-stat-label">
                        Drafts
                    </span>

                    <strong><?= $draftDestinations ?></strong>

                    <span class="destination-stat-description">
                        Not publicly visible
                    </span>
                </article>

            </section>

            <section class="destination-table-section">

                <div class="destination-section-heading">
                    <div>
                        <h2>All destinations</h2>
                        <p>
                            Search and filter your destination records.
                        </p>
                    </div>

                    <a
                        href="/admin/destinations/create"
                        class="destination-create-button"
                    >
                        <span aria-hidden="true">＋</span>
                        Create Destination
                    </a>
                </div>

                <div class="destination-record-count">
                    <?= $totalRows ?> records found
                </div>

                <form
                    action="/admin/destinations"
                    method="GET"
                    class="destination-filter-form"
                >

                    <div class="destination-search-field">
                        <label for="destination-search">
                            Search destinations
                        </label>

                        <input
                            type="search"
                            id="destination-search"
                            name="search"
                            value="<?= $escape($searchValue) ?>"
                            placeholder="Search name, slug or category..."
                        >
                    </div>

                    <div class="destination-status-field">
                        <label for="destination-status">
                            Publishing status
                        </label>

                        <select id="destination-status" name="status">
                            <option
                                value=""
                                <?= $statusValue === '' ? 'selected' : '' ?>
                            >
                                All statuses
                            </option>

                            <option
                                value="published"
                                <?= $statusValue === 'published' ? 'selected' : '' ?>
                            >
                                Published
                            </option>

                            <option
                                value="draft"
                                <?= $statusValue === 'draft' ? 'selected' : '' ?>
                            >
                                Draft
                            </option>
                        </select>
                    </div>

                    <div class="destination-filter-actions">
                        <button type="submit" class="destination-filter-button">
                            Apply filters
                        </button>

                        <a href="/admin/destinations"
                           class="destination-reset-button">
                            Reset
                        </a>
                    </div>

                </form>

                <div class="destination-table-wrapper">

                    <table class="destination-table">

                        <thead>
                            <tr>
                                <th scope="col">Destination</th>
                                <th scope="col">Category</th>
                                <th scope="col">Slug</th>
                                <th scope="col">Status</th>
                                <th scope="col">Last updated</th>
                                <th scope="col" class="destination-actions-heading">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($destinationRows)): ?>

                                <tr>
                                    <td colspan="6"
                                        class="destination-empty-state">
                                        <strong>No destinations found.</strong>
                                        <span>
                                            Try changing your search
                                            or filter settings.
                                        </span>
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($destinationRows as $destination): ?>

                                    <?php
                                    $destinationId = (int) ($destination['id'] ?? 0);
                                    $destinationName = (string) ($destination['name'] ?? '');
                                    $destinationCategory = (string) ($destination['category'] ?? '');
                                    $destinationSlug = (string) ($destination['slug'] ?? '');
                                    $destinationImage = (string) ($destination['image'] ?? '');
                                    $destinationStatus = (string) ($destination['status'] ?? 'draft');
                                    $updatedAt = (string) ($destination['updated_at'] ?? '');

                                    $updatedTimestamp = $updatedAt !== ''
                                        ? strtotime($updatedAt)
                                        : false;
                                    ?>

                                    <tr>

                                        <td>
                                            <div class="destination-table-name">

                                                <?php if ($destinationImage !== ''): ?>
                                                    <img
                                                        src="<?= $escape('/assets/images/' . basename(str_replace('\\', '/', $destinationImage))) ?>"
                                                        alt="<?= $escape($destinationName) ?>"
                                                        loading="lazy"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                    >

                                                    <div
                                                        class="destination-image-placeholder"
                                                        style="display:none;"
                                                        aria-hidden="true"
                                                    >
                                                        ◇
                                                    </div>
                                                <?php else: ?>
                                                    <div class="destination-image-placeholder">
                                                        ◇
                                                    </div>
                                                <?php endif; ?>

                                                <strong>
                                                    <?= $escape($destinationName) ?>
                                                </strong>

                                            </div>
                                        </td>

                                        <td>
                                            <?= $escape($destinationCategory) ?>
                                        </td>

                                        <td>
                                            <span class="destination-slug">
                                                <?= $escape($destinationSlug) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="destination-status-badge <?= $destinationStatus === 'published' ? 'is-published' : 'is-draft' ?>">
                                                <?= $destinationStatus === 'published' ? 'Published' : 'Draft' ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= $updatedTimestamp !== false
                                                ? $escape(date('d M Y', $updatedTimestamp))
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <div class="destination-row-actions">

                                                <a
                                                    href="/admin/destinations/edit?id=<?= $destinationId ?>"
                                                    class="destination-action-link"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    action="/admin/destinations/delete"
                                                    method="POST"
                                                    class="destination-delete-form"
                                                    onsubmit="return confirm('Are you sure you want to permanently delete this destination? This action cannot be undone.');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= $escape($csrfToken) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= $destinationId ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="destination-delete-button"
                                                    >
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <?php if ($pageCount > 1): ?>

                    <nav class="destination-pagination"
                         aria-label="Destination pages">

                        <span>
                            Page <?= $pageNumber ?> of <?= $pageCount ?>
                        </span>

                        <div class="destination-pagination-links">

                            <?php if ($pageNumber > 1): ?>
                                <a href="<?= $escape($buildPageUrl(
                                    $pageNumber - 1,
                                    $searchValue,
                                    $statusValue
                                )) ?>">
                                    ← Previous
                                </a>
                            <?php endif; ?>

                            <?php if ($pageNumber < $pageCount): ?>
                                <a href="<?= $escape($buildPageUrl(
                                    $pageNumber + 1,
                                    $searchValue,
                                    $statusValue
                                )) ?>">
                                    Next →
                                </a>
                            <?php endif; ?>

                        </div>

                    </nav>

                <?php endif; ?>

            </section>

        </section>

        <footer class="admin-footer">
            <span>© <?= date('Y') ?> ETHIOPIA ÉLITE</span>
            <span>Destination Management</span>
        </footer>

    </main>

</div>

</body>
</html>
