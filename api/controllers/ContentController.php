<?php
require_once __DIR__ . '/../models/Content.php';

class ContentController {
    private $contentModel;

    public function __construct() {
        $this->contentModel = new Content();
    }

    // Public: Get content by page
    public function getByPage($pageName) {
        $content = $this->contentModel->getByPage($pageName);
        
        if (empty($content)) {
            Response::notFound("Page '$pageName' not found");
        }

        Response::success([
            'page' => $pageName,
            'data' => $content
        ]);
    }

    // Public: Get specific section
    public function getSection($pageName, $sectionName) {
        $section = $this->contentModel->getSection($pageName, $sectionName);
        
        if (!$section) {
            Response::notFound("Section '$sectionName' not found on page '$pageName'");
        }

        Response::success($section);
    }

    // Admin: Get all content
    public function getAll() {
        $content = $this->contentModel->getAll();
        Response::success($content);
    }

    // Admin: Create content
    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        $required = ['page_name', 'section_name', 'content_type', 'content'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                Response::error("Field '$field' is required", 400);
            }
        }

        $id = $this->contentModel->create($data);
        Response::success(['id' => $id], 'Content created successfully', 201);
    }

    // Admin: Update content
    public function update($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            Response::error('No data provided for update', 400);
        }

        $success = $this->contentModel->update($id, $data);
        
        if ($success) {
            Response::success(null, 'Content updated successfully');
        } else {
            Response::error('Failed to update content', 500);
        }
    }

    // Admin: Delete content
    public function delete($id) {
        $success = $this->contentModel->delete($id);
        
        if ($success) {
            Response::success(null, 'Content deleted successfully');
        } else {
            Response::error('Failed to delete content', 500);
        }
    }
}
?>