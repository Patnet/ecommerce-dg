ALTER TABLE admin_users
    MODIFY COLUMN role ENUM('owner','co_owner','staff','catalogue','orders') NOT NULL;
