<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    /**
     * Generate or retrieve the current session CSRF token.
     */
    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new \RuntimeException(
                'An active session is required for CSRF protection.'
            );
        }

        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token']) ||
            strlen($_SESSION['csrf_token']) !== 64
        ) {
            $_SESSION['csrf_token'] = bin2hex(
                random_bytes(32)
            );
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Validate a submitted CSRF token.
     */
    public static function verify(mixed $submittedToken): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }

        $sessionToken = $_SESSION['csrf_token'] ?? null;

        if (
            !is_string($submittedToken) ||
            !is_string($sessionToken) ||
            strlen($submittedToken) !== 64 ||
            strlen($sessionToken) !== 64
        ) {
            return false;
        }

        return hash_equals(
            $sessionToken,
            $submittedToken
        );
    }

    /**
     * Rotate the token after a security-sensitive event.
     */
    public static function regenerate(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new \RuntimeException(
                'An active session is required for CSRF protection.'
            );
        }

        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );

        return $_SESSION['csrf_token'];
    }
}

