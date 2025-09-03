<?php
class AuthController {
    private $userModel;
    
    public function __construct($db) {
        $this->userModel = new User($db);
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->userModel->username = $_POST['username'];
            $this->userModel->password = $_POST['password'];
            
            if ($this->userModel->login()) {
                $_SESSION['user_id'] = $this->userModel->id;
                $_SESSION['username'] = $this->userModel->username;
                $_SESSION['role'] = $this->userModel->role;
                
                switch ($this->userModel->role) {
                    case 'admin':
                        header('Location: ' . BASE_URL . 'index.php?action=admin_dashboard');
                        break;
                    case 'employee':
                        header('Location: ' . BASE_URL . 'index.php?action=employee_dashboard');
                        break;
                    case 'evaluator':
                        header('Location: ' . BASE_URL . 'index.php?action=evaluator_dashboard');
                        break;
                }
                exit();
            } else {
                $error = "Nom d'utilisateur ou mot de passe incorrect.";
                include 'views/front/login.php';
            }
        } else {
            include 'views/front/login.php';
        }
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php?action=login&message=logout');
        exit();
    }
}
?>