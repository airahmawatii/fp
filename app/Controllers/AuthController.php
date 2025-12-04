<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController {

    public function register() {
        $user = new User();

        $user->register(
            $_POST['name'],
            $_POST['email'],
            $_POST['password'],
            $_POST['role']   // admin, dosen, mahasiswa
        );

        echo json_encode(["status" => "success"]);
    }

    public function login() {
        $user = new User();
        $data = $user->login($_POST['email'], $_POST['password']);

        if (!$data) {
            echo json_encode(["status" => "error"]);
            return;
        }

        session_start();
        $_SESSION['user'] = $data;

        echo json_encode(["status" => "success", "role" => $data['role']]);
    }
}
