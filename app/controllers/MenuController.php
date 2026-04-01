<?php

require_once "../config/database.php";

class MenuController {

    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // 🍔 AFFICHER MENU
    public function index(){

        $sql = "SELECT * FROM menus";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        // 📦 on récupère tous les menus
        $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 📄 on envoie vers la vue
        require "../app/views/menu.php";
    }

    // (optionnel futur) voir détail menu
    public function show(){

        if(!isset($_GET['id'])) return;

        $sql = "SELECT * FROM menus WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$_GET['id']]);

        $menu = $stmt->fetch(PDO::FETCH_ASSOC);

        require "../app/views/menu_detail.php";
    }
}