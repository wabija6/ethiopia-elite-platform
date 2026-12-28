-- =========================================================
-- ETHIOPIA ÉLITE
-- Migration 012: Tour and Package Management
--
-- IMPORTANT:
-- The legacy partner_service_* table names are retained
-- temporarily to protect existing application references.
-- They will be renamed only in a separately planned migration.
-- =========================================================


-- 1. Destinations included in a tour or package.

CREATE TABLE IF NOT EXISTS partner_service_destinations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    service_id BIGINT UNSIGNED NOT NULL,
    destination_id BIGINT UNSIGNED NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_service_destination (
        service_id,
        destination_id
    ),

    KEY idx_service_destinations_service (
        service_id,
        sort_order
    ),

    KEY idx_service_destinations_destination (
        destination_id
    ),

    CONSTRAINT fk_psd_service
        FOREIGN KEY (service_id)
        REFERENCES partner_services (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_psd_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 2. Day-by-day tour itinerary.

CREATE TABLE IF NOT EXISTS partner_service_itinerary_days (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    service_id BIGINT UNSIGNED NOT NULL,

    day_number INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT DEFAULT NULL,
    location VARCHAR(180) DEFAULT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_service_itinerary_day (
        service_id,
        day_number
    ),

    KEY idx_service_itinerary_order (
        service_id,
        sort_order
    ),

    CONSTRAINT fk_psid_service
        FOREIGN KEY (service_id)
        REFERENCES partner_services (id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 3. Customer booking enquiries.
-- Guests can enquire without creating an account.
-- Phone and preferred dates are nullable.

CREATE TABLE IF NOT EXISTS partner_service_booking_enquiries (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    service_id BIGINT UNSIGNED NOT NULL,
    customer_user_id BIGINT UNSIGNED DEFAULT NULL,

    full_name VARCHAR(180) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(40) DEFAULT NULL,

    preferred_start_date DATE DEFAULT NULL,
    preferred_end_date DATE DEFAULT NULL,

    traveller_count SMALLINT UNSIGNED NOT NULL DEFAULT 1,

    message TEXT DEFAULT NULL,

    status ENUM(
        'new',
        'contacted',
        'confirmed',
        'declined',
        'cancelled'
    ) NOT NULL DEFAULT 'new',

    -- Legacy column retained to protect existing data.
    partner_response TEXT DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_service_enquiries_service (
        service_id,
        status,
        created_at
    ),

    KEY idx_service_enquiries_customer (
        customer_user_id
    ),

    KEY idx_service_enquiries_dates (
        preferred_start_date,
        preferred_end_date
    ),

    CONSTRAINT fk_psbe_service
        FOREIGN KEY (service_id)
        REFERENCES partner_services (id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;