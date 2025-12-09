<?php
class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Remove password from response
            unset($user['password']);
            
            // Generate token
            $token = $this->generateToken($user['id']);
            
            return [
                'user' => $user,
                'token' => $token
            ];
        }

        return null;
    }

    private function generateToken($userId) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        $stmt = $this->db->prepare("UPDATE users SET token = ?, token_expires = ? WHERE id = ?");
        $stmt->execute([$token, $expires, $userId]);
        
        return $token;
    }

    public function validateToken($token) {
        $stmt = $this->db->prepare("SELECT id, username, email, role FROM users WHERE token = ? AND token_expires > NOW()");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }
}
?>