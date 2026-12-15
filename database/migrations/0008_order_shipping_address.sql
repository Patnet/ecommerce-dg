ALTER TABLE orders ADD COLUMN shipping_address JSON NULL AFTER stripe_session_id;
