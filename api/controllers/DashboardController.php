<?php
require_once __DIR__ . '/../models/Content.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Testimonial.php';
require_once __DIR__ . '/../models/Contact.php';

class DashboardController {
    private $contentModel;
    private $projectModel;
    private $testimonialModel;
    private $contactModel;

    public function __construct() {
        $this->contentModel = new Content();
        $this->projectModel = new Project();
        $this->testimonialModel = new Testimonial();
        $this->contactModel = new Contact();
    }

    public function getStats() {
        // Get content stats
        $contentStats = $this->getContentStats();
        
        // Get project stats
        $projectStats = $this->projectModel->getStats();
        
        // Get testimonial stats
        $testimonialStats = $this->testimonialModel->getStats();
        
        // Get contact stats
        $contactStats = $this->contactModel->getStats();

        // Recent activities
        $recentActivities = $this->getRecentActivities();

        Response::success([
            'overview' => [
                'total_content' => $contentStats['total'] ?? 0,
                'total_projects' => $projectStats['total_projects'] ?? 0,
                'total_testimonials' => $testimonialStats['total_testimonials'] ?? 0,
                'total_contacts' => $contactStats['total_submissions'] ?? 0,
            ],
            'content' => $contentStats,
            'projects' => $projectStats,
            'testimonials' => $testimonialStats,
            'contacts' => $contactStats,
            'recent_activities' => $recentActivities,
            'last_updated' => date('Y-m-d H:i:s')
        ]);
    }

    private function getContentStats() {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total,
                COUNT(DISTINCT page_name) as total_pages,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_content,
                MAX(updated_at) as last_updated
            FROM content
        ");
        
        return $stmt->fetch();
    }

    private function getRecentActivities() {
        $activities = [];
        
        // Get recent content updates
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("
            SELECT 
                'content_updated' as type,
                page_name as title,
                CONCAT('Updated ', section_name) as description,
                updated_at as time
            FROM content 
            WHERE updated_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
            ORDER BY updated_at DESC 
            LIMIT 5
        ");
        $contentUpdates = $stmt->fetchAll();
        $activities = array_merge($activities, $contentUpdates);

        // Get recent contact submissions
        $stmt = $db->query("
            SELECT 
                'contact_submission' as type,
                CONCAT('New message from ', name) as title,
                subject as description,
                created_at as time
            FROM contact_submissions 
            WHERE status = 'new'
            ORDER BY created_at DESC 
            LIMIT 5
        ");
        $contacts = $stmt->fetchAll();
        $activities = array_merge($activities, $contacts);

        // Sort by time
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        // Limit to 10 most recent
        return array_slice($activities, 0, 10);
    }
}
?>