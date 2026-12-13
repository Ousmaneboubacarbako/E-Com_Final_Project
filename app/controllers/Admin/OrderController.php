<?php
namespace Controllers\Admin;

use Core\Controller;
use Models\Order;

/**
 * Admin Order Controller
 */
class OrderController extends Controller
{
    private $orderModel;

    public function __construct()
    {
        $this->requireAuth();
        
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied';
            $this->redirect('/');
        }

        $this->orderModel = new Order();
    }

    /**
     * List all orders
     */
    public function index()
    {
        $status = $_GET['status'] ?? null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;

        if ($status) {
            $orders = $this->orderModel->paginate($page, $perPage, 'status = ?', [$status]);
            $totalOrders = $this->orderModel->count('status = ?', [$status]);
        } else {
            $orders = $this->orderModel->paginate($page, $perPage);
            $totalOrders = $this->orderModel->count();
        }

        $totalPages = ceil($totalOrders / $perPage);

        // Get status counts
        $statusCounts = [
            'all' => $this->orderModel->count(),
            'pending' => $this->orderModel->count('status = ?', ['pending']),
            'processing' => $this->orderModel->count('status = ?', ['processing']),
            'shipped' => $this->orderModel->count('status = ?', ['shipped']),
            'delivered' => $this->orderModel->count('status = ?', ['delivered']),
            'cancelled' => $this->orderModel->count('status = ?', ['cancelled'])
        ];

        $data = [
            'title' => 'Manage Orders',
            'orders' => $orders,
            'statusCounts' => $statusCounts,
            'currentStatus' => $status,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ];

        $this->render('admin/orders/index', $data, 'admin_layout');
    }

    /**
     * View order details
     */
    public function show($id)
    {
        $order = $this->orderModel->getWithItems($id);

        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/admin/orders');
            return;
        }

        $data = [
            'title' => 'Order #' . $id,
            'order' => $order
        ];

        $this->render('admin/orders/show', $data, 'admin_layout');
    }

    /**
     * Update order status
     */
    public function updateStatus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/orders');
            return;
        }

        $order = $this->orderModel->find($id);
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/admin/orders');
            return;
        }

        $status = $_POST['status'] ?? '';
        $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        if (!in_array($status, $validStatuses)) {
            $_SESSION['error'] = 'Invalid status';
            $this->redirect('/admin/orders/' . $id);
            return;
        }

        $this->orderModel->updateStatus($id, $status);
        $_SESSION['success'] = 'Order status updated successfully!';
        $this->redirect('/admin/orders/' . $id);
    }
}
