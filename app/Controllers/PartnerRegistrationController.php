<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Services\Authentication\PartnerRegistrationService;
use InvalidArgumentException;
use Throwable;
use App\Repositories\DestinationRepository;

final class PartnerRegistrationController
{
    private PartnerRegistrationService $registration;

    public function __construct(
        ?PartnerRegistrationService $registration = null
    ) {
        $this->registration = $registration ??
            new PartnerRegistrationService();
    }

    /**
     * Display the public partner registration page.
     */
    public function show(Request $request): Response
    {
        $pageTitle = 'Become a Partner';
        $pageDescription =
            'Join ETHIOPIA ÉLITE as a verified tourism business partner.';

        $pageStylesheet = '/assets/css/partner-registration.css';
        $destinationRepository = new DestinationRepository();
        $destinations = $destinationRepository->getAll();

        $csrfToken = Csrf::token();

        $registrationError =
            $_SESSION['partner_registration_error'] ?? null;

        $registrationSuccess =
            isset($_GET['submitted']) &&
            $_GET['submitted'] === '1';

        $old = $_SESSION['partner_registration_old'] ?? [];

        unset(
            $_SESSION['partner_registration_error'],
            $_SESSION['partner_registration_old']
        );

        if (!is_array($old)) {
            $old = [];
        }

        ob_start();

        require BASE_PATH .
            '/resources/views/pages/partner-register.php';

        $content = ob_get_clean();

        if ($content === false) {
            return Response::html(
                'Unable to load the partner registration page.',
                500
            );
        }

        ob_start();

        require BASE_PATH .
            '/resources/views/layouts/public.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load the public page layout.',
                500
            );
        }

        return Response::html($html);
    }

    /**
     * Process a new partner registration.
     */
    public function store(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Your session has expired. Please reload the registration page.',
                403
            );
        }

        $data = $request->all();

        // Never preserve passwords in session data.
        unset(
            $data['password'],
            $data['password_confirmation'],
            $data['csrf_token']
        );

        $_SESSION['partner_registration_old'] = $data;

        $password = $request->input('password', '');
        $passwordConfirmation = $request->input(
            'password_confirmation',
            ''
        );

        if (
            !is_string($password) ||
            !is_string($passwordConfirmation) ||
            !hash_equals($password, $passwordConfirmation)
        ) {
            $_SESSION['partner_registration_error'] =
                'Your password and password confirmation do not match.';

            return Response::redirect('/partner/register');
        }

        try {
            $result = $this->registration->register(
                array_merge($data, [
                    'password' => $password,
                ])
            );

            if ($result === 'email_exists') {
                $_SESSION['partner_registration_error'] =
                    'An account with this email address already exists. Please use another email or sign in.';

                return Response::redirect('/partner/register');
            }

            unset($_SESSION['partner_registration_old']);

            Csrf::regenerate();

            return Response::redirect(
                '/partner/register?submitted=1'
            );

        } catch (InvalidArgumentException $exception) {

            $_SESSION['partner_registration_error'] =
                $exception->getMessage();

            return Response::redirect('/partner/register');

        } catch (Throwable $exception) {

            error_log(
                'Partner registration failed: ' .
                $exception->getMessage()
            );

            $_SESSION['partner_registration_error'] =
                'We could not complete your registration. Please try again later.';

            return Response::redirect('/partner/register');
        }
    }
}
