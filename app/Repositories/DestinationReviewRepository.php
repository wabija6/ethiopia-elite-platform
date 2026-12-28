<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class DestinationReviewRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Retrieve the public rating summary for a destination.
     *
     * Only approved reviews contribute to public ratings.
     */
    public function getRatingSummary(int $destinationId): array
    {
        $summary = [
            'average' => 0.0,
            'total' => 0,
            'distribution' => [
                5 => 0,
                4 => 0,
                3 => 0,
                2 => 0,
                1 => 0,
            ],
        ];

        if ($destinationId <= 0) {
            return $summary;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                COUNT(*) AS total,
                AVG(rating) AS average,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) AS five_stars,
                SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) AS four_stars,
                SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) AS three_stars,
                SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) AS two_stars,
                SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) AS one_star
             FROM destination_reviews
             WHERE destination_id = :destination_id
               AND status = 'approved'"
        );

        $statement->execute([
            'destination_id' => $destinationId,
        ]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return $summary;
        }

        $summary['total'] = (int) ($row['total'] ?? 0);
        $summary['average'] = round(
            (float) ($row['average'] ?? 0),
            1
        );

        $summary['distribution'] = [
            5 => (int) ($row['five_stars'] ?? 0),
            4 => (int) ($row['four_stars'] ?? 0),
            3 => (int) ($row['three_stars'] ?? 0),
            2 => (int) ($row['two_stars'] ?? 0),
            1 => (int) ($row['one_star'] ?? 0),
        ];

        return $summary;
    }

    /**
     * Retrieve approved reviews for public display.
     */
    public function getApprovedReviews(
        int $destinationId,
        int $limit = 6,
        int $offset = 0
    ): array {
        if ($destinationId <= 0) {
            return [];
        }

        $limit = max(1, min($limit, 50));
        $offset = max(0, $offset);

        $statement = $this->pdo->prepare(
            "SELECT
                r.id,
                r.rating,
                r.title,
                r.review,
                r.is_verified_visit,
                r.created_at,
                u.name AS reviewer_name
             FROM destination_reviews r
             INNER JOIN users u
                ON u.id = r.user_id
             WHERE r.destination_id = :destination_id
               AND r.status = 'approved'
               AND u.status = 'active'
             ORDER BY r.created_at DESC, r.id DESC
             LIMIT :limit OFFSET :offset"
        );

        $statement->bindValue(
            ':destination_id',
            $destinationId,
            PDO::PARAM_INT
        );

        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve a customer's review for a destination.
     */
    public function findByDestinationAndUser(
        int $destinationId,
        int $userId
    ): ?array {
        if ($destinationId <= 0 || $userId <= 0) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT
                id,
                destination_id,
                user_id,
                rating,
                title,
                review,
                status,
                is_verified_visit,
                created_at,
                updated_at
             FROM destination_reviews
             WHERE destination_id = :destination_id
               AND user_id = :user_id
             LIMIT 1'
        );

        $statement->execute([
            'destination_id' => $destinationId,
            'user_id' => $userId,
        ]);

        $review = $statement->fetch(PDO::FETCH_ASSOC);

        return $review === false ? null : $review;
    }

    /**
     * Create or update a customer's review.
     *
     * Every new or edited review returns to pending moderation.
     */
    public function saveCustomerReview(
        int $destinationId,
        int $userId,
        int $rating,
        string $title,
        string $review
    ): bool {
        if (
            $destinationId <= 0 ||
            $userId <= 0 ||
            $rating < 1 ||
            $rating > 5
        ) {
            return false;
        }

        $title = trim($title);
        $review = trim($review);

        if (
            $title === '' ||
            mb_strlen($title) > 180 ||
            $review === '' ||
            mb_strlen($review) > 5000
        ) {
            return false;
        }

        $statement = $this->pdo->prepare(
            "INSERT INTO destination_reviews (
                destination_id,
                user_id,
                rating,
                title,
                review,
                status
            ) VALUES (
                :destination_id,
                :user_id,
                :rating,
                :title,
                :review,
                'pending'
            )
            ON DUPLICATE KEY UPDATE
                rating = VALUES(rating),
                title = VALUES(title),
                review = VALUES(review),
                status = 'pending',
                moderated_by = NULL,
                moderated_at = NULL,
                moderation_notes = NULL,
                updated_at = CURRENT_TIMESTAMP"
        );

        return $statement->execute([
            'destination_id' => $destinationId,
            'user_id' => $userId,
            'rating' => $rating,
            'title' => $title,
            'review' => $review,
        ]);
    }


