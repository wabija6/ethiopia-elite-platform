<?php
declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * Premium Glass Navigation
 *
 * Shared public website header.
 */

$currentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

/**
 * Active navigation state.
 */
$isHome = $currentPath === '/';

$isDiscover = $currentPath === '/discover'
    || str_starts_with($currentPath, '/discover/');

$isExperiences = $currentPath === '/experiences'
    || str_starts_with($currentPath, '/experiences/');

$isAbout = $currentPath === '/about';
$isContact = $currentPath === '/contact';

/**
 * Destination data for the desktop Discover mega-menu.
 */
$destinations = $destinations ?? [];

$firstDestination = array_key_first($destinations);

$featuredDestination = $firstDestination !== null
    ? $destinations[$firstDestination]
    : null;

?>

<header
    class="site-header <?= in_array($currentPath, ['/account', '/account/bookings'], true) ? 'site-header-bookings' : '' ?>"
    id="site-header"
>
    <div class="header-inner">

        <!-- BRAND -->

        <a
            href="/"
            class="brand"
            aria-label="ETHIOPIA ÉLITE Home"
        >
            <span class="brand-symbol" aria-hidden="true">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 40 40"
                    fill="none"
                >
                    <circle
                        cx="20"
                        cy="20"
                        r="17"
                        stroke="currentColor"
                        stroke-width="1.5"
                    />

                    <circle
                        cx="20"
                        cy="20"
                        r="12"
                        stroke="currentColor"
                        stroke-width="1"
                        opacity=".65"
                    />

                    <path
                        d="M20 7.5L23.1 16.9L32.5 20L23.1 23.1L20 32.5L16.9 23.1L7.5 20L16.9 16.9L20 7.5Z"
                        stroke="currentColor"
                        stroke-width="1.4"
                        stroke-linejoin="round"
                    />

                    <circle
                        cx="20"
                        cy="20"
                        r="2.2"
                        fill="currentColor"
                    />
                </svg>
            </span>

            <span class="brand-name">
                ETHIOPIA <strong>ÉLITE</strong>
            </span>
        </a>


        <!-- MOBILE MENU BUTTON -->

        <button
            class="mobile-menu-toggle"
            id="mobile-menu-toggle"
            type="button"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="primary-navigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>


        <!-- MAIN NAVIGATION -->

        <nav
            class="primary-navigation"
            id="primary-navigation"
            aria-label="Main navigation"
        >

            <div class="navigation-glass">

                <!-- HOME -->

                <a
                    href="/"
                    class="nav-link <?= $isHome ? 'is-active' : '' ?>"
                    <?= $isHome ? 'aria-current="page"' : '' ?>
                >
                    Home
                </a>


                <!-- DISCOVER: MOBILE LINK -->

                <a
                    href="/discover"
                    class="nav-link discover-mobile-link <?= $isDiscover ? 'is-active' : '' ?>"
                    <?= $isDiscover ? 'aria-current="page"' : '' ?>
                >
                    Discover
                </a>


                <!-- DISCOVER: DESKTOP DROPDOWN -->

                <div
                    class="nav-item nav-item-discover discover-desktop-menu"
                    id="discover-navigation"
                >

                    <button
                        class="nav-link discover-trigger <?= $isDiscover ? 'is-active' : '' ?>"
                        type="button"
                        aria-expanded="false"
                        aria-controls="discover-mega-menu"
                    >
                        Discover
                    </button>


                    <!-- DESKTOP DISCOVER MEGA-MENU -->

                    <div
                        class="discover-mega-menu"
                        id="discover-mega-menu"
                        aria-label="Explore Ethiopian destinations"
                        aria-hidden="true"
                        inert
                    >

                        <div class="mega-menu-heading">

                            <div>
                                <span class="mega-eyebrow">
                                    EXPLORE ETHIOPIA
                                </span>

                                <h2>
                                    Discover extraordinary places
                                </h2>
                            </div>

                            <a
                                href="/discover"
                                class="mega-all-link"
                            >
                                View all destinations
                                <span aria-hidden="true">→</span>
                            </a>

                        </div>


                        <?php if ($featuredDestination !== null): ?>

                            <div class="mega-menu-content">

                                <!-- DESTINATION LIST -->

                                <div class="destination-list-panel">

                                    <span class="mega-section-label">
                                        DESTINATIONS
                                    </span>

                                    <div class="destination-list">

                                        <?php foreach ($destinations as $slug => $destination): ?>

                                            <?php

                                            $destinationImage = \App\Helpers\ImageUrl::resolve(
                                                (string) ($destination['image'] ?? ''),
                                                '/assets/images/hero-ethiopia.jpg'
                                            );

                                            $galleryImages = array_map(
                                                static fn ($image): string =>
                                                    \App\Helpers\ImageUrl::resolve((string) $image),
                                                $destination['gallery'] ?? []
                                            );

                                            $galleryJson = json_encode(
                                                array_slice($galleryImages, 0, 3),
                                                JSON_HEX_TAG |
                                                JSON_HEX_APOS |
                                                JSON_HEX_AMP |
                                                JSON_HEX_QUOT |
                                                JSON_THROW_ON_ERROR
                                            );

                                            $destinationName = (string) (
                                                $destination['name'] ?? 'Destination'
                                            );

                                            $destinationCategory = (string) (
                                                $destination['category'] ?? 'Ethiopia'
                                            );

                                            $destinationDescription = (string) (
                                                $destination['description'] ?? ''
                                            );

                                            ?>

                                            <button
                                                type="button"
                                                class="destination-option <?= $slug === $firstDestination ? 'is-selected' : '' ?>"
                                                data-destination="<?= $escape((string) $slug) ?>"
                                                data-name="<?= $escape($destinationName) ?>"
                                                data-category="<?= $escape($destinationCategory) ?>"
                                                data-description="<?= $escape($destinationDescription) ?>"
                                                data-image="<?= $escape($destinationImage) ?>"
                                                data-gallery="<?= $escape($galleryJson) ?>"
                                                aria-pressed="<?= $slug === $firstDestination ? 'true' : 'false' ?>"
                                            >

                                                <span class="destination-thumbnail">
                                                    <img
                                                        src="<?= $escape($destinationImage) ?>"
                                                        alt=""
                                                        loading="lazy"
                                                    >
                                                </span>

                                                <span class="destination-option-text">

                                                    <span class="destination-option-name">
                                                        <?= $escape($destinationName) ?>
                                                    </span>

                                                    <span class="destination-option-category">
                                                        <?= $escape($destinationCategory) ?>
                                                    </span>

                                                </span>

                                                <span
                                                    class="destination-option-arrow"
                                                    aria-hidden="true"
                                                >
                                                    →
                                                </span>

                                            </button>

                                        <?php endforeach; ?>

                                    </div>

                                </div>


                                <!-- DESTINATION PREVIEW -->

                                <section
                                    class="destination-preview"
                                    aria-live="polite"
                                    aria-atomic="true"
                                >

                                    <div class="preview-image-main">

                                        <img
                                            id="destination-preview-image"
                                            src="<?= $escape(
                                                \App\Helpers\ImageUrl::resolve(
                                                    (string) ($featuredDestination['image'] ?? ''),
                                                    '/assets/images/hero-ethiopia.jpg'
                                                )
                                            ) ?>"
                                            alt="<?= $escape(
                                                (string) ($featuredDestination['name'] ?? '')
                                            ) ?>"
                                        >

                                        <span class="preview-image-caption">
                                            DISCOVER ETHIOPIA
                                        </span>

                                    </div>


                                    <div class="preview-information">

                                        <span
                                            class="preview-category"
                                            id="destination-preview-category"
                                        >
                                            <?= $escape(
                                                (string) ($featuredDestination['category'] ?? '')
                                            ) ?>
                                        </span>

                                        <h3 id="destination-preview-name">
                                            <?= $escape(
                                                (string) ($featuredDestination['name'] ?? '')
                                            ) ?>
                                        </h3>

                                        <p id="destination-preview-description">
                                            <?= $escape(
                                                (string) ($featuredDestination['description'] ?? '')
                                            ) ?>
                                        </p>

                                        <a
                                            href="/discover/<?= rawurlencode((string) $firstDestination) ?>"
                                            class="preview-explore-link"
                                            id="destination-preview-link"
                                        >
                                            EXPLORE DESTINATION

                                            <span aria-hidden="true">
                                                →
                                            </span>
                                        </a>

                                    </div>


                                    <!-- PREVIEW GALLERY -->

                                    <div
                                        class="preview-gallery"
                                        id="destination-preview-gallery"
                                    >

                                        <?php foreach (
                                            array_slice(
                                                $featuredDestination['gallery'] ?? [],
                                                0,
                                                3
                                            ) as $image
                                        ): ?>

                                            <img
                                                src="<?= $escape(
                                                    \App\Helpers\ImageUrl::resolve((string) $image)
                                                ) ?>"
                                                alt=""
                                                loading="lazy"
                                            >

                                        <?php endforeach; ?>

                                    </div>

                                </section>

                            </div>

                        <?php else: ?>

                            <div class="mega-menu-empty">
                                <p>
                                    Explore the destinations of Ethiopia.
                                </p>

                                <a href="/discover">
                                    View destinations →
                                </a>
                            </div>

                        <?php endif; ?>


                        <!-- MEGA-MENU FOOTER -->

                        <div class="mega-menu-footer">

                            <a href="/plan-your-visit">
                                Plan Your Visit
                                <span aria-hidden="true">→</span>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- EXPERIENCES -->

                <a
                    href="/experiences"
                    class="nav-link <?= $isExperiences ? 'is-active' : '' ?>"
                    <?= $isExperiences ? 'aria-current="page"' : '' ?>
                >
                    Experiences
                </a>


                <!-- ABOUT -->

                <a
                    href="/about"
                    class="nav-link <?= $isAbout ? 'is-active' : '' ?>"
                    <?= $isAbout ? 'aria-current="page"' : '' ?>
                >
                    About
                </a>


                <!-- CONTACT -->

                <a
                    href="/contact"
                    class="nav-link <?= $isContact ? 'is-active' : '' ?>"
                    <?= $isContact ? 'aria-current="page"' : '' ?>
                >
                    Contact
                </a>

            </div>


            <!-- MOBILE ACCOUNT AND QUICK ACTION LINKS -->

            <div class="mobile-navigation-actions">

                <a href="/search">
                    <img
                        src="/assets/images/icons/search.svg"
                        alt=""
                        class="header-action-icon"
                    >
                    <span>Search</span>
                </a>

                <a href="/login">
                    <img
                        src="/assets/images/icons/circle-user%20(1).svg"
                        alt=""
                        class="header-action-icon"
                    >
                    <span>Login</span>
                </a>

                <a href="/register">
                    <img
                        src="/assets/images/icons/user-round.svg"
                        alt=""
                        class="header-action-icon"
                    >
                    <span>Register</span>
                </a>

                <a href="/account">
                    <img
                        src="/assets/images/icons/circle-user%20(1).svg"
                        alt=""
                        class="header-action-icon"
                    >
                    <span>My Account</span>
                </a>

                <a href="/plan-your-visit">
                    <img
                        src="/assets/images/icons/calendar-check.svg"
                        alt=""
                        class="header-action-icon"
                    >
                    <span>Plan Your Visit</span>
                </a>

            </div>


            <!-- DESKTOP AUTHENTICATION AND CUSTOMER ACCOUNT -->

            <div class="navigation-user-actions">

                <div class="navigation-auth">

                    <a href="/login" class="nav-auth-login">
                        LOGIN
                    </a>

                    <a href="/register" class="nav-auth-register">
                        REGISTER
                    </a>

                </div>

                <a href="/account" class="nav-account-button">
                    <span>MY ACCOUNT</span>
                </a>

            </div>


            <!-- DESKTOP RIGHT ACTIONS -->

            <div class="nav-actions">

                <a
                    href="/search"
                    class="nav-search-button"
                    aria-label="Search destinations and experiences"
                    title="Search"
                >
                    <img
                        src="/assets/images/icons/search.svg"
                        alt=""
                        class="nav-search-icon"
                    >
                </a>


                <a
                    href="/plan-your-visit"
                    class="nav-plan-button"
                >
                    <span class="nav-plan-label">
                        Plan Your Visit
                    </span>

                    <img
                        src="/assets/images/icons/calendar-check.svg"
                        alt=""
                        class="nav-plan-icon"
                    >
                </a>

            </div>

        </nav>

    </div>

</header>
