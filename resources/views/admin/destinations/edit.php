<?php

declare(strict_types=1);

use App\Core\Csrf;

$errors = isset($errors) && is_array($errors) ? $errors : [];
$oldInput = isset($oldInput) && is_array($oldInput) ? $oldInput : [];
$destination = isset($destination) && is_array($destination) ? $destination : [];
$admin = isset($admin) && is_array($admin) ? $admin : [];

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$value = static function (string $key) use ($oldInput, $destination): string {
    return (string) ($oldInput[$key] ?? $destination[$key] ?? '');
};

$destinationId = (int) ($destination['id'] ?? 0);

$imageUrl = static function ($path): string {
    $filename = basename((string) $path);

    return $filename !== ''
        ? '/assets/images/' . rawurlencode($filename)
        : '';
};

$videoUrl = static function ($path): string {
    $filename = basename((string) $path);

    return $filename !== ''
        ? '/assets/videos/' . rawurlencode($filename)
        : '';
};

$videos = is_array($destination['videos'] ?? null)
    ? $destination['videos']
    : [];

$legacyGallery = is_array($destination['legacy_gallery'] ?? null)
    ? $destination['legacy_gallery']
    : [];

$galleryCategories = is_array($destination['gallery_categories'] ?? null)
    ? $destination['gallery_categories']
    : [];

$highlights = is_array($destination['highlights'] ?? null)
    ? $destination['highlights']
    : [];

$experiences = is_array($destination['experiences'] ?? null)
    ? $destination['experiences']
    : [];

$mainImage = $imageUrl($destination['image'] ?? '');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Destination | ETHIOPIA ÉLITE</title>

    <link rel="stylesheet" href="/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="/assets/css/admin-destinations.css">
    <link rel="stylesheet" href="/assets/css/admin-destination-edit.css">
</head>

<body>

