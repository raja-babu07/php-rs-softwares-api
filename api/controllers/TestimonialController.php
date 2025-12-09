<?php
require_once __DIR__ . '/../models/Testimonial.php';

class TestimonialController {
    private $testimonialModel;

    public function __construct() {
        $this->testimonialModel = new Testimonial();
    }

    // Public: Get all testimonials
    public function getAll() {
        $featured = isset($_GET['featured']) ? filter_var($_GET['featured'], FILTER_VALIDATE_BOOLEAN) : null;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        $testimonials = $this->testimonialModel->getAll($featured, $limit);
        Response::success($testimonials);
    }

    // Admin: Get all testimonials with more details
    public function getAllAdmin() {
        $status = $_GET['status'] ?? 'active';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 20;
        
        $result = $this->testimonialModel->getAllAdmin($status, $page, $perPage);
        Response::success($result);
    }

    // Admin: Create testimonial
    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        $required = ['client_name', 'content'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                Response::error("Field '$field' is required", 400);
            }
        }

        // Validate rating
        if (isset($data['rating']) && ($data['rating'] < 1 || $data['rating'] > 5)) {
            Response::error('Rating must be between 1 and 5', 400);
        }

        $id = $this->testimonialModel->create($data);
        Response::success(['id' => $id], 'Testimonial created successfully', 201);
    }

    // Admin: Update testimonial
    public function update($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            Response::error('No data provided for update', 400);
        }

        // Validate rating if provided
        if (isset($data['rating']) && ($data['rating'] < 1 || $data['rating'] > 5)) {
            Response::error('Rating must be between 1 and 5', 400);
        }

        $success = $this->testimonialModel->update($id, $data);
        
        if ($success) {
            Response::success(null, 'Testimonial updated successfully');
        } else {
            Response::error('Failed to update testimonial', 500);
        }
    }

    // Admin: Delete testimonial
    public function delete($id) {
        $success = $this->testimonialModel->delete($id);
        
        if ($success) {
            Response::success(null, 'Testimonial deleted successfully');
        } else {
            Response::error('Failed to delete testimonial', 500);
        }
    }

    // Admin: Toggle featured status
    public function toggleFeatured($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['featured'])) {
            Response::error('Featured status is required', 400);
        }

        $success = $this->testimonialModel->toggleFeatured($id, (bool)$data['featured']);
        
        if ($success) {
            Response::success(null, 'Featured status updated successfully');
        } else {
            Response::error('Failed to update featured status', 500);
        }
    }
}
?>