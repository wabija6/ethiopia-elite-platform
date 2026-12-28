-- =========================================================
-- ETHIOPIA ÉLITE
-- MIGRATION 009: DESTINATION REVIEWS AND RATINGS
-- =========================================================


-- ---------------------------------------------------------
-- 1. DESTINATION REVIEWS
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS destination_reviews (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    destination_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,

    rating TINYINT UNSIGNED NOT NULL,

    title VARCHAR(180) NOT NULL,
    review TEXT NOT NULL,

    status ENUM(
        'pending',
        'approved',
        'rejected'
    ) NOT NULL DEFAULT 'pending',

    is_verified_visit TINYINT(1) NOT NULL DEFAULT 0,

    moderated_by BIGINT UNSIGNED DEFAULT NULL,
    moderated_at DATETIME DEFAULT NULL,
    moderation_notes TEXT DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_destination_reviews_user (
        destination_id,
        user_id
    ),

    KEY idx_destination_reviews_destination_status (
        destination_id,
        status
    ),

    KEY idx_destination_reviews_user (
        user_id
    ),

    KEY idx_destination_reviews_rating (
        rating
    ),

    KEY idx_destination_reviews_moderated_by (
        moderated_by
    ),

    KEY idx_destination_reviews_created_at (
        created_at
    ),

    CONSTRAINT fk_destination_reviews_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_destination_reviews_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_destination_reviews_moderator
        FOREIGN KEY (moderated_by)
        REFERENCES users (id)
        ON DELETE SET NULL,

    CONSTRAINT chk_destination_reviews_rating
        CHECK (rating BETWEEN 1 AND 5),

    CONSTRAINT chk_destination_reviews_verified
        CHECK (is_verified_visit IN (0, 1))

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- 2. DESTINATION REVIEW PHOTOS
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS destination_review_photos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    review_id BIGINT UNSIGNED NOT NULL,

    original_filename VARCHAR(255) NOT NULL,
    stored_filename VARCHAR(255) NOT NULL,

    storage_path VARCHAR(500) NOT NULL,
    mime_type VARCHAR(120) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,

    status ENUM(
        'pending',
        'approved',
        'rejected'
    ) NOT NULL DEFAULT 'pending',

    moderated_by BIGINT UNSIGNED DEFAULT NULL,
    moderated_at DATETIME DEFAULT NULL,

    uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_destination_review_photos_review (
        review_id
    ),

    KEY idx_destination_review_photos_status (
        status
    ),

    KEY idx_destination_review_photos_moderator (
        moderated_by
    ),

    CONSTRAINT fk_destination_review_photos_review
        FOREIGN KEY (review_id)
        REFERENCES destination_reviews (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_destination_review_photos_moderator
        FOREIGN KEY (moderated_by)
        REFERENCES users (id)
        ON DELETE SET NULL

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- 3. DESTINATION REVIEW REPORTS
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS destination_review_reports (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    review_id BIGINT UNSIGNED NOT NULL,
    reporter_user_id BIGINT UNSIGNED NOT NULL,

    reason ENUM(
        'inappropriate_content',
        'spam',
        'fake_review',
        'harassment',
        'misleading_information',
        'other'
    ) NOT NULL,

    details TEXT DEFAULT NULL,

    status ENUM(
        'pending',
        'reviewed',
        'dismissed',
        'action_taken'
    ) NOT NULL DEFAULT 'pending',

    reviewed_by BIGINT UNSIGNED DEFAULT NULL,
    reviewed_at DATETIME DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_destination_review_report_user (
        review_id,
        reporter_user_id
    ),

    KEY idx_destination_review_reports_status (
        status
    ),

    KEY idx_destination_review_reports_reviewer (
        reviewed_by
    ),

    KEY idx_destination_review_reports_created_at (
        created_at
    ),

    CONSTRAINT fk_destination_review_reports_review
        FOREIGN KEY (review_id)
        REFERENCES destination_reviews (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_destination_review_reports_reporter
        FOREIGN KEY (reporter_user_id)
        REFERENCES users (id)
        ON DELETE CASCADE,

    CONSTRAINT fk_destination_review_reports_reviewer
        FOREIGN KEY (reviewed_by)
        REFERENCES users (id)
        ON DELETE SET NULL

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- END OF MIGRATION 009
-- =========================================================
