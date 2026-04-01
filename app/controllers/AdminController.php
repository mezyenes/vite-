<?php

require_once __DIR__ . "/../models/User.php";

class AdminController {

    private $userModel;

    public function __construct(){
        $this->userModel = new User();
    }

    // 🔒 page formulaire création employé
    public function createEmployeForm(){

        // sécurité admin
        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
            header("Location: index.php?page=home");
            exit;
        }

        require "../app/views/admin/create_employe.php";
    }

    // 💾 traitement création employé
    public function storeEmploye(){

        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
            header("Location: index.php?page=home");
            exit;
        }

        if($_POST){

            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $this->userModel->create(
                $name,
                $email,
                $password,
                "employe"
            );

            header("Location: index.php?page=create_employe_form&success=1");
            exit;
        }
    }
}