<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use InvalidArgumentException;
use PDO;

final class ExperienceRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Retrieve experiences for the administrator.
     */
    public function getAdminList(
        string $search = '',
        int $destinationId = 0,
        int $limit = 20,
        int $offset = 0
    ): array {
        $limit = max(1, min(100, $limit));
        $offset = max(0, $offset);

        $conditions = [];
        $parameters = [];

        if (trim($search) !== '') {
            $conditions[] = '(e.content LIKE :search OR d.name LIKE :search_name OR d.slug LIKE :search_slug)';
            $term = '%' . trim($search) . '%';

            $parameters['search'] = $term;
            $parameters['search_name'] = $term;
            $parameters['search_slug'] = $term;
        }

        if ($destinationId > 0) {
            $conditions[] = 'e.destination_id = :destination_id';
            $parameters['destination_id'] = $destinationId;
        }

        $where = $conditions === []
            ? ''
            : 'WHERE ' . implode(' AND ', $conditions);

        $sql = "
            SELECT
                e.id,
                e.destination_id,
                e.content,
                e.sort_order,
                d.name AS destination_name,
                d.slug AS destination_slug,
                d.status AS destination_status
            FROM destination_experiences e
            INNER JOIN destinations d
                ON d.id = e.destination_id
            {$where}
            ORDER BY d.name ASC, e.sort_order ASC, e.id ASC
            LIMIT {$limit} OFFSET {$offset}
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count experiences matching the administrator's filters.
     */
    public function countAdminList(
        string $search = '',
        int $destinationId = 0
    ): int {
        $conditions = [];
        $parameters = [];

        if (trim($search) !== '') {
            $conditions[] = '(e.content LIKE :search OR d.name LIKE :search_name OR d.slug LIKE :search_slug)';
            $term = '%' . trim($search) . '%';

            $parameters['search'] = $term;
            $parameters['search_name'] = $term;
            $parameters['search_slug'] = $term;
        }

        if ($destinationId > 0) {
            $conditions[] = 'e.destination_id = :destination_id';
            $parameters['destination_id'] = $destinationId;
        }

        $where = $conditions === []
            ? ''
            : 'WHERE ' . implode(' AND ', $conditions);

        $statement = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM destination_experiences e
            INNER JOIN destinations d
                ON d.id = e.destination_id
            {$where}
        ");

        $statement->execute($parameters);

        return (int) $statement->fetchColumn();
    }

    /**
     * Retrieve overview statistics.
     */
    public function getAdminCounts(): array
    {
        $statement = $this->pdo->query("
            SELECT
                COUNT(*) AS total_experiences,
                COUNT(DISTINCT destination_id) AS destinations_with_experiences
            FROM destination_experiences
        ");

        $counts = $statement->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total_experiences' =>
                (int) ($counts['total_experiences'] ?? 0),

            'destinations_with_experiences' =>
                (int) ($counts['destinations_with_experiences'] ?? 0),
        ];
    }

    /**
     * Retrieve destinations for the experience form.
     */
    public function getDestinationsForSelect(): array
    {
        $statement = $this->pdo->query("
            SELECT id, name, slug, status
            FROM destinations
            ORDER BY name ASC
        ");

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve one experience.
     */
    public function findById(int $id): ?array
    {
        if ($id < 1) {
            return null;
        }

        $statement = $this->pdo->prepare("
            SELECT
                e.id,
                e.destination_id,
                e.content,
                e.sort_order,
                d.name AS destination_name,
                d.slug AS destination_slug
            FROM destination_experiences e
            INNER JOIN destinations d
                ON d.id = e.destination_id
            WHERE e.id = :id
            LIMIT 1
        ");

        $statement->execute(['id' => $id]);

        $experience = $statement->fetch(PDO::FETCH_ASSOC);

        return $experience ?: null;
    }

    /**
     * Create an experience.
     */
    public function create(
        int $destinationId,
        string $content,
        int $sortOrder = 0
    ): int {
        $content = trim($content);

        if ($destinationId < 1) {
            throw new InvalidArgumentException(
                'Please select a valid destination.'
            );
        }

        if ($content === '') {
            throw new InvalidArgumentException(
                'Experience description is required.'
            );
        }

        $statement = $this->pdo->prepare("
            INSERT INTO destination_experiences
                (destination_id, content, sort_order)
            VALUES
                (:destination_id, :content, :sort_order)
        ");

        $statement->execute([
            'destination_id' => $destinationId,
            'content' => $content,
            'sort_order' => max(0, $sortOrder),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update an existing experience.
     */
    public function update(
        int $id,
        int $destinationId,
        string $content,
        int $sortOrder = 0
    ): bool {
        $content = trim($content);

        if ($id < 1 || $destinationId < 1 || $content === '') {
            throw new InvalidArgumentException(
                'Please provide a valid destination and experience description.'
            );
        }

        $statement = $this->pdo->prepare("
            UPDATE destination_experiences
            SET
                destination_id = :destination_id,
                content = :content,
                sort_order = :sort_order
            WHERE id = :id
        ");

        $statement->execute([
            'id' => $id,
            'destination_id' => $destinationId,
            'content' => $content,
            'sort_order' => max(0, $sortOrder),
        ]);

        return $statement->rowCount() > 0
            || $this->findById($id) !== null;
    }

    /**
     * Delete one experience.
     */
    public function delete(int $id): bool
    {
        if ($id < 1) {
            return false;
        }

        $statement = $this->pdo->prepare("
            DELETE FROM destination_experiences
            WHERE id = :id
        ");

        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}