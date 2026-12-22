<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__, 2));

require_once BASE_PATH . '/vendor/autoload.php';

use App\Core\Database;
use App\Core\Env;

Env::load(BASE_PATH . '/.env');

if (PHP_SAPI !== 'cli') {
    exit("This importer can only run from the command line.\n");
}

$destinations = require BASE_PATH . '/config/destinations.php';

if (!is_array($destinations)) {
    throw new RuntimeException('Destination configuration is invalid.');
}

$pdo = Database::connection();

$insertDestination = $pdo->prepare(
    'INSERT INTO destinations
        (slug, name, category, description, image)
     VALUES
        (:slug, :name, :category, :description, :image)
     ON DUPLICATE KEY UPDATE
        name = VALUES(name),
        category = VALUES(category),
        description = VALUES(description),
        image = VALUES(image)'
);

$findDestination = $pdo->prepare(
    'SELECT id FROM destinations WHERE slug = :slug'
);

$deleteStatements = [
    'videos' => $pdo->prepare(
        'DELETE FROM destination_videos WHERE destination_id = :id'
    ),
    'legacy_gallery' => $pdo->prepare(
        'DELETE FROM destination_legacy_gallery WHERE destination_id = :id'
    ),
    'categories' => $pdo->prepare(
        'DELETE FROM destination_gallery_categories WHERE destination_id = :id'
    ),
    'highlights' => $pdo->prepare(
        'DELETE FROM destination_highlights WHERE destination_id = :id'
    ),
    'experiences' => $pdo->prepare(
        'DELETE FROM destination_experiences WHERE destination_id = :id'
    ),
];

$insertVideo = $pdo->prepare(
    'INSERT INTO destination_videos
        (destination_id, video_path, is_primary, sort_order)
     VALUES
        (:destination_id, :video_path, :is_primary, :sort_order)'
);

$insertLegacyImage = $pdo->prepare(
    'INSERT INTO destination_legacy_gallery
        (destination_id, image_path, sort_order)
     VALUES
        (:destination_id, :image_path, :sort_order)'
);

$insertCategory = $pdo->prepare(
    'INSERT INTO destination_gallery_categories
        (destination_id, category_key, title, description, sort_order)
     VALUES
        (:destination_id, :category_key, :title, :description, :sort_order)'
);

$insertCategoryImage = $pdo->prepare(
    'INSERT INTO destination_gallery_images
        (gallery_category_id, image_path, sort_order)
     VALUES
        (:gallery_category_id, :image_path, :sort_order)'
);

$insertHighlight = $pdo->prepare(
    'INSERT INTO destination_highlights
        (destination_id, content, sort_order)
     VALUES
        (:destination_id, :content, :sort_order)'
);

$insertExperience = $pdo->prepare(
    'INSERT INTO destination_experiences
        (destination_id, content, sort_order)
     VALUES
        (:destination_id, :content, :sort_order)'
);

$imported = 0;

