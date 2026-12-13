<?php
namespace Controllers;

use Core\Controller;
use Models\Cart;
use Models\Order;
use Models\Product;

/**
 * Checkout Controller
 */
class CheckoutController extends Controller
{
    private $cart;
    private $orderModel;
    private $productModel;
    private $cachedPaystackSecretKey = null;

    public function __construct()
    {
        $this->cart = new Cart();
        $this->orderModel = new Order();
        $this->productModel = new Product();
    }

    /**
     * Show checkout page
     */
    public function index()
    {
        if ($this->cart->isEmpty()) {
            $_SESSION['error'] = 'Your cart is empty';
            $this->redirect('/cart');
            return;
        }

        $cartItems = [];
        foreach ($this->cart->getItems() as $key => $item) {
            $product = $this->productModel->getCartDetails($item['product_id'], $item['variant_id']);
            if (!$product || (int)$item['quantity'] > (int)$product['stock_quantity']) {
                $_SESSION['error'] = 'A product in your cart is no longer available in the requested quantity.';
                $this->redirect('/cart');
                return;
            }

            $item['product_name'] = $product['name'];
            $item['price'] = $product['price'];
            $item['image_url'] = $product['image_url'];
            $this->cart->addItem(
                $item['product_id'],
                $item['variant_id'],
                $product['price'],
                $product['name'],
                0,
                $product['image_url']
            );
            $cartItems[$key] = $item;
        }

        $data = [
            'title' => 'Checkout',
            'cartItems' => $cartItems,
            'cartTotal' => $this->cart->getTotal()
        ];

        $this->render('checkout/index', $data);
    }

