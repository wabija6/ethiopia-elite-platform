<?php

declare(strict_types=1);

$emailSummary = isset($summary) && is_array($summary)
    ? $summary
    : [];

$recentEmailLogs = isset($emailLogs) && is_array($emailLogs)
    ? $emailLogs
    : [];

$total = (int) ($emailSummary['total'] ?? 0);
$sent = (int) ($emailSummary['sent'] ?? 0);
$failed = (int) ($emailSummary['failed'] ?? 0);
$pending = (int) ($emailSummary['pending'] ?? 0);

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$formatDate = static function ($value): string {
    if (!is_string($value) || trim($value) === '') {
        return '—';
    }

    try {
        return (new DateTimeImmutable($value))->format('d M Y, H:i');
    } catch (Throwable $exception) {
        return $value;
    }
};

$gmailSearchUrl = static function (array $email): string {
    $recipient = trim((string) ($email['recipient_email'] ?? ''));
    $subject = trim((string) ($email['subject'] ?? ''));

    $search = 'in:sent';

    if ($recipient !== '') {
        $search .= ' to:' . $recipient;
    }

    if ($subject !== '') {
        $subject = str_replace('"', '\"', $subject);
        $search .= ' subject:"' . $subject . '"';
    }

    return 'https://mail.google.com/mail/u/0/#search/'
        . rawurlencode($search);
};

$statusLabels = [
    'sent' => 'Sent',
    'failed' => 'Failed',
    'pending' => 'Pending',
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Email Monitoring | ETHIOPIA ÉLITE</title>

    <meta name="robots" content="noindex, nofollow">

    <link rel="stylesheet" href="/assets/css/admin-email-monitoring.css">

    <style>
        .email-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border-radius: 7px;
            background: #142d26;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s ease, transform .2s ease;
        }

        .email-action:hover {
            background: #23483c;
            transform: translateY(-1px);
        }

        .email-action.failed-action {
            background: #fff0ed;
            color: #b94b42;
            cursor: default;
        }

        .email-action.pending-action {
            background: #f5f0e5;
            color: #98752e;
            cursor: default;
        }

        .email-table th:last-child,
        .email-table td:last-child {
            min-width: 145px;
        }
    </style>
</head>

<body>

<main class="email-monitoring">

    <header class="email-page-header">
        <div>
            <span class="email-eyebrow">COMMUNICATION MANAGEMENT</span>
            <h1>Email Monitoring</h1>
            <p>
                Monitor outgoing email delivery, review failed messages
                and track the platform's email activity.
            </p>
        </div>

        <a class="email-refresh-button" href="/admin/emails?embedded=1">
            <span aria-hidden="true">↻</span>
            Refresh records
        </a>
    </header>

    <section class="email-statistics" aria-label="Email delivery statistics">

        <article class="email-stat-card">
            <span class="email-stat-label">Total emails</span>
            <strong><?= $total ?></strong>
            <span class="email-stat-note">All recorded delivery attempts</span>
        </article>

        <article class="email-stat-card sent">
            <span class="email-stat-label">Successfully sent</span>
            <strong><?= $sent ?></strong>
            <span class="email-stat-note">Recorded successful deliveries</span>
        </article>

        <article class="email-stat-card failed">
            <span class="email-stat-label">Failed emails</span>
            <strong><?= $failed ?></strong>
            <span class="email-stat-note">Messages requiring attention</span>
        </article>

        <article class="email-stat-card pending">
            <span class="email-stat-label">Pending emails</span>
            <strong><?= $pending ?></strong>
            <span class="email-stat-note">Awaiting a delivery result</span>
        </article>

    </section>

    <section class="email-records-section">

        <div class="email-records-heading">
            <div>
                <span class="email-eyebrow">DELIVERY HISTORY</span>
                <h2>Recent email activity</h2>
                <p>
                    Showing the latest
                    <?= count($recentEmailLogs) ?> recorded emails.
                </p>
            </div>

            <span class="email-record-count">
                <?= count($recentEmailLogs) ?> records
            </span>
        </div>

        <?php if ($recentEmailLogs === []): ?>

            <div class="email-empty-state">
                <span class="email-empty-icon">✉</span>
                <h3>No email activity yet</h3>
                <p>
                    Email delivery records will appear here when the
                    platform attempts to send an email.
                </p>
            </div>

        <?php else: ?>

            <div class="email-table-wrapper">

                <table class="email-table">

                    <thead>
                        <tr>
                            <th>Recipient</th>
                            <th>Subject</th>
                            <th>Email type</th>
                            <th>Provider</th>
                            <th>Status</th>
                            <th>Attempts</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($recentEmailLogs as $email): ?>

                            <?php
                            $status = strtolower(
                                (string) ($email['status'] ?? 'pending')
                            );

                            if (!isset($statusLabels[$status])) {
                                $status = 'pending';
                            }
                            ?>

                            <tr>

                                <td class="email-recipient">
                                    <?= $escape($email['recipient_email'] ?? '') ?>
                                </td>

                                <td class="email-subject">
                                    <?= $escape($email['subject'] ?? '') ?>

                                    <?php if (
                                        $status === 'failed' &&
                                        !empty($email['error_message'])
                                    ): ?>
                                        <span class="email-error">
                                            <?= $escape($email['error_message']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="email-type">
                                        <?= $escape($email['email_type'] ?? 'general') ?>
                                    </span>
                                </td>

                                <td>
                                    <?= $escape($email['provider'] ?? '—') ?>
                                </td>

                                <td>
                                    <span class="email-status <?= $escape($status) ?>">
                                        <?= $escape($statusLabels[$status]) ?>
                                    </span>
                                </td>

                                <td class="email-attempts">
                                    <?= (int) ($email['attempts'] ?? 0) ?>
                                </td>

                                <td class="email-date">
                                    <?= $escape(
                                        $formatDate($email['created_at'] ?? null)
                                    ) ?>
                                </td>

                                <td>
                                    <?php if ($status === 'sent'): ?>

                                        <a
                                            class="email-action"
                                            href="<?= $escape($gmailSearchUrl($email)) ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="Find this email in Gmail Sent"
                                        >
                                            <span aria-hidden="true">✉</span>
                                            Open in Gmail
                                        </a>

                                    <?php elseif ($status === 'failed'): ?>

                                        <span class="email-action failed-action">
                                            Delivery failed
                                        </span>

                                    <?php else: ?>

                                        <span class="email-action pending-action">
                                            Awaiting delivery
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

    <footer class="email-page-footer">
        <span>ETHIOPIA ÉLITE · EMAIL DELIVERY MONITOR</span>
        <span>Read-only monitoring</span>
    </footer>

</main>

</body>
</html>
