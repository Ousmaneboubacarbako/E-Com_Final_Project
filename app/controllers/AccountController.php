<?php
/*
 * AI Contribution: 45%
 * Independent Contribution: 55%
 * AI-assisted sections:
 * - Selected authentication, password-recovery, and checkout controller
 *   behavior.
 * - Refinement of selected request handling and validation.
 *
 * Independently developed:
 * - The project requirements and expected user flows.
 * - Existing application behavior, integration decisions, and review/testing
 *   of AI-assisted changes.
 *
 * These are approximate folder-level estimates, not line-count measurements.
 */
namespace Controllers;

use Core\Controller;
use Models\Order;
use Models\User;

/**
 * Customer Account Controller
 */
class AccountController extends Controller
{
    private $orderModel;
    private $userModel;

    public function __construct()
    {
        $this->requireAuth(); // Must be logged in
        $this->orderModel = new Order();
        $this->userModel = new User();
    }

    /**
     * Customer Dashboard
     */
    public function index()
    {
        $userId = $_SESSION['user_id'];
        
        // Get user's orders
        $orders = $this->orderModel->getUserOrders($userId, 10);
        
        // Get user details
        $user = $this->userModel->find($userId);

        $data = [
            'title' => 'My Account',
            'orders' => $orders,
            'user' => $user
        ];

        $this->render('account/dashboard', $data);
    }

    /**
     * View order details
     */
    public function viewOrder($id)
    {
        $userId = $_SESSION['user_id'];
        $order = $this->orderModel->getWithItems($id);

        // Verify order belongs to user
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/account');
            return;
        }

        $data = [
            'title' => 'Order #' . $id,
            'order' => $order
        ];

        $this->render('account/order-detail', $data);
    }

    /**
     * Cancel a customer's pending order
     */
    public function cancelOrder($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/account');
            return;
        }

        $userId = $_SESSION['user_id'];
        $order = $this->orderModel->find($id);

        if (!$order || (int)$order['user_id'] !== (int)$userId) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/account');
            return;
        }

        if ($order['status'] !== 'pending') {
            $_SESSION['error'] = 'Only pending orders can be cancelled';
            $this->redirect('/account/order/' . $id);
            return;
        }

        if ($this->orderModel->cancelPendingForUser($id, $userId)) {
            $_SESSION['success'] = 'Order cancelled successfully';
        } else {
            $_SESSION['error'] = 'Unable to cancel this order';
        }

        $this->redirect('/account/order/' . $id);
    }

    /**
     * Edit profile
     */
    public function profile()
    {
        $user = $this->userModel->find($_SESSION['user_id']);

        $data = [
            'title' => 'My Profile',
            'user' => $user
        ];

        $this->render('account/profile', $data);
    }

    /**
     * Update profile
     */
    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/account/profile');
            return;
        }

        $userId = $_SESSION['user_id'];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        $errors = [];

        if (empty($name)) {
            $errors[] = 'Name is required';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }

        // Check if email exists for another user
        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser && $existingUser['id'] != $userId) {
            $errors[] = 'Email already in use';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/account/profile');
            return;
        }

        $updateData = [
            'name' => $name,
            'email' => $email
        ];

        // Update password if provided
        $newPassword = $_POST['new_password'] ?? '';
        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                $_SESSION['error'] = 'Password must be at least 6 characters';
                $this->redirect('/account/profile');
                return;
            }
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $updateData);

        // Update session
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;

        $_SESSION['success'] = 'Profile updated successfully!';
        $this->redirect('/account/profile');
    }
}
