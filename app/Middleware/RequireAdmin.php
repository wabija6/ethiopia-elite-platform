<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Response;
use App\Services\Authentication\AuthService;

final class RequireAdmin
{
    private AuthService $auth;

    public function __construct(?AuthService $auth = null)
    {
        $this->auth = $auth ?? new AuthService();
    }

    /**
     * Check whether the current session belongs to an active administrator.
     *
     * Returns null when access is allowed.
     * Returns a redirect response when access is denied.
     */
    public function check(): ?Response
    {
        if (!$this->auth->isAdmin()) {
            return Response::redirect('/admin/login');
        }

        return null;
    }
}
