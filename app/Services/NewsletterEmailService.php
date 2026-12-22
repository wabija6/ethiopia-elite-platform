<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Env;
use RuntimeException;

final class NewsletterEmailService
{
    private EmailService $emailService;

    public function __construct()
    {
        $this->emailService = new EmailService();
    }

    public function sendWelcomeEmail(
        string $email,
        string $unsubscribeToken,
        string $subscriberName = ''
    ): bool {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            error_log(
                'ETHIOPIA ÉLITE newsletter: Invalid recipient email.'
            );

            return false;
        }

        if (!preg_match('/^[a-f0-9]{64}$/', $unsubscribeToken)) {
            error_log(
                'ETHIOPIA ÉLITE newsletter: Invalid unsubscribe token.'
            );

            return false;
        }

        $baseUrl = rtrim(
            (string) Env::get('APP_URL', ''),
            '/'
        );

        if (
            $baseUrl === '' ||
            !filter_var($baseUrl, FILTER_VALIDATE_URL) ||
            !in_array(
                strtolower((string) parse_url($baseUrl, PHP_URL_SCHEME)),
                ['https', 'http'],
                true
            )
        ) {
            error_log(
                'ETHIOPIA ÉLITE newsletter: Invalid application URL.'
            );

            return false;
        }

        $unsubscribeUrl = $baseUrl
            . '/newsletter/unsubscribe?token='
            . rawurlencode($unsubscribeToken);

        $subscriberName = trim($subscriberName);

        try {
            ob_start();

            require BASE_PATH
                . '/resources/views/emails/newsletter-welcome.php';

            $htmlBody = ob_get_clean();

            if ($htmlBody === false || trim($htmlBody) === '') {
                throw new RuntimeException(
                    'Unable to render newsletter welcome email.'
                );
            }

        } catch (\Throwable $exception) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            error_log(
                'ETHIOPIA ÉLITE newsletter template error: '
                . $exception->getMessage()
            );

            return false;
        }

        $plainTextBody = sprintf(
            "Welcome to ETHIOPIA ÉLITE!\n\n"
            . "Thank you for subscribing to our newsletter.\n\n"
            . "Discover. Experience. Explore Ethiopia.\n\n"
            . "Unsubscribe: %s\n",
            $unsubscribeUrl
        );

        return $this->emailService->send(
            $email,
            'Welcome to ETHIOPIA ÉLITE',
            $htmlBody,
            $plainTextBody,
            'newsletter_welcome'
        );
    }
}
