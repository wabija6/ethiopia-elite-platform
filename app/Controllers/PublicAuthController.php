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
     * Display the public customer and partner login page.
     */
    public function showLogin(Request $request): Response
    {
        $user = $this->auth->user();

        if ($user !== null) {
            if ($user['role'] === 'admin') {
                return Response::redirect('/admin');
            }

            return Response::redirect(
                $user['role'] === 'partner'
                    ? '/partner/dashboard'
                    : '/account'
            );
        }

        $pageTitle = 'Sign In';
        $pageDescription = 'Sign in to your ETHIOPIA ÉLITE account.';
        $pageStylesheet = '/assets/css/public-auth.css';

        $destinations = (new DestinationRepository())->getAll();

        $csrfToken = Csrf::token();

        $loginError = $_SESSION['public_login_error'] ?? null;
        $oldEmail = $_SESSION['public_login_email'] ?? '';

        unset(
            $_SESSION['public_login_error'],
            $_SESSION['public_login_email']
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
     * Process customer or partner authentication.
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

            if ($user['role'] === 'admin') {
                $this->auth->logout();

                return Response::redirect('/admin/login');
            }

            return Response::redirect(
                $user['role'] === 'partner'
                    ? '/partner/dashboard'
                    : '/account'
            );
        }

        $messages = [
            'invalid_credentials' =>
                'The email address or password is incorrect.',

            'account_locked' =>
                'Your account is temporarily locked. Please try again later.',

            'account_inactive' =>
                'Your account is not active yet. Partner applications must be approved before you can sign in.',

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
     * Log out a public customer or partner.
     */
/**
 * Log out a public customer or partner.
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

            // Never allow the public logout route to destroy an admin session.
            if ($user !== null && $user['role'] === 'admin') {
                return Response::redirect('/admin');
            }

            $this->auth->logout();

            return Response::redirect('/login');
        }
}
