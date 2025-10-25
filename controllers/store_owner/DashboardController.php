<?php

require_once __DIR__ . "/../../config/Session.php";
require_once __DIR__ . "/../../config/base.php";
require_once __DIR__ . "/../../config/Database.php";
ob_start();

// ? ======================================
// ? Dashboard Controller
// ? ======================================

class DashboardController
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
        $this->handleRequest();
    }

    // * ================ Request Handler =============== *
    private function handleRequest()
    {
        $action = !empty($_POST['action']) ? $_POST['action'] : null;
        if (!empty($action)) {
            switch ($action) {
                default:
                    break;
            }
        }
    }

    // * ================ Dashboard Data =============== *
    public function index()
    {

        // Total Active Products
        $activeProductQuery = "SELECT COUNT(*) as total_active_products FROM products WHERE status = 'active'";
        $stmt = $this->conn->prepare($activeProductQuery);
        $stmt->execute();
        $activeProductRes = !empty($stmt) ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
        $totalActiveProducts = !empty($activeProductRes['total_active_products']) ? $activeProductRes['total_active_products'] : 0;

        // Total Items Sold
        $totalItemsSoldQuery = "SELECT SUM(quantity) as total_items_sold FROM sales";
        $stmt = $this->conn->prepare($totalItemsSoldQuery);
        $stmt->execute();
        $totalItemsSoldRes = !empty($stmt) ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
        $totalItemsSold = !empty($totalItemsSoldRes['total_items_sold']) ? $totalItemsSoldRes['total_items_sold'] : 0;

        // Total Revenue
        $totalRevenueQuery = "SELECT SUM(sold_price) as total_revenue FROM sales";
        $stmt = $this->conn->prepare($totalRevenueQuery);
        $stmt->execute();
        $totalRevenueRes = !empty($stmt) ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
        $totalRevenue = !empty($totalRevenueRes['total_revenue']) ? $totalRevenueRes['total_revenue'] : 0;

        return [
            'total_active_products' => $totalActiveProducts,
            'total_items_sold' => $totalItemsSold,
            'total_revenue' => $totalRevenue
        ];
    }
}

new DashboardController();
