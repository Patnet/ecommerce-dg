-- Site-wide settings the owner can change without a code deploy: contact
-- details repeated across the contact page, header, FAQ and legal pages,
-- and the return policy window (previously hardcoded as "7 days" on the
-- homepage badge while the real refund policy text said 14 days).
CREATE TABLE settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value) VALUES
    ('contact_phone_display', '07466 548996'),
    ('contact_phone_tel', '+447466548996'),
    ('contact_email', 'thegracecollectionsbydg@gmail.com'),
    ('contact_address', '7 Dove Road, SG1 3YJ, United Kingdom'),
    ('return_policy_days', '14');
