<?php

require_once "../config/database.php";

class Menu {

    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // 📦 récupérer tous les menus
    public function getAll(){
        return $this->conn->query("SELECT * FROM menus ORDER BY id DESC")
                          ->fetchAll(PDO::FETCH_ASSOC);
    }

    // ➕ créer menu
    public function create($name, $description, $price){
        $sql = "INSERT INTO menus (name, description, price)
                VALUES (?, ?, ?)";

        return $this->conn->prepare($sql)
                          ->execute([$name, $description, $price]);
    }

    // ✏️ modifier menu
    public function update($id, $name, $description, $price){
        $sql = "UPDATE menus  SET name=?, description=?, price=?
                WHERE id=?";

        return $this->conn->prepare($sql)
                          ->execute([$name, $description, $price, $id]);
    }

    // ❌ supprimer menu
    public function delete($id){
        return $this->conn->prepare("DELETE FROM menus  WHERE id=?")
                          ->execute([$id]);
    }

    // 🔍 un menu
    public function find($id){
        $stmt = $this->conn->prepare("SELECT * FROM menus WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}