<?php
namespace Controllers;

use Core\Controller;
use Models\Cart;
use Models\Product;

/**
 * Cart Controller
 */
class CartController extends Controller
{
    private $cart;
    private $productModel;

    public function __construct()
    {
        $this->cart = new Cart();
        $this->productModel = new Product();
    }

    /**
     * Show cart
     */
    public function index()
    {
        $cartItems = [];

        foreach ($this->cart->getItems() as $key => $item) {
            $details = $this->productModel->getCartDetails(
                $item['product_id'],
                $item['variant_id']
            );

            if (!$details) {
                $this->cart->removeItem($item['product_id'], $item['variant_id']);
                continue;
            }

            $item['product_name'] = $details['name'];
            $item['price'] = $details['price'];
            $item['image_url'] = $details['image_url'];
            $item['stock_quantity'] = (int)$details['stock_quantity'];
            $cartItems[$key] = $item;

            $this->cart->addItem(
                $item['product_id'],
                $item['variant_id'],
                $details['price'],
                $details['name'],
                0,
                $details['image_url']
            );
        }

        $data = [
            'title' => 'Shopping Cart',
            'cartItems' => $cartItems,
            'cartTotal' => $this->cart->getTotal(),
            'cartCount' => $this->cart->getCount()
        ];

        $this->render('cart/index', $data);
    }

    /**
     * Add to cart
     */
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/cart');
            return;
        }

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        $productId = $_POST['product_id'] ?? null;
        $variantId = $_POST['variant_id'] ?? null;
        $quantity = (int)($_POST['quantity'] ?? 1);

        if (!$productId || !$variantId) {
            if ($isAjax) {
                $this->json(['success' => false, 'message' => 'Invalid product'], 422);
            }
            $_SESSION['error'] = 'Invalid product';
            $this->redirect('/cart');
            return;
        }

        // Get the exact product and selected variant details
        $product = $this->productModel->getCartDetails($productId, $variantId);

        if (!$product) {
            if ($isAjax) {
                $this->json(['success' => false, 'message' => 'Product or variant not found'], 404);
            }
            $_SESSION['error'] = 'Product or variant not found';
            $this->redirect('/cart');
            return;
        }

        if ($quantity < 1) {
            $quantity = 1;
        }

        $cartKey = $productId . '_' . $variantId;
        $existingQuantity = (int)($this->cart->getItems()[$cartKey]['quantity'] ?? 0);
        if ($existingQuantity + $quantity > (int)$product['stock_quantity']) {
            if ($isAjax) {
                $this->json(['success' => false, 'message' => 'Requested quantity exceeds available stock'], 422);
            }
            $_SESSION['error'] = 'Requested quantity exceeds available stock';
            $this->redirect('/cart');
            return;
        }

        // Add to cart
        $this->cart->addItem(
            $productId,
            $variantId,
            $product['price'],
            $product['name'],
            $quantity,
            $product['image_url']
        );

        if ($isAjax) {
            $this->json([
                'success' => true,
                'cartCount' => $this->cart->getCount()
            ]);
        }

        $this->redirect('/cart');
    }

    /**
     * Update cart
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/cart');
            return;
        }

        $productId = $_POST['product_id'] ?? null;
        $variantId = $_POST['variant_id'] ?? null;
        $quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);

        if (!$productId || !$variantId) {
            $_SESSION['error'] = 'Invalid product';
            $this->redirect('/cart');
            return;
        }

        if ($quantity === false || $quantity < 1) {
            $_SESSION['error'] = 'Please enter a valid quantity.';
            $this->redirect('/cart');
            return;
        }

        $product = $this->productModel->getCartDetails($productId, $variantId);
        if (!$product) {
            $_SESSION['error'] = 'Product or variant not found';
            $this->redirect('/cart');
            return;
        }

        $stockQuantity = (int)$product['stock_quantity'];
        if ($quantity > $stockQuantity) {
            $_SESSION['error'] = 'Only ' . $stockQuantity . ' available in stock.';
            $this->redirect('/cart');
            return;
        }

        $this->cart->updateItem($productId, $variantId, $quantity);
        $_SESSION['success'] = 'Cart updated';

        $this->redirect('/cart');
    }

    /**
     * Remove from cart
     */
    public function remove()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/cart');
            return;
        }

        $productId = $_POST['product_id'] ?? null;
        $variantId = $_POST['variant_id'] ?? null;

        if (!$productId || !$variantId) {
            $_SESSION['error'] = 'Invalid product';
            $this->redirect('/cart');
            return;
        }

        $this->cart->removeItem($productId, $variantId);
        $_SESSION['success'] = 'Item removed from cart';

        $this->redirect('/cart');
    }
}
