<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['user_role'] : null;
$user_name = $is_logged_in ? $_SESSION['user_name'] : null;

// Protect certain pages that require authentication
$protected_pages = ['level_crud', 'studies_crud'];
if (in_array($page, $protected_pages) && !$is_logged_in) {
    header('Location: index.php?page=login');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portofolio</title>
    
    <!-- Bootstrap CSS from Bootswatch (Lux Theme) -->
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/lux/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        .carousel-item {
            height: 300px;
            background: linear-gradient(rgb(249, 106, 10), rgba(0,0,0,0.5));
        }
        .carousel-item img {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }
        .card-horizontal {
            display: flex;
            flex: 1 1 auto;
        }
        .card-horizontal img {
            width: 200px;
            height: 200px;
            object-fit: cover;
        }
        .card-horizontal .card-body {
            flex: 1 1 auto;
        }
        .social-card {
            text-align: center;
            transition: transform 0.3s;
        }
        .social-card:hover {
            transform: translateY(-5px);
        }
        .social-card img {
            width: 64px;
            height: 64px;
            margin-bottom: 10px;
        }
        .sidebar {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .main-content {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header (12 grid) -->
        <div class="row">
            <div class="col-12">
                <?php include 'header.php'; ?>
            </div>
        </div>
        
        <!-- Menu (12 grid) -->
        <div class="row">
            <div class="col-12">
                <?php include 'menu.php'; ?>
            </div>
        </div>
        
        <!-- Main Content Area -->
        <div class="row mt-3">
            <!-- Sidebar (3 grid) -->
            <div class="col-md-3">
                <?php include 'sidebar.php'; ?>
            </div>
            
            <!-- Main Content (9 grid) -->
            <div class="col-md-9">
                <div class="main-content">
                    <?php
                    switch($page) {
                        case 'home':
                            include 'pages/home.php';
                            break;
                        case 'about':
                            include 'pages/about.php';
                            break;
                        case 'contact':
                            include 'pages/contact.php';
                            break;
                        case 'level_crud':
                            include 'pages/level_crud.php';
                            break;
                        case 'studies_crud':
                            include 'pages/studies_crud.php';
                            break;
                        case 'login':
                            include 'pages/login.php';
                            break;
                        case 'logout':
                            include 'pages/logout.php';
                            break;
                        default:
                            include 'pages/home.php';
                            break;
                    }
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Footer (12 grid) -->
        <div class="row mt-4">
            <div class="col-12">
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
