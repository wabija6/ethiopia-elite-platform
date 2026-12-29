<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\EmailLogRepository;
use App\Services\Authentication\AuthService;
use Throwable;

final class EmailMonitorController
{
    private EmailLogRepository $emails;
    private AuthService $auth;

    public function __construct(
        ?EmailLogRepository $emails = null,
        ?AuthService $auth = null
    ) {
        $this->emails = $emails ?? new EmailLogRepository();
        $this->auth = $auth ?? new AuthService();
    }

    public function index(Request $request): Response
    {
        $user = $this->auth->user();

        if ($user === null || ($user['role'] ?? null) !== 'admin') {
            return Response::redirect('/admin/login');
        }

        try {
            $summary = $this->emails->getSummary();
            $emailLogs = $this->emails->getRecent(100);
        } catch (Throwable $exception) {
            error_log(
                'Admin email monitoring error: ' .
                $exception->getMessage()
            );

            return Response::html(
                'Unable to load email delivery records. Please check the email_logs database table.',
                500
            );
        }

        $escape = static function ($value): string {
            return htmlspecialchars(
                (string) ($value ?? ''),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        };

        ob_start();

        require BASE_PATH . '/resources/views/admin/emails/index.php';

        $html = ob_get_clean();

        if ($html === false) {
            return Response::html(
                'Unable to render email monitoring.',
                500
            );
        }

        return Response::html($html);
    }
}