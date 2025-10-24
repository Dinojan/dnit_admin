<?php
namespace App\Middleware;

class AuthMiddleware {
    public function before($params) {
        session_start();
        
        // Debug: Check session status
        error_log("=== Auth Middleware ===");
        error_log("Session user_id: " . ($_SESSION['user_id'] ?? 'NOT SET'));
        error_log("Session user_role: " . ($_SESSION['user_role'] ?? 'NOT SET'));
        
        if (!isset($_SESSION['user_id'])) {
            error_log("Auth failed: No user_id - redirecting to /admin/login");
            header('Location: /admin/login');
            exit();
        }
    }

    public function after($params) {
        // Optional: Code to run after controller execution
    }
}