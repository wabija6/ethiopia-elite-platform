<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use InvalidArgumentException;
use PDO;

final class UserRepository
{
    private PDO $pdo;

    /**
     * Only supported platform roles.
     */
    private const ROLES = [
        'admin',
        'customer',
    ];

    private const STATUSES = [
        'active',
        'pending',
        'suspended',
    ];

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function findByEmail(string $email): ?array
    {
        $email = strtolower(trim($email));

        $statement = $this->pdo->prepare(
            'SELECT *
             FROM users
             WHERE email = :email
             LIMIT 1'
        );

        $statement->execute([
            'email' => $email,
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    public function findById(int $userId): ?array
    {
        if ($userId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT *
             FROM users
             WHERE id = :id
             LIMIT 1'
        );

        $statement->execute([
            'id' => $userId,
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    public function create(
        string $name,
        string $email,
        string $passwordHash,
        string $role = 'customer',
        string $status = 'active'
    ): int {
        $name = trim($name);
        $email = strtolower(trim($email));

        if ($name === '' || mb_strlen($name) > 180) {
            throw new InvalidArgumentException(
                'A valid name is required.'
            );
        }

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 255
        ) {
            throw new InvalidArgumentException(
                'A valid email address is required.'
            );
        }

        if (password_get_info($passwordHash)['algo'] === null) {
            throw new InvalidArgumentException(
                'The password must be securely hashed before storage.'
            );
        }

        if (!in_array($role, self::ROLES, true)) {
            throw new InvalidArgumentException(
                'Invalid user role.'
            );
        }

        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException(
                'Invalid user account status.'
            );
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO users (
                name,
                email,
                password_hash,
                role,
                status,
                password_changed_at
            ) VALUES (
                :name,
                :email,
                :password_hash,
                :role,
                :status,
                CURRENT_TIMESTAMP
            )'
        );

        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => $role,
            'status' => $status,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updatePasswordHash(
        int $userId,
        string $passwordHash
    ): bool {
        if ($userId < 1) {
            return false;
        }

        if (password_get_info($passwordHash)['algo'] === null) {
            throw new InvalidArgumentException(
                'A valid password hash is required.'
            );
        }

        $statement = $this->pdo->prepare(
            'UPDATE users
             SET
                password_hash = :password_hash,
                password_changed_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );

        $statement->execute([
            'password_hash' => $passwordHash,
            'id' => $userId,
        ]);

        return $statement->rowCount() > 0;
    }

    public function recordFailedLogin(
        int $userId,
        int $maxAttempts = 5,
        int $lockMinutes = 15
    ): bool {
        if ($userId < 1) {
            return false;
        }

        $maxAttempts = max(1, min($maxAttempts, 20));
        $lockMinutes = max(1, min($lockMinutes, 1440));

        $statement = $this->pdo->prepare(
            'UPDATE users
             SET
                failed_login_attempts = failed_login_attempts + 1,
                locked_until = CASE
                    WHEN failed_login_attempts + 1 >= :max_attempts
                    THEN DATE_ADD(
                        CURRENT_TIMESTAMP,
                        INTERVAL ' . $lockMinutes . ' MINUTE
                    )
                    ELSE locked_until
                END
             WHERE id = :id
               AND status = :status'
        );

        $statement->execute([
            'max_attempts' => $maxAttempts,
            'id' => $userId,
            'status' => 'active',
        ]);

        return $statement->rowCount() > 0;
    }

    public function recordSuccessfulLogin(int $userId): bool
    {
        if ($userId < 1) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'UPDATE users
             SET
                last_login_at = CURRENT_TIMESTAMP,
                failed_login_attempts = 0,
                locked_until = NULL
             WHERE id = :id
               AND status = :status'
        );

        $statement->execute([
            'id' => $userId,
            'status' => 'active',
        ]);

        // MySQL may report zero changed rows when the values
        // already match, so verify that the account is active.
        $check = $this->pdo->prepare(
            'SELECT id
             FROM users
             WHERE id = :id
               AND status = :status
             LIMIT 1'
        );

        $check->execute([
            'id' => $userId,
            'status' => 'active',
        ]);

        return $check->fetchColumn() !== false;
    }

    public function isLocked(array $user): bool
    {
        if (empty($user['locked_until'])) {
            return false;
        }

        $lockedUntil = strtotime(
            (string) $user['locked_until']
        );

        if ($lockedUntil === false) {
            return false;
        }

        return $lockedUntil > time();
    }

    public function clearExpiredLock(int $userId): bool
    {
        if ($userId < 1) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'UPDATE users
             SET
                failed_login_attempts = 0,
                locked_until = NULL
             WHERE id = :id
               AND locked_until IS NOT NULL
               AND locked_until <= CURRENT_TIMESTAMP'
        );

        $statement->execute([
            'id' => $userId,
        ]);

        return $statement->rowCount() > 0;
    }
}
