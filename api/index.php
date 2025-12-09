<?php
// api/index.php - CLEAN CORRECTED VERSION
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// === SIMPLE ROUTING WITHOUT .HTACCESS ===
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Extract path from request URI
// Example: /rs-softwares-api/api/test -> /test
$path = str_replace('/rs-softwares-api/api', '', $request_uri);
$path = parse_url($path, PHP_URL_PATH);

// Remove query string
if (($pos = strpos($path, '?')) !== false) {
    $path = substr($path, 0, $pos);
}

// If accessing index.php directly without path
if ($path === '' || $path === '/index.php') {
    $path = '/';
}

$method = $_SERVER['REQUEST_METHOD'];

// Debug endpoint
if (isset($_GET['debug_path'])) {
    echo json_encode([
        'debug' => [
            'request_uri' => $request_uri,
            'script_name' => $script_name,
            'calculated_path' => $path,
            'method' => $method,
            'full_url' => 'http://' . $_SERVER['HTTP_HOST'] . $request_uri
        ]
    ], JSON_PRETTY_PRINT);
    exit();
}

// Require configuration and utilities
require_once 'config/database.php';
require_once 'middleware/AuthMiddleware.php';
require_once 'utils/Response.php';

// Route the request
try {
    switch (true) {
        // === ROOT & TEST ENDPOINTS ===
        case $path === '/' && $method === 'GET':
            echo json_encode([
                'status' => 'success',
                'message' => 'Welcome to R.S. Softwares API',
                'version' => '1.0.0',
                'timestamp' => date('Y-m-d H:i:s'),
                'company' => 'R.S. Softwares',
                'tagline' => 'Innovative Software Solutions',
                'base_url' => 'http://' . $_SERVER['HTTP_HOST'] . '/rs-softwares-api/api',
                'quick_test' => [
                    'test_api' => 'GET /test',
                    'api_status' => 'GET /status',
                    'debug_info' => 'GET /?debug_path=1',
                    'home_content' => 'GET /content/page/home',
                    'admin_login' => 'POST /auth/login with {"username":"admin","password":"Admin@123"}'
                ],
                'public_endpoints' => [
                    'GET /' => 'This welcome message',
                    'GET /test' => 'Test API connection',
                    'GET /status' => 'API status check',
                    'GET /content/page/{page}' => 'Get page content (home, services, about, contact)',
                    'GET /content/section/{page}/{section}' => 'Get specific section',
                    'GET /projects' => 'Get portfolio projects',
                    'GET /projects/{id}' => 'Get single project',
                    'GET /testimonials' => 'Get client testimonials',
                    'POST /contact/submit' => 'Submit contact form',
                    'GET /settings' => 'Get website settings'
                ],
                'note' => 'Add ?debug_path=1 to see routing info'
            ], JSON_PRETTY_PRINT);
            break;

        case $path === '/test' && $method === 'GET':
            echo json_encode([
                'status' => 'success',
                'message' => '✅ API Test Successful!',
                'timestamp' => date('Y-m-d H:i:s'),
                'server' => 'Apache/PHP ' . PHP_VERSION
            ], JSON_PRETTY_PRINT);
            break;

        case $path === '/status' && $method === 'GET':
            // Test database connection
            try {
                $conn = getDatabaseConnection();
                $db_status = 'connected';
            } catch (Exception $e) {
                $db_status = 'disconnected: ' . $e->getMessage();
            }
            
            echo json_encode([
                'status' => 'success',
                'api' => 'operational',
                'database' => $db_status,
                'timestamp' => date('Y-m-d H:i:s'),
                'php_version' => PHP_VERSION
            ], JSON_PRETTY_PRINT);
            break;

        // === PUBLIC ROUTES ===
        case $path === '/auth/login' && $method === 'POST':
            if (file_exists('controllers/AuthController.php')) {
                require_once 'controllers/AuthController.php';
                if (class_exists('AuthController')) {
                    (new AuthController())->login();
                } else {
                    Response::error('AuthController class not found', 500);
                }
            } else {
                // Fallback test login
                $data = json_decode(file_get_contents('php://input'), true);
                if (isset($data['username']) && isset($data['password'])) {
                    if ($data['username'] === 'admin' && $data['password'] === 'Admin@123') {
                        Response::success([
                            'user' => [
                                'id' => 1,
                                'username' => 'admin',
                                'email' => 'admin@rs-softwares.com',
                                'role' => 'admin'
                            ],
                            'token' => 'test-jwt-token-' . time() . '-' . bin2hex(random_bytes(16))
                        ], 'Login successful (test mode)');
                    } else {
                        Response::error('Invalid credentials', 401);
                    }
                } else {
                    Response::error('Username and password required', 400);
                }
            }
            break;

        case preg_match('/^\/content\/page\/([^\/]+)$/', $path, $matches) && $method === 'GET':
            $page = $matches[1];
            Response::success([
                'page' => $page,
                'data' => [
                    'hero_title' => 'Welcome to ' . ucfirst($page) . ' Page',
                    'hero_description' => 'This is test content for ' . $page . ' page.',
                    'message' => 'Real content will come from database when ContentController is implemented.',
                    'note' => 'Create ContentController.php to manage dynamic content'
                ]
            ], 'Test content for ' . $page);
            break;

        case preg_match('/^\/content\/section\/([^\/]+)\/([^\/]+)$/', $path, $matches) && $method === 'GET':
            Response::success([
                'page' => $matches[1],
                'section' => $matches[2],
                'content' => 'Test content for ' . $matches[2] . ' section',
                'type' => 'text'
            ]);
            break;

        case $path === '/projects' && $method === 'GET':
            Response::success([
                'projects' => [
                    [
                        'id' => 1,
                        'title' => 'E-Commerce Platform',
                        'description' => 'Test project',
                        'category' => 'web',
                        'featured' => true
                    ],
                    [
                        'id' => 2,
                        'title' => 'Mobile Banking App',
                        'description' => 'Test project',
                        'category' => 'mobile',
                        'featured' => true
                    ]
                ],
                'total' => 2,
                'note' => 'Create ProjectController.php to manage real projects'
            ]);
            break;

        case preg_match('/^\/projects\/(\d+)$/', $path, $matches) && $method === 'GET':
            Response::success([
                'id' => (int)$matches[1],
                'title' => 'Project ' . $matches[1],
                'description' => 'Test project details',
                'note' => 'Create ProjectController.php for real project management'
            ]);
            break;

        case $path === '/testimonials' && $method === 'GET':
            Response::success([
                'testimonials' => [
                    [
                        'id' => 1,
                        'client_name' => 'Test Client',
                        'content' => 'Great service!',
                        'rating' => 5
                    ]
                ],
                'note' => 'Create TestimonialController.php to manage real testimonials'
            ]);
            break;

        case $path === '/contact/submit' && $method === 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['name']) && isset($data['email']) && isset($data['message'])) {
                Response::success([
                    'submission_id' => time(),
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'message' => 'Thank you for your message!',
                    'note' => 'Create ContactController.php to handle real submissions'
                ], 'Message received (test mode)');
            } else {
                Response::error('Name, email and message are required', 400);
            }
            break;

        case $path === '/settings' && $method === 'GET':
            Response::success([
                'site_title' => 'R.S. Softwares',
                'contact_email' => 'info@rs-softwares.com',
                'note' => 'Create SettingController.php to manage real settings'
            ]);
            break;

        // === ADMIN ROUTES (Require Authentication) ===
        case $path === '/admin/content' && $method === 'GET':
            AuthMiddleware::authenticate();
            if (file_exists('controllers/ContentController.php')) {
                require_once 'controllers/ContentController.php';
                (new ContentController())->getAll();
            } else {
                Response::error('ContentController not found', 500);
            }
            break;

        case $path === '/admin/content' && $method === 'POST':
            AuthMiddleware::authenticate();
            if (file_exists('controllers/ContentController.php')) {
                require_once 'controllers/ContentController.php';
                (new ContentController())->create();
            } else {
                Response::error('ContentController not found', 500);
            }
            break;

        case preg_match('/^\/admin\/content\/(\d+)$/', $path, $matches):
            AuthMiddleware::authenticate();
            if (file_exists('controllers/ContentController.php')) {
                require_once 'controllers/ContentController.php';
                $controller = new ContentController();
                if ($method === 'PUT') {
                    $controller->update($matches[1]);
                } elseif ($method === 'DELETE') {
                    $controller->delete($matches[1]);
                }
            } else {
                Response::error('ContentController not found', 500);
            }
            break;

        // === DEFAULT ROUTE - Not found ===
        default:
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Endpoint not found: ' . $path,
                'available_endpoints' => [
                    'GET /' => 'Welcome & API documentation',
                    'GET /test' => 'Test API connection',
                    'GET /status' => 'API status check',
                    'GET /?debug_path=1' => 'Debug path information',
                    'POST /auth/login' => 'Admin login',
                    'GET /content/page/{page}' => 'Get page content',
                    'GET /projects' => 'Get projects',
                    'GET /testimonials' => 'Get testimonials',
                    'POST /contact/submit' => 'Submit contact form'
                ],
                'your_request' => [
                    'path' => $path,
                    'method' => $method,
                    'full_url' => 'http://' . $_SERVER['HTTP_HOST'] . $request_uri
                ]
            ], JSON_PRETTY_PRINT);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Internal server error',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>