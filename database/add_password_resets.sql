-- Run once in the selected database if the ecom_ schema was imported earlier.
-- Reset tokens are stored as hashes and expire after 30 minutes.

CREATE TABLE IF NOT EXISTS ecom_password_resets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    email_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    ip_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL UNIQUE,
    expires_at DATETIME NULL,
    used_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ecom_password_email_created (email_hash, created_at),
    INDEX idx_ecom_password_ip_created (ip_hash, created_at),
    INDEX idx_ecom_password_user_created (user_id, created_at),
    CONSTRAINT fk_ecom_password_reset_user
        FOREIGN KEY (user_id) REFERENCES ecom_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