try {
    $pdo->beginTransaction();

    foreach ($destinations as $slug => $destination) {
        if (
            !is_string($slug) ||
            !is_array($destination) ||
            !isset(
                $destination['name'],
                $destination['category'],
                $destination['description'],
                $destination['image']
            )
        ) {
            throw new RuntimeException(
                'Invalid destination record: ' . (string) $slug
            );
        }

        $insertDestination->execute([
            'slug' => $slug,
            'name' => $destination['name'],
            'category' => $destination['category'],
            'description' => $destination['description'],
            'image' => $destination['image'],
        ]);

        $findDestination->execute(['slug' => $slug]);

        $destinationId = $findDestination->fetchColumn();

        if ($destinationId === false) {
            throw new RuntimeException(
                'Unable to retrieve destination ID: ' . $slug
            );
        }

        $destinationId = (int) $destinationId;

        // Remove previously imported child records.
        foreach ($deleteStatements as $statement) {
            $statement->execute(['id' => $destinationId]);
        }

        // Import primary and additional videos without duplicates.
        $videos = [];
        $primaryVideo = $destination['video'] ?? null;

        if (is_string($primaryVideo) && $primaryVideo !== '') {
            $videos[] = [
                'path' => $primaryVideo,
                'primary' => 1,
            ];
        }

        $additionalVideos = $destination['videos'] ?? [];

        if (!is_array($additionalVideos)) {
            throw new RuntimeException(
                'Invalid videos array for destination: ' . $slug
            );
        }

        foreach ($additionalVideos as $video) {
            if (!is_string($video) || $video === '') {
                continue;
            }

            $videos[] = [
                'path' => $video,
                'primary' => 0,
            ];
        }

        $seenVideos = [];

        foreach ($videos as $index => $video) {
            if (isset($seenVideos[$video['path']])) {
                continue;
            }

            $seenVideos[$video['path']] = true;

            $insertVideo->execute([
                'destination_id' => $destinationId,
                'video_path' => $video['path'],
                'is_primary' => $video['primary'],
                'sort_order' => $index,
            ]);
        }

        // Import the original flat gallery.
        $legacyGallery = $destination['gallery'] ?? [];

        if (!is_array($legacyGallery)) {
            throw new RuntimeException(
                'Invalid legacy gallery for destination: ' . $slug
            );
        }

        foreach ($legacyGallery as $index => $image) {
            $insertLegacyImage->execute([
                'destination_id' => $destinationId,
                'image_path' => $image,
                'sort_order' => $index,
            ]);
        }

        // Import categorized galleries.
        $categories = $destination['gallery_categories'] ?? [];

        if (!is_array($categories)) {
            throw new RuntimeException(
                'Invalid gallery categories for destination: ' . $slug
            );
        }

        foreach ($categories as $categoryKey => $category) {
            if (
                !is_string($categoryKey) ||
                !is_array($category) ||
                !isset($category['title'], $category['description'])
            ) {
                throw new RuntimeException(
                    'Invalid gallery category for destination: ' . $slug
                );
            }

            $insertCategory->execute([
                'destination_id' => $destinationId,
                'category_key' => $categoryKey,
                'title' => $category['title'],
                'description' => $category['description'],
                'sort_order' => count(
                    array_slice($categories, 0, array_search(
                        $categoryKey,
                        array_keys($categories),
                        true
                    ), true)
                ),
            ]);

            $categoryId = (int) $pdo->lastInsertId();

            $images = $category['images'] ?? [];

            if (!is_array($images)) {
                throw new RuntimeException(
                    'Invalid category images for destination: ' . $slug
                );
            }

            foreach ($images as $index => $image) {
                $insertCategoryImage->execute([
                    'gallery_category_id' => $categoryId,
                    'image_path' => $image,
                    'sort_order' => $index,
                ]);
            }
        }

        // Import highlights.
        $highlights = $destination['highlights'] ?? [];

        if (!is_array($highlights)) {
            throw new RuntimeException(
                'Invalid highlights for destination: ' . $slug
            );
        }

        foreach ($highlights as $index => $highlight) {
            $insertHighlight->execute([
                'destination_id' => $destinationId,
                'content' => $highlight,
                'sort_order' => $index,
            ]);
        }

        // Import experiences.
        $experiences = $destination['experiences'] ?? [];

        if (!is_array($experiences)) {
            throw new RuntimeException(
                'Invalid experiences for destination: ' . $slug
            );
        }

        foreach ($experiences as $index => $experience) {
            $insertExperience->execute([
                'destination_id' => $destinationId,
                'content' => $experience,
                'sort_order' => $index,
            ]);
        }

        $imported++;
    }

    $pdo->commit();

    echo "DESTINATION IMPORT SUCCESSFUL\n";
    echo "Destinations imported: {$imported}\n";

} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(
        STDERR,
        "DESTINATION IMPORT FAILED\n" .
        $exception->getMessage() . "\n"
    );

    exit(1);
}
