<?php
class Booking {
    private $conn;
    private $table_name = "bookings";

    public function __construct($db) {
        $this->conn = $db;
        
        if (!$this->conn) {
            throw new Exception("Database connection is required");
        }
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (package_id, name, email, phone, preferred_date, notes) 
                  VALUES (:package_id, :name, :email, :phone, :preferred_date, :notes)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':package_id', $data['package_id']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':preferred_date', $data['preferred_date']);
        $stmt->bindParam(':notes', $data['notes']);
        
        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT b.*, p.title as package_title, p.price as package_price 
                  FROM " . $this->table_name . " b 
                  LEFT JOIN tour_packages p ON b.package_id = p.id 
                  ORDER BY b.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT b.*, p.title as package_title, p.price as package_price 
                  FROM " . $this->table_name . " b 
                  LEFT JOIN tour_packages p ON b.package_id = p.id 
                  WHERE b.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        
        return $stmt->execute();
    }

    public function getRecentCount($hours = 24) {
        $query = "SELECT COUNT(*) FROM " . $this->table_name . " 
                  WHERE created_at >= NOW() - INTERVAL '{$hours} hours'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchColumn();
    }
}
?>