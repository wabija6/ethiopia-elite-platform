<?php

declare(strict_types=1);

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

if (!isset($application) || !is_array($application)) {
    $application = [];
}

if (!isset($documents) || !is_array($documents)) {
    $documents = [];
}

if (!isset($reviews) || !is_array($reviews)) {
    $reviews = [];
}

$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : '';

$statusLabels = [
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'under_review' => 'Under Review',
    'needs_information' => 'Needs Information',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'withdrawn' => 'Withdrawn',
];

$status = (string) ($application['status'] ?? 'draft');

$statusLabel = $statusLabels[$status]
    ?? ucwords(str_replace('_', ' ', $status));

$businessTypes = [
    'hotel' => 'Hotel',
    'resort' => 'Resort',
    'lodge' => 'Lodge',
    'guesthouse' => 'Guesthouse',
    'tour_operator' => 'Tour Operator',
    'travel_agency' => 'Travel Agency',
    'tour_guide' => 'Tour Guide',
    'transportation' => 'Transportation',
    'experience_provider' => 'Experience Provider',
];

$businessType = $application['business_type'] ?? '';

$businessTypeLabel = $businessTypes[$businessType]
    ?? ucwords(str_replace('_', ' ', (string) $businessType));

$accountStatus = (string) ($application['account_status'] ?? 'unknown');

$message = $_SESSION['admin_partner_message'] ?? null;
$messageType = $_SESSION['admin_partner_message_type'] ?? 'success';

