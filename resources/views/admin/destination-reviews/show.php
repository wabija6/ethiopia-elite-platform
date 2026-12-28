<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * ADMIN — DESTINATION REVIEW DETAILS
 */

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$review = $review ?? [];
$csrfToken = $csrfToken ?? '';

$adminReviewMessage = $adminReviewMessage ?? null;
$adminReviewMessageType = $adminReviewMessageType ?? 'success';

$reviewId = (int) ($review['id'] ?? 0);

$rating = max(
    0,
    min(5, (int) ($review['rating'] ?? 0))
);

$status = (string) ($review['status'] ?? 'pending');

$createdAt = !empty($review['created_at'])
    ? date('d F Y, H:i', strtotime((string) $review['created_at']))
    : 'Not available';

$moderatedAt = !empty($review['moderated_at'])
    ? date('d F Y, H:i', strtotime((string) $review['moderated_at']))
    : 'Not moderated yet';

$isVerifiedVisit = !empty($review['is_verified_visit']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Review Details | ETHIOPIA ÉLITE Admin
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        :root {
            --elite-forest: #173d32;
            --elite-deep: #102c25;
            --elite-gold: #c6a15b;
            --elite-cream: #f7f5ef;
            --elite-white: #ffffff;
            --elite-text: #252923;
            --elite-muted: #858980;
            --elite-border: #e9e7df;
            --elite-green-soft: #e9f3ed;
            --elite-red-soft: #faecea;
            --elite-orange-soft: #fff4e4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--elite-cream);
            color: var(--elite-text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        textarea {
            font: inherit;
        }

        .review-detail-page {
            width: min(1100px, 100%);
            margin: 0 auto;
            padding: 38px 30px 70px;
        }

        .review-detail-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 45px;
        }

        .review-detail-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .review-detail-brand-mark {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: var(--elite-forest);
            color: var(--elite-gold);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .review-detail-brand-name {
            color: var(--elite-deep);
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .review-detail-brand-subtitle {
            display: block;
            margin-top: 3px;
            color: var(--elite-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .review-detail-back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 16px;
            border: 1px solid var(--elite-border);
            border-radius: 6px;
            background: var(--elite-white);
            color: var(--elite-forest);
            font-size: 11px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .review-detail-back:hover {
            border-color: var(--elite-gold);
            transform: translateY(-2px);
        }

        .review-detail-heading {
            margin-bottom: 27px;
        }

        .review-detail-eyebrow {
            margin-bottom: 10px;
            color: #a47c36;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .review-detail-heading h1 {
            margin: 0;
            color: var(--elite-deep);
            font-family: 'Playfair Display', serif;
            font-size: clamp(29px, 4vw, 40px);
            font-weight: 600;
        }

        .review-detail-heading p {
            margin: 10px 0 0;
            color: var(--elite-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .review-detail-alert {
            margin-bottom: 23px;
            padding: 15px 18px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
        }

        .review-detail-alert.success {
            background: var(--elite-green-soft);
            border-color: #cce3d3;
            color: #24613c;
        }

        .review-detail-alert.error {
            background: var(--elite-red-soft);
            border-color: #efd0ca;
            color: #a43b32;
        }

        .review-detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(280px, 0.85fr);
            gap: 22px;
            align-items: start;
        }

        .review-detail-card {
            overflow: hidden;
            border: 1px solid var(--elite-border);
            border-radius: 10px;
            background: var(--elite-white);
        }

        .review-detail-card-header {
            padding: 21px 24px;
            border-bottom: 1px solid var(--elite-border);
        }

        .review-detail-card-header h2 {
            margin: 0;
            color: var(--elite-deep);
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 600;
        }

        .review-detail-card-header p {
            margin: 6px 0 0;
            color: var(--elite-muted);
            font-size: 11px;
        }

        .review-detail-content {
            padding: 25px;
        }

        .review-detail-review-title {
            margin: 0 0 14px;
            color: var(--elite-deep);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .review-detail-rating {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .review-detail-stars {
            color: #c18c35;
            font-size: 23px;
            letter-spacing: 2px;
        }

        .review-detail-rating-number {
            color: var(--elite-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .review-detail-body {
            padding: 22px;
            border-left: 3px solid var(--elite-gold);
            border-radius: 4px;
            background: #faf9f5;
            color: #454c44;
            font-size: 13px;
            line-height: 2;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .review-detail-verification {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 21px;
            padding: 9px 12px;
            border-radius: 5px;
            background: <?= $isVerifiedVisit ? '#e9f3ed' : '#f3f2ee' ?>;
            color: <?= $isVerifiedVisit ? '#347b50' : '#858980' ?>;
            font-size: 10px;
            font-weight: 800;
        }

        .review-detail-meta {
            display: grid;
            gap: 0;
        }

        .review-detail-meta-row {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 15px 0;
            border-bottom: 1px solid #efeee9;
        }

        .review-detail-meta-row:first-child {
            padding-top: 0;
        }

        .review-detail-meta-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .review-detail-meta-label {
            color: var(--elite-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .review-detail-meta-value {
            color: var(--elite-deep);
            font-size: 12px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .review-detail-status {
            display: inline-block;
            width: fit-content;
            padding: 7px 11px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        .review-detail-status.pending {
            background: var(--elite-orange-soft);
            color: #a66b17;
        }

        .review-detail-status.approved {
            background: var(--elite-green-soft);
            color: #347b50;
        }

        .review-detail-status.rejected {
            background: var(--elite-red-soft);
            color: #b84d43;
        }

        .review-moderation-form {
            padding: 23px;
        }

        .review-moderation-description {
            margin: 0 0 19px;
            color: var(--elite-muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .review-moderation-label {
            display: block;
            margin-bottom: 9px;
            color: var(--elite-deep);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .review-moderation-textarea {
            width: 100%;
            min-height: 120px;
            resize: vertical;
            padding: 13px;
            border: 1px solid var(--elite-border);
            border-radius: 6px;
            outline: none;
            background: #fff;
            color: var(--elite-text);
            font-size: 12px;
            line-height: 1.7;
        }

        .review-moderation-textarea:focus {
            border-color: var(--elite-gold);
        }

        .review-moderation-hint {
            margin-top: 8px;
            color: var(--elite-muted);
            font-size: 10px;
        }

        .review-moderation-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 19px;
        }

        .review-moderation-button {
            min-height: 43px;
            padding: 10px;
            border: 0;
            border-radius: 5px;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .review-moderation-button.approve {
            background: #347b50;
        }

        .review-moderation-button.reject {
            background: #b84d43;
        }

        .review-moderation-button:hover {
            filter: brightness(0.9);
            transform: translateY(-1px);
        }

        .review-moderation-button:focus-visible {
            outline: 3px solid var(--elite-gold);
            outline-offset: 3px;
        }

        .review-moderation-note {
            margin-top: 15px;
            padding: 12px;
            border-radius: 5px;
            background: #f8f7f2;
            color: var(--elite-muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .review-detail-moderation-history {
            margin-top: 22px;
        }

        .review-detail-moderation-history .review-detail-content {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .review-detail-footer {
            margin-top: 30px;
            color: #999b93;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 800px) {
            .review-detail-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 560px) {
            .review-detail-page {
                padding: 23px 14px 45px;
            }

            .review-detail-topbar {
                margin-bottom: 32px;
            }

            .review-detail-brand-name {
                font-size: 14px;
            }

            .review-detail-back {
                padding: 9px 10px;
                font-size: 10px;
            }

            .review-detail-content,
            .review-moderation-form {
                padding: 19px;
            }

            .review-detail-card-header {
                padding: 18px 19px;
            }

            .review-detail-review-title {
                font-size: 21px;
            }

            .review-moderation-actions {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<main class="review-detail-page">

    <header class="review-detail-topbar">

        <div class="review-detail-brand">

            <div class="review-detail-brand-mark">
                É
            </div>

            <div>

                <div class="review-detail-brand-name">
                    ETHIOPIA ÉLITE
                </div>

                <span class="review-detail-brand-subtitle">
                    Administration
                </span>

            </div>

        </div>

        <a
            href="/admin/destination-reviews"
            class="review-detail-back"
        >
            <span aria-hidden="true">←</span>
            All Reviews
        </a>

    </header>

    <section class="review-detail-heading">

        <div class="review-detail-eyebrow">
            CUSTOMER FEEDBACK MODERATION
        </div>

        <h1>Review Details</h1>

        <p>
            Read the customer's experience and make a moderation decision.
        </p>

    </section>

    <?php if (!empty($adminReviewMessage)): ?>

        <div class="review-detail-alert <?= $adminReviewMessageType === 'error' ? 'error' : 'success' ?>">

            <?= $escape($adminReviewMessage) ?>

        </div>

    <?php endif; ?>

    <div class="review-detail-layout">

        <div>

            <section class="review-detail-card">

                <div class="review-detail-card-header">

                    <h2>Customer Review</h2>

                    <p>
                        Review #<?= $reviewId ?>
                    </p>

                </div>

                <div class="review-detail-content">

                    <h2 class="review-detail-review-title">
                        <?= $escape($review['title'] ?? 'Untitled review') ?>
                    </h2>

                    <div class="review-detail-rating">

                        <span class="review-detail-stars">
                            <?= str_repeat('★', $rating) ?><?= str_repeat('☆', 5 - $rating) ?>
                        </span>

                        <span class="review-detail-rating-number">
                            <?= $rating ?> out of 5
                        </span>

                    </div>

                    <div class="review-detail-body"><?= $escape($review['review'] ?? '') ?></div>

                    <div class="review-detail-verification">

                        <?php if ($isVerifiedVisit): ?>

                            <span aria-hidden="true">✓</span>
                            Verified visit

                        <?php else: ?>

                            <span aria-hidden="true">○</span>
                            Visit not verified

                        <?php endif; ?>

                    </div>

                </div>

            </section>

            <section class="review-detail-card review-detail-moderation-history">

                <div class="review-detail-card-header">

                    <h2>Moderation History</h2>

                    <p>
                        Administrator decision information.
                    </p>

                </div>

                <div class="review-detail-content">

                    <div class="review-detail-meta">

                        <div class="review-detail-meta-row">

                            <span class="review-detail-meta-label">
                                Moderated By
                            </span>

                            <span class="review-detail-meta-value">
                                <?= $escape($review['moderator_name'] ?? 'Not yet moderated') ?>
                            </span>

                        </div>

                        <div class="review-detail-meta-row">

                            <span class="review-detail-meta-label">
                                Moderation Date
                            </span>

                            <span class="review-detail-meta-value">
                                <?= $escape($moderatedAt) ?>
                            </span>

                        </div>

                        <div class="review-detail-meta-row">

                            <span class="review-detail-meta-label">
                                Administrator Notes
                            </span>

                            <span class="review-detail-meta-value">
                                <?= $escape($review['moderation_notes'] ?? 'No moderation notes.') ?>
                            </span>

                        </div>

                    </div>

                </div>

            </section>

        </div>

        <aside>

            <section class="review-detail-card">

                <div class="review-detail-card-header">

                    <h2>Review Information</h2>

                    <p>
                        Customer and destination details.
                    </p>

                </div>

                <div class="review-detail-content">

                    <div class="review-detail-meta">

                        <div class="review-detail-meta-row">

                            <span class="review-detail-meta-label">
                                Customer
                            </span>

                            <span class="review-detail-meta-value">
                                <?= $escape($review['reviewer_name'] ?? 'Unknown customer') ?>
                            </span>

                        </div>

                        <div class="review-detail-meta-row">

                            <span class="review-detail-meta-label">
                                Destination
                            </span>

                            <span class="review-detail-meta-value">
                                <?= $escape($review['destination_name'] ?? 'Unknown destination') ?>
                            </span>

                        </div>

                        <div class="review-detail-meta-row">

                            <span class="review-detail-meta-label">
                                Submitted
                            </span>

                            <span class="review-detail-meta-value">
                                <?= $escape($createdAt) ?>
                            </span>

                        </div>

                        <div class="review-detail-meta-row">

                            <span class="review-detail-meta-label">
                                Current Status
                            </span>

                            <span class="review-detail-status <?= $escape($status) ?>">
                                <?= $escape($status) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </section>

            <section
                class="review-detail-card"
                style="margin-top: 22px;"
            >

                <div class="review-detail-card-header">

                    <h2>Moderate Review</h2>

                    <p>
                        Administrator decision.
                    </p>

                </div>

                <form
                    method="POST"
                    action="/admin/destination-reviews/moderate"
                    class="review-moderation-form"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= $escape($csrfToken) ?>"
                    >

                    <input
                        type="hidden"
                        name="review_id"
                        value="<?= $reviewId ?>"
                    >

                    <p class="review-moderation-description">

                        Approving makes this review publicly visible and
                        includes its rating in the destination's average.
                        Rejecting keeps it out of public ratings.

                    </p>

                    <label
                        for="moderation-notes"
                        class="review-moderation-label"
                    >
                        Administrator Notes
                    </label>

                    <textarea
                        id="moderation-notes"
                        name="moderation_notes"
                        class="review-moderation-textarea"
                        maxlength="5000"
                        placeholder="Enter your moderation notes here..."
                    ><?= $escape($review['moderation_notes'] ?? '') ?></textarea>

                    <div class="review-moderation-hint">
                        Maximum 5,000 characters.
                    </div>

                    <div class="review-moderation-actions">

                        <button
                            type="submit"
                            name="status"
                            value="approved"
                            class="review-moderation-button approve"
                            onclick="return confirm('Are you sure you want to approve this review?');"
                        >
                            ✓ Approve Review
                        </button>

                        <button
                            type="submit"
                            name="status"
                            value="rejected"
                            class="review-moderation-button reject"
                            onclick="return confirm('Are you sure you want to reject this review?');"
                        >
                            ✕ Reject Review
                        </button>

                    </div>

                    <div class="review-moderation-note">

                        Your decision is recorded with your administrator
                        account and moderation timestamp. Only approved
                        reviews contribute to public destination ratings.

                    </div>

                </form>

            </section>

        </aside>

    </div>

    <footer class="review-detail-footer">
        ETHIOPIA ÉLITE · Destination Review Administration
    </footer>

</main>

</body>

</html>
