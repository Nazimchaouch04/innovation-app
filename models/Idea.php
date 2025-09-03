<?php
class Idea {
    private $db;
    private $table = 'ideas';
    
    public $id;
    public $title;
    public $description;
    public $theme_id;
    public $submitted_by;
    public $submitted_at;
    public $status;
    public $theme_name; // Ajoutez cette propriété
    public $submitted_by_name; // Ajoutez cette propriété aussi pour cohérence
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 SET title=:title, description=:description, theme_id=:theme_id, submitted_by=:submitted_by";
        
        $stmt = $this->db->prepare($query);
        
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->theme_id = htmlspecialchars(strip_tags($this->theme_id));
        $this->submitted_by = htmlspecialchars(strip_tags($this->submitted_by));
        
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":theme_id", $this->theme_id);
        $stmt->bindParam(":submitted_by", $this->submitted_by);
        
        return $stmt->execute();
    }
    
    public function read() {
        $query = "SELECT i.*, t.name as theme_name, u.username as submitted_by_name 
                 FROM " . $this->table . " i 
                 LEFT JOIN themes t ON i.theme_id = t.id 
                 LEFT JOIN users u ON i.submitted_by = u.id 
                 ORDER BY i.submitted_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function readByUser($user_id) {
        $query = "SELECT i.*, t.name as theme_name 
                 FROM " . $this->table . " i 
                 LEFT JOIN themes t ON i.theme_id = t.id 
                 WHERE i.submitted_by = ? 
                 ORDER BY i.submitted_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function readOne() {
        $query = "SELECT i.*, t.name as theme_name, u.username as submitted_by_name 
                 FROM " . $this->table . " i 
                 LEFT JOIN themes t ON i.theme_id = t.id 
                 LEFT JOIN users u ON i.submitted_by = u.id 
                 WHERE i.id = ? 
                 LIMIT 0,1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->theme_id = $row['theme_id'];
            $this->submitted_by = $row['submitted_by'];
            $this->submitted_at = $row['submitted_at'];
            $this->status = $row['status'];
            return true;
        }
        
        return false;
    }
    
    public function update() {
        $query = "UPDATE " . $this->table . " 
                 SET title=:title, description=:description, theme_id=:theme_id 
                 WHERE id=:id";
        
        $stmt = $this->db->prepare($query);
        
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->theme_id = htmlspecialchars(strip_tags($this->theme_id));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":theme_id", $this->theme_id);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }
    
    public function updateStatus() {
        $query = "UPDATE " . $this->table . " 
                 SET status=:status 
                 WHERE id=:id";
        
        $stmt = $this->db->prepare($query);
        
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }
    
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        
        return $stmt->execute();
    }
    
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }
    
    public function countByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $status);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }
    
    public function readAllWithDetails() {
        $query = "SELECT i.*, t.name as theme_name, u.username as submitted_by_name 
                 FROM " . $this->table . " i 
                 LEFT JOIN themes t ON i.theme_id = t.id 
                 LEFT JOIN users u ON i.submitted_by = u.id 
                 ORDER BY i.submitted_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
}
?>