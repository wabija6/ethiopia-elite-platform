-- ETHIOPIA ÉLITE
-- Migration 015: Booking quotations

CREATE TABLE IF NOT EXISTS booking_quotes (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    enquiry_id BIGINT UNSIGNED NOT NULL,

    amount DECIMAL(12,2) NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'ETB',

    quote_message TEXT NULL,
    valid_until DATETIME NULL,

    status ENUM(
        'active',
        'superseded',
        'withdrawn'
    ) NOT NULL DEFAULT 'active',

    created_by BIGINT UNSIGNED NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_booking_quotes_enquiry (
        enquiry_id,
        status,
        created_at
    ),

    CONSTRAINT fk_booking_quotes_enquiry
        FOREIGN KEY (enquiry_id)
        REFERENCES booking_enquiries(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT chk_booking_quotes_amount
        CHECK (amount > 0)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- Link payment records to the quotation being paid.

ALTER TABLE booking_payments
    ADD COLUMN quote_id BIGINT UNSIGNED NULL AFTER enquiry_id,
    ADD KEY idx_booking_payments_quote (quote_id),
    ADD CONSTRAINT fk_booking_payments_quote
        FOREIGN KEY (quote_id)
        REFERENCES booking_quotes(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE;