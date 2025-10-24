<?php
namespace App\Middleware;

class GuestMiddleware {
    public function before($params) {
        session_start();
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit();
        }
    }
}