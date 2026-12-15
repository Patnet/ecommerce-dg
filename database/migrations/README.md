# Migrations

`database/schema.sql` is the fresh-install schema only — it drops and
recreates every table. Once a database holds real data, every further
schema change is a new, additive, numbered file here (e.g.
`0001_add_orders_email.sql`), applied once and never edited afterwards.
`schema.sql` is kept in sync (so a fresh install matches a migrated one)
but is not itself a migration path.

After applying `0010_editorial_content.sql`, run `php scripts/seed-editorial-content.php` from the project root to populate the English and French storefront text. The command keeps any existing editorial values. Fresh installations can run the same seed command after loading the schema.
