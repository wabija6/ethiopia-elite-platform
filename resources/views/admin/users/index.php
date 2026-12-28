<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Admin Customer Management
 */

$escape = static function (mixed $value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$userData = $users ?? null;
$accountData = $accounts ?? null;

$accounts = is_array($userData)
    ? $userData
    : (is_array($accountData) ? $accountData : []);

$counts = isset($counts) && is_array($counts)
    ? $counts
    : [];

$search = isset($search) && is_string($search) ? $search : '';
$status = isset($status) && is_string($status) ? $status : '';

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

    $isEmbedded = isset($isEmbedded) && $isEmbedded === true;

$successMessage = isset($successMessage) && is_string($successMessage)
    ? $successMessage
    : '';

$errorMessage = isset($errorMessage) && is_string($errorMessage)
    ? $errorMessage
    : '';

$countValue = static function (array $keys) use ($counts): int {
    foreach ($keys as $key) {
        if (isset($counts[$key]) && is_numeric($counts[$key])) {
            return (int) $counts[$key];
        }
    }

    return 0;
};

$statusClass = static function (string $value): string {
    return match (strtolower($value)) {
        'active' => 'is-active',
        'suspended' => 'is-suspended',
        'pending' => 'is-pending',
        default => 'is-neutral',
    };
};

$totalCustomers = $countValue(['total', 'customers']);
$totalActive = $countValue(['active']);
$totalPending = $countValue(['pending']);
$totalSuspended = $countValue(['suspended']);
?>

<style>
.ee-users-page {
    --ee-forest: #173d32;
    --ee-forest-dark: #102b24;
    --ee-gold: #c6a15b;
    --ee-cream: #f7f5ef;
    --ee-ink: #252923;
    --ee-muted: #777d76;
    color: var(--ee-ink);
    font-family: Inter, Montserrat, Arial, sans-serif;
    padding: 28px;
}

.ee-users-page * {
    box-sizing: border-box;
}

.ee-users-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 18px;
    margin-bottom: 25px;
}

.ee-users-eyebrow {
    color: #a17e3e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin: 0 0 8px;
}

.ee-users-header h1 {
    color: var(--ee-forest-dark);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: clamp(30px, 4vw, 42px);
    line-height: 1.05;
    margin: 0 0 8px;
}

.ee-users-subtitle {
    color: var(--ee-muted);
    margin: 0;
    font-size: 14px;
}

.ee-users-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border: 1px solid #d9d5ca;
    border-radius: 9px;
    padding: 11px 15px;
    color: var(--ee-forest);
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

.ee-users-back:hover {
    background: var(--ee-cream);
}

.ee-users-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 22px;
}

.ee-users-stat {
    background: #fff;
    border: 1px solid #e9e6de;
    border-radius: 13px;
    padding: 19px;
    min-width: 0;
}

.ee-users-stat span {
    display: block;
    color: var(--ee-muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .7px;
    text-transform: uppercase;
    margin-bottom: 9px;
}

.ee-users-stat strong {
    color: var(--ee-forest);
    font-family: Georgia, serif;
    font-size: 29px;
    font-weight: 600;
}

.ee-users-alert {
    padding: 13px 15px;
    border-radius: 9px;
    margin: 0 0 16px;
    font-size: 13px;
}

.ee-users-alert.success {
    background: #edf6ef;
    color: #245b35;
    border: 1px solid #cfe5d3;
}

.ee-users-alert.error {
    background: #fff0ed;
    color: #963d31;
    border: 1px solid #f0d0ca;
}

.ee-users-panel {
    background: #fff;
    border: 1px solid #e9e6de;
    border-radius: 14px;
    overflow: hidden;
}

.ee-users-panel-head {
    padding: 19px 20px;
    border-bottom: 1px solid #eeeae2;
}

.ee-users-panel-head h2 {
    margin: 0 0 5px;
    color: var(--ee-forest-dark);
    font-size: 17px;
}

.ee-users-panel-head p {
    margin: 0;
    color: var(--ee-muted);
    font-size: 12px;
}

.ee-users-filters {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) 190px auto auto;
    gap: 10px;
    padding: 16px 20px;
    background: #fbfaf7;
    border-bottom: 1px solid #eeeae2;
}

