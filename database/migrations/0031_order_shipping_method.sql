ALTER TABLE orders
    ADD COLUMN shipping_method VARCHAR(20) NULL AFTER shipping_address,
    ADD COLUMN shipping_cost_cents INT UNSIGNED NOT NULL DEFAULT 0 AFTER shipping_method;
