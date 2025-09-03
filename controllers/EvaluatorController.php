<?php
class EvaluatorController {
    private $db;
    private $ideaModel;
    private $evaluationModel;
    
    public function __construct($db) {
        $this->db = $db;
        $this->ideaModel = new Idea($db);
        $this->evaluationModel = new Evaluation($db);
    }
    
    public function dashboard() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'evaluator') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $evaluator_id = $_SESSION['user_id'];
        
        $query = "SELECT i.*, t.name as theme_name, u.username as submitted_by_name 
                 FROM ideas i 
                 LEFT JOIN themes t ON i.theme_id = t.id 
                 LEFT JOIN users u ON i.submitted_by = u.id 
                 WHERE i.status = 'under_review' 
                 ORDER BY i.submitted_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $ideas_to_evaluate = $stmt;
        
        $query = "SELECT i.*, t.name as theme_name, u.username as submitted_by_name, e.score, e.evaluated_at 
                 FROM ideas i 
                 LEFT JOIN themes t ON i.theme_id = t.id 
                 LEFT JOIN users u ON i.submitted_by = u.id 
                 LEFT JOIN evaluations e ON i.id = e.idea_id AND e.evaluator_id = ?
                 WHERE e.evaluator_id IS NOT NULL 
                 ORDER BY e.evaluated_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$evaluator_id]);
        $evaluated_ideas = $stmt;
        
        include 'views/front/evaluator_dashboard.php';
    }
    
    public function evaluateIdea($id) {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'evaluator') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
        
        $this->ideaModel->id = $id;
        if (!$this->ideaModel->readOne()) {
            header('Location: ' . BASE_URL . 'index.php?action=evaluator_dashboard&message=not_found');
            exit();
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->evaluationModel->idea_id = $id;
            $this->evaluationModel->evaluator_id = $_SESSION['user_id'];
            $this->evaluationModel->score = $_POST['score'];
            $this->evaluationModel->comment = $_POST['comment'];
            
            if ($this->evaluationModel->score < 1 || $this->evaluationModel->score > 10) {
                $error = "La note doit être entre 1 et 10.";
            } elseif (empty($this->evaluationModel->comment)) {
                $error = "Le commentaire est requis.";
            } elseif (strlen($this->evaluationModel->comment) < 10) {
                $error = "Le commentaire doit contenir au moins 10 caractères.";
            } elseif ($this->evaluationModel->createOrUpdate()) {
                header('Location: ' . BASE_URL . 'index.php?action=evaluator_dashboard&message=evaluation_submitted');
                exit();
            } else {
                $error = "Erreur lors de la soumission de l'évaluation.";
            }
        }
        
        $existingEvaluation = $this->evaluationModel->readOne($id, $_SESSION['user_id']);
        
        include 'views/front/evaluation_form.php';
    }
}
?>