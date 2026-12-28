<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Shared Public Layout
 *
 * Variables:
 * $pageTitle
 * $pageDescription
 * $content
 * $pageStylesheet (optional)
 */

$pageTitle = $pageTitle ?? 'Discover Ethiopia';
$pageDescription = $pageDescription ?? 'Discover. Experience. Explore Ethiopia.';
$content = $content ?? '';
$pageStylesheet = $pageStylesheet ?? null;

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

$requestPath = parse_url(
    (string) ($_SERVER['REQUEST_URI'] ?? '/'),
    PHP_URL_PATH
);

$requestPath = is_string($requestPath) ? $requestPath : '/';

$isCustomerAccountPage = str_starts_with(
    $requestPath,
    '/account'
);

?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="<?= $escape($pageDescription) ?>"
    >

    <meta name="theme-color" content="#173D32">

    <title><?= $escape($pageTitle) ?> | ETHIOPIA ÉLITE</title>

    <!-- GLOBAL BRAND STYLES -->
    <link
        rel="stylesheet"
        href="/assets/css/public-theme.css"
    >

    <!-- SHARED WEBSITE COMPONENTS -->
    <link
        rel="stylesheet"
        href="/assets/css/navigation.css"
    >

    <link
        rel="stylesheet"
        href="/assets/css/footer.css"
    >

    <!-- SHARED CUSTOMER ACCOUNT STYLES -->
    <?php if ($isCustomerAccountPage): ?>
        <link
            rel="stylesheet"
            href="/assets/css/customer-account.css"
        >
    <?php endif; ?>

    <!-- INDIVIDUAL PAGE STYLES -->
    <?php if (is_string($pageStylesheet) && $pageStylesheet !== ''): ?>
        <link
            rel="stylesheet"
            href="<?= $escape($pageStylesheet) ?>"
        >

        <link
            rel="stylesheet"
            href="/assets/css/image-system.css"
        >
    <?php endif; ?>

</head>

<body>

    <!-- WEBSITE HEADER -->
    <?php
    require BASE_PATH . '/resources/views/components/header.php';
    ?>

    <!-- PAGE CONTENT -->
    <main id="main-content">
        <?= $content ?>
    </main>

    <!-- WEBSITE FOOTER -->
    <?php
    require BASE_PATH . '/resources/views/components/footer.php';
    ?>

    <!-- SHARED JAVASCRIPT -->
    <script
        src="/assets/js/navigation.js"
        defer
    ></script>

</body>
</html>
