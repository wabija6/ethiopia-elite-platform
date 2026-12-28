<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class TourRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Retrieve publicly available tours and packages.
     *
     * Public visibility depends on:
     * - Approved service.
     * - Tour or package service type.
     * - Published primary destination.
     * - At least one approved price valid today.
     */
    public function getPublicTours(
        string $search = '',
        int $limit = 100
    ): array {
        $limit = max(1, min($limit, 200));
        $search = trim($search);

        $sql = "
            SELECT
                services.id,
                services.service_name,
                services.service_type,
                services.description,
                services.inclusions,
                services.exclusions,
                services.destination_id,
                services.created_at,

                destinations.name AS destination_name,
                destinations.slug AS destination_slug,

                (
                    SELECT COUNT(*)
                    FROM service_destinations AS sd
                    WHERE sd.service_id = services.id
                ) AS destination_count,

                (
                    SELECT COUNT(*)
                    FROM service_itinerary_days AS itinerary
                    WHERE itinerary.service_id = services.id
                ) AS itinerary_day_count,

                (
                    SELECT prices.amount
                    FROM service_prices AS prices
                    WHERE prices.service_id = services.id
                      AND prices.status = 'approved'
                      AND (
                          prices.valid_from IS NULL
                          OR prices.valid_from <= CURDATE()
                      )
                      AND (
                          prices.valid_until IS NULL
                          OR prices.valid_until >= CURDATE()
                      )
                    ORDER BY prices.created_at DESC, prices.id DESC
                    LIMIT 1
                ) AS starting_price,

                (
                    SELECT prices.currency
                    FROM service_prices AS prices
                    WHERE prices.service_id = services.id
                      AND prices.status = 'approved'
                      AND (
                          prices.valid_from IS NULL
                          OR prices.valid_from <= CURDATE()
                      )
                      AND (
                          prices.valid_until IS NULL
                          OR prices.valid_until >= CURDATE()
                      )
                    ORDER BY prices.created_at DESC, prices.id DESC
                    LIMIT 1
                ) AS price_currency,

                (
                    SELECT prices.pricing_unit
                    FROM service_prices AS prices
                    WHERE prices.service_id = services.id
                      AND prices.status = 'approved'
                      AND (
                          prices.valid_from IS NULL
                          OR prices.valid_from <= CURDATE()
                      )
                      AND (
                          prices.valid_until IS NULL
                          OR prices.valid_until >= CURDATE()
                      )
                    ORDER BY prices.created_at DESC, prices.id DESC
                    LIMIT 1
                ) AS pricing_unit

            FROM services AS services

            INNER JOIN destinations
                ON destinations.id = services.destination_id

            WHERE services.status = 'approved'
              AND services.service_type IN ('tour', 'package')
              AND destinations.status = 'published'

              AND EXISTS (
                  SELECT 1
                  FROM service_prices AS available_prices
                  WHERE available_prices.service_id = services.id
                    AND available_prices.status = 'approved'
                    AND (
                        available_prices.valid_from IS NULL
                        OR available_prices.valid_from <= CURDATE()
                    )
                    AND (
                        available_prices.valid_until IS NULL
                        OR available_prices.valid_until >= CURDATE()
                    )
              )
        ";

        $parameters = [];

        if ($search !== '') {
            $sql .= "
                AND (
                    services.service_name LIKE :search_name
                    OR services.description LIKE :search_description
                    OR destinations.name LIKE :search_destination
                )
            ";

            $searchTerm = '%' . $search . '%';

            $parameters = [
                'search_name' => $searchTerm,
                'search_description' => $searchTerm,
                'search_destination' => $searchTerm,
            ];
        }

        $sql .= "
            ORDER BY services.created_at DESC, services.id DESC
            LIMIT " . $limit;

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve one publicly available tour or package.
     */
    public function findPublicTour(int $serviceId): ?array
    {
        if ($serviceId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                services.id,
                services.service_name,
                services.service_type,
                services.description,
                services.inclusions,
                services.exclusions,
                services.destination_id,
                services.created_at,

                destinations.name AS destination_name,
                destinations.slug AS destination_slug

             FROM services AS services

             INNER JOIN destinations
                ON destinations.id = services.destination_id

             WHERE services.id = :service_id
               AND services.status = 'approved'
               AND services.service_type IN ('tour', 'package')
               AND destinations.status = 'published'

               AND EXISTS (
                   SELECT 1
                   FROM service_prices AS prices
                   WHERE prices.service_id = services.id
                     AND prices.status = 'approved'
                     AND (
                         prices.valid_from IS NULL
                         OR prices.valid_from <= CURDATE()
                     )
                     AND (
                         prices.valid_until IS NULL
                         OR prices.valid_until >= CURDATE()
                     )
               )

             LIMIT 1"
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        $service = $statement->fetch(PDO::FETCH_ASSOC);

        return $service === false ? null : $service;
    }

    /**
     * Retrieve published destinations attached to a public tour.
     */
    public function getPublicTourDestinations(
        int $serviceId
    ): array {
        if ($this->findPublicTour($serviceId) === null) {
            return [];
        }

        $statement = $this->pdo->prepare(
            "SELECT
                destinations.id,
                destinations.name,
                destinations.slug,
                service_destinations.sort_order

             FROM service_destinations AS service_destinations

             INNER JOIN destinations
                ON destinations.id = service_destinations.destination_id

             WHERE service_destinations.service_id = :service_id
               AND destinations.status = 'published'

             ORDER BY
                service_destinations.sort_order ASC,
                service_destinations.id ASC"
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve itinerary days for a public tour.
     */
    public function getPublicTourItinerary(
        int $serviceId
    ): array {
        if ($this->findPublicTour($serviceId) === null) {
            return [];
        }

        $statement = $this->pdo->prepare(
            "SELECT
                id,
                day_number,
                title,
                description,
                location,
                sort_order

             FROM service_itinerary_days

             WHERE service_id = :service_id

             ORDER BY sort_order ASC, day_number ASC"
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve approved prices currently valid for a public tour.
     */
    public function getPublicTourPrices(
        int $serviceId
    ): array {
        if ($this->findPublicTour($serviceId) === null) {
            return [];
        }

        $statement = $this->pdo->prepare(
            "SELECT
                id,
                amount,
                currency,
                pricing_unit,
                minimum_quantity,
                maximum_quantity,
                valid_from,
                valid_until

             FROM service_prices

             WHERE service_id = :service_id
               AND status = 'approved'
               AND (
                   valid_from IS NULL
                   OR valid_from <= CURDATE()
               )
               AND (
                   valid_until IS NULL
                   OR valid_until >= CURDATE()
               )

             ORDER BY created_at DESC, id DESC"
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
