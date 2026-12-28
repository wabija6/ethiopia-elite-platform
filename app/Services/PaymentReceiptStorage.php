<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final class PaymentReceiptStorage
{
    private const MAX_FILE_SIZE = 5242880; // 5 MB

    private const ALLOWED_MIME_TYPES = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private string $projectRoot;
    private string $storageDirectory;

    public function __construct()
    {
        $this->projectRoot = dirname(__DIR__, 2);

        $this->storageDirectory =
            $this->projectRoot
            . DIRECTORY_SEPARATOR
            . 'storage'
            . DIRECTORY_SEPARATOR
            . 'payment-receipts';
    }

    /**
     * Store a validated payment receipt outside the public directory.
     *
     * Returns a relative storage key suitable for booking_payments.receipt_path.
     */
    public function store(?array $file): string
    {
        if ($file === null) {
            throw new RuntimeException(
                'Please upload your payment receipt.'
            );
        }

        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if (!is_int($error) || $error !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                $this->uploadErrorMessage($error)
            );
        }

        $temporaryPath = $file['tmp_name'] ?? '';
        $fileSize = $file['size'] ?? 0;

        if (
            !is_string($temporaryPath) ||
            $temporaryPath === '' ||
            !is_uploaded_file($temporaryPath)
        ) {
            throw new RuntimeException(
                'The uploaded receipt could not be verified.'
            );
        }

        if (!is_int($fileSize) || $fileSize < 1) {
            throw new RuntimeException(
                'The uploaded receipt is empty or invalid.'
            );
        }

        if ($fileSize > self::MAX_FILE_SIZE) {
            throw new RuntimeException(
                'Your receipt must not exceed 5 MB.'
            );
        }

        if (!class_exists(\finfo::class)) {
            throw new RuntimeException(
                'The server cannot verify uploaded file types.'
            );
        }

        $fileInfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($temporaryPath);

        if (
            !is_string($mimeType) ||
            !isset(self::ALLOWED_MIME_TYPES[$mimeType])
        ) {
            throw new RuntimeException(
                'Invalid receipt format. Upload a PDF, JPG, PNG, or WebP file.'
            );
        }

        $this->ensurePrivateDirectory();

        $extension = self::ALLOWED_MIME_TYPES[$mimeType];

        $filename = bin2hex(random_bytes(32))
            . '.'
            . $extension;

        $destination = $this->storageDirectory
            . DIRECTORY_SEPARATOR
            . $filename;

        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new RuntimeException(
                'Unable to save your payment receipt. Please try again.'
            );
        }

        return 'payment-receipts/' . $filename;
    }

    /**
     * Delete a previously stored receipt using its relative storage key.
     */
    public function delete(string $relativePath): void
    {
        if (
            !preg_match(
                '/^payment-receipts\/[a-f0-9]{64}\.(pdf|jpg|png|webp)$/',
                $relativePath
            )
        ) {
            return;
        }

        $filename = substr(
            $relativePath,
            strlen('payment-receipts/')
        );

        $path = $this->storageDirectory
            . DIRECTORY_SEPARATOR
            . $filename;

        if (is_file($path)) {
            @unlink($path);
        }
    }

    /**
     * Ensure receipt storage exists and is outside the public web directory.
     */
    private function ensurePrivateDirectory(): void
    {
        if (
            !is_dir($this->storageDirectory) &&
            !mkdir($this->storageDirectory, 0700, true) &&
            !is_dir($this->storageDirectory)
        ) {
            throw new RuntimeException(
                'Unable to prepare private receipt storage.'
            );
        }

        $realStorage = realpath($this->storageDirectory);
        $publicDirectory = realpath(
            $this->projectRoot
            . DIRECTORY_SEPARATOR
            . 'public'
        );

        if ($realStorage === false) {
            throw new RuntimeException(
                'Unable to verify receipt storage.'
            );
        }

        if ($publicDirectory !== false) {
            $normalizedStorage = rtrim(
                str_replace('\\', '/', $realStorage),
                '/'
            );

            $normalizedPublic = rtrim(
                str_replace('\\', '/', $publicDirectory),
                '/'
            );

            $normalizedStorage = strtolower($normalizedStorage);
            $normalizedPublic = strtolower($normalizedPublic);

            if (
                $normalizedStorage === $normalizedPublic ||
                str_starts_with(
                    $normalizedStorage,
                    $normalizedPublic . '/'
                )
            ) {
                throw new RuntimeException(
                    'Receipt storage must be outside the public directory.'
                );
            }
        }
    }

    private function uploadErrorMessage(mixed $error): string
    {
        return match ($error) {
            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE =>
                'Your receipt exceeds the server upload limit.',

            UPLOAD_ERR_PARTIAL =>
                'The receipt upload was incomplete. Please try again.',

            UPLOAD_ERR_NO_FILE =>
                'Please upload your payment receipt.',

            UPLOAD_ERR_NO_TMP_DIR =>
                'The server upload directory is unavailable.',

            UPLOAD_ERR_CANT_WRITE =>
                'The server could not save your uploaded receipt.',

            UPLOAD_ERR_EXTENSION =>
                'The server rejected the uploaded receipt.',

            default =>
                'The receipt upload failed. Please try again.',
        };
    }
}
