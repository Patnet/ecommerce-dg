ALTER TABLE admin_users
    ADD COLUMN totp_secret CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN totp_last_step BIGINT UNSIGNED NULL;
