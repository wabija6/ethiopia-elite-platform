CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    email VARCHAR(255) NOT NULL,

    status ENUM(
        'subscribed',
        'unsubscribed'
    ) NOT NULL DEFAULT 'subscribed',

    subscribed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    unsubscribed_at TIMESTAMP NULL DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_newsletter_subscribers_email (email),

    INDEX idx_newsletter_subscribers_status (status),

    INDEX idx_newsletter_subscribers_subscribed_at (subscribed_at)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;