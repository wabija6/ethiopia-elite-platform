CREATE TABLE IF NOT EXISTS user_account_activity (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    administrator_id BIGINT UNSIGNED NOT NULL,

    activity_type ENUM(
        'account_activated',
        'account_suspended'
    ) NOT NULL,

    previous_status ENUM(
        'active',
        'pending',
        'suspended'
    ) NOT NULL,

    new_status ENUM(
        'active',
        'pending',
        'suspended'
    ) NOT NULL,

    notes VARCHAR(500) DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_user_activity_user (user_id),
    KEY idx_user_activity_admin (administrator_id),
    KEY idx_user_activity_created (created_at),

    CONSTRAINT fk_user_activity_target
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_user_activity_admin
        FOREIGN KEY (administrator_id)
        REFERENCES users (id)
        ON DELETE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;