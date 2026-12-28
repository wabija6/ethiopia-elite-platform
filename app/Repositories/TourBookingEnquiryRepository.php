<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;
use RuntimeException;

final class TourBookingEnquiryRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Save a customer enquiry for a tour or package.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $serviceId = (int) ($data['service_id'] ?? 0);

        if ($serviceId < 1) {
            throw new InvalidArgumentException(
                'Invalid tour selection.'
            );
        }

        return $this->insertEnquiry(
            $serviceId,
            null,
            $data
        );
    }

    /**
     * Save a direct destination booking enquiry.
     *
     * @param array<string, mixed> $data
     */
    public function createDestination(array $data): int
    {
        $destinationId = (int) ($data['destination_id'] ?? 0);

        if ($destinationId < 1) {
            throw new InvalidArgumentException(
                'Invalid destination selection.'
            );
        }

        return $this->insertEnquiry(
            null,
            $destinationId,
            $data
        );
    }

    /**
     * Insert either a tour or destination enquiry.
     *
     * @param array<string, mixed> $data
     */
    private function insertEnquiry(
        ?int $serviceId,
        ?int $destinationId,
        array $data
    ): int {
        $customerUserId = isset($data['customer_user_id'])
            ? (int) $data['customer_user_id']
            : null;

        $fullName = trim((string) ($data['full_name'] ?? ''));
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $phone = trim((string) ($data['phone'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));

        $travellerCount = (int) ($data['traveller_count'] ?? 1);

        $startDate = $this->normalizeDate(
            $data['preferred_start_date'] ?? null
        );

        $endDate = $this->normalizeDate(
            $data['preferred_end_date'] ?? null
        );

        if ($fullName === '' || mb_strlen($fullName) > 180) {
            throw new InvalidArgumentException(
                'Please enter your name.'
            );
        }

        if (
            $email === ''
            || mb_strlen($email) > 190
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
        ) {
            throw new InvalidArgumentException(
                'Please enter a valid email address.'
            );
        }

        if (mb_strlen($phone) > 40) {
            throw new InvalidArgumentException(
                'The phone number is too long.'
            );
        }

        if ($travellerCount < 1 || $travellerCount > 1000) {
            throw new InvalidArgumentException(
                'Please enter a valid number of travellers.'
            );
        }

        if (
            $startDate !== null
            && $endDate !== null
            && $endDate < $startDate
        ) {
            throw new InvalidArgumentException(
                'The end date cannot be earlier than the start date.'
            );
        }

        $sql = "
            INSERT INTO booking_enquiries (
                service_id,
                destination_id,
                customer_user_id,
                full_name,
                email,
                phone,
                preferred_start_date,
                preferred_end_date,
                traveller_count,
                message,
                status
            ) VALUES (
                :service_id,
                :destination_id,
                :customer_user_id,
                :full_name,
                :email,
                :phone,
                :preferred_start_date,
                :preferred_end_date,
                :traveller_count,
                :message,
                'new'
            )
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'service_id' => $serviceId,
            'destination_id' => $destinationId,
            'customer_user_id' => $customerUserId,
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'preferred_start_date' => $startDate,
            'preferred_end_date' => $endDate,
            'traveller_count' => $travellerCount,
            'message' => $message !== '' ? $message : null,
        ]);

        $enquiryId = (int) $this->pdo->lastInsertId();

        if ($enquiryId < 1) {
            throw new RuntimeException(
                'The booking enquiry could not be saved.'
            );
        }

        return $enquiryId;
    }

    /**
 * Retrieve bookings and active quotations belonging to one customer.
 *
 * @return array<int, array<string, mixed>>
 */
public function getCustomerBookings(int $customerUserId): array
{
    if ($customerUserId < 1) {
        return [];
    }

    $sql = "
        SELECT
            e.id,
            e.service_id,
            e.destination_id,
            e.full_name,
            e.email,
            e.phone,
            e.preferred_start_date,
            e.preferred_end_date,
            e.traveller_count,
            e.message,
            e.status,
            e.created_at,
            e.updated_at,

            s.service_name,
            s.service_type,

            d.name AS destination_name,
            d.slug AS destination_slug,

            q.id AS active_quote_id,
            q.amount AS active_quote_amount,
            q.currency AS active_quote_currency,
            q.quote_message AS active_quote_message,
            q.valid_until AS active_quote_valid_until

        FROM booking_enquiries e

        LEFT JOIN services s
            ON s.id = e.service_id

        LEFT JOIN destinations d
            ON d.id = COALESCE(e.destination_id, s.destination_id)

        LEFT JOIN (
            SELECT
                bq.enquiry_id,
                bq.id,
                bq.amount,
                bq.currency,
                bq.quote_message,
                bq.valid_until

            FROM booking_quotes bq

            INNER JOIN (
                SELECT
                    enquiry_id,
                    MAX(id) AS latest_id

                FROM booking_quotes

                WHERE status = 'active'

                GROUP BY enquiry_id

            ) latest ON latest.latest_id = bq.id

        ) q ON q.enquiry_id = e.id

        WHERE e.customer_user_id = :customer_user_id

        ORDER BY e.created_at DESC, e.id DESC
    ";

    $statement = $this->pdo->prepare($sql);

    $statement->execute([
        'customer_user_id' => $customerUserId,
    ]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

    private function normalizeDate(mixed $value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $dateValue = trim((string) $value);

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateValue
        );

        $errors = DateTimeImmutable::getLastErrors();

        if (
            $date === false
            || (
                $errors !== false
                && (
                    $errors['warning_count'] > 0
                    || $errors['error_count'] > 0
                )
            )
            || $date->format('Y-m-d') !== $dateValue
        ) {
            throw new InvalidArgumentException(
                'Please enter a valid travel date.'
            );
        }

        return $date->format('Y-m-d');
    }
}
