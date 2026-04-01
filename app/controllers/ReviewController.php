<?php

require_once "../config/database.php";

class ReviewController {

    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // 📄 AFFICHER FORMULAIRE
    public function form(){

        if(!isset($_SESSION['user'])){
            header("Location: index.php?page=login");
            exit;
        }

        if(!isset($_GET['order_id'])){
            header("Location: index.php?page=my_orders");
            exit;
        }

        $order_id = $_GET['order_id'];

        // 🔒 vérifier commande + livrée
        $sql = "SELECT * FROM orders 
                WHERE id = ? 
                AND user_id = ? 
                AND status = 'delivered'";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$order_id, $_SESSION['user']['id']]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$order){
            echo "❌ Accès refusé";
            exit;
        }

        require "../app/views/review_form.php";
    }

    // ⭐ ENREGISTRER AVIS
    public function add(){

        if(!isset($_SESSION['user'])){
            header("Location: index.php?page=login");
            exit;
        }

        if($_POST){

            $user_id = $_SESSION['user']['id'];
            $order_id = $_POST['order_id'];
            $comment = $_POST['comment'];

            // 🔒 re-check sécurité
            $sql = "SELECT * FROM orders 
                    WHERE id = ? 
                    AND user_id = ? 
                    AND status = 'delivered'";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$order_id, $user_id]);

            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$order){
                echo "<div class='alert alert-danger'>Commande invalide</div>";
                exit;
            }

            // ⭐ INSERT AVIS
            $sql = "INSERT INTO reviews (user_id, order_id, comment)
                    VALUES (?, ?, ?)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$user_id, $order_id, $comment]);

            header("Location: index.php?page=my_orders");
            exit;
        }
    }
}