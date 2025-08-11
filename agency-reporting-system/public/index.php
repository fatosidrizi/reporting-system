<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../src/config/database.php';
require_once '../src/models/User.php';
require_once '../src/models/Report.php';
require_once '../src/models/Role.php';
require_once '../src/models/Ministry.php';
require_once '../src/models/Department.php';
require_once '../src/helpers/auth.php';
require_once '../src/controllers/AuthController.php';
require_once '../src/controllers/ReportController.php';
require_once '../src/controllers/UserController.php';
require_once '../src/controllers/MinistryController.php';
require_once '../src/controllers/DepartmentController.php';
require_once '../src/controllers/RoleController.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check authentication for protected routes
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: https://raportet.rks-gov.net/login');
        exit();
    }
}

// Check role-based permissions
function checkPermission($requiredRole) {
    if (!isset($_SESSION['role_id'])) {
        header('Location: https://raportet.rks-gov.net/login');
        exit();
    }
    
    $userRole = $_SESSION['role_id'];
    
    // Role hierarchy: 1=Admin, 2=General Director, 3=Department Director, 4=Team Leader, 5=Employee
    $roleHierarchy = [
        'admin' => [1],
        'general_director' => [1, 2],
        'department_director' => [1, 2, 3],
        'team_leader' => [1, 2, 3, 4],
        'employee' => [1, 2, 3, 4, 5]
    ];
    
    if (!in_array($userRole, $roleHierarchy[$requiredRole])) {
        http_response_code(403);
        echo "Access Denied - Insufficient Permissions";
        exit();
    }
}

// Initialize the application with namespaced classes
$authController = new App\Controllers\AuthController();
$reportController = new App\Controllers\ReportController();
$userController = new App\Controllers\UserController();
$ministryController = new App\Controllers\MinistryController();
$departmentController = new App\Controllers\DepartmentController();
$roleController = new App\Controllers\RoleController();

// Handle routing
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove trailing slash
$requestUri = rtrim($requestUri, '/');

// Debug: Log the request URI (remove this in production)
error_log("Request URI: " . $requestUri);

// Public routes (no authentication required)
$publicRoutes = ['/login'];

// Check if current route requires authentication
if (!in_array($requestUri, $publicRoutes) && $requestUri !== '/login') {
    requireAuth();
}

