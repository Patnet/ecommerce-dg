CREATE TABLE IF NOT EXISTS storefront_campaigns (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(190) NOT NULL,
    title_fr VARCHAR(190) NOT NULL,
    description_en TEXT NULL,
    description_fr TEXT NULL,
    button_en VARCHAR(100) NULL,
    button_fr VARCHAR(100) NULL,
    image_url VARCHAR(255) NULL,
    starts_at DATETIME NOT NULL,
    ends_at DATETIME NULL,
    enabled TINYINT(1) NOT NULL DEFAULT 0,
    INDEX idx_storefront_campaign_window (enabled, starts_at, ends_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS storefront_campaign_products (
    campaign_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (campaign_id, product_id),
    FOREIGN KEY (campaign_id) REFERENCES storefront_campaigns(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
