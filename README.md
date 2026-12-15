# II-Tech Accessories E-Commerce

A PHP and MySQL e-commerce web application for the II-Tech Accessories
storefront. Customers can browse products, manage a cart, check out through
Paystack, and use customer accounts, wishlists, and purchase-verified reviews.
Administrators can manage the catalog and orders through a protected dashboard.

## Features

- Product catalog with categories, brands, search, pagination, and stock variants
- Guest and registered-customer shopping carts
- Paystack checkout with server-side transaction verification
- Customer accounts, order history, wishlists, and verified-purchase reviews
- Admin product, category, brand, order, and profile management
- Admin sales summaries and low-stock alerts
- CSRF protection for POST requests and login rate limits
- One-time, expiring password reset links
- Locally compiled Tailwind CSS

## AI-use declaration

AI tools assisted with selected implementation and refinement across the
project; they did not independently create or verify the entire application.
I provided requirements and deployment constraints, made
product and design decisions, and reviewed and tested AI-assisted changes.
Folder-level declarations in representative source files describe where AI
contributed. They are scoped to the listed folders and do not claim that every
line in those folders was AI-generated. Percentages are approximate estimates
of each folder's contribution, not measurements based on lines of code.

## Technology

- PHP 7.4 or newer, using a lightweight MVC structure
- MySQL or MariaDB, accessed through PDO
- Tailwind CSS 3.4.17, compiled to `public/css/app.css`
- Paystack Transaction API
- Font Awesome and SweetAlert2 are still loaded from CDNs

Node.js and npm are needed only when rebuilding the Tailwind stylesheet; they
are not required to run the PHP application.

## Requirements

- PHP 7.4+ with PDO MySQL and cURL extensions
- MySQL 5.7+ or a compatible MariaDB server
- Apache with `mod_rewrite` and `.htaccess` overrides enabled
- Node.js and npm to rebuild the CSS

## Setup

### 1. Get the project

Place the project in your web server's document root. For XAMPP, the usual
location is:

```text
C:\xampp_\htdocs\E-com_Final
```

### 2. Create and import the database

For a new, empty database:

1. Start Apache and MySQL, then open phpMyAdmin.
2. Create a database, for example `ecommerce_db`.
3. Select that database and import `database/schema.sql`.

The schema creates tables with the `ecom_` prefix, such as `ecom_products` and
`ecom_orders`. It does not insert customer, admin, or product data.

If using a school-provided database that already contains tables, export a full
backup first. Select the assigned database and import `database/schema.sql`.
It creates the separate `ecom_` tables while leaving existing unprefixed tables
untouched.

Configure the application to use the `ecom_` table prefix. The repository
contains only this database schema; it does not include separate migration
scripts.

### 3. Configure the database connection

Edit `app/config/database.php` with the database credentials supplied by your
host. The relevant settings look like this:

```php
return [
    'host' => 'YOUR_DATABASE_HOST',
    'port' => '3306',
    'database' => 'YOUR_DATABASE_NAME',
    'username' => 'YOUR_DATABASE_USER',
    'password' => 'YOUR_DATABASE_PASSWORD',
    'table_prefix' => 'ecom_',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
];
```

Use the full database name provided by your hosting control panel. Do not put
real database credentials or payment keys in a public repository.

### 4. Configure the base URL

Set `BASE_URL` in `index.php` to the URL where the project is installed. Do not
include a trailing slash. For local XAMPP, for example:

```php
define('BASE_URL', 'http://localhost/E-com_Final');
```

For hosting, use the actual domain and installation subdirectory. Enable HTTPS
and use an `https://` URL before accepting live payments.

### 5. Build the local Tailwind CSS

From the project root, run:

```bash
npm install
npm run build:css
```

This scans the PHP templates and generates `public/css/app.css`. The storefront,
admin pages, and 404 page load that local file. Rebuild it after adding or
changing Tailwind classes.

When deploying with FileZilla, upload `public/css/app.css` and the updated PHP
templates. Do not upload `node_modules`; it is only used for building CSS.
Font Awesome and SweetAlert2 still require browser access to their CDNs.

### 6. Configure Paystack

1. Copy `app/config/paystack.example.php` to `app/config/paystack.php`.
2. Add the Paystack test keys and keep the environment set to `test` while
   testing.
3. For live payments, configure live keys privately, set the environment to
   `live`, enable HTTPS, and verify that the callback URL is reachable.

The application verifies the payment status, reference, amount, and currency
server-side before recording a paid order. Available payment channels depend on
the merchant's Paystack account settings. Never commit `paystack.php` or expose
secret keys.