<div class="admin-dashboard">

    <!-- ADMIN SIDEBAR -->
    <aside class="admin-sidebar">

        <a href="/admin" class="admin-brand">
            <strong>ETHIOPIA ÉLITE</strong>
            <span>Administration</span>
        </a>

        <div class="sidebar-divider"></div>

        <span class="sidebar-label">MAIN MENU</span>

        <nav class="admin-navigation">
            <a href="/admin" class="nav-item">Dashboard</a>
            <a href="/admin/destinations" class="nav-item active">Destinations</a>
            <a href="/" class="nav-item">View Website</a>
        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-account">
                <div class="account-avatar">
                    <?= $escape(
                        strtoupper(substr(
                            (string) ($admin['name'] ?? 'A'),
                            0,
                            1
                        ))
                    ) ?>
                </div>

                <div class="account-details">
                    <strong>
                        <?= $escape($admin['name'] ?? 'Administrator') ?>
                    </strong>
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
                    Logout
                </button>
            </form>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <header class="admin-page-header">
            <div>
                <h1>Edit Destination</h1>
                <p>
                    Manage destination information, photographs,
                    videos and other content.
                </p>
            </div>

            <a href="/admin/destinations">
                Back to Destinations
            </a>
        </header>


        <?php if ($errors !== []): ?>
            <div class="admin-alert admin-alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= $escape($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>


        <!-- DESTINATION INFORMATION AND MEDIA UPLOAD FORM -->
        <section class="admin-content-card">

            <h2>Destination Information</h2>

            <p>
                Update the destination information and add new media.
                Existing photographs and videos will be preserved.
            </p>

            <form
                action="/admin/destinations/update"
                method="POST"
                enctype="multipart/form-data"
                class="admin-destination-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape(Csrf::token()) ?>"
                >

                <input
                    type="hidden"
                    name="id"
                    value="<?= $destinationId ?>"
                >


                <!-- BASIC INFORMATION -->
                <div class="form-group">
                    <label for="name">Destination Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= $escape($value('name')) ?>"
                        maxlength="180"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="category">Category</label>

                    <input
                        type="text"
                        id="category"
                        name="category"
                        value="<?= $escape($value('category')) ?>"
                        maxlength="120"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="8"
                        required
                    ><?= $escape($value('description')) ?></textarea>
                </div>


                <div class="form-group">
                    <label for="status">Publishing Status</label>

                    <select id="status" name="status" required>
                        <option
                            value="draft"
                            <?= $value('status') === 'draft' ? 'selected' : '' ?>
                        >
                            Draft
                        </option>

                        <option
                            value="published"
                            <?= $value('status') === 'published' ? 'selected' : '' ?>
                        >
                            Published
                        </option>
                    </select>
                </div>


                <hr>


                <!-- MAIN IMAGE UPLOAD -->
                <div class="form-group">
                    <h2>Main Destination Image</h2>

                    <p>
                        Select a new cover photograph only if you want
                        to replace the current main image.
                    </p>

                    <label for="image">Upload Main Image</label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <small>
                        Accepted formats: JPG, JPEG, PNG and WebP.
                        Maximum file size: 10 MB.
                    </small>
                </div>


                <hr>


                <!-- VIDEO UPLOAD -->
                <div class="form-group">
                    <h2>Add Destination Videos</h2>

                    <p>
                        You can upload multiple MP4 videos.
                        Existing videos will remain available.
                    </p>

                    <label for="videos">Select Videos</label>

                    <input
                        type="file"
                        id="videos"
                        name="videos[]"
                        accept=".mp4,video/mp4"
                        multiple
                    >

                    <small>
                        Accepted format: MP4.
                        Maximum file size per video: 200 MB.
                    </small>
                </div>


                <hr>


                <!-- CATEGORIZED PHOTO GALLERY -->
                <div class="form-group">

                    <h2>Add Destination Gallery Photographs</h2>

                    <p>
                        Select photographs for each category.
                        You can select multiple photographs per category.
                        Existing gallery photographs will not be deleted.
                    </p>

                </div>


                <div class="form-group">
                    <label for="gallery-attractions">
                        Attractions and Landmarks
                    </label>

                    <input
                        type="file"
                        id="gallery-attractions"
                        name="gallery[attractions][]"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        multiple
                    >
                </div>


                <div class="form-group">
                    <label for="gallery-nature">
                        Nature and Landscapes
                    </label>

                    <input
                        type="file"
                        id="gallery-nature"
                        name="gallery[nature][]"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        multiple
                    >
                </div>


                <div class="form-group">
                    <label for="gallery-wildlife">
                        Wildlife
                    </label>

                    <input
                        type="file"
                        id="gallery-wildlife"
                        name="gallery[wildlife][]"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        multiple
                    >
                </div>


                <div class="form-group">
                    <label for="gallery-culture">
                        Culture and Heritage
                    </label>

                    <input
                        type="file"
                        id="gallery-culture"
                        name="gallery[culture][]"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        multiple
                    >
                </div>


                <div class="form-group">
                    <label for="gallery-accommodation">
                        Accommodation and Hotels
                    </label>

                    <input
                        type="file"
                        id="gallery-accommodation"
                        name="gallery[accommodation][]"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        multiple
                    >
                </div>


                <div class="form-group">
                    <label for="gallery-food">
                        Food and Local Cuisine
                    </label>

                    <input
                        type="file"
                        id="gallery-food"
                        name="gallery[food][]"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        multiple
                    >
                </div>


                <hr>


                <!-- ADDITIONAL HIGHLIGHTS -->
                <div class="form-group">

                    <h2>Add Destination Highlights</h2>

                    <p>
                        Enter additional highlights, one per line.
                        Existing highlights will be preserved.
                    </p>

                    <label for="highlights">
                        New Highlights
                    </label>

                    <textarea
                        id="highlights"
                        name="highlights"
                        rows="5"
                        placeholder="Spectacular waterfall views&#10;Scenic photography opportunities&#10;Nearby cultural attractions"
                    ></textarea>

                </div>


                <hr>


                <!-- ADDITIONAL EXPERIENCES -->
                <div class="form-group">

                    <h2>Add Destination Experiences</h2>

                    <p>
                        Enter additional experiences, one per line.
                        Existing experiences will be preserved.
                    </p>

                    <label for="experiences">
                        New Experiences
                    </label>

                    <textarea
                        id="experiences"
                        name="experiences"
                        rows="5"
                        placeholder="Guided waterfall tour&#10;Nature photography&#10;Local cultural experience"
                    ></textarea>

                </div>


                <!-- FORM ACTIONS -->
                <div class="form-actions">

                    <button type="submit" class="admin-button-primary">
                        Save Changes
                    </button>

                    <a href="/admin/destinations">
                        Cancel
                    </a>

                </div>

            </form>

        </section>


        <!-- CURRENT MAIN DESTINATION IMAGE -->
        <section class="admin-content-card">

            <h2>Current Main Destination Image</h2>

            <?php if ($mainImage !== ''): ?>

                <div class="destination-media-preview">
                    <img
                        src="<?= $escape($mainImage) ?>"
                        alt="<?= $escape($destination['name'] ?? 'Destination') ?>"
                        loading="lazy"
                        style="width:100%;max-width:560px;height:auto;display:block;border-radius:12px;"
                    >
                </div>

            <?php else: ?>

                <p>No main destination image has been added yet.</p>

            <?php endif; ?>

        </section>


        <!-- CURRENT DESTINATION VIDEOS -->
        <section class="admin-content-card">

            <h2>Current Destination Videos</h2>

            <?php if ($videos !== []): ?>

                <div class="destination-media-grid">

                    <?php foreach ($videos as $video): ?>

                        <?php
                        $videoPath = $videoUrl($video['video_path'] ?? '');
                        ?>

                        <article class="destination-media-item">

                            <?php if ($videoPath !== ''): ?>

                                <video
                                    controls
                                    preload="metadata"
                                    style="width:100%;max-width:560px;border-radius:12px;"
                                >
                                    <source src="<?= $escape($videoPath) ?>">
                                    Your browser does not support video playback.
                                </video>

                            <?php else: ?>

                                <p>Video file path is unavailable.</p>

                            <?php endif; ?>

                            <p>
                                Video ID: <?= (int) ($video['id'] ?? 0) ?>
                            </p>

                            <p>
                                <?= (int) ($video['is_primary'] ?? 0) === 1
                                    ? 'Primary Video'
                                    : 'Additional Video' ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p>No destination videos have been added yet.</p>

            <?php endif; ?>

        </section>


        <!-- CURRENT CATEGORIZED GALLERY -->
        <section class="admin-content-card">

            <h2>Current Destination Photo Galleries</h2>

            <?php if ($galleryCategories !== []): ?>

                <?php foreach ($galleryCategories as $category): ?>

                    <div class="destination-gallery-category">

                        <h3>
                            <?= $escape($category['title'] ?? 'Gallery Category') ?>
                        </h3>

                        <?php if (!empty($category['description'])): ?>
                            <p>
                                <?= $escape($category['description']) ?>
                            </p>
                        <?php endif; ?>

                        <?php
                        $categoryImages = is_array($category['images'] ?? null)
                            ? $category['images']
                            : [];
                        ?>

                        <?php if ($categoryImages !== []): ?>

                            <div
                                class="destination-gallery-preview"
                                style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:16px;"
                            >

                                <?php foreach ($categoryImages as $galleryImage): ?>

                                    <?php
                                    $galleryImageUrl = $imageUrl(
                                        $galleryImage['image_path'] ?? ''
                                    );
                                    ?>

                                    <?php if ($galleryImageUrl !== ''): ?>

                                        <figure>
                                            <img
                                                src="<?= $escape($galleryImageUrl) ?>"
                                                alt="<?= $escape($category['title'] ?? 'Destination gallery') ?>"
                                                loading="lazy"
                                                style="width:100%;height:140px;object-fit:cover;border-radius:10px;"
                                            >

                                            <figcaption>
                                                Image ID:
                                                <?= (int) ($galleryImage['id'] ?? 0) ?>
                                            </figcaption>
                                        </figure>

                                    <?php endif; ?>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <p>No photographs in this category yet.</p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No categorized photo galleries have been added yet.</p>

            <?php endif; ?>

        </section>


        <!-- LEGACY GALLERY -->
        <section class="admin-content-card">

            <h2>Legacy Gallery Images</h2>

            <?php if ($legacyGallery !== []): ?>

                <div
                    class="destination-gallery-preview"
                    style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:16px;"
                >

                    <?php foreach ($legacyGallery as $galleryImage): ?>

                        <?php
                        $legacyImageUrl = $imageUrl(
                            $galleryImage['image_path'] ?? ''
                        );
                        ?>

                        <?php if ($legacyImageUrl !== ''): ?>

                            <figure>
                                <img
                                    src="<?= $escape($legacyImageUrl) ?>"
                                    alt="Destination gallery photograph"
                                    loading="lazy"
                                    style="width:100%;height:140px;object-fit:cover;border-radius:10px;"
                                >

                                <figcaption>
                                    Image ID:
                                    <?= (int) ($galleryImage['id'] ?? 0) ?>
                                </figcaption>
                            </figure>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p>No legacy gallery images have been added.</p>

            <?php endif; ?>

        </section>


        <!-- CURRENT HIGHLIGHTS -->
        <section class="admin-content-card">

            <h2>Current Destination Highlights</h2>

            <?php if ($highlights !== []): ?>

                <ul>
                    <?php foreach ($highlights as $highlight): ?>
                        <li>
                            <?= $escape($highlight['content'] ?? '') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php else: ?>

                <p>No destination highlights have been added yet.</p>

            <?php endif; ?>

        </section>


        <!-- CURRENT EXPERIENCES -->
        <section class="admin-content-card">

            <h2>Current Destination Experiences</h2>

            <?php if ($experiences !== []): ?>

                <ul>
                    <?php foreach ($experiences as $experience): ?>
                        <li>
                            <?= $escape($experience['content'] ?? '') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php else: ?>

                <p>No destination experiences have been added yet.</p>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>
