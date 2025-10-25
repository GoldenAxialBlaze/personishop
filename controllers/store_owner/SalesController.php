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

    // * ================ Fetch All Sales =============== *
    public function index()
    {
        // Fetch all sales functionality to be implemented
    }

    // * ================ Sales Submission =============== *
    public function salesCharge()
    {
        // Sales submission functionality to be implemented
    }
}

new SalesController();
