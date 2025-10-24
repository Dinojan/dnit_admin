<?php 
namespace App\Helper;
class Auth {
    // isLoggedIn function to check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    // redirect function to redirect to login or dashboard
    public static function redirect() {
        if(self::isLoggedIn()) {
            return '/admin/dashboard';
        } else {
            return '/login';
        }
    }
}