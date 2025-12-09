<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['username']) || !isset($data['password'])) {
            Response::error('Username and password required', 400);
        }

        $userModel = new User();
        $result = $userModel->login($data['username'], $data['password']);

        if ($result) {
            Response::success([
                'user' => $result['user'],
                'token' => $result['token']
            ], 'Login successful');
        } else {
            Response::error('Invalid credentials', 401);
        }
    }
}
?>