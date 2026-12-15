<?php
/**
 * E-Commerce Application Entry Point
 * Front Controller Pattern
 *
 * AI Contribution: 45%
 * Independent Contribution: 55%
 *
 * AI-assisted sections:
 * - Selected route wiring and feature integration, including password
 *   recovery.
 *
 * Independently developed:
 * - The required application flows, deployment configuration decisions, and
 *   review and testing of the integration.
 *
 */

// Start session
session_start();

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define constants
define('ROOT_PATH', dirname(__FILE__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('BASE_URL', 'http://169.239.251.102:442/~ousmane.bako/E-Com_Final');

// Autoloader
spl_autoload_register(function ($class) {
    // Convert namespace separators to directory separators
    $classPath = str_replace('\\', '/', $class);

    // Map namespace prefixes to base directories
    $prefixMap = [
        'Controllers' => 'controllers',
        'Models' => 'models',
        'Core' => 'core'
    ];

    // Find and replace the namespace prefix
    foreach ($prefixMap as $prefix => $baseDir) {
        if (strpos($classPath, $prefix . '/') === 0) {
            // Replace just the prefix, keep the rest of the path (like Admin/)
            $classPath = $baseDir . substr($classPath, strlen($prefix));
            break;
        } elseif ($classPath === $prefix) {
            // Handle classes without subfolders
            $classPath = $baseDir;
            break;
        }
    }

    $file = APP_PATH . '/' . $classPath . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Load configuration
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/config/app.php';

// Initialize router
require_once APP_PATH . '/core/Router.php';
$router = new Core\Router();

// Define routes
$router->get('/', 'HomeController@index');
$router->get('/shop', 'ShopController@index');
$router->get('/product/{slug}', 'ProductController@show');
$router->post('/reviews/{productId}', 'ReviewController@submit');
$router->post('/wishlist/add/{productId}', 'WishlistController@add');
$router->post('/wishlist/remove/{productId}', 'WishlistController@remove');
$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->post('/cart/remove', 'CartController@remove');
$router->get('/checkout', 'CheckoutController@index');
$router->post('/checkout/process', 'CheckoutController@process');
$router->get('/checkout/verify', 'CheckoutController@verify');
$router->get('/checkout/success', 'CheckoutController@success');
$router->get('/auth/login', 'AuthController@login');
$router->post('/auth/login', 'AuthController@doLogin');
$router->get('/auth/forgot-password', 'AuthController@forgotPassword');
$router->post('/auth/forgot-password', 'AuthController@requestPasswordReset');
$router->get('/auth/reset-password', 'AuthController@showResetPassword');
$router->post('/auth/reset-password', 'AuthController@resetPassword');
$router->get('/auth/register', 'AuthController@register');
$router->post('/auth/register', 'AuthController@doRegister');
$router->post('/auth/logout', 'AuthController@logout');

// Static pages
$router->get('/about', 'PageController@about');
$router->get('/contact', 'PageController@contact');
$router->post('/contact/submit', 'PageController@submitContact');
$router->get('/shipping', 'PageController@shipping');
$router->get('/returns', 'PageController@returns');
$router->get('/privacy', 'PageController@privacy');
$router->get('/terms', 'PageController@terms');

// Customer Account routes
$router->get('/account', 'AccountController@index');
$router->get('/account/profile', 'AccountController@profile');
$router->post('/account/update-profile', 'AccountController@updateProfile');
$router->get('/account/wishlist', 'WishlistController@index');
$router->get('/account/order/{id}', 'AccountController@viewOrder');
$router->post('/account/order/{id}/cancel', 'AccountController@cancelOrder');

// Admin routes
$router->get('/admin', 'Admin\DashboardController@index');
$router->get('/admin/profile', 'Admin\ProfileController@index');
$router->post('/admin/profile', 'Admin\ProfileController@update');

// Admin Products
$router->get('/admin/products', 'Admin\ProductController@index');
$router->get('/admin/products/create', 'Admin\ProductController@create');
$router->post('/admin/products/store', 'Admin\ProductController@store');
$router->get('/admin/products/edit/{id}', 'Admin\ProductController@edit');
$router->post('/admin/products/update/{id}', 'Admin\ProductController@update');
$router->post('/admin/products/delete/{id}', 'Admin\ProductController@delete');

// Admin Categories
$router->get('/admin/categories', 'Admin\CategoryController@index');
$router->get('/admin/categories/create', 'Admin\CategoryController@create');
$router->post('/admin/categories/store', 'Admin\CategoryController@store');
$router->get('/admin/categories/edit/{id}', 'Admin\CategoryController@edit');
$router->post('/admin/categories/update/{id}', 'Admin\CategoryController@update');
$router->post('/admin/categories/delete/{id}', 'Admin\CategoryController@delete');

// Admin Brands
$router->get('/admin/brands', 'Admin\BrandController@index');
$router->get('/admin/brands/create', 'Admin\BrandController@create');
$router->post('/admin/brands/store', 'Admin\BrandController@store');
$router->get('/admin/brands/edit/{id}', 'Admin\BrandController@edit');
$router->post('/admin/brands/update/{id}', 'Admin\BrandController@update');
$router->post('/admin/brands/delete/{id}', 'Admin\BrandController@delete');

// Admin Orders
$router->get('/admin/orders', 'Admin\OrderController@index');
$router->get('/admin/orders/{id}', 'Admin\OrderController@show');
$router->post('/admin/orders/{id}/update-status', 'Admin\OrderController@updateStatus');

// API routes
$router->get('/api/products', 'Api\ProductController@index');
$router->get('/api/products/{id}', 'Api\ProductController@show');
$router->get('/api/categories', 'Api\CategoryController@index');

// Dispatch the request
$router->dispatch();
