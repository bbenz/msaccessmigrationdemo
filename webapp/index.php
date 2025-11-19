<?php
/**
 * Main Entry Point
 * LAMP Stack Application - Migrated from MS Access
 */

session_start();

// Load configuration
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Simple routing
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Check if user is logged in for protected pages
$protected_pages = ['dashboard', 'data'];
if (in_array($page, $protected_pages) && !is_logged_in()) {
    header('Location: index.php?page=login');
    exit;
}

// Page routing
switch ($page) {
    case 'login':
        include 'views/login.php';
        break;
    
    case 'logout':
        logout();
        header('Location: index.php');
        break;
    
    case 'dashboard':
        include 'views/dashboard.php';
        break;
    
    case 'data':
        include 'views/data_view.php';
        break;
    
    case 'api':
        // API endpoints handled separately
        include 'api/router.php';
        break;
    
    case 'home':
    default:
        include 'views/home.php';
        break;
}
?>
