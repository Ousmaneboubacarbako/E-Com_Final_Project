-- Run once on an existing ecommerce_db database.
USE ecommerce_db;

CREATE TABLE IF NOT EXISTS auth_login_attempts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    ip_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_auth_login_email_time (email_hash, attempted_at),
    INDEX idx_auth_login_ip_time (ip_hash, attempted_at)
) ENGINE=InnoDB;
