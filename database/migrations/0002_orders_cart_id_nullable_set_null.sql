-- Recorded retroactively, same gap as 0001: orders.cart_id was NOT NULL
-- with ON DELETE RESTRICT, which crashed cart-merge-on-login whenever the
-- guest cart being merged away was still referenced by a pending order
-- (e.g. a customer who started Stripe Checkout, cancelled, then logged
-- in). Made nullable with ON DELETE SET NULL instead: a deleted cart's
-- orders keep their full order_items snapshot and just lose the
-- (no-longer-useful) cart reference.
ALTER TABLE orders MODIFY COLUMN cart_id INT UNSIGNED NULL;
ALTER TABLE orders DROP FOREIGN KEY orders_ibfk_2;
ALTER TABLE orders ADD CONSTRAINT orders_ibfk_2 FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE SET NULL;
