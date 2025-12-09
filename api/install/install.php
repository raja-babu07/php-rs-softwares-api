<?php
// Installation script
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Check if already installed
if (file_exists('../api/config/database.php')) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Already installed. Remove install.php for security.'
    ]);
    exit();
}

// Process installation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
        exit();
    }

    // Validate required fields
    $required = ['db_host', 'db_name', 'db_user', 'site_url'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(['status' => 'error', 'message' => "$field is required"]);
            exit();
        }
    }

    // Test database connection
    try {
        $pdo = new PDO(
            "mysql:host={$data['db_host']};charset=utf8mb4",
            $data['db_user'],
            $data['db_password'] ?? ''
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$data['db_name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `{$data['db_name']}`");
        
        // Read SQL file
        $sql = file_get_contents('../database.sql');
        $pdo->exec($sql);
        
        // Create config file
        $configContent = "<?php
define('DB_HOST', '{$data['db_host']}');
define('DB_NAME', '{$data['db_name']}');
define('DB_USER', '{$data['db_user']}');
define('DB_PASS', '" . addslashes($data['db_password'] ?? '') . "');
define('JWT_SECRET', '" . bin2hex(random_bytes(32)) . "');
define('JWT_ALGORITHM', 'HS256');
define('SITE_URL', '{$data['site_url']}');
define('API_URL', '{$data['api_url']}');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880);
define('ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf']);
date_default_timezone_set('Asia/Kolkata');
?>";
        
        file_put_contents('../api/config/database.php', $configContent);
        
        // Create uploads directory
        if (!file_exists('../api/uploads')) {
            mkdir('../api/uploads', 0755, true);
            mkdir('../api/uploads/projects', 0755, true);
            mkdir('../api/uploads/testimonials', 0755, true);
        }
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Installation completed successfully!',
            'admin_credentials' => [
                'username' => 'admin',
                'password' => 'Admin@123'
            ],
            'note' => 'Please delete the install/ directory for security.'
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
    
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>R.S. Softwares API - Installation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>R.S. Softwares API Installation</h1>
    
    <div id="message"></div>
    
    <form id="installForm">
        <h3>Database Configuration</h3>
        
        <div class="form-group">
            <label>Database Host:</label>
            <input type="text" name="db_host" value="localhost" required>
        </div>
        
        <div class="form-group">
            <label>Database Name:</label>
            <input type="text" name="db_name" value="rs_softwares" required>
        </div>
        
        <div class="form-group">
            <label>Database Username:</label>
            <input type="text" name="db_user" value="root" required>
        </div>
        
        <div class="form-group">
            <label>Database Password:</label>
            <input type="password" name="db_password">
        </div>
        
        <h3>Website Configuration</h3>
        
        <div class="form-group">
            <label>Site URL:</label>
            <input type="url" name="site_url" value="https://rs-softwares.netlify.app" required>
        </div>
        
        <div class="form-group">
            <label>API URL:</label>
            <input type="url" name="api_url" value="http://localhost/rs-softwares-api/api" required>
            <small>Where your API will be accessible</small>
        </div>
        
        <button type="submit">Install</button>
    </form>
    
    <script>
        document.getElementById('installForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                const messageDiv = document.getElementById('message');
                if (result.status === 'success') {
                    messageDiv.className = 'success';
                    messageDiv.innerHTML = `
                        <h3>Installation Successful!</h3>
                        <p>${result.message}</p>
                        <p><strong>Admin Login:</strong></p>
                        <p>Username: ${result.admin_credentials.username}</p>
                        <p>Password: ${result.admin_credentials.password}</p>
                        <p><strong>Important:</strong> ${result.note}</p>
                    `;
                } else {
                    messageDiv.className = 'error';
                    messageDiv.innerHTML = `<p>Error: ${result.message}</p>`;
                }
            })
            .catch(error => {
                document.getElementById('message').className = 'error';
                document.getElementById('message').innerHTML = `<p>Error: ${error.message}</p>`;
            });
        });
    </script>
</body>
</html>