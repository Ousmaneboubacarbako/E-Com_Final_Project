<?php
namespace Controllers\Admin;

use Core\Controller;
use Models\Category;

/**
 * Admin Category Controller
 */
class CategoryController extends Controller
{
    private $categoryModel;

    public function __construct()
    {
        $this->requireAuth();
        
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied';
            $this->redirect('/');
        }

        $this->categoryModel = new Category();
    }

    /**
     * List all categories
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Categories',
            'categories' => $this->categoryModel->getAllWithCount()
        ];

        $this->render('admin/categories/index', $data, 'admin_layout');
    }

    /**
     * Show create form
     */
    public function create()
    {
        $data = ['title' => 'Add New Category'];
        $this->render('admin/categories/create', $data, 'admin_layout');
    }

    /**
     * Store new category
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/categories');
            return;
        }

        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $displayOrder = (int)($_POST['display_order'] ?? 0);

        if (empty($name)) {
            $errors[] = 'Category name is required';
        }
        
        if (empty($slug)) {
            $slug = $this->createSlug($name);
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = $_POST;
            $this->redirect('/admin/categories/create');
            return;
        }

        $categoryData = [
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'display_order' => $displayOrder
        ];

        if ($this->categoryModel->create($categoryData)) {
            $_SESSION['success'] = 'Category created successfully!';
        } else {
            $_SESSION['error'] = 'Failed to create category';
        }

        $this->redirect('/admin/categories');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
            return;
        }

        $category['product_count'] = $this->categoryModel->countProducts($id);

        $data = [
            'title' => 'Edit Category',
            'category' => $category
        ];

        $this->render('admin/categories/edit', $data, 'admin_layout');
    }

    /**
     * Update category
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/categories');
            return;
        }

        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $displayOrder = (int)($_POST['display_order'] ?? 0);

        $categoryData = [
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'display_order' => $displayOrder
        ];

        $this->categoryModel->update($id, $categoryData);
        $_SESSION['success'] = 'Category updated successfully!';
        $this->redirect('/admin/categories');
    }

    /**
     * Delete category
     */
    public function delete($id)
    {
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
            return;
        }

        // Check if category has products
        $productCount = $this->categoryModel->countProducts($id);

        if ($productCount > 0) {
            $_SESSION['error'] = 'Cannot delete category with products. Please reassign or delete products first.';
            $this->redirect('/admin/categories');
            return;
        }

        $this->categoryModel->delete($id);
        $_SESSION['success'] = 'Category deleted successfully!';
        $this->redirect('/admin/categories');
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
