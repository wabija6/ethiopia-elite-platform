<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Services\Authentication\AuthService;

final class AuthController
{
    private AuthService $auth;

    public function __construct(?AuthService $auth = null)
    {
        $this->auth = $auth ?? new AuthService();
    }

    /**
     * Display the administrator login page.
     */
    public function showLogin(Request $request): Response
    {
        if ($this->auth->isAdmin()) {
            return Response::redirect('/admin');
        }

        $error = $_SESSION['admin_login_error'] ?? null;

        unset($_SESSION['admin_login_error']);

        $oldEmail = $_SESSION['admin_login_email'] ?? '';

        unset($_SESSION['admin_login_email']);

        $csrfToken = Csrf::token();

        ob_start();

        require BASE_PATH .
            '/resources/views/admin/auth/login.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load the administrator login page.',
                500
            );
        }

        return Response::html($html);
    }

    /**
     * Process administrator login.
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
            $_SESSION['admin_login_error'] =
                'Please enter your email address and password.';

            $_SESSION['admin_login_email'] = $email;

            return Response::redirect('/admin/login');
        }

        $result = $this->auth->attempt(
            $email,
            $password,
            'admin'
        );

        if ($result === 'authenticated') {
            Csrf::regenerate();

            return Response::redirect('/admin');
        }

        $messages = [
            'invalid_credentials' =>
                'The email address or password is incorrect.',

            'account_locked' =>
                'Your account is temporarily locked. Please try again later.',

            'account_inactive' =>
                'This administrator account is not active.',

            'invalid_input' =>
                'Please enter valid login details.',
        ];

        $_SESSION['admin_login_error'] =
            $messages[$result] ??
            'Unable to sign in. Please try again.';

        $_SESSION['admin_login_email'] = $email;

        return Response::redirect('/admin/login');
    }

    /**
     * Log out the administrator.
     */
    public function logout(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Invalid security token.',
                403
            );
        }

        $this->auth->logout();

        return Response::redirect('/admin/login');
    }
}
