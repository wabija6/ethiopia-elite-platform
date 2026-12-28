<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;
use RuntimeException;
use Throwable;

final class CustomerPaymentRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    /**
     * Get the active, unexpired quotation belonging to a customer.
     */
    public function getActiveQuoteForCustomer(
        int $customerUserId,
        int $enquiryId
    ): ?array {
        if ($customerUserId < 1 || $enquiryId < 1) {
            return null;
        }

        $statement = $this->pdo->prepare(
            "SELECT
                q.id AS quote_id,
                q.enquiry_id,
                q.amount,
                q.currency,
                q.quote_message,
                q.valid_until,
                q.status AS quote_status,
                e.full_name,
                e.status AS booking_status
            FROM booking_quotes q
            INNER JOIN booking_enquiries e
                ON e.id = q.enquiry_id
            WHERE q.enquiry_id = :enquiry_id
              AND e.customer_user_id = :customer_user_id
              AND q.status = 'active'
              AND (
                  q.valid_until IS NULL
                  OR q.valid_until > NOW()
              )
            ORDER BY q.created_at DESC, q.id DESC
            LIMIT 1"
        );

        $statement->execute([
            'enquiry_id' => $enquiryId,
            'customer_user_id' => $customerUserId,
        ]);

        $quote = $statement->fetch(PDO::FETCH_ASSOC);

        return $quote ?: null;
    }

    /**
     * Submit a payment against the customer's current active quotation.
     *
     * The amount and currency are read from the database.
     * They are never accepted from the customer.
     */
    public function createPayment(
        int $customerUserId,
        int $enquiryId,
        string $paymentMethod,
        string $transactionReference,
        string $receiptPath
    ): int {
        if ($customerUserId < 1 || $enquiryId < 1) {
            throw new RuntimeException(
                'Invalid booking information.'
            );
        }

        $paymentMethod = strtolower(trim($paymentMethod));

        if (!in_array(
            $paymentMethod,
            ['telebirr', 'bank_transfer'],
            true
        )) {
            throw new RuntimeException(
                'Please select Telebirr or bank transfer.'
            );
        }

        $transactionReference = trim($transactionReference);

        if (
            $transactionReference === '' ||
            strlen($transactionReference) > 150
        ) {
            throw new RuntimeException(
                'Enter a valid transaction reference.'
            );
        }

        $receiptPath = trim($receiptPath);

        if (
            $receiptPath === '' ||
            strlen($receiptPath) > 255 ||
            str_contains($receiptPath, '..') ||
            str_contains($receiptPath, '\\') ||
            str_starts_with($receiptPath, '/') ||
            str_contains($receiptPath, ':')
        ) {
            throw new RuntimeException(
                'The payment receipt path is invalid.'
            );
        }

        try {
            $this->pdo->beginTransaction();

            /*
             * Lock the booking first and verify ownership.
             */
            $bookingStatement = $this->pdo->prepare(
                "SELECT
                    id,
                    customer_user_id,
                    status
                FROM booking_enquiries
                WHERE id = :enquiry_id
                  AND customer_user_id = :customer_user_id
                LIMIT 1
                FOR UPDATE"
            );

            $bookingStatement->execute([
                'enquiry_id' => $enquiryId,
                'customer_user_id' => $customerUserId,
            ]);

            $booking = $bookingStatement->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                throw new RuntimeException(
                    'This booking does not belong to your account.'
                );
            }

            /*
             * Lock and retrieve the active quotation.
             */
            $quoteStatement = $this->pdo->prepare(
                "SELECT
                    id,
                    enquiry_id,
                    amount,
                    currency,
                    valid_until
                FROM booking_quotes
                WHERE enquiry_id = :enquiry_id
                  AND status = 'active'
                  AND (
                      valid_until IS NULL
                      OR valid_until > NOW()
                  )
                ORDER BY created_at DESC, id DESC
                LIMIT 1
                FOR UPDATE"
            );

            $quoteStatement->execute([
                'enquiry_id' => $enquiryId,
            ]);

            $quote = $quoteStatement->fetch(PDO::FETCH_ASSOC);

            if (!$quote) {
                throw new RuntimeException(
                    'There is no active quotation for this booking. '
                    . 'Please contact the administrator.'
                );
            }

            /*
             * Prevent another pending, under-review, or approved
             * payment from being submitted for this quotation.
             *
             * Rejected payments may be submitted again.
             */
            $duplicateStatement = $this->pdo->prepare(
                "SELECT id
                FROM booking_payments
                WHERE quote_id = :quote_id
                  AND status IN (
                      'pending',
                      'under_review',
                      'approved'
                  )
                LIMIT 1
                FOR UPDATE"
            );

            $duplicateStatement->execute([
                'quote_id' => (int) $quote['id'],
            ]);

            if ($duplicateStatement->fetch(PDO::FETCH_ASSOC)) {
                throw new RuntimeException(
                    'A payment for this quotation has already been '
                    . 'submitted or approved.'
                );
            }

            /*
             * Amount and currency come exclusively from the
             * locked quotation.
             */
            $amount = (string) $quote['amount'];
            $currency = strtoupper(
                (string) $quote['currency']
            );

            if (
                !is_numeric($amount) ||
                (float) $amount <= 0 ||
                !preg_match('/^[A-Z]{3}$/', $currency)
            ) {
                throw new RuntimeException(
                    'The quotation contains invalid payment details.'
                );
            }

            $insertStatement = $this->pdo->prepare(
                "INSERT INTO booking_payments (
                    enquiry_id,
                    quote_id,
                    amount,
                    currency,
                    payment_method,
                    transaction_reference,
                    receipt_path,
                    status
                ) VALUES (
                    :enquiry_id,
                    :quote_id,
                    :amount,
                    :currency,
                    :payment_method,
                    :transaction_reference,
                    :receipt_path,
                    'under_review'
                )"
            );

            $insertStatement->execute([
                'enquiry_id' => $enquiryId,
                'quote_id' => (int) $quote['id'],
                'amount' => $amount,
                'currency' => $currency,
                'payment_method' => $paymentMethod,
                'transaction_reference' => $transactionReference,
                'receipt_path' => $receiptPath,
            ]);

            $paymentId = (int) $this->pdo->lastInsertId();

            $this->pdo->commit();

            return $paymentId;

        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }
}
