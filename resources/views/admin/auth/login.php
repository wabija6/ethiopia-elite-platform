<?php

declare(strict_types=1);

$error = isset($error) && is_string($error) ? $error : null;
$oldEmail = isset($oldEmail) && is_string($oldEmail) ? $oldEmail : '';
$csrfToken = isset($csrfToken) && is_string($csrfToken) ? $csrfToken : '';

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Login | ETHIOPIA ÉLITE</title>

    <meta name="robots" content="noindex, nofollow">

    <link rel="stylesheet" href="/assets/css/admin-auth.css">
</head>
<body>

<div class="admin-login-page">

    <section class="login-brand-panel">
        <div class="brand-content">

            <a href="/" class="brand-logo">
                ETHIOPIA <span>ÉLITE</span>
            </a>

            <div class="brand-divider"></div>

            <p class="brand-eyebrow">ADMINISTRATION PORTAL</p>

            <h1>
                Discover Ethiopia.<br>
                Manage Excellence.
            </h1>

            <p class="brand-description">
                The central administration portal for managing
                destinations, experiences, bookings, partners,
                customers and the ETHIOPIA ÉLITE platform.
            </p>

            <div class="brand-footer">
                <span>ETHIOPIA ÉLITE</span>
                <span>•</span>
                <span>Administrator Access</span>
            </div>

        </div>
    </section>

    <main class="login-form-panel">

        <div class="login-container">

            <div class="mobile-brand">
                ETHIOPIA <span>ÉLITE</span>
            </div>

            <div class="login-heading">

                <span class="login-eyebrow">
                    SECURE ADMINISTRATION
                </span>

                <h2>Welcome back</h2>

                <p>
                    Sign in with your administrator credentials
                    to continue.
                </p>

            </div>

            <?php if ($error !== null && $error !== ''): ?>
                <div class="login-error" role="alert">
                    <span class="error-icon" aria-hidden="true">!</span>
                    <span><?= $escape($error) ?></span>
                </div>
            <?php endif; ?>

            <form
                action="/admin/login"
                method="POST"
                class="admin-login-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>"
                >

                <div class="form-group">

                    <label for="email">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= $escape($oldEmail) ?>"
                        placeholder="admin@example.com"
                        autocomplete="username"
                        maxlength="255"
                        required
                        autofocus
                    >

                </div>

                <div class="form-group">

                    <div class="password-label-row">
                        <label for="password">
                            Password
                        </label>
                    </div>

                    <div class="password-input-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="password-toggle"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            Show
                        </button>

                    </div>

                </div>

                <button type="submit" class="login-button">
                    <span>Sign in securely</span>
                    <span aria-hidden="true">→</span>
                </button>

            </form>

            <div class="login-security-note">
                <span aria-hidden="true">◆</span>
                Protected administrator access
            </div>

            <div class="login-bottom">
                <a href="/">← Return to ETHIOPIA ÉLITE</a>
                <p>© <?= date('Y') ?> ETHIOPIA ÉLITE. All rights reserved.</p>
            </div>

        </div>

    </main>

</div>

<script>
(function () {
    const password = document.getElementById('password');
    const toggle = document.getElementById('password-toggle');

    if (!password || !toggle) {
        return;
    }

    toggle.addEventListener('click', function () {
        const isPassword = password.type === 'password';

        password.type = isPassword ? 'text' : 'password';
        toggle.textContent = isPassword ? 'Hide' : 'Show';
        toggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
    });
})();
</script>

</body>
</html>