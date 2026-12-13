<?php
namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Wishlist;

/**
 * Customer wishlist controller
 */
class WishlistController extends Controller
{
    private $productModel;
    private $wishlistModel;

    public function __construct()
    {
        $this->requireAuth();
        if (($_SESSION['user']['role'] ?? '') !== 'customer') {
            $_SESSION['error'] = 'Wishlists are available to customer accounts only.';
            $this->redirect('/');
        }

        $this->productModel = new Product();
        $this->wishlistModel = new Wishlist();
    }

    public function index()
    {
        $this->render('account/wishlist', [
            'title' => 'My Wishlist',
            'products' => $this->wishlistModel->getForCustomer($_SESSION['user_id'])
        ]);
    }

    public function add($productId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/account/wishlist');
            return;
        }

        $productId = filter_var($productId, FILTER_VALIDATE_INT);
        $product = $productId ? $this->productModel->find($productId) : false;
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/shop');
            return;
        }

        $this->wishlistModel->add($_SESSION['user_id'], $productId);
        $_SESSION['success'] = 'Product saved to your wishlist.';
        $this->redirect('/product/' . rawurlencode($product['slug']));
    }

    public function remove($productId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/account/wishlist');
            return;
        }

        $productId = filter_var($productId, FILTER_VALIDATE_INT);
        if (!$productId) {
            $_SESSION['error'] = 'Invalid product.';
            $this->redirect('/account/wishlist');
            return;
        }

        $this->wishlistModel->remove($_SESSION['user_id'], $productId);
        $_SESSION['success'] = 'Product removed from your wishlist.';
        $this->redirect('/account/wishlist');
    }
}
