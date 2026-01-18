<?php
session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/User.php";

class AuthController {
    private $user;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->user = new User($db);
    }

    public function register($name, $email, $password) {
        return $this->user->create($name, $email, $password);
    }

    public function login($email, $password) {
        $user = $this->user->findByEmail($email);

        if ($user && password_verify($password, $user["password"])) {
          session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            return true;
        }

        return false;
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }

   public function isAuthenticated() {
    return isset($_SESSION["user_id"]) && !empty($_SESSION["user_id"]);
}
}