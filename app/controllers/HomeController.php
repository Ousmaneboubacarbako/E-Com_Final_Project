<?php
namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Category;

/**
 * Home Controller
 */
class HomeController extends Controller
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    /**
     * Home page
     */
    public function index()
    {
        $data = [
            'title' => 'Home',
            'featuredProducts' => $this->productModel->getFeatured(6),
            'categories' => $this->categoryModel->getAllWithCount()
        ];

        $this->render('home/index', $data);
    }
}
