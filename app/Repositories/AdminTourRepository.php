<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

final class AdminTourRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function getSummary(): array
    {
        $serviceStatement = $this->pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(s.status = 'draft') AS draft,
                SUM(s.status = 'submitted') AS submitted,
                SUM(s.status = 'under_review') AS under_review,
                SUM(s.status = 'needs_information') AS needs_information,
                SUM(s.status = 'approved') AS approved,
                SUM(s.status = 'rejected') AS rejected,
                SUM(s.status = 'suspended') AS suspended
             FROM services s
             WHERE s.service_type IN ('tour', 'package')"
        );

        $serviceCounts = $serviceStatement->fetch(PDO::FETCH_ASSOC) ?: [];

        $priceStatement = $this->pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(p.status = 'draft') AS draft,
                SUM(p.status = 'submitted') AS submitted,
                SUM(p.status = 'approved') AS approved,
                SUM(p.status = 'rejected') AS rejected,
                SUM(p.status = 'inactive') AS inactive
             FROM service_prices p
             INNER JOIN services s
                ON s.id = p.service_id
             WHERE s.service_type IN ('tour', 'package')"
        );

        $priceCounts = $priceStatement->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'services' => $this->normalizeCounts($serviceCounts),
            'prices' => $this->normalizeCounts($priceCounts),
        ];
    }

    public function getServices(string $filter = 'all'): array
    {
        $allowedFilters = [
            'all',
            'draft',
            'submitted',
            'under_review',
            'needs_information',
            'approved',
            'rejected',
            'suspended',
        ];

        if (!in_array($filter, $allowedFilters, true)) {
            $filter = 'all';
        }

        $where = "s.service_type IN ('tour', 'package')";
        $parameters = [];

        if ($filter !== 'all') {
            $where .= ' AND s.status = :status';
            $parameters['status'] = $filter;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                s.id,
                s.destination_id,
                s.service_name,
                s.service_type,
                s.description,
                s.inclusions,
                s.exclusions,
                s.status,
                s.submitted_at,
                s.reviewed_at,
                s.reviewed_by,
                s.administrator_notes,
                s.rejection_reason,
                s.created_at,
                s.updated_at,
                d.name AS primary_destination,

                (
                    SELECT COUNT(*)
                    FROM service_destinations psd
                    WHERE psd.service_id = s.id
                ) AS destination_count,

                (
                    SELECT COUNT(*)
                    FROM service_itinerary_days pid
                    WHERE pid.service_id = s.id
                ) AS itinerary_day_count,

                (
                    SELECT COUNT(*)
                    FROM service_prices p
                    WHERE p.service_id = s.id
                ) AS price_count,

                (
                    SELECT MIN(p.amount)
                    FROM service_prices p
                    WHERE p.service_id = s.id
                      AND p.status = 'approved'
                ) AS starting_price

             FROM services s

             LEFT JOIN destinations d
                ON d.id = s.destination_id

             WHERE {$where}

             ORDER BY
                CASE s.status
                    WHEN 'draft' THEN 1
                    WHEN 'submitted' THEN 2
                    WHEN 'under_review' THEN 3
                    WHEN 'needs_information' THEN 4
                    WHEN 'approved' THEN 5
                    WHEN 'rejected' THEN 6
                    WHEN 'suspended' THEN 7
                    ELSE 8
                END,
                s.created_at DESC"
        );

        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findService(int $serviceId): ?array
    {
        if ($serviceId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                s.*,
                d.name AS primary_destination
             FROM services s
             LEFT JOIN destinations d
                ON d.id = s.destination_id
             WHERE s.id = :id
               AND s.service_type IN ('tour', 'package')
             LIMIT 1"
        );

        $statement->execute(['id' => $serviceId]);

        $service = $statement->fetch(PDO::FETCH_ASSOC);

        if ($service === false) {
            return null;
        }

        $destinationStatement = $this->pdo->prepare(
            "SELECT
                d.id,
                d.name,
                psd.sort_order
             FROM service_destinations psd
             INNER JOIN destinations d
                ON d.id = psd.destination_id
             WHERE psd.service_id = :service_id
             ORDER BY psd.sort_order, d.name"
        );

        $destinationStatement->execute([
            'service_id' => $serviceId,
        ]);

        $service['destinations'] =
            $destinationStatement->fetchAll(PDO::FETCH_ASSOC);

        $itineraryStatement = $this->pdo->prepare(
            "SELECT
                day_number,
                title,
                description,
                location
             FROM service_itinerary_days
             WHERE service_id = :service_id
             ORDER BY day_number, sort_order"
        );

        $itineraryStatement->execute([
            'service_id' => $serviceId,
        ]);

        $service['itinerary'] =
            $itineraryStatement->fetchAll(PDO::FETCH_ASSOC);

        $priceStatement = $this->pdo->prepare(
            "SELECT *
             FROM service_prices
             WHERE service_id = :service_id
             ORDER BY
                CASE status
                    WHEN 'draft' THEN 1
                    WHEN 'submitted' THEN 2
                    WHEN 'approved' THEN 3
                    ELSE 4
                END,
                created_at DESC"
        );

        $priceStatement->execute([
            'service_id' => $serviceId,
        ]);

        $service['prices'] =
            $priceStatement->fetchAll(PDO::FETCH_ASSOC);

        return $service;
    }

    public function reviewService(
        int $serviceId,
        int $administratorId,
        string $status,
        string $notes
    ): bool {
        $allowedStatuses = [
            'under_review',
            'needs_information',
            'approved',
            'rejected',
            'suspended',
        ];

        if (
            $serviceId < 1 ||
            $administratorId < 1 ||
            !in_array($status, $allowedStatuses, true)
        ) {
            throw new InvalidArgumentException(
                'Please choose a valid service review decision.'
            );
        }

        $notes = trim($notes);

        if (mb_strlen($notes) > 10000) {
            throw new InvalidArgumentException(
                'Administrator notes are too long.'
            );
        }

        if (
            in_array($status, ['needs_information', 'rejected'], true) &&
            $notes === ''
        ) {
            throw new InvalidArgumentException(
                'Please provide a reason or instructions for this decision.'
            );
        }

        try {
            $this->pdo->beginTransaction();

            $check = $this->pdo->prepare(
                "SELECT id
                 FROM services
                 WHERE id = :id
                   AND service_type IN ('tour', 'package')
                 FOR UPDATE"
            );

            $check->execute(['id' => $serviceId]);

            if ($check->fetchColumn() === false) {
                throw new RuntimeException(
                    'The tour or package could not be found.'
                );
            }

            $update = $this->pdo->prepare(
                "UPDATE services
                 SET
                    status = :status,
                    reviewed_at = CURRENT_TIMESTAMP,
                    reviewed_by = :reviewed_by,
                    administrator_notes = :notes,
                    rejection_reason = :rejection_reason
                 WHERE id = :id"
            );

            $update->execute([
                'status' => $status,
                'reviewed_by' => $administratorId,
                'notes' => $notes !== '' ? $notes : null,
                'rejection_reason' => $status === 'rejected'
                    ? $notes
                    : null,
                'id' => $serviceId,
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

    public function reviewPrice(
        int $priceId,
        int $administratorId,
        string $status,
        string $notes
    ): bool {
        $allowedStatuses = [
            'approved',
            'rejected',
            'inactive',
        ];

        if (
            $priceId < 1 ||
            $administratorId < 1 ||
            !in_array($status, $allowedStatuses, true)
        ) {
            throw new InvalidArgumentException(
                'Please choose a valid price review decision.'
            );
        }

        $notes = trim($notes);

        if (mb_strlen($notes) > 10000) {
            throw new InvalidArgumentException(
                'Administrator notes are too long.'
            );
        }

        if ($status === 'rejected' && $notes === '') {
            throw new InvalidArgumentException(
                'Please explain why this price is being rejected.'
            );
        }

        $statement = $this->pdo->prepare(
            "UPDATE service_prices p
             INNER JOIN services s
                ON s.id = p.service_id
             SET
                p.status = :status,
                p.reviewed_at = CURRENT_TIMESTAMP,
                p.reviewed_by = :reviewed_by,
                p.administrator_notes = :notes
             WHERE p.id = :price_id
               AND s.service_type IN ('tour', 'package')"
        );

        $statement->execute([
            'status' => $status,
            'reviewed_by' => $administratorId,
            'notes' => $notes !== '' ? $notes : null,
            'price_id' => $priceId,
        ]);

        return $statement->rowCount() > 0;
    }

    private function normalizeCounts(array $counts): array
    {
        $normalized = [];

        foreach ($counts as $key => $value) {
            $normalized[$key] = (int) ($value ?? 0);
        }

        return $normalized;
    }
}