/**
 * Retrieve all reviews submitted by one customer.
 *
 * Supports filtering by pending, approved or rejected status.
 */
public function getCustomerReviews(
    int $userId,
    string $status = '',
    int $limit = 20,
    int $offset = 0
): array {
    if ($userId <= 0) {
        return [];
    }

    $limit = max(1, min($limit, 100));
    $offset = max(0, $offset);

    $conditions = ['r.user_id = :user_id'];
    $parameters = ['user_id' => $userId];

    if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
        $conditions[] = 'r.status = :status';
        $parameters['status'] = $status;
    }

    $where = implode(' AND ', $conditions);

    $statement = $this->pdo->prepare(
        "SELECT
            r.id,
            r.destination_id,
            r.user_id,
            r.rating,
            r.title,
            r.review,
            r.status,
            r.moderation_notes,
            r.moderated_at,
            r.created_at,
            r.updated_at,
            d.name AS destination_name,
            d.slug AS destination_slug
         FROM destination_reviews r
         INNER JOIN destinations d
            ON d.id = r.destination_id
         WHERE {$where}
         ORDER BY r.created_at DESC, r.id DESC
         LIMIT :limit OFFSET :offset"
    );

    foreach ($parameters as $key => $value) {
        $statement->bindValue(
            ':' . $key,
            $value,
            PDO::PARAM_INT
        );
    }

    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);

    $statement->execute();

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Retrieve review totals for one customer.
 */
