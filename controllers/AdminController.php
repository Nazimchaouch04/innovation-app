<?php
class AdminController {
    private $db;
    private $userModel;
    private $themeModel;
    private $ideaModel;
    
    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($db);
        $this->themeModel = new Theme($db);
        $this->ideaModel = new Idea($db);
    }
    
    public function dashboard() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $users_count = $this->userModel->count();
        $themes_count = $this->themeModel->count();
        $ideas_count = $this->ideaModel->count();
        $pending_ideas = $this->ideaModel->countByStatus('pending');
        $employees_count = $this->userModel->countByRole('employee');
        $evaluators_count = $this->userModel->countByRole('evaluator');
        
        include 'views/admin/dashboard.php';
    }
    
    public function manageUsers() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $action = isset($_GET['action_type']) ? $_GET['action_type'] : 'list';
        $error = '';
        
        switch ($action) {
            case 'create':
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $this->userModel->username = $_POST['username'];
                    $this->userModel->password = $_POST['password'];
                    $this->userModel->email = $_POST['email'];
                    $this->userModel->role = $_POST['role'];
                    $this->userModel->is_active = isset($_POST['is_active']) ? 1 : 0;
                    
                    if ($this->userModel->usernameExists()) {
                        $error = "Ce nom d'utilisateur existe déjà.";
                    } elseif ($this->userModel->emailExists()) {
                        $error = "Cet email existe déjà.";
                    } elseif ($this->userModel->create()) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_users&message=created');
                        exit();
                    } else {
                        $error = "Erreur lors de la création de l'utilisateur.";
                    }
                }
                include 'views/admin/user_form.php';
                break;
                
            case 'edit':
                if (isset($_GET['id'])) {
                    $this->userModel->id = $_GET['id'];
                    
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $this->userModel->username = $_POST['username'];
                        $this->userModel->email = $_POST['email'];
                        $this->userModel->role = $_POST['role'];
                        $this->userModel->is_active = isset($_POST['is_active']) ? 1 : 0;
                        
                        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
                        $stmt->execute([$this->userModel->username, $this->userModel->id]);
                        if ($stmt->rowCount() > 0) {
                            $error = "Ce nom d'utilisateur existe déjà.";
                        } else {
                            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                            $stmt->execute([$this->userModel->email, $this->userModel->id]);
                            if ($stmt->rowCount() > 0) {
                                $error = "Cet email existe déjà.";
                            } elseif ($this->userModel->update()) {
                                header('Location: ' . BASE_URL . 'index.php?action=admin_users&message=updated');
                                exit();
                            } else {
                                $error = "Erreur lors de la mise à jour de l'utilisateur.";
                            }
                        }
                    } else {
                        if (!$this->userModel->readOne()) {
                            header('Location: ' . BASE_URL . 'index.php?action=admin_users&message=not_found');
                            exit();
                        }
                    }
                    include 'views/admin/user_form.php';
                } else {
                    header('Location: ' . BASE_URL . 'index.php?action=admin_users');
                    exit();
                }
                break;
                
            case 'delete':
                if (isset($_GET['id'])) {
                    $this->userModel->id = $_GET['id'];
                    
                    if ($this->userModel->id == $_SESSION['user_id']) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_users&message=cannot_delete_self');
                    } elseif ($this->userModel->delete()) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_users&message=deleted');
                    } else {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_users&message=error');
                    }
                    exit();
                }
                break;
                
            default:
                $users = $this->userModel->read();
                include 'views/admin/users.php';
                break;
        }
    }
    
    public function manageThemes() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $action = isset($_GET['action_type']) ? $_GET['action_type'] : 'list';
        $error = '';
        
        switch ($action) {
            case 'create':
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $this->themeModel->name = $_POST['name'];
                    $this->themeModel->description = $_POST['description'];
                    $this->themeModel->created_by = $_SESSION['user_id'];
                    
                    if ($this->themeModel->create()) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_themes&message=created');
                        exit();
                    } else {
                        $error = "Erreur lors de la création du thème.";
                    }
                }
                include 'views/admin/theme_form.php';
                break;
                
            case 'edit':
                if (isset($_GET['id'])) {
                    $this->themeModel->id = $_GET['id'];
                    
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $this->themeModel->name = $_POST['name'];
                        $this->themeModel->description = $_POST['description'];
                        
                        if ($this->themeModel->update()) {
                            header('Location: ' . BASE_URL . 'index.php?action=admin_themes&message=updated');
                            exit();
                        } else {
                            $error = "Erreur lors de la mise à jour du thème.";
                        }
                    } else {
                        if (!$this->themeModel->readOne()) {
                            header('Location: ' . BASE_URL . 'index.php?action=admin_themes&message=not_found');
                            exit();
                        }
                    }
                    include 'views/admin/theme_form.php';
                } else {
                    header('Location: ' . BASE_URL . 'index.php?action=admin_themes');
                    exit();
                }
                break;
                
            case 'delete':
                if (isset($_GET['id'])) {
                    $this->themeModel->id = $_GET['id'];
                    
                    $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM ideas WHERE theme_id = ?");
                    $stmt->execute([$this->themeModel->id]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($result['count'] > 0) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_themes&message=in_use');
                    } elseif ($this->themeModel->delete()) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_themes&message=deleted');
                    } else {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_themes&message=error');
                    }
                    exit();
                }
                break;
                
            default:
                $themes = $this->themeModel->read();
                include 'views/admin/themes.php';
                break;
        }
    }
    
    public function manageIdeas() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $action = isset($_GET['action_type']) ? $_GET['action_type'] : 'list';
        
        switch ($action) {
            case 'view':
                if (isset($_GET['id'])) {
                    $this->ideaModel->id = $_GET['id'];
                    if ($this->ideaModel->readOne()) {
                        $evaluationModel = new Evaluation($this->db);
                        $evaluations = $evaluationModel->readByIdea($this->ideaModel->id);
                        include 'views/admin/idea_view.php';
                    } else {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_ideas&message=not_found');
                    }
                }
                break;
                
            case 'update_status':
                if (isset($_POST['id']) && isset($_POST['status'])) {
                    $this->ideaModel->id = $_POST['id'];
                    $this->ideaModel->status = $_POST['status'];
                    
                    if ($this->ideaModel->updateStatus()) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_ideas&message=status_updated');
                    } else {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_ideas&message=error');
                    }
                    exit();
                }
                break;
                
            case 'delete':
                if (isset($_GET['id'])) {
                    $this->ideaModel->id = $_GET['id'];
                    
                    if ($this->ideaModel->delete()) {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_ideas&message=deleted');
                    } else {
                        header('Location: ' . BASE_URL . 'index.php?action=admin_ideas&message=error');
                    }
                    exit();
                }
                break;
                
            default:
                $ideas = $this->ideaModel->readAllWithDetails();
                include 'views/admin/ideas.php';
                break;
        }
    }
}
?>