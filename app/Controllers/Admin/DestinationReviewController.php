<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationReviewRepository;
use App\Services\Authentication\AuthService;

final class DestinationReviewController
{
    private DestinationReviewRepository $reviews;

    private AuthService $auth;

    public function __construct(
        ?DestinationReviewRepository $reviews = null,
        ?AuthService $auth = null
    ) {
        $this->reviews = $reviews ?? new DestinationReviewRepository();
        $this->auth = $auth ?? new AuthService();
    }

    /**
     * Ensure that the current user is an administrator.
     */
    private function requireAdmin(): ?array
    {
        $user = $this->auth->user();

        if (
            $user === null ||
            ($user['role'] ?? '') !== 'admin'
        ) {
            Response::redirect('/admin/login');

            return null;
        }

        return $user;
    }

    /**
     * Display the destination review management dashboard.
     */
    public function index(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $status = trim((string) $request->query('status', ''));

        if (!in_array(
            $status,
            ['', 'pending', 'approved', 'rejected'],
            true
        )) {
            $status = '';
        }

        $search = trim((string) $request->query('search', ''));

        $page = filter_var(
            $request->query('page', 1),
            FILTER_VALIDATE_INT
        );

        $page = max(1, (int) ($page ?: 1));

        $perPage = 20;
        $totalReviews = $this->reviews->countAdminReviews(
            $status,
            $search
        );

        $totalPages = max(
            1,
            (int) ceil($totalReviews / $perPage)
        );

        $page = min($page, $totalPages);

        $offset = ($page - 1) * $perPage;

        $reviews = $this->reviews->getAdminReviews(
            $status,
            $search,
            $perPage,
            $offset
        );

        $pendingCount = $this->reviews->countAdminReviews('pending');
        $approvedCount = $this->reviews->countAdminReviews('approved');
        $rejectedCount = $this->reviews->countAdminReviews('rejected');

        $adminReviewMessage = $_SESSION['admin_review_message'] ?? null;
        $adminReviewMessageType = $_SESSION['admin_review_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_review_message'],
            $_SESSION['admin_review_message_type']
        );

        ob_start();

        require BASE_PATH . '/resources/views/admin/destination-reviews/index.php';

        $html = ob_get_clean();

        return Response::html($html ?: '');
    }

    /**
     * Display an individual destination review.
     */
    public function show(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $reviewId = filter_var(
            $request->query('id'),
            FILTER_VALIDATE_INT
        );

        if (!$reviewId || $reviewId <= 0) {
            $_SESSION['admin_review_message'] =
                'The requested review ID is invalid.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect('/admin/destination-reviews');
        }

        $review = $this->reviews->findAdminReviewById((int) $reviewId);

        if ($review === null) {
            $_SESSION['admin_review_message'] =
                'The requested destination review could not be found.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect('/admin/destination-reviews');
        }

        $csrfToken = Csrf::token();

        $adminReviewMessage = $_SESSION['admin_review_message'] ?? null;
        $adminReviewMessageType = $_SESSION['admin_review_message_type'] ?? 'success';

        unset(
            $_SESSION['admin_review_message'],
            $_SESSION['admin_review_message_type']
        );

        ob_start();

        require BASE_PATH . '/resources/views/admin/destination-reviews/show.php';

        $html = ob_get_clean();

        return Response::html($html ?: '');
    }

    /**
     * Approve or reject a destination review.
     */
    public function moderate(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $redirectUrl = '/admin/destination-reviews';

        $reviewId = filter_var(
            $request->input('review_id'),
            FILTER_VALIDATE_INT
        );

        $status = trim((string) $request->input('status', ''));

        $notes = trim((string) $request->input('moderation_notes', ''));

        if (!$reviewId || $reviewId <= 0) {
            $_SESSION['admin_review_message'] =
                'Invalid destination review ID.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect($redirectUrl);
        }

        $redirectUrl = '/admin/destination-reviews/show?id=' . (int) $reviewId;

        if (!Csrf::verify($request->input('csrf_token'))) {
            $_SESSION['admin_review_message'] =
                'Your security token has expired. Please try again.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect($redirectUrl);
        }

        if (!in_array($status, ['approved', 'rejected'], true)) {
            $_SESSION['admin_review_message'] =
                'Please select a valid moderation decision.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect($redirectUrl);
        }

        if (mb_strlen($notes) > 5000) {
            $_SESSION['admin_review_message'] =
                'Moderation notes cannot exceed 5,000 characters.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect($redirectUrl);
        }

        $review = $this->reviews->findAdminReviewById((int) $reviewId);

        if ($review === null) {
            $_SESSION['admin_review_message'] =
                'The destination review could not be found.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect($redirectUrl);
        }

        $adminId = (int) ($admin['id'] ?? 0);

        if ($adminId <= 0) {
            $_SESSION['admin_review_message'] =
                'Unable to identify the administrator account.';

            $_SESSION['admin_review_message_type'] = 'error';

            return Response::redirect($redirectUrl);
        }

        try {
            $saved = $this->reviews->moderateReview(
                (int) $reviewId,
                $adminId,
                $status,
                $notes
            );

            if (!$saved) {
                $_SESSION['admin_review_message'] =
                    'The review moderation decision could not be saved.';

                $_SESSION['admin_review_message_type'] = 'error';

                return Response::redirect($redirectUrl);
            }

            Csrf::regenerate();

            $_SESSION['admin_review_message'] =
                $status === 'approved'
                    ? 'Destination review approved successfully.'
                    : 'Destination review rejected successfully.';

            $_SESSION['admin_review_message_type'] = 'success';

        } catch (\Throwable $exception) {
            error_log(
                'Destination review moderation error: ' .
                $exception->getMessage()
            );

            $_SESSION['admin_review_message'] =
                'An unexpected error occurred while moderating the review.';

            $_SESSION['admin_review_message_type'] = 'error';
        }

        return Response::redirect($redirectUrl);
    }
}
