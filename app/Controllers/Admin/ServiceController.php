<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AdminServiceRepository;
use InvalidArgumentException;
use Throwable;

final class ServiceController
{
    private AdminServiceRepository $services;

    public function __construct(
        ?AdminServiceRepository $services = null
    ) {
        $this->services = $services ?? new AdminServiceRepository();
    }

    /**
     * Display the service management workspace.
     */
    public function index(Request $request): Response
    {
        $selectedId = (int) $request->query('id', 0);

        $services = $this->services->getServices();
        $destinations = $this->services->getDestinations();

        $selectedService = null;
        $prices = [];
        $serviceDestinations = [];
        $itineraryDays = [];

        if ($selectedId > 0) {
            $selectedService = $this->services->findService($selectedId);

            if ($selectedService !== null) {
                $prices = $this->services->getPrices($selectedId);

                $serviceDestinations =
                    $this->services->getServiceDestinations($selectedId);

                $itineraryDays =
                    $this->services->getItineraryDays($selectedId);
            }
        }

        $csrfToken = Csrf::token();

        $message = $_SESSION['admin_service_message'] ?? null;
        $messageType = $_SESSION['admin_service_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_service_message'],
            $_SESSION['admin_service_message_type']
        );

        $escape = static function ($value): string {
            return htmlspecialchars(
                (string) ($value ?? ''),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        };

        ob_start();

        require BASE_PATH . '/resources/views/admin/services/index.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load service management.',
                500
            );
        }

        return Response::html($html);
    }

    /**
     * Create a new service managed by the administrator.
     */
    public function store(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html('Invalid security token.', 403);
        }

        try {
            $data = $this->serviceData($request);

            $serviceId = $this->services->createService($data);

            $_SESSION['admin_service_message'] =
                'The service has been created successfully. You can now add its pricing and itinerary.';

            $_SESSION['admin_service_message_type'] = 'success';

            return Response::redirect(
                '/admin/services?id=' . (int) $serviceId
            );
        } catch (InvalidArgumentException $exception) {
            $this->setErrorMessage($exception->getMessage());
        } catch (Throwable $exception) {
            error_log(
                'Admin service creation failed: ' .
                $exception->getMessage()
            );

            $this->setErrorMessage(
                'Unable to create the service. Please try again.'
            );
        }

        return Response::redirect('/admin/services');
    }

    /**
     * Update an existing service.
     */
    public function update(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html('Invalid security token.', 403);
        }

        $serviceId = (int) $request->input('service_id', 0);

        if ($serviceId < 1) {
            return Response::html('Invalid service.', 400);
        }

        try {
            $data = $this->serviceData($request);

            $this->services->updateService($serviceId, $data);

            $_SESSION['admin_service_message'] =
                'The service details, destinations and itinerary have been updated.';

            $_SESSION['admin_service_message_type'] = 'success';
        } catch (InvalidArgumentException $exception) {
            $this->setErrorMessage($exception->getMessage());
        } catch (Throwable $exception) {
            error_log(
                'Admin service update failed: ' .
                $exception->getMessage()
            );

            $this->setErrorMessage(
                'Unable to update this service. Please try again.'
            );
        }

        return Response::redirect(
            '/admin/services?id=' . $serviceId
        );
    }

    /**
     * Add a price to an existing service.
     */
    public function addPrice(Request $request): Response
    {
        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html('Invalid security token.', 403);
        }

        $serviceId = (int) $request->input('service_id', 0);

        if ($serviceId < 1) {
            return Response::html('Invalid service.', 400);
        }

        try {
            $data = [
                'amount' => $request->input('amount'),
                'currency' => $request->input('currency', 'ETB'),
                'pricing_unit' => $request->input('pricing_unit'),
                'minimum_quantity' => $request->input(
                    'minimum_quantity',
                    1
                ),
                'maximum_quantity' => $request->input(
                    'maximum_quantity'
                ),
                'valid_from' => $request->input('valid_from'),
                'valid_until' => $request->input('valid_until'),
            ];

            $this->services->addPrice($serviceId, $data);

            $_SESSION['admin_service_message'] =
                'The new price has been added successfully.';

            $_SESSION['admin_service_message_type'] = 'success';
        } catch (InvalidArgumentException $exception) {
            $this->setErrorMessage($exception->getMessage());
        } catch (Throwable $exception) {
            error_log(
                'Admin service price creation failed: ' .
                $exception->getMessage()
            );

            $this->setErrorMessage(
                'Unable to add this price. Please try again.'
            );
        }

        return Response::redirect(
            '/admin/services?id=' . $serviceId
        );
    }

    /**
     * Collect and normalize service form fields.
     */
    private function serviceData(Request $request): array
    {
        $name = $request->input('service_name');
        $type = $request->input('service_type');
        $description = $request->input('description');
        $inclusions = $request->input('inclusions', '');
        $exclusions = $request->input('exclusions', '');
        $destinationId = $request->input('destination_id');

        if (
            !is_string($name) ||
            !is_string($type) ||
            !is_string($description) ||
            !is_string($inclusions) ||
            !is_string($exclusions)
        ) {
            throw new InvalidArgumentException(
                'Please provide valid service information.'
            );
        }

        $data = [
            'destination_id' => $destinationId,
            'service_name' => trim($name),
            'service_type' => trim($type),
            'description' => trim($description),
            'inclusions' => trim($inclusions),
            'exclusions' => trim($exclusions),
        ];

        /*
         * Multiple destinations.
         *
         * The hidden destination_ids_present field tells us that
         * the destination selector was submitted, even when the
         * administrator deliberately selected nothing.
         *
         * An empty selection is passed to the repository as [].
         * The repository retains the primary destination.
         *
         * If neither field is submitted, existing associations
         * are preserved during an update.
         */
        $destinationIdsPresent =
            $request->input('destination_ids_present');

        $destinationIds = $request->input('destination_ids');

        if ($destinationIdsPresent !== null) {
            if ($destinationIds === null) {
                $destinationIds = [];
            }

            if (!is_array($destinationIds)) {
                throw new InvalidArgumentException(
                    'Please provide valid additional destinations.'
                );
            }

            $data['destination_ids'] = $destinationIds;
        } elseif ($destinationIds !== null) {
            if (!is_array($destinationIds)) {
                throw new InvalidArgumentException(
                    'Please provide valid additional destinations.'
                );
            }

            $data['destination_ids'] = $destinationIds;
        }

        /*
         * Day-by-day itinerary.
         *
         * An absent field preserves an existing itinerary.
         * An explicitly submitted empty array clears it.
         */
        $itineraryDays = $request->input('itinerary_days');

        if ($itineraryDays !== null) {
            if (!is_array($itineraryDays)) {
                throw new InvalidArgumentException(
                    'Please provide valid itinerary information.'
                );
            }

            $data['itinerary_days'] = $itineraryDays;
        }

        return $data;
    }

    /**
     * Store a safe error message for the next page request.
     */
    private function setErrorMessage(string $message): void
    {
        $_SESSION['admin_service_message'] = $message;
        $_SESSION['admin_service_message_type'] = 'error';
    }
}
