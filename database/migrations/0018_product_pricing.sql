ALTER TABLE products
    ADD COLUMN purchase_cost_cents INT UNSIGNED NULL,
    ADD COLUMN target_margin_bps SMALLINT UNSIGNED NULL;
