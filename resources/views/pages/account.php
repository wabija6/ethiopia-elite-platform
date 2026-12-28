<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — CUSTOMER ACCOUNT DASHBOARD
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$customerName = trim((string) ($currentUser['name'] ?? 'Customer'));
$customerEmail = (string) ($currentUser['email'] ?? '');
$firstName = explode(' ', $customerName)[0];

$accountCsrfToken = \App\Core\Csrf::token();

?>

<section class="customer-account-page">

    <div class="customer-account-container">

        <!-- ACCOUNT INTRODUCTION -->
        <header class="account-welcome">

            <div class="account-welcome-content">

                <span class="account-eyebrow">
                    YOUR PERSONAL SPACE
                </span>

                <h1>
                    Welcome back,
                    <span><?= $escape($firstName); ?></span>
                </h1>

                <p>
                    Your journey through Ethiopia begins here.
                    Explore extraordinary destinations and manage
                    your travel experiences from one place.
                </p>

            </div>

            <div class="account-welcome-decoration">
                <span>ETHIOPIA</span>
                <strong>ÉLITE</strong>
            </div>

        </header>


        <!-- ACCOUNT CONTENT -->
        <div class="account-dashboard-grid">

            <!-- SIDEBAR -->
            <?php
            $activeAccountPage = 'overview';

            require BASE_PATH . '/resources/views/components/customer-account-sidebar.php';
            ?>

            <!-- MAIN DASHBOARD -->
            <main class="account-main">

                <div class="account-section-heading">

                    <div>
                        <span class="account-eyebrow">
                            ACCOUNT OVERVIEW
                        </span>

                        <h2>Your Dashboard</h2>
                    </div>

                    <span class="account-status">
                        <span></span>
                        Account Active
                    </span>

                </div>


                <!-- WELCOME CARD -->
                <section class="account-feature-card">

                    <div class="account-feature-content">

                        <span class="account-feature-eyebrow">
                            THE LAND OF ORIGINS
                        </span>

                        <h2>
                            Discover the extraordinary
                            beauty of Ethiopia.
                        </h2>

                        <p>
                            From ancient historical treasures to
                            breathtaking landscapes, your next
                            unforgettable experience awaits.
                        </p>

                        <a href="/discover" class="account-primary-link">
                            EXPLORE DESTINATIONS
                            <span>→</span>
                        </a>

                    </div>

                </section>


                <!-- QUICK LINKS -->
                <section class="account-quick-section">

                    <div class="account-section-heading">

                        <div>
                            <span class="account-eyebrow">
                                START EXPLORING
                            </span>

                            <h2>Explore ETHIOPIA ÉLITE</h2>
                        </div>

                    </div>

                    <div class="account-quick-grid">

                        <a href="/discover" class="account-quick-card">

                            <span class="account-card-number">01</span>

                            <h3>Destinations</h3>

                            <p>
                                Discover Ethiopia's remarkable places
                                and hidden treasures.
                            </p>

                            <span class="account-card-arrow">↗</span>

                        </a>


                        <a href="/experiences" class="account-quick-card">

                            <span class="account-card-number">02</span>

                            <h3>Experiences</h3>

                            <p>
                                Explore culture, traditions and
                                extraordinary activities.
                            </p>

                            <span class="account-card-arrow">↗</span>

                        </a>


                        <a href="/plan-your-visit" class="account-quick-card">

                            <span class="account-card-number">03</span>

                            <h3>Plan Your Visit</h3>

                            <p>
                                Prepare for your next journey
                                through Ethiopia.
                            </p>

                            <span class="account-card-arrow">↗</span>

                        </a>


                        <a href="/account/reviews" class="account-quick-card">

                            <span class="account-card-number">04</span>

                            <h3>My Reviews</h3>

                            <p>
                                View your submitted destination reviews
                                and check their moderation status.
                            </p>

                            <span class="account-card-arrow">↗</span>

                        </a>

                    </div>

                </section>

            </main>

        </div>

    </div>

</section>
