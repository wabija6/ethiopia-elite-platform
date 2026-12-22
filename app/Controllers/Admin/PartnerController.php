<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\PartnerRepository;
use App\Services\Authentication\AuthService;

final class PartnerController
{
    private PartnerRepository $partners;
    private AuthService $auth;

    public function __construct(
        ?PartnerRepository $partners = null,
        ?AuthService $auth = null
    ) {
        $this->partners = $partners ?? new PartnerRepository();
        $this->auth = $auth ?? new AuthService();
    }

    private function requireAdmin(): ?array
    {
        $user = $this->auth->user();

        if (
            $user === null ||
            ($user['role'] ?? '') !== 'admin'
        ) {
            return null;
        }

        return $user;
    }

    /**
     * Display partner application management.
     */
    public function index(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $counts = $this->partners->getAdminCounts();
        $applications = $this->partners->getRecentApplications(50);

        ob_start();

        require BASE_PATH . '/resources/views/admin/partners/index.php';

        $html = ob_get_clean();

        return $html === false
            ? Response::html('Unable to load partner applications.', 500)
            : Response::html($html);
    }

    /**
     * Display one partner application.
     */
    public function show(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $id = filter_var(
            $request->query('id'),
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id <= 0) {
            return Response::redirect('/admin/partners');
        }

        $application = $this->partners->findApplicationById($id);

        if ($application === null) {
            $_SESSION['admin_partner_message'] =
                'Partner application not found.';

            $_SESSION['admin_partner_message_type'] = 'error';

            return Response::redirect('/admin/partners');
        }

        $documents = $this->partners->getApplicationDocuments($id);
        $reviews = $this->partners->getApplicationReviews($id);
        $csrfToken = Csrf::token();

        ob_start();

        require BASE_PATH . '/resources/views/admin/partners/show.php';

        $html = ob_get_clean();

        return $html === false
            ? Response::html('Unable to load partner application.', 500)
            : Response::html($html);
    }

    /**
     * Securely display a partner verification document.
     */
    public function viewDocument(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $applicationId = filter_var(
            $request->query('application_id'),
            FILTER_VALIDATE_INT
        );

        $documentId = filter_var(
            $request->query('document_id'),
            FILTER_VALIDATE_INT
        );

        if (
            $applicationId === false ||
            $documentId === false ||
            $applicationId <= 0 ||
            $documentId <= 0
        ) {
            return Response::html('Document not found.', 404);
        }

        $document = $this->partners->findApplicationDocument(
            $documentId,
            $applicationId
        );

        if ($document === null) {
            return Response::html('Document not found.', 404);
        }

        $relativePath = (string) ($document['storage_path'] ?? '');

        if (
            $relativePath === '' ||
            str_contains($relativePath, "\0") ||
            str_starts_with($relativePath, '/') ||
            preg_match('/^[a-zA-Z]:/', $relativePath) ||
            preg_match('~(^|[\\\\/])\.\.([\\\\/]|$)~', $relativePath)
        ) {
            return Response::html('Invalid document path.', 403);
        }

        $privateDirectory = realpath(
            BASE_PATH . '/storage/app/private/documents/partners'
        );

        if ($privateDirectory === false) {
            return Response::html(
                'Private document storage is unavailable.',
                404
            );
        }

        $relativePath = str_replace(
            ['/', '\\'],
            DIRECTORY_SEPARATOR,
            $relativePath
        );

        $candidatePath = $privateDirectory
            . DIRECTORY_SEPARATOR
            . $relativePath;

        $realFilePath = realpath($candidatePath);

        if (
            $realFilePath === false ||
            !is_file($realFilePath) ||
            !is_readable($realFilePath)
        ) {
            return Response::html('Document not found.', 404);
        }

        $rootPrefix = rtrim(
            $privateDirectory,
            DIRECTORY_SEPARATOR
        ) . DIRECTORY_SEPARATOR;

        if (stripos($realFilePath, $rootPrefix) !== 0) {
            return Response::html('Access denied.', 403);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($realFilePath);

        $allowedMimeTypes = [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (
            $detectedMime === false ||
            !in_array($detectedMime, $allowedMimeTypes, true)
        ) {
            return Response::html(
                'This document format cannot be displayed securely.',
                415
            );
        }

        $filename = (string) (
            $document['original_filename'] ?? 'verification-document'
        );

        return Response::file(
            $realFilePath,
            $detectedMime,
            $filename
        );
    }

    /**
     * Verify or reject a partner document.
     */
    public function reviewDocument(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Security validation failed. Please return and try again.',
                419
            );
        }

        $applicationId = filter_var(
            $request->input('application_id'),
            FILTER_VALIDATE_INT
        );

        $documentId = filter_var(
            $request->input('document_id'),
            FILTER_VALIDATE_INT
        );

        $status = (string) $request->input('status', '');
        $notes = trim((string) $request->input('administrator_notes', ''));

        if (
            $applicationId === false ||
            $documentId === false ||
            $applicationId <= 0 ||
            $documentId <= 0 ||
            !in_array($status, ['verified', 'rejected'], true) ||
            strlen($notes) > 5000
        ) {
            return Response::html('Invalid document review information.', 422);
        }

        if (
            !isset($admin['id']) ||
            !is_numeric($admin['id']) ||
            (int) $admin['id'] <= 0
        ) {
            return Response::html('Administrator account is invalid.', 403);
        }

        $application = $this->partners->findApplicationById($applicationId);

        if ($application === null) {
            return Response::html('Application not found.', 404);
        }

        $document = $this->partners->findApplicationDocument(
            $documentId,
            $applicationId
        );

        if ($document === null) {
            return Response::html('Document not found.', 404);
        }

        $success = $this->partners->reviewDocument(
            $documentId,
            $applicationId,
            (int) $admin['id'],
            $status,
            $notes
        );

        if (!$success) {
            return Response::html(
                'The document review could not be completed.',
                500
            );
        }

        $_SESSION['admin_partner_message'] = $status === 'verified'
            ? 'Document successfully verified.'
            : 'Document rejected successfully.';

        $_SESSION['admin_partner_message_type'] = 'success';

        Csrf::regenerate();

        return Response::redirect(
            '/admin/partners/show?id=' . $applicationId
        );
    }
}
