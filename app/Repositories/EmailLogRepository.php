<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class EmailLogRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Create a new email delivery log.
     *
     * Returns the new log ID.
     */
    public function create(
        string $recipient,
        string $subject,
        string $emailType,
        string $status = 'pending',
        ?string $provider = null
    ): int {
        $this->validateStatus($status);

        $statement = $this->pdo->prepare(
            'INSERT INTO email_logs (
                recipient_email,
                subject,
                email_type,
                status,
                provider,
                attempts
            ) VALUES (
                :recipient,
                :subject,
                :email_type,
                :status,
                :provider,
                0
            )'
        );

        $statement->execute([
            'recipient' => $recipient,
            'subject' => $subject,
            'email_type' => $emailType,
            'status' => $status,
            'provider' => $provider,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Record a successful email delivery.
     */
    public function markSent(
        int $logId,
        ?string $providerMessageId = null
    ): bool {
        $statement = $this->pdo->prepare(
            "UPDATE email_logs
             SET
                status = 'sent',
                provider_message_id = :message_id,
                error_message = NULL,
                attempts = attempts + 1,
                sent_at = CURRENT_TIMESTAMP
             WHERE id = :id"
        );

        $statement->execute([
            'message_id' => $providerMessageId,
            'id' => $logId,
        ]);

        return $statement->rowCount() > 0;
    }

    /**
     * Record a failed email delivery attempt.
     */
    public function markFailed(
        int $logId,
        string $errorMessage
    ): bool {
        $statement = $this->pdo->prepare(
            "UPDATE email_logs
             SET
                status = 'failed',
                error_message = :error_message,
                attempts = attempts + 1
             WHERE id = :id"
        );

        $statement->execute([
            'error_message' => mb_substr(
                $errorMessage,
                0,
                5000
            ),
            'id' => $logId,
        ]);

        return $statement->rowCount() > 0;
    }

    /**
     * Retrieve a single email log.
     */
    public function findById(int $logId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT *
             FROM email_logs
             WHERE id = :id
             LIMIT 1'
        );

        $statement->execute([
            'id' => $logId,
        ]);

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result === false ? null : $result;
    }

    /**
     * Retrieve recent email logs.
     */
    public function getRecent(int $limit = 50): array
    {
        $limit = max(1, min($limit, 200));

        $statement = $this->pdo->query(
            'SELECT *
             FROM email_logs
             ORDER BY created_at DESC
             LIMIT ' . $limit
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Validate supported delivery statuses.
     */
    private function validateStatus(string $status): void
    {
        if (
            !in_array(
                $status,
                ['pending', 'sent', 'failed'],
                true
            )
        ) {
            throw new \InvalidArgumentException(
                'Invalid email delivery status.'
            );
        }
    }
}
