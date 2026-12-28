<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationRepository;
use App\Repositories\DestinationReviewRepository;
use App\Services\Authentication\AuthService;
use Throwable;

final class DestinationReviewController
{
    private AuthService $auth;
    private DestinationRepository $destinations;
    private DestinationReviewRepository $reviews;

    public function __construct(
        ?AuthService $auth = null,
        ?DestinationRepository $destinations = null,
        ?DestinationReviewRepository $reviews = null
    ) {
        $this->auth = $auth ?? new AuthService();

        $this->destinations =
            $destinations ?? new DestinationRepository();

        $this->reviews =
            $reviews ?? new DestinationReviewRepository();
    }

    /**
     * Store a customer review for a published destination.
     */
    public function store(Request $request): Response
    {
        $slug = $request->input('destination_slug', '');

        if (
            !is_string($slug) ||
            $slug === '' ||
            strlen($slug) > 150 ||
            !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)
        ) {
            return Response::html(
                'Invalid destination.',
                400
            );
        }

        $redirectUrl = '/discover/' . $slug . '#reviews';

        $user = $this->auth->user();

        if ($user === null) {
            $_SESSION['review_error'] =
                'Please sign in to submit a review.';

            return Response::redirect(
                '/login?redirect=' .
                rawurlencode($redirectUrl)
            );
        }

        if (($user['role'] ?? '') !== 'customer') {
            $_SESSION['review_error'] =
                'Only customer accounts can submit destination reviews.';

            return Response::redirect($redirectUrl);
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            return Response::html(
                'Your session has expired. Please reload the destination page.',
                403
            );
        }

        $destination = $this->destinations->findBySlug($slug);

        if ($destination === null) {
            return Response::html(
                'Destination not found.',
                404
            );
        }

        $ratingInput = $request->input('rating');
        $titleInput = $request->input('title');
        $reviewInput = $request->input('review');

        if (
            !is_scalar($ratingInput) ||
            !is_string($titleInput) ||
            !is_string($reviewInput)
        ) {
            $_SESSION['review_error'] =
                'Please provide a valid rating, title and review.';

            return Response::redirect($redirectUrl);
        }

        $ratingValue = (string) $ratingInput;

        if (!preg_match('/^[1-5]$/', $ratingValue)) {
            $_SESSION['review_error'] =
                'Please select a rating between 1 and 5 stars.';

            return Response::redirect($redirectUrl);
        }

        $title = trim($titleInput);
        $review = trim($reviewInput);

        if (
            $title === '' ||
            mb_strlen($title) > 180
        ) {
            $_SESSION['review_error'] =
                'Your review title must contain between 1 and 180 characters.';

            return Response::redirect($redirectUrl);
        }

        if (
            $review === '' ||
            mb_strlen($review) > 5000
        ) {
            $_SESSION['review_error'] =
                'Your review must contain between 1 and 5,000 characters.';

            return Response::redirect($redirectUrl);
        }

        try {
            $saved = $this->reviews->saveCustomerReview(
                (int) $destination['id'],
                (int) $user['id'],
                (int) $ratingValue,
                $title,
                $review
            );

            if (!$saved) {
                $_SESSION['review_error'] =
                    'We could not save your review. Please try again.';

                return Response::redirect($redirectUrl);
            }

            unset($_SESSION['review_error']);

            $_SESSION['review_success'] =
                'Your review has been submitted and is awaiting approval.';

            Csrf::regenerate();

            return Response::redirect($redirectUrl);

        } catch (Throwable $exception) {
            error_log(
                'Destination review submission failed: ' .
                $exception->getMessage()
            );

            $_SESSION['review_error'] =
                'We could not submit your review. Please try again later.';

            return Response::redirect($redirectUrl);
        }
    }
}
