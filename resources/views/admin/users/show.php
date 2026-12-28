<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Admin Customer Account Details
 */

$escape = static function (mixed $value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$account = is_array($user ?? null) ? $user : [];

$activity = is_array($activity ?? null)
    ? $activity
    : (is_array($activities ?? null) ? $activities : []);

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

if ($account === [] || ($account['role'] ?? '') !== 'customer') {
$backUrl = '/admin/users' . ($isEmbedded ? '?embedded=1' : '');

echo '<div style="padding:30px;font-family:Arial,sans-serif;">Customer information is unavailable. <a href="' . htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') . '">Return to customer management</a>.</div>';
    return;
}

$userId = (int) ($account['id'] ?? 0);
$name = (string) ($account['name'] ?? 'Unnamed customer');
$email = (string) ($account['email'] ?? '');
$status = (string) ($account['status'] ?? '');
$registeredAt = (string) ($account['created_at'] ?? '');
$lastLogin = (string) ($account['last_login_at'] ?? '');

$canChangeStatus = in_array(
    $status,
    ['active', 'suspended'],
    true
);

$statusClass = match (strtolower($status)) {
    'active' => 'is-active',
    'suspended' => 'is-suspended',
    'pending' => 'is-pending',
    default => 'is-neutral',
};

$formatDate = static function (string $value): string {
    if ($value === '') {
        return '—';
    }

    $timestamp = strtotime($value);

    return $timestamp === false
        ? '—'
        : date('M j, Y · g:i A', $timestamp);
};
?>

<style>
.ee-user-detail {
    --forest: #173d32;
    --forest-dark: #102b24;
    --gold: #c6a15b;
    --cream: #f7f5ef;
    --ink: #252923;
    --muted: #777d76;
    padding: 28px;
    color: var(--ink);
    font-family: Inter, Montserrat, Arial, sans-serif;
}

.ee-user-detail * {
    box-sizing: border-box;
}

.ee-detail-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 24px;
}

.ee-detail-eyebrow {
    color: #a17e3e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin: 0 0 8px;
}

.ee-detail-top h1 {
    margin: 0 0 8px;
    color: var(--forest-dark);
    font-family: "Cormorant Garamond", Georgia, serif;
    font-size: clamp(30px, 4vw, 42px);
}

.ee-detail-top p {
    margin: 0;
    color: var(--muted);
    font-size: 13px;
}

.ee-detail-back {
    display: inline-flex;
    align-items: center;
    padding: 11px 15px;
    border: 1px solid #d9d5ca;
    border-radius: 9px;
    color: var(--forest);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

.ee-detail-back:hover {
    background: var(--cream);
}

.ee-detail-alert {
    padding: 13px 15px;
    border-radius: 9px;
    margin-bottom: 16px;
    font-size: 13px;
}

.ee-detail-alert.success {
    background: #edf6ef;
    color: #245b35;
    border: 1px solid #cfe5d3;
}

.ee-detail-alert.error {
    background: #fff0ed;
    color: #963d31;
    border: 1px solid #f0d0ca;
}

.ee-detail-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.3fr) minmax(280px, .7fr);
    gap: 18px;
    align-items: start;
}

.ee-detail-card {
    background: #fff;
    border: 1px solid #e9e6de;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 18px;
}

.ee-detail-card-head {
    padding: 17px 20px;
    border-bottom: 1px solid #eeeae2;
}

.ee-detail-card-head h2 {
    margin: 0;
    color: var(--forest-dark);
    font-size: 16px;
}

.ee-detail-card-body {
    padding: 20px;
}

.ee-detail-identity {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
}

.ee-detail-avatar {
    display: flex;
    width: 52px;
    height: 52px;
    flex: 0 0 52px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--forest);
    color: #f4e8cd;
    font-family: Georgia, serif;
    font-size: 22px;
}

.ee-detail-identity h3 {
    margin: 0 0 5px;
    color: var(--forest-dark);
    font-size: 17px;
}

.ee-detail-identity p {
    margin: 0;
    color: var(--muted);
    font-size: 12px;
}

.ee-detail-badge {
    display: inline-flex;
    padding: 5px 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    text-transform: capitalize;
}

.ee-detail-badge.is-active {
    background: #eaf4ec;
    color: #28623a;
}

.ee-detail-badge.is-suspended {
    background: #fcebea;
    color: #9a3d35;
}

