-- Recorded retroactively: this column was added by editing schema.sql
-- directly during the foundation build, before any production database
-- existed. Documented here so the migrations/ convention starts from an
-- accurate history instead of a gap.
ALTER TABLE orders ADD COLUMN email VARCHAR(190) NULL AFTER cart_id;
