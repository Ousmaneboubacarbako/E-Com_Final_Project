<?php
/**
 * Copy this file to paystack.php and enter your Paystack keys.
 * Keep paystack.php private; it is excluded from version control.
 */

define('PAYSTACK_PUBLIC_KEY_TEST', 'pk_test_YOUR_PUBLIC_KEY_HERE');
define('PAYSTACK_SECRET_KEY_TEST', 'sk_test_YOUR_SECRET_KEY_HERE');

define('PAYSTACK_PUBLIC_KEY_LIVE', 'pk_live_YOUR_PUBLIC_KEY_HERE');
define('PAYSTACK_SECRET_KEY_LIVE', 'sk_live_YOUR_SECRET_KEY_HERE');

define('PAYSTACK_ENVIRONMENT', 'test');

if (PAYSTACK_ENVIRONMENT === 'live') {
    define('PAYSTACK_PUBLIC_KEY', PAYSTACK_PUBLIC_KEY_LIVE);
    define('PAYSTACK_SECRET_KEY', PAYSTACK_SECRET_KEY_LIVE);
} else {
    define('PAYSTACK_PUBLIC_KEY', PAYSTACK_PUBLIC_KEY_TEST);
    define('PAYSTACK_SECRET_KEY', PAYSTACK_SECRET_KEY_TEST);
}

