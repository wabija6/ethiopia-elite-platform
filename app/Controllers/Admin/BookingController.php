<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AdminBookingRepository;
use App\Repositories\BookingReservationRepository;
use App\Services\Authentication\AuthService;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

final class BookingController
{
    private AdminBookingRepository $bookings;
    private BookingReservationRepository $reservations;
    private AuthService $auth;

    public function __construct(
        ?AdminBookingRepository $bookings = null,
        ?BookingReservationRepository $reservations = null,
        ?AuthService $auth = null
    ) {
        $this->bookings = $bookings ?? new AdminBookingRepository();
        $this->reservations =
            $reservations ?? new BookingReservationRepository();
        $this->auth = $auth ?? new AuthService();
    }

    public function index(Request $request): Response
    {
        $isEmbedded = $this->isEmbedded($request);

        $status = $request->query('status', 'all');

        if (!is_string($status)) {
            $status = 'all';
        }

        $summary = $this->bookings->getSummary();
        $bookings = $this->bookings->getBookings($status);
        $admin = $this->auth->user() ?? [];
        $csrfToken = Csrf::token();

        $message = $_SESSION['admin_booking_message'] ?? null;
        $messageType =
            $_SESSION['admin_booking_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_booking_message'],
            $_SESSION['admin_booking_message_type']
        );

