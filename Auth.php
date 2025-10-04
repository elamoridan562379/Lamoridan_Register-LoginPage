<?php
require_once 'Database.php';

class Auth {
    private $db;

    public function __construct($db) {
        $this->db = $db->pdo;
        session_start();
    }

    public function register($email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        try {
            $stmt->execute([$email, $hash]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_email'] = $user['email'];
            return true;
        }
        return false;
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
    }

    public function check() {
        return isset($_SESSION['user_email']);
    }

    public function user() {
        return $_SESSION['user_email'] ?? null;
    }
}
