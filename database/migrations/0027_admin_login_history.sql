CREATE TABLE IF NOT EXISTS admin_login_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_user_id INT UNSIGNED NOT NULL,
    ip_address VARCHAR(45) NULL,
    device VARCHAR(40) NOT NULL,
    browser VARCHAR(40) NOT NULL,
    country CHAR(2) NULL,
    logged_in_at DATETIME NOT NULL,
    FOREIGN KEY (admin_user_id) REFERENCES admin_users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
