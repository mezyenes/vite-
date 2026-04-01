<?php

require_once "../config/database.php";

class HomeController {

    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // 🏠 PAGE HOME
    public function index(){

        // ⭐ récupérer les avis clients + nom user
        $sql = "SELECT r.*, u.name 
                FROM reviews r
                JOIN users u ON r.user_id = u.id
                ORDER BY r.id DESC";

        $stmt = $this->conn->query($sql);
        $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 📄 charger vue
        require "../app/views/home.php";
    }
}