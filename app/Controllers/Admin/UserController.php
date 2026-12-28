<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AdminUserRepository;
use App\Services\Authentication\AuthService;
use Throwable;

final class UserController
{
    private AdminUserRepository $users;
    private AuthService $auth;

    public function __construct(
        ?AdminUserRepository $users = null,
        ?AuthService $auth = null
    ) {
        $this->users = $users ?? new AdminUserRepository();
        $this->auth = $auth ?? new AuthService();
    }

    /**
     * Display customer account management.
     */
    public function index(Request $request): Response
    {
        $administrator = $this->requireAdministrator();

        if ($administrator instanceof Response) {
            return $administrator;
        }

        try {
            $search = trim((string) $request->query('search', ''));
            $status = trim((string) $request->query('status', ''));

            $isEmbedded = (string) $request->query('embedded', '') === '1';

            $counts = $this->users->getAdminCounts();

            $accounts = $this->users->searchUsers(
                $search,
                '',
                $status,
                100
            );

            $csrfToken = Csrf::token();
            $pageTitle = 'Customer Management';
            $pageStylesheet = '/assets/css/admin-users.css';

            $successMessage = $_SESSION['admin_user_success'] ?? null;
            $errorMessage = $_SESSION['admin_user_error'] ?? null;

            unset(
                $_SESSION['admin_user_success'],
                $_SESSION['admin_user_error']
            );

            ob_start();

            require BASE_PATH . '/resources/views/admin/users/index.php';

            $html = ob_get_clean();

            if ($html === false) {
                return Response::html(
                    'Unable to render customer management.',
                    500
                );
            }

            return Response::html($html);
        } catch (Throwable $exception) {
            error_log(
                'Admin customer index error: ' . $exception->getMessage()
            );

            return Response::html(
                'Unable to load customer management.',
                500
            );
        }
    }

    /**
     * Display an individual customer account.
     */
    public function show(Request $request): Response
    {
        $administrator = $this->requireAdministrator();

        if ($administrator instanceof Response) {
            return $administrator;
        }

        $isEmbedded = (string) $request->query('embedded', '') === '1';

        $indexUrl = '/admin/users' .
            ($isEmbedded ? '?embedded=1' : '');

        try {
            $userId = (int) $request->query('id', 0);

            if ($userId < 1) {
                $_SESSION['admin_user_error'] =
                    'Please select a valid customer account.';

                return Response::redirect($indexUrl);
            }

            $account = $this->users->findUser($userId);

            if ($account === null) {
                $_SESSION['admin_user_error'] =
                    'Customer account not found.';

                return Response::redirect($indexUrl);
            }

            $user = $account;
            $activity = $this->users->getActivity($userId);

            $csrfToken = Csrf::token();
            $pageTitle = 'Customer Account Details';
            $pageStylesheet = '/assets/css/admin-users.css';

            $successMessage = $_SESSION['admin_user_success'] ?? null;
            $errorMessage = $_SESSION['admin_user_error'] ?? null;

            unset(
                $_SESSION['admin_user_success'],
                $_SESSION['admin_user_error']
            );

            ob_start();

            require BASE_PATH . '/resources/views/admin/users/show.php';

            $html = ob_get_clean();

            if ($html === false) {
                return Response::html(
                    'Unable to render customer account details.',
                    500
                );
            }

            return Response::html($html);
        } catch (Throwable $exception) {
            error_log(
                'Admin customer details error: ' . $exception->getMessage()
            );

            return Response::html(
                'Unable to load customer account details.',
                500
            );
        }
    }

    /**
     * Activate or suspend a customer account.
     */
    public function updateStatus(Request $request): Response
    {
        $administrator = $this->requireAdministrator();

        if ($administrator instanceof Response) {
            return $administrator;
        }

        $isEmbedded = (string) $request->input('embedded', '') === '1';

        $userId = (int) $request->input('user_id', 0);

        $indexUrl = '/admin/users' .
            ($isEmbedded ? '?embedded=1' : '');

        $detailsUrl = '/admin/users/show?id=' . $userId .
            ($isEmbedded ? '&embedded=1' : '');

        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Your session has expired. Please reload the page.',
                403
            );
        }

        $newStatus = trim((string) $request->input('status', ''));
        $notes = trim((string) $request->input('notes', ''));

        if (
            $userId < 1 ||
            !in_array($newStatus, ['active', 'suspended'], true)
        ) {
            $_SESSION['admin_user_error'] =
                'Please select a valid customer account status.';

            return Response::redirect($indexUrl);
        }

        if (mb_strlen($notes) > 500) {
            $_SESSION['admin_user_error'] =
                'The administrator note cannot exceed 500 characters.';

            return Response::redirect($detailsUrl);
        }

        try {
            $administratorId = (int) ($administrator['id'] ?? 0);

            if ($administratorId < 1) {
                return Response::redirect('/admin/login');
            }

            $updated = $this->users->changeStatus(
                $userId,
                $administratorId,
                $newStatus,
                $notes
            );

            if (!$updated) {
                $_SESSION['admin_user_error'] =
                    'The customer account status could not be changed. Check the account eligibility and current status.';
            } else {
                $_SESSION['admin_user_success'] =
                    'The customer account status has been updated successfully.';
            }
        } catch (Throwable $exception) {
            error_log(
                'Admin customer status update error: ' .
                $exception->getMessage()
            );

            $_SESSION['admin_user_error'] =
                'Unable to update the customer account status. Please try again.';
        }

        return Response::redirect($detailsUrl);
    }

    /**
     * Ensure that the current account is an active administrator.
     */
    private function requireAdministrator(): array|Response
    {
        $administrator = $this->auth->user();

        if (
            !is_array($administrator) ||
            ($administrator['role'] ?? '') !== 'admin' ||
            ($administrator['status'] ?? '') !== 'active'
        ) {
            return Response::redirect('/admin/login');
        }

        return $administrator;
    }
}