.ee-users-filters input,
.ee-users-filters select {
    width: 100%;
    min-height: 42px;
    border: 1px solid #dedbd2;
    border-radius: 8px;
    background: #fff;
    color: var(--ee-ink);
    padding: 0 12px;
    font: inherit;
    font-size: 13px;
}

.ee-users-filters input:focus,
.ee-users-filters select:focus {
    outline: 2px solid rgba(198, 161, 91, .3);
    border-color: var(--ee-gold);
}

.ee-users-button {
    min-height: 42px;
    border: 0;
    border-radius: 8px;
    padding: 0 18px;
    background: var(--ee-forest);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.ee-users-button:hover {
    background: var(--ee-forest-dark);
}

.ee-users-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 12px;
    color: var(--ee-muted);
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.ee-users-reset:hover {
    color: var(--ee-forest);
}

.ee-users-table-wrap {
    overflow-x: auto;
}

.ee-users-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.ee-users-table th {
    padding: 13px 17px;
    text-align: left;
    color: #777b73;
    background: #fff;
    border-bottom: 1px solid #eeeae2;
    font-size: 10px;
    letter-spacing: 1px;
    text-transform: uppercase;
    white-space: nowrap;
}

.ee-users-table td {
    padding: 15px 17px;
    border-bottom: 1px solid #f0eee8;
    vertical-align: middle;
    font-size: 13px;
}

.ee-users-table tr:last-child td {
    border-bottom: 0;
}

.ee-users-table tbody tr:hover {
    background: #fcfbf8;
}

.ee-users-person {
    font-weight: 750;
    color: var(--ee-forest-dark);
}

.ee-users-email {
    display: block;
    color: var(--ee-muted);
    font-size: 11px;
    margin-top: 4px;
}

.ee-users-muted {
    color: var(--ee-muted);
    font-size: 12px;
}

.ee-users-badge {
    display: inline-flex;
    align-items: center;
    border-radius: 30px;
    padding: 5px 9px;
    font-size: 10px;
    font-weight: 800;
    text-transform: capitalize;
    white-space: nowrap;
}

.ee-users-badge.is-active {
    background: #eaf4ec;
    color: #28623a;
}

.ee-users-badge.is-suspended {
    background: #fcebea;
    color: #9a3d35;
}

.ee-users-badge.is-pending {
    background: #fff5df;
    color: #91691e;
}

.ee-users-badge.is-neutral {
    background: #efefec;
    color: #646860;
}

.ee-users-view {
    color: #94733a;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
}

.ee-users-view:hover {
    color: var(--ee-forest);
    text-decoration: underline;
}

.ee-users-empty {
    padding: 42px 20px;
    text-align: center;
    color: var(--ee-muted);
    font-size: 13px;
}

.ee-users-empty strong {
    display: block;
    color: var(--ee-forest);
    margin-bottom: 7px;
    font-size: 16px;
}

@media (max-width: 900px) {
    .ee-users-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ee-users-filters {
        grid-template-columns: minmax(0, 1fr) minmax(150px, 190px);
    }
}

@media (max-width: 720px) {
    .ee-users-page {
        padding: 18px 12px;
    }

    .ee-users-header {
        flex-direction: column;
    }

    .ee-users-filters {
        grid-template-columns: 1fr;
        padding: 13px;
    }

    .ee-users-button {
        width: 100%;
    }

    .ee-users-reset {
        min-height: 35px;
    }
}
</style>

<div class="ee-users-page">
    <header class="ee-users-header">
        <div>
            <p class="ee-users-eyebrow">
                ETHIOPIA ÉLITE · Administration
            </p>

            <h1>Customer Management</h1>

            <p class="ee-users-subtitle">
                Manage customer accounts, monitor account activity,
                and control customer access.
            </p>
        </div>

        <?php if (!$isEmbedded): ?>
            <a class="ee-users-back" href="/admin">
                ← Admin dashboard
            </a>
        <?php endif; ?>
    </header>

    <?php if ($successMessage !== ''): ?>
        <div class="ee-users-alert success">
            <?= $escape($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage !== ''): ?>
        <div class="ee-users-alert error">
            <?= $escape($errorMessage) ?>
        </div>
    <?php endif; ?>

    <section class="ee-users-stats" aria-label="Customer statistics">
        <div class="ee-users-stat">
            <span>Total customers</span>
            <strong>
                <?= number_format(
                    $totalCustomers > 0
                        ? $totalCustomers
                        : count($accounts)
                ) ?>
            </strong>
        </div>

        <div class="ee-users-stat">
            <span>Active</span>
            <strong><?= number_format($totalActive) ?></strong>
        </div>

        <div class="ee-users-stat">
            <span>Pending</span>
            <strong><?= number_format($totalPending) ?></strong>
        </div>

        <div class="ee-users-stat">
            <span>Suspended</span>
            <strong><?= number_format($totalSuspended) ?></strong>
        </div>
    </section>

    <section class="ee-users-panel">
        <div class="ee-users-panel-head">
            <h2>Customer accounts</h2>
            <p>
                Search customer records and review individual account details.
                Administrator accounts are not displayed here.
            </p>
        </div>

        <form
            class="ee-users-filters"
            method="get"
            action="/admin/users"
        >
            <input
                type="search"
                name="search"
                value="<?= $escape($search) ?>"
                placeholder="Search customer name, email, or ID..."
                aria-label="Search customers"
            >

            <select name="status" aria-label="Filter by account status">
                <option value="">All statuses</option>
                <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>
                    Active
                </option>
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>
                    Pending
                </option>
                <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>
                    Suspended
                </option>
            </select>

            <button class="ee-users-button" type="submit">
                Apply filters
            </button>

            <a
                class="ee-users-reset"
                href="/admin/users<?= $isEmbedded ? '?embedded=1' : '' ?>"
            >
                Reset
            </a>
        </form>

                    <?php if ($isEmbedded): ?>
                <input type="hidden" name="embedded" value="1">
            <?php endif; ?>

        <?php if ($accounts === []): ?>
            <div class="ee-users-empty">
                <strong>No customers found</strong>
                Try changing your search or status filter.
            </div>
        <?php else: ?>
            <div class="ee-users-table-wrap">
                <table class="ee-users-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Account ID</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Last login</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($accounts as $account): ?>
                        <?php
                        $accountId = (int) ($account['id'] ?? 0);
                        $accountStatus = (string) ($account['status'] ?? '');
                        $accountName = (string) (
                            $account['name'] ??
                            $account['full_name'] ??
                            'Unnamed customer'
                        );
                        $accountEmail = (string) ($account['email'] ?? '');
                        $registeredAt = (string) ($account['created_at'] ?? '');
                        $lastLoginAt = (string) ($account['last_login_at'] ?? '');

                        $registeredTimestamp = $registeredAt !== ''
                            ? strtotime($registeredAt)
                            : false;

                        $loginTimestamp = $lastLoginAt !== ''
                            ? strtotime($lastLoginAt)
                            : false;
                        ?>

                        <tr>
                            <td>
                                <span class="ee-users-person">
                                    <?= $escape($accountName) ?>
                                </span>

                                <span class="ee-users-email">
                                    <?= $escape($accountEmail) ?>
                                </span>
                            </td>

                            <td class="ee-users-muted">
                                #<?= $accountId ?>
                            </td>

                            <td>
                                <span class="ee-users-badge <?= $escape($statusClass($accountStatus)) ?>">
                                    <?= $escape(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $accountStatus ?: 'unknown'
                                        )
                                    ) ?>
                                </span>
                            </td>

                            <td class="ee-users-muted">
                                <?= $registeredTimestamp !== false
                                    ? $escape(date('M j, Y', $registeredTimestamp))
                                    : '—' ?>
                            </td>

                            <td class="ee-users-muted">
                                <?= $loginTimestamp !== false
                                    ? $escape(date('M j, Y', $loginTimestamp))
                                    : 'Never' ?>
                            </td>

                            <td>
                                <?php if ($accountId > 0): ?>
                                    <a
                                        class="ee-users-view"
                                        href="/admin/users/show?id=<?= $accountId ?><?= $isEmbedded ? '&embedded=1' : '' ?>"
                                    >
                                        View account →
                                    </a>
                                <?php else: ?>
                                    <span class="ee-users-muted">
                                        Unavailable
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
