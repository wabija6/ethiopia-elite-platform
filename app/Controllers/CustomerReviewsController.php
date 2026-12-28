<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationRepository;
use App\Repositories\DestinationReviewRepository;
use App\Services\Authentication\AuthService;
use RuntimeException;

final class CustomerReviewsController
{
    private AuthService $auth;
    private DestinationRepository $destinationRepository;
    private DestinationReviewRepository $reviews;

    public function __construct(
        ?AuthService $auth = null,
        ?DestinationRepository $destinationRepository = null,
        ?DestinationReviewRepository $reviews = null
    ) {
        $this->auth = $auth ?? new AuthService();

        $this->destinationRepository =
            $destinationRepository ?? new DestinationRepository();

        $this->reviews = $reviews ?? new DestinationReviewRepository();
    }

    /**
     * Display the authenticated customer's reviews.
     */
    public function index(Request $request): Response
    {
        $currentUser = $this->auth->user();

        if ($currentUser === null) {
            return Response::redirect('/login');
        }

        $role = (string) ($currentUser['role'] ?? '');

        if ($role === 'admin') {
            return Response::redirect('/admin');
        }

        if ($role !== 'customer') {
            return Response::redirect('/login');
        }

        $userId = (int) ($currentUser['id'] ?? 0);

        if ($userId <= 0) {
            return Response::redirect('/login');
        }

        $status = trim((string) $request->query('status', ''));

        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = '';
        }

        // Load published destinations for the public header.
        $destinations = $this->destinationRepository->getAll();

        if ($destinations === []) {
            throw new RuntimeException(
                'No published destinations are available for the public header.'
            );
        }

        // Load this customer's review information.
        $reviewCounts = $this->reviews->getCustomerReviewCounts($userId);

        $customerReviews = $this->reviews->getCustomerReviews(
            $userId,
            $status,
            100,
            0
        );

        $activeReviewFilter = $status;

        $pageTitle = 'My Reviews';

        $pageDescription =
            'View and manage your destination reviews on ETHIOPIA ÉLITE.';

        $pageStylesheet = '/assets/css/customer-reviews.css';

        ob_start();

        require BASE_PATH .
            '/resources/views/pages/account-reviews.php';

        $content = ob_get_clean();

        if ($content === false) {
            throw new RuntimeException(
                'Unable to render the customer reviews page.'
            );
        }

        ob_start();

        require BASE_PATH .
            '/resources/views/layouts/public.php';

        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException(
                'Unable to render the customer reviews layout.'
            );
        }

        return Response::html($html);
    }
}
