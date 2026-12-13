<?php
namespace Controllers\Admin;

use Core\Controller;
use Core\Upload;
use Models\Product;
use Models\Category;
use Models\Brand;

/**
 * Admin Product Controller
 */
class ProductController extends Controller
{
    private $productModel;
    private $categoryModel;
    private $brandModel;
    private $upload;

    public function __construct()
    {
        // Check admin authentication
        $this->requireAuth();
        
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/');
        }

        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->brandModel = new Brand();
        $this->upload = new Upload();
    }

    /**
     * List all products
     */
    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;

        $products = $this->productModel->getAllWithPagination($page, $perPage);
        $totalProducts = $this->productModel->count();
        $totalPages = ceil($totalProducts / $perPage);

        $data = [
            'title' => 'Manage Products',
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ];

        $this->render('admin/products/index', $data, 'admin_layout');
    }

    /**
     * Show create product form
     */
    public function create()
    {
        $data = [
            'title' => 'Add New Product',
            'categories' => $this->categoryModel->all('name ASC'),
            'brands' => $this->brandModel->getActive()
        ];

        $this->render('admin/products/create', $data, 'admin_layout');
    }

    /**
     * Store new product
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/products');
            return;
        }

        $errors = [];
        
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $brandId = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
        $description = trim($_POST['description'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock_quantity'] ?? 0);
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        // Validation
        if (empty($name)) {
            $errors[] = 'Product name is required';
        }
        if (empty($slug)) {
            $slug = $this->createSlug($name);
        }
        if (empty($categoryId)) {
            $errors[] = 'Category is required';
        }
        if (empty($sku)) {
            $errors[] = 'SKU is required';
        }
        if ($price <= 0) {
            $errors[] = 'Valid price is required';
        }

        // Handle image upload
        $imageUrl = null;
        if (!empty($_FILES['image']['name'])) {
            $imageUrl = $this->upload->upload($_FILES['image'], 'products');
            if (!$imageUrl) {
                $errors = array_merge($errors, $this->upload->getErrors());
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = $_POST;
            $this->redirect('/admin/products/create');
            return;
        }

        // Create product
        $productData = [
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'is_featured' => $isFeatured,
            'image_url' => $imageUrl
        ];

        $productId = $this->productModel->create($productData);

        if ($productId) {
            // Create product variant
            $variantData = [
                'product_id' => $productId,
                'sku' => $sku,
                'price' => $price,
                'stock_quantity' => $stock
            ];

            $this->productModel->createVariant($variantData);

            $_SESSION['success'] = 'Product created successfully!';
            $this->redirect('/admin/products');
        } else {
            $_SESSION['error'] = 'Failed to create product';
            $this->redirect('/admin/products/create');
        }
    }

    /**
     * Show edit product form
     */
    public function edit($id)
    {
        $variantId = filter_var($_GET['variant_id'] ?? null, FILTER_VALIDATE_INT);
        $product = $this->productModel->getWithCategory($id, $variantId ?: null);

        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/products');
            return;
        }

        $data = [
            'title' => 'Edit Product',
            'product' => $product,
            'categories' => $this->categoryModel->all('name ASC'),
            'brands' => $this->brandModel->all('name ASC')
        ];

        $this->render('admin/products/edit', $data, 'admin_layout');
    }

    /**
     * Update product
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/products');
            return;
        }

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/products');
            return;
        }

        $errors = [];
        
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $brandId = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock_quantity'] ?? 0);
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        // Handle image upload
        $imageUrl = $product['image_url'];
        if (!empty($_FILES['image']['name'])) {
            $newImage = $this->upload->upload($_FILES['image'], 'products');
            if ($newImage) {
                // Delete old image
                if ($imageUrl) {
                    $this->upload->delete($imageUrl);
                }
                $imageUrl = $newImage;
            } else {
                $errors = array_merge($errors, $this->upload->getErrors());
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }

        // Update product
        $productData = [
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'is_featured' => $isFeatured,
            'image_url' => $imageUrl
        ];

        $this->productModel->update($id, $productData);

        // Update variant
        $variantId = $_POST['variant_id'] ?? null;
        if ($variantId) {
            $this->productModel->updateVariant($variantId, $price, $stock);
        }

        $_SESSION['success'] = 'Product updated successfully!';
        $this->redirect('/admin/products');
    }

    /**
     * Delete product
     */
    public function delete($id)
    {
        $product = $this->productModel->find($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/products');
            return;
        }

        // Delete image
        if (!empty($product['image_url'])) {
            $this->upload->delete($product['image_url']);
        }

        // Delete product (cascade will delete variants)
        $this->productModel->delete($id);

        $_SESSION['success'] = 'Product deleted successfully!';
        $this->redirect('/admin/products');
    }

    /**
     * Create slug from name
     */
    private function createSlug($name)
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
}
