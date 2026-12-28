<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;
use RuntimeException;
use Throwable;

final class AdminUserRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Dashboard customer-account totals.
     */
    public function getAdminCounts(): array
    {
        $statement = $this->pdo->query(
            "SELECT
                COUNT(*) AS total,
                COUNT(*) AS customers,
                COALESCE(SUM(status = 'active'), 0) AS active,
                COALESCE(SUM(status = 'pending'), 0) AS pending,
                COALESCE(SUM(status = 'suspended'), 0) AS suspended
             FROM users
             WHERE role = 'customer'"
        );

        $counts = $statement->fetch(PDO::FETCH_ASSOC);

        return $counts ?: [
            'total' => 0,
            'customers' => 0,
            'active' => 0,
            'pending' => 0,
            'suspended' => 0,
        ];
    }

    /**
     * Search customer accounts.
     * Administrator and other account roles are excluded.
     */
    public function searchUsers(
        string $search = '',
        string $role = '',
        string $status = '',
        int $limit = 50
    ): array {
        $limit = max(1, min($limit, 100));

        $conditions = [
            "users.role = 'customer'",
        ];

        $parameters = [];

        if ($search !== '') {
            $conditions[] = '(
                users.name LIKE :search_name
                OR users.email LIKE :search_email
                OR CAST(users.id AS CHAR) = :search_id
            )';

            $term = '%' . $search . '%';

            $parameters['search_name'] = $term;
            $parameters['search_email'] = $term;
            $parameters['search_id'] = $search;
        }

        if (in_array($status, ['active', 'pending', 'suspended'], true)) {
            $conditions[] = 'users.status = :status';
            $parameters['status'] = $status;
        }

        $sql = "
            SELECT
                users.id,
                users.name,
                users.email,
                users.role,
                users.status,
                users.created_at,
                users.last_login_at

            FROM users

            WHERE " . implode(' AND ', $conditions) . "

            ORDER BY users.created_at DESC, users.id DESC

            LIMIT " . $limit;

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve one customer account without exposing
     * password or security fields.
     */
    public function findUser(int $userId): ?array
    {
        if ($userId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                users.id,
                users.name,
                users.email,
                users.role,
                users.status,
                users.created_at,
                users.last_login_at

             FROM users

             WHERE users.id = :id
               AND users.role = 'customer'

             LIMIT 1"
        );

        $statement->execute([
            'id' => $userId,
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    /**
     * Retrieve customer account status-change history.
     */
    public function getActivity(int $userId): array
    {
        if ($userId < 1) {
            return [];
        }

        $statement = $this->pdo->prepare(
            "SELECT
                activity.id,
                activity.activity_type,
                activity.previous_status,
                activity.new_status,
                activity.notes,
                activity.created_at,
                administrators.name AS administrator_name

             FROM user_account_activity AS activity

             INNER JOIN users AS administrators
                ON administrators.id = activity.administrator_id

             WHERE activity.user_id = :user_id

             ORDER BY activity.created_at DESC, activity.id DESC"
        );

        $statement->execute([
            'user_id' => $userId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Activate or suspend a customer account.
     */
    public function changeStatus(
        int $userId,
        int $administratorId,
        string $newStatus,
        string $notes = ''
    ): bool {
        if (
            $userId < 1 ||
            $administratorId < 1 ||
            $userId === $administratorId ||
            !in_array($newStatus, ['active', 'suspended'], true) ||
            mb_strlen($notes) > 500
        ) {
            return false;
        }

        $notes = trim($notes);

        try {
            $this->pdo->beginTransaction();

            // Confirm the acting account is an active administrator.
            $adminStatement = $this->pdo->prepare(
                "SELECT id
                 FROM users
                 WHERE id = :id
                   AND role = 'admin'
                   AND status = 'active'
                 FOR UPDATE"
            );

            $adminStatement->execute([
                'id' => $administratorId,
            ]);

            if ($adminStatement->fetchColumn() === false) {
                $this->pdo->rollBack();
                return false;
            }

            // Lock the target customer account before changing it.
            $userStatement = $this->pdo->prepare(
                "SELECT id, role, status
                 FROM users
                 WHERE id = :id
                   AND role = 'customer'
                 FOR UPDATE"
            );

            $userStatement->execute([
                'id' => $userId,
            ]);

            $user = $userStatement->fetch(PDO::FETCH_ASSOC);

            if (
                $user === false ||
                !in_array($user['status'], ['active', 'suspended'], true) ||
                $user['status'] === $newStatus
            ) {
                $this->pdo->rollBack();
                return false;
            }

            // Update only customer accounts.
            $updateStatement = $this->pdo->prepare(
                "UPDATE users
                 SET status = :status
                 WHERE id = :id
                   AND role = 'customer'"
            );

            $updateStatement->execute([
                'status' => $newStatus,
                'id' => $userId,
            ]);

            if ($updateStatement->rowCount() !== 1) {
                throw new RuntimeException(
                    'The customer account status could not be updated.'
                );
            }

            $activityType = $newStatus === 'active'
                ? 'account_activated'
                : 'account_suspended';

            // Preserve the administrator audit trail.
            $activityStatement = $this->pdo->prepare(
                "INSERT INTO user_account_activity (
                    user_id,
                    administrator_id,
                    activity_type,
                    previous_status,
                    new_status,
                    notes
                 ) VALUES (
                    :user_id,
                    :administrator_id,
                    :activity_type,
                    :previous_status,
                    :new_status,
                    :notes
                 )"
            );

            $activityStatement->execute([
                'user_id' => $userId,
                'administrator_id' => $administratorId,
                'activity_type' => $activityType,
                'previous_status' => $user['status'],
                'new_status' => $newStatus,
                'notes' => $notes !== '' ? $notes : null,
            ]);

            $this->pdo->commit();

            return true;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }
}