### 7. Configure password reset email

1. Copy `app/config/mail.example.php` to `app/config/mail.php`.
2. Set `from_address` to a sender address permitted by your hosting provider.
3. Configure `BASE_URL` in `index.php` to the site's HTTPS address.
4. Confirm the host's PHP `mail()` transport is enabled and can deliver mail.

The application sends a one-time reset link that expires after 30 minutes. It
stores only a hash of the token and limits repeated requests. Reset links are
not sent unless the site URL uses HTTPS. `mail.php` is ignored by Git; do not
commit private mail settings. PHP `mail()` may not be enabled by default on
XAMPP or every shared host, so verify delivery with the hosting provider.

The schema includes the password reset table. If the `ecom_` tables already
exist, importing `database/schema.sql` again creates any missing tables and
leaves existing tables untouched.

### 8. Create the first admin account

Register an account through the website, then promote that account using
phpMyAdmin. Replace the email with the address used during registration:

```sql
UPDATE ecom_users
SET role = 'admin'
WHERE email = 'your-admin-email@example.com';
```

No default admin account is created by the prefixed schema. Keep the admin
password private and use a unique password.

### 9. Configure Apache and uploads

The project `.htaccess` routes application requests through `index.php` and
maps `/uploads/` to `public/uploads/`. Ensure Apache has `mod_rewrite` enabled
and allows `.htaccess` rules. The `public/uploads` directory must be writable
by PHP for product and brand image uploads.

## Local URLs

With the example local `BASE_URL`, the main pages are:

```text
Home:      http://localhost/E-com_Final/
Shop:      http://localhost/E-com_Final/shop
Cart:      http://localhost/E-com_Final/cart
Login:     http://localhost/E-com_Final/auth/login
Register:  http://localhost/E-com_Final/auth/register
Forgot password: http://localhost/E-com_Final/auth/forgot-password
Admin:     http://localhost/E-com_Final/admin
```

## Payment and order flow

1. The server validates the cart, current prices, and stock.
2. The application initializes a Paystack transaction and redirects the
   customer to Paystack's hosted checkout.
3. On return, the server verifies the transaction with Paystack.
4. Only a verified payment is saved as a paid order; order items are recorded
   and inventory is updated.

## Security

- Passwords are stored using PHP password hashing.
- Password reset tokens are random, hashed in the database, single-use, and
  expire after 30 minutes.
- POST routes validate session-bound CSRF tokens.
- Login failures are rate-limited to 5 attempts per email and 20 per IP within
  15 minutes; the prefixed schema includes the required tracking table.
- PDO prepared statements are used for database queries.
- Production deployment should use HTTPS, private credentials, backups, and
  disabled PHP error display.

## Database tables

The prefixed schema includes:

- `ecom_users`, `ecom_categories`, `ecom_brands`, and `ecom_products`
- `ecom_product_variants` for SKU, price, and stock
- `ecom_orders` and `ecom_order_items`
- `ecom_reviews` and `ecom_wishlist`
- `ecom_store_settings` and `ecom_auth_login_attempts`
- `ecom_password_resets`

## Project structure

```text
app/
  config/       Database and Paystack configuration
  controllers/  Request handling and application logic
  core/         Router, database, base controller/model, and uploads
  models/       Database operations and business rules
  views/        Storefront, account, checkout, and admin templates
database/      Database schema
public/
  css/          Compiled Tailwind stylesheet
  uploads/      Product and brand media
index.php       Front controller and route definitions
package.json    Tailwind CSS build command and dependency
tailwind.config.js
```

## Troubleshooting

### Database connection or missing-table errors

- Confirm the database name, user, and password in `app/config/database.php`.
- Confirm the schema was imported into the selected database.
- Confirm `table_prefix` is set to `ecom_` when using the prefixed schema.

### 404 errors on application routes

- Check that Apache `mod_rewrite` is enabled.
- Ensure `.htaccess` overrides are allowed.
- Confirm `BASE_URL` matches the domain and installation directory.

### Styles are missing

- Confirm `public/css/app.css` exists and was uploaded.
- Rebuild it with `npm run build:css` after changing Tailwind classes.
- Check that the stylesheet URL uses the correct `BASE_URL`.

### Paystack checkout does not return successfully

- Confirm the cURL extension is enabled and the configured keys match the
  selected test/live environment.
- Confirm the callback URL is public and uses HTTPS for production.
- Check the PHP/server error logs without displaying sensitive details to
  visitors.
