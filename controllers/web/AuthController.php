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

    // * ================ Register Functionality =============== *
    public function register()
    {
        // Register functionality to be implemented
    }

    // * ================ Login Functionality =============== *
    public function login()
    {
        // Login functionality to be implemented
    }

    // * ================ Logout Functionality =============== *
    public function logout()
    {
        // Logout functionality to be implemented
    }
}

new AuthController();
