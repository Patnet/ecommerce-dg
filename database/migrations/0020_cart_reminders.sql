ALTER TABLE carts
    ADD COLUMN reminder_requested_at DATETIME NULL,
    ADD COLUMN reminder_language CHAR(2) NULL,
    ADD COLUMN reminder_attempted_at DATETIME NULL;
