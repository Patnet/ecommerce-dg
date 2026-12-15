ALTER TABLE orders
    ADD COLUMN checkout_fingerprint CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD INDEX idx_orders_cart_status (cart_id, status, id);
