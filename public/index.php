<?php

// Simple routing without full Laravel framework
define('LARAVEL_START', microtime(true));

// Simple router function
function route($uri) {
    $uri = rtrim($uri, '/');
    
    switch ($uri) {
        case '':
        case '/':
        case '/home':
            return view('layouts/home');
        
        case '/about':
            return view('layouts/about');
        
        case '/contact':
            return view('layouts/about');
        
        case '/staff':
            return handleStaff();
        
        default:
            return '<h1>404 - Page Not Found</h1>';
    }
}

// Simple view function
function view($viewName) {
    $viewPath = __DIR__ . '/../resources/views/' . str_replace('.', '/', $viewName) . '.blade.php';
    
    if (file_exists($viewPath)) {
        // Simple blade-like processing (just include the file)
        ob_start();
        include $viewPath;
        return ob_get_clean();
    }
    
    return '<h1>View not found: ' . $viewName . '</h1>';
}

// Handle staff route with database connection
function handleStaff() {
    try {
        // Database connection
        $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname=dblaravel", 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get staff data
        $stmt = $pdo->query("SELECT * FROM staff");
        $ar_staff = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        // Include the staff view with data
        $viewPath = __DIR__ . '/../resources/views/staff/index.blade.php';
        
        ob_start();
        // Make $ar_staff available to the view
        include $viewPath;
        return ob_get_clean();
        
    } catch(PDOException $e) {
        return '<h1>Database Error: ' . $e->getMessage() . '</h1>';
    }
}

// Get the request URI
$requestUri = $_SERVER['REQUEST_URI'];
$uri = parse_url($requestUri, PHP_URL_PATH);

// Route the request
echo route($uri);
