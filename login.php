<?php
session_start();

// CORRECT API URL for your structure
$api_base_url = "http://localhost:8090/rs-softwares-api/api";
$site_url = "http://localhost:8090";

// Handle login
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password";
    } else {
        // Prepare login data
        $login_data = json_encode([
            'username' => $username,
            'password' => $password
        ]);
        
        // Call API login endpoint
        $ch = curl_init($api_base_url . '/auth/login');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $login_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($login_data),
            'Origin: ' . $site_url
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);
        
        if ($curl_error) {
            $error = "Connection error: " . $curl_error;
        } elseif ($response) {
            $result = json_decode($response, true);
            
            if ($result && isset($result['status']) && $result['status'] === 'success') {
                // Login successful
                $_SESSION['user'] = $result['user'];
                $_SESSION['token'] = $result['token'];
                $_SESSION['logged_in'] = true;
                $_SESSION['api_base_url'] = $api_base_url;
                
                $success = "Login successful!";
                // Redirect after 2 seconds
                echo "<script>setTimeout(function() { window.location.href = 'dashboard.php'; }, 2000);</script>";
            } else {
                $error = isset($result['message']) ? $result['message'] : 'Invalid credentials';
            }
        } else {
            $error = "No response from API. HTTP Code: " . $http_code;
        }
    }
}

// Check if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

// Test API connection
$api_test_result = '';
$api_test_details = '';
try {
    $test_ch = curl_init($api_base_url);
    curl_setopt($test_ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($test_ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($test_ch, CURLOPT_HTTPHEADER, ['Origin: ' . $site_url]);
    $test_response = curl_exec($test_ch);
    $test_http_code = curl_getinfo($test_ch, CURLINFO_HTTP_CODE);
    curl_close($test_ch);
    
    if ($test_response && $test_http_code == 200) {
        $result = json_decode($test_response, true);
        if ($result && isset($result['status']) && $result['status'] === 'success') {
            $api_test_result = '✅ API is online and responding';
            $api_test_details = 'Message: ' . ($result['message'] ?? 'Welcome to API');
        } else {
            $api_test_result = '⚠️ API responded but with unexpected format';
            $api_test_details = 'Response: ' . substr($test_response, 0, 100);
        }
    } else {
        $api_test_result = '⚠️ API might be offline (HTTP ' . $test_http_code . ')';
    }
} catch (Exception $e) {
    $api_test_result = '❌ API connection failed: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R.S. Softwares - Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }
        
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .login-header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .login-header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .login-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.2);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .api-status {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
        }
        
        .api-status a {
            color: #667eea;
            text-decoration: none;
        }
        
        .api-status a:hover {
            text-decoration: underline;
        }
        
        .test-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            justify-content: center;
        }
        
        .test-btn {
            padding: 8px 15px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .test-btn:hover {
            background: #5a67d8;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 13px;
        }
        
        .loader {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🔐 Admin Login</h1>
            <p>R.S. Softwares Content Management</p>
        </div>
        
        <div class="login-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ❌ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div class="alert alert-info">
                ℹ️ <strong>Test Credentials:</strong> admin / Admin@123<br>
                <small>The API has fallback responses if controllers don't exist yet.</small>
            </div>
            
            <form id="loginForm" method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           class="form-control" 
                           value="admin"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control" 
                           value="Admin@123"
                           required>
                </div>
                
                <button type="submit" class="btn-login" id="loginBtn">
                    <span id="btnText">Login</span>
                </button>
            </form>
            
            <div class="test-buttons">
                <button class="test-btn" onclick="testAPI()">Test API</button>
                <button class="test-btn" onclick="testContent()">Test Content</button>
                <button class="test-btn" onclick="showCurl()">cURL Command</button>
            </div>
            
            <div class="api-status" id="apiStatus">
                <p><strong>API Status:</strong> <?php echo $api_test_result; ?></p>
                <?php if ($api_test_details): ?>
                    <p><small><?php echo htmlspecialchars($api_test_details); ?></small></p>
                <?php endif; ?>
                <p><strong>API Base URL:</strong> <code><?php echo $api_base_url; ?></code></p>
                <p><strong>Test Endpoints:</strong></p>
                <ul style="text-align: left; font-size: 12px; margin-left: 20px;">
                    <li><a href="<?php echo $api_base_url; ?>" target="_blank">/ - Welcome & Docs</a></li>
                    <li><a href="<?php echo $api_base_url; ?>/test" target="_blank">/test - API Test</a></li>
                    <li><a href="<?php echo $api_base_url; ?>/status" target="_blank">/status - API Status</a></li>
                    <li><a href="<?php echo $api_base_url; ?>/content/page/home" target="_blank">/content/page/home - Home Content</a></li>
                    <li><a href="<?php echo $api_base_url; ?>/?debug_path=1" target="_blank">/?debug_path=1 - Debug Info</a></li>
                </ul>
            </div>
            
            <div class="footer">
                <p>R.S. Softwares &copy; <?php echo date('Y'); ?></p>
                <p>API Version: 1.0.0 | Local Development</p>
            </div>
        </div>
    </div>

    <script>
        // Handle form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            
            // Show loading state
            btn.disabled = true;
            btnText.innerHTML = '<div class="loader"></div> Logging in...';
        });
        
        function testAPI() {
            const statusDiv = document.getElementById('apiStatus');
            const originalHTML = statusDiv.innerHTML;
            statusDiv.innerHTML = '<p><div class="loader"></div> Testing API connection...</p>';
            
            fetch('<?php echo $api_base_url; ?>/test')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        statusDiv.innerHTML = '<p class="alert alert-success">✅ API Test Passed: ' + data.message + '</p>' + originalHTML;
                    } else {
                        statusDiv.innerHTML = '<p class="alert alert-error">❌ API Test Failed</p>' + originalHTML;
                    }
                })
                .catch(error => {
                    statusDiv.innerHTML = '<p class="alert alert-error">❌ API Test Failed: ' + error.message + '</p>' + originalHTML;
                });
        }
        
        function testContent() {
            const statusDiv = document.getElementById('apiStatus');
            const originalHTML = statusDiv.innerHTML;
            statusDiv.innerHTML = '<p><div class="loader"></div> Testing content endpoint...</p>';
            
            fetch('<?php echo $api_base_url; ?>/content/page/home')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        statusDiv.innerHTML = '<p class="alert alert-success">✅ Content Test Passed: Loaded ' + data.page + ' page</p>' + originalHTML;
                    } else {
                        statusDiv.innerHTML = '<p class="alert alert-error">❌ Content Test Failed</p>' + originalHTML;
                    }
                })
                .catch(error => {
                    statusDiv.innerHTML = '<p class="alert alert-error">❌ Content Test Failed: ' + error.message + '</p>' + originalHTML;
                });
        }
        
        function showCurl() {
            const cmd = `curl -X POST "<?php echo $api_base_url; ?>/auth/login" \\
  -H "Content-Type: application/json" \\
  -H "Origin: <?php echo $site_url; ?>" \\
  -d '{"username":"admin","password":"Admin@123"}'`;
            
            alert('Test with this cURL command:\n\n' + cmd + '\n\nPaste this in your terminal to test the API directly.');
        }
        
        // Auto-test API on page load
        window.addEventListener('load', function() {
            // Optional: Uncomment to auto-test on load
            // testAPI();
        });
    </script>
</body>
</html>