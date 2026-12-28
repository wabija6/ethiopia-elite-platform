<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

final class AdminServiceRepository
{
    private PDO $pdo;

    private const SERVICE_TYPES = [
        'tour',
        'experience',
        'package',
        'accommodation',
    ];

    private const PRICING_UNITS = [
        'per_person',
        'per_night',
        'per_package',
    ];

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function getDestinations(): array
    {
        $statement = $this->pdo->query(
            "SELECT id, name
             FROM destinations
             WHERE status = 'published'
             ORDER BY name ASC"
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getServices(): array
    {
        $statement = $this->pdo->query(
            'SELECT
                s.id,
                s.destination_id,
                s.service_name,
                s.service_type,
                s.status,
                s.created_at,
                d.name AS destination_name,
                (
                    SELECT COUNT(*)
                    FROM service_prices sp
                    WHERE sp.service_id = s.id
                ) AS price_count
             FROM services s
             INNER JOIN destinations d
                ON d.id = s.destination_id
             ORDER BY s.created_at DESC, s.id DESC'
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findService(int $serviceId): ?array
    {
        if ($serviceId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT
                s.*,
                d.name AS destination_name
             FROM services s
             INNER JOIN destinations d
                ON d.id = s.destination_id
             WHERE s.id = :id
             LIMIT 1'
        );

        $statement->execute(['id' => $serviceId]);

        $service = $statement->fetch(PDO::FETCH_ASSOC);

        return $service ?: null;
    }

    public function getServiceDestinations(int $serviceId): array
    {
        if ($serviceId < 1) {
            return [];
        }

        $statement = $this->pdo->prepare(
            'SELECT
                sd.destination_id,
                sd.sort_order,
                d.name AS destination_name
             FROM service_destinations sd
             INNER JOIN destinations d
                ON d.id = sd.destination_id
             WHERE sd.service_id = :service_id
             ORDER BY sd.sort_order ASC, d.name ASC'
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getItineraryDays(int $serviceId): array
    {
        if ($serviceId < 1) {
            return [];
        }

        $statement = $this->pdo->prepare(
            'SELECT
                id,
                service_id,
                day_number,
                title,
                description,
                location,
                sort_order
             FROM service_itinerary_days
             WHERE service_id = :service_id
             ORDER BY sort_order ASC, day_number ASC, id ASC'
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPrices(int $serviceId): array
    {
        if ($serviceId < 1) {
            return [];
        }

        $statement = $this->pdo->prepare(
            'SELECT *
             FROM service_prices
             WHERE service_id = :service_id
             ORDER BY created_at DESC, id DESC'
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createService(array $data): int
    {
        $service = $this->validateService($data);

        try {
            $this->pdo->beginTransaction();

            $this->validatePublishedDestinations([
                $service['destination_id'],
            ]);

            $statement = $this->pdo->prepare(
                'INSERT INTO services (
                    destination_id,
                    service_name,
                    service_type,
                    description,
                    inclusions,
                    exclusions,
                    status
                ) VALUES (
                    :destination_id,
                    :service_name,
                    :service_type,
                    :description,
                    :inclusions,
                    :exclusions,
                    :status
                )'
            );

            $statement->execute([
                'destination_id' => $service['destination_id'],
                'service_name' => $service['service_name'],
                'service_type' => $service['service_type'],
                'description' => $service['description'],
                'inclusions' => $service['inclusions'],
                'exclusions' => $service['exclusions'],
                'status' => 'draft',
            ]);

            $serviceId = (int) $this->pdo->lastInsertId();

            if ($serviceId < 1) {
                throw new RuntimeException(
                    'The service could not be created.'
                );
            }

            $destinationIds = array_key_exists(
                'destination_ids',
                $data
            )
                ? $this->normalizeDestinationIds(
                    $data['destination_ids'],
                    $service['destination_id']
                )
                : [$service['destination_id']];

            $this->validatePublishedDestinations($destinationIds);

            $this->replaceServiceDestinations(
                $serviceId,
                $destinationIds
            );

            if (array_key_exists('itinerary_days', $data)) {
                $itineraryDays = $this->validateItineraryDays(
                    $data['itinerary_days']
                );

                $this->replaceItineraryDays(
                    $serviceId,
                    $itineraryDays
                );
            }

            $this->pdo->commit();

            return $serviceId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function updateService(int $serviceId, array $data): bool
    {
        if ($serviceId < 1) {
            throw new InvalidArgumentException(
                'Invalid service reference.'
            );
        }

        $service = $this->validateService($data);

        $existing = $this->findService($serviceId);

        if ($existing === null) {
            throw new InvalidArgumentException(
                'The selected service could not be found.'
            );
        }

        try {
            $this->pdo->beginTransaction();

            $this->validatePublishedDestinations([
                $service['destination_id'],
            ]);

            $statement = $this->pdo->prepare(
                'UPDATE services
                 SET
                    destination_id = :destination_id,
                    service_name = :service_name,
                    service_type = :service_type,
                    description = :description,
                    inclusions = :inclusions,
                    exclusions = :exclusions,
                    updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id'
            );

            $statement->execute([
                'destination_id' => $service['destination_id'],
                'service_name' => $service['service_name'],
                'service_type' => $service['service_type'],
                'description' => $service['description'],
                'inclusions' => $service['inclusions'],
                'exclusions' => $service['exclusions'],
                'id' => $serviceId,
            ]);

            /*
             * Only replace destination associations when the form
             * explicitly submits destination_ids.
             *
             * If the field is absent, preserve existing associations
             * and make sure the new primary destination is included.
             */
            if (array_key_exists('destination_ids', $data)) {
                $destinationIds = $this->normalizeDestinationIds(
                    $data['destination_ids'],
                    $service['destination_id']
                );

                $this->validatePublishedDestinations($destinationIds);

                $this->replaceServiceDestinations(
                    $serviceId,
                    $destinationIds
                );
            } else {
                $existingDestinationIds = array_map(
                    'intval',
                    array_column(
                        $this->getServiceDestinations($serviceId),
                        'destination_id'
                    )
                );

                $existingDestinationIds[] = $service['destination_id'];

                $existingDestinationIds = array_values(
                    array_unique($existingDestinationIds)
                );

                $this->validatePublishedDestinations(
                    $existingDestinationIds
                );

                $this->replaceServiceDestinations(
                    $serviceId,
                    $existingDestinationIds
                );
            }

            /*
             * An absent itinerary_days field means preserve the
             * current itinerary. An explicitly submitted empty array
             * means the administrator wants to clear it.
             */
            if (array_key_exists('itinerary_days', $data)) {
                $itineraryDays = $this->validateItineraryDays(
                    $data['itinerary_days']
                );

                $this->replaceItineraryDays(
                    $serviceId,
                    $itineraryDays
                );
            }

            $this->pdo->commit();

            return $statement->rowCount() > 0;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function addPrice(int $serviceId, array $data): int
    {
        if ($serviceId < 1 || $this->findService($serviceId) === null) {
            throw new InvalidArgumentException(
                'Please select a valid service.'
            );
        }

        $amount = trim((string) ($data['amount'] ?? ''));
        $currency = strtoupper(trim((string) ($data['currency'] ?? 'ETB')));
        $unit = trim((string) ($data['pricing_unit'] ?? ''));

        if (
            !preg_match('/^\d{1,10}(?:\.\d{1,2})?$/', $amount) ||
            (float) $amount <= 0
        ) {
            throw new InvalidArgumentException(
                'Enter a valid price greater than zero.'
            );
        }

        if (!preg_match('/^[A-Z]{3}$/', $currency)) {
            throw new InvalidArgumentException(
                'Enter a valid three-letter currency code.'
            );
        }

        if (!in_array($unit, self::PRICING_UNITS, true)) {
            throw new InvalidArgumentException(
                'Select a valid pricing unit.'
            );
        }

        $minimum = filter_var(
            $data['minimum_quantity'] ?? 1,
            FILTER_VALIDATE_INT
        );

        $maximumInput = trim(
            (string) ($data['maximum_quantity'] ?? '')
        );

        $maximum = $maximumInput === ''
            ? null
            : filter_var($maximumInput, FILTER_VALIDATE_INT);

        if ($minimum === false || $minimum < 1) {
            throw new InvalidArgumentException(
                'Minimum quantity must be at least one.'
            );
        }

        if (
            $maximum !== null &&
            ($maximum === false || $maximum < $minimum)
        ) {
            throw new InvalidArgumentException(
                'Maximum quantity cannot be lower than minimum quantity.'
            );
        }

        $validFrom = $this->validateDate(
            $data['valid_from'] ?? ''
        );

        $validUntil = $this->validateDate(
            $data['valid_until'] ?? ''
        );

        if (
            $validFrom !== null &&
            $validUntil !== null &&
            $validUntil < $validFrom
        ) {
            throw new InvalidArgumentException(
                'The price end date cannot be before its start date.'
            );
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO service_prices (
                service_id,
                amount,
                currency,
                pricing_unit,
                minimum_quantity,
                maximum_quantity,
                valid_from,
                valid_until,
                status
            ) VALUES (
                :service_id,
                :amount,
                :currency,
                :pricing_unit,
                :minimum_quantity,
                :maximum_quantity,
                :valid_from,
                :valid_until,
                :status
            )'
        );

        $statement->execute([
            'service_id' => $serviceId,
            'amount' => $amount,
            'currency' => $currency,
            'pricing_unit' => $unit,
            'minimum_quantity' => $minimum,
            'maximum_quantity' => $maximum,
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
            'status' => 'draft',
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    private function normalizeDestinationIds(
        mixed $input,
        int $primaryDestinationId
    ): array {
        if (!is_array($input)) {
            throw new InvalidArgumentException(
                'Please select valid destinations.'
            );
        }

        $destinationIds = [$primaryDestinationId];

        foreach ($input as $value) {
            $destinationId = filter_var(
                $value,
                FILTER_VALIDATE_INT
            );

            if ($destinationId === false || $destinationId < 1) {
                throw new InvalidArgumentException(
                    'One or more selected destinations are invalid.'
                );
            }

            $destinationIds[] = $destinationId;
        }

        return array_values(array_unique($destinationIds));
    }

    private function validatePublishedDestinations(
        array $destinationIds
    ): void {
        $destinationIds = array_values(
            array_unique(array_map('intval', $destinationIds))
        );

        if ($destinationIds === []) {
            throw new InvalidArgumentException(
                'Please select at least one destination.'
            );
        }

        $placeholders = implode(
            ', ',
            array_fill(0, count($destinationIds), '?')
        );

        $statement = $this->pdo->prepare(
            "SELECT id
             FROM destinations
             WHERE status = 'published'
               AND id IN ($placeholders)"
        );

        $statement->execute($destinationIds);

        $foundIds = array_map(
            'intval',
            $statement->fetchAll(PDO::FETCH_COLUMN)
        );

        sort($foundIds);
        $expectedIds = $destinationIds;
        sort($expectedIds);

        if ($foundIds !== $expectedIds) {
            throw new InvalidArgumentException(
                'One or more selected destinations are not published or no longer available.'
            );
        }
    }

    private function replaceServiceDestinations(
        int $serviceId,
        array $destinationIds
    ): void {
        $delete = $this->pdo->prepare(
            'DELETE FROM service_destinations
             WHERE service_id = :service_id'
        );

        $delete->execute([
            'service_id' => $serviceId,
        ]);

        $insert = $this->pdo->prepare(
            'INSERT INTO service_destinations (
                service_id,
                destination_id,
                sort_order
            ) VALUES (
                :service_id,
                :destination_id,
                :sort_order
            )'
        );

        foreach (array_values($destinationIds) as $index => $destinationId) {
            $insert->execute([
                'service_id' => $serviceId,
                'destination_id' => $destinationId,
                'sort_order' => $index,
            ]);
        }
    }

    private function validateItineraryDays(mixed $input): array
    {
        if (!is_array($input)) {
            throw new InvalidArgumentException(
                'The itinerary information is invalid.'
            );
        }

        $days = [];

        foreach (array_values($input) as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException(
                    'An itinerary day contains invalid information.'
                );
            }

            $title = trim((string) ($row['title'] ?? ''));
            $description = trim(
                (string) ($row['description'] ?? '')
            );
            $location = trim((string) ($row['location'] ?? ''));

            // Ignore completely empty rows from optional form fields.
            if (
                $title === '' &&
                $description === '' &&
                $location === ''
            ) {
                continue;
            }

            if ($title === '' || mb_strlen($title) > 200) {
                throw new InvalidArgumentException(
                    'Every itinerary day needs a title of no more than 200 characters.'
                );
            }

            if (mb_strlen($location) > 200) {
                throw new InvalidArgumentException(
                    'An itinerary location must not exceed 200 characters.'
                );
            }

            $days[] = [
                'day_number' => count($days) + 1,
                'title' => $title,
                'description' => $description !== ''
                    ? $description
                    : null,
                'location' => $location !== ''
                    ? $location
                    : null,
                'sort_order' => count($days),
            ];
        }

        return $days;
    }

    private function replaceItineraryDays(
        int $serviceId,
        array $days
    ): void {
        $delete = $this->pdo->prepare(
            'DELETE FROM service_itinerary_days
             WHERE service_id = :service_id'
        );

        $delete->execute([
            'service_id' => $serviceId,
        ]);

        if ($days === []) {
            return;
        }

        $insert = $this->pdo->prepare(
            'INSERT INTO service_itinerary_days (
                service_id,
                day_number,
                title,
                description,
                location,
                sort_order
            ) VALUES (
                :service_id,
                :day_number,
                :title,
                :description,
                :location,
                :sort_order
            )'
        );

        foreach ($days as $day) {
            $insert->execute([
                'service_id' => $serviceId,
                'day_number' => $day['day_number'],
                'title' => $day['title'],
                'description' => $day['description'],
                'location' => $day['location'],
                'sort_order' => $day['sort_order'],
            ]);
        }
    }

    private function validateService(array $data): array
    {
        $destinationId = filter_var(
            $data['destination_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $name = trim((string) ($data['service_name'] ?? ''));
        $type = trim((string) ($data['service_type'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $inclusions = trim((string) ($data['inclusions'] ?? ''));
        $exclusions = trim((string) ($data['exclusions'] ?? ''));

        if ($destinationId === false || $destinationId < 1) {
            throw new InvalidArgumentException(
                'Please select a destination.'
            );
        }

        if ($name === '' || mb_strlen($name) > 200) {
            throw new InvalidArgumentException(
                'Service name is required and must not exceed 200 characters.'
            );
        }

        if (!in_array($type, self::SERVICE_TYPES, true)) {
            throw new InvalidArgumentException(
                'Select a valid service type.'
            );
        }

        if ($description === '') {
            throw new InvalidArgumentException(
                'A service description is required.'
            );
        }

        return [
            'destination_id' => $destinationId,
            'service_name' => $name,
            'service_type' => $type,
            'description' => $description,
            'inclusions' => $inclusions !== '' ? $inclusions : null,
            'exclusions' => $exclusions !== '' ? $exclusions : null,
        ];
    }

    private function validateDate(mixed $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value
        );

        if (
            $date === false ||
            $date->format('Y-m-d') !== $value
        ) {
            throw new InvalidArgumentException(
                'Enter a valid price date.'
            );
        }

        return $value;
    }
}