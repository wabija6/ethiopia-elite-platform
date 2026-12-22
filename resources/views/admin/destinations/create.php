<?php

declare(strict_types=1);

use App\Core\Csrf;

$escape = static function (mixed $value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$errors = isset($errors) && is_array($errors)
    ? $errors
    : [];

$oldInput = isset($oldInput) && is_array($oldInput)
    ? $oldInput
    : [];

$name = $oldInput['name'] ?? '';
$category = $oldInput['category'] ?? '';
$description = $oldInput['description'] ?? '';
$status = $oldInput['status'] ?? 'draft';

$adminName = $admin['name'] ?? 'Administrator';

$galleryCategories = [
    'attractions' => [
        'title' => 'Attractions & Landmarks',
        'description' => 'Historical sites, monuments and important landmarks.',
    ],
    'nature' => [
        'title' => 'Nature & Landscapes',
        'description' => 'Mountains, lakes, waterfalls and natural scenery.',
    ],
    'wildlife' => [
        'title' => 'Wildlife',
        'description' => 'Wild animals, birds and wildlife experiences.',
    ],
    'culture' => [
        'title' => 'Culture & Traditions',
        'description' => 'Local communities, traditions, ceremonies and heritage.',
    ],
    'accommodation' => [
        'title' => 'Hotels & Accommodation',
        'description' => 'Hotels, lodges, resorts and places to stay.',
    ],
    'food' => [
        'title' => 'Food & Local Experiences',
        'description' => 'Traditional food, local cuisine and everyday experiences.',
    ],
];

$oldHighlights = is_string($oldInput['highlights'] ?? null)
    ? $oldInput['highlights']
    : '';

$oldExperiences = is_string($oldInput['experiences'] ?? null)
    ? $oldInput['experiences']
    : '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Destination | ETHIOPIA ÉLITE Admin</title>

    <link rel="stylesheet" href="/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="/assets/css/admin-destinations.css">
    <link rel="stylesheet" href="/assets/css/admin-destination-create.css">

    <style>
        .destination-form-section {
            margin-top: 32px;
            padding-top: 26px;
            border-top: 1px solid #e5e7eb;
        }

        .destination-form-section h3 {
            margin-bottom: 8px;
        }

        .destination-form-section > p {
            margin-bottom: 22px;
            color: #64748b;
            line-height: 1.6;
        }

        .destination-form-group {
            margin-bottom: 22px;
        }

        .destination-form-group label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
        }

        .destination-form-group input,
        .destination-form-group textarea,
        .destination-form-group select {
            width: 100%;
            box-sizing: border-box;
        }

        .destination-form-group input[type="file"] {
            padding: 12px;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
        }

        .destination-form-group small {
            display: block;
            margin-top: 7px;
            color: #64748b;
            line-height: 1.5;
        }

        .destination-upload-card {
            margin-bottom: 24px;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
        }

        .destination-upload-card h4 {
            margin: 0 0 8px;
        }

        .destination-upload-card p {
            margin: 0 0 16px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .destination-upload-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 14px;
        }

        .destination-upload-preview img {
            width: 110px;
            height: 85px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .destination-upload-preview video {
            width: 180px;
            max-width: 100%;
            border-radius: 8px;
        }

        .destination-form-note {
            padding: 14px 16px;
            margin: 18px 0;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }

        .destination-form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 32px;
        }

        @media (max-width: 600px) {
            .destination-upload-card {
                padding: 15px;
            }

            .destination-form-actions > * {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body class="admin-dashboard-page">

<div class="admin-layout">


<aside class="admin-sidebar">

    <a href="/admin" class="admin-brand">
        ETHIOPIA <span>ÉLITE</span>
        <small>ADMINISTRATION</small>
    </a>

    <div class="sidebar-divider"></div>

    <p class="sidebar-label">MAIN MENU</p>

    <nav class="admin-navigation" aria-label="Administrator navigation">

        <a href="/admin" class="nav-item">
            <span class="nav-icon">▦</span>
            Dashboard
        </a>

        <a href="/admin/destinations" class="nav-item active" aria-current="page">
            <span class="nav-icon">◇</span>
            Destinations
        </a>

        <a href="/" class="nav-item" target="_blank" rel="noopener noreferrer">
            <span class="nav-icon">↗</span>
            View Website
        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-account">

            <div class="account-avatar">
                <?= $escape(strtoupper(substr((string) $adminName, 0, 1))) ?>
            </div>

            <div class="account-details">
                <strong><?= $escape($adminName) ?></strong>
                <span>Administrator</span>
            </div>

        </div>

        <form action="/admin/logout" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $escape(Csrf::token()) ?>"
            >

            <button type="submit" class="logout-button">
                <span aria-hidden="true">↪</span>
                Sign out
            </button>

        </form>

    </div>

</aside>



    <main class="admin-main">

        <header class="admin-topbar">

            <div>
                <span class="admin-topbar-label">
                    Destination Management
                </span>

                <h1>Create Destination</h1>
            </div>

            <a href="/admin/destinations" class="destination-back-link">
                Back to Destinations
            </a>

        </header>


        <section class="destination-create-section">

            <div class="destination-create-heading">

                <h2>Create a Complete Destination</h2>

                <p>
                    Add the destination information, photographs, videos,
                    highlights and experiences visitors will see.
                </p>

            </div>


            <?php if ($errors !== []): ?>

                <div class="destination-form-errors" role="alert">

                    <strong>Please correct the following:</strong>

                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= $escape($error) ?></li>
                        <?php endforeach; ?>
                    </ul>

                </div>

            <?php endif; ?>


            <form
                action="/admin/destinations"
                method="POST"
                enctype="multipart/form-data"
                class="destination-create-form"
                id="destination-create-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape(Csrf::token()) ?>"
                >


                <!-- BASIC DESTINATION INFORMATION -->

                <section class="destination-form-section">

                    <h3>1. Basic Destination Information</h3>

                    <p>
                        Provide the name, category and main description.
                    </p>


                    <div class="destination-form-group">

                        <label for="name">Destination Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            maxlength="180"
                            value="<?= $escape($name) ?>"
                            placeholder="e.g. Lalibela"
                            required
                        >

                    </div>


                    <div class="destination-form-group">

                        <label for="category">Destination Category</label>

                        <input
                            type="text"
                            id="category"
                            name="category"
                            maxlength="120"
                            value="<?= $escape($category) ?>"
                            placeholder="e.g. Historical and Cultural"
                            required
                        >

                    </div>


                    <div class="destination-form-group">

                        <label for="description">Destination Description</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="8"
                            placeholder="Describe the destination, its history, significance and attractions..."
                            required
                        ><?= $escape($description) ?></textarea>

                    </div>

                </section>


                <!-- MAIN COVER IMAGE -->

                <section class="destination-form-section">

                    <h3>2. Main Destination Cover Image</h3>

                    <p>
                        Select the main photograph displayed prominently
                        at the top of the public destination page.
                    </p>


                    <div class="destination-upload-card">

                        <h4>Destination Cover</h4>

                        <p>
                            Recommended: high-quality landscape photograph.
                            Accepted formats will be validated by the server.
                        </p>

                        <div class="destination-form-group">

                            <label for="image">Main Cover Image</label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                required
                            >

                            <small>
                                Select one JPEG, PNG or WebP image.
                            </small>

                            <div
                                class="destination-upload-preview"
                                id="cover-preview"
                            ></div>

                        </div>

                    </div>

                </section>


                <!-- DESTINATION VIDEOS -->

                <section class="destination-form-section">

                    <h3>3. Destination Videos</h3>

                    <p>
                        Add videos that introduce visitors to the destination.
                        Videos appear below the introduction on the public page.
                    </p>


                    <div class="destination-upload-card">

                        <h4>Upload Destination Videos</h4>

                        <div class="destination-form-group">

                            <label for="videos">Select Video Files</label>

                            <input
                                type="file"
                                id="videos"
                                name="videos[]"
                                accept="video/mp4"
                                multiple
                            >

                            <small>
                                MP4 videos only. You can select multiple files.
                                Upload size and duration limits will be enforced
                                by the server.
                            </small>

                            <div
                                class="destination-upload-preview"
                                id="video-preview"
                            ></div>

                        </div>

                    </div>

                </section>


                <!-- CATEGORIZED PHOTO GALLERIES -->

                <section class="destination-form-section">

                    <h3>4. Destination Photo Galleries</h3>

                    <p>
                        Select multiple photographs for each category.
                        Every category will have its own horizontal gallery
                        on the public destination page.
                    </p>


                    <?php foreach ($galleryCategories as $categoryKey => $galleryCategory): ?>

                        <div class="destination-upload-card">

                            <h4><?= $escape($galleryCategory['title']) ?></h4>

                            <p><?= $escape($galleryCategory['description']) ?></p>

                            <div class="destination-form-group">

                                <label for="gallery-<?= $escape($categoryKey) ?>">
                                    Select <?= $escape($galleryCategory['title']) ?> Photographs
                                </label>

                                <input
                                    type="file"
                                    id="gallery-<?= $escape($categoryKey) ?>"
                                    name="gallery[<?= $escape($categoryKey) ?>][]"
                                    accept="image/jpeg,image/png,image/webp"
                                    multiple
                                    data-image-preview="gallery-preview-<?= $escape($categoryKey) ?>"
                                >

                                <small>
                                    You can select multiple JPEG, PNG or WebP images.
                                </small>

                                <div
                                    class="destination-upload-preview"
                                    id="gallery-preview-<?= $escape($categoryKey) ?>"
                                ></div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </section>


                <!-- DESTINATION HIGHLIGHTS -->

                <section class="destination-form-section">

                    <h3>5. Destination Highlights</h3>

                    <p>
                        Add important places and attractions visitors should
                        discover. Enter one highlight per line.
                    </p>


                    <div class="destination-form-group">

                        <label for="highlights">Highlights</label>

                        <textarea
                            id="highlights"
                            name="highlights"
                            rows="7"
                            placeholder="Rock-Hewn Churches of Lalibela&#10;Bete Giyorgis&#10;Asheton Maryam Monastery"
                        ><?= $escape($oldHighlights) ?></textarea>

                        <small>
                            Each non-empty line will become a separate highlight.
                        </small>

                    </div>

                </section>


                <!-- DESTINATION EXPERIENCES -->

                <section class="destination-form-section">

                    <h3>6. Destination Experiences</h3>

                    <p>
                        Describe activities and experiences visitors can enjoy.
                        Enter one experience per line.
                    </p>


                    <div class="destination-form-group">

                        <label for="experiences">Experiences</label>

                        <textarea
                            id="experiences"
                            name="experiences"
                            rows="7"
                            placeholder="Explore the ancient churches&#10;Experience local traditions&#10;Discover the surrounding landscapes"
                        ><?= $escape($oldExperiences) ?></textarea>

                        <small>
                            Each non-empty line will become a separate experience.
                        </small>

                    </div>

                </section>


                <!-- PUBLISHING STATUS -->

                <section class="destination-form-section">

                    <h3>7. Publishing Status</h3>

                    <div class="destination-form-group">

                        <label for="status">Destination Status</label>

                        <select id="status" name="status" required>

                            <option
                                value="draft"
                                <?= $status === 'draft' ? 'selected' : '' ?>
                            >
                                Save as Draft
                            </option>

                            <option
                                value="published"
                                <?= $status === 'published' ? 'selected' : '' ?>
                            >
                                Publish Destination
                            </option>

                        </select>

                        <small>
                            Draft destinations remain hidden from public visitors.
                            Published destinations become publicly accessible.
                        </small>

                    </div>

                </section>


                <div class="destination-form-note">
                    <strong>Before publishing:</strong>
                    Make sure the destination description, cover photograph,
                    gallery categories and other content are accurate.
                </div>


                <div class="destination-form-actions">

                    <a
                        href="/admin/destinations"
                        class="destination-cancel-button"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="destination-save-button"
                    >
                        Create Destination
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>


<script>
(function () {
    'use strict';

    function previewImages(input, previewContainer) {
        if (!input || !previewContainer) {
            return;
        }

        input.addEventListener('change', function () {
            previewContainer.innerHTML = '';

            Array.from(input.files || []).forEach(function (file) {
                if (!file.type.startsWith('image/')) {
                    return;
                }

                const image = document.createElement('img');
                const objectUrl = URL.createObjectURL(file);

                image.src = objectUrl;
                image.alt = 'Selected image preview';

                image.addEventListener('load', function () {
                    URL.revokeObjectURL(objectUrl);
                });

                previewContainer.appendChild(image);
            });
        });
    }

    previewImages(
        document.getElementById('image'),
        document.getElementById('cover-preview')
    );

    document.querySelectorAll('[data-image-preview]').forEach(function (input) {
        previewImages(
            input,
            document.getElementById(input.dataset.imagePreview)
        );
    });

    const videoInput = document.getElementById('videos');
    const videoPreview = document.getElementById('video-preview');

    if (videoInput && videoPreview) {
        videoInput.addEventListener('change', function () {
            videoPreview.innerHTML = '';

            Array.from(videoInput.files || []).forEach(function (file) {
                if (file.type !== 'video/mp4') {
                    return;
                }

                const video = document.createElement('video');
                const objectUrl = URL.createObjectURL(file);

                video.src = objectUrl;
                video.controls = true;
                video.preload = 'metadata';

                video.addEventListener('loadedmetadata', function () {
                    URL.revokeObjectURL(objectUrl);
                });

                videoPreview.appendChild(video);
            });
        });
    }

})();
</script>

</body>
</html>
