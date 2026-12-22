
ALTER TABLE newsletter_subscribers
    ADD COLUMN unsubscribe_token CHAR(64) NULL AFTER email,
    ADD UNIQUE KEY uq_newsletter_unsubscribe_token (unsubscribe_token);
