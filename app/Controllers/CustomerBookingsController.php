<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationRepository;
use App\Repositories\TourBookingEnquiryRepository;
use App\Services\Authentication\AuthService;
use RuntimeException;

final class CustomerBookingsController
{
    private AuthService $auth;
    private DestinationRepository $destinationRepository;
    private TourBookingEnquiryRepository $bookings;

    public function __construct(
        ?AuthService $auth = null,
        ?DestinationRepository $destinationRepository = null,
        ?TourBookingEnquiryRepository $bookings = null
    ) {
        $this->auth = $auth ?? new AuthService();

        $this->destinationRepository =
            $destinationRepository ?? new DestinationRepository();

        $this->bookings =
            $bookings ?? new TourBookingEnquiryRepository();
    }

    /**
     * Display the authenticated customer's bookings and quotations.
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

        if ($userId < 1) {
            return Response::redirect('/login');
        }

        // Load published destinations for the public header.
        $destinations = $this->destinationRepository->getAll();

        // Retrieve only bookings belonging to this customer.
        $customerBookings =
            $this->bookings->getCustomerBookings($userId);

        $bookingCount = count($customerBookings);

        $pageTitle = 'My Bookings';

        $pageDescription =
            'View your booking requests, quotations and payment information on ETHIOPIA ÉLITE.';

        $pageStylesheet = '/assets/css/customer-bookings.css';

        ob_start();

        require BASE_PATH .
            '/resources/views/pages/account-bookings.php';

        $content = ob_get_clean();

        if ($content === false) {
            throw new RuntimeException(
                'Unable to render the customer bookings page.'
            );
        }

        ob_start();

        require BASE_PATH .
            '/resources/views/layouts/public.php';

        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException(
                'Unable to render the customer bookings layout.'
            );
        }

        return Response::html($html);
    }
}
