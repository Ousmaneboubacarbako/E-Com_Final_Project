<?php
namespace Controllers\Admin;

use Core\Controller;
use Models\Product;
use Models\Order;
use Models\User;
use Models\Category;

/**
 * Admin Dashboard Controller
 */
class DashboardController extends Controller
{
    private $productModel;
    private $orderModel;
    private $userModel;
    private $categoryModel;

    public function __construct()
    {
        // Check admin authentication
        $this->requireAuth();
        
        if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            $this->redirect('/');
        }

        $this->productModel = new Product();
        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->categoryModel = new Category();
    }

    /**
     * Admin dashboard home
     */
    public function index()
    {
        $lowStockThreshold = 5;
        $monthStart = date('Y-m-01 00:00:00');
        $nextMonthStart = date('Y-m-01 00:00:00', strtotime('+1 month', strtotime($monthStart)));
        $salesByCurrency = $this->orderModel->getPaidSalesByPeriod($monthStart, $nextMonthStart);
        $paidOrderCount = 0;
        foreach ($salesByCurrency as $currencySales) {
            $paidOrderCount += (int)$currencySales['order_count'];
        }

        // Get statistics
        $stats = [
            'total_products' => $this->productModel->count(),
            'total_orders' => $this->orderModel->count(),
            'total_users' => $this->userModel->count(),
            'total_categories' => $this->categoryModel->count(),
            'pending_orders' => $this->orderModel->count('status = ?', ['pending']),
            'recent_orders' => $this->orderModel->all('created_at DESC', 5),
            'sales_by_currency' => $salesByCurrency,
            'paid_orders_this_month' => $paidOrderCount,
            'low_stock_threshold' => $lowStockThreshold,
            'low_stock_count' => $this->productModel->countLowStockVariants($lowStockThreshold),
            'low_stock_variants' => $this->productModel->getLowStockVariants($lowStockThreshold, 8)
        ];

        $data = [
            'title' => 'Admin Dashboard',
            'stats' => $stats
        ];

        $this->render('admin/dashboard/index', $data, 'admin_layout');
    }
}
