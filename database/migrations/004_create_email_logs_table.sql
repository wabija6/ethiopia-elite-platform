
CREATE TABLE IF NOT EXISTS email_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    recipient_email VARCHAR(255) NOT NULL,

    subject VARCHAR(255) NOT NULL,

    email_type VARCHAR(100) NOT NULL,

    status ENUM(
        'pending',
        'sent',
        'failed'
    ) NOT NULL DEFAULT 'pending',

    provider VARCHAR(100) NULL,

    provider_message_id VARCHAR(255) NULL,

    error_message TEXT NULL,

    attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,

    sent_at TIMESTAMP NULL DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_email_logs_recipient (recipient_email),

    INDEX idx_email_logs_type (email_type),

    INDEX idx_email_logs_status (status),

    INDEX idx_email_logs_created_at (created_at),

    INDEX idx_email_logs_sent_at (sent_at)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
