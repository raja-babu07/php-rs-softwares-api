<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$api_base_url = "https://rs-softwares-api.great-site.net/api";
$user = $_SESSION['user'];
$token = $_SESSION['token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - R.S. Softwares Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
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
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-info {
            background-color: #e7f3ff;
            color: #004085;
            border: 1px solid #b8daff;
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
            <span>Welcome, <?php echo htmlspecialchars($user['username']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-card">
            <h1>📊 Dashboard</h1>
            <p>Manage your website content, projects, testimonials, and more.</p>
            <div class="alert alert-info">
                ✅ Logged in via API. Token is stored in session.
            </div>
            
            <div class="token-info">
                <strong>API Token:</strong> <?php echo substr($token, 0, 50) . '...'; ?>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3 id="contentCount">0</h3>
                <p>Content Items</p>
            </div>
            <div class="stat-card">
                <h3 id="projectCount">0</h3>
                <p>Projects</p>
            </div>
            <div class="stat-card">
                <h3 id="testimonialCount">0</h3>
                <p>Testimonials</p>
            </div>
            <div class="stat-card">
                <h3 id="contactCount">0</h3>
                <p>Contact Messages</p>
            </div>
        </div>
        
        <h2 style="margin-bottom: 20px; color: #333;">Quick Actions</h2>
        <div class="actions-grid">
            <a href="content-manager.php" class="action-btn">
                📝 <span>Manage Content</span>
            </a>
            <a href="projects.php" class="action-btn">
                🗂️ <span>Manage Projects</span>
            </a>
            <a href="testimonials.php" class="action-btn">
                💬 <span>Manage Testimonials</span>
            </a>
            <a href="contacts.php" class="action-btn">
                📧 <span>View Messages</span>
            </a>
            <a href="settings.php" class="action-btn">
            </a>
</div>