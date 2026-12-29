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
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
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
</head>

<body>

<div class="admin-dashboard">

    <!-- =====================================================
         PERMANENT SIDEBAR
    ====================================================== -->

    <aside class="admin-sidebar">

        <a href="/admin" class="admin-brand" id="adminBrandLink">
            ETHIOPIA <span>ÉLITE</span>
            <small>ADMINISTRATION</small>
        </a>

        <div class="sidebar-divider"></div>

        <p class="sidebar-label">MAIN MENU</p>

        <nav class="admin-navigation" aria-label="Administrator navigation">

            <a
                href="/admin"
                class="nav-item active"
                aria-current="page"
                data-admin-dashboard
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/layout-dashboard.svg" alt="">
                </span>
                <span class="nav-label">Dashboard</span>
            </a>

            <a
                href="/admin/destinations?embedded=1"
                class="nav-item"
                data-admin-workspace="destinations"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/map.svg" alt="">
                </span>
                <span class="nav-label">Destinations</span>
            </a>

            <a
                href="/admin/users?embedded=1"
                class="nav-item"
                data-admin-workspace="users"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/circle-user.svg" alt="">
                </span>
                <span class="nav-label">Users</span>
            </a>

            <a
                href="/admin/destination-reviews"
                class="nav-item"
                data-admin-workspace="reviews"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/star.svg" alt="">
                </span>
                <span class="nav-label">Reviews</span>
            </a>

            <a
                href="/admin/experiences"
                class="nav-item"
                data-admin-workspace="experiences"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/map.svg" alt="">
                </span>
                <span class="nav-label">Experiences</span>
            </a>

            <a
                href="/admin/tours"
                class="nav-item"
                data-admin-workspace="tours"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/globe.svg" alt="">
                </span>
                <span class="nav-label">Tours &amp; Packages</span>
            </a>

            <a
                href="/admin/bookings"
                class="nav-item"
                data-admin-workspace="bookings"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/calendar-days.svg" alt="">
                </span>
                <span class="nav-label">Bookings &amp; Payments</span>
            </a>

            <a
                href="/admin/departures"
                class="nav-item"
                data-admin-workspace="departures"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/calendar-check.svg" alt="">
                </span>
                <span class="nav-label">Departures</span>
            </a>

            <a
                href="/admin/services"
                class="nav-item"
                data-admin-workspace="services"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/globe.svg" alt="">
                </span>
                <span class="nav-label">Service Management</span>
            </a>

            <a
                href="/admin/emails?embedded=1"
                class="nav-item"
                data-admin-workspace="emails"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/mail.svg" alt="">
                </span>
                <span class="nav-label">Email Monitoring</span>
            </a>

            <a
                href="/discover"
                class="nav-item"
                target="_blank"
                rel="noopener noreferrer"
            >
                <span class="nav-icon">
                    <img src="/assets/images/icons/globe.svg" alt="">
                </span>
                <span class="nav-label">View Website</span>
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

    <!-- =====================================================
         MAIN ADMIN AREA
    ====================================================== -->

    <main class="admin-main">

        <header class="admin-topbar">

            <div>
                <span class="topbar-label">ADMINISTRATION</span>
                <h1 id="adminWorkspaceTitle">Dashboard</h1>
            </div>

            <div class="topbar-profile">
                <span class="profile-status"></span>
                <span>Administrator account</span>
            </div>

        </header>

        <!-- =================================================
             DASHBOARD OVERVIEW
        ================================================== -->

        <section class="dashboard-content" id="adminDashboardOverview">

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

            <!-- DESTINATION OVERVIEW -->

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

            </section>

            <!-- MANAGEMENT MODULES -->

            <section class="dashboard-section">

                <div class="section-heading">
                    <div>
                        <h2>Management modules</h2>
                        <p>
                            Access the available administration sections.
                        </p>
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

                        <a
                            href="/admin/destinations"
                            data-admin-workspace="destinations"
                        >
                            Manage Destinations →
                        </a>

                    </article>

                    <article class="dashboard-card">

                        <div class="card-icon">✧</div>

                        <h3>Experiences Management</h3>

                        <p>
                            Create, edit, organize and remove
                            destination experiences.
                        </p>

                        <a
                            href="/admin/experiences"
                            data-admin-workspace="experiences"
                        >
                            Manage Experiences →
                        </a>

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

                        <h3>Bookings &amp; Payments</h3>

                        <p>
                            Monitor reservations, transactions
                            and payment activity.
                        </p>

                        <a
                            href="/admin/bookings?embedded=1"
                            data-admin-workspace="bookings"
                        >
                            Manage Bookings &amp; Payments →
                        </a>

                    </article>

                <article class="dashboard-card">

                    <div class="card-icon">✉</div>

                    <h3>Email Monitoring</h3>

                    <p>
                        Review email delivery records,
                        successful messages and failed deliveries.
                    </p>

                    <a
                        href="/admin/emails?embedded=1"
                        data-admin-workspace="emails"
                    >
                        Monitor Emails →
                    </a>

                </article>

                    <article class="dashboard-card">

                        <div class="card-icon">♙</div>

                        <h3>Customer Accounts</h3>

                        <p>
                            View and manage customer accounts,
                            account access and customer registrations.
                        </p>

                        <a
                            href="/admin/users"
                            data-admin-workspace="users"
                        >
                            Manage Customers →
                        </a>

                    </article>

                    <article class="dashboard-card">

                        <div class="card-icon">☆</div>

                        <h3>Customer Reviews</h3>

                        <p>
                            Review and moderate customer feedback
                            about destinations.
                        </p>

                        <a
                            href="/admin/destination-reviews"
                            data-admin-workspace="reviews"
                        >
                            Manage Reviews →
                        </a>

                    </article>

                    <article class="dashboard-card">

                        <div class="card-icon">✧</div>

                        <h3>Tours &amp; Packages</h3>

                        <p>
                            Manage tour listings, itineraries,
                            prices and publication status.
                        </p>

                        <a
                            href="/admin/tours"
                            data-admin-workspace="tours"
                        >
                            Manage Tours →
                        </a>

                    </article>

                </div>

            </section>

            <!-- ADMINISTRATOR INFORMATION -->

            <section class="account-information">

                <div>
                    <span class="welcome-eyebrow">
                        ACCOUNT INFORMATION
                    </span>

                    <h2>Administrator profile</h2>

                    <p>
                        Signed in with the following account.
                    </p>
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

        <!-- =================================================
             ADMINISTRATION WORKSPACE
        ================================================== -->

        <section
            id="adminModuleWorkspace"
            aria-label="Administration workspace"
            hidden
        >

            <iframe
                id="adminModuleFrame"
                title="Administration module workspace"
                src="about:blank"
                loading="eager"
            ></iframe>

        </section>

        <footer class="admin-footer">
            <span>© <?= date('Y') ?> ETHIOPIA ÉLITE</span>
            <span>Administrator Control Center</span>
        </footer>

    </main>

