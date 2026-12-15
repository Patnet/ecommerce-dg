CREATE TABLE storefront_country_activity (
    activity_day DATE NOT NULL,
    country CHAR(2) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    event_type ENUM('visit','review','question') NOT NULL,
    event_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (activity_day, country, event_type)
) ENGINE=InnoDB;
