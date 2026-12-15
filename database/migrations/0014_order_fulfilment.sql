ALTER TABLE orders
    ADD COLUMN shipping_carrier VARCHAR(100) NULL,
    ADD COLUMN tracking_number VARCHAR(120) NULL,
    ADD COLUMN shipped_at DATETIME NULL,
    ADD COLUMN stripe_refund_id VARCHAR(190) NULL,
    ADD COLUMN stripe_refund_status VARCHAR(30) NULL;
