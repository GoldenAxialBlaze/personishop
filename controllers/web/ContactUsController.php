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

    // * ================ Contact Us Form Submission Functionality =============== *
    public function submitContact()
    {
        // Contact Us form submission functionality to be implemented
    }
}

new ContactUsController();
