<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;
use RuntimeException;

final class DestinationMediaRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Update the main destination cover image.
     */
    public function setCoverImage(int $destinationId, string $filename): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE destinations
             SET image = :image, updated_at = NOW()
             WHERE id = :destination_id'
        );

        $statement->execute([
            'image' => $filename,
            'destination_id' => $destinationId,
        ]);

        if ($statement->rowCount() === 0) {
            $check = $this->pdo->prepare(
                'SELECT id FROM destinations WHERE id = :id'
            );

            $check->execute(['id' => $destinationId]);

            if ($check->fetchColumn() === false) {
                throw new RuntimeException(
                    'Destination does not exist.'
                );
            }
        }
    }

    /**
     * Add a destination video.
     */
    public function addVideo(
        int $destinationId,
        string $filename,
        bool $primary = false,
        int $sortOrder = 0
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO destination_videos (
                destination_id,
                video_path,
                is_primary,
                sort_order
            ) VALUES (
                :destination_id,
                :video_path,
                :is_primary,
                :sort_order
            )'
        );

        $statement->execute([
            'destination_id' => $destinationId,
            'video_path' => $filename,
            'is_primary' => $primary ? 1 : 0,
            'sort_order' => max(0, $sortOrder),
        ]);
    }

    /**
     * Find or create a destination gallery category.
     */
    public function getOrCreateGalleryCategory(
        int $destinationId,
        string $categoryKey,
        string $title,
        string $description = '',
        int $sortOrder = 0
    ): int {
        $statement = $this->pdo->prepare(
            'SELECT id
             FROM destination_gallery_categories
             WHERE destination_id = :destination_id
               AND category_key = :category_key
             LIMIT 1'
        );

        $statement->execute([
            'destination_id' => $destinationId,
            'category_key' => $categoryKey,
        ]);

        $existingId = $statement->fetchColumn();

        if ($existingId !== false) {
            return (int) $existingId;
        }

        $insert = $this->pdo->prepare(
            'INSERT INTO destination_gallery_categories (
                destination_id,
                category_key,
                title,
                description,
                sort_order
            ) VALUES (
                :destination_id,
                :category_key,
                :title,
                :description,
                :sort_order
            )'
        );

        $insert->execute([
            'destination_id' => $destinationId,
            'category_key' => $categoryKey,
            'title' => $title,
            'description' => $description,
            'sort_order' => max(0, $sortOrder),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Add an image to a categorized destination gallery.
     */
    public function addGalleryImage(
        int $categoryId,
        string $filename,
        int $sortOrder = 0
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO destination_gallery_images (
                gallery_category_id,
                image_path,
                sort_order
            ) VALUES (
                :category_id,
                :image_path,
                :sort_order
            )'
        );

        $statement->execute([
            'category_id' => $categoryId,
            'image_path' => $filename,
            'sort_order' => max(0, $sortOrder),
        ]);
    }

    /**
     * Add a legacy gallery image for backward compatibility.
     */
    public function addLegacyGalleryImage(
        int $destinationId,
        string $filename,
        int $sortOrder = 0
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO destination_legacy_gallery (
                destination_id,
                image_path,
                sort_order
            ) VALUES (
                :destination_id,
                :image_path,
                :sort_order
            )'
        );

        $statement->execute([
            'destination_id' => $destinationId,
            'image_path' => $filename,
            'sort_order' => max(0, $sortOrder),
        ]);
    }

    /**
     * Add a destination highlight.
     */
    public function addHighlight(
        int $destinationId,
        string $content,
        int $sortOrder = 0
    ): void {
        $content = trim($content);

        if ($content === '') {
            return;
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO destination_highlights (
                destination_id,
                content,
                sort_order
            ) VALUES (
                :destination_id,
                :content,
                :sort_order
            )'
        );

        $statement->execute([
            'destination_id' => $destinationId,
            'content' => $content,
            'sort_order' => max(0, $sortOrder),
        ]);
    }

    /**
     * Add a destination experience.
     */
    public function addExperience(
        int $destinationId,
        string $content,
        int $sortOrder = 0
    ): void {
        $content = trim($content);

        if ($content === '') {
            return;
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO destination_experiences (
                destination_id,
                content,
                sort_order
            ) VALUES (
                :destination_id,
                :content,
                :sort_order
            )'
        );

        $statement->execute([
            'destination_id' => $destinationId,
            'content' => $content,
            'sort_order' => max(0, $sortOrder),
        ]);
    }
}
