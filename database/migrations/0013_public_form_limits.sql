CREATE TABLE IF NOT EXISTS public_form_limits (
    bucket CHAR(64) CHARACTER SET ascii PRIMARY KEY,
    hits INT UNSIGNED NOT NULL,
    expires_at BIGINT UNSIGNED NOT NULL,
    INDEX (expires_at)
) ENGINE=InnoDB;
