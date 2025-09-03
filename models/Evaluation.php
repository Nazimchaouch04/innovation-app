<?php
class Evaluation {
    private $db;
    private $table = 'evaluations';
    
    public $id;
    public $idea_id;
    public $evaluator_id;
    public $score;
    public $comment;
    public $evaluated_at;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function createOrUpdate() {
        // Vérifier si une évaluation existe déjà
        $query = "SELECT id FROM " . $this->table . " 
                 WHERE idea_id = :idea_id AND evaluator_id = :evaluator_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":idea_id", $this->idea_id);
        $stmt->bindParam(":evaluator_id", $this->evaluator_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Mise à jour
            $query = "UPDATE " . $this->table . " 
                     SET score=:score, comment=:comment, evaluated_at=NOW() 
                     WHERE idea_id=:idea_id AND evaluator_id=:evaluator_id";
        } else {
            // Insertion
            $query = "INSERT INTO " . $this->table . " 
                     SET idea_id=:idea_id, evaluator_id=:evaluator_id, score=:score, comment=:comment";
        }
        
        $stmt = $this->db->prepare($query);
        
        $this->score = htmlspecialchars(strip_tags($this->score));
        $this->comment = htmlspecialchars(strip_tags($this->comment));
        
        $stmt->bindParam(":idea_id", $this->idea_id);
        $stmt->bindParam(":evaluator_id", $this->evaluator_id);
        $stmt->bindParam(":score", $this->score);
        $stmt->bindParam(":comment", $this->comment);
        
        return $stmt->execute();
    }
    
    public function readOne($idea_id, $evaluator_id) {
        $query = "SELECT * FROM " . $this->table . " 
                 WHERE idea_id = ? AND evaluator_id = ? 
                 LIMIT 0,1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $idea_id);
        $stmt->bindParam(2, $evaluator_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function readByIdea($idea_id) {
        $query = "SELECT e.*, u.username as evaluator_name 
                 FROM " . $this->table . " e 
                 LEFT JOIN users u ON e.evaluator_id = u.id 
                 WHERE e.idea_id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $idea_id);
        $stmt->execute();
        
        return $stmt;
    }
}
?>