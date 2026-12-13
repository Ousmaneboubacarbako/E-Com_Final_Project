-- Add Brands table to existing database
USE ecommerce_db;

-- Brands table
CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    logo_url VARCHAR(500),
    website_url VARCHAR(500),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_active (is_active)
) ENGINE=InnoDB;

-- Add brand_id to products table
ALTER TABLE products 
ADD COLUMN brand_id INT NULL AFTER category_id,
ADD FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL,
ADD INDEX idx_brand (brand_id);

-- Insert demo brands
INSERT INTO brands (id, slug, name, description, is_active) VALUES
(1, 'tech-pro', 'TechPro', 'Leading technology brand for electronics and gadgets', TRUE),
(2, 'style-essentials', 'Style Essentials', 'Fashion and lifestyle products', TRUE),
(3, 'beauty-luxe', 'Beauty Luxe', 'Premium beauty and cosmetics', TRUE),
(4, 'active-wear', 'ActiveWear', 'Sports and fitness gear', TRUE),
(5, 'home-comfort', 'Home Comfort', 'Home and living essentials', TRUE)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Update existing products with brands
UPDATE products SET brand_id = 1 WHERE category_id IN (1, 2); -- Tech products
UPDATE products SET brand_id = 3 WHERE category_id IN (3, 5); -- Beauty products
UPDATE products SET brand_id = 2 WHERE category_id = 4; -- Shoes
