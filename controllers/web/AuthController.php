<?php

require_once __DIR__ . "/../../config/Session.php";
require_once __DIR__ . "/../../config/base.php";
require_once __DIR__ . "/../../config/Database.php";
ob_start();

// ? ======================================
// ? Auth Controller
// ? ======================================

class AuthController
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
                case 'register':
                    $this->register();
                    break;
                case 'login':
                    $this->login();
                    break;
                case 'logout':
                    $this->logout();
                    break;
                default:
                    break;
            }
        }
    }

    // * ================ Register Functionality =============== *
    public function register()
    {
        $firstName = !empty($_POST['first_name']) ? trim($_POST['first_name']) : null;
        $lastName = !empty($_POST['last_name']) ? trim($_POST['last_name']) : null;
        $email = !empty($_POST['email']) ? trim($_POST['email']) : null;
        $password = !empty($_POST['password']) ? trim($_POST['password']) : null;
        $confirmPassword = !empty($_POST['confirm_password']) ? trim($_POST['confirm_password']) : null;

        $hasError = false;

        if (empty($firstName)) {
            Session::setFlash('firstNameError', "*First name is required");
            $hasError = true;
        }

        if (empty($lastName)) {
            Session::setFlash('lastNameError', "*Last name is required");
            $hasError = true;
        }

        if (empty($email)) {
            Session::setFlash('emailError', "*Email is required");
            $hasError = true;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::setFlash('emailError', "*Invalid email format");
            $hasError = true;
        }

        if (empty($password)) {
            Session::setFlash('passwordError', "*Password is required");
            $hasError = true;
        } elseif (strlen($password) < 6) {
            Session::setFlash('passwordError', "*Password must be at least 6 characters");
            $hasError = true;
        }

        if (empty($confirmPassword)) {
            Session::setFlash('confirmPasswordError', "*Confirm password is required");
            $hasError = true;
        } elseif ($password !== $confirmPassword) {
            Session::setFlash('confirmPasswordError', "*Passwords do not match");
            $hasError = true;
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/register.php");
            die();
        }

        // Check if email already exists
        $sql = "SELECT id FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = !empty($stmt) ? $stmt->fetch(PDO::FETCH_ASSOC) : null;

        if (!empty($user['id'])) {
            Session::setFlash('fail', "Email already exists");
            header("Location: " . BASE_URL . "/register.php");
            die();
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $status = 'Active';
        $createdAt = date('Y-m-d H:i:s');

        $sql = "INSERT INTO users (first_name, last_name, email, password, status, created_at) VALUES (:first_name, :last_name, :email, :password,:status, :created_at)";
        $stmt = $this->conn->prepare($sql);
        $res = $stmt->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':email' => $email,
            ':password' => $hashed,
            ':status' => $status,
            ':created_at' => $createdAt
        ]);

        if (!empty($res)) {
            Session::setFlash('success', "Registration successful. Please log in.");
            header("Location: " . BASE_URL . "/login.php");
        } else {
            Session::setFlash('fail', "Registration failed. Please try again.");
            header("Location: " . BASE_URL . "/register.php");
        }

        die();
    }

    // * ================ Login Functionality =============== *
    public function login()
    {
        $email = !empty($_POST['email']) ? trim($_POST['email']) : null;
        $password = !empty($_POST['password']) ? trim($_POST['password']) : null;

        $hasError = false;

        if (empty($email)) {
            Session::setFlash('emailError', "*Email is required");
            $hasError = true;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::setFlash('emailError', "*Invalid email format");
            $hasError = true;
        }

        if (empty($password)) {
            Session::setFlash('passwordError', "*Password is required");
            $hasError = true;
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/login.php");
            die();
        }

        // Check if the user exists with the provided email
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = !empty($stmt) ? $stmt->fetch(PDO::FETCH_ASSOC) : null;

        if (empty($user['id'])) {
            Session::setFlash('fail', "The Email is not registered with us");
            header("Location: " . BASE_URL . "/login.php");
            die();
        }

        // Verify password
        $isVerified = password_verify($password, $user['password']);
        if (!$isVerified) {
            Session::setFlash('fail', "Invalid Credentials");
            header("Location: " . BASE_URL . "/login.php");
            die();
        }

        // Check if user is active
        $userStatus = !empty($user['status']) ? $user['status'] : null;
        if ($userStatus !== 'Active') {
            Session::setFlash('fail', "Your account is Inactive. Please contact admin.");
            header("Location: " . BASE_URL . "/login.php");
            die();
        }

        // Store user in session
        $userId = !empty($user['id']) ? $user['id'] : null;
        $userFirstName = !empty($user['first_name']) ? $user['first_name'] : null;
        $userLastName = !empty($user['last_name']) ? $user['last_name'] : null;
        $userEmail = !empty($user['email']) ? $user['email'] : null;

        $_SESSION['user'] = [
            'id' =>  $userId,
            'name' => $userFirstName . ' ' . $userLastName,
            'email' => $userEmail
        ];

        header("Location: " . BASE_URL . "/views/store_owner/dashboard/index.php");
        die();
    }

    // * ================ Logout Functionality =============== *
    public function logout()
    {
        Session::destroy();
        header("Location: " . BASE_URL . "/login.php");
        die();
    }
}

new AuthController();
