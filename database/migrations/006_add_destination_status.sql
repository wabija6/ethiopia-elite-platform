
-- =========================================================
-- ETHIOPIA ÉLITE
-- MIGRATION 006: DESTINATION PUBLISHING STATUS
-- =========================================================

ALTER TABLE destinations
ADD COLUMN status ENUM('draft', 'published')
NOT NULL DEFAULT 'published'
AFTER image;

CREATE INDEX idx_destinations_status
ON destinations (status);

-- Existing destinations remain published automatically.
-- New destinations can be created as drafts.

-- =========================================================
-- END OF MIGRATION
-- =========================================================
