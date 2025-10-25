<?php

require_once __DIR__ . "/../../config/Session.php";
require_once __DIR__ . "/../../config/base.php";
require_once __DIR__ . "/../../config/Database.php";
ob_start();

// ? ======================================
// ? Sales Controller
// ? ======================================

class SalesController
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
                case 'sales_charge':
                    $this->salesCharge();
                    break;
                default:
                    break;
            }
        }
    }

    // * ================ Fetch All Sales =============== *
    public function index()
    {
        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $sql = "SELECT sales.*, products.name AS product_name FROM sales
                JOIN products ON sales.product_id = products.id
                WHERE sales.user_id = :user_id
                ORDER BY sales.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $currentUserId]);
        $sales = !empty($stmt) && $stmt->rowCount() > 0 ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        return $sales;
    }

    // * ================ Sales Submission =============== *
    public function salesCharge()
    {
        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $product_id  = !empty($_POST['product_id']) ? trim($_POST['product_id']) : null;
        $soldPrice = !empty($_POST['sold_price']) ? trim($_POST['sold_price']) : null;
        $quantity = !empty($_POST['quantity']) ? trim($_POST['quantity']) : null;

        $hasError = false;

        if (empty($product_id)) {
            Session::setFlash('productIdError', "*Please select a product");
            $hasError = true;
        } else {
            // Check if product exists
            $sql = "SELECT * FROM products WHERE id = :product_id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':product_id' => $product_id]);
            if ($stmt->rowCount() == 0) {
                Session::setFlash('productIdError', "*Selected product does not exist");
                $hasError = true;
            } else {
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($product['status'] == 'Inactive') {
                    Session::setFlash('productIdError', "*Selected product is inactive");
                    $hasError = true;
                }
            }
        }

        if (empty($soldPrice)) {
            Session::setFlash('sellingPriceError', "*Price is required");
            $hasError = true;
        }

        if (empty($quantity)) {
            Session::setFlash('quantityError', "*Quantity is required");
            $hasError = true;
        } else {
            // Check if enough stock is available
            $sql = "SELECT stock_quantity FROM products WHERE id = :product_id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':product_id' => $product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($product && $quantity > $product['stock_quantity']) {
                Session::setFlash('quantityError', "*Insufficient stock, only " . $product['stock_quantity'] . " items left");
                $hasError = true;
            }
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/views/store_owner/sales/sales_charge.php");
            die();
        }

        $createdAt = date('Y-m-d H:i:s');

        $sql = "INSERT INTO sales (product_id, user_id, sold_price, quantity, created_at) VALUES (:product_id, :user_id, :sold_price, :quantity, :created_at)";
        $stmt = $this->conn->prepare($sql);
        $res = $stmt->execute([
            ':product_id' => $product_id,
            ':user_id' => $currentUserId,
            ':sold_price' => $soldPrice,
            ':quantity' => $quantity,
            ':created_at' => $createdAt
        ]);

        if (!empty($res)) {

            // Decrease the product stock
            $newStockQuantity = $product['stock_quantity'] - $quantity;
            $sqlUpdateStock = "UPDATE products SET stock_quantity = :newQuantity WHERE id = :product_id";
            $stmtUpdateStock = $this->conn->prepare($sqlUpdateStock);
            $stmtUpdateStock->execute([
                ':newQuantity' => $newStockQuantity,
                ':product_id' => $product_id
            ]);

            // If the stock_quantity goes below 5 then create a notification
            $sqlCheckStock = "SELECT name, stock_quantity FROM products WHERE id = :product_id";
            $stmtCheckStock = $this->conn->prepare($sqlCheckStock);
            $stmtCheckStock->execute([':product_id' => $product_id]);
            $product = $stmtCheckStock->fetch(PDO::FETCH_ASSOC);
            $productName = !empty($product['name']) ? $product['name'] : '----';

            if ($product && !empty($product['stock_quantity']) && $product['stock_quantity'] <= 5) {
                $sqlNotification = "INSERT INTO notifications (user_id, message, created_at) VALUES ( :user_id,  :message, :created_at)";
                $stmtNotification = $this->conn->prepare($sqlNotification);
                $stmtNotification->execute([
                    ':user_id' => $currentUserId,
                    ':message' => "Product {$productName} is about to be out of stock.",
                    ':created_at' => $createdAt
                ]);
            }

            Session::setFlash('success', "Sales done successfully.");
            header("Location: " . BASE_URL . "/views/store_owner/sales/sales_list.php");
        } else {
            Session::setFlash('fail', "Sales failed.");
            header("Location: " . BASE_URL . "/views/store_owner/sales/sales_list.php");
        }

        die();
    }
}

new SalesController();
