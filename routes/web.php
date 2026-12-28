<?php

declare(strict_types=1);

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\Csrf;

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\DestinationController;
use App\Controllers\Admin\UserController;
use App\Controllers\Admin\ExperienceController;
use App\Controllers\Admin\DestinationReviewController as AdminDestinationReviewController;
use App\Controllers\Admin\TourController as AdminTourController;
use App\Controllers\Admin\BookingController as AdminBookingController;
use App\Controllers\Admin\ServiceController as AdminServiceController;

use App\Controllers\CustomerReviewsController;
use App\Controllers\CustomerBookingsController;
use App\Controllers\CustomerPaymentController;
use App\Controllers\TourController;
use App\Controllers\PublicAuthController;
use App\Controllers\DestinationReviewController;

use App\Middleware\RequireAdmin;

use App\Repositories\DestinationRepository;
use App\Repositories\NewsletterRepository;
use App\Repositories\DestinationReviewRepository;

use App\Services\Authentication\AuthService;

return static function (Router $router): void {

    /*
     * PUBLIC CUSTOMER AUTHENTICATION
     */

    $publicAuthController = new PublicAuthController();

    $router->get('/login', static function (Request $request) use ($publicAuthController): Response {
        return $publicAuthController->showLogin($request);
    });

    $router->post('/login', static function (Request $request) use ($publicAuthController): Response {
        return $publicAuthController->login($request);
    });

    $router->get('/register', static function (Request $request) use ($publicAuthController): Response {
        return $publicAuthController->showRegister($request);
    });

    $router->post('/register', static function (Request $request) use ($publicAuthController): Response {
        return $publicAuthController->register($request);
    });

    $router->post('/logout', static function (Request $request) use ($publicAuthController): Response {
        return $publicAuthController->logout($request);
    });


    /*
     * ADMINISTRATOR AUTHENTICATION
     */

    $adminAuthController = new AuthController();

    $router->get('/admin/login', static function (Request $request) use ($adminAuthController): Response {
        return $adminAuthController->showLogin($request);
    });

    $router->post('/admin/login', static function (Request $request) use ($adminAuthController): Response {
        return $adminAuthController->login($request);
    });

    $router->post('/admin/logout', static function (Request $request) use ($adminAuthController): Response {
        return $adminAuthController->logout($request);
    });


    /*
     * PROTECTED ADMINISTRATOR CONTROLLERS
     */

    $adminDashboardController = new DashboardController();
    $adminDestinationController = new DestinationController();
    $adminDestinationReviewController = new AdminDestinationReviewController();
    $adminExperienceController = new ExperienceController();
    $adminTourController = new AdminTourController();
    $adminUserController = new UserController();
    $adminBookingController = new AdminBookingController();
    $adminServiceController = new AdminServiceController();

    $requireAdmin = new RequireAdmin();

    $tourController = new TourController();


    /*
     * ADMIN DASHBOARD
     */

    $router->get('/admin', static function (Request $request) use (
        $adminDashboardController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDashboardController->index($request);
    });


    /*
     * ADMIN DESTINATION MANAGEMENT
     */

    $router->get('/admin/destinations', static function (Request $request) use (
        $adminDestinationController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationController->index($request);
    });

    $router->get('/admin/destinations/create', static function (Request $request) use (
        $adminDestinationController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationController->create($request);
    });

    $router->post('/admin/destinations', static function (Request $request) use (
        $adminDestinationController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationController->store($request);
    });

    $router->get('/admin/destinations/edit', static function (Request $request) use (
        $adminDestinationController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationController->edit($request);
    });

    $router->post('/admin/destinations/update', static function (Request $request) use (
        $adminDestinationController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationController->update($request);
    });

    $router->post('/admin/destinations/delete', static function (Request $request) use (
        $adminDestinationController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationController->destroy($request);
    });


    /*
     * ADMIN TOUR AND PACKAGE MANAGEMENT
     *
     * Existing tour records and moderation data are preserved.
     */

    $router->get('/admin/tours', static function (Request $request) use (
        $adminTourController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminTourController->index($request);
    });

    $router->post('/admin/tours/moderate', static function (Request $request) use (
        $adminTourController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminTourController->moderate($request);
    });

    $router->post('/admin/tours/prices/moderate', static function (Request $request) use (
        $adminTourController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminTourController->moderatePrice($request);
    });


    /*
     * ADMIN EXPERIENCE MANAGEMENT
     */

    $router->get('/admin/experiences', static function (Request $request) use (
        $adminExperienceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminExperienceController->index($request);
    });

    $router->get('/admin/experiences/create', static function (Request $request) use (
        $adminExperienceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminExperienceController->create($request);
    });

    $router->post('/admin/experiences', static function (Request $request) use (
        $adminExperienceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminExperienceController->store($request);
    });

    $router->get('/admin/experiences/edit', static function (Request $request) use (
        $adminExperienceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminExperienceController->edit($request);
    });

    $router->post('/admin/experiences/update', static function (Request $request) use (
        $adminExperienceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminExperienceController->update($request);
    });

    $router->post('/admin/experiences/delete', static function (Request $request) use (
        $adminExperienceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminExperienceController->destroy($request);
    });


    /*
     * ADMIN DESTINATION REVIEW MANAGEMENT
     */

    $router->get('/admin/destination-reviews', static function (Request $request) use (
        $adminDestinationReviewController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationReviewController->index($request);
    });

    $router->get('/admin/destination-reviews/show', static function (Request $request) use (
        $adminDestinationReviewController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationReviewController->show($request);
    });

    $router->post('/admin/destination-reviews/moderate', static function (Request $request) use (
        $adminDestinationReviewController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminDestinationReviewController->moderate($request);
    });


    /*
     * ADMIN BOOKINGS, PAYMENTS AND DEPARTURES
     *
     * All booking operations are restricted to administrators.
     */

    $router->get('/admin/bookings', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->index($request);
    });

    $router->get('/admin/bookings/show', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->show($request);
    });

    $router->get('/admin/departures', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->departures($request);
    });

    $router->post('/admin/departures', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->createDeparture($request);
    });

    $router->post('/admin/bookings/hold', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->createHold($request);
    });

    $router->post('/admin/bookings/confirm', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->confirm($request);
    });

    $router->post('/admin/bookings/release', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->release($request);
    });

    $router->post('/admin/bookings/payments/review', static function (Request $request) use (
        $adminBookingController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminBookingController->reviewPayment($request);
    });

    $router->post('/admin/bookings/quote', static function (Request $request) use ($adminBookingController, $requireAdmin): Response {
    $denied = $requireAdmin->check();

    if ($denied !== null) {
        return $denied;
    }

    return $adminBookingController->createQuote($request);
});

        /*
     * ADMIN SERVICE MANAGEMENT
     *
     * Administrators manage tourism services and their prices.
     */

    $router->get('/admin/services', static function (Request $request) use (
        $adminServiceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminServiceController->index($request);
    });

    $router->post('/admin/services', static function (Request $request) use (
        $adminServiceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminServiceController->store($request);
    });

    $router->post('/admin/services/update', static function (Request $request) use (
        $adminServiceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminServiceController->update($request);
    });

    $router->post('/admin/services/prices', static function (Request $request) use (
        $adminServiceController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminServiceController->addPrice($request);
    });


    /*
     * CUSTOMER DESTINATION REVIEWS
     */

    $customerReviewsController = new CustomerReviewsController();

    $router->get('/account/reviews', static function (Request $request) use (
        $customerReviewsController
    ): Response {
        return $customerReviewsController->index($request);
    });


    /*
     * CUSTOMER BOOKINGS AND PAYMENT SUBMISSIONS
     */

    $customerBookingsController = new CustomerBookingsController();
    $customerPaymentController = new CustomerPaymentController();

    $router->get('/account/bookings', static function (
        Request $request
    ) use ($customerBookingsController): Response {
        return $customerBookingsController->index($request);
    });

    $router->post('/account/bookings/payment', static function (
        Request $request
    ) use ($customerPaymentController): Response {
        return $customerPaymentController->submit($request);
    });


    /*
     * ADMIN CUSTOMER ACCOUNT MANAGEMENT
     */

    $router->get('/admin/users', static function (Request $request) use (
        $adminUserController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminUserController->index($request);
    });

    $router->get('/admin/users/show', static function (Request $request) use (
        $adminUserController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminUserController->show($request);
    });

    $router->post('/admin/users/status', static function (Request $request) use (
        $adminUserController,
        $requireAdmin
    ): Response {
        $denied = $requireAdmin->check();

        if ($denied !== null) {
            return $denied;
        }

        return $adminUserController->updateStatus($request);
    });


    /*
     * LOAD DESTINATIONS AND PUBLIC RATINGS
     */

    $destinationRepository = new DestinationRepository();
    $destinationReviewRepository = new DestinationReviewRepository();

    $destinations = $destinationRepository->getAll();

    foreach ($destinations as &$destination) {
        $destinationId = (int) ($destination['id'] ?? 0);

        $ratingSummary = $destinationId > 0
            ? $destinationReviewRepository->getRatingSummary($destinationId)
            : [];

        $destination['rating_average'] = (float) ($ratingSummary['average'] ?? 0);
        $destination['review_count'] = (int) ($ratingSummary['total'] ?? 0);
    }

    unset($destination);


    /*
     * CUSTOMER ACCOUNT
     */

    $router->get('/account', static function (Request $request) use ($destinations): Response {
        $accountAuth = new AuthService();
        $currentUser = $accountAuth->user();

        if ($currentUser === null) {
            return Response::redirect('/login');
        }

        if (($currentUser['role'] ?? '') === 'admin') {
            return Response::redirect('/admin');
        }

        if (($currentUser['role'] ?? '') !== 'customer') {
            return Response::redirect('/login');
        }

        $pageTitle = 'My Account';
        $pageDescription = 'Manage your ETHIOPIA ÉLITE customer account.';
        $pageStylesheet = '/assets/css/customer-account.css';

        ob_start();

        require BASE_PATH . '/resources/views/pages/account.php';

        $content = ob_get_clean();

        if ($content === false) {
            throw new RuntimeException(
                'Unable to render the customer account page.'
            );
        }

        ob_start();

        require BASE_PATH . '/resources/views/layouts/public.php';

        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException(
                'Unable to render the customer account layout.'
            );
        }

        return Response::html($html);
    });


    /*
     * NEWSLETTER UNSUBSCRIBE PAGE RENDERER
     */

    $renderUnsubscribePage = static function (
        string $status,
        string $token = '',
        int $httpStatus = 200
    ) use ($destinations): Response {
        $unsubscribeStatus = $status;
        $unsubscribeToken = $token;

        ob_start();

        require BASE_PATH . '/resources/views/pages/newsletter-unsubscribe.php';

        $content = ob_get_clean();

        if ($content === false) {
            throw new RuntimeException(
                'Unable to render the newsletter unsubscribe page.'
            );
        }

        ob_start();

        require BASE_PATH . '/resources/views/layouts/public.php';

        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException(
                'Unable to render the public unsubscribe layout.'
            );
        }

        return Response::html($html, $httpStatus);
    };

    /*
 * CONTACT FORM SUBMISSION
 */

