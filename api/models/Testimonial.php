<?php
class Testimonial {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Public: Get testimonials
    public function getAll($featured = null, $limit = 10) {
        $query = "SELECT id, client_name, client_position, client_company, 
                         client_image, content, rating, project, created_at 
                  FROM testimonials 
                  WHERE 1=1";
        
        $params = [];
        
        if ($featured !== null) {
            $query .= " AND featured = ?";
            $params[] = $featured ? 1 : 0;
        }
        
        $query .= " ORDER BY created_at DESC LIMIT ?";
        $params[] = $limit;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Admin: Get all testimonials with pagination
    public function getAllAdmin($status = 'active', $page = 1, $perPage = 20) {
        $offset = ($page - 1) * $perPage;
        
        // Count total
        $countStmt = $this->db->query("SELECT COUNT(*) as total FROM testimonials");
        $total = $countStmt->fetch()['total'];
        
        // Get testimonials
        $stmt = $this->db->prepare("
            SELECT * FROM testimonials 
            ORDER BY created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $testimonials = $stmt->fetchAll();

        return [
            'testimonials' => $testimonials,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }

    // Get testimonial by ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Create testimonial
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO testimonials 
            (client_name, client_position, client_company, client_image, 
             content, rating, project, featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['client_name'],
            $data['client_position'] ?? '',
            $data['client_company'] ?? '',
            $data['client_image'] ?? '',
            $data['content'],
            $data['rating'] ?? 5,
            $data['project'] ?? '',
            $data['featured'] ?? 0
        ]);

        return $this->db->lastInsertId();
    }

    // Update testimonial
    public function update($id, $data) {
        $updates = [];
        $params = [];

        foreach ($data as $key => $value) {
            $updates[] = "$key = ?";
            $params[] = $value;
        }

        $params[] = $id;
        $query = "UPDATE testimonials SET " . implode(', ', $updates) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    // Delete testimonial
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM testimonials WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Toggle featured status
    public function toggleFeatured($id, $featured) {
        $stmt = $this->db->prepare("UPDATE testimonials SET featured = ? WHERE id = ?");
        return $stmt->execute([$featured ? 1 : 0, $id]);
    }

    // Get testimonial statistics
    public function getStats() {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) as total_testimonials,
                AVG(rating) as average_rating,
                SUM(CASE WHEN featured = 1 THEN 1 ELSE 0 END) as featured_count,
                MAX(created_at) as last_added
            FROM testimonials
        ");
        return $stmt->fetch();
    }
}
?>