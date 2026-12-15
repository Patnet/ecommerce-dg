ALTER TABLE admin_users
    MODIFY COLUMN role ENUM('owner','staff','catalogue','orders') NOT NULL,
    ADD COLUMN last_login_at DATETIME NULL,
    ADD COLUMN last_access_at DATETIME NULL;
