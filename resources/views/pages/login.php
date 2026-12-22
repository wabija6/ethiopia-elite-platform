<?php

declare(strict_types=1);

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$loginError = isset($loginError) && is_string($loginError)
    ? $loginError
    : null;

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
                WELCOME BACK
            </span>

            <h1>Discover Ethiopia. Your journey continues.</h1>

            <p>
                Sign in to access your ETHIOPIA ÉLITE account,
                manage your travel experiences, and explore more
                of Ethiopia.
            </p>

            <div class="auth-benefits">

                <div class="auth-benefit">
                    <span aria-hidden="true">✦</span>
                    <span>Manage your travel experiences</span>
                </div>

                <div class="auth-benefit">
                    <span aria-hidden="true">✦</span>
                    <span>Save your favorite destinations</span>
                </div>

                <div class="auth-benefit">
                    <span aria-hidden="true">✦</span>
                    <span>Access your bookings and inquiries</span>
                </div>

            </div>

        </div>

        <div class="auth-card">

            <div class="auth-card-heading">

                <span class="auth-card-eyebrow">
                    ETHIOPIA ÉLITE
                </span>

                <h2>Sign in to your account</h2>

                <p>
                    Enter your email address and password to continue.
                </p>

            </div>

            <?php if ($loginError !== null): ?>

                <div class="auth-error" role="alert">
                    <?= $escape($loginError) ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="/login">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >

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
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        maxlength="4096"
                        required
                    >

                </div>

                <button type="submit" class="auth-submit-button">
                    Sign In
                    <span aria-hidden="true">&rarr;</span>
                </button>

            </form>

            <div class="auth-divider">
                <span>NEW TO ETHIOPIA ÉLITE?</span>
            </div>

            <div class="auth-links">

                <p>
                    Want to explore Ethiopia?
                    <a href="/discover">Discover destinations</a>
                </p>

                <p>
                    Have a tourism business?
                    <a href="/partner/register">Become a partner</a>
                </p>

            </div>

        </div>

    </div>

</section>
