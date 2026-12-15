ALTER TABLE users ADD COLUMN display_name VARCHAR(100) NULL AFTER last_name;
ALTER TABLE addresses
    ADD COLUMN kind ENUM('billing', 'shipping') NULL AFTER user_id,
    ADD UNIQUE KEY uq_addresses_user_kind (user_id, kind);
