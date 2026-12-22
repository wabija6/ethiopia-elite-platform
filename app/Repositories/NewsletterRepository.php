<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class NewsletterRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Generate a cryptographically secure unsubscribe token.
     */
    private function generateUnsubscribeToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Validate the format of an unsubscribe token.
     */
    private function isValidToken(string $token): bool
    {
        return preg_match('/\A[a-f0-9]{64}\z/D', $token) === 1;
    }

    /**
     * Subscribe an email address to the newsletter.
     *
     * Returns:
     * - subscribed
     * - already_subscribed
     * - resubscribed
     */
    public function subscribe(string $email): string
    {
        $statement = $this->pdo->prepare(
            'SELECT status, unsubscribe_token
             FROM newsletter_subscribers
             WHERE email = :email
             LIMIT 1'
        );

        $statement->execute([
            'email' => $email,
        ]);

        $existingSubscriber = $statement->fetch(PDO::FETCH_ASSOC);

        if ($existingSubscriber !== false) {
            if ($existingSubscriber['status'] === 'subscribed') {

                // Ensure older subscribers also have an unsubscribe token.
                if (empty($existingSubscriber['unsubscribe_token'])) {
                    $token = $this->generateUnsubscribeToken();

                    $updateToken = $this->pdo->prepare(
                        'UPDATE newsletter_subscribers
                         SET unsubscribe_token = :token
                         WHERE email = :email
                         AND unsubscribe_token IS NULL'
                    );

                    $updateToken->execute([
                        'token' => $token,
                        'email' => $email,
                    ]);
                }

                return 'already_subscribed';
            }

            // Reactivate a previously unsubscribed email address.
            $token = $this->generateUnsubscribeToken();

            $updateStatement = $this->pdo->prepare(
                "UPDATE newsletter_subscribers
                 SET
                    status = 'subscribed',
                    unsubscribe_token = :token,
                    subscribed_at = CURRENT_TIMESTAMP,
                    unsubscribed_at = NULL
                 WHERE email = :email"
            );

            $updateStatement->execute([
                'token' => $token,
                'email' => $email,
            ]);

            return 'resubscribed';
        }

        // Create a new subscriber with a unique unsubscribe token.
        $token = $this->generateUnsubscribeToken();

        $insertStatement = $this->pdo->prepare(
            "INSERT INTO newsletter_subscribers (
                email,
                unsubscribe_token,
                status
             )
             VALUES (
                :email,
                :token,
                'subscribed'
             )"
        );

        $insertStatement->execute([
            'email' => $email,
            'token' => $token,
        ]);

        return 'subscribed';
    }

    /**
     * Retrieve the unsubscribe token for an active subscriber.
     */
    public function getUnsubscribeTokenByEmail(string $email): ?string
    {
        $statement = $this->pdo->prepare(
            "SELECT unsubscribe_token
             FROM newsletter_subscribers
             WHERE email = :email
             AND status = 'subscribed'
             LIMIT 1"
        );

        $statement->execute([
            'email' => $email,
        ]);

        $token = $statement->fetchColumn();

        if (
            $token === false ||
            !is_string($token) ||
            !$this->isValidToken($token)
        ) {
            return null;
        }

        return $token;
    }

    /**
     * Find the subscription status associated with an unsubscribe token.
     *
     * Returns null if the token does not exist.
     */
    public function getUnsubscribeStatus(string $token): ?string
    {
        if (!$this->isValidToken($token)) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT status
             FROM newsletter_subscribers
             WHERE unsubscribe_token = :token
             LIMIT 1'
        );

        $statement->execute([
            'token' => $token,
        ]);

        $status = $statement->fetchColumn();

        return $status === false ? null : (string) $status;
    }

    /**
     * Unsubscribe an email address using its unique token.
     *
     * Returns:
     * - unsubscribed
     * - already_unsubscribed
     * - not_found
     */
    public function unsubscribe(string $token): string
    {
        if (!$this->isValidToken($token)) {
            return 'not_found';
        }

        $statement = $this->pdo->prepare(
            "UPDATE newsletter_subscribers
             SET
                status = 'unsubscribed',
                unsubscribed_at = CURRENT_TIMESTAMP
             WHERE unsubscribe_token = :token
             AND status = 'subscribed'"
        );

        $statement->execute([
            'token' => $token,
        ]);

        if ($statement->rowCount() > 0) {
            return 'unsubscribed';
        }

        $status = $this->getUnsubscribeStatus($token);

        if ($status === 'unsubscribed') {
            return 'already_unsubscribed';
        }

        return 'not_found';
    }
}
