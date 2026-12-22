<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Main Footer Component
 */

/*
 * Generate a CSRF token for newsletter submissions.
 */
if (
    !isset($_SESSION['csrf_token']) ||
    !is_string($_SESSION['csrf_token'])
) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/*
 * Retrieve newsletter feedback.
 */
$newsletterMessage = $_SESSION['newsletter_message'] ?? null;

$newsletterMessageType =
    ($_SESSION['newsletter_message_type'] ?? 'success') === 'error'
        ? 'error'
        : 'success';

unset(
    $_SESSION['newsletter_message'],
    $_SESSION['newsletter_message_type']
);

/*
 * Escape output.
 */
$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

?>

<footer class="site-footer">

    <!-- NEWSLETTER -->
    <section class="footer-newsletter" id="newsletter">

        <div class="footer-newsletter-inner">

            <div class="footer-newsletter-content">

                <span class="footer-newsletter-eyebrow">
                    THE ETHIOPIA ÉLITE JOURNAL
                </span>

                <h2>
                    A little more Ethiopia, in your inbox.
                </h2>

                <p>
                    Discover remarkable destinations, cultural stories,
                    travel inspiration and experiences from across Ethiopia.
                </p>

            </div>

            <div class="footer-newsletter-form-wrapper">

                <form
                    action="/newsletter/subscribe"
                    method="POST"
                    class="footer-newsletter-form"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= $escape($_SESSION['csrf_token']) ?>"
                    >

                    <label
                        for="newsletter-email"
                        class="visually-hidden"
                    >
                        Your email address
                    </label>

                    <input
                        type="email"
                        id="newsletter-email"
                        name="email"
                        placeholder="Enter your email address"
                        maxlength="255"
                        autocomplete="email"
                        required
                    >

                    <button type="submit">
                        Subscribe
                    </button>

                </form>

                <p class="footer-newsletter-privacy">
                    By subscribing, you agree to receive email updates
                    from ETHIOPIA ÉLITE. You can unsubscribe at any time.
                </p>

                <?php if (
                    is_string($newsletterMessage) &&
                    $newsletterMessage !== ''
                ): ?>

                    <p
                        class="footer-newsletter-message is-<?= $newsletterMessageType ?>"
                        role="status"
                        aria-live="polite"
                    >
                        <?= $escape($newsletterMessage) ?>
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!-- MAIN FOOTER -->
    <div class="footer-inner">

        <!-- BRAND -->
        <div class="footer-main">

            <a
                href="/"
                class="footer-brand"
                aria-label="ETHIOPIA ÉLITE Home"
            >
                ETHIOPIA <span>ÉLITE</span>
            </a>

            <p class="footer-description">
                A gateway to Ethiopia's extraordinary destinations,
                remarkable heritage, vibrant cultures and unforgettable
                travel experiences.
            </p>

            <p class="footer-tagline">
                DISCOVER · EXPERIENCE · EXPLORE
            </p>

        </div>


        <!-- EXPLORE -->
        <div class="footer-navigation">

            <h3>EXPLORE</h3>

            <a href="/discover">Discover Ethiopia</a>

            <a href="/experiences">Experiences</a>

            <a href="/plan-your-visit">Plan Your Visit</a>

        </div>


        <!-- COMPANY -->
        <div class="footer-navigation">

            <h3>OUR COMPANY</h3>

            <a href="/about">About Us</a>

            <a href="/contact">Contact Us</a>

        </div>


        <!-- PARTNERS AND SUPPORT -->
        <div class="footer-navigation">

            <h3>PARTNERS</h3>

            <a href="/partner/register">Partner With Us</a>

            <a href="/contact">Travel Assistance</a>

        </div>

    </div>


    <!-- FOOTER BOTTOM -->
    <div class="footer-bottom">

        <p>
            &copy; <?= date('Y') ?> ETHIOPIA ÉLITE.
            All rights reserved.
        </p>

        <p>
            Made to celebrate Ethiopia.
        </p>

    </div>

</footer>
