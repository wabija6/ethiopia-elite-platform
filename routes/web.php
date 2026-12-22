<?php

declare(strict_types=1);

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\DestinationController;
use App\Controllers\Admin\PartnerController;
use App\Controllers\PartnerRegistrationController;
use App\Controllers\PublicAuthController;
use App\Middleware\RequireAdmin;
use App\Repositories\DestinationRepository;
use App\Repositories\NewsletterRepository;

return static function (Router $router): void {

    /*
     * PUBLIC CUSTOMER AND PARTNER AUTHENTICATION
     */

    $publicAuthController = new PublicAuthController();

    $router->get(
        '/login',
        static function (Request $request) use (
            $publicAuthController
        ): Response {
            return $publicAuthController->showLogin($request);
        }
    );

    $router->post(
        '/login',
        static function (Request $request) use (
            $publicAuthController
        ): Response {
            return $publicAuthController->login($request);
        }
    );

    $router->post(
        '/logout',
        static function (Request $request) use (
            $publicAuthController
        ): Response {
            return $publicAuthController->logout($request);
        }
    );


    /*
     * ADMINISTRATOR AUTHENTICATION
     */

    $adminAuthController = new AuthController();

    $router->get(
        '/admin/login',
        static function (Request $request) use (
            $adminAuthController
        ): Response {
            return $adminAuthController->showLogin($request);
        }
    );

    $router->post(
        '/admin/login',
        static function (Request $request) use (
            $adminAuthController
        ): Response {
            return $adminAuthController->login($request);
        }
    );

    $router->post(
        '/admin/logout',
        static function (Request $request) use (
            $adminAuthController
        ): Response {
            return $adminAuthController->logout($request);
        }
    );


    /*
     * PROTECTED ADMINISTRATOR ROUTES
     */

    $adminDashboardController = new DashboardController();
    $adminDestinationController = new DestinationController();
    $adminPartnerController = new PartnerController();
    $requireAdmin = new RequireAdmin();


    /*
     * ADMIN DASHBOARD
     *
     * GET /admin
     */

    $router->get(
        '/admin',
        static function (Request $request) use (
            $adminDashboardController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminDashboardController->index($request);
        }
    );


    /*
     * ADMIN DESTINATION MANAGEMENT
     *
     * GET /admin/destinations
     */

    $router->get(
        '/admin/destinations',
        static function (Request $request) use (
            $adminDestinationController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminDestinationController->index($request);
        }
    );


    /*
     * CREATE DESTINATION
     *
     * GET /admin/destinations/create
     */

    $router->get(
        '/admin/destinations/create',
        static function (Request $request) use (
            $adminDestinationController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminDestinationController->create($request);
        }
    );


    /*
     * SAVE NEW DESTINATION
     *
     * POST /admin/destinations
     */

    $router->post(
        '/admin/destinations',
        static function (Request $request) use (
            $adminDestinationController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminDestinationController->store($request);
        }
    );


    /*
     * EDIT DESTINATION
     *
     * GET /admin/destinations/edit?id=1
     */

    $router->get(
        '/admin/destinations/edit',
        static function (Request $request) use (
            $adminDestinationController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminDestinationController->edit($request);
        }
    );


    /*
     * UPDATE DESTINATION
     *
     * POST /admin/destinations/update
     */

    $router->post(
        '/admin/destinations/update',
        static function (Request $request) use (
            $adminDestinationController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminDestinationController->update($request);
        }
    );


    /*
     * DELETE DESTINATION
     *
     * POST /admin/destinations/delete
     */

    $router->post(
        '/admin/destinations/delete',
        static function (Request $request) use (
            $adminDestinationController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminDestinationController->destroy($request);
        }
    );


    /*
     * ADMIN PARTNER MANAGEMENT
     *
     * GET /admin/partners
     */

    $router->get(
        '/admin/partners',
        static function (Request $request) use (
            $adminPartnerController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminPartnerController->index($request);
        }
    );


    /*
     * VIEW PARTNER APPLICATION
     *
     * GET /admin/partners/show?id=1
     */

    $router->get(
        '/admin/partners/show',
        static function (Request $request) use (
            $adminPartnerController,
            $requireAdmin
        ): Response {

            $accessDenied = $requireAdmin->check();

            if ($accessDenied !== null) {
                return $accessDenied;
            }

            return $adminPartnerController->show($request);
        }
    );


    /*
     * VIEW PARTNER DOCUMENT
     *
     * GET /admin/partners/document
     */

    $router->get(
        '/admin/partners/document',
        static function (Request $request) use (
            $requireAdmin,
            $adminPartnerController
        ): Response {

            $denied = $requireAdmin->check();

            if ($denied !== null) {
                return $denied;
            }

            return $adminPartnerController->viewDocument($request);
        }
    );


    /*
     * REVIEW PARTNER DOCUMENT
     *
     * POST /admin/partners/document/review
     */

    $router->post(
        '/admin/partners/document/review',
        static function (Request $request) use (
            $requireAdmin,
            $adminPartnerController
        ): Response {

            $denied = $requireAdmin->check();

            if ($denied !== null) {
                return $denied;
            }

            return $adminPartnerController->reviewDocument($request);
        }
    );


    /*
     * PUBLIC PARTNER REGISTRATION
     */

    $partnerRegistrationController = new PartnerRegistrationController();


    /*
     * DISPLAY PARTNER REGISTRATION
     *
     * GET /partner/register
     */

    $router->get(
        '/partner/register',
        static function (Request $request) use (
            $partnerRegistrationController
        ): Response {
            return $partnerRegistrationController->show($request);
        }
    );


    /*
     * SUBMIT PARTNER REGISTRATION
     *
     * POST /partner/register
     */

    $router->post(
        '/partner/register',
        static function (Request $request) use (
            $partnerRegistrationController
        ): Response {
            return $partnerRegistrationController->store($request);
        }
    );


    /*
     * INITIALIZE REPOSITORIES
     */

    $destinationRepository = new DestinationRepository();

    $destinations = $destinationRepository->getAll();


    /*
     * REUSABLE NEWSLETTER UNSUBSCRIBE PAGE RENDERER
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
     * NEWSLETTER SUBSCRIPTION
     *
     * POST /newsletter/subscribe
     */

    $router->post(
        '/newsletter/subscribe',
        static function (Request $request): Response {

            $referer = $_SERVER['HTTP_REFERER'] ?? '/';
            $refererPath = parse_url($referer, PHP_URL_PATH);

            $redirectPath = (
                is_string($refererPath) &&
                str_starts_with($refererPath, '/') &&
                !str_starts_with($refererPath, '//')
            ) ? $refererPath : '/';


            /*
             * VALIDATE CSRF TOKEN
             */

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

                return Response::redirect(
                    $redirectPath . '#newsletter'
                );
            }


            /*
             * VALIDATE EMAIL ADDRESS
             */

            $email = $request->input('email');

            if (
                !is_string($email) ||
                strlen($email) > 255 ||
                filter_var(
                    trim($email),
                    FILTER_VALIDATE_EMAIL
                ) === false
            ) {

                $_SESSION['newsletter_message'] =
                    'Please enter a valid email address.';

                $_SESSION['newsletter_message_type'] = 'error';

                return Response::redirect($redirectPath);
            }

            $subscriberEmail = strtolower(trim($email));


            /*
             * PROCESS SUBSCRIPTION
             */

            try {

                $newsletterRepository = new NewsletterRepository();

                $result = $newsletterRepository->subscribe(
                    $subscriberEmail
                );

                $messages = [

                    'subscribed' =>
                        'Thank you! You have successfully subscribed.',

                    'already_subscribed' =>
                        'This email address is already subscribed.',

                    'resubscribed' =>
                        'Welcome back! Your subscription has been reactivated.',
                ];

                $_SESSION['newsletter_message'] =
                    $messages[$result] ??
                    'Your subscription could not be completed.';

                $_SESSION['newsletter_message_type'] =
                    isset($messages[$result]) ? 'success' : 'error';


                /*
                 * SEND WELCOME EMAIL
                 *
                 * Email failure must not undo the subscription.
                 */

                if (
                    in_array(
                        $result,
                        ['subscribed', 'resubscribed'],
                        true
                    )
                ) {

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

            return Response::redirect(
                $redirectPath . '#newsletter'
            );
        }
    );


    /*
     * DISPLAY NEWSLETTER UNSUBSCRIBE CONFIRMATION
     *
     * GET /newsletter/unsubscribe?token=...
     *
     * GET does not change subscription status.
     */

    $router->get(
        '/newsletter/unsubscribe',
        static function (Request $request) use (
            $renderUnsubscribePage
        ): Response {

            $token = $_GET['token'] ?? '';

            if (!is_string($token) || $token === '') {
                return $renderUnsubscribePage('invalid');
            }

            try {

                $newsletterRepository = new NewsletterRepository();

                $status = $newsletterRepository->getUnsubscribeStatus(
                    $token
                );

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
        }
    );


    /*
     * PROCESS NEWSLETTER UNSUBSCRIBE
     *
     * POST /newsletter/unsubscribe
     */

    $router->post(
        '/newsletter/unsubscribe',
        static function (Request $request) use (
            $renderUnsubscribePage
        ): Response {

            /*
             * VALIDATE CSRF TOKEN
             */

            $submittedCsrfToken = $request->input('csrf_token');
            $sessionCsrfToken = $_SESSION['csrf_token'] ?? null;

            if (
                !is_string($submittedCsrfToken) ||
                !is_string($sessionCsrfToken) ||
                !hash_equals($sessionCsrfToken, $submittedCsrfToken)
            ) {
                return $renderUnsubscribePage('invalid', '', 403);
            }


            /*
             * VALIDATE UNSUBSCRIBE TOKEN
             */

            $token = $request->input('token');

            if (!is_string($token) || $token === '') {
                return $renderUnsubscribePage('invalid', '', 400);
            }


            /*
             * PROCESS UNSUBSCRIBE
             */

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
        }
    );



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
        'description' => 'Get in touch with ETHIOPIA ÉLITE for travel and partnership enquiries.',
        'heading' => 'Contact ETHIOPIA ÉLITE',
        'content' => 'We welcome your questions, travel enquiries and partnership opportunities.',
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

        $router->get(
            $path,
            static function (Request $request) use (
                $page,
                $path,
                $destinations,
                $destinationRepository
            ): Response {

                $pageTitle = $page['title'];
                $pageDescription = $page['description'];
                $pageStylesheet = null;


                /*
                 * HOMEPAGE
                 */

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

        /*
        * DISCOVER PAGE
        */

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


                /*
                 * EXPERIENCES PAGE
                 */

                } elseif ($path === '/experiences') {

                    $pageStylesheet = '/assets/css/experiences.css';

                    $experienceDestinations =
                        $destinationRepository->getAllWithExperiences();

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


                /*
                 * JOURNEYS PAGE
                 */

                } elseif ($path === '/journeys') {

                    $pageStylesheet = '/assets/css/journeys.css';

                    ob_start();

                    require BASE_PATH . '/resources/views/pages/journeys.php';

                    $content = ob_get_clean();

                    if ($content === false) {
                        throw new RuntimeException(
                            'Unable to render the Journeys page.'
                        );
                    }


                /*
                 * PLAN YOUR VISIT PAGE
                 */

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


                /*
                 * OTHER PUBLIC PAGES
                 *
                 * Stay and Inspiration remain placeholders
                 * until their dedicated templates are created.
                 */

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


                /*
                 * RENDER SHARED PUBLIC LAYOUT
                 */

                ob_start();

                require BASE_PATH . '/resources/views/layouts/public.php';

                $html = ob_get_clean();

                if ($html === false) {
                    throw new RuntimeException(
                        'Unable to render the public page layout.'
                    );
                }

                return Response::html($html);
            }
        );
    }


    /*
     * REGISTER DESTINATION DETAIL ROUTES
     *
     * Uses published destination slugs.
     */

    foreach ($destinations as $slug => $listingDestination) {

        $destinationPath = '/discover/' . $slug;

        $router->get(
            $destinationPath,
            static function (Request $request) use (
                $destinationRepository,
                $slug,
                $destinations
            ): Response {

                /*
                 * RETRIEVE COMPLETE DESTINATION
                 */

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


                /*
                 * RENDER DESTINATION TEMPLATE
                 */

                ob_start();

                require BASE_PATH . '/resources/views/pages/destination-detail.php';

                $content = ob_get_clean();

                if ($content === false) {
                    throw new RuntimeException(
                        'Unable to render the destination detail page.'
                    );
                }


                /*
                 * RENDER SHARED PUBLIC LAYOUT
                 */

                ob_start();

                require BASE_PATH . '/resources/views/layouts/public.php';

                $html = ob_get_clean();

                if ($html === false) {
                    throw new RuntimeException(
                        'Unable to render the destination page layout.'
                    );
                }

                return Response::html($html);
            }
        );
    }
};
