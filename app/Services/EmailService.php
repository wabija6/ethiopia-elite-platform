<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\EmailLogRepository;
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

final class EmailService
{
    private array $config;

    public function __construct()
    {
        $this->config = require BASE_PATH . '/config/email.php';
    }

    public function send(
        string $recipient,
        string $subject,
        string $htmlBody,
        string $plainTextBody = '',
        string $emailType = 'general'
    ): bool {
        // Record the attempt without allowing logging errors
        // to interrupt email delivery.
        $logId = $this->createDeliveryLog(
            $recipient,
            $subject,
            $emailType
        );

        if (!$this->isConfigured()) {
            $this->markDeliveryFailed(
                $logId,
                'SMTP is not configured or enabled.'
            );

            error_log(
                'ETHIOPIA ÉLITE email: SMTP is not configured or enabled.'
            );

            return false;
        }

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $this->markDeliveryFailed(
                $logId,
                'Invalid recipient email address.'
            );

            error_log(
                'ETHIOPIA ÉLITE email: Invalid recipient address.'
            );

            return false;
        }

        if (trim($subject) === '' || trim($htmlBody) === '') {
            $this->markDeliveryFailed(
                $logId,
                'Email subject and message body are required.'
            );

            error_log(
                'ETHIOPIA ÉLITE email: Subject and message body are required.'
            );

            return false;
        }

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();

            $mail->Host = $this->config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->config['username'];
            $mail->Password = $this->config['password'];

            $mail->Port = $this->config['port'];
            $mail->Timeout = $this->config['timeout'];

            $encryption = strtolower(
                (string) $this->config['encryption']
            );

            if ($encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($encryption === 'none') {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            } else {
                throw new \RuntimeException(
                    'Unsupported SMTP encryption setting.'
                );
            }

            $mail->CharSet = $this->config['charset'];

            $mail->setFrom(
                $this->config['from_address'],
                $this->config['from_name']
            );

            $mail->addAddress($recipient);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;

            $mail->AltBody = $plainTextBody !== ''
                ? $plainTextBody
                : trim(strip_tags($htmlBody));

            $mail->send();

            $this->markDeliverySent($logId);

            return true;

        } catch (MailException $exception) {
            $this->markDeliveryFailed(
                $logId,
                $exception->getMessage()
            );

            error_log(
                'ETHIOPIA ÉLITE email delivery failed: '
                . $exception->getMessage()
            );

            return false;

        } catch (\Throwable $exception) {
            $this->markDeliveryFailed(
                $logId,
                $exception->getMessage()
            );

            error_log(
                'ETHIOPIA ÉLITE email service error: '
                . $exception->getMessage()
            );

            return false;
        }
    }

    /**
     * Create an email log safely.
     */
    private function createDeliveryLog(
        string $recipient,
        string $subject,
        string $emailType
    ): ?int {
        try {
            $repository = new EmailLogRepository();

            return $repository->create(
                mb_substr($recipient, 0, 255),
                mb_substr($subject, 0, 255),
                mb_substr(
                    trim($emailType) !== '' ? $emailType : 'general',
                    0,
                    100
                ),
                'pending',
                'SMTP'
            );

        } catch (\Throwable $exception) {
            error_log(
                'ETHIOPIA ÉLITE email logging failed: '
                . $exception->getMessage()
            );

            return null;
        }
    }

    /**
     * Mark an email as successfully delivered.
     */
    private function markDeliverySent(?int $logId): void
    {
        if ($logId === null) {
            return;
        }

        try {
            (new EmailLogRepository())->markSent($logId);

        } catch (\Throwable $exception) {
            error_log(
                'ETHIOPIA ÉLITE email success logging failed: '
                . $exception->getMessage()
            );
        }
    }

    /**
     * Record an email delivery failure.
     */
    private function markDeliveryFailed(
        ?int $logId,
        string $errorMessage
    ): void {
        if ($logId === null) {
            return;
        }

        try {
            (new EmailLogRepository())->markFailed(
                $logId,
                $errorMessage
            );

        } catch (\Throwable $exception) {
            error_log(
                'ETHIOPIA ÉLITE email failure logging failed: '
                . $exception->getMessage()
            );
        }
    }

    /**
     * Check whether SMTP settings are complete.
     */
    public function isConfigured(): bool
    {
        if (empty($this->config['enabled'])) {
            return false;
        }

        $required = [
            'host',
            'username',
            'password',
            'from_address',
        ];

        foreach ($required as $key) {
            if (
                !isset($this->config[$key]) ||
                trim((string) $this->config[$key]) === ''
            ) {
                return false;
            }
        }

        if (
            !filter_var(
                $this->config['from_address'],
                FILTER_VALIDATE_EMAIL
            )
        ) {
            return false;
        }

        if (
            !in_array(
                strtolower((string) $this->config['encryption']),
                ['tls', 'ssl', 'none'],
                true
            )
        ) {
            return false;
        }

        if (
            $this->config['port'] < 1 ||
            $this->config['port'] > 65535
        ) {
            return false;
        }

        return true;
    }
}
