<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Helper\Auth;
use App\Core\Router;

class HomeController extends Controller {

     public function __construct() {
       // check login status
       if(!Auth::isLoggedIn()) {
            Router::name('admin.login');
       } 
    }
    
    public function index() {
        $data = [
            'title' => 'Welcome to DNI DBR'
        ];
        $this->view('admin.dashboard.index', $data);
    }
    
    public function about() {
        $data = [
            'title' => 'About Us - DNI DBR'
        ];
        $this->view('home/about', $data);
    }
    
    public function contact() {
        $data = [
            'title' => 'Contact Us'
        ];
        $this->view('home/contact', $data);
    }
    
    public function test() {
        $data = [
            'title' => 'Test Page'
        ];
        $this->view('home/test', $data);
    }
}