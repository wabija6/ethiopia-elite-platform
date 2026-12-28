<?php

declare(strict_types=1);

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$sidebarUser = $currentUser ?? [];
$sidebarName = trim((string) ($sidebarUser['name'] ?? 'Customer'));
$sidebarEmail = (string) ($sidebarUser['email'] ?? '');
$sidebarFirstName = explode(' ', $sidebarName)[0];

$activeAccountPage = $activeAccountPage ?? 'overview';
$sidebarCsrfToken = \App\Core\Csrf::token();

$sidebarLinks = [
    'overview' => [
        'url' => '/account',
        'label' => 'Overview',
    ],
    'reviews' => [
        'url' => '/account/reviews',
        'label' => 'My Reviews',
    ],
    'bookings' => [
        'url' => '/account/bookings',
        'label' => 'My Bookings',
    ],
    'discover' => [
        'url' => '/discover',
        'label' => 'Discover Ethiopia',
    ],
    'experiences' => [
        'url' => '/experiences',
        'label' => 'Experiences',
    ],
    'planning' => [
        'url' => '/plan-your-visit',
        'label' => 'Plan Your Visit',
    ],
];
?>

<aside class="account-sidebar">

    <div class="account-profile">

        <div class="account-avatar">
            <?= $escape(strtoupper(substr($sidebarFirstName, 0, 1))) ?>
        </div>

        <h2><?= $escape($sidebarName) ?></h2>

        <p><?= $escape($sidebarEmail) ?></p>

        <span class="account-member-label">
            CUSTOMER ACCOUNT
        </span>

    </div>

    <nav class="account-navigation"
         aria-label="Customer account navigation">

        <?php foreach ($sidebarLinks as $key => $link): ?>

            <a
                href="<?= $escape($link['url']) ?>"
                class="account-nav-link<?= $activeAccountPage === $key ? ' active' : '' ?>"
                <?= $activeAccountPage === $key ? 'aria-current="page"' : '' ?>
            >
                <?= $escape($link['label']) ?>
            </a>

        <?php endforeach; ?>

    </nav>

    <form
        action="/logout"
        method="POST"
        class="account-logout-form"
    >
        <input
            type="hidden"
            name="csrf_token"
            value="<?= $escape($sidebarCsrfToken) ?>"
        >

        <button type="submit" class="account-logout-button">
            <span>↗</span>
            Sign Out
        </button>
    </form>

</aside>