        $escape = static function ($value): string {
            return htmlspecialchars(
                (string) ($value ?? ''),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        };

        ob_start();

        require BASE_PATH . '/resources/views/admin/bookings/index.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load booking management.',
                500
            );
        }

        return Response::html($html);
    }

    public function show(Request $request): Response
    {
        $enquiryId = (int) $request->query('id', 0);
        $isEmbedded = $this->isEmbedded($request);

        if ($enquiryId < 1) {
            return Response::redirect(
                $this->adminPath($request, '/admin/bookings')
            );
        }

        $booking = $this->bookings->findBooking($enquiryId);

        if ($booking === null) {
            return Response::html(
                'Booking enquiry was not found.',
                404
            );
        }

        $payments = $this->bookings->getPaymentsForBooking($enquiryId);

        $departures = !empty($booking['service_id'])
            ? $this->reservations->getDeparturesForService(
                (int) $booking['service_id']
            )
            : [];

        $admin = $this->auth->user() ?? [];
        $csrfToken = Csrf::token();

        $message = $_SESSION['admin_booking_message'] ?? null;
        $messageType =
            $_SESSION['admin_booking_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_booking_message'],
            $_SESSION['admin_booking_message_type']
        );

        $escape = static function ($value): string {
            return htmlspecialchars(
                (string) ($value ?? ''),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        };

        ob_start();

        require BASE_PATH . '/resources/views/admin/bookings/show.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load booking details.',
                500
            );
        }

        return Response::html($html);
    }

    public function departures(Request $request): Response
    {
        $summary = $this->bookings->getSummary();
        $services = $this->bookings->getApprovedServices();
        $departures = $this->bookings->getDepartures();
        $admin = $this->auth->user() ?? [];
        $csrfToken = Csrf::token();

        $message = $_SESSION['admin_booking_message'] ?? null;
        $messageType =
            $_SESSION['admin_booking_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_booking_message'],
            $_SESSION['admin_booking_message_type']
        );

        $escape = static function ($value): string {
            return htmlspecialchars(
                (string) ($value ?? ''),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        };

        ob_start();

        require BASE_PATH . '/resources/views/admin/bookings/departures.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load departure management.',
                500
            );
        }

        return Response::html($html);
    }

    public function createDeparture(Request $request): Response
    {
        if (!$this->verifyCsrf($request)) {
            return Response::html('Invalid security token.', 403);
        }

        $serviceId = (int) $request->input('service_id', 0);
        $startDate = $request->input('start_date', '');
        $endDate = $request->input('end_date', null);
        $capacity = (int) $request->input('total_capacity', 0);
        $notes = $request->input('administrator_notes', '');

        if (
            !is_string($startDate)
            || ($endDate !== null && !is_string($endDate))
            || ($notes !== null && !is_string($notes))
        ) {
            return $this->redirectWithMessage(
                '/admin/departures',
                'Invalid departure details.',
                'error'
            );
        }

        try {
            $departureId = $this->reservations->createDeparture(
                $serviceId,
                $startDate,
                $endDate,
                $capacity,
                $notes !== '' ? $notes : null
            );

            return $this->redirectWithMessage(
                '/admin/departures',
                'Departure #' . $departureId . ' was created successfully.',
                'success'
            );
        } catch (Throwable $exception) {
            return $this->handleError(
                $exception,
                '/admin/departures',
                'Unable to create the departure.'
            );
        }
    }

    public function createHold(Request $request): Response
    {
        if (!$this->verifyCsrf($request)) {
            return Response::html('Invalid security token.', 403);
        }

        $enquiryId = (int) $request->input('enquiry_id', 0);
        $departureId = (int) $request->input('departure_id', 0);
        $holdMinutes = (int) $request->input('hold_minutes', 15);

        $redirectPath = $this->bookingDetailsPath(
            $request,
            $enquiryId
        );

        try {
            $result = $this->reservations->createHold(
                $enquiryId,
                $departureId,
                $holdMinutes
            );

            return $this->redirectWithMessage(
                $redirectPath,
                'Seat hold created successfully. Reservation #' .
                    $result['reservation_id'] . '.',
                'success'
            );
        } catch (Throwable $exception) {
            return $this->handleError(
                $exception,
                $redirectPath,
                'Unable to create the seat hold.'
            );
        }
    }

    public function confirm(Request $request): Response
    {
        if (!$this->verifyCsrf($request)) {
            return Response::html('Invalid security token.', 403);
        }

        $reservationId = (int) $request->input('reservation_id', 0);
        $enquiryId = (int) $request->input('enquiry_id', 0);

        $redirectPath = $this->bookingDetailsPath(
            $request,
            $enquiryId
        );

        try {
            $this->reservations->confirmReservation($reservationId);

            return $this->redirectWithMessage(
                $redirectPath,
                'Booking confirmed successfully.',
                'success'
            );
        } catch (Throwable $exception) {
            return $this->handleError(
                $exception,
                $redirectPath,
                'Booking could not be confirmed.'
            );
        }
    }

    public function release(Request $request): Response
    {
        if (!$this->verifyCsrf($request)) {
            return Response::html('Invalid security token.', 403);
        }

        $reservationId = (int) $request->input('reservation_id', 0);
        $enquiryId = (int) $request->input('enquiry_id', 0);
        $notes = $request->input('administrator_notes', '');

        $redirectPath = $this->bookingDetailsPath(
            $request,
            $enquiryId
        );

        if ($notes !== null && !is_string($notes)) {
            return $this->redirectWithMessage(
                $redirectPath,
                'Invalid administrator notes.',
                'error'
            );
        }

        try {
            $released = $this->reservations->releaseReservation(
                $reservationId,
                $notes !== '' ? $notes : null
            );

            if (!$released) {
                return $this->redirectWithMessage(
                    $redirectPath,
                    'This reservation is already released or expired.',
                    'error'
                );
            }

            return $this->redirectWithMessage(
                $redirectPath,
                'Reservation released successfully.',
                'success'
            );
        } catch (Throwable $exception) {
            return $this->handleError(
                $exception,
                $redirectPath,
                'Unable to release this reservation.'
            );
        }
    }

    public function createQuote(Request $request): Response
    {
        $bookingId = (int) $request->input('enquiry_id', 0);

        $redirectPath = $this->bookingDetailsPath(
            $request,
            $bookingId
        );

        if (!$this->verifyCsrf($request)) {
            return Response::html('Invalid security token.', 403);
        }

        try {
            $admin = $this->auth->user() ?? [];
            $administratorId = (int) ($admin['id'] ?? 0);

            if ($administratorId < 1) {
                throw new RuntimeException(
                    'Your administrator session is invalid. Please log in again.'
                );
            }

            $amount = trim(
                (string) $request->input('amount', '')
            );

            $currency = strtoupper(
                trim((string) ($request->input('currency') ?: 'ETB'))
            );

            $message = trim(
                (string) $request->input('quote_message', '')
            );

            $validUntil = trim(
                (string) $request->input('valid_until', '')
            );

            $this->bookings->createQuote(
                $bookingId,
                $administratorId,
                $amount,
                $currency,
                $message !== '' ? $message : null,
                $validUntil !== '' ? $validUntil : null
            );

            return $this->redirectWithMessage(
                $redirectPath,
                'Quotation created successfully.',
                'success'
            );
        } catch (Throwable $exception) {
            error_log(
                'Admin quotation creation failed: ' .
                $exception->getMessage()
            );

            $message = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Unable to create the quotation. Please try again.';

            return $this->redirectWithMessage(
                $redirectPath,
                $message,
                'error'
            );
        }
    }

    public function reviewPayment(Request $request): Response
    {
        if (!$this->verifyCsrf($request)) {
            return Response::html('Invalid security token.', 403);
        }

        $admin = $this->auth->user();
        $administratorId = (int) ($admin['id'] ?? 0);

        $paymentId = (int) $request->input('payment_id', 0);
        $enquiryId = (int) $request->input('enquiry_id', 0);
        $decision = $request->input('decision', '');

        $redirectPath = $enquiryId > 0
            ? $this->bookingDetailsPath($request, $enquiryId)
            : $this->adminPath($request, '/admin/bookings');

        if (!is_string($decision)) {
            return Response::html(
                'Invalid payment verification decision.',
                400
            );
        }

        try {
            $this->bookings->reviewPayment(
                $paymentId,
                $administratorId,
                $decision
            );

            return $this->redirectWithMessage(
                $redirectPath,
                'Payment verification decision saved successfully.',
                'success'
            );
        } catch (Throwable $exception) {
            return $this->handleError(
                $exception,
                $redirectPath,
                'Unable to save the payment decision.'
            );
        }
    }

    private function isEmbedded(Request $request): bool
    {
        return (string) $request->query('embedded', '') === '1'
            || (string) $request->input('embedded', '') === '1';
    }

    private function adminPath(
        Request $request,
        string $path
    ): string {
        if (!$this->isEmbedded($request)) {
            return $path;
        }

        return $path .
            (str_contains($path, '?') ? '&' : '?') .
            'embedded=1';
    }

    private function bookingDetailsPath(
        Request $request,
        int $bookingId
    ): string {
        return $this->adminPath(
            $request,
            '/admin/bookings/show?id=' . max(0, $bookingId)
        );
    }

    private function verifyCsrf(Request $request): bool
    {
        return Csrf::verify(
            $request->input('csrf_token')
        );
    }

    private function redirectWithMessage(
        string $path,
        string $message,
        string $type
    ): Response {
        $_SESSION['admin_booking_message'] = $message;
        $_SESSION['admin_booking_message_type'] = $type;

        return Response::redirect($path);
    }

    private function handleError(
        Throwable $exception,
        string $redirectPath,
        string $fallbackMessage
    ): Response {
        error_log(
            'Admin booking operation failed: ' .
            $exception->getMessage()
        );

        $message = $exception instanceof RuntimeException
            || $exception instanceof InvalidArgumentException
            ? $exception->getMessage()
            : $fallbackMessage;

        return $this->redirectWithMessage(
            $redirectPath,
            $message,
            'error'
        );
    }
}
