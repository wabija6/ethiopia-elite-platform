
-- =========================================================
-- ETHIOPIA ÉLITE
-- MIGRATION 008: PARTNER MANAGEMENT FOUNDATION
-- =========================================================

-- ---------------------------------------------------------
-- 1. PARTNER BUSINESS PROFILES
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS partner_profiles (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,

    business_name VARCHAR(200) NOT NULL,
    business_type VARCHAR(60) NOT NULL,
    registration_number VARCHAR(120) DEFAULT NULL,

    contact_person VARCHAR(180) NOT NULL,
    contact_email VARCHAR(255) NOT NULL,
    contact_phone VARCHAR(40) NOT NULL,

    country VARCHAR(100) DEFAULT NULL,
    region VARCHAR(120) DEFAULT NULL,
    city VARCHAR(120) DEFAULT NULL,
    address TEXT DEFAULT NULL,

    website VARCHAR(255) DEFAULT NULL,
    business_description TEXT DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_partner_profiles_user (user_id),
    KEY idx_partner_profiles_business_type (business_type),
    KEY idx_partner_profiles_business_name (business_name),

    CONSTRAINT fk_partner_profiles_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- 2. PARTNER APPLICATIONS
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS partner_applications (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    partner_profile_id BIGINT UNSIGNED NOT NULL,

    application_reference VARCHAR(40) NOT NULL,

    status ENUM(
        'draft',
        'submitted',
        'under_review',
        'needs_information',
        'approved',
        'rejected',
        'withdrawn'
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

    UNIQUE KEY uq_partner_application_reference (
        application_reference
    ),

    KEY idx_partner_applications_profile (
        partner_profile_id
    ),

    KEY idx_partner_applications_status (
        status
    ),

    KEY idx_partner_applications_reviewed_by (
        reviewed_by
    ),

    CONSTRAINT fk_partner_applications_profile
        FOREIGN KEY (partner_profile_id)
        REFERENCES partner_profiles (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_partner_applications_reviewer
        FOREIGN KEY (reviewed_by)
        REFERENCES users (id)
        ON DELETE SET NULL

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- 3. PARTNER VERIFICATION DOCUMENTS
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS partner_documents (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    application_id BIGINT UNSIGNED NOT NULL,

    document_type VARCHAR(80) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    stored_filename VARCHAR(255) NOT NULL,

    storage_path VARCHAR(500) NOT NULL,
    mime_type VARCHAR(120) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,

    verification_status ENUM(
        'pending',
        'verified',
        'rejected'
    ) NOT NULL DEFAULT 'pending',

    administrator_notes TEXT DEFAULT NULL,

    verified_by BIGINT UNSIGNED DEFAULT NULL,
    verified_at DATETIME DEFAULT NULL,

    uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_partner_documents_application (
        application_id
    ),

    KEY idx_partner_documents_status (
        verification_status
    ),

    KEY idx_partner_documents_verified_by (
        verified_by
    ),

    CONSTRAINT fk_partner_documents_application
        FOREIGN KEY (application_id)
        REFERENCES partner_applications (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_partner_documents_verifier
        FOREIGN KEY (verified_by)
        REFERENCES users (id)
        ON DELETE SET NULL

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- 4. PARTNER APPLICATION REVIEW HISTORY
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS partner_application_reviews (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    application_id BIGINT UNSIGNED NOT NULL,
    administrator_id BIGINT UNSIGNED NOT NULL,

    action ENUM(
        'submitted',
        'review_started',
        'information_requested',
        'document_verified',
        'document_rejected',
        'approved',
        'rejected',
        'withdrawn'
    ) NOT NULL,

    notes TEXT DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_partner_reviews_application (
        application_id
    ),

    KEY idx_partner_reviews_administrator (
        administrator_id
    ),

    KEY idx_partner_reviews_created_at (
        created_at
    ),

    CONSTRAINT fk_partner_reviews_application
        FOREIGN KEY (application_id)
        REFERENCES partner_applications (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_partner_reviews_administrator
        FOREIGN KEY (administrator_id)
        REFERENCES users (id)
        ON DELETE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- END OF MIGRATION 008
-- =========================================================
