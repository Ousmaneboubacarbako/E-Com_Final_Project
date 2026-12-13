<?php
namespace Controllers\Admin;

use Core\Controller;
use Core\Upload;
use Models\Brand;

/**
 * Admin Brand Controller
 */
class BrandController extends Controller
{
    private $brandModel;
    private $upload;

    public function __construct()
    {
        $this->requireAuth();
        
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied';
            $this->redirect('/');
        }

        $this->brandModel = new Brand();
        $this->upload = new Upload();
    }

    /**
     * List all brands
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Brands',
            'brands' => $this->brandModel->getAllWithCount()
        ];

        $this->render('admin/brands/index', $data, 'admin_layout');
    }

    /**
     * Show create form
     */
    public function create()
    {
        $data = ['title' => 'Add New Brand'];
        $this->render('admin/brands/create', $data, 'admin_layout');
    }

    /**
     * Store new brand
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/brands');
            return;
        }

        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $websiteUrl = trim($_POST['website_url'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($name)) {
            $errors[] = 'Brand name is required';
        }
        
        if (empty($slug)) {
            $slug = $this->brandModel->createSlug($name);
        }

        if ($this->brandModel->slugExists($slug)) {
            $errors[] = 'Slug already exists';
        }

        // Handle logo upload
        $logoUrl = null;
        if (!empty($_FILES['logo']['name'])) {
            $logoUrl = $this->upload->upload($_FILES['logo'], 'brands');
            if (!$logoUrl) {
                $errors = array_merge($errors, $this->upload->getErrors());
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = $_POST;
            $this->redirect('/admin/brands/create');
            return;
        }

        $brandData = [
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'logo_url' => $logoUrl,
            'website_url' => $websiteUrl,
            'is_active' => $isActive
        ];

        if ($this->brandModel->create($brandData)) {
            $_SESSION['success'] = 'Brand created successfully!';
        } else {
            $_SESSION['error'] = 'Failed to create brand';
        }

        $this->redirect('/admin/brands');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $brand = $this->brandModel->find($id);

        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
            return;
        }

        $data = [
            'title' => 'Edit Brand',
            'brand' => $brand
        ];

        $this->render('admin/brands/edit', $data, 'admin_layout');
    }

    /**
     * Update brand
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/brands');
            return;
        }

        $brand = $this->brandModel->find($id);
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
            return;
        }

        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $websiteUrl = trim($_POST['website_url'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($this->brandModel->slugExists($slug, $id)) {
            $errors[] = 'Slug already exists';
        }

        // Handle logo upload
        $logoUrl = $brand['logo_url'];
        if (!empty($_FILES['logo']['name'])) {
            $newLogo = $this->upload->upload($_FILES['logo'], 'brands');
            if ($newLogo) {
                if ($logoUrl) {
                    $this->upload->delete($logoUrl);
                }
                $logoUrl = $newLogo;
            } else {
                $errors = array_merge($errors, $this->upload->getErrors());
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/admin/brands/edit/' . $id);
            return;
        }

        $brandData = [
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'logo_url' => $logoUrl,
            'website_url' => $websiteUrl,
            'is_active' => $isActive
        ];

        $this->brandModel->update($id, $brandData);
        $_SESSION['success'] = 'Brand updated successfully!';
        $this->redirect('/admin/brands');
    }

    /**
     * Delete brand
     */
    public function delete($id)
    {
        $brand = $this->brandModel->find($id);
        
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
            return;
        }

        if (!empty($brand['logo_url'])) {
            $this->upload->delete($brand['logo_url']);
        }

        $this->brandModel->delete($id);
        $_SESSION['success'] = 'Brand deleted successfully!';
        $this->redirect('/admin/brands');
    }
}
