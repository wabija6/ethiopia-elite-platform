<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AdminTourRepository;
use App\Services\Authentication\AuthService;
use InvalidArgumentException;
use Throwable;

final class TourController
{
    private AdminTourRepository $tours;
    private AuthService $auth;

    public function __construct(
        ?AdminTourRepository $tours = null,
        ?AuthService $auth = null
    ) {
        $this->tours = $tours ?? new AdminTourRepository();
        $this->auth = $auth ?? new AuthService();
    }

    public function index(Request $request): Response
    {
        $filter = $request->query('status', 'all');

        if (!is_string($filter)) {
            $filter = 'all';
        }

        $summary = $this->tours->getSummary();
        $services = $this->tours->getServices($filter);
        $selectedService = null;

        $selectedId = (int) $request->query('id', 0);

        if ($selectedId > 0) {
            $selectedService = $this->tours->findService($selectedId);
        }

        $admin = $this->auth->user() ?? [];
        $csrfToken = Csrf::token();

        $message = $_SESSION['admin_tour_message'] ?? null;
        $messageType = $_SESSION['admin_tour_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_tour_message'],
            $_SESSION['admin_tour_message_type']
        );

        $escape = static function ($value): string {
            return htmlspecialchars(
                (string) ($value ?? ''),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        };

        ob_start();

        require BASE_PATH . '/resources/views/admin/tours/index.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load tour moderation.',
                500
            );
        }

        return Response::html($html);
    }

    /**
     * Compatibility method used by the existing moderation route.
     */
    public function moderate(Request $request): Response
    {
        return $this->moderateService($request);
    }

    public function moderateService(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html('Invalid security token.', 403);
        }

        $admin = $this->auth->user();
        $administratorId = (int) ($admin['id'] ?? 0);

        $serviceId = (int) $request->input('service_id', 0);
        $status = $request->input('status', '');
        $notes = $request->input('administrator_notes', '');

        if (!is_string($status) || !is_string($notes)) {
            return Response::html('Invalid review request.', 400);
        }

        try {
            $this->tours->reviewService(
                $serviceId,
                $administratorId,
                $status,
                $notes
            );

            $_SESSION['admin_tour_message'] =
                'The tour or package review decision has been saved.';

            $_SESSION['admin_tour_message_type'] = 'success';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_tour_message'] = $exception->getMessage();
            $_SESSION['admin_tour_message_type'] = 'error';
        } catch (Throwable $exception) {
            error_log(
                'Admin tour moderation failed: ' .
                $exception->getMessage()
            );

            $_SESSION['admin_tour_message'] =
                'Unable to save the review decision. Please try again.';

            $_SESSION['admin_tour_message_type'] = 'error';
        }

        return Response::redirect(
            '/admin/tours?id=' . $serviceId
        );
    }

    public function moderatePrice(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html('Invalid security token.', 403);
        }

        $admin = $this->auth->user();
        $administratorId = (int) ($admin['id'] ?? 0);

        $priceId = (int) $request->input('price_id', 0);
        $serviceId = (int) $request->input('service_id', 0);
        $status = $request->input('status', '');
        $notes = $request->input('administrator_notes', '');

        if (!is_string($status) || !is_string($notes)) {
            return Response::html('Invalid price review request.', 400);
        }

        try {
            $this->tours->reviewPrice(
                $priceId,
                $administratorId,
                $status,
                $notes
            );

            $_SESSION['admin_tour_message'] =
                'The submitted price review has been saved.';

            $_SESSION['admin_tour_message_type'] = 'success';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_tour_message'] = $exception->getMessage();
            $_SESSION['admin_tour_message_type'] = 'error';
        } catch (Throwable $exception) {
            error_log(
                'Admin tour price moderation failed: ' .
                $exception->getMessage()
            );

            $_SESSION['admin_tour_message'] =
                'Unable to save the price decision. Please try again.';

            $_SESSION['admin_tour_message_type'] = 'error';
        }

        return Response::redirect(
            '/admin/tours?id=' . $serviceId
        );
    }
}