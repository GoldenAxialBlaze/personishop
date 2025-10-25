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

    // * ================ Dashboard Data =============== *
    public function index()
    {
        // Total Active Products

        // Total Items Sold

        // Total Revenue
    }
}

new DashboardController();