.ee-detail-badge.is-pending {
    background: #fff5df;
    color: #91691e;
}

.ee-detail-badge.is-neutral {
    background: #efefec;
    color: #646860;
}

.ee-detail-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 22px;
}

.ee-detail-field span {
    display: block;
    color: var(--muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.ee-detail-field strong {
    display: block;
    color: var(--ink);
    font-size: 13px;
    font-weight: 650;
    overflow-wrap: anywhere;
}

.ee-detail-form label {
    display: block;
    color: var(--ink);
    font-size: 12px;
    font-weight: 750;
    margin: 14px 0 7px;
}

.ee-detail-form select,
.ee-detail-form textarea {
    width: 100%;
    border: 1px solid #dedbd2;
    border-radius: 8px;
    padding: 11px 12px;
    background: #fff;
    color: var(--ink);
    font: inherit;
    font-size: 13px;
}

.ee-detail-form select:focus,
.ee-detail-form textarea:focus {
    outline: 2px solid rgba(198, 161, 91, .3);
    border-color: var(--gold);
}

.ee-detail-form textarea {
    min-height: 95px;
    resize: vertical;
}

.ee-detail-submit {
    width: 100%;
    min-height: 43px;
    margin-top: 14px;
    border: 0;
    border-radius: 8px;
    background: var(--forest);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
}

.ee-detail-submit:hover {
    background: var(--forest-dark);
}

.ee-detail-warning {
    padding: 13px;
    border-radius: 8px;
    background: #fff7e7;
    color: #80601f;
    font-size: 12px;
    line-height: 1.6;
}

.ee-detail-history {
    display: grid;
    gap: 0;
}

.ee-detail-history-item {
    position: relative;
    padding: 0 0 18px 18px;
    border-left: 2px solid #e8e2d5;
    margin-left: 5px;
}

.ee-detail-history-item:last-child {
    border-left-color: transparent;
    padding-bottom: 0;
}

.ee-detail-history-item::before {
    content: "";
    position: absolute;
    left: -6px;
    top: 2px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--gold);
}

.ee-detail-history-item strong {
    display: block;
    color: var(--forest-dark);
    font-size: 12px;
    margin-bottom: 5px;
}

.ee-detail-history-item p {
    margin: 0 0 5px;
    color: #62675f;
    font-size: 12px;
    line-height: 1.5;
}

.ee-detail-history-item time {
    color: var(--muted);
    font-size: 10px;
}

.ee-detail-empty {
    color: var(--muted);
    font-size: 12px;
    padding: 8px 0;
}

@media (max-width: 850px) {
    .ee-detail-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .ee-user-detail {
        padding: 18px 12px;
    }

    .ee-detail-top {
        flex-direction: column;
    }

    .ee-detail-fields {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="ee-user-detail">
    <header class="ee-detail-top">
        <div>
            <p class="ee-detail-eyebrow">
                ETHIOPIA ÉLITE · Customer record
            </p>

            <h1>Customer Details</h1>

            <p>
                Review customer information, access status,
                and administrative history.
            </p>
        </div>

        <?php if (!$isEmbedded): ?>
            <a
                class="ee-detail-back"
                href="/admin/users"
            >
                ← Back to customers
            </a>
        <?php endif; ?>
    </header>

    <?php if ($successMessage !== ''): ?>
        <div class="ee-detail-alert success">
            <?= $escape($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage !== ''): ?>
        <div class="ee-detail-alert error">
            <?= $escape($errorMessage) ?>
        </div>
    <?php endif; ?>

    <div class="ee-detail-grid">
        <main>
            <section class="ee-detail-card">
                <div class="ee-detail-card-head">
                    <h2>Customer information</h2>
                </div>

                <div class="ee-detail-card-body">
                    <div class="ee-detail-identity">
                        <div class="ee-detail-avatar">
                            <?= $escape(strtoupper(substr($name, 0, 1))) ?>
                        </div>

                        <div>
                            <h3><?= $escape($name) ?></h3>
                            <p><?= $escape($email) ?></p>
                        </div>
                    </div>

                    <div class="ee-detail-fields">
                        <div class="ee-detail-field">
                            <span>Account ID</span>
                            <strong>#<?= $userId ?></strong>
                        </div>

                        <div class="ee-detail-field">
                            <span>Account type</span>
                            <strong>Customer</strong>
                        </div>

                        <div class="ee-detail-field">
                            <span>Account status</span>
                            <strong>
                                <span class="ee-detail-badge <?= $escape($statusClass) ?>">
                                    <?= $escape($status ?: 'Unknown') ?>
                                </span>
                            </strong>
                        </div>

                        <div class="ee-detail-field">
                            <span>Registered</span>
                            <strong>
                                <?= $escape($formatDate($registeredAt)) ?>
                            </strong>
                        </div>

                        <div class="ee-detail-field">
                            <span>Last login</span>
                            <strong>
                                <?= $escape($formatDate($lastLogin)) ?>
                            </strong>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <aside>
            <section class="ee-detail-card">
                <div class="ee-detail-card-head">
                    <h2>Account access</h2>
                </div>

                <div class="ee-detail-card-body">
                    <?php if ($canChangeStatus): ?>
                        <p class="ee-detail-empty">
                            Change customer access. Every change is recorded
                            in the administrative activity history.
                        </p>

                        <form
                            class="ee-detail-form"
                            method="post"
                            action="/admin/users/status"
                        >
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= $escape($csrfToken) ?>"
                            >
                            <?php if ($isEmbedded): ?>
                                <input
                                    type="hidden"
                                    name="embedded"
                                    value="1"
                                >
                            <?php endif; ?>

                            <input
                                type="hidden"
                                name="user_id"
                                value="<?= $userId ?>"
                            >

                            <label for="account-status">
                                New account status
                            </label>

                            <select
                                id="account-status"
                                name="status"
                                required
                            >
                                <option
                                    value="active"
                                    <?= $status === 'active' ? 'selected' : '' ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="suspended"
                                    <?= $status === 'suspended' ? 'selected' : '' ?>
                                >
                                    Suspended
                                </option>
                            </select>

                            <label for="account-notes">
                                Administrative note
                            </label>

                            <textarea
                                id="account-notes"
                                name="notes"
                                maxlength="500"
                                placeholder="Explain why this account status is changing..."
                            ></textarea>

                            <button
                                class="ee-detail-submit"
                                type="submit"
                            >
                                Save account status
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="ee-detail-warning">
                            This customer account currently has a
                            <?= $escape($status ?: 'unknown') ?> status.
                            Only active or suspended accounts can be
                            changed through this screen.
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="ee-detail-card">
                <div class="ee-detail-card-head">
                    <h2>Administrative activity</h2>
                </div>

                <div class="ee-detail-card-body">
                    <?php if ($activity === []): ?>
                        <p class="ee-detail-empty">
                            No account status changes have been recorded yet.
                        </p>
                    <?php else: ?>
                        <div class="ee-detail-history">
                            <?php foreach ($activity as $entry): ?>
                                <?php
                                $activityType = (string) (
                                    $entry['activity_type'] ?? 'account_updated'
                                );

                                $previousStatus = (string) (
                                    $entry['previous_status'] ?? ''
                                );

                                $newStatus = (string) (
                                    $entry['new_status'] ?? ''
                                );

                                $administratorName = (string) (
                                    $entry['administrator_name'] ??
                                    $entry['administrator'] ??
                                    'Administrator'
                                );

                                $activityNotes = (string) (
                                    $entry['notes'] ?? ''
                                );

                                $activityDate = (string) (
                                    $entry['created_at'] ?? ''
                                );
                                ?>

                                <div class="ee-detail-history-item">
                                    <strong>
                                        <?= $escape(
                                            ucwords(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $activityType
                                                )
                                            )
                                        ) ?>
                                    </strong>

                                    <p>
                                        <?= $escape(
                                            $previousStatus !== ''
                                                ? ucfirst($previousStatus)
                                                : '—'
                                        ) ?>

                                        →

                                        <?= $escape(
                                            $newStatus !== ''
                                                ? ucfirst($newStatus)
                                                : '—'
                                        ) ?>
                                    </p>

                                    <?php if ($activityNotes !== ''): ?>
                                        <p><?= $escape($activityNotes) ?></p>
                                    <?php endif; ?>

                                    <p>
                                        By <?= $escape($administratorName) ?>
                                    </p>

                                    <time>
                                        <?= $escape($formatDate($activityDate)) ?>
                                    </time>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </aside>
    </div>
</div>
