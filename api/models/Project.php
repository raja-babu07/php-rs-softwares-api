<?php
class Project {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Public: Get all active projects
    public function getAll($category = null, $featured = null) {
        $query = "SELECT id, title, description, category, technologies, image_url, 
                         live_url, github_url, featured, completed_date, created_at 
                  FROM projects 
                  WHERE 1=1";
        
        $params = [];
        
        if ($category) {
            $query .= " AND category = ?";
            $params[] = $category;
        }
        
        if ($featured !== null) {
            $query .= " AND featured = ?";
            $params[] = $featured ? 1 : 0;
        }
        
        $query .= " ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $projects = $stmt->fetchAll();

        // Parse technologies JSON
        foreach ($projects as &$project) {
            if ($project['technologies']) {
                $project['technologies'] = json_decode($project['technologies'], true);
            }
        }

        return $projects;
    }

    // Admin: Get all projects with more details
    public function getAllAdmin() {
        $stmt = $this->db->query("
            SELECT *, 
                   (SELECT COUNT(*) FROM projects) as total_count 
            FROM projects 
            ORDER BY created_at DESC
        ");
        
        $projects = $stmt->fetchAll();
        $total = $projects[0]['total_count'] ?? 0;
        
        // Remove total_count from each row
        foreach ($projects as &$project) {
            unset($project['total_count']);
            if ($project['technologies']) {
                $project['technologies'] = json_decode($project['technologies'], true);
            }
        }
        
        return [
            'projects' => $projects,
            'total' => $total
        ];
    }

    // Get project by ID
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT * FROM projects WHERE id = ?
        ");
        $stmt->execute([$id]);
        $project = $stmt->fetch();

        if ($project && $project['technologies']) {
            $project['technologies'] = json_decode($project['technologies'], true);
        }

        return $project;
    }

    // Create project
    public function create($data) {
        $technologies = isset($data['technologies']) ? 
            json_encode($data['technologies']) : '[]';
        
        $stmt = $this->db->prepare("
            INSERT INTO projects 
            (title, description, category, technologies, image_url, 
             live_url, github_url, featured, completed_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['category'] ?? 'web',
            $technologies,
            $data['image_url'] ?? '',
            $data['live_url'] ?? '',
            $data['github_url'] ?? '',
            $data['featured'] ?? 0,
            $data['completed_date'] ?? date('Y-m-d')
        ]);

        return $this->db->lastInsertId();
    }

    // Update project
    public function update($id, $data) {
        $updates = [];
        $params = [];

        // Handle technologies JSON
        if (isset($data['technologies'])) {
            $data['technologies'] = json_encode($data['technologies']);
        }

        foreach ($data as $key => $value) {
            $updates[] = "$key = ?";
            $params[] = $value;
        }

        $params[] = $id;
        $query = "UPDATE projects SET " . implode(', ', $updates) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    // Delete project
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM projects WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Get project statistics
    public function getStats() {
        $stmt = $this->db->query("
            SELECT 
                COUNT(*) as total_projects,
                SUM(CASE WHEN featured = 1 THEN 1 ELSE 0 END) as featured_projects,
                COUNT(DISTINCT category) as categories_count,
                MAX(created_at) as last_added
            FROM projects
        ");
        return $stmt->fetch();
    }
}
?>