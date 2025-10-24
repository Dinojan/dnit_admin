<?php
namespace App\Middleware;

class BackendPermissionMiddleware {
    public function before($params) {
        session_start();
        
        // Debug: Check session status
        error_log("=== Backend Permission Middleware ===");
        error_log("Session user_role: " . ($_SESSION['user_role'] ?? 'NOT SET'));
        
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            error_log("Permission failed: Not admin - redirecting to /admin/login");
            header('Location: /admin/login');
            exit();
        }
    }
}