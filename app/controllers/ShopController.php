<?php
namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Category;

/**
 * Shop Controller
 */
class ShopController extends Controller
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    /**
     * Shop page with filtering
     */
    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        $perPage = 12;

        $products = $this->productModel->getAllWithPagination($page, $perPage, $categoryId, $search);
        $totalProducts = $this->productModel->countAll($categoryId, $search);
        $totalPages = ceil($totalProducts / $perPage);

        $data = [
            'title' => 'Shop',
            'products' => $products,
            'categories' => $this->categoryModel->getAllWithCount(),
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'categoryId' => $categoryId,
            'search' => $search
        ];

        $this->render('shop/index', $data);
    }
}
