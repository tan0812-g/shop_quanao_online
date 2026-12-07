<?php
require_once __DIR__ . '/../core/Database.php';

class BaseModel {
    protected $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }
}