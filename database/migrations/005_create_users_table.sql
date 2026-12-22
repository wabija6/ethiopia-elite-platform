
-- =========================================================
-- ETHIOPIA ÉLITE
-- STEP 5: USER AND AUTHENTICATION DATABASE FOUNDATION
-- Migration: 005_create_users_table
-- =========================================================

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    name VARCHAR(180) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,

    role ENUM(
        'admin',
        'customer',
        'partner'
    ) NOT NULL DEFAULT 'customer',

    status ENUM(
        'active',
        'pending',
        'suspended'
    ) NOT NULL DEFAULT 'active',

    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    last_login_at TIMESTAMP NULL DEFAULT NULL,
    password_changed_at TIMESTAMP NULL DEFAULT NULL,

    failed_login_attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_users_email (email),

    KEY idx_users_role (role),
    KEY idx_users_status (status),
    KEY idx_users_created_at (created_at),

    KEY idx_users_role_status (role, status)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- END OF MIGRATION
-- =========================================================
