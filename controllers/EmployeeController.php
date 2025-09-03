<?php
class EmployeeController {
    private $db;
    private $ideaModel;
    private $themeModel;
    
    public function __construct($db) {
        $this->db = $db;
        $this->ideaModel = new Idea($db);
        $this->themeModel = new Theme($db);
    }
    
    public function dashboard() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $user_id = $_SESSION['user_id'];
        $ideas = $this->ideaModel->readByUser($user_id);
        $themes = $this->themeModel->read();
        
        include 'views/front/employee_dashboard.php';
    }
    
    public function submitIdea() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->ideaModel->title = $_POST['title'];
            $this->ideaModel->description = $_POST['description'];
            $this->ideaModel->theme_id = $_POST['theme_id'];
            $this->ideaModel->submitted_by = $_SESSION['user_id'];
            
            if (empty($this->ideaModel->title)) {
                $error = "Le titre est requis.";
            } elseif (empty($this->ideaModel->description)) {
                $error = "La description est requise.";
            } elseif (strlen($this->ideaModel->description) < 20) {
                $error = "La description doit contenir au moins 20 caractères.";
            } elseif ($this->ideaModel->create()) {
                header('Location: ' . BASE_URL . 'index.php?action=employee_dashboard&message=idea_submitted');
                exit();
            } else {
                $error = "Erreur lors de la soumission de l'idée.";
            }
        }
        
        $themes = $this->themeModel->read();
        include 'views/front/idea_form.php';
    }
    
    public function viewIdea($id) {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $this->ideaModel->id = $id;
        if ($this->ideaModel->readOne()) {
            if ($this->ideaModel->submitted_by != $_SESSION['user_id']) {
                header('Location: ' . BASE_URL . 'index.php?action=employee_dashboard&message=access_denied');
                exit();
            }
            
            $evaluations = [];
            if ($this->ideaModel->status == 'under_review' || $this->ideaModel->status == 'accepted' || $this->ideaModel->status == 'rejected') {
                $evaluationModel = new Evaluation($this->db);
                $evaluations = $evaluationModel->readByIdea($this->ideaModel->id);
            }
            
            include 'views/front/idea_view.php';
        } else {
            header('Location: ' . BASE_URL . 'index.php?action=employee_dashboard&message=not_found');
        }
    }
}
?>