</div>

<!-- =========================================================
     ADMIN WORKSPACE CONTROLLER
========================================================= -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    'use strict';

    const overview = document.getElementById(
        'adminDashboardOverview'
    );

    const workspace = document.getElementById(
        'adminModuleWorkspace'
    );

    const frame = document.getElementById(
        'adminModuleFrame'
    );

    const title = document.getElementById(
        'adminWorkspaceTitle'
    );

    const navigation = document.querySelector(
        '.admin-navigation'
    );

    if (!overview || !workspace || !frame || !title || !navigation) {
        return;
    }

    const dashboardLink = navigation.querySelector(
        '[data-admin-dashboard]'
    );

        const moduleTitles = {
            destinations: 'Destinations',
            experiences: 'Experiences',
            users: 'Users',
            reviews: 'Reviews',
            tours: 'Tours & Packages',
            bookings: 'Bookings & Payments',
            departures: 'Departure Management',
            services: 'Service Management',
            emails: 'Email Monitoring'
        };

    let currentWorkspace = '';

    /*
     * Update active sidebar navigation.
     */
    function setActiveNavigation(activeLink) {

        navigation.querySelectorAll('.nav-item').forEach(function (link) {
            link.classList.remove('active');
            link.removeAttribute('aria-current');
        });

        if (activeLink) {
            activeLink.classList.add('active');
            activeLink.setAttribute('aria-current', 'page');
        }
    }

    /*
     * Open a module inside the permanent dashboard workspace.
     */
    function openModuleWorkspace(url, moduleName, activeLink) {

        if (!url || !moduleTitles[moduleName]) {
            return;
        }

        const targetUrl = new URL(url, window.location.origin);

        if (targetUrl.origin !== window.location.origin) {
            window.location.href = targetUrl.href;
            return;
        }

        overview.hidden = true;
        workspace.hidden = false;
        workspace.classList.add('is-active');

        setActiveNavigation(activeLink);

        title.textContent = moduleTitles[moduleName];

        currentWorkspace = moduleName;

        if (frame.src !== targetUrl.href) {
            frame.src = targetUrl.href;
        }

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    /*
     * Return to dashboard overview.
     */
    function showDashboard() {

        workspace.classList.remove('is-active');
        workspace.hidden = true;

        overview.hidden = false;

        setActiveNavigation(dashboardLink);

        title.textContent = 'Dashboard';

        currentWorkspace = '';

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    /*
     * Dashboard navigation.
     */
    if (dashboardLink) {

        dashboardLink.addEventListener('click', function (event) {
            event.preventDefault();
            showDashboard();
        });

    }

    /*
     * Connect administration modules.
     */
    navigation.querySelectorAll('[data-admin-workspace]').forEach(
        function (link) {

            link.addEventListener('click', function (event) {

                event.preventDefault();

                const moduleName = link.dataset.adminWorkspace;

                openModuleWorkspace(
                    link.href,
                    moduleName,
                    link
                );

            });

        }
    );

    /*
     * Connect dashboard cards and links.
     */
    overview.querySelectorAll('[data-admin-workspace]').forEach(
        function (link) {

            link.addEventListener('click', function (event) {

                event.preventDefault();

                const moduleName = link.dataset.adminWorkspace;

                const activeLink = navigation.querySelector(
                    '[data-admin-workspace="' + moduleName + '"]'
                );

                openModuleWorkspace(
                    link.href,
                    moduleName,
                    activeLink
                );

            });

        }
    );

    /*
     * Prepare loaded modules inside the iframe.
     */
    frame.addEventListener('load', function () {

        try {

            const frameDocument = frame.contentDocument;

            if (!frameDocument || !frameDocument.head) {
                return;
            }

            let style = frameDocument.getElementById(
                'admin-workspace-frame-style'
            );

            if (!style) {

                style = frameDocument.createElement('style');

                style.id = 'admin-workspace-frame-style';

                frameDocument.head.appendChild(style);

            }

            style.textContent = `

                html,
                body {
                    width: 100% !important;
                    min-height: 100% !important;
                    margin: 0 !important;
                    overflow-x: hidden !important;
                }

                .admin-sidebar {
                    display: none !important;
                }

                .admin-main {
                    width: 100% !important;
                    max-width: 100% !important;
                    min-width: 0 !important;
                    margin: 0 !important;
                    padding-left: 0 !important;
                    padding-right: 0 !important;
                    box-sizing: border-box !important;
                }

                .admin-dashboard {
                    display: block !important;
                    width: 100% !important;
                    min-height: 100% !important;
                }

                .admin-topbar,
                .admin-footer {
                    display: none !important;
                }

                .admin-main > main,
                .admin-main > section,
                .admin-main > .destination-management-content {
                    width: 100% !important;
                    max-width: 100% !important;
                    box-sizing: border-box !important;
                }

                img,
                video {
                    max-width: 100%;
                }

                body {
                    overflow-y: auto !important;
                }

            `;

            requestAnimationFrame(function () {

                const contentHeight = Math.max(
                    frameDocument.body.scrollHeight,
                    frameDocument.documentElement.scrollHeight,
                    850
                );

                frame.style.height = contentHeight + 'px';

            });

        } catch (error) {

            console.error(
                'Could not prepare the administration workspace:',
                error
            );

        }

    });

    /*
     * Recalculate workspace height on browser resize.
     */
    window.addEventListener('resize', function () {

        try {

            if (!currentWorkspace) {
                return;
            }

            const frameDocument = frame.contentDocument;

            if (!frameDocument) {
                return;
            }

            frame.style.height = Math.max(
                frameDocument.body.scrollHeight,
                frameDocument.documentElement.scrollHeight,
                850
            ) + 'px';

        } catch (error) {

            console.error('Workspace resize error:', error);

        }

    });

    /*
     * Start with the dashboard overview.
     */
    showDashboard();

});
</script>

</body>
</html>
