<?php

require_once "../app/models/User.php";

class AuthController {

    private $user;

    public function __construct(){
        $this->user = new User();
    }

    // 👤 INSCRIPTION
    public function register(){

        if($_POST){

            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            // ✅ APPEL MODEL (create pas register)
            $this->user->create($name, $email, $password, "client");

            echo "<div class='alert alert-success text-center'>
                    Inscription réussie ✔
                  </div>";

            return;
        }

        require "../app/views/register.php";
    }

    // 🔐 LOGIN
    public function login(){

        if($_POST){

            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->user->findByEmail($email);

            if($user && password_verify($password, $user['password'])){

                $_SESSION['user'] = $user;

                header("Location: index.php?page=home");
                exit;
            }

            echo "<div class='alert alert-danger text-center'>
                    Email ou mot de passe incorrect ❌
                  </div>";
        }

        require "../app/views/login.php";
    }

    // 🚪 LOGOUT
    public function logout(){
        session_destroy();
        header("Location: index.php?page=login");
    }
}