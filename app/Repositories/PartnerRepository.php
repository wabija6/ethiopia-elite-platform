<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;
use Throwable;

final class PartnerRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Retrieve partner management dashboard statistics.
     */
    public function getAdminCounts(): array
    {
        $statement = $this->pdo->query(
            "SELECT
                (SELECT COUNT(*) FROM users
                 WHERE role = 'partner') AS total_partners,

                (SELECT COUNT(*) FROM partner_applications
                 WHERE status IN ('submitted', 'under_review'))
                 AS pending_applications,

                (SELECT COUNT(*) FROM partner_applications
                 WHERE status = 'approved') AS approved_applications,

                (SELECT COUNT(*) FROM partner_applications
                 WHERE status = 'rejected') AS rejected_applications,

                (SELECT COUNT(*) FROM partner_applications
                 WHERE status = 'needs_information')
                 AS information_requested,

                (SELECT COUNT(*) FROM partner_applications
                 WHERE status = 'draft') AS draft_applications"
        );

        $counts = $statement->fetch(PDO::FETCH_ASSOC);

        return [
            'total_partners' => (int) ($counts['total_partners'] ?? 0),
            'pending_applications' => (int) ($counts['pending_applications'] ?? 0),
            'approved_applications' => (int) ($counts['approved_applications'] ?? 0),
            'rejected_applications' => (int) ($counts['rejected_applications'] ?? 0),
            'information_requested' => (int) ($counts['information_requested'] ?? 0),
            'draft_applications' => (int) ($counts['draft_applications'] ?? 0),
        ];
    }

    /**
     * Retrieve recent partner applications for administration.
     */
    public function getRecentApplications(int $limit = 10): array
    {
        $limit = max(1, min($limit, 50));

        $statement = $this->pdo->prepare(
            "SELECT
                applications.id AS application_id,
                applications.application_reference,
                applications.status AS application_status,
                applications.submitted_at,
                applications.created_at,

                profiles.id AS partner_profile_id,
                profiles.business_name,
                profiles.business_type,
                profiles.contact_person,
                profiles.contact_email,
                profiles.contact_phone,

                users.id AS user_id,
                users.name AS account_name,
                users.email AS account_email,
                users.status AS account_status

             FROM partner_applications AS applications

             INNER JOIN partner_profiles AS profiles
                ON profiles.id = applications.partner_profile_id

             INNER JOIN users
                ON users.id = profiles.user_id

             ORDER BY applications.created_at DESC,
                      applications.id DESC

             LIMIT :limit"
        );

        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve a partner application by its ID.
     */
    public function findApplicationById(int $applicationId): ?array
    {
        if ($applicationId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                applications.*,

                profiles.user_id,
                profiles.business_name,
                profiles.business_type,
                profiles.registration_number,
                profiles.contact_person,
                profiles.contact_email,
                profiles.contact_phone,
                profiles.country,
                profiles.region,
                profiles.city,
                profiles.address,
                profiles.website,
                profiles.business_description,

                users.name AS account_name,
                users.email AS account_email,
                users.status AS account_status

             FROM partner_applications AS applications

             INNER JOIN partner_profiles AS profiles
                ON profiles.id = applications.partner_profile_id

             INNER JOIN users
                ON users.id = profiles.user_id

             WHERE applications.id = :application_id
             LIMIT 1"
        );

        $statement->execute([
            'application_id' => $applicationId,
        ]);

        $application = $statement->fetch(PDO::FETCH_ASSOC);

        return $application === false ? null : $application;
    }

    /**
     * Retrieve verification documents for an application.
     */
    public function getApplicationDocuments(int $applicationId): array
    {
        if ($applicationId < 1) {
            return [];
        }

        $statement = $this->pdo->prepare(
            "SELECT
                id,
                application_id,
                document_type,
                original_filename,
                storage_path,
                mime_type,
                file_size,
                verification_status,
                administrator_notes,
                uploaded_at,
                verified_at

             FROM partner_documents

             WHERE application_id = :application_id

             ORDER BY uploaded_at DESC, id DESC"
        );

        $statement->execute([
            'application_id' => $applicationId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve one document belonging to a specific application.
     */
    public function findApplicationDocument(
        int $documentId,
        int $applicationId
    ): ?array {
        if ($documentId < 1 || $applicationId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                id,
                application_id,
                document_type,
                original_filename,
                storage_path,
                mime_type,
                file_size,
                verification_status,
                administrator_notes,
                uploaded_at,
                verified_at

             FROM partner_documents

             WHERE id = :document_id
               AND application_id = :application_id

             LIMIT 1"
        );

        $statement->execute([
            'document_id' => $documentId,
            'application_id' => $applicationId,
        ]);

        $document = $statement->fetch(PDO::FETCH_ASSOC);

        return $document === false ? null : $document;
    }

    /**
     * Retrieve administrator review history for an application.
     */
    public function getApplicationReviews(int $applicationId): array
    {
        if ($applicationId < 1) {
            return [];
        }

        $statement = $this->pdo->prepare(
            "SELECT
                reviews.id,
                reviews.application_id,
                reviews.administrator_id,
                reviews.action,
                reviews.notes,
                reviews.created_at,
                users.name AS administrator_name

             FROM partner_application_reviews AS reviews

             LEFT JOIN users
                ON users.id = reviews.administrator_id

             WHERE reviews.application_id = :application_id

             ORDER BY reviews.created_at DESC, reviews.id DESC"
        );

        $statement->execute([
            'application_id' => $applicationId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Approve, reject, or request additional information
     * for a partner application.
     *
     * Approval requires at least one uploaded document
     * and every document must be verified.
     *
     * Allowed statuses:
     * approved
     * rejected
     * needs_information
     */
    public function reviewApplication(
        int $applicationId,
        int $administratorId,
        string $status,
        string $notes,
        string $rejectionReason = ''
    ): bool {
        if (
            $applicationId < 1 ||
            $administratorId < 1 ||
            !in_array(
                $status,
                ['approved', 'rejected', 'needs_information'],
                true
            )
        ) {
            return false;
        }

        $notes = trim($notes);
        $rejectionReason = trim($rejectionReason);

        if (
            strlen($notes) > 5000 ||
            strlen($rejectionReason) > 5000
        ) {
            return false;
        }

        if ($status === 'rejected' && $rejectionReason === '') {
            return false;
        }

        try {
            $this->pdo->beginTransaction();

            /*
             * Lock the application and its associated account.
             */
            $applicationStatement = $this->pdo->prepare(
                "SELECT
                    applications.id,
                    applications.status,
                    profiles.user_id,
                    users.role,
                    users.status AS account_status

                 FROM partner_applications AS applications

                 INNER JOIN partner_profiles AS profiles
                    ON profiles.id = applications.partner_profile_id

                 INNER JOIN users
                    ON users.id = profiles.user_id

                 WHERE applications.id = :application_id

                 FOR UPDATE"
            );

            $applicationStatement->execute([
                'application_id' => $applicationId,
            ]);

            $application = $applicationStatement->fetch(PDO::FETCH_ASSOC);

            if (
                $application === false ||
                $application['role'] !== 'partner' ||
                !in_array(
                    $application['status'],
                    ['submitted', 'under_review', 'needs_information'],
                    true
                )
            ) {
                $this->pdo->rollBack();
                return false;
            }

            /*
             * Enforce document verification before approval.
             */
            if ($status === 'approved') {
                if ($application['account_status'] !== 'pending') {
                    $this->pdo->rollBack();
                    return false;
                }

                $documentStatement = $this->pdo->prepare(
                    "SELECT
                        id,
                        verification_status

                     FROM partner_documents

                     WHERE application_id = :application_id

                     FOR UPDATE"
                );

                $documentStatement->execute([
                    'application_id' => $applicationId,
                ]);

                $documents = $documentStatement->fetchAll(PDO::FETCH_ASSOC);

                if ($documents === []) {
                    $this->pdo->rollBack();
                    return false;
                }

                foreach ($documents as $document) {
                    if ($document['verification_status'] !== 'verified') {
                        $this->pdo->rollBack();
                        return false;
                    }
                }
            }

            /*
             * Map the application status to the review-history action.
             */
            $action = match ($status) {
                'approved' => 'approved',
                'rejected' => 'rejected',
                default => 'information_requested',
            };

            /*
             * Update the application.
             */
            $updateApplication = $this->pdo->prepare(
                "UPDATE partner_applications

                 SET status = :status,
                     reviewed_at = CURRENT_TIMESTAMP,
                     reviewed_by = :administrator_id,
                     administrator_notes = :notes,
                     rejection_reason = :rejection_reason

                 WHERE id = :application_id"
            );

            $updateApplication->execute([
                'status' => $status,
                'administrator_id' => $administratorId,
                'notes' => $notes !== '' ? $notes : null,
                'rejection_reason' => $status === 'rejected'
                    ? $rejectionReason
                    : null,
                'application_id' => $applicationId,
            ]);

            /*
             * Activate the partner account only after approval.
             */
            if ($status === 'approved') {
                $updateAccount = $this->pdo->prepare(
                    "UPDATE users

                     SET status = 'active'

                     WHERE id = :user_id
                       AND role = 'partner'
                       AND status = 'pending'"
                );

                $updateAccount->execute([
                    'user_id' => $application['user_id'],
                ]);

                if ($updateAccount->rowCount() !== 1) {
                    throw new \RuntimeException(
                        'The partner account could not be activated.'
                    );
                }
            }

            /*
             * Record the administrator's decision.
             */
            $reviewStatement = $this->pdo->prepare(
                "INSERT INTO partner_application_reviews (
                    application_id,
                    administrator_id,
                    action,
                    notes,
                    created_at
                 ) VALUES (
                    :application_id,
                    :administrator_id,
                    :action,
                    :notes,
                    CURRENT_TIMESTAMP
                 )"
            );

            $reviewStatement->execute([
                'application_id' => $applicationId,
                'administrator_id' => $administratorId,
                'action' => $action,
                'notes' => $status === 'rejected'
                    ? $rejectionReason
                    : ($notes !== '' ? $notes : null),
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

    /**
     * Verify or reject a partner document and record the action.
     *
     * Allowed statuses: verified, rejected.
     */
    public function reviewDocument(
        int $documentId,
        int $applicationId,
        int $administratorId,
        string $status,
        string $notes
    ): bool {
        if (
            $documentId < 1 ||
            $applicationId < 1 ||
            $administratorId < 1 ||
            !in_array($status, ['verified', 'rejected'], true)
        ) {
            return false;
        }

        $notes = trim($notes);

        if (strlen($notes) > 5000) {
            return false;
        }

        $action = $status === 'verified'
            ? 'document_verified'
            : 'document_rejected';

        try {
            $this->pdo->beginTransaction();

            /*
             * Lock the application first.
             * This uses the same lock order as reviewApplication().
             */
            $applicationStatement = $this->pdo->prepare(
                "SELECT id, status

                 FROM partner_applications

                 WHERE id = :application_id

                 FOR UPDATE"
            );

            $applicationStatement->execute([
                'application_id' => $applicationId,
            ]);

            $application = $applicationStatement->fetch(PDO::FETCH_ASSOC);

            if (
                $application === false ||
                in_array(
                    $application['status'],
                    ['approved', 'rejected', 'withdrawn'],
                    true
                )
            ) {
                $this->pdo->rollBack();
                return false;
            }

            /*
             * Lock the document before changing its verification status.
             */
            $documentStatement = $this->pdo->prepare(
                "SELECT id

                 FROM partner_documents

                 WHERE id = :document_id
                   AND application_id = :application_id

                 FOR UPDATE"
            );

            $documentStatement->execute([
                'document_id' => $documentId,
                'application_id' => $applicationId,
            ]);

            if ($documentStatement->fetchColumn() === false) {
                $this->pdo->rollBack();
                return false;
            }

            /*
             * Update document verification.
             */
            $updateStatement = $this->pdo->prepare(
                "UPDATE partner_documents

                 SET verification_status = :status,
                     administrator_notes = :notes,
                     verified_by = :administrator_id,
                     verified_at = CURRENT_TIMESTAMP

                 WHERE id = :document_id
                   AND application_id = :application_id"
            );

            $updateStatement->execute([
                'status' => $status,
                'notes' => $notes !== '' ? $notes : null,
                'administrator_id' => $administratorId,
                'document_id' => $documentId,
                'application_id' => $applicationId,
            ]);

            /*
             * Record document review history.
             */
            $reviewStatement = $this->pdo->prepare(
                "INSERT INTO partner_application_reviews (
                    application_id,
                    administrator_id,
                    action,
                    notes,
                    created_at
                 ) VALUES (
                    :application_id,
                    :administrator_id,
                    :action,
                    :notes,
                    CURRENT_TIMESTAMP
                 )"
            );

            $reviewStatement->execute([
                'application_id' => $applicationId,
                'administrator_id' => $administratorId,
                'action' => $action,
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