$router->post('/contact', static function (Request $request): Response {
    $redirect = static function (
        string $status,
        array $errors = [],
        array $values = []
    ): Response {
        $_SESSION['contact_form_status'] = $status;
        $_SESSION['contact_form_errors'] = $errors;
        $_SESSION['contact_form_values'] = $values;

        return Response::redirect('/contact');
    };

    $values = [
        'name' => trim((string) $request->input('name', '')),
        'email' => trim((string) $request->input('email', '')),
        'topic' => trim((string) $request->input('topic', 'itinerary')),
        'message' => trim((string) $request->input('message', '')),
        'website' => trim((string) $request->input('website', '')),
    ];

    $submittedToken = $request->input('csrf_token');
    $sessionToken = $_SESSION['contact_csrf_token'] ?? null;

    if (
        !is_string($submittedToken) ||
        !is_string($sessionToken) ||
        !hash_equals($sessionToken, $submittedToken)
    ) {
        return $redirect(
            'error',
            ['Your session expired. Please refresh the page and try again.'],
            $values
        );
    }

    // Silently reject automated submissions caught by the honeypot.
    if ($values['website'] !== '') {
        return Response::redirect('/contact');
    }

    $allowedTopics = [
        'itinerary' => 'Travel planning',
        'booking' => 'Booking enquiry',
        'general' => 'General question',
        'press' => 'Press & media',
    ];

    $errors = [];

    if ($values['name'] === '' || strlen($values['name']) > 120) {
        $errors[] = 'Please enter your name (maximum 120 characters).';
    }

    if (
        $values['email'] === '' ||
        strlen($values['email']) > 255 ||
        filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false
    ) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!isset($allowedTopics[$values['topic']])) {
        $errors[] = 'Please select a valid enquiry topic.';
    }

    if (strlen($values['message']) < 15 || strlen($values['message']) > 10000) {
        $errors[] = 'Your message must be between 15 and 10,000 characters.';
    }

    if ($errors !== []) {
        return $redirect('error', $errors, $values);
    }

    $safeName = str_replace(
        ["\r", "\n"],
        '',
        $values['name']
    );

    $topicLabel = $allowedTopics[$values['topic']];

    $subject = '[ETHIOPIA ÉLITE] ' . $topicLabel . ' — ' . $safeName;


    $plainTextBody = implode("\n", [
        'ETHIOPIA ÉLITE — NEW CUSTOMER ENQUIRY',
        '========================================',
        '',
        'A new message has been submitted through your website.',
        '',
        'CUSTOMER DETAILS',
        'Name: ' . $safeName,
        'Email: ' . $values['email'],
        'Enquiry type: ' . $topicLabel,
        '',
        'CUSTOMER MESSAGE',
        '----------------',
        $values['message'],
        '',
        'You can reply directly to the customer at: ' . $values['email'],
        '',
        'ETHIOPIA ÉLITE',
        'Discover the extraordinary.',
    ]);

    $escapeEmail = static fn (string $value): string =>
        htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $safeEmail = $escapeEmail($values['email']);
    $safeCustomerName = $escapeEmail($safeName);
    $safeTopic = $escapeEmail($topicLabel);
    $safeMessage = nl2br(
        $escapeEmail($values['message']),
        false
    );

    $htmlBody = <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>New Customer Enquiry - ETHIOPIA ÉLITE</title>
    </head>
    <body style="margin:0; padding:0; background-color:#f3f1eb; font-family:Arial,Helvetica,sans-serif; color:#252b27;">

        <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
            A new customer enquiry has arrived at ETHIOPIA ÉLITE.
        </div>

        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3f1eb; padding:35px 12px;">
            <tr>
                <td align="center">

                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:650px; background-color:#ffffff; border-collapse:collapse;">

                        <!-- BRAND HEADER -->
                        <tr>
                            <td align="center" style="background-color:#142d26; padding:42px 25px 35px;">

                                <div style="font-family:Georgia,'Times New Roman',serif; font-size:30px; font-weight:bold; letter-spacing:3px; color:#e5cc91;">
                                    ETHIOPIA ÉLITE
                                </div>

                                <div style="margin-top:10px; font-size:10px; letter-spacing:3px; color:#f7f5ef;">
                                    TRAVEL &nbsp;·&nbsp; DISCOVER &nbsp;·&nbsp; EXPERIENCE
                                </div>

                                <div style="width:55px; height:2px; margin:25px auto 20px; background-color:#c7a879;"></div>

                                <div style="font-family:Georgia,'Times New Roman',serif; font-size:25px; color:#ffffff;">
                                    New Customer Enquiry
                                </div>

                                <div style="margin-top:10px; font-size:13px; line-height:1.7; color:#e5cc91;">
                                    A new message has arrived from your website.
                                </div>

                            </td>
                        </tr>

                        <!-- MAIN CONTENT -->
                        <tr>
                            <td style="padding:35px 30px 20px;">

                                <p style="margin:0 0 25px; font-size:15px; line-height:1.8; color:#555e57;">
                                    Hello ETHIOPIA ÉLITE Team,
                                    <br><br>
                                    You have received a new enquiry. Here are the customer's details:
                                </p>

                                <!-- CUSTOMER DETAILS -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f7f5ef; border-left:4px solid #c7a879;">

                                    <tr>
                                        <td style="padding:22px 22px 8px;">
                                            <div style="font-size:10px; font-weight:bold; letter-spacing:2px; color:#96733e;">
                                                CUSTOMER DETAILS
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="padding:8px 22px 5px;">
                                            <div style="font-size:11px; letter-spacing:1px; color:#85877e;">CUSTOMER NAME</div>
                                            <div style="margin-top:5px; font-size:16px; font-weight:bold; color:#142d26;">
                                                {$safeCustomerName}
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="padding:12px 22px 5px;">
                                            <div style="font-size:11px; letter-spacing:1px; color:#85877e;">EMAIL ADDRESS</div>
                                            <div style="margin-top:5px; font-size:14px; color:#142d26;">
                                                <a href="mailto:{$safeEmail}" style="color:#23483c; text-decoration:none;">
                                                    {$safeEmail}
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="padding:12px 22px 22px;">
                                            <div style="font-size:11px; letter-spacing:1px; color:#85877e;">ENQUIRY CATEGORY</div>
                                            <div style="margin-top:5px; font-size:14px; font-weight:bold; color:#142d26;">
                                                {$safeTopic}
                                            </div>
                                        </td>
                                    </tr>

                                </table>

                                <!-- CUSTOMER MESSAGE -->
                                <div style="margin-top:30px;">

                                    <div style="padding-bottom:13px; border-bottom:1px solid #e9e5dc; font-size:11px; font-weight:bold; letter-spacing:2px; color:#96733e;">
                                        CUSTOMER MESSAGE
                                    </div>

                                    <div style="margin-top:18px; padding:22px; background-color:#ffffff; border:1px solid #e9e5dc; font-size:15px; line-height:1.9; color:#414a43; overflow-wrap:anywhere;">
                                        {$safeMessage}
                                    </div>

                                </div>

                                <!-- REPLY BUTTON -->
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:30px auto;">
                                    <tr>
                                        <td align="center" bgcolor="#23483c" style="border-radius:3px;">
                                            <a href="mailto:{$safeEmail}" style="display:inline-block; padding:15px 30px; font-size:12px; font-weight:bold; letter-spacing:1.5px; color:#ffffff; text-decoration:none;">
                                                REPLY TO CUSTOMER &nbsp; →
                                            </a>
                                        </td>
                                    </tr>
                                </table>

                                <p style="margin:0 0 30px; text-align:center; font-size:12px; line-height:1.8; color:#85877e;">
                                    Please respond to this enquiry using your business email account.
                                </p>

                            </td>
                        </tr>

                        <!-- FOOTER -->
                        <tr>
                            <td align="center" style="background-color:#142d26; padding:30px 20px;">

                                <div style="font-family:Georgia,'Times New Roman',serif; font-size:20px; letter-spacing:2px; color:#e5cc91;">
                                    ETHIOPIA ÉLITE
                                </div>

                                <div style="margin-top:12px; font-size:12px; line-height:1.8; color:#f7f5ef;">
                                    Discover the extraordinary.
                                </div>

                                <div style="width:40px; height:1px; margin:18px auto; background-color:#c7a879;"></div>

                                <div style="font-size:10px; line-height:1.8; letter-spacing:1px; color:#d0d6d0;">
                                    ETHIOPIA TOURISM & TRAVEL EXPERIENCES
                                </div>

                                <div style="margin-top:12px; font-size:10px; color:#aab8ad;">
                                    This notification was sent from the ETHIOPIA ÉLITE website contact form.
                                </div>

                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>

    </body>
    </html>
    HTML;


    try {
        $emailService = new \App\Services\EmailService();

        $sent = $emailService->send(
            'wabijabesa127@gmail.com',
            $subject,
            $htmlBody,
            $plainTextBody,
            'contact'
        );

        if (!$sent) {
            return $redirect(
                'fallback',
                [],
                $values
            );
        }

        return $redirect('sent');
    } catch (\Throwable $exception) {
        error_log(
            'Contact form submission failed: ' .
            $exception->getMessage()
        );

        return $redirect(
            'fallback',
            [],
            $values
        );
    }
});


    /*
     * NEWSLETTER SUBSCRIPTION
     */

    $router->post('/newsletter/subscribe', static function (Request $request): Response {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $refererPath = parse_url($referer, PHP_URL_PATH);

        $redirectPath = (
            is_string($refererPath) &&
            str_starts_with($refererPath, '/') &&
            !str_starts_with($refererPath, '//')
        ) ? $refererPath : '/';

        $submittedToken = $request->input('csrf_token');
        $sessionToken = $_SESSION['csrf_token'] ?? null;

        if (
            !is_string($submittedToken) ||
            !is_string($sessionToken) ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['newsletter_message'] =
                'Your session expired. Please try subscribing again.';

            $_SESSION['newsletter_message_type'] = 'error';

            return Response::redirect($redirectPath . '#newsletter');
        }

        $email = $request->input('email');

        if (
            !is_string($email) ||
            strlen($email) > 255 ||
            filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false
        ) {
            $_SESSION['newsletter_message'] =
                'Please enter a valid email address.';

            $_SESSION['newsletter_message_type'] = 'error';

            return Response::redirect($redirectPath);
        }

        $subscriberEmail = strtolower(trim($email));

        try {
            $newsletterRepository = new NewsletterRepository();

            $result = $newsletterRepository->subscribe($subscriberEmail);

            $messages = [
                'subscribed' => 'Thank you! You have successfully subscribed.',
                'already_subscribed' => 'This email address is already subscribed.',
                'resubscribed' => 'Welcome back! Your subscription has been reactivated.',
            ];

            $_SESSION['newsletter_message'] =
                $messages[$result] ?? 'Your subscription could not be completed.';

            $_SESSION['newsletter_message_type'] =
                isset($messages[$result]) ? 'success' : 'error';

            if (in_array($result, ['subscribed', 'resubscribed'], true)) {
                try {
                    $unsubscribeToken =
                        $newsletterRepository->getUnsubscribeTokenByEmail(
                            $subscriberEmail
                        );

                    if ($unsubscribeToken !== null) {
                        $newsletterEmailService =
                            new \App\Services\NewsletterEmailService();

                        $newsletterEmailService->sendWelcomeEmail(
                            $subscriberEmail,
                            $unsubscribeToken
                        );
                    }
                } catch (\Throwable $emailException) {
                    error_log(
                        'Newsletter welcome email failed: ' .
                        $emailException->getMessage()
                    );
                }
            }
        } catch (\Throwable $exception) {
            error_log(
                'Newsletter subscription failed: ' .
                $exception->getMessage()
            );

            $_SESSION['newsletter_message'] =
                'We could not process your subscription. Please try again later.';

            $_SESSION['newsletter_message_type'] = 'error';
        }

        return Response::redirect($redirectPath . '#newsletter');
    });


    /*
     * DISPLAY NEWSLETTER UNSUBSCRIBE CONFIRMATION
     */

    $router->get('/newsletter/unsubscribe', static function (Request $request) use ($renderUnsubscribePage): Response {
        $token = $_GET['token'] ?? '';

        if (!is_string($token) || $token === '') {
            return $renderUnsubscribePage('invalid');
        }

        try {
            $newsletterRepository = new NewsletterRepository();

            $status = $newsletterRepository->getUnsubscribeStatus($token);

            if ($status === 'subscribed') {
                return $renderUnsubscribePage('confirm', $token);
            }

            if ($status === 'unsubscribed') {
                return $renderUnsubscribePage('already_unsubscribed');
            }

            return $renderUnsubscribePage('invalid');
        } catch (\Throwable $exception) {
            error_log(
                'Newsletter unsubscribe lookup failed: ' .
                $exception->getMessage()
            );

            return $renderUnsubscribePage('invalid');
        }
    });


    /*
     * PROCESS NEWSLETTER UNSUBSCRIBE
     */

    $router->post('/newsletter/unsubscribe', static function (Request $request) use ($renderUnsubscribePage): Response {
        $submittedCsrfToken = $request->input('csrf_token');
        $sessionCsrfToken = $_SESSION['csrf_token'] ?? null;

        if (
            !is_string($submittedCsrfToken) ||
            !is_string($sessionCsrfToken) ||
            !hash_equals($sessionCsrfToken, $submittedCsrfToken)
        ) {
            return $renderUnsubscribePage('invalid', '', 403);
        }

        $token = $request->input('token');

        if (!is_string($token) || $token === '') {
            return $renderUnsubscribePage('invalid', '', 400);
        }

        try {
            $newsletterRepository = new NewsletterRepository();

            $result = $newsletterRepository->unsubscribe($token);

            if ($result === 'unsubscribed') {
                return $renderUnsubscribePage('success');
            }

            if ($result === 'already_unsubscribed') {
                return $renderUnsubscribePage('already_unsubscribed');
            }

            return $renderUnsubscribePage('invalid', '', 404);
        } catch (\Throwable $exception) {
            error_log(
                'Newsletter unsubscribe failed: ' .
                $exception->getMessage()
            );

            return $renderUnsubscribePage('invalid', '', 500);
        }
    });


    /*
     * PUBLIC WEBSITE PAGES
     */

    $pages = [
        '/' => [
            'title' => 'Home',
            'description' => 'Welcome to ETHIOPIA ÉLITE. Discover the beauty, culture and extraordinary destinations of Ethiopia.',
            'heading' => 'Welcome to ETHIOPIA ÉLITE.',
            'content' => 'Discover. Experience. Explore.',
        ],

        '/discover' => [
            'title' => 'Discover Ethiopia',
            'description' => 'Explore Ethiopia destinations, regions and attractions.',
            'heading' => 'Discover Ethiopia',
            'content' => 'Explore extraordinary destinations, historic landmarks and natural wonders across Ethiopia.',
        ],

        '/experiences' => [
            'title' => 'Experiences',
            'description' => 'Discover authentic Ethiopian experiences, traditions and culture.',
            'heading' => 'Experiences',
            'content' => 'Discover authentic Ethiopian experiences, traditions, culture and unforgettable activities.',
        ],

        '/about' => [
            'title' => 'About Us',
            'description' => 'Discover the story, vision and mission of ETHIOPIA ÉLITE.',
            'heading' => 'About ETHIOPIA ÉLITE',
            'content' => 'Discover our story, our vision and our commitment to showcasing Ethiopia.',
        ],

        '/contact' => [
            'title' => 'Contact Us',
            'description' => 'Get in touch with ETHIOPIA ÉLITE for travel and customer enquiries.',
            'heading' => 'Contact ETHIOPIA ÉLITE',
            'content' => 'We welcome your questions, travel enquiries and feedback.',
        ],

        '/plan-your-visit' => [
            'title' => 'Plan Your Visit',
            'description' => 'Find useful information for planning your trip to Ethiopia.',
            'heading' => 'Plan Your Visit',
            'content' => 'Find useful information to help you prepare for your journey to Ethiopia.',
        ],

        '/search' => [
            'title' => 'Search Ethiopia',
            'description' => 'Find Ethiopian destinations and places to explore.',
            'heading' => 'Search Ethiopia',
            'content' => 'Find your next destination.',
        ],
    ];


    /*
     * REGISTER MAIN WEBSITE PAGES
     */

    foreach ($pages as $path => $page) {
        $router->get($path, static function (Request $request) use (
            $page,
            $path,
            $destinations,
            $destinationRepository
        ): Response {
            $pageTitle = $page['title'];
            $pageDescription = $page['description'];
            $pageStylesheet = null;

            if ($path === '/') {
                $pageStylesheet = '/assets/css/home.css';

                ob_start();

                require BASE_PATH . '/resources/views/pages/home.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the ETHIOPIA ÉLITE homepage.'
                    );
                }

            } elseif ($path === '/discover') {
                $pageStylesheet = '/assets/css/discover.css';

                ob_start();

                require BASE_PATH . '/resources/views/pages/discover.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the Discover Ethiopia page.'
                    );
                }

            } elseif ($path === '/experiences') {
                $pageStylesheet = '/assets/css/experiences.css';

                // Existing destination-based experiences.
                $experienceDestinations =
                    $destinationRepository->getAllWithExperiences();

                /*
                 * TEMPORARY TOUR DATA COMPATIBILITY
                 *
                 * Existing tour records are still available through
                 * the current TourRepository implementation.
                 *
                 * Preserve this until the public tour data migration
                 * and related views have been fully verified.
                 */

                $tourRepository =
                    new \App\Repositories\TourRepository();

                $publicTours =
                    $tourRepository->getPublicTours('', 100);

                ob_start();

                require BASE_PATH . '/resources/views/pages/experiences.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the Experiences page.'
                    );
                }

            } elseif ($path === '/about') {
                $pageStylesheet = '/assets/css/about.css';

                ob_start();

                require BASE_PATH . '/resources/views/pages/about.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the About page.'
                    );
                }

            } elseif ($path === '/plan-your-visit') {
                $pageStylesheet = '/assets/css/plan-your-visit.css';

                ob_start();

                require BASE_PATH . '/resources/views/pages/plan-your-visit.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the Plan Your Visit page.'
                    );
                }

            } elseif ($path === '/contact') {
                $pageStylesheet = '/assets/css/contact.css';

                ob_start();

                require BASE_PATH . '/resources/views/pages/contact.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the Contact page.'
                    );
                }

            } elseif ($path === '/search') {
                $pageStylesheet = '/assets/css/search.css';

                $searchQuery = trim(
                    (string) $request->query('q', '')
                );

                $searchResults = [];

                if ($searchQuery !== '') {
                    foreach ($destinations as $slug => $destination) {
                        $searchableText = implode(' ', [
                            $destination['name'] ?? '',
                            $destination['category'] ?? '',
                            $destination['description'] ?? '',
                        ]);

                        if (stripos($searchableText, $searchQuery) !== false) {
                            $searchResults[$slug] = $destination;
                        }
                    }
                }

                ob_start();

                require BASE_PATH . '/resources/views/pages/search.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the Search page.'
                    );
                }

            } else {
                $safeHeading = htmlspecialchars(
                    $page['heading'],
                    ENT_QUOTES,
                    'UTF-8'
                );

                $safeContent = htmlspecialchars(
                    $page['content'],
                    ENT_QUOTES,
                    'UTF-8'
                );

                $content = '
                    <section class="page-placeholder">
                        <div class="page-placeholder-inner">
                            <h1>' . $safeHeading . '</h1>
                            <p>' . $safeContent . '</p>
                        </div>
                    </section>
                ';
            }

            ob_start();

            require BASE_PATH . '/resources/views/layouts/public.php';

            $html = ob_get_clean();

            if ($html === false) {
                throw new RuntimeException(
                    'Unable to render the public page layout.'
                );
            }

            return Response::html($html);
        });
    }


    /*
     * CUSTOMER DESTINATION REVIEW SUBMISSION
     */

    $destinationReviewController = new DestinationReviewController();

    $router->post('/discover/review', static function (Request $request) use ($destinationReviewController): Response {
        return $destinationReviewController->store($request);
    });


    /*
     * PUBLIC TOURS AND PACKAGES
     */

    $router->get('/tours', static function (Request $request) use ($tourController): Response {
        return $tourController->index($request);
    });

    $router->get('/tours/show', static function (Request $request) use ($tourController): Response {
        return $tourController->show($request);
    });

    $router->post('/tours/enquiry', static function (Request $request) use ($tourController): Response {
        return $tourController->submitEnquiry($request);
    });

    $router->post('/discover/booking', static function (Request $request) use ($tourController): Response {
    return $tourController->submitDestinationBooking($request);
    });


    /*
     * DESTINATION DETAIL ROUTES
     */

    foreach ($destinations as $slug => $listingDestination) {
        $destinationPath = '/discover/' . $slug;

        $router->get($destinationPath, static function (Request $request) use (
            $destinationRepository,
            $destinations,
            $slug
        ): Response {
            $destination = $destinationRepository->findBySlug($slug);

            if ($destination === null) {
                return Response::html(
                    '<h1>404 - Destination Not Found</h1>',
                    404
                );
            }

            $pageTitle = $destination['name'];
            $pageDescription = $destination['description'];
            $pageStylesheet = '/assets/css/destination-detail.css';

            $destinationReviewRepository = new DestinationReviewRepository();
            $destinationAuth = new AuthService();

            $destinationId = (int) $destination['id'];

            $ratingSummary =
                $destinationReviewRepository->getRatingSummary($destinationId);

            $approvedReviews =
                $destinationReviewRepository->getApprovedReviews(
                    $destinationId,
                    10
                );

            $currentUser = $destinationAuth->user();
            $customerReview = null;

            if (
                $currentUser !== null &&
                ($currentUser['role'] ?? '') === 'customer'
            ) {
                $customerReview =
                    $destinationReviewRepository->findByDestinationAndUser(
                        $destinationId,
                        (int) $currentUser['id']
                    );
            }

            $reviewCsrfToken = Csrf::token();

            $reviewError = $_SESSION['review_error'] ?? null;
            $reviewSuccess = $_SESSION['review_success'] ?? null;

            unset(
                $_SESSION['review_error'],
                $_SESSION['review_success']
            );

            $bookingError = $_SESSION['booking_error'] ?? null;
            $bookingSuccess = $_SESSION['booking_success'] ?? null;

            unset(
                $_SESSION['booking_error'],
                $_SESSION['booking_success']
            );

            ob_start();

            require BASE_PATH . '/resources/views/pages/destination-detail.php';

            $content = ob_get_clean();

            if ($content === false) {
                throw new RuntimeException(
                    'Unable to render the destination detail page.'
                );
            }

            ob_start();

            require BASE_PATH . '/resources/views/layouts/public.php';

            $html = ob_get_clean();

            if ($html === false) {
                throw new RuntimeException(
                    'Unable to render the destination page layout.'
                );
            }

            return Response::html($html);
        });
    }
};
