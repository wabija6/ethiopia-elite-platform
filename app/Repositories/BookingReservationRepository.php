<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use DateTimeImmutable;
use PDO;
use RuntimeException;
use Throwable;

final class BookingReservationRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Create a departure for an approved tour, experience or package.
     */
    public function createDeparture(
        int $serviceId,
        string $startDate,
        ?string $endDate,
        int $totalCapacity,
        ?string $administratorNotes = null
    ): int {
        if ($serviceId < 1 || $totalCapacity < 1) {
            throw new RuntimeException(
                'A valid service and departure capacity are required.'
            );
        }

        $start = $this->parseDate($startDate);

        if ($endDate !== null && trim($endDate) !== '') {
            $end = $this->parseDate($endDate);

            if ($end < $start) {
                throw new RuntimeException(
                    'The return date cannot be before the departure date.'
                );
            }
        } else {
            $endDate = null;
        }

        $futureCheck = $this->pdo->prepare(
            "SELECT CASE
                WHEN :start_date >= CURRENT_DATE() THEN 1
                ELSE 0
             END"
        );

        $futureCheck->execute([
            'start_date' => $startDate,
        ]);

        if ((int) $futureCheck->fetchColumn() !== 1) {
            throw new RuntimeException(
                'A departure cannot be scheduled in the past.'
            );
        }

        $serviceStatement = $this->pdo->prepare(
            "SELECT id, service_type, status
             FROM services
             WHERE id = :service_id
             LIMIT 1"
        );

        $serviceStatement->execute([
            'service_id' => $serviceId,
        ]);

        $service = $serviceStatement->fetch(PDO::FETCH_ASSOC);

        if (!$service || $service['status'] !== 'approved') {
            throw new RuntimeException(
                'Only approved services can have scheduled departures.'
            );
        }

        if (!in_array(
            $service['service_type'],
            ['tour', 'experience', 'package'],
            true
        )) {
            throw new RuntimeException(
                'Departures are only available for tours, experiences and packages.'
            );
        }

        $statement = $this->pdo->prepare(
            "INSERT INTO service_departures (
                service_id,
                start_date,
                end_date,
                total_capacity,
                status,
                administrator_notes
            ) VALUES (
                :service_id,
                :start_date,
                :end_date,
                :total_capacity,
                'scheduled',
                :administrator_notes
            )"
        );

        $statement->execute([
            'service_id' => $serviceId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_capacity' => $totalCapacity,
            'administrator_notes' => $administratorNotes,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * List future scheduled departures and calculate seat availability.
     */
    public function getDeparturesForService(int $serviceId): array
    {
        if ($serviceId < 1) {
            return [];
        }

        $statement = $this->pdo->prepare(
            "SELECT
                d.id,
                d.service_id,
                d.start_date,
                d.end_date,
                d.total_capacity,
                d.status,

                COALESCE(
                    SUM(
                        CASE
                            WHEN r.status = 'confirmed'
                                THEN r.traveller_count
                            ELSE 0
                        END
                    ),
                    0
                ) AS confirmed_seats,

                COALESCE(
                    SUM(
                        CASE
                            WHEN r.status = 'held'
                                 AND r.hold_expires_at > NOW()
                                THEN r.traveller_count
                            ELSE 0
                        END
                    ),
                    0
                ) AS held_seats,

                COALESCE(
                    SUM(
                        CASE
                            WHEN r.status = 'confirmed'
                                THEN r.traveller_count
                            WHEN r.status = 'held'
                                 AND r.hold_expires_at > NOW()
                                THEN r.traveller_count
                            ELSE 0
                        END
                    ),
                    0
                ) AS reserved_seats,

                GREATEST(
                    d.total_capacity - COALESCE(
                        SUM(
                            CASE
                                WHEN r.status = 'confirmed'
                                    THEN r.traveller_count
                                WHEN r.status = 'held'
                                     AND r.hold_expires_at > NOW()
                                    THEN r.traveller_count
                                ELSE 0
                            END
                        ),
                        0
                    ),
                    0
                ) AS available_seats

             FROM service_departures d

             LEFT JOIN booking_reservations r
                ON r.departure_id = d.id

             WHERE d.service_id = :service_id
               AND d.status = 'scheduled'
               AND d.start_date >= CURRENT_DATE()

             GROUP BY
                d.id,
                d.service_id,
                d.start_date,
                d.end_date,
                d.total_capacity,
                d.status

             ORDER BY d.start_date ASC, d.id ASC"
        );

        $statement->execute([
            'service_id' => $serviceId,
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a temporary reservation hold.
     *
     * Lock order:
     * departure -> enquiry -> reservation.
     */
    public function createHold(
        int $enquiryId,
        int $departureId,
        int $holdMinutes = 15
    ): array {
        if ($enquiryId < 1 || $departureId < 1) {
            throw new RuntimeException(
                'A valid enquiry and departure are required.'
            );
        }

        if ($holdMinutes < 1 || $holdMinutes > 60) {
            throw new RuntimeException(
                'Hold duration must be between 1 and 60 minutes.'
            );
        }

        $this->pdo->beginTransaction();

        try {
            /*
             * LOCK 1: Departure.
             *
             * This serializes seat allocation for the same departure.
             */
            $departureStatement = $this->pdo->prepare(
                "SELECT
                    d.id,
                    d.service_id,
                    d.start_date,
                    d.total_capacity,
                    d.status,
                    s.status AS service_status,
                    s.service_type

                 FROM service_departures d

                 INNER JOIN services s
                    ON s.id = d.service_id

                 WHERE d.id = :departure_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $departureStatement->execute([
                'departure_id' => $departureId,
            ]);

            $departure = $departureStatement->fetch(PDO::FETCH_ASSOC);

            if (!$departure || $departure['status'] !== 'scheduled') {
                throw new RuntimeException(
                    'This departure is not available.'
                );
            }

            if ($departure['service_status'] !== 'approved') {
                throw new RuntimeException(
                    'This service is not currently approved.'
                );
            }

            if (!in_array(
                $departure['service_type'],
                ['tour', 'experience', 'package'],
                true
            )) {
                throw new RuntimeException(
                    'This service cannot use departure-based reservations.'
                );
            }

            $dateCheck = $this->pdo->prepare(
                "SELECT CASE
                    WHEN :start_date >= CURRENT_DATE() THEN 1
                    ELSE 0
                 END"
            );

            $dateCheck->execute([
                'start_date' => $departure['start_date'],
            ]);

            if ((int) $dateCheck->fetchColumn() !== 1) {
                throw new RuntimeException(
                    'Past departures cannot be reserved.'
                );
            }

            /*
             * LOCK 2: Booking enquiry.
             */
            $enquiryStatement = $this->pdo->prepare(
                "SELECT
                    id,
                    service_id,
                    traveller_count,
                    preferred_start_date,
                    status

                 FROM booking_enquiries

                 WHERE id = :enquiry_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $enquiryStatement->execute([
                'enquiry_id' => $enquiryId,
            ]);

            $enquiry = $enquiryStatement->fetch(PDO::FETCH_ASSOC);

            if (!$enquiry) {
                throw new RuntimeException(
                    'Booking enquiry was not found.'
                );
            }

            if (
                (int) $enquiry['service_id']
                !== (int) $departure['service_id']
            ) {
                throw new RuntimeException(
                    'This departure does not belong to the enquiry service.'
                );
            }

            if (!in_array(
                $enquiry['status'],
                ['new', 'contacted'],
                true
            )) {
                throw new RuntimeException(
                    'This enquiry is not eligible for a new reservation.'
                );
            }

            $travellers = (int) $enquiry['traveller_count'];

            if ($travellers < 1) {
                throw new RuntimeException(
                    'The enquiry has an invalid traveller count.'
                );
            }

            /*
             * An enquiry with a requested date must use that date.
             */
            $preferredDate = trim(
                (string) ($enquiry['preferred_start_date'] ?? '')
            );

            if (
                $preferredDate !== ''
                && $preferredDate !== $departure['start_date']
            ) {
                throw new RuntimeException(
                    'The selected departure date does not match the customer requested date.'
                );
            }

            /*
             * Check that an approved price is valid for this departure
             * and that the traveller quantity is permitted.
             */
            $priceStatement = $this->pdo->prepare(
                "SELECT
                    id,
                    amount,
                    currency,
                    pricing_unit,
                    minimum_quantity,
                    maximum_quantity

                 FROM service_prices

                 WHERE service_id = :service_id
                   AND status = 'approved'
                   AND (valid_from IS NULL OR valid_from <= :start_date)
                   AND (valid_until IS NULL OR valid_until >= :end_date)
                   AND pricing_unit IN ('per_person', 'per_package')

                 ORDER BY valid_from DESC, id DESC

                 LIMIT 1"
            );

            $priceStatement->execute([
                'service_id' => (int) $departure['service_id'],
                'start_date' => $departure['start_date'],
                'end_date' => $departure['start_date'],
            ]);

            $price = $priceStatement->fetch(PDO::FETCH_ASSOC);

            if (!$price) {
                throw new RuntimeException(
                    'There is no approved price valid for this departure.'
                );
            }

            $minimumQuantity = max(
                1,
                (int) ($price['minimum_quantity'] ?? 1)
            );

            $maximumQuantity = $price['maximum_quantity'] !== null
                ? (int) $price['maximum_quantity']
                : null;

            if ($travellers < $minimumQuantity) {
                throw new RuntimeException(
                    "This service requires at least {$minimumQuantity} traveller(s)."
                );
            }

            if (
                $maximumQuantity !== null
                && $maximumQuantity > 0
                && $travellers > $maximumQuantity
            ) {
                throw new RuntimeException(
                    "This service allows a maximum of {$maximumQuantity} traveller(s) per booking."
                );
            }

            /*
             * Expire previous holds for this departure.
             *
             * The departure row is already locked, so another allocation
             * operation for this departure cannot race this update.
             */
            $expireStatement = $this->pdo->prepare(
                "UPDATE booking_reservations

                 SET status = 'expired',
                     released_at = NOW()

                 WHERE departure_id = :departure_id
                   AND status = 'held'
                   AND hold_expires_at <= NOW()"
            );

            $expireStatement->execute([
                'departure_id' => $departureId,
            ]);

            /*
             * LOCK 3: Existing reservation for this enquiry.
             */
            $existingStatement = $this->pdo->prepare(
                "SELECT
                    id,
                    departure_id,
                    status,
                    hold_expires_at

                 FROM booking_reservations

                 WHERE enquiry_id = :enquiry_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $existingStatement->execute([
                'enquiry_id' => $enquiryId,
            ]);

            $existing = $existingStatement->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                if ($existing['status'] === 'confirmed') {
                    throw new RuntimeException(
                        'This enquiry already has a confirmed reservation.'
                    );
                }

                /*
                 * A reservation is not silently moved between departures.
                 * Doing so without locking the old departure could cause
                 * incorrect capacity calculations.
                 */
                if (
                    (int) $existing['departure_id'] !== $departureId
                ) {
                    throw new RuntimeException(
                        'This enquiry already has a reservation for another departure. Do not move it automatically.'
                    );
                }

                if ($existing['status'] === 'held') {
                    $activeHoldStatement = $this->pdo->prepare(
                        "SELECT CASE
                            WHEN hold_expires_at > NOW() THEN 1
                            ELSE 0
                         END

                         FROM booking_reservations

                         WHERE id = :reservation_id"
                    );

                    $activeHoldStatement->execute([
                        'reservation_id' => (int) $existing['id'],
                    ]);

                    if ((int) $activeHoldStatement->fetchColumn() === 1) {
                        throw new RuntimeException(
                            'This enquiry already has an active seat hold.'
                        );
                    }

                    $expireExisting = $this->pdo->prepare(
                        "UPDATE booking_reservations

                         SET status = 'expired',
                             released_at = NOW()

                         WHERE id = :reservation_id
                           AND status = 'held'"
                    );

                    $expireExisting->execute([
                        'reservation_id' => (int) $existing['id'],
                    ]);
                }

                if (!in_array(
                    $existing['status'],
                    ['released', 'expired', 'held'],
                    true
                )) {
                    throw new RuntimeException(
                        'This enquiry already has a reservation that cannot be reused.'
                    );
                }
            }

            /*
             * Calculate occupied seats.
             */
            $capacityStatement = $this->pdo->prepare(
                "SELECT COALESCE(SUM(traveller_count), 0)

                 FROM booking_reservations

                 WHERE departure_id = :departure_id

                   AND (
                       status = 'confirmed'

                       OR (
                           status = 'held'
                           AND hold_expires_at > NOW()
                       )
                   )"
            );

            $capacityStatement->execute([
                'departure_id' => $departureId,
            ]);

            $reservedSeats = (int) $capacityStatement->fetchColumn();

            $availableSeats =
                (int) $departure['total_capacity'] - $reservedSeats;

            if ($travellers > $availableSeats) {
                throw new RuntimeException(
                    "Not enough seats available. Only {$availableSeats} seat(s) remain."
                );
            }

            /*
             * Reuse an expired/released reservation for the same departure.
             */
            if ($existing) {
                $reservationStatement = $this->pdo->prepare(
                    "UPDATE booking_reservations

                     SET departure_id = :departure_id,
                         traveller_count = :traveller_count,
                         status = 'held',
                         hold_expires_at = DATE_ADD(
                             NOW(),
                             INTERVAL {$holdMinutes} MINUTE
                         ),
                         confirmed_at = NULL,
                         released_at = NULL,
                         administrator_notes = NULL

                     WHERE id = :reservation_id"
                );

                $reservationStatement->execute([
                    'departure_id' => $departureId,
                    'traveller_count' => $travellers,
                    'reservation_id' => (int) $existing['id'],
                ]);

                $reservationId = (int) $existing['id'];
            } else {
                $reservationStatement = $this->pdo->prepare(
                    "INSERT INTO booking_reservations (
                        enquiry_id,
                        departure_id,
                        traveller_count,
                        status,
                        hold_expires_at
                    ) VALUES (
                        :enquiry_id,
                        :departure_id,
                        :traveller_count,
                        'held',
                        DATE_ADD(NOW(), INTERVAL {$holdMinutes} MINUTE)
                    )"
                );

                $reservationStatement->execute([
                    'enquiry_id' => $enquiryId,
                    'departure_id' => $departureId,
                    'traveller_count' => $travellers,
                ]);

                $reservationId = (int) $this->pdo->lastInsertId();
            }

            $this->pdo->commit();

            return [
                'reservation_id' => $reservationId,
                'enquiry_id' => $enquiryId,
                'departure_id' => $departureId,
                'traveller_count' => $travellers,
                'status' => 'held',
                'hold_minutes' => $holdMinutes,
            ];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    /**
     * Confirm a reservation only when sufficient approved payment exists.
     */
    public function confirmReservation(int $reservationId): bool
    {
        if ($reservationId < 1) {
            throw new RuntimeException(
                'A valid reservation is required.'
            );
        }

        $this->pdo->beginTransaction();

        try {
            /*
             * Read IDs without locking, then acquire locks in a consistent
             * departure -> enquiry -> reservation order.
             */
            $identityStatement = $this->pdo->prepare(
                "SELECT departure_id, enquiry_id

                 FROM booking_reservations

                 WHERE id = :reservation_id

                 LIMIT 1"
            );

            $identityStatement->execute([
                'reservation_id' => $reservationId,
            ]);

            $identity = $identityStatement->fetch(PDO::FETCH_ASSOC);

            if (!$identity) {
                throw new RuntimeException(
                    'Reservation was not found.'
                );
            }

            $departureId = (int) $identity['departure_id'];
            $enquiryId = (int) $identity['enquiry_id'];

            /*
             * LOCK 1: Departure.
             */
            $departureStatement = $this->pdo->prepare(
                "SELECT
                    d.id,
                    d.service_id,
                    d.start_date,
                    d.status,
                    s.status AS service_status,
                    s.service_type

                 FROM service_departures d

                 INNER JOIN services s
                    ON s.id = d.service_id

                 WHERE d.id = :departure_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $departureStatement->execute([
                'departure_id' => $departureId,
            ]);

            $departure = $departureStatement->fetch(PDO::FETCH_ASSOC);

            if (!$departure) {
                throw new RuntimeException(
                    'The associated departure no longer exists.'
                );
            }

            /*
             * LOCK 2: Enquiry.
             */
            $enquiryStatement = $this->pdo->prepare(
                "SELECT
                    id,
                    service_id,
                    traveller_count,
                    status

                 FROM booking_enquiries

                 WHERE id = :enquiry_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $enquiryStatement->execute([
                'enquiry_id' => $enquiryId,
            ]);

            $enquiry = $enquiryStatement->fetch(PDO::FETCH_ASSOC);

            if (!$enquiry) {
                throw new RuntimeException(
                    'The associated booking enquiry no longer exists.'
                );
            }

            /*
             * LOCK 3: Reservation.
             */
            $reservationStatement = $this->pdo->prepare(
                "SELECT
                    id,
                    departure_id,
                    enquiry_id,
                    traveller_count,
                    status,
                    hold_expires_at

                 FROM booking_reservations

                 WHERE id = :reservation_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $reservationStatement->execute([
                'reservation_id' => $reservationId,
            ]);

            $reservation = $reservationStatement->fetch(PDO::FETCH_ASSOC);

            if (!$reservation) {
                throw new RuntimeException(
                    'Reservation was not found.'
                );
            }

            if (
                (int) $reservation['departure_id'] !== $departureId
                || (int) $reservation['enquiry_id'] !== $enquiryId
            ) {
                throw new RuntimeException(
                    'The reservation details changed. Please try again.'
                );
            }

            if (
                (int) $enquiry['service_id']
                !== (int) $departure['service_id']
            ) {
                throw new RuntimeException(
                    'The reservation does not match its service.'
                );
            }

            if ($reservation['status'] === 'confirmed') {
                $this->verifyApprovedPayment($enquiry, $departure);

                $this->pdo->commit();

                return true;
            }

            if (
                $reservation['status'] !== 'held'
                || $reservation['hold_expires_at'] === null
            ) {
                throw new RuntimeException(
                    'This reservation is no longer on hold.'
                );
            }

            $holdCheck = $this->pdo->prepare(
                "SELECT CASE
                    WHEN :expiry > NOW() THEN 1
                    ELSE 0
                 END"
            );

            $holdCheck->execute([
                'expiry' => $reservation['hold_expires_at'],
            ]);

            if ((int) $holdCheck->fetchColumn() !== 1) {
                /*
                 * Commit the expiration before reporting the error.
                 * Otherwise the catch block would roll back this update.
                 */
                $expireStatement = $this->pdo->prepare(
                    "UPDATE booking_reservations

                     SET status = 'expired',
                         released_at = NOW()

                     WHERE id = :reservation_id
                       AND status = 'held'"
                );

                $expireStatement->execute([
                    'reservation_id' => $reservationId,
                ]);

                $this->pdo->commit();

                throw new RuntimeException(
                    'This reservation hold has expired. Create a new hold before confirming.'
                );
            }

            if ($departure['status'] !== 'scheduled') {
                throw new RuntimeException(
                    'This departure is no longer accepting reservations.'
                );
            }

            if ($departure['service_status'] !== 'approved') {
                throw new RuntimeException(
                    'This service is no longer approved.'
                );
            }

            if (!in_array(
                $departure['service_type'],
                ['tour', 'experience', 'package'],
                true
            )) {
                throw new RuntimeException(
                    'This service cannot use departure-based reservations.'
                );
            }

            if (!in_array(
                $enquiry['status'],
                ['new', 'contacted'],
                true
            )) {
                throw new RuntimeException(
                    'This enquiry cannot be confirmed in its current status.'
                );
            }

            if (
                (int) $reservation['traveller_count']
                !== (int) $enquiry['traveller_count']
            ) {
                throw new RuntimeException(
                    'The reservation traveller count does not match the enquiry.'
                );
            }

            /*
             * Payment verification is mandatory.
             */
            $this->verifyApprovedPayment($enquiry, $departure);

            $updateReservation = $this->pdo->prepare(
                "UPDATE booking_reservations

                 SET status = 'confirmed',
                     confirmed_at = NOW(),
                     hold_expires_at = NULL

                 WHERE id = :reservation_id
                   AND status = 'held'"
            );

            $updateReservation->execute([
                'reservation_id' => $reservationId,
            ]);

            if ($updateReservation->rowCount() !== 1) {
                throw new RuntimeException(
                    'The reservation could not be confirmed.'
                );
            }

            $updateEnquiry = $this->pdo->prepare(
                "UPDATE booking_enquiries

                 SET status = 'confirmed'

                 WHERE id = :enquiry_id
                   AND status IN ('new', 'contacted')"
            );

            $updateEnquiry->execute([
                'enquiry_id' => $enquiryId,
            ]);

            if ($updateEnquiry->rowCount() !== 1) {
                throw new RuntimeException(
                    'The booking enquiry could not be confirmed.'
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

    /**
     * Verify approved payments using exact integer minor units.
     *
     * No BCMath extension and no floating-point arithmetic are required.
     */
    private function verifyApprovedPayment(
        array $enquiry,
        array $departure
    ): void {
        $priceStatement = $this->pdo->prepare(
            "SELECT
                amount,
                currency,
                pricing_unit,
                minimum_quantity,
                maximum_quantity

             FROM service_prices

             WHERE service_id = :service_id
               AND status = 'approved'
               AND (valid_from IS NULL OR valid_from <= :start_date)
               AND (valid_until IS NULL OR valid_until >= :end_date)
               AND pricing_unit IN ('per_person', 'per_package')

             ORDER BY valid_from DESC, id DESC

             LIMIT 1"
        );

        $priceStatement->execute([
            'service_id' => (int) $departure['service_id'],
            'start_date' => $departure['start_date'],
            'end_date' => $departure['start_date'],
        ]);

        $price = $priceStatement->fetch(PDO::FETCH_ASSOC);

        if (!$price) {
            throw new RuntimeException(
                'There is no approved price valid for this departure. Payment cannot be verified.'
            );
        }

        $travellers = (int) $enquiry['traveller_count'];

        if ($travellers < 1) {
            throw new RuntimeException(
                'The booking has an invalid traveller count.'
            );
        }

        $minimumQuantity = max(
            1,
            (int) ($price['minimum_quantity'] ?? 1)
        );

        $maximumQuantity = $price['maximum_quantity'] !== null
            ? (int) $price['maximum_quantity']
            : null;

        if ($travellers < $minimumQuantity) {
            throw new RuntimeException(
                "This service requires at least {$minimumQuantity} traveller(s)."
            );
        }

        if (
            $maximumQuantity !== null
            && $maximumQuantity > 0
            && $travellers > $maximumQuantity
        ) {
            throw new RuntimeException(
                "This service allows a maximum of {$maximumQuantity} traveller(s) per booking."
            );
        }

        $unitAmountMinor = $this->decimalToMinorUnits(
            (string) $price['amount']
        );

        if ($unitAmountMinor <= 0) {
            throw new RuntimeException(
                'The approved service price is invalid.'
            );
        }

        if ($price['pricing_unit'] === 'per_person') {
            if (
                $unitAmountMinor > intdiv(PHP_INT_MAX, $travellers)
            ) {
                throw new RuntimeException(
                    'The calculated booking amount is too large.'
                );
            }

            $expectedAmountMinor = $unitAmountMinor * $travellers;
        } else {
            $expectedAmountMinor = $unitAmountMinor;
        }

        $currency = strtoupper(trim((string) $price['currency']));

        if ($currency === '') {
            throw new RuntimeException(
                'The approved service price has no valid currency.'
            );
        }

        /*
         * SUM(DECIMAL) returns a decimal string.
         * Convert it to integer minor units without using float.
         */
        $paymentStatement = $this->pdo->prepare(
            "SELECT COALESCE(SUM(amount), 0)

             FROM booking_payments

             WHERE enquiry_id = :enquiry_id
               AND status = 'approved'
               AND currency = :currency"
        );

        $paymentStatement->execute([
            'enquiry_id' => (int) $enquiry['id'],
            'currency' => $currency,
        ]);

        $approvedAmount = (string) $paymentStatement->fetchColumn();

        $approvedAmountMinor = $this->decimalToMinorUnits(
            $approvedAmount
        );

        if ($approvedAmountMinor < $expectedAmountMinor) {
            $expectedAmount = $this->minorUnitsToDecimal(
                $expectedAmountMinor
            );

            throw new RuntimeException(
                'Payment has not been fully verified. The approved payment total must cover '
                . $currency . ' ' . $expectedAmount . '.'
            );
        }
    }

    /**
     * Convert a DECIMAL(12,2) amount into integer minor units.
     *
     * Example:
     * 18500.50 becomes 1850050.
     *
     * No floating-point arithmetic is used.
     */
    private function decimalToMinorUnits(string $amount): int
    {
        $amount = trim($amount);

        if (!preg_match('/^(\d+)(?:\.(\d{1,2}))?$/', $amount, $matches)) {
            throw new RuntimeException(
                'A payment or price contains an invalid decimal amount.'
            );
        }

        $whole = $matches[1];
        $fraction = str_pad(
            $matches[2] ?? '',
            2,
            '0',
            STR_PAD_RIGHT
        );

        $whole = ltrim($whole, '0');

        if ($whole === '') {
            $whole = '0';
        }

        $minorString = $whole . $fraction;

        $minorString = ltrim($minorString, '0');

        if ($minorString === '') {
            return 0;
        }

        $maximum = (string) PHP_INT_MAX;

        if (
            strlen($minorString) > strlen($maximum)
            || (
                strlen($minorString) === strlen($maximum)
                && strcmp($minorString, $maximum) > 0
            )
        ) {
            throw new RuntimeException(
                'A payment or price amount exceeds the supported limit.'
            );
        }

        return (int) $minorString;
    }

    /**
     * Convert integer minor units to a formatted decimal string.
     */
    private function minorUnitsToDecimal(int $amount): string
    {
        if ($amount < 0) {
            throw new RuntimeException(
                'A payment amount cannot be negative.'
            );
        }

        $whole = intdiv($amount, 100);
        $fraction = $amount % 100;

        return $whole . '.' . str_pad(
            (string) $fraction,
            2,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Release a held reservation or cancel a confirmed reservation.
     *
     * Lock order:
     * departure -> enquiry -> reservation.
     */
    public function releaseReservation(
        int $reservationId,
        ?string $administratorNotes = null
    ): bool {
        if ($reservationId < 1) {
            throw new RuntimeException(
                'A valid reservation is required.'
            );
        }

        $this->pdo->beginTransaction();

        try {
            $identityStatement = $this->pdo->prepare(
                "SELECT departure_id, enquiry_id

                 FROM booking_reservations

                 WHERE id = :reservation_id

                 LIMIT 1"
            );

            $identityStatement->execute([
                'reservation_id' => $reservationId,
            ]);

            $identity = $identityStatement->fetch(PDO::FETCH_ASSOC);

            if (!$identity) {
                throw new RuntimeException(
                    'Reservation was not found.'
                );
            }

            $departureId = (int) $identity['departure_id'];
            $enquiryId = (int) $identity['enquiry_id'];

            /*
             * LOCK 1: Departure.
             */
            $departureLock = $this->pdo->prepare(
                "SELECT id

                 FROM service_departures

                 WHERE id = :departure_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $departureLock->execute([
                'departure_id' => $departureId,
            ]);

            if (!$departureLock->fetchColumn()) {
                throw new RuntimeException(
                    'The associated departure was not found.'
                );
            }

            /*
             * LOCK 2: Enquiry.
             */
            $enquiryLock = $this->pdo->prepare(
                "SELECT id, status

                 FROM booking_enquiries

                 WHERE id = :enquiry_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $enquiryLock->execute([
                'enquiry_id' => $enquiryId,
            ]);

            $enquiry = $enquiryLock->fetch(PDO::FETCH_ASSOC);

            if (!$enquiry) {
                throw new RuntimeException(
                    'The associated booking enquiry was not found.'
                );
            }

            /*
             * LOCK 3: Reservation.
             */
            $reservationLock = $this->pdo->prepare(
                "SELECT id, status

                 FROM booking_reservations

                 WHERE id = :reservation_id

                 LIMIT 1
                 FOR UPDATE"
            );

            $reservationLock->execute([
                'reservation_id' => $reservationId,
            ]);

            $reservation = $reservationLock->fetch(PDO::FETCH_ASSOC);

            if (!$reservation) {
                throw new RuntimeException(
                    'Reservation was not found.'
                );
            }

            if (!in_array(
                $reservation['status'],
                ['held', 'confirmed'],
                true
            )) {
                $this->pdo->commit();

                return false;
            }

            $wasConfirmed = $reservation['status'] === 'confirmed';

            $updateReservation = $this->pdo->prepare(
                "UPDATE booking_reservations

                 SET status = 'released',
                     released_at = NOW(),
                     hold_expires_at = NULL,
                     administrator_notes = :administrator_notes

                 WHERE id = :reservation_id
                   AND status IN ('held', 'confirmed')"
            );

            $updateReservation->execute([
                'reservation_id' => $reservationId,
                'administrator_notes' => $administratorNotes,
            ]);

            if ($updateReservation->rowCount() !== 1) {
                throw new RuntimeException(
                    'The reservation could not be released.'
                );
            }

            if (
                $wasConfirmed
                && $enquiry['status'] === 'confirmed'
            ) {
                $updateEnquiry = $this->pdo->prepare(
                    "UPDATE booking_enquiries

                     SET status = 'cancelled'

                     WHERE id = :enquiry_id
                       AND status = 'confirmed'"
                );

                $updateEnquiry->execute([
                    'enquiry_id' => $enquiryId,
                ]);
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

    /**
     * Strictly validate a YYYY-MM-DD date.
     */
    private function parseDate(string $date): DateTimeImmutable
    {
        $parsed = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date
        );

        $errors = DateTimeImmutable::getLastErrors();

        if (
            $parsed === false
            || (
                $errors !== false
                && (
                    $errors['warning_count'] > 0
                    || $errors['error_count'] > 0
                )
            )
            || $parsed->format('Y-m-d') !== $date
        ) {
            throw new RuntimeException(
                'Please provide a valid date in YYYY-MM-DD format.'
            );
        }

        return $parsed;
    }
}
