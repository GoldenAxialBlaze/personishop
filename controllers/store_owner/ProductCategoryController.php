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

    // * ================ Fetch All Product Categories =============== *
    public function index()
    {
        // Fetch all product categories functionality to be implemented
    }

    // * ================ Create Product Category =============== *
    public function create()
    {
        // Create product category functionality to be implemented
    }

    // * ================ Edit Product Category =============== *
    public function edit($id)
    {
        // Edit product category functionality to be implemented
    }

    // * ================ Update Product Category =============== *
    public function update()
    {
        // Update product category functionality to be implemented
    }

    // * ================ Delete Product Category =============== *
    public function delete()
    {
        // Delete product category functionality to be implemented
    }
}

new ProductCategoryController();
