<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class DestinationRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Retrieve published destinations and their legacy gallery images.
     */
    public function getAll(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, name, category, description, image
             FROM destinations
             WHERE status = :status
             ORDER BY id ASC'
        );

        $statement->execute(['status' => 'published']);

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        $destinations = [];
        $destinationSlugsById = [];

        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $slug = (string) $row['slug'];

            $destinationSlugsById[$id] = $slug;

        $destinations[$slug] = [
            'id' => $id,
            'slug' => $slug,
            'name' => (string) $row['name'],
            'category' => (string) $row['category'],
            'description' => (string) $row['description'],
            'image' => (string) $row['image'],
            'gallery' => [],
        ];
        }

        $galleryStatement = $this->pdo->query(
            'SELECT destination_id, image_path
             FROM destination_legacy_gallery
             ORDER BY destination_id ASC, sort_order ASC, id ASC'
        );

        foreach ($galleryStatement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $id = (int) $row['destination_id'];

            if (isset($destinationSlugsById[$id])) {
                $slug = $destinationSlugsById[$id];
                $destinations[$slug]['gallery'][] =
                    (string) $row['image_path'];
            }
        }

        /*
         * APPROVED DESTINATION TOUR PRICES
         *
         * Only published, approved tours/packages and their
         * currently valid approved prices are displayed.
         *
         * When a destination has multiple approved prices,
         * use its lowest available starting price.
         */

$priceStatement = $this->pdo->query(
    "SELECT
        s.destination_id,
        sp.amount,
        sp.currency,
        sp.pricing_unit
     FROM services s
     INNER JOIN service_prices sp
        ON sp.service_id = s.id
     WHERE s.destination_id IS NOT NULL
       AND s.status = 'approved'
       AND s.service_type IN ('tour', 'package')
       AND sp.status = 'approved'
       AND sp.valid_from <= CURDATE()
       AND (
            sp.valid_until IS NULL
            OR sp.valid_until >= CURDATE()
       )
     ORDER BY
        s.destination_id ASC,
        sp.amount ASC,
        sp.id ASC"
);
        $destinationsWithPrices = [];

        foreach ($priceStatement->fetchAll(PDO::FETCH_ASSOC) as $priceRow) {
            $destinationId = (int) $priceRow['destination_id'];

            if (
                !isset($destinationSlugsById[$destinationId]) ||
                isset($destinationsWithPrices[$destinationId])
            ) {
                continue;
            }

            $slug = $destinationSlugsById[$destinationId];

            $pricingUnit = (string) $priceRow['pricing_unit'];

            $unitLabels = [
                'per_person' => 'person',
                'per_group' => 'group',
                'per_day' => 'day',
                'per_night' => 'night',
            ];

            $destinations[$slug]['starting_price'] =
                (float) $priceRow['amount'];

            $destinations[$slug]['currency'] =
                strtoupper((string) $priceRow['currency']);

            $destinations[$slug]['price_unit'] =
                $unitLabels[$pricingUnit] ?? $pricingUnit;

            $destinationsWithPrices[$destinationId] = true;
        }

        return $destinations;
    }


/**
 * Retrieve published destinations with their experiences.
 *
 * @return array<string, array<string, mixed>>
 */
