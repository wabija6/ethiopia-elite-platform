<?php

declare(strict_types=1);

namespace App\Services\Authentication;

use App\Core\Database;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

final class PartnerRegistrationService
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Register a partner, create their business profile,
     * and submit their application atomically.
     *
     * Returns:
     * registered or email_exists.
     */
    public function register(array $data): string
    {
        $accountName = trim((string) ($data['name'] ?? ''));
        $accountEmail = strtolower(trim(
            (string) ($data['email'] ?? '')
        ));
        $password = (string) ($data['password'] ?? '');

        $businessName = trim(
            (string) ($data['business_name'] ?? '')
        );
        $businessType = trim(
            (string) ($data['business_type'] ?? '')
        );
        $contactPerson = trim(
            (string) ($data['contact_person'] ?? '')
        );
        $contactEmail = strtolower(trim(
            (string) ($data['contact_email'] ?? '')
        ));
        $contactPhone = trim(
            (string) ($data['contact_phone'] ?? '')
        );

        if (
            $accountName === '' ||
            mb_strlen($accountName) > 180
        ) {
            throw new InvalidArgumentException(
                'Please provide a valid account name.'
            );
        }

        if (
            !filter_var($accountEmail, FILTER_VALIDATE_EMAIL) ||
            strlen($accountEmail) > 255
        ) {
            throw new InvalidArgumentException(
                'Please provide a valid account email.'
            );
        }

        if (
            strlen($password) < 12 ||
            strlen($password) > 4096
        ) {
            throw new InvalidArgumentException(
                'Your password must contain at least 12 characters.'
            );
        }

        if (
            $businessName === '' ||
            mb_strlen($businessName) > 200
        ) {
            throw new InvalidArgumentException(
                'Please provide a valid business name.'
            );
        }

        if (
            $businessType === '' ||
            mb_strlen($businessType) > 60
        ) {
            throw new InvalidArgumentException(
                'Please select a valid business type.'
            );
        }

        if (
            $contactPerson === '' ||
            mb_strlen($contactPerson) > 180
        ) {
            throw new InvalidArgumentException(
                'Please provide a valid contact person.'
            );
        }

        if (
            !filter_var($contactEmail, FILTER_VALIDATE_EMAIL) ||
            strlen($contactEmail) > 255
        ) {
            throw new InvalidArgumentException(
                'Please provide a valid business contact email.'
            );
        }

        if (
            $contactPhone === '' ||
            mb_strlen($contactPhone) > 40
        ) {
            throw new InvalidArgumentException(
                'Please provide a valid contact phone number.'
            );
        }

        $optionalFields = [
            'registration_number' => 120,
            'country' => 100,
            'region' => 120,
            'city' => 120,
            'website' => 255,
        ];

        $optional = [];

        foreach ($optionalFields as $field => $maxLength) {
            $value = trim((string) ($data[$field] ?? ''));

            if (mb_strlen($value) > $maxLength) {
                throw new InvalidArgumentException(
                    'The ' . str_replace('_', ' ', $field) .
                    ' field is too long.'
                );
            }

            $optional[$field] = $value !== '' ? $value : null;
        }

        if (
            $optional['website'] !== null &&
            filter_var(
                $optional['website'],
                FILTER_VALIDATE_URL
            ) === false
        ) {
            throw new InvalidArgumentException(
                'Please provide a valid website URL.'
            );
        }

        $address = trim((string) ($data['address'] ?? ''));
        $description = trim(
            (string) ($data['business_description'] ?? '')
        );

        if (mb_strlen($address) > 10000) {
            throw new InvalidArgumentException(
                'The business address is too long.'
            );
        }

        if (mb_strlen($description) > 20000) {
            throw new InvalidArgumentException(
                'The business description is too long.'
            );
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        if ($passwordHash === false) {
            throw new RuntimeException(
                'Unable to securely process the password.'
            );
        }

        if ($this->pdo->inTransaction()) {
            throw new RuntimeException(
                'A registration transaction is already active.'
            );
        }

        try {
            $this->pdo->beginTransaction();

            $check = $this->pdo->prepare(
                'SELECT id
                 FROM users
                 WHERE email = :email
                 LIMIT 1
                 FOR UPDATE'
            );

            $check->execute([
                'email' => $accountEmail,
            ]);

            if ($check->fetchColumn() !== false) {
                $this->pdo->rollBack();

                return 'email_exists';
            }

            // Create pending partner account.
            $userStatement = $this->pdo->prepare(
                'INSERT INTO users (
                    name,
                    email,
                    password_hash,
                    role,
                    status,
                    password_changed_at
                ) VALUES (
                    :name,
                    :email,
                    :password_hash,
                    :role,
                    :status,
                    CURRENT_TIMESTAMP
                )'
            );

            $userStatement->execute([
                'name' => $accountName,
                'email' => $accountEmail,
                'password_hash' => $passwordHash,
                'role' => 'partner',
                'status' => 'pending',
            ]);

            $userId = (int) $this->pdo->lastInsertId();

            // Create business profile.
            $profileStatement = $this->pdo->prepare(
                'INSERT INTO partner_profiles (
                    user_id,
                    business_name,
                    business_type,
                    registration_number,
                    contact_person,
                    contact_email,
                    contact_phone,
                    country,
                    region,
                    city,
                    address,
                    website,
                    business_description
                ) VALUES (
                    :user_id,
                    :business_name,
                    :business_type,
                    :registration_number,
                    :contact_person,
                    :contact_email,
                    :contact_phone,
                    :country,
                    :region,
                    :city,
                    :address,
                    :website,
                    :business_description
                )'
            );

            $profileStatement->execute([
                'user_id' => $userId,
                'business_name' => $businessName,
                'business_type' => $businessType,
                'registration_number' => $optional['registration_number'],
                'contact_person' => $contactPerson,
                'contact_email' => $contactEmail,
                'contact_phone' => $contactPhone,
                'country' => $optional['country'],
                'region' => $optional['region'],
                'city' => $optional['city'],
                'address' => $address !== '' ? $address : null,
                'website' => $optional['website'],
                'business_description' => $description !== ''
                    ? $description
                    : null,
            ]);

            $profileId = (int) $this->pdo->lastInsertId();

            // Generate application reference.
            $applicationReference = 'EE-PARTNER-' .
                strtoupper(bin2hex(random_bytes(8)));

            // Submit application.
            $applicationStatement = $this->pdo->prepare(
                'INSERT INTO partner_applications (
                    partner_profile_id,
                    application_reference,
                    status,
                    submitted_at
                ) VALUES (
                    :profile_id,
                    :reference,
                    :status,
                    CURRENT_TIMESTAMP
                )'
            );

            $applicationStatement->execute([
                'profile_id' => $profileId,
                'reference' => $applicationReference,
                'status' => 'submitted',
            ]);

            $applicationId = (int) $this->pdo->lastInsertId();

            // Record initial submission in review history.
            $reviewStatement = $this->pdo->prepare(
                'INSERT INTO partner_application_reviews (
                    application_id,
                    administrator_id,
                    action,
                    notes
                ) VALUES (
                    :application_id,
                    :administrator_id,
                    :action,
                    :notes
                )'
            );

            // The review table requires an administrator ID.
            // Initial submission is recorded separately without
            // creating a false administrator review.
            // Therefore this insertion is intentionally omitted
            // until the review-history schema supports a system actor.

            $this->pdo->commit();

            return 'registered';

        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }
}
