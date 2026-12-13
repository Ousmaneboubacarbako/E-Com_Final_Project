<?php
namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Review;
use Models\Wishlist;

/**
 * Product Controller
 */
class ProductController extends Controller
{
    private $productModel;
    private $reviewModel;
    private $wishlistModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->reviewModel = new Review();
        $this->wishlistModel = new Wishlist();
    }

    /**
     * Show product details
     */
    public function show($slug)
    {
        $product = $this->productModel->findBySlug($slug);

        if (!$product) {
            http_response_code(404);
            $this->render('errors/404', ['title' => 'Product Not Found']);
            return;
        }

        // Get related products
        $relatedProducts = $this->productModel->getByCategory($product['category_id'], 4);
        $isCustomer = isset($_SESSION['user_id']) &&
            ($_SESSION['user']['role'] ?? '') === 'customer';

        $data = [
            'title' => $product['name'],
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'reviewSummary' => $this->reviewModel->getSummary($product['id']),
            'reviews' => $this->reviewModel->getForProduct($product['id']),
            'isCustomer' => $isCustomer,
            'isWishlisted' => $isCustomer
                ? $this->wishlistModel->contains($_SESSION['user_id'], $product['id'])
                : false,
            'canReview' => $isCustomer
                ? $this->reviewModel->hasVerifiedPurchase($_SESSION['user_id'], $product['id'])
                : false,
            'customerReview' => $isCustomer
                ? $this->reviewModel->getForCustomer($_SESSION['user_id'], $product['id'])
                : false
        ];

        $this->render('products/show', $data);
    }
}
