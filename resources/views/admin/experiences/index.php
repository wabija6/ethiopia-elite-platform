<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Experience Management
|--------------------------------------------------------------------------
*/

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$experienceRows = isset($experiences) && is_array($experiences)
    ? $experiences
    : [];

$destinationOptions = isset($destinations) && is_array($destinations)
    ? $destinations
    : [];

$experienceCounts = isset($counts) && is_array($counts)
    ? $counts
    : [];

$search = (string) ($search ?? '');
$selectedDestination = (int) ($selectedDestination ?? 0);
$currentPage = max(1, (int) ($currentPage ?? 1));
$totalPages = max(1, (int) ($totalPages ?? 1));
$totalRecords = (int) ($totalRecords ?? 0);
$csrfToken = (string) ($csrfToken ?? '');

$message = isset($message) && is_string($message)
    ? $message
    : '';

$messageType = isset($messageType) && is_string($messageType)
    ? $messageType
    : 'success';

$queryString = http_build_query([
    'search' => $search,
    'destination_id' => $selectedDestination,
]);

$totalExperiences = (int) (
    $experienceCounts['total_experiences'] ?? 0
);

$destinationsWithExperiences = (int) (
    $experienceCounts['destinations_with_experiences'] ?? 0
);

$formatExperience = static function ($content): string {
    $content = (string) $content;

    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($content, 0, 105, '…', 'UTF-8');
    }

    if (strlen($content) > 105) {
        return substr($content, 0, 102) . '...';
    }

    return $content;
};

?>

<link rel="stylesheet" href="/assets/css/admin-experiences.css">

<style>
    /* =====================================================
       PREMIUM DELETE CONFIRMATION MODAL
    ===================================================== */

    .experience-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(12, 18, 15, .72);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
        opacity: 0;
        visibility: hidden;
        transition: opacity .25s ease, visibility .25s ease;
    }

    .experience-modal-overlay.is-visible {
        opacity: 1;
        visibility: visible;
    }

    .experience-delete-modal {
        position: relative;
        width: 100%;
        max-width: 440px;
        padding: 36px;
        box-sizing: border-box;
        background: #fffdf9;
        border: 1px solid rgba(201, 164, 92, .35);
        border-radius: 18px;
        box-shadow: 0 25px 90px rgba(0, 0, 0, .3);
        text-align: center;
        transform: translateY(18px) scale(.97);
        transition: transform .25s ease;
    }

    .experience-modal-overlay.is-visible .experience-delete-modal {
        transform: translateY(0) scale(1);
    }

    .experience-modal-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 68px;
        height: 68px;
        margin: 0 auto 22px;
        border-radius: 50%;
        background: #fbefec;
        border: 1px solid #efd3cc;
        color: #a94c40;
        font-size: 30px;
    }

    .experience-delete-modal .modal-eyebrow {
        display: block;
        margin-bottom: 9px;
        color: #a78343;
        font-family: Montserrat, sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .17em;
        text-transform: uppercase;
    }

    .experience-delete-modal h2 {
        margin: 0 0 12px;
        color: #202720;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 31px;
        font-weight: 600;
        line-height: 1.2;
    }

    .experience-delete-modal p {
        margin: 0 auto;
        max-width: 340px;
        color: #77766f;
        font-family: Montserrat, sans-serif;
        font-size: 13px;
        line-height: 1.8;
    }

    .experience-modal-warning {
        margin-top: 19px;
        padding: 12px 14px;
        border-radius: 9px;
        background: #f8f3e9;
        color: #826637;
        font-size: 11px;
        line-height: 1.6;
    }

    .experience-modal-actions {
        display: flex;
        gap: 12px;
        margin-top: 27px;
    }

    .experience-modal-actions button {
        flex: 1;
        min-height: 46px;
        padding: 11px 16px;
        border-radius: 8px;
        font-family: Montserrat, sans-serif;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease;
    }

    .experience-modal-cancel {
        border: 1px solid #dedbd3;
        background: #fff;
        color: #4e514b;
    }

    .experience-modal-cancel:hover {
        background: #f2f0eb;
    }

    .experience-modal-confirm {
        border: 1px solid #a83e35;
        background: #a83e35;
        color: #fff;
    }

    .experience-modal-confirm:hover {
        background: #852f29;
        transform: translateY(-1px);
    }

    .experience-modal-actions button:focus-visible {
        outline: 3px solid rgba(201, 164, 92, .55);
        outline-offset: 3px;
    }

    @media (max-width: 480px) {
        .experience-delete-modal {
            padding: 28px 21px;
        }

        .experience-delete-modal h2 {
            font-size: 27px;
        }

        .experience-modal-actions {
            flex-direction: column-reverse;
        }
    }
</style>

