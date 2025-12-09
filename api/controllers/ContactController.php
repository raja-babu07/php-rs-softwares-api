<?php
require_once __DIR__ . '/../models/Contact.php';

class ContactController {
    private $contactModel;

    public function __construct() {
        $this->contactModel = new Contact();
    }

    // Public: Submit contact form
    public function submit() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        $required = ['name', 'email', 'message'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                Response::error("Field '$field' is required", 400);
            }
        }

        // Validate email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            Response::error('Invalid email address', 400);
        }

        // Get IP and user agent
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? '';
        $data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $id = $this->contactModel->create($data);
        
        if ($id) {
            Response::success(['id' => $id], 'Thank you for contacting us. We will get back to you soon.', 201);
        } else {
            Response::error('Failed to submit contact form', 500);
        }
    }

    // Admin: Get all contact submissions
    public function getAll() {
        $status = $_GET['status'] ?? null;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        $submissions = $this->contactModel->getAll($status, $limit, $page);
        Response::success($submissions);
    }

    // Admin: Update submission status
    public function updateStatus($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['status'])) {
            Response::error('Status is required', 400);
        }

        $success = $this->contactModel->updateStatus($id, $data['status']);
        
        if ($success) {
            Response::success(null, 'Status updated successfully');
        } else {
            Response::error('Failed to update status', 500);
        }
    }
}
?>