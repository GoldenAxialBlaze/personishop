<?php

require_once __DIR__ . "/../../config/Session.php";
require_once __DIR__ . "/../../config/base.php";
require_once __DIR__ . "/../../config/Database.php";
ob_start();

// ? ======================================
// ? Contact Us Controller
// ? ======================================

class ContactUsController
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
                case 'submit_contact':
                    $this->submitContact();
                    break;
                default:
                    break;
            }
        }
    }

    // * ================ Contact Us Form Submission Functionality =============== *
    public function submitContact()
    {
        $name = !empty($_POST['name']) ? trim($_POST['name']) : null;
        $email = !empty($_POST['email']) ? trim($_POST['email']) : null;
        $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : null;
        $subject = !empty($_POST['subject']) ? trim($_POST['subject']) : null;
        $message = !empty($_POST['message']) ? trim($_POST['message']) : null;

        $hasError = false;

        if (empty($name)) {
            Session::setFlash('nameError', "*Name is required");
            $hasError = true;
        }

        if (empty($email)) {
            Session::setFlash('emailError', "*Email is required");
            $hasError = true;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::setFlash('emailError', "*Invalid email format");
            $hasError = true;
        }

        if (empty($phone)) {
            Session::setFlash('phoneError', "*Phone number is required");
            $hasError = true;
        } else if (!preg_match('/^[0-9+\-\s]+$/', $phone)) {
            Session::setFlash('phoneError', "*Invalid phone number format");
            $hasError = true;
        }

        if (empty($subject)) {
            Session::setFlash('subjectError', "*Subject is required");
            $hasError = true;
        }

        if (empty($message)) {
            Session::setFlash('messageError', "*Message is required");
            $hasError = true;
        }

        if ($hasError) {
            header("Location: " . BASE_URL . "/index.php");
            die();
        }

        $createdAt = date('Y-m-d H:i:s');

        $sql = "INSERT INTO contact_messages (name, email, phone, subject, message, created_at) VALUES (:name, :email, :phone, :subject, :message, :created_at)";
        $stmt = $this->conn->prepare($sql);
        $res = $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':subject' => $subject,
            ':message' => $message,
            ':created_at' => $createdAt
        ]);

        if (!empty($res)) {
            Session::setFlash('success', "Form submitted successfully.");
            header("Location: " . BASE_URL . "/index.php");
        } else {
            Session::setFlash('fail', "Form submission failed. Please try again.");
            header("Location: " . BASE_URL . "/index.php");
        }

        die();
    }
}

new ContactUsController();