unset(
    $_SESSION['admin_partner_message'],
    $_SESSION['admin_partner_message_type']
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Partner Application Details | ETHIOPIA ÉLITE</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f6f8;
            color: #202938;
            font-family: Arial, sans-serif;
        }

        .page {
            max-width: 1150px;
            margin: 0 auto;
            padding: 35px 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .header p {
            color: #748092;
            margin: 0;
            font-size: 14px;
        }

        .back-link {
            display: inline-block;
            background: #202938;
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .section {
            background: white;
            border: 1px solid #e8ebef;
            border-radius: 10px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .section-header {
            padding: 19px 22px;
            border-bottom: 1px solid #edf0f3;
        }

        .section-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .section-content {
            padding: 23px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 23px;
        }

        .detail-label {
            color: #788395;
            display: block;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail-value {
            color: #263244;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .description {
            color: #465266;
            line-height: 1.8;
            font-size: 14px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            background: #fff2d9;
            color: #946200;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-approved {
            background: #e1f5e8;
            color: #18713e;
        }

        .status-rejected {
            background: #fde8e8;
            color: #a52c2c;
        }

        .status-review {
            background: #e7efff;
            color: #2855a0;
        }

        .status-information {
            background: #f0eaff;
            color: #6744a5;
        }

        .document-list {
            display: grid;
            gap: 16px;
        }

        .document {
            border: 1px solid #e8ebef;
            border-radius: 8px;
            padding: 17px;
        }

        .document-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .document-name {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .document-meta {
            font-size: 12px;
            color: #788395;
            line-height: 1.7;
        }

        .verification {
            font-size: 12px;
            font-weight: 700;
            color: #946200;
        }

        .verification-verified {
            color: #18713e;
        }

        .verification-rejected {
            color: #a52c2c;
        }

        .document-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .view-document,
        .review-button {
            display: inline-block;
            padding: 9px 14px;
            border: 0;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease, transform .2s ease;
        }

        .view-document {
            background: #202938;
        }

        .view-document:hover {
            background: #b58a45;
            transform: translateY(-2px);
        }

        .review-form {
            border-top: 1px solid #edf0f3;
            padding-top: 16px;
            margin-top: 5px;
        }

        .review-form label {
            display: block;
            color: #465266;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .review-form textarea {
            display: block;
            width: 100%;
            min-height: 85px;
            padding: 11px;
            border: 1px solid #dce1e8;
            border-radius: 7px;
            resize: vertical;
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .review-form textarea:focus {
            outline: none;
            border-color: #b58a45;
        }

        .review-button:hover {
            transform: translateY(-2px);
        }

        .verify-button {
            background: #18713e;
        }

        .verify-button:hover {
            background: #10572f;
        }

        .reject-button {
            background: #a52c2c;
        }

        .reject-button:hover {
            background: #822020;
        }

        .application-review-intro {
            color: #657184;
            font-size: 13px;
            line-height: 1.7;
            margin: 0 0 18px;
        }

        .review-readiness {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid #e8ebef;
            border-radius: 8px;
            background: #fafbfc;
            color: #465266;
            font-size: 13px;
        }

        .application-review-form {
            display: grid;
            gap: 15px;
        }

        .application-review-form label {
            display: block;
            color: #465266;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .application-review-form textarea {
            display: block;
            width: 100%;
            min-height: 95px;
            padding: 12px;
            border: 1px solid #dce1e8;
            border-radius: 7px;
            resize: vertical;
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 1.6;
        }

        .application-review-form textarea:focus {
            outline: none;
            border-color: #b58a45;
            box-shadow: 0 0 0 3px rgba(181, 138, 69, .12);
        }

        .application-review-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 5px;
        }

        .decision-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .decision-approve { background: #18713e; }
        .decision-approve:hover { background: #10572f; }
        .decision-information { background: #6744a5; }
        .decision-information:hover { background: #503481; }
        .decision-reject { background: #a52c2c; }
        .decision-reject:hover { background: #822020; }

        .decision-button:focus-visible {
            outline: 3px solid rgba(181, 138, 69, .45);
            outline-offset: 2px;
        }

        .final-status-note {
            padding: 15px 17px;
            border: 1px solid #e8ebef;
            border-radius: 8px;
            background: #fafbfc;
            color: #465266;
            font-size: 13px;
            line-height: 1.7;
        }

        .warning {
            background: #fff8e8;
            border: 1px solid #f0dfb7;
            color: #805d16;
            border-radius: 8px;
            padding: 15px;
            font-size: 13px;
            line-height: 1.6;
        }

        .message {
            padding: 14px 17px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .message-success {
            background: #e1f5e8;
            border: 1px solid #b9e3c7;
            color: #18713e;
        }

        .message-error {
            background: #fde8e8;
            border: 1px solid #f3caca;
            color: #a52c2c;
        }

        .review-list {
            display: grid;
            gap: 13px;
        }

        .review-item {
            border: 1px solid #e8ebef;
            border-radius: 8px;
            padding: 16px;
        }

        .review-heading {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 9px;
        }

        .review-action {
            font-size: 13px;
            font-weight: 700;
            color: #263244;
        }

        .review-date {
            font-size: 12px;
            color: #788395;
        }

        .review-notes {
            font-size: 13px;
            line-height: 1.7;
            color: #465266;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .empty {
            color: #788395;
            font-size: 14px;
            text-align: center;
            padding: 25px 10px;
        }

        @media (max-width: 650px) {

            .page {
                padding: 22px 14px;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 19px;
            }

            .section-content {
                padding: 18px;
            }

            .header h1 {
                font-size: 23px;
            }

            .document-actions {
                align-items: stretch;
            }

            .document-actions a {
                text-align: center;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            .view-document,
            .review-button {
                transition: none;
            }

            .view-document:hover,
            .review-button:hover {
                transform: none;
            }
        }

    </style>

</head>

<body>

<main class="page">

    <header class="header">

        <div>
            <h1>Partner Application</h1>

            <p>
                Reference:
                <?= $e($application['application_reference'] ?? 'Not available') ?>
            </p>
        </div>

        <a href="/admin/partners" class="back-link">
            ← Back to Partners
        </a>

    </header>

    <?php if (is_string($message) && $message !== ''): ?>

        <div class="message <?= $messageType === 'error' ? 'message-error' : 'message-success' ?>">
            <?= $e($message) ?>
        </div>

    <?php endif; ?>

    <section class="section">

        <div class="section-header">
            <h2>Application Overview</h2>
        </div>

        <div class="section-content">

            <div class="details-grid">

                <div>
                    <span class="detail-label">Business Name</span>
                    <div class="detail-value">
                        <?= $e($application['business_name'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Business Type</span>
                    <div class="detail-value">
                        <?= $e($businessTypeLabel) ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Application Status</span>

                    <span class="status
                        <?= $status === 'approved' ? 'status-approved' : '' ?>
                        <?= $status === 'rejected' ? 'status-rejected' : '' ?>
                        <?= $status === 'under_review' ? 'status-review' : '' ?>
                        <?= $status === 'needs_information' ? 'status-information' : '' ?>
                    ">
                        <?= $e($statusLabel) ?>
                    </span>
                </div>

                <div>
                    <span class="detail-label">Partner Account Status</span>
                    <div class="detail-value">
                        <?= $e(ucfirst($accountStatus)) ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Registration Number</span>
                    <div class="detail-value">
                        <?= $e($application['registration_number'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Application Submission Date</span>
                    <div class="detail-value">
                        <?= !empty($application['submitted_at'])
                            ? $e(date('d M Y, H:i', strtotime((string) $application['submitted_at'])))
                            : 'Not submitted' ?>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="section">

        <div class="section-header">
            <h2>Business Contact Information</h2>
        </div>

        <div class="section-content">

            <div class="details-grid">

                <div>
                    <span class="detail-label">Contact Person</span>
                    <div class="detail-value">
                        <?= $e($application['contact_person'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Contact Email</span>
                    <div class="detail-value">
                        <?= $e($application['contact_email'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Contact Phone</span>
                    <div class="detail-value">
                        <?= $e($application['contact_phone'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Website</span>
                    <div class="detail-value">
                        <?= !empty($application['website'])
                            ? $e($application['website'])
                            : 'Not provided' ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Country</span>
                    <div class="detail-value">
                        <?= $e($application['country'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Region</span>
                    <div class="detail-value">
                        <?= $e($application['region'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">City</span>
                    <div class="detail-value">
                        <?= $e($application['city'] ?? 'Not provided') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Business Address</span>
                    <div class="detail-value">
                        <?= $e($application['address'] ?? 'Not provided') ?>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="section">

        <div class="section-header">
            <h2>Business Description</h2>
        </div>

        <div class="section-content">

            <div class="description">
                <?= $e($application['business_description'] ?? 'No business description provided.') ?>
            </div>

        </div>

    </section>

    <?php if (in_array($status, ['submitted', 'under_review', 'needs_information'], true)): ?>

        <?php
        $verifiedDocumentCount = count(array_filter(
            $documents,
            static fn (array $document): bool =>
                (string) ($document['verification_status'] ?? 'pending') === 'verified'
        ));
        $totalDocumentCount = count($documents);
        ?>

        <section class="section">

            <div class="section-header">
                <h2>Application Decision</h2>
            </div>

            <div class="section-content">

                <p class="application-review-intro">
                    Review the submitted business information and verification documents before making a decision.
                    Approval activates the partner account and grants access to the partner portal.
                </p>

                <div class="review-readiness">
                    <span><strong>Verified documents:</strong> <?= $verifiedDocumentCount ?> of <?= $totalDocumentCount ?></span>
                    <span>All uploaded documents must be verified before approval.</span>
                </div>

                <?php if ($csrfToken !== '' && !empty($application['id'])): ?>

                    <form
                        method="POST"
                        action="/admin/partners/application/review"
                        class="application-review-form"
                        id="partner-application-review-form"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $e($csrfToken) ?>"
                        >

                        <input
                            type="hidden"
                            name="application_id"
                            value="<?= (int) $application['id'] ?>"
                        >

                        <div>
                            <label for="application-administrator-notes">Administrator Notes</label>
                            <textarea
                                id="application-administrator-notes"
                                name="administrator_notes"
                                maxlength="5000"
                                placeholder="Record your assessment, verification findings, or instructions for the applicant..."
                            ><?= $e($application['administrator_notes'] ?? '') ?></textarea>
                        </div>

                        <div>
                            <label for="application-rejection-reason">Rejection Reason</label>
                            <textarea
                                id="application-rejection-reason"
                                name="rejection_reason"
                                maxlength="5000"
                                placeholder="Required only when rejecting the application. Explain the reason clearly..."
                            ><?= $e($application['rejection_reason'] ?? '') ?></textarea>
                        </div>

                        <div class="application-review-actions">

                            <button
                                type="submit"
                                name="status"
                                value="approved"
                                class="decision-button decision-approve"
                                onclick="return confirm('Approve this partner application? The partner account will be activated.');"
                            >
                                Approve Application
                            </button>

                            <button
                                type="submit"
                                name="status"
                                value="needs_information"
                                class="decision-button decision-information"
                                onclick="return confirm('Request additional information from this applicant?');"
                            >
                                Request More Information
                            </button>

                            <button
                                type="submit"
                                name="status"
                                value="rejected"
                                class="decision-button decision-reject"
                                onclick="return confirm('Reject this partner application? A rejection reason is required.');"
                            >
                                Reject Application
                            </button>

                        </div>

                    </form>

                <?php else: ?>

                    <div class="final-status-note">
                        The review form is unavailable because the application or security token is missing. Refresh the page and try again.
                    </div>

                <?php endif; ?>

                <div class="warning" style="margin-top: 18px;">
                    The system independently checks application status and document verification during approval.
                    A decision cannot bypass those checks, even if the approval button is selected.
                </div>

            </div>

        </section>

    <?php else: ?>

        <section class="section">
            <div class="section-header">
                <h2>Application Decision</h2>
            </div>
            <div class="section-content">
                <div class="final-status-note">
                    This application is currently <strong><?= $e($statusLabel) ?></strong>.
                    Application decisions are closed for this status. The review history below remains available.
                </div>
            </div>
        </section>

    <?php endif; ?>

    <section class="section">

        <div class="section-header">
            <h2>Verification Documents</h2>
        </div>

        <div class="section-content">

            <?php if ($documents === []): ?>

                <div class="empty">
                    No verification documents have been uploaded.
                </div>

            <?php else: ?>

                <div class="document-list">

                    <?php foreach ($documents as $document): ?>

                        <?php
                        $verificationStatus = (string) (
                            $document['verification_status'] ?? 'pending'
                        );

                        $verificationClass = match ($verificationStatus) {
                            'verified' => 'verification-verified',
                            'rejected' => 'verification-rejected',
                            default => '',
                        };

                        $documentId = (int) ($document['id'] ?? 0);
                        $applicationId = (int) ($application['id'] ?? 0);
                        ?>

                        <article class="document">

                            <div class="document-top">

                                <div>

                                    <div class="document-name">
                                        <?= $e($document['original_filename'] ?? 'Document') ?>
                                    </div>

                                    <div class="document-meta">

                                        Type:
                                        <?= $e(ucwords(str_replace(
                                            '_',
                                            ' ',
                                            (string) ($document['document_type'] ?? 'other')
                                        ))) ?>

                                        <br>

                                        Uploaded:
                                        <?= !empty($document['uploaded_at'])
                                            ? $e(date(
                                                'd M Y',
                                                strtotime((string) $document['uploaded_at'])
                                            ))
                                            : 'Unknown' ?>

                                        <br>

                                        Size:
                                        <?= number_format(
                                            (int) ($document['file_size'] ?? 0) / 1024,
                                            1
                                        ) ?>
                                        KB

                                    </div>

                                </div>

                                <div class="document-actions">

                                    <span class="verification <?= $verificationClass ?>">
                                        <?= $e(ucfirst($verificationStatus)) ?>
                                    </span>

                                    <?php if ($documentId > 0 && $applicationId > 0): ?>

                                        <a
                                            href="/admin/partners/document?application_id=<?= $applicationId ?>&document_id=<?= $documentId ?>"
                                            class="view-document"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            View Document
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <?php if ($documentId > 0 && $applicationId > 0 && $csrfToken !== ''): ?>

                                <form
                                    method="POST"
                                    action="/admin/partners/document/review"
                                    class="review-form"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= $e($csrfToken) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="application_id"
                                        value="<?= $applicationId ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="document_id"
                                        value="<?= $documentId ?>"
                                    >

                                    <label for="notes-<?= $documentId ?>">
                                        Administrator Notes
                                    </label>

                                    <textarea
                                        id="notes-<?= $documentId ?>"
                                        name="administrator_notes"
                                        maxlength="5000"
                                        placeholder="Enter verification comments, document issues, or rejection reasons..."
                                    ><?= $e($document['administrator_notes'] ?? '') ?></textarea>

                                    <div class="document-actions">

                                        <button
                                            type="submit"
                                            name="status"
                                            value="verified"
                                            class="review-button verify-button"
                                            onclick="return confirm('Are you sure you want to verify this document?');"
                                        >
                                            ✓ Verify Document
                                        </button>

                                        <button
                                            type="submit"
                                            name="status"
                                            value="rejected"
                                            class="review-button reject-button"
                                            onclick="return confirm('Are you sure you want to reject this document?');"
                                        >
                                            ✕ Reject Document
                                        </button>

                                    </div>

                                </form>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="warning" style="margin-top: 20px;">
                Verification documents are accessible only to authorized
                administrators. Document files are stored outside the public
                website directory.
            </div>

        </div>

    </section>

    <section class="section">

        <div class="section-header">
            <h2>Administrator Review Information</h2>
        </div>

        <div class="section-content">

            <div class="details-grid">

                <div>
                    <span class="detail-label">Reviewed Date</span>
                    <div class="detail-value">
                        <?= !empty($application['reviewed_at'])
                            ? $e(date('d M Y, H:i', strtotime((string) $application['reviewed_at'])))
                            : 'Not reviewed yet' ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Administrator Notes</span>
                    <div class="detail-value">
                        <?= $e($application['administrator_notes'] ?? 'No notes available.') ?>
                    </div>
                </div>

                <div>
                    <span class="detail-label">Rejection Reason</span>
                    <div class="detail-value">
                        <?= $e($application['rejection_reason'] ?? 'Not applicable') ?>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="section">

        <div class="section-header">
            <h2>Application &amp; Document Review History</h2>
        </div>

        <div class="section-content">

            <?php if ($reviews === []): ?>

                <div class="empty">
                    No administrator review history is available yet.
                </div>

            <?php else: ?>

                <div class="review-list">

                    <?php foreach ($reviews as $review): ?>

                        <?php
                        $reviewAction = (string) ($review['action'] ?? 'unknown');

                        $reviewActionLabels = [
                            'submitted' => 'Application Submitted',
                            'review_started' => 'Review Started',
                            'information_requested' => 'Information Requested',
                            'document_verified' => 'Document Verified',
                            'document_rejected' => 'Document Rejected',
                            'approved' => 'Application Approved',
                            'rejected' => 'Application Rejected',
                            'withdrawn' => 'Application Withdrawn',
                        ];

                        $reviewActionLabel = $reviewActionLabels[$reviewAction]
                            ?? ucwords(str_replace('_', ' ', $reviewAction));
                        ?>

                        <article class="review-item">

                            <div class="review-heading">

                                <div class="review-action">
                                    <?= $e($reviewActionLabel) ?>
                                </div>

                                <div class="review-date">
                                    <?= !empty($review['created_at'])
                                        ? $e(date(
                                            'd M Y, H:i',
                                            strtotime((string) $review['created_at'])
                                        ))
                                        : 'Date unavailable' ?>
                                </div>

                            </div>

                            <div class="document-meta">
                                Administrator:
                                <?= $e($review['administrator_name'] ?? 'Unknown administrator') ?>
                            </div>

                            <div class="review-notes" style="margin-top: 9px;">
                                <?= $e(
                                    !empty($review['notes'])
                                        ? $review['notes']
                                        : 'No additional notes.'
                                ) ?>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

</body>
</html>
