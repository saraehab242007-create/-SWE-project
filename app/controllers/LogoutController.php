<?php

class LogoutController
{
    public function index()
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Clear session data
        $_SESSION = [];

        // Destroy session
        session_destroy();

        // Redirect to Home page
        header('Location: /my-app/views/home/index.php');
        exit;
    }
}