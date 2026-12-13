<?php
/**
 * Application Configuration
 */

return [
    'name' => 'II-Tech Accessories E-Commerce',
    'env' => 'development', // production, development
    'debug' => true,
    'timezone' => 'UTC',
    'locale' => 'en',
    'currency' => 'GHS',
    'currency_symbol' => 'GHS',

    // Pagination
    'items_per_page' => 12,

    // Session
    'session_lifetime' => 120, // minutes

    // Security
    'encryption_key' => 'your-secret-key-here-change-in-production',

    // Upload settings
    'upload_path' => PUBLIC_PATH . '/uploads',
    'max_upload_size' => 5242880, // 5MB in bytes
    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
];
