<?php
namespace Controllers\Admin;

use Core\Controller;
use Models\User;

/**
 * Admin Profile Controller
 */
class ProfileController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->requireAuth();

        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/');
        }

        $this->userModel = new User();
    }

    /**
     * Show admin profile
     */
    public function index()
    {
        $user = $this->userModel->find($_SESSION['user_id']);
        if (!$user) {
            $_SESSION['error'] = 'Admin account not found.';
            $this->redirect('/admin');
            return;
        }

        $this->render('admin/profile', [
            'title' => 'My Profile',
            'user' => $user
        ], 'admin_layout');
    }

    /**
     * Update admin profile details
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/profile');
            return;
        }

        $userId = $_SESSION['user_id'];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $errors = [];

        if ($name === '') {
            $errors[] = 'Name is required.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }

        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser && (int)$existingUser['id'] !== (int)$userId) {
            $errors[] = 'That email address is already in use.';
        }

        $newPassword = $_POST['new_password'] ?? '';
        if ($newPassword !== '' && \strlen($newPassword) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/admin/profile');
            return;
        }

        $updateData = [
            'name' => $name,
            'email' => $email
        ];
        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $updateData);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['success'] = 'Your admin profile has been updated.';

        $this->redirect('/admin/profile');
    }
}
