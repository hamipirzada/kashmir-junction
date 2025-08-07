<?php
class Package {
    private $conn;
    private $table_name = "tour_packages";

    public function __construct($db) {
        $this->conn = $db;
        
        if (!$this->conn) {
            throw new Exception("Database connection is required");
        }
    }

    public function getAll($featured_only = false) {
        $where = $featured_only ? "WHERE is_active = true AND is_featured = true" : "WHERE is_active = true";
        $query = "SELECT * FROM " . $this->table_name . " {$where} ORDER BY created_at DESC";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching packages: " . $e->getMessage());
            throw new Exception("Error fetching packages");
        }
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id AND is_active = true";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching package by ID: " . $e->getMessage());
            throw new Exception("Error fetching package");
        }
    }

    public function getBySlug($slug) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE slug = :slug AND is_active = true";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':slug', $slug);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching package by slug: " . $e->getMessage());
            throw new Exception("Error fetching package");
        }
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (title, slug, short_description, full_description, itinerary, price, duration, season, what_included, images, is_featured) 
                  VALUES (:title, :slug, :short_description, :full_description, :itinerary, :price, :duration, :season, :what_included, :images, :is_featured)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':short_description', $data['short_description']);
        $stmt->bindParam(':full_description', $data['full_description']);
        $stmt->bindParam(':itinerary', $data['itinerary']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':duration', $data['duration']);
        $stmt->bindParam(':season', $data['season']);
        $stmt->bindParam(':what_included', $data['what_included']);
        $stmt->bindParam(':images', $data['images']);
        $stmt->bindParam(':is_featured', $data['is_featured']);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET 
                  title = :title, slug = :slug, short_description = :short_description, 
                  full_description = :full_description, itinerary = :itinerary, price = :price, 
                  duration = :duration, season = :season, what_included = :what_included, 
                  images = :images, is_featured = :is_featured, updated_at = CURRENT_TIMESTAMP 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':short_description', $data['short_description']);
        $stmt->bindParam(':full_description', $data['full_description']);
        $stmt->bindParam(':itinerary', $data['itinerary']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':duration', $data['duration']);
        $stmt->bindParam(':season', $data['season']);
        $stmt->bindParam(':what_included', $data['what_included']);
        $stmt->bindParam(':images', $data['images']);
        $stmt->bindParam(':is_featured', $data['is_featured']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "UPDATE " . $this->table_name . " SET is_active = false WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
?>