public function getCustomerReviewCounts(int $userId): array
{
    $counts = [
        'total' => 0,
        'pending' => 0,
        'approved' => 0,
        'rejected' => 0,
    ];

    if ($userId <= 0) {
        return $counts;
    }

    $statement = $this->pdo->prepare(
        "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected
         FROM destination_reviews
         WHERE user_id = :user_id"
    );

    $statement->execute([
        'user_id' => $userId,
    ]);

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if ($row !== false) {
        foreach ($counts as $key => $value) {
            $counts[$key] = (int) ($row[$key] ?? 0);
        }
    }

    return $counts;
}


    /**
     * Count approved reviews for a destination.
     */
    public function countApprovedReviews(int $destinationId): int
    {
        if ($destinationId <= 0) {
            return 0;
        }

        $statement = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM destination_reviews
             WHERE destination_id = :destination_id
               AND status = 'approved'"
        );

        $statement->execute([
            'destination_id' => $destinationId,
        ]);

        return (int) $statement->fetchColumn();
    }

    /**
     * Retrieve reviews for the administrator dashboard.
     *
     * Supported filters: pending, approved, rejected.
     */
    public function getAdminReviews(
        string $status = '',
        string $search = '',
        int $limit = 20,
        int $offset = 0
    ): array {
        $limit = max(1, min($limit, 100));
        $offset = max(0, $offset);

        $conditions = [];
        $parameters = [];

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $conditions[] = 'r.status = :status';
            $parameters['status'] = $status;
        }

        $search = trim($search);

        if ($search !== '') {
            $conditions[] = '(
                r.title LIKE :search_title
                OR r.review LIKE :search_review
                OR u.name LIKE :search_name
                OR d.name LIKE :search_destination
            )';

            $searchTerm = '%' . $search . '%';

            $parameters['search_title'] = $searchTerm;
            $parameters['search_review'] = $searchTerm;
            $parameters['search_name'] = $searchTerm;
            $parameters['search_destination'] = $searchTerm;
        }

        $where = $conditions !== []
            ? 'WHERE ' . implode(' AND ', $conditions)
            : '';

        $sql = "
            SELECT
                r.id,
                r.destination_id,
                r.user_id,
                r.rating,
                r.title,
                r.review,
                r.status,
                r.is_verified_visit,
                r.created_at,
                r.updated_at,
                u.name AS reviewer_name,
                d.name AS destination_name
            FROM destination_reviews r
            INNER JOIN users u
                ON u.id = r.user_id
            INNER JOIN destinations d
                ON d.id = r.destination_id
            {$where}
            ORDER BY
                CASE WHEN r.status = 'pending' THEN 0 ELSE 1 END,
                r.created_at DESC,
                r.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $statement = $this->pdo->prepare($sql);

        foreach ($parameters as $key => $value) {
            $statement->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }

        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count reviews for administrator pagination and filters.
     */
    public function countAdminReviews(
        string $status = '',
        string $search = ''
    ): int {
        $conditions = [];
        $parameters = [];

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $conditions[] = 'r.status = :status';
            $parameters['status'] = $status;
        }

        $search = trim($search);

        if ($search !== '') {
            $conditions[] = '(
                r.title LIKE :search_title
                OR r.review LIKE :search_review
                OR u.name LIKE :search_name
                OR d.name LIKE :search_destination
            )';

            $searchTerm = '%' . $search . '%';

            $parameters['search_title'] = $searchTerm;
            $parameters['search_review'] = $searchTerm;
            $parameters['search_name'] = $searchTerm;
            $parameters['search_destination'] = $searchTerm;
        }

        $where = $conditions !== []
            ? 'WHERE ' . implode(' AND ', $conditions)
            : '';

        $statement = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM destination_reviews r
             INNER JOIN users u
                ON u.id = r.user_id
             INNER JOIN destinations d
                ON d.id = r.destination_id
             {$where}"
        );

        $statement->execute($parameters);

        return (int) $statement->fetchColumn();
    }

    /**
     * Retrieve one review for administrator inspection.
     */
    public function findAdminReviewById(int $reviewId): ?array
    {
        if ($reviewId <= 0) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                r.*,
                u.name AS reviewer_name,
                d.name AS destination_name,
                moderator.name AS moderator_name
             FROM destination_reviews r
             INNER JOIN users u
                ON u.id = r.user_id
             INNER JOIN destinations d
                ON d.id = r.destination_id
             LEFT JOIN users moderator
                ON moderator.id = r.moderated_by
             WHERE r.id = :review_id
             LIMIT 1"
        );

        $statement->execute([
            'review_id' => $reviewId,
        ]);

        $review = $statement->fetch(PDO::FETCH_ASSOC);

        return $review === false ? null : $review;
    }

    /**
     * Approve or reject a destination review.
     *
     * Records the administrator and moderation timestamp.
     */
    public function moderateReview(
        int $reviewId,
        int $adminId,
        string $status,
        string $notes = ''
    ): bool {
        if (
            $reviewId <= 0 ||
            $adminId <= 0 ||
            !in_array($status, ['approved', 'rejected'], true)
        ) {
            return false;
        }

        $notes = trim($notes);

        if (mb_strlen($notes) > 5000) {
            return false;
        }

        $statement = $this->pdo->prepare(
            "UPDATE destination_reviews
             SET
                status = :status,
                moderated_by = :admin_id,
                moderated_at = CURRENT_TIMESTAMP,
                moderation_notes = :moderation_notes,
                updated_at = CURRENT_TIMESTAMP
             WHERE id = :review_id"
        );

        return $statement->execute([
            'status' => $status,
            'admin_id' => $adminId,
            'moderation_notes' => $notes !== '' ? $notes : null,
            'review_id' => $reviewId,
        ]);
    }
}
