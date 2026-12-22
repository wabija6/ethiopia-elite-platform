<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Premium Main Navigation
 */

$currentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$firstDestination = array_key_first($destinations);

if ($firstDestination === null) {
    throw new RuntimeException('No destinations are configured.');
}

$featuredDestination = $destinations[$firstDestination];

?>

<header class="site-header" id="site-header">

    <div class="header-inner">

        <!-- BRAND -->
        <a href="/" class="brand" aria-label="ETHIOPIA ÉLITE Home">

            <span class="brand-name">
                ETHIOPIA <span>ÉLITE</span>
            </span>

            <span class="brand-tagline">
                DISCOVER · EXPERIENCE · EXPLORE
            </span>

        </a>

        <!-- MOBILE MENU -->
        <button
            class="mobile-menu-toggle"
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

            <!-- HOME -->
            <a
                href="/"
                class="nav-link <?= $currentPath === '/' ? 'is-active' : '' ?>"
                <?= $currentPath === '/' ? 'aria-current="page"' : '' ?>
            >
                Home
            </a>

            <!-- DISCOVER -->
            <div
                class="nav-item nav-item-discover"
                id="discover-navigation"
            >

                <button
                    class="nav-link discover-trigger <?= str_starts_with($currentPath, '/discover') ? 'is-active' : '' ?>"
                    type="button"
                    aria-expanded="false"
                    aria-controls="discover-mega-menu"
                >
                    Discover
                    <span class="nav-chevron" aria-hidden="true">⌄</span>
                </button>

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

                            <h2>Discover extraordinary places</h2>
                        </div>

                        <a href="/discover" class="mega-all-link">
                            View all destinations &rarr;
                        </a>

                    </div>

                    <div class="mega-menu-content">

                        <!-- DESTINATION LIST -->
                        <div class="destination-list-panel">

                            <span class="mega-section-label">
                                DESTINATIONS
                            </span>

                            <div class="destination-list">

                                <?php foreach ($destinations as $slug => $destination): ?>

                                    <?php
                                    $destinationImage = '/assets/images/' .
                                        rawurlencode($destination['image']);

                                    $galleryImages = array_map(
                                        static fn (string $image): string =>
                                            '/assets/images/' . rawurlencode($image),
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
                                    ?>

                                    <button
                                        type="button"
                                        class="destination-option <?= $slug === $firstDestination ? 'is-selected' : '' ?>"
                                        data-destination="<?= $escape($slug) ?>"
                                        data-name="<?= $escape($destination['name']) ?>"
                                        data-category="<?= $escape($destination['category']) ?>"
                                        data-description="<?= $escape($destination['description']) ?>"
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
                                                <?= $escape($destination['name']) ?>
                                            </span>

                                            <span class="destination-option-category">
                                                <?= $escape($destination['category']) ?>
                                            </span>

                                        </span>

                                        <span
                                            class="destination-option-arrow"
                                            aria-hidden="true"
                                        >
                                            &rarr;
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
                                    src="<?= $escape('/assets/images/' . rawurlencode($featuredDestination['image'])) ?>"
                                    alt="<?= $escape($featuredDestination['name']) ?>"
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
                                    <?= $escape($featuredDestination['category']) ?>
                                </span>

                                <h3 id="destination-preview-name">
                                    <?= $escape($featuredDestination['name']) ?>
                                </h3>

                                <p id="destination-preview-description">
                                    <?= $escape($featuredDestination['description']) ?>
                                </p>

                                <a
                                    href="/discover/<?= rawurlencode($firstDestination) ?>"
                                    class="preview-explore-link"
                                    id="destination-preview-link"
                                >
                                    EXPLORE DESTINATION
                                    <span aria-hidden="true">&rarr;</span>
                                </a>

                            </div>

                            <div
                                class="preview-gallery"
                                id="destination-preview-gallery"
                            >

                                <?php foreach (array_slice($featuredDestination['gallery'] ?? [], 0, 3) as $image): ?>

                                    <img
                                        src="<?= $escape('/assets/images/' . rawurlencode($image)) ?>"
                                        alt=""
                                        loading="lazy"
                                    >

                                <?php endforeach; ?>

                            </div>

                        </section>

                    </div>

                    <!-- MEGA MENU FOOTER -->
                    <div class="mega-menu-footer">

                        <a href="/plan-your-visit">
                            Plan Your Visit
                            <span>&rarr;</span>
                        </a>

                    </div>

                </div>

            </div>

            <!-- EXPERIENCES -->
            <a
                href="/experiences"
                class="nav-link <?= $currentPath === '/experiences' ? 'is-active' : '' ?>"
                <?= $currentPath === '/experiences' ? 'aria-current="page"' : '' ?>
            >
                Experiences
            </a>

            <!-- ABOUT -->
            <a
                href="/about"
                class="nav-link <?= $currentPath === '/about' ? 'is-active' : '' ?>"
                <?= $currentPath === '/about' ? 'aria-current="page"' : '' ?>
            >
                About
            </a>

            <!-- CONTACT -->
            <a
                href="/contact"
                class="nav-link <?= $currentPath === '/contact' ? 'is-active' : '' ?>"
                <?= $currentPath === '/contact' ? 'aria-current="page"' : '' ?>
            >
                Contact
            </a>

            <!-- NAVIGATION ACTIONS -->
            <div class="nav-actions">

                <a
                    href="/login"
                    class="nav-icon-link"
                    aria-label="My account"
                    title="My account"
                >
                    <span aria-hidden="true">♙</span>
                </a>

                <a
                    href="/plan-your-visit"
                    class="nav-plan-button"
                >
                    Plan a Trip
                    <span aria-hidden="true">&rarr;</span>
                </a>

            </div>

        </nav>

    </div>

</header>
