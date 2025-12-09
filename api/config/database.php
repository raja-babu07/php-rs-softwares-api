<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$api_base_url = $_SESSION['api_base_url'] ?? "http://localhost:8090/rs-softwares-api/api";
$user = $_SESSION['user'] ?? [];
$token = $_SESSION['token'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - R.S. Softwares</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .welcome-card h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .welcome-card p {
            color: #666;
            margin-bottom: 15px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .stat-card p {
            color: #666;
            font-size: 14px;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .action-btn {
            background: white;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #333;
            display: block;
        }
        
        .action-btn:hover {
            border-color: #667eea;
            background: #f8f9ff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.1);
        }
        
        .action-btn i {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 15px;
            display: block;
        }
        
        .action-btn span {
            font-weight: 600;
            font-size: 16px;
        }
        
        .token-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-family: monospace;
            font-size: 12px;
            word-break: break-all;
            border: 1px dashed #dee2e6;
        }
        
        .api-test {
            margin-top: 30px;
            padding: 20px;
            background: #f0f7ff;
            border-radius: 10px;
        }
        
        .api-test button {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        
        .api-test pre {
            background: white;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            max-height: 200px;
            overflow: auto;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">R.S. Softwares Admin</div>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($user['username'] ?? 'Admin'); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-card">
            <h1>📊 Dashboard</h1>
            <p>Welcome to R.S. Softwares Content Management System</p>
            <p>You are successfully logged in via API.</p>
            
            <div class="token-info">
                <strong>API Token:</strong><br>
                <?php echo htmlspecialchars(substr($token, 0, 50)); ?>...
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3 id="contentCount">--</h3>
                <p>Content Items</p>
            </div>
            <div class="stat-card">
                <h3 id="projectCount">--</h3>
                <p>Projects</p>
            </div>
            <div class="stat-card">
                <h3 id="testimonialCount">--</h3>
                <p>Testimonials</p>
            </div>
            <div class="stat-card">
                <h3 id="contactCount">--</h3>
                <p>Messages</p>
            </div>
        </div>
        
        <h2>Quick Actions</h2>
        <div class="actions-grid">
            <a href="#" class="action-btn" onclick="alert('Content management coming soon!')">
                📝 <span>Manage Content</span>
            </a>
            <a href="#" class="action-btn" onclick="alert('Projects management coming soon!')">
                🗂️ <span>Manage Projects</span>
            </a>
            <a href="#" class="action-btn" onclick="alert('Testimonials management coming soon!')">
                💬 <span>Manage Testimonials</span>
            </a>
            <a href="#" class="action-btn" onclick="alert('Settings coming soon!')">
                ⚙️ <span>Settings</span>
            </a>
        </div>
        
        <div class="api-test">
            <h3>API Test</h3>
            <p>Test your API connection:</p>
            <button onclick="testAPI()">Test API</button>
            <button onclick="testContent()">Test Content</button>
            <button onclick="testProjects()">Test Projects</button>
            <div id="apiResult"></div>
        </div>
    </div>

    <script>
        const API_BASE = '<?php echo $api_base_url; ?>';
        const TOKEN = '<?php echo $token; ?>';
        
        function testAPI() {
            fetch(API_BASE + '/test')
                .then(r => r.json())
                .then(data => {
                    document.getElementById('apiResult').innerHTML = 
                        '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                });
        }
        
        function testContent() {
            fetch(API_BASE + '/content/page/home')
                .then(r => r.json())
                .then(data => {
                    document.getElementById('apiResult').innerHTML = 
                        '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                });
        }
        
        function testProjects() {
            fetch(API_BASE + '/projects')
                .then(r => r.json())
                .then(data => {
                    document.getElementById('apiResult').innerHTML = 
                        '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                });
        }
    </script>
</body>
</html>