CREATE TABLE service_departures (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    service_id BIGINT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE DEFAULT NULL,
    total_capacity INT UNSIGNED NOT NULL,
    status ENUM('scheduled', 'closed', 'cancelled')
        NOT NULL DEFAULT 'scheduled',
    administrator_notes TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_departures_service (service_id),
    KEY idx_departures_date (start_date),
    KEY idx_departures_status (status),

    CONSTRAINT fk_service_departures_service
        FOREIGN KEY (service_id)
        REFERENCES services (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE booking_reservations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    enquiry_id BIGINT UNSIGNED NOT NULL,
    departure_id BIGINT UNSIGNED NOT NULL,
    traveller_count INT UNSIGNED NOT NULL,
    status ENUM('held', 'confirmed', 'released', 'expired')
        NOT NULL DEFAULT 'held',
    hold_expires_at DATETIME DEFAULT NULL,
    confirmed_at DATETIME DEFAULT NULL,
    released_at DATETIME DEFAULT NULL,
    administrator_notes TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_booking_reservation_enquiry (enquiry_id),
    KEY idx_reservations_departure_status (
        departure_id,
        status,
        hold_expires_at
    ),

    CONSTRAINT fk_booking_reservations_enquiry
        FOREIGN KEY (enquiry_id)
        REFERENCES booking_enquiries (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_booking_reservations_departure
        FOREIGN KEY (departure_id)
        REFERENCES service_departures (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;