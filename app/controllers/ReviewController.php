<?php
namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Review;

/**
 * Product review controller
 */
class ReviewController extends Controller
{
    private $productModel;
    private $reviewModel;

    public function __construct()
    {
        $this->requireAuth();
        if (($_SESSION['user']['role'] ?? '') !== 'customer') {
            $_SESSION['error'] = 'Only customer accounts can submit product reviews.';
            $this->redirect('/');
        }

        $this->productModel = new Product();
        $this->reviewModel = new Review();
    }

    public function submit($productId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/shop');
            return;
        }

        $productId = filter_var($productId, FILTER_VALIDATE_INT);
        $product = $productId ? $this->productModel->find($productId) : false;
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/shop');
            return;
        }

        $ratingInput = $_POST['rating'] ?? null;
        $rating = (\is_string($ratingInput) || \is_int($ratingInput))
            ? filter_var($ratingInput, FILTER_VALIDATE_INT)
            : false;
        $reviewInput = $_POST['review'] ?? '';
        $reviewText = \is_string($reviewInput) ? trim($reviewInput) : '';
        $errors = [];

        if ($rating === false || $rating < 1 || $rating > 5) {
            $errors[] = 'Please select a rating from 1 to 5 stars.';
        }
        if ($reviewText === '' || \strlen($reviewText) > 2000) {
            $errors[] = 'Your review must be between 1 and 2,000 characters.';
        }
        if (!$this->reviewModel->hasVerifiedPurchase($_SESSION['user_id'], $productId)) {
            $errors[] = 'You can review this product after purchasing it with this account.';
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
        } else {
            $this->reviewModel->saveForCustomer(
                $_SESSION['user_id'],
                $productId,
                $rating,
                $reviewText
            );
            $_SESSION['success'] = 'Your review has been saved.';
        }

        $this->redirect('/product/' . rawurlencode($product['slug']) . '#reviews');
    }
}
