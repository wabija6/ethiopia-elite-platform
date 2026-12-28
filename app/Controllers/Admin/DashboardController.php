<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationRepository;
use App\Services\Authentication\AuthService;

final class DashboardController
{
    private AuthService $auth;

    private DestinationRepository $destinations;

    public function __construct(
        ?AuthService $auth = null,
        ?DestinationRepository $destinations = null
    ) {
        $this->auth = $auth ?? new AuthService();
        $this->destinations = $destinations ?? new DestinationRepository();
    }

    public function index(Request $request): Response
    {
        $user = $this->auth->user();

        if ($user === null || ($user['role'] ?? null) !== 'admin') {
            return Response::redirect('/admin/login');
        }

        $admin = $user;

        // Destination management statistics.
        $counts = $this->destinations->getAdminCounts();

        ob_start();

        require BASE_PATH . '/resources/views/admin/dashboard.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to load the administrator dashboard.',
                500
            );
        }

        return Response::html($html);
    }
}
