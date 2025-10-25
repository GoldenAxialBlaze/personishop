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

    public function __construct()
    {
        // Database connection
        // Request handler
    }

    // * ================ Request Handler =============== *
    private function handleRequest()
    {
        // Request handling logic
    }

    // * ================ Change User Password =============== *
    public function changePassword()
    {
        // Change user password functionality to be implemented
    }

    // * ================ Fetch Notifications =============== *
    public function fetchNotifications()
    {
        // Fetch notifications functionality to be implemented
    }
}

new SettingsController();
