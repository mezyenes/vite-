<?php

require_once "../config/database.php";

class User {

    private $conn;

    public function __construct(){
        $this->conn = (new Database())->getConnection();
    }

    // 👤 INSCRIPTION
    public function create($name, $email, $password, $role = "client"){

        $sql = "INSERT INTO users (name, email, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $name,
            $email,
            $password,
            $role
        ]);
    }

    // 🔐 CONNEXION
    public function findByEmail($email){

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}