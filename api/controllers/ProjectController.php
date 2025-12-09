<?php
require_once __DIR__ . '/../models/Project.php';

class ProjectController {
    private $projectModel;

    public function __construct() {
        $this->projectModel = new Project();
    }

    // Public: Get all projects
    public function getAll() {
        $category = $_GET['category'] ?? null;
        $featured = isset($_GET['featured']) ? filter_var($_GET['featured'], FILTER_VALIDATE_BOOLEAN) : null;
        
        $projects = $this->projectModel->getAll($category, $featured);
        Response::success($projects);
    }

    // Public: Get project by ID
    public function getById($id) {
        $project = $this->projectModel->getById($id);
        
        if (!$project) {
            Response::notFound('Project not found');
        }

        Response::success($project);
    }

    // Admin: Get all projects with more details
    public function getAllAdmin() {
        $projects = $this->projectModel->getAllAdmin();
        Response::success($projects);
    }

    // Admin: Create project
    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        if (!isset($data['title']) || empty($data['title'])) {
            Response::error('Project title is required', 400);
        }

        $id = $this->projectModel->create($data);
        Response::success(['id' => $id], 'Project created successfully', 201);
    }

    // Admin: Update project
    public function update($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            Response::error('No data provided for update', 400);
        }

        $success = $this->projectModel->update($id, $data);
        
        if ($success) {
            Response::success(null, 'Project updated successfully');
        } else {
            Response::error('Failed to update project', 500);
        }
    }

    // Admin: Delete project
    public function delete($id) {
        $success = $this->projectModel->delete($id);
        
        if ($success) {
            Response::success(null, 'Project deleted successfully');
        } else {
            Response::error('Failed to delete project', 500);
        }
    }
}
?>