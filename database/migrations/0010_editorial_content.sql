CREATE TABLE IF NOT EXISTS editorial_content (
    language CHAR(2) NOT NULL,
    content_key VARCHAR(120) NOT NULL,
    body TEXT NOT NULL,
    PRIMARY KEY (language, content_key)
) ENGINE=InnoDB;
