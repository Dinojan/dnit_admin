<?php
namespace App\Core;

use PDO;
use PDOException;

class Model {
    protected $db;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $config = require '../config/database.php';
        
        try {
            $this->db = new PDO(
                "mysql:host={$config['host']};dbname={$config['database']}",
                $config['username'],
                $config['password']
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }
}