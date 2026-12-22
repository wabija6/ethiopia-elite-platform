<?php

declare(strict_types=1);

use App\Core\Csrf;

$adminName = isset($admin['name']) && is_string($admin['name'])
    ? $admin['name']
    : 'Administrator';

$adminEmail = isset($admin['email']) && is_string($admin['email'])
    ? $admin['email']
    : '';

$counts = isset($counts) && is_array($counts) ? $counts : [];

$totalDestinations = (int) ($counts['total'] ?? 0);
$publishedDestinations = (int) ($counts['published'] ?? 0);
$draftDestinations = (int) ($counts['drafts'] ?? 0);

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$csrfToken = Csrf::token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | ETHIOPIA ÉLITE</title>

    <meta name="robots" content="noindex, nofollow">

    <link rel="stylesheet" href="/assets/css/admin-dashboard.css">

    <style>
        .dashboard-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .dashboard-stat-card {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 24px;
            min-width: 0;
        }

        .dashboard-stat-label {
            display: block;
            color: #777;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .dashboard-stat-value {
            display: block;
            color: #202020;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.2;
        }

        .dashboard-stat-description {
            display: block;
            color: #888;
            font-size: 12px;
            margin-top: 9px;
        }

        @media (max-width: 700px) {
            .dashboard-stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .dashboard-stat-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="admin-dashboard">

    <aside class="admin-sidebar">

        <a href="/admin" class="admin-brand">
            ETHIOPIA <span>ÉLITE</span>
            <small>ADMINISTRATION</small>
        </a>

        <div class="sidebar-divider"></div>

        <p class="sidebar-label">MAIN MENU</p>

        <nav class="admin-navigation" aria-label="Administrator navigation">

            <a href="/admin" class="nav-item active" aria-current="page">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a href="/admin/destinations" class="nav-item">
                <span class="nav-icon">◇</span>
                Destinations
            </a>

            <a href="/discover" class="nav-item" target="_blank" rel="noopener noreferrer">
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
                <span class="topbar-label">ADMINISTRATION</span>
                <h1>Dashboard</h1>
            </div>

            <div class="topbar-profile">
                <span class="profile-status"></span>
                <span>Administrator account</span>
            </div>

        </header>


        <section class="dashboard-content">

            <div class="welcome-section">

                <div>
                    <span class="welcome-eyebrow">
                        ETHIOPIA ÉLITE CONTROL CENTER
                    </span>

                    <h2>
                        Welcome back, <?= $escape($adminName) ?>.
                    </h2>

                    <p>
                        Manage your tourism platform from one central
                        administration workspace.
                    </p>
                </div>

                <a href="/" class="website-button">
                    View Website <span aria-hidden="true">↗</span>
                </a>

            </div>


            <section class="dashboard-section">

                <div class="section-heading">

                    <div>
                        <h2>Platform overview</h2>
                        <p>Live destination management statistics.</p>
                    </div>

                </div>


                <div class="dashboard-stats-grid">

                    <article class="dashboard-stat-card">
                        <span class="dashboard-stat-label">
                            Total destinations
                        </span>

                        <strong class="dashboard-stat-value">
                            <?= $totalDestinations ?>
                        </strong>

                        <span class="dashboard-stat-description">
                            All registered destinations
                        </span>
                    </article>


                    <article class="dashboard-stat-card">
                        <span class="dashboard-stat-label">
                            Published destinations
                        </span>

                        <strong class="dashboard-stat-value">
                            <?= $publishedDestinations ?>
                        </strong>

                        <span class="dashboard-stat-description">
                            Destinations available on the platform
                        </span>
                    </article>


                    <article class="dashboard-stat-card">
                        <span class="dashboard-stat-label">
                            Draft destinations
                        </span>

                        <strong class="dashboard-stat-value">
                            <?= $draftDestinations ?>
                        </strong>

                        <span class="dashboard-stat-description">
                            Destinations awaiting publication
                        </span>
                    </article>

                </div>


                <div class="section-heading">

                    <div>
                        <h2>Management modules</h2>
                        <p>Access the available administration sections.</p>
                    </div>

                </div>


                <div class="dashboard-grid">

                    <article class="dashboard-card">

                        <div class="card-icon">◇</div>

                        <h3>Destinations</h3>

                        <p>
                            Manage Ethiopia's tourism destinations
                            and their content.
                        </p>

                        <a href="/admin/destinations">
                            Manage Destinations →
                        </a>

                    </article>


                    <article class="dashboard-card">

                        <div class="card-icon">✧</div>

                        <h3>Experiences & Journeys</h3>

                        <p>
                            Organize activities, tours and travel packages.
                        </p>

                        <span class="card-status">
                            Management module pending
                        </span>

                    </article>


                    <article class="dashboard-card">

                        <div class="card-icon">⌂</div>

                        <h3>Accommodation</h3>

                        <p>
                            Manage hotels, lodges, resorts and
                            accommodation listings.
                        </p>

                        <span class="card-status">
                            Management module pending
                        </span>

                    </article>


                    <article class="dashboard-card">

                        <div class="card-icon">▤</div>

                        <h3>Bookings & Payments</h3>

                        <p>
                            Monitor reservations, transactions
                            and payment activity.
                        </p>

                        <span class="card-status">
                            Management module pending
                        </span>

                    </article>


                    <article class="dashboard-card">

                        <div class="card-icon">✉</div>

                        <h3>Email Monitoring</h3>

                        <p>
                            Review email delivery records
                            and failed messages.
                        </p>

                        <span class="card-status">
                            Management module pending
                        </span>

                    </article>


                    <article class="dashboard-card">

                        <div class="card-icon">♙</div>

                        <h3>Users & Partners</h3>

                        <p>
                            Manage customer accounts, partners
                            and administrators.
                        </p>

                        <span class="card-status">
                            Management module pending
                        </span>

                    </article>

                </div>

            </section>


            <section class="account-information">

                <div>
                    <span class="welcome-eyebrow">ACCOUNT INFORMATION</span>

                    <h2>Administrator profile</h2>

                    <p>Signed in with the following account.</p>
                </div>


                <div class="account-information-details">

                    <div>
                        <span>Full name</span>
                        <strong><?= $escape($adminName) ?></strong>
                    </div>

                    <div>
                        <span>Email address</span>
                        <strong><?= $escape($adminEmail) ?></strong>
                    </div>

                    <div>
                        <span>Access level</span>
                        <strong>Administrator</strong>
                    </div>

                </div>

            </section>

        </section>


        <footer class="admin-footer">
            <span>© <?= date('Y') ?> ETHIOPIA ÉLITE</span>
            <span>Administrator Control Center</span>
        </footer>

    </main>

</div>

</body>
</html>
