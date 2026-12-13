-- Run once on an existing database before enabling Paystack checkout.
ALTER TABLE orders
    ADD COLUMN payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    ADD COLUMN payment_reference VARCHAR(100) NULL UNIQUE;
