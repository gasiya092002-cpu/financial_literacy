<?php
session_start();
require_once '../config/database.php';

class AuthController {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function login() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            $query = "SELECT * FROM users WHERE email = :email";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if(password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    header('Location: ../../public/index.php');
                    exit();
                }
            }
            
            header('Location: ../../public/login.php?error=1');
            exit();
        }
    }
    
    public function register() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            
            $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            
            if($stmt->execute()) {
                header('Location: ../../public/login.php?registered=1');
                exit();
            } else {
                header('Location: ../../public/register.php?error=1');
                exit();
            }
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: ../../public/index.php');
        exit();
    }
}

// Route handling
if(isset($_POST['action'])) {
    $auth = new AuthController();
    if($_POST['action'] === 'login') {
        $auth->login();
    } elseif($_POST['action'] === 'register') {
        $auth->register();
    }
} elseif(isset($_GET['action']) && $_GET['action'] === 'logout') {
    $auth = new AuthController();
    $auth->logout();
}
?>