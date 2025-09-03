<?php
class User {
    private $db;
    private $table = 'users';
    
    public $id;
    public $username;
    public $password;
    public $email;
    public $role;
    public $created_at;
    public $is_active;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 SET username=:username, password=:password, email=:email, role=:role, is_active=:is_active";
        
        $stmt = $this->db->prepare($query);
        
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));
        $this->is_active = isset($this->is_active) ? 1 : 0;
        
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":is_active", $this->is_active);
        
        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $password_hash);
        
        return $stmt->execute();
    }
    
    public function read() {
        $query = "SELECT id, username, email, role, created_at, is_active 
                 FROM " . $this->table . " 
                 ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function readOne() {
        $query = "SELECT id, username, email, role, created_at, is_active 
                 FROM " . $this->table . " 
                 WHERE id = ? 
                 LIMIT 0,1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->username = $row['username'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            $this->created_at = $row['created_at'];
            $this->is_active = $row['is_active'];
            return true;
        }
        
        return false;
    }
    
    public function update() {
        $query = "UPDATE " . $this->table . " 
                 SET username=:username, email=:email, role=:role, is_active=:is_active 
                 WHERE id=:id";
        
        $stmt = $this->db->prepare($query);
        
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));
        $this->is_active = isset($this->is_active) ? 1 : 0;
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":is_active", $this->is_active);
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
    
    public function login() {
        $query = "SELECT id, username, password, role, is_active 
                 FROM " . $this->table . " 
                 WHERE username = ? 
                 LIMIT 0,1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $this->username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($this->password, $row['password']) && $row['is_active']) {
                $this->id = $row['id'];
                $this->username = $row['username'];
                $this->role = $row['role'];
                return true;
            }
        }
        
        return false;
    }
    
    public function usernameExists() {
        $query = "SELECT id 
                 FROM " . $this->table . " 
                 WHERE username = ? 
                 LIMIT 0,1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $this->username);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    public function emailExists() {
        $query = "SELECT id 
                 FROM " . $this->table . " 
                 WHERE email = ? 
                 LIMIT 0,1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE is_active = TRUE";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }
    
    public function countByRole($role) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE role = ? AND is_active = TRUE";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $role);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $row['total'];
    }
}
?>