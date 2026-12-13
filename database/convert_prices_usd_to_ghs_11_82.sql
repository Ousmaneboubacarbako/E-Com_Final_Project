-- Run once after backing up the database.
-- Converts catalog prices using 1 USD = 11.82 GHS.

CREATE TABLE IF NOT EXISTS app_migrations (
    migration_key VARCHAR(100) NOT NULL PRIMARY KEY,
    applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS app_price_conversion_backup (
    migration_key VARCHAR(100) NOT NULL,
    variant_id INT NOT NULL,
    original_price DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (migration_key, variant_id)
) ENGINE=InnoDB;

SET @orders_currency_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'currency'
);

SET @add_orders_currency_sql = IF(
    @orders_currency_exists = 0,
    'ALTER TABLE orders ADD COLUMN currency CHAR(3) NOT NULL DEFAULT ''USD'' AFTER total_amount',
    'SELECT 1'
);

PREPARE add_orders_currency_stmt FROM @add_orders_currency_sql;
EXECUTE add_orders_currency_stmt;
DEALLOCATE PREPARE add_orders_currency_stmt;

START TRANSACTION;

INSERT IGNORE INTO app_migrations (migration_key)
VALUES ('convert_usd_to_ghs_at_11_82');

SET @convert_prices = ROW_COUNT();

INSERT IGNORE INTO app_price_conversion_backup (migration_key, variant_id, original_price)
SELECT 'convert_usd_to_ghs_at_11_82', id, price
FROM product_variants
WHERE @convert_prices = 1;

UPDATE product_variants
SET price = ROUND(price * 11.82, 2)
WHERE @convert_prices = 1;

COMMIT;
