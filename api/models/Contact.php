<?php
class Contact {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Create contact submission
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO contact_submissions 
            (name, email, subject, message, ip_address, user_agent, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'new')
        ");
        
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['subject'] ?? '',
            $data['message'],
            $data['ip_address'] ?? '',
            $data['user_agent'] ?? ''
        ]);

        return $this->db->lastInsertId();
    }

    // Get all submissions (admin)
    public function getAll($status = null, $limit = 50, $page = 1) {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT * FROM contact_submissions WHERE 1=1";
        $params = [];
        
        if ($status) {
            $query .= " AND status = ?";
            $params[] = $status;
        }
        
        // Count total
        $countQuery = str_replace('SELECT *', 'SELECT COUNT(*) as total', $query);
        $countStmt = $this->db->prepare($countQuery);
        $countStmt->execute($params);
        $total = $countStmt->fetch()['total'];
        
        // Get submissions
        $query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $submissions = $stmt->fetchAll();

        return [
            'submissions' => $submissions,
            'total' => $total,
            'page' => $page,
            'per_page' => $limit,
            'total_pages' => ceil($total / $limit)
        ];
    }

    // Update submission status
    public function updateStatus($id, $status) {
        $validStatuses = ['new', 'read', 'replied', 'archived'];
        
        if (!in_array($status, $validStatuses)) {
            return false;
        }
        
        $stmt = $this->db->prepare("
            UPDATE contact_submissions 
            SET status = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        
        return $stmt->execute([$status, $id]);
    }

    // Get submission by ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM contact_submissions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Get statistics
    public function getStats() {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) as total_submissions,
                SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_submissions,
                SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied_submissions,
                MAX(created_at) as last_submission
            FROM contact_submissions
        ");
        return $stmt->fetch();
    }
}
?>