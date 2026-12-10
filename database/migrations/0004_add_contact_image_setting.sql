-- The contact page banner photo was still a hardcoded path in the view.
-- Same reasoning as 0003: the owner should be able to swap it (e.g. for a
-- seasonal banner) without a code change, once the admin panel can write
-- to this table.
INSERT INTO settings (setting_key, setting_value) VALUES
    ('contact_image', '/assets/images/banner.avif');
