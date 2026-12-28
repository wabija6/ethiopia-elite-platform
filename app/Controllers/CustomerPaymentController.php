<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CustomerPaymentRepository;
use App\Services\Authentication\AuthService;
use App\Services\PaymentReceiptStorage;
use RuntimeException;
use Throwable;

final class CustomerPaymentController
{
    private CustomerPaymentRepository $payments;
    private PaymentReceiptStorage $receiptStorage;
    private AuthService $auth;

    public function __construct(
        ?CustomerPaymentRepository $payments = null,
        ?PaymentReceiptStorage $receiptStorage = null,
        ?AuthService $auth = null
    ) {
        $this->payments = $payments
            ?? new CustomerPaymentRepository();

        $this->receiptStorage = $receiptStorage
            ?? new PaymentReceiptStorage();

        $this->auth = $auth ?? new AuthService();
    }

    /**
     * Submit a customer payment and its receipt.
     */
    public function submit(Request $request): Response
    {
        $customer = $this->auth->user();

        if (!$customer) {
            return Response::redirect('/login');
        }

        if (($customer['role'] ?? '') !== 'customer') {
            return Response::redirect(
                ($customer['role'] ?? '') === 'admin'
                    ? '/admin'
                    : '/login'
            );
        }

        $customerUserId = (int) ($customer['id'] ?? 0);
        $enquiryId = (int) $request->input('enquiry_id', 0);

        if ($customerUserId < 1 || $enquiryId < 1) {
            $_SESSION['customer_booking_error'] =
                'Invalid booking information.';

            return Response::redirect('/account/bookings');
        }

        $redirectPath = '/account/bookings';

        $receiptPath = null;

        try {
            if (!Csrf::verify($request->input('csrf_token'))) {
                throw new RuntimeException(
                    'Your session has expired. Please refresh the page and try again.'
                );
            }

            $paymentMethod = trim(
                (string) $request->input('payment_method', '')
            );

            $transactionReference = trim(
                (string) $request->input(
                    'transaction_reference',
                    ''
                )
            );

            /*
             * Save the uploaded receipt privately.
             */
            $receiptPath = $this->receiptStorage->store(
                $request->file('receipt')
            );

            /*
             * The repository retrieves the amount and currency
             * from the customer's active quotation.
             */
            $paymentId = $this->payments->createPayment(
                $customerUserId,
                $enquiryId,
                $paymentMethod,
                $transactionReference,
                $receiptPath
            );

            $_SESSION['customer_booking_success'] =
                'Your payment has been submitted successfully. '
                . 'It is now awaiting administrator verification.';

            $_SESSION['customer_booking_payment_id'] = $paymentId;

            return Response::redirect($redirectPath);

        } catch (Throwable $exception) {
            /*
             * Remove the private receipt if payment creation fails.
             */
            if ($receiptPath !== null) {
                $this->receiptStorage->delete($receiptPath);
            }

            error_log(
                'Customer payment submission failed: '
                . $exception->getMessage()
            );

            $_SESSION['customer_booking_error'] =
                $exception instanceof RuntimeException
                    ? $exception->getMessage()
                    : 'Unable to submit your payment. Please try again.';

            return Response::redirect($redirectPath);
        }
    }
}
