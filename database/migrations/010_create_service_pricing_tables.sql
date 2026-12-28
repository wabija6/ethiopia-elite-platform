-- =========================================================
-- ETHIOPIA ÉLITE
-- MIGRATION 010: TOUR AND PRICING MANAGEMENT
-- =========================================================
-- Partner-independent structure.
-- Existing table names are retained temporarily to preserve
-- compatibility with the current application repositories.
-- =========================================================

-- ---------------------------------------------------------
-- 1. TOURS AND TRAVEL PRODUCTS
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS partner_services (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    destination_id BIGINT UNSIGNED NOT NULL,

    service_name VARCHAR(200) NOT NULL,

    service_type ENUM(
        'tour',
        'accommodation',
        'experience',
        'package'
    ) NOT NULL,

    description TEXT NOT NULL,
    inclusions TEXT DEFAULT NULL,
    exclusions TEXT DEFAULT NULL,

    status ENUM(
        'draft',
        'submitted',
        'under_review',
        'needs_information',
        'approved',
        'rejected',
        'suspended'
    ) NOT NULL DEFAULT 'draft',

    submitted_at DATETIME DEFAULT NULL,
    reviewed_at DATETIME DEFAULT NULL,
    reviewed_by BIGINT UNSIGNED DEFAULT NULL,

    administrator_notes TEXT DEFAULT NULL,
    rejection_reason TEXT DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_services_destination (destination_id),
    KEY idx_services_type (service_type),
    KEY idx_services_status (status),

    CONSTRAINT fk_services_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_services_reviewer
        FOREIGN KEY (reviewed_by)
        REFERENCES users (id)
        ON DELETE SET NULL

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- 2. TOUR AND SERVICE PRICES
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS partner_service_prices (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    service_id BIGINT UNSIGNED NOT NULL,

    amount DECIMAL(12,2) NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'USD',

    pricing_unit ENUM(
        'per_person',
        'per_night',
        'per_package'
    ) NOT NULL,

    minimum_quantity INT UNSIGNED NOT NULL DEFAULT 1,
    maximum_quantity INT UNSIGNED DEFAULT NULL,

    valid_from DATE DEFAULT NULL,
    valid_until DATE DEFAULT NULL,

    status ENUM(
        'draft',
        'submitted',
        'approved',
        'rejected',
        'inactive'
    ) NOT NULL DEFAULT 'draft',

    reviewed_at DATETIME DEFAULT NULL,
    reviewed_by BIGINT UNSIGNED DEFAULT NULL,

    administrator_notes TEXT DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_service_prices_service (service_id),
    KEY idx_service_prices_status (status),
    KEY idx_service_prices_currency (currency),
    KEY idx_service_prices_validity (valid_from, valid_until),

    CONSTRAINT fk_service_prices_service
        FOREIGN KEY (service_id)
        REFERENCES partner_services (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_service_prices_reviewer
        FOREIGN KEY (reviewed_by)
        REFERENCES users (id)
        ON DELETE SET NULL,

    CONSTRAINT chk_service_price_amount
        CHECK (amount > 0),

    CONSTRAINT chk_service_price_quantity
        CHECK (
            maximum_quantity IS NULL
            OR maximum_quantity >= minimum_quantity
        ),

    CONSTRAINT chk_service_price_dates
        CHECK (
            valid_until IS NULL
            OR valid_from IS NULL
            OR valid_until >= valid_from
        )

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- 3. ADMINISTRATIVE REVIEW HISTORY
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS partner_service_reviews (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    service_id BIGINT UNSIGNED NOT NULL,
    administrator_id BIGINT UNSIGNED NOT NULL,

    action ENUM(
        'submitted',
        'review_started',
        'information_requested',
        'approved',
        'rejected',
        'suspended'
    ) NOT NULL,

    notes TEXT DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_service_reviews_service (service_id),
    KEY idx_service_reviews_administrator (administrator_id),
    KEY idx_service_reviews_created (created_at),

    CONSTRAINT fk_service_reviews_service
        FOREIGN KEY (service_id)
        REFERENCES partner_services (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_service_reviews_administrator
        FOREIGN KEY (administrator_id)
        REFERENCES users (id)
        ON DELETE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- END OF MIGRATION 010
-- =========================================================
