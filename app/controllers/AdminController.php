<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Dashboard.php';

class AdminController extends Controller {
    private $dashboardModel;

    public function __construct() {
        $this->dashboardModel = new Dashboard();
    }

    public function dashboard() {
        requireAdmin();

        $totalCategories = $this->dashboardModel->countCategories();
        $totalProducts = $this->dashboardModel->countProducts();
        $totalVariants = $this->dashboardModel->countVariants();
        $totalCustomers = $this->dashboardModel->countCustomers();
        $totalOrders = $this->dashboardModel->countOrders();
        $pendingOrders = $this->dashboardModel->totalPendingOrders();
        $totalRevenue = $this->dashboardModel->totalRevenue();
        $latestOrders = $this->dashboardModel->latestOrders();
        $topSellingProducts = $this->dashboardModel->topSellingProducts();

        $this->view('admin/dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalVariants',
            'totalCustomers',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'latestOrders',
            'topSellingProducts'
        ));
    }
}