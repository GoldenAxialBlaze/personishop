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

    // * ================ Fetch All Products =============== *
    public function index()
    {
        // Fetch all products functionality to be implemented
    }

    // * ================ Create Product =============== *
    public function create()
    {
        // Create product functionality to be implemented
    }

    // * ================ Edit Product =============== *
    public function edit($id)
    {
        // Edit product functionality to be implemented
    }

    // * ================ Update Product =============== *
    public function update()
    {
        // Update product functionality to be implemented
    }

    // * ================ Delete Product =============== *
    public function delete()
    {
        // Delete product functionality to be implemented
    }
}

new ProductController();
