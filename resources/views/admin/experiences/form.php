<?php

declare(strict_types=1);

$escape = static fn ($value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$experienceData = isset($experience) && is_array($experience)
    ? $experience
    : [];

$destinationOptions = isset($destinations) && is_array($destinations)
    ? $destinations
    : [];
$id = (int) ($experience['id'] ?? 0);
$destinationId = (int) ($experience['destination_id'] ?? 0);
$content = (string) ($experience['content'] ?? '');
$sortOrder = (int) ($experience['sort_order'] ?? 0);
$csrfToken = (string) ($csrfToken ?? '');

$action = $isEditing
    ? '/admin/experiences/update'
    : '/admin/experiences';

?>

<link rel="stylesheet" href="/assets/css/admin-experiences.css">

<main class="experience-admin experience-form-page">

    <header class="experience-header">
        <div>
            <span class="experience-eyebrow">CONTENT MANAGEMENT</span>
            <h1><?= $isEditing ? 'Edit Experience' : 'Add Experience' ?></h1>
            <p>
                <?= $isEditing
                    ? 'Update the experience details and its display position.'
                    : 'Add an activity, cultural tradition or experience to a destination.' ?>
            </p>
        </div>

        <a class="experience-secondary-button" href="/admin/experiences">
            ← Back to experiences
        </a>
    </header>

    <?php if (!empty($formError)): ?>
        <div class="experience-alert is-error">
            <?= $escape($formError) ?>
        </div>
    <?php endif; ?>

    <section class="experience-form-panel">

        <div class="experience-panel-heading">
            <div>
                <h2>Experience details</h2>
                <p>Complete the information below.</p>
            </div>
            <span class="experience-form-required">* Required fields</span>
        </div>

        <form method="POST" action="<?= $escape($action) ?>" class="experience-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $escape($csrfToken) ?>"
            >

            <?php if ($isEditing): ?>
                <input type="hidden" name="id" value="<?= $id ?>">
            <?php endif; ?>

            <div class="experience-form-field">
                <label for="destination_id">
                    Destination <span>*</span>
                </label>

                <select
                    id="destination_id"
                    name="destination_id"
                    required
                >
                    <option value="">Select a destination</option>

            <?php foreach ($destinationOptions as $destination): ?>
                            <option
                            value="<?= (int) $destination['id'] ?>"
                            <?= $destinationId === (int) $destination['id'] ? 'selected' : '' ?>
                        >
                            <?= $escape($destination['name'] ?? '') ?>
                            <?= ($destination['status'] ?? '') !== 'published' ? ' (Not published)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <small>Choose the destination where this experience belongs.</small>
            </div>

            <div class="experience-form-field">
                <label for="content">
                    Experience description <span>*</span>
                </label>

                <textarea
                    id="content"
                    name="content"
                    rows="7"
                    maxlength="5000"
                    required
                    placeholder="Describe the activity, cultural experience or tradition visitors can enjoy..."
                ><?= $escape($content) ?></textarea>

                <small>Write clear, useful information for visitors. Maximum 5,000 characters.</small>
            </div>

            <div class="experience-form-field experience-order-field">
                <label for="sort_order">Display order</label>

                <input
                    id="sort_order"
                    type="number"
                    name="sort_order"
                    min="0"
                    max="9999"
                    value="<?= $sortOrder ?>"
                >

                <small>Lower numbers appear first within the destination.</small>
            </div>

            <div class="experience-form-actions">
                <a href="/admin/experiences" class="experience-cancel-button">
                    Cancel
                </a>

                <button type="submit" class="experience-primary-button">
                    <?= $isEditing ? 'Save Changes' : 'Add Experience' ?>
                </button>
            </div>

        </form>

    </section>

    <footer class="experience-page-footer">
        ETHIOPIA ÉLITE <span>·</span> Experience catalogue management
    </footer>

</main>