<main class="experience-admin">

    <!-- PAGE HEADER -->

    <header class="experience-header">
        <div>
            <span class="experience-eyebrow">CONTENT MANAGEMENT</span>
            <h1>Experiences</h1>
            <p>
                Manage the activities, traditions and cultural experiences
                visitors can discover across Ethiopia.
            </p>
        </div>

        <a class="experience-primary-button" href="/admin/experiences/create">
            <span aria-hidden="true">＋</span>
            Add Experience
        </a>
    </header>

    <!-- NOTIFICATIONS -->

    <?php if ($message !== ''): ?>
        <div class="experience-alert <?= $messageType === 'error' ? 'is-error' : 'is-success' ?>">
            <?= $escape($message) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTICS -->

    <section class="experience-stat-grid" aria-label="Experience statistics">

        <article class="experience-stat-card">
            <span class="experience-stat-icon">✦</span>
            <div>
                <span class="experience-stat-label">Total experiences</span>
                <strong><?= number_format($totalExperiences) ?></strong>
                <small>Activities in your catalogue</small>
            </div>
        </article>

        <article class="experience-stat-card">
            <span class="experience-stat-icon">⌖</span>
            <div>
                <span class="experience-stat-label">Destinations covered</span>
                <strong><?= number_format($destinationsWithExperiences) ?></strong>
                <small>Destinations with experiences</small>
            </div>
        </article>

        <article class="experience-stat-card experience-stat-highlight">
            <span class="experience-stat-icon">◎</span>
            <div>
                <span class="experience-stat-label">Filtered results</span>
                <strong><?= number_format($totalRecords) ?></strong>
                <small>Matching your current search</small>
            </div>
        </article>

    </section>

    <!-- EXPERIENCE CATALOGUE -->

    <section class="experience-panel">

        <div class="experience-panel-heading">
            <div>
                <h2>Experience catalogue</h2>
                <p>
                    Review and manage the experiences displayed on your website.
                </p>
            </div>

            <span class="experience-record-count">
                <?= number_format($totalRecords) ?> records
            </span>
        </div>

        <!-- SEARCH AND FILTER -->

        <form
            class="experience-filter-form"
            method="GET"
            action="/admin/experiences"
        >

            <label class="experience-search-field">
                <span class="sr-only">Search experiences</span>
                <span aria-hidden="true">⌕</span>

                <input
                    type="search"
                    name="search"
                    value="<?= $escape($search) ?>"
                    placeholder="Search experiences or destinations..."
                >
            </label>

            <label class="experience-select-field">
                <span class="sr-only">Filter by destination</span>

                <select name="destination_id">
                    <option value="0">All destinations</option>

                    <?php foreach ($destinationOptions as $destination): ?>
                        <option
                            value="<?= (int) ($destination['id'] ?? 0) ?>"
                            <?= $selectedDestination === (int) ($destination['id'] ?? 0) ? 'selected' : '' ?>
                        >
                            <?= $escape($destination['name'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </label>

            <button class="experience-filter-button" type="submit">
                Apply filters
            </button>

            <?php if ($search !== '' || $selectedDestination > 0): ?>
                <a class="experience-reset-button" href="/admin/experiences">
                    Clear
                </a>
            <?php endif; ?>

        </form>

        <!-- EMPTY STATE -->

        <?php if ($experienceRows === []): ?>

            <div class="experience-empty-state">
                <span class="experience-empty-icon">✧</span>

                <h3>No experiences found</h3>

                <?php if ($search !== '' || $selectedDestination > 0): ?>

                    <p>Try changing your search or destination filter.</p>

                    <a href="/admin/experiences">Clear filters</a>

                <?php else: ?>

                    <p>
                        Your experience catalogue is currently empty.
                        Add your first experience to get started.
                    </p>

                    <a href="/admin/experiences/create">
                        Add your first experience
                    </a>

                <?php endif; ?>

            </div>

        <?php else: ?>

            <!-- EXPERIENCE TABLE -->

            <div class="experience-table-wrap">

                <table class="experience-table">

                    <thead>
                        <tr>
                            <th>Experience</th>
                            <th>Destination</th>
                            <th>Display order</th>
                            <th>Record ID</th>
                            <th class="experience-actions-heading">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($experienceRows as $item): ?>

                            <?php
                            $experienceId = (int) ($item['id'] ?? 0);

                            $experienceContent = $formatExperience(
                                $item['content'] ?? ''
                            );

                            $destinationName = (string) (
                                $item['destination_name'] ?? 'Unknown destination'
                            );

                            $destinationSlug = (string) (
                                $item['destination_slug'] ?? ''
                            );

                            $destinationStatus = (string) (
                                $item['destination_status'] ?? ''
                            );

                            $sortOrder = (int) ($item['sort_order'] ?? 0);
                            ?>

                            <tr>

                                <td>
                                    <div class="experience-name-cell">

                                        <span class="experience-row-icon">✦</span>

                                        <div>
                                            <strong>
                                                <?= $escape($experienceContent) ?>
                                            </strong>

                                            <small>
                                                <?= $escape($destinationSlug) ?>
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="experience-destination-name">
                                        <?= $escape($destinationName) ?>
                                    </span>

                                    <?php if ($destinationStatus === 'published'): ?>

                                        <small class="experience-status published">
                                            Published
                                        </small>

                                    <?php else: ?>

                                        <small class="experience-status draft">
                                            Not published
                                        </small>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="experience-order">
                                        <?= $sortOrder ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="experience-id">
                                        #<?= $experienceId ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="experience-row-actions">

                                        <a
                                            class="experience-edit-button"
                                            href="/admin/experiences/edit?id=<?= $experienceId ?>"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="/admin/experiences/delete"
                                            class="experience-delete-form"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= $escape($csrfToken) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= $experienceId ?>"
                                            >

                                            <button
                                                class="experience-delete-button"
                                                type="submit"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->

            <?php if ($totalPages > 1): ?>

                <nav
                    class="experience-pagination"
                    aria-label="Experience pages"
                >

                    <span>
                        Page <?= $currentPage ?> of <?= $totalPages ?>
                    </span>

                    <div>

                        <?php if ($currentPage > 1): ?>

                            <a href="/admin/experiences?<?= $escape($queryString) ?>&page=<?= $currentPage - 1 ?>">
                                Previous
                            </a>

                        <?php endif; ?>

                        <?php if ($currentPage < $totalPages): ?>

                            <a href="/admin/experiences?<?= $escape($queryString) ?>&page=<?= $currentPage + 1 ?>">
                                Next
                            </a>

                        <?php endif; ?>

                    </div>

                </nav>

            <?php endif; ?>

        <?php endif; ?>

    </section>

    <footer class="experience-page-footer">
        ETHIOPIA ÉLITE <span>·</span> Experience catalogue management
    </footer>

</main>

<!-- =====================================================
     CUSTOM DELETE CONFIRMATION MODAL
====================================================== -->

<div
    class="experience-modal-overlay"
    id="experienceDeleteModal"
    aria-hidden="true"
>

    <section
        class="experience-delete-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="experienceDeleteTitle"
        aria-describedby="experienceDeleteDescription"
    >

        <div class="experience-modal-icon" aria-hidden="true">
            !
        </div>

        <span class="modal-eyebrow">ADMINISTRATOR CONFIRMATION</span>

        <h2 id="experienceDeleteTitle">
            Delete this experience?
        </h2>

        <p id="experienceDeleteDescription">
            Are you sure you want to remove this experience from your catalogue?
        </p>

        <div class="experience-modal-warning">
            This action cannot be undone. The experience will be permanently deleted.
        </div>

        <div class="experience-modal-actions">

            <button
                type="button"
                class="experience-modal-cancel"
                id="experienceCancelDelete"
            >
                Cancel
            </button>

            <button
                type="button"
                class="experience-modal-confirm"
                id="experienceConfirmDelete"
            >
                Delete Experience
            </button>

        </div>

    </section>

</div>

<!-- =====================================================
     DELETE MODAL CONTROLLER
====================================================== -->

<script>
(function () {

    'use strict';

    const modal = document.getElementById('experienceDeleteModal');
    const cancelButton = document.getElementById('experienceCancelDelete');
    const confirmButton = document.getElementById('experienceConfirmDelete');

    if (!modal || !cancelButton || !confirmButton) {
        return;
    }

    let pendingForm = null;
    let previousFocus = null;
    let isSubmitting = false;

    function openModal(form) {

        if (!form || isSubmitting) {
            return;
        }

        pendingForm = form;
        previousFocus = document.activeElement;

        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        cancelButton.focus();
    }

    function closeModal() {

        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

        pendingForm = null;
        isSubmitting = false;

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }

        previousFocus = null;
    }

    document.querySelectorAll('.experience-delete-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            if (isSubmitting) {
                return;
            }

            openModal(form);

        });

    });

    cancelButton.addEventListener('click', function () {
        closeModal();
    });

    confirmButton.addEventListener('click', function () {

        if (!pendingForm || isSubmitting) {
            return;
        }

        isSubmitting = true;
        confirmButton.disabled = true;
        cancelButton.disabled = true;
        confirmButton.textContent = 'Deleting...';

        /*
         * Native form submission preserves the existing POST route
         * and CSRF token without triggering the confirmation handler again.
         */
        pendingForm.submit();

    });

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closeModal();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (!modal.classList.contains('is-visible')) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
            return;
        }

        if (event.key === 'Tab') {

            const focusable = [
                cancelButton,
                confirmButton
            ].filter(function (element) {
                return !element.disabled;
            });

            if (focusable.length === 0) {
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }

        }

    });

})();
</script>
