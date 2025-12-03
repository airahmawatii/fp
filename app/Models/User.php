
<?php

require_once __DIR__ . '/../Core/Database.php';

class User {

    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // REGISTER
    public function register($name, $email, $password, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        return $this->db->query($sql, [$name, $email, $hash, $role], "ssss");
    }

    // LOGIN
    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
        $stmt = $this->db->query($sql, [$email], "s");
        $user = $stmt->get_result()->fetch_assoc();

        if (!$user) return false;
        if (!password_verify($password, $user['password'])) return false;

        return $user;
    }
}
