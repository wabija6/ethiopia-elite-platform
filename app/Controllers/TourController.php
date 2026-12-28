<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationRepository;
use App\Repositories\TourRepository;
use App\Repositories\TourBookingEnquiryRepository;
use App\Services\Authentication\AuthService;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

final class TourController
{
    private TourRepository $services;
    private DestinationRepository $destinations;
    private TourBookingEnquiryRepository $enquiries;
    private AuthService $auth;

    public function __construct(
        ?TourRepository $services = null,
        ?DestinationRepository $destinations = null,
        ?AuthService $auth = null,
        ?TourBookingEnquiryRepository $enquiries = null
    ) {
        $this->services = $services ?? new TourRepository();
        $this->destinations = $destinations ?? new DestinationRepository();
        $this->auth = $auth ?? new AuthService();
        $this->enquiries = $enquiries ?? new TourBookingEnquiryRepository();
    }

    /**
     * Display publicly available tours and packages.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        if (mb_strlen($search) > 150) {
            $search = mb_substr($search, 0, 150);
        }

        $tours = $this->services->getPublicTours($search, 100);
        $destinations = $this->destinations->getAll();
        $currentUser = $this->auth->user();

        $pageTitle = 'Tours & Packages | ETHIOPIA ÉLITE';
        $pageDescription = 'Discover carefully selected tours and travel packages across Ethiopia.';
        $pageStylesheet = '/assets/css/tours.css';

        ob_start();
        require BASE_PATH . '/resources/views/pages/tours.php';
        $content = ob_get_clean();

        if ($content === false) {
            throw new RuntimeException('Unable to render the tours page.');
        }

        ob_start();
        require BASE_PATH . '/resources/views/layouts/public.php';
        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException('Unable to render the public layout.');
        }

        return Response::html($html);
    }

    /**
     * Display one approved tour or package.
     */
    public function show(Request $request): Response
    {
        $tourId = (int) $request->query('id', 0);

        $tour = $tourId > 0
            ? $this->services->findPublicTour($tourId)
            : null;

        $tourDestinations = [];
        $itineraryDays = [];
        $prices = [];

        if ($tour !== null) {
            $tourDestinations = $this->services
                ->getPublicTourDestinations($tourId);

            $itineraryDays = $this->services
                ->getPublicTourItinerary($tourId);

            $prices = $this->services
                ->getPublicTourPrices($tourId);
        }

        $currentUser = $this->auth->user();

        // Required by the shared public header and navigation.
        $destinations = $this->destinations->getAll();

        $pageTitle = $tour !== null
            ? (string) $tour['service_name'] . ' | ETHIOPIA ÉLITE'
            : 'Tour Not Available | ETHIOPIA ÉLITE';

        $pageDescription = $tour !== null
            ? mb_strimwidth(
                trim(strip_tags((string) $tour['description'])),
                0,
                160,
                '...'
            )
            : 'Explore approved tours and travel packages across Ethiopia.';

        $pageStylesheet = '/assets/css/tour-detail.css';

        $enquiryStatus = (string) $request->query('enquiry', '');

        ob_start();
        require BASE_PATH . '/resources/views/pages/tour-detail.php';
        $content = ob_get_clean();

        if ($content === false) {
            throw new RuntimeException('Unable to render the tour detail page.');
        }

        ob_start();
        require BASE_PATH . '/resources/views/layouts/public.php';
        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException('Unable to render the public layout.');
        }

        return Response::html($html);
    }

    /**
     * Submit a customer booking enquiry.
     */
    public function submitEnquiry(Request $request): Response
    {
        $tourId = (int) $request->input('service_id', 0);

        $redirectUrl = '/tours/show?id=' . $tourId;

        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::redirect(
                $redirectUrl . '&enquiry=invalid'
            );
        }

        if (
            $tourId < 1 ||
            $this->services->findPublicTour($tourId) === null
        ) {
            return Response::redirect(
                '/tours?enquiry=unavailable'
            );
        }

        $currentUser = $this->auth->user();

        $customerUserId = null;

        if (is_array($currentUser) && isset($currentUser['id'])) {
            $customerUserId = (int) $currentUser['id'];
        } elseif (is_object($currentUser) && isset($currentUser->id)) {
            $customerUserId = (int) $currentUser->id;
        }

        try {
            $this->enquiries->create([
                'service_id' => $tourId,
                'customer_user_id' => $customerUserId,
                'full_name' => $request->input('full_name', ''),
                'email' => $request->input('email', ''),
                'phone' => $request->input('phone', ''),
                'preferred_start_date' => $request->input(
                    'preferred_start_date'
                ),
                'preferred_end_date' => $request->input(
                    'preferred_end_date'
                ),
                'traveller_count' => $request->input(
                    'traveller_count',
                    1
                ),
                'message' => $request->input('message', ''),
            ]);

            return Response::redirect(
                $redirectUrl . '&enquiry=success'
            );
        } catch (InvalidArgumentException $exception) {
            return Response::redirect(
                $redirectUrl . '&enquiry=invalid'
            );
        } catch (Throwable $exception) {
            error_log(
                'Tour booking enquiry error: ' . $exception->getMessage()
            );

            return Response::redirect(
                $redirectUrl . '&enquiry=error'
            );
        }
    }


public function submitDestinationBooking(Request $request): Response
{
    $slug = trim((string) $request->input('destination_slug', ''));

    $redirectUrl = $slug !== ''
        ? '/discover/' . rawurlencode($slug) . '#destination-booking'
        : '/discover';

    if (!Csrf::verify($request->input('csrf_token'))) {
        $_SESSION['booking_error'] =
            'Your session has expired. Please refresh the page and try again.';

        return Response::redirect($redirectUrl);
    }

    try {
        if ($slug === '') {
            throw new \InvalidArgumentException(
                'Please select a valid destination.'
            );
        }

        $destination = $this->destinations->findBySlug($slug);

        if ($destination === null) {
            throw new \InvalidArgumentException(
                'This destination is no longer available for booking.'
            );
        }

        $currentUser = $this->auth->user();

        $customerUserId = null;

        if (is_array($currentUser)) {
            $customerUserId = isset($currentUser['id'])
                ? (int) $currentUser['id']
                : null;
        } elseif (is_object($currentUser)) {
            $customerUserId = isset($currentUser->id)
                ? (int) $currentUser->id
                : null;
        }

        $this->enquiries->createDestination([
            'destination_id' => (int) $destination['id'],
            'customer_user_id' => $customerUserId,
            'full_name' => $request->input('full_name', ''),
            'email' => $request->input('email', ''),
            'phone' => $request->input('phone', ''),
            'preferred_start_date' => $request->input(
                'preferred_start_date',
                ''
            ),
            'preferred_end_date' => $request->input(
                'preferred_end_date',
                ''
            ),
            'traveller_count' => $request->input(
                'traveller_count',
                1
            ),
            'message' => $request->input('message', ''),
        ]);

        $_SESSION['booking_success'] =
            'Your booking request has been submitted successfully. Our team will contact you to confirm availability and the next steps.';

    } catch (\InvalidArgumentException $exception) {
        $_SESSION['booking_error'] = $exception->getMessage();

    } catch (\Throwable $exception) {
        error_log(
            'Destination booking submission failed: '
            . $exception->getMessage()
        );

        $_SESSION['booking_error'] =
            'We could not submit your booking request. Please try again.';
    }

    return Response::redirect($redirectUrl);
}

}
