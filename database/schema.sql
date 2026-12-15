-- Install these tables inside the selected hosting database.
-- Existing unprefixed tables and their data are left untouched.
-- Configure app/config/database.php with table_prefix = 'ecom_'.
-- AI Contribution: 50%
-- Independent Contribution: 50%
--
-- AI-assisted sections:
-- - The ecom_-prefixed application schema and related table definitions.
--
-- Independently developed:
-- - The requirement to preserve existing host tables and the database
--   deployment constraints, plus review of the schema.
--

CREATE TABLE IF NOT EXISTS ecom_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_ecom_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ecom_categories_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    logo_url VARCHAR(500),
    website_url VARCHAR(500),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ecom_brands_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    brand_id INT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    is_demo BOOLEAN DEFAULT FALSE,
    is_featured BOOLEAN DEFAULT FALSE,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ecom_products_category (category_id),
    INDEX idx_ecom_products_brand (brand_id),
    INDEX idx_ecom_products_featured (is_featured),
    CONSTRAINT fk_ecom_products_category
        FOREIGN KEY (category_id) REFERENCES ecom_categories(id) ON DELETE CASCADE,
    CONSTRAINT fk_ecom_products_brand
        FOREIGN KEY (brand_id) REFERENCES ecom_brands(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    sku VARCHAR(100) UNIQUE NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ecom_variants_product (product_id),
    CONSTRAINT fk_ecom_variants_product
        FOREIGN KEY (product_id) REFERENCES ecom_products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    email VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20),
    total_amount DECIMAL(10, 2) NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'GHS',
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    payment_reference VARCHAR(100) NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ecom_orders_user (user_id),
    INDEX idx_ecom_orders_status (status),
    INDEX idx_ecom_orders_created (created_at),
    CONSTRAINT fk_ecom_orders_user
        FOREIGN KEY (user_id) REFERENCES ecom_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    variant_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    INDEX idx_ecom_order_items_order (order_id),
    CONSTRAINT fk_ecom_order_items_order
        FOREIGN KEY (order_id) REFERENCES ecom_orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_ecom_order_items_product
        FOREIGN KEY (product_id) REFERENCES ecom_products(id) ON DELETE RESTRICT,
    CONSTRAINT fk_ecom_order_items_variant
        FOREIGN KEY (variant_id) REFERENCES ecom_product_variants(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    review TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_ecom_review_customer_product (user_id, product_id),
    INDEX idx_ecom_reviews_product (product_id, updated_at),
    CONSTRAINT fk_ecom_reviews_user
        FOREIGN KEY (user_id) REFERENCES ecom_users(id) ON DELETE CASCADE,
    CONSTRAINT fk_ecom_reviews_product
        FOREIGN KEY (product_id) REFERENCES ecom_products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_wishlist (
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, product_id),
    INDEX idx_ecom_wishlist_product (product_id),
    CONSTRAINT fk_ecom_wishlist_user
        FOREIGN KEY (user_id) REFERENCES ecom_users(id) ON DELETE CASCADE,
    CONSTRAINT fk_ecom_wishlist_product
        FOREIGN KEY (product_id) REFERENCES ecom_products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_store_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    singleton BOOLEAN DEFAULT TRUE UNIQUE,
    delivery_fee DECIMAL(10, 2),
    reservation_minutes INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ecom_auth_login_attempts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    ip_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ecom_auth_email_time (email_hash, attempted_at),
    INDEX idx_ecom_auth_ip_time (ip_hash, attempted_at)
) ENGINE=InnoDB;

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
