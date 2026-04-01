<?php

require_once "../config/database.php";

class OrderController {

    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // 📦 Créer une commande
    public function create(){

        if(!isset($_SESSION['user'])){
            header("Location: index.php?page=login");
            exit;
        }

        // récupérer menu_id depuis le lien
        $menu_id = $_GET['menu_id'] ?? null;

        if(!$menu_id){
            die("Aucun menu sélectionné");
        }

        if($_POST){

            $user_id = $_SESSION['user']['id'];
            $address = $_POST['address'];
            $time = $_POST['time'];
            $quantity = $_POST['quantity'];

            // 1. créer la commande
            $sql = "INSERT INTO orders (user_id, address, delivery_time, status)
                    VALUES (?, ?, ?, ?)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $user_id,
                $address,
                $time,
                "pending"
            ]);

            $order_id = $this->conn->lastInsertId();

            // 2. récupérer prix menu
            $sqlMenu = "SELECT price FROM menus WHERE id = ?";
            $stmtMenu = $this->conn->prepare($sqlMenu);
            $stmtMenu->execute([$menu_id]);
            $menu = $stmtMenu->fetch(PDO::FETCH_ASSOC);

            if(!$menu){
                die("Menu introuvable");
            }

            // 3. ajouter dans order_items
            $sqlItem = "INSERT INTO order_items (order_id, menu_id, quantity, price)
                        VALUES (?, ?, ?, ?)";

            $stmtItem = $this->conn->prepare($sqlItem);
            $stmtItem->execute([
                $order_id,
                $menu_id,
                $quantity,
                $menu['price']
            ]);

            echo "<div class='alert alert-success text-center'>
                    Commande envoyée ✔
                  </div>";
        }

        require "../app/views/order_form.php";
    }

    // 🚚 livrer commande
    public function deliver(){

        if(!isset($_GET['id'])) return;

        $sql = "UPDATE orders SET status = 'delivered' WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$_GET['id']]);

        header("Location: index.php?page=home");
    }

    // 📦 commandes user
    public function myOrders(){

        if(!isset($_SESSION['user'])){
            header("Location: index.php?page=login");
            exit;
        }

        $user_id = $_SESSION['user']['id'];

        $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user_id]);

        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require "../app/views/my_orders.php";
    }

    // 👨‍💼 employé
    public function employeeOrders(){

        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employe'){
            header("Location: index.php?page=home");
            exit;
        }

        $sql = "SELECT * FROM orders ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require "../app/views/employee_orders.php";
    }

    // 🚚 update status
    public function updateStatus(){

        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employe'){
            header("Location: index.php?page=home");
            exit;
        }

        if(isset($_GET['id'])){

            $sql = "UPDATE orders SET status = 'delivered' WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$_GET['id']]);
        }

        header("Location: index.php?page=employee_orders");
    }
}