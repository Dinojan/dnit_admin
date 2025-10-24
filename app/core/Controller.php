<?php
namespace App\Core;
use App\Helper\View;

class Controller {
    
    protected function view($view, $data = [])
    {
       View::render($view, $data);
    }
    
    protected function redirect($url) {
        header("Location: {$url}");
        exit();
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit();
    }
    
    protected function input($key = null, $default = null) {
        if ($key === null) {
            return array_merge($_GET, $_POST);
        }
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}