public function getAllWithExperiences(): array
{
    $destinations = $this->getAll();

    $statement = $this->pdo->prepare(
        'SELECT d.slug, e.content
         FROM destinations d
         INNER JOIN destination_experiences e
            ON e.destination_id = d.id
         WHERE d.status = :status
         ORDER BY d.id ASC, e.sort_order ASC, e.id ASC'
    );

    $statement->execute([
        'status' => 'published',
    ]);

    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $slug = (string) $row['slug'];

        if (isset($destinations[$slug])) {
            $destinations[$slug]['experiences'][] =
                (string) $row['content'];
        }
    }

    foreach ($destinations as &$destination) {
        $destination['experiences'] ??= [];
    }

    unset($destination);

    return $destinations;
}


    /**
     * Retrieve administrator destination list.
     */
    public function getAdminList(
        string $search = '',
        string $status = '',
        int $limit = 10,
        int $offset = 0
    ): array {
        $limit = max(1, min($limit, 100));
        $offset = max(0, $offset);

        $conditions = [];
        $parameters = [];

        if (trim($search) !== '') {
            $conditions[] = '(
                name LIKE :search_name
                OR slug LIKE :search_slug
                OR category LIKE :search_category
            )';

            $term = '%' . trim($search) . '%';

            $parameters['search_name'] = $term;
            $parameters['search_slug'] = $term;
            $parameters['search_category'] = $term;
        }

        if (in_array($status, ['published', 'draft'], true)) {
            $conditions[] = 'status = :status';
            $parameters['status'] = $status;
        }

        $where = $conditions
            ? 'WHERE ' . implode(' AND ', $conditions)
            : '';

        $statement = $this->pdo->prepare(
            "SELECT
                id, slug, name, category, description,
                image, status, created_at, updated_at
             FROM destinations
             $where
             ORDER BY updated_at DESC, id DESC
             LIMIT :limit OFFSET :offset"
        );

        foreach ($parameters as $key => $value) {
            $statement->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }

        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count administrator destination results.
     */
    public function countAdminList(
        string $search = '',
        string $status = ''
    ): int {
        $conditions = [];
        $parameters = [];

        if (trim($search) !== '') {
            $conditions[] = '(
                name LIKE :search_name
                OR slug LIKE :search_slug
                OR category LIKE :search_category
            )';

            $term = '%' . trim($search) . '%';

            $parameters['search_name'] = $term;
            $parameters['search_slug'] = $term;
            $parameters['search_category'] = $term;
        }

        if (in_array($status, ['published', 'draft'], true)) {
            $conditions[] = 'status = :status';
            $parameters['status'] = $status;
        }

        $where = $conditions
            ? 'WHERE ' . implode(' AND ', $conditions)
            : '';

        $statement = $this->pdo->prepare(
            "SELECT COUNT(*) FROM destinations $where"
        );

        $statement->execute($parameters);

        return (int) $statement->fetchColumn();
    }

    /**
     * Retrieve destination totals.
     */
    public function getAdminCounts(): array
    {
        $statement = $this->pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) AS published,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) AS drafts
             FROM destinations"
        );

        $counts = $statement->fetch(PDO::FETCH_ASSOC);

        return [
            'total' => (int) ($counts['total'] ?? 0),
            'published' => (int) ($counts['published'] ?? 0),
            'drafts' => (int) ($counts['drafts'] ?? 0),
        ];
    }

    /**
     * Create a destination.
     */
    public function create(array $data): int
    {
        $name = trim((string) ($data['name'] ?? ''));
        $slug = trim((string) ($data['slug'] ?? ''));
        $category = trim((string) ($data['category'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $image = trim((string) ($data['image'] ?? ''));

        $status = (string) ($data['status'] ?? 'draft');

        if (!in_array($status, ['draft', 'published'], true)) {
            $status = 'draft';
        }

        if (
            $name === '' ||
            $slug === '' ||
            $category === '' ||
            $description === ''
        ) {
            throw new \InvalidArgumentException(
                'Destination name, slug, category, and description are required.'
            );
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO destinations (
                slug, name, category, description,
                image, status, created_at, updated_at
            ) VALUES (
                :slug, :name, :category, :description,
                :image, :status, NOW(), NOW()
            )'
        );

        $statement->execute([
            'slug' => $slug,
            'name' => $name,
            'category' => $category,
            'description' => $description,
            'image' => $image,
            'status' => $status,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update an existing destination.
     */
    public function update(int $id, array $data): bool
    {
        if ($id <= 0 || $this->findById($id) === null) {
            return false;
        }

        $name = trim((string) ($data['name'] ?? ''));
        $slug = trim((string) ($data['slug'] ?? ''));
        $category = trim((string) ($data['category'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));

        $status = (string) ($data['status'] ?? 'draft');

        $image = array_key_exists('image', $data)
            ? trim((string) $data['image'])
            : null;

        if (
            $name === '' ||
            $slug === '' ||
            $category === '' ||
            $description === ''
        ) {
            throw new \InvalidArgumentException(
                'Destination name, slug, category, and description are required.'
            );
        }

        if (!in_array($status, ['draft', 'published'], true)) {
            throw new \InvalidArgumentException(
                'Invalid destination publishing status.'
            );
        }

        $sql = 'UPDATE destinations
                SET slug = :slug,
                    name = :name,
                    category = :category,
                    description = :description,
                    status = :status,
                    updated_at = NOW()';

        $parameters = [
            'id' => $id,
            'slug' => $slug,
            'name' => $name,
            'category' => $category,
            'description' => $description,
            'status' => $status,
        ];

        if ($image !== null) {
            $sql .= ', image = :image';
            $parameters['image'] = $image;
        }

        $sql .= ' WHERE id = :id';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return true;
    }

    /**
     * Check whether a slug is already in use.
     */
    public function slugExists(string $slug, int $excludeId = 0): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*)
             FROM destinations
             WHERE slug = :slug
               AND id != :exclude_id'
        );

        $statement->execute([
            'slug' => $slug,
            'exclude_id' => max(0, $excludeId),
        ]);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * Delete a destination.
     *
     * Related records with cascading foreign keys are deleted by MySQL.
     */
    public function delete(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'DELETE FROM destinations WHERE id = :id'
        );

        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    /**
     * Find a destination by ID.
     */
    public function findById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT
                id, slug, name, category, description,
                image, status, created_at, updated_at
             FROM destinations
             WHERE id = :id
             LIMIT 1'
        );

        $statement->execute(['id' => $id]);

        $destination = $statement->fetch(PDO::FETCH_ASSOC);

        return $destination === false ? null : $destination;
    }


    

    /**
     * Retrieve a destination and all related media for administration.
     *
     * Includes unpublished destinations, media record IDs,
     * categorized gallery images, highlights, and experiences.
     */
    public function findAdminById(int $id): ?array
    {
        $destination = $this->findById($id);

        if ($destination === null) {
            return null;
        }

        // Destination videos.
        $videoStatement = $this->pdo->prepare(
            'SELECT id, video_path, is_primary, sort_order
             FROM destination_videos
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $videoStatement->execute(['destination_id' => $id]);

        $destination['videos'] = $videoStatement->fetchAll(PDO::FETCH_ASSOC);

        // Legacy gallery images.
        $legacyStatement = $this->pdo->prepare(
            'SELECT id, image_path, sort_order
             FROM destination_legacy_gallery
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $legacyStatement->execute(['destination_id' => $id]);

        $destination['legacy_gallery'] =
            $legacyStatement->fetchAll(PDO::FETCH_ASSOC);

        // Gallery categories.
        $categoryStatement = $this->pdo->prepare(
            'SELECT id, category_key, title, description, sort_order
             FROM destination_gallery_categories
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $categoryStatement->execute(['destination_id' => $id]);

        $categories = $categoryStatement->fetchAll(PDO::FETCH_ASSOC);

        // Gallery images belonging to each category.
        $imageStatement = $this->pdo->prepare(
            'SELECT id, gallery_category_id, image_path, sort_order
             FROM destination_gallery_images
             WHERE gallery_category_id = :category_id
             ORDER BY sort_order ASC, id ASC'
        );

        foreach ($categories as &$category) {
            $imageStatement->execute([
                'category_id' => (int) $category['id'],
            ]);

            $category['images'] =
                $imageStatement->fetchAll(PDO::FETCH_ASSOC);
        }

        unset($category);

        $destination['gallery_categories'] = $categories;

        // Destination highlights.
        $highlightStatement = $this->pdo->prepare(
            'SELECT id, content, sort_order
             FROM destination_highlights
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $highlightStatement->execute(['destination_id' => $id]);

        $destination['highlights'] =
            $highlightStatement->fetchAll(PDO::FETCH_ASSOC);

        // Destination experiences.
        $experienceStatement = $this->pdo->prepare(
            'SELECT id, content, sort_order
             FROM destination_experiences
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $experienceStatement->execute(['destination_id' => $id]);

        $destination['experiences'] =
            $experienceStatement->fetchAll(PDO::FETCH_ASSOC);

        return $destination;
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, name, category, description, image
             FROM destinations
             WHERE slug = :slug
               AND status = :status
             LIMIT 1'
        );

        $statement->execute([
            'slug' => $slug,
            'status' => 'published',
        ]);

        $destination = $statement->fetch(PDO::FETCH_ASSOC);

        if ($destination === false) {
            return null;
        }

        $destinationId = (int) $destination['id'];

        $videoStatement = $this->pdo->prepare(
            'SELECT video_path, is_primary
             FROM destination_videos
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $videoStatement->execute([
            'destination_id' => $destinationId,
        ]);

        $videoRows = $videoStatement->fetchAll(PDO::FETCH_ASSOC);

        $primaryVideo = '';
        $videos = [];

        foreach ($videoRows as $row) {
            $path = (string) $row['video_path'];
            $videos[] = $path;

            if ((int) $row['is_primary'] === 1) {
                $primaryVideo = $path;
            }
        }

        $legacyStatement = $this->pdo->prepare(
            'SELECT image_path
             FROM destination_legacy_gallery
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $legacyStatement->execute([
            'destination_id' => $destinationId,
        ]);

        $legacyGallery = array_map(
            static fn (array $row): string => (string) $row['image_path'],
            $legacyStatement->fetchAll(PDO::FETCH_ASSOC)
        );

        $categoryStatement = $this->pdo->prepare(
            'SELECT id, category_key, title, description
             FROM destination_gallery_categories
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $categoryStatement->execute([
            'destination_id' => $destinationId,
        ]);

        $categoryRows = $categoryStatement->fetchAll(PDO::FETCH_ASSOC);

        $galleryCategories = [];
        $categoryIds = [];

        foreach ($categoryRows as $row) {
            $categoryId = (int) $row['id'];
            $categoryKey = (string) $row['category_key'];

            $galleryCategories[$categoryKey] = [
                'title' => (string) $row['title'],
                'description' => (string) $row['description'],
                'images' => [],
            ];

            $categoryIds[] = $categoryId;
        }

        if ($categoryIds !== []) {
            $placeholders = implode(
                ',',
                array_fill(0, count($categoryIds), '?')
            );

            $imageStatement = $this->pdo->prepare(
                "SELECT gallery_category_id, image_path
                 FROM destination_gallery_images
                 WHERE gallery_category_id IN ($placeholders)
                 ORDER BY sort_order ASC, id ASC"
            );

            $imageStatement->execute($categoryIds);

            $categoryKeyById = [];

            foreach ($categoryRows as $row) {
                $categoryKeyById[(int) $row['id']] =
                    (string) $row['category_key'];
            }

            foreach ($imageStatement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $categoryId = (int) $row['gallery_category_id'];

                if (isset($categoryKeyById[$categoryId])) {
                    $key = $categoryKeyById[$categoryId];

                    $galleryCategories[$key]['images'][] =
                        (string) $row['image_path'];
                }
            }
        }

        $highlightStatement = $this->pdo->prepare(
            'SELECT content
             FROM destination_highlights
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $highlightStatement->execute([
            'destination_id' => $destinationId,
        ]);

        $highlights = array_map(
            static fn (array $row): string => (string) $row['content'],
            $highlightStatement->fetchAll(PDO::FETCH_ASSOC)
        );

        $experienceStatement = $this->pdo->prepare(
            'SELECT content
             FROM destination_experiences
             WHERE destination_id = :destination_id
             ORDER BY sort_order ASC, id ASC'
        );

        $experienceStatement->execute([
            'destination_id' => $destinationId,
        ]);

        $experiences = array_map(
            static fn (array $row): string => (string) $row['content'],
            $experienceStatement->fetchAll(PDO::FETCH_ASSOC)
        );

        return [
            'id' => $destinationId,
            'slug' => (string) $destination['slug'],
            'name' => (string) $destination['name'],
            'category' => (string) $destination['category'],
            'description' => (string) $destination['description'],
            'image' => (string) $destination['image'],
            'video' => $primaryVideo,
            'videos' => $videos,
            'gallery' => $legacyGallery,
            'gallery_categories' => $galleryCategories,
            'highlights' => $highlights,
            'experiences' => $experiences,
        ];
    }
}
