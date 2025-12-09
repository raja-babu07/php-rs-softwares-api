<?php
class AuthMiddleware {
    public static function authenticate() {
        $headers = apache_request_headers();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : null;
        
        if (!$authHeader) {
            Response::unauthorized('Authorization header required');
        }

        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            Response::unauthorized('Invalid authorization format');
        }

        $token = $matches[1];
        
        // Simple token validation (in production, use JWT)
        $user = self::validateToken($token);
        
        if (!$user) {
            Response::unauthorized('Invalid or expired token');
        }

        // Set user in request for controllers to use
        $_SERVER['CURRENT_USER'] = $user;
        return true;
    }

    private static function validateToken($token) {
        require_once __DIR__ . '/../config/database.php';
        
        // For simplicity, we're using a basic token system
        // In production, implement JWT properly
        $db = getDatabaseConnection();
        $stmt = $db->prepare("SELECT id, username, email, role FROM users WHERE token = ? AND token_expires > NOW()");
        $stmt->execute([$token]);
        
        return $stmt->fetch();
    }

    public static function generateToken($userId) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        $db = getDatabaseConnection();
        $stmt = $db->prepare("UPDATE users SET token = ?, token_expires = ? WHERE id = ?");
        $stmt->execute([$token, $expires, $userId]);
        
        return $token;
    }
}
?>