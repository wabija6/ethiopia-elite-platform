<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Newsletter Unsubscribe Page
 */

$unsubscribeStatus = $unsubscribeStatus ?? 'invalid';
$unsubscribeToken = $unsubscribeToken ?? '';

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$pageTitle = 'Newsletter Unsubscribe';
$pageDescription = 'Manage your ETHIOPIA ÉLITE newsletter subscription.';

?>

<section class="newsletter-unsubscribe-page">

    <div class="newsletter-unsubscribe-card">

        <span class="newsletter-unsubscribe-eyebrow">
            ETHIOPIA ÉLITE JOURNAL
        </span>

        <?php if ($unsubscribeStatus === 'confirm'): ?>

            <h1>Unsubscribe from Our Newsletter</h1>

            <p>
                Are you sure you want to stop receiving travel inspiration,
                destination discoveries and updates from ETHIOPIA ÉLITE?
            </p>

            <form
                action="/newsletter/unsubscribe"
                method="POST"
                class="newsletter-unsubscribe-form"
            >

                <input
                    type="hidden"
                    name="token"
                    value="<?= $escape($unsubscribeToken) ?>"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($_SESSION['csrf_token'] ?? '') ?>"
                >

                <button type="submit">
                    Confirm Unsubscribe
                </button>

            </form>

            <a href="/" class="newsletter-unsubscribe-back">
                Keep Exploring Ethiopia
            </a>

        <?php elseif ($unsubscribeStatus === 'success'): ?>

            <h1>You Have Unsubscribed</h1>

            <p>
                Your email address has been successfully removed
                from the ETHIOPIA ÉLITE newsletter.
            </p>

            <a href="/" class="newsletter-unsubscribe-button">
                Return to Homepage
            </a>

        <?php elseif ($unsubscribeStatus === 'already_unsubscribed'): ?>

            <h1>Already Unsubscribed</h1>

            <p>
                This email address is already unsubscribed from
                the ETHIOPIA ÉLITE newsletter.
            </p>

            <a href="/" class="newsletter-unsubscribe-button">
                Return to Homepage
            </a>

        <?php else: ?>

            <h1>Unsubscribe Link Invalid</h1>

            <p>
                This unsubscribe link is invalid or unavailable.
                Please check the link or contact our support team.
            </p>

            <a href="/" class="newsletter-unsubscribe-button">
                Return to Homepage
            </a>

        <?php endif; ?>

    </div>

</section>
