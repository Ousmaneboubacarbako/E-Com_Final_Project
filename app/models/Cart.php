<?php
namespace Models;

/**
 * Cart Model (Session-based)
 */
class Cart
{
    /**
     * Get cart items
     */
    public function getItems()
    {
        return $_SESSION['cart'] ?? [];
    }

    /**
     * Add item to cart
     */
    public function addItem($productId, $variantId, $price, $productName, $quantity = 1, $imageUrl = null)
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $key = $productId . '_' . $variantId;

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] += $quantity;
            $_SESSION['cart'][$key]['price'] = $price;
            $_SESSION['cart'][$key]['product_name'] = $productName;
            $_SESSION['cart'][$key]['image_url'] = $imageUrl;
        } else {
            $_SESSION['cart'][$key] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $quantity,
                'price' => $price,
                'product_name' => $productName,
                'image_url' => $imageUrl
            ];
        }

        return true;
    }

    /**
     * Update item quantity
     */
    public function updateItem($productId, $variantId, $quantity)
    {
        $key = $productId . '_' . $variantId;

        if (isset($_SESSION['cart'][$key])) {
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$key]);
            } else {
                $_SESSION['cart'][$key]['quantity'] = $quantity;
            }
            return true;
        }

        return false;
    }

    /**
     * Remove item from cart
     */
    public function removeItem($productId, $variantId)
    {
        $key = $productId . '_' . $variantId;

        if (isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
            return true;
        }

        return false;
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $_SESSION['cart'] = [];
        return true;
    }

    /**
     * Get cart total
     */
    public function getTotal()
    {
        $total = 0;
        $items = $this->getItems();

        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    /**
     * Get cart count
     */
    public function getCount()
    {
        $items = $this->getItems();
        $count = 0;

        foreach ($items as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    /**
     * Check if cart is empty
     */
    public function isEmpty()
    {
        return empty($_SESSION['cart']);
    }
}
