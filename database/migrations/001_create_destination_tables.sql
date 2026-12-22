-- =========================================================
-- ETHIOPIA ÉLITE
-- STEP 3: DESTINATION DATABASE FOUNDATION
-- Migration: 001_create_destination_tables
-- Database: ethiopia_elite_platform
-- =========================================================

CREATE TABLE IF NOT EXISTS destinations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(150) NOT NULL,
    name VARCHAR(180) NOT NULL,
    category VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_destinations_slug (slug),
    KEY idx_destinations_category (category)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- DESTINATION VIDEOS
-- Supports primary and additional videos.
-- =========================================================

CREATE TABLE IF NOT EXISTS destination_videos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    video_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_destination_videos_destination (destination_id),
    KEY idx_destination_videos_primary (destination_id, is_primary),

    CONSTRAINT fk_destination_videos_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- LEGACY DESTINATION GALLERY
-- Preserves the existing flat gallery array.
-- =========================================================

CREATE TABLE IF NOT EXISTS destination_legacy_gallery (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    PRIMARY KEY (id),
    KEY idx_legacy_gallery_destination (destination_id),

    CONSTRAINT fk_legacy_gallery_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- DESTINATION GALLERY CATEGORIES
-- Examples: nature, wildlife, culture, accommodation.
-- =========================================================

CREATE TABLE IF NOT EXISTS destination_gallery_categories (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    category_key VARCHAR(100) NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_destination_gallery_category (
        destination_id,
        category_key
    ),
    KEY idx_gallery_categories_destination (destination_id),

    CONSTRAINT fk_gallery_categories_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- IMAGES INSIDE CATEGORIZED GALLERIES
-- =========================================================

CREATE TABLE IF NOT EXISTS destination_gallery_images (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    gallery_category_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_gallery_images_category (gallery_category_id),

    CONSTRAINT fk_gallery_images_category
        FOREIGN KEY (gallery_category_id)
        REFERENCES destination_gallery_categories (id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- DESTINATION HIGHLIGHTS
-- =========================================================

CREATE TABLE IF NOT EXISTS destination_highlights (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    content TEXT NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    PRIMARY KEY (id),
    KEY idx_destination_highlights_destination (destination_id),

    CONSTRAINT fk_destination_highlights_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- DESTINATION EXPERIENCES
-- =========================================================

CREATE TABLE IF NOT EXISTS destination_experiences (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    content TEXT NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    PRIMARY KEY (id),
    KEY idx_destination_experiences_destination (destination_id),

    CONSTRAINT fk_destination_experiences_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations (id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =========================================================
-- END OF MIGRATION
-- =========================================================