    /**
     * Process checkout
     */
    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/checkout');
            return;
        }

        if ($this->cart->isEmpty()) {
            $_SESSION['error'] = 'Your cart is empty';
            $this->redirect('/cart');
            return;
        }

        // Validate form data
        $errors = [];
        
        $email = trim($_POST['email'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }
        if (empty($fullName)) {
            $errors[] = 'Full name is required';
        }
        if (empty($phone)) {
            $errors[] = 'Phone number is required';
        }
        if (empty($address)) {
            $errors[] = 'Address is required';
        }
        if (empty($city)) {
            $errors[] = 'City is required';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = $_POST;
            $this->redirect('/checkout');
            return;
        }

        $items = [];
        $total = 0;
        foreach ($this->cart->getItems() as $item) {
            $quantity = (int)$item['quantity'];
            $product = $this->productModel->getCartDetails($item['product_id'], $item['variant_id']);

            if (!$product || $quantity < 1 || $quantity > (int)$product['stock_quantity']) {
                $_SESSION['error'] = 'A product in your cart is no longer available in the requested quantity.';
                $this->redirect('/cart');
                return;
            }

            $price = (float)$product['price'];
            $subtotal = $price * $quantity;
            $total += $subtotal;
            $items[] = [
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'],
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $subtotal
            ];
        }

        $amountMinor = (int)round($total * 100);
        $secretKey = $this->paystackSecretKey();
        if (!$secretKey) {
            $_SESSION['error'] = 'Online payment is not configured. Please contact the store.';
            $this->redirect('/checkout');
            return;
        }

        if ($amountMinor < 1) {
            $_SESSION['error'] = 'The order total is invalid.';
            $this->redirect('/checkout');
            return;
        }

        $reference = 'SHOPME-' . bin2hex(random_bytes(16));
        $orderData = [
            'user_id' => $_SESSION['user_id'] ?? null,
            'email' => $email,
            'full_name' => $fullName,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'postal_code' => $postalCode,
            'total_amount' => $total,
            'currency' => 'GHS',
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_reference' => $reference
        ];

        $_SESSION['pending_checkouts'][$reference] = [
            'reference' => $reference,
            'amount' => $amountMinor,
            'currency' => 'GHS',
            'order' => $orderData,
            'items' => $items
        ];

        $payment = $this->paystackRequest('/transaction/initialize', [
            'email' => $email,
            'amount' => $amountMinor,
            'currency' => 'GHS',
            'reference' => $reference,
            'callback_url' => BASE_URL . '/checkout/verify'
        ]);

        if (!$payment || empty($payment['data']['authorization_url'])) {
            unset($_SESSION['pending_checkouts'][$reference]);
            if (empty($_SESSION['pending_checkouts'])) {
                unset($_SESSION['pending_checkouts']);
            }
            $_SESSION['error'] = 'Could not start payment. Please try again.';
            $this->redirect('/checkout');
            return;
        }

        header('Location: ' . $payment['data']['authorization_url']);
        exit;
    }

    /**
     * Verify the transaction directly with Paystack before persisting an order.
     */
    public function verify()
    {
        $reference = $_GET['reference'] ?? '';
        if (
            !is_string($reference) ||
            !$reference
        ) {
            $_SESSION['error'] = 'Payment could not be verified. Please try checkout again.';
            $this->redirect('/checkout');
            return;
        }

        $pending = $_SESSION['pending_checkouts'][$reference] ?? null;
        if (!$pending || !hash_equals($pending['reference'], $reference)) {
            $_SESSION['error'] = 'Payment could not be verified. Please try checkout again.';
            $this->redirect('/checkout');
            return;
        }

        $payment = $this->paystackRequest('/transaction/verify/' . rawurlencode($reference));
        $transaction = $payment['data'] ?? [];
        if (
            !$payment ||
            ($transaction['status'] ?? '') !== 'success' ||
            (int)($transaction['amount'] ?? 0) !== (int)$pending['amount'] ||
            strtoupper($transaction['currency'] ?? '') !== $pending['currency'] ||
            !hash_equals($pending['reference'], (string)($transaction['reference'] ?? ''))
        ) {
            $_SESSION['error'] = 'Payment was not completed or could not be verified.';
            $this->redirect('/checkout');
            return;
        }

        $orderData = $pending['order'];
        $orderData['payment_status'] = 'paid';
        $orderId = $this->orderModel->createOrder($orderData, $pending['items']);
        if (!$orderId) {
            $_SESSION['error'] = 'Payment was received, but the order could not be saved. Please contact the store with payment reference ' . htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') . '.';
            $this->redirect('/checkout');
            return;
        }

        $_SESSION['completed_payments'][$reference] = (int)$orderId;
        unset($_SESSION['pending_checkouts'][$reference]);
        if (empty($_SESSION['pending_checkouts'])) {
            unset($_SESSION['pending_checkouts']);
        }
        $this->clearPurchasedCart();
        $this->redirect('/checkout/success?order=' . (int)$orderId);
    }

    /**
     * Show confirmation only for an order confirmed during this session.
     */
    public function success()
    {
        $orderId = (int)($_GET['order'] ?? 0);
        if (!$orderId || !in_array($orderId, $_SESSION['completed_payments'] ?? [], true)) {
            $this->redirect('/shop');
            return;
        }

        $this->render('checkout/success', [
            'title' => 'Order Confirmed',
            'orderId' => $orderId
        ]);
    }

    private function paystackRequest($endpoint, $payload = null)
    {
        $secretKey = $this->paystackSecretKey();
        if (!$secretKey || !function_exists('curl_init')) {
            error_log('Paystack request unavailable: missing secret key or cURL extension.');
            return false;
        }

        $curl = curl_init('https://api.paystack.co' . $endpoint);
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $secretKey,
                'Content-Type: application/json',
                'Accept: application/json'
            ]
        ];

        if ($payload !== null) {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($payload);
        }

        curl_setopt_array($curl, $options);
        $responseBody = curl_exec($curl);
        $httpStatus = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        unset($curl);

        if ($responseBody === false || $httpStatus < 200 || $httpStatus >= 300) {
            $apiErrorMessage = '';
            if (is_string($responseBody)) {
                $errorResponse = json_decode($responseBody, true);
                if (is_array($errorResponse) && isset($errorResponse['message']) && is_string($errorResponse['message'])) {
                    $apiErrorMessage = $errorResponse['message'];
                }
            }

            error_log(
                'Paystack API request failed. HTTP status: ' . $httpStatus .
                '; cURL error: ' . $curlError .
                '; Paystack message: ' . $apiErrorMessage
            );
            return false;
        }

        $response = json_decode($responseBody, true);
        if (!is_array($response) || empty($response['status'])) {
            error_log('Paystack API returned an unsuccessful or invalid response.');
            return false;
        }

        return $response;
    }

    private function paystackSecretKey()
    {
        if ($this->cachedPaystackSecretKey !== null) {
            return $this->cachedPaystackSecretKey;
        }

        $environmentKey = getenv('PAYSTACK_SECRET_KEY');
        if (is_string($environmentKey) && $environmentKey !== '') {
            $this->cachedPaystackSecretKey = $environmentKey;
            return $this->cachedPaystackSecretKey;
        }

        if (defined('PAYSTACK_SECRET_KEY')) {
            $this->cachedPaystackSecretKey = trim(PAYSTACK_SECRET_KEY);
            return $this->cachedPaystackSecretKey;
        }

        $configPath = APP_PATH . '/config/paystack.php';
        if (!is_file($configPath)) {
            $this->cachedPaystackSecretKey = '';
            return $this->cachedPaystackSecretKey;
        }

        $config = include $configPath;
        if (defined('PAYSTACK_SECRET_KEY')) {
            $this->cachedPaystackSecretKey = trim(PAYSTACK_SECRET_KEY);
            return $this->cachedPaystackSecretKey;
        }

        // Continue supporting the earlier array-based local config format.
        $this->cachedPaystackSecretKey = is_array($config) && isset($config['secret_key']) && is_string($config['secret_key'])
            ? trim($config['secret_key'])
            : '';
        return $this->cachedPaystackSecretKey;
    }

    private function clearPurchasedCart()
    {
        $this->cart->clear();
    }
}
