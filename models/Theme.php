<?php
class Theme {
    private $db;
    private $table = 'themes';
    
    public $id;
    public $name;
    public $description;
    public $created_by;
    public $created_at;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 SET name=:name, description=:description, created_by=:created_by";
        
        $stmt = $this->db->prepare($query);
        
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->created_by = htmlspecialchars(strip_tags($this->created_by));
        
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":created_by", $this->created_by);
        
        return $stmt->execute();
    }
    
    public function read() {
        $query = "SELECT t.*, u.username as created_by_name 
                 FROM " . $this->table . " t 
                 LEFT JOIN users u ON t.created_by = u.id 
                 ORDER BY t.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function readOne() {
        $query = "SELECT t.*, u.username as created_by_name 
                 FROM " . $this->table . " t 
                 LEFT JOIN users u ON t.created_by = u.id 
                 WHERE t.id = ? 
                 LIMIT 0,1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->created_by = $row['created_by'];
            $this->created_at = $row['created_at'];
            return true;
        }
        
        return false;
    }
    
    public function update() {
        $query = "UPDATE " . $this->table . " 
                 SET name=:name, description=:description 
                 WHERE id=:id";
        
        $stmt = $this->db->prepare($query);
        
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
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
}
?>