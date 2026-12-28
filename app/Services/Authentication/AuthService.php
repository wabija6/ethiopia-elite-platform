<?php

declare(strict_types=1);

namespace App\Services\Authentication;

use App\Repositories\UserRepository;
use InvalidArgumentException;
use PDOException;
use RuntimeException;

final class AuthService
{
    private UserRepository $users;

    public function __construct(?UserRepository $users = null)
    {
        $this->users = $users ?? new UserRepository();
    }

    /**
     * Register a new customer account.
     *
     * Returns:
     * registered, email_exists, invalid_input.
     */
    public function registerCustomer(
        string $name,
        string $email,
        string $password
    ): string {
        $name = trim($name);
        $email = strtolower(trim($email));

        if (
            $name === '' ||
            mb_strlen($name) > 180 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 255 ||
            strlen($password) < 8 ||
            strlen($password) > 4096
        ) {
            return 'invalid_input';
        }

        if ($this->users->findByEmail($email) !== null) {
            return 'email_exists';
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        if ($passwordHash === false) {
            throw new RuntimeException(
                'Unable to securely hash the customer password.'
            );
        }

        try {
            $this->users->create(
                $name,
                $email,
                $passwordHash,
                'customer',
                'active'
            );

            return 'registered';

        } catch (PDOException $exception) {

            // Protect against duplicate registrations submitted
            // simultaneously for the same email address.
            if ($exception->getCode() === '23000') {
                return 'email_exists';
            }

            throw $exception;
        } catch (InvalidArgumentException $exception) {
            return 'invalid_input';
        }
    }

    /**
     * Authenticate a user with email and password.
     *
     * Returns:
     * authenticated, invalid_credentials, account_locked,
     * account_inactive, or invalid_input.
     */
    public function attempt(
        string $email,
        string $password,
        ?string $requiredRole = null
    ): string {
        $email = strtolower(trim($email));

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === '' ||
            strlen($password) > 4096
        ) {
            return 'invalid_input';
        }

        $user = $this->users->findByEmail($email);

        if ($user === null) {
            password_verify(
                $password,
                '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'
            );

            return 'invalid_credentials';
        }

        $this->users->clearExpiredLock((int) $user['id']);

        $user = $this->users->findById((int) $user['id']);

        if ($user === null) {
            return 'invalid_credentials';
        }

        if ($this->users->isLocked($user)) {
            return 'account_locked';
        }

        if (
            $user['status'] !== 'active' ||
            (
                $requiredRole !== null &&
                $user['role'] !== $requiredRole
            )
        ) {
            return 'account_inactive';
        }

        if (!password_verify($password, $user['password_hash'])) {
            $this->users->recordFailedLogin((int) $user['id']);

            return 'invalid_credentials';
        }

        if (password_needs_rehash(
            $user['password_hash'],
            PASSWORD_DEFAULT
        )) {
            $newHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            if ($newHash === false) {
                throw new RuntimeException(
                    'Unable to update password hash.'
                );
            }

            $this->users->updatePasswordHash(
                (int) $user['id'],
                $newHash
            );
        }

try {
    if (!$this->users->recordSuccessfulLogin((int) $user['id'])) {
        error_log(
            'Login activity could not be recorded for user ID ' .
            (int) $user['id']
        );
    }
} catch (\Throwable $exception) {
    error_log(
        'Login activity update failed: ' .
        $exception->getMessage()
    );
}

        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new RuntimeException(
                'A session must be active before authentication.'
            );
        }

        session_regenerate_id(true);

        $_SESSION['auth_user_id'] = (int) $user['id'];
        $_SESSION['auth_user_role'] = $user['role'];
        $_SESSION['auth_user_name'] = $user['name'];
        $_SESSION['authenticated_at'] = time();

        return 'authenticated';
    }

    /**
     * Return the currently authenticated user.
     */
    public function user(): ?array
    {
        $userId = $_SESSION['auth_user_id'] ?? null;

        if (!is_int($userId) || $userId < 1) {
            return null;
        }

        $user = $this->users->findById($userId);

        if (
            $user === null ||
            $user['status'] !== 'active'
        ) {
            $this->logout();

            return null;
        }

        return $user;
    }

    /**
     * Check whether the current user is an administrator.
     */
    public function isAdmin(): bool
    {
        $user = $this->user();

        return $user !== null && $user['role'] === 'admin';
    }

    /**
     * Log out the current user.
     */
    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();
    }
}
