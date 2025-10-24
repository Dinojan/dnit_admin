<?php
namespace App\Controllers\Auth;

use App\Core\Controller;

class LoginController extends Controller {
    
    public function showLoginForm() {
        // Check if already logged in
        if ($this->isLoggedIn()) {
            $this->redirect('/admin/dashboard');
            return;
        }
        
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Admin Login</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 400px; margin: 100px auto; padding: 20px; }
                .login-form { background: #f9f9f9; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .form-group { margin-bottom: 15px; }
                label { display: block; margin-bottom: 5px; font-weight: bold; }
                input[type="text"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
                button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
                button:hover { background: #0056b3; }
                .error { color: red; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class="login-form">
                <h1>Admin Login</h1>
                <form method="POST" action="/admin/login">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit">Login</button>
                </form>
                ' . (isset($_GET['error']) ? '<div class="error">Invalid credentials. Please try again.</div>' : '') . '
                <p style="margin-top: 15px;"><a href="/">← Back to Home</a></p>
            </div>
        </body>
        </html>';
    }
    
    public function login() {
        // Check if already logged in
        if ($this->isLoggedIn()) {
            $this->redirect('/admin/dashboard');
            return;
        }
        
        $username = $this->input('username');
        $password = $this->input('password');
        
        // Simple authentication (replace with your actual authentication logic)
        if ($this->authenticate($username, $password)) {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_role'] = 'admin';
            $_SESSION['username'] = $username;
            $this->redirect('/admin/dashboard');
        } else {
            $this->redirect('/admin/login?error=1');
        }
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('/admin/login');
    }
    
    private function authenticate($username, $password) {
        // Replace this with your actual authentication logic
        return $username === 'admin' && $password === 'password';
    }
    
    private function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
}