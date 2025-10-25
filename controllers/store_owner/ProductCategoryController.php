<?php

require_once __DIR__ . "/../../config/Session.php";
require_once __DIR__ . "/../../config/base.php";
require_once __DIR__ . "/../../config/Database.php";
ob_start();

// ? ======================================
// ? Product Category Controller
// ? ======================================

class ProductCategoryController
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
                case 'create_product_category':
                    $this->create();
                    break;
                case 'update_product_category':
                    $this->update();
                    break;
                case 'delete_product_category':
                    $this->delete();
                    break;
                default:
                    break;
            }
        }
    }

    // * ================ Fetch All Product Categories =============== *
    public function index()
    {
        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $sql = "SELECT * FROM product_categories WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $currentUserId]);
        $productCategories = !empty($stmt) && $stmt->rowCount() > 0 ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        return $productCategories;
    }

    // * ================ Create Product Category =============== *
    public function create()
    {
        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $name = !empty($_POST['name']) ? trim($_POST['name']) : null;
        $status = !empty($_POST['status']) ? trim($_POST['status']) : null;

        $hasError = false;

        if (empty($name)) {
            Session::setFlash('nameError', "*Name is required");
            $hasError = true;
        }

        if (empty($status)) {
            Session::setFlash('statusError', "*Status is required");
            $hasError = true;
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_create.php");
            die();
        }

        $createdAt = date('Y-m-d H:i:s');

        $sql = "INSERT INTO product_categories (user_id,name, status, created_at) VALUES (:user_id,:name, :status, :created_at)";
        $stmt = $this->conn->prepare($sql);
        $res = $stmt->execute([
            ':user_id' => $currentUserId,
            ':name' => $name,
            ':status' => $status,
            ':created_at' => $createdAt
        ]);

        if (!empty($res)) {
            Session::setFlash('success', "Category Created successfully.");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
        } else {
            Session::setFlash('fail', "Category cannot be created.");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
        }

        die();
    }

    // * ================ Edit Product Category =============== *
    public function edit($id)
    {
        if (empty($id)) {
            Session::setFlash('fail', "Invalid Category ID");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
            die();
        }

        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;

        $sql = "SELECT * FROM product_categories WHERE id=:id AND user_id=:user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id, ':user_id' => $currentUserId]);
        $productCategory = !empty($stmt) ? $stmt->fetch(PDO::FETCH_ASSOC) : null;

        if (empty($productCategory)) {
            Session::setFlash('fail', "Prioduct Category not found");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
            die();
        }

        return $productCategory;
    }

    // * ================ Update Product Category =============== *
    public function update()
    {
        $id = !empty($_POST['id']) ? trim($_POST['id']) : null;
        if (empty($id)) {
            Session::setFlash('fail', "Invalid Category ID");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
            die();
        }

        $name = !empty($_POST['name']) ? trim($_POST['name']) : null;
        $status = !empty($_POST['status']) ? trim($_POST['status']) : null;

        $hasError = false;

        if (empty($name)) {
            Session::setFlash('nameError', "*Name is required");
            $hasError = true;
        }

        if (empty($status)) {
            Session::setFlash('statusError', "*Status is required");
            $hasError = true;
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_edit.php");
            die();
        }

        $currentDate = date('Y-m-d H:i:s');
        $sql = "UPDATE product_categories SET name=:name, status=:status, updated_at=:updated_at WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $res = $stmt->execute([
            ':name' => $name,
            ':status' => $status,
            ':updated_at' => $currentDate,
            ':id' => $id
        ]);

        if (!empty($res)) {
            Session::setFlash('success', "Category Updated successfully.");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
        } else {
            Session::setFlash('fail', "Category cannot be updated.");
            header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
        }

        die();
    }

    // * ================ Delete Product Category =============== *
    public function delete()
    {
        $id = !empty($_POST['id']) ? $_POST['id'] : null;

        if (empty($id)) {
            Session::setFlash('fail', "Invalid Category ID");
            die();
        }

        $sql = "DELETE FROM product_categories WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([':id' => $id]);

        if (!empty($result)) {
            Session::setFlash('success', "Category deleted successfully");
        } else {
            Session::setFlash('fail', "Failed to delete category");
        }

        header("Location: " . BASE_URL . "/views/store_owner/product_category/product_category_list.php");
        die();
    }
}

new ProductCategoryController();
