<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;
use RuntimeException;
use Throwable;

final class AdminBookingRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function getSummary(): array
    {
        $statement = $this->pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'new') AS new_count,
                SUM(status = 'contacted') AS contacted_count,
                SUM(status = 'confirmed') AS confirmed_count,
                SUM(status = 'cancelled') AS cancelled_count,
                SUM(status = 'declined') AS declined_count
             FROM booking_enquiries"
        );

        $summary = $statement->fetch(PDO::FETCH_ASSOC) ?: [];

        $paymentStatement = $this->pdo->query(
            "SELECT
                COUNT(*) AS total_payments,
                SUM(status IN ('pending', 'under_review')) AS awaiting_review,
                SUM(status = 'approved') AS approved_payments,
                SUM(status = 'rejected') AS rejected_payments
             FROM booking_payments"
        );

        $payments = $paymentStatement->fetch(PDO::FETCH_ASSOC) ?: [];

        return array_merge($summary, $payments);
    }

    public function getBookings(
        string $status = 'all',
        int $limit = 100
    ): array {
        $allowedStatuses = [
            'all',
            'new',
            'contacted',
            'confirmed',
            'declined',
            'cancelled',
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'all';
        }

        $limit = max(1, min($limit, 250));

        $sql = "
            SELECT
                e.id,
                e.service_id,
                e.destination_id,
                e.customer_user_id,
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

                COALESCE(s.service_name, dest.name)
                    AS booking_title,

                dest.name AS destination_name,

                COALESCE(e.destination_id, s.destination_id)
                    AS linked_destination_id,

                r.id AS reservation_id,
                r.departure_id,
                r.traveller_count AS reserved_travellers,
                r.status AS reservation_status,
                r.hold_expires_at,
                r.confirmed_at,

                d.start_date AS departure_start_date,
                d.end_date AS departure_end_date,
                d.total_capacity AS departure_capacity,

                COALESCE(p.payment_count, 0) AS payment_count,
                COALESCE(p.approved_payment_count, 0)
                    AS approved_payment_count,
            COALESCE(p.payment_total, 0) AS payment_total,

            q.id AS active_quote_id,
            q.amount AS active_quote_amount,
            q.currency AS active_quote_currency,
            q.valid_until AS active_quote_valid_until

            FROM booking_enquiries e

            LEFT JOIN services s
                ON s.id = e.service_id

            LEFT JOIN destinations dest
                ON dest.id = COALESCE(e.destination_id, s.destination_id)

            LEFT JOIN booking_reservations r
                ON r.enquiry_id = e.id

            LEFT JOIN service_departures d
                ON d.id = r.departure_id

            LEFT JOIN (
                SELECT
                    enquiry_id,
                    COUNT(*) AS payment_count,
                    SUM(status = 'approved') AS approved_payment_count,
                    SUM(
                        CASE
                            WHEN status = 'approved' THEN amount
                            ELSE 0
                        END
                    ) AS payment_total
                FROM booking_payments
                GROUP BY enquiry_id
            ) p ON p.enquiry_id = e.id

                    LEFT JOIN (
            SELECT
                bq.enquiry_id,
                bq.id,
                bq.amount,
                bq.currency,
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
        ";

        if ($status !== 'all') {
            $sql .= " WHERE e.status = :status ";
        }

        $sql .= "
            ORDER BY
                CASE
                    WHEN e.status = 'new' THEN 1
                    WHEN e.status = 'contacted' THEN 2
                    WHEN e.status = 'confirmed' THEN 3
                    ELSE 4
                END,
                e.created_at DESC
            LIMIT {$limit}
        ";

        $statement = $this->pdo->prepare($sql);

        if ($status !== 'all') {
            $statement->bindValue(':status', $status);
        }

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findBooking(int $enquiryId): ?array
    {
        if ($enquiryId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                e.*,
                s.service_name,
                s.service_type,
                s.destination_id AS service_destination_id,
                dest.name AS destination_name,

                COALESCE(e.destination_id, s.destination_id)
                    AS linked_destination_id,

                r.id AS reservation_id,
                r.departure_id,
                r.traveller_count AS reserved_travellers,
                r.status AS reservation_status,
                r.hold_expires_at,
                r.confirmed_at,
                r.released_at,
                r.administrator_notes AS reservation_notes,

                d.start_date AS departure_start_date,
                d.end_date AS departure_end_date,
                d.total_capacity AS departure_capacity,
                d.status AS departure_status

             FROM booking_enquiries e

             LEFT JOIN services s
                ON s.id = e.service_id

             LEFT JOIN destinations dest
                ON dest.id = COALESCE(e.destination_id, s.destination_id)

             LEFT JOIN booking_reservations r
                ON r.enquiry_id = e.id

             LEFT JOIN service_departures d
                ON d.id = r.departure_id

             WHERE e.id = :enquiry_id
             LIMIT 1"
        );

        $statement->execute([
            'enquiry_id' => $enquiryId,
        ]);

        $booking = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            return null;
        }

        $booking['payments'] = $this->getPaymentsForBooking($enquiryId);

        $booking['quotes'] = $this->getQuotesForBooking($enquiryId);

        $booking['active_quote'] = null;

        foreach ($booking['quotes'] as $quote) {
            if ($quote['status'] === 'active') {
                $booking['active_quote'] = $quote;
                break;
            }
        }

        return $booking;
    }

    public function getPaymentsForBooking(int $enquiryId): array
    {
        $statement = $this->pdo->prepare(
            "SELECT
                id,
                enquiry_id,
                quote_id,
                amount,
                currency,
                payment_method,
                transaction_reference,
                receipt_path,
                status,
                verified_by,
                verified_at,
                created_at,
                updated_at
             FROM booking_payments
             WHERE enquiry_id = :enquiry_id
             ORDER BY created_at DESC, id DESC"
        );

        $statement->execute([
            'enquiry_id' => $enquiryId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
 * Retrieve quotation history for a booking.
 */
public function getQuotesForBooking(int $enquiryId): array
{
    if ($enquiryId < 1) {
        return [];
    }

    $statement = $this->pdo->prepare(
        "SELECT
            id,
            enquiry_id,
            amount,
            currency,
            quote_message,
            valid_until,
            status,
            created_by,
            created_at,
            updated_at
         FROM booking_quotes
         WHERE enquiry_id = :enquiry_id
         ORDER BY id DESC"
    );

    $statement->execute([
        'enquiry_id' => $enquiryId,
    ]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}


/**
 * Create a quotation or replace the existing active quotation.
 *
 * Previous quotations are preserved as superseded records.
 */
public function createQuote(
    int $enquiryId,
    int $administratorId,
    string $amount,
    string $currency,
    ?string $message = null,
    ?string $validUntil = null
): int {
    if ($enquiryId < 1 || $administratorId < 1) {
        throw new RuntimeException(
            'A valid booking and administrator are required.'
        );
    }

    $amount = trim($amount);
    $currency = strtoupper(trim($currency));
    $message = $message !== null ? trim($message) : null;
    $validUntil = $validUntil !== null
        ? trim($validUntil)
        : null;

    if (
        !preg_match('/\A(?:0|[1-9][0-9]{0,9})(?:\.[0-9]{1,2})?\z/', $amount) ||
        (float) $amount <= 0
    ) {
        throw new RuntimeException(
            'Enter a valid quotation amount.'
        );
    }

    if (!preg_match('/\A[A-Z]{3}\z/', $currency)) {
        throw new RuntimeException(
            'Enter a valid three-letter currency code.'
        );
    }

    if ($message !== null && strlen($message) > 10000) {
        throw new RuntimeException(
            'The quotation message is too long.'
        );
    }

    $formattedExpiry = null;

    if ($validUntil !== null && $validUntil !== '') {
        try {
            $expiry = new \DateTimeImmutable($validUntil);
        } catch (\Throwable $exception) {
            throw new RuntimeException(
                'Enter a valid quotation expiry date.'
            );
        }

        if ($expiry <= new \DateTimeImmutable()) {
            throw new RuntimeException(
                'The quotation expiry must be in the future.'
            );
        }

        $formattedExpiry = $expiry->format('Y-m-d H:i:s');
    }

    $this->pdo->beginTransaction();

    try {
        // Lock the enquiry before issuing a quotation.
        $bookingStatement = $this->pdo->prepare(
            "SELECT id, status
             FROM booking_enquiries
             WHERE id = :enquiry_id
             LIMIT 1
             FOR UPDATE"
        );

        $bookingStatement->execute([
            'enquiry_id' => $enquiryId,
        ]);

        $booking = $bookingStatement->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            throw new RuntimeException(
                'The booking could not be found.'
            );
        }

        if (!in_array(
            $booking['status'],
            ['new', 'contacted'],
            true
        )) {
            throw new RuntimeException(
                'A quotation cannot be issued for this booking status.'
            );
        }

        // Preserve previous quotations.
        $supersede = $this->pdo->prepare(
            "UPDATE booking_quotes
             SET status = 'superseded'
             WHERE enquiry_id = :enquiry_id
               AND status = 'active'"
        );

        $supersede->execute([
            'enquiry_id' => $enquiryId,
        ]);

        // Insert the new active quotation.
        $insert = $this->pdo->prepare(
            "INSERT INTO booking_quotes (
                enquiry_id,
                amount,
                currency,
                quote_message,
                valid_until,
                status,
                created_by
            ) VALUES (
                :enquiry_id,
                :amount,
                :currency,
                :quote_message,
                :valid_until,
                'active',
                :created_by
            )"
        );

        $insert->execute([
            'enquiry_id' => $enquiryId,
            'amount' => $amount,
            'currency' => $currency,
            'quote_message' => $message !== '' ? $message : null,
            'valid_until' => $formattedExpiry,
            'created_by' => $administratorId,
        ]);

        $quoteId = (int) $this->pdo->lastInsertId();

        $this->pdo->commit();

        return $quoteId;

    } catch (Throwable $exception) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        throw $exception;
    }
}

    public function getApprovedServices(): array
    {
        $statement = $this->pdo->query(
            "SELECT
                id,
                service_name,
                service_type,
                destination_id
             FROM services
             WHERE status = 'approved'
               AND service_type IN ('tour', 'experience', 'package')
             ORDER BY service_name ASC"
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDepartures(int $serviceId = 0): array
    {
        $sql = "
            SELECT
                d.id,
                d.service_id,
                d.start_date,
                d.end_date,
                d.total_capacity,
                d.status,
                d.administrator_notes,
                s.service_name,

                COALESCE(SUM(
                    CASE
                        WHEN r.status = 'confirmed'
                        THEN r.traveller_count
                        ELSE 0
                    END
                ), 0) AS confirmed_seats,

                COALESCE(SUM(
                    CASE
                        WHEN r.status = 'held'
                             AND r.hold_expires_at > NOW()
                        THEN r.traveller_count
                        ELSE 0
                    END
                ), 0) AS held_seats,

                GREATEST(
                    d.total_capacity - COALESCE(SUM(
                        CASE
                            WHEN r.status = 'confirmed'
                            THEN r.traveller_count
                            WHEN r.status = 'held'
                                 AND r.hold_expires_at > NOW()
                            THEN r.traveller_count
                            ELSE 0
                        END
                    ), 0),
                    0
                ) AS available_seats

            FROM service_departures d

            INNER JOIN services s
                ON s.id = d.service_id

            LEFT JOIN booking_reservations r
                ON r.departure_id = d.id
        ";

        if ($serviceId > 0) {
            $sql .= " WHERE d.service_id = :service_id ";
        }

        $sql .= "
            GROUP BY
                d.id,
                d.service_id,
                d.start_date,
                d.end_date,
                d.total_capacity,
                d.status,
                d.administrator_notes,
                s.service_name
            ORDER BY d.start_date DESC, d.id DESC
        ";

        $statement = $this->pdo->prepare($sql);

        if ($serviceId > 0) {
            $statement->execute([
                'service_id' => $serviceId,
            ]);
        } else {
            $statement->execute();
        }

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update payment verification.
     * Only approved or rejected decisions are accepted.
     */
    public function reviewPayment(
        int $paymentId,
        int $administratorId,
        string $decision
    ): bool {
        if ($paymentId < 1 || $administratorId < 1) {
            throw new RuntimeException(
                'A valid payment and administrator are required.'
            );
        }

        if (!in_array($decision, ['approved', 'rejected'], true)) {
            throw new RuntimeException(
                'Invalid payment verification decision.'
            );
        }

        $this->pdo->beginTransaction();

        try {
            $statement = $this->pdo->prepare(
                "SELECT id, status
                 FROM booking_payments
                 WHERE id = :payment_id
                 LIMIT 1
                 FOR UPDATE"
            );

            $statement->execute([
                'payment_id' => $paymentId,
            ]);

            $payment = $statement->fetch(PDO::FETCH_ASSOC);

            if (!$payment) {
                throw new RuntimeException(
                    'Payment record was not found.'
                );
            }

            if (!in_array(
                $payment['status'],
                ['pending', 'under_review'],
                true
            )) {
                throw new RuntimeException(
                    'This payment has already been reviewed.'
                );
            }

            $update = $this->pdo->prepare(
                "UPDATE booking_payments
                 SET status = :status,
                     verified_by = :administrator_id,
                     verified_at = NOW()
                 WHERE id = :payment_id
                   AND status IN ('pending', 'under_review')"
            );

            $update->execute([
                'status' => $decision,
                'administrator_id' => $administratorId,
                'payment_id' => $paymentId,
            ]);

            if ($update->rowCount() !== 1) {
                throw new RuntimeException(
                    'Payment verification could not be saved.'
                );
            }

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
