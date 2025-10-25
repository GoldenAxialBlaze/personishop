<?php

require_once __DIR__ . "/../../config/Session.php";
require_once __DIR__ . "/../../config/base.php";
require_once __DIR__ . "/../../config/Database.php";
ob_start();

// ? ======================================
// ? Settings Controller
// ? ======================================

class SettingsController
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
                case 'change_password':
                    $this->changePassword();
                    break;
                default:
                    break;
            }
        }
    }

    // * ================ Change User Password =============== *
    public function changePassword(): array
    {
        $userId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;

        if (empty($userId)) {
            Session::setFlash('fail', "Please login to continue");
            header("Location: " . BASE_URL . "/views/web/login.php");
            die();
        }

        $oldPassword = !empty($_POST['old_password']) ? $_POST['old_password'] : null;
        $newPassword = !empty($_POST['new_password']) ? $_POST['new_password'] : null;
        $confirmPassword = !empty($_POST['confirm_password']) ? $_POST['confirm_password'] : null;

        $hasError = false;

        if (empty($oldPassword)) {
            Session::setFlash('oldPasswordError', "*Old password is required");
            $hasError = true;
        } else {
            // Verify old password
            $sql = "SELECT password FROM users WHERE id=:id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!password_verify($oldPassword, $user['password'])) {
                Session::setFlash('oldPasswordError', "*Old password is incorrect");
                $hasError = true;
            }
        }

        if (empty($newPassword)) {
            Session::setFlash('newPasswordError', "*New password is required");
            $hasError = true;
        }

        if (empty($confirmPassword)) {
            Session::setFlash('confirmPasswordError', "*Confirm password is required");
            $hasError = true;
        } elseif ($newPassword !== $confirmPassword) {
            Session::setFlash('confirmPasswordError', "*Passwords do not match");
            $hasError = true;
        }
        if ($hasError) {
            header("Location: " . BASE_URL . "/views/store_owner/settings/change_password.php");
            die();
        }

        // Update password  
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $sql = "UPDATE users SET password=:password WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([':password' => $hashedPassword, ':id' => $userId]);

        if (!empty($result)) {
            Session::setFlash('success', "Password changed successfully");
        } else {
            Session::setFlash('fail', "Failed to change password");
        }

        header("Location: " . BASE_URL . "/views/store_owner/settings/change_password.php");
        die();
    }

    // * ================ Fetch Notifications =============== *
    public function fetchNotifications()
    {
        $currentUserId = !empty($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        $sql = "SELECT * FROM notifications WHERE user_id=:user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $currentUserId]);
        $notifications = !empty($stmt) && $stmt->rowCount() > 0 ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

        return $notifications;
    }
}

new SettingsController();
