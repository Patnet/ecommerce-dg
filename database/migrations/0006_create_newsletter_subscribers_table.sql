-- Newsletter signups from the footer form, which previously posted to "#"
-- and did nothing. One row per unique email; a repeat signup is a no-op,
-- not an error.
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
