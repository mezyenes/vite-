<?php

require_once __DIR__ . "/../models/menu.php";


class AdminMenuController {

    private $menu;

    public function __construct(){
        $this->menu = new Menu();
    }

    // 🔒 sécurité admin
    private function checkAdmin(){
        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
            header("Location: index.php?page=home");
            exit;
        }
    }

    // 📄 liste menus
    public function index(){
        $this->checkAdmin();
        $menus = $this->menu->getAll();
       
        require __DIR__ . "/../views/admin/menus.php";
    }

    // ➕ form create
    public function createForm(){
        $this->checkAdmin();
        require __DIR__ . "/../views/admin/create_menus.php";
    }

    // 💾 store
    public function store(){
        $this->checkAdmin();

        if($_POST){
            $this->menu->create($_POST['name'], $_POST['description'], $_POST['price']);
        }

        header("Location: index.php?page=admin_menus");
        exit;
    }

    // ✏️ edit form
    public function editForm(){
        $this->checkAdmin();

        $menu = $this->menu->find($_GET['id']);

        require "../app/views/admin/edit_menu.php";
    }

    // 💾 update
    public function update(){
        $this->checkAdmin();

        $this->menu->update(
            $_POST['id'],
            $_POST['name'],
            $_POST['description'],
            $_POST['price']
        );

        header("Location: index.php?page=admin_menus");
        exit;
    }

    // ❌ delete
    public function delete(){
        $this->checkAdmin();

        $this->menu->delete($_GET['id']);

        header("Location: index.php?page=admin_menus");
        exit;
    }
}