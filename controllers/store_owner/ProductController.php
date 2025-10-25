<?php

require_once __DIR__ . "/../../config/Session.php";
require_once __DIR__ . "/../../config/base.php";
require_once __DIR__ . "/../../config/Database.php";
ob_start();

// ? ======================================
// ? Product Controller
// ? ======================================

class ProductController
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
                case 'create_product':
                    $this->create();
                    break;
                case 'update_product':
                    $this->update();
                    break;
                case 'delete_product':
                    $this->delete();
                    break;
                default:
                    break;
            }
        }
    }

    // * ================ Fetch All Products =============== *
    public function index(): array
    {
        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;

        $sql = "SELECT products.*, product_categories.name AS category_name 
        FROM products
        LEFT JOIN product_categories
            ON products.product_category_id = product_categories.id
        WHERE products.user_id = :user_id
        ORDER BY products.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $currentUserId]);
        $products = !empty($stmt) && $stmt->rowCount() > 0 ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        return $products;
    }

    // * ================ Create Product =============== *
    public function create()
    {
        $name = !empty($_POST['name']) ? trim($_POST['name']) : null;
        $productCategoryId = !empty($_POST['product_category_id']) ? trim($_POST['product_category_id']) : null;
        $sku = !empty($_POST['sku']) ? trim($_POST['sku']) : null;
        $description = !empty($_POST['description']) ? trim($_POST['description']) : null;
        $brand = !empty($_POST['brand']) ? trim($_POST['brand']) : null;
        $purchasePrice = !empty($_POST['purchase_price']) ? trim($_POST['purchase_price']) : null;
        $stockQuantity = !empty($_POST['stock_quantity']) ? trim($_POST['stock_quantity']) : null;
        $unit = !empty($_POST['unit']) ? trim($_POST['unit']) : null;
        $status = !empty($_POST['status']) ? trim($_POST['status']) : null;

        $hasError = false;

        if (empty($name)) {
            Session::setFlash('nameError', "*Name is required");
            $hasError = true;
        }

        if (empty($productCategoryId)) {
            Session::setFlash('productCategoryError', "*Product Category is required");
            $hasError = true;
        } else {
            // Check if product category exists
            $sql = "SELECT id FROM product_categories WHERE id=:id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $productCategoryId]);
            if ($stmt->rowCount() == 0) {
                Session::setFlash('productCategoryError', "*Selected Product Category does not exist");
                $hasError = true;
            }
        }

        if (empty($sku)) {
            Session::setFlash('skuError', "*SKU is required");
            $hasError = true;
        }

        if (empty($description)) {
            Session::setFlash('descriptionError', "*Description is required");
            $hasError = true;
        }

        if (empty($brand)) {
            Session::setFlash('brandError', "*Brand is required");
            $hasError = true;
        }

        if (empty($purchasePrice) || !is_numeric($purchasePrice)) {
            Session::setFlash('purchasePriceError', "*Valid Purchase Price is required");
            $hasError = true;
        }

        if (empty($stockQuantity) || !is_numeric($stockQuantity)) {
            Session::setFlash('stockQuantityError', "*Valid Stock Quantity is required");
            $hasError = true;
        }

        if (empty($unit)) {
            Session::setFlash('unitError', "*Unit is required");
            $hasError = true;
        }

        if (empty($status)) {
            Session::setFlash('statusError', "*Status is required");
            $hasError = true;
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/views/store_owner/product/product_create.php");
            die();
        }

        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $createdAt = date('Y-m-d H:i:s');

        $sql = "INSERT INTO products (
            name,
            product_category_id,
            user_id,
            sku,
            description,
            brand,
            purchase_price,
            stock_quantity,
            unit,
            status,
            created_at
         ) 
        VALUES (
            :name,
            :product_category_id,
            :user_id,
            :sku,
            :description,
            :brand,
            :purchase_price,
            :stock_quantity,
            :unit,
            :status,
            :created_at
         )";

        $stmt = $this->conn->prepare($sql);
        $res = $stmt->execute([
            ':name' => $name,
            ':product_category_id' => $productCategoryId,
            ':user_id' => $currentUserId,
            ':sku' => $sku,
            ':description' => $description,
            ':brand' => $brand,
            ':purchase_price' => $purchasePrice,
            ':stock_quantity' => $stockQuantity,
            ':unit' => $unit,
            ':status' => $status,
            ':created_at' => $createdAt
        ]);

        if (!empty($res)) {
            Session::setFlash('success', "Product Created successfully.");
            header("Location: " . BASE_URL . "/views/store_owner/product/product_list.php");
        } else {
            Session::setFlash('fail', "Product cannot be created.");
            header("Location: " . BASE_URL . "/views/store_owner/product/product_list.php");
        }

        die();
    }

    // * ================ Edit Product =============== *
    public function edit($id)
    {
        if (empty($id)) {
            Session::setFlash('fail', "Invalid Product ID");
            header("Location: " . BASE_URL . "/views/store_owner/product/product_list.php");
            die();
        }
        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $sql = "SELECT * FROM products WHERE id=:id AND user_id=:user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id, ':user_id' => $currentUserId]);
        $product = !empty($stmt) ? $stmt->fetch(PDO::FETCH_ASSOC) : null;

        if (empty($product)) {
            Session::setFlash('fail', "Product not found");
            header("Location: " . BASE_URL . "/views/store_owner/product/product_list.php");
            die();
        }

        return $product;
    }

    public function update()
    {

        $id = !empty($_POST['id']) ? trim($_POST['id']) : null;
        if (empty($id)) {
            Session::setFlash('fail', "Invalid Category ID");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
            die();
        }
        
        $name = !empty($_POST['name']) ? trim($_POST['name']) : null;
        $productCategoryId = !empty($_POST['product_category_id']) ? trim($_POST['product_category_id']) : null;
        $sku = !empty($_POST['sku']) ? trim($_POST['sku']) : null;
        $description = !empty($_POST['description']) ? trim($_POST['description']) : null;
        $brand = !empty($_POST['brand']) ? trim($_POST['brand']) : null;
        $purchasePrice = !empty($_POST['purchase_price']) ? trim($_POST['purchase_price']) : null;
        $stockQuantity = !empty($_POST['stock_quantity']) ? trim($_POST['stock_quantity']) : null;
        $unit = !empty($_POST['unit']) ? trim($_POST['unit']) : null;
        $status = !empty($_POST['status']) ? trim($_POST['status']) : null;

        $hasError = false;

        if (empty($name)) {
            Session::setFlash('nameError', "*Name is required");
            $hasError = true;
        }

        if (empty($productCategoryId)) {
            Session::setFlash('productCategoryError', "*Product Category is required");
            $hasError = true;
        } else {
            // Check if product category exists
            $sql = "SELECT id FROM product_categories WHERE id=:id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $productCategoryId]);
            if ($stmt->rowCount() == 0) {
                Session::setFlash('productCategoryError', "*Selected Product Category does not exist");
                $hasError = true;
            }
        }

        if (empty($sku)) {
            Session::setFlash('skuError', "*SKU is required");
            $hasError = true;
        }

        if (empty($description)) {
            Session::setFlash('descriptionError', "*Description is required");
            $hasError = true;
        }

        if (empty($brand)) {
            Session::setFlash('brandError', "*Brand is required");
            $hasError = true;
        }

        if (empty($purchasePrice) || !is_numeric($purchasePrice)) {
            Session::setFlash('purchasePriceError', "*Valid Purchase Price is required");
            $hasError = true;
        }

        if (empty($stockQuantity) || !is_numeric($stockQuantity)) {
            Session::setFlash('stockQuantityError', "*Valid Stock Quantity is required");
            $hasError = true;
        }

        if (empty($unit)) {
            Session::setFlash('unitError', "*Unit is required");
            $hasError = true;
        }

        if (empty($status)) {
            Session::setFlash('statusError', "*Status is required");
            $hasError = true;
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/views/store_owner/product/product_create.php");
            die();
        }

        $currentDate = date('Y-m-d H:i:s');
        $sql = "UPDATE products SET
                name=:name,
                product_category_id=:product_category_id,
                sku=:sku,
                description=:description,
                brand=:brand,
                purchase_price=:purchase_price,
                stock_quantity=:stock_quantity,
                unit=:unit,
                status=:status,
                updated_at=:updated_at
            WHERE id=:id";

        $stmt = $this->conn->prepare($sql);
        $res = $stmt->execute([
            ':name' => $name,
            ':product_category_id' => $productCategoryId,
            ':sku' => $sku,
            ':description' => $description,
            ':brand' => $brand,
            ':purchase_price' => $purchasePrice,
            ':stock_quantity' => $stockQuantity,
            ':unit' => $unit,
            ':status' => $status,
            ':updated_at' => $currentDate,
            ':id' => $id
        ]);

        if (!empty($res)) {
            Session::setFlash('success', "Product Updated successfully.");
            header("Location: " . BASE_URL . "/views/store_owner/product/product_list.php");
        } else {
            Session::setFlash('fail', "Product cannot be updated.");
            header("Location: " . BASE_URL . "/views/store_owner/product/product_list.php");
        }

        die();
    }

    // * ================ Delete Product =============== *
    public function delete()
    {
        $id = !empty($_POST['id']) ? $_POST['id'] : null;

        if (empty($id)) {
            Session::setFlash('fail', "Invalid Product ID");
            die();
        }

        $sql = "DELETE FROM products WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([':id' => $id]);

        if (!empty($result)) {
            Session::setFlash('success', "Product deleted successfully");
        } else {
            Session::setFlash('fail', "Failed to delete the product");
        }

        header("Location: " . BASE_URL . "/views/store_owner/product/product_list.php");
        die();
    }
}

new ProductController();
