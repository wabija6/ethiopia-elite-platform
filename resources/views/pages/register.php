<?php

declare(strict_types=1);

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$registerError = isset($registerError) && is_string($registerError)
    ? $registerError
    : null;

$oldName = isset($oldName) && is_string($oldName)
    ? $oldName
    : '';

$oldEmail = isset($oldEmail) && is_string($oldEmail)
    ? $oldEmail
    : '';

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

?>

<section class="auth-page">

    <div class="auth-container">

        <div class="auth-introduction">

            <span class="auth-eyebrow">
                BEGIN YOUR JOURNEY
            </span>

            <h1>Discover Ethiopia. Create unforgettable memories.</h1>

            <p>
                Join ETHIOPIA ÉLITE and unlock a world of extraordinary
                destinations, inspiring experiences and memorable
                journeys across Ethiopia.
            </p>

            <div class="auth-benefits">

                <div class="auth-benefit">
                    <span aria-hidden="true">✦</span>
                    <span>Save your favorite destinations</span>
                </div>

                <div class="auth-benefit">
                    <span aria-hidden="true">✦</span>
                    <span>Manage your travel experiences</span>
                </div>

                <div class="auth-benefit">
                    <span aria-hidden="true">✦</span>
                    <span>Keep track of your travel inquiries</span>
                </div>

            </div>

        </div>

        <div class="auth-card">

            <div class="auth-card-heading">

                <span class="auth-card-eyebrow">
                    ETHIOPIA ÉLITE
                </span>

                <h2>Create your account</h2>

                <p>
                    Join us and start exploring extraordinary Ethiopia.
                </p>

            </div>

            <?php if ($registerError !== null): ?>

                <div class="auth-error" role="alert">
                    <?= $escape($registerError) ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="/register">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >

                <div class="auth-form-group">

                    <label for="name">
                        Full name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= $escape($oldName) ?>"
                        placeholder="Enter your full name"
                        autocomplete="name"
                        maxlength="180"
                        required
                    >

                </div>

                <div class="auth-form-group">

                    <label for="email">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= $escape($oldEmail) ?>"
                        placeholder="Enter your email address"
                        autocomplete="email"
                        maxlength="255"
                        required
                    >

                </div>

                <div class="auth-form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="4096"
                        required
                    >

                    <small>
                        Use at least 8 characters.
                    </small>

                </div>

                <div class="auth-form-group">

                    <label for="password_confirmation">
                        Confirm password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Enter your password again"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="4096"
                        required
                    >

                </div>

                <button type="submit" class="auth-submit-button">
                    Create Account
                    <span aria-hidden="true">&rarr;</span>
                </button>

            </form>

            <div class="auth-divider">
                <span>ALREADY A MEMBER?</span>
            </div>

            <div class="auth-links">

                <p>
                    Already have an account?
                    <a href="/login">Sign in</a>
                </p>

                <p>
                    Have a tourism business?
                    <a href="/partner/register">Become a partner</a>
                </p>

            </div>

        </div>

    </div>

</section>
