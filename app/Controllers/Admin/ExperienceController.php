<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\ExperienceRepository;
use App\Services\Authentication\AuthService;
use InvalidArgumentException;
use Throwable;

final class ExperienceController
{
    private ExperienceRepository $experiences;
    private AuthService $auth;

    public function __construct(
        ?ExperienceRepository $experiences = null,
        ?AuthService $auth = null
    ) {
        $this->experiences = $experiences ?? new ExperienceRepository();
        $this->auth = $auth ?? new AuthService();
    }

    private function requireAdmin(): ?Response
    {
        $user = $this->auth->user();

        if (
            $user === null ||
            ($user['role'] ?? '') !== 'admin'
        ) {
            return Response::redirect('/admin/login');
        }

        return null;
    }

    private function render(string $view, array $data = []): Response
    {
        extract($data, EXTR_SKIP);

        ob_start();

        require BASE_PATH . '/resources/views/admin/experiences/' . $view . '.php';

        $html = ob_get_clean();

        if ($html === false) {
            throw new \RuntimeException(
                'Unable to render the experiences management page.'
            );
        }

        return Response::html($html);
    }

    private function setMessage(string $message, string $type = 'success'): void
    {
        $_SESSION['admin_experience_message'] = $message;
        $_SESSION['admin_experience_message_type'] = $type;
    }

    private function redirectWithError(
        string $message,
        array $oldInput = [],
        string $destination = '/admin/experiences'
    ): Response {
        $_SESSION['experience_form_error'] = $message;
        $_SESSION['experience_old_input'] = $oldInput;

        return Response::redirect($destination);
    }

    public function index(Request $request): Response
    {
        $denied = $this->requireAdmin();

        if ($denied !== null) {
            return $denied;
        }

        $search = trim((string) $request->query('search', ''));
        $destinationId = max(
            0,
            (int) $request->query('destination_id', 0)
        );

        $currentPage = max(1, (int) $request->query('page', 1));
        $perPage = 15;
        $totalRecords = $this->experiences->countAdminList(
            $search,
            $destinationId
        );

        $totalPages = max(1, (int) ceil($totalRecords / $perPage));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $experiences = $this->experiences->getAdminList(
            $search,
            $destinationId,
            $perPage,
            ($currentPage - 1) * $perPage
        );

        $counts = $this->experiences->getAdminCounts();
        $destinations = $this->experiences->getDestinationsForSelect();

        $message = $_SESSION['admin_experience_message'] ?? null;
        $messageType = $_SESSION['admin_experience_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_experience_message'],
            $_SESSION['admin_experience_message_type']
        );

        return $this->render('index', [
            'pageTitle' => 'Experiences Management',
            'experiences' => $experiences,
            'counts' => $counts,
            'destinations' => $destinations,
            'search' => $search,
            'selectedDestination' => $destinationId,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalRecords' => $totalRecords,
            'message' => $message,
            'messageType' => $messageType,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function create(Request $request): Response
    {
        $denied = $this->requireAdmin();

        if ($denied !== null) {
            return $denied;
        }

        $oldInput = $_SESSION['experience_old_input'] ?? [];
        $error = $_SESSION['experience_form_error'] ?? null;

        unset(
            $_SESSION['experience_old_input'],
            $_SESSION['experience_form_error']
        );

        return $this->render('create', [
            'pageTitle' => 'Add Experience',
            'destinations' => $this->experiences->getDestinationsForSelect(),
            'experience' => $oldInput,
            'formError' => $error,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function store(Request $request): Response
    {
        $denied = $this->requireAdmin();

        if ($denied !== null) {
            return $denied;
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            return $this->redirectWithError(
                'Your session expired. Please try again.',
                [],
                '/admin/experiences/create'
            );
        }

        $destinationId = (int) $request->input('destination_id', 0);
        $content = trim((string) $request->input('content', ''));
        $sortOrder = max(0, (int) $request->input('sort_order', 0));

        $oldInput = [
            'destination_id' => $destinationId,
            'content' => $content,
            'sort_order' => $sortOrder,
        ];

        try {
            $this->experiences->create(
                $destinationId,
                $content,
                $sortOrder
            );

            $this->setMessage('The experience was added successfully.');

            return Response::redirect('/admin/experiences');
        } catch (InvalidArgumentException $exception) {
            return $this->redirectWithError(
                $exception->getMessage(),
                $oldInput,
                '/admin/experiences/create'
            );
        } catch (Throwable $exception) {
            error_log(
                'Experience creation failed: ' . $exception->getMessage()
            );

            return $this->redirectWithError(
                'The experience could not be saved. Please try again.',
                $oldInput,
                '/admin/experiences/create'
            );
        }
    }

    public function edit(Request $request): Response
    {
        $denied = $this->requireAdmin();

        if ($denied !== null) {
            return $denied;
        }

        $id = (int) $request->query('id', 0);
        $experience = $this->experiences->findById($id);

        if ($experience === null) {
            $this->setMessage('The requested experience was not found.', 'error');

            return Response::redirect('/admin/experiences');
        }

        return $this->render('edit', [
            'pageTitle' => 'Edit Experience',
            'destinations' => $this->experiences->getDestinationsForSelect(),
            'experience' => $experience,
            'formError' => null,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function update(Request $request): Response
    {
        $denied = $this->requireAdmin();

        if ($denied !== null) {
            return $denied;
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            $this->setMessage(
                'Your session expired. Please try again.',
                'error'
            );

            return Response::redirect('/admin/experiences');
        }

        $id = (int) $request->input('id', 0);
        $destinationId = (int) $request->input('destination_id', 0);
        $content = trim((string) $request->input('content', ''));
        $sortOrder = max(0, (int) $request->input('sort_order', 0));

        try {
            $existing = $this->experiences->findById($id);

            if ($existing === null) {
                throw new InvalidArgumentException(
                    'The experience you are trying to edit no longer exists.'
                );
            }

            $this->experiences->update(
                $id,
                $destinationId,
                $content,
                $sortOrder
            );

            $this->setMessage('The experience was updated successfully.');

            return Response::redirect('/admin/experiences');
        } catch (InvalidArgumentException $exception) {
            $_SESSION['experience_form_error'] = $exception->getMessage();
            $_SESSION['experience_old_input'] = [
                'id' => $id,
                'destination_id' => $destinationId,
                'content' => $content,
                'sort_order' => $sortOrder,
            ];

            return Response::redirect(
                '/admin/experiences/edit?id=' . $id
            );
        } catch (Throwable $exception) {
            error_log(
                'Experience update failed: ' . $exception->getMessage()
            );

            $this->setMessage(
                'The experience could not be updated. Please try again.',
                'error'
            );

            return Response::redirect('/admin/experiences');
        }
    }

    public function destroy(Request $request): Response
    {
        $denied = $this->requireAdmin();

        if ($denied !== null) {
            return $denied;
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            $this->setMessage(
                'Your session expired. Please try again.',
                'error'
            );

            return Response::redirect('/admin/experiences');
        }

        $id = (int) $request->input('id', 0);

        try {
            if (!$this->experiences->delete($id)) {
                $this->setMessage(
                    'The experience was not found or was already deleted.',
                    'error'
                );
            } else {
                $this->setMessage('The experience was deleted successfully.');
            }
        } catch (Throwable $exception) {
            error_log(
                'Experience deletion failed: ' . $exception->getMessage()
            );

            $this->setMessage(
                'The experience could not be deleted.',
                'error'
            );
        }

        return Response::redirect('/admin/experiences');
    }
}