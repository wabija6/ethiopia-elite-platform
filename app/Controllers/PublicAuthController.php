<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationRepository;
use App\Services\Authentication\AuthService;

final class PublicAuthController
{
    private AuthService $auth;

    public function __construct(?AuthService $auth = null)
    {
        $this->auth = $auth ?? new AuthService();
    }

    /**
     * Accept only safe destination review return URLs.
     */
    private function getSafeReturnTo(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        if (
            $value === '' ||
            str_contains($value, '\\') ||
            preg_match('/[\r\n\x00-\x1F]/', $value)
        ) {
            return null;
        }

        if (
            preg_match(
                '~\A/discover/[a-z0-9-]+(?:#write-review)?\z~i',
                $value
            ) !== 1
        ) {
            return null;
        }

        return $value;
    }

    /**
     * Get the saved destination return URL.
     */
    private function getSavedReturnTo(): ?string
    {
        return $this->getSafeReturnTo(
            $_SESSION['public_auth_return_to'] ?? null
        );
    }

    /**
     * Display the public customer login page.
     */
    public function showLogin(Request $request): Response
    {
        $user = $this->auth->user();

        if ($user !== null) {
            if (($user['role'] ?? '') === 'admin') {
                return Response::redirect('/admin');
            }

            if (($user['role'] ?? '') === 'customer') {
                $returnTo = $this->getSavedReturnTo();

                return Response::redirect(
                    $returnTo ?? '/account'
                );
            }

            $this->auth->logout();

            $_SESSION['public_login_error'] =
                'This account type is no longer supported.';
        }

        $pageTitle = 'Sign In';
        $pageDescription = 'Sign in to your ETHIOPIA ÉLITE account.';
        $pageStylesheet = '/assets/css/public-auth.css';

        $destinations = (new DestinationRepository())->getAll();

        $csrfToken = Csrf::token();

        $loginError = $_SESSION['public_login_error'] ?? null;
        $oldEmail = $_SESSION['public_login_email'] ?? '';
        $loginSuccess = $_SESSION['public_login_success'] ?? null;

        unset(
            $_SESSION['public_login_error'],
            $_SESSION['public_login_email'],
            $_SESSION['public_login_success']
        );

        ob_start();

        require BASE_PATH . '/resources/views/pages/login.php';

        $content = ob_get_clean();

        if ($content === false) {
            return Response::html(
                'Unable to load the login page.',
                500
            );
        }

        ob_start();

        require BASE_PATH . '/resources/views/layouts/public.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load the public layout.',
                500
            );
        }

        return Response::html($html);
    }

    /**
     * Display the customer registration page.
     */
    public function showRegister(Request $request): Response
    {
        $requestedReturnTo = $this->getSafeReturnTo(
            $_GET['return_to'] ?? null
        );

        if ($requestedReturnTo !== null) {
            $_SESSION['public_auth_return_to'] = $requestedReturnTo;
        }

        $user = $this->auth->user();

        if ($user !== null) {
            if (($user['role'] ?? '') === 'admin') {
                return Response::redirect('/admin');
            }

            if (($user['role'] ?? '') === 'customer') {
                $returnTo = $this->getSavedReturnTo();

                return Response::redirect(
                    $returnTo ?? '/account'
                );
            }

            $this->auth->logout();

            $_SESSION['public_register_error'] =
                'This account type is no longer supported.';
        }

        $pageTitle = 'Create Your Account';

        $pageDescription =
            'Join ETHIOPIA ÉLITE and discover extraordinary Ethiopian destinations.';

        $pageStylesheet = '/assets/css/public-auth.css';

        $destinations = (new DestinationRepository())->getAll();

        $csrfToken = Csrf::token();

        $registerError = $_SESSION['public_register_error'] ?? null;
        $oldName = $_SESSION['public_register_name'] ?? '';
        $oldEmail = $_SESSION['public_register_email'] ?? '';

        unset(
            $_SESSION['public_register_error'],
            $_SESSION['public_register_name'],
            $_SESSION['public_register_email']
        );

        ob_start();

        require BASE_PATH . '/resources/views/pages/register.php';

        $content = ob_get_clean();

        if ($content === false) {
            return Response::html(
                'Unable to load the customer registration page.',
                500
            );
        }

        ob_start();

        require BASE_PATH . '/resources/views/layouts/public.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load the public layout.',
                500
            );
        }

        return Response::html($html);
    }

    /**
     * Process customer registration.
     */
    public function register(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Your session has expired. Please reload the registration page.',
                403
            );
        }

        $name = $request->input('name', '');
        $email = $request->input('email', '');
        $password = $request->input('password', '');
        $passwordConfirmation =
            $request->input('password_confirmation', '');

        if (
            !is_string($name) ||
            !is_string($email) ||
            !is_string($password) ||
            !is_string($passwordConfirmation)
        ) {
            return Response::html(
                'Invalid registration request.',
                400
            );
        }

        $name = trim($name);
        $email = strtolower(trim($email));

        $_SESSION['public_register_name'] = $name;
        $_SESSION['public_register_email'] = $email;

        if (
            $password === '' ||
            $password !== $passwordConfirmation
        ) {
            $_SESSION['public_register_error'] =
                'Please enter matching passwords.';

            return Response::redirect('/register');
        }

        try {
            $result = $this->auth->registerCustomer(
                $name,
                $email,
                $password
            );
        } catch (\Throwable $exception) {
            error_log(
                'Customer registration failed: ' .
                $exception->getMessage()
            );

            $_SESSION['public_register_error'] =
                'We could not create your account. Please try again later.';

            return Response::redirect('/register');
        }

        if ($result === 'registered') {
            unset(
                $_SESSION['public_register_name'],
                $_SESSION['public_register_email']
            );

            $_SESSION['public_login_success'] =
                'Your customer account has been created successfully. Please sign in to share your experience.';

            Csrf::regenerate();

            return Response::redirect('/login');
        }

        $messages = [
            'email_exists' =>
                'An account with this email address already exists.',

            'invalid_input' =>
                'Please check your details. Your name, email or password is invalid. Passwords must contain at least 8 characters.',
        ];

        $_SESSION['public_register_error'] =
            $messages[$result] ??
            'Unable to create your account. Please try again.';

        return Response::redirect('/register');
    }

    /**
     * Process customer authentication.
     */
    public function login(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Your session has expired. Please reload the login page.',
                403
            );
        }

        $email = $request->input('email', '');
        $password = $request->input('password', '');

        if (!is_string($email) || !is_string($password)) {
            return Response::html(
                'Invalid login request.',
                400
            );
        }

        $email = trim($email);

        if (
            $email === '' ||
            $password === '' ||
            strlen($password) > 4096
        ) {
            $_SESSION['public_login_error'] =
                'Please enter your email address and password.';

            $_SESSION['public_login_email'] = $email;

            return Response::redirect('/login');
        }

        $result = $this->auth->attempt(
            $email,
            $password
        );

        if ($result === 'authenticated') {
            $user = $this->auth->user();

            Csrf::regenerate();

            if ($user === null) {
                return Response::redirect('/login');
            }

            if (($user['role'] ?? '') === 'admin') {
                $this->auth->logout();

                unset($_SESSION['public_auth_return_to']);

                return Response::redirect('/admin/login');
            }

            if (($user['role'] ?? '') === 'customer') {
                $returnTo = $this->getSavedReturnTo();

                unset($_SESSION['public_auth_return_to']);

                return Response::redirect(
                    $returnTo ?? '/account'
                );
            }

            $this->auth->logout();

            unset($_SESSION['public_auth_return_to']);

            $_SESSION['public_login_error'] =
                'This account type is no longer supported.';

            return Response::redirect('/login');
        }

        $messages = [
            'invalid_credentials' =>
                'The email address or password is incorrect.',

            'account_locked' =>
                'Your account is temporarily locked. Please try again later.',

            'account_inactive' =>
                'Your account is not active. Please contact ETHIOPIA ÉLITE support if you need assistance.',

            'invalid_input' =>
                'Please enter valid login details.',
        ];

        $_SESSION['public_login_error'] =
            $messages[$result] ??
            'Unable to sign in. Please try again.';

        $_SESSION['public_login_email'] = $email;

        return Response::redirect('/login');
    }

    /**
     * Log out a public customer.
     */
    public function logout(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Invalid security token.',
                403
            );
        }

        $user = $this->auth->user();

        if ($user !== null && ($user['role'] ?? '') === 'admin') {
            return Response::redirect('/admin');
        }

        $this->auth->logout();

        unset($_SESSION['public_auth_return_to']);

        return Response::redirect('/login');
    }
}