switch (true) {
    case $requestUri === '' || $requestUri === '/':
        // Dashboard - accessible to all authenticated users
        require '../src/views/dashboard.php';
        break;
        
    case $requestUri === '/login':
        $authController->login();
        break;
        
    case $requestUri === '/logout':
        error_log("Logout route matched");
        $authController->logout();
        break;
        
    case $requestUri === '/reports':
        // List reports - accessible to all authenticated users (filtered by role)
        $reportController->listReports();
        break;
        
    case $requestUri === '/reports/create':
        // Create new report - only employees and above
        checkPermission('employee');
        $reportController->createReport();
        break;
        
    case preg_match('/^\/reports\/(\d+)$/', $requestUri, $matches):
        // View specific report - role-based filtering in controller
        $reportController->viewReport($matches[1]);
        break;
        
    case preg_match('/^\/reports\/(\d+)\/edit$/', $requestUri, $matches):
        // Edit specific report - only own reports or higher roles
        $reportController->editReport($matches[1]);
        break;
        
    case preg_match('/^\/reports\/(\d+)\/review$/', $requestUri, $matches):
        // Review report - team leaders and above
        checkPermission('team_leader');
        $reportController->reviewReport($matches[1]);
        break;
        
    case preg_match('/^\/reports\/(\d+)\/approve$/', $requestUri, $matches):
        // Approve report - department directors and above
        checkPermission('department_director');
        $reportController->approveReport($matches[1]);
        break;
        
    case $requestUri === '/users':
        // User management - admin only
        checkPermission('admin');
        $userController->listUsers();
        break;
        
    case $requestUri === '/users/create':
        // Create new user - admin only
        checkPermission('admin');
        $userController->createUser();
        break;
        
    case preg_match('/^\/users\/(\d+)$/', $requestUri, $matches):
        // View specific user - admin only
        checkPermission('admin');
        $userController->viewUser($matches[1]);
        break;
        
    case preg_match('/^\/users\/(\d+)\/edit$/', $requestUri, $matches):
        // Edit specific user - admin only
        checkPermission('admin');
        $userController->editUser($matches[1]);
        break;
        
    case preg_match('/^\/users\/(\d+)\/update$/', $requestUri, $matches):
        // Update specific user - admin only (POST)
        checkPermission('admin');
        $userController->editUser($matches[1]);
        break;
        
    // Ministry/Institution management routes
    case $requestUri === '/ministries':
        // List ministries - admin only
        checkPermission('admin');
        $ministryController->index();
        break;
        
    case $requestUri === '/ministries/create':
        // Create new ministry - admin only
        checkPermission('admin');
        $ministryController->create();
        break;
        
    case preg_match('/^\/ministries\/(\d+)$/', $requestUri, $matches):
        // View specific ministry - admin only
        checkPermission('admin');
        $ministryController->view($matches[1]);
        break;
        
    case preg_match('/^\/ministries\/(\d+)\/edit$/', $requestUri, $matches):
        // Edit specific ministry - admin only
        checkPermission('admin');
        $ministryController->edit($matches[1]);
        break;
        
    case preg_match('/^\/ministries\/(\d+)\/delete$/', $requestUri, $matches):
        // Delete ministry - admin only
        checkPermission('admin');
        $ministryController->delete($matches[1]);
        break;
        
    case preg_match('/^\/ministries\/(\d+)\/departments$/', $requestUri, $matches):
        // Get departments for ministry (AJAX) - admin only
        checkPermission('admin');
        $ministryController->getDepartments($matches[1]);
        break;
        
    // Department management routes
    case $requestUri === '/departments':
        // List departments - admin only
        checkPermission('admin');
        $departmentController->index();
        break;
        
    case $requestUri === '/departments/create':
        // Create new department - admin only
        checkPermission('admin');
        $departmentController->create();
        break;
        
    case preg_match('/^\/departments\/(\d+)$/', $requestUri, $matches):
        // View specific department - admin only
        checkPermission('admin');
        $departmentController->view($matches[1]);
        break;
        
    case preg_match('/^\/departments\/(\d+)\/edit$/', $requestUri, $matches):
        // Edit specific department - admin only
        checkPermission('admin');
        $departmentController->edit($matches[1]);
        break;
        
    case preg_match('/^\/departments\/(\d+)\/delete$/', $requestUri, $matches):
        // Delete department - admin only
        checkPermission('admin');
        $departmentController->delete($matches[1]);
        break;
        
    case preg_match('/^\/departments\/ministry\/(\d+)$/', $requestUri, $matches):
        // Get departments by ministry (AJAX)
        $departmentController->getByMinistry($matches[1]);
        break;
        
    case preg_match('/^\/departments\/(\d+)\/assign-director$/', $requestUri, $matches):
        // Assign director to department - admin only
        checkPermission('admin');
        $departmentController->assignDirector($matches[1]);
        break;
        
    // Role management routes
    case $requestUri === '/roles':
        // List roles - admin only
        checkPermission('admin');
        $roleController->index();
        break;
        
    case $requestUri === '/roles/create':
        // Create new role - admin only
        checkPermission('admin');
        $roleController->create();
        break;
        
    case preg_match('/^\/roles\/(\d+)\/edit$/', $requestUri, $matches):
        // Edit specific role - admin only
        checkPermission('admin');
        $roleController->edit($matches[1]);
        break;
        
    case preg_match('/^\/roles\/(\d+)\/delete$/', $requestUri, $matches):
        // Delete role - admin only
        checkPermission('admin');
        $roleController->delete($matches[1]);
        break;
        
    default:
        // 404 Not Found
        http_response_code(404);
        echo "404 - Page Not Found";
        break